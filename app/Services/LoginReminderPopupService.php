<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LoginReminderPopupService
{
    public const ROLES = ['SUAdmin', 'Admin', 'Supervisor', 'Accounting_Staff', 'Encoder'];

    private const CATEGORIES = ['needs_billing', 'post_dated_checks'];

    public function scheduleOnLogin(User $user): array
    {
        $settings = DB::table('teves_login_reminder_popup_settings')->get()->keyBy('category');
        $due = [];

        foreach (self::CATEGORIES as $category) {
            $setting = $settings->get($category);
            if (!$setting || !(bool) $setting->show_at_login || !$this->isRecipient($user, $setting)) {
                continue;
            }

            if (!$this->frequencyIsDue($user, $category, $setting->frequency)) {
                continue;
            }

            $summary = $this->categorySummary($user, $category);
            if (($summary['count'] ?? 0) < 1) {
                continue;
            }

            $this->recordShown((int) $user->user_id, $category);
            $due[] = $category;
        }

        return $due;
    }

    public function recurringCategories(User $user): array
    {
        $settings = DB::table('teves_login_reminder_popup_settings')->get()->keyBy('category');
        $categories = [];

        foreach (self::CATEGORIES as $category) {
            $setting = $settings->get($category);
            if ($setting
                && (bool) ($setting->repeat_during_session ?? true)
                && $this->isRecipient($user, $setting)) {
                $categories[] = $category;
            }
        }

        return $categories;
    }

    public function dueSessionCategories(User $user, array $sessionCategories, array $lastShown): array
    {
        $allowedCategories = $this->recurringCategories($user);
        $settings = DB::table('teves_login_reminder_popup_settings')
            ->whereIn('category', array_intersect(self::CATEGORIES, $sessionCategories, $allowedCategories))
            ->get()->keyBy('category');
        $due = [];

        foreach ($settings as $category => $setting) {
            $lastShownAt = isset($lastShown[$category]) ? Carbon::parse($lastShown[$category]) : now();
            $interval = max(5, min(1440, (int) ($setting->repeat_interval_minutes ?? 10)));
            if ($lastShownAt->copy()->addMinutes($interval)->lessThanOrEqualTo(now())) {
                $due[] = $category;
            }
        }

        return $due;
    }

    public function payload(User $user, array $categories, bool $recurring = false): array
    {
        $settings = DB::table('teves_login_reminder_popup_settings')->whereIn('category', $categories)->get()->keyBy('category');
        $payload = [];

        foreach (array_intersect(self::CATEGORIES, $categories) as $category) {
            $setting = $settings->get($category);
            if (!$setting
                || (!$recurring && !(bool) $setting->show_at_login)
                || ($recurring && !(bool) ($setting->repeat_during_session ?? true))
                || !$this->isRecipient($user, $setting)) {
                continue;
            }

            $summary = $this->categorySummary($user, $category);
            if (($summary['count'] ?? 0) < 1) {
                continue;
            }

            $summary['audience_label'] = $this->audienceLabel($setting);
            $summary['show_at_login'] = (bool) $setting->show_at_login;
            $summary['frequency'] = $setting->frequency;
            $summary['repeat_during_session'] = (bool) ($setting->repeat_during_session ?? true);
            $summary['repeat_interval_minutes'] = (int) ($setting->repeat_interval_minutes ?? 10);
            $payload[$category] = $summary;
        }

        return $payload;
    }

    public function settings(): array
    {
        $rows = DB::table('teves_login_reminder_popup_settings')->get()->keyBy('category');
        $settings = [];
        foreach (self::CATEGORIES as $category) {
            $row = $rows->get($category);
            $settings[$category] = [
                'audience_mode' => $row->audience_mode ?? 'roles',
                'audience_values' => $this->audienceValues($row->audience_values ?? null),
                'frequency' => $row->frequency ?? 'weekly',
                'show_at_login' => (bool) ($row->show_at_login ?? true),
                'repeat_during_session' => (bool) ($row->repeat_during_session ?? true),
                'repeat_interval_minutes' => (int) ($row->repeat_interval_minutes ?? 10),
            ];
        }

        return $settings;
    }

    private function categorySummary(User $user, string $category): array
    {
        if ($category === 'needs_billing') {
            return app(CollectiblesOverview::class)->loginBillingSummary($user);
        }

        $query = $this->postDatedCheckQuery($user);
        $summary = (clone $query)
            ->selectRaw('COUNT(*) as item_count, COALESCE(SUM(payment.receivable_payment_amount), 0) as amount')
            ->first();
        $rows = $query
            ->select([
                'payment.receivable_payment_id',
                'payment.pdc_payee',
                'payment.pdc_drawee_bank',
                'payment.pdc_check_number',
                'payment.pdc_check_date',
                'payment.receivable_payment_amount',
                'client.client_name',
                'branch.branch_code',
                'receivable.control_number',
            ])
            ->orderBy('payment.pdc_check_date')
            ->limit(5)
            ->get();

        return [
            'count' => (int) ($summary->item_count ?? 0),
            'amount' => (float) ($summary->amount ?? 0),
            'rows' => $rows,
        ];
    }

    private function postDatedCheckQuery(User $user)
    {
        return DB::table('teves_receivable_payment as payment')
            ->join('teves_receivable_table as receivable', 'receivable.receivable_id', '=', 'payment.receivable_idx')
            ->leftJoin('teves_client_table as client', 'client.client_id', '=', 'receivable.client_idx')
            ->leftJoin('teves_branch_table as branch', 'branch.branch_id', '=', 'receivable.company_header')
            ->whereNull('payment.deleted_at')
            ->whereNull('receivable.deleted_at')
            ->where('payment.receivable_mode_of_payment', 'Post-Dated Check')
            ->whereNotNull('payment.pdc_check_date')
            ->whereDate('payment.pdc_check_date', '<=', now()->addDays(30)->toDateString())
            ->when($user->user_branch_access_type !== 'ALL', function ($query) use ($user) {
                $query->whereIn('receivable.company_header', DB::table('teves_user_branch_access')
                    ->where('user_idx', $user->user_id)->select('branch_idx'));
            });
    }

    private function isRecipient(User $user, object $setting): bool
    {
        $mode = $setting->audience_mode ?? 'roles';
        if ($mode === 'all') {
            return true;
        }

        $values = $this->audienceValues($setting->audience_values ?? null);
        if ($mode === 'roles') {
            return in_array($user->user_type, $values, true);
        }
        if ($mode === 'users') {
            return in_array((int) $user->user_id, array_map('intval', $values), true);
        }

        return false;
    }

    private function audienceValues($stored): array
    {
        if (is_array($stored)) {
            return $stored;
        }
        if (!is_string($stored) || $stored === '') {
            return [];
        }

        $values = json_decode($stored, true);
        return is_array($values) ? $values : [];
    }

    private function audienceLabel(object $setting): string
    {
        if (($setting->audience_mode ?? '') === 'all') {
            return 'All active users';
        }

        $values = $this->audienceValues($setting->audience_values ?? null);
        if (($setting->audience_mode ?? '') === 'users') {
            return count($values) . ' selected user' . (count($values) === 1 ? '' : 's');
        }

        return implode(', ', $values) ?: 'No users selected';
    }

    private function frequencyIsDue(User $user, string $category, string $frequency): bool
    {
        $lastShown = DB::table('teves_login_reminder_popup_user_status')
            ->where('user_idx', $user->user_id)
            ->where('category', $category)
            ->value('last_shown_at');

        if (!$lastShown) {
            return true;
        }

        $lastShownAt = Carbon::parse($lastShown);
        $nextDue = match ($frequency) {
            'daily' => $lastShownAt->addDay(),
            'monthly' => $lastShownAt->addMonthNoOverflow(),
            default => $lastShownAt->addWeek(),
        };

        return $nextDue->lessThanOrEqualTo(now());
    }

    private function recordShown(int $userId, string $category): void
    {
        $key = ['user_idx' => $userId, 'category' => $category];
        $values = ['last_shown_at' => now(), 'updated_at' => now()];

        if (DB::table('teves_login_reminder_popup_user_status')->where($key)->exists()) {
            DB::table('teves_login_reminder_popup_user_status')->where($key)->update($values);
            return;
        }

        DB::table('teves_login_reminder_popup_user_status')->insert($key + $values + ['created_at' => now()]);
    }
}
