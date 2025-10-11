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
		width: 55px;
		height: 50px;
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
		max-width: 260px;
		text-align: left;
		/* margin: 0 auto; */
		width: 100%;
		margin-left: 30px;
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
	  
	  .label-info {
		background: #1eaae7;
		color: #fff;
	}
	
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
	span.uniqueId {
		display: block;
		margin-top: 4px;
		font-weight: 500;
		color: #877c7c;
	}
	.btn-reveal-trigger td p {
		margin: 0px !important;
		margin-bottom: 10px !important;
		font-size: 14px;
	}
	span.text-primary.qtyAndTime {
		background: #e3f9e9;
		border-color: #e3f9e9;
		color: #2BC155 !important;
		padding: 0px 14px;
		margin: 3px 0px;
		font-weight: 500;
		font-size: 12px;
		width: max-content;
		display: table-caption;
	}
	td span {
		display: block;
		font-size: 14px;
		font-weight: 500;
	}
</style>

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
			<div class="container-fluid">		
			   <div class="row">
                    <div class="col-lg-12">
						<? 
							if($msgInfo != '')
								echo '<div class="" style=" background: #fff; padding: 10px; ">'.$msgInfo.'</div> <br/>';
							if($message != '')
								echo '<div class="alert alert-success">'.$message.'</div> <br/>';
							if($messageRejected != '')
								echo '<div class="alert alert-danger">'.$messageRejected.'</div> <br/>';
							
							if($file)
								echo '<a style="margin-bottom: 30px;"  download href="'.$file.'" title="Download Selected Orders Codes" class="btn btn-primary green"> Download Orders </a>';
								
							?>
							
						<form action="#" class="horizontal-form" method="post" id="frmSrch" name="frmSrch" style="width:100%">
						   
							<div class="col-md-12">
							<h2><strong> Store Orders History</strong></h2>
							
						
						<div class="card-tabs card-action card-tabs mt-3 mt-sm-0">
							<ul class="nav nav-tabs" role="tablist">
								<li class="nav-item">
									<a class="nav-link <? if($CURRENT_PAGE=='shop-rtlhistory.php' || $CURRENT_PAGE=='store_order_process.php' ) echo 'active' ;?>"  href="<? echo $BASE_URL;?>shop-rtlhistory.php">New Orders</a>
								</li>
								<li class="nav-item">
									<a class="nav-link <? if($CURRENT_PAGE=='store_order_accepted.php' ) echo 'active' ;?>"  href="<? echo $BASE_URL;?>store_order_accepted.php?statusId=4">In-Process Orders</a>
								</li>
								<li class="nav-item">
									<a class="nav-link <? if($CURRENT_PAGE=='shop-storehistory.php' ) echo 'active' ;?>"  href="<? echo $BASE_URL;?>shop-storehistory.php">Orders History</a>
								</li>
							</ul>
						</div>
						
								<div class="row">
									<div class="col-md-3">
										<div class="form-group">
											<label class="control-label">From Date</label><br />
											<input autocomplete="off" class="form-control form-control-inline input-largest datepicker" type="text" name="txtFromDt"  value="<? echo $dtFrom; ?>" />
										</div>
									</div>
									<!--/span-->
									<div class="col-md-3">
										<div class="form-group">
											<label class="control-label">To Date</label><br />
											<input  autocomplete="off" class="form-control form-control-inline input-largest datepicker" type="text" name="txtToDt"  value="<? echo $dtTo; ?>" />
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Service Name</label><br />
											
											<select class="form-control form-control-inline input-largest" name="txtServiceName"  >
												<option value="">Select service</option>
												  
										    <?
												if($countStoreServices > 0){
													while($row = $objDBCD14->fetchNextObject($rsDataStoreServices))
													{
														echo '<option value="'.$row->Id.'" '.($serviceName == $row->Id ? 'selected' : '').'>'.$row->ServiceTitle.'</option>';
													}
												}
													
											?>	
											</select>
										</div>
									</div>
									<div class="col-md-2 text-md-center text-right mb-3">
										
									</div>
								</div>
						</div>
					
					
					<div class="col-lg-12">
						<div class="d-sm-flex  d-block align-items-center row mb-2">
							<div class="col-md-3">
								<div class="form-group">
									<label class="control-label">Email Or Name</label><br />
									<input  autocomplete="off" class="form-control form-control-inline input-largest" type="text" name="txtEmailOrName" value="<? echo $emailOrName; ?>" />
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label class="control-label">Order Id OR Order Number OR Invoice Id</label><br />
									<input  autocomplete="off" class="form-control form-control-inline input-largest" type="text" name="txtOrderIdAndNumber"  value="<? echo $orderIdAndUniqueNo; ?>" />
								</div>
							</div>
							<div class="col-md-2">
								<div class="input-group search-area search-area-custom ml-auto w-100" style=" margin-top: 15px; ">
									<select class="form-control status" name="status">
										<option value="">All Status</option>
									
										<? FillCombo($orderStatusId, 'SELECT OrderStatusId AS Id, OrderStatus AS Value FROM tbl_gf_order_status ORDER BY OrderStatus', $objDBCD14); ?>
										
									</select>
								</div>
							</div>	

							<? if(isset($rowApi->APIExists) && $rowApi->APIExists > 0){ 
								$queryApi = "SELECT APIId AS Id, APITitle AS Value FROM tbl_gf_api WHERE CustomerId = " . $customerId;
								?>
							<div class="col-md-2">
								<div class="input-group search-area search-area-custom ml-auto w-100" style=" margin-top: 15px; ">
									<select class="form-control" name="api_id">
										<option value="">API</option>
									
										<? FillCombo($apiId, $queryApi, $objDBCD14); ?>
										
									</select>
								</div>
							</div>	
							<? } ?>

							<div class="col-md-2 text-md-center text-right mb-3">
								<button type="submit" class="btn btn-primary" style="/* margin-top: 35px; */position: absolute;/* top: -49%; */margin-top: -23%;     margin-left: -40px;">Search</button>
								<input type="hidden" name="userId" id="userId" value="" />
								<input type="hidden" name="start" id="start" value="0" />
							</div>
						</div>
						</form>
						
					 <? if($countStoreOrders != 0){ ?>
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive long-list">
                                    <table class="table table-bordered table-responsive-sm">
									<thead>
										
										<tr>
											<th nowrap="nowrap" width="3%">Sr. #</th>
											<th nowrap="nowrap" width="3%">Order# / Invoice#</th>
											<th nowrap="nowrap" width="15%">Service</th>
											<th>Email</th>
											<th>Date</th>
											<th>Custom Fields</th>
											<th style=" width: 420px; ">Reply</th>
										    <th style="text-align:center">Action</th>
										</tr>
										</thead>
										
										<tbody id="orders">
                                           
										    <?
												$i = 1;
												$j = 0;
												while($row = $objDBCD14->fetchNextObject($rsDataStoreOrders))
												{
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
												   <span data-toggle="tooltip" title="Order Details" class="label label-primary showStoreOrderDetailsMerchantPanel" style=" background: #7e7e7e33; color: #000; " data-id="<? echo $row->OrderId; ?>">#<? echo $row->UniqueOrderId; ?> / #<? echo $row->OrderPaymentId; ?></span>

												   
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
													
													
													<span>
													<? echo $row->ServiceTitle; ?> 
													</span>
													
													<span>
													<? echo $row->DeliveryTime; ?>
													</span>
													
													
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
												<td style=" width: 150px; ">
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
												
												<td>
												  <textarea class="form-control" placeholder="Enter Data" style="font-size:11px; height:150px; border: 1px solid #e1d5d5 !important;" name="txtCode<?php echo $i; ?>">
												  
														<? echo get_store_order_item_codes($row->OrderItemId,$objDBCD14); ?>
												  
												  </textarea>
												</td>
												
												
												<td  style="text-align:center;  width: 150px; ">
												
													<? echo $imgIcon; ?>
													
													
													&nbsp
													
													<a target="_blank" href="<? echo $BASE_URL; ?>order_chat_store.php?id=<? echo $row->OrderId; ?>&type=1">
														<img style="width:24px; margin-left: 5px;"  data-toggle="tooltip"  title="Connect with customer" src="<? echo $BASE_URL; ?>template1/img/icons/chatnow2.png"></img>
													</a>
													
												</td>
                                            </tr>
                                            
											 <?
                                            $i++;
                                            $j++;
												}
											?>
											
                                        </tbody>
										
                                    </table>
                                </div>
                            </div>
                        </div>
						<? }
						else
							echo '<p class="alert alert-primary text-center" style="padding: 5px;">No Orders found</p>'; ?>
                    </div>
                </div>
            </div>
        </div>
 
<!-- Modal Order -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="min-width: 700px;">
    <div class="modal-content">
		<div class="modal-header" style=" height: 54px;">
        <h5 class="modal-title">
			
		</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
	  <form method="post" action="shop-storehistory.php" onSubmit="return validate('-1');">
      <div class="modal-body"  style=" overflow-y: scroll; padding: 10px 20px;">
			
		<div id="storeOrderHtml">
		
		</div>
		
		<input type="hidden" value="0" name="cldFrm" id="cldFrm" />
		<input type="hidden" value="" name="chkPayments" id="chkPayments" />\
	  </div>
      <div class="modal-footer">
		  <button type="submit" class="btn btn-primary green" onclick="setValue('4');" style=" background-color: #35aa47; color: #fff; border: 1px solid #35aa47;  "><i class="fa fa-check"></i> Reply Order</button>
											
		<button type="submit" class="btn btn-primary red" onclick="setValue('5');" style="background-color: #bb2413 !important; color: #fff !important; border: 1px solid #bb2413; " ><i class="fa fa-ban"></i> Reject Order </button>
													
      </div>
	  </form>
    </div>
  </div>
</div>    
<? include "template$THEME/shop-footer-client.php"; ?>

<script src="<? echo $BASE_URL;?>assets/plugins/bootstrap-switch/static/js/bootstrap-switch.js"></script>


<? if(isset($_REQUEST['ids']) && $_REQUEST['ids'] != ''){ 
		$fileName = "store_orders_".date('Y-m-d').".txt";
?>
<textarea id="text-val" rows="" style="display: none"><? echo $msgInfoFinal; ?></textarea><br/>
<input type="button" id="dwn-btn" value="" style="background: #fff; border: #fff;" />

<script type="text/javascript">
    function download(filename, text) {
		var element = document.createElement('a');
		element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
		element.setAttribute('download', filename);

		element.style.display = 'none';
		document.body.appendChild(element);

		element.click();

		document.body.removeChild(element);
	}

	// Start file download.
	document.getElementById("dwn-btn").addEventListener("click", function(){
		// Generate download of hello.txt file with some content
		var text = document.getElementById("text-val").value;
		var filename = "<? echo $fileName; ?>";
		
		download(filename, text);
	}, false);
	
	$('#dwn-btn').trigger('click');
</script>
<? } ?>



<script>


$(document).ready(function(){
	  $('[data-toggle="tooltip"]').tooltip();   
	});
	
	$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
	
    $(document).on('click','a.showServiceOrderDetails',function (){
        var id = $(this).attr('data-id');
        var status = $(this).attr('data-status');
        var classOrder = $(this).attr('data-class');
        var table = $(this).attr('data-table');
		$('#orderStatus').html(status);
		
		var newStr = classOrder.replace(/btn/g, "badge");
		$('#orderStatus').addClass(newStr);
		$.ajax({
			url: url+"/service_store_order.php",
			type: "post",
			data: {id:id,table:table},
			success: function (response) {
				$('#showModalOrder').modal('show');
				$('.modal-title').html('Order Details #'+id);
				
				$('#tableModalOrder').html(response);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
    });
    $(document).on('click','a.clickOrderDetails',function (){
       var id = $(this).attr('data-id');
       $(".showServiceOrderDetails[data-id='"+id+"']").click()
    });
});	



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
$('document').ready(function()
{
	$('textarea').each(function(){
			$(this).val($(this).val().trim());
		}
	);
});
</script>