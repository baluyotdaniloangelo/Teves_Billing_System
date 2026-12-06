<section class="cdr" aria-labelledby="cdr-title">
    @php
        $cdrPeriod = \Carbon\Carbon::parse($cashDepositPeriod['start_date'])->format('M d, Y') . ' – ' . \Carbon\Carbon::parse($cashDepositPeriod['end_date'])->format('M d, Y');
        $cdrSelectedBranch = $cashDepositPeriod['branch'] === 'All' ? null : $teves_branch->firstWhere('branch_id', (int) $cashDepositPeriod['branch']);
        $cdrBranchLabel = $cashDepositPeriod['branch'] === 'All' ? 'All assigned branches' : ($cdrSelectedBranch->branch_code ?? 'Selected branch');
    @endphp
    <div class="cdr-heading">
        <div>
            <p class="cdr-eyebrow">CASH REPORT / BANK DEPOSITS</p>
            <h2 id="cdr-title">Cash Deposit Report</h2>
            <p>Compare the Fuel and LPG cashier cash counts with deposits recorded for the same period.</p>
        </div>
        <div class="cdr-heading-actions">
            @if($cashDepositReport)
                <button type="button" class="btn cdr-print" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Print report</button>
            @endif
            <button type="button" class="btn cdr-filter-trigger" data-bs-toggle="modal" data-bs-target="#CashDepositReportModal"><i class="bi bi-sliders" aria-hidden="true"></i> Change filters</button>
        </div>
    </div>

    <div class="cdr-filter-summary">
        <div><span>Report period</span><strong>{{ $cdrPeriod }}</strong></div>
        <div><span>Branch</span><strong>{{ $cdrBranchLabel }}</strong></div>
        <div><span>Cash on-hand sources</span><strong>Fuel + LPG</strong></div>
    </div>

    @if($cashDepositReport)
        <div class="cdr-stats">
            <article><span>Total Cash On-Hand</span><strong>₱{{ number_format($cashDepositReport['totals']['on_hand'], 2) }}</strong><small>Fuel ₱{{ number_format($cashDepositReport['totals']['fuel'], 2) }} · LPG ₱{{ number_format($cashDepositReport['totals']['lpg'], 2) }}</small></article>
            <article><span>Total Cash Deposited</span><strong>₱{{ number_format($cashDepositReport['totals']['deposited'], 2) }}</strong><small>Across recorded bank accounts</small></article>
            <article><span>Variance</span><strong class="{{ $cashDepositReport['totals']['variance'] < 0 ? 'cdr-negative' : '' }}">₱{{ number_format($cashDepositReport['totals']['variance'], 2) }}</strong><small>Deposited minus Cash On-Hand</small></article>
            <article><span>Branches Covered</span><strong>{{ number_format($cashDepositReport['rows']->count()) }}</strong><small>With cash activity in this period</small></article>
        </div>

        @if($cashDepositReport['unassigned'] && $cashDepositReport['unassigned']->entry_count > 0)
            <div class="cdr-notice" role="status"><i class="bi bi-exclamation-circle" aria-hidden="true"></i> {{ number_format($cashDepositReport['unassigned']->entry_count) }} older deposit(s), totaling ₱{{ number_format((float) $cashDepositReport['unassigned']->amount, 2) }}, have no site branch and are excluded from branch totals.</div>
        @endif

        <div class="cdr-table-wrap">
            <table class="table cdr-table">
                <thead><tr><th>Site Branch</th><th>Cashiers Report Period</th><th class="text-end">Total Cash On-Hand</th><th class="text-end">Total Cash Deposited</th><th class="text-end">Variance</th></tr></thead>
                <tbody>
                    @forelse($cashDepositReport['rows'] as $row)
                        <tr>
                            <td><strong>{{ $row['branch_code'] }}</strong><small>{{ $row['branch_name'] }}</small></td>
                            <td>{{ $cdrPeriod }}</td>
                            <td class="text-end"><strong>₱{{ number_format($row['on_hand'], 2) }}</strong><small>Fuel ₱{{ number_format($row['fuel'], 2) }} · LPG ₱{{ number_format($row['lpg'], 2) }}</small></td>
                            <td class="text-end">₱{{ number_format($row['deposited'], 2) }}</td>
                            <td class="text-end {{ $row['variance'] < 0 ? 'cdr-negative' : '' }}">₱{{ number_format($row['variance'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="cdr-empty">No cashier cash counts or assigned deposits found for this period.</td></tr>
                    @endforelse
                </tbody>
                @if($cashDepositReport['rows']->isNotEmpty())
                    <tfoot><tr><th>Total</th><td>{{ $cdrPeriod }}</td><td class="text-end">₱{{ number_format($cashDepositReport['totals']['on_hand'], 2) }}</td><td class="text-end">₱{{ number_format($cashDepositReport['totals']['deposited'], 2) }}</td><td class="text-end">₱{{ number_format($cashDepositReport['totals']['variance'], 2) }}</td></tr></tfoot>
                @endif
            </table>
        </div>
        <p class="cdr-footnote">Cash On-Hand uses the denomination counts in Fuel and LPG cashier reports. Cash Drop is excluded. Deposits use the deposit date entered on the Cash Deposits page.</p>
    @else
        <div class="cdr-empty-state"><i class="bi bi-bank" aria-hidden="true"></i><h3>Ready to compare deposits</h3><p>Select a period and generate the report to see branch totals.</p></div>
    @endif
</section>
