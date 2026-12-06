<?php

namespace App\Http\Controllers;

use App\Models\ReminderModel;
use App\Models\User;
use App\Services\CollectiblesOverview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationCenterController extends Controller
{
    public function feed(CollectiblesOverview $overview)
    {
        $user = User::where('user_id', session('loginID'))->firstOrFail();
        $active = $this->activeReminders((int) $user->user_id);
        $reminders = (clone $active)->orderByDesc('reminder.reminder_date')->limit(5)->get();
        $unread = (clone $active)->whereRaw('COALESCE(status.is_read, 0) = 0')->count();
        $finance = in_array($user->user_type, CollectiblesOverview::ROLES, true)
            ? $overview->alertCounts($user)
            : null;
        $bellSettings = DB::table('teves_notification_bell_settings')->where('setting_id', 1)->first();
        $bellAlert = [
            'sound_enabled' => (bool) ($bellSettings->sound_enabled ?? true),
            'repeat_interval_minutes' => (int) ($bellSettings->repeat_interval_minutes ?? 60),
        ];

        return response()->json(compact('reminders', 'unread', 'finance', 'bellAlert'));
    }

    public function index(Request $request, CollectiblesOverview $overview)
    {
        $data = User::where('user_id', session('loginID'))->firstOrFail();
        $title = 'Notification Center';
        $active = $this->activeReminders((int) $data->user_id)
            ->orderByDesc('reminder.reminder_date')->paginate(15, ['*'], 'active_page')->withQueryString();
        $archived = $this->remindersForUser((int) $data->user_id)
            ->where(function ($query) {
                $query->where('reminder.reminder_date', '<', now()->subDays(30))
                    ->orWhere('status.is_done', 1);
            })
            ->orderByDesc('reminder.reminder_date')->paginate(15, ['*'], 'archive_page')->withQueryString();
        $finance = in_array($data->user_type, CollectiblesOverview::ROLES, true)
            ? $overview->alertCounts($data)
            : null;
        $tab = $request->query('tab') === 'archive' ? 'archive' : 'active';

        return view('pages.notifications.index', compact('data', 'title', 'active', 'archived', 'finance', 'tab'));
    }

    public function archive(Request $request, int $reminderId)
    {
        ReminderModel::findOrFail($reminderId);
        DB::table('reminder_user_status')->updateOrInsert(
            ['reminder_id' => $reminderId, 'user_id' => session('loginID')],
            ['is_done' => 1, 'done_at' => now(), 'is_read' => 1, 'read_at' => now(), 'updated_at' => now()]
        );

        return $request->expectsJson() ? response()->json(['success' => true]) : redirect()->back();
    }

    private function remindersForUser(int $userId)
    {
        return DB::table('reminders as reminder')
            ->leftJoin('reminder_user_status as status', function ($join) use ($userId) {
                $join->on('status.reminder_id', '=', 'reminder.reminder_id')
                    ->where('status.user_id', '=', $userId);
            })
            ->whereNull('reminder.deleted_at')
            ->select('reminder.reminder_id', 'reminder.reminders_title', 'reminder.reminders_content',
                'reminder.reminder_date', DB::raw('COALESCE(status.is_read, 0) as is_read'));
    }

    private function activeReminders(int $userId)
    {
        return $this->remindersForUser($userId)
            ->where('reminder.reminder_date', '>=', now()->subDays(30))
            ->where(function ($query) {
                $query->whereNull('status.is_done')->orWhere('status.is_done', 0);
            });
    }
}
