<?php
namespace App\Http\Controllers;
//use Request;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ClientModel;
use App\Models\CashiersReportModel;
use App\Models\CashiersReportModel_P1;
use App\Models\CashiersReportModel_P2;
use App\Models\CashiersReportModel_P3;
use App\Models\CashiersReportModel_P4;
use App\Models\CashiersReportModel_P5;
use App\Models\CashiersReportModel_P6;
use App\Models\CashiersReportModel_P8;
use App\Models\BankModel;

use App\Models\SOBillingTransactionModel;
use App\Models\BillingTransactionModel;

use App\Models\ProductModel;
use App\Models\TevesBranchModel;
use Session;
use Validator;
use DataTables;
use Illuminate\Support\Facades\DB;
/*PDF*/
use PDF;
use Illuminate\Validation\Rule;

use Carbon\Carbon;

class CashiersReportController extends Controller
{
	
	/*Load client Interface*/
	public function cashierReport(){
		
		if(Session::has('loginID')){
			
			$title = "Cashier's Report";
			$data = array();
		
			$data = User::where('user_id', '=', Session::get('loginID'))->first();
			
			if($data->user_branch_access_type=='ALL'){
				
				$teves_branch = TevesBranchModel::all();
				
			
			}else{
				
				$userID = Session::get('loginID');
				
				$teves_branch = TevesBranchModel::leftJoin('teves_user_branch_access', function($q) use ($userID)
				{
					$q->on('teves_branch_table.branch_id', '=', 'teves_user_branch_access.branch_idx');
				})
							
							->where('teves_user_branch_access.user_idx', '=', $userID)
							->get([
							'teves_branch_table.branch_id',
							'teves_user_branch_access.user_idx',
							'teves_user_branch_access.branch_idx',
							'teves_branch_table.branch_code',
							'teves_branch_table.branch_name'
							]);
				
			}	
			return view("pages.cashiers_report.index", compact('data','title','teves_branch'));
			//return view("pages.cashiers_report_fuel", compact('data','title','teves_branch'));
			
		}
		
	}   

	/*Fetch client List using Datatable*/
	public function getCashierReport(Request $request)
    {
		
		if(Session::has('loginID')){
			
			$current_user = Session::get('loginID');
			
		if ($request->ajax()) {


			$filterBranch   = $request->filter_branch;
			$filterDateFrom = $request->filter_date_from;
			$filterDateTo   = $request->filter_date_to;
			$filterShift    = $request->filter_shift;

			$search = trim($request->cashier_report_search ?? '');


			$data = CashiersReportModel::query()

				/*==================================================
				USER BRANCH ACCESS
				==================================================*/

				->where(function ($q) use ($current_user) {

					if (Session::get('user_branch_access_type') == "BYBRANCH") {

						$q->whereRaw(
							"teves_cashiers_report.teves_branch IN
							(
								SELECT branch_idx
								FROM teves_user_branch_access
								WHERE user_idx = ?
							)",
							[$current_user]
						);

					}

				})


				/*==================================================
				ACTIVE RECORDS
				==================================================*/

				->whereNull(
					'teves_cashiers_report.deleted_at'
				)


				/*==================================================
				CASHIER REPORT TYPE
				==================================================*/

				->where(
					'teves_cashiers_report.cashier_report_type',
					'FUEL'
				)
				

				/*==================================================
				USER JOIN
				==================================================*/

				->leftJoin('user_tb', function ($join) {

					$join->on(
						'user_tb.user_id',
						'=',
						'teves_cashiers_report.user_idx'
					)
					->whereNull('user_tb.deleted_at');

				})


				/*==================================================
				BRANCH JOIN
				==================================================*/

				->leftJoin('teves_branch_table', function ($join) {

					$join->on(
						'teves_branch_table.branch_id',
						'=',
						'teves_cashiers_report.teves_branch'
					)
					->whereNull('teves_branch_table.deleted_at');

				});


			/*======================================================
			BRANCH FILTER
			======================================================*/

			if (!empty($filterBranch)) {

				$data->where(
					'teves_cashiers_report.teves_branch',
					$filterBranch
				);

			}


			/*======================================================
			DATE FROM
			======================================================*/

			if (!empty($filterDateFrom)) {

				$data->whereDate(
					'teves_cashiers_report.report_date',
					'>=',
					$filterDateFrom
				);

			}


			/*======================================================
			DATE TO
			======================================================*/

			if (!empty($filterDateTo)) {

				$data->whereDate(
					'teves_cashiers_report.report_date',
					'<=',
					$filterDateTo
				);

			}


			/*======================================================
			SHIFT FILTER
			======================================================*/

			if (!empty($filterShift)) {

				$data->where(
					'teves_cashiers_report.shift',
					$filterShift
				);

			}


			/*======================================================
			CUSTOM SEARCH
			======================================================*/

			if ($search !== '') {

				$searchValue = '%' . $search . '%';

				$data->where(function ($q) use ($searchValue) {

					$q->where(
						'teves_cashiers_report.cashiers_name',
						'LIKE',
						$searchValue
					)

					->orWhere(
						'teves_cashiers_report.forecourt_attendant',
						'LIKE',
						$searchValue
					)

					->orWhere(
						'user_tb.user_real_name',
						'LIKE',
						$searchValue
					)

					->orWhere(
						'teves_branch_table.branch_code',
						'LIKE',
						$searchValue
					)

					->orWhere(
						'teves_cashiers_report.shift',
						'LIKE',
						$searchValue
					);

				});

			}


			/*======================================================
			SELECT
			======================================================*/

			$data->select([
				'teves_cashiers_report.cashiers_report_id',
				'teves_cashiers_report.user_idx',
				'user_tb.user_real_name',
				'teves_branch_table.branch_code',
				'teves_cashiers_report.cashiers_name',
				'teves_cashiers_report.forecourt_attendant',
				'teves_cashiers_report.report_date',
				'teves_cashiers_report.shift',
				'teves_cashiers_report.created_at',
				'teves_cashiers_report.updated_at'
			]);


			return DataTables::of($data)
					->addIndexColumn()
					->addColumn('action', function($row){
						
						$startTimeStamp = strtotime($row->created_at);
						$endTimeStamp = strtotime(date('y-m-d'));
						$timeDiff = abs($endTimeStamp - $startTimeStamp);
						$numberDays = $timeDiff/86400;  // 86400 seconds in one day (3600 for 1hr)
						// and you might want to convert to integer
						$numberDays = intval($numberDays);
						
						if(Session::get('UserType')=="SUAdmin" || Session::get('UserType')=="Admin"){
							
							$actionBtn = '
							<div align="center" class="action_table_menu_client">
							<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-printer-fill btn_icon_table btn_icon_table_view" onclick="printCashierReportPDF('.$row->cashiers_report_id.')"></a>
							<a href="cashiers_report_form_fuel/'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-pencil-fill btn_icon_table btn_icon_table_edit" id="editCashiersReport"></a>
							<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-danger btn-circle btn-sm bi-trash3-fill btn_icon_table btn_icon_table_delete" id="deleteCashiersReport"></a>
							</div>';
							
						}
						else if( Session::get('UserType')=="Supervisor"){
							
							if($numberDays>=1){
								$actionBtn = '
								<div align="center" class="action_table_menu_client">
								<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-printer-fill btn_icon_table btn_icon_table_view" onclick="printCashierReportPDF('.$row->cashiers_report_id.')"></a>
								</div>';
							}
							else{
								
								/*Only the Encoder of the Report is allowed to Edit*/
								if(Session::get('loginID')==$row->user_idx){
								
									$actionBtn = '
									<div align="center" class="action_table_menu_client">
									<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-printer-fill btn_icon_table btn_icon_table_view" onclick="printCashierReportPDF('.$row->cashiers_report_id.')"></a>
									<a href="cashiers_report_form_fuel/'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-pencil-fill btn_icon_table btn_icon_table_edit" id="editCashiersReport"></a>
									<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-danger btn-circle btn-sm bi-trash3-fill btn_icon_table btn_icon_table_delete" id="deleteCashiersReport"></a>
									</div>';
								
								}else{
									
									$actionBtn = '
									<div align="center" class="action_table_menu_client">
									<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-printer-fill btn_icon_table btn_icon_table_view" onclick="printCashierReportPDF('.$row->cashiers_report_id.')"></a>
									</div>';
								
								}
								
								
							}
							
						}
						elseif(Session::get('UserType')=="Accounting_Staff"){
							
							$actionBtn = '
							<div align="center" class="action_table_menu_client">
							<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-printer-fill btn_icon_table btn_icon_table_view" onclick="printCashierReportPDF('.$row->cashiers_report_id.')"></a>
							</div>';
							
						}
						else{
							
							/*If Older that or equal to 1 Day the Available Menu is View Only*/
							/*This is Compared to the Date Created*/
							if($numberDays>=1){
								$actionBtn = '
								<div align="center" class="action_table_menu_client">
								<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-printer-fill btn_icon_table btn_icon_table_view" onclick="printCashierReportPDF('.$row->cashiers_report_id.')"></a>
								</div>';
							}
							else{
								
								/*Only the Encoder of the Report is allowed to Edit*/
								if(Session::get('loginID')==$row->user_idx){
								
									$actionBtn = '
									<div align="center" class="action_table_menu_client">
									<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-printer-fill btn_icon_table btn_icon_table_view" onclick="printCashierReportPDF('.$row->cashiers_report_id.')"></a>
									<a href="cashiers_report_form_fuel/'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-pencil-fill btn_icon_table btn_icon_table_edit" id="editCashiersReport"></a>
									<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-danger btn-circle btn-sm bi-trash3-fill btn_icon_table btn_icon_table_delete" id="deleteCashiersReport"></a>
									</div>';
								
								}else{
									
									$actionBtn = '
									<div align="center" class="action_table_menu_client">
									<a href="#" data-id="'.$row->cashiers_report_id.'" class="btn-warning btn-circle btn-sm bi bi-printer-fill btn_icon_table btn_icon_table_view" onclick="printCashierReportPDF('.$row->cashiers_report_id.')"></a>
									</div>';
								
								}
								
							}
							
						}
						
						return $actionBtn;
						
					})
					->addColumn('created_at_dt_format', function($row){						
						return $row->created_at;
					})
					
					->addColumn('updated_at_dt_format', function($row){		
					
						if($row->updated_at=="0000-00-00 00:00:00"){
							return "$row->updated_at";
						}else{
							return "0000-00-00 00:00:00";
						}
					})
					->rawColumns(['action'])
					->make(true);
		}
		}
    }

	public function create_cashier_report_post(Request $request){

		$request->validate([
			'report_date'   		=> ['required',Rule::unique('teves_cashiers_report')->where( 
										fn ($query) =>$query
											->where('report_date', $request->report_date)
											->where('teves_branch', $request->teves_branch)
											->where('shift', $request->shift)
											->where('shift', $request->shift)
											->where('cashier_report_type', 'FUEL')
										->whereNull('deleted_at') // ignore deleted rows
										)],
			'teves_branch'   		=> ['required',Rule::unique('teves_cashiers_report')->where( 
										fn ($query) =>$query
											->where('report_date', $request->report_date)
											->where('teves_branch', $request->teves_branch)
											->where('shift', $request->shift) 
											->where('cashier_report_type', 'FUEL')
										->whereNull('deleted_at') // ignore deleted rows
										)],
			'forecourt_attendant'   => 'required',
			'cashiers_name'   		=> 'required',
			'shift'   				=> ['required',Rule::unique('teves_cashiers_report')->where( 
										fn ($query) =>$query
											->where('report_date', $request->report_date)
											->where('teves_branch', $request->teves_branch)
											->where('shift', $request->shift)
											->where('cashier_report_type', 'FUEL')
										->whereNull('deleted_at') // ignore deleted rows
										)]
        ], 
        [
			'teves_branch.required' => 'Branch is required',
			'report_date.required' => 'Report Date is required',
			'forecourt_attendant.required' => "Empoyee's on Duty is required",
			'cashiers_name.required' => "Cashier's Name is required",
			'shift.required' => "Shift is required"
        ]
		);
		
			@$_cashiers_report_no = CashiersReportModel::latest()->first()->cashiers_report_id;
			$cashiers_report_no = $_cashiers_report_no + 100;
			
			$CashiersReportCreate = new CashiersReportModel();
			$CashiersReportCreate->user_idx 				= Session::get('loginID');
			$CashiersReportCreate->cashiers_report_no 		= $cashiers_report_no;
			$CashiersReportCreate->teves_branch 			= $request->teves_branch;
			$CashiersReportCreate->cashiers_name 			= $request->cashiers_name;
			$CashiersReportCreate->forecourt_attendant 		= $request->forecourt_attendant;
			$CashiersReportCreate->report_date 				= $request->report_date;
			$CashiersReportCreate->cashier_report_remarks 	= $request->cashier_report_remarks;
			$CashiersReportCreate->shift 					= $request->shift;
			$CashiersReportCreate->cashier_report_type = 'FUEL';
			$CashiersReportCreate->created_by_user_id 		= Session::get('loginID');
			$result = $CashiersReportCreate->save();
			
			/*Get Last ID*/
			$last_transaction_id = $CashiersReportCreate->cashiers_report_id;
			
			/*Initialized Cash On Hand*/
			$CashOnHand = new CashiersReportModel_P5();
			$CashOnHand->cashiers_report_id 	= $last_transaction_id;
			$CashOnHand->user_idx 				= Session::get('loginID');
			$CashOnHand->one_thousand_deno 		= 0;
			$CashOnHand->five_hundred_deno	 	= 0;
			$CashOnHand->two_hundred_deno 		= 0;
			$CashOnHand->one_hundred_deno 		= 0;
			$CashOnHand->fifty_deno 			= 0;
			$CashOnHand->twenty_deno 			= 0;
			$CashOnHand->ten_deno 				= 0;
			$CashOnHand->five_deno 				= 0;
			$CashOnHand->one_deno 				= 0;
			$CashOnHand->twenty_five_cent_deno 	= 0;
			$CashOnHand->cash_drop 				= 0;
			$result = $CashOnHand->save();
			
			if($result){
				return response()->json(array('success' => "Cashier's Report Information Successfully Created!", 'cashiers_report_id' => $last_transaction_id), 200);
			}
			else{
				return response()->json(['success'=>"Error on Insert Cashier's Report Information"]);
			}
			
	}

	public function update_cashier_report_post(Request $request){
		
		$request->validate([
			'report_date'   		=> ['required',Rule::unique('teves_cashiers_report')->where( 
										fn ($query) =>$query
											->where('report_date', $request->report_date)
											->where('teves_branch', $request->teves_branch)
											->where('shift', $request->shift)
											->where('cashiers_report_id', '<>',  $request->CashiersReportId )
											->where('cashier_report_type', 'FUEL')
										->whereNull('deleted_at') // ignore deleted rows											
										)],
			'teves_branch'   		=> ['required',Rule::unique('teves_cashiers_report')->where( 
										fn ($query) =>$query
											->where('report_date', $request->report_date)
											->where('teves_branch', $request->teves_branch)
											->where('shift', $request->shift)
											->where('cashiers_report_id', '<>',  $request->CashiersReportId )
											->where('cashier_report_type', 'FUEL')
										->whereNull('deleted_at') // ignore deleted rows			
										)],
			'forecourt_attendant'   => 'required',
			'cashiers_name'   		=> 'required',
			'shift'   				=> ['required',Rule::unique('teves_cashiers_report')->where( 
										fn ($query) =>$query
											->where('report_date', $request->report_date)
											->where('teves_branch', $request->teves_branch)
											->where('shift', $request->shift)
											->where('cashiers_report_id', '<>',  $request->CashiersReportId )
											->where('cashier_report_type', 'FUEL')
										->whereNull('deleted_at') // ignore deleted rows			
										)]
        ], 
        [
			'teves_branch.required' => 'Branch is required',
			'report_date.required' => 'Report Date is required',
			'forecourt_attendant.required' => "Empoyee's on Duty is required",
			'cashiers_name.required' => "Cashier's Name is required",
			'shift.required' => "Shift is required"
        ]
		);

			$CashiersReportCreate = new CashiersReportModel();
			$CashiersReportCreate = CashiersReportModel::find($request->CashiersReportId);
			$CashiersReportCreate->teves_branch 			= $request->teves_branch;
			$CashiersReportCreate->cashiers_name 			= $request->cashiers_name;
			$CashiersReportCreate->forecourt_attendant 		= $request->forecourt_attendant;
			$CashiersReportCreate->report_date 				= $request->report_date;
			$CashiersReportCreate->shift 					= $request->shift;
			$CashiersReportCreate->cashier_report_remarks 	= $request->cashier_report_remarks;
			$CashiersReportCreate->updated_by_user_id 		= Session::get('loginID');
			$result = $CashiersReportCreate->update();
			
			if($result){
				return response()->json(array('success' => "Cashier's Report Information Successfully Updated!", 'cashiers_report_id' => $request->CashiersReportId), 200);
			}
			else{
				return response()->json(['success'=>"Error on Insert Cashier's Report Information"]);
			}
			
	}


	/*==================================================
	FETCH CASHIER REPORT INFORMATION
	==================================================*/

	public function cashiers_report_info(Request $request)
	{
		$CashiersReportID =
			$request->CashiersReportID;


		$data = CashiersReportModel::where(
			'teves_cashiers_report.cashiers_report_id',
			$CashiersReportID
		)


		/*==================================================
		USER
		==================================================*/

		->leftJoin('user_tb', function ($join)
		{
			$join->on(
				'user_tb.user_id',
				'=',
				'teves_cashiers_report.user_idx'
			)

			->whereNull(
				'user_tb.deleted_at'
			);
		})


		/*==================================================
		BRANCH
		==================================================*/

		->leftJoin('teves_branch_table', function ($join)
		{
			$join->on(
				'teves_branch_table.branch_id',
				'=',
				'teves_cashiers_report.teves_branch'
			)

			->whereNull(
				'teves_branch_table.deleted_at'
			);
		})


		/*==================================================
		SELECT
		==================================================*/

		->get([

			'teves_cashiers_report.cashiers_report_id',

			/* USER */
			'user_tb.user_real_name',

			/* BRANCH */
			'teves_cashiers_report.teves_branch',
			'teves_branch_table.branch_code',

			/* CASHIER REPORT */
			'teves_cashiers_report.cashiers_name',

			'teves_cashiers_report.forecourt_attendant',

			'teves_cashiers_report.report_date',

			'teves_cashiers_report.shift',

			'teves_cashiers_report.cashier_report_remarks',

			'teves_cashiers_report.created_at',

			'teves_cashiers_report.updated_at'

		]);


		return response()->json($data);
	}


	public function delete_cashiers_report_info(Request $request){		
			
		$CashiersReportID = $request->CashiersReportID;
		CashiersReportModel::find($CashiersReportID)->delete();
		
		/*Delete Component*/
		/*P1*/
		CashiersReportModel_P1::where('cashiers_report_id', $CashiersReportID)->delete();
		/*P2*/
		CashiersReportModel_P2::where('cashiers_report_id', $CashiersReportID)->delete();
		/*P3*/
		CashiersReportModel_P3::where('cashiers_report_id', $CashiersReportID)->delete();
		/*P4*/
		CashiersReportModel_P4::where('cashiers_report_id', $CashiersReportID)->delete();
		/*P5*/
		CashiersReportModel_P5::where('cashiers_report_id', $CashiersReportID)->delete();
		/*P6*/
		CashiersReportModel_p6::where('cashiers_report_idx', $CashiersReportID)->delete();
		/*P8*/
		CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportID)->delete();
		
		/*Delete SO and Billing ITEM*/
		SOBillingTransactionModel::where('cashiers_report_idx', $CashiersReportID)->delete();
		BillingTransactionModel::where('cashiers_report_idx', $CashiersReportID)->delete();
		
		return 'Deleted';
		
	}
	

	public function cashiers_report_form($CashiersReportId){
		
		
		if(Session::has('loginID')){
			
			$data = array();	
			
			$data = User::where('user_id', '=', Session::get('loginID'))->first();
			$client_data = ClientModel::all();
			$bank_list = BankModel::all();
			if($data->user_branch_access_type=='ALL'){
				
				$teves_branch = TevesBranchModel::all();
			
			}else{
				
				$userID = Session::get('loginID');
				
				$teves_branch = TevesBranchModel::leftJoin('teves_user_branch_access', function($q) use ($userID)
				{
					$q->on('teves_branch_table.branch_id', '=', 'teves_user_branch_access.branch_idx');
				})
							
							->where('teves_user_branch_access.user_idx', '=', $userID)
							->get([
							'teves_branch_table.branch_id',
							'teves_user_branch_access.user_idx',
							'teves_user_branch_access.branch_idx',
							'teves_branch_table.branch_code',
							'teves_branch_table.branch_name'
							]);
				
			}	
			
		$title = "Cashier's Report";
		
		$userId = Session::get('loginID');
		$product_data = ProductModel::select('teves_product_table.*')
		->join('teves_user_product_category_access as upca', function ($join) use ($userId) {
			$join->on('teves_product_table.category_idx', '=', 'upca.category_idx')
				 ->where('upca.user_idx', $userId);
		})
		->whereNull('teves_product_table.deleted_at')
		->orderBy('product_name')
		->get();
		
		$CashiersReportData = CashiersReportModel::where('cashiers_report_id', $CashiersReportId)
			->join('user_tb', 'user_tb.user_id', '=', 'teves_cashiers_report.user_idx')
            ->get([				
			'teves_cashiers_report.cashiers_report_id',
			'teves_cashiers_report.cashiers_report_no',
			'user_tb.user_real_name',
			'teves_cashiers_report.teves_branch',
			'teves_cashiers_report.cashiers_name',
			'teves_cashiers_report.forecourt_attendant',
			'teves_cashiers_report.report_date',
			'teves_cashiers_report.shift',
			'teves_cashiers_report.cashier_report_remarks',
			'teves_cashiers_report.created_at',
			'teves_cashiers_report.updated_at']);
			
		return view("pages.cashiers_report_form_main", compact('data','title','CashiersReportData','product_data','CashiersReportId','teves_branch','client_data','bank_list'));	
		
		}
		
	}

	public function cashiers_report_form_fuel($CashiersReportId){
		
		
		if(Session::has('loginID')){
			
			$data = array();	
			
			$data = User::where('user_id', '=', Session::get('loginID'))->first();
			$client_data = ClientModel::all();
			$bank_list = BankModel::all();
			if($data->user_branch_access_type=='ALL'){
				
				$teves_branch = TevesBranchModel::all();
			
			}else{
				
				$userID = Session::get('loginID');
				
				$teves_branch = TevesBranchModel::leftJoin('teves_user_branch_access', function($q) use ($userID)
				{
					$q->on('teves_branch_table.branch_id', '=', 'teves_user_branch_access.branch_idx');
				})
							
							->where('teves_user_branch_access.user_idx', '=', $userID)
							->get([
							'teves_branch_table.branch_id',
							'teves_user_branch_access.user_idx',
							'teves_user_branch_access.branch_idx',
							'teves_branch_table.branch_code',
							'teves_branch_table.branch_name'
							]);
				
			}	
			
		$title = "Cashier's Report";
		
		//$product_data = ProductModel::all();
		$userId = Session::get('loginID');
		$product_data = ProductModel::select('teves_product_table.*')
		->join('teves_user_product_category_access as upca', function ($join) use ($userId) {
			$join->on('teves_product_table.category_idx', '=', 'upca.category_idx')
				 ->where('upca.user_idx', $userId);
		})
		->whereNull('teves_product_table.deleted_at')
		->orderBy('product_name')
		->get();
		
		$CashiersReportData = CashiersReportModel::where('cashiers_report_id', $CashiersReportId)
			->join('user_tb', 'user_tb.user_id', '=', 'teves_cashiers_report.user_idx')
            ->get([				
			'teves_cashiers_report.cashiers_report_id',
			'teves_cashiers_report.cashiers_report_no',
			'user_tb.user_real_name',
			'teves_cashiers_report.teves_branch',
			'teves_cashiers_report.cashiers_name',
			'teves_cashiers_report.forecourt_attendant',
			'teves_cashiers_report.report_date',
			'teves_cashiers_report.shift',
			'teves_cashiers_report.cashier_report_remarks',
			'teves_cashiers_report.created_at',
			'teves_cashiers_report.updated_at']);
			
		return view("pages.cashiers_report_form.index", compact('data','title','CashiersReportData','product_data','CashiersReportId','teves_branch','client_data','bank_list'));	
		
		}
		
	}


	/*Part Two (Other Reports)*/
		
	
	
	

	
	
	

	/*Part Three (MSC Reports)*/
		
	
	
	
    

    

	
	
	
	
	
	
	
											
	/*Part Four (MSC Reports)*/
	public function save_cashiers_report_PH4(Request $request){	

		$request->validate([
			'description_p4'  	=> 'required',
			'amount_p4'  		=> 'required'		
        ], 
        [
			'description_p4.required' 	=> 'Description is Required',
			'amount_p4.required' 		=> 'Amount is Required',
        ]
		);
			
			/*Get Cashier Report ID*/
			$CashiersReportId = $request->CashiersReportId;
			
			$description_p4		= $request->description_p4;
			$amount_p4 			= $request->amount_p4;
			
			$CHPH4_ID 			= $request->CHPH4_ID;

								if($CHPH4_ID=='' || $CHPH4_ID ==0){	
								
									$CashiersReportModel_P4 = new CashiersReportModel_P4();
									
									$CashiersReportModel_P4->user_idx 				= Session::get('loginID');
									$CashiersReportModel_P4->cashiers_report_id 	= $CashiersReportId;
									$CashiersReportModel_P4->description_p4 		= $description_p4;
									$CashiersReportModel_P4->amount_p4 				= $amount_p4;
									
									$result = $CashiersReportModel_P4->save();
									
									if($result){
										return response()->json(['success'=>'Successfully Created!']);
									}
									else{
										return response()->json(['success'=>'Error on Creation']);
									}
									
								}else{
																	
									$CashiersReportModel_P4 = new CashiersReportModel_P4();
									$CashiersReportModel_P4 = CashiersReportModel_P4::find($CHPH4_ID);
									$CashiersReportModel_P4->description_p4 		= $description_p4;
									$CashiersReportModel_P4->amount_p4 				= $amount_p4;
									
									$result = $CashiersReportModel_P4->update();
									
									if($result){
										return response()->json(['success'=>'Successfully Updated!']);
									}
									else{
										return response()->json(['success'=>'Error on Updated']);
									}
									
								}
								
	}	
	
	public function get_cashiers_report_p4(Request $request){		
	
			$data =  CashiersReportModel_P4::where('cashiers_report_id', $request->CashiersReportId)
				->orderBy('cashiers_report_p4_id', 'asc')
              	->get([
					'teves_cashiers_report_p4.cashiers_report_p4_id',
					'teves_cashiers_report_p4.description_p4',
					'teves_cashiers_report_p4.amount_p4'
					]);
		
			return response()->json($data);
	}

	public function cashiers_report_p4_info(Request $request){

		$CHPH4_ID = $request->CHPH4_ID;
		
		$data =  CashiersReportModel_P4::where('cashiers_report_p4_id', $CHPH4_ID)
				->get([
					'teves_cashiers_report_p4.cashiers_report_p4_id',
					'teves_cashiers_report_p4.description_p4',
					'teves_cashiers_report_p4.amount_p4'
					]);			
					
		return response()->json($data);
		
	}
	
	public function delete_cashiers_report_p4(Request $request){		
			
		$CHPH4_ID = $request->CHPH4_ID;
		CashiersReportModel_P4::find($CHPH4_ID)->delete();
		return 'Deleted';
		
	}

	/*Part 5 - Cash on Hand*/
	public function cashiers_report_p5_info(Request $request){
		
		$CashiersReportID = $request->CashiersReportId;
		
		$data = CashiersReportModel_P5::where('cashiers_report_id', $CashiersReportID)
            ->get([	
			'teves_cashiers_report_p5.cashiers_report_p5_id',			
			'teves_cashiers_report_p5.one_thousand_deno',
			'teves_cashiers_report_p5.five_hundred_deno',
			'teves_cashiers_report_p5.two_hundred_deno',
			'teves_cashiers_report_p5.one_hundred_deno',
			'teves_cashiers_report_p5.fifty_deno',
			'teves_cashiers_report_p5.twenty_deno',
			'teves_cashiers_report_p5.ten_deno',
			'teves_cashiers_report_p5.five_deno',
			'teves_cashiers_report_p5.one_deno',
			'teves_cashiers_report_p5.twenty_five_cent_deno',
			'teves_cashiers_report_p5.cash_drop'
			]);
		
		return response()->json($data);
					
	}

		public function getCashOnHand(Request $request)
	{
		$request->merge(['CashiersReportId' => $request->input('cash_report_id')]);
		$response = $this->cashiers_report_p5_info($request);
		$rows = $response->getData(true);
		foreach ($rows as &$row) {
			$row['cash_on_hand_id'] = $row['cashiers_report_p5_id'];
			unset($row['cashiers_report_p5_id']);
		}
		return response()->json($rows);
	}

	public function saveCashOnHand(Request $request)
	{
		$request->merge(['CHPH5_ID' => $request->input('cash_on_hand_id')]);
		return $this->save_cashiers_report_PH5($request);
	}
public function save_cashiers_report_PH5(Request $request){
		
		$request->validate([
			'one_thousand_deno'   		=> 'required',
			'five_hundred_deno'   		=> 'required',
			'two_hundred_deno'   		=> 'required',
			'one_hundred_deno'   		=> 'required',
			'fifty_deno'   				=> 'required',
			'twenty_deno'   			=> 'required',
			'ten_deno'   				=> 'required',
			'five_deno'   				=> 'required',
			'one_deno'   				=> 'required',
			'twenty_five_cent_deno'   	=> 'required',
			'cash_drop'   				=> 'required'
        ], 
        [	'one_thousand_deno'   		=> 'One Thousand peso denomination is required',
			'five_hundred_deno'   		=> 'Five hundred peso denomination is  required',
			'two_hundred_deno'   		=> 'Two hundred peso denomination is required',
			'one_hundred_deno'   		=> 'One hundred peso denomination is required',
			'fifty_deno'   				=> 'Fifty peso denomination is required',
			'twenty_deno'   			=> 'Twenty peso denomination is required',
			'ten_deno'   				=> 'Ten peso denomination is required',
			'five_deno'   				=> 'Five peso denomination is required',
			'one_deno'   				=> 'One peso denomination is required',
			'twenty_five_cent_deno'   	=> 'Twenty is required',
			'cash_drop.required' => 'Cash Drop is required'
        ]
		);
		
			$CashOnHand = new CashiersReportModel_P5();
			$CashOnHand = CashiersReportModel_P5::find($request->CHPH5_ID);
			$CashOnHand->one_thousand_deno 		= $request->one_thousand_deno;
			$CashOnHand->five_hundred_deno	 	= $request->five_hundred_deno;
			$CashOnHand->two_hundred_deno 		= $request->two_hundred_deno;
			$CashOnHand->one_hundred_deno 		= $request->one_hundred_deno;
			$CashOnHand->fifty_deno 			= $request->fifty_deno;
			$CashOnHand->twenty_deno 			= $request->twenty_deno;
			$CashOnHand->ten_deno 				= $request->ten_deno;
			$CashOnHand->five_deno 				= $request->five_deno;
			$CashOnHand->one_deno 				= $request->one_deno;
			$CashOnHand->twenty_five_cent_deno  = $request->twenty_five_cent_deno;;
			$CashOnHand->cash_drop 				= $request->cash_drop;
			
			$result = $CashOnHand->update();
			
			if($result){
				return response()->json(array('success' => "Cash On Hand Successfully Updated!"));
			}
			else{
				return response()->json(['success'=>"Error on Insert Cashier's Cash on Hand Report Information"]);
			}
			
	}	
	
			
	
	/**/
	

	
	
	
	
	public function cashiers_report_summary_info(Request $request){

		$CashiersReportId = $request->CashiersReportId;
		
		$PH1_SUM =  CashiersReportModel_P1::where('teves_cashiers_report_p1.cashiers_report_id', $CashiersReportId)
        ->sum('order_total_amount');

		$PH2_SUM =  CashiersReportModel_P2::where('teves_cashiers_report_p2.cashiers_report_id', $CashiersReportId)
        ->sum('order_total_amount');
		
		$PH3_SUM =  CashiersReportModel_P3::where('teves_cashiers_report_p3.cashiers_report_id', $CashiersReportId)
		->whereNull('teves_cashiers_report_p3.deleted_at')
        ->sum('order_total_amount');
		$FuelExpensesTotal = DB::table('teves_cashiers_report_fuel_expenses')
			->where('cashiers_report_id', $CashiersReportId)->whereNull('deleted_at')->sum('amount');
		
		$PH4_SUM =  CashiersReportModel_P4::where('teves_cashiers_report_p4.cashiers_report_id', $CashiersReportId)
        ->sum('amount_p4');
		
		$_PH5_SUM = CashiersReportModel_P5::where('cashiers_report_id', $CashiersReportId)
            ->get([	
			'teves_cashiers_report_p5.cashiers_report_p5_id',			
			'teves_cashiers_report_p5.one_thousand_deno',
			'teves_cashiers_report_p5.five_hundred_deno',
			'teves_cashiers_report_p5.two_hundred_deno',
			'teves_cashiers_report_p5.one_hundred_deno',
			'teves_cashiers_report_p5.fifty_deno',
			'teves_cashiers_report_p5.twenty_deno',
			'teves_cashiers_report_p5.ten_deno',
			'teves_cashiers_report_p5.five_deno',
			'teves_cashiers_report_p5.one_deno',
			'teves_cashiers_report_p5.twenty_five_cent_deno',
			'teves_cashiers_report_p5.cash_drop'
			]);
			
		$PH8_SUM_check_payment_amount = CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportId)
			->where('payment_type', 'check')
			->sum('payment_amount');

		$PH8_SUM_limitless_payment_amount = CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportId)
			->where('payment_type', 'limitless')
			->sum('payment_amount');

		$PH8_SUM_credit_debit_payment_amount = CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportId)
			->where('payment_type', 'credit_debit')
			->sum('payment_amount');

		$PH8_SUM_gcash_payment_amount = CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportId)
			->where('payment_type', 'gcash')
			->sum('payment_amount');

		
		
		$one_thousand_deno 		= $_PH5_SUM[0]->one_thousand_deno * 1000;
		
		$five_hundred_deno 		= $_PH5_SUM[0]->five_hundred_deno * 500;
		$two_hundred_deno 		= $_PH5_SUM[0]->two_hundred_deno * 200;
		$one_hundred_deno 		= $_PH5_SUM[0]->one_hundred_deno * 100;
		
		$fifty_deno 			= $_PH5_SUM[0]->fifty_deno * 50;
		$twenty_deno 			= $_PH5_SUM[0]->twenty_deno * 20;
		$ten_deno 				= $_PH5_SUM[0]->ten_deno * 10;
		
		$five_deno 				= $_PH5_SUM[0]->five_deno * 5;
		$one_deno 				= $_PH5_SUM[0]->one_deno * 1;
		
		$twenty_five_cent_deno 	= $_PH5_SUM[0]->twenty_five_cent_deno * 0.25;
		
		$cash_drop 	= $_PH5_SUM[0]->cash_drop;
		
		$PH5_SUM = $cash_drop + $one_thousand_deno + $five_hundred_deno + $two_hundred_deno + $one_hundred_deno + $fifty_deno + $twenty_deno + $ten_deno + $five_deno + $one_deno + $twenty_five_cent_deno;
        		
		if($CashiersReportId!=0){
				return response()->json(array('success' => "Success",
				'fuel_sales_total' => $PH1_SUM,
				'other_sales_total' => $PH2_SUM,
				'miscellaneous_total' => $PH3_SUM,
					'fuel_expenses_total' => $FuelExpensesTotal,
				'theoretical_sales' => $PH4_SUM,
				'cash_on_hand' => $PH5_SUM,
				'total_check_payment_amount' => $PH8_SUM_check_payment_amount,
				'total_limitless_payment_amount' => $PH8_SUM_limitless_payment_amount,
				'total_credit_debit_payment_amount' => $PH8_SUM_credit_debit_payment_amount,
				'total_gcash_payment_amount' => $PH8_SUM_gcash_payment_amount
				), 200);
		}
		else{
				return response()->json(['success'=>"Error on Load"]);
		}
			
	}
		
		
	public function cashiers_report_update_summary_info(Request $request){

		$CashiersReportId = $request->CashiersReportId;
		
		if ($CashiersReportId != 0) {

			// =========================
			// PH1 - FUEL SALES
			// =========================
			$PH1_SUM = CashiersReportModel_P1::where('cashiers_report_id', $CashiersReportId)
				->sum('order_total_amount');

			// =========================
			// PH2 - OTHER SALES
			// =========================
			$PH2_SUM = CashiersReportModel_P2::where('cashiers_report_id', $CashiersReportId)
				->sum('order_total_amount');

			// =========================
			// PH3 - SPLIT (SALES / DISCOUNT / CASHOUT)
			// =========================
			$misc = CashiersReportModel_P3::where('cashiers_report_id', $CashiersReportId)
				->whereNull('deleted_at')
				->selectRaw("
					SUM(CASE WHEN miscellaneous_items_type = 'SALES_CREDIT' THEN order_total_amount ELSE 0 END) as sales_credit,
					SUM(CASE WHEN miscellaneous_items_type = 'DISCOUNTS' THEN order_total_amount ELSE 0 END) as discount,
					SUM(CASE WHEN miscellaneous_items_type IN ('CASHOUT','OTHERS') THEN order_total_amount ELSE 0 END) as cashout_other
				")
				->first();

			$sales_credit  = $misc->sales_credit ?? 0;
			$discount      = $misc->discount ?? 0;
			$cashout_other = $misc->cashout_other ?? 0;
			$fuelExpensesTotal = DB::table('teves_cashiers_report_fuel_expenses')
				->where('cashiers_report_id', $CashiersReportId)->whereNull('deleted_at')->sum('amount');
			$cashout_other += $fuelExpensesTotal;

			// =========================
			// PH4 - THEORETICAL SALES (existing)
			// =========================
			$PH4_SUM = CashiersReportModel_P4::where('cashiers_report_id', $CashiersReportId)
				->sum('amount_p4');

			// =========================
			// PH5 - CASH ON HAND (OPTIMIZED)
			// =========================
			$p5 = CashiersReportModel_P5::where('cashiers_report_id', $CashiersReportId)->first();

			$PH5_SUM = 0;
			$cash_on_hand = 0;
			$cash_drop = 0;

			if ($p5) {
				$PH5_SUM =
					($p5->one_thousand_deno * 1000) +
					($p5->five_hundred_deno * 500) +
					($p5->two_hundred_deno * 200) +
					($p5->one_hundred_deno * 100) +
					($p5->fifty_deno * 50) +
					($p5->twenty_deno * 20) +
					($p5->ten_deno * 10) +
					($p5->five_deno * 5) +
					($p5->one_deno * 1) +
					($p5->twenty_five_cent_deno * 0.25) +
					($p5->cash_drop);
					
				$cash_on_hand =
					($p5->one_thousand_deno * 1000) +
					($p5->five_hundred_deno * 500) +
					($p5->two_hundred_deno * 200) +
					($p5->one_hundred_deno * 100) +
					($p5->fifty_deno * 50) +
					($p5->twenty_deno * 20) +
					($p5->ten_deno * 10) +
					($p5->five_deno * 5) +
					($p5->one_deno * 1) +
					($p5->twenty_five_cent_deno * 0.25);	
					
				$cash_drop =
					($p5->cash_drop);
			}

			// =========================
			// PH8 - NON CASH PAYMENTS (OPTIMIZED)
			// =========================
			$non_cash_payment = CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportId)
				->sum('payment_amount');

			// =========================
			// FINAL COMPUTATIONS
			// =========================

			// THEORETICAL SALES (correct formula)
			$theoretical_sales = ($PH1_SUM + $PH2_SUM) - ($sales_credit + $discount + $cashout_other);

			// TOTAL CASH SALES
			$total_cash_sales = $PH5_SUM + $non_cash_payment;

			// TOTAL SALES
			$total_sales = $total_cash_sales;

			// SHORT / OVER
			$short_over = $total_cash_sales - $theoretical_sales;

			// =========================
			// SAVE TO MAIN TABLE
			// =========================
			DB::table('teves_cashiers_report')
				->where('cashiers_report_id', $CashiersReportId)
				->update([
					'fuel_sales'        => $PH1_SUM,
					'other_sales'       => $PH2_SUM,
					'cash_transaction'  => $PH5_SUM,
					'cash_on_hand'  	=> $cash_on_hand,
					'cash_drop'  		=> $cash_drop,
					'discount'          => $discount,
					'cashout_other'     => $cashout_other,
					'theoretical_sales' => $theoretical_sales,
					'non_cash_payment'  => $non_cash_payment,
					'total_cash_sales'  => $total_cash_sales,
					'total_sales'       => $total_sales,
					'short_over'        => $short_over,
				]);

			// =========================
			// RESPONSE
			// =========================
			return response()->json([
				'success' => "Success",

				'fuel_sales_total'        => $PH1_SUM,
				'other_sales_total'       => $PH2_SUM,
				'sales_credit'            => $sales_credit,
				'discount'                => $discount,
				'cashout_other'           => $cashout_other,
					'fuel_expenses_total'    => $fuelExpensesTotal,
				'theoretical_sales'       => $theoretical_sales,
				'cash_on_hand'            => $PH5_SUM,
				'non_cash_payment'        => $non_cash_payment,
				'total_cash_sales'        => $total_cash_sales,
				'short_over'              => $short_over
			], 200);

		} else {
			return response()->json(['success' => "Error on Load"]);
		}
			
	}
		
				
		
	/*Print Via PDF*/
	public function generate_cashier_report_pdf(Request $request){

		$request->validate([
		  'CashiersReportId'      			=> 'required'
        ], 
        [
			'CashiersReportId.required' 	=> 'Please select a Client',
        ]
		);
		$CashiersReportId = $request->CashiersReportId;
		
		$CashiersReportData = CashiersReportModel::where('cashiers_report_id', $CashiersReportId)
			->join('user_tb', 'user_tb.user_id', '=', 'teves_cashiers_report.user_idx')
            ->get([				
			'teves_cashiers_report.cashiers_report_id',
			'user_tb.user_real_name',
			'teves_cashiers_report.teves_branch',
			'teves_cashiers_report.cashiers_name',
			'teves_cashiers_report.forecourt_attendant',
			'teves_cashiers_report.report_date',
			'teves_cashiers_report.shift',
			'teves_cashiers_report.created_at',
			'teves_cashiers_report.updated_at']);
		
		/*USER INFO*/
		$user_data = User::where('user_id', '=', Session::get('loginID'))->first();
          
		$title = 'Cashier Report';
		  
		$data_P1_premium_95 =  CashiersReportModel_P1::where('cashiers_report_id', $request->CashiersReportId)
			->where('teves_cashiers_report_p1.product_idx', 13)
			->join('teves_product_table', 'teves_product_table.product_id', '=', 'teves_cashiers_report_p1.product_idx')
			->leftjoin('teves_product_tank_table', 'teves_product_tank_table.tank_id', '=', 'teves_cashiers_report_p1.tank_idx')
			->leftjoin('teves_product_pump_table', 'teves_product_pump_table.pump_id', '=', 'teves_cashiers_report_p1.pump_idx')
				->orderBy('cashiers_report_p1_id', 'asc')
              	->get([
					'teves_product_table.product_id as product_idx',
					'teves_product_table.product_name',
					DB::raw('IFNULL(teves_product_tank_table.tank_name, "No Tank selected") as tank_name'),
					DB::raw('IFNULL(teves_product_pump_table.pump_name, "No Pump Selected") as pump_name'),
					'teves_cashiers_report_p1.product_price',
					'teves_cashiers_report_p1.cashiers_report_p1_id',
					'teves_cashiers_report_p1.cashiers_report_id',
					'teves_cashiers_report_p1.beginning_reading',
					'teves_cashiers_report_p1.closing_reading',
					'teves_cashiers_report_p1.calibration',
					'teves_cashiers_report_p1.order_quantity',
					'teves_cashiers_report_p1.order_total_amount'
					]); 
					
		$data_P1_super_regular =  CashiersReportModel_P1::where('cashiers_report_id', $request->CashiersReportId)
			->where('teves_cashiers_report_p1.product_idx', 11)
			->join('teves_product_table', 'teves_product_table.product_id', '=', 'teves_cashiers_report_p1.product_idx')
			->leftjoin('teves_product_tank_table', 'teves_product_tank_table.tank_id', '=', 'teves_cashiers_report_p1.tank_idx')
			->leftjoin('teves_product_pump_table', 'teves_product_pump_table.pump_id', '=', 'teves_cashiers_report_p1.pump_idx')
				->orderBy('cashiers_report_p1_id', 'asc')
              	->get([
					'teves_product_table.product_id as product_idx',
					'teves_product_table.product_name',
					DB::raw('IFNULL(teves_product_tank_table.tank_name, "No Tank selected") as tank_name'),
					DB::raw('IFNULL(teves_product_pump_table.pump_name, "No Pump Selected") as pump_name'),
					'teves_cashiers_report_p1.product_price',
					'teves_cashiers_report_p1.cashiers_report_p1_id',
					'teves_cashiers_report_p1.cashiers_report_id',
					'teves_cashiers_report_p1.beginning_reading',
					'teves_cashiers_report_p1.closing_reading',
					'teves_cashiers_report_p1.calibration',
					'teves_cashiers_report_p1.order_quantity',
					'teves_cashiers_report_p1.order_total_amount'
					]); 		

		$data_P1_diesel =  CashiersReportModel_P1::where('cashiers_report_id', $request->CashiersReportId)
			->where('teves_cashiers_report_p1.product_idx', 12)
			->join('teves_product_table', 'teves_product_table.product_id', '=', 'teves_cashiers_report_p1.product_idx')
			->leftjoin('teves_product_tank_table', 'teves_product_tank_table.tank_id', '=', 'teves_cashiers_report_p1.tank_idx')
			->leftjoin('teves_product_pump_table', 'teves_product_pump_table.pump_id', '=', 'teves_cashiers_report_p1.pump_idx')
				->orderBy('cashiers_report_p1_id', 'asc')
              	->get([
					'teves_product_table.product_id as product_idx',
					'teves_product_table.product_name',
					DB::raw('IFNULL(teves_product_tank_table.tank_name, "No Tank selected") as tank_name'),
					DB::raw('IFNULL(teves_product_pump_table.pump_name, "No Pump Selected") as pump_name'),
					'teves_cashiers_report_p1.product_price',
					'teves_cashiers_report_p1.cashiers_report_p1_id',
					'teves_cashiers_report_p1.cashiers_report_id',
					'teves_cashiers_report_p1.beginning_reading',
					'teves_cashiers_report_p1.closing_reading',
					'teves_cashiers_report_p1.calibration',
					'teves_cashiers_report_p1.order_quantity',
					'teves_cashiers_report_p1.order_total_amount'
					]);

    	$data_P2 =  CashiersReportModel_P2::where('cashiers_report_id', $request->CashiersReportId)
			->join('teves_product_table', 'teves_product_table.product_id', '=', 'teves_cashiers_report_p2.product_idx')
			->orderBy('cashiers_report_p2_id', 'asc')
            ->get([
					'teves_product_table.product_id as product_idx',
					'teves_product_table.product_name',
					'teves_cashiers_report_p2.product_price',
					'teves_cashiers_report_p2.cashiers_report_p2_id',
					'teves_cashiers_report_p2.cashiers_report_id',
					'teves_cashiers_report_p2.order_quantity',
					'teves_cashiers_report_p2.order_total_amount'
					]);

		$data_SALES_CREDIT =  CashiersReportModel_P3::where('cashiers_report_id', $request->CashiersReportId)
			->where('miscellaneous_items_type','=','SALES_CREDIT')
			->join('teves_product_table', 'teves_product_table.product_id', '=', 'teves_cashiers_report_p3.product_idx')
			->whereNull('teves_cashiers_report_p3.deleted_at')
			->leftjoin('teves_client_table', 'teves_client_table.client_id', '=', 'teves_cashiers_report_p3.client_idx')
				->get([
					'teves_product_table.product_name',
					'teves_client_table.client_name',
					'teves_product_table.product_id',
					'teves_cashiers_report_p3.miscellaneous_items_type',
					'teves_cashiers_report_p3.cashiers_report_p3_id',
					'teves_cashiers_report_p3.order_quantity',
					'teves_cashiers_report_p3.pump_price',
					'teves_cashiers_report_p3.unit_price',
					'teves_cashiers_report_p3.discounted_price',
					'teves_cashiers_report_p3.order_total_amount'
					]);		
					
		$data_DISCOUNTS =  CashiersReportModel_P3::where('cashiers_report_id', $request->CashiersReportId)
            ->where('miscellaneous_items_type','DISCOUNTS')
			->join('teves_product_table', 'teves_product_table.product_id', '=', 'teves_cashiers_report_p3.product_idx')
			->whereNull('teves_cashiers_report_p3.deleted_at')
				->orderBy('cashiers_report_p3_id', 'asc')
              	->get([
					'teves_product_table.product_id as product_idx',
					'teves_product_table.product_name',
					'teves_cashiers_report_p3.reference_no',
					'teves_cashiers_report_p3.pump_price',
					'teves_cashiers_report_p3.unit_price',
					'teves_cashiers_report_p3.discounted_price',
					'teves_cashiers_report_p3.cashiers_report_p3_id',
					'teves_cashiers_report_p3.cashiers_report_id',
					'teves_cashiers_report_p3.order_quantity',
					'teves_cashiers_report_p3.order_total_amount'
					]);
		
		$data_OTHERS =  CashiersReportModel_P3::where('cashiers_report_id', $request->CashiersReportId)
				->whereIn('miscellaneous_items_type', array('CASHOUT', 'OTHERS'))
				->whereNull('teves_cashiers_report_p3.deleted_at')
				->orderBy('cashiers_report_p3_id', 'asc')
              	->get([
					'teves_cashiers_report_p3.reference_no',
					'teves_cashiers_report_p3.cashiers_report_p3_id',
					'teves_cashiers_report_p3.cashiers_report_id',
					'teves_cashiers_report_p3.unit_price',
					'teves_cashiers_report_p3.order_quantity',
					'teves_cashiers_report_p3.order_total_amount'
					]);
		
		$data_theoretical_sales =  CashiersReportModel_P4::where('cashiers_report_id', $request->CashiersReportId)
			->orderBy('cashiers_report_p4_id', 'asc')
            ->get([
				'teves_cashiers_report_p4.cashiers_report_p4_id',
				'teves_cashiers_report_p4.description_p4',
				'teves_cashiers_report_p4.amount_p4'
				]);
		
		$data_Cash_on_hand = CashiersReportModel_P5::where('cashiers_report_id', $request->CashiersReportId)
            ->get([	
			'teves_cashiers_report_p5.cashiers_report_p5_id',			
			'teves_cashiers_report_p5.one_thousand_deno',
			'teves_cashiers_report_p5.five_hundred_deno',
			'teves_cashiers_report_p5.two_hundred_deno',
			'teves_cashiers_report_p5.one_hundred_deno',
			'teves_cashiers_report_p5.fifty_deno',
			'teves_cashiers_report_p5.twenty_deno',
			'teves_cashiers_report_p5.ten_deno',
			'teves_cashiers_report_p5.five_deno',
			'teves_cashiers_report_p5.one_deno',
			'teves_cashiers_report_p5.twenty_five_cent_deno',
			'teves_cashiers_report_p5.cash_drop'
			]);
		
		$data_PH6_inventory =  CashiersReportModel_p6::Join('teves_product_tank_table', 'teves_product_tank_table.tank_id', '=', 'teves_cashiers_report_p6.tank_idx')
					->Join('teves_product_table', 'teves_product_table.product_id', '=', 'teves_cashiers_report_p6.product_idx')
					->where('teves_cashiers_report_p6.cashiers_report_idx', $request->CashiersReportId)
					->orderBy('teves_cashiers_report_p6.product_idx', 'asc')
					->get([
						'teves_product_table.product_id',
						'teves_product_table.product_name',
						'teves_product_tank_table.tank_id',
						'teves_product_tank_table.tank_name',
						'teves_product_tank_table.tank_capacity',
						'teves_cashiers_report_p6.cashiers_report_p6_id',
						'teves_cashiers_report_p6.beginning_inventory',
						'teves_cashiers_report_p6.ugt_pumping',
						'teves_cashiers_report_p6.sales_in_liters',
						'teves_cashiers_report_p6.delivery',
						'teves_cashiers_report_p6.ending_inventory',
						'teves_cashiers_report_p6.book_stock',
						'teves_cashiers_report_p6.variance'
					]);
		/*
		$PH8_SUM_online_payment_amount =  CashiersReportModel_P8::where('teves_cashiers_report_p8.cashiers_report_idx', $CashiersReportId)
        ->sum('online_payment_amount');	
		
		$PH8_SUM_limitless_payment_amount =  CashiersReportModel_P8::where('teves_cashiers_report_p8.cashiers_report_idx', $CashiersReportId)
        ->sum('limitless_payment_amount');	
		
		$PH8_SUM_credit_debit_payment_amount =  CashiersReportModel_P8::where('teves_cashiers_report_p8.cashiers_report_idx', $CashiersReportId)
		->sum('credit_debit_payment_amount');	
		
		$PH8_SUM_gcash_payment_amount =  CashiersReportModel_P8::where('teves_cashiers_report_p8.cashiers_report_idx', $CashiersReportId)
		->sum('gcash_payment_amount');	
		*/
		$PH8_SUM_check_payment_amount = CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportId)
			->where('payment_type', 'check')
			->sum('payment_amount');
		
		$PH8_SUM_limitless_payment_amount = CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportId)
			->where('payment_type', 'limitless')
			->sum('payment_amount');

		$PH8_SUM_credit_debit_payment_amount = CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportId)
			->where('payment_type', 'credit_debit')
			->sum('payment_amount');

		$PH8_SUM_gcash_payment_amount = CashiersReportModel_P8::where('cashiers_report_idx', $CashiersReportId)
			->where('payment_type', 'gcash')
			->sum('payment_amount');
		
		$branch_header = TevesBranchModel::find($CashiersReportData[0]['teves_branch'], ['branch_code','branch_name','branch_tin','branch_address','branch_contact_number','branch_owner','branch_owner_title','branch_logo']);
		
        $pdf = PDF::loadView('printables.cashier_report_pdf', compact('title',
		'CashiersReportData',
		'data_P1_premium_95',
		'data_P1_super_regular',
		'data_P1_diesel', 'data_P2', 'data_SALES_CREDIT',
		'data_DISCOUNTS', 'data_OTHERS',
		'data_theoretical_sales',
		'data_Cash_on_hand',
		'branch_header',
		'data_PH6_inventory',
		'PH8_SUM_limitless_payment_amount',
		'PH8_SUM_credit_debit_payment_amount',
		'PH8_SUM_gcash_payment_amount',
		'PH8_SUM_check_payment_amount'
		));
		
		/*Download Directly*/
		/*Stream for Saving/Printing*/
		$pdf->setPaper('A4', 'portrait');/*Set to Landscape*/
		$pdf->render();
		return $pdf->stream($CashiersReportData[0]['cashiers_name'].".pdf");

	}

}
