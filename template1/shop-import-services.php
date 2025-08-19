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
		color: #1f2328;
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
		padding: 10px 9px;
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
	
	.pricesTable .thead-light th {
		color: #495057cc;
		font-size: 14px;
		text-align: center;
	}
	.pricesTable tbody tr td {
		text-align: center;
		font-size: 14px;
		padding: 5px 9px;
		border-color: #c8c9ce;
		min-width: 114px;

	}
	.pricesTable tbody tr td .form-control, .ctBorder{
		border: 1px solid #ab9e9e !important;
		height: 40px;

	}
	.btn-reveal-trigger:hover {
		background-color: #ffffff;
	}
</style>



        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
			<div class="container-fluid">
				<span style=" color: <? echo ($isExpired == 1 ? 'red;' : '#7d8d9e;'); ?> margin-top: -18px; position: absolute;"><? echo $textPckg; ?> </span> 
				
				<span class="" style=" color: #7d8d9e; margin-right: 14px; margin-top: 6px; display: block;" >Services Added: <strong> <? echo $countStoreServices; ?></strong></span>
				
				<span class="" style=" color: #7d8d9e; margin-right: 14px; display: block; margin-bottom: 20px;" >Services Remaining: <strong><? echo $totalservicesAllow; ?></strong></span>
			    <p>Total Services: <?php echo $countStoreTotalServices; ?></p>

			   <div class="row">
                    <div class="col-lg-12">
						
				<a href="<?php echo $BASE_URL; ?>shop-rtlservices.php" class="text-primary float-right" ><b> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back to services </b></a>

						<form action="" method="GET" name="filter" id="filter">
						<div class="row">
							<div class="col-md-5">
								<div class="input-group search-area d-lg-inline-flex d-block" style=" width: 100%; ">
									<div class="input-group-append">
										<button class="input-group-text"><i class="flaticon-381-search-2"></i></button>
									</div>
									<input type="text" class="form-control" name="service_title" value="<? echo (isset($_REQUEST['service_title']) ? $_REQUEST['service_title'] : ''); ?>" placeholder="Search here...">
								</div>
							</div>
							<div class="col-sm-5">
								<select class="form-control" id="category" name="category">
									 <option value="">Select Category</option>
									 <?php
										 while($row2 = $objDBCD14->fetchNextObject($rsDataCat)){
											echo '<option '.($row2->Id == $category ? 'selected' : '').' value="'.$row2->Id.'">'.$row2->Value.'</option>';
										 }										 
									 ?>		
								</select>
							</div>
							<!--
							<div class="col-sm-3">
								<select class="multi-select-placeholder form-control" id="brand" name="brandId">
									 
								</select>
							</div>
							-->
							<div class="col-md-1" style=" margin: 5px 0px 0px -18px; float: none; text-align: center; ">
								<button type="submit" class="btn btn-primary">
									Search
								</button>
							</div>
						</div>
						</form>
						 <?
							
						if($countStoreTotalServices != 0){ ?>
                        <div class="card">
                            <div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<a href="javascript:void(0);" class="btn btn-default mt-2 mb-2" style="border: 1px solid #aeaeae;" id="select-all" >Select All checkbox</a>
										<a href="javascript:void(0);" class="btn btn-default mt-2 mb-2" style="border: 1px solid #aeaeae;"  id="un-select-all" >Un-Select All checkbox</a>
										
									</div>
									<div class="col-md-3">
										<span>Enter sale price or leave blank for default</span>
										<label class="radio-inline">
											  <input type="radio" name="updateType" class="updateType" value="1" checked> Fixed
											</label>
											<label class="radio-inline">
											  <input type="radio" name="updateType" class="updateType" value="2"> Percent
										</label>
										<input type="text" class="form-control ctBorder" name="priceUpated" id="priceUpated" style="width: 138px; display: inline-block; margin-left: 10px; height: 33px; margin-top: 10px;" placeholder="Enter price">
									</div>
									<div class="col-md-3">
										<a href="javascript:void(0);"  class="updatedPrices"></a>
										<a href="javascript:void(0);" class="btn btn-primary copyStoreProduct mt-2 mb-2"  onclick="getSelectedCheckboxes()" style=" font-size: 14px; font-weight: 600; " >Click here to copy selected services</a>
										
									</div>
								</div>
								
                                <div class="table-responsive long-list">
									<form method="post" id="modify_prices">
                                    <table class="table table-sm mb-0 table-responsive-lg text-black">
                                        
                                        <tbody id="orders">
                                           
										    <?
												$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
												
												$rwCurrPk = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'PKR'");
												
												$i = 0;
												while($row = $objDBCD14->fetchNextObject($rsDataStoreServices))
												{ 
													
													if($row->ServiceStatusId == '1') //pending
														$badgeColor =  'warning';
													else if($row->ServiceStatusId == '2') //Success
														$badgeColor =  'success';
													else if($row->ServiceStatusId == '3') //Cancel
														$badgeColor =  'danger';
														
													$amountCnvtAED = roundMe_2Digits($row->Price * $rwCurr->ConversionRate);
													$amountCnvtPk = roundMe_2Digits($row->Price * $rwCurrPk->ConversionRate);
				
													
												?>
												
                                            <tr class="btn-reveal-trigger"  id="hide_div_<? echo $row->Id;?>">
                                                <td class="py-2 firstTd" style="width: 6%;">
                                                    <div class="form-check custom-checkbox checkbox-success">
														
														<input type="checkbox" class="form-check-input emp_checkbox selectedIds" id="checkbox<? echo $row->Id; ?>" name="selectedIds" value="<? echo $row->Id;?>" id="id<? echo $row->Id;?>">
														<label class="custom-control-label" for="checkbox<? echo $row->Id; ?>"></label>
													</div>
                                                </td>
                                                <td class="py-2 tdWidth">
                                                    <div class="product">
													   <div class="product__image">
														  <a class="gwt-Anchor" href="javascript:void(0);">
															<? 
																$image = $BASE_URL.'uplds1/'.$defaultImage;
																if(str_replace(' ','',$row->Pic)){
																	$image = $UPLOAD_FOLDER.$THEME.'/'.$row->Pic;	
																} 
															?>
															<img class="gwt-Image" src="<? echo $image; ?>">
														  </a>
													   </div>
													   <div class="product__info">
														  <div class="product__details-wrapper">
															 <div class="product__details">
																<a class="product__name" href="javascript:void(0);"><? echo $row->ServiceTitle; ?></a> 
																
																<div class="product__status">
																   <span class="text-success mt-2">
																   <? echo $row->CategoryName; ?></span>
																</div>
																
																<span style="margin-left: 0px;" class="product-instock product-instock--yes"><? echo $row->ShortDetails; ?></span>
															 </div>
														  </div>
													   </div>
													</div>
												</td>
												<td style="width: 50%;">
													
													 <div class="product__price">
														
														<table class="table table-bordered pricesTable">
														 <thead class="thead-light">
															<tr>
															  <!--	
															  <th scope="col">AED Price</th>
															  <th scope="col">PK Price</th>
															  -->
															  <th scope="col">Service Price $</th>
															  <th scope="col">Selling Price $</th>
															</tr>
														  </thead>
														  <tbody>
															<tr>
															<!--
															  <td id="sale_price_aed_<? echo $row->Id; ?>"><? echo number_format($amountCnvtAED,2).' AED'; ?></td>
															  <td id="sale_price_pk_<? echo $row->Id; ?>"><? echo number_format($amountCnvtPk,2).' Rs'; ?></td>
															-->
															
															   <td>
																	<input type="text" class="form-control" value="<?php echo $row->CostPrice; ?>" name="cost_service_id_<? echo $row->Id; ?>" />
															   </td>
															   <td>
																	<input type="text" class="form-control" value="" name="sale_price_original_<? echo $row->Id; ?>" id="sale_price_original_<? echo $row->Id; ?>" placeholder="" />
															  </td>
															</tr>
														  </tbody>
														</table>
													 </div>
												</td>
                                            </tr>
                                            
											 <?
                                            $i++;
												}
											?>
											
                                        </tbody>
                                    </table>
									</form>
                                </div>
                            </div>
                        </div>
						<? }
						else
							echo '<p class="alert alert-primary text-center" style="padding: 5px;">No Services found</p>'; ?>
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
$(document).ready(function() {
    // When the "Select All" checkbox is clicked
    $("#select-all").click(function() {
        
        // Set the state of all other checkboxes to match the "Select All" checkbox
        $(".selectedIds").prop("checked", true);
    }); 
	$("#un-select-all").click(function() {
        
        // Set the state of all other checkboxes to match the "Select All" checkbox
        $(".selectedIds").prop("checked", false);
    });

});
	
$(document).on('click','.deleteStoreMultiProduct',function (){
	var employee = [];  
	$(".emp_checkbox:checked").each(function() {  
		employee.push($(this).data('emp-id'));
	});	

	swal({
	  title: 'Are you sure you want to delete it?',
	  text: "It will permanently deleted !",
	  type: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Yes, delete it!'
	},
	  function() {
		var selected_values = employee.join(","); 
		$.ajax({ 
			type: "POST",  
			url: 'include/ajax/modules/remove_store_product.php',
			cache:false,  
			dataType: 'JSON',
			data: 'ids='+selected_values,  
			success: function(response) {	
				// remove deleted employee rows
					
				swal({
				  title: 'Deleted Successfully',
				  text: "",
				  type: 'success'
				})	
				
				setTimeout(function(){ 
					window.location.replace("<? echo $BASE_URL.'shop-rtlservices.php'; ?>");
				}, 3000);
			}   
		});
	  })

});	

$(document).ready(function() {
	var delayTimer;
	var $searchInput = $("#searchInput");
	var $resultDiv = $("#result");

	// Function to perform the AJAX request
	function performSearch(query) {
		
	}

	// Event handler for keyup
	$searchInput.on("keyup", function() {
		clearTimeout(delayTimer);
		var query = $searchInput.val();

		// Wait for 2 seconds after user stops typing
		delayTimer = setTimeout(function() {
			performSearch(query);
		}, 2000); // 2000 milliseconds (2 seconds)
	});
});

var delayTimer;
var textInput = document.getElementById("priceUpated");

// Event handler for keyup
textInput.addEventListener("keyup", function() {
	clearTimeout(delayTimer);

	// Wait for 2 seconds after user stops typing
	delayTimer = setTimeout(function() {
		//alert("Two seconds have passed since you stopped typing.");
		$('.updatedPrices').click();
	}, 2000); // 2000 milliseconds (2 seconds)
});

$(document).on('change','.updateType ',function (){
	clearTimeout(delayTimer);

	// Wait for 2 seconds after user stops typing
	delayTimer = setTimeout(function() {
		//alert("Two seconds have passed since you stopped typing.");
		$('.updatedPrices').click();
	}, 2000); // 2000 milliseconds (2 seconds)
});

$(document).on('click','.updatedPrices ',function (){
	
	// Select all checkboxes with the class "checkbox"
	const checkboxes = document.querySelectorAll('.selectedIds');
	const selectedIDs = [];

	checkboxes.forEach(checkbox => {
		if (checkbox.checked) {
			selectedIDs.push(checkbox.value);
		}
	});
	
	
	if(selectedIDs != ''){
		var type = $("input[name='updateType']:checked").val();
		var price = $("#priceUpated").val();
		var formData = $('#modify_prices').serialize();
		
		  if(price == '' || price == 0){
			swal({
			  title: 'Please add price',
			  timer: 2000,
			  type: 'warning',
			  showCancelButton: false,
			  showConfirmButton: false
			})
			return false;
		  }
		  $('body').addClass('bodyOpacity');
		  $('.ring').removeClass('d-none');
				
		$.ajax({ 
			type: "POST",  
			url: 'include/ajax/modules/update_prices.php',
			cache:false,  
			data: $('#modify_prices').serialize() + '&type=' + type + '&price=' + price + '&id=' + selectedIDs,
			dataType: 'JSON', 
			success: function(response) {	
					
				$('body').removeClass('bodyOpacity');
				$('.ring').addClass('d-none');
				
				$.each(response, function(index, item) {
					//$('#sale_price_aed_'+index).html(item.UaePrice);
					//$('#sale_price_pk_'+index).html(item.PkPrice);
					$('#sale_price_original_'+index).val(item.SalePrice);
					$('#sale_price_original_'+index).css("background","aliceblue");
				});

				swal({
				  title: 'Sale Prices updated Successfully',
				  text: "",
				  type: 'success'
				})	
				
			}   
		});
	}
	else{
		swal({
		  title: 'No Services Selected',
		  text: "Select services from checkbox first",
		  timer: 3000,
		  type: 'warning',
		  showCancelButton: false,
		  showConfirmButton: false
		})
		
		$('#priceUpated').val('');
	}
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
					data: $('#modify_prices').serialize() + '&id=' + selectedIDs,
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
							
							swal({
								title: "Services Imported", 
								text: ' Selected services has been imported in your store',   
								allowOutsideClick: "true" 
							});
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
			  title: 'No Services Selected',
			  text: "Select services from checkbox to import",
			  timer: 3000,
			  type: 'warning',
			  showCancelButton: false,
			  showConfirmButton: false
			})
		}
	}
    </script>




