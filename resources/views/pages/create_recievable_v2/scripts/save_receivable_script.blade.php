<script type="text/javascript">
	/*Call Receivable Modal*/
	function ReceivableformOpen(){
			bootstrap.Modal.getOrCreateInstance(document.getElementById('CreateReceivablesModal')).show();
	}
	
	/* Save a receivable using the reviewed billing filters. */
	$("#save-receivables").click(function(event){
		
			event.preventDefault();
			
					/*Reset Warnings*/
					$('#tin_numberError').text('');
					$('#payment_termError').text('');
					$('#receivable_descriptionError').text('');

			const receivableForm = document.getElementById('ReceivableformNew');
			receivableForm.classList.add('was-validated');
			if (!receivableForm.checkValidity()) {
				showFormErrors(receivableForm, 'This field is required.');
				return;
			}
			
			const selectedClient = getDatalistOption('client_name', $('#client_id').val());
			const client_idx = selectedClient ? selectedClient.dataset.id : '';
			if (!client_idx) {
				$('#client_id').addClass('is-invalid');
				$('#client_idxError').text('Choose a client from the suggestions.');
				return;
			}
			
			//let client_idx 				= ($("#client_name option[value='" + $('#client_id').val() + "']").attr('data-id'));
			let start_date 				= $("input[name=start_date]").val();
			let end_date 				= $("input[name=end_date]").val();
						
			let payment_term 			= $("input[name=payment_term]").val();
			let receivable_description 	= $("#receivable_description").val();
					
			let less_per_liter 			= $("input[name=less_per_liter]").val();
			
			/*Added May 6, 2023*/
			let company_header 				= $("#company_header").val();
			/*Added June 4, 2023*/
			let withholding_tax_percentage 	= $("input[name=withholding_tax_percentage]").val()/100;
			let net_value_percentage 		= $("input[name=net_value_percentage]").val();
			let vat_value_percentage 		= $("input[name=vat_value_percentage]").val()/100;
			
			/*Added January 9, 2025*/
			var _all_branches 				= $('.all_branches:checked').val() || 'off';
			var all_branches 				= (_all_branches ==="on") ? "YES":"NO";
			
			$.ajax({
				url: "/create_receivables_post",
				type:"POST",
				data:{
				  client_idx:client_idx,
				  start_date:start_date,
				  end_date:end_date,
				  payment_term:payment_term,
				  receivable_description:receivable_description,
				  less_per_liter:less_per_liter,
				  company_header:company_header,
				  withholding_tax_percentage:withholding_tax_percentage,
				  net_value_percentage:net_value_percentage,
				  vat_value_percentage:vat_value_percentage,
				  all_branches:all_branches,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){
				  if(response && response.receivable_id) {
					  
					/*Reset Warnings*/
					$('#tin_numberError').text('');
					$('#payment_termError').text('');
					$('#receivable_descriptionError').text('');
					
					/*Clear Form*/
					$('#payment_term').val("");
					$('#receivable_description').val("");
					/*Close Form*/
					bootstrap.Modal.getOrCreateInstance(document.getElementById('CreateReceivablesModal')).hide();
					setReceivableStep(3);
					
					/*Reload*/
					reload_report_after_save(response.receivable_id);
					
					var query = {
						receivable_id:response.receivable_id,
						_token: "{{ csrf_token() }}"
					}
					
					/*Reload Details or link for PDF*/
					
					download_billing_report_pdf(response.receivable_id);
					var url = "{{URL::to('generate_receivable_pdf')}}?" + $.param(query)
					window.open(url);
					
					/*Temporary Removed Excel*/
					//'<button type="button" class="btn btn-outline-primary btn-sm bi bi-file-earmark-excel" onclick="download_billing_report_excel('+response.receivable_id+')"> Excel</button>'+
					
					$("#download_options").html('<div class="btn-group" role="group" aria-label="Basic outlined example" style="">'+
							'<button type="button" class="btn btn-outline-primary btn-sm bi-file-earmark-pdf" onclick="download_billing_report_pdf('+response.receivable_id+')"> PDF</button>'+
					'</div>');
							
					$("#save_options").html('');
					
				  }
				},
				beforeSend:function()
				{
					/*Disable Submit Button*/
					document.getElementById("save-receivables").disabled = true;
					/*Show Status*/
					$('#loading_data_save_receivables').show();
				},
				complete: function(){
					
					/*Enable Submit Button*/
					document.getElementById("save-receivables").disabled = false;
					/*Hide Status*/
					$('#loading_data_save_receivables').hide();
					
				},
				error: function(error) {
				const errors = error.responseJSON && error.responseJSON.errors ? error.responseJSON.errors : {};
				$('#payment_termError').text(errors.payment_term ? errors.payment_term[0] : '');
				$('#receivable_descriptionError').text(errors.receivable_description ? errors.receivable_description[0] : 'Unable to save the receivable. Please review the details and try again.');
				
				$('#switch_notice_off').show();
				$('#sw_off').html("Invalid Input");
				setTimeout(function() { $('#switch_notice_off').fadeOut('slow'); },1000);			  	  
				  
				}
			   });		
	  });
	    
</script>
