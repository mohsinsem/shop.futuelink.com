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
   height: 130px;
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
   background: #fff;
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
   .slider.round:before {
   border-radius: 50%;}
   .card-tabs .nav-tabs .nav-link.active {
   background: #1EAAE7;
   color: #fff;
   }
   .nav-tabs{
   margin-bottom: 10px;
   background: #e1e2e5;
   border-radius: 0px;
   }
   .card-tabs .nav-tabs .nav-link {
   border-radius: 0px;
   padding: 7px 20px;
   font-weight: 600;
   font-size: 17px;
   border: 1px solid #c9c9c9;
   color: #7e7e7e;
   }
   .delTime {
   font-weight: 600;
   background: #de49581a;
   padding: 3px 10px;
   }
   .select2-container--default .select2-selection--single{
   border: 1px solid #aaaaaa4a !important;
   }
   .select2-container--default .select2-selection--single .select2-selection__rendered {
   color: #444;
   line-height: 41px !important;
   }
   .select2-container--default .select2-selection--single .select2-selection__rendered {
   line-height: 40px !important;
   color: #7e7e7e;
   padding-left: 15px;
   min-height: 40px !important;
   }
   .select2-container .select2-selection--single{
   height: 40px !important;
   }
</style>
<!--**********************************
   Content body start
   ***********************************-->
<div class="content-body">
   <div class="container-fluid">
      <div class="row">
         <div class="col-lg-12">
            <? if($msgInfo != '')
               echo '<div class="" style=" background: #fff; padding: 10px; ">'.$msgInfo.'</div> <br/>'; 
               if($messageRejected != '')
               echo '<div class="alert alert-danger">'.$messageRejected.'</div> <br/>';

			   if($message != '')
               echo '<div class="alert alert-success">'.$message.'</div> <br/>';
               
               if($file)
               echo '<a style="margin-bottom: 30px;"  download href="'.$file.'" title="Download Selected Orders Codes" class="btn btn-primary green"> Download Orders </a>';
               
               ?>

         <div class="card-tabs card-action card-tabs mt-3 mt-sm-0">
            <ul class="nav nav-tabs" role="tablist">
               <li class="nav-item">
                  <a class="nav-link <? if($CURRENT_PAGE=='store_order_api_assign.php' ) echo 'active' ;?>"  href="<? echo $BASE_URL;?>shop-rtlhistory.php">New Orders</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link <? if($CURRENT_PAGE=='store_order_accepted.php' ) echo 'active' ;?>"  href="<? echo $BASE_URL;?>store_order_accepted.php?statusId=4">In-Process Orders</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link <? if($CURRENT_PAGE=='shop-storehistory.php' ) echo 'active' ;?>"  href="<? echo $BASE_URL;?>shop-storehistory.php">Orders History</a>
               </li>
            </ul>
         </div>

	      <form class="" method="post" action="store_order_api_assign.php?statusId=2&sId=<? echo $rsDetails->Id; ?>" onSubmit="return validate('-1');">		   
            <div class="card">
               <div class="card-header">
                  <div class="card-tabs card-action card-tabs mt-3 mt-sm-0">
                     
                     <!-- Enable only for info@futuelink.com, admin@gsmsalman.com -->
                     <? if($_SESSION['GSM_FUS_ECustomerId'] == '2501' || $_SESSION['GSM_FUS_ECustomerId'] == '2762'){ ?>
                        <a class="btn btn-primary" style="float: right; width: 150px; height: 34px; padding: 2px !important; margin: 0px; background: #1eaae7;" href="<? echo $BASE_URL.'api.php'; ?>"> Sync services <i class="fa fa-chevron-right"></i>   <!-- thinner arrow --> </a>
                     <? } ?>
                     
                     <div class="col-md-6 mb-3">
                        <div class="row">
                           <label class="col-sm-3 col-form-label col-form-label-md">API</label>
                           <div class="col-sm-9">
                              <select class="multi-select-placeholder" id="apiId" name="apiId">
                                 <option value="0">Select API</option>
                                 <? FillCombo($apiId, "SELECT APIId AS Id, APITitle AS Value 
                                    FROM tbl_gf_api WHERE Active = '1' AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' ORDER BY APITitle", $objDBCD14); ?>
                              </select>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-6 mb-3">
                        <div class="row">
                           <label class="col-sm-3 col-form-label col-form-label-md">API Service</label>
                           <div class="col-sm-9">
                              <select class="multi-select-placeholder" id="apiServiceId" name="apiServiceId">
                                 <? if($apiId > 0) { ?>
                                 echo '
                                 <option value="0" selected>Select a Service</option>
                                 ';
                                 <? FillCombo($apiServiceId, "SELECT ServiceId AS Id, CONCAT(ServiceName, ' - ', ServicePrice) AS Value 
                                    FROM tbl_gf_supplier_services WHERE APIId = '".$apiId."' 
                                    AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
                                    ORDER BY ServiceName", $objDBCD14); ?>
                                 <? } ?>
                              </select>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
               <? if($countStoreOrders != 0){ ?>
               <div class="">
                  <div class="card-body">
                     <div class="table-responsive long-list">
                        <table class="table table-bordered table-responsive-sm">
                           <thead>
                              <tr>
                                 <th nowrap="nowrap" width="3%">Sr. #</th>
                                 <th nowrap="nowrap" width="3%">Order# / Invoice#</th>
                                 <th nowrap="nowrap" >Service </th>
                                 <th>Email</th>
                                 <th>Date</th>
                                 <th>Values</th>
                                 <th style="text-align:center">Action
                                    <input type="checkbox" id="chkSelect" name="chkSelect" onClick="selectAllChxBxs('chkSelect', 'chkPayments', <? echo $countStoreOrders; ?>);" value="true">
                                 </th>
                              </tr>
                           </thead>
                           <tbody id="orders">
                              <?
                                 $i = 1;
                                 $j = 0;
                                 while($row = $objDBCD14->fetchNextObject($rsDataStoreOrders))
                                 {
                                 	if($row->Status == '1') //pending
                                 		$badgeColor =  'warning';
                                 	else if($row->Status == '2') //Success
                                 		$badgeColor =  'success';
                                 	else if($row->Status == '3') //Cancel
                                 		$badgeColor =  'danger';
                                 	


									$imgIcon = '';	
									if($row->OrderStatusId == '1') //Received
										$imgIcon = '<img style=""  data-toggle="tooltip"  title="Received" src="'.$BASE_URL.'template1/img/icons/or_received.png"></img>';
									else if($row->OrderStatusId == '2') //Completed
										$imgIcon = '<img style=""  data-toggle="tooltip"  title="Completed" src="'.$BASE_URL.'template1/img/icons/or_completed.png"></img>';
									else if($row->OrderStatusId == '3') //Cancel
										$imgIcon = '<img style=""  data-toggle="tooltip"  title="Cancel" src="'.$BASE_URL.'template1/img/icons/or_rejected.png"></img>';
									else if($row->OrderStatusId == '4') //In Process
										$imgIcon = '<img style=""  data-toggle="tooltip"  title="In Process" src="'.$BASE_URL.'template1/img/icons/or_inprocess.png"></img>';
									else if($row->OrderStatusId == '5') //Pending
										$imgIcon = '<img style=""  data-toggle="tooltip"  title="Pending" src="'.$BASE_URL.'template1/img/icons/or_pending.png"></img>';
										
                                 ?>
                              <tr class="btn-reveal-trigger <? echo ($row->IsDisabled == 1 ? 'disableRow' : ''); ?>" id="rowId_<? echo $row->OrderItemId; ?>">
                                 <td class="py-2 firstTd">
                                    <? echo $i; ?>
                                 </td>
                                 <td class="">
                                    <span class="label label-primary" style=" background: #7e7e7e33; color: #000; ">#<? echo $row->UniqueOrderId; ?> / #<? echo $row->OrderPaymentId; ?></span>

									
									<? if($row->APITitle != ''){ ?>
										<!-- <span style="margin-left: 0px; display: block; color: #90909091; font-weight: 600; margin-top: 20px; line-height: 8px;" class="product-instock product-instock--yes">
										Api: 	
										<? echo $row->APITitle; ?></span> -->
									<? } ?>

									<? if($row->OrderIdFromServer != ''){ ?>
										<!-- <span style="margin-left: 0px; display: block; color: #90909091; font-weight: 600; margin-top: 1px;" class="product-instock product-instock--yes">
										Order#: 	
										<? echo $row->OrderIdFromServer; ?></span> -->
									<? } ?>

                                 </td>
                                 <td class="">
                                    <? if($row->ServiceTitle){ ?>
                                    <span>
                                    <? echo $row->ServiceTitle; ?> 

                                       <? if($row->MessageFromServer != ''){  ?>

                                          <i data-toggle="tooltip" data-placement="top" title="<? echo $row->MessageFromServer; ?>" class="fa fa-flag" style="color: red;"></i>
                                          
                                       <? }  ?>
                                    </span>
                                    <br/>
                                    <? }if($row->DeliveryTime){  ?>
                                    <span>
                                    <? echo $row->DeliveryTime; ?>
                                    </span>
                                    <br/>
                                    <? } ?>
                                    <span class="" >
                                    <strong class="text text-primary"><? echo $row->Price*$row->Qty; ?> USD</strong>
                                    </span>
                                 </td>
                                 <td style=" width: 100px; ">
                                    <span>
                                    <? 
                                       echo $row->CustName . '<br/>';
                                       echo $row->Email;
                                       ?>
                                    </span>
                                 </td>
                                 <td style=" width: 220px; ">
                                    <? 
                                       echo 'Ordered: <br/>' . '<font style="color:#938c8c;">' .$row->RequestedAt . '</font> <br/>'; 
                                       echo 'Replied: <br/>' . '<font style="color:#938c8c;"></font>'; 
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php
                                       $qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
                                       
                                       $rowFields = $objDBCD14->query($qryFields);
                                       $countFields = $objDBCD14->numRows($rowFields);
                                       $fields = '-';
                                       if($countFields > 0){
                                       	$fields = '';
                                       	while($rowField = $objDBCD14->fetchNextObject($rowFields)){
                                       		$fields.= '<p style="line-height: 18px; padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
                                       	}
                                       }
                                       $fields.= '<p style="line-height: 18px; padding: 5px; margin: 2px; background: #e6f2f7; color: #000; ">Quantity: '.$row->Qty.' </p>';
                                       echo $fields;
                                       ?>
                                 </td>
                                 <td  style="text-align:center;  width: 150px; ">
                                    <input class="myinput large" type="checkbox" id="chkPayments<? echo $j; ?>" name="chkPayments[]" value="<? echo $row->OrderItemId; ?>" >
                                    &nbsp
                                    
									<? echo $imgIcon; ?>
                                 </td>
                              </tr>
                              <?
                                 $i++;
                                 $j++;
                                 }
                                 ?>
                              <tr style=" background: #f9f9f9; padding: 20px;">
                                 <td colspan="7">
                                    <button type="submit" class="btn btn-primary green" onclick="setValue('4');" style=" background-color: #35aa47; color: #fff; border: 1px solid #35aa47;  "><i class="fa fa-check"></i> Accept Selected</button>
                                    <button type="submit" class="btn btn-primary blue" onclick="document.getElementById('chkSelect').checked = true;selectAllChxBxs('chkSelect', 'chkPayments', 1);setValue('4');"><i class="fa fa-check"></i> Accept All</button>
                                    <button type="submit" class="btn btn-primary red" onclick="setValue('5');" style="background-color: #bb2413 !important; color: #fff !important; border: 1px solid #bb2413; " ><i class="fa fa-ban"></i> Reject Selected</button>
                                    <button type="submit" class="btn btn-primary red" onclick="setValue('6');" style="background-color: #3b4346 !important; color: #fff !important; border: 1px solid #3b4346; " ><i class="fa fa-paper-plane"></i> Apply API</button>
                                 </td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
               <? }
                  else
                  	echo '<p class="alert alert-primary text-center" style="padding: 5px;">No Services found</p>'; ?>
         </div>
         <input type="hidden" value="0" name="cldFrm" id="cldFrm" />
         </form>		
      </div>
   </div>
</div>
<? include "template$THEME/shop-footer-client.php"; ?>
<script src="<? echo $BASE_URL;?>assets/plugins/bootstrap-switch/static/js/bootstrap-switch.js"></script>
<script>
   function selectAllChxBxs(idSelectAll, idChkBxs, totalRows)
   {
   	var chkAll = document.getElementById(idSelectAll);
   	if(chkAll.checked == true)
   	{
   		for(var i = 0; i < totalRows; i++)
   		{
   			var obj = document.getElementById(idChkBxs+i);
   			obj.checked = true;
   		}
   	}
   	else
   	{
   		for(var i = 0; i < totalRows; i++)
   		{
   			var obj = document.getElementById(idChkBxs+i);
   			obj.checked = false;
   		}
   	}
   }
   
   
   function validate(cldFrm)
   {
   	var totalCodes = <? echo $countStoreOrders; ?>;
   	//alert(totalCodes);
   	var searchType = 1;
   	var strIds = '';
   	var ctrlName = 'chkPayments';
   	if(document.getElementById('cldFrm').value == '6')
   		ctrlName = 'chkReply';
   	for(var i=0; i<totalCodes; i++)
   	{
   		//alert(ctrlName+i);
   		if(document.getElementById(ctrlName+i).checked)
   		{
   			arr = document.getElementById(ctrlName+i).value;
   			strIds += ',' + arr;
   		}
   	}
   	
   	if(strIds == '0' || strIds == '')
   	{
   		alert('Please select a record!');
   		return false;
   	}
   	/* if(cldFrm == 0)
   		return strIds;
   	else
   		return true; */
   }
   function setValue(i)
   {
   	document.getElementById('cldFrm').value = i;
   }
   
   $('#apiId').change(function(){
   
   	var apiId = $('#apiId').val();
   	if(apiId > 0)
   	{
   		$.ajax({
   			type: "POST",
   			async: false,
   			dataType: "json",
   			url: site_url+'include/ajax/modules/get_api_services.php',
   			data: {
   				apiId: apiId
   			},
   			success: function(result) {
   				$('#apiServiceId').html(result.html);
   			}
   		});
   	}
   	else
   	{
   		$('#apiServiceId').html('<option value="0">Select a Service</option>');			
   	}
   });
   
   $(".multi-select-placeholder").select2({
       placeholder: "Please Select",
       allowClear: true
   });
   	
   // Pass PHP session value into JS (null if not set)
    var apiValue        = <?php echo isset($_SESSION['api_'.$customerId.'_'.$sId]) ? $_SESSION['api_'.$customerId.'_'.$sId] : 'null'; ?>;
    var apiServiceValue = <?php echo isset($_SESSION['apiServiceId_'.$customerId.'_'.$sId]) ? $_SESSION['apiServiceId_'.$customerId.'_'.$sId] : 'null'; ?>;

    if (apiValue !== null) {
        // Assign value to select2 and trigger change
         setTimeout(function() {
            // Assign value to select2 and trigger change
            $('#apiId').val(apiValue).trigger('change');
            // Assign value to select2 and trigger change
            $('#apiServiceId').val(apiServiceValue).trigger('change');
         }, 1000); // 1 second delay
    }


</script>