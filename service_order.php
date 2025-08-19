<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$table = isset($_REQUEST['table']) ? check_input($_REQUEST['table'], $objDBCD14->dbh) : 0;
$badgeColor = $serviceStatus = $deliveryTime = '';
if(isset($id))
{
	
	if($table == 'tbl_gf_store_orders'){
		
		$qry = "SELECT SO.ShpId,SO.ShpAmount,SO.ShpAddress, IsUpdateAt, SO.Comments as Notes, Id as OrderId, SO.CustomerId, SO.Amount as OrderAmount, 'tbl_gf_store_orders' as 'table', InvoiceId, OP.OrderPaymentId, PM.PaymentMethod , RequestedAt , '2' as 'type',PS.PaymentStatus, PS.PaymentStatusId, OS.OrderStatus, OS.OrderStatusId , DATE(SO.RequestedAt) AS PaymentDtTmFullDate FROM `tbl_gf_store_orders` as SO 
		LEFT JOIN `tbl_gf_order_payments` as OP on SO.InvoiceId = OP.OrderPaymentId
		LEFT JOIN `tbl_gf_payment_methods` as PM on PM.PaymentMethodId = OP.PaymentMethod
		LEFT JOIN `tbl_gf_payment_status` as PS on OP.PaymentStatus = PS.PaymentStatusId
		LEFT JOIN `tbl_gf_order_status` as OS on OS.OrderStatusId = SO.OrderStatusId WHERE SO.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND SO.Id = '".$id."'";
		
		$rsOrder = $objDBCD14->queryUniqueObject($qry);
	}
	else{
		
		$qry = "SELECT A.*, C.OrderStatus , DATE(A.RequestedAt) AS PaymentDtTmFullDate FROM tbl_gf_orders A 
		JOIN tbl_gf_order_status C ON (A.OrderStatusId = C.OrderStatusId) AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND A.OrderId = '".$id."'";
		$rsOrder = $objDBCD14->queryUniqueObject($qry);
		
	}
	
}

if(isset($rsOrder)){
	$codes = $codesHtml = '';
	
	if($table == 'tbl_gf_store_orders'){
		
		$qryCart = "SELECT oi.Id as OrderItemId, c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* , ss.ServiceTitle ,ss.Pic, ss.DeliveryTime, sss.ServiceStatus FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
		LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId 
		LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId 
		LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id 
		WHERE oi.OrderId = '".$id."'";
			
		$rowCart = $objDBCD14->queryUniqueObject($qryCart);
		if($rowCart->Status == '1') //pending
			$badgeColor =  'warning';
		else if($rowCart->Status == '2') //Success
			$badgeColor =  'success';
		else if($rowCart->Status == '3') //Cancel
			$badgeColor =  'danger';
			
		$productName = $rowCart->ServiceTitle;
		$deliveryTime = $rowCart->DeliveryTime;
		$serviceStatus = $rowCart->ServiceStatus;
		
		if($rowCart->Id != ''){
			$qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$rowCart->Id."' ORDER BY `Id` ASC";
					
			$rowFields = $objDBCD14->query($qryFields);
			$countFields = $objDBCD14->numRows($rowFields);
			$fieldsHtml = '-';
			if($countFields > 0){
				$fieldsHtml = '';
				while($rowField = $objDBCD14->fetchNextObject($rowFields)){
					$fieldsHtml.= '<p style="line-height: 18px; padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
				}
			}
			
			$codesHtml = get_store_order_item_codes_with_br($rowCart->OrderItemId,$objDBCD14);
			
			//$codesHtml.= '<p style="line-height: 18px; padding: 5px; margin: 2px; background: #e6f2f7; color: #000; ">Quantity: '.$rowCart->Qty.' </p>';
		}
	}
	else{
		
		$isRetailOrder = $rsOrder->IsRetailOrder;
		
		if($isRetailOrder == 0){
			
		}	
		else{
			$qryCart = "SELECT c.CartId , p.ProductName FROM tbl_gf_cart c LEFT JOIN tbl_gf_products p on c.ProductId = p.ProductId WHERE OrderId = '".$rsOrder->OrderId."'";
			$rowCart = $objDBCD14->queryUniqueObject($qryCart);
			$productName = $rowCart->ProductName;
						
			if($rowCart->CartId != ''){
				$codes = get_quotes($rowCart->CartId,$objDBCD14 ,'merchant');
				if(str_replace(' ','',strip_tags($codes))){
					$codesHtml =  $codes;
				}
			}
		}	
	}
	
?>
<style>
	.table-striped tbody tr:nth-of-type(odd) {
		background-color: rgb(131 129 129 / 7%);
	}
</style>
<div class="card-body">
   <div class="table-responsive">
		<table class="table table-bordered table-striped verticle-middle table-responsive-sm">
			<tr>
				<td>Service:</td>
				<td><?php echo $productName; ?></td>
			</tr>
			<tr>
				<td>Amount:</td>
				<td><?php echo $rsOrder->OrderAmount; ?>$</td>
			</tr>

			<? if($rsOrder->ShpId > 0){ 
				$orderShipping = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_shipping_method WHERE DisableMethod = 0 AND MethodId = '".$rsOrder->ShpId."'");

				?>
				<tr>
					<td>Shipping Amount:</td>
					<td><?php echo $rsOrder->ShpAmount; ?>$</td>
				</tr>
				<tr>
					<td>Shipping Method:</td>
					<td><?php echo $orderShipping->Method; ?></td>
				</tr>

				<tr>
					<td>Shipping Address:</td>
					<td><?php echo $rsOrder->ShpAddress; ?></td>
				</tr>
			<? } ?>
			
			
			<? if($deliveryTime){ ?>
				<tr>
					<td>Delivery Time:</td>
					<td><?php echo $deliveryTime; ?></td>
				</tr>
			<? } ?>
			
			
			<tr>
				<td>Order Date:</td>
				<td><?php echo $rsOrder->RequestedAt; ?></td>
			</tr>
			
			<? if($rsOrder->IsUpdateAt){ ?>
				<tr>
					<td>Replied At:</td>
					<td><?php echo $rsOrder->IsUpdateAt; ?></td>
				</tr>
			<? } ?>
			
			<? if($rsOrder->Notes){ ?>
				<tr>
					<td>Notes:</td>
					<td><?php echo $rsOrder->Notes; ?></td>
				</tr>
			<? } ?>
			
			<tr>
				<td>Answered:</td>
				<td>
				<div class="">
					<?php echo $codesHtml; ?>
				</div>
				</td>
			</tr>
			
			<? if($badgeColor){ ?>
				<!--
				<tr>
					<td>Status:</td>
					<td>
						<span class="label label-<? //echo $badgeColor;?>">
							<? //echo $serviceStatus; ?>
						</span>
					</td>
				</tr>
				-->
			<? } ?>
			
			
		</table>
	</div>
</div>
<?php 
}
$objDBCD14->close(); ?>