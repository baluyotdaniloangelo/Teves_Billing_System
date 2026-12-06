<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CollectiblesOverview;
use App\Services\LoginReminderPopupService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CollectiblesOverviewController extends Controller
{
    public function index(Request $request, CollectiblesOverview $overview, LoginReminderPopupService $popupService)
    {
        $data = User::where('user_id', session('loginID'))->firstOrFail();
        $pendingPopupCategories = (array) $request->session()->get('login_reminder_popup_categories', []);
        $canViewOverview = in_array($data->user_type, CollectiblesOverview::ROLES, true);
        abort_unless($canViewOverview || $pendingPopupCategories, 403);

        $title = 'Collectibles Overview';
        if (!$canViewOverview) {
            $popupCategories = $request->session()->pull('login_reminder_popup_categories', []);
            $loginReminderPopup = $popupCategories ? $popupService->payload($data, $popupCategories) : [];
            if (!$loginReminderPopup) {
                return redirect($data->user_type === 'SUAdmin' ? 'dashboard' : 'billing');
            }

            return view('pages.collectibles.reminder_landing', compact('data', 'title', 'loginReminderPopup'));
        }

        $request->validate(['branch' => ['nullable', 'string', 'max:20'], 'q' => ['nullable', 'string', 'max:100']]);
        $branches = $overview->branches($data);
        $branchFilter = (string) $request->query('branch', 'All');
        if ($branchFilter !== 'All' && !$branches->contains(function ($branch) use ($branchFilter) {
            return (string) $branch->branch_id === $branchFilter;
        })) {
            throw ValidationException::withMessages(['branch' => 'Choose an accessible branch.']);
        }
        $search = trim((string) $request->query('q', ''));
        $report = $overview->snapshot($data, $branchFilter === 'All' ? null : (int) $branchFilter, $search);
        $popupCategories = $request->session()->pull('login_reminder_popup_categories', []);
        $loginReminderPopup = $popupCategories ? $popupService->payload($data, $popupCategories) : [];
        return view('pages.collectibles.index', compact('data', 'title', 'branches', 'branchFilter', 'search', 'report', 'loginReminderPopup'));
    }
}
