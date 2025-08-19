<? include "template$THEME/shop-header-client.php"; ?>

<link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>assets/plugins/bootstrap-switch/static/stylesheets/bootstrap-switch.css"/>

<!--**********************************
	Content body start
***********************************-->

<style>
	.page-titles{
		margin: 0px -20px;
	}
	.product {
		display: flex;
		font-size: 14px;
		line-height: 22px;
	}
	.long-list * {
		box-sizing: border-box;
	}
	.product__image {
		flex-basis: 72px;
		width: 72px;
		height: 72px;
		margin-right: 24px;
	}
	.product__image img {
		position: relative;
		top: 50%;
		left: 50%;
		max-width: 100px;
		height: 54px;
		max-height: 100%;
		-webkit-transform: translate(-50%, -50%);
		transform: translate(-50%, -50%);
	}
	.product__info {
		flex: 1;
		word-wrap: break-word;
	}
	.long-list * {
		box-sizing: border-box;
	}
	.product__details-wrapper {
		display: flex;
	}
	a.product__name {
		color: #1f2328;
	}
	.product__name {
		flex-basis: 100%;
		display: inline;
		overflow: hidden;
		margin: -12px 0 0 -8px;
		padding: 8px 10px 4px 8px;
		vertical-align: baseline;
		cursor: pointer;
		font-size: 16px;
		line-height: 24px;
		font-weight: 600;
		color: #1f2328;
		word-wrap: break-word;
		word-break: break-word;
	}
	a.product__sku {
		color: #7d8d9e;
	}
	.product__status {
		white-space: nowrap;
	}
	.product__status {
		vertical-align: top;
	}
	.list-item__actions {
		max-width: 35%;
		display: block;
		margin-top: -5px;
	}
	.list-item__ribbons {
		display: inline-block;
		margin-bottom: 8px;
		margin-left: auto;
		padding-left: 60px;
		text-align: right;
		vertical-align: middle;
	}
	.dropdown-menu li{
		font-size: 14px;
		padding: 3px 10px;
		border-bottom: 1px solid #dbd1d1;
	}
	.ribbon--nowrap {
		white-space: nowrap;
	}
	.ribbon{
		-webkit-font-smoothing: antialiased;
		transition: background-color .1s linear 0s;
		word-wrap: break-word;
		word-break: break-word;
	}
	.product__price {
		display: inline-block;
		margin-top: 0;
		vertical-align: middle;
		font-size: 17px;
		line-height: 28px;
		color: #1f2328;
		margin-bottom: 8px;
		margin-left: auto;
		padding-left: 16px;
		white-space: nowrap;
		font-weight: 600;
	}
	.product-instock--yes, .product-instock--yes .btn.btn-default {
		color: #1f2328;
	}
	.product-instock {
		display: inline-block;
		padding-bottom: 4px;
		vertical-align: top;
		font-size: 14px;
		line-height: 22px;
		margin-left: 9%;
		color: #a5a5a5;
	}
	.form-check{
		padding-left: 0px;
		position: initial;
		text-align: center;
	}
	.list-item {
		border-width: 1px;
		transition: border-color 100ms ease-out;
	}
	.card-body{
		padding: 0px;
	}
	.long-list {
		box-shadow: 0 5px 10px rgb(0 0 0 / 15%);
	}
	.card{
		margin-top: 5px;
		border-radius: 0px;
	}
	.inline-text-tag--highlight {
		background: #1f2328;
	}
	.table .tdWidth{
		padding: 22px 16px;
	}
	.inline-text-tag {
		display: inline-block;
		margin: -2px 0;
		padding: 2px 8px;
		border-radius: 2px;
		color: #fff;
		font-weight: 500;
		font-size: 12px;
		line-height: 18px;
		min-width: 100px;
	}
	.firstTd{
		padding: 12px 0px 15px 31px !important;
	}
	.has-switch span, .has-switch label{
		font-size: 11px;
		line-height: 11px;
		font-weight: 700;
	}
	.list-item-details__link {
		display: inline-block;
		align-items: center;
		align-self: stretch;
		cursor: pointer;
		-ms-grid-column-align: center;
		justify-items: center;
		float: right;
	}
	.list-item-details__link::after {
		content: '';
		display: block;
		width: 25px;
		height: 25px;
		float: right;
		background: url(<? echo $BASE_URL;?>assets/img/arrow.svg) center top no-repeat;
		margin-left: 30px;
		margin-top: -10px;
	}
	.price{
		color: #1f2328;
		display: inline-block;
		text-align: right;
		margin-left: 12px;
		font-size: 15px;
	}
	.ms-auto{
		margin-top: 10px;
	}
	.dropdownct{
		display: inline-block;
		margin-left: 63px;
	}
	.dropdown-toggle-ct{
		width: 125px;
		border-radius: 0;
	}
	.dropdown-toggle::after {
		font-size: 20px;
		margin-right: -10px;
	}
	tr button.btn.btn-primary {
		border: 1px solid #aeaeae;
		border-radius: 6px;
		background: #fff;
		color: #000;
	}
	.btn-reveal-trigger{
		border: 2px solid #dce0e5;
	}
	.btn-reveal-trigger:hover {
		background-color: #d9e1ea;
	}
	
	.fa-plus{
		color: #fff;
	}
	.ctButtons{
		margin-bottom: 10px;
		background-color: #1EAAE7 !important;
		color: #fff !important;
	}
	.ctDanger{
		background-color: #FF2E2E;
		border-color: #FF2E2E;
		color: #fff;
	}
	
	.product__details {
		margin-left: 13px;
	}
	.ctLineHeight{
		line-height: 16px;
	}
	tr.disableRow {
		background: whitesmoke;
	}
	
	
	.switch {
	  position: relative;
	  display: inline-block;
	  width: 62px;
	  height: 20px;
	}

	.switch input {display:none;}

	.slider {
	  position: absolute;
	  cursor: pointer;
	  top: 0;
	  left: 0;
	  right: 0;
	  bottom: 0;
	  background-color: #7676769e;
	  -webkit-transition: .4s;
	  transition: .4s;
	}

	.slider:before {
	  position: absolute;
	  content: "";
	  height: 12px;
		width: 12px;
		left: 5px;
		bottom: 4px;
	  background-color: white;
	  -webkit-transition: .4s;
	  transition: .4s;
	}

	input:checked + .slider {
	  background-color: #2ab934;
	}

	input:focus + .slider {
	  box-shadow: 0 0 1px #2196F3;
	}

	input:checked + .slider:before {
	  -webkit-transform: translateX(40px);
	  -ms-transform: translateX(40px);
	  transform: translateX(40px);
	}

	/*------ ADDED CSS ---------*/
	.on
	{
	  display: none;
	}

	.on, .off
	{
	  color: white;
	  position: absolute;
	  transform: translate(-50%,-50%);
	  top: 50%;
	  left: 50%;
	  font-size: 10px;
	  font-family: Verdana, sans-serif;
	  font-weight: 700;
	}

	input:checked+ .slider .on
	{display: block;}

	input:checked + .slider .off
	{display: none;}

	/*--------- END --------*/

	/* Rounded sliders */
	.slider.round {
	  border-radius: 34px;
	}
	.card {
		border: 1px solid #aeaeae59;
		padding: 5px 10px;
		border-radius: 10px;
	}
	.min-three-lines {
	  line-height: 1.2; /* Adjust this value as needed */
	  height: 3.6em; /* 3 lines with 1.2em line-height */
	  overflow: hidden;
	}
	@media (min-width: 992px){
		.modal-lg, .modal-xl {
			max-width: 1300px;
		}
	}
	
	.slider.round:before {
	  border-radius: 50%;}
	  
	   .ring {
     position: fixed;
     top: 49%;
     left: 50%;
     transform: translate(-50%,-50%);
     width: 100px;
     height: 100px;
     background: #b3b5b9;
     border: 3px solid #3c3c3c;
     border-radius: 50%;
     text-align: center;
     line-height: 100px;
     font-family: sans-serif;
     font-size: 11px;
     color: #fff;
     letter-spacing: 4px;
     text-transform: uppercase;
     text-shadow: 0 0 10px #fff000;
     box-shadow: 0 0 20px rgb(0 0 0 / 50%);
     z-index: 99999999;
}
 .ring:before {
     content:'';
     position:absolute;
     top:-3px;
     left:-3px;
     width:100%;
     height:100%;
     border:3px solid transparent;
     border-top:3px solid #fff000;
     border-right:3px solid #fff000;
     border-radius:50%;
     animation:animateC 2s linear infinite;
}
 .ringspan {
     display:block;
     position:absolute;
     top:calc(50% - 2px);
     left:50%;
     width:50%;
     height:4px;
     background:transparent;
     transform-origin:left;
     animation:animate 2s linear infinite;
}
 .ringspan:before {
     content:'';
     position:absolute;
     width:16px;
     height:16px;
     border-radius:50%;
     background:#fff000;
     top:-6px;
     right:-8px;
     box-shadow:0 0 20px #fff000;
}
 @keyframes animateC {
     0% {
         transform:rotate(0deg);
    }
     100% {
         transform:rotate(360deg);
    }
}
 @keyframes animate {
     0% {
         transform:rotate(45deg);
    }
     100% {
         transform:rotate(405deg);
    }
}
 .bodyOpacity{
     opacity: 0.7;
}
	 <? if($allowFreeHand == 0){ ?> 
	  .packageExpire{
		border: 3px solid #ffffff;
		background-color: #cccccc63;
		color: #1d4293;
		pointer-events: none;
		margin-bottom: 7px;
		margin-top: 5px;
	  }
	 <? } ?> 
	
	.new-arrival-product .new-arrivals-img-contnent img {
		height: 170px;
	}
	.new-arrival-content h4{
		margin-top: 20px;
		line-height: 1.2; /* Adjust this value as needed */
		height: 3.6em; /* 3 lines with 1.2em line-height */
		overflow: hidden;
	}
	.new-arrival-content .price{
		font-size: 20px;
	}
</style>



        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
			<div class="container-fluid">
				
			   <div class="row">
                    <div class="col-lg-12">
						<a href="<? echo $BASE_URL;?>shop/shippingadd" class="ctButtons btn btn-rounded btn-primary float-right d-block"><span
							class="btn-icon-start text-primary"><i class="fa fa-plus color-primary"></i></span> Add New</a>
						
						
                        <div class="card" style="margin-top: 4%;">
                            <div class="card-body">
                                <div class="table-responsive table-hover fs-14">
                                    <table class="table display mb-4 dataTablesCard ">
									<thead>
										<tr>
										<th scope="col">Shipping Courier Name</th>
										<th scope="col">Shipping Price (USD)</th>
										<th scope="col">Status</th>
										<th scope="col">Action</th>
										</tr>
									</thead>
                                        <tbody id="">
                                           
										    <?
											if($countStoreShippings != 0){
												$i = 0;
												while($row = $objDBCD14->fetchNextObject($rsDataStoreShippingMethods))
												{	
													$css = '';
													if($row->IsFlat == 1){
														$css = 'background: #b0c4de54; font-weight: 600;';					
													}
												?>
												<tr id="rowId_<?php echo $row->MethodId; ?>" style="<? echo $css; ?>">
													<td><?php echo $row->Method; ?></td>
													<td><?php echo $row->Price; ?> USD </td>
													<td>
														<?php 
															if($row->DisableMethod == 0){
																echo '<span class="badge badge-success">Active</span>'; 
															}
															else{
																echo '<span class="badge badge-danger">Disable</span>'; 
															}
														?>
													</td>
													<td>
														
													<a href="<?php echo $BASE_URL; ?>shop/shippingadd?id=<?php echo $row->MethodId; ?>"> <i class="fa fa-edit"></i> </a>
													
													<?php if($row->IsFlat != 1){ ?>
														<a href="javascript:void(0)" data-id="<?php echo $row->MethodId; ?>" class="delete" style="margin-left: 10px;"> <i class="fa fa-trash"></i> </a>
													<?php } ?>	

													</td>
												</tr>
											<?php } } else{ echo '<tr><td colspan="4" class="text-center"> No Shipping Methods </td></tr>'; } ?>	
											
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
<? include "template$THEME/shop-footer-client.php"; ?>

<div class="ring d-none">Loading
  <span></span>
</div>

<script src="<? echo $BASE_URL;?>assets/plugins/bootstrap-switch/static/js/bootstrap-switch.js"></script>
<script type="text/javascript" src="<? echo $BASE_URL;?>assets/plugins/sorting/jquery.mjs.nestedSortable.js"></script>

<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
<script>
	
$(document).on('click','.delete',function (){
	var id = $(this).attr('data-id'); 
	//var selected_date = $('input[name=hidden_date]').val();
	
	swal({
	  title: 'Are you sure you want to delete it?',
	  text: "It will permanently deleted !",
	  type: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Yes, delete it!'
	},function() {
		
		$.ajax({
			type: "POST",
			async: false,
			cache:false,  
			dataType: 'JSON',
			url: 'include/ajax/modules/remove_store_method.php',
			data: {id: id},
			success: function (response) {
			
			$('#rowId_'+response.id).css('background','#efefef');
			$('#rowId_'+response.id).css('color','#fff');
			$('#rowId_'+response.id).fadeOut(2000);
				
			 swal(
				'Deleted!',
				response.message,
				'success'
			  );
			}
		});
		
	}
		
	)

});	


	document.getElementById('generateExcel').addEventListener('click', function() {
		var xhr = new XMLHttpRequest();
		xhr.open('GET', 'generate_store_services_excel.php', true);
		xhr.responseType = 'blob';

		xhr.onload = function() {
			if (this.status === 200) {
				var blob = new Blob([xhr.response], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
				var link = document.createElement('a');
				link.href = window.URL.createObjectURL(blob);
				link.download = 'store_services.xls';
				link.click();
			}
		};

		xhr.send();
	});
	
	
   function getSelectedCheckboxes() {
		// Select all checkboxes with the class "checkbox"
		const checkboxes = document.querySelectorAll('.selectedIds');
		const selectedIDs = [];

		checkboxes.forEach(checkbox => {
			if (checkbox.checked) {
				selectedIDs.push(checkbox.value);
			}
		});

		if(selectedIDs != ''){
					
			swal({
			  title: 'Import Selected Services',
			  text: "Are you sure you want to copy service for you store?",
			  type: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  confirmButtonText: 'Yes, confirm!'
			},function() {
				
				$('body').addClass('bodyOpacity');
				$('.ring').removeClass('d-none');
		
				$.ajax({
					type: "POST",
					dataType: 'JSON',
					url: 'include/ajax/modules/copy_store_product.php',
					data: {id: selectedIDs},
					success: function (response) {
						
						if(response.id){
							
							var inputString = response.id;
							var dataArray = inputString.split(',');

							// Loop through the array
							$.each(dataArray, function(index, value) {
								$('#hide_div_'+value).fadeOut('slow');
							});
						}
						
						$('body').removeClass('bodyOpacity');
						$('.ring').addClass('d-none');
		
		
						if(response.status == 1){
							 swal(
								'Success',
								response.message,
								'success'
							  );
						}else{
							 swal(
								'Error',
								response.message,
								'error'
							  );
						}
					}
				});
				
			}
				
			)
		}
		else{
			swal({
			  title: 'Please select services',
			  timer: 4000,
			  type: 'warning',
			  showCancelButton: false,
			  showConfirmButton: false
			})
		}
	}
    </script>




