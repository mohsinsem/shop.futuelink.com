<?php
	require('include/php/startsession.php');
	include 'header_includes.php';
	include 'shop-header.php';
	
	echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>';
	
	$rvs = '0';
	/* error_reporting(0);

	ini_set('display_errors', 0);

	 */

	$session_id				=  $_SESSION['session_id'];
	$version				=  $_SESSION['session_version']; 	
	$paymentId				=  $_SESSION['invId_rakbank'];
	$API_UserName  			=  $_SESSION['API_UserName'];
	$API_Password  			=  $_SESSION['API_Password'];
	$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
/*	if(!$session_id){
		//header("Location: buycredits.php");
		echo "<script>window.location = 'buycredits.php'</script>";
	}*/
	$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session/'.$session_id;
	$ch2 = curl_init();
    curl_setopt_array($ch2, [
        CURLOPT_URL => $url_curl,
        CURLOPT_POST => false,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'],
        CURLOPT_HTTPHEADER => array(
            "authorization: Basic " . $authorization,
          )
    ]);
    $e = curl_exec($ch2);
    if(curl_error($ch2)) {
        exit(curl_error($ch2));
    }
    $ed = json_decode($e, true);
	
	curl_close($ch2);
	if($ed['result'] == 'ERROR'){
		$error_msg = $ed['result'];
	}
	else{
	//$transactionId  = $ed['transaction']['id'];
	$order_id 		= $ed['order']['id'];
	$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/order/'.$order_id.'/transaction/'.$ed['transaction']['id'];

	$ch3 = curl_init();
    curl_setopt_array($ch3, [
        CURLOPT_URL => $url_curl,
        CURLOPT_POST => false,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'],
        CURLOPT_HTTPHEADER => array(
            "authorization: Basic " . $authorization,
          )
    ]);
    $e = curl_exec($ch3);

    if(curl_error($ch3)) {

        exit(curl_error($ch3));

    }

    $ed3 = json_decode($e, true);

	

	$transactionId  = $ed3['transaction']['receipt'];

	$ipAddress = $ed3['device']['ipAddress'];

/********************************************************* ADDING CREDITS *******************************************/
	$rs = $objDBCD14->queryUniqueObject("SELECT OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$paymentId' 
				AND PaymentStatus = 1 AND PayMethodTypeId = '18'");
	if (isset($rs->CustomerId) && $rs->CustomerId != '')
	{
		$customerId = $rs->CustomerId;
		$myCredits = $rs->Credits;
		$INV_AMOUNT = $rs->Amount;
		$INV_CURRENCY = $rs->Currency;
		$INV_DT = $rs->PaymentDtTm;
		$PAYMENT_METHOD = $rs->PaymentMethod;
		$AUTO_FILL = $rs->AutoPayment;
		$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
		$fees = $rs->Fee;
		$userName = $rs->CustName;
		
		$emailShp = $_SESSION['PAYER_EMAIL'];
		unset($_SESSION['E_invId']);
		unset($_SESSION['SHIPPING_ADDR']);
		unset($_SESSION['PAYER_EMAIL']);	
		unset($_SESSION['RECEIVER_EMAIL']);
		$arr = getEmailDetails($objDBCD14);
		
		
		$shpFname = $ed['customer']['firstName'] . ' ' .$ed['customer']['lastName'];
		
		$shpEmail = $emailShp;
		if(isset($rs->UnlockUserEmail)){
			$shpEmail = $rs->UnlockUserEmail;
		}
		$shpAddress = $ed['billing']['address']['street'];
		$shpCity = $ed['billing']['address']['city'];
		$shpState = $ed['billing']['address']['stateProvince'];
		$shpZip = $ed['billing']['address']['postcodeZip'];
		$shpCountry = $ed['billing']['address']['country'];
		$shpIp = getRealUserIp();
		
		$billFname = $shpFname;
		$billEmail = $shpEmail;
		$billAddress = $shpAddress;
		$billCity = $shpCity;
		$billState = $shpState;
		$billZip = $shpZip;
		$billCountry = $shpCountry;
		
		
		if($AUTO_FILL == '1')
		{
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname' WHERE OrderPaymentId = '$paymentId'");
			invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName);
			$message = "Credits Payment has been made successfully! Credits has been transferred to main website!";
			$comments = $shpFname . ' Credits added';
			
			updateUnlockingWebInvoice($paymentId, $customerId, $objDBCD14);
			updateCustomerBalance($paymentId, $customerId, 'add', $objDBCD14,'',$comments,$fees);
			$ac = 1;
		}
		else
		{
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname' WHERE OrderPaymentId = '$paymentId'");
			invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName);
			$message = "Payment has been completed successfully but has been marked as REVIEW!";
			$ac = 0;
		}
		
		$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL,UserName,FirstName,LastName FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		
		$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;
		checkKYCLimit($merchantName,$rwCustomer->UserName,$shpEmail,$objDBCD14,$paymentId,$INV_AMOUNT,$fees,$PAYMENT_METHOD);
		
		if(isset($_SESSION['transactionMsg']) && $_SESSION['transactionMsg'] == 1){
			echo '
				<style>
					h3 , h2{
						margin: 7px 5px !important;
					}
				</style>
				<div class="clearfix"></div>
				<div class="page-header">
					<div class="container">
						<div class="row">
							<div class="col-md-9">
								<div class="product-view">
									<h2>Order Details: </h2>
									<h3>Status = Payment has been successful</h3>
									<h3>Id = '.$ed['order']['id'].'</h3>
									<h3>Amount = '.$ed['order']['amount'].'</h3>
									<h3>Currency = '.$ed['order']['currency'].'</h3> 
									<h3>Description = '.$ed['order']['description'].'</h3> 
									<br/>';
									echo '
									<h2>Billing Address: </h2>
									<h3>City = '.$ed['billing']['address']['city'].'</h3>
									<h3>Country = '.$ed['billing']['address']['country'].'</h3> <br/>';
									echo '
									<h2>Customer Information: </h2>
									<h3>Name = '.$ed['customer']['firstName'] .'</h3> <br/>';
									echo '
									<h2>Source Of Funds: </h2>
									<h3>Brand = '.$ed['sourceOfFunds']['provided']['card']['brand'] .'</h3>
									<h3>Funding Method = '.$ed['sourceOfFunds']['provided']['card']['fundingMethod'] .'</h3> <br/>
									<h2>IP Address: </h2>
									<h3>IP Address = '.$ed3['device']['ipAddress'] .'</h3> <br/>
								</div>	
							</div>	
						</div>	
					</div>		
				</div>
				';
				
				unset($_SESSION['transactionMsg']);
				unset($_SESSION['RakPayerEmail']);
				exit;
		}
		else if($_SESSION['ShopInvoices'] != '')
		{
			$page = $_SESSION['ShopInvoices'];
			unset($_SESSION['ShopInvoices']);
			$url = $page. '?message='.$message;
		}
		else if($rwCustomer->ReturnURL != '')
		{
			$url = stripslashes($rwCustomer->ReturnURL).'?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
		}
		else
		{
			$url = stripslashes($rwCustomer->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
		}
		echo "<script>window.location = '".$url."'</script>";
		
	}

	echo '
	<style>
		h3 , h2{
			margin: 7px 5px !important;
		}
	</style>
	<div class="clearfix"></div>
	<div class="page-header">
		<div class="container">
			<div class="row">
				<div class="col-md-9">
					<div class="product-view">
						<h2>Order Details: </h2>
						<h3>Status = Payment has been successful</h3>
						<h3>Id = '.$ed['order']['id'].'</h3>
						<h3>Amount = '.$ed['order']['amount'].'</h3>
						<h3>Currency = '.$ed['order']['currency'].'</h3> 
						<h3>Description = '.$ed['order']['description'].'</h3> 
						<br/>';
						echo '
						<h2>Billing Address: </h2>
						<h3>City = '.$ed['billing']['address']['city'].'</h3>
						<h3>Country = '.$ed['billing']['address']['country'].'</h3> <br/>';
						echo '
						<h2>Customer Information: </h2>
						<h3>Name = '.$ed['customer']['firstName'] .'</h3> <br/>';
						echo '
						<h2>Source Of Funds: </h2>
						<h3>Brand = '.$ed['sourceOfFunds']['provided']['card']['brand'] .'</h3>
						<h3>Funding Method = '.$ed['sourceOfFunds']['provided']['card']['fundingMethod'] .'</h3> <br/>
						<h2>IP Address: </h2>
						<h3>IP Address = '.$ed3['device']['ipAddress'] .'</h3> <br/>
					</div>	
				</div>	
			</div>	
		</div>		
	</div>
	';
	unset($_SESSION['session_id']);
	unset($_SESSION['session_version']);
	unset($_SESSION['invId_rakbank']);
	unset($_SESSION['API_UserName']);
	unset($_SESSION['API_Password']);
	echo '<script>
		$( document ).ready(function() {
			//alert('.$url.');
			setTimeout(function(){ 
                window.location = "'.$url.'";
			}, 5000);
		});
	</script>';	
	}
	if($error_msg != ''){	
		echo 
		'<div class="clearfix"></div>
		<div class="page-header">
			<div class="container">
				<div class="row">
					<div class="col-md-9">
						<div class="product-view">
							<h2>'.$error_msg.'</h2>
						</div>	
					</div>	
				</div>	
			</div>		
		</div>';
	}
	include 'footer.php';
?>