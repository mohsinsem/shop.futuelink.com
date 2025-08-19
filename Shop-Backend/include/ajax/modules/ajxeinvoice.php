<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if($purpose == 'save')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$transactionId = check_input($_POST['transactionId'], $objDBCD14->dbh);
	$pMethodId = check_input($_POST['pMethodId'], $objDBCD14->dbh);
	$pStatusId = check_input($_POST['pStatusId'], $objDBCD14->dbh);
	$comments = check_input($_POST['comments'], $objDBCD14->dbh);
	$chargeBackComments = check_input($_POST['chargeBackComments'], $objDBCD14->dbh);
	$notify = check_input($_POST['notify'], $objDBCD14->dbh);
	$transferUnlockCredits = check_input($_POST['transferUnlockCredits'], $objDBCD14->dbh);
	$addCredits = check_input($_POST['addCredits'], $objDBCD14->dbh);
	$chkSkip = check_input($_POST['chkSkip'], $objDBCD14->dbh);
	$chkVerified = check_input($_POST['chkVerified'], $objDBCD14->dbh);
	$chargeBackFee = check_input($_POST['chargeBackFee'], $objDBCD14->dbh);
	$chargeBackFeeAllow = check_input($_POST['chargeBackFeeAllow'], $objDBCD14->dbh);
	$msg = '';
	
	$rwPm = $objDBCD14->queryUniqueObject("SELECT IsStore,ShippingEmail, IsOnceDeducted, PaymentStatus, Email, OrderPrice, Amount, Currency, FirstName,LastName, PaymentDtTm, B.PaymentMethod, CustomerId FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$id'");
	
	// Old status
	$isStore = $rwPm->IsStore;
	$oldStatus = $rwPm->PaymentStatus;
	$isOnceDeducted = $rwPm->IsOnceDeducted;
	$customerId = $rwPm->CustomerId;
	$myCredits = $rwPm->OrderPrice;
	$INV_AMOUNT = $rwPm->Amount;
	$INV_CURRENCY = stripslashes($rwPm->Currency);
	$PAYMENT_METHOD = stripslashes($rwPm->PaymentMethod);
	$INV_DT = $rwPm->PaymentDtTm;
	$shpEmail = $rwPm->ShippingEmail;
	$name = $rwPm->FirstName .' '.$rwPm->LastName;
	
	$rowFraud = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_fraud_emails WHERE Email = '$shpEmail'");
	if(isset($rowFraud->Email)){
		if($chkVerified == 1){
			$objDBCD14->execute("UPDATE tbl_gf_fraud_emails SET IsVerified = '1' WHERE Email = '$shpEmail'");
		}
		else{
			$objDBCD14->execute("UPDATE tbl_gf_fraud_emails SET IsVerified = '0' WHERE Email = '$shpEmail'");
		}
	}
	else{
		if($chkVerified == 0){
			$rowFraud = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_fraud_emails WHERE Email = '$shpEmail'");
			if(!isset($rowFraud->Email)){
				$reason = 'Blocked Due to charge back to MERCHANT <strong>'.$name.'</strong> for the INVOICE # ' . $id;
				$objDBCD14->execute("INSERT INTO tbl_gf_fraud_emails (Email,Reason) VALUES ('$shpEmail' , '$reason')");
				$objDBCD14->lastInsertedId();
				//$msg =  "<b>$email</b> has been added in fraud emails list.";
			}
		}
	}
	
	
	// check if transactionId is exist in system
	if($transactionId){
		$rowTransaction = $objDBCD14->queryUniqueObject("SELECT A.TransactionId,A.OrderPaymentId FROM tbl_gf_order_payments A WHERE TransactionId = '$transactionId' AND OrderPaymentId != '$id'");
	}	
	
	if(isset($rowTransaction->TransactionId)){
		$msg = $rowTransaction->TransactionId . ' already exist';
	}
	else{
		if($notify == '1')
		{
			$notificationType = $_REQUEST['notificationType'];
			if($notificationType == '0')
			{
				$invType = 3;
			}
			else if($notificationType == '1')
			{
				$invType = 4;
			}
			invoiceEmail($rwPm->Email, $rwPm->FirstName, $id, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, $invType, '', $name,'',0,$transactionId);
			//invoiceEmail('ahmedjavedsw15@gmail.com', $rwPm->FirstName, $id, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, $invType, '', $name,'','',$transactionId);
		}
		
		$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId,UserName, CONCAT(`FirstName`, ' ', `LastName`) as CustName, Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		
		//check if status not matched then deduct amount. 3 is for cancel, 4 is for Refund, Do it only in refund or cancel
		if($pStatusId != $oldStatus && ($pStatusId == 3 || $pStatusId == 4)){
			
			
			$ARR_KEYS = getDataEncKeys($objDBCD14);
			$userBalance = 0;
			if (isset($rowCustomer->Balance) && $rowCustomer->Balance != '')
			{
			   // user balance
			 $userBalance = decryptFormData($rowCustomer->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
			}
		   
			$userBalance = roundMe($userBalance);
			
			// $oldStatus == 2 means its paid or in review == 5
			if($isOnceDeducted == 0 && ($oldStatus == 2)){
				
				$text = '';
				if($pStatusId == 3){
					$text = 'Cancel';
				}
				else if($pStatusId == 4){
					$text = 'Rejected';
				}
				
				if($isStore == 0){

					$cmnts = 'Invoice# ' . $id . ' '.$text.' and payment is deducted from your balance';
					updateCustomerBalance($id, $customerId, 'rebate', $objDBCD14,'',$cmnts,'',1);					
				}
				else{
					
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

				$query1 = "	UPDATE tbl_gf_order_payments SET IsOnceDeducted = '1' WHERE OrderPaymentId = '$id'";
				$objDBCD14->execute($query1);
				
			}
	
		}
		
		$dtTm = setDtTmWRTYourCountry($objDBCD14);
		$query = "	UPDATE tbl_gf_order_payments SET PaymentMethod = '$pMethodId', PaymentStatus = '$pStatusId', TransactionId = '$transactionId', IsSkip = '$chkSkip', Comments = '$comments', IsAdminManuallyChanged = 1 WHERE OrderPaymentId = '$id'";
		$objDBCD14->execute($query);
		$msg = $BE_GNRL_11;
		
		

		// For Chargebacks
		if($chargeBackFeeAllow == 1){
			
			// Apply Rebate
			
			$total = $myCredits + $chargeBackFee;
			$placeholders  = array("#Amount#", '#FEE#', '#Total#' );
			$replacedData = array($INV_AMOUNT . ' USD', $chargeBackFee . ' USD', $total . ' USD');
			$cmntsChargeBck = str_replace($placeholders, $replacedData, $chargeBackComments);
   
			updateCustomerBalance($id, $customerId, 'rebate', $objDBCD14,$chargeBackFee,$cmntsChargeBck,$chargeBackFee,8);	
			
			$arr = getEmailDetails($objDBCD14);
			sendGeneralEmail($rowCustomer->UserName, $arr[0], $arr[1], $rowCustomer->CustName, 'Charge Back Rebate# '.$id.' '.$arr[2], '', $cmntsChargeBck, $objDBCD14);
		}
		
		if($transferUnlockCredits == '1')
		{
			$msg = updateUnlockingWebInvoice($id, $rwPm->CustomerId, $objDBCD14);
		}
		if($addCredits == '1')
		{
			updateCustomerBalance($id, $rwPm->CustomerId, 'add', $objDBCD14);
		}

		// This is for order process, If invoice is rejected the order items will be canceled and customer will get an email.
		if($isStore == 1){

			$queryRecords = "SELECT c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* , ss.ServiceTitle ,ss.Pic FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId WHERE so.InvoiceId = $id";
			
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
					$BASE_URL = getDomainName();
					$name = $row->CustName;
					$email = $row->Email;
					//$email = 'ahmedjavedsw15@gmail.com';
					$orderNo = $row->OrderId;
					$service = $row->ServiceTitle;
					$image = '/uplds1/'.$row->Pic;
					$msgInfo .='================================================================================================================ <br/> '.$service . ' - ' . date('Y-m-d H:i:s') .' <br/>================================================================================================================ <br/>' . $fields . '<br/>';
					
					$orderDt = setDtTmWRTYourCountry($objDBCD14);
					RejectedStoreServicesOrders($email, $name, $service, $orderDt, $objDBCD14, $fields,$orderNo, $image,$BASE_URL,1);
					
					$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 3 WHERE OrderId = $orderNo");
					$objDBCD14->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = 3 WHERE Id = $orderNo");

				}
			}	
		}
	}			
	
}	
else if ($purpose == 'emailinvoice')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$email = check_input($_POST['email'], $objDBCD14->dbh);
	$arr = getEmailDetails($objDBCD14);
	
	$msg = '';
	$rwPm = $objDBCD14->queryUniqueObject("SELECT Email, OrderPrice, Amount, Currency, FirstName, B.PaymentMethod, CustomerId, PaymentDtTm FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$id'");
	
	$myCredits = $rwPm->OrderPrice;
	$INV_AMOUNT = $rwPm->Amount;
	$INV_CURRENCY = stripslashes($rwPm->Currency);
	$PAYMENT_METHOD = stripslashes($rwPm->PaymentMethod);
	$INV_DT = $rwPm->PaymentDtTm;
	
	invoiceEmail($email, $rwPm->FirstName, $id, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, $invType=9,'','',0,'','','',1);
	$msg = "Invoice has been emailed successfully!";
				
	//sendGeneralEmail($email, $arr[0], $arr[1], 'Customer', "Invoice # $id", '', $emailMsg, $objDBCD14, '', '', "../../../e-invoices/invoice-$id.pdf");
	//$msg = "Invoice has been emailed successfully!";
}
$objDBCD14->close();
echo $msg;
?>