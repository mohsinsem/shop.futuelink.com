<?
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$statusId = 0;
$message = $concatMsg = '';


$eu=0;
if(!isset($start))
	$start = 0;

if(isset($_REQUEST["start"]))
	$start = $_REQUEST["start"];

$eu = ($start - 0);
$limit = 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;

$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo   = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
$serviceName   = isset($_REQUEST['txtServiceName']) ? check_input($_REQUEST['txtServiceName'], $objDBCD14->dbh) : '';
$emailOrName   = isset($_REQUEST['txtEmailOrName']) ? check_input($_REQUEST['txtEmailOrName'], $objDBCD14->dbh) : '';
$orderIdAndUniqueNo   = isset($_REQUEST['txtOrderIdAndNumber']) ? check_input($_REQUEST['txtOrderIdAndNumber'], $objDBCD14->dbh) : '';
$orderStatusId   = isset($_REQUEST['status']) ? check_input($_REQUEST['status'], $objDBCD14->dbh) : '';

$arr = getEmailDetails($objDBCD14);
$ARR_KEYS = getDataEncKeys($objDBCD14);


if(isset($_REQUEST['txtFromDt']))
{
	if($dtFrom != '' && $dtTo != '')
	{
		$searchConcat .= " And DATE(RequestedAt) >= '$dtFrom' AND DATE(RequestedAt) <= '$dtTo'";
		$searchConcatGraph .= " And DATE(RequestedAt) >= '$dtFrom' AND DATE(RequestedAt) <= '$dtTo'";

		$txtlqry .= "&txtFromDt=$dtFrom&txtToDt=$dtTo";
	}
	else
	{
		if($dtFrom != '')
		{
			$searchConcat .= " AND DATE(RequestedAt) >= '$dtFrom'";
			$searchConcatGraph .= " AND DATE(RequestedAt) >= '$dtFrom'";
			$txtlqry .= "&txtFromDt=$dtFrom";
		}
		if($dtTo!= '')
		{
			$searchConcat .= " AND DATE(RequestedAt) <= '$dtTo'";
			$searchConcatGraph .= " AND DATE(RequestedAt) <= '$dtTo'";
			$txtlqry .= "&txtToDt=$dtTo";
		}
	}
}	  

if($serviceName != '')
{
	$searchConcat .= " AND (ss.ServiceTitle = '".$serviceName."')";
}
if($orderStatusId != '')
{
	$searchConcat .= " AND (so.OrderStatusId = '".$orderStatusId."')";
	$searchConcatGraph .= " AND (so.OrderStatusId = '".$orderStatusId."')";
}
if($emailOrName != '')
{
	$searchConcat .= " AND (c.UserName LIKE '%".$emailOrName."%' || c.FirstName LIKE '%".$emailOrName."%')";
}
if($orderIdAndUniqueNo != '')
{
	$searchConcat .= " AND (so.UniqueOrderId = '".$orderIdAndUniqueNo."' || so.Id  = '".$orderIdAndUniqueNo."')";
}


$qry = "SELECT so.StoreId, op.TransactionId, pst.PaymentStatus as 'PStatusText', pst.PaymentStatusId, ss.Price, ss.DeliveryTime, oi.Id as OrderItemId, so.RequestedAt, ct.UserName as Email, CONCAT(op.`FirstName`, ' ', op.`LastName`) as CustName , CONCAT(cst.`FirstName`, ' ', cst.`LastName`) as StoreOwnerName , so.OrderStatusId, so.Id as OrderId , sss.ServiceStatus , oi.* ,ss.ServiceTitle, ss.Pic, ap.APITitle, ssp.ServiceName, ssp.ServiceTime FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_customers c on c.CustomerId = so.CustomerId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id
LEFT JOIN tbl_gf_customers ct on so.CustomerId = ct.CustomerId  
LEFT JOIN tbl_gf_customers cst on cst.CustomerId = so.StoreId  
LEFT JOIN tbl_gf_payment_status pst on op.PaymentStatus = pst.PaymentStatusId  
LEFT JOIN tbl_gf_api ap on ap.APIId = oi.ItemAPIId  
LEFT JOIN tbl_gf_supplier_services ssp on ssp.ServiceId = oi.ItemAPIServiceId  
WHERE so.StoreId > 0 AND op.PaymentStatus = 2 {$searchConcat} GROUP BY oi.OrderId ORDER BY so.Id DESC";

$rsDataStoreOrders = $objDBCD14->query($qry . " LIMIT $eu, $limit");
$countStoreOrders = $objDBCD14->numRows($rsDataStoreOrders);

$rsDataStoreServices = $objDBCD14->query("SELECT A.* FROM tbl_gf_store_services A GROUP BY ServiceTitle Order By ServiceTitle ASC");
$countStoreServices = $objDBCD14->numRows($rsDataStoreServices);

$titleHead = 'Orders History';
if($orderStatusId == 1){
	$titleHead = 'Recieved Orders History';
}
else if($orderStatusId == 4){
	$titleHead = 'In-process Orders History';
}
else if($orderStatusId == 2){
	$titleHead = 'Completed Orders History';
}
include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-7">
					<h3 class="page-title"><? echo $titleHead; ?></h3>
				</div>
			</div>
			<div class="row" style="padding: 0px 10px !important;background-color: white !important;">
			
				<div class="col-md-12  portlet box blue">
					<div class="portlet-title">
						<div class="caption">
							<i class="fa fa-reorder"></i><? echo 'Search Orders'; ?>
						</div>
					</div>
					<div class="portlet-body form">
						<div class="form-body">
						<form action="" class="horizontal-form" method="get"  id="frmSrch" name="frmSrch">
							<div class="row">
								<div class="col-md-12">
									<? 
										echo '<input type="hidden" name="id" value="'.$custId.'">';
										echo '<input type="hidden" name="frmId" value="'.$_GET['frmId'].'">';
										echo '<input type="hidden" name="fTypeId" value="'.$_GET['fTypeId'].'">';
									?>
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Service Name</label><br />
											
											<select class="form-control select2me" name="txtServiceName"  >
												<option value="">Select service</option>
												
											<?
												if($countStoreServices > 0){
													while($row = $objDBCD14->fetchNextObject($rsDataStoreServices))
													{
														echo '<option value="'.$row->ServiceTitle.'" '.($serviceName == $row->ServiceTitle ? 'selected' : '').'>'.$row->ServiceTitle.'</option>';
													}
												}
													
											?>	
											</select>
										</div>
									</div>
									
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Order Id or Order Number</label><br />
											<input  autocomplete="off" class="form-control form-control-inline input-largest" type="text" name="txtOrderIdAndNumber"  value="<? echo $orderIdAndUniqueNo; ?>" />
										</div>
									</div>
									
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Status</label><br />
											
											<select class="form-control" name="status"  >
												<option value="">All</option>
												
												<? FillCombo($orderStatusId, 'SELECT OrderStatusId AS Id, OrderStatus AS Value FROM tbl_gf_order_status ORDER BY OrderStatus', $objDBCD14); ?>
												
											</select>
										</div>
									</div>

									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">From Date</label><br />
											<input autocomplete="off" class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt"  value="<? echo $dtFrom; ?>" />
										</div>
									</div>
									
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">To Date</label><br />
											<input  autocomplete="off" class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt"  value="<? echo $dtTo; ?>" />
										</div>
									</div>
									
								</div>
							</div>
						</div>
						<div class="form-actions right">
							<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green" name="submit"><? echo $BE_GNRL_BTN_1; ?></button>
							<input type="hidden" name="start" id="start" value="0" />
						</div>
						</form>
						</div>

						
						
					</div>
				</div>

				<div>
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; 
					 if($concatMsg != '')
                         echo '<div class="alert alert-danger">'.$concatMsg.'</div>'; 
					 ?>
                    <div class="tabbable tabbable-custom boxless">
					<?
						if($countStoreOrders != 0)
						{
							
							$rsProdsPgr = $objDBCD14->query("SELECT ss.Price, ss.DeliveryTime, oi.Id as OrderItemId, so.RequestedAt, ct.UserName as Email, CONCAT(op.`FirstName`, ' ', op.`LastName`) as CustName , so.OrderStatusId, so.Id as OrderId , sss.ServiceStatus , oi.* ,ss.ServiceTitle, ss.Pic FROM tbl_gf_store_order_items oi 
							LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
							LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
							LEFT JOIN tbl_gf_customers c on c.CustomerId = so.CustomerId 
							LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
							LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id
							LEFT JOIN tbl_gf_customers ct on so.CustomerId = ct.CustomerId  
							LEFT JOIN tbl_gf_customers cst on cst.CustomerId = so.StoreId  
							LEFT JOIN tbl_gf_payment_status pst on op.PaymentStatus = pst.PaymentStatusId  
							WHERE so.StoreId > 0 AND op.PaymentStatus = 2 {$searchConcat} ORDER BY so.Id DESC");
							$totalRows = $objDBCD14->numRows($rsProdsPgr);

							if($totalRows > $limit)
								doPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
						}
						?>
						
                         <div class="portlet-body">				
								<div class="table-responsive">
									<table class="table table-striped table-bordered table-advance table-hover">
									<thead>
										<tr>
											<th nowrap="nowrap" width="3%">Sr. #</th>
											<th nowrap="nowrap" width="3%">Order#</th>
											<th nowrap="nowrap" width="20%">Service</th>
											<th>Email</th>
											<th>Date</th>
											<th>Custom Fields</th>
											<th style=" width: 420px; ">Codes</th>
											<th style="text-align:center">Action</th>
										</tr>
									</thead>
									<tbody id="orders">
                                           
										    <?
											if($countStoreOrders != 0){
												$i = 1;
												$j = 0;
												while($row = $objDBCD14->fetchNextObject($rsDataStoreOrders))
												{
													$imgIcon = '';	

													if($row->PaymentStatusId == '1') //Unpaid
														$badgeColor = 'warning';
													else if($row->PaymentStatusId == '2') //Paid
														$badgeColor = 'success';
													else if($row->PaymentStatusId == '3') //Cancel
														$badgeColor = 'danger';
													else if($row->PaymentStatusId == '4') //Refunded
														$badgeColor = 'info';
													else if($row->PaymentStatusId == '5') //Review
														$badgeColor = 'info';
														
														
													if($row->OrderStatusId == '1') //Received
														$imgIcon = '<img style=""  data-toggle="tooltip"  title="Received" src="'.getDomainName().'/template1/img/icons/or_received.png"></img>';
													else if($row->OrderStatusId == '2') //Completed
														$imgIcon = '<img style=""  data-toggle="tooltip"  title="Completed" src="'.getDomainName().'/template1/img/icons/or_completed.png"></img>';
													else if($row->OrderStatusId == '3') //Cancel
														$imgIcon = '<img style=""  data-toggle="tooltip"  title="Cancel" src="'.getDomainName().'/template1/img/icons/or_rejected.png"></img>';
													else if($row->OrderStatusId == '4') //In Process
														$imgIcon = '<img style=""  data-toggle="tooltip"  title="In Process" src="'.getDomainName().'/template1/img/icons/or_inprocess.png"></img>';
													else if($row->OrderStatusId == '5') //Pending
														$imgIcon = '<img style=""  data-toggle="tooltip"  title="Pending" src="'.getDomainName().'/template1/img/icons/or_pending.png"></img>';
													
													
												$details = '';
												if($row->APITitle){
													$details .= '<b>Api: </b> '. $row->APITitle . '<br>';
													$details .= '<b>Order# :</b> '. $row->OrderIdFromServer . '<br>';
													//$details .= '<b>Time:</b> '. $row->ServiceTime;
												}
												?>
												
                                            <tr class="btn-reveal-trigger <? echo ($row->IsDisabled == 1 ? 'disableRow' : ''); ?>" id="rowId_<? echo $row->OrderItemId; ?>">
											
                                                <td class="py-2 firstTd">
                                                    <? echo $i; ?>
                                                </td>
												
                                                <td class="">
												   <span data-toggle="tooltip" title="Order Details" class="label showStoreOrderDetailsMerchantPanel" style=" background: #7e7e7e33; color: #000; " data-id="<? echo $row->OrderId; ?>">#<? echo $row->OrderId; ?></span>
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

													<span class="text text-<? echo $badgeColor;?>">

														<a style="text-decoration: underline;" href="store_details.php?id=<?php echo $row->StoreId; ?>&frmId=378&fTypeId=15">
															<b><? echo '<br> <br> Store: ' . ucfirst($row->StoreOwnerName); ?></b> 
														</a>

														<a style="text-decoration: underline;" href="einvoices.php?frmId=274&fTypeId=7&txtTransactionId=<? echo $row->TransactionId; ?>">
															<b><? echo '<br>Trx ID: ' . $row->TransactionId; ?></b> 
														</a>
														<b><? echo '<br>Status: ' . $row->PStatusText; ?></b> 
													</span>
													
													
													<span style="color:#938c8c; display: block; margin-top: 15px;">
														<? echo $details; ?>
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
												  <textarea class="form-control" placeholder="Enter Data" style="font-size:11px; height:150px; border: 1px solid #e1d5d5 !important;" name="txtCode<?php echo $i; ?>" disabled>
												  
														<? echo get_store_order_item_codes($row->OrderItemId,$objDBCD14); ?>
												  
												  </textarea>
												</td>
												
												
												<td  style="text-align:center;  width: 150px; ">
												
													<? echo $imgIcon; ?>
													
												</td>
                                            </tr>
                                            
											 <?
                                            $i++;
                                            $j++;
												} 
											}
											else{
												echo "<tr><td colspan='8'>$BE_GNRL_9</td></tr>";
											}
											?>
											
                                        </tbody>
									</table>
								</div> 
						</div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="invModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title title" id="exampleModalLabel">Order Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="html_inv">
		
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<? include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/eorder.js?v=<?=rand_string(10);?>"></script>
<script>
	$('document').ready(function()
	{
		$('textarea').each(function(){
				$(this).val($(this).val().trim());
			}
		);
	});

	$( ".date-picker" ).datepicker({ dateFormat: 'yy-mm-dd' });
</script>