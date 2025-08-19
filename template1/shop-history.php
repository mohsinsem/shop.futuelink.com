<? include "template$THEME/shop-header-client.php"; ?>
<!--**********************************
	Content body start
***********************************-->

<style>
	.fa-download{
		font-size: 23px;
		vertical-align: middle;
		margin: 0px 6px;
	}
	.fancybox{
		color: #000 !important;
	}
	.fancybox:hover{
		color: #1EAAE7 !important;
		font-weight: 600;
	}
	.search-area-custom{
		float: right;
		width: 100px;
		position: absolute;
		right: 15px;
		top: 12px;
	}
	.search-area-custom .form-control {
		background: #EFEFEF !important;
		border-width: 0px;
		padding-left: 20px;
		min-height: 35px;
		border-radius: 0px !important;
		width: 100%;
	}
	.media-body{
		min-width: 190px;
	}
	
	.field-tip {
    position:relative;
    cursor:pointer;
	color: #1eaae7;
}
.field-tip a{
	color: #1eaae7;
}

    .field-tip .tip-content {
        position:absolute;
        top:-10px; 
        right:9999px;
        width:auto;
		min-width: 200px;
        border: 1px solid black;
        padding: 10px;
        color: #000;
        background: #ececec;
        -webkit-box-shadow:2px 2px 5px #aaa;
           -moz-box-shadow:2px 2px 5px #aaa;
                box-shadow:2px 2px 5px #aaa;
        opacity:0;
        -webkit-transition:opacity 250ms ease-out;
           -moz-transition:opacity 250ms ease-out;
            -ms-transition:opacity 250ms ease-out;
             -o-transition:opacity 250ms ease-out;
                transition:opacity 250ms ease-out;
    }
        
        .field-tip .tip-content:after {
            content:' '; 
            position:absolute;
            top:50%;
            right:-16px; 
            width:0;
            height:0;
            margin-top:-8px; 
            border:8px solid transparent;
            border-right-color:#333;
            transform: rotate(180deg);
        }
		
		
		.select2-selection{
		border: 1px solid #f1f1f1 !important;
		box-shadow: 0px 0px 5px 0px #efefef !important;
		border-radius: 5px !important;
		height: 40px !important;
	}
	.select2-container--default .select2-selection--single .select2-selection__rendered{
		color: #7e7e7e !important;
		line-height: 40px !important;
	}
	
	.scrollBar{
		max-height: 20vh;
		overflow-y: auto;
	}
	
	/* width */
	.scrollBar::-webkit-scrollbar {
	  width: 10px;
	}
	/* Track */
	.scrollBar::-webkit-scrollbar-track {
	  box-shadow: inset 5px 5px 5px grey; 
	  border-radius: 10px;
	}
	 
	/* Handle */
	.scrollBar::-webkit-scrollbar-thumb {
	  background: #fff; 
	  border-radius: 10px;
	}

	/* Handle on hover */
	.scrollBar::-webkit-scrollbar-thumb:hover {
	  background: #1EAAE7; 
	}
	
	td:nth-child(3){
		width: 180px;
	}
	td:nth-child(4){
		width: 150px;
	}
	.bgColor{
		background: #f9f9f9;
	}
	.container-td {
		background: #f9f9f9;
		padding: 6px 11px;
	}
	span.uniqueId {
		display: block;
		margin-top: 4px;
		font-weight: 500;
		color: #877c7c;
	}
	#rateYo{
		margin: 12px auto;
	}
</style>


<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
  
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
		<div class="form-head mb-4">
			<h2 class="text-black font-w600 mb-0" style=" margin-left: -16px; ">Shop Orders</h2>
		</div>
		<div class="row">
			
			<form action="#" class="horizontal-form" method="post" id="frmSrch" name="frmSrch" style="width:100%">
				<div class="row">
					<div class="col-md-12 text-center">
						<?
						if ($message != '')
							echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div>';
						if(trim($errorMsg) != '')
							echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Errors!<br /></strong> '.$errorMsg.'</div>';
						?>
					</div>
				<div class="col-md-10">
					<div class="row">
						<div class="col-md-3">
							<div class="form-group">
								<label class="control-label">From Date</label><br />
								<input autocomplete="off" class="form-control form-control-inline input-largest datepicker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" />
							</div>
						</div>
						<!--/span-->
						<div class="col-md-3">
							<div class="form-group">
								<label class="control-label">To Date</label><br />
								<input  autocomplete="off" class="form-control form-control-inline input-largest datepicker" type="text" name="txtToDt" value="<? echo($dtTo);?>" />
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<label class="control-label">Order#</label><br />
								<input type="text" placeholder="Order ID" name="searchValue" value="<? echo($searchText);?>" class="form-control"> 
							</div>
						</div>
						
						<div class="col-md-3">
							<label class="control-label">Status</label><br />
							<select name="orderStatusId" id="single-select" class="form-control">
							<option value="">Select Status:</option>
							
							<?php 
								$rsStatus = $objDBCD14->query("SELECT * FROM `tbl_gf_order_status`");
								
								while($row = $objDBCD14->fetchNextObject($rsStatus)){
									$selected = '';
									if($orderStatusId == $row->OrderStatusId){
										$selected = 'selected="selected"';
									}
									echo '<option value="'.$row->OrderStatusId.'" '.$selected.'>'.$row->OrderStatus .'</option>';	
								}
							?>
							</select>
						</div>	
						
					</div>
				</div>
				
				<div class="col-md-2 text-center">
					<label class="control-label" style="color: #f9f9f9;">Search</label><br />
					<button type="submit" class="btn btn-primary" style=" margin-top: 7px; ">Search</button>
					<input type="hidden" name="userId" id="userId" value="<? echo $userId; ?>" />
					<input type="hidden" name="start" id="start" value="0" />
				</div>
		</div>
				
		</form>
		
			<div class="" style="margin-top: 20px; width: 100%;">
				<div class="table-responsive table-hover fs-14">	
					<table class="table display mb-4 dataTablesCard " id="example5">
						<thead>
							<tr>
								<th nowrap="nowrap" width="110"><strong>Order ID</strong></th>
								<th width="110"><strong>Amount</strong></th>
								<th><strong>Service </strong></th>
								<th><strong>Date</strong></th>
								<th><strong>Code</strong></th>
                                <th style=" width: 100px; text-align: center; padding: 9px 0px; "><strong>Status</strong></th>
								<th style=" width: 100px; text-align: center; padding: 9px 0px; "><strong>Action</strong></th>
							</tr>
						</thead>
						<tbody>
                            <?
                            if($totalRecords != 0)
                            {
								
                                $i = 0;
                                while($row = $objDBCD14->fetchNextObject($rs))
                                {
									
									$row->Currency = '';	
									if($row->OrderStatusId == '1') //Received
										$badgeColor = 'btn-primary';
									else if($row->OrderStatusId == '2') //Completed
										$badgeColor = 'btn-success';
									else if($row->OrderStatusId == '3') //Cancel
										$badgeColor = 'btn-danger';
									else if($row->OrderStatusId == '4') //In Process
										$badgeColor = 'btn-warning';
									else if($row->OrderStatusId == '5') //Pending
										$badgeColor = 'btn-warning';
									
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
									
									$codesHtml = '';									
									if($row->table == 'tbl_gf_store_orders'){
										if($row->OrderItemId)
											$codesHtml = get_store_order_item_codes_with_br($row->OrderItemId,$objDBCD14);	
									}	
									else if($row->table == 'tbl_gf_orders'){
										if($row->OrderItemId)	
											$codes = get_quotes($row->OrderItemId,$objDBCD14 ,'merchant');
										if(str_replace(' ','',strip_tags($codes))){
											$codesHtml =  $codes;
										}
									}
                                ?>
                                    <tr>
                                        <td>
										
										<? if($row->type == 0){ ?>
										
											<a  style="text-decoration:underline; color: #000;" target="_blank" href="<? echo $BASE_URL; ?>order_details.php?id=<? echo $row->OrderId; ?>">#<? echo $row->OrderId; ?></a>
											
										<? }else{ ?>
										
											<a  style="text-decoration:underline;" data-id="<? echo $row->OrderId; ?>" data-table="<? echo $row->table; ?>" class="text-black font-w500 showServiceOrderDetails" data-status="<? echo($row->OrderStatus);?>" data-class="btn <? echo $badgeColor; ?>" href="javascript:void(0);">#<? echo $row->OrderId; ?></a>
											
										<? } ?>
										
										<span class="uniqueId"> 
											<? echo $row->UniqueOrderId; ?>
										</span>
										
										</td>
                                       <td><h6 class="text-black">
									   <? echo $row->Currency.''.roundMe($row->Amount);?></h6></td>
										<td>
											<div class="">
												<span class="text-black">
													<? echo $row->NameOfService;?>
												</span>
											</div>
										</td>
                                        <td><span class="text-black"><? echo convertDate($row->RequestedAt);?></span></td>
										<td>
											
											<div class="container-td">
											  <div class="vertical-center">
												<span class="text-black"><? echo $codesHtml; ?></span>
											  </div>
											</div>

										</td>
										
										<td class="text-center">
											<? echo($imgIcon);?>
										</td>
										<td class="text-center">
											
											<? if($row->type == 0){ ?>
										
												<a  style="text-decoration:underline; color: #000;" target="_blank" href="<? echo $BASE_URL; ?>order_details.php?id=<? echo $row->OrderId; ?>"><i class="flaticon-381-zoom-in" data-toggle="tooltip" title="View Order #<? echo $row->OrderId;?>" aria-hidden="true"></i></a>
												
											<? }else{ ?>
											
												<a  style="text-decoration:underline;" data-id="<? echo $row->OrderId; ?>" data-table="<? echo $row->table; ?>" class="text-black font-w500 showServiceOrderDetails" data-status="<? echo($row->OrderStatus);?>" data-class="btn <? echo $badgeColor; ?>" href="javascript:void(0);">
											
												<i class="flaticon-381-zoom-in" data-toggle="tooltip" title="View Order #<? echo $row->OrderId;?>" aria-hidden="true"></i>
												</a>
												
											<? } ?>
											<a target="_blank" href="<? echo $BASE_URL; ?>order_chat.php?id=<? echo $row->OrderId; ?>&type=<? echo $row->type; ?>">
												<img style="width:20px; margin-left: 5px;"  data-toggle="tooltip"  title="Connect with store" src="<? echo $BASE_URL; ?>template1/img/icons/chatnow2.png"></img>
											</a>

											<a  style="text-decoration:underline;" data-id="<? echo $row->OrderId; ?>" data-table="<? echo $row->table; ?>" class="text-black font-w500 showRateOnOrder" href="javascript:void(0);">
											
												<img data-toggle="tooltip" style=""  data-toggle="tooltip"  title="Rate on Order #<? echo $row->OrderId;?>" src="<? echo $BASE_URL; ?>template1/img/icons/review.png"></img>
											</a>
												
										</td>
                                    </tr>
                            <?
                                    $i++;
                                }
                            }
                            else
                                echo '<tr><td colspan="8" style=" text-align: center; "><strong>No Orders Found!</strong></td></tr>';
                            ?>
                        </tbody>
					</table>
					
					<div class="toolbar-bottom">
                        <div class="toolbar">
                            <div class="sorter">
                                <?								
									$row = $objDBCD14->queryUniqueObject("select COUNT(OrderId) as TotalRecs
									from(
									SELECT UniqueOrderId,OrderId, O.CustomerId, OrderAmount as 'Amount', 'tbl_gf_orders' as 'table', PaymentId as 'InvoiceId' , OP.OrderPaymentId, PM.PaymentMethod , RequestedAt, IsRetailOrder as 'type',PS.PaymentStatus, PS.PaymentStatusId, OS.OrderStatus, OS.OrderStatusId FROM `tbl_gf_orders` as O 
									LEFT JOIN `tbl_gf_order_payments` as OP on O.PaymentId = OP.OrderPaymentId
									LEFT JOIN `tbl_gf_payment_methods` as PM on PM.PaymentMethodId = OP.PaymentMethod
									LEFT JOIN `tbl_gf_payment_status` as PS on OP.PaymentStatus = PS.PaymentStatusId
									LEFT JOIN `tbl_gf_order_status` as OS on OS.OrderStatusId = O.OrderStatusId WHERE O.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
									UNION ALL
									SELECT UniqueOrderId, Id as OrderId, SO.CustomerId, SO.Amount, 'tbl_gf_store_orders' as 'table', InvoiceId, OP.OrderPaymentId, PM.PaymentMethod , RequestedAt , '2' as 'type',PS.PaymentStatus, PS.PaymentStatusId, OS.OrderStatus, OS.OrderStatusId FROM `tbl_gf_store_orders` as SO 
									LEFT JOIN `tbl_gf_order_payments` as OP on SO.InvoiceId = OP.OrderPaymentId
									LEFT JOIN `tbl_gf_payment_methods` as PM on PM.PaymentMethodId = OP.PaymentMethod
									LEFT JOIN `tbl_gf_payment_status` as PS on OP.PaymentStatus = PS.PaymentStatusId
									LEFT JOIN `tbl_gf_order_status` as OS on OS.OrderStatusId = SO.OrderStatusId
									WHERE SO.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') a WHERE OrderId > 0 $searchConcat ORDER BY RequestedAt DESC");
								
									$totalRows = $row->TotalRecs;
									if($totalRows > $limit)
										doShopPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
								
                                ?>
                            </div>
                        </div>
                    </div>
					
				</div>
				
			</div>
		</div>
	</div>
</div>
<!--**********************************
	Content body end
***********************************-->


<!-- Modal Generate Link -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="min-width: 700px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div id="linkHtml"></div>
			<div id="reviewTable" style="margin-top: 20px;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Generate Link -->
<div class="modal fade" id="showModalOrder" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="min-width: 700px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
		<a href="javascript:void(0)" class="" id="orderStatus" style=" margin-right: 25px; color: #fff"></a>
		
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style=" padding: 0px; ">
			<div id="tableModalOrder"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Rating -->
<div class="modal fade" id="showRateOnOrder" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title rateOrderTitle" id="exampleModalLabel">Order #123</h5>
		
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style=" padding: 0px; ">
		<form method="POST">
		<div class="col-md-12">
			<input type="hidden" name="hidden_id" id="hidden_id">
			<input type="hidden" name="hidden_table" id="hidden_table">
			<input type="hidden" name="hidden_rating" id="hidden_rating">
			
			<label style=" text-align: center; margin: 0 auto; width: 100%; margin-top: 20px; font-size: 17px; ">Select Rating</label>
			<div id="rateYo"></div>
		</div>	
		
		<div class="col-md-12" style="margin: 20px 0px;">
			<label>Service Delivered in time ?</label>
			<select class="form-control" id="satisfied" name="satisfied">
			  <option value="">Select delivered in time.</option>
			  <option value="10">10 Minutes</option>
			  <option value="30">30 Minutes</option>
			  <option value="60">60 Minutes</option>
			</select>
		</div>	
		
		<div class="col-md-12" style="margin: 20px 0px;">
			<label>Write your feedback.</label>
			<textarea class="form-control" name="comments" id="comments"></textarea>
		</div>	
			
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="getRating" style=" margin-top: 7px; ">Submit</button>
		<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
      </form>
    </div>
  </div>
</div>

<? include "template$THEME/shop-footer-client.php"; ?>

<!-- Latest compiled and minified JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>

<script>
	$(document).ready(function(){
	  $('[data-toggle="tooltip"]').tooltip();   
	});
	
	$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
	
    $(document).on('click','a.reviewLink',function (){
        var id = $(this).attr('data-id');
		var name = $(this).attr('data-name');
		var link = url+'/review.php?invId='+id;
		
		$.ajax({
			url: url+"/get_review.php",
			type: "post",
			data: {id:id},
			success: function (response) {
				$('#showModal').modal('show');
				$('.modal-title').html('Customer Review');
				$('#linkHtml').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
				$('#linkHtml').html('<input type="text" value="'+link+'" id="myInput" class="form-control"> <button onclick="myFunction()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
				
				$('#reviewTable').html(response);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
    });
    $(document).on('click','a.showRateOnOrder',function (){
        var id = $(this).attr('data-id');
		var table = $(this).attr('data-table');
		
		$('#hidden_id').val(id);
		$('#hidden_table').val(table);
		
        $.ajax({
			url: url+"/order_rate.php",
			type: "post",
			dataType: "JSON",
			data: {id:id,table:table},
			success: function (response) {
				
				$('#showRateOnOrder').modal('show');
				$('.rateOrderTitle').html('Order Details #'+id);
				
				$("#rateYo").rateYo("method","destroy");
				if(response.rate > 0){
					var $rateYo = $("#rateYo").rateYo({rating: response.rate});
				}
				else{
					var $rateYo = $("#rateYo").rateYo();
				}
				$('#comments').val(response.comments);
				$('#satisfied').val(response.satisfied);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
    });
	
	
	$(function () {
	  var $rateYo = $("#rateYo").rateYo();
	  $("#getRating").click(function () {
		/* get rating */
		var rating = $rateYo.rateYo("rating");
		$('#hidden_rating').val(rating);
		
	  });
	 
	});

    $(document).on('click','a.showServiceOrderDetails',function (){
        var id = $(this).attr('data-id');
        var status = $(this).attr('data-status');
        var classOrder = $(this).attr('data-class');
        var table = $(this).attr('data-table');
		$('#orderStatus').html(status);
		
		var newStr = classOrder.replace(/btn/g, "badge");
		$('#orderStatus').addClass(newStr);
		$.ajax({
			url: url+"/service_order.php",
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

function myFunction() {
  /* Get the text field */
  var copyText = document.getElementById("myInput");

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");

  /* Alert the copied text */
  alert("Copied the text: " + copyText.value);
}

function exportOrders()
{
	var totalOrders = <? echo $totalRecords; ?>;
	var strIds = '0';
	for(var i=0; i<totalOrders; i++)
	{
		if(document.getElementById('chkOrders'+i).checked)
		{
			arr = document.getElementById('chkOrders'+i).value.split('|');
			strIds += ',' + arr[0];
		}
	}
	window.location.href='services_history.php?ids='+strIds;
}


</script>

