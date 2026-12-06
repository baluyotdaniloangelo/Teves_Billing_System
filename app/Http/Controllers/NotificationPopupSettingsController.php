<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LoginReminderPopupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class NotificationPopupSettingsController extends Controller
{
    private const CATEGORIES = ['needs_billing', 'post_dated_checks'];

    public function edit(LoginReminderPopupService $popup)
    {
        $data = $this->manager();
        $title = 'Notification Delivery Settings';
        $settings = $popup->settings();
        $bellSettings = DB::table('teves_notification_bell_settings')->where('setting_id', 1)->first();
        $bellAlert = [
            'sound_enabled' => (bool) ($bellSettings->sound_enabled ?? true),
            'repeat_interval_minutes' => (int) ($bellSettings->repeat_interval_minutes ?? 60),
        ];
        $unbilledEmailSetting = DB::table('teves_unbilled_email_settings')->where('setting_id', 1)->first();
        $unbilledEmail = [
            'audience_mode' => $unbilledEmailSetting->audience_mode ?? 'roles',
            'audience_values' => $this->decodeAudienceValues($unbilledEmailSetting->audience_values ?? null),
        ];
        $salesCollectionsEmailSetting = DB::table('teves_sales_collections_email_settings')->where('setting_id', 1)->first();
        $salesCollectionsEmail = [
            'audience_mode' => $salesCollectionsEmailSetting->audience_mode ?? 'roles',
            'audience_values' => $this->decodeAudienceValues($salesCollectionsEmailSetting->audience_values ?? null),
        ];
        $users = User::query()
            ->where('user_status', 'Active')
            ->whereNotNull('user_email_address')
            ->orderBy('user_real_name')
            ->get(['user_id', 'user_real_name', 'user_type', 'user_name', 'user_email_address'])
            ->filter(function ($user) {
                return filter_var(trim((string) $user->user_email_address), FILTER_VALIDATE_EMAIL) !== false;
            })
            ->values();
        $roles = LoginReminderPopupService::ROLES;

        return view('pages.notifications.popup_settings', compact('data', 'title', 'settings', 'bellAlert', 'unbilledEmail', 'salesCollectionsEmail', 'users', 'roles'));
    }

    public function update(Request $request)
    {
        $this->manager();
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.needs_billing' => ['required', 'array'],
            'settings.post_dated_checks' => ['required', 'array'],
            'settings.*.audience_mode' => ['required', Rule::in(['all', 'roles', 'users'])],
            'settings.*.audience_values' => ['nullable', 'array'],
            'settings.*.frequency' => ['required', Rule::in(['daily', 'weekly', 'monthly'])],
            'settings.*.show_at_login' => ['nullable', 'boolean'],
            'settings.*.repeat_during_session' => ['nullable', 'boolean'],
            'settings.*.repeat_interval_minutes' => ['required', 'integer', 'min:5', 'max:1440'],
            'unbilled_email' => ['required', 'array'],
            'unbilled_email.audience_mode' => ['required', Rule::in(['all', 'roles', 'users'])],
            'unbilled_email.audience_values' => ['nullable', 'array'],
            'sales_collections_email' => ['required', 'array'],
            'sales_collections_email.audience_mode' => ['required', Rule::in(['all', 'roles', 'users'])],
            'sales_collections_email.audience_values' => ['nullable', 'array'],
            'bell' => ['required', 'array'],
            'bell.sound_enabled' => ['nullable', 'boolean'],
            'bell.repeat_interval_minutes' => ['required', 'integer', 'min:5', 'max:1440'],
        ]);

        $emailMode = $validated['unbilled_email']['audience_mode'];
        $emailValues = array_values($validated['unbilled_email']['audience_values'] ?? []);
        if ($emailMode === 'roles') {
            $emailValues = array_values(array_unique($emailValues));
            if (!$emailValues || count(array_diff($emailValues, LoginReminderPopupService::ROLES)) > 0) {
                throw ValidationException::withMessages([
                    'unbilled_email.audience_values' => 'Choose at least one valid user type for the unbilled email.',
                ]);
            }
        } elseif ($emailMode === 'users') {
            $emailValues = array_values(array_unique(array_map('intval', $emailValues)));
            $eligibleUsers = User::query()
                ->where('user_status', 'Active')
                ->whereIn('user_id', $emailValues)
                ->whereNotNull('user_email_address')
                ->get(['user_id', 'user_email_address'])
                ->filter(function ($user) {
                    return filter_var(trim((string) $user->user_email_address), FILTER_VALIDATE_EMAIL) !== false;
                });
            if (!$emailValues || $eligibleUsers->count() !== count($emailValues)) {
                throw ValidationException::withMessages([
                    'unbilled_email.audience_values' => 'Choose at least one active user with a valid email address.',
                ]);
            }
        } else {
            $emailValues = [];
        }

        $salesEmailMode = $validated['sales_collections_email']['audience_mode'];
        $salesEmailValues = array_values($validated['sales_collections_email']['audience_values'] ?? []);
        if ($salesEmailMode === 'roles') {
            $salesEmailValues = array_values(array_unique($salesEmailValues));
            if (!$salesEmailValues || count(array_diff($salesEmailValues, LoginReminderPopupService::ROLES)) > 0) {
                throw ValidationException::withMessages([
                    'sales_collections_email.audience_values' => 'Choose at least one valid user type for the sales and collections email.',
                ]);
            }
        } elseif ($salesEmailMode === 'users') {
            $salesEmailValues = array_values(array_unique(array_map('intval', $salesEmailValues)));
            $eligibleUsers = User::query()
                ->where('user_status', 'Active')
                ->whereIn('user_id', $salesEmailValues)
                ->whereNotNull('user_email_address')
                ->get(['user_id', 'user_email_address'])
                ->filter(function ($user) {
                    return filter_var(trim((string) $user->user_email_address), FILTER_VALIDATE_EMAIL) !== false;
                });
            if (!$salesEmailValues || $eligibleUsers->count() !== count($salesEmailValues)) {
                throw ValidationException::withMessages([
                    'sales_collections_email.audience_values' => 'Choose at least one active user with a valid email address.',
                ]);
            }
        } else {
            $salesEmailValues = [];
        }

        foreach (self::CATEGORIES as $category) {
            $setting = $validated['settings'][$category];
            $mode = $setting['audience_mode'];
            $values = array_values($setting['audience_values'] ?? []);

            if ($mode === 'roles') {
                $values = array_values(array_unique($values));
                if (!$values || count(array_diff($values, LoginReminderPopupService::ROLES)) > 0) {
                    throw ValidationException::withMessages([
                        "settings.{$category}.audience_values" => 'Choose at least one valid user type.',
                    ]);
                }
            } elseif ($mode === 'users') {
                $values = array_values(array_unique(array_map('intval', $values)));
                $activeUsers = User::query()->where('user_status', 'Active')->whereIn('user_id', $values)->count();
                if (!$values || $activeUsers !== count($values)) {
                    throw ValidationException::withMessages([
                        "settings.{$category}.audience_values" => 'Choose at least one active user.',
                    ]);
                }
            } else {
                $values = [];
            }

            $key = ['category' => $category];
            $updates = [
                'audience_mode' => $mode,
                'audience_values' => $mode === 'all' ? null : json_encode($values),
                'frequency' => $setting['frequency'],
                'show_at_login' => $request->boolean("settings.{$category}.show_at_login"),
                'repeat_during_session' => $request->boolean("settings.{$category}.repeat_during_session"),
                'repeat_interval_minutes' => (int) $setting['repeat_interval_minutes'],
                'updated_at' => now(),
            ];

            $query = DB::table('teves_login_reminder_popup_settings')->where($key);
            if ($query->exists()) {
                $query->update($updates);
            } else {
                DB::table('teves_login_reminder_popup_settings')->insert($key + $updates + ['created_at' => now()]);
            }
        }

        $emailKey = ['setting_id' => 1];
        $emailUpdates = [
            'audience_mode' => $emailMode,
            'audience_values' => $emailMode === 'all' ? null : json_encode($emailValues),
            'updated_at' => now(),
        ];
        $emailQuery = DB::table('teves_unbilled_email_settings')->where($emailKey);
        if ($emailQuery->exists()) {
            $emailQuery->update($emailUpdates);
        } else {
            DB::table('teves_unbilled_email_settings')->insert($emailKey + $emailUpdates + ['created_at' => now()]);
        }

        $salesEmailKey = ['setting_id' => 1];
        $salesEmailUpdates = [
            'audience_mode' => $salesEmailMode,
            'audience_values' => $salesEmailMode === 'all' ? null : json_encode($salesEmailValues),
            'updated_at' => now(),
        ];
        $salesEmailQuery = DB::table('teves_sales_collections_email_settings')->where($salesEmailKey);
        if ($salesEmailQuery->exists()) {
            $salesEmailQuery->update($salesEmailUpdates);
        } else {
            DB::table('teves_sales_collections_email_settings')->insert($salesEmailKey + $salesEmailUpdates + ['created_at' => now()]);
        }

        $bellKey = ['setting_id' => 1];
        $bellUpdates = [
            'sound_enabled' => $request->boolean('bell.sound_enabled'),
            'repeat_interval_minutes' => (int) $validated['bell']['repeat_interval_minutes'],
            'updated_at' => now(),
        ];
        $bellQuery = DB::table('teves_notification_bell_settings')->where($bellKey);
        if ($bellQuery->exists()) {
            $bellQuery->update($bellUpdates);
        } else {
            DB::table('teves_notification_bell_settings')->insert($bellKey + $bellUpdates + ['created_at' => now()]);
        }

        return redirect()->route('notifications.popup-settings')->with('success', 'Notification settings saved.');
    }

    private function manager(): User
    {
        $user = User::where('user_id', session('loginID'))->firstOrFail();
        abort_unless($user->user_type === 'SUAdmin', 403);

        return $user;
    }

    private function decodeAudienceValues($stored): array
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
}
