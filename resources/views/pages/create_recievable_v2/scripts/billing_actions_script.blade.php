<script type="text/javascript">
	$('body').on('click','#editBill',function(){
			
			event.preventDefault();
			let billID = $(this).data('id');
			
			  $.ajax({
				url: "/bill_info",
				type:"POST",
				data:{
				  billID:billID,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){
				  if(response) {
					
					document.getElementById("update-billing-transaction").value = billID;
					
					/*Set Details*/
					document.getElementById("update_order_date").value = response[0].order_date;
					document.getElementById("update_order_time").value = response[0].order_time;
					document.getElementById("update_order_po_number").value = response[0].order_po_number;
					document.getElementById("update_client_idx").value = response[0].client_name;
					
					document.getElementById("update_plate_no").value = response[0].plate_no;
					document.getElementById("update_product_idx").value = response[0].product_name;
					document.getElementById("update_product_manual_price").value = response[0].product_price;
					document.getElementById("update_drivers_name").value = response[0].drivers_name;
					document.getElementById("update_order_quantity").value = response[0].order_quantity;
					
					var total_amount = response[0].order_total_amount;
					$('#UpdateTotalAmount').html(total_amount.toLocaleString("en-PH", {minimumFractionDigits: 2}));
					
					LoadProductList(response[0].branch_id);
					
					bootstrap.Modal.getOrCreateInstance(document.getElementById('UpdateBillingModal')).show();					
				  
				  }
				},
				error: function(error) {
				$('#switch_notice_off').show();
				$('#sw_off').text('Unable to load the billing record. Please try again.');
				setTimeout(function() { $('#switch_notice_off').fadeOut('slow'); }, 2500);
				}
			   });	
	  });

	function LoadProductList(branch_id) {		
	
		const productList = $('#product_list').empty();

			  $.ajax({
				url: "{{ route('ProductListPricingPerBranch') }}",
				type:"POST",
				data:{
				  branch_idx:branch_id,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){						
				  if(Array.isArray(response)) {
						response.forEach(function(product) {
							const price = Number(product.product_price) || 0;
							$('<option>', {
								value: product.product_name,
								label: '₱ ' + price.toLocaleString('en-PH', { maximumFractionDigits: 2 }) + ' | ' + product.product_name,
								'data-id': product.product_id,
								'data-price': price
							}).appendTo(productList);
						});
				  }
				},
				error: function(error) {
				$('#switch_notice_off').show();
				$('#sw_off').text('Unable to load branch product prices. Please try again.');
				setTimeout(function() { $('#switch_notice_off').fadeOut('slow'); }, 2500);
				}
			   });
	}

	$("#update-billing-transaction").click(function(event){			
			event.preventDefault();
			
					/*Reset Warnings*/
					$('#update_order_dateError, #update_order_timeError, #update_order_po_numberError, #update_client_idxError, #update_plate_noError, #update_drivers_nameError, #update_product_idxError, #update_product_manual_priceError, #update_order_quantityError').text('');
					$('#update_order_date, #update_order_time, #update_client_idx, #update_plate_no, #update_drivers_name, #update_product_idx, #update_product_manual_price, #update_order_quantity').removeClass('is-invalid');

			const editForm = document.getElementById('BillingformEdit');
			editForm.classList.add('was-validated');
			if (!editForm.checkValidity()) {
				showFormErrors(editForm, 'This field is required.');
				return;
			}
			
			let billID 							= document.getElementById("update-billing-transaction").value;
			let order_date 						= $("input[name=update_order_date]").val();
			let order_time 						= $("input[name=update_order_time]").val();
			let order_po_number 				= $("input[name=update_order_po_number]").val();			
			const selectedClient = getDatalistOption('update_client_name', $('#update_client_idx').val());
			let client_idx = selectedClient ? selectedClient.dataset.id : '';
			let plate_no 						= $("input[name=update_plate_no]").val();
			let drivers_name 					= $("input[name=update_drivers_name]").val();
			const selectedProduct = getDatalistOption('product_list', $('#update_product_idx').val());
			let product_idx = selectedProduct ? selectedProduct.dataset.id : '';
			let update_product_manual_price 	= $("#update_product_manual_price").val();
			let order_quantity 					= $("input[name=update_order_quantity]").val();
			
			/*Client and Product Name*/
			let client_name 					= $("input[name=update_client_name]").val();
			let product_name 					= $("input[name=update_product_name]").val();
			if (!client_idx) {
				$('#update_client_idx').addClass('is-invalid');
				$('#update_client_idxError').text('Choose a valid client from the suggestions.');
				return;
			}
			if (!product_idx) {
				$('#update_product_idx').addClass('is-invalid');
				$('#update_product_idxError').text('Choose a valid product from the suggestions.');
				return;
			}
			
			$.ajax({
				url: "/update_bill_post",
				type:"POST",
				data:{
				  billID:billID,
				  order_date:order_date,
				  order_time:order_time,
				  order_po_number:order_po_number,
				  client_idx:client_idx,
				  plate_no:plate_no,
				  drivers_name:drivers_name,
				  product_idx:product_idx,
				  product_manual_price:update_product_manual_price,
				  order_quantity:order_quantity,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){
				  if(response) {
					  
					$('#switch_notice_on').show();
					$('#sw_on').html(response.success);
					setTimeout(function() { $('#switch_notice_on').fadeOut('fast'); },1000);
					
					$('#update_order_dateError').text('');					
					$('#update_order_timeError').text('');
					$('#update_order_po_numberError').text('');
					$('#update_client_idxError').text('');
					
					$('#update_plate_noError').text('');
					$('#update_drivers_nameError').text('');
					$('#update_product_idxError').text('');
					$('#update_product_manual_priceError').text('');
					$('#update_order_quantityError').text('');
					bootstrap.Modal.getOrCreateInstance(document.getElementById('UpdateBillingModal')).hide();
					/*
					If you are using server side datatable, then you can use ajax.reload() 
					function to reload the datatable and pass the true or false as a parameter for refresh paging.
					*/
					
					reload_report();
					
				  }
				},
				error: function(error) {
				const errors = error.responseJSON && error.responseJSON.errors ? error.responseJSON.errors : {};
				const fields = {
					order_date: ['#update_order_date', '#update_order_dateError'],
					order_time: ['#update_order_time', '#update_order_timeError'],
					order_po_number: ['#update_order_po_number', '#update_order_po_numberError'],
					client_idx: ['#update_client_idx', '#update_client_idxError'],
					plate_no: ['#update_plate_no', '#update_plate_noError'],
					drivers_name: ['#update_drivers_name', '#update_drivers_nameError'],
					product_idx: ['#update_product_idx', '#update_product_idxError'],
					product_manual_price: ['#update_product_manual_price', '#update_product_manual_priceError'],
					order_quantity: ['#update_order_quantity', '#update_order_quantityError']
				};
				Object.keys(fields).forEach(function(key) {
					const message = errors[key] ? errors[key][0] : '';
					$(fields[key][1]).text(message);
					if (message) $(fields[key][0]).addClass('is-invalid');
				});
		
				$('#switch_notice_off').show();
				$('#sw_off').html("Invalid Input");
				setTimeout(function() { $('#switch_notice_off').fadeOut('slow'); },1000);			  	  
				  
				}
			   });	
	  });
	  
	/* Fetch bill details before opening the delete confirmation. */
	$('body').on('click','#deleteBill',function(){
			
			event.preventDefault();
			let billID = $(this).data('id');

			  $.ajax({
				url: "/bill_info",
				type:"POST",
				data:{
				  billID:billID,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){
				  if(response) {
					
					document.getElementById("deleteBillConfirmed").value = billID;
					
					/*Set Details*/
					$('#bill_delete_order_date').text(response[0].order_date);
					$('#bill_delete_order_time').text(response[0].order_time);
					$('#bill_delete_order_po_number').text(response[0].order_po_number);
					$('#bill_delete_client_name').text(response[0].client_name);
					$('#bill_delete_plate_no').text(response[0].plate_no);
					$('#bill_delete_product_name').text(response[0].product_name);
					$('#bill_delete_drivers_name').text(response[0].drivers_name);
					$('#bill_delete_order_quantity').text(response[0].order_quantity);					
					$('#bill_delete_order_total_amount').text(response[0].order_total_amount);

					bootstrap.Modal.getOrCreateInstance(document.getElementById('BillDeleteModal')).show();								  
				  }
				},
				error: function(error) {
				$('#switch_notice_off').show();
				$('#sw_off').text('Unable to load the bill details. Please try again.');
				setTimeout(function() { $('#switch_notice_off').fadeOut('slow'); }, 2500);
				}
			   });		
	  });

	  /* Delete the selected bill after confirmation. */
	  $('body').on('click','#deleteBillConfirmed',function(){
			
			event.preventDefault();

			let billID = document.getElementById("deleteBillConfirmed").value;
			
			  $.ajax({
				url: "/delete_bill_confirmed",
				type:"POST",
				data:{
				  billID:billID,
				  _token: "{{ csrf_token() }}"
				},
				success:function(response){
				  if(response) {
					
					$('#switch_notice_off').show();
					$('#sw_off').html("Bill Deleted");
					setTimeout(function() { $('#switch_notice_off').fadeOut('slow'); },1000);	
	
					reload_report();
					
				  }
				},
				error: function(error) {
				$('#switch_notice_off').show();
				$('#sw_off').text('Unable to delete the bill. Please try again.');
				setTimeout(function() { $('#switch_notice_off').fadeOut('slow'); }, 2500);
				}
			   });		
	  });

	function UpdateTotalAmount(){
		
		const selectedProduct = getDatalistOption('product_list', $('#update_product_idx').val());
		const productPrice = Number(selectedProduct ? selectedProduct.dataset.price : 0);
		const manualPrice = Number($('#update_product_manual_price').val());
		const quantity = Number($('#update_order_quantity').val());
		const unitPrice = manualPrice > 0 ? manualPrice : productPrice;
		const totalAmount = unitPrice * quantity;
		$('#UpdateTotalAmount').text(totalAmount.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
		
	}	
	
</script>
