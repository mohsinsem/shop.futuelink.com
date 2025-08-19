<?php
require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';

$invId_ENC = isset($_GET['invId']) ? $purifier->purify(check_input($_GET['invId'], $objDBCD14->dbh)) : '';
$invId = base64_decode($invId_ENC);

$row = $objDBCD14->queryUniqueObject("SELECT IsStore, APIUsername, APIPassword, B.APIUsernameDev, B.APIPasswordDev, B.IsLiveMode, A.PaymentMethod as 'PaymentMethodId', A.ShippingFName,A.PaymentStatus,A.CryptoAmount,A.OrderPaymentId, B.APIUsername, B.APIPassword, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND PaymentStatus = 1 AND A.PaymentMethod = '45' AND  IsRakCronProcess = 0 AND OrderPaymentId = $invId");


$arr = getEmailDetails($objDBCD14);

if(isset($row->OrderPaymentId) && $row->PaymentStatus == 1){
		
	$paymentId	=  $row->OrderPaymentId;
	$customerId = $row->CustomerId;
	$myCredits = $row->Credits;
	$INV_AMOUNT = $row->Amount;
	$INV_CURRENCY = $row->Currency;
	$INV_DT = $row->PaymentDtTm;
	$PAYMENT_METHOD = $row->PaymentMethodId;
	$PAYMENT_METHOD_Name = $row->PaymentMethod;
	$AUTO_FILL = $row->AutoPayment;
	$flat = $row->Flat;
	$vat = $row->Vat;
	$UNLOCKING_INV_ID = $row->UnlockInvoiceId;
	$fees = $row->Fee;
	$userName = $row->CustName;
	$mode = $row->IsLiveMode;
	$isStore = $row->IsStore;

	if($mode == 1){

		$clientIdV2 = $row->APIUsername;
		$secretKey = $row->APIPassword;
		$domainPayment = 'openplatform.gateapi.io';
	}
	else{
		$clientIdV2 = $row->APIUsernameDev;
		$secretKey = $row->APIPasswordDev;
		$domainPayment = 'openplatform.gateapi.io';
	}

	$rowCustomer = $objDBCD14->queryUniqueObject('SELECT ReturnURL,SecretAPIKeyURL FROM tbl_gf_customers WHERE CustomerId = ' . $customerId);

	$returnUrl = $rowCustomer->ReturnURL;
	$secretUrl = $rowCustomer->SecretAPIKeyURL;

}

if($isStore == 1){

	$rsOrders = $objDBCD14->query("SELECT A.*,OP.CustPhone,OP.OrderPaymentId,SOP.Amount,OP.Flat,OP.Vat,C.UserName as 'Email',OP.Email as 'CustomerEmail',CONCAT(C.FirstName, ' ', C.LastName) AS StoreName, C.Phone as 'StoreOwnerNo', OP.Fee,OP.FirstName,OP.LastName,OP.TransactionId,P.PaymentMethod FROM tbl_gf_store_orders A 
		JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
		JOIN tbl_gf_store_order_payments SOP ON A.InvoiceId = SOP.PaymentId 
		JOIN tbl_gf_customers C ON C.CustomerId = A.StoreId 
		JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
		WHERE A.InvoiceId = '$invId'");

	$count = $objDBCD14->numRows($rsOrders);
	$cart = $emailMsg = '';
	if($count > 0){
		while($rsOrder = $objDBCD14->fetchNextObject($rsOrders)){
			
			$storeName = $rsOrder->StoreName;
			$storeId = $rsOrder->StoreId;
			$invoiceId = $rsOrder->InvoiceId;
			$mobNo = $rsOrder->CustPhone;
			$ownerNo = $rsOrder->StoreOwnerNo;
			$gateway = $rsOrder->PaymentMethod;
			
			$total = $rsOrder->Amount;
			$subTotal = $rsOrder->Amount;
			$fee = $rsOrder->Fee;
			$flat = $rsOrder->Flat;
			$vat = $rsOrder->Vat;
			$orderNo = $rsOrder->Id;
			$cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
			$email = $rsOrder->Email;
			$emailCustomer = $rsOrder->CustomerEmail;
			$transactionId = $rsOrder->TransactionId;
			//$email = 'ahmedjavedsw15@gmail.com';
			
			$feesTotal = $fee+$vat+$flat;
			$currency = '$';
			
			$cartAmount = roundMe($rsOrder->Amount).' '.$currency;
			$orderAmount = roundMe($rsOrder->Amount).' '.$currency;
		}	
	}

	$codes = $codesHtml = $emailMsg = '';
			
	$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
	$imageDef = '/uplds1/'.$rowSettings->StoreDefaultImage;
			

	// Get All orders based on INVOICE ID
	$qryCart = "SELECT CONCAT(c.FirstName, ' ', c.LastName) AS StoreName, c.StoreConcatLink, ss.CustId as StoreId, oi.* ,ss.ServiceTitle, ss.Pic, o.UniqueOrderId FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId LEFT JOIN tbl_gf_customers as c on c.CustomerId = ss.CustId WHERE o.InvoiceId ='".$invId."'";
	

	$rowItems = $objDBCD14->query($qryCart);
	$count = $objDBCD14->numRows($rowItems);
	
	$emailMsg .= '
	
	<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 10px 10px; text-align:left">
		<thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
			<tr>
				<th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Order Id</th>
				<th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Image</th>
				<th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
				<th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
				<th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Qty</th>
				<th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Amount</th>
			
			</tr>
		</thead>
		<tbody>';

		$customArray = array();
		while($row = $objDBCD14->fetchNextObject($rowItems)){
		   $customArray[] = $row;		
		}


		
		$j = 0;	
		foreach($customArray as $row){
		   
		   $image = $BASE_URL.'/'.$imageDef;
		   if(str_replace(' ','',$row->Pic)){
				$image = $BASE_URL.'uplds1/'.$row->Pic;	
		   }
		   
		   $emailMsg .= '<tr>
				 
				 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
					'.$row->UniqueOrderId.'                                                            
				 </td>
				 
				 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
					<img src="'.$image.'" width="60px"></img>                                                            
				 </td>
				 
				 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
					'.$row->ServiceTitle.'                                                            
				 </td>
				 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Price.'$</td>
				 
				 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty.'</td>
				 
				 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty*$row->Price.'$</td>
			  </tr>';
			  
			  $j++;
		   }
		   $emailMsg .= '</tbody>
		</table>';

}


if(isset($_POST['txtChain'])){

	$txtCurrency1 = isset($_POST['txtCurrency']) ? $purifier->purify(check_input($_POST['txtCurrency'], $objDBCD14->dbh)) : '';
	$txtChain = isset($_POST['txtChain']) ? $purifier->purify(check_input($_POST['txtChain'], $objDBCD14->dbh)) : '';

	$valuesGateIo = explode('||',$txtChain);
	
	// Over ride values
	$txtCurrency	= $valuesGateIo[0];
	$txtChain	= $valuesGateIo[1];


	$currentTimeSeconds = microtime(true);
	$timestamp = round($currentTimeSeconds * 1000); // use milliseconds as timestamp
	$nonce = "futuelink-payment-".$timestamp; // random string, whatever you want, no more than 32 characters
	//$secretKey = 'x6iz3S2Vy6IW3hYM8nm1J0Bsf-g7jJz1sb0dyvwXyRQ=';
	//$clientIdV2 = 'McnGvKvozOogWVRT';

	// create order as example
	// URL to which the POST request will be sent
	$url = 'https://'.$domainPayment.'/v1/pay/checkout/order';
	// Data to be sent in the request body

	$amount = number_format($INV_AMOUNT,2);
	$amount = str_replace(',','',$amount);

	$returnUrlgateIo = $urlMain = "https://$_SERVER[HTTP_HOST]/";
	$cancelnUrlgateIo = "https://$_SERVER[HTTP_HOST]/";

	// Other Webs
	if($UNLOCKING_INV_ID > 0){
		if($secretUrl != ''){
			$secretUrl = rtrim($secretUrl, '/');
			$cancelnUrlgateIo = $secretUrl.'/invoice.php?id='.$UNLOCKING_INV_ID;
		}
		if($returnUrl != ''){
			$secretUrl = rtrim($returnUrl, '/');
			$cancelnUrlgateIo = $returnUrl.'/invoice.php?id='.$UNLOCKING_INV_ID;
		}

		$returnUrlgateIo = $urlMain.'verifygateIoPaymentOtherWeb.php';

		$tradeNo = ' Invoice-' . $UNLOCKING_INV_ID . '--|--Futue-'.$invId;
	}
	else{
		// Store Orders

		$tradeNo = rand(10,1000) . ' Invoice #'.$invId;
	}
	
	//$txtCurrency = 'TRX';
	//$txtChain = 'USDT_TRX';

	

	$dataGateIO = array(
		'merchantTradeNo' => "$tradeNo",
		'env' => array(
			'terminalType' => 'APP'
		),
		'currency' => "$txtCurrency1",
		'orderAmount' => "$amount",
		'merchantUserId' => time() * 1000,
		'goods' => array(
			'goodsType' => '02',
			'goodsName' => "Product Number " . $invId,
			'goodsDetail' => 'Product Number ' . $invId
		),
		'chain' => "$txtCurrency",
		'fullCurrType' => "$txtChain",
		'returnUrl' => $returnUrlgateIo,
		'cancelUrl' => $cancelnUrlgateIo
	);

	// Convert the data to JSON format
	$jsonData = json_encode($dataGateIO);
	//echo "jsonData: $jsonData\n";

	$signature = generateSignature($timestamp, $nonce, $jsonData, $secretKey);

	//echo "Signature: " . $signature . "\n";
	// Set the HTTP headers for the request
	$headers = array(
		'Content-Type: application/json', // Set content type to JSON
		'Content-Length: ' . strlen($jsonData), // Set content length
		'X-GatePay-Certificate-ClientId: ' . $clientIdV2,
		'X-GatePay-Timestamp: '. $timestamp,
		'x-GatePay-Nonce: '. $nonce,
		'x-GatePay-Signature: '. $signature,
	);


	// Initialize cURL session
	$ch = curl_init($url);
	// Set cURL options
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST'); // Use POST method
	curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData); // Set the data in the request body
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); // Set the headers
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response instead of outputting it
	// Execute the cURL session and get the response
	$response = curl_exec($ch);

	$ed = json_decode($response, true);


	if(isset($ed['status']) && $ed['status'] == "SUCCESS"){

		$prepayId           = $ed['data']['prepayId'];
		$locationRedirect   = $ed['data']['location'];
		
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$prepayId' WHERE OrderPaymentId = '$invId'");

		$redirectFile = $locationRedirect;
		echo "<script>window.location = '".$redirectFile."'</script>";		
		exit;

	}

	// Check for cURL errors
	if (curl_errno($ch)) {
			echo 'Error: ' . curl_error($ch);
	}
	// Close cURL session
	curl_close($ch);
	

	echo "<script>window.location.href = '".$redirectUrl."'</script>";
	exit;
}

include "template$THEME/gate-io-currencies.php";
include 'footer.php';
?>