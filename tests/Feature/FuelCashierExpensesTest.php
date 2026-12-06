<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FuelCashierExpensesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'fuel_expenses_test', 'database.connections.fuel_expenses_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ], 'session.driver' => 'array', 'activitylog.enabled' => false]);

        Schema::create('user_tb', function (Blueprint $table) {
            $table->integer('user_id')->primary();
            $table->string('user_branch_access_type');
        });
        Schema::create('teves_user_branch_access', function (Blueprint $table) {
            $table->integer('user_idx');
            $table->integer('branch_idx');
        });
        Schema::create('teves_cashiers_report', function (Blueprint $table) {
            $table->integer('cashiers_report_id')->primary();
            $table->string('cashier_report_type');
            $table->integer('teves_branch');
            $table->softDeletes();
            foreach (['fuel_sales', 'other_sales', 'cash_transaction', 'cash_on_hand', 'cash_drop',
                'discount', 'cashout_other', 'theoretical_sales', 'non_cash_payment',
                'total_cash_sales', 'total_sales', 'short_over'] as $column) {
                $table->decimal($column, 15, 2)->nullable();
            }
        });
        foreach (['teves_cashiers_report_p1', 'teves_cashiers_report_p2'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->integer('cashiers_report_id');
                $table->decimal('order_total_amount', 15, 2);
            });
        }
        Schema::create('teves_cashiers_report_p3', function (Blueprint $table) {
            $table->integer('cashiers_report_id');
            $table->string('miscellaneous_items_type');
            $table->decimal('order_total_amount', 15, 2);
            $table->softDeletes();
        });
        Schema::create('teves_cashiers_report_p4', function (Blueprint $table) {
            $table->integer('cashiers_report_id');
            $table->decimal('amount_p4', 15, 2);
        });
        Schema::create('teves_cashiers_report_p5', function (Blueprint $table) {
            $table->integer('cashiers_report_id');
            foreach (['one_thousand_deno', 'five_hundred_deno', 'two_hundred_deno',
                'one_hundred_deno', 'fifty_deno', 'twenty_deno', 'ten_deno', 'five_deno',
                'one_deno', 'twenty_five_cent_deno', 'cash_drop'] as $column) {
                $table->decimal($column, 15, 2)->default(0);
            }
        });
        Schema::create('teves_cashiers_report_p8', function (Blueprint $table) {
            $table->integer('cashiers_report_idx');
            $table->decimal('payment_amount', 15, 2);
        });
        Schema::create('teves_client_table', function (Blueprint $table) {
            $table->integer('client_id')->primary();
            $table->string('client_name');
        });
        Schema::create('teves_product_table', function (Blueprint $table) {
            $table->integer('product_id')->primary();
            $table->string('product_name');
            $table->string('product_unit_measurement')->nullable();
            $table->decimal('product_price', 12, 2);
        });

        (require base_path('database/migrations/2026_11_29_000001_create_teves_cashiers_report_fuel_expenses_table.php'))->up();
        DB::table('user_tb')->insert([
            ['user_id' => 1, 'user_branch_access_type' => 'ALL'],
            ['user_id' => 2, 'user_branch_access_type' => 'BYBRANCH'],
        ]);
        DB::table('teves_user_branch_access')->insert(['user_idx' => 2, 'branch_idx' => 10]);
        DB::table('teves_cashiers_report')->insert([
            ['cashiers_report_id' => 10, 'cashier_report_type' => 'FUEL', 'teves_branch' => 10],
            ['cashiers_report_id' => 20, 'cashier_report_type' => 'FUEL', 'teves_branch' => 20],
            ['cashiers_report_id' => 30, 'cashier_report_type' => 'LPG', 'teves_branch' => 10],
        ]);
        DB::table('teves_client_table')->insert(['client_id' => 5, 'client_name' => 'Client']);
        DB::table('teves_product_table')->insert(['product_id' => 7, 'product_name' => 'Item', 'product_price' => 25]);
    }

    public function test_fuel_expense_crud_and_product_amount_are_scoped_to_fuel_report(): void
    {
        $this->withoutMiddleware()->withSession(['loginID' => 1]);
        $this->postJson(route('SaveFuelExpense'), [
            'cashiers_report_id' => 30, 'expense_type' => 'OPEX', 'amount' => 50,
        ])->assertNotFound();

        $this->postJson(route('SaveFuelExpense'), [
            'cashiers_report_id' => 10, 'expense_type' => 'OPEX', 'client_idx' => 5,
            'product_idx' => 7, 'order_quantity' => 3, 'amount' => 1,
        ])->assertOk()->assertJsonPath('data.amount', 75);
        $this->postJson(route('SaveFuelExpense'), [
            'cashiers_report_id' => 10, 'expense_type' => 'NON-OPEX', 'purpose' => 'Repair',
            'item_description' => 'Pump repair', 'amount' => 120,
        ])->assertOk();
        $this->postJson(route('GetFuelExpensesList'), ['CashiersReportId' => 10])
            ->assertOk()->assertJsonCount(2);

        $this->postJson(route('UpdateFuelExpense'), [
            'cashiers_report_fuel_expenses_id' => 1, 'cashiers_report_id' => 20,
            'expense_type' => 'OPEX', 'amount' => 10,
        ])->assertNotFound();
        $this->postJson(route('UpdateFuelExpense'), [
            'cashiers_report_fuel_expenses_id' => 2, 'cashiers_report_id' => 10,
            'expense_type' => 'NON-OPEX', 'amount' => 150,
        ])->assertOk();
        $this->postJson(route('DeleteFuelExpense'), ['cashiers_report_fuel_expenses_id' => 2])->assertOk();
        $this->postJson(route('GetFuelExpensesList'), ['CashiersReportId' => 10])
            ->assertOk()->assertJsonCount(1);
    }

    public function test_branch_access_is_enforced_for_fuel_expenses(): void
    {
        $this->withoutMiddleware()->withSession(['loginID' => 2]);
        $this->postJson(route('SaveFuelExpense'), [
            'cashiers_report_id' => 20, 'expense_type' => 'OPEX', 'amount' => 50,
        ])->assertForbidden();
        $this->postJson(route('GetFuelExpensesList'), ['CashiersReportId' => 20])->assertForbidden();
        $this->postJson(route('SaveFuelExpense'), [
            'cashiers_report_id' => 10, 'expense_type' => 'OPEX', 'amount' => 50,
        ])->assertOk();
    }

    public function test_fuel_expenses_reduce_theoretical_sales_once(): void
    {
        DB::table('teves_cashiers_report_p1')->insert(['cashiers_report_id' => 10, 'order_total_amount' => 100]);
        DB::table('teves_cashiers_report_p2')->insert(['cashiers_report_id' => 10, 'order_total_amount' => 25]);
        DB::table('teves_cashiers_report_p3')->insert([
            'cashiers_report_id' => 10, 'miscellaneous_items_type' => 'CASHOUT', 'order_total_amount' => 5,
        ]);
        DB::table('teves_cashiers_report_p5')->insert(['cashiers_report_id' => 10, 'one_hundred_deno' => 1]);
        DB::table('teves_cashiers_report_fuel_expenses')->insert([
            'cashiers_report_id' => 10, 'expense_type' => 'OPEX', 'amount' => 10,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->withoutMiddleware()->withSession(['loginID' => 1])
            ->postJson(route('CashiersReportUpdateSummary'), ['CashiersReportId' => 10])
            ->assertOk()->assertJsonPath('fuel_expenses_total', 10)
            ->assertJsonPath('cashout_other', 15)
            ->assertJsonPath('theoretical_sales', 110);
        $this->assertSame(110.0, (float) DB::table('teves_cashiers_report')->where('cashiers_report_id', 10)->value('theoretical_sales'));
    }
}
