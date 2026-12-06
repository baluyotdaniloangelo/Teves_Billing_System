<script type="text/javascript">
	function setReceivableStep(activeStep) {
		const steps = ['select', 'review', 'save'];
		steps.forEach(function(step, index) {
			const item = $('#cr-step-' + step);
			item.removeClass('is-active is-complete').removeAttr('aria-current');
			if (index + 1 < activeStep) item.addClass('is-complete');
			if (index + 1 === activeStep) item.addClass('is-active').attr('aria-current', 'step');
		});
		$('.cr-step-line').each(function(index) {
			$(this).toggleClass('is-complete', index + 1 < activeStep);
		});
	}

	function setBillingPreview(hasRecords, emptyMessage) {
		$('#billing_preview_empty').toggleClass('d-none', hasRecords);
		$('#billing_preview_loaded').toggleClass('d-none', !hasRecords);
		if (!hasRecords && emptyMessage) $('#billing_preview_empty_message').text(emptyMessage);
		if (hasRecords && typeof LoadBillingHistoryData !== 'undefined') {
			setTimeout(function() { LoadBillingHistoryData.columns.adjust().draw(false); }, 0);
		}
	}

	function getDatalistOption(listId, value) {
		const list = document.getElementById(listId);
		if (!list) return null;
		const options = Array.from(list.options);
		const clientInput = listId === 'client_name' ? document.getElementById('client_id') : null;
		const preferredClientId = clientInput && clientInput.dataset.prefillClientId;
		if (preferredClientId && clientInput.value === value) {
			const preferredOption = options.find(function(option) { return option.dataset.id === preferredClientId; });
			if (preferredOption) return preferredOption;
		}
		return options.find(function(option) { return option.value === value; }) || null;
	}

	function calculateBillingTotals(rows) {
		return rows.reduce(function(totals, row) {
			totals.amount += Number(row.order_total_amount) || 0;
			if (row.product_unit_measurement === 'L') totals.volume += Number(row.order_quantity) || 0;
			return totals;
		}, { amount: 0, volume: 0 });
	}

	function showFormErrors(form, fallbackMessage) {
		Array.from(form.querySelectorAll(':invalid')).forEach(function(input) {
			input.classList.add('is-invalid');
			const field = input.closest('.cr-field');
			const feedback = field ? field.querySelector('.invalid-feedback') : null;
			if (feedback && !feedback.textContent.trim()) feedback.textContent = fallbackMessage || 'This field is required.';
		});
	}

	function showReportRequestError(xhr) {
		const errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
		const fields = {
			client_idx: ['#client_id', '#client_idxError'],
			start_date: ['#start_date', '#start_dateError'],
			end_date: ['#end_date', '#end_dateError']
		};
		let hasValidationErrors = false;
		Object.keys(fields).forEach(function(key) {
			const message = errors[key] ? errors[key][0] : '';
			$(fields[key][1]).text(message);
			if (message) {
				hasValidationErrors = true;
				$(fields[key][0]).addClass('is-invalid');
			}
		});
		if (hasValidationErrors && document.getElementById('InvalidModal')) {
			bootstrap.Modal.getOrCreateInstance(document.getElementById('InvalidModal')).show();
			return;
		}
		$('#switch_notice_off').show();
		$('#sw_off').text('Unable to load billing records. Please try again.');
		setTimeout(function() { $('#switch_notice_off').fadeOut('slow'); }, 2500);
	}

	$(document).on('input change', '.cr-field .form-control, .cr-field .form-select', function() {
		if (!this.checkValidity()) return;
		this.classList.remove('is-invalid');
		const field = this.closest('.cr-field');
		const feedback = field ? field.querySelector('.invalid-feedback') : null;
		if (feedback) feedback.textContent = '';
	});

	$("#generate_report_form").on("submit", function(event){
		
			event.preventDefault();
	
					/*Reset Warnings*/
					$('#client_idxError').text('');
					$('#start_dateError').text('');
					$('#end_dateError').text('');							
					
			const filtersForm = document.getElementById('generate_report_form');
			filtersForm.classList.add('was-validated');

			const clientOption = getDatalistOption('client_name', $('#client_id').val());
			const client_idx = clientOption ? clientOption.dataset.id : '';
			let start_date 			= $("input[name=start_date]").val();
			let end_date 			= $("input[name=end_date]").val();
			let less_per_liter 		= $("input[name=less_per_liter]").val();
			
			let withholding_tax_percentage 	= $("input[name=withholding_tax_percentage]").val() / 100;
			let net_value_percentage 		= $("input[name=net_value_percentage]").val();
			let vat_value_percentage 		= $("input[name=vat_value_percentage]").val() / 100;
			
			let company_header 					= $("#company_header").val();	  
			$('#client_idxError').text('');
			$('#client_id').removeClass('is-invalid');
			if (!client_idx) {
				$('#client_id').addClass('is-invalid');
				$('#client_idxError').text('Choose a client from the suggestions.');
				return;
			}
			if (!filtersForm.checkValidity()) {
				showFormErrors(filtersForm, 'This field is required.');
				return;
			}
			if (start_date > end_date) {
				$('#end_date').addClass('is-invalid');
				$('#end_dateError').text('End date must be the same as or later than the start date.');
				return;
			}
			
			var _all_branches 				= $('.all_branches:checked').val() || 'off';
			var all_branches 				= (_all_branches ==="on") ? "YES":"NO";
			
			/*Call Function to Get the Grand Total Ammount, PO Range*/  
			
			  $.ajax({
				url: "/generate_report_recievable",
				type:"POST",
				//dataType: 'JSON',
				data:{
				  client_idx:client_idx,
				  start_date:start_date,
				  end_date:end_date,
				  company_header:company_header,
				  all_branches:all_branches,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){
				
				LoadBillingHistoryData.clear().draw();
				
				/*Call Function to Get the Client Name and Address*/
				get_client_details();
							
				  if(response && Array.isArray(response.data) && response.data.length > 0) {
					
					$('#client_idxError').text('');
					$('#start_dateError').text('');
					$('#end_dateError').text('');	
					
						const totals = calculateBillingTotals(response.data);
						var total_due = totals.amount;
						var total_liters = totals.volume;
						var total_liters_discount = 0;
						
						LoadBillingHistoryData.rows.add(response.data).draw();	
						setBillingPreview(true);
						setReceivableStep(2);
						
							total_liters_discount = total_liters * less_per_liter;
															
							const vatable_sales = total_due / net_value_percentage;
							$('#vatable_sales').text(vatable_sales.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							const vat_amount = vatable_sales * vat_value_percentage;
							$('#vat_amount').text(vat_amount.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							const with_holding_tax = vatable_sales * withholding_tax_percentage;
							$('#with_holding_tax').text(with_holding_tax.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							/*Set Grand Total and Billing Date*/
							let total_due_str = total_due.toLocaleString("en-PH", {maximumFractionDigits: 2});
							
							const total_amount_payable = total_due - (total_liters_discount + with_holding_tax); 				
													
							$('#total_due').text(total_due_str.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							$('#total_payable').text(total_amount_payable.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#total_liters_discount').text(total_liters_discount.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#total_volume').text(total_liters.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#report_less_per_liter').text(less_per_liter.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#amount_receivables').text(total_amount_payable.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							var start_date_new  = new Date(start_date);
							const start_date_new_format = start_date_new.toLocaleDateString("en-PH"); // 9/17/2016
							
							var end_date_new  = new Date(end_date);
							const end_date_new_format = end_date_new.toLocaleDateString("en-PH"); // 9/17/2016

							$('#po_info').text(start_date_new_format + ' - ' +end_date_new_format);	
							document.getElementById("receivable_description").value = start_date_new_format + ' - ' +end_date_new_format;							
							$('#billing_date_info').text('{{ strtoupper(now()->format("M/d/Y")) }}');	
								
							if(total_amount_payable==0){
								
								$("#download_options").html('');
								
								$("#save_options").html('');
								
							}else{
								
								$("#download_options").html('<div class="btn-group" role="group" aria-label="Basic outlined example" style="">'+
								'<button type="button" class="btn btn-outline-primary btn-sm bi-file-earmark-pdf" onclick="download_billing_report_pdf(0)"> PDF</button>'+
								'</div>');
								
								$("#save_options").html('<div class="btn-group" role="group" aria-label="Basic outlined example" style="">'+
								'<button type="button" class="btn btn-outline-primary btn-sm bi bi-save" onclick="ReceivableformOpen()"> Save as Receivables</button>'+
								'</div>');
								
							}
							
							

				  }else{
							LoadBillingHistoryData.clear().draw();
							setBillingPreview(true);
							setReceivableStep(1);
							$('#total_due, #total_payable, #total_volume, #vatable_sales, #vat_amount, #total_liters_discount, #with_holding_tax').text('0.00');
							$('#report_less_per_liter').text('0.00');
							$('#amount_receivables').text('0.00');
				 
							$("#download_options").html('');
							
							$("#save_options").html('');

				 }
				},
				beforeSend:function()
				{
					$('#loading_data').show();
					$('#generate_report_form button[type="submit"], button[form="generate_report_form"]').prop('disabled', true);
				},
				complete: function(){
					$('#loading_data').hide();
					$('#generate_report_form button[type="submit"], button[form="generate_report_form"]').prop('disabled', false);
				},
				error: function(error) { showReportRequestError(error); }
			   });
		
	  });
	  
	function reload_report_after_save(receivable_id){
		
			event.preventDefault();
	
					/*Reset Warnings*/
					$('#client_idxError').text('');
					$('#start_dateError').text('');
					$('#end_dateError').text('');		 
					
				$('#generate_report_form').addClass('was-validated');
 
			let selectedClient = getDatalistOption('client_name', $('#client_id').val());
			let client_idx = selectedClient ? selectedClient.dataset.id : '';
			let start_date 			= $("input[name=start_date]").val();
			let end_date 			= $("input[name=end_date]").val();
			let less_per_liter 		= $("input[name=less_per_liter]").val();
			
			let withholding_tax_percentage 	= $("input[name=withholding_tax_percentage]").val() / 100;
			let net_value_percentage 		= $("input[name=net_value_percentage]").val();
			let vat_value_percentage 		= $("input[name=vat_value_percentage]").val() / 100;
			/*Call Function to Get the Grand Total Ammount, PO Range*/  
			let company_header 					= $("#company_header").val();
			
			/*Added January 9, 2025*/
			var _all_branches 				= $('.all_branches:checked').val() || 'off';
			var all_branches 				= (_all_branches ==="on") ? "YES":"NO";
			
			  $.ajax({
				url: "/generate_report_recievable_after_saved",
				type:"POST",
				//dataType: 'JSON',
				data:{ 
				  receivable_id:receivable_id,
				  client_idx:client_idx,
				  start_date:start_date,
				  end_date:end_date,
				  company_header:company_header,
				  all_branches:all_branches,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){
				
				/*Call Function to Get the Client Name and Address*/
				get_client_details();
				LoadBillingHistoryData.clear().draw();
				
				  if(response && Array.isArray(response.data) && response.data.length > 0) {
					
					$('#client_idxError').text('');
					$('#start_dateError').text('');
					$('#end_dateError').text('');	
					
						const totals = calculateBillingTotals(response.data);
						var total_due = totals.amount;
						var total_liters = totals.volume;
						var total_liters_discount = 0;
						
							LoadBillingHistoryData.rows.add(response.data).draw();	
							setBillingPreview(true);
							setReceivableStep(3);
						
							total_liters_discount = total_liters * less_per_liter;
															
							const vatable_sales = total_due / net_value_percentage;
							$('#vatable_sales').text(vatable_sales.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							const vat_amount = vatable_sales * vat_value_percentage;
							$('#vat_amount').text(vat_amount.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							const with_holding_tax = vatable_sales * withholding_tax_percentage;
							$('#with_holding_tax').text(with_holding_tax.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							/*Set Grand Total and Billing Date*/
							let total_due_str = total_due.toLocaleString("en-PH", {maximumFractionDigits: 2});
							
							const total_amount_payable = total_due - (total_liters_discount + with_holding_tax); 				
													
							$('#total_due').text(total_due_str.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							$('#total_payable').text(total_amount_payable.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#total_liters_discount').text(total_liters_discount.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#total_volume').text(total_liters.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#report_less_per_liter').text(less_per_liter.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#amount_receivables').text(total_amount_payable.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							var start_date_new  = new Date(start_date);
							const start_date_new_format = start_date_new.toLocaleDateString("en-PH"); // 9/17/2016
							
							var end_date_new  = new Date(end_date);
							const end_date_new_format = end_date_new.toLocaleDateString("en-PH"); // 9/17/2016

							$('#po_info').text(start_date_new_format + ' - ' +end_date_new_format);	
							document.getElementById("receivable_description").value = start_date_new_format + ' - ' +end_date_new_format;
							
							$('#billing_date_info').text('{{ strtoupper(now()->format("M/d/Y")) }}');	
							
							//Temporary Removed Excel
							//'<button type="button" class="btn btn-outline-primary btn-sm bi bi-file-earmark-excel" onclick="download_billing_report_excel()"> Excel</button>'+
							
							$("#download_options").html('<div class="btn-group" role="group" aria-label="Basic outlined example" style="">'+
							'<button type="button" class="btn btn-outline-primary btn-sm bi-file-earmark-pdf" onclick="download_billing_report_pdf('+receivable_id+')"> PDF</button>'+'</div>');
							
							$("#save_options").html('');

				  }else{
							setBillingPreview(false, 'The receivable was saved, but there are no billing records in this period to display.');
							setReceivableStep(3);
				  }
				},
				error: function(error) { showReportRequestError(error); }
			   });
		
	  };
	
	function reload_report(receivable_id){
		
			event.preventDefault();
	
					/*Reset Warnings*/
					$('#client_idxError').text('');
					$('#start_dateError').text('');
					$('#end_dateError').text('');		
					
					/*Reset Table Upon Resubmit form*/					
					LoadBillingHistoryData.clear().draw();
					
				$('#generate_report_form').addClass('was-validated');

			let selectedClient = getDatalistOption('client_name', $('#client_id').val());
			let client_idx = selectedClient ? selectedClient.dataset.id : '';
			let start_date 			= $("input[name=start_date]").val();
			let end_date 			= $("input[name=end_date]").val();
			let less_per_liter 		= $("input[name=less_per_liter]").val();
			
			let withholding_tax_percentage 	= $("input[name=withholding_tax_percentage]").val() / 100;
			let net_value_percentage 		= $("input[name=net_value_percentage]").val();
			let vat_value_percentage 		= $("input[name=vat_value_percentage]").val() / 100;
			
			let company_header 					= $("#company_header").val();
			/*Call Function to Get the Grand Total Ammount, PO Range*/  
			
			/*Added January 9, 2025*/
			var _all_branches 				= $('.all_branches:checked').val() || 'off';
			var all_branches 				= (_all_branches ==="on") ? "YES":"NO";
			
			  $.ajax({
				url: "/generate_report_recievable",
				type:"POST",
				//dataType: 'JSON',
				data:{ 
				  receivable_id:receivable_id,
				  client_idx:client_idx,
				  start_date:start_date,
				  end_date:end_date,
				  company_header:company_header,
				  all_branches:all_branches,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){
				
				/*Call Function to Get the Client Name and Address*/
				get_client_details();
							
				  if(response && Array.isArray(response.data) && response.data.length > 0) {
					
					$('#client_idxError').text('');
					$('#start_dateError').text('');
					$('#end_dateError').text('');	
					
						const totals = calculateBillingTotals(response.data);
						var total_due = totals.amount;
						var total_liters = totals.volume;
						var total_liters_discount = 0;
						
						LoadBillingHistoryData.rows.add(response.data).draw();	
							setBillingPreview(true);
							setReceivableStep(2);
						
							total_liters_discount = total_liters * less_per_liter;
															
							const vatable_sales = total_due / net_value_percentage;
							$('#vatable_sales').text(vatable_sales.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							const vat_amount = vatable_sales * vat_value_percentage;
							$('#vat_amount').text(vat_amount.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							const with_holding_tax = vatable_sales * withholding_tax_percentage;
							$('#with_holding_tax').text(with_holding_tax.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							/*Set Grand Total and Billing Date*/
							let total_due_str = total_due.toLocaleString("en-PH", {maximumFractionDigits: 2});
							
							const total_amount_payable = total_due - (total_liters_discount + with_holding_tax); 				
													
							$('#total_due').text(total_due_str.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							$('#total_payable').text(total_amount_payable.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#total_liters_discount').text(total_liters_discount.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#total_volume').text(total_liters.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#report_less_per_liter').text(less_per_liter.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							$('#amount_receivables').text(total_amount_payable.toLocaleString("en-PH", {maximumFractionDigits: 2}));
							
							var start_date_new  = new Date(start_date);
							const start_date_new_format = start_date_new.toLocaleDateString("en-PH"); // 9/17/2016
							
							var end_date_new  = new Date(end_date);
							const end_date_new_format = end_date_new.toLocaleDateString("en-PH"); // 9/17/2016

							$('#po_info').text(start_date_new_format + ' - ' +end_date_new_format);

							document.getElementById("receivable_description").value = start_date_new_format + ' - ' +end_date_new_format;
							
							$('#billing_date_info').text('{{ strtoupper(now()->format("M/d/Y")) }}');	
							
							$("#download_options").html('<div class="btn-group" role="group" aria-label="Basic outlined example" style="">'+
							'<button type="button" class="btn btn-outline-primary btn-sm bi-file-earmark-pdf" onclick="download_billing_report_pdf(0)"> PDF</button>'+
							'</div>');
							
							$("#save_options").html('<div class="btn-group" role="group" aria-label="Basic outlined example" style="">'+
							'<button type="button" class="btn btn-outline-primary btn-sm bi bi-save" onclick="ReceivableformOpen()"> Save as Receivables</button>'+
							'</div>');

				  }else{
							setBillingPreview(false, 'No billing records are available for this receivable.');
							setReceivableStep(2);
				  }
				},
				error: function(error) { showReportRequestError(error); }
			   });
		
	  };


		/*Load to Datatables*/	
		let LoadBillingHistoryData = $('#billingstatementreport').DataTable( {
				"language": {
						"emptyTable": "No Result Found",
						"infoEmpty": "No entries to show"
			    }, 
				// processing: true,
				//serverSide: true,
				//stateSave: true,/*Remember Searches*/
				responsive: false,
				paging: true,
				pageLength: 10,
				lengthChange: false,
				searching: false,
				info: true,
				data: [],
				autoWidth: false,
				scrollX: true,
				columnDefs: [
					{ targets: [3, 4, 5, 6], visible: false }
				],
				"columns": [
				/*0*/	{data: 'DT_RowIndex', name: 'DT_RowIndex' , orderable: false, searchable: false, className: "text-center",},  
				/*1*/	{data: 'order_date', className: "text-left", orderable: false },
				/*2*/	{data: 'order_time', className: "text-left", orderable: false },
				/*3*/	{data: 'branch_initial', className: "text-left", orderable: false },
				/*4*/	{data: 'drivers_name', className: "text-left", orderable: false },
				/*5*/	{data: 'order_po_number', className: "text-left", orderable: false },		
				/*6*/	{data: 'plate_no', className: "text-left", orderable: false },	
				/*7*/	{data: 'product_name', className: "text-left", orderable: false },
				/*8*/	{data: 'order_quantity', className: "text-right", orderable: false, render: $.fn.dataTable.render.number( ',', '.', 2, '' ) },
				/*9*/		{data: 'product_unit_measurement', className: "text-center", orderable: false },
						// { data: null , 
							 // render : function ( data, type, full ) { 
								// return full['order_quantity']+' '+full['product_unit_measurement'];}, className: "text-right"
							  // },
				/*10*/	{data: 'product_price', className: "text-right", orderable: false, render: $.fn.dataTable.render.number( ',', '.', 2, '' ) },
				/*11*/	{data: 'order_total_amount', className: "text-right", orderable: false, render: $.fn.dataTable.render.number( ',', '.', 2 , '' ) },
						{data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center"}
				],
				
		} );

		$('[data-column-toggle]').on('change', function() {
			const columnIndex = Number(this.dataset.columnToggle);
			LoadBillingHistoryData.column(columnIndex).visible(this.checked, false);
			LoadBillingHistoryData.columns.adjust().draw(false);
		});
		
	autoAdjustColumns(LoadBillingHistoryData);

		 /*Adjust Table Column*/
		 function autoAdjustColumns(table) {
			 var container = table.table().container();
			 if (!container || typeof ResizeObserver === 'undefined') return;
			 var resizeObserver = new ResizeObserver(function () {
				 table.columns.adjust();
			 });
			 resizeObserver.observe(container);
		 }

	    
	function get_client_details(onComplete){
			const selectedClient = getDatalistOption('client_name', $('#client_id').val());
			const client_idx = selectedClient ? selectedClient.dataset.id : '';
			if (!client_idx) {
				if (typeof onComplete === 'function') onComplete(null);
				return;
			}
			
			  $.ajax({
				url: "/client_info",
				type:"POST",
				data:{
				  clientID:client_idx,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){
				  if(response) {		
					
					/*Set Details*/
					$('#client_name_report').text(response.client_name);
					$('#client_address_report').text(response.client_address);
					$('#client_tin_report').text(response.client_tin || '—');
					$('#payment_terms_report').text(response.default_payment_terms || 'Set when saved');
					
					/*Set Details for Receivables*/
					$('#client_name_receivables').text(response.client_name);
					$('#client_address_receivables').text(response.client_address);
					$('#client_tin_receivables').text(response.client_tin);

					document.getElementById("less_per_liter").value = response.default_less_percentage;
					document.getElementById("net_value_percentage").value = response.default_net_percentage;
					document.getElementById("vat_value_percentage").value = response.default_vat_percentage;
					document.getElementById("withholding_tax_percentage").value = response.default_withholding_tax_percentage;					
					
					document.getElementById("withholding_tax_percentage").value = response.default_withholding_tax_percentage;					
					
					document.getElementById("payment_term").value = response.default_payment_terms;
					
						
				  }
					if (typeof onComplete === 'function') onComplete(response || null);
				},
				error: function(error) {
					$('#client_idxError').text('Unable to load this client’s billing details. Please try again.');
					$('#client_id').addClass('is-invalid');
					if (typeof onComplete === 'function') onComplete(null);
				}
			   });	
	  
	}

	@if (!empty($prefill))
	$(function() {
		get_client_details(function(response) {
			if (response) document.getElementById('generate_report_form').requestSubmit();
		});
	});
	@endif
	
	function download_billing_report_pdf(receivable_id){
			
			let receivable_idx = receivable_id;

			let selectedClient = getDatalistOption('client_name', $('#client_id').val());
			let client_idx = selectedClient ? selectedClient.dataset.id : '';
			let start_date 		= $("input[name=start_date]").val();
			let end_date 		= $("input[name=end_date]").val();
			let less_per_liter 	= $("input[name=less_per_liter]").val();
			
			let withholding_tax_percentage 	= $("input[name=withholding_tax_percentage]").val()/100;
			let net_value_percentage 		= $("input[name=net_value_percentage]").val();
			let vat_value_percentage 		= $("input[name=vat_value_percentage]").val()/100;
		 	/*Added May 6, 2023*/
			let company_header 					= $("#company_header").val();	  
			/*Added January 9, 2025*/
			var _all_branches 				= $('.all_branches:checked').val() || 'off';
			var all_branches 				= (_all_branches ==="on") ? "YES":"NO";
		var query = {
			receivable_id:receivable_id,
			client_idx:client_idx,
			start_date:start_date,
			end_date:end_date,
			less_per_liter:less_per_liter,
			company_header:company_header,
			withholding_tax_percentage:withholding_tax_percentage,
			net_value_percentage:net_value_percentage,
			vat_value_percentage:vat_value_percentage,
			all_branches:all_branches,
			_token: "{{ csrf_token() }}"
		}
	
		if(receivable_id!=0){
			var url = "{{URL::to('generate_receivable_covered_bill_pdf')}}?" + $.param(query)
			window.open(url);
		}else{
			var url = "{{URL::to('generate_report_pdf')}}?" + $.param(query)
			window.open(url);
		}
	  
	}
	
</script>
