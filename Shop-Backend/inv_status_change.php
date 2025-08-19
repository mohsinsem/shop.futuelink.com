<?
require('include/php/startsession.php');
include 'header_includes.php';

if($_SERVER['HTTP_HOST'] == 'localhost')
{
    error_reporting(0);
}
//include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$invId = isset($_REQUEST['invId']) ? $purifier->purify(check_input($_REQUEST['invId'], $objDBCD14->dbh)) : '0';
$checkStatus = isset($_REQUEST['type']) ? $purifier->purify(check_input($_REQUEST['type'], $objDBCD14->dbh)) : '';
		 
if($invId > 0){
	
	$rs = $objDBCD14->queryUniqueObject("SELECT CustomerId,OrderPaymentId,PaymentStatus,UnlockInvoiceId,TransactionId,OrderNoAtMerchant,Amount,PayFromLink FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId'");
	
	if($checkStatus == 'checkStatus'){
		if(isset($rs->OrderPaymentId)){
			
			$paymentStatus = $rs->PaymentStatus;	
			$customerId = $rs->CustomerId;	
			$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;	
			$type = 'error';
			$html = '';
			if($paymentStatus == 1){
				$html .= '<p>Please wait untill payment confirmed</p>';
				$type = 'info';
			}
			if($paymentStatus == 2){
				$html .= '<p>Payment Status: Paid</p>';
				$html .= '<p>Transaction Id: ' . $rs->TransactionId.'</p>';
				$html .= '<p>Invoice Amount: ' . $rs->Amount.'$</p>';
				$type = 'success';
			}
			if($paymentStatus == 5){
				$html .= '<p>Payment Status: In Review</p>';
				$html .= '<p>Transaction Id: ' . $rs->TransactionId.'</p>';
				$html .= '<p>Invoice Amount: ' . $rs->Amount.'$</p>';
				$type = 'success';
			}	
			$url = $BASE_URL.'invoice.php?id='.$invId;
			
			//This is for redirect Url
			
			// For other sitest
			if($rs->UnlockInvoiceId){
				
				$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL, UserName, FirstName, LastName, ReturnURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
				
				if($rwCustomer->ReturnURL != '')
				{
					$url = stripslashes($rwCustomer->ReturnURL).'?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
				}
				else
				{
					$url = stripslashes($rwCustomer->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
				}
			}
			else if(($rs->UnlockInvoiceId == '') && (isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] == $customerId)){
				$url = $BASE_URL.'invoice.php?id='.$invId;
			}
			else if($rs->OrderNoAtMerchant > 0){
				$url = $BASE_URL.'order_details.php?id='.$rs->OrderNoAtMerchant;
			}
			
			if($rs->PayFromLink == 1){
				$url = '';
			}
			$data['status'] = 1;
			$data['html'] = $html;
			$data['url'] = $url;
			$data['payFromLink'] = $rs->PayFromLink ;
			$data['paymentStatus'] = $paymentStatus;
			$data['type'] = $type;
			echo json_encode($data);
			exit;
		}
	}
	else{
		if(isset($rs->OrderPaymentId)){
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentStatus = '3' WHERE OrderPaymentId = '$invId'");
			$data['status'] = 1;
			echo json_encode($data);
			exit;
		}
	}
	
		
		
	
	
	//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId' , PaymentMethod = '$payMethId', PaymentStatus = '5' WHERE OrderPaymentId = '$invId'");	
}

?>