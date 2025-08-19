<?php

require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';
error_reporting(0);

if(!isset($_REQUEST['text'])){
	echo "<script>window.location = '".$BASE_URL."'</script>";
	exit;
}
else{
	$textDet =  $_REQUEST['text'];
	$textEnc = base64_decode($textDet);
	
	$explodedValues = explode('-',$textEnc);

	$codeUrl = $explodedValues[0];
	$userId = $explodedValues[1];
	
}

$errorMsg = $message = $code = '';
if(isset($_POST['txtCode']) && isset($userId))
{
	
	$code = isset($_POST["txtCode"]) ? $purifier->purify(check_input($_POST["txtCode"], $objDBCD14->dbh)) : '';
	
	if($code == ''){
		$errorMsg .= 'Please write OTP code that has been sent to your email.  <br>';
	}
	if(trim($errorMsg) == '')
	{	
		//$userId = base64_decode($_SESSION['customer_id_otp_verify']);
		
		$result = $objDBCD14->queryUniqueObject("SELECT Phone,CustomerId,UserName,FirstName, LastName,WebLink,ProofIdentType,ProofAddType,ProofIdentFile,ProofAddFile FROM tbl_gf_customers WHERE CustomerId = '$userId' AND OtpCode = '$code'");
		
		
		if (isset($result->CustomerId) && $result->CustomerId != '')
		{
			
			$email 		= $result->UserName;
			$firstName 	= $result->FirstName;
			$lastName 	= $result->LastName;
			$webLink 	= $result->WebLink;
			$fileIdent 	= $result->ProofIdentFile;
			$fileAdd 	= $result->ProofAddFile;
			$proofIdentType = $result->ProofIdentType;
			$proofAddType 	= $result->ProofAddType;
			$phone 		= $result->Phone;
			$ip 		= getRealUserIp();
			
			$arr = getEmailDetails($objDBCD14);
			
			$message = 'An email has been sent to your email address, please check for further details!';
			
			$objDBCD14->execute("UPDATE tbl_gf_customers SET OtpCode = '', IsOtpVerified = '1' WHERE CustomerId = '$userId'");
			
			unlink('pdfs/'.$fileIdent); // delete file
			unlink('pdfs/'.$fileAdd); // delete file
			
			//unset($_SESSION['customer_id_otp_verify']);
			shopRegistrationEmail($email, $firstName.' '.$lastName, $ip, $userId, $objDBCD14,$fileIdent,$fileAdd,$proofIdentType,$proofAddType,$phone,$webLink);
		}
		else
		{
			$objDBCD14->execute("DELETE FROM tbl_gf_customers WHERE CustomerId = '$userId'");
			
			$errorMsg = 'OTP code is wrong.<br>
			Please Proceed again with registration.';
			
		}
	}
}

include "template$THEME/otpverifyemail.php";
?>
<!--
<script language="javascript" src="include/js/functions.js"></script>
-->
<? include "footer.php"; ?>