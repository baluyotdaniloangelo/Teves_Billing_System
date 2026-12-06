<?php

namespace App\Services;

use App\Models\TevesBranchModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CollectiblesOverview
{
    public const ROLES = ['SUAdmin', 'Admin', 'Accounting_Staff'];

    private const BALANCE = 'COALESCE(ar.receivable_remaining_balance, ar.receivable_amount, 0)';

    public function branches(User $user)
    {
        return TevesBranchModel::query()
            ->when($user->user_branch_access_type !== 'ALL', function ($query) use ($user) {
                $query->whereIn('branch_id', DB::table('teves_user_branch_access')
                    ->where('user_idx', $user->user_id)->select('branch_idx'));
            })
            ->orderBy('branch_code')->get(['branch_id', 'branch_code', 'branch_name']);
    }

    private function billingQuery(User $user, ?int $branchId = null, string $search = '')
    {
        return DB::table('teves_billing_table as bill')
            ->leftJoin('teves_client_table as client', 'client.client_id', '=', 'bill.client_idx')
            ->whereNull('bill.deleted_at')
            ->where(function ($query) {
                $query->whereNull('bill.receivable_idx')->orWhere('bill.receivable_idx', 0);
            })
            ->when($user->user_branch_access_type !== 'ALL', function ($query) use ($user) {
                $query->whereIn('bill.branch_idx', DB::table('teves_user_branch_access')
                    ->where('user_idx', $user->user_id)->select('branch_idx'));
            })
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('bill.branch_idx', $branchId);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where('client.client_name', 'like', '%' . $search . '%');
            });
    }

    private function receivableQuery(User $user, ?int $branchId = null, string $search = '')
    {
        return DB::table('teves_receivable_table as ar')
            ->leftJoin('teves_client_table as client', 'client.client_id', '=', 'ar.client_idx')
            ->whereNull('ar.deleted_at')
            ->whereRaw(self::BALANCE . ' > 0')
            ->when($user->user_branch_access_type !== 'ALL', function ($query) use ($user) {
                $query->whereIn('ar.company_header', DB::table('teves_user_branch_access')
                    ->where('user_idx', $user->user_id)->select('branch_idx'));
            })
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('ar.company_header', $branchId);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where('client.client_name', 'like', '%' . $search . '%');
            });
    }

    public function alertCounts(User $user): array
    {
        return [
            'for_billing' => (int) $this->billingQuery($user)->count('bill.billing_id'),
            'open_receivables' => (int) $this->receivableQuery($user)->count('ar.receivable_id'),
        ];
    }

    public function loginBillingSummary(User $user): array
    {
        $summary = $this->billingQuery($user)
            ->selectRaw('COUNT(*) as item_count, COUNT(DISTINCT bill.client_idx) as client_count, COUNT(DISTINCT bill.branch_idx) as branch_count, COALESCE(SUM(bill.order_total_amount), 0) as amount')
            ->first();

        return [
            'count' => (int) ($summary->item_count ?? 0),
            'client_count' => (int) ($summary->client_count ?? 0),
            'branch_count' => (int) ($summary->branch_count ?? 0),
            'amount' => (float) ($summary->amount ?? 0),
        ];
    }

    public function snapshot(User $user, ?int $branchId, string $search = ''): array
    {
        $branches = $this->branches($user)
            ->when($branchId, function ($items) use ($branchId) {
                return $items->where('branch_id', $branchId);
            });
        $billing = $this->billingQuery($user, $branchId, $search);
        $receivables = $this->receivableQuery($user, $branchId, $search);

        $billingAmount = (float) (clone $billing)->sum('bill.order_total_amount');
        $receivableAmount = (float) (clone $receivables)->sum(DB::raw(self::BALANCE));
        $billingCount = (int) (clone $billing)->count('bill.billing_id');
        $receivableCount = (int) (clone $receivables)->count('ar.receivable_id');

        $billingByBranch = (clone $billing)->selectRaw('bill.branch_idx as branch_id, COUNT(*) as item_count, SUM(bill.order_total_amount) as amount')
            ->groupBy('bill.branch_idx')->get()->keyBy('branch_id');
        $receivableByBranch = (clone $receivables)->selectRaw('ar.company_header as branch_id, COUNT(*) as item_count, SUM(' . self::BALANCE . ') as amount')
            ->groupBy('ar.company_header')->get()->keyBy('branch_id');
        $branchRows = $branches->map(function ($branch) use ($billingByBranch, $receivableByBranch) {
            $id = $branch->branch_id;
            $forBilling = (float) ($billingByBranch->get($id)->amount ?? 0);
            $openReceivables = (float) ($receivableByBranch->get($id)->amount ?? 0);
            return [
                'branch' => $branch,
                'for_billing' => $forBilling,
                'open_receivables' => $openReceivables,
                'total' => $forBilling + $openReceivables,
            ];
        })->filter(function ($row) {
            return $row['total'] > 0;
        })->values();

        $billingRows = (clone $billing)
            ->leftJoin('teves_branch_table as branch', 'branch.branch_id', '=', 'bill.branch_idx')
            ->selectRaw('bill.client_idx, bill.branch_idx, client.client_name, branch.branch_code, MIN(bill.order_date) as oldest_date, MAX(bill.order_date) as latest_date, COUNT(*) as item_count, SUM(bill.order_total_amount) as amount')
            ->groupBy('bill.client_idx', 'bill.branch_idx', 'client.client_name', 'branch.branch_code')
            ->orderByDesc('amount')->paginate(8, ['*'], 'billing_page')->withQueryString();

        $receivableRows = (clone $receivables)
            ->leftJoin('teves_branch_table as branch', 'branch.branch_id', '=', 'ar.company_header')
            ->selectRaw('ar.client_idx, ar.company_header, client.client_name, branch.branch_code, MIN(ar.billing_date) as oldest_date, COUNT(*) as item_count, SUM(' . self::BALANCE . ') as amount')
            ->groupBy('ar.client_idx', 'ar.company_header', 'client.client_name', 'branch.branch_code')
            ->orderByDesc('amount')->paginate(8, ['*'], 'receivable_page')->withQueryString();

        return [
            'for_billing_amount' => $billingAmount,
            'for_billing_count' => $billingCount,
            'open_receivables_amount' => $receivableAmount,
            'open_receivables_count' => $receivableCount,
            'total_amount' => $billingAmount + $receivableAmount,
            'total_count' => $billingCount + $receivableCount,
            'billing_rows' => $billingRows,
            'receivable_rows' => $receivableRows,
            'branch_rows' => $branchRows,
        ];
    }
}
