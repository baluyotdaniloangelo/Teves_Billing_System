<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\BillingTransactionController;
use App\Http\Controllers\SOBillingTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductTankController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReceivablesController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\SalesOrderDeliveryController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseOrderDeliveryController;
use App\Http\Controllers\CashiersReportController;
use App\Http\Controllers\CashiersReport_Dipstick_Inventory_Controller;
use App\Http\Controllers\CashiersReportDipstickInventoryController;
use App\Http\Controllers\CashiersReport_Payment_Controller;
use App\Http\Controllers\CashDepositPageController;
use App\Http\Controllers\CollectiblesOverviewController;
use App\Http\Controllers\NotificationCenterController;
use App\Http\Controllers\NotificationPopupSettingsController;
use App\Http\Controllers\LoginReminderPopupController;
use App\Http\Controllers\UserBranchAccessController;
use App\Http\Controllers\SalesSummaryController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\UserProductAccessController;

use App\Http\Controllers\SMSBlastController;
use App\Http\Controllers\CashiersReportLPGController;

use App\Services\SmsService;

Route::get('/sms_blast', [SMSBlastController::class,'sms_blast'])->name('sms_blast')->middleware('isLoggedIn');
Route::get('/sms_blast/campaigns/{campaignId}', [SMSBlastController::class, 'campaign_details'])->name('sms_campaign_details')->where('campaignId', '[0-9]+')->middleware('isLoggedIn');
Route::post('/send_sms_blast', [SMSBlastController::class,'send_sms_blast'])->name('send_sms_blast')->middleware('isLoggedIn');
Route::get('/sms_blast/recipient-count', [SMSBlastController::class,'recipient_count'])->name('sms_recipient_count')->middleware('isLoggedIn');
Route::get('/sms_blast/clients', [SMSBlastController::class,'search_clients'])->name('sms_client_search')->middleware('isLoggedIn');
Route::post('/sms_blast/templates', [\App\Http\Controllers\SMSTemplateController::class, 'store'])->name('sms_templates.store')->middleware('isLoggedIn');
Route::put('/sms_blast/templates/{key}', [\App\Http\Controllers\SMSTemplateController::class, 'update'])->name('sms_templates.update')->middleware('isLoggedIn');
Route::patch('/sms_blast/templates/{key}/status', [\App\Http\Controllers\SMSTemplateController::class, 'status'])->name('sms_templates.status')->middleware('isLoggedIn');

use App\Http\Controllers\CashiersReportFuelSalesController;
use App\Http\Controllers\CashiersReportLubeAndCarCareController;
use App\Http\Controllers\CashiersReportMiscellaneousItemsController;

Route::get('/test-itexmo', function (SmsService $sms) {
 
    return $sms->send(
        '09266213790',
        'Test SMS from Laravel ITEXMO'
    );

});

Route::get('/test-itexmo-query', function () {

    $response = Http::post(
        'https://api.itexmo.com/api/query',
        [
            'Email'    => env('ITEXMO_EMAIL'),
            'Password' => env('ITEXMO_PASSWORD'),
            'ApiCode'  => env('ITEXMO_API_CODE'),
            'Action'   => 'ApiCodeInfo',
        ]
    );

    return [
        'status' => $response->status(),
        'body'   => $response->json(),
    ];
});


Route::get('/test-env', function () {
   dd([
        'APP_NAME' => env('APP_NAME'),
        'APP_ENV' => env('APP_ENV'),
        'Email' => config('services.itexmo.email'),
		'Password' => config('services.itexmo.password'),
		'ApiCode' => config('services.itexmo.api_code'),
		'SenderId' => config('services.itexmo.sender_id'),
    ]);
});

/*June 19, 2025*/
use App\Http\Controllers\ProductPricePerSellerController;
/*June 29, 2025*/
use App\Http\Controllers\ProductSellingPriceController;


/*Daily Sales - March 6, 2025*/
use App\Http\Controllers\DailySalesReportController;
/*Sales Report - August 21, 2025*/
use App\Http\Controllers\SalesReportController;

/*Non Cash Report - January 25, 2025*/
use App\Http\Controllers\CashReportController;

/*September 20 2025*/
use App\Http\Controllers\ProductPumpController;

/*March 29 2026*/
use App\Http\Controllers\DashboardController;

/* April 19, 2026*/
use App\Http\Controllers\ReminderController;

use App\Http\Controllers\SalesAgentController;

Route::get('/test-infobip', function () {

    $response = Http::withHeaders([
        'Authorization' => 'App ' . env('INFOBIP_API_KEY'),
        'Content-Type' => 'application/json',
        'Accept' => 'application/json',
    ])->post(
        env('INFOBIP_BASE_URL') . '/sms/2/text/advanced',
        [
            'messages' => [
                [
                    'from' => env('INFOBIP_SENDER', 'InfoSMS'),
                    'destinations' => [
                        [
                            'to' => '+639764458063'
                        ]
                    ],
                    'text' => 'Laravel Infobip SMS test from Hostinger VPS'
                ]
            ]
        ]
    );

    return [
        'status' => $response->status(),
        'body' => $response->json(),
    ];
});

/*Load Supplier List*/
Route::get('/reminder', [ReminderController::class,'reminder'])->name('reminder')->middleware('isLoggedIn');
Route::get('reminder/list', [ReminderController::class, 'getReminderList'])->name('getReminderList')->middleware('isLoggedIn');
/*Create Product*/
Route::post('/create_reminder_post', [ReminderController::class,'create_reminder_post'])->name('create_reminder_post')->middleware('isLoggedIn');
/*GET Product Info*/
Route::post('/reminder_info', [ReminderController::class, 'reminder_info'])->name('reminder_info')->middleware('isLoggedIn');
/*Update Product*/
Route::post('/update_reminder_post', [ReminderController::class,'update_reminder_post'])->name('update_reminder_post')->middleware('isLoggedIn');
/*Confirm Delete Product*/
Route::post('/delete_reminder_confirmed', [ReminderController::class, 'delete_reminder_confirmed'])->name('delete_reminder_confirmed')->middleware('isLoggedIn');

Route::get('/notifications/reminders', [NotificationCenterController::class, 'feed'])->name('getTopReminders')->middleware('isLoggedIn');
Route::get('/notifications', [NotificationCenterController::class, 'index'])->name('notifications.index')->middleware('isLoggedIn');
Route::get('/notifications/popup-settings', [NotificationPopupSettingsController::class, 'edit'])->name('notifications.popup-settings')->middleware('isLoggedIn');
Route::post('/notifications/popup-settings', [NotificationPopupSettingsController::class, 'update'])->name('notifications.popup-settings.update')->middleware('isLoggedIn');
Route::get('/notifications/login-popup/check', [LoginReminderPopupController::class, 'check'])->name('notifications.login-popup.check')->middleware('isLoggedIn');
Route::post('/notifications/reminders/{reminderId}/archive', [NotificationCenterController::class, 'archive'])->name('notifications.reminders.archive')->middleware('isLoggedIn');
Route::post('/mark_as_read', [ReminderController::class, 'markAsRead'])->name('mark_as_read')->middleware('isLoggedIn');

//Route::get('/notifications/reminders', [ReminderController::class, 'getTopReminders']);

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*SAMPLE EXCEL
Route::get('/sample1', [CAMRSampleExcel::class,'sample1'])->name('site')->middleware('isLoggedIn');
*/

/*Login Page*/
//Route::get('/',[UserAuthController::class,'login']);
Route::get('/',[UserAuthController::class,'login'])->middleware('alreadyLoggedIn');
Route::post('login-user', [UserAuthController::class,'loginUser'])->name('login-user');
/*Logout*/
Route::get('logout', [UserAuthController::class,'logout']);

/*Reset Password - Unable to Login*/
Route::get('/passwordreset',[UserAuthController::class,'passwordreset'])->name('passwordreset');
Route::post('/reset-password', [EmailController::class, 'sendTemporaryPasswordtoEmail'])->name('sendTemporaryPasswordtoEmail');

/*Load Billing Transaction*/
Route::get('/dashboard', [DashboardController::class,'dashboard'])->name('dashboard')->middleware('isLoggedIn');
Route::post('/dashboard', [DashboardController::class,'dashboard'])->name('dashboard.filter')->middleware('isLoggedIn');
Route::get('/sales_receivables_dashboard', [DashboardController::class, 'salesReceivables'])->name('sales_receivables_dashboard')->middleware('isLoggedIn');
Route::get('/collectibles', [CollectiblesOverviewController::class, 'index'])->name('collectibles.index')->middleware('isLoggedIn');
Route::post('/sales_receivables_dashboard', [DashboardController::class, 'salesReceivables'])->name('sales_receivables_dashboard.filter')->middleware('isLoggedIn');
Route::get('/fuel_sales_volume_dashboard', [DashboardController::class, 'fuelSalesVolume'])->name('fuel_sales_volume_dashboard')->middleware('isLoggedIn');
Route::post('/fuel_sales_volume_dashboard', [DashboardController::class, 'fuelSalesVolume'])->name('fuel_sales_volume_dashboard.filter')->middleware('isLoggedIn');
Route::get('/procurement_expenses_dashboard', [DashboardController::class, 'procurementExpenses'])->name('procurement_expenses_dashboard')->middleware('isLoggedIn');
Route::post('/procurement_expenses_dashboard', [DashboardController::class, 'procurementExpenses'])->name('procurement_expenses_dashboard.filter')->middleware('isLoggedIn');


/*Load Billing Transaction*/
Route::get('/billing', [BillingTransactionController::class,'billing'])->name('billing')->middleware('isLoggedIn');

Route::get('billing/list', [BillingTransactionController::class, 'getBillingTransactionList'])->name('getBillingTransactionList')->middleware('isLoggedIn');

/*Billed Item to MAnually Generated*/
Route::get('billing/billed_list', [BillingTransactionController::class, 'getBillingTransactionList_Billed'])->name('getBillingTransactionList_Billed')->middleware('isLoggedIn');
/*Unbilled Item to MAnually Generated*/
Route::get('billing/unbilled_list', [BillingTransactionController::class, 'getBillingTransactionList_Unbilled'])->name('getBillingTransactionList_Unbilled')->middleware('isLoggedIn');
/*Unbilled Per Client*/
Route::get('billing/unbilled_client', [BillingTransactionController::class, 'getUnbilledClients'])->name('getUnbilledClients')->middleware('isLoggedIn');
Route::post('/update_bill_post', [BillingTransactionController::class,'update_bill_post'])->name('update_bill_post')->middleware('isLoggedIn');

/*FOR SO Billing*/
Route::get('/create_so_billing', [SOBillingTransactionController::class,'create_so_billing'])->name('create_so_billing')->middleware('isLoggedIn');
/*Create SO*/
Route::get('/so', [SOBillingTransactionController::class,'so'])->name('so')->middleware('isLoggedIn');
Route::get('so/list', [SOBillingTransactionController::class, 'getSOBillingTransactionList'])->name('getSOBillingTransactionList')->middleware('isLoggedIn');
Route::post('/so_info', [SOBillingTransactionController::class, 'so_info'])->name('so_info')->middleware('isLoggedIn');
Route::post('/delete_so_confirmed', [SOBillingTransactionController::class, 'delete_so_confirmed'])->name('delete_so_confirmed')->middleware('isLoggedIn');
Route::post('/create_so_post', [SOBillingTransactionController::class,'create_so_post'])->name('CreateSOPost')->middleware('isLoggedIn');
Route::post('/update_so_post', [SOBillingTransactionController::class,'update_so_post'])->name('UpdateSOPost')->middleware('isLoggedIn');
Route::get('/so_add_product/{id}', [SOBillingTransactionController::class, 'so_add_product'])->name('so_add_product')->middleware('isLoggedIn');
Route::post('/so_add_product_post', [SOBillingTransactionController::class,'so_add_product_post'])->name('SOAddProductPost')->middleware('isLoggedIn');
Route::post('/get_so_product', [SOBillingTransactionController::class,'get_so_product'])->name('GetSoProduct')->middleware('isLoggedIn');
Route::post('/so_update_product_post', [SOBillingTransactionController::class,'so_update_product_post'])->name('SOUpdateProductPost')->middleware('isLoggedIn');
Route::post('/so_product/create', [SOBillingTransactionController::class, 'create_so_product_from_list'])->name('so_product_create_from_list')->middleware('isLoggedIn');
Route::post('/so_product/update', [SOBillingTransactionController::class, 'update_so_product_from_list'])->name('so_product_update_from_list')->middleware('isLoggedIn');
Route::post('/so_product/delete', [SOBillingTransactionController::class, 'delete_so_product_from_list'])->name('so_product_delete_from_list')->middleware('isLoggedIn');
Route::post('/so_information/update', [SOBillingTransactionController::class, 'update_so_information_from_list'])->name('so_information_update_from_list')->middleware('isLoggedIn');
/*GET SO Product Info*/
Route::post('/bill_info', [SOBillingTransactionController::class, 'bill_info'])->name('bill_info')->middleware('isLoggedIn');
/*Confirm Delete SO Product Info*/
Route::post('/delete_bill_confirmed', [SOBillingTransactionController::class, 'delete_bill_confirmed'])->name('delete_bill_confirmed')->middleware('isLoggedIn');


/*Dev Date Nov 30 2022*/
/*Load Product List*/
Route::get('/product', [ProductController::class,'product'])->name('product')->middleware('isLoggedIn');
Route::get('/product-price/lookup', [ProductController::class, 'product_price_lookup'])->name('product_price_lookup');
Route::get('product/list', [ProductController::class, 'getProductList'])->name('getProductList')->middleware('isLoggedIn');
Route::get('product/unassigned-list', [ProductController::class, 'getUnassignedProductList'])->name('getUnassignedProductList')->middleware('isLoggedIn');
Route::get('product/main-variants', [ProductController::class, 'getMainProductVariants'])->name('getMainProductVariants')->middleware('isLoggedIn');
Route::get('product/main-options', [ProductController::class, 'getMainProductOptions'])->name('getMainProductOptions')->middleware('isLoggedIn');
Route::post('/create_product_main_post', [ProductController::class, 'create_product_main_post'])->name('create_product_main_post')->middleware('isLoggedIn');
Route::post('/update_product_main_post', [ProductController::class, 'update_product_main_post'])->name('update_product_main_post')->middleware('isLoggedIn');
Route::post('/delete_product_main_confirmed', [ProductController::class, 'delete_product_main_confirmed'])->name('delete_product_main_confirmed')->middleware('isLoggedIn');
Route::post('/assign_product_variant', [ProductController::class, 'assign_product_variant'])->name('assign_product_variant')->middleware('isLoggedIn');
Route::post('/unlink_product_variant', [ProductController::class, 'unlink_product_variant'])->name('unlink_product_variant')->middleware('isLoggedIn');
/*Create Product*/
Route::post('/create_product_post', [ProductController::class,'create_product_post'])->name('create_product_post')->middleware('isLoggedIn');
/*GET Product Info*/
Route::post('/product_info', [ProductController::class, 'product_info'])->name('product_info')->middleware('isLoggedIn');
Route::get('/product_component_options', [ProductController::class, 'product_component_options'])->name('product_component_options')->middleware('isLoggedIn');
Route::post('/product_components_save', [ProductController::class, 'product_components_save'])->name('product_components_save')->middleware('isLoggedIn');
/*Update Product*/
Route::post('/update_product_post', [ProductController::class,'update_product_post'])->name('update_product_post')->middleware('isLoggedIn');
/*Confirm Delete Product*/
Route::post('/delete_product_confirmed', [ProductController::class, 'delete_product_confirmed'])->name('delete_product_confirmed')->middleware('isLoggedIn');
/*Load Product Pricing Per Branch 01-02-2023*/
Route::post('/get_product_pricing_per_branch', [ProductController::class,'get_product_pricing_per_branch'])->name('ProductPricingPerBranch')->middleware('isLoggedIn');
Route::post('/get_product_pricing_per_branch_history', [ProductController::class,'get_product_pricing_per_branch_history'])->name('ProductPricingPerBranchHistory')->middleware('isLoggedIn');

/*Load Product Pricing Per Branch per Billing 01-09-2023*/
Route::post('/get_product_list_pricing_per_branch', [ProductController::class,'get_product_list_pricing_per_branch'])->name('ProductListPricingPerBranch')->middleware('isLoggedIn');

Route::post('/product_price_per_branch_info', [ProductController::class, 'product_price_per_branch_info'])->name('product_price_per_branch_info')->middleware('isLoggedIn');

Route::post('/update_product_price_per_branch_post', [ProductController::class, 'update_product_price_per_branch_post'])->name('update_product_price_per_branch_post')->middleware('isLoggedIn');

/**/
Route::get('/update_product_information', [ProductController::class, 'update_product_information'])->name('update_product_information')->middleware('isLoggedIn');
/*Product Tank*/
Route::post('/get_product_tank', [ProductTankController::class,'get_product_tank'])->name('ProductTank')->middleware('isLoggedIn');
/*Product Tank per Branch*/
Route::post('/get_product_tank_per_branch', [ProductTankController::class,'get_product_tank_per_branch'])->name('ProductTankPerBranch')->middleware('isLoggedIn');
/*Create Product Tank*/
Route::post('/create_tank_post', [ProductTankController::class,'create_tank_post'])->name('create_tank_post')->middleware('isLoggedIn');
/* Product Tank Info*/
Route::post('/product_tank_info', [ProductTankController::class, 'product_tank_info'])->name('product_tank_info')->middleware('isLoggedIn');
/*Update Product Tank*/
Route::post('/update_tank_post', [ProductTankController::class,'update_tank_post'])->name('update_tank_post')->middleware('isLoggedIn');

Route::post('/delete_product_tank_confirmed', [ProductTankController::class, 'delete_product_tank_confirmed'])->name('delete_product_tank_confirmed')->middleware('isLoggedIn');

/*Dev Date Nov 30 2022*/
/*Load Client List*/
Route::get('/client', [ClientController::class,'client'])->name('client')->middleware('isLoggedIn');
Route::get('client/list', [ClientController::class, 'getClientList'])->name('getClientList')->middleware('isLoggedIn');
/*Create Product*/
Route::post('/create_client_post', [ClientController::class,'create_client_post'])->name('create_client_post')->middleware('isLoggedIn');
/*GET Product Info*/
Route::post('/client_info', [ClientController::class, 'client_info'])->name('client_info')->middleware('isLoggedIn');
/*Update Product*/
Route::post('/update_client_post', [ClientController::class,'update_client_post'])->name('update_client_post')->middleware('isLoggedIn');
/*Confirm Delete Product*/
Route::post('/delete_client_confirmed', [ClientController::class, 'delete_client_confirmed'])->name('delete_client_confirmed')->middleware('isLoggedIn');

/*Dev Date June 7 2026*/
/*Load Sales Agent List*/
Route::get('/salesagent', [SalesAgentController::class,'salesagent'])->name('salesagent')->middleware('isLoggedIn');
Route::get('salesagent/list', [SalesAgentController::class, 'getSalesAgentList'])->name('getSalesAgentList')->middleware('isLoggedIn');
Route::post('/create_sales_agent_post', [SalesAgentController::class,'create_sales_agent_post'])->name('create_sales_agent_post')->middleware('isLoggedIn');
Route::post('/sales_agent_info', [SalesAgentController::class, 'sales_agent_info'])->name('sales_agent_info')->middleware('isLoggedIn');
Route::post('/update_sales_agent_post', [SalesAgentController::class,'update_sales_agent_post'])->name('update_SalesAgent_post')->middleware('isLoggedIn');
Route::post('/delete_sales_agent_confirmed', [SalesAgentController::class, 'delete_sales_agent_confirmed'])->name('delete_sales_agent_confirmed')->middleware('isLoggedIn');

/*Load Billing Report History Interface*/
Route::get('/billing_history', [ReportController::class,'billing_history'])->name('report')->middleware('isLoggedIn');
/*Generate via Web Page View - For receivable*/
Route::post('/generate_report_recievable', [ReportController::class,'generate_report_recievable'])->name('generate_report_recievable')->middleware('isLoggedIn');
/*Generate via Web Page View - For receivable*/
Route::post('/generate_report_recievable_after_saved', [ReportController::class,'generate_report_recievable_after_saved'])->name('generate_report_recievable_after_saved')->middleware('isLoggedIn');


/*Load SOA Summary Report History Interface*/
Route::get('/soa_summary_history', [ReportController::class,'soa_summary_history'])->name('soa_summary_history')->middleware('isLoggedIn');
/*Generate via Web Page View - For receivable*/
Route::post('/generate_soa_summary', [ReportController::class,'generate_soa_summary_12012025'])->name('generate_soa_summary')->middleware('isLoggedIn');
/*Generate via Web Page View - For receivable*/
Route::get('/generate_soa_summary_pdf', [ReportController::class,'generate_soa_summary_pdf'])->name('generate_soa_summary_pdf')->middleware('isLoggedIn');

Route::get('/generate_soa_summary_pdf_v_762025', [ReportController::class,'generate_soa_summary_pdf_v_762025'])->name('generate_soa_summary_pdf_v_762025')->middleware('isLoggedIn');
Route::get('/generate_soa_summary_pdf_v_11192025', [ReportController::class,'generate_soa_summary_pdf_v_11192025'])->name('generate_soa_summary_pdf_v_11192025')->middleware('isLoggedIn');

/*Daily Sales Reports*/
Route::get('/daily_sales', [DailySalesReportController::class,'daily_sales_page'])->name('daily_sales')->middleware('isLoggedIn');
Route::post('/generate_daily_sales', [DailySalesReportController::class,'generate_daily_sales_new'])->name('generate_daily_sales')->middleware('isLoggedIn');
Route::get('/generate_daily_sales_report_pdf', [DailySalesReportController::class,'generate_daily_sales_report_pdf_new'])->name('generate_daily_sales_report_pdf')->middleware('isLoggedIn');

/*Generate via Web Page View*/
Route::post('/generate_report', [ReportController::class,'generate_report'])->name('generate_report')->middleware('isLoggedIn');
/*Download Directly via Excel*/
Route::get('/generate_report_excel', [ReportController::class,'generate_report_excel'])->name('generate_report_excel')->middleware('isLoggedIn');
/*Download via PDF*/
Route::get('/generate_report_pdf', [ReportController::class,'generate_report_pdf'])->name('generate_report_pdf')->middleware('isLoggedIn');

/*Download via PDF*/
Route::get('/generate_receivable_covered_bill_pdf', [ReportController::class,'generate_receivable_covered_bill_pdf'])->name('generate_receivable_covered_bill_pdf')->middleware('isLoggedIn');

/*Load User Account List for Admin Only*/
Route::get('/user', [UserController::class,'user'])->name('user')->middleware('isLoggedIn');
Route::post('/user/presence/heartbeat', [\App\Http\Controllers\UserPresenceController::class, 'heartbeat'])->name('user.presence.heartbeat')->middleware('isLoggedIn');
Route::get('/user/presence/online', [\App\Http\Controllers\UserPresenceController::class, 'online'])->name('user.presence.online')->middleware('isLoggedIn');
Route::get('/user/activity', [\App\Http\Controllers\UserActivityController::class, 'index'])->name('user.activity')->middleware('isLoggedIn');
Route::get('/user/activity/list', [\App\Http\Controllers\UserActivityController::class, 'listing'])->name('user.activity.list')->middleware('isLoggedIn');
Route::get('/user/activity/{activityId}', [\App\Http\Controllers\UserActivityController::class, 'detail'])->whereNumber('activityId')->name('user.activity.detail')->middleware('isLoggedIn');
/*Get List of User*/
Route::post('user_list', [UserController::class, 'getUserList'])->name('UserList')->middleware('isLoggedIn');
/*Create User*/
Route::post('/create_user_post', [UserController::class,'create_user_post'])->name('create_user_post')->middleware('isLoggedIn');

/*GET User Info*/
Route::post('/user_info', [UserController::class, 'user_info'])->name('user_info')->middleware('isLoggedIn');
/*Update User*/
Route::post('/update_user_post', [UserController::class,'update_user_post'])->name('update_user_post')->middleware('isLoggedIn');
/*Confirm Delete Switch*/
Route::post('/delete_user_confirmed', [UserController::class, 'delete_user_confirmed'])->name('delete_user_confirmed')->middleware('isLoggedIn');
/*Update User Account*/
Route::post('/user_account_post', [UserController::class,'user_account_post'])->name('user_account_post')->middleware('isLoggedIn');


/*Branch Access*/
Route::get('user_branch_access', [UserBranchAccessController::class, 'getUserBranchAccess'])->name('getUserBranchAccess')->middleware('isLoggedIn');
/*Add Site Access*/
Route::post('/add_user_access_post', [UserBranchAccessController::class,'add_user_access_post'])->name('add_user_access_post')->middleware('isLoggedIn');

/*User Product Access*/
Route::get('user_product_access', [UserProductAccessController::class, 'user_product_access'])->name('getUserProductAccess')->middleware('isLoggedIn');
/*Add Product Access*/
Route::post('/add_user_product_access_post', [UserProductAccessController::class,'add_user_product_access_post'])->name('add_user_product_access_post')->middleware('isLoggedIn');

/*Standalone Cash Deposits*/
Route::get('/cash-deposits', [CashDepositPageController::class, 'index'])->name('cash_deposits.index')->middleware('isLoggedIn');
Route::get('/cash-deposits/{depositId}/photo', [CashDepositPageController::class, 'photo'])->name('cash_deposits.photo')->middleware('isLoggedIn');
Route::post('/cash-deposits', [CashDepositPageController::class, 'store'])->name('cash_deposits.store')->middleware('isLoggedIn');
Route::put('/cash-deposits/{depositId}', [CashDepositPageController::class, 'update'])->name('cash_deposits.update')->middleware('isLoggedIn');
Route::delete('/cash-deposits/{depositId}', [CashDepositPageController::class, 'destroy'])->name('cash_deposits.destroy')->middleware('isLoggedIn');

/*Receivables*/
/*December 17, 2022*/
/*Load Create Receivable Interface June 18, 2023*/
Route::get('/create_recievable', [ReceivablesController::class,'create_recievable'])->name('create_recievable')->middleware('isLoggedIn');
/*Receivables List*/
Route::get('/receivables', [ReceivablesController::class,'receivables'])->name('receivables')->middleware('isLoggedIn');
Route::get('receivables/list_billing', [ReceivablesController::class, 'getReceivablesList_billing'])->name('getReceivablesList_billing')->middleware('isLoggedIn');
Route::get('receivables/list_salesorder', [ReceivablesController::class, 'getReceivablesList_sales_order'])->name('getReceivablesList_sales_order')->middleware('isLoggedIn');
/*GET receivables Info*/
Route::post('/receivable_info', [ReceivablesController::class, 'receivable_info'])->name('receivable_info')->middleware('isLoggedIn');
/*Confirm Delete receivables*/
Route::post('/delete_receivable_confirmed', [ReceivablesController::class, 'delete_receivable_confirmed'])->name('delete_receivable_confirmed')->middleware('isLoggedIn');
/*Create receivables*/
Route::post('/create_receivables_post', [ReceivablesController::class,'create_receivables_post'])->name('create_receivables_post')->middleware('isLoggedIn');
/*Create receivables*/
Route::post('/update_receivables_post', [ReceivablesController::class,'update_receivables_post'])->name('update_receivables_post')->middleware('isLoggedIn');
/*Get Receivables Payment*/
Route::post('/get_receivable_payment_list', [ReceivablesController::class,'get_receivable_payment_list'])->name('get_receivable_payment_list')->middleware('isLoggedIn');
/*Delete Receivables Payment*/
Route::post('/delete_receivable_payment_item', [ReceivablesController::class,'delete_receivable_payment_item'])->name('delete_receivable_payment_item')->middleware('isLoggedIn');
/*Save Receivables Payment*/
Route::post('/save_receivable_payment_post', [ReceivablesController::class,'save_receivable_payment_post'])->name('save_receivable_payment_post')->middleware('isLoggedIn');
/*Save Receivables Payment from Sales Order*/
Route::post('/create_receivables_from_sale_order_post', [ReceivablesController::class,'create_receivables_from_sale_order_post'])->name('create_receivables_from_sale_order_post')->middleware('isLoggedIn');
Route::post('/update_receivables_from_sale_order_post', [ReceivablesController::class,'update_receivables_from_sale_order_post'])->name('update_receivables_from_sale_order_post')->middleware('isLoggedIn');

Route::get('/receivable_from_billing_form', [ReceivablesController::class, 'receivable_from_billing_form'])->name('receivable_from_billing_form')->middleware('isLoggedIn');
Route::post('/billing_to_receivable_product', [ReceivablesController::class,'billing_to_receivable_product'])->name('billing_to_receivable_product')->middleware('isLoggedIn');

Route::post('/billing_receivables_lock_post', [ReceivablesController::class,'billing_receivables_lock_post'])->name('billing_receivables_lock_post')->middleware('isLoggedIn');

/*Sales Order*/
/*January 04, 2023*/
Route::get('/salesorder', [SalesOrderController::class,'salesorder'])->name('salesorder')->middleware('isLoggedIn');
Route::get('salesorder/list', [SalesOrderController::class, 'getSalesOrderList'])->name('getSalesOrderList')->middleware('isLoggedIn');
Route::get('salesorder/list_delivered', [SalesOrderController::class, 'getSalesOrderList_delivered'])->name('getSalesOrderList_delivered')->middleware('isLoggedIn');
Route::get('salesorder/list_quotation', [SalesOrderController::class, 'getSalesOrderList_quotation'])->name('getSalesOrderList_quotation')->middleware('isLoggedIn');
/*GET Sales Order Info*/
Route::post('/sales_order_info', [SalesOrderController::class, 'sales_order_info'])->name('sales_order_info')->middleware('isLoggedIn');
/*Confirm Delete Sales Order*/
Route::post('/delete_sales_order_confirmed', [SalesOrderController::class, 'delete_sales_order_confirmed'])->name('delete_sales_order_confirmed')->middleware('isLoggedIn');
/*Create Sales Order*/
Route::post('/create_sales_order_post', [SalesOrderController::class,'create_sales_order_post'])->name('create_sales_order_post')->middleware('isLoggedIn');
/*Update Sales Order*/
Route::post('/update_sales_order_post', [SalesOrderController::class,'update_sales_order_post'])->name('update_sales_order_post')->middleware('isLoggedIn');
/*Get Sales Order Product Item*/
Route::post('/get_sales_order_product_list', [SalesOrderController::class,'get_sales_order_product_list'])->name('get_sales_order_product_list')->middleware('isLoggedIn');
/*Get Sales Order Product Item 10/30/2024*/
Route::post('/get_sales_order_product_list_preview', [SalesOrderController::class,'get_sales_order_product_list_preview'])->name('get_sales_order_product_list_preview')->middleware('isLoggedIn');
/*Delete Sales Order Product Item*/
Route::post('/delete_sales_order_item', [SalesOrderController::class,'delete_sales_order_item'])->name('delete_sales_order_item')->middleware('isLoggedIn');
/*Update Sales Order Status*/
Route::post('/update_sales_status', [SalesOrderController::class,'update_sales_status'])->name('update_sales_status')->middleware('isLoggedIn');
/*Update Sales Order Delivery Status*/
Route::post('/update_sales_order_delivery_status', [SalesOrderController::class,'update_sales_order_delivery_status'])->name('update_sales_order_delivery_status')->middleware('isLoggedIn');
/*Download Sales Order via PDF*/
Route::get('/generate_sales_order_pdf', [ReportController::class,'generate_sales_order_pdf'])->name('generate_sales_order_pdf')->middleware('isLoggedIn');
Route::get('/generate_sales_order_qoutation_no_volume_pdf', [ReportController::class,'generate_sales_order_qoutation_no_volume_pdf'])->name('generate_sales_order_qoutation_no_volume_pdf')->middleware('isLoggedIn');
Route::get('/generate_sales_order_delivery_status_pdf', [ReportController::class,'generate_sales_order_delivery_status_pdf'])->name('generate_sales_order_delivery_status_pdf')->middleware('isLoggedIn');

Route::get('/generate_sales_order_receivable_soa_pdf', [ReportController::class,'generate_sales_order_receivable_soa_pdf'])->name('generate_sales_order_receivable_soa_pdf')->middleware('isLoggedIn');
Route::get('/generate_billing_soa_receivable_pdf', [ReportController::class,'generate_billing_soa_receivable_pdf'])->name('generate_billing_soa_receivable_pdf')->middleware('isLoggedIn');

Route::post('/quotation_approved', [SalesOrderController::class, 'quotation_approved'])->name('quotation_approved')->middleware('isLoggedIn');
Route::post('/quotation_disapproved', [SalesOrderController::class, 'quotation_disapproved'])->name('quotation_disapproved')->middleware('isLoggedIn');


/*Generate via Web Page View - For Sales Order Summary - April 7, 2025*/
Route::get('/sales_order_summary', [SalesOrderController::class,'sales_order_summary'])->name('salesordersummary')->middleware('isLoggedIn');
Route::post('/sales_order_summary_data', [SalesOrderController::class,'sales_order_summary_data'])->name('sales_order_summary_data')->middleware('isLoggedIn');
Route::get('/generate_sales_order_summary_export_pdf', [SalesOrderController::class,'generate_sales_order_summary_export_pdf'])->name('generate_sales_order_summary_export_pdf')->middleware('isLoggedIn');
Route::get('/generate_sales_order_summary_report_pdf', [SalesOrderController::class,'generate_sales_order_summary_report_pdf'])->name('generate_sales_order_summary_report_pdf')->middleware('isLoggedIn');
Route::get('/generate_sales_order_summary_report_per_client_pdf', [SalesOrderController::class,'generate_sales_order_summary_report_per_client_pdf'])->name('generate_sales_order_summary_report_per_client_pdf')->middleware('isLoggedIn');


/*New Version for Sales Order*/
Route::get('/sales_order_form', [SalesOrderController::class, 'sales_order_form'])->name('sales_order_form')->middleware('isLoggedIn');
Route::get('/sales_order_form/summary', [SalesOrderController::class, 'sales_order_form_summary'])->name('sales_order_form_summary')->middleware('isLoggedIn');
Route::post('/sales_order_component_info', [SalesOrderController::class,'sales_order_component_info'])->name('sales_order_component_info')->middleware('isLoggedIn');
Route::post('/sales_order_component_compose', [SalesOrderController::class,'sales_order_component_compose'])->name('SalesOrderComponentCompose')->middleware('isLoggedIn');
Route::post('/delete_sales_order_component_confirmed', [SalesOrderController::class,'delete_sales_order_component_confirmed'])->name('SalesOrderDeleteComponent')->middleware('isLoggedIn');

/*Get Product Selling Price of Client July 1, 2025*/
Route::post('/get_product_list_selling_price', [SalesOrderController::class, 'get_product_list_selling_price'])->name('get_product_list_selling_price')->middleware('isLoggedIn');
Route::post('/get_product_list_selling_price_per_branch', [SalesOrderController::class, 'get_product_list_selling_price_per_branch'])->name('get_product_list_selling_price_per_branch')->middleware('isLoggedIn');


/*Sales Order Delivery*/
Route::post('/sales_order_component_delivery_compose', [SalesOrderDeliveryController::class,'sales_order_component_delivery_compose'])->name('SalesOrderDeliveryCompose')->middleware('isLoggedIn');
Route::post('/get_sales_order_product_list_delivery', [SalesOrderDeliveryController::class,'get_sales_order_product_list_delivery'])->name('ProductListDelivery')->middleware('isLoggedIn');
Route::post('/sales_order_component_delivery_info', [SalesOrderDeliveryController::class,'sales_order_component_delivery_info'])->name('SalesOrderDeliveryInfo')->middleware('isLoggedIn');
Route::post('/delete_sales_order_product_delivery_confirmed', [SalesOrderDeliveryController::class,'delete_sales_order_product_delivery_confirmed'])->name('SalesOrderDeleteDelivery')->middleware('isLoggedIn');

/*Get Receivable Payment Item*/
Route::post('/receivable_payment_list', [ReceivablesController::class,'receivable_payment_list'])->name('receivable_payment_list')->middleware('isLoggedIn');
/*Get Receivable Per Payment Item*/
Route::post('/receivable_payment_info', [ReceivablesController::class,'receivable_payment_info'])->name('ReceivablePaymentInfo')->middleware('isLoggedIn');

/* Sales Order to Receivable Payment Action */
Route::post('/sales_order_receivable_payment',[ReceivablesController::class,'sales_order_receivable_payment'])->name('sales_order_receivable_payment')->middleware('isLoggedIn');
/*Delete Sales Order Payment Item*/
Route::post('/sales_order_receivable_delete_payment', [ReceivablesController::class,'sales_order_receivable_delete_payment'])->name('SalesOrderDeletePayment')->middleware('isLoggedIn');
#Route::post('/get_sales_order_payment_list', [SalesOrderController::class,'get_sales_order_payment_list'])->name('get_sales_order_payment_list')->middleware('isLoggedIn');

/*Billing to Receivable Payment Item*/
Route::post('/billing_receivable_payment_post',[ReceivablesController::class,'billing_receivable_payment_post'])->name('billing_receivable_payment_post')->middleware('isLoggedIn');
/*Delete Billing Payment Item*/
Route::post('/billing_receivable_delete_payment', [ReceivablesController::class,'billing_receivable_delete_payment'])->name('BillingDeletePayment')->middleware('isLoggedIn');

/*Purchase Order Version 2*/
/*January 25, 2023*/
Route::get('/purchaseorder', [PurchaseOrderController::class,'purchaseorder'])->name('purchaseorder')->middleware('isLoggedIn');
Route::get('purchaseorder/list', [PurchaseOrderController::class, 'getPurchaseOrderList'])->name('getPurchaseOrderList')->middleware('isLoggedIn');
/*GET Purchase Order Info*/
Route::post('/purchase_order_info', [PurchaseOrderController::class, 'purchase_order_info'])->name('purchase_order_info')->middleware('isLoggedIn');
/*Confirm Delete Purchase Order*/
Route::post('/delete_purchase_order_confirmed', [PurchaseOrderController::class, 'delete_purchase_order_confirmed'])->name('delete_purchase_order_confirmed')->middleware('isLoggedIn');
/*Create Purchase Order*/
Route::post('/create_purchase_order_post', [PurchaseOrderController::class,'create_purchase_order_post'])->name('SavePurchaseOrder')->middleware('isLoggedIn');
/*Update Purchase Order*/
Route::post('/update_purchase_order_post', [PurchaseOrderController::class,'update_purchase_order_post'])->name('update_purchase_order_post')->middleware('isLoggedIn');

/*Create Purchase Order Product Item*/
Route::post('/create_purchase_order_product_item', [PurchaseOrderController::class,'create_purchase_order_product_item'])->name('PurchaseOrderProduct')->middleware('isLoggedIn');
/*Create Product for Purchase Order*/
Route::post('/purchase_order_product_info', [PurchaseOrderController::class,'purchase_order_product_info'])->name('purchase_order_product_info')->middleware('isLoggedIn');
/*Generate via Web Page View - For Purchase Order Summary - April 12, 2025*/
Route::get('/purchase_order_summary', [PurchaseOrderController::class,'purchase_order_summary'])->name('purchaseordersummary')->middleware('isLoggedIn');
Route::post('/purchase_order_summary_data', [PurchaseOrderController::class,'purchase_order_summary_data'])->name('purchase_order_summary_data')->middleware('isLoggedIn');
Route::get('/generate_purchase_order_summary_report_pdf', [PurchaseOrderController::class,'generate_purchase_order_summary_report_pdf'])->name('generate_purchase_order_summary_report_pdf')->middleware('isLoggedIn');
Route::get('/generate_purchase_order_summary_report_per_client_pdf', [PurchaseOrderController::class,'generate_purchase_order_summary_report_per_client_pdf'])->name('generate_purchase_order_summary_report_per_client_pdf')->middleware('isLoggedIn');

/*8/31/2025*/
Route::get('/generate_purchase_order_summary_report_per_client_consolidated_pdf', [PurchaseOrderController::class,'generate_purchase_order_summary_report_per_client_consolidated_pdf'])->name('generate_purchase_order_summary_report_per_client_consolidated_pdf')->middleware('isLoggedIn');
Route::get('/generate_purchase_order_summary_report_consolidated_pdf', [PurchaseOrderController::class,'generate_purchase_order_summary_report_consolidated_pdf'])->name('generate_purchase_order_summary_report_consolidated_pdf')->middleware('isLoggedIn');
/*1/18/2026*/
Route::get('/generate_purchase_order_product_summary_report_pdf', [PurchaseOrderController::class,'generate_purchase_order_product_summary_report_pdf'])->name('generate_purchase_order_product_summary_report_pdf')->middleware('isLoggedIn');
/*5/7/2026*/
Route::post('/generate_purchase_order_volume_summary_report', [PurchaseOrderController::class,'generate_purchase_order_volume_summary_report'])->name('generate_purchase_order_volume_summary_report')->middleware('isLoggedIn');


/*01/14/2026*/
Route::post('/purchase_order_product_summary_data', [PurchaseOrderController::class,'purchase_order_product_summary_data'])->name('purchase_order_product_summary_data')->middleware('isLoggedIn');

/*Get Purchase Order Product Item*/
Route::post('/get_purchase_order_product_list', [PurchaseOrderController::class,'get_purchase_order_product_list'])->name('get_purchase_order_product_list')->middleware('isLoggedIn');
/*Delete Purchase Order Product Item*/
Route::post('/delete_purchase_order_product', [PurchaseOrderController::class,'delete_purchase_order_product'])->name('PurchaseOrderDeleteProduct')->middleware('isLoggedIn');
/*Get Purchase Order Payment Item*/
Route::post('/get_purchase_order_payment_list', [PurchaseOrderController::class,'get_purchase_order_payment_list'])->name('get_purchase_order_payment_list')->middleware('isLoggedIn');
/*Delete Purchase Order Payment Item*/
Route::post('/delete_purchase_order_payment_item', [PurchaseOrderController::class,'delete_purchase_order_payment_item'])->name('delete_purchase_order_payment_item')->middleware('isLoggedIn');
/*Update Purchase Status*/
Route::post('/update_purchase_status', [PurchaseOrderController::class,'update_purchase_status'])->name('update_purchase_status')->middleware('isLoggedIn');
/*Update Purchase - Add/Edit/Delete Product,Withdrawal,Payment*/
Route::get('/purchase_order_form/{id}', [PurchaseOrderController::class, 'purchase_order_form'])->name('purchase_order_forms')->middleware('isLoggedIn');
/*Get Product Selleing Price of Supplier*/
Route::post('/get_product_list_suppliers_price', [PurchaseOrderController::class, 'get_product_list_suppliers_price'])->name('get_product_list_suppliers_price')->middleware('isLoggedIn');

/*Create Payment for Purchase Order*/
Route::post('/create_purchase_order_payment_item', [PurchaseOrderController::class,'create_purchase_order_payment_item'])->name('PurchaseOrderPayment')->middleware('isLoggedIn');
Route::post('/purchase_order_payment_info', [PurchaseOrderController::class,'purchase_order_payment_info'])->name('PaymentInfo')->middleware('isLoggedIn');
Route::post('/purchase_order_delete_payment', [PurchaseOrderController::class,'purchase_order_delete_payment'])->name('DeletePayment')->middleware('isLoggedIn');

Route::post('/save_purchase_order_payment',[PurchaseOrderController::class,'save_purchase_order_payment'])->name('save_purchase_order_payment')->middleware('isLoggedIn');

Route::post('upload', [PurchaseOrderController::class, 'store']);

/*Purchase Order Delivery*/
Route::post('/purchase_order_component_delivery_compose', [PurchaseOrderDeliveryController::class,'purchase_order_component_delivery_compose'])->name('PurchaseOrderDeliveryCompose')->middleware('isLoggedIn');
Route::post('/get_purchase_order_product_list_delivery', [PurchaseOrderDeliveryController::class,'get_purchase_order_product_list_delivery'])->name('PurchaseOrderProductListDelivery')->middleware('isLoggedIn');
Route::post('/purchase_order_component_delivery_info', [PurchaseOrderDeliveryController::class,'purchase_order_component_delivery_info'])->name('PurchaseOrderDeliveryInfo')->middleware('isLoggedIn');
Route::post('/delete_purchase_order_product_delivery_confirmed', [PurchaseOrderDeliveryController::class,'delete_purchase_order_product_delivery_confirmed'])->name('PurchaseOrderDeleteDelivery')->middleware('isLoggedIn');


/*Download Sales Order via PDF*/
Route::get('/generate_sales_order_pdf', [ReportController::class,'generate_sales_order_pdf'])->name('generate_sales_order_pdf')->middleware('isLoggedIn');
/*Download Purchase Order via PDF*/
Route::get('/generate_purchase_order_pdf', [ReportController::class,'generate_purchase_order_pdf'])->name('generate_purchase_order_pdf')->middleware('isLoggedIn');
Route::get('/generate_purchase_order_delivery_status_pdf', [ReportController::class,'generate_purchase_order_delivery_status_pdf'])->name('generate_purchase_order_delivery_status_pdf')->middleware('isLoggedIn');

Route::get('/generate_purchase_order_payment_pdf', [ReportController::class,'generate_purchase_order_payment_pdf'])->name('generate_purchase_order_payment_pdf')->middleware('isLoggedIn');


/*Download via PDF*/
Route::get('/generate_receivable_pdf', [ReportController::class,'generate_receivable_pdf'])->name('generate_receivable_pdf')->middleware('isLoggedIn');
Route::get('/generate_receivable_pdf_test', [ReportController::class,'generate_receivable_pdf_test'])->name('generate_receivable_pdf_test')->middleware('isLoggedIn');
Route::get('/generate_receivable_soa_pdf', [ReportController::class,'generate_receivable_soa_pdf'])->name('generate_receivable_soa_pdf')->middleware('isLoggedIn');
Route::get('/generate_test_pdf', [ReportController::class,'generate_test_pdf'])->name('generate_test_pdf')->middleware('isLoggedIn');

/*Dev Date Mar 27 2023*/
/*Load Supplier List*/
Route::get('/supplier', [SupplierController::class,'supplier'])->name('supplier')->middleware('isLoggedIn');
Route::get('supplier/list', [SupplierController::class, 'getSupplierList'])->name('getSupplierList')->middleware('isLoggedIn');
/*Create Product*/
Route::post('/create_supplier_post', [SupplierController::class,'create_supplier_post'])->name('create_supplier_post')->middleware('isLoggedIn');
/*GET Product Info*/
Route::post('/supplier_info', [SupplierController::class, 'supplier_info'])->name('supplier_info')->middleware('isLoggedIn');
/*Update Product*/
Route::post('/update_supplier_post', [SupplierController::class,'update_supplier_post'])->name('update_supplier_post')->middleware('isLoggedIn');
/*Confirm Delete Product*/
Route::post('/delete_supplier_confirmed', [SupplierController::class, 'delete_supplier_confirmed'])->name('delete_supplier_confirmed')->middleware('isLoggedIn');

/*Load Cashier's Report List*/
/*Dev Date May 10, 2023*/
Route::get('/cashier_report', [CashiersReportController::class,'cashierReport'])->name('cashierReport')->middleware('isLoggedIn'); 
Route::get('cashier_report/list', [CashiersReportController::class, 'getCashierReport'])->name('getCashierReport')->middleware('isLoggedIn');
/*Create Cashier's Report Primary Information*/
Route::post('/create_cashier_report_post', [CashiersReportController::class,'create_cashier_report_post'])->name('create_cashier_report_post')->middleware('isLoggedIn');
/*Update Cashier's Report Primary Information*/
Route::post('/update_cashier_report_post', [CashiersReportController::class,'update_cashier_report_post'])->name('update_cashier_report_post')->middleware('isLoggedIn');
/*GET Cashier's Report Primary Information*/
Route::post('/cashiers_report_info', [CashiersReportController::class, 'cashiers_report_info'])->name('cashiers_report_info')->middleware('isLoggedIn');
/**/
Route::post('/delete_cashiers_report_info', [CashiersReportController::class, 'delete_cashiers_report_info'])->name('delete_cashiers_report_info')->middleware('isLoggedIn');

/*Cashiers Report - Load Form*/
Route::get('/cashiers_report_form/{id}', [CashiersReportController::class, 'cashiers_report_form'])->name('cashiers_report_form')->middleware('isLoggedIn');
Route::get('/cashiers_report_form_fuel/{id}', [CashiersReportController::class, 'cashiers_report_form_fuel'])->name('cashiers_report_form_fuel')->middleware('isLoggedIn');

/*Save Cashier's Report Part 1 - Fuel Sales*/
Route::post('/get_cashiers_report_fuel_products', [CashiersReportFuelSalesController::class, 'get_fuel_sales_products'])->name('GetFuelSalesProducts')->middleware('isLoggedIn');
Route::post('/initialize_cashiers_report_fuel_sales', [CashiersReportFuelSalesController::class, 'initializeFuelSalesRows'])->name('InitializeFuelSalesRows')->middleware('isLoggedIn');
Route::post('/save_cashiers_report_fuel_sales', [CashiersReportFuelSalesController::class,'save_cashiers_report_fuel_sales'])->name('SaveFuelSales')->middleware('isLoggedIn');
/* Load Product P1 */
Route::post('/get_cashiers_report_fuel_sales', [CashiersReportFuelSalesController::class,'get_cashiers_report_fuel_sales'])->name('GetCashiersReportFuelSales')->middleware('isLoggedIn');
/* Delete Product P1 */
Route::post('/delete_cashiers_report_fuel_sales', [CashiersReportFuelSalesController::class,'delete_cashiers_report_fuel_sales'])->name('DeleteCashiersReportFuelSales')->middleware('isLoggedIn');
/*GET Cashiers report product P1*/
Route::post('/cashiers_report_fuel_sales_info', [CashiersReportFuelSalesController::class, 'cashiers_report_fuel_sales_info'])->name('FuelSalesInformation')->middleware('isLoggedIn');

/*Cashiers Report Part 2 - Lubricants and Car Care*/
Route::post('/save_lube_car_care', [CashiersReportLubeAndCarCareController::class,'save_lube_car_care'])->name('SaveLubeAndCarCareProducts')->middleware('isLoggedIn');
/* Load Product P2 */
Route::post('/get_cashiers_report_lube_car_care', [CashiersReportLubeAndCarCareController::class,'get_cashiers_report_lube_car_care'])->name('GetLubeAndCarCareProducts')->middleware('isLoggedIn');
/* Delete Product P2 */
Route::post('/delete_cashiers_report_lube_car_care', [CashiersReportLubeAndCarCareController::class,'delete_cashiers_report_lube_car_care'])->name('delete_cashiers_report_lube_car_care')->middleware('isLoggedIn');
/*GET Cashiers report product P2*/
Route::post('/cashiers_report_lube_car_care_info', [CashiersReportLubeAndCarCareController::class, 'cashiers_report_lube_car_care_info'])->name('cashiers_report_lube_car_care_info')->middleware('isLoggedIn');

/*Cashiers Report Part 3*/
Route::post('/save_product_cashiers_report_PH3', [CashiersReportMiscellaneousItemsController::class,'save_product_cashiers_report_PH3'])->name('SAVE_CHR_PH3')->middleware('isLoggedIn');

Route::post('/delete_cashiers_report_product_p3', [CashiersReportMiscellaneousItemsController::class,'delete_cashiers_report_product_p3'])->name('DeleteCashiersProductP3')->middleware('isLoggedIn');

Route::post('/cashiers_report_p3_info_SALES_CREDIT', [CashiersReportMiscellaneousItemsController::class, 'cashiers_report_p3_info_SALES_CREDIT'])->name('CRP3_info_SALES_CREDIT')->middleware('isLoggedIn');
Route::post('/cashiers_report_p3_info_OTHERS', [CashiersReportMiscellaneousItemsController::class, 'cashiers_report_p3_info_OTHERS'])->name('CRP3_info_OTHERS')->middleware('isLoggedIn');
Route::post('/cashiers_report_p3_info_DISCOUNT', [CashiersReportMiscellaneousItemsController::class, 'cashiers_report_p3_info_DISCOUNT'])->name('CRP3_info_DISCOUNT')->middleware('isLoggedIn');

Route::post('/so_reference_list', [SOBillingTransactionController::class, 'so_reference_list'])->name('so_reference_list')->middleware('isLoggedIn');

/*Cashiers Report Part 3 - Miscellaneous Items*/
Route::post('/get_cashiers_report_product_p3_SALES_CREDIT', [CashiersReportMiscellaneousItemsController::class,'get_cashiers_report_product_p3_SALES_CREDIT'])->name('GetCashiersProductP3_SALES_CREDIT')->middleware('isLoggedIn');
Route::post('/get_cashiers_report_product_p3_DISCOUNTS', [CashiersReportMiscellaneousItemsController::class,'get_cashiers_report_product_p3_DISCOUNTS'])->name('GetCashiersProductP3_DISCOUNTS')->middleware('isLoggedIn');
Route::post('/get_cashiers_report_product_p3_OTHERS', [CashiersReportMiscellaneousItemsController::class,'get_cashiers_report_product_p3_OTHERS'])->name('GetCashiersProductP3_OTHERS')->middleware('isLoggedIn');


/*Cashiers Report Part 4*/
/*Save or Update*/
Route::post('/save_cashiers_report_PH4', [CashiersReportController::class,'save_cashiers_report_PH4'])->name('SAVE_CHR_PH4')->middleware('isLoggedIn');
/* Load P4 */
Route::post('/get_cashiers_report_p4', [CashiersReportController::class,'get_cashiers_report_p4'])->name('GetCashiersP4')->middleware('isLoggedIn');
/* Delete P4 */
Route::post('/delete_cashiers_report_p4', [CashiersReportController::class,'delete_cashiers_report_p4'])->name('DeleteCashiersP4')->middleware('isLoggedIn');
/*GET Cashiers report P4*/
Route::post('/cashiers_report_p4_info', [CashiersReportController::class, 'cashiers_report_p4_info'])->name('CRP4_info')->middleware('isLoggedIn');

/*Cashiers Report Part 5*/
/*Save or Update*/
Route::post('/save_cashiers_report_PH5', [CashiersReportController::class,'save_cashiers_report_PH5'])->name('SAVE_CHR_PH5')->middleware('isLoggedIn');
/*GET Cashiers report P5*/
Route::post('/cashiers_report_p5_info', [CashiersReportController::class, 'cashiers_report_p5_info'])->name('CRP5_info')->middleware('isLoggedIn');

/*GET Cashiers Summary Report*/
Route::post('/cashiers_report_summary_info', [CashiersReportController::class, 'cashiers_report_summary_info'])->name('CashiersReportSummary')->middleware('isLoggedIn');
/*Update Cashiers Summary Report*/
Route::post('/cashiers_report_update_summary_info', [CashiersReportController::class, 'cashiers_report_update_summary_info'])->name('CashiersReportUpdateSummary')->middleware('isLoggedIn');

/*Cashiers Report Part 6*/
/*Dipstick Inventory - descriptive routes for the Fuel report*/
Route::post('/cashiers-report-dipstick-inventory/save', [CashiersReportDipstickInventoryController::class, 'saveDipstickInventory'])->name('cashiers_report_dipstick_inventory.save')->middleware('isLoggedIn');
Route::post('/cashiers-report-dipstick-inventory/list', [CashiersReportDipstickInventoryController::class, 'getDipstickInventory'])->name('cashiers_report_dipstick_inventory.list')->middleware('isLoggedIn');
Route::post('/cashiers-report-dipstick-inventory/info', [CashiersReportDipstickInventoryController::class, 'getDipstickInventoryInfo'])->name('cashiers_report_dipstick_inventory.info')->middleware('isLoggedIn');
Route::post('/cashiers-report-dipstick-inventory/delete', [CashiersReportDipstickInventoryController::class, 'deleteDipstickInventory'])->name('cashiers_report_dipstick_inventory.delete')->middleware('isLoggedIn');

/*Legacy routes retained for the older Cashiers Report page.*/
Route::post('/save_product_cashiers_report_p6', [CashiersReport_Dipstick_Inventory_Controller::class,'save_product_cashiers_report_p6'])->name('SAVE_CHR_PH6')->middleware('isLoggedIn');
/* Load P6 */
Route::post('/get_product_inventory_list', [CashiersReport_Dipstick_Inventory_Controller::class,'get_product_dipstick_inventory_list'])->name('GetCashiersP6')->middleware('isLoggedIn');
/*Delete*/
Route::post('/delete_cashiers_report_p6', [CashiersReport_Dipstick_Inventory_Controller::class,'delete_cashiers_report_p6'])->name('DeleteCashiersProductP6')->middleware('isLoggedIn');

Route::post('/cashiers_report_p6_info', [CashiersReport_Dipstick_Inventory_Controller::class, 'cashiers_report_p6_info'])->name('CRP6_info')->middleware('isLoggedIn');

/*Print Via PDF - Cashiers Report */
Route::get('/generate_cashier_report_pdf', [CashiersReportController::class,'generate_cashier_report_pdf'])->name('generate_cashier_report_pdf')->middleware('isLoggedIn');

/*Cashiers Report Part - Cash Payment*/
Route::post('/save_cash_payment_cashiers_report_p8', [CashiersReport_Payment_Controller::class,'save_cash_payment_cashiers_report_p8'])->name('SAVE_CHR_PH8')->middleware('isLoggedIn');
Route::post('/get_cash_payment_inventory_list', [CashiersReport_Payment_Controller::class,'get_cash_payment_inventory_list'])->name('GetCashiersP8')->middleware('isLoggedIn');
Route::post('/delete_cash_payment_report', [CashiersReport_Payment_Controller::class,'delete_cash_payment_report'])->name('DeleteCashiersProductP8')->middleware('isLoggedIn');
Route::post('/cashiers_report_p8_info', [CashiersReport_Payment_Controller::class, 'cashiers_report_p8_info'])->name('CRP8_info')->middleware('isLoggedIn');

/*Descriptive routes for the Fuel Cash Report UI; legacy routes above remain for the original report.*/
Route::post('/cashiers-report/cash-on-hand/info', [CashiersReportController::class, 'getCashOnHand'])->name('cashiers_report_cash_on_hand.info')->middleware('isLoggedIn');
Route::post('/cashiers-report/cash-on-hand/save', [CashiersReportController::class, 'saveCashOnHand'])->name('cashiers_report_cash_on_hand.save')->middleware('isLoggedIn');
Route::post('/cashiers-report/non-cash-payments/list', [CashiersReport_Payment_Controller::class, 'listNonCashPayments'])->name('cashiers_report_non_cash_payment.list')->middleware('isLoggedIn');
Route::post('/cashiers-report/non-cash-payments/info', [CashiersReport_Payment_Controller::class, 'getNonCashPaymentInfo'])->name('cashiers_report_non_cash_payment.info')->middleware('isLoggedIn');
Route::post('/cashiers-report/non-cash-payments/save', [CashiersReport_Payment_Controller::class, 'saveNonCashPayment'])->name('cashiers_report_non_cash_payment.save')->middleware('isLoggedIn');
Route::post('/cashiers-report/non-cash-payments/delete', [CashiersReport_Payment_Controller::class, 'deleteNonCashPayment'])->name('cashiers_report_non_cash_payment.delete')->middleware('isLoggedIn');

/*
Dev Date August 23, 2026
Some Routes are under Fuel Report Controller
*/
Route::get('/cashier_report_lpg', [CashiersReportLPGController::class,'cashierReportLPG'])->name('cashierReportLPG')->middleware('isLoggedIn'); 
Route::get('cashier_report_lpg/list', [CashiersReportLPGController::class, 'getCashierReportLPG'])->name('getCashierReportLPG')->middleware('isLoggedIn');
Route::post('/create_cashier_report_lpg_post', [CashiersReportLPGController::class,'create_cashier_report_lpg_post'])->name('create_cashier_report_lpg_post')->middleware('isLoggedIn');
/**/
Route::get('/cashiers_report_form_lpg/{id}', [CashiersReportLPGController::class, 'cashiers_report_form_lpg'])->name('cashiers_report_form_lpg')->middleware('isLoggedIn');
Route::get('/generate_lpg_cashier_report_pdf', [CashiersReportLPGController::class, 'generate_lpg_cashier_report_pdf'])->name('generate_lpg_cashier_report_pdf')->middleware('isLoggedIn');

use App\Http\Controllers\CashiersReport_LPG_AR_Controller;


Route::post(
    '/cashiers-report/lpg-ar/list',
    [CashiersReport_LPG_AR_Controller::class, 'get_lpg_ar_list']
)->name('GetLpgArList')->middleware('isLoggedIn');

Route::post(
    '/cashiers-report/lpg-ar/save',
    [CashiersReport_LPG_AR_Controller::class, 'save_lpg_ar']
)->name('SaveLpgAr')->middleware('isLoggedIn');

Route::post(
    '/cashiers-report/lpg-ar/update',
    [CashiersReport_LPG_AR_Controller::class, 'update_lpg_ar']
)->name('UpdateLpgAr')->middleware('isLoggedIn');

Route::post(
    '/cashiers-report/lpg-ar/information',
    [CashiersReport_LPG_AR_Controller::class, 'cashiers_report_lpg_ar_info']
)->name('LpgArInformation')->middleware('isLoggedIn');

Route::post(
    '/cashiers-report/lpg-ar/delete',
    [CashiersReport_LPG_AR_Controller::class, 'delete_lpg_ar']
)->name('DeleteLpgAr')->middleware('isLoggedIn');


use App\Http\Controllers\CashiersReport_LPG_AR_SO_Controller;

Route::post(
    '/cashiers-report/lpg-ar-so/list',
    [CashiersReport_LPG_AR_SO_Controller::class, 'get_lpg_ar_so_list']
)->name('GetLpgArSoList')->middleware('isLoggedIn');

Route::post(
    '/cashiers-report/lpg-ar-so/save',
    [CashiersReport_LPG_AR_SO_Controller::class, 'save_lpg_ar_so']
)->name('SaveLpgArSo')->middleware('isLoggedIn');

Route::post(
    '/cashiers-report/lpg-ar-so/update',
    [CashiersReport_LPG_AR_SO_Controller::class, 'update_lpg_ar_so']
)->name('UpdateLpgArSo')->middleware('isLoggedIn');

Route::post(
    '/cashiers-report/lpg-ar-so/information',
    [CashiersReport_LPG_AR_SO_Controller::class, 'cashiers_report_lpg_ar_so_info']
)->name('LpgArSoInformation')->middleware('isLoggedIn');

Route::post(
    '/cashiers-report/lpg-ar-so/delete',
    [CashiersReport_LPG_AR_SO_Controller::class, 'delete_lpg_ar_so']
)->name('DeleteLpgArSo')->middleware('isLoggedIn');




use App\Http\Controllers\CashiersReport_LPG_Expenses_Controller;
use App\Http\Controllers\CashiersReport_Fuel_Expenses_Controller;

Route::post('/cashiers-report/fuel-expenses/list', [CashiersReport_Fuel_Expenses_Controller::class, 'get_fuel_expenses_list'])->name('GetFuelExpensesList')->middleware('isLoggedIn');
Route::post('/cashiers-report/fuel-expenses/info', [CashiersReport_Fuel_Expenses_Controller::class, 'cashiers_report_fuel_expense_info'])->name('FuelExpenseInfo')->middleware('isLoggedIn');
Route::post('/cashiers-report/fuel-expenses/save', [CashiersReport_Fuel_Expenses_Controller::class, 'save_fuel_expense'])->name('SaveFuelExpense')->middleware('isLoggedIn');
Route::post('/cashiers-report/fuel-expenses/update', [CashiersReport_Fuel_Expenses_Controller::class, 'update_fuel_expense'])->name('UpdateFuelExpense')->middleware('isLoggedIn');
Route::post('/cashiers-report/fuel-expenses/delete', [CashiersReport_Fuel_Expenses_Controller::class, 'delete_fuel_expense'])->name('DeleteFuelExpense')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-expenses/list', [
    CashiersReport_LPG_Expenses_Controller::class,
    'get_lpg_expenses_list',
])->name('GetLpgExpensesList')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-expenses/info', [
    CashiersReport_LPG_Expenses_Controller::class,
    'cashiers_report_lpg_expense_info',
])->name('LpgExpenseInfo')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-expenses/save', [
    CashiersReport_LPG_Expenses_Controller::class,
    'save_lpg_expense',
])->name('SaveLpgExpense')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-expenses/update', [
    CashiersReport_LPG_Expenses_Controller::class,
    'update_lpg_expense',
])->name('UpdateLpgExpense')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-expenses/delete', [
    CashiersReport_LPG_Expenses_Controller::class,
    'delete_lpg_expense',
])->name('DeleteLpgExpense')->middleware('isLoggedIn');

use App\Http\Controllers\CashiersReport_LPG_Non_Cash_Payment_Controller;


Route::post('/cashiers-report/lpg-non-cash-payments/list', [
    CashiersReport_LPG_Non_Cash_Payment_Controller::class,
    'get_lpg_non_cash_payment_list',
])->name('GetLpgNonCashPaymentList')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-non-cash-payments/info', [
    CashiersReport_LPG_Non_Cash_Payment_Controller::class,
    'lpg_non_cash_payment_info',
])->name('LpgNonCashPaymentInfo')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-non-cash-payments/save', [
    CashiersReport_LPG_Non_Cash_Payment_Controller::class,
    'save_lpg_non_cash_payment',
])->name('SaveLpgNonCashPayment')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-non-cash-payments/update', [
    CashiersReport_LPG_Non_Cash_Payment_Controller::class,
    'update_lpg_non_cash_payment',
])->name('UpdateLpgNonCashPayment')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-non-cash-payments/delete', [
    CashiersReport_LPG_Non_Cash_Payment_Controller::class,
    'delete_lpg_non_cash_payment',
])->name('DeleteLpgNonCashPayment')->middleware('isLoggedIn');

use App\Http\Controllers\CashiersReport_LPG_Inventory_Controller;
use App\Http\Controllers\CashiersReport_LPG_EmptyInventory_Controller;
use App\Http\Controllers\LpgStartingAuditController;
use App\Http\Controllers\LpgInventoryRevokeController;
use App\Http\Controllers\LpgSettingsController;

Route::get('/lpg-settings', [LpgSettingsController::class, 'index'])->name('lpg.settings.index')->middleware('isLoggedIn');
Route::post('/lpg-settings', [LpgSettingsController::class, 'update'])->name('lpg.settings.update')->middleware('isLoggedIn');

Route::get('/lpg-starting-audits', [LpgStartingAuditController::class, 'index'])->name('lpg.starting-audits.index')->middleware('isLoggedIn');
Route::get('/lpg-starting-audits/{auditId}', [LpgStartingAuditController::class, 'show'])->name('lpg.starting-audits.show')->middleware('isLoggedIn');
Route::post('/lpg-starting-audits/status', [LpgStartingAuditController::class, 'status'])->name('lpg.starting-audits.status')->middleware('isLoggedIn');
Route::post('/lpg-starting-audits/submit', [LpgStartingAuditController::class, 'submit'])->name('lpg.starting-audits.submit')->middleware('isLoggedIn');
Route::post('/lpg-starting-audits/{auditId}/approve', [LpgStartingAuditController::class, 'approve'])->name('lpg.starting-audits.approve')->middleware('isLoggedIn');
Route::post('/lpg-starting-audits/{auditId}/return', [LpgStartingAuditController::class, 'returnForCorrection'])->name('lpg.starting-audits.return')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-inventory/revoke-request', [LpgInventoryRevokeController::class, 'request'])->name('lpg.inventory.revoke-request')->middleware('isLoggedIn');
Route::post('/lpg-inventory-revoke-requests/{requestId}/approve', [LpgInventoryRevokeController::class, 'approve'])->name('lpg.inventory.revoke-requests.approve')->middleware('isLoggedIn');
Route::post('/lpg-inventory-revoke-requests/{requestId}/reject', [LpgInventoryRevokeController::class, 'reject'])->name('lpg.inventory.revoke-requests.reject')->middleware('isLoggedIn');
Route::get('/lpg-audit-notifications', [LpgStartingAuditController::class, 'notifications'])->name('lpg.starting-audits.notifications')->middleware('isLoggedIn');
Route::get('/lpg-audit-notifications/count', [LpgStartingAuditController::class, 'unreadCount'])->name('lpg.starting-audits.notifications.count')->middleware('isLoggedIn');
Route::post('/lpg-audit-notifications/{notificationId}/read', [LpgStartingAuditController::class, 'markRead'])->name('lpg.starting-audits.notifications.read')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-empty-inventory/list', [CashiersReport_LPG_EmptyInventory_Controller::class, 'index'])->name('GetLpgEmptyInventoryList')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-empty-inventory/info', [CashiersReport_LPG_EmptyInventory_Controller::class, 'info'])->name('LpgEmptyInventoryInfo')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-empty-inventory/sources', [CashiersReport_LPG_EmptyInventory_Controller::class, 'sources'])->name('GetLpgEmptyInventorySources')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-empty-inventory/save', [CashiersReport_LPG_EmptyInventory_Controller::class, 'save'])->name('SaveLpgEmptyInventory')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-empty-inventory/update', [CashiersReport_LPG_EmptyInventory_Controller::class, 'update'])->name('UpdateLpgEmptyInventory')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-empty-inventory/delete', [CashiersReport_LPG_EmptyInventory_Controller::class, 'delete'])->name('DeleteLpgEmptyInventory')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-inventory/list', [
    CashiersReport_LPG_Inventory_Controller::class,
    'get_lpg_inventory_list',
])->name('GetLpgInventoryList')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-sell-out/summary', [App\Http\Controllers\CashiersReport_LPG_SellOut_Controller::class, 'index'])->name('GetLpgSellOutSummary')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-sell-out/sources', [App\Http\Controllers\CashiersReport_LPG_SellOut_Controller::class, 'sources'])->name('GetLpgSellOutSources')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-sell-out/actual', [App\Http\Controllers\CashiersReport_LPG_SellOut_Controller::class, 'saveActual'])->name('SaveLpgActualInventory')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-kitchen/summary', [App\Http\Controllers\CashiersReport_LPG_Kitchen_Controller::class, 'index'])->name('GetLpgKitchenSummary')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-regulators/summary', [App\Http\Controllers\CashiersReport_LPG_Regulator_Controller::class, 'index'])->name('GetLpgRegulatorSummary')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-regulators/sources', [App\Http\Controllers\CashiersReport_LPG_Regulator_Controller::class, 'sources'])->name('GetLpgRegulatorSources')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-kitchen/sources', [App\Http\Controllers\CashiersReport_LPG_Kitchen_Controller::class, 'sources'])->name('GetLpgKitchenSources')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-kitchen/info', [App\Http\Controllers\CashiersReport_LPG_Kitchen_Controller::class, 'info'])->name('LpgKitchenMovementInfo')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-kitchen/save', [App\Http\Controllers\CashiersReport_LPG_Kitchen_Controller::class, 'save'])->name('SaveLpgKitchenMovement')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-kitchen/delete', [App\Http\Controllers\CashiersReport_LPG_Kitchen_Controller::class, 'delete'])->name('DeleteLpgKitchenMovement')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-inventory/info', [
    CashiersReport_LPG_Inventory_Controller::class,
    'lpg_inventory_info',
])->name('LpgInventoryInfo')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-inventory/save', [
    CashiersReport_LPG_Inventory_Controller::class,
    'save_lpg_inventory',
])->name('SaveLpgInventory')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-inventory/update', [
    CashiersReport_LPG_Inventory_Controller::class,
    'update_lpg_inventory',
])->name('UpdateLpgInventory')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-inventory/delete', [
    CashiersReport_LPG_Inventory_Controller::class,
    'delete_lpg_inventory',
])->name('DeleteLpgInventory')->middleware('isLoggedIn');


use App\Http\Controllers\CashiersReport_LPG_Container_Controller;

Route::post('/cashiers-report/lpg-swapping/list', [CashiersReport_LPG_Container_Controller::class, 'get_lpg_swapping_list'])->name('GetLpgSwappingList')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-swapping/return-balances', [CashiersReport_LPG_Container_Controller::class, 'lpg_swapping_return_balances'])->name('GetLpgSwappingReturnBalances')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-swapping/info', [CashiersReport_LPG_Container_Controller::class, 'lpg_swapping_info'])->name('LpgSwappingInfo')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-swapping/save', [CashiersReport_LPG_Container_Controller::class, 'save_lpg_swapping'])->name('SaveLpgSwapping')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-swapping/update', [CashiersReport_LPG_Container_Controller::class, 'update_lpg_swapping'])->name('UpdateLpgSwapping')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-swapping/delete', [CashiersReport_LPG_Container_Controller::class, 'delete_lpg_swapping'])->name('DeleteLpgSwapping')->middleware('isLoggedIn');

Route::post('/cashiers-report/lpg-on-loan/list', [CashiersReport_LPG_Container_Controller::class, 'get_lpg_on_loan_list'])->name('GetLpgOnLoanList')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-on-loan/info', [CashiersReport_LPG_Container_Controller::class, 'lpg_on_loan_info'])->name('LpgOnLoanInfo')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-on-loan/save', [CashiersReport_LPG_Container_Controller::class, 'save_lpg_on_loan'])->name('SaveLpgOnLoan')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-on-loan/update', [CashiersReport_LPG_Container_Controller::class, 'update_lpg_on_loan'])->name('UpdateLpgOnLoan')->middleware('isLoggedIn');
Route::post('/cashiers-report/lpg-on-loan/delete', [CashiersReport_LPG_Container_Controller::class, 'delete_lpg_on_loan'])->name('DeleteLpgOnLoan')->middleware('isLoggedIn');
use App\Http\Controllers\CashiersReport_LPG_Cash_Controller;

Route::post('/cashiers-report/lpg-cash/info', [
    CashiersReport_LPG_Cash_Controller::class,
    'get_lpg_cash_info',
])->name('GetLpgCashInfo');

Route::post('/cashiers-report/lpg-cash/save', [
    CashiersReport_LPG_Cash_Controller::class,
    'save_lpg_cash',
])->name('SaveLpgCash');


/*Dev Date Nov 30 2022*/
/*Load Branch List*/
Route::get('/branch', [BranchController::class,'branch'])->name('branch')->middleware('isLoggedIn');
Route::get('branch/list', [BranchController::class, 'getBranchList'])->name('getBranchList')->middleware('isLoggedIn');
/*Create Product*/
Route::post('/create_branch_post', [BranchController::class,'create_branch_post'])->name('CreateBranch')->middleware('isLoggedIn');
/*GET Product Info*/
Route::post('/branch_info', [BranchController::class, 'branch_info'])->name('BranchInfo')->middleware('isLoggedIn');
/*Update Product*/
Route::post('/update_branch_post', [BranchController::class,'update_branch_post'])->name('UpdateBranch')->middleware('isLoggedIn');
/*Confirm Delete Product*/
Route::post('/delete_branch_confirmed', [BranchController::class, 'delete_branch_confirmed'])->name('DeleteBranch')->middleware('isLoggedIn');



/*Dev Date May 10 2026*/
/*Load Bank List*/
Route::get('/bank', [BankController::class,'bank'])->name('bank')->middleware('isLoggedIn');
Route::get('bank/list', [BankController::class, 'getBankList'])->name('getBankDetailsList')->middleware('isLoggedIn');
/*Create Bank*/
Route::post('/create_bank_post', [BankController::class,'create_bank_post'])->name('CreateBank')->middleware('isLoggedIn');
/*GET Bank Info*/
Route::post('/bank_info', [BankController::class, 'bank_info'])->name('BankInfo')->middleware('isLoggedIn');
/*Update Bank*/
Route::post('/update_bank_post', [BankController::class,'update_bank_post'])->name('UpdateBank')->middleware('isLoggedIn');
/*Confirm Delete Bank*/
Route::post('/delete_bank_confirmed', [BankController::class, 'delete_bank_confirmed'])->name('DeleteBank')->middleware('isLoggedIn');

/*Dev Date May 12 2026*/
/*Load Product CAtegory List*/
Route::get('/product_category', [ProductCategoryController::class,'product_category'])->name('product_category')->middleware('isLoggedIn');
Route::get('product_category/list', [ProductCategoryController::class, 'getProductCategoryList'])->name('getProductCategoryDetailsList')->middleware('isLoggedIn');
/*Create Bank*/
Route::post('/create_product_category_post', [ProductCategoryController::class,'create_product_category_post'])->name('CreateProductCategory')->middleware('isLoggedIn');
/*GET Bank Info*/
Route::post('/product_category_info', [ProductCategoryController::class, 'product_category_info'])->name('ProductCategoryInfo')->middleware('isLoggedIn');
/*Update Bank*/
Route::post('/update_product_category_post', [ProductCategoryController::class,'update_product_category_post'])->name('UpdateProductCategory')->middleware('isLoggedIn');
/*Confirm Delete Bank*/
Route::post('/delete_product_category_confirmed', [ProductCategoryController::class, 'delete_product_category_confirmed'])->name('DeleteProductCategory')->middleware('isLoggedIn');

/*June 19, 2025 - Seller's Price*/
Route::post('sellers_price/list', [ProductPricePerSellerController::class, 'get_product_price_per_seller'])->name('ProductPricePerSellerList')->middleware('isLoggedIn');
Route::post('/create_product_seller_price_post', [ProductPricePerSellerController::class,'create_product_seller_price_post'])->name('create_product_seller_price_post')->middleware('isLoggedIn');
Route::post('/product_price_per_seller_info', [ProductPricePerSellerController::class, 'product_price_per_seller_info'])->name('product_price_per_seller_info')->middleware('isLoggedIn');
Route::post('/delete_product_price_per_seller_info_confirmed', [ProductPricePerSellerController::class,'delete_product_price_per_seller_info_confirmed'])->name('delete_product_price_per_seller_info_confirmed')->middleware('isLoggedIn');

/*June 29, 2025 - Client's Price*/
Route::post('selling_price/list', [ProductSellingPriceController::class, 'get_selling_price_list'])->name('ProductSellingPriceList')->middleware('isLoggedIn');
Route::post('/create_product_selling_price_post', [ProductSellingPriceController::class,'create_product_selling_price_post'])->name('create_product_selling_price_post')->middleware('isLoggedIn');
Route::post('/product_selling_price_info', [ProductSellingPriceController::class, 'product_selling_price_info'])->name('product_selling_price_info')->middleware('isLoggedIn');
Route::post('/delete_selling_price_info_confirmed', [ProductSellingPriceController::class,'delete_selling_price_info_confirmed'])->name('delete_selling_price_info_confirmed')->middleware('isLoggedIn');



/*Sales Report - 8/21/2025*/
/*Daily Sales Reports*/
Route::get('/sales_report', [SalesReportController::class,'sales_report_page'])->name('sales_report')->middleware('isLoggedIn');
Route::post('/generate_sales_report', [SalesReportController::class,'generate_sales_report'])->name('generate_sales_report')->middleware('isLoggedIn');
Route::get('/generate_sales_report_pdf', [SalesReportController::class,'generate_sales_report_pdf'])->name('generate_sales_report_pdf')->middleware('isLoggedIn');
Route::get('/generate_cumulative_sales_report_pdf', [SalesReportController::class,'generate_cumulative_sales_report_pdf'])->name('generate_cumulative_sales_report_pdf')->middleware('isLoggedIn');


/* Product Pump 9/20/2025 */
Route::post('/get_product_pump', [ProductPumpController::class,'get_product_pump'])->name('ProductPump')->middleware('isLoggedIn');
/*Product Tank per Product - Branch*/
Route::post('/get_product_pump_per_branch', [ProductPumpController::class,'get_product_pump_per_branch'])->name('ProductPumpPerBranch')->middleware('isLoggedIn');
/*Create Product Pump*/
Route::post('/create_pump_post', [ProductPumpController::class,'create_pump_post'])->name('create_pump_post')->middleware('isLoggedIn');
/* Product Pump Info*/
Route::post('/product_pump_info', [ProductPumpController::class, 'product_pump_info'])->name('product_pump_info')->middleware('isLoggedIn');
/*Update Product Pump*/
Route::post('/update_pump_post', [ProductPumpController::class,'update_pump_post'])->name('update_pump_post')->middleware('isLoggedIn');
Route::post('/delete_product_pump_confirmed', [ProductPumpController::class, 'delete_product_pump_confirmed'])->name('delete_product_pump_confirmed')->middleware('isLoggedIn');
/*Product Tank per Product - Branch*/


/*01/24/2026*/
Route::get('/cash_report_page', [CashReportController::class,'cash_report_page'])->name('cash_report_page')->middleware('isLoggedIn');
Route::post('/generate_non_cash_payment', [CashReportController::class,'generate_non_cash_payment'])->name('generate_non_cash_payment')->middleware('isLoggedIn');
Route::get('/generate_non_cash_payment_report_pdf', [CashReportController::class,'generate_non_cash_payment_report_pdf'])->name('generate_non_cash_payment_report_pdf')->middleware('isLoggedIn');
/*03/21/2026 - Cash Drop Report*/
Route::post('/generate_cash_drop', [CashReportController::class,'generate_cash_drop'])->name('generate_cash_drop')->middleware('isLoggedIn');
Route::get('/generate_cashdrop_report_pdf', [CashReportController::class,'generate_cashdrop_report_pdf'])->name('generate_cashdrop_report_pdf')->middleware('isLoggedIn');
Route::get('/generate_cashdrop_report_excel', [CashReportController::class,'generate_cashdrop_report_excel'])->name('generate_cashdrop_report_excel')->middleware('isLoggedIn');
Route::get('/generate_non_cash_payment_report_excel', [CashReportController::class,'generate_non_cash_payment_report_excel'])->name('generate_non_cash_payment_report_excel')->middleware('isLoggedIn');

/* Sales Summary */
Route::get('/monthly_sales', [SalesSummaryController::class,'MonthlySalesSummary'])->name('MonthlySalesSummary')->middleware('isLoggedIn');
Route::get('/monthly-chart-line-ajax', [SalesSummaryController::class,'MonthlySaleschartLineAjax'])->name('MonthlySaleschartLineAjax')->middleware('isLoggedIn');
Route::post('/reload_monthly_sales_per_year', [SalesSummaryController::class,'ReloadMonthlySales'])->name('ReloadMonthlySales')->middleware('isLoggedIn');

Route::get('monthly-chart-line-ajax', 'SalesSummaryController@MonthlySaleschartLineAjax');
Route::get('/send-unbilled-report', [EmailController::class, 'sendUnbilledReport']);
/*CHARTS TEST

Route::get('chart-line', 'ChartController@chartLine');
Route::get('chart-line-ajax', 'ChartController@chartLineAjax');

*/

