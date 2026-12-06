<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LoginReminderPopupService;
use Illuminate\Http\Request;

class LoginReminderPopupController extends Controller
{
    public function check(Request $request, LoginReminderPopupService $popup)
    {
        $user = User::where('user_id', session('loginID'))->firstOrFail();
        $sessionCategories = (array) $request->session()->get('login_reminder_popup_recurring_categories', []);
        if (!$sessionCategories) {
            return response()->json(['show' => false]);
        }

        $lastShown = (array) $request->session()->get('login_reminder_popup_recurring_last_shown', []);
        $dueCategories = $popup->dueSessionCategories($user, $sessionCategories, $lastShown);
        if (!$dueCategories) {
            return response()->json(['show' => false]);
        }

        $loginReminderPopup = $popup->payload($user, $dueCategories, true);
        if (!$loginReminderPopup) {
            return response()->json(['show' => false]);
        }

        $lastShownAt = now()->toIso8601String();
        foreach (array_keys($loginReminderPopup) as $category) {
            $lastShown[$category] = $lastShownAt;
        }
        $request->session()->put('login_reminder_popup_recurring_last_shown', $lastShown);

        $data = $user;
        $html = view('pages.collectibles.partials.login_reminder_popup', compact('data', 'loginReminderPopup'))->render();

        return response()->json(['show' => true, 'html' => $html]);
    }
}
