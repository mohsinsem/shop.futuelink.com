<?php
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$userId = $pMethodId = $pStatusId = $unlockInvId = 0;
$credits = $transactionId = $comments = $message = '';
if($id > 0)
{
	
	$row = $objDBCD14->queryUniqueObject("SELECT IsStore, B.FirstName, B.LastName, A.CustomerId, PaymentMethod, PaymentStatus, TransactionId, A.Comments, A.IsSkip, PaymentDtTm, Currency, OrderPrice, Amount, ShippingAmount, 
						Fee, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, MerchantAccount,ShippingFName ,ShippingEmail,ShippingAddress,ShippingState,ShippingCity,ShippingZip,ShippingCountry,ShippingIp,BillingFName
								,BillingEmail,BillingAddress,BillingState,BillingCity,BillingZip,BillingCountry FROM tbl_gf_order_payments A, tbl_gf_customers B WHERE 
						A.CustomerId = B.CustomerId AND OrderPaymentId = '$id'");
	
	if (isset($row->CustomerId) && $row->CustomerId != '')
	{
		$customerId = $row->CustomerId;
		$pMethodId = $row->PaymentMethod;
		$pStatusId = $row->PaymentStatus;
		
		$transactionId = $row->TransactionId;
		$comments = stripslashes($row->Comments);
		$skip = $row->IsSkip;
		$currency = $row->Currency;
		$paidDtTm = $row->PaymentDtTm;
		$oPrice = $row->OrderPrice;
		$amount = $row->Amount;
		$fee = $row->Fee;
		$shipping = $row->ShippingAmount;
		$unlockInvId = $row->UnlockInvoiceId;
		$unlockUName = $row->UnlockUserName;
		$unlockUEmail = $row->UnlockUserEmail;
		$merchant = $row->MerchantAccount;
		
		$shpFname = $row->ShippingFName;
		$shpEmail = $row->ShippingEmail;
		$shpAddress = $row->ShippingAddress;
		$shpState = $row->ShippingState;
		$shpCity = $row->ShippingCity;
		$shpZip = $row->ShippingZip;
		$shpCountry = $row->ShippingCountry;
		$full_name = $row->FirstName . ' ' .$row->LastName;
	}
	else{
		
		//If record now found then it will search in invoice which admin created and its customer ID is 99000
		$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_order_payments WHERE OrderPaymentId = '$id'");
		
		
		if (isset($row->CustomerId) && $row->CustomerId != '')
		{
			$customerId = $row->CustomerId;
			$pMethodId = $row->PaymentMethod;
			$pStatusId = $row->PaymentStatus;
			
			$transactionId = $row->TransactionId;
			$comments = stripslashes($row->Comments);
			$currency = $row->Currency;
			$paidDtTm = $row->PaymentDtTm;
			$oPrice = $row->OrderPrice;
			$amount = $row->Amount;
			$fee = $row->Fee;
			$shipping = $row->ShippingAmount;
			$unlockInvId = $row->UnlockInvoiceId;
			$unlockUName = $row->UnlockUserName;
			$unlockUEmail = $row->UnlockUserEmail;
			$merchant = $row->MerchantAccount;
			$shpFname = $row->ShippingFName;
			$shpEmail = $row->ShippingEmail;
			$shpAddress = $row->ShippingAddress;
			$shpState = $row->ShippingState;
			$shpCity = $row->ShippingCity;
			$shpZip = $row->ShippingZip;
			$shpCountry = $row->ShippingCountry;
			$full_name = $row->FirstName . ' ' .$row->LastName;
		}
		
	}
	
	$isStore = $row->IsStore;
	$verified = 1;
	$rsCheckFraud = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_fraud_emails WHERE Email = '$shpEmail'");
	if(isset($rsCheckFraud->Email)){
		if($rsCheckFraud->IsVerified != 1){
			$verified = 0;
		}
	}
	
}


$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;
if(isset($_POST['chkPayments']) && $cldFrm > 0)
{
	$selectedIds = isset($_POST['chkPayments']) ? $_POST['chkPayments'] : 0;
	$selectedRecords = '0';
	if(is_array($selectedIds))
	{
		$selectedRecords = implode(",", $selectedIds);
		if($cldFrm == 1 || $cldFrm == 2){
			
			$queryRecords = "SELECT c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* , ss.ServiceTitle ,ss.Pic FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId WHERE oi.OrderId IN ($selectedRecords)";
			
			//Reject
			$rsItems = $objDBCD14->query($queryRecords);	
			/* echo $queryRecords;
			echo "<pre>";
			print_r($rsItems);
			exit; */

			$msgInfo = '';
			while($row = $objDBCD14->fetchNextObject($rsItems)){
				if($row->Id != ''){
					
					$qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
					
					$rowFields = $objDBCD14->query($qryFields);
					$countFields = $objDBCD14->numRows($rowFields);
					$fields = '-';
					if($countFields > 0){
						$fields = '';
						$fieldsFile = '';
						while($rowField = $objDBCD14->fetchNextObject($rowFields)){
							$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
							
						}
					}
					
					$name = $row->CustName;
					$email = $row->Email;
					//$email = 'ahmedjavedsw15@gmail.com';
					$orderNo = $row->OrderId;
					$service = $row->ServiceTitle;
					$image = getDomainName().'/uplds1/'.$row->Pic;
					$msgInfo .='================================================================================================================ <br/> '.$service . ' - ' . date('Y-m-d H:i:s') .' <br/>================================================================================================================ <br/>' . $fields . '<br/>';
					
					$orderDt = setDtTmWRTYourCountry($objDBCD14);
					RejectedStoreServicesOrders($email, $name, $service, $orderDt, $objDBCD14, $fields,$orderNo, $image,$BASE_URL,$cldFrm);
					
					$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 3 WHERE OrderId = $orderNo");
					$objDBCD14->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = 3 WHERE Id = $orderNo");
				}
			}
			
					
			$messageRejected = 'Order(s) Services have been rejected successfully!';

			/* if($cldFrm == 1){

				// Since its charge back so only generate statement for customer.
				$cmnts = 'Invoice# ' . $id . ' '.$text.', order has been rejected';
				$dtTm = setDtTmWRTYourCountry($objDBCD14);
   
				$ARR_KEYS = getDataEncKeys($objDBCD14);
				$balance = 0;
			   
				$rsCredits = $objDBCD14->queryUniqueObject("SELECT Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
				if (isset($rsCredits->Balance) && $rsCredits->Balance != '')
				{
					$balance = decryptFormData($rsCredits->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
				}
				$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '0', Description = '$cmnts', HistoryDtTm = '$dtTm', CreditsLeft = '$balance', Fee = '0', Type = 6");
			}
			else if($cldFrm == 2){

			} */
			

			// Check if all items are rejected then cancel the invoice.
			$qryFieldsOrder = "SELECT * FROM `tbl_gf_store_orders` WHERE InvoiceId = " . $id;
			$rowFieldsOrder = $objDBCD14->query($qryFieldsOrder);
			$countFieldsOrder = $objDBCD14->numRows($rowFieldsOrder);

			// Check if all items are rejected then cancel the invoice.
			$qryFieldsOrderCancel = "SELECT * FROM `tbl_gf_store_orders` WHERE OrderStatusId = 3 AND InvoiceId = " . $id;
			$rowFieldsOrderCancel = $objDBCD14->query($qryFieldsOrderCancel);
			$countFieldsOrderCancel = $objDBCD14->numRows($rowFieldsOrderCancel);

			if($countFieldsOrderCancel == $countFieldsOrder){
				//Cancel Invoice
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentStatus = 3 WHERE OrderPaymentId = $id");
					
			}
			
		}
	}
	
	$message = $messageRejected;	
}


include 'bckdmenu.php'; ?>


<? 	if($message != ''){
		echo '<div class="alert alert-success">'.$message.'</div>';
	}
?>
 
 <style>
.timeline {
  display: block !important;
  margin-left: 0;
  padding-left: 0;
  margin: 10px 40px;
}

.timeline-card {
  display: flex;
  justify-content: center;
  align-items: center;
  color: #bdbdbd !important;
  position: relative;
  border-bottom: 1px solid #bdbdbd8f;
}

.timeline li:before {
  content: "";
  width: 0.2rem;
  height: 100%;
  background-color: rgb(169 169 169 / 46%);
  position: absolute;
  left: 8px;
  z-index: 1;
}

.timeline li:first-child:before {
  top: 50%;
  height: 50%;
}

.timeline li:last-child:before {
  bottom: 50%;
  height: 50%;
}
.timeline-title {
  margin-bottom: 0.5rem;
}
.circle-custom {
  font-size: 1rem !important;
}
.fa-circle:before{
	/* background: yellow; */
}
.subcard {
  padding: 0px 20px;
  background: #fdfdfd;
  color: black;
  width: -webkit-fill-available;
  min-height: 3.3rem;
}

 </style>		
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title"><? echo $BE_DB_ICON4; if($id > 0) echo " # $id"; ?>
					<?
						if($isStore == 1){
							echo '<p class="badge badge-info" style="padding: 5px 10px;border: none;border-radius: 0px !important;height: 34px;font-size: 21px !important;font-weight: 700;margin-top: 7px;">Store Checkout</p>';
						}
					?>
				</h3>

				</div>
				<div class="col-md-2" style="text-align:right;">
                    <a href="einvoices.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" class="btn btn default"><span class="fa fa-angle-double-left"></span> Back To List</a>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
                    <div class="tabbable tabbable-custom boxless">
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <a href="#tab_general" data-toggle="tab"><? echo $BE_LBL_380; ?></a>
                            </li>

							<? if($isStore == 1){  ?>
								<li class="">
									<a href="#tab_payments" data-toggle="tab">Merchant Payments</a>
								</li>
							<? } ?>

							<li class="">
                                <a href="#tab_logs" data-toggle="tab">Payment Logs</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tab_general">
                                <? include 'einvoice_tab_general.php'; ?>
                            </div>
							<? if($isStore == 1){  ?>
								<div class="tab-pane" id="tab_payments">
									<? include 'einvoice_tab_payments.php'; ?>
								</div>
							<? } ?>

							<div class="tab-pane" id="tab_logs">
								<? include 'einvoice_tab_payments_logs.php'; ?>
							</div>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/einvoice.js?v=<?=filemtime('include/js/modules/einvoice.js');?>"></script>

<script>
	$(function () {
	  $('[data-toggle="tooltip"]').tooltip()
	})
	
	$("#feesDiv").hide();
	$("#feesDivSection").hide();
	
	$('#pStatusId').change(function (event) {
		var id = $('#pStatusId').val();
		if(id == 3){
			$("#feesDiv").show();
		}
		
	});
	
	$("#feeCrdType1").click(function(){
		$("#feesDivSection").hide();
	});
	$("#feeCrdType2").click(function(){
		$("#feesDivSection").show();
	});
	
</script>