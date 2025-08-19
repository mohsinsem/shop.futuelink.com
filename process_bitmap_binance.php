<?php 
   error_reporting(0);
   require('include/php/startsession.php');
   include 'header_includes.php';
   include 'shop-header.php';
   
   $session_id 	= $_SESSION['session_id'];
   $API_UserName   =  $_SESSION['API_UserName'];
   
   require_once 'include/php/htmlpurifier/library/HTMLPurifier.auto.php';
    
   $BASE_URL = getBaseUrl();
   $purifier = new	HTMLPurifier();
   
	$shpFName = isset($_POST['txtFName']) ? $purifier->purify(check_input($_POST['txtFName'], $objDBCD14->dbh)) : '';
	$shpLName = isset($_POST['txtLName']) ? $purifier->purify(check_input($_POST['txtLName'], $objDBCD14->dbh)) : '';
	$shpFNameLname = $shpFName . ' ' . $shpLName;
	$shpEmail = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';
	$shpPhone = isset($_POST['txtPhone']) ? $purifier->purify(check_input($_POST['txtPhone'], $objDBCD14->dbh)) : '';
	$shpaddressCC = isset($_POST['txtAddress']) ? $purifier->purify(check_input($_POST['txtAddress'], $objDBCD14->dbh)) : '';
	$shpstateCC = isset($_POST['txtState']) ? $purifier->purify(check_input($_POST['txtState'], $objDBCD14->dbh)) : '';
	$shpcityCC = isset($_POST['txtCity']) ? $purifier->purify(check_input($_POST['txtCity'], $objDBCD14->dbh)) : '';
	$shpzipCC = isset($_POST['txtZip']) ? $purifier->purify(check_input($_POST['txtZip'], $objDBCD14->dbh)) : '';
	$countryISO = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';
    
   $invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
   $INV_AMOUNT_DOLLAR = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
   $INV_AMOUNT = isset($_POST['amount_converted']) ? $purifier->purify(check_input($_POST['amount_converted'], $objDBCD14->dbh)) : '';
   
   $row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PayMethodTypeId = '32'");
   $allowCountryVat = $row->AllowCountryVat;
   $paymentMethodId    = stripslashes($row->PaymentMethodId);
   $paymentMethodName    = stripslashes($row->PaymentMethod);
   
   // Check if payment method is blocked in country
	$isPMethodBlocked = false;
	$checkIfPaymentMethodBlocked = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_countries WHERE ISO = '".$countryISO."'");
	if(isset($checkIfPaymentMethodBlocked->BlockedPMethodIds)){
		$explodePaymentMethodIds = explode(',',$checkIfPaymentMethodBlocked->BlockedPMethodIds);
		if (in_array($paymentMethodId, $explodePaymentMethodIds)) {
			$isPMethodBlocked = true;
		}
	}
	if($isPMethodBlocked == true){
		$msgCountry = $paymentMethodName . ' is blocked in ' .$checkIfPaymentMethodBlocked->Country . ', Please proceed again.';
		echo "<script>window.location.href = 'no_more_link.php?block_p_method=1&ct=".$msgCountry."'</script>";
		exit;
	}
	
   $_SESSION['PAYER_EMAIL'] = $bEmail;
   
   
   // Update Amount Total with VAT and Flat
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Vat = '$vat', Flat = '$flat', Amount = '$INV_AMOUNT_DOLLAR', ShippingFName = '$shpFNameLname', ShippingEmail = '$shpEmail' , PayerEmail = '$shpEmail', CustPhone = '$shpPhone', ShippingAddress = '$shpaddressCC', ShippingState = '$shpstateCC', ShippingCity = '$shpcityCC', ShippingZip = '$shpzipCC', ShippingCountry = '$countryISO' WHERE OrderPaymentId = '$invId'");

   $rs = $objDBCD14->queryUniqueObject("SELECT A.PaymentStatus, A.PaymentMethod, A.Fee, A.ProductName, OrderPaymentId, Email,FirstName,LastName , OrderPrice, CustomerId, Amount, Flat, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId ,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,Vat , CreatedAt, DAY(CreatedAt) AS DPED, MONTHNAME(CreatedAt) AS MPED, YEAR(CreatedAt) AS YPED FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId' AND PaymentStatus = 1");
   
   
   $paymentStatus = $rs->PaymentStatus;
   $invAmount = $rs->Amount;
   $credits = $rs->OrderPrice;
   $fee = $rs->Fee;
   $invVat = $rs->Vat;
   $productName = $rs->ProductName;
   $flat = $row->Flat;
   
   $vat = 0;
   $rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$countryISO."'");
   if($rowCountryWithVat){
   	$vatPercent = $rowCountryWithVat->Vat;
   	$vat = ($credits * $vatPercent) / 100;
   }
   
   
   //over ride vat and vat percent if payment method Allow Country Vat is 0
	if($allowCountryVat == 0){
		$vatPercent = $vat = 0;
	}

   // Again get all info from database and set the total amount;
   $rstrctdCurrId = 2;
   $rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
   if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
   {
   	$cCurr = $rwCurr->CurrencyAbb;
   	$cRate = $rwCurr->ConversionRate;
   }
   
   $newAmount = ($credits + $vat + $flat + $fee);
   $INV_CURRENCY = $cCurr;
   
   
   // If invoice VAT is zero then only update VAT, its because if we dnt put this logic the VAT will always update when form suvmit with ctrl+R
   //Update VAT and Amount of Invoice
   if($invVat == 0){
   	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$newAmount' , Vat = '$vat' WHERE OrderPaymentId = '$invId'");
   }
   else{
   	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$newAmount' WHERE OrderPaymentId = '$invId'");
   }
   $_SESSION['amount'] = roundMe_2Digits($INV_AMOUNT);
   
   $payTypeId = $rs->PaymentMethod;
  
   
   ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="shortcut icon" href="<?php echo '../template1/newTheme/images/favicon.png?v=1.4'; ?>" type="image/x-icon" />
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script language="javascript" src="<? echo $BASE_URL;?>include/js/promotimer.js?v=XnFYWz0pbL"></script>
<style>
   .p_email{
   display: none;
   }
   .pay-form {
   margin-top: 2%;
   position: relative;
   width: 100%;
   height: 90%;
   max-width: 590px;
   padding: 30px;
   border: 2px solid hsl(199deg 100% 43% / 15%);
   border-radius: 20px;
   background-color: #fff;
   box-shadow: 0 -20px 60px 0 hsl(0deg 0% 86% / 30%);
   }
   .pay-h1 {
   margin-top: 15px;
   margin-bottom: 15px;
   color: #000;
   font-size: 28px;
   line-height: 38px;
   font-weight: 400;
   text-align: center;
   text-transform: none;
   }
   .merchant-card {
   display: flex;
   padding: 35px 30px;
   flex-direction: column;
   justify-content: flex-start;;
   border: 1px hsla(0,0%,74.1%,.15);
   border-radius: 0;
   background-color: rgba(231,231,255,.3);
   }
   .touchless-button:hover {
   background-color: #4b8df8ad;
   color: #fff;
   }
   .touchless-button {
   min-height: 40px;
   margin-top: 20px;
   border-radius: 30px;
   background-color: #0098da;
   transition: all .4s ease;
   font-family: "Mamo Sans",sans-serif;
   color: #fff;
   font-size: 16px;
   font-weight: 500;
   text-align: center;
   border: none;
   }
   .alert h2{
   font-size: 25px;
   margin: 10px
   }
   .imgBinance{
   width: 190px;
   }
   .binanceDesc{
   font-size: 18px;
   }
   .binanceBtn{
   display: block;
   text-align: center;
   width: 100%;
   }
   .alignleft {
   float: left;
   font-size: 18px;
   }
   .alignright {
   float: right;
   }
   .amountBinance{
   color: #2cbb2a;
   font-weight: 700;
   font-size: 21px;
   }
   .imgBinanceLogo{
   clear: both;
   display: block;
   margin: 0 auto;
   }
   @media (max-width: 768px) {
   .pay-form , .merchant-card{
   padding: 9px;
   }
   }
   .product-view{
   min-height: 260px !important;
   }
   .loader {
   border: 16px solid #f3f3f3;
   border-radius: 50%;
   border-top: 16px solid #3498db;
   width: 39px;
   height: 40px;
   left: 52%;
   top: 33%;
   -webkit-animation: spin 2s linear infinite; /* Safari */
   animation: spin 2s linear infinite;
   }
   .loader_msg{
   height: 40px;
   left: 50%;
   top: 48%;
   position: absolute;
   color: #000 !important;
   font-size: 25px;
   }
   .imgBinance{
   width: 190px;
   }
   .binanceDesc{
   font-size: 18px;
   }
   .binanceBtn{
   display: block;
   text-align: center;
   width: 100%;
   }
   .alignleft {
   float: left;
   font-size: 18px;
   }
   .alignright {
   float: right;
   }
   .amountBinance{
   color: #2cbb2a;
   font-weight: 700;
   font-size: 21px;
   }
   .imgBinanceLogo{
   clear: both;
   display: block;
   margin: 0 auto;
   }
   /* Safari */
   @-webkit-keyframes spin {
   0% { -webkit-transform: rotate(0deg); }
   100% { -webkit-transform: rotate(360deg); }
   }
   @keyframes spin {
   0% { transform: rotate(0deg); }
   100% { transform: rotate(360deg); }
   }
   #time_left{
	font-size: 2em;
    font-weight: 600;
	text-shadow: 0 0 20px #48c8ff;
	margin-bottom: 20px;
   }
   #time_left div {
		display: inline-block;
		margin: 3px;
	}
	.swal2-popup{
		width: 400px !important;
		font-size: 16px !important; 
	}
	.invHeading{
		margin: 0px;
	}
	.swal2-content p {
		margin: 2px;
	}
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<body>
   <? if($payTypeId == '39') //FomoPay - Binance Pay Ignore
      {
      	include('phpqrcode/qrlib.php');
      
      	//Fomo order variables	
      	$currencyCode = "BUSD";
      	$notifyUrl = $BASE_URL.'notify_web_hook.php';
      	$returnUrl = $BASE_URL.'dashboard.php';
      	$backUrl = $BASE_URL.'order_cancelled.php';
      	$sourceOfFund = "BINANCEPAY";
      	$order_number = $invId;
      	$subject = 'Collect Payment Invoice# ' . $invId;
      	$description = ($productName ? $productName : 'Collect Payment Invoice# ' . $invId);
      	$mid = $row->APIUsername;
      	$psk = $row->APIPassword;
      	$auth_header = base64_encode($mid.":".$psk);
      	$fomo_request_json_string = '{"mode":"DIRECT","orderNo":"'.$order_number.'","subMid":"00000000","subject":"'.$subject.'","description":"'.$description.'","amount":"'.$newAmount.'","currencyCode":"'.$currencyCode.'","notifyUrl":"'.$notifyUrl.'","returnUrl":"'.$returnUrl.'","backUrl":"'.$backUrl.'","sourceOfFund":"'.$sourceOfFund.'","transactionOptions": {"timeout":7200,"txnType":"WEB"}}';
      
      	$curl = curl_init();
      	curl_setopt_array($curl, array(
      	  CURLOPT_URL => "https://ipg.fomopay.net/api/orders",	//Hammad: Payment URL
      	  CURLOPT_RETURNTRANSFER => true,
      	  CURLOPT_ENCODING => "",
      	  CURLOPT_MAXREDIRS => 10,
      	  CURLOPT_TIMEOUT => 30,
      	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      	  CURLOPT_CUSTOMREQUEST => "PUT",
      	  CURLOPT_POSTFIELDS => $fomo_request_json_string,
      	  CURLOPT_HTTPHEADER => array(
      		"authorization: Basic ".$auth_header."",
      		"cache-control: no-cache",
      		"content-type: application/json"
      	  ),
      	));
      	$fomo_response = curl_exec($curl);
      	//print_r($fomo_response);
      	$err = curl_error($curl);
      	curl_close($curl);
      
      	if ($err) {
      		echo "Error #:" . $err;
      	} else {	
      		
      		//parsing and displaying only primaryTransactionId
      		$parsed = json_decode($fomo_response, true);
      		
      			$tempDir = "qrcodes/";
      			$codeContents = $parsed['codeUrl'];
      			$fileName = '005_file_'.time().'.png';
      			$pngAbsoluteFilePath = $tempDir.$fileName;
      			QRcode::png($codeContents, $pngAbsoluteFilePath);
      			
				// Update Amount Total with VAT and Flat
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET QRCode = '$pngAbsoluteFilePath' WHERE OrderPaymentId = '$invId'");
				
      	}
      }
      ?>
   <?php
      if($parsed['primaryTransactionId']){ 
		if(isset($rs)){ 
		
			/* echo date("Y-m-d H:i:s", strtotime($rs->CreatedAt));
			echo "<br>";
			echo date("Y-m-d H:i:s");
			echo "<br>";
			 */
			$date1 = strtotime(date("Y-m-d H:i:s", strtotime($rs->CreatedAt))); 
			$date2 = strtotime(date("Y-m-d H:i:s"));

			$diff = abs($date2 - $date1);
			$minutes = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60); 
			$seconds = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $minutes*60));
			
			/* echo $minutes;
			echo "<br>";
			echo $seconds;
			exit; */
			
		}
	  ?>
   <div class="container containerCustom pay-form-wrap pay-form">
      <div class="col-sm-12">
		<h2 class="text-center invHeading">Invoice# <? echo $invId; ?></h2>
         <div id="textbox">
            <p class="alignleft">Payment Amount</p>
            <p class="alignright amountBinance">US$ <? echo $invAmount; ?></p> <br/>
         </div>
         <hr style="display: block; width: 100%;" />
         <div class="text-center">
			<h3 class="binanceDesc" style=" margin-bottom: 3px; color: #ef2222;">Unpaid Invoice will be expire in</h3>
			 <div id="time_left" class="amountBinance"> </div>
            <img class="imgBinanceLogo text-center" src="../images_pr/BinancePay.png" />
            <h3 class="binanceDesc">Open the Binance app and scan the QR Code</h3>
            <img class="imgBinance text-center" src="<? echo $pngAbsoluteFilePath; ?>" />
            <button type="button" class="touchless-button binanceBtn">After pay click here</button>
         </div>
      </div>
   </div>
   <?	} ?>
</body>


<link rel="stylesheet" href="https://mophy.dexignzone.com/laravel/demo/vendor/sweetalert2/dist/sweetalert2.min.css">	
<script src="https://mophy.dexignzone.com/laravel/demo/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
<script src="https://mophy.dexignzone.com/laravel/demo/js/plugins-init/sweetalert.init.js" type="text/javascript"></script>

<!--
	Alternate plugin of JS
	<script type="text/javascript" src="js/timer.js"></script>
-->
		
<? if(isset($rs)){ ?>
<script type="text/javascript">
	
	
	/* var minute = 60-<? echo $minutes; ?>;
	var sec = 60-<? echo $seconds; ?>;
	
	alert(minute);
	
	if(minute !< 0){
		set_timer($('#time_left'), [0 , 0, minute, 0], function(block) {
			block.html('<h1 style="color: Red">Time is over</h1>');
		});
	} */
	
	var minute = <? echo 59-$minutes; ?>;
	var sec = <? echo 60-$seconds; ?>;
	setInterval(function () {
	   sec--;
	   if (sec == 00) {
		  minute--;
		  sec = 60;
	   }
	   if(minute < 0){
		  document.getElementById("time_left").innerHTML = '<div>Expired</div>';
			$('#time_left').css('color','red');
			$('.binanceBtn').fadeOut();
			
			<? if($paymentStatus == 1){ ?>
				$.ajax({
					url : '<? echo $BASE_URL; ?>inv_status_change.php',
					type : 'POST',
					data : {
						'invId' : <? echo $invId; ?>
					},
					dataType:'json',
					success : function(data) {              
						//alert('Data: '+data);
					},
					error : function(request,error)
					{
						//alert("Request: "+JSON.stringify(request));
					}
				});
			<? } ?>
	  }
	  else{
		  document.getElementById("time_left").innerHTML =
			'<div>' + minute + '<span> min</span></div>' +
			'<div>' + sec + '<span> sec</span></div>';
	  }
		
	}, 1000);
		
	$('.binanceBtn').click(function(){
		$('.binanceBtn').attr("disabled", "disabled");
		$("#display_loading").html('<img src="https://i.giphy.com/uIJBFZoOaifHf52MER.webp" height="100px" width="100px">');
		
		$.ajax
		({ 
			url : '<? echo $BASE_URL; ?>inv_status_change.php',
			data: {"invId": <? echo $invId; ?> , "type": 'checkStatus'},
			type: 'post',
			dataType:'json',
			success: function(data)
			{
				$('.binanceBtn').removeAttr("disabled");
				$("#display_loading").html('');
				
				swal({
					title: 'Invoice Details',
					text: '',
					html: data.html,
					type: data.type
				});
				if(data.paymentStatus == 2 && data.url != ''){
					setTimeout(function(){ $(location).attr('href', data.url); }, 3000);
				}
				
			}
		});
	});
	
	<? if($paymentStatus == 1){ ?>
		setInterval(function()
		{ 
			$.ajax
			({ 
				url : '<? echo $BASE_URL; ?>inv_status_change.php',
				data: {"invId": <? echo $invId; ?> , "type": 'checkStatus'},
				type: 'post',
				dataType:'json',
				async: false,
				success: function(data)
				{
					
					if(data.paymentStatus == 2){
						swal({
							title: 'Invoice Paid',
							text: '',
							html: 'This Invoice is Paid and, link is no more available',
							type: 'success'
						});
						if(data.url != ''){
							setTimeout(function(){ $(location).attr('href', data.url); }, 3000);
						}
						else{
							setTimeout(function(){ $(location).attr('href', '<? echo $BASE_URL.'no_more_link.php?status=2'; ?>'); }, 3000);
						}
					}
					else if(data.paymentStatus == 5){
						swal({
							title: 'Invoice In Review',
							text: '',
							html: 'This Invoice is in Review and, link is no more available',
							type: 'success'
						});
						if(data.url != ''){
							setTimeout(function(){ $(location).attr('href', data.url); }, 3000);
						}
						else{
							setTimeout(function(){ $(location).attr('href', '<? echo $BASE_URL.'no_more_link.php?status=5'; ?>'); }, 3000);
						}
					}
				}
			});
		}, 5000);//time in milliseconds 
	<? } ?>
</script>
<?	} ?>	
<?php include 'footer.php'; ?>
