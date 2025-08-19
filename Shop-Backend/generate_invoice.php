<?php  
   require('../include/php/startsession.php');
   include '../header_includes.php';
   
   $BASE_URL_CUSTOM = getDomainName().'/';
   $vatPercentage ='';
   if (isset($_POST['custID'])) {
	   
	$customerId = isset($_REQUEST['custID']) ? $purifier->purify(check_input($_REQUEST['custID'], $objDBCD14->dbh)) : 2501;
	$transactionID = $currDtTm = '';
	$transactionID = '';
	$currDtTm = date('Y-m-d H:i:s');
	
	$rsStngs = $objDBCD14->queryUniqueObject('SELECT ContactUsEmail FROM tbl_gf_email_settings WHERE Id = 1');
	$emailCustomer = $rsStngs->ContactUsEmail;
	
	$fName = isset($_REQUEST['fName']) ? $purifier->purify(check_input($_REQUEST['fName'], $objDBCD14->dbh)) : 0;
    $lName = isset($_POST['lName']) ? $purifier->purify(check_input($_POST['lName'], $objDBCD14->dbh)) : '';
    $email = isset($_POST['email']) ? $purifier->purify(check_input($_POST['email'], $objDBCD14->dbh)) : '';
    $phone = isset($_POST['phone']) ? $purifier->purify(check_input($_POST['phone'], $objDBCD14->dbh)) : '';
    $address = isset($_POST['address']) ? $purifier->purify(check_input($_POST['address'], $objDBCD14->dbh)) : '';
    $city = isset($_POST['city']) ? $purifier->purify(check_input($_POST['city'], $objDBCD14->dbh)) : '';
    $state = isset($_POST['state']) ? $purifier->purify(check_input($_POST['state'], $objDBCD14->dbh)) : '';
    $zip = isset($_POST['zip']) ? $purifier->purify(check_input($_POST['zip'], $objDBCD14->dbh)) : '';
    $country = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';
    $discountprice = isset($_POST['discountprice']) ? $purifier->purify(check_input($_POST['discountprice'], $objDBCD14->dbh)) : 0;
    $discountreason = isset($_POST['discountreason']) ? $purifier->purify(check_input($_POST['discountreason'], $objDBCD14->dbh)) : 0;
    $price = $amount = isset($_POST['price']) ? $purifier->purify(check_input($_POST['price'], $objDBCD14->dbh)) : 0;
	$vat = 0;
	$code = isset($_POST["code"]) ? $purifier->purify(check_input($_POST["code"], $objDBCD14->dbh)) : '';
	$phone = $code.$phone;
	$items = isset($_POST['itmDesc']) ? $_POST['itmDesc'] : array();
	$qtys = isset($_POST['itmQuant']) ? $_POST['itmQuant'] : array();
	$prices = isset($_POST['itmPrice']) ? $_POST['itmPrice'] : array();
	
	$fullName = $fName . ' ' . $lName;
	$rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$country."'");
	
	if($rowCountryWithVat){
		$vat = $rowCountryWithVat->Vat;
		$vatPercentage = $price * ($vat/100);
		$amount = roundMe($price + $vatPercentage);
	}
	
	$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice,Amount,FirstName, LastName, Email, PaymentStatus,CustomerId,TransactionId,PayerEmail,Fee,ShippingFName,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,InvGenerate,PaymentDtTm,Vat,Discount,DiscountReason,IsAdminCreated,ShippingState,ShippingZip) VALUES ('$price', '$amount', '$fName', '$lName', '$emailCustomer','1','$customerId', '$transactionID','$email','0','$fullName','$email','$address','$city','$country','$phone',1,'$currDtTm','$vatPercentage','$discountprice','$discountreason','1','$state','$zip')");
				
	$invId = $objDBCD14->lastInsertedId();
	if($invId){
			
		$k = 0;
		foreach($qtys as $single){
			
			$item = $items[$k];
			$price = $prices[$k];
			$qty = $single;
			
			$objDBCD14->execute("INSERT INTO tbl_gf_order_payments_products (OrderPaymentId,Item,Qty,Price) VALUES ('$invId', '$item', '$qty', '$price')");
			$k++;
		}
		
		$url = $BASE_URL_CUSTOM.'shop/pay_invoice?f='.base64_encode($invId);
		
		$data['color'] = 'green';
		$data['title'] = 'Success';
		$data['phone'] = $phone;
		$data['name'] = $fName . ' ' . $lName;
		$data['url'] = $url;
		$data['status'] = 1;
		$data['invId'] = $invId;
		$data['message'] = 'Invoice #'.$invId.' has been generated <br/> <div id="myButton"></div> 
		<div class="copyImageDiv"> 
			<a href="javascript: void(0);" data-url="'.$url.'" class="copy"> 
				<img src="'.$BASE_URL_CUSTOM.'images_pr/copy.png" >
			</a> 
		
			<a href="javascript: void(0);" data-url="'.$url.'" class="emailInvoice"> 
				<img src="'.$BASE_URL_CUSTOM.'images_pr/mail1.png" >
			</a> 
			<p class="invMsg">It will show in invoices <a href="'.$BASE_URL_CUSTOM.'shop/invoices"> click here </a> to check invoices </p>
		</div>';
		
	}else{
		$data['color'] = 'red';
		$data['title'] = 'Failed';
		$data['url'] = '';
		$data['status'] = 0;
		$data['invId'] = '';
		$data['message'] = 'Failed, please review data and then try again';
	}
	
	echo json_encode($data);
	exit;
}
?>


