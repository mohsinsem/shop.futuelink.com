<?php
include 'header.php';
$custId = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$strWhere = $dtFrom = $dtTo = $type = $email = '';
$txtlqry = "&id=".$custId;

$strWhere .= " WHERE c.MerchantAccount = 1 AND ss.CustId = $custId";
$txtlqry .= "&type=1";
$serviceId   = isset($_REQUEST['serviceId']) ? check_input($_REQUEST['serviceId'], $objDBCD14->dbh) : '';
if($serviceId != '')
{
	$strWhere .= " AND oi.ServiceId = '$serviceId'";
}

if($_REQUEST['txtFromDt'] != '')
{
	$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
	$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
	
	if($dtFrom != '')
	{
		$strWhere .= " AND DATE(RequestedAt) >= '$dtFrom'";
		$txtlqry .= "&txtFromDt=$dtFrom";
	}
	if($dtTo!= '')
	{
		$strWhere .= " AND DATE(RequestedAt) <= '$dtTo'";
		$txtlqry .= "&txtToDt=$dtTo";
	}
}

$page_name = $_SERVER['PHP_SELF'];
if(!isset($start)){
	$start = 0;
}
if(isset($_REQUEST["start"])){
	$start = $_REQUEST["start"];
}
$eu = ($start - 0);
$limit = 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;

/* 

$qry = "SELECT SUM(AMOUNT) as 'TotalAmount' ,PaymentId, OrderId, A.FirstName, A.LastName, A.Email, A.OrderStatusId, D.PaymentStatus,E.PaymentStatus as PaymentStatusTxt, OrderStatus, DATE(RequestedAt) AS RequestedAt, A.Email, OrderAmount, D.Vat, D.Flat, A.Currency, Mobile, PaymentId, A.ShippingAmount, CartAmount, PaymentFee FROM tbl_gf_customers CU, tbl_gf_orders A, tbl_gf_order_status C, tbl_gf_order_payments D, tbl_gf_payment_status E WHERE A.PaymentId = D.OrderPaymentId AND A.OrderStatusId = C.OrderStatusId  AND D.PaymentStatus = E.PaymentStatusId $strWhere GROUP BY A.CustomerId  ORDER BY OrderId DESC";
 */

$qry = "SELECT COUNT(oi.ServiceId) as TotalOrders ,ss.ServiceTitle, SUM(so.Amount) as 'SalePrice', SUM(oi.Qty) as SaleQty FROM tbl_gf_store_services as ss
LEFT JOIN tbl_gf_store_order_items as oi on oi.ServiceId = ss.Id
LEFT JOIN tbl_gf_store_orders as so on oi.OrderId = so.Id AND so.OrderStatusId = 2
LEFT JOIN tbl_gf_customers c on ss.CustId = c.CustomerId
$strWhere GROUP BY ss.Id ORDER BY SalePrice DESC;";

$rsHistory = $objDBCD14->query($qry);


$qry = "SELECT ss.Price, ss.DeliveryTime, oi.Id as OrderItemId, so.RequestedAt, ct.UserName as Email, CONCAT(op.`FirstName`, ' ', op.`LastName`) as CustName , so.OrderStatusId, so.Id as OrderId , sss.ServiceStatus , oi.* ,ss.ServiceTitle, ss.Pic FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_customers c on c.CustomerId = so.CustomerId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id
LEFT JOIN tbl_gf_customers ct on so.CustomerId = ct.CustomerId  
WHERE so.StoreId = '".$custId."' {$searchConcat} ORDER BY so.Id DESC";

$rsDataStoreOrders = $objDBCD14->query($qry);
$countStoreOrders = $objDBCD14->numRows($rsDataStoreOrders);


$rsDataStoreServices = $objDBCD14->query("SELECT A.* FROM tbl_gf_store_services A WHERE A.CustId = '$custId' Order By ServiceTitle ASC");
$countStoreServices = $objDBCD14->numRows($rsDataStoreServices);

$rowUserCurrentPackageStore = $objDBCD14->queryUniqueObject("SELECT tbl_gf_users_packages_prices.* , tbl_gf_plans_packages_prices.Days, tbl_gf_plans_packages_prices.Title FROM tbl_gf_users_packages_prices LEFT JOIN tbl_gf_plans_packages_prices on tbl_gf_users_packages_prices.PackageId = tbl_gf_plans_packages_prices.Id WHERE tbl_gf_users_packages_prices.CustId = " . $custId . "  AND tbl_gf_users_packages_prices.IsStore = 1 ORDER BY tbl_gf_users_packages_prices.Id DESC");

$packagePriceStore = '';	
$packageNameStore = '';	
if($rowUserCurrentPackageStore){
	
	$dt1 = strtotime(date('Y-m-d')); //Enter your first date
	$dt2 = strtotime(date('Y-m-d',strtotime($rowUserCurrentPackageStore->CreatedAt))); //Enter your second date
	$daysLeftStore =  $rowUserCurrentPackageStore->Days - abs(($dt1 - $dt2) / (60 * 60 * 24));
	$textPckgStore = '';
	if($daysLeftStore > 0){
		
		$packagePriceStore = $rowUserCurrentPackageStore->Price;
		$packageNameStore = $rowUserCurrentPackageStore->Title;
		$textPckgStore =  '<p class="text-center" style="margin-left: 12px; color:Purple; font-size:14px; font-weight:bold; border: none; display: inline-block;">Current Store package is '.$rowUserCurrentPackageStore->Title.' and will expire after '.$daysLeftStore.' Days</p>';
	}
}

$rs = $objDBCD14->query("SELECT CategoryId, Category, DisableCategory FROM tbl_gf_category WHERE ArchivedCategory = '0' AND IsMerchantPanelOnly = '$custId' ORDER BY OrderBy");
$totalCats = $objDBCD14->numRows($rs);

$rsTotalStoreHistoryOrders = $objDBCD14->queryUniqueObject("SELECT SUM(so.Amount) as 'totalAmount' , COUNT(so.Id) as 'totalServiceOrders' FROM tbl_gf_store_services ss
LEFT JOIN tbl_gf_store_order_items oi on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId AND op.PaymentStatus = 2
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id 
WHERE so.StoreId = '".$custId."' AND op.PaymentStatus = 2 AND so.OrderStatusId = 2");

$totalSale = $rsTotalStoreHistoryOrders->totalAmount;
$totalOrders = $rsTotalStoreHistoryOrders->totalServiceOrders;

$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId, CONCAT(FirstName,' ',LastName) as Name , StoreConcatLink FROM tbl_gf_customers WHERE CustomerId = '$custId'");
 
$rsDataStoreServices = $objDBCD14->query("SELECT A.* FROM tbl_gf_store_services A WHERE CustId = '$custId' ORDER BY ServiceTitle ASC ");
$countStoreServices = $objDBCD14->numRows($rsDataStoreServices);

include 'bckdmenu.php';


?>

<style>
	.text-primary {
		display: block;
	}
	.customBoxes{
		display: inline-block;
	}
</style>
			<div class="row">
				<div class="col-md-5" style="margin-bottom: 10px;">
					<h4 class="page-title">Merchant Name: <? echo ucwords($rowCustomer->Name); ?></h4>
					<? if(isset($rowCustomer->StoreConcatLink) && $rowCustomer->StoreConcatLink != ''){ ?>	
						<h4 class="">Store Link <a href="<? echo getDomainName().'/web/'.$rowCustomer->StoreConcatLink; ?>"><? echo getDomainName().'/web/'.$rowCustomer->StoreConcatLink; ?></a></h4>
					<? }else { echo '<p class="text-danger">Store link is not set by merchant.</p>'; } ?>	
					
					<a class="btn btn-primary" href="store_details.php?id=<? echo $rowCustomer->CustomerId; ?>&frmId=<? echo $_GET['frmId']; ?>&fTypeId=<? echo $_GET['fTypeId']; ?>">All Orders</a>
					
					<a style="" class="btn btn-primary" href="store_merchant_reports.php?id=<? echo $rowCustomer->CustomerId; ?>&frmId=<? echo $_GET['frmId']; ?>&fTypeId=<? echo $_GET['fTypeId']; ?>" style="float: right;">Back</a>
					
				</div>
				
				<div class="col-md-7">
					<p align="" class="customBoxes float-right">
						<a class="btn btn-default" href="javascript:void(0)">Services: <? echo $countStoreServices; ?></a>
					</p>
					<p align="" class="customBoxes float-right">
						<a class="btn btn-default" href="javascript:void(0)">Categories: <? echo $totalCats; ?></a>
					</p>
					<p align="" class="customBoxes float-right">
						<a class="btn btn-default" href="javascript:void(0)">Total Orders: <? echo $totalOrders; ?></a>
					</p>
					<p align="" class="customBoxes float-right">
						<a class="btn btn-default" href="javascript:void(0)">Total Sale: <? echo number_format($totalSale,2); ?></a>
					</p>
					
					<? 
						echo $textPckgStore; 
					?>
				</div>
			</div>
			
			<?
			
			$USER_ID_BTNS = $userId;
			if($USER_ID_BTNS > 0)
				include 'userbtns.php';
            ?>
			<div class="row">
				<div class="col-md-12">
					<form action="#" class="horizontal-form" method="post" id="frmSrch" name="frmSrch">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_GNRL_BTN_1; ?>
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="collapse"></a>
                                    <a href="javascript:;" class="remove"></a>
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <div class="form-body">
                                    <div class="row">
										<div class="col-md-4">
											<div class="form-group">
												<label class="control-label">Service Name</label><br />
												<select class="form-control form-control-inline input-largest services" type="text" name="serviceId" >
													<option value=""> Select Service</option>
													<? 
													while($row = $objDBCD14->fetchNextObject($rsDataStoreServices))
													{
														echo '<option value="'.$row->Id.'" '.($serviceId == $row->Id ? 'selected="selected"' : '').'>'.$row->ServiceTitle.'</option>';
													} ?>
												</select>
											</div>
										</div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_7; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_8; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                    </div>
                                </div>
                                <div class="form-actions right">
								
									<!--
									<input type="button" <?php //if($IS_DEMO) echo 'disabled="disabled"';?> value="Export Report"  onClick="return exportMoneyOutStatement();" name="btnSubmit" class="btn default" />
									-->
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_GNRL_BTN_1; ?></button>
                                    <input type="hidden" name="userId" id="userId" value="<? echo $userId; ?>" />
		                            <input type="hidden" name="start" id="start" value="0" />
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Store sales
                            </div>
                        </div>
                        <div class="portlet-body">
							
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th nowrap="nowrap"><strong>#</strong></th>
									<th><strong>Service Name</strong></th>
									<th><strong>Total Orders</strong></th>
									<th><strong>Sale Quantity</strong></th>
									<th><strong>Sale Amount</strong></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?
									$k = 1;
                                    while($row = $objDBCD14->fetchNextObject($rsHistory))
                                    {
										$total = $total + $row->SalePrice;	
                                    ?>
                                        <tr>
                                            <td><span class="text-black"><? echo $k; ?></span></td>
										   <td><span class="text-black"><? echo $row->ServiceTitle;?></span></td>
										   <td><span class="text-black"><? echo $row->TotalOrders;?></span></td>
										   <td><span class="text-black"><? echo $row->SaleQty;?></span></td>
										   <td><span class="text-black"><? echo number_format($row->SalePrice,2);?> $</span></td>
										  
                                        </tr>
                                <?
									$k++;
                                    }
									echo '<tr>
										<td> </td>
										<td> </td>
										<td> </td>
										<td> </td>
										<td style=" background: #1eaae7; color: #fff; font-weight: 800; ">'.number_format($total,2).' $</td>
									   
									 </tr>';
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
<?php include 'footer.php'; ?>
<? include 'jscomponents.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
	$(document).ready(function() {
		$('.services').select2();
	});
</script>
