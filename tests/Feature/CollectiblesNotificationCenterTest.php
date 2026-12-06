<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CollectiblesOverview;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CollectiblesNotificationCenterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'collectibles_test', 'database.connections.collectibles_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ], 'session.driver' => 'array', 'activitylog.enabled' => false]);
        Carbon::setTestNow('2026-11-25 12:00:00');

        Schema::create('user_tb', function (Blueprint $table) {
            $table->integer('user_id')->primary();
            $table->string('user_type');
            $table->string('user_branch_access_type');
            $table->string('user_real_name');
            $table->string('user_name');
        });
        Schema::create('teves_branch_table', function (Blueprint $table) {
            $table->integer('branch_id')->primary();
            $table->string('branch_code');
            $table->string('branch_name');
        });
        Schema::create('teves_user_branch_access', function (Blueprint $table) {
            $table->integer('user_idx');
            $table->integer('branch_idx');
        });
        Schema::create('teves_client_table', function (Blueprint $table) {
            $table->integer('client_id')->primary();
            $table->string('client_name');
        });
        Schema::create('teves_billing_table', function (Blueprint $table) {
            $table->integer('billing_id')->primary();
            $table->integer('branch_idx');
            $table->integer('client_idx');
            $table->integer('receivable_idx')->nullable();
            $table->decimal('order_total_amount', 15, 2);
            $table->date('order_date');
            $table->softDeletes();
        });
        Schema::create('teves_receivable_table', function (Blueprint $table) {
            $table->integer('receivable_id')->primary();
            $table->integer('company_header');
            $table->integer('client_idx');
            $table->decimal('receivable_amount', 15, 2);
            $table->decimal('receivable_remaining_balance', 15, 2)->nullable();
            $table->date('billing_date');
            $table->softDeletes();
        });
        Schema::create('reminders', function (Blueprint $table) {
            $table->integer('reminder_id')->primary();
            $table->string('reminders_title');
            $table->text('reminders_content')->nullable();
            $table->dateTime('reminder_date')->nullable();
            $table->softDeletes();
        });
        Schema::create('reminder_user_status', function (Blueprint $table) {
            $table->integer('reminder_id');
            $table->integer('user_id');
            $table->boolean('is_read')->default(false);
            $table->boolean('is_done')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamp('done_at')->nullable();
            $table->timestamps();
            $table->unique(['reminder_id', 'user_id']);
        });

        DB::table('user_tb')->insert([
            ['user_id' => 1, 'user_type' => 'SUAdmin', 'user_branch_access_type' => 'ALL', 'user_real_name' => 'Admin', 'user_name' => 'admin'],
            ['user_id' => 2, 'user_type' => 'Accounting_Staff', 'user_branch_access_type' => 'BYBRANCH', 'user_real_name' => 'Accountant', 'user_name' => 'accountant'],
            ['user_id' => 3, 'user_type' => 'Encoder', 'user_branch_access_type' => 'ALL', 'user_real_name' => 'Cashier', 'user_name' => 'cashier'],
        ]);
        DB::table('teves_branch_table')->insert([
            ['branch_id' => 10, 'branch_code' => 'MAIN', 'branch_name' => 'Main'],
            ['branch_id' => 20, 'branch_code' => 'NORTH', 'branch_name' => 'North'],
        ]);
        DB::table('teves_user_branch_access')->insert(['user_idx' => 2, 'branch_idx' => 10]);
        DB::table('teves_client_table')->insert(['client_id' => 5, 'client_name' => 'Client Five']);
        $bills = [
            ['billing_id' => 1, 'branch_idx' => 10, 'client_idx' => 5, 'receivable_idx' => 0, 'order_total_amount' => 100, 'order_date' => '2026-11-20'],
            ['billing_id' => 2, 'branch_idx' => 10, 'client_idx' => 5, 'receivable_idx' => null, 'order_total_amount' => 200, 'order_date' => '2026-11-21'],
            ['billing_id' => 3, 'branch_idx' => 10, 'client_idx' => 5, 'receivable_idx' => 1, 'order_total_amount' => 300, 'order_date' => '2026-11-21'],
            ['billing_id' => 4, 'branch_idx' => 20, 'client_idx' => 5, 'receivable_idx' => 0, 'order_total_amount' => 400, 'order_date' => '2026-11-21'],
            ['billing_id' => 5, 'branch_idx' => 10, 'client_idx' => 5, 'receivable_idx' => 0, 'order_total_amount' => 500, 'order_date' => '2026-11-21', 'deleted_at' => now()],
        ];
        DB::table('teves_billing_table')->insert(array_map(function ($row) {
            return array_merge(['deleted_at' => null], $row);
        }, $bills));
        $receivables = [
            ['receivable_id' => 1, 'company_header' => 10, 'client_idx' => 5, 'receivable_amount' => 300, 'receivable_remaining_balance' => 250, 'billing_date' => '2026-11-21'],
            ['receivable_id' => 2, 'company_header' => 10, 'client_idx' => 5, 'receivable_amount' => 200, 'receivable_remaining_balance' => 0, 'billing_date' => '2026-11-21'],
            ['receivable_id' => 3, 'company_header' => 10, 'client_idx' => 5, 'receivable_amount' => 80, 'receivable_remaining_balance' => 60, 'billing_date' => '2026-11-21'],
            ['receivable_id' => 4, 'company_header' => 20, 'client_idx' => 5, 'receivable_amount' => 500, 'receivable_remaining_balance' => 500, 'billing_date' => '2026-11-21'],
            ['receivable_id' => 5, 'company_header' => 10, 'client_idx' => 5, 'receivable_amount' => 900, 'receivable_remaining_balance' => 900, 'billing_date' => '2026-11-21', 'deleted_at' => now()],
        ];
        DB::table('teves_receivable_table')->insert(array_map(function ($row) {
            return array_merge(['deleted_at' => null], $row);
        }, $receivables));
        for ($id = 1; $id <= 7; $id++) {
            DB::table('reminders')->insert(['reminder_id' => $id, 'reminders_title' => "Current $id", 'reminders_content' => 'Update', 'reminder_date' => now()->subDays($id)]);
        }
        DB::table('reminders')->insert(['reminder_id' => 8, 'reminders_title' => 'Older notice', 'reminders_content' => 'Archived automatically', 'reminder_date' => now()->subDays(31)]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function asUser(int $id): self
    {
        return $this->withSession(['loginID' => $id, 'UserType' => [1 => 'SUAdmin', 2 => 'Accounting_Staff', 3 => 'Encoder'][$id]]);
    }

    public function test_collectible_totals_separate_unlinked_billing_and_open_receivables(): void
    {
        $overview = new CollectiblesOverview();
        $all = $overview->snapshot(User::where('user_id', 1)->first(), null);
        $this->assertSame(700.0, $all['for_billing_amount']);
        $this->assertSame(810.0, $all['open_receivables_amount']);
        $this->assertSame(1510.0, $all['total_amount']);
        $this->assertSame(3, $all['for_billing_count']);
        $this->assertSame(3, $all['open_receivables_count']);

        $limited = $overview->snapshot(User::where('user_id', 2)->first(), null);
        $this->assertSame(300.0, $limited['for_billing_amount']);
        $this->assertSame(310.0, $limited['open_receivables_amount']);
        $this->assertCount(1, $limited['branch_rows']);
        $this->assertSame(1, $limited['billing_rows']->total());
        $this->assertSame(1, $limited['receivable_rows']->total());
    }

    public function test_collectibles_page_enforces_role_and_branch_access(): void
    {
        $this->asUser(3)->get('/collectibles')->assertForbidden();
        $this->asUser(2)->get('/collectibles?branch=20')->assertSessionHasErrors('branch');
        $this->asUser(2)->get('/collectibles?branch=10')->assertOk()->assertSee('Collectibles Overview')->assertSee('610.00');
    }

    public function test_collectibles_pagination_uses_compact_bootstrap_controls(): void
    {
        for ($id = 6; $id <= 13; $id++) {
            DB::table('teves_client_table')->insert(['client_id' => $id, 'client_name' => "Client $id"]);
            DB::table('teves_billing_table')->insert([
                'billing_id' => $id, 'branch_idx' => 10, 'client_idx' => $id,
                'receivable_idx' => 0, 'order_total_amount' => 10, 'order_date' => '2026-11-20',
            ]);
            DB::table('teves_receivable_table')->insert([
                'receivable_id' => $id, 'company_header' => 10, 'client_idx' => $id,
                'receivable_amount' => 10, 'receivable_remaining_balance' => 10, 'billing_date' => '2026-11-20',
            ]);
        }

        $html = $this->asUser(1)->get('/collectibles')->assertOk()->getContent();
        $this->assertSame(2, substr_count($html, 'class="pagination"'));
        $this->assertStringNotContainsString('<svg', $html);
        $this->assertStringContainsString('tab=billing', $html);
        $this->assertStringContainsString('tab=receivables', $html);

        $receivablesTab = $this->asUser(1)->get('/collectibles?tab=receivables')->assertOk()->getContent();
        $this->assertStringContainsString('class="co-panel tab-pane fade show active" id="co-receivables-panel"', $receivablesTab);
        $this->assertStringNotContainsString('class="co-panel tab-pane fade show active" id="co-billing-panel"', $receivablesTab);

        $branchesTab = $this->asUser(1)->get('/collectibles?tab=branches')->assertOk()->getContent();
        $this->assertStringContainsString('class="co-panel co-branch-panel tab-pane fade show active" id="co-branches-panel"', $branchesTab);
        $this->assertStringContainsString('name="tab" id="co-active-tab" value="branches"', $branchesTab);
    }

    public function test_notification_feed_is_short_and_old_reminders_are_archived(): void
    {
        $this->asUser(1)->getJson('/notifications/reminders')->assertOk()
            ->assertJsonCount(5, 'reminders')->assertJsonPath('unread', 7)
            ->assertJsonPath('finance.for_billing', 3)->assertJsonPath('finance.open_receivables', 3);
        $this->asUser(3)->getJson('/notifications/reminders')->assertOk()->assertJsonPath('finance', null);
        $this->asUser(1)->get('/notifications?tab=archive')->assertOk()->assertSee('Older notice')->assertDontSee('Current 1');
    }

    public function test_manual_archive_only_affects_current_user(): void
    {
        $this->asUser(1)->postJson('/notifications/reminders/1/archive')->assertOk();
        $this->assertDatabaseHas('reminder_user_status', ['reminder_id' => 1, 'user_id' => 1, 'is_done' => 1, 'is_read' => 1]);
        $this->asUser(1)->getJson('/notifications/reminders')->assertJsonPath('unread', 6);
        $this->asUser(2)->getJson('/notifications/reminders')->assertJsonPath('unread', 7);
        $this->asUser(1)->get('/notifications?tab=archive')->assertOk()->assertSee('Current 1');
    }
}
