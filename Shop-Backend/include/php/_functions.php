<?php
require('phpmailer/class.phpmailer.php');
define('MY_ROOT_DIR', __DIR__);
function getBaseUrl() 
{
    // output: /myproject/index.php
    $currentPath = $_SERVER['PHP_SELF']; 

    // output: Array ( [dirname] => /myproject [basename] => index.php [extension] => php [filename] => index ) 
    $pathInfo = pathinfo($currentPath); 

    // output: localhost
    $hostName = $_SERVER['HTTP_HOST'];

    // output: http://
    //$protocol = strtolower(substr($_SERVER["SERVER_PROTOCOL"],0,5))=='https'?'https':'http';
	$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https" : "http";
	if($pathInfo['dirname'] == '/')
		return $protocol = $protocol.'://'.$hostName.$pathInfo['dirname'];
	else
		return $protocol = $protocol.'://'.$hostName.$pathInfo['dirname']."/";
}
function getDomainName() 
{
	$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https" : "http";
	return $protocol.'://'.$_SERVER['HTTP_HOST'];
}
function sanitizeXXS($str)
{
	return strip_tags($str);
}
function escapingXXSOutput($str)
{
	return htmlspecialchars($str);
}
function sanitizeAndEscapingXXS($str)
{
	return strip_tags($str);
}
function getLocationInfoByIp($ip)
{
	$countryCode = '';
	$ip_data = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=".$ip));   
	if($ip_data && $ip_data->geoplugin_countryName != null)
	{
		$countryCode = $ip_data->geoplugin_countryCode;
	}
	return $countryCode;
}
function validEmailAddress($email)
{
	if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/", $email))
		return false;
	return true;
}
function urlsafe_b64encode($string)
{
	$data = base64_encode($string);
	$data = str_replace(array('+','/','='),array('-','_','.'),$data);
	return $data;
}
function urlsafe_b64decode($string)
{
	$data = str_replace(array('-','_','.'),array('+','/','='),$string);
	$mod4 = strlen($data) % 4;
	if ($mod4) {
	$data .= substr('====', $mod4);
}
return base64_decode($data);
}

function rand_string($length)
{
	$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";	
	$str = '';
	$size = strlen( $chars );
	for( $i = 0; $i < $length; $i++ )
	{
		$str .= $chars[ rand( 0, $size - 1 ) ];
	}
	return $str;
}
function rand_integers($length)
{
	$chars = "0123456789";	
	$str = '';
	$size = strlen( $chars );
	for( $i = 0; $i < $length; $i++ )
	{
		$str .= $chars[ rand( 0, $size - 1 ) ];
	}
	return $str;
}
function generatePin($length)
{
	$chars = "0123456789";	
	$size = strlen($chars);
	for( $i = 0; $i < $length; $i++ )
	{
		$str .= $chars[ rand( 0, $size - 1 ) ];
	}
	return $str;
}
function generatePassword($length=6,$level=2)
{
	list($usec, $sec) = explode(' ', microtime());
	srand((float) $sec + ((float) $usec * 100000));
	
	$validchars[1] = "0123456789abcdfghjkmnpqrstvwxyz";
	$validchars[2] = "0123456789abcdfghjkmnpqrstvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
	$validchars[3] = "0123456789_!@#$%&*()-=+/abcdfghjkmnpqrstvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ_!@#$%&*()-=+/";
	
	$password  = "";
	$counter   = 0;
	
	while ($counter < $length)
	{
		$actChar = substr($validchars[$level], rand(0, strlen($validchars[$level])-1), 1);
	
		// All character must be different
		if (!strstr($password, $actChar))
		{
			$password .= $actChar;
			$counter++;
		}
	}
	return $password;
}
function FillCombo($id, $query, $objDBCD14)
{
	$rs = $objDBCD14->query($query);
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		if($row->Id==$id)
			echo "<option value='$row->Id' selected>$row->Value</option>";
		else
			echo "<option value='$row->Id' >$row->Value</option>";
	}
}
function FillSelectedList($lstQry, $idQry, $Column, $objDBCD14)
{
	$rs = $objDBCD14->query($lstQry);
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$currIdQry = $idQry . " AND " . $Column . " = '$row->Id'";
		$rw = $objDBCD14->queryUniqueObject($currIdQry);
		if (isset($rw->Id) && $rw->Id != '')
			echo "<option value='$row->Id' selected>$row->Value</option>";
		else
			echo "<option value='$row->Id' >$row->Value</option>";
	}
}
function fillListFromString($lstQry, $ids, $objDBCD14)
{
	$arrIds = array();
	if($ids != '' && $ids != '0')
	{
		$arrIds = explode(',', $ids);
	}
	$rs = $objDBCD14->query($lstQry);
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		if(in_array($row->Id, $arrIds))
			echo "<option value='$row->Id' selected>$row->Value</option>";
		else
			echo "<option value='$row->Id' >$row->Value</option>";
	}
}
function convertDate($datex)
{
	$vdate = 0;
	$datex = explode("-",$datex);
	if($datex[1] != '' && $datex[1] != '' && $datex[1] != '')
		$vdate = checkdate($datex[1],$datex[2],$datex[0]);
	if($vdate==1)
	{
		$vdate = mktime(00,00,00,$datex[1],$datex[2],$datex[0]);
		$vdate = @date("F d, Y",$vdate);
		return $vdate;
	}
	else
		return "-";
	return $datex;
}

function convrtDate($dt)
{
	list($year,$month,$day) = explode("-",$dt);
	return @date("M d, Y",mktime(0,0,0,$month,$day,$year));
}
function daysBetweenTwoDates($dtTm1, $dtTm2)
{
	$start = strtotime($dtTm1);
	$end = strtotime($dtTm2);	
	$days_between = ceil(abs($end - $start) / 86400);
	return $days_between;
}
function differenceInDates($dtTm1, $dtTm2)
{
	$time1 = strtotime($dtTm1);
	$time2 = strtotime($dtTm2);
	$diff = abs($time2 - $time1);
	$years = floor($diff / (365*60*60*24)); 
	$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
	$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24) / (60*60*24));
	$hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
	return $days;
}
function differenceInMins($dtTm1, $dtTm2)
{
	$time1 = strtotime($dtTm1);
	$time2 = strtotime($dtTm2);
	$diff = abs($time2 - $time1);
	//$years = floor($diff / (365*60*60*24)); 
	//$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
	//$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24) / (60*60*24));
	//$hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
	$minutes  = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60); 
	return $minutes;
}
function minutesDiffInDates($dtTm1, $dtTm2)
{
//	echo $dtTm1.'<br>';
//	echo $dtTm2.'<br>';
	$to_time = strtotime($dtTm1);
	$from_time = strtotime($dtTm2);
	return round(abs($to_time - $from_time) / 60, 2);
	
}
function daysDiff($date1,$date2)// date format of date1 and date2 is yyyy-mm-dd
{
	if($date1 != '' && $date2 != '')
	{
		 $datex=explode("-",$date1); 
		 $fdate = mktime(00,00,00,$datex[1],$datex[2],$datex[0]);
		 $datex=explode("-",$date2);
		 $fdate2 = mktime(00,00,00,$datex[1],$datex[2],$datex[0]);
		
		 $suDateDiff=($fdate2-$fdate)/86400;
		 return round($suDateDiff);
	}
	else
		return 0;
}
function redirect($goto)
{
	echo "<a href=\"$goto\"><font size=\"1\" face=\"arial\">Processing...</font></a>";
	echo "<META HTTP-EQUIV='Refresh' Content='0; URL=".$goto."'>";
	exit;
 }
function dateSelection(&$dtFrom,&$dtTo,&$dtFrom1,&$dtTo1)
{
	$dtFrom = $_REQUEST['txtDtFrom'];
	$dtTo = $_REQUEST['txtDtTo'];
	$dtFrom1 = $_REQUEST['txtDtFrom'];
	$dtTo1 = $_REQUEST['txtDtTo'];
	if($dtFrom != "")
	{
		list($month, $day, $year) = explode("-", $dtFrom, 3);
		$dtFrom = $year."-".$month."-".$day;
	}
	if($dtTo != "")
	{
		list($month, $day, $year) = explode("-", $dtTo, 3);
		$dtTo = $year."-".$month."-".$day;
	}
}
// InStr function 
// checks for an occurance of a string 
// within another string 
function InStr($String,$Find,$CaseSensitive = false) { 
$i=0; 
while (strlen($String)>=$i) { 
 unset($substring); 
 if ($CaseSensitive) { 
  $Find=strtolower($Find); 
  $String=strtolower($String); 
 } 
 $substring=substr($String,$i,strlen($Find)); 
 if ($substring==$Find) return true; 
 $i++; 
} 
return false; 
} 

// A similar function, returns the number of occurances 
function InStrCount($String,$Find,$CaseSensitive = false) { 
$i=0; 
$x=0; 
while (strlen($String)>=$i) { 
 unset($substring); 
 if ($CaseSensitive) { 
  $Find=strtolower($Find); 
  $String=strtolower($String); 
 } 
 $substring=substr($String,$i,strlen($Find)); 
 if ($substring==$Find) $x++; 
 $i++; 
} 
return $x; 
} 

// Another similar function, this will return the position of 
// the string. returns -1 if the string does not exist 
function InStrPos($String,$Find,$CaseSensitive = false) { 
$i=0; 
while (strlen($String)>=$i) { 
 unset($substring); 
 if ($CaseSensitive) { 
  $Find=strtolower($Find); 
  $String=strtolower($String); 
 } 
 $substring=substr($String,$i,strlen($Find)); 
 if ($substring==$Find) return $i; 
 $i++; 
} 
return -1; 
} 
function encryptThe_String($plain_text, $password = 'P@88W04D', $iv_len = 16)
{
   $plain_text .= "\x13";
   $n = strlen($plain_text);
   if ($n % 16) $plain_text .= str_repeat("\0", 16 - ($n % 16));
   $i = 0;
   $enc_text = get_rnd_iv($iv_len);
   $iv = substr($password ^ $enc_text, 0, 512);
   while ($i < $n) {
	   $block = substr($plain_text, $i, 16) ^ pack('H*', md5($iv));
	   $enc_text .= $block;
	   $iv = substr($block . $iv, 0, 512) ^ $password;
	   $i += 16;
   }
   return base64_encode($enc_text);
}
function theString_Decrypt($enc_text, $password = 'P@88W04D', $iv_len = 16)
{
   $enc_text = base64_decode($enc_text);
   $n = strlen($enc_text);
   $i = $iv_len;
   $plain_text = '';
   $iv = substr($password ^ substr($enc_text, 0, $iv_len), 0, 512);
   while ($i < $n) {
	   $block = substr($enc_text, $i, 16);
	   $plain_text .= $block ^ pack('H*', md5($iv));
	   $iv = substr($block . $iv, 0, 512) ^ $password;
	   $i += 16;
   }
   return preg_replace('/\\x13\\x00*$/', '', $plain_text);
}	
function get_rnd_iv($iv_len)
{
   $iv = '';
   while ($iv_len-- > 0) {
	   $iv .= chr(mt_rand() & 0xff);
   }
   return $iv;
}
function check_input($value, $connection='', $ckEditor = 0)
{
	$value = addslashes($value);
	mysqli_real_escape_string($connection, $value);
	if($ckEditor == '0')
		$val = replaceRN($value);
	return $value;
}
function getDepartmentEmail($deptId, $objDBCD14)
{
	$row = $objDBCD14->queryUniqueObject("SELECT DeptEmail FROM tbl_gf_tckt_dept WHERE DeptId = '$deptId'");
	return $row->DeptEmail;
}
function getEmailDetails($objDBCD14)
{
	$fromName = $fromEmail = $company = $url = '';
	$row = $objDBCD14->queryUniqueObject('SELECT FromName, FromEmail, ToEmail, Company, SiteURL, ContactUsEmail FROM tbl_gf_email_settings WHERE Id = 1');
	if (isset($row->FromName) && $row->FromName != '')
	{
		$fromName = stripslashes($row->FromName);
		$fromEmail = stripslashes($row->FromEmail);
		$toEmail = stripslashes($row->ToEmail);
		$company = stripslashes($row->Company);
		$url = $row->SiteURL;
		$contactEmail = stripslashes($row->ContactUsEmail);
	}

	return array($fromName, $fromEmail, $company, $url, $toEmail, $contactEmail);
}
function getSMTPDetails($objDBCD14)
{
	$smtp = '';
	$smtpAuth = '';
	$smtpHost = '';
	$smtpPort = '';
	$smtpUN = '';
	$smtpPwd = '';
	$row = $objDBCD14->queryUniqueObject('SELECT SMTP, SMTPAuth, SMTPHost, SMTPPort, SMTPUN, SMTPPwd,EmailSignature,Theme,SiteURL, ToEmail FROM tbl_gf_email_settings WHERE Id=1');
	$smtp = $row->SMTP;
	$smtpAuth = $row->SMTPAuth;
	$smtpHost = stripslashes($row->SMTPHost);
	$smtpPort = stripslashes($row->SMTPPort);
	$smtpUN = stripslashes($row->SMTPUN);
	$smtpPwd = stripslashes($row->SMTPPwd);
	$signature = stripslashes($row->EmailSignature);
	$THEME = $row->Theme;
	$fromEmail = stripslashes($row->ToEmail);
	$url = $row->SiteURL;
	
	$rwLogo = $objDBCD14->queryUniqueObject("SELECT LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId = '4'");
	$LOGO_PATH = "uplds$THEME/".$rwLogo->LogoPath;	
	return array($smtp, $smtpAuth, $smtpHost, $smtpPort, $smtpUN, $smtpPwd, $signature, $LOGO_PATH, $fromEmail, $url);
}
function sendMail($objDBCD14, $to, $fromName, $fromEmail, $subject, $message, $cc = '', $bcc = '', $multipleBCC = '', $attachment = '')
{
	$message = replaceRN($message);

	$mail = new PHPMailer();
	$mail->From = $fromEmail;
	$mail->FromName = $fromName;
	$mail->AddAddress($to, $fromName);
	if($cc != '')
		$mail->AddCC($cc, $fromName);
	if($bcc != '')
		$mail->AddBCC($bcc, $fromName);
	if($multipleBCC != '')	
	{
		$arrBCC = array();
		$arrBCC = explode(',', $multipleBCC);
		foreach ($arrBCC as $value)
		{
			$bccVal = trim($value);
			if($bccVal != '')
			{
				$mail->AddBCC($bccVal, $fromName);
			}
		} 
	}
	if($attachment != '')
	{
		$mail->AddAttachment($attachment);
	}
	$mail->IsHTML(true);
	$mail->Subject = $subject;

	$arrSMTP = getSMTPDetails($objDBCD14);
	if($arrSMTP[0] == '1')
	{		
		$mail->IsSMTP();
		$mail->SMTPSecure = 'tls';
		$mail->SMTPAuth   = $arrSMTP[1] == '1' ? true : false;                  // enable SMTP authentication
		$mail->Host       = $arrSMTP[2]; // sets the SMTP server
		$mail->Port       = $arrSMTP[3];                    // set the SMTP port for the GMAIL server
		$mail->Username   = $arrSMTP[4]; // SMTP account username
		$mail->Password   = $arrSMTP[5];   
	}
	$signature = $arrSMTP[6];
	$finalEmailMsg = finalEmailMessage($message, $signature, $arrSMTP[7], $arrSMTP[8], $arrSMTP[9]);
	$mail->Body = $finalEmailMsg;
	if($_SERVER['HTTP_HOST'] != 'localhost')
	{
		$mail->Send();
	}
/*	
	if($_SERVER['HTTP_HOST'] != 'localhost')
	{
		if(!$mail->Send())
		{
			//echo 'Error in sending email: '.$mail->ErrorInfo;
			sendMailViaPHP($to, $fromName, $fromEmail, $subject, $message, $cc = '', $bcc = '');
		}
	}*/
}
function finalEmailMessage($message, $signature, $logoPath, $fromEmail, $url)
{
	$placeholders  = array("#LOGO_LINK#", "#LOGO#", "#LOGIN_LINK#", "#SIGNATURE#", "#COMPANY_EMAIL_ADDRESS#", "#UNSUBSCRIBE_LINK#");
	$replacedData = array('http://'.$url, 'http://'.$url.'/'.$logoPath, 'http://'.$url.'/login.php', $signature, '<a href="mailto:'.$fromEmail.'" style="color: #0f68b4; font-weight: bold; text-decoration: none">'.$fromEmail.'</a>', 'http://'.$url.'/unsubscribe.php');
	return str_replace($placeholders, $replacedData, $message);
	
}
function sendMailViaPHP($to, $fromName, $fromEmail, $subject, $message, $cc = '', $bcc = '')
{
	// Always set content-type when sending HTML email
	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	
	// More headers
//		$headers .= 'From: <admin>' . "\r\n";
	if($cc != '')
		$headers .= 'Cc: '.$cc.'' . "\r\n";
	if($bcc != '')
		$headers .= 'BCc: '.$bcc.'' . "\r\n";
	mail($to, $subject, $message, $headers);
}
function setDtTmWRTYourCountry($objDBCD14)
{
	$strTimeDiff = '';
	$row = $objDBCD14->queryUniqueObject('SELECT TimeDifference FROM tbl_gf_email_settings WHERE Id = 1');
	if($row->TimeDifference != '' || $row->TimeDifference != '0|0|0')
	{
		$arr = explode('|', $row->TimeDifference);
		if(is_array($arr))
		{
			if($arr[0] == '+' || $arr[0] == '-')
			{
				if($arr[1] != '0')
				{
					$strTimeDiff = $arr[0].$arr[1].' hour';
				}
				if($arr[2] != '0')
				{
					if($strTimeDiff == '')
						$strTimeDiff = $arr[0].$arr[2].' minutes';
					else
						$strTimeDiff .= ' '.$arr[0].$arr[2].' minutes';
				}
				if($strTimeDiff != '')
				{
					$serverDtTm = date('Y-m-d H:i:s');
					return date('Y-m-d H:i:s', strtotime($strTimeDiff, strtotime($serverDtTm)));
				}
			}
		}

	}
	return date('Y-m-d H:i:s');
}
function getUserPacksIds($userId, $serviceType, $objDBCD14)
{
	$strIds = '0';
	$rsUserPacks = $objDBCD14->query("SELECT PackageId FROM tbl_gf_user_packages WHERE UserId = '$userId' AND ServiceType = '$serviceType'");
	while($row = $objDBCD14->fetchNextObject($rsUserPacks))
	{
		$strIds .= ', ' . $row->PackageId;
	}
	return $strIds;
}
function getSupplierPacks($supplierId, $serviceType, $objDBCD14)
{
	$strIds = '0';
	$rsSupplierPacks = $objDBCD14->query("SELECT PackageId FROM tbl_gf_supplier_packages WHERE SupplierId = '$supplierId' AND ServiceType = '$serviceType'");
	while($row = $objDBCD14->fetchNextObject($rsSupplierPacks))
	{
		$strIds .= ', ' . $row->PackageId;
	}
	return $strIds;
}
function getAlreadyAssignedSupplierPacks($supplierId, $serviceType, $objDBCD14)
{
	$strIds = '0';
	$rsSupplierPacks = $objDBCD14->query("SELECT PackageId FROM tbl_gf_supplier_packages WHERE SupplierId <> '$supplierId' AND ServiceType = '$serviceType'");
	while($row = $objDBCD14->fetchNextObject($rsSupplierPacks))
	{
		$strIds .= ', ' . $row->PackageId;
	}
	return $strIds;
}
function ifPackIdAssignedToSupplier($packageId, $serviceType, $objDBCD14)
{
	$packId =  0;
	$price =  0;
	$supplierId = 0;
	$row = $objDBCD14->queryUniqueObject("SELECT SupplierId, PackageId, PurchasePrice FROM tbl_gf_supplier_packages WHERE PackageId='$packageId' AND ServiceType='$serviceType'");
	if(isset($row->PackageId) && $row->PackageId != '')
		$packId =  $row->PackageId;
	if(isset($row->PurchasePrice) && $row->PurchasePrice != '')
		$price =  $row->PurchasePrice;
	if(isset($row->SupplierId) && $row->SupplierId != '')
		$supplierId = $row->SupplierId;
	return array($packId, $price, $supplierId);
}
function ifAutoAdminArchived($objDBCD14)
{
	$autoAdmnArchvd = 0;
	$row = $objDBCD14->queryUniqueObject('SELECT AutoAdminArchived FROM tbl_gf_email_settings WHERE Id = 1');
	if (isset($row->AutoAdminArchived) && $row->AutoAdminArchived != '')
		$autoAdmnArchvd = $row->AutoAdminArchived;
	return $autoAdmnArchvd == 0 ? false : true;
}
function getDefaultCurrency($objDBCD14)
{
	$defaultCurrencyId = 0;
	$defaultCurrency = '';
	$row = $objDBCD14->queryUniqueObject('SELECT CurrencyId, CurrencyAbb FROM tbl_gf_currency WHERE DefaultCurrency = 1');
	if (isset($row->CurrencyId) && $row->CurrencyId != '')
	{
		$defaultCurrencyId = $row->CurrencyId;
		$defaultCurrency = $row->CurrencyAbb;
	}
	return $defaultCurrencyId.','.$defaultCurrency;
}
function getCurrencyData($objDBCD14, $currencyId)
{
	$data = '';
	$row = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$currencyId'");
	if (isset($row->CurrencyAbb) && $row->CurrencyAbb != '')
	{
		$data = $row->CurrencyAbb.'|'.$row->ConversionRate;
	}
	return $data;
}
function getPlansPricesForService($serviceId, $sc, $objDBCD14)
{
	$PACK_PRICES = array();
	$rs = $objDBCD14->query("SELECT PlanId, CurrencyId, Price FROM tbl_gf_plans_packages_prices WHERE PackageId = '$serviceId' AND ServiceType = '$sc'");
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$PACK_PRICES[$row->PlanId][$row->CurrencyId] = roundMe($row->Price);
	}
	return $PACK_PRICES;
}
function getCurrencyPricesForPlans($objDBCD14, $planId = 0, $sc = 0)
{
	$strWhere = " AND ServiceType = '$sc'";
	$strCurrIds = '';
	if($planId > 0)
		$strWhere .= " AND PlanId = '$planId'";
	$PACK_PRICES = array();
	$rsCurrencyIds = $objDBCD14->query("SELECT CurrencyId FROM tbl_gf_currency WHERE DefaultCurrency <> 1 AND DisableCurrency = 0");
	while($row = $objDBCD14->fetchNextObject($rsCurrencyIds))
	{
		if($strCurrIds == '')
			$strCurrIds = $row->CurrencyId;
		else
			$strCurrIds .= ', '.$row->CurrencyId;
	}
	if($strCurrIds != '')
	{
		$rs = $objDBCD14->query("SELECT PackageId, CurrencyId, Price FROM tbl_gf_plans_packages_prices WHERE CurrencyId IN ($strCurrIds) $strWhere");
		while($row = $objDBCD14->fetchNextObject($rs))
		{
			$PACK_PRICES[$row->PackageId][$row->CurrencyId] = roundMe($row->Price);
		}
		if(count($PACK_PRICES) == 0)// No price found in above criteria
		{
			if($cs == '2')
				$tbl = 'tbl_gf_log_packages_currencies';
			else
				$tbl = 'tbl_gf_packages_currencies';
			$rs = $objDBCD14->query("SELECT PackageId, Price, CurrencyId FROM $tbl WHERE CurrencyId IN ($strCurrIds)");
			while($row = $objDBCD14->fetchNextObject($rs))
			{
				$PACK_PRICES[$row->PackageId][$row->CurrencyId] = roundMe($row->Price);
			}
		}
	}
	return $PACK_PRICES;
}
function getServiceIds($objDBCD14, $sType = 0)
{
	$strIds = '0';
	$rsIds = $objDBCD14->query("SELECT PackageId FROM tbl_gf_packages WHERE sl3lbf = '$sType' AND DisablePackage = 0");
	while($row = $objDBCD14->fetchNextObject($rsIds))
	{
		$strIds .= ', '.$row->PackageId;
	}
	return $strIds;
}
function getPackPricesInOtherCurrency($objDBCD14, $currencyId = 0, $serviceType = 0)
{
		$PACK_PRICES = array();
		switch($serviceType)
		{
			case '0': // IMEI services
				$tblName = 'tbl_gf_packages_currencies';
				break;
			case '1': // File services
				$tblName = 'tbl_gf_packages_currencies';
				break;
			case '2': // File services
				$tblName = 'tbl_gf_log_packages_currencies';
				break;
		}
		$rs = $objDBCD14->query("SELECT PackageId, Price FROM $tblName WHERE CurrencyId = '$currencyId'");
		while($row = $objDBCD14->fetchNextObject($rs))
		{
			$PACK_PRICES[$row->PackageId] = number_format($row->Price, 2, '.', '');
		}
		return $PACK_PRICES;
}
function getCurrencyPrices($objDBCD14, $currencyId = 0, $type = 0)
{
	$PACK_PRICES = array();
	if($type == '0' || $type == '1')
		$tbl = 'tbl_gf_packages_currencies';
	else
		$tbl = 'tbl_gf_log_packages_currencies';
	$rs = $objDBCD14->query("SELECT PackageId, Price FROM $tbl WHERE CurrencyId = '$currencyId'");
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$PACK_PRICES[$row->PackageId] = number_format($row->Price, 2, '.', '');
	}
	return $PACK_PRICES;
}
function deleteAPI($apiId, $objDBCD14)
{
	$row = $objDBCD14->queryUniqueObject("SELECT APIId FROM tbl_gf_api WHERE SystemAPI = 0 AND APIId = '$apiId'");
	if (isset($row->APIId) && $row->APIId != '')
	{
		$objDBCD14->execute("UPDATE tbl_gf_packages SET APIId = 0 WHERE APIId = '".$row->APIId."'");
		$objDBCD14->execute("DELETE FROM tbl_gf_supplier_services WHERE APIId = '".$row->APIId."'");
		$objDBCD14->execute("DELETE FROM tbl_gf_api WHERE APIId = '".$row->APIId."'");
	}
}
function deleteUser($userIds, $objDBCD14)
{
	$objDBCD14->execute("UPDATE tbl_gf_users SET UserArchived = '1' WHERE UserId IN ($userIds)");
}
function deletePack($packId, $objDBCD14)
{
	$objDBCD14->execute("UPDATE tbl_gf_packages SET ArchivedPack = '1' WHERE PackageId = '$packId'");
/*
	$objDBCD14->execute("DELETE FROM tbl_gf_codes WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_codes_slbf WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_credit_history WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_plans_offers_packages_prices WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE PackageId = $packId AND ServiceType IN (0, 1)");
	$objDBCD14->execute("DELETE FROM tbl_gf_users_packages_prices WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_user_packages WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_api_srv_history WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_packages WHERE PackageId = $packId");
*/
}
function deleteRetailPack($packId, $objDBCD14)
{
	$objDBCD14->execute("UPDATE tbl_gf_retail_services SET ArchivedPack = '1' WHERE PackageId = '$packId'");
/*
	$objDBCD14->execute("DELETE FROM tbl_gf_codes WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_codes_slbf WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_credit_history WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_plans_offers_packages_prices WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE PackageId = $packId AND ServiceType IN (0, 1)");
	$objDBCD14->execute("DELETE FROM tbl_gf_users_packages_prices WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_user_packages WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_api_srv_history WHERE PackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_packages WHERE PackageId = $packId");
*/
}
function deleteLogPack($packId, $objDBCD14)
{
	$objDBCD14->execute("UPDATE tbl_gf_log_packages SET ArchivedPack = '1' WHERE LogPackageId = '$packId'");
/*
	$objDBCD14->execute("DELETE FROM tbl_gf_log_requests WHERE LogPackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE PackageId = $packId AND ServiceType = 2");
	$objDBCD14->execute("DELETE FROM tbl_gf_users_log_packages_prices WHERE LogPackageId = $packId");
	$objDBCD14->execute("DELETE FROM tbl_gf_log_packages WHERE LogPackageId = $packId");
*/
}
function deletePricePlan($planId, $objDBCD14)
{
	$objDBCD14->execute("UPDATE tbl_gf_users SET PricePlanId = 0 WHERE PricePlanId = '$planId'");
	$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE PlanId = '$planId'");
	$objDBCD14->execute("DELETE FROM tbl_gf_price_plans WHERE PricePlanId = '$planId'");
}
function failedLoginAttempt($uName, $objDBCD14)
{
	$objDBCD14->execute("UPDATE tbl_gf_users SET LoginAttempts = LoginAttempts + 1 WHERE UserName = '$uName'");
}
function ipBlocked($objDBCD14)
{
	$rwIPInfo = $objDBCD14->queryUniqueObject("SELECT COUNT(Id) AS Data FROM tbl_gf_blocked_ips WHERE IP = '".$_SERVER['REMOTE_ADDR']."'");
	if($rwIPInfo->Data > 0)
		return true;
	else
		return false;
}
function getEmailContents($id, $objDBCD14)
{
	$subject = '';
	$contents = '';
	$sendCopy = 0;
	$row = $objDBCD14->queryUniqueObject("SELECT Subject, Contents, SendCopyToAdmin FROM tbl_gf_email_templates WHERE TemplateId = '$id'");
	if (isset($row->Subject) && $row->Subject != '')
	{
		$subject = stripslashes($row->Subject);
		$contents = stripslashes($row->Contents);
		$sendCopy = $row->SendCopyToAdmin;
	}
	return array($subject, $contents, $sendCopy);
}
function successIMEIOrderEmailContents($serviceId, $objDBCD14)
{
	list($subject, $contents, $sendCopy) = getEmailContents(7, $objDBCD14);
	return array($subject, $contents, $sendCopy);
}
function compileSuccessIMEIOrderEmail($name, $service, $imei, $code, $orderDt, $contents, $notes = '', $orderNo = '')
{
	$code = str_replace('\r', '', $code);
	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", '#NOTES#', '#ORDER_NO#');
	$replacedData = array($name, $service, $imei, $code, $orderDt, $notes == '' ? '-' : $notes, $orderNo);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	return $emailMsg.'<br /><br />';
}
function sendSuccessIMEIOrderEmail($email, $altEmail, $subject, $sendCopy, $contents, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	$placeholders  = array("#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#");
	$replacedData = array(stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
	if($altEmail != '')
		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
}
function sendRejectedIMEIOrderEmail($email, $altEmail, $subject, $sendCopy, $contents, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	$placeholders  = array("#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#");
	$replacedData = array(stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
	if($altEmail != '')
		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
}
function newIMEIOrderEmail($email, $customerName, $serviceName, $myIMEI, $ip, $creditsDeducted, $finalCredits, $orderDt, $serviceId, $altEmail, $objDBCD14, $bccEmails = '', $notes = '')
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(4, $objDBCD14);
			
	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#CREDITS_DEDUCTED#", "#FINAL_CREDITS#", "#ORDER_DATE#", "#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#TRACK_ORDER_PAGE#", "#NOTES#");
	$replacedData = array($customerName, $serviceName, $myIMEI, $creditsDeducted, $finalCredits, $orderDt, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '<a href="http://'.$arr[3].'/trackorder.php" target="_blank">here</a>', $notes == '' ? '-' : $notes);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '', $bccEmails);
	if($altEmail != '')
		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);		
}
function successfulIMEIOrderEmail($email, $name, $service, $imei, $code, $orderDt, $serviceId, $altEmail, $objDBCD14, $credits, $userId, $notes = '', $orderNo = '')
{
	if(sendOrderEmail('SendSuccessIMEIOrderEmail', $objDBCD14))
	{
		$arr = getEmailDetails($objDBCD14);
		list($subject, $contents, $sendCopy) = getEmailContents(7, $objDBCD14);
		$creditsLeft = 	getUserCredits($userId, $objDBCD14);
		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", 
		'#NOTES#', '#ORDER_NO#', "#CREDITS#", "#CREDITS_LEFT#");
		$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits, $creditsLeft);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
		if($altEmail != '')
			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
	}
}
function resubmittedIMEIOrderEmail($email, $name, $service, $imei, $orderDt, $altEmail, $objDBCD14, $notes = '')
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(24, $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", '#NOTES#');
	$replacedData = array($name, $service, $imei, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
	if($altEmail != '')
		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
}

function rejectedIMEIOrderEmail($email, $name, $service, $imei, $code, $orderDt, $serviceId, $altEmail, $creditsReturned, $creditsLeft, $objDBCD14, $notes='', $orderNo = '')
{
	if(sendOrderEmail('SendFailureIMEIOrderEmail', $objDBCD14))
	{
		$arr = getEmailDetails($objDBCD14);
		$row = $objDBCD14->queryUniqueObject("SELECT CancelTplSubject, CancelTplBody, SendRejectCopyToAdmin FROM tbl_gf_packages WHERE PackageId = '$serviceId' AND CancelledTplType = '1'");
		if (isset($row->CancelTplSubject) && $row->CancelTplSubject != '')
		{
			$subject = stripslashes($row->CancelTplSubject);
			$contents = stripslashes($row->CancelTplBody);
			$sendCopy = $row->SendRejectCopyToAdmin;
		}
		else
		{
			list($subject, $contents, $sendCopy) = getEmailContents(13, $objDBCD14);
		}
				
		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", "#CREDITS_LEFT#", '#NOTES#', '#ORDER_NO#');
		$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $creditsLeft, $notes == '' ? '-' : $notes, $orderNo);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
		if($altEmail != '')
			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);		
	}
}
function newFileOrderEmail($email, $name, $service, $myIMEI, $ip, $creditsDeducted, $finalCredits, $orderDt, $serviceId, $altEmail, $hash, $objDBCD14, $bccEmails = '', $notes = '')
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(5, $objDBCD14);
			
	$placeholders  = array("#USER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#CREDITS_DEDUCTED#", "#FINAL_CREDITS#", "#ORDER_DATE#", "#IP#", 
			"#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#TRACK_ORDER_PAGE#", "#HASH#", "#NOTES#");
	$replacedData = array($name, $service, $myIMEI, $creditsDeducted, $finalCredits, $orderDt, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '<a href="http://'.$arr[3].'/trackorder.php" target="_blank">here</a>', $hash, $notes == '' ? '-' : $notes);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '', $email, $bccEmails);
	if($altEmail != '')
		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
}
function successfulFileOrderEmail($email, $name, $service, $imei, $code, $orderDt, $serviceId, $altEmail, $objDBCD14, $credits, $userId, $notes = '', $orderNo = '')
{
	if(sendOrderEmail('SendSuccessFileOrderEmail', $objDBCD14))
	{
		$arr = getEmailDetails($objDBCD14);
		list($subject, $contents, $sendCopy) = getEmailContents(8, $objDBCD14);

		$creditsLeft = 	getUserCredits($userId, $objDBCD14);
		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", '#NOTES#', '#ORDER_NO#', "#CREDITS#", "#CREDITS_LEFT#");
		$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits, $creditsLeft);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
		if($altEmail != '')
			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
	}
}
function rejectedFileOrderEmail($email, $name, $service, $imei, $code, $orderDt, $serviceId, $altEmail, $creditsReturned, $creditsLeft, $objDBCD14, $notes='', $orderNo = '')
{
	if(sendOrderEmail('SendFailureFileOrderEmail', $objDBCD14))
	{
		$arr = getEmailDetails($objDBCD14);
		$row = $objDBCD14->queryUniqueObject("SELECT CancelTplSubject, CancelTplBody, SendRejectCopyToAdmin FROM tbl_gf_packages WHERE PackageId = '$serviceId' AND CancelledTplType = '1'");
		if (isset($row->CancelTplSubject) && $row->CancelTplSubject != '')
		{
			$subject = stripslashes($row->CancelTplSubject);
			$contents = stripslashes($row->CancelTplBody);
			$sendCopy = $row->SendRejectCopyToAdmin;
		}
		else
		{
			list($subject, $contents, $sendCopy) = getEmailContents(14, $objDBCD14);
		}
		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", "#CREDITS_LEFT#", '#NOTES#', '#ORDER_NO#');
		$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $creditsLeft, $notes == '' ? '-' : $notes, $orderNo);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
		if($altEmail != '')
			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
	}
}

function newServerOrderEmail($email, $name, $service, $orderData, $ip, $creditsDeducted, $finalCredits, $orderDt, $serviceId, $altEmail, $serial, $objDBCD14, $bccEmails = '', $notes = '')
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(6, $objDBCD14);
			
	$placeholders  = array("#CUSTOMER_NAME#", "#USER_NAME#", "#SERVICE_NAME#", "#ORDER_DATA#", "#CREDITS_DEDUCTED#", "#FINAL_CREDITS#", "#ORDER_DATE#", 
			"#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#TRACK_ORDER_PAGE#", "#SERIAL_NO#", "#NOTES#");
	$replacedData = array($name, $name, $service, $orderData, $creditsDeducted, $finalCredits, $orderDt, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '<a href="http://'.$arr[3].'/trackorder.php" target="_blank">here</a>', $serial, $notes == '' ? '-' : $notes);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '', $email, $bccEmails);
	if($altEmail != '')
		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
}
function successfulServerOrderEmail($email, $name, $service, $code, $orderDt, $serviceId, $altEmail, $objDBCD14, $credits, $userId, $details, $notes = '', $orderNo = '')
{
	if(sendOrderEmail('SendSuccessSrvrOrderEmail', $objDBCD14))
	{
		$arr = getEmailDetails($objDBCD14);
		list($subject, $contents, $sendCopy) = getEmailContents(9, $objDBCD14);
		$creditsLeft = 	getUserCredits($userId, $objDBCD14);
		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", '#NOTES#', '#ORDER_NO#', "#CREDITS#", "#CREDITS_LEFT#", "#ORDER_DETAILS#");
		$replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits, $creditsLeft, $details);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
		if($altEmail != '')
			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
	}
}
function rejectedServerOrderEmail($email, $name, $service, $code, $orderDt, $serviceId, $altEmail, $creditsReturned, $creditsLeft, $objDBCD14, $orderData, $notes = '', $orderNo = '')
{
	if(sendOrderEmail('SendFailureSrvrOrderEmail', $objDBCD14))
	{
		$arr = getEmailDetails($objDBCD14);
		$row = $objDBCD14->queryUniqueObject("SELECT CancelTplSubject, CancelTplBody, SendRejectCopyToAdmin FROM tbl_gf_log_packages WHERE LogPackageId = '$serviceId' AND CancelledTplType = '1'");
		if (isset($row->CancelTplSubject) && $row->CancelTplSubject != '')
		{
			$subject = stripslashes($row->CancelTplSubject);
			$contents = stripslashes($row->CancelTplBody);
			$sendCopy = $row->SendRejectCopyToAdmin;
		}
		else
		{
			list($subject, $contents, $sendCopy) = getEmailContents(15, $objDBCD14);
		}
		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", "#CREDITS_LEFT#", '#NOTES#', '#ORDER_NO#', "#ORDER_DETAILS#");
		$replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $creditsLeft, $notes == '' ? '-' : $notes, $orderNo, $orderData);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
		if($altEmail != '')
			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
	}
}
function frgtPwdEmail($email, $name, $password, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(3, $objDBCD14);		
	$placeholders  = array("#CUSTOMER_NAME#", "#PASSWORD#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#");
	$replacedData = array($name, $password, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function ticketDetailsEmail($tcktId, $type, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(20, $objDBCD14);
	$welcomeMsg = '';
	list($userName, $userEmail,	$subj, $tcktNo, $category, $priority, $department, $status, $date, $ip, $msg, $deptEmail, $name) = getTicketDetails($tcktId, $objDBCD14);
	
	if($type == '0')
	{
		$subject = "New Ticket Created - [#$tcktNo]";
    	$welcomeMsg = '<p style="background: #d9edf7; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New ticket [#'.$tcktNo.'] has been created.</p>';
	}
	else if($type == '1')
	{
		$subject = "New reply for the Ticket - [#$tcktNo]";
    	$welcomeMsg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New reply for the ticket [#'.$tcktNo.']</p>';
	}
	else if($type == '2')
	{
		$subject = "New reply for the Ticket - [#$tcktNo]";
    	$welcomeMsg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New reply for the ticket [#'.$tcktNo.']</p>';
	}

	$placeholders  = array("#WELCOME_NOTE#", "#USER_NAME#", "#NAME#", "#TICKET_NO#", "#SUBJECT#", "#CATEGORY#", "#PRIORITY#", "#DEPARTMENT#", "#STATUS#", "#TICKET_DATE#", "#IP#", "#TICKET_MSG#");
	
	$replacedData = array($welcomeMsg, $userName, $userName, $tcktNo, $subj, $category, $priority, $department, $status, $date, $ip, $msg);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	if($type == '1')
		$deptEmail = '';
	if($type == '2')
	{
		$placeholders  = array("#WELCOME_NOTE#", "#USER_NAME#", "#NAME#", "#TICKET_NO#", "#SUBJECT#", "#CATEGORY#", "#PRIORITY#", "#DEPARTMENT#", "#STATUS#", "#TICKET_DATE#", "#IP#", "#TICKET_MSG#");
		
		$replacedData = array($welcomeMsg, 'Admin', $userName, $tcktNo, $subj, $category, $priority, $department, $status, $date, $ip, $msg);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $deptEmail, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
	}
	else
	{
		sendMail($objDBCD14, $userEmail, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
		$placeholders  = array("#WELCOME_NOTE#", "#USER_NAME#", "#NAME#", "#TICKET_NO#", "#SUBJECT#", "#CATEGORY#", "#PRIORITY#", "#DEPARTMENT#", "#STATUS#", "#TICKET_DATE#", "#IP#", "#TICKET_MSG#");
		$replacedData = array($welcomeMsg, 'Admin', $userName, $tcktNo, $subj, $category, $priority, $department, $status, $date, $ip, $msg);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $deptEmail, $arr[0], $arr[1], $subject, $emailMsg);
	}
}
function answeredTicketEmail($email, $message, $tcktNo, $tcktId, $subject, $deptId, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	$subject = "[#$tcktNo] $subject";
	$emailMsg = "$message<br /><br />======================================================================<br /><br />
Ticket No.: $tcktNo<br /><br />
Subject: $subject<br /><br />
Status: Answered<br /><br />".
'<a href="http://'.$arr[3].'/viewticket.php?tkn1='.urlsafe_b64encode($tcktId).'">http://'.$arr[3].'/viewticket.php?tkn1='.urlsafe_b64encode($tcktId).'</a>'."<br /><br />
======================================================================<br /><br />
";
	$deptEmail = getDepartmentEmail($deptId, $objDBCD14);
//	if($deptEmail == '')
//		$deptEmail = $arr[1];
	sendGeneralEmail($email, $arr[0], $arr[1], 'Customer', $subject, '', $emailMsg, $objDBCD14, $deptEmail);
}
function customerRepliedTicketEmail($department, $subject, $message, $deptId, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	$subject = "Customer Replied for Ticket [#$tcktNo] $subject";
	$deptEmail = getDepartmentEmail($deptId, $objDBCD14);
	if($deptEmail == '')
		$deptEmail = $arr[1];
	sendGeneralEmail($deptEmail, $arr[0], $arr[1], 'Admin', $subject, '', $message, $objDBCD14);
}
function apiKeyGnrtnEmail($email, $name, $apiKey, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(16, $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#API_KEY#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#API_DOWNLOAD_LINK#");
	$replacedData = array($name, $apiKey, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '<a href="http://'.$arr[3].'/api.rar">here</a>');
	$subject = str_replace($placeholders, $replacedData, $subject);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function updateCreditsEmail($email, $name, $credits, $currCredits, $dt, $type, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(10, $objDBCD14);
			
	$placeholders  = array("#CUSTOMER_NAME#", "#CREDITS#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CURRENT_CREDITS#", "#CREDITS_UPDATED_DATE#", "#ADDED_REBATED#");
	$replacedData = array($name, $credits, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $currCredits, $dt, $type);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function invoiceEmail($email, $name, $invoiceNo, $credits, $amount, $currency, $currDt, $paymentMethod, $objDBCD14, $invType=0, $BACKEND_FOLDER='', $userName='', $customMsg='')
{
	$lnk = '';
	$unRow = '';
	$msg = '';
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(11, $objDBCD14);
	if($userName != '')
	{
		$unRow = '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
                    <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">UserName:</p>
				</td>
				<td valign="top" align="left">
					<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$userName.'</p>
				</td>
			</tr>';
	}
	if($BACKEND_FOLDER != '')
	{
		if($invType == '7')
		{
			$lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'rinvoice.php?id='.$invoiceNo.'" style="color: #08a2f8" target="_blank">here</a> to update invoice.</p>';
		}
		else if($invType == '8')
		{
			$lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'einvoice.php?id='.$invoiceNo.'" style="color: #08a2f8" target="_blank">here</a> to update invoice.</p>';
		}
		else
		{
			$lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'payment.php?id='.$invoiceNo.'" style="color: #08a2f8" target="_blank">here</a> to update his credits.</p>';
		}
		
	}
	if($invType == '0')
	{
		$msg = '<p style="background: #d9edf7; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New invoice has been added for invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>.</p>';
	}
	else if($invType == '1') //PAID
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been added successfully for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>.</p>';
		$subject = 'Payment successfully added for Invoice # '.$invoiceNo;
	}
	else if($invType == '2') // UNPAID
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Unpaid [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
		$subject = "Unpaid [Manually process Invoice # $invoiceNo]";
	}
	else if($invType == '3')
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been received for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span></p>';
		$subject = "Payment received for Invoice # $invoiceNo";
	}
	else if($invType == '4')
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Your Payment is Over Due for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
		$subject = "Payment Over Due Reminder for Invoice # $invoiceNo";
	}
	else if($invType == '5') // REVIEW
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Review [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
		$subject = "Review [Manually process Invoice # $invoiceNo]";
	}
	else if($invType == '6') // CUSTOM MESSAGE
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">'.$customMsg.'</p>';
		//$subject = strip_tags($customMsg);
		$subject = "Invoice # $invoiceNo - Your Credits have been updated!";
	}
	else if($invType == '7') // RETAIL
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been received for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span></p>';
		$subject = "Payment received for Invoice # $invoiceNo";
	}
	else if($invType == '8') // E-Com REVIEW
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Review [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
		$subject = "Review [Manually process Invoice # $invoiceNo]";
	}
	$fee = $amount - $credits;
	if($paymentMethod == 'Mass PayPal')
		$fee = '-';
	$placeholders  = array("#CUSTOMER_NAME#", "#INVOICE_NO#", "#INVOICE_AMOUNT#", "#CURRENCY#", "#AMOUNT_PAID#", "#FEE#", "#NET_AMOUNT#", "#INVOICE_DATE#", "#PAYMENT_METHOD#", "#INVOICE_LINK#", "#INTRO_MSG#", "#USER_NAME#");
	$replacedData = array($name, $invoiceNo, $credits, $currency, $credits, $fee, $amount, $currDt, $paymentMethod, $lnk, $msg, $unRow);
	$subject = str_replace($placeholders, $replacedData, $subject);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}

function saveEmailLog($userId, $title, $text, $objDBCD14)
{
	/*
	$dtTm = setDtTmWRTYourCountry($objDBCD14);
	$objDBCD14->execute("INSERT INTO tbl_email_log (UserId, DtTm, Title, EmailText) VALUES 
				('$userId', '$dtTm', '".addslashes($title)."', '".addslashes($text)."')");*/
}
function doShopPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next)
{
	echo '<ul class="pagination">';
	if($back < 0) {
		echo '<li class="active"><a href="JavaScript:void(0);">&lt; Previous</a></li>';
	} else {
		echo '<li><a href="'.$page_name.'?start='.$back.$txtlqry.'">&lt; Previous</a>';
	}
	$l = 1;
	for($i = 0; $i < $totalRows; $i = $i+$limit)
	{
		if($i == $eu)
			echo '<li class="active"><a href="JavaScript:void(0);">'.$l.'</a></li>';
		else
		{
			echo '<li><a href="'.$page_name.'?start='.$i.$txtlqry.'">'.$l.'</a></li>';
		}
		if($l != 0)
		{
			if($l % 25 == 0)
				echo '<br /><br />';
		}
		$l = $l+1;
		if($i < $totalRows)
			$pLast=$i;
	}
	if($thisp < $totalRows)
	{
		echo '<li><a href="'.$page_name.'?start='.$next.$txtlqry.'">Next &gt;</a></li>';
	}
	else
		echo '<li class="active"><a href="JavaScript:void(0);">Next &gt;</a></li>';
	echo '</ul>';
	$r = $start + 1;
	echo "<div><p><b>Showing $r - $next of $totalRows results</b></p></div>";
}
function doPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, $formSubmit = 0, $frmName = '')
{
	echo '<br /><br /><div class="paging">';
	if($back < 0) {
		echo '<span class="prn">&lt;&lt; </span>&nbsp;';
	} else {
		if($formSubmit == '0')
			echo '<a href="'.$page_name.'?start='.$back.$txtlqry.'" class="prn" rel="nofollow">&lt;&lt; </a>&nbsp;';
		else if($formSubmit == '1')
		{ ?>
			<a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $back; ?>;
			document.getElementById('<? echo $frmName; ?>').submit();">&lt; Previous</a>&nbsp;
		<?
		}
	}
	$l = 1;
	for($i = 0; $i < $totalRows; $i = $i+$limit)
	{
		if($i == $eu)
			echo '<span>'.$l.'</span>&nbsp;';
		else
		{
			if($formSubmit == '0')
				echo '<a href="'.$page_name.'?start='.$i.$txtlqry.'">'.$l.'</a>&nbsp;';
			else if($formSubmit == '1')
			{ ?>
				<a href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $i; ?>;
				document.getElementById('<? echo $frmName; ?>').submit();"><? echo $l; ?></a>&nbsp;
			<?
			}
		}
		if($l != 0)
		{
			if($l % 25 == 0)
				echo '<br /><br />';
		}
		$l = $l+1;
		if($i < $totalRows)
			$pLast=$i;
	}
	if($thisp < $totalRows)
	{
		if($formSubmit == '0')
			echo '<a href="'.$page_name.'?start='.$next.$txtlqry.'" class="prn" rel="nofollow">&gt;&gt;</a>&nbsp;';
		else if($formSubmit == '1')
		{ ?>
			<a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $next; ?>;
			document.getElementById('<? echo $frmName; ?>').submit();">&gt;&gt;</a>&nbsp;
		<?
		}
	}
	else
		echo '<span class="prn">&gt;&gt;</span>&nbsp;';
	echo '<p id="total_count">(Total '.$totalRows.' results)</p></div>';
}
function doPages_DropDown($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, $frmName = '')
{
	$l = 1;
	$strOptions = '';
	$currPage = 0;
	for($i = 0; $i < $totalRows; $i = $i+$limit)
	{
		$selected = '';
		if($i == $eu)
		{
			$selected = 'selected';
			$currPage = $l;
		}
		$strOptions .= '<option '.$selected.' value="'.$i.'">'.$l.'</option>';
		$l = $l+1;
	}
	?>
	<br />
	<div class="form-group" align="right">
		<label class="control-label">Page Number</label>
		<select id="pagingId" name="pagingId" onchange="document.getElementById('start').value = document.getElementById('pagingId').value;
            document.getElementById('<? echo $frmName; ?>').submit();" class="form-control" style="width:75px;">
			<? echo $strOptions; ?>
		</select>
        <span class="help-block">(Total <? echo $totalRows; ?> results)</span>
	</div>
<?
}
function do_Pages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, $formSubmit = 0, $frmName = '')
{
	echo '<ul style="float:right;list-style:none;">';
	if($back < 0) {
		echo '<li style="float:left;"><a href="JavaScript:void(0);"><<</a></li>';
	} else {
		if($formSubmit == '0')
			echo '<li style="float:left;"><a href="'.$page_name.'?start='.$back.$txtlqry.'" class="prn" rel="nofollow"><<</a></li>';
		else if($formSubmit == '1')
		{ ?>
			<li style="float:left;"><a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $back; ?>;
			document.getElementById('<? echo $frmName; ?>').submit();"><<</a></li>
		<?
		}
	}
	$l = 1;
	for($i = 0; $i < $totalRows; $i = $i+$limit)
	{
		if($i == $eu)
			echo '<li style="float:left;"><a href="JavaScript:void(0);">'.$l.'</a></li>';
		else
		{
			if($formSubmit == '0')
				echo '<li style="float:left;"><a href="'.$page_name.'?start='.$i.$txtlqry.'">'.$l.'</a></li>';
			else if($formSubmit == '1')
			{ ?>
				<li style="float:left;"><a href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $i; ?>;
				document.getElementById('<? echo $frmName; ?>').submit();"><? echo $l; ?></a></li>
			<?
			}
		}
		if($l != 0)
		{
			if($l % 25 == 0)
				echo '<br /><br />';
		}
		$l = $l+1;
		if($i < $totalRows)
			$pLast=$i;
	}
	if($thisp < $totalRows)
	{
		if($formSubmit == '0')
			echo '<li style="float:left;"><a href="'.$page_name.'?start='.$next.$txtlqry.'" class="prn" rel="nofollow">>></a></li>';
		else if($formSubmit == '1')
		{ ?>
			<li style="float:left;"><a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $next; ?>;
			document.getElementById('<? echo $frmName; ?>').submit();">>></a></li>
		<?
		}
	}
	else
		echo '<li style="float:left;"><a href="JavaScript:void(0);">>></a></li>';
	if($totalRows > 0)
		echo '<br /><br /><div id="total_count"><b>(Total '.$totalRows.' results)<b></div>';
	echo '</ul>';
}

function do_Pages_CPanel($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, $formSubmit = 0, $frmName = '')
{
	if($back < 0) {
		echo '<li><a style="background-color:#124371;color:#FFF;" href="JavaScript:void(0);" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>';
	} else {
		if($formSubmit == '0')
			echo '<li><a href="'.$page_name.'?start='.$back.$txtlqry.'" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>';
		else if($formSubmit == '1')
		{ ?>
			<li><a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $back; ?>;
			document.getElementById('<? echo $frmName; ?>').submit();"><<</a></li>
		<?
		}
	}
	$l = 1;
	for($i = 0; $i < $totalRows; $i = $i+$limit)
	{
		if($i == $eu)
			echo '<li><a style="background-color:#124371;color:#FFF;" href="JavaScript:void(0);">'.$l.'</a></li>';
		else
		{
			if($formSubmit == '0')
				echo '<li><a href="'.$page_name.'?start='.$i.$txtlqry.'">'.$l.'</a></li>';
			else if($formSubmit == '1')
			{ ?>
				<li><a href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $i; ?>;
				document.getElementById('<? echo $frmName; ?>').submit();"><? echo $l; ?></a></li>
			<?
			}
		}
		if($l != 0)
		{
			if($l % 25 == 0)
				echo '<br /><br />';
		}
		$l = $l+1;
		if($i < $totalRows)
			$pLast=$i;
	}
	if($thisp < $totalRows)
	{
		if($formSubmit == '0')
			echo '<li><a href="'.$page_name.'?start='.$next.$txtlqry.'" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>';
		else if($formSubmit == '1')
		{ ?>
			<li><a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $next; ?>;
			document.getElementById('<? echo $frmName; ?>').submit();">>></a></li>
		<?
		}
	}
	else
		echo '<li><a href="JavaScript:void(0);" style="background-color:#124371;color:#FFF;" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>';
	if($totalRows > 0)
		echo '<br /><br /><div style="color:#124371;"><b>(Total '.$totalRows.' results)</b></div>';
}
function numberOfDecimals($value)
{
    if ((int)$value == $value)
    {
        return 0;
    }
    else if (! is_numeric($value))
    {
        // throw new Exception('numberOfDecimals: ' . $value . ' is not a number!');
        return false;
    }
    return strlen($value) - strrpos($value, '.') - 1;
}
function roundMe_2Digits($value)
{
	if($value != '' && is_numeric($value))
	{
		return number_format($value, 2, '.', '');
	}
	else
		return '0.00';
}
function roundMe($value)
{
	if($value != '' && is_numeric($value))
	{
		if(numberOfDecimals($value) <= 2)
			return number_format($value, 2, '.', '');
		else if(numberOfDecimals($value) > 2)
			return number_format($value, 3, '.', '');
	}
	else
		return '0.00';
}
function decodeHTML($str)
{
	return htmlspecialchars_decode($str);
}
function getTicketBGColor($oStatusId)
{
	$strBGColor = '';
	switch($oStatusId)
	{
		case '1';
			$strBGColor = 'style="background-color:#FFFFC0; color:#000000;"';
			break;
		case '2';
			$strBGColor = 'style="background-color:#CCCCCC; color:#000000;"';
			break;
		case '3';
			$strBGColor = 'style="background-color:#FFCF7F; color:#000000;"';
			break;
		case '4';
			$strBGColor = 'style="background-color:#F35959; color:#FFFFFF;"';
			break;
	}
	return $strBGColor;
}
function getOrderBGColor($oStatusId)
{
	$strBGColor = '';
	switch($oStatusId)
	{
		case '1';
			$strBGColor = 'style="background-color:#F0AD4E; color:#FFFFFF;"';
			break;
		case '2';
			$strBGColor = 'style="background-color:#1D943B; color:#FFFFFF;"';
			break;
		case '3';
			$strBGColor = 'style="background-color:#BB2413; color:#FFFFFF;"';
			break;
		case '4';
			$strBGColor = 'style="background-color:#F0AD4E; color:#FFFFFF;"';
			break;
	}
	return $strBGColor;
}
function getStatusBGColor($oStatusId)
{
	$strBGColor = '';
	switch($oStatusId)
	{
		case '1';
			$strBGColor = 'blue';
			break;
		case '2';
			$strBGColor = 'green';
			break;
		case '3';
			$strBGColor = 'red';
			break;
		case '4';
			$strBGColor = 'orange';
			break;
	}
	return $strBGColor;
}
function getPaymentBGColor($pStatusId)
{
	$strBGColor = '';
	switch($pStatusId)
	{
		case '1';
			$strBGColor = 'style="background-color:#BB2413; color:#FFFFFF; font-size:15px;"';
			break;
		case '2';
			$strBGColor = 'style="background-color:#1D943B; color:#FFFFFF; font-size:15px;"';
			break;
		case '3';
			$strBGColor = 'style="background-color:red; color:#FFFFFF; font-size:15px;"';
			break;
		case '4';
			$strBGColor = 'style="background-color:#F0AD4E; color:#FFFFFF; font-size:15px;"';
			break;
		case '5';
			$strBGColor = 'style="background-color:#4B8DF8; color:#FFFFFF; font-size:15px;"';
			break;
	}
	return $strBGColor;
}
function xmltest($xml)
{
	$arr = array();
	
	foreach($xml as $element)
	{
		$arr[$element->getName()]=array();
		foreach($element->attributes() as $key=>$value)
		{
			$arr[$element->getName()][$key]=(string)$value;
		}
		foreach($element as $key=>$value)
		{
			$arr[$element->getName()][$key]=array();		
			if(!$value->children() && (!empty($value)))
			{
			$arr[$element->getName()][$key]=(string)$value;
			} 
		}
	}
	return $arr;
}
function convertPostToArray()
{
	static $post;
	if (!isset($post))
	{
		$pairs = explode("&", file_get_contents("php://input"));
		$post = array();
		foreach ($pairs as $pair)
		{
			$x = explode("=", $pair);
			$post[rawurldecode($x[0])] = rawurldecode($x[1]);
		}
	}
	return $post;
}
function imeiOrderRefunded($orderId, $objDBCD14)
{
	$row = $objDBCD14->queryUniqueObject("SELECT Refunded FROM tbl_gf_codes WHERE CodeId = '$orderId'");		
	return $row->Refunded;
}
function fileOrderRefunded($orderId, $objDBCD14)
{
	$row = $objDBCD14->queryUniqueObject("SELECT Refunded FROM tbl_gf_codes_slbf WHERE CodeId = '$orderId'");		
	return $row->Refunded;
}
function serverOrderRefunded($orderId, $objDBCD14)
{
	$row = $objDBCD14->queryUniqueObject("SELECT Refunded FROM tbl_gf_log_requests WHERE LogRequestId = '$orderId'");		
	return $row->Refunded;
}
function refundIMEICredits($userId, $orderId, $imei, $packTitle, $currDtTm, $packageId, $amountToRefund, $byAdmin, $objDBCD14, $crypt = '', $comments = '')
{
	if(!is_object($crypt))
	{
		require_once("include/php/crypt.php");
		$crypt = new crypt;
	}
	$crypt->crypt_key($userId);
	if($amountToRefund > 0)
	{
		$points = 0;
		$row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
		if (isset($row->Credits) && $row->Credits != '')
			$points = $row->Credits;	

		$dec_points = $crypt->decrypt($points);
		$dec_points += $amountToRefund;
		$enc_points = $crypt->encrypt($dec_points);
		$objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
		$orderCustomData = getOrderCustomData($orderId, 0, $objDBCD14);
		$desc = 'Credits Refunded, IMEI Order Rejected for '.addslashes($packTitle);
		$objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amountToRefund', 
				Description = '$desc', IMEINo = '".addslashes($orderCustomData)."', HistoryDtTm = '$currDtTm', 
				CreditsLeft = '$enc_points', PackageId = '$packageId', Comments = '$comments', LogRequestId = '$orderId', OType = '0'");
	}
	return $dec_points;
}
function rebateIMEICredits($userId, $orderId, $imei, $packTitle, $currDtTm, $packageId, $amount, $byAdmin, $objDBCD14)
{
	require_once("include/php/crypt.php");
	$crypt = new crypt;
	$crypt->crypt_key($userId);
	if($amount > 0)
	{
		$points = 0;
		$row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
		if (isset($row->Credits) && $row->Credits != '')
			$points = $row->Credits;	

		$dec_points = $crypt->decrypt($points);
		$dec_points -= $amount;
		$enc_points = $crypt->encrypt($dec_points);
		$objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
		
		$orderCustomData = getOrderCustomData($orderId, 0, $objDBCD14);

		$objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amount', 
				Description = 'Credits Rebated - IMEI Order for $packTitle', IMEINo = '".addslashes($orderCustomData)."', HistoryDtTm = '$currDtTm', 
				CreditsLeft = '$enc_points', PackageId = '$packageId', LogRequestId = '$orderId', OType = '0'");
	}
}

function refundFileCredits($userId, $orderId, $imei, $packTitle, $currDtTm, $packageId, $amountToRefund, $byAdmin, $objDBCD14, $crypt = '', $comments = '')
{
	if(!is_object($crypt))
	{
		require_once("include/php/crypt.php");
		$crypt = new crypt;
	}
	$crypt->crypt_key($userId);
	if($amountToRefund > 0)
	{
		$points = 0;
		$row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
		if (isset($row->Credits) && $row->Credits != '')
			$points = $row->Credits;	

		$dec_points = $crypt->decrypt($points);
		$dec_points += $amountToRefund;
		$enc_points = $crypt->encrypt($dec_points);
		$objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
		$desc = 'Credits Refunded, File Order Rejected for '.addslashes($packTitle);
		$objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amountToRefund', 
				Description = '$desc', IMEINo = '$imei', HistoryDtTm = '$currDtTm', LogRequestId = '$orderId', OType = '1', 
				CreditsLeft = '$enc_points', PackageId = '$packageId', Comments = '$comments'");
	}
	return $dec_points;
}
function rebateFileCredits($userId, $orderId, $imei, $packTitle, $currDtTm, $packageId, $amount, $byAdmin, $objDBCD14)
{
	require_once("include/php/crypt.php");
	$crypt = new crypt;
	$crypt->crypt_key($userId);
	if($amount > 0)
	{
		$points = 0;
		$row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
		if (isset($row->Credits) && $row->Credits != '')
			$points = $row->Credits;	

		$dec_points = $crypt->decrypt($points);
		$dec_points -= $amount;
		$enc_points = $crypt->encrypt($dec_points);
		$objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
		
		$objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amount', 
				Description = 'Credits Rebated - File Order for $packTitle', IMEINo = '$imei', HistoryDtTm = '$currDtTm', LogRequestId = '$orderId', OType = '1', 
				CreditsLeft = '$enc_points', PackageId = '$packageId'");
	}
}

function refundServerCredits($userId, $orderId, $packTitle, $currDtTm, $amountToRefund, $byAdmin, $objDBCD14, $crypt = '', $comments = '')
{
	if(!is_object($crypt))
	{
		require_once("include/php/crypt.php");
		$crypt = new crypt;
	}
	$crypt->crypt_key($userId);
	if($amountToRefund > 0)
	{
		$points = 0;
		$row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
		if (isset($row->Credits) && $row->Credits != '')
			$points = $row->Credits;	

		$dec_points = $crypt->decrypt($points);
		$dec_points += $amountToRefund;
		$enc_points = $crypt->encrypt($dec_points);
		$objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
		$orderCustomData = getOrderCustomData($orderId, 2, $objDBCD14);
		$desc = 'Credits Refunded, Server Order Rejected for '.addslashes($packTitle);
		$objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amountToRefund', IMEINo = '$orderCustomData', 
				Description = '$desc', HistoryDtTm = '$currDtTm', CreditsLeft = '$enc_points', OType = '2', 
				LogRequestId = '$orderId', Comments = '$comments'");
	}
	return $dec_points;
}
function rebateServerCredits($userId, $orderId, $packTitle, $currDtTm, $amount, $byAdmin, $objDBCD14)
{
	require_once("include/php/crypt.php");
	$crypt = new crypt;
	$crypt->crypt_key($userId);
	if($amount > 0)
	{
		$points = 0;
		$row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
		if (isset($row->Credits) && $row->Credits != '')
			$points = $row->Credits;	

		$dec_points = $crypt->decrypt($points);
		$dec_points -= $amount;
		$enc_points = $crypt->encrypt($dec_points);
		$objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
		$orderCustomData = getOrderCustomData($orderId, 2, $objDBCD14);
		$objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amountToRefund', IMEINo = '$orderCustomData', 
				Description = 'Credits Rebated, Server Order for $packTitle', HistoryDtTm = '$currDtTm', CreditsLeft = '$enc_points', LogRequestId = '$orderId', OType = '2'");
	}
}
function sendOrderEmail($colName, $objDBCD14)
{
	$row = $objDBCD14->queryUniqueObject("SELECT $colName FROM tbl_gf_email_settings WHERE Id = 1");
	return $row->$colName;	
}
function trimCode($code)
{
	$arr = explode('Download Your report', $code);
	if(isset($arr[0]))
		$code = $arr[0];
	return $code;
}
function checkAndSendSMS($userPhone, $adminPhone, $templateId, $name, $service, $imei, $code, $orderDt, $notes = '', $objDBCD14)
{
	$row = $objDBCD14->queryUniqueObject("SELECT SMSGatewayId, Username, Password FROM tbl_gf_sms_gateways WHERE DisableSMSGateway = 0");
	if (isset($row->SMSGatewayId) && $row->SMSGatewayId != '' && $row->Username != '')
	{
		$userPhone = str_replace(' ', '', $userPhone);
		$userPhone = str_replace('-', '', $userPhone);
	
		$adminPhone = str_replace(' ', '', $adminPhone);
		$adminPhone = str_replace('-', '', $adminPhone);
	
		$contents = getSMSContents($templateId, $objDBCD14);
		if($contents != '')
		{
			$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", '#NOTES#');
			$replacedData = array($name, $service, $imei, $code, $orderDt, $notes);
			$smsMsg = str_replace($placeholders, $replacedData, $contents);
			sendSMS($row->SMSGatewayId, $row->Username, $row->Password, $smsMsg, $userPhone, $adminPhone);
		}
	}
}
function getSMSContents($id, $objDBCD14)
{
	$contents = '';
	$row = $objDBCD14->queryUniqueObject("SELECT Contents FROM tbl_gf_sms_templates WHERE TemplateId = '$id'");
	if (isset($row->Contents) && $row->Contents != '')
	{
		$contents = stripslashes($row->Contents);
	}
	return $contents;
}
function sendSMS($smsGatewayId, $userName, $password, $smsMsg, $userPhone, $adminPhone)
{
	switch($smsGatewayId)
	{
		case '1':
			include_once 'apis_sms/infobip.com/api.php';
			$obj = new infoBipSMS;
			$obj->send_sms_infobip($adminPhone, $userPhone, $smsMsg, $userName, $password);
			break;
	}
	
}
function convertCredits($credits, $currencyId, $objDBCD14)
{
	$rate = 1;
	$row = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$currencyId'");
	if (isset($row->ConversionRate) && $row->ConversionRate != '')
	{
		$rate = $row->ConversionRate;
	}
	return roundMe($credits * $rate);
}
function userStatusEmail($userId, $objDBCD14)
{
	$rwUN = $objDBCD14->queryUniqueObject("SELECT CONCAT(FirstName, '', LastName) AS UName, UserEmail, DisableUser FROM tbl_gf_users WHERE UserId = '$userId'");
	if (isset($rwUN->DisableUser) && $rwUN->DisableUser != '')
	{
		$name = $rwUN->UName;
		$dUser = $rwUN->DisableUser;
		$email = $rwUN->UserEmail;
	}
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents($dUser == '1' ? '22' : '21', $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#LOGIN_LINK#");
	$replacedData = array($name, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', 
					'<a href="http://'.$arr[3].'/login.php">http://'.$arr[3].'/login.php</a>');
	$subject = str_replace($placeholders, $replacedData, $subject);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function registrationEmail($email, $name, $phone, $userId, $uName, $allowUserToLogin, $objDBCD14, $country, $ip)
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents($allowUserToLogin == '1' ? '1' : '23', $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#USERNAME#", "#PHONE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#ACTIVATION_LINK#", "#EMAIL#", "#COUNTRY#", "#IP#");
	$replacedData = array($name, $uName, $phone, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', 
	'<a href="http://'.$arr[3].'/activateclient.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($uName).'">http://'.$arr[3].'/activateclient.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($uName).'</a>', $email, $country, $ip);
	$subject = str_replace($placeholders, $replacedData, $subject);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function getRealUserIp()
{
    switch(true)
	{
		case (!empty($_SERVER['HTTP_X_REAL_IP'])) : return $_SERVER['HTTP_X_REAL_IP'];
		case (!empty($_SERVER['HTTP_CLIENT_IP'])) : return $_SERVER['HTTP_CLIENT_IP'];
		case (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) : return $_SERVER['HTTP_X_FORWARDED_FOR'];
		default : return $_SERVER['REMOTE_ADDR'];
    }
}
function curPageURL($adminFolder)
{
	$pageURL = 'http';
	if ($_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
		$pageURL .= "://";
	if ($_SERVER["SERVER_PORT"] != "80") {
		$pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
	} else {
		$pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	}
	$arr = explode($adminFolder, $pageURL);
	return $arr[0];
}
function _struct_to_array1($values, &$i)
{
	$child = array(); 
	if (isset($values[$i]['value'])) array_push($child, $values[$i]['value']); 
	
	while ($i++ < count($values)) { 
		switch ($values[$i]['type']) { 
			case 'cdata': 
			array_push($child, $values[$i]['value']); 
			break; 
			
			case 'complete': 
				$name = $values[$i]['tag']; 
				if(!empty($name)){
				$child[$name]= ($values[$i]['value'])?($values[$i]['value']):''; 
				if(isset($values[$i]['attributes'])) {					
					$child[$name] = $values[$i]['attributes']; 
				} 
			}	
		break; 
			
			case 'open': 
				$name = $values[$i]['tag']; 
				$size = isset($child[$name]) ? sizeof($child[$name]) : 0;
				$child[$name][$size] = $this->_struct_to_array1($values, $i); 
			break;
			
			case 'close': 
			return $child; 
			break; 
		}
	}
	return $child; 
}
function createArrayFromXML($xml)
{ 
	$values = array(); 
	$index  = array(); 
	$array  = array(); 
	$parser = xml_parser_create(); 
	xml_parser_set_option($parser, XML_OPTION_SKIP_WHITE, 1);
	xml_parser_set_option($parser, XML_OPTION_CASE_FOLDING, 0);
	xml_parse_into_struct($parser, $xml, $values, $index);
	xml_parser_free($parser);
	$i = 0; 
	$name = $values[$i]['tag']; 
	$array[$name] = isset($values[$i]['attributes']) ? $values[$i]['attributes'] : ''; 
	$array[$name] = $this->_struct_to_array1($values, $i); 
	return $array; 
}
function applyAPIOnPendingOrders($serviceType, $apiId, $apiServiceId, $packageId, $objDBCD14)
{
	$rsAPI = $objDBCD14->queryUniqueObject("SELECT APIId, APIKey, APITitle, APIType, ServerURL, AccountId FROM tbl_gf_api WHERE APIId = '$apiId' AND DisableAPI = 0");
	if (isset($rsAPI->APIId) && $rsAPI->APIId != '')
	{
		$apiType = $rsAPI->APIType;
		$apiKey = $rsAPI->APIKey;
		$serverURL = $rsAPI->ServerURL;
		$apiUserName = $rsAPI->AccountId;
		$apiName = stripslashes($rsAPI->APITitle);

		switch($serviceType)
		{
			case '0';
				$tblName = 'tbl_gf_codes';
				$statusCol = 'CodeStatusId';
				$serviceCol = 'PackageId';
				break;
			case '1';
				$tblName = 'tbl_gf_codes_slbf';
				$statusCol = 'CodeStatusId';
				$serviceCol = 'PackageId';
				break;
			case '2';
				$tblName = 'tbl_gf_log_requests';
				$statusCol = 'StatusId';
				$serviceCol = 'LogPackageId';
				break;
			case '3';
				$tblName = 'tbl_gf_retail_orders';
				$statusCol = 'OrderStatusId';
				$serviceCol = 'PackageId';
				break;
		}
		$objDBCD14->execute("UPDATE $tblName SET OrderAPIId = '$apiId', OrderAPIURL = '$serverURL', OrderAPIUserName = '$apiUserName', OrderAPIType = '$apiType', 
		OrderAPIKey = '$apiKey', OrderAPIServiceId = '$apiServiceId', OrderAPIName = '$apiName' WHERE $serviceCol = '$packageId' AND $statusCol = '1' AND OrderAPIId = 0");	
	}
}
function differenceInMinutes($toDate, $fromDate)
{
	$to_time = strtotime($toDate);
	$from_time = strtotime($fromDate);
	return round(abs($to_time - $from_time)/60, 0);
}
function serviceAPIHistory($packageId, $apiId, $extNetworkId, $currDtTm, $serviceType, $objDBCD14)
{
	$objDBCD14->execute("INSERT INTO tbl_gf_api_srv_history (PackageId, APIId, APIServiceId, DtTm, ServiceType)
	VALUES ('$packageId', '$apiId', '$extNetworkId', '$currDtTm', '$serviceType')");
}
function showAcceptedIMEIs($ids, $objDBCD14, $download = 0)
{
	$strIMEIs = '';
	$strCustomCols = '';
	$colIndex = 1;
	$lineBreaker = $download == 0 ? "<br />" : "\r\n";
	$startBoldTag = $download == 0 ? "<b>" : "";
	$endBoldTag = $download == 0 ? "</b>" : "";
	$rsFields = $objDBCD14->query("SELECT FieldColName FROM tbl_gf_custom_fields WHERE ServiceType = 0 ORDER BY FieldLabel");
	while($row = $objDBCD14->fetchNextObject($rsFields))
	{
		$strCustomCols .= ', '.$row->FieldColName.' AS Col'.$colIndex;
		$colIndex++;
	}
	$currDtTm = setDtTmWRTYourCountry($objDBCD14);
	$rsPData = $objDBCD14->query("SELECT A.PackageId, PackageTitle, IMEINo, ModelNo $strCustomCols FROM tbl_gf_codes A, tbl_gf_packages B WHERE A.PackageId = B.PackageId 
					AND CodeId IN ($ids) ORDER BY A.PackageId");
	$prevPackId = 0;
	while($row = $objDBCD14->fetchNextObject($rsPData))
	{
		$serviceName = stripslashes($row->PackageTitle);
		if($prevPackId > 0)
		{
			if($row->PackageId != $prevPackId)
			{
				if($download == '0')
					$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
				$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
								================================================================================================================$lineBreaker";
			}
		}
		else
		{
			if($download == '0')
				$strIMEIs .= "================================================================================================================$lineBreaker";
			$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
		}
		if($row->IMEINo != '')
			$strIMEIs .= $row->IMEINo;
		if($row->ModelNo != '')
			$strIMEIs .= ' '.$row->ModelNo;
		for($i = 1; $i < $colIndex; $i++)
		{
			$colName = 'Col'.$i;
			if(isset($row->$colName) && $row->$colName != '')
				$strIMEIs .= ' '.$row->$colName;
		}
		$strIMEIs .= "$lineBreaker";
		$prevPackId = $row->PackageId;
	}
	return $strIMEIs;
}
function showAcceptedRtlIMEIs($ids, $objDBCD14, $download = 0)
{
	$strIMEIs = '';
	$strCustomCols = '';
	$colIndex = 1;
	$lineBreaker = $download == 0 ? "<br />" : "\r\n";
	$startBoldTag = $download == 0 ? "<b>" : "";
	$endBoldTag = $download == 0 ? "</b>" : "";
	$rsFields = $objDBCD14->query("SELECT FieldColName FROM tbl_gf_custom_fields WHERE ServiceType = 0 ORDER BY FieldLabel");
	while($row = $objDBCD14->fetchNextObject($rsFields))
	{
		$strCustomCols .= ', '.$row->FieldColName.' AS Col'.$colIndex;
		$colIndex++;
	}
	$currDtTm = setDtTmWRTYourCountry($objDBCD14);
	$rsPData = $objDBCD14->query("SELECT A.PackageId, PackageTitle, IMEINo $strCustomCols FROM tbl_gf_retail_orders A, tbl_gf_retail_services B 
			WHERE A.PackageId = B.PackageId AND RetailOrderId IN ($ids) ORDER BY A.PackageId");
	$prevPackId = 0;
	while($row = $objDBCD14->fetchNextObject($rsPData))
	{
		$serviceName = stripslashes($row->PackageTitle);
		if($prevPackId > 0)
		{
			if($row->PackageId != $prevPackId)
			{
				if($download == '0')
					$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
				$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
								================================================================================================================$lineBreaker";
			}
		}
		else
		{
			if($download == '0')
				$strIMEIs .= "================================================================================================================$lineBreaker";
			$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
		}
		if($row->IMEINo != '')
			$strIMEIs .= $row->IMEINo;
		if($row->ModelNo != '')
			$strIMEIs .= ' '.$row->ModelNo;
		for($i = 1; $i < $colIndex; $i++)
		{
			$colName = 'Col'.$i;
			if(isset($row->$colName) && $row->$colName != '')
				$strIMEIs .= ' '.$row->$colName;
		}
		$strIMEIs .= "$lineBreaker";
		$prevPackId = $row->PackageId;
	}
	return $strIMEIs;
}
function showAcceptedFileOrders($ids, $objDBCD14, $download = 0)
{
	$strIMEIs = '';
	$lineBreaker = $download == 0 ? "<br />" : "\r\n";
	$startBoldTag = $download == 0 ? "<b>" : "";
	$endBoldTag = $download == 0 ? "</b>" : "";
	$currDtTm = setDtTmWRTYourCountry($objDBCD14);
	$rsPData = $objDBCD14->query("SELECT A.PackageId, PackageTitle, IMEINo $strCustomCols FROM tbl_gf_codes_slbf A, tbl_gf_packages B WHERE A.PackageId = B.PackageId 
						AND CodeId IN ($ids) ORDER BY A.PackageId");
	$prevPackId = 0;
	while($row = $objDBCD14->fetchNextObject($rsPData))
	{
		$serviceName = stripslashes($row->PackageTitle);
		if($prevPackId > 0)
		{
			if($row->PackageId != $prevPackId)
			{
				if($download == '0')
					$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
				$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
								================================================================================================================$lineBreaker";
			}
		}
		else
		{
			if($download == '0')
				$strIMEIs .= "================================================================================================================$lineBreaker";
			$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
		}
		if($row->IMEINo != '')
			$strIMEIs .= $row->IMEINo;
		$prevPackId = $row->PackageId;
	}
	return $strIMEIs;
}
function showAcceptedServerOrders($ids, $objDBCD14, $download = 0)
{
	$strIMEIs = '';
	$strCustomCols = '';
	$colIndex = 1;
	$lineBreaker = $download == 0 ? "<br />" : "\r\n";
	$startBoldTag = $download == 0 ? "<b>" : "";
	$endBoldTag = $download == 0 ? "</b>" : "";
	$CUST_COL_LBL = array();
	$rsFields = $objDBCD14->query("SELECT FieldLabel, FieldColName FROM tbl_gf_custom_fields WHERE ServiceType = 2 ORDER BY FieldLabel");
	$currDtTm = setDtTmWRTYourCountry($objDBCD14);
	while($row = $objDBCD14->fetchNextObject($rsFields))
	{
		$strCustomCols .= ', '.$row->FieldColName.' AS Col'.$colIndex;
		$CUST_COL_LBL['Col'.$colIndex] = $row->FieldLabel;
		$colIndex++;
	}
	$rsIPData = $objDBCD14->query("SELECT A.LogPackageId AS PackageId, LogPackageTitle $strCustomCols FROM tbl_gf_log_requests A, tbl_gf_log_packages B 
							WHERE A.LogPackageId = B.LogPackageId AND LogRequestId IN ($ids) ORDER BY A.LogPackageId");
	$prevPackId = 0;

	while($row = $objDBCD14->fetchNextObject($rsIPData))
	{
		$serviceName = stripslashes($row->LogPackageTitle);
		if($prevPackId > 0)
		{
			if($row->PackageId != $prevPackId)
			{
				if($download == '0')
					$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
				$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
								================================================================================================================$lineBreaker";
			}
		}
		else
		{
			if($download == '0')
				$strIMEIs .= "================================================================================================================$lineBreaker";
			$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
		}
		for($i = 1; $i < $colIndex; $i++)
		{
			$colName = 'Col'.$i;
			if(isset($row->$colName) && trim($row->$colName) != '')
			{
				if(isset($CUST_COL_LBL[$colName]) && $CUST_COL_LBL[$colName] != '')
					$strIMEIs .= ' '.$CUST_COL_LBL[$colName].':';
				$strIMEIs .= ' '.$row->$colName;
			}
		}
		$strIMEIs .= "$lineBreaker";
		$prevPackId = $row->PackageId;
	}
	return $strIMEIs;
}
function showAcceptedRtlServerOrders($ids, $objDBCD14, $download = 0)
{
	$strIMEIs = '';
	$strCustomCols = '';
	$colIndex = 1;
	$lineBreaker = $download == 0 ? "<br />" : "\r\n";
	$startBoldTag = $download == 0 ? "<b>" : "";
	$endBoldTag = $download == 0 ? "</b>" : "";
	$CUST_COL_LBL = array();
	$rsFields = $objDBCD14->query("SELECT FieldLabel, FieldColName FROM tbl_gf_custom_fields WHERE ServiceType = 2 ORDER BY FieldLabel");
	$currDtTm = setDtTmWRTYourCountry($objDBCD14);
	while($row = $objDBCD14->fetchNextObject($rsFields))
	{
		$strCustomCols .= ', '.$row->FieldColName.' AS Col'.$colIndex;
		$CUST_COL_LBL['Col'.$colIndex] = $row->FieldLabel;
		$colIndex++;
	}
	$rsIPData = $objDBCD14->query("SELECT A.PackageId, PackageTitle $strCustomCols FROM tbl_gf_retail_orders A, tbl_gf_retail_services B 
							WHERE A.PackageId = B.PackageId AND RetailOrderId IN ($ids) ORDER BY A.PackageId");
	$prevPackId = 0;

	while($row = $objDBCD14->fetchNextObject($rsIPData))
	{
		$serviceName = stripslashes($row->PackageTitle);
		if($prevPackId > 0)
		{
			if($row->PackageId != $prevPackId)
			{
				if($download == '0')
					$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
				$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
								================================================================================================================$lineBreaker";
			}
		}
		else
		{
			if($download == '0')
				$strIMEIs .= "================================================================================================================$lineBreaker";
			$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
		}
		for($i = 1; $i < $colIndex; $i++)
		{
			$colName = 'Col'.$i;
			if(isset($row->$colName) && trim($row->$colName) != '')
			{
				if(isset($CUST_COL_LBL[$colName]) && $CUST_COL_LBL[$colName] != '')
					$strIMEIs .= ' '.$CUST_COL_LBL[$colName].':';
				$strIMEIs .= ' '.$row->$colName;
			}
		}
		$strIMEIs .= "$lineBreaker";
		$prevPackId = $row->PackageId;
	}
	return $strIMEIs;
}
function replaceRN($message)
{
	return str_replace('\r\n','<br />', $message);	
}
function replaceBRTag($str)
{
	return str_replace('<br />', "\r\n", $str);
}
function ifIMEIValid($imei)
{
	if((trim($str) != '') && ($str <> 0))
	{
		$odd = !strlen($str)%2;
		$sum = 0;
		for($i = 0; $i < strlen($str); ++$i)
		{
			$n = 0 + $str[$i];
			$odd=!$odd;
			if($odd)
			{
				$sum+=$n;
			}
			else
			{
				$x=2*$n;
				$sum+=$x>9?$x-9:$x;
			}
		}
	}
	else
	{
		$sum = 11;
	}
	return(($sum%10)==0);
}
function convertPrice($price)
{
	if(isset($_SESSION['ConversionRate']) && $_SESSION['ConversionRate'] > 0)
		$price = $price * $_SESSION['ConversionRate'];
	return roundMe($price);
}
function changePricesAsPerCustomer($currencyId, $TODAY_DT_TM, $objDBCD14)
{
	
	//================================ UPDATE CART ITEMS WITH GROUP PRICES ============================//
	if(isset($_SESSION['EUserPriceGroupId']) && $_SESSION['EUserPriceGroupId'] > 0 && $_SESSION['EUserPriceGroupId'] != '')
	{
		foreach ($_SESSION["CART_PRODUCTS"] as $cartItem)
		{
			$productPrice = getProductGroupPrice($_SESSION['GSM_FUS_ECustomerId'], $currencyId, $cartItem['productId'], $cartItem['productPrice'], $cartItem['productQty'], $objDBCD14);
			$productPrice = ifProductInPromotion($cartItem['productId'], $productPrice, $TODAY_DT_TM, $cartItem['promoStDt'], $cartItem['promoEndDt'], $cartItem['promoDiscount'],
			$objDBCD14);
			if($productPrice != '0')
			{
				$_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productPrice"] = roundMe($productPrice);
				$cartSubTotal += roundMe($_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productPrice"] * $_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productQty"]);
				$_SESSION['CART_TOTAL'] = roundMe($cartSubTotal);
			}
		}
	}
	//================================ UPDATE CART ITEMS WITH GROUP PRICES ============================//
	else
	{
		$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyId, Currency, CurrencySymbol, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$currencyId'");
		if (isset($rwCurr->ConversionRate) && $rwCurr->ConversionRate != '')
		{
			$_SESSION['CurrencyID'] = $rwCurr->CurrencyId; 
			$_SESSION['Currency'] = $rwCurr->Currency;
			$_SESSION['CurrencySymbol'] = $rwCurr->CurrencySymbol;
		}
		//================================ UPDATE CART ITEMS AS PER CURRENCY RATE ============================//
		if(isset($_SESSION["CART_PRODUCTS"]) && count($_SESSION["CART_PRODUCTS"]) > 0)
		{
			$cartSubTotal = 0;
			foreach ($_SESSION["CART_PRODUCTS"] as $cartItem)
			{
				$productPrice = $_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productOriginalPrice"] * $rwCurr->ConversionRate;
				$productPrice = ifProductInPromotion($_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productId"], $productPrice, $TODAY_DT_TM, $cartItem['promoStDt'], $cartItem['promoEndDt'], $cartItem['promoDiscount'], $objDBCD14);
				$_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productPrice"] = number_format($productPrice, 2, '.', '');
				$cartSubTotal += roundMe($_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productPrice"] * $_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productQty"]);
				$_SESSION['CART_TOTAL'] = roundMe($cartSubTotal);
			}
		}	
		//================================ UPDATE CART ITEMS AS PER CURRENCY RATE ============================//
	}
}
function getProductGroupPrice($userId, $currencyId, $productId, $prodPrice, $quantity, $objDBCD14)
{
	$rsPackPrice = $objDBCD14->queryUniqueObject("SELECT PackageId, Price FROM tbl_gf_customers A, tbl_gf_plans_packages_prices B WHERE A.PricePlanId = B.PlanId 
		AND B.CurrencyId = '$currencyId' AND PackageId = '$productId' AND ServiceType = '3' AND CustomerId = '$userId' AND PricePlanId = '".$_SESSION['EUserPriceGroupId']."'");
	if (isset($rsPackPrice->Price) && $rsPackPrice->Price != '')
	{
		$prodPrice = number_format($rsPackPrice->Price, 2, '.', '');
	}
	else
	{
		$prodPrice = convertPrice($prodPrice);
	}
	$prodPrice = ifGroupBulkQuantity($productId, $prodPrice, $quantity, $objDBCD14);
	return $prodPrice;
}
function getProductPrice($productId, $prodPrice, $promoStartDate, $promoEndDate, $promoDiscount, $TODAY_DT_TM, $quantity, $objDBCD14)
{
	if(isset($_SESSION['EUserPriceGroupId']) && $_SESSION['EUserPriceGroupId'] > 0 && $_SESSION['EUserPriceGroupId'] != '')
	{
		$prodPrice = getProductGroupPrice($_SESSION['GSM_FUS_ECustomerId'], $_SESSION['CurrencyID'], $productId, $prodPrice, $quantity, $objDBCD14);
	}
	else
	{
		$prodPrice = ifBulkQuantity($productId, $prodPrice, $quantity, $objDBCD14);
		$prodPrice = convertPrice($prodPrice);
	}
	$prodPrice = ifProductInPromotion($productId, $prodPrice, $TODAY_DT_TM, $promoStartDate, $promoEndDate, $promoDiscount, $objDBCD14);
	return $prodPrice;
}
function ifBulkQuantity($productId, $prodPrice, $quantity, $objDBCD14)
{
	$rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_product_bulk_prices WHERE ProductId = '$productId' AND MinQty <= '$quantity' AND MaxQty >= '$quantity'");
	if (isset($rsPrice->Price) && $rsPrice->Price != '')
	{
		$prodPrice = number_format($rsPrice->Price, 2, '.', '');
	}
	return $prodPrice;
}
function ifGroupBulkQuantity($productId, $prodPrice, $quantity, $objDBCD14)
{
	$rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_product_bulk_group_prices WHERE ProductId = '$productId' AND GroupId = '".$_SESSION['EUserPriceGroupId']."' 
	AND MinQty <= '$quantity' AND MaxQty >= '$quantity'");
	if (isset($rsPrice->Price) && $rsPrice->Price != '')
	{
		$prodPrice = number_format($rsPrice->Price, 2, '.', '');
	}
	return $prodPrice;
}
function getOriginalProductPrice($productId, $prodPrice, $objDBCD14)
{
	$rsPrice = $objDBCD14->queryUniqueObject("SELECT ProductPrice FROM tbl_gf_products WHERE ProductId = '$productId'");
	if (isset($rsPrice->ProductPrice) && $rsPrice->ProductPrice != '')
	{
		$prodPrice = number_format($rsPrice->ProductPrice, 2, '.', '');
	}
	return $prodPrice;
}
function ifProductInPromotion($productId, $prodPrice, $currDt, $stDt, $endDt, $discount, $objDBCD14)
{
	if(is_numeric($discount) && $stDt != '0000-00-00' && $endDt != '0000-00-00')
	{
		$arr = explode(' ', $currDt);
		if(isset($arr[0]) && $arr[0] != '')
		{
			$daysFromStDt = daysDiff($stDt, $arr[0]);
			$daysFromEndDt = daysDiff($endDt, $arr[0]);
			if($daysFromStDt >= 0 && $daysFromEndDt <= 0)
			{
				$discountedPrice = convertPrice($discount);
				$prodPrice = $prodPrice - $discountedPrice;
				$prodPrice = number_format($prodPrice, 2, '.', '');
			}
		}
	}
	return $prodPrice;
}
function ifPromoDiscountApplied($currDt, $stDt, $endDt)
{
	$discountApplied = 0;
	if($stDt != '0000-00-00' && $endDt != '0000-00-00')
	{
		$arr = explode(' ', $currDt);
		if(isset($arr[0]) && $arr[0] != '')
		{
			$daysFromStDt = daysDiff($stDt, $arr[0]);
			$daysFromEndDt = daysDiff($endDt, $arr[0]);
			if($daysFromStDt >= 0 && $daysFromEndDt <= 0)
			{
				$discountApplied = '1';
			}
		}
	}
	return $discountApplied;
}
function eRegistrationEmail($email, $name, $ip, $userId, $uName, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents('27', $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#");
	$replacedData = array($name, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
	$subject = str_replace($placeholders, $replacedData, $subject);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function deleteCustomer($userIds, $objDBCD14)
{
	$objDBCD14->execute("DELETE FROM tbl_gf_orders WHERE CustomerId IN ($userIds)");
	$objDBCD14->execute("DELETE FROM tbl_gf_order_payments WHERE CustomerId IN ($userIds)");
	$objDBCD14->execute("DELETE FROM tbl_gf_customers WHERE CustomerId IN ($userIds)");
}
function shopRegistrationEmail($email, $name, $ip, $userId, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents('28', $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#ACTIVATION_LINK#");
	$replacedData = array($name, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', 
	'<a href="http://'.$arr[3].'/shop-activateclient.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($email).'">http://'.$arr[3].'/shop-activateclient.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($email).'</a>');
	$subject = str_replace($placeholders, $replacedData, $subject);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function getCartItemsWeight()
{
	$totalWeight = 0;
	foreach ($_SESSION["CART_PRODUCTS"] as $cartItm)
	{
		$quantity = $cartItm['productQty'];
		$weight = $cartItm['productWeight'] == '' ? 0 : $cartItm['productWeight'];
		if($cartItm['isShipping'] == '1')
		{
			
			$totalWeight += $weight * $quantity;
		}
	}
	return $totalWeight;
}
function calculateShipping($methodId, $countryId, $currencyId, $amount, $objDBCD14)
{
	$SHIPPING_AMOUNT = 0;
	$totalCartWeight = 0;
	$totalCartWeight = getCartItemsWeight();
	if($totalCartWeight == '')
		$totalCartWeight = 0;
	//$rw = $objDBCD14->queryUniqueObject("SELECT ShippingAmount FROM tbl_gf_shipping_prices WHERE CountryId = '$countryId' AND MethodId = '$methodId'");
	$rw = $objDBCD14->queryUniqueObject("SELECT ShippingRate FROM tbl_gf_shipping_rates A, tbl_gf_zone_country B WHERE A.ZoneId = B.ZoneId AND CountryId = '$countryId' 
					AND ShippingMethodId = '$methodId' AND $totalCartWeight BETWEEN FromWeight AND ToWeight");
	
	if(isset($rw->ShippingRate) && is_numeric($rw->ShippingRate) && $rw->ShippingRate > 0)
	{
		$SHIPPING_AMOUNT = $rw->ShippingRate;
	}
	else
	{
		$rw = $objDBCD14->queryUniqueObject("SELECT ShippingRate FROM tbl_gf_shipping_rates A, tbl_gf_zone_country B WHERE A.ZoneId = B.ZoneId AND CountryId = '$countryId' 
					AND ShippingMethodId = '$methodId' ORDER BY ShippingRate DESC");
		if(isset($rw->ShippingRate) && is_numeric($rw->ShippingRate) && $rw->ShippingRate > 0)
		{
			$SHIPPING_AMOUNT = $rw->ShippingRate;
		}
	}
	/*
	else
	{
		$rw = $objDBCD14->queryUniqueObject("SELECT ShippingAmount FROM tbl_gf_shipping_method WHERE MethodId = '$methodId'");
		if(isset($rw->ShippingAmount) && is_numeric($rw->ShippingAmount) && $rw->ShippingAmount > 0)
		{
			$SHIPPING_AMOUNT = $rw->ShippingAmount;
		}
	}*/
	//======================= CHECK FOR FREE SHIPPING ===================================//
/*
	if($countryId > 0)
	{
		$rw = $objDBCD14->queryUniqueObject("SELECT MinShippingAmount FROM tbl_gf_shipping_country WHERE CountryId = '$countryId' AND FreeShipping = '1'");
		if (isset($rw->MinShippingAmount) && $rw->MinShippingAmount != '')
		{
			if($amount >= $rw->MinShippingAmount)
				$SHIPPING_AMOUNT = 0;
		}
	}*/
	//======================= CHECK FOR FREE SHIPPING ===================================//
	return convertPrice($SHIPPING_AMOUNT);
}
function bulkQuantity_ServerService($packId, $quantity, $userId, $objDBCD14)
{
	$rw = $objDBCD14->queryUniqueObject("SELECT PricePlanId FROM tbl_gf_users WHERE UserId = '$userId'");
	$price = '0';
	if (isset($rw->PricePlanId) && $rw->PricePlanId > 0)
	{
		$rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_server_bulk_group_prices WHERE ServiceId = '$packId' AND GroupId = '".$rw->PricePlanId."' 
		AND MinQty <= '$quantity' AND MaxQty >= '$quantity'");
		if (isset($rsPrice->Price) && $rsPrice->Price != '')
		{
			//$price = number_format($rsPrice->Price, 2, '.', '');
			$price = $rsPrice->Price;
		}
		else
		{
			$rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_server_bulk_group_prices WHERE ServiceId = '$packId' AND GroupId = '".$rw->PricePlanId."' 
					AND MaxQty < '$quantity' ORDER BY Id DESC");
			if (isset($rsPrice->Price) && $rsPrice->Price != '')
			{
				//$price = number_format($rsPrice->Price, 2, '.', '');
				$price = $rsPrice->Price;
			}
		}
	}
	else
	{
		$rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_server_bulk_prices WHERE ServiceId = '$packId' AND MinQty <= '$quantity' AND MaxQty >= '$quantity'");
		if (isset($rsPrice->Price) && $rsPrice->Price != '')
		{
			//$price = number_format($rsPrice->Price, 2, '.', '');
			$price = $rsPrice->Price;
		}
		else
		{
			$rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_server_bulk_prices WHERE ServiceId = '$packId' AND MaxQty < '$quantity' ORDER BY Id DESC");
			if (isset($rsPrice->Price) && $rsPrice->Price != '')
			{
				//$price = number_format($rsPrice->Price, 2, '.', '');
				$price = $rsPrice->Price;
			}
		}
	}
	return $price;
}
function array_repeat($arr)
{
	if(!is_array($arr))
		return $arr;
	$arr1 = array_unique($arr);
	$arr3 = array_diff_key($arr,$arr1);
	return array_values(array_filter(array_unique($arr3)));
}
function getOrderCustomData($orderId, $sc, $objDBCD14)
{
	switch($sc)
	{
		case '0': // IMEI Orders
			$tblOrders = 'tbl_gf_codes';
			$orderCol = 'CodeId';
			break;
		case '2': // Server Orders
			$tblOrders = 'tbl_gf_log_requests';
			$orderCol = 'LogRequestId';
			break;
	}
	$rw = $objDBCD14->queryUniqueObject("SELECT OrderData FROM $tblOrders WHERE $orderCol = '$orderId'");
	return $rw->OrderData;	
}
function daysHoursMinsDifferenceInDates($dt1, $dt2)
{
	$time1 = strtotime($dt1);
	$time2 = strtotime($dt2);
	$diff = abs($time2 - $time1);
	$years = floor($diff / (365*60*60*24)); 
	$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
	$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24) / (60*60*24));
	$hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
	$minutes  = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60); 

	$strData = '';
	if($days > 0)
		$strData = $days." Days ";
	if($hours > 0)
		$strData .= $hours." Hours ";
	if($minutes > 0)
		$strData .= $minutes." Minutes";
	return $strData;
}
function addMinutesToDtTm($dt, $mins)
{
	$newtimestamp = strtotime("$dt + $mins minute");
	return date('Y-m-d H:i:s', $newtimestamp);
}
function getDefaultPlansPrices($sc, $objDBCD14, $currencyId, $categoryId = 0)
{
	$PACK_PRICES = array();

	switch($sc)
	{
		case '0': // IMEI services
			$tblPckName = 'tbl_gf_packages';
			$colId = 'PackageId';
			break;
		case '1': // File services
			$tblPckName = 'tbl_gf_packages';
			$colId = 'PackageId';
			break;
		case '2': // Server services
			$tblPckName = 'tbl_gf_log_packages';
			$colId = 'LogPackageId';
			break;
	}	
	if($categoryId > 0)
		$query = "SELECT PlanId, A.PackageId, Price FROM tbl_gf_plans_packages_prices A, $tblPckName B WHERE A.PackageId = B.$colId AND A.ServiceType = '$sc' 
					AND CategoryId = '$categoryId' AND CurrencyId = '$currencyId'";
	else
		$query = "SELECT PlanId, PackageId, Price FROM tbl_gf_plans_packages_prices WHERE ServiceType = '$sc' AND CurrencyId = '$currencyId'";
	$rs = $objDBCD14->query($query);
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$PACK_PRICES[$row->PlanId][$row->PackageId] = roundMe($row->Price);
	}
	return $PACK_PRICES;
}
function extractFloatFromString($str)
{
	return (float) filter_var( $str, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION );	
}
function newShopOrderEmail($paymentId, $arr, $objDBCD14, $supplierEmail = '')
{
	$rsOrder = $objDBCD14->queryUniqueObject("SELECT OrderId, A.FirstName, B.LastName, A.Email, C.PaymentMethod, A.Address, A.City, A.State, A.Mobile, Country, 
			CONCAT(Method, ' (', DeliveryTime, ')') AS ShippingMethod, F.PaymentStatus, A.Currency, CartAmount, A.ShippingAmount, PaymentFee, OrderAmount, Notes 
			FROM tbl_gf_orders A, tbl_gf_order_payments B, tbl_gf_payment_methods C, tbl_gf_countries D, tbl_gf_shipping_method E, tbl_gf_ecommerce_pstatus F  
			WHERE A.PaymentId = B.OrderPaymentId AND B.PaymentMethod = C.PaymentMethodId AND A.CountryId = D.CountryId AND A.ShippingMethodId = E.MethodId 
			AND B.PaymentStatus = F.PaymentStatusId AND A.PaymentId = '$paymentId'");
	if (isset($rsOrder->OrderId) && $rsOrder->OrderId != '')
	{
		$orderNo = $rsOrder->OrderId;
		$cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
		$email = $rsOrder->Email;
		$currency = $rsOrder->Currency;
	}
	if($email != '')
	{
		$cartAmount = roundMe($rsOrder->CartAmount).' '.$currency;
		$shippingAmount = roundMe($rsOrder->ShippingAmount).' '.$currency;
		$fee = roundMe($rsOrder->PaymentFee).' '.$currency;
		$orderAmount = roundMe($rsOrder->OrderAmount).' '.$currency;
		
		$cart = getCartHTML($orderNo, $currency, $objDBCD14);
		
		$shippingDetails = '<p style="margin: 0">'.stripslashes($rsOrder->Address).'</p><p style="margin: 0">'.stripslashes($rsOrder->State).'</p><p style="margin: 0">'.stripslashes($rsOrder->City).'</p><p style="margin: 0">'.stripslashes($rsOrder->Zip).'</p><p style="margin: 0">'.stripslashes($rsOrder->Country).'<p style="margin: 0">'.stripslashes($rsOrder->Mobile).'</p>';
		list($subject, $contents, $sendCopy) = getEmailContents('30', $objDBCD14);			
		$placeholders  = array("#NAME#", "#ORDER_NO#", "#PAYMENT_METHOD#", "#SHIPPING_METHOD#", "#SHIPPING_DETAILS#", "#PAYMENT_STATUS#", "#CART_PRICE#", "#SHIPPING_AMOUNT#", 
		"#CART_FEE#", "#CART_AMOUNT#", "#CART#", "#NOTES#", "#COMPANY_NAME#", "#LOGIN_LINK#");
		$replacedData = array($cName, $orderNo, stripslashes($rsOrder->PaymentMethod), stripslashes($rsOrder->ShippingMethod), $shippingDetails, 
		stripslashes($rsOrder->PaymentStatus), $cartAmount, $shippingAmount, $fee, $orderAmount, $cart, $rsOrder->Notes == '' ? '-' : stripslashes($rsOrder->Notes), 
		stripslashes($arr[2]), getBaseUrl().'shop/login');
		$subject = str_replace("#COMPANY_NAME#", stripslashes($arr[2]), $subject);

		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		if($supplierEmail != '')
			sendMail($objDBCD14, $supplierEmail, $arr[0], $arr[1], $subject, $emailMsg, '', '');
		else
			sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
	}
}
function getCartHTML($id, $currency, $objDBCD14)
{
	$rsCart = $objDBCD14->query("SELECT A.*, ProductName, Picture FROM tbl_gf_cart A, tbl_gf_products B WHERE A.ProductId = B.ProductId AND A.OrderId = '$id' ORDER BY CartId");
	$count = $objDBCD14->numRows($rsCart);
	$cart = '';
	if($count != 0)
	{
		$rsFields = $objDBCD14->query("SELECT DISTINCT A.FieldId, FieldLabel, FieldType, FieldColName FROM tbl_gf_efields A, tbl_gf_product_fields B WHERE A.FieldId = B.FieldId 
					ORDER BY FieldLabel");
		$rsStngs = $objDBCD14->queryUniqueObject('SELECT Theme FROM tbl_gf_email_settings WHERE Id = 1');
		$THEME = $rsStngs->Theme;

		$itemTotal = 0;
		while($row = $objDBCD14->fetchNextObject($rsCart))
		{
			$itemTotal = $row->Price * $row->Quantity;
			$itemTotal = roundMe($itemTotal).' '.$currency;
			$pic = $row->Picture == '' ? 'template1/img/products/product.jpg' : "uplds$THEME/".$row->Picture;
			$pic = getDomainName().'/'.$pic;
			$itemOptions = '';
			while($rowFld = $objDBCD14->fetchNextObject($rsFields))
			{
				$fldColName = $rowFld->FieldColName;
				if(isset($row->$fldColName) && $row->$fldColName != '')
				{
					$itemOptions .= '<b>'.$rowFld->FieldLabel.': </b>';
					$itemOptions .= $row->$fldColName.'<br />';
				}
			}
			$cart .= '
            <tr>
	            <td>
                    <div style="float: left; width: 9%">
                        <a href="./#NOP" onclick="return false" rel="noreferrer"><img style="float: left; margin-right: 15px; width: 100%" src="'.$pic.'" class="m_-1745578390758302642m_5039124010708184881CToWUd" /></a>
                    </div>
                    <div style="float: right; width: 90%">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
	                        <tbody>
    	                    <tr>
        		                <td>
                                    <div style="float: left; width: 82%; margin-bottom: 20px">
                                        <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                        <tbody>
                                        <tr>
                                            <td style="color: #222; padding-bottom: 5px; font-size: 12px">'.stripslashes($row->ProductName).'</td>
			                            </tr>                          
                                        <tr>
                                            <td style="color: #999; font-size: 12px">
                                                Quantity:
                                                <span style="color: #222"> '.$row->Quantity.' </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="color: #999; font-size: 12px">                              
                                                '.$itemOptions.'
                                            </td>
										</tr>
                                        <tr>
                                            <td style="color: #999"></td>
										</tr>
										</tbody>
                                        </table>
									</div>
                                    <div style="float: right; width: 18%">
                                        <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                        <tbody>';
										if($row->PromoDiscount > 0)
										{
											$cart .= '
												<tr>
													<td align="right" style="font-size: 10px; text-decoration: line-through; color: #999">'.roundMe($row->PromoDiscount).' '.$currency.'</td>
												</tr>';
										}
										$cart .= '
                                            <tr>
                                                <td align="right" style="color: #222; font-size: 12px"><span style="font-weight: bold">'.$itemTotal.'</span></td>
                                            </tr>
                                        </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
							</tbody>
						</table>
                    </div>
                </td>
            </tr>';

		}
	}
	else
	{
		$cart = '<tr><td><strong>No item found</strong></td></tr>';
	}
	return $cart;
}
function deleteProduct($prodId, $objDBCD14)
{
	$objDBCD14->execute("DELETE FROM tbl_gf_product_bulk_group_prices WHERE ProductId = '$prodId'");
	$objDBCD14->execute("DELETE FROM tbl_gf_product_bulk_prices WHERE ProductId = '$prodId'");
	$objDBCD14->execute("DELETE FROM tbl_gf_product_categories WHERE ProductId = '$prodId'");
	$objDBCD14->execute("DELETE FROM tbl_gf_product_field_values WHERE ProductId = '$prodId'");
	$objDBCD14->execute("DELETE FROM tbl_gf_product_fields WHERE ProductId = '$prodId'");
	$objDBCD14->execute("DELETE FROM tbl_gf_product_reviews WHERE ProductId = '$prodId'");
	$objDBCD14->execute("DELETE FROM tbl_gf_products WHERE ProductId = '$prodId'");
}
function sendGeneralEmail($email, $fromName, $fromEmail, $toName, $subject, $message1, $message2, $objDBCD14, $bcc = '', $subInEmail = '', $attachment = '')
{
	list($subject1, $contents, $sendCopy1) = getEmailContents('34', $objDBCD14);
	if($email != '')
	{
		if($subInEmail != '')
		{
			$subInEmail = '<div style="padding: 5px 0 15px 0; margin: 0"><p style="background: #bce8f1; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">'.$subInEmail.'</p></div>';
		}
		if($message1 != '')
		{
			$message1 = '<div style="padding: 5px 0 15px 0; margin: 0"><p style="background: #d6e9c6; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">'.$message1.'</p></div>';
		}
		if($message2 != '')
		{
			$message2 = '<div style="padding: 5px 0 15px 0; margin: 0">'.$message2.'</div>';
		}
			
		$placeholders  = array("#NAME#", "#CONTENTS1#", "#CONTENTS2#");
		$replacedData = array($toName, $subInEmail.$message1, $message2);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $email, $fromName, $fromEmail, $subject, $emailMsg, '', $bcc, '', $attachment);
	}
}
function getUserCredits($userId, $objDBCD14)
{
	require_once("include/php/crypt.php");
	$crypt = new crypt;
	$crypt->crypt_key($userId);
	$points = 0;
	$row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
	if (isset($row->Credits) && $row->Credits != '')
		$points = $row->Credits;	

	$userCredits = $crypt->decrypt($points);
	return roundMe($userCredits);	
}
function orderVerificationEmail($orderType, $BACKEND_FOLDER, $orderNo, $service, $code, $credits, $ip, $orderDt, $objDBCD14, $imei = '', $vData = '')
{
	$imeiRow = '';
	$vLnkRow = '';
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents('35', $objDBCD14);
	if($imei != '')
	{
		$imeiRow = '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
                    <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">IMEI #:</p>
				</td>
				<td valign="top" align="left">
					<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$imei.'</p>
				</td>
			</tr>';
	}
	if($vData != '')
	{
		$vLnkRow = '<tr>
				<td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
                    <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">GSX Data/Video Link:</p>
				</td>
				<td valign="top" align="left">
					<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$vData.'</p>
				</td>
			</tr>';
	}
	if($orderType == '0')
	{
		$lnk = '<a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'verifyorders.php" style="color: #08a2f8" target="_blank">here</a>';
		$subject = 'IMEI Order for verification!';
		$alertMsg = 'New Imei Order came for Verification';
	}
	else if($orderType == '1')
	{
		$lnk = '<a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'verifyorders.php" style="color: #08a2f8" target="_blank">here</a>';
		$subject = 'File Order for verification!';
		$alertMsg = 'New File Order came for Verification';
	}
	else if($orderType == '2')
	{
		$lnk = '<a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'verifyorders.php" style="color: #08a2f8" target="_blank">here</a>';
		$subject = 'Server Order for verification!';
		$alertMsg = 'New Server Order came for Verification';
	}
	$placeholders  = array("#ORDER_NO#", "#SERVICE#", "#IMEI#", "#CODE#", "#CREDITS#", "#IP#", "#ORDER_DATE#", "#VIDEO_LINK#", "#ORDER_ADMIN_LINK#", "#MESSAGE#");
	$replacedData = array($orderNo, $service, $imeiRow, $code, $credits, $ip, $orderDt, $vLnkRow, $lnk, $alertMsg);
	$subject = str_replace($placeholders, $replacedData, $subject);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg);
}
function getTicketDetails($id, $objDBCD14)
{
	$userName = '';
	$userEmail = '';
	$subject = '';
	$tcktNo = '';
	$category = '';
	$priority = '';
	$department = '';
	$status = '';
	$date = '';
	$ip = '';
	$msg = '';
	$deptEmail = '';
	$name = '';
	$row = $objDBCD14->queryUniqueObject("SELECT UserName, UserEmail, Subject, TicketNo, TcktCategory, TcktPriority, DeptName, TcktStatus, DATE(DtTm) AS Dt, A.IP, Message, 
	DeptEmail, F.FirstName, F.LastName FROM tbl_gf_tickets A, tbl_gf_tckt_category B, tbl_gf_tckt_priority C, tbl_gf_tckt_dept D, tbl_gf_tckt_status E, tbl_gf_users F 
	WHERE A.CategoryId = B.TcktCategoryId AND A.PriorityId = C.TcktPriorityId AND A.DepartmentId = D.DeptId AND A.StatusId = E.TcktStatusId AND A.UserId = F.UserId 
	AND TicketId = '$id'");
	if (isset($row->TicketNo) && $row->TicketNo != '')
	{
		$userName = stripslashes($row->UserName);
		$userEmail = stripslashes($row->UserEmail);
		$name = stripslashes($row->FirstName).' '.stripslashes($row->LastName);
		$subject = stripslashes($row->Subject);
		$tcktNo = $row->TicketNo;
		$category = stripslashes($row->TcktCategory);
		$priority = stripslashes($row->TcktPriority);
		$department = stripslashes($row->DeptName);
		$status = stripslashes($row->TcktStatus);
		$date = $row->Dt;
		$ip = $row->IP;
		$msg = stripslashes($row->Message);
		$deptEmail = stripslashes($row->DeptEmail);
	}
	return array($userName, $userEmail,	$subject, $tcktNo, $category, $priority, $department, $status, $date, $ip, $msg, $deptEmail, $name);
}
function convertNextLineToBRTag($message)
{
	$message = nl2br($message);
	return trim($message);
}
function validIMEI($imei)
{
	if((trim($imei) != '') && ($imei <> 0))
	{
		$odd = !strlen($imei)%2;
		$sum = 0;
		for($i = 0; $i < strlen($imei); ++$i)
		{
			$n=0+$imei[$i];
			$odd=!$odd;
			if($odd)
			{
				$sum+=$n;
			}
			else
			{
				$x=2*$n;
				$sum+=$x>9?$x-9:$x;
			}
		}
	}
	else
	{
    	$sum = 11;
	}
	return(($sum%10)==0);
}
function checkCustomField($field, $value)
{
	$strError = '';
	$arr = explode('|', $field);
	if(trim($value) == '')
	{
		$strError = $arr[0].' is required, ';
	}
	/*
	if($arr[1] > 0 && $value != '')
	{
		if(strlen($value) != $arr[1])
			$strError .= 'Invalid length for '.$arr[0].', ';
	}*/
	return $strError;
}
function encryptAPIKey($key, $password, $iv_len)
{
	$key .= "\x13";
	$n = strlen($key);
	if ($n % 16) $key .= str_repeat("\0", 16 - ($n % 16));
	$i = 0;
	$enc_text = get_rnd_iv($iv_len);
	$iv = substr($password ^ $enc_text, 0, 512);
	while ($i < $n)
	{
	   $block = substr($key, $i, 16) ^ pack('H*', md5($iv));
	   $enc_text .= $block;
	   $iv = substr($block . $iv, 0, 512) ^ $password;
	   $i += 16;
	}
	return base64_encode($enc_text);
}
function decryptAPIKey($enc_text, $password, $iv_len)
{
   $enc_text = base64_decode($enc_text);
   $n = strlen($enc_text);
   $i = $iv_len;
   $key = '';
   $iv = substr($password ^ substr($enc_text, 0, $iv_len), 0, 512);
   while ($i < $n) {
	   $block = substr($enc_text, $i, 16);
	   $key .= $block ^ pack('H*', md5($iv));
	   $iv = substr($block . $iv, 0, 512) ^ $password;
	   $i += 16;
   }
   return preg_replace('/\\x13\\x00*$/', '', $key);
}	
function checkDBIMEIOrder($imeiNo, $packageId, $orderId, $objDBCD14)
{
	$rwCode = $objDBCD14->queryUniqueObject("SELECT CodeId FROM tbl_gf_codes WHERE IMEINo = '$imeiNo' AND PackageId = '$packageId' AND CodeStatusId IN (2, 4)");
	if(isset($rwCode->CodeId) && $rwCode->CodeId != '')
	{
		$objDBCD14->execute("UPDATE tbl_gf_codes SET CodeStatusId = '4', LinkedOrderId = '".check_input($rwCode->CodeId, $objDBCD14->dbh)."' WHERE CodeId = '$orderId'");
	}
	else
	{
		$objDBCD14->execute("UPDATE tbl_gf_codes SET OrderType = '1' WHERE CodeId = '$orderId'");
	}
}
function checkDBFileOrder($imeiNo, $packageId, $orderId, $objDBCD14)
{
	$rwCode = $objDBCD14->queryUniqueObject("SELECT CodeId FROM tbl_gf_codes_slbf WHERE IMEINo = '$imeiNo' AND PackageId = '$packageId' AND CodeStatusId IN (2, 4)");
	if(isset($rwCode->CodeId) && $rwCode->CodeId != '')
	{
		$objDBCD14->execute("UPDATE tbl_gf_codes_slbf SET CodeStatusId = '4', LinkedOrderId = '".check_input($rwCode->CodeId, $objDBCD14->dbh)."' WHERE CodeId = '$orderId'");		
	}
	else
	{
		$objDBCD14->execute("UPDATE tbl_gf_codes_slbf SET OrderType = '1' WHERE CodeId = '$orderId'");
	}
}
function checkDBServerOrder($serialNo, $packageId, $orderId, $objDBCD14)
{
	$rwCode = $objDBCD14->queryUniqueObject("SELECT LogRequestId FROM tbl_gf_log_requests WHERE serialno_U4L6 = '$serialNo' AND LogPackageId = '$packageId' AND StatusId IN (2,4)");
	if(isset($rwCode->LogRequestId) && $rwCode->LogRequestId != '')
	{
		$objDBCD14->execute("UPDATE tbl_gf_log_requests SET StatusId = '4', LinkedOrderId = '".check_input($rwCode->LogRequestId, $objDBCD14->dbh)."' 
						WHERE LogRequestId = '$orderId'");		
	}
	else
	{
		$objDBCD14->execute("UPDATE tbl_gf_log_requests SET OrderType = '1' WHERE LogRequestId = '$orderId'");
	}
}
function replicateService($serviceId, $newTitle, $objDBCD14)
{
	$objDBCD14->execute("INSERT INTO tbl_gf_packages (PackageTitle, PackagePrice, ExternalNetworkId, APIId, CategoryId, TimeTaken, MustRead, sl3lbf, DisablePackage, 
					ToolForUnlockBase, DuplicateIMEIsNotAllowed, SEOURLName, MetaKW, HTMLTitle, FileName, MetaTags, IMEIFieldType, NewTplType, SuccessTplType, CancelledTplType, 
					NewTplSubject, NewTplBody, SuccessTplSubject, SuccessTplBody, CancelTplSubject, CancelTplBody, SendNewCopyToAdmin, SendSuccessCopyToAdmin, 
					SendRejectCopyToAdmin, CostPrice, EditedAt, Supplier, CalculatePreCodes, SendSMS, CustomFieldId, ServiceType, ResponseDelayTm, CronDelayTm, CancelOrders,
					VerifyOrders, OrderVerifyMins, RedirectionURL, TOCs, CostPriceFromAPI, NewOrderEmailIDs
	) 
	SELECT '$newTitle' AS PackageTitle, PackagePrice, ExternalNetworkId, APIId, CategoryId, TimeTaken, MustRead, sl3lbf, DisablePackage, 
		ToolForUnlockBase, DuplicateIMEIsNotAllowed, SEOURLName, MetaKW, HTMLTitle, FileName, MetaTags, IMEIFieldType, NewTplType, SuccessTplType, CancelledTplType, 
		NewTplSubject, NewTplBody, SuccessTplSubject, SuccessTplBody, CancelTplSubject, CancelTplBody, SendNewCopyToAdmin, SendSuccessCopyToAdmin, 
		SendRejectCopyToAdmin, CostPrice, EditedAt, Supplier, CalculatePreCodes, SendSMS, CustomFieldId, ServiceType, ResponseDelayTm, CronDelayTm, CancelOrders,
		VerifyOrders, OrderVerifyMins, RedirectionURL, TOCs, CostPriceFromAPI, NewOrderEmailIDs FROM tbl_gf_packages WHERE PackageId = '$serviceId'");
	return $objDBCD14->lastInsertedId();
}
function replicateSrvrService($serviceId, $newTitle, $objDBCD14)
{
	$objDBCD14->execute("INSERT INTO tbl_gf_log_packages (LogPackageTitle, CategoryId, LogPackageDetail, LogPackagePrice, DisableLogPackage, DeliveryTime, CronDelayTm,
						CostPrice, EditedAt, Supplier, CalculatePreCodes, SendSMS, PricePerQuantity, ServiceType, CancelOrders, VerifyOrders, OrderVerifyMins, RedirectionURL, 
						NewOrderEmailIDs
	) 
	SELECT '$newTitle' AS LogPackageTitle, CategoryId, LogPackageDetail, LogPackagePrice, DisableLogPackage, DeliveryTime, CronDelayTm,
						CostPrice, EditedAt, Supplier, CalculatePreCodes, SendSMS, PricePerQuantity, ServiceType, CancelOrders, VerifyOrders, OrderVerifyMins, RedirectionURL, 
						NewOrderEmailIDs FROM tbl_gf_log_packages WHERE LogPackageId = '$serviceId'");
	return $objDBCD14->lastInsertedId();
}
function replicateRtlService($serviceId, $newTitle, $objDBCD14)
{
	$objDBCD14->execute("INSERT INTO tbl_gf_retail_services (PackageTitle, PackagePrice, ExternalNetworkId, APIId, CategoryId, TimeTaken, MustRead, DisablePackage, 
		DuplicateIMEIsNotAllowed, SEOURLName, MetaKW, HTMLTitle, MetaTags, IMEIFieldType, CostPrice, Supplier, CustomFieldId, ServiceType, CostPriceFromAPI
	) 
	SELECT '$newTitle' AS PackageTitle, PackagePrice, ExternalNetworkId, APIId, CategoryId, TimeTaken, MustRead, DisablePackage, DuplicateIMEIsNotAllowed, SEOURLName, MetaKW,
	HTMLTitle, MetaTags, IMEIFieldType, CostPrice, Supplier, CustomFieldId, ServiceType, CostPriceFromAPI FROM tbl_gf_retail_services WHERE PackageId = '$serviceId'");
	return $objDBCD14->lastInsertedId();
}
function rebateUserCredits($invId, $crypt, $objDBCD14)
{
	$row = $objDBCD14->queryUniqueObject("SELECT A.UserId, B.UserName, UserEmail, A.Credits AS InvCredits, B.Credits AS UserCredits, CreditsTransferred, A.Currency, 
					C.PaymentMethod FROM tbl_gf_payments A, tbl_gf_users B, tbl_gf_payment_methods C WHERE A.UserId = B.UserId AND A.PaymentMethod = C.PaymentMethodId 
					AND PaymentId = '$invId' AND CreditsTransferred = '1' ");
	$crypt->crypt_key($row->UserId);
	$credits = 0;
	$updatedCredits = 0;
	if (isset($row->UserCredits) && $row->UserCredits != '')
		$credits = $row->UserCredits;

	$decCredits = $crypt->decrypt($credits);
	$newCredits = $crypt->decrypt($row->InvCredits);
	$decCredits -= $newCredits;
	$updatedCredits = $newCredits;
	if(is_numeric($decCredits))
	{
		$encNewCredits = $crypt->encrypt($newCredits);
		$encCredits = $crypt->encrypt($decCredits);
		$objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$encCredits' WHERE UserId = '".$row->UserId."'");
		$currDtTm = setDtTmWRTYourCountry($objDBCD14);
		$arrCurrDt = explode(' ', $currDtTm);
		$currDt = $arrCurrDt[0];
		$objDBCD14->execute("UPDATE tbl_gf_payments SET CreditsTransferred = 0 WHERE PaymentId = '$invId'");

		$objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = 1, UserId = '".$row->UserId."', Credits = '-$updatedCredits', 
		Description = 'Rebated Funds for Invoice # $invId', IMEINo = '', HistoryDtTm = '$currDtTm', CreditsLeft = '$encCredits', Comments = '$comments'");

		$message = "<b>$updatedCredits</b> credits have been successfully rebated for ".$row->UserName." <b>(Invoice #$invId)</b>, set as Cancelled";
		invoiceEmail($row->UserEmail, $row->UserName, $invId, $newCredits, $newCredits, $row->Currency, $currDt, $row->PaymentMethod, $objDBCD14, '6', '', '', $message);
	}
}
function apiDisconnectionEmail($pack, $api, $serviceType, $objDBCD14)
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents('38', $objDBCD14);
	$placeholders  = array("#SERVICE_NAME#", "#API_NAME#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#SERVICE_TYPE#");
	$replacedData = array($pack, $api, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $serviceType);
	$subject = str_replace($placeholders, $replacedData, $subject);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '');
}
function successfulIMEIRetailOrderEmail($email, $name, $service, $imei, $code, $orderDt, $objDBCD14, $credits, $notes = '', $orderNo = '')
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(18, $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", 
	'#NOTES#', '#ORDER_NO#', "#CREDITS#");
	$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function rejectedIMEIRetailOrderEmail($email, $name, $service, $imei, $code, $orderDt, $objDBCD14, $creditsReturned, $notes='', $orderNo = '')
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(19, $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", "#CREDITS_LEFT#", '#NOTES#', '#ORDER_NO#');
	$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $creditsLeft, 
	$notes == '' ? '-' : $notes, $orderNo);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function successfulServerRTLOrderEmail($email, $name, $service, $code, $orderDt, $objDBCD14, $credits, $details, $notes = '', $orderNo = '')
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(36, $objDBCD14);
	$creditsLeft = 	getUserCredits($userId, $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", '#NOTES#', '#ORDER_NO#', "#CREDITS#", "#ORDER_DETAILS#", "#ORDER_NO#");
	$replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits, $details, $orderNo);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}

function rejectedServerRTLOrderEmail($email, $name, $service, $code, $orderDt, $creditsReturned, $objDBCD14, $orderData, $notes = '', $orderNo = '')
{
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(37, $objDBCD14);
	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", '#NOTES#', '#ORDER_NO#', "#ORDER_DETAILS#", "#ORDER_NO#");
	$replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $notes == '' ? '-' : $notes, $orderNo, $orderData, $orderNo);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}
function ifRetailServiceInPromotion($price, $promoStartDate, $promoEndDate, $discount, $currDt)
{
	if(is_numeric($discount) && $promoStartDate != '0000-00-00' && $promoEndDate != '0000-00-00')
	{
		$arr = explode(' ', $currDt);
		if(isset($arr[0]) && $arr[0] != '')
		{
			$daysFromStDt = daysDiff($promoStartDate, $arr[0]);
			$daysFromEndDt = daysDiff($promoEndDate, $arr[0]);
			if($daysFromStDt >= 0 && $daysFromEndDt <= 0)
			{
				$discountedPrice = convertPrice($discount);
				$price = $price - $discountedPrice;
				$price = number_format($price, 2, '.', '');
			}
		}
	}
	return $price;
}
function updateRetailOrderAndSendEmails($paymentId, $BACKEND_FOLDER, $objDBCD14, $invType, $sendToAdmin, $checkPendingStatus, $updateOrder, $transactionId = '')
{
	$strCheckStatus = '';
	if($checkPendingStatus)
	{
		$strCheckStatus = 'AND PaymentStatus = 1';
	}
	$rs = $objDBCD14->queryUniqueObject("SELECT RetailPaymentId, Amount, Email, Name, Currency, OrderPrice, PaymentDtTm, B.PaymentMethod FROM tbl_gf_retail_payments A, 
			tbl_gf_payment_methods B WHERE A.PaymentMethod=B.PaymentMethodId AND RetailPaymentId = '$paymentId' $strCheckStatus");
	if (isset($rs->RetailPaymentId) && $rs->RetailPaymentId != '')
	{
		if($updateOrder)
		{
			$objDBCD14->execute("UPDATE tbl_gf_retail_payments SET ReceiverEmail = '$receiver_email', PayerEmail = '$payer_email', TransactionId = '$transactionId', 
				PaymentStatus = '5' WHERE RetailPaymentId = '$paymentId'");
		}
	
		if(trim($rs->Email) != '')
		{
			$arr = getEmailDetails($objDBCD14);
			$rwOrder = $objDBCD14->queryUniqueObject("SELECT Email, Name, IMEINo, PackageTitle, IP, RequestedAt, A.PackageId, A.Price, Currency, RetailOrderType, OrderData
					FROM tbl_gf_retail_orders A, tbl_gf_retail_services B WHERE A.PackageId = B.PackageId AND PaymentId = '$paymentId'");
			if (isset($rwOrder->Email) && $rwOrder->Email != '')
			{				
				$orderData = $rwOrder->RetailOrderType == 0 ? 'IMEI: '.$rwOrder->IMEINo : $rwOrder->OrderData;
				if($sendToAdmin == '1')
				{
					invoiceAndOrderEmail($arr[4], 'Admin', $paymentId, roundMe($rs->OrderPrice), roundMe($rs->Amount), stripslashes($rs->Currency), $rs->PaymentDtTm, $rs->PaymentMethod, $objDBCD14, $invType, $BACKEND_FOLDER, $rwOrder->Name, $rwOrder->PackageTitle, $orderData, $rwOrder->IP, roundMe($rwOrder->Price).' '.$rwOrder->Currency, $rwOrder->RequestedAt);
				}
				invoiceAndOrderEmail($rwOrder->Email, $rwOrder->Name, $paymentId, roundMe($rs->OrderPrice), roundMe($rs->Amount), $rs->Currency, $rs->PaymentDtTm, $rs->PaymentMethod, $objDBCD14, $invType, '', $rwOrder->Name, $rwOrder->PackageTitle, $orderData, $rwOrder->IP, roundMe($rwOrder->Price).' '.$rwOrder->Currency, $rwOrder->RequestedAt);
			}
		}
	}	
}
function invoiceAndOrderEmail($email, $name, $invoiceNo, $credits, $amount, $currency, $currDt, $paymentMethod, $objDBCD14, $invType=0, $BACKEND_FOLDER='', $userName='', $oService, $oData, $oIP, $oPrice, $oDate)
{
	$lnk = '';
	$unRow = '';
	$msg = '';
	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(17, $objDBCD14);
	if($userName != '')
	{
		$unRow = '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
                    <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Name:</p>
				</td>
				<td valign="top" align="left">
					<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$userName.'</p>
				</td>
			</tr>';
	}
	if($BACKEND_FOLDER != '')
	{
		$lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'rinvoice.php?id='.$invoiceNo.'" style="color: #08a2f8" target="_blank">here</a> to update his credits.</p>';
	}
	if($invType == '0')
	{
		$msg = '<p style="background: #d9edf7; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New invoice has been added for invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>.</p>';
	}
	else if($invType == '1') //PAID
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been added successfully for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>.</p>';
		$subject = 'Payment successfully added for Invoice # '.$invoiceNo;
	}
	else if($invType == '2') // UNPAID
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Unpaid [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
		$subject = "Unpaid [Manually process Invoice # $invoiceNo]";
	}
	else if($invType == '3')
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been received for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>. Your order will be processed shortly.</p>';
		$subject = "Payment received for Invoice # $invoiceNo";
	}
	else if($invType == '4')
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Your Payment is Over Due for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
		$subject = "Payment Over Due Reminder for Invoice # $invoiceNo";
	}
	else if($invType == '5') // REVIEW
	{
		if($BACKEND_FOLDER != '')
		{
			$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Review [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
			$subject = "New Retail Order Review [Manually process Invoice # $invoiceNo]";
		}
		else
		{
			$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Your Invoice # <span style="font-weight: 700">['.$invoiceNo.'</span>] is under a Review and will be processed shortly.</p>';
			$subject .= " - In Review";
		}
	}
	else if($invType == '6') // CUSTOM MESSAGE
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">'.$customMsg.'</p>';
		//$subject = strip_tags($customMsg);
		$subject = "Invoice # $invoiceNo - Your Credits have been updated!";
	}
	else if($invType == '7') // RETAIL
	{
		$msg = '<p style="background: #dff0d8; border: 1px solid #d6e9c6; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been received for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span></p>';
		$subject = "Payment received for Invoice # $invoiceNo";
	}
	$fee = $amount - $credits;
	if($paymentMethod == 'Mass PayPal')
		$fee = '-';
	$placeholders  = array("#CUSTOMER_NAME#", "#INVOICE_NO#", "#INVOICE_AMOUNT#", "#CURRENCY#", "#AMOUNT_PAID#", "#FEE#", "#NET_AMOUNT#", "#INVOICE_DATE#", "#PAYMENT_METHOD#", "#INVOICE_LINK#", "#INTRO_MSG#", "#USER_NAME#", "#SERVICE_NAME#", "#ORDER_DATA#", "#CREDITS_DEDUCTED#", "#ORDER_DATE#", "#IP#");
	$replacedData = array($name, $invoiceNo, $credits, $currency, $credits, $fee, $amount, $currDt, $paymentMethod, $lnk, $msg, $unRow, $oService, $oData, $oPrice, $oDate, $oIP);
	$subject = str_replace($placeholders, $replacedData, $subject);
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
}

function getServiceFeatures($packId, $serviceType, $objDBCD14)
{
	$strFeatures = '';
	$rs = $objDBCD14->query("SELECT Icon, Feature FROM tbl_gf_service_features A, tbl_gf_pack_selected_features B 
		WHERE A.FeatureId = B.FeatureId AND ServiceId = '$packId' AND ServiceType = '$serviceType'");
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$strFeatures .= '<i class="'.$row->Icon.'" title="'.stripslashes($row->Feature).'"></i>&nbsp;&nbsp;&nbsp;';
	}
	return $strFeatures;
}
function getServiceFeaturesForEmail($packId, $serviceType, $objDBCD14)
{
	$strFeatures = '';
	$rs = $objDBCD14->query("SELECT Feature, IF(B.FeatureId IS NULL, 'No', 'Yes') AS Featured FROM tbl_gf_service_features A LEFT JOIN tbl_gf_pack_selected_features B ON (A.FeatureId = B.FeatureId AND ServiceId = '$packId' AND ServiceType = '$serviceType')");
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$strFeatures .= '<p>'.stripslashes($row->Feature).' - <b>'.$row->Featured.'</b></p>';
	}
	return $strFeatures;
}
function checkCustomFieldRestriction($custFldRes, $objForm, $arrValue)
{
	$strCustError = '';
	if($custFldRes == '1') // DIGITS ONLY
	{
		$strCustError = $objForm->digits_validation($arrValue, '');
	}
	else if($custFldRes == '2') // CHARACTERS ONLY
	{
		$strCustError = $objForm->characters_validation($arrValue, '');
	}				
	else if($custFldRes == '3') // DIGITS & CHARACTERS ONLY
	{
		$strCustError = $objForm->validateAlphabetsAndDigits($arrValue, '');
	}
	return $strCustError;
}
function ifIMEIRestricted($myIMEI, $IMEI_SERIES)
{
	$arrIMEISeries = explode(',', $IMEI_SERIES);
	$shortIMEI = substr($myIMEI, 0, 8);
	if(in_array($shortIMEI, $arrIMEISeries))
		return true;
	else
		return false;
}
function fixTextInTD($text, $stIndex, $mainIndex)
{
	$strTxt = '';
	$arrPckTitle = explode(' ', stripslashes($text));
	foreach($arrPckTitle as $pKey => $pVal)
	{
		if($pKey > $stIndex)
		{
			if($pKey % $mainIndex == 0)
			{
				$strTxt .= '<br />';
			}
			else
				$strTxt .= ' ';
		}
		else if ($pKey != 0)
			$strTxt .= ' ';
		if($strTxt == '')
			$strTxt = $pVal;
		else
			$strTxt = $strTxt.$pVal;
	}
	return $strTxt;
}
function checkLastPayerEmail($paymentId, $userId, $payerEmail, $arr, $uName, $BACKEND_FOLDER, $objDBCD14)
{
	$rs = $objDBCD14->queryUniqueObject("SELECT PayerEmail FROM tbl_gf_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId 
							AND PayMethodTypeId = '1' AND PaymentId < '$paymentId' AND PaymentStatus = '2' AND UserId = '$userId' AND PayerEmail <> ''");
	if (isset($rs->PayerEmail) && $rs->PayerEmail != $payerEmail)
	{
		$lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a href="'.getBaseUrl().$BACKEND_FOLDER.'payment.php?id='.$paymentId.'" style="color: #08a2f8" target="_blank">here</a> to view the invoice.</p>';
		$emailMsg = "PayPal Payer Email has been changed for invoice # $paymentId from the last paid invoice.<br /><br />
					Username: $uName<br /><br />
					Current Payer Email: $payerEmail<br /><br />
					Last Payer Email: ".$rs->PayerEmail."<br /><br />
					$lnk<br /><br />";
		sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'PayPay Payer From Email Changed', $emailMsg, '', $objDBCD14);
	}
}
function createIPHtaccess($objDBCD14, $backend = '')
{
	if($backend == '')
	{
		if(!file_exists(".htaccess")) fopen(".htaccess","w+");
	}
	else
	{
		if(!file_exists($backend.".htaccess")) fopen(".htaccess","w+");
	}
	$rsIPs = $objDBCD14->query("SELECT Id, IP FROM tbl_gf_allowed_ips WHERE IPType = '0' ORDER BY Id DESC");
	$strIPs = $ip = '';
	$arrIPs = array();
	$z = 0;
	while($row = $objDBCD14->fetchNextObject($rsIPs))
	{
		$ip = stripslashes(theString_Decrypt($row->IP, 'WLIP', 10));
		$strIPs .= "allow from $ip\n";
		$arrIPs[$z] = $ip;
		$z++;
	}
	$strIPs = substr($strIPs, 0, -1);
	$strData = "<Limit GET POST>
order deny,allow
deny from all
".$strIPs."
</Limit>";
	if($backend == '')
	{
		$fp = fopen(".htaccess","w");
	}
	else
	{
		$fp = fopen($backend.".htaccess","w");
	}
	fwrite($fp, $strData); fclose($fp);
	//============================================STOP ACCESS VIA CODE AS WELL===================================/
	if (!in_array($_SERVER['REMOTE_ADDR'], $arrIPs))
	{
		$url = getDomainName().'/404.php';
		//$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
		header("Location: $url");
	}
	//============================================STOP ACCESS VIA CODE AS WELL===================================/
}
function bFEncrypt($password)
{
	require_once(MY_ROOT_DIR."/phpass/PasswordHash.php");
	$t_hasher = new PasswordHash(8, FALSE);
	$hash = $t_hasher->HashPassword($password);
    return $hash;
}
function isPasswordOK($enteredPwd, $storedHash)
{
	require_once(MY_ROOT_DIR."/phpass/PasswordHash.php");
	$t_hasher = new PasswordHash(8, FALSE);
	return $t_hasher->CheckPassword($enteredPwd, $storedHash);
}

/**
 * send_push_notification()
 * 
 * @param string $title
 * @param string $message
 * @param mixed $userId
 * @param mixed $objDBCD14
 * @return
 */
function send_push_notification($message = '', $userId, $objDBCD14)
{
	/*
	$rw = $objDBCD14->queryUniqueObject('SELECT MobileApp, Company FROM tbl_gf_email_settings WHERE Id = 1');
	if($rw->MobileApp == '1')
	{
		$title = stripslashes($rw->Company);
		$tokensQuery = $objDBCD14->query("SELECT token FROM tbl_gf_fcm_tokens WHERE user_id = '{$userId}'");
		$registration_ids = array();
		while($row = $objDBCD14->fetchNextObject($tokensQuery))
			$registration_ids[] = $row->token;
		//fcm_key
		define( 'API_ACCESS_KEY', '' );	
		$fields = array(
			"registration_ids" => $registration_ids,
			"content_available" => true,
			"priority" => "high",
			"notification" => array
			(
				"title" => $title,
				"body" => $message,				
				"sound" => "default"
			),
		);
	
		
		$headers = array(		
			'Authorization:key='.API_ACCESS_KEY,
			'Content-Type: application/json'
		);
		
		// Open connection
		$ch = curl_init();
	
		// Set the url, number of POST vars, POST data
		curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/');
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		// Disabling SSL Certificate support temporarly
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
	
		// Execute post
		$result = curl_exec ( $ch );
		//echo $result.'<br>';
		curl_close ( $ch );
		
		return $result;
	}*/
}
function checkCountryRestriction($userId, $email, $userName, $oType, $objDBCD14)
{
	/*
	$IP = $_SERVER['REMOTE_ADDR'];
	$countryISO = '00';
	if (!empty($IP))
	{
		$countryISO = getLocationInfoByIp($IP);
		$rwUsrCntry = $objDBCD14->queryUniqueObject("SELECT COUNT(UserId) AS UserValidity FROM tbl_gf_user_login_countries WHERE ISO = '$countryISO' AND UserId = '$userId'");
		if ($rwUsrCntry->UserValidity == 0)
		{
			//send_push_notification('A recent login attempt failed due to the Country you are trying to login from is Not allowed.', $rowUser->UserId, $objDBCD14);
			$arr = getEmailDetails($objDBCD14);
			$emailMsg = 'A recent '.$oType.' order attempt failed due to the Country you are trying to place an order is Not allowed.<br />
			Details of the attempt are below<br />
			Login Attempted At: '.setDtTmWRTYourCountry($objDBCD14).'<br />
			IP Address: '.$IP.'<br />
			Please click <a href="http://'.$arr[3].'/ipwhitelisting.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($countryISO).'" target="_blank">here</a> to add this IP Country to your whitelist.<br />';
			sendGeneralEmail($email, $arr[0], $arr[1], $userName, 'Unsuccessful '.$oType.' Order Placement Attempt '.$arr[2], '', $emailMsg, $objDBCD14);
			return false;
		}
	}*/
	return true;
}
function encryptFormData($data, $ENCRYPTION_KEY, $ENCRYPTION_ALGORITHM)
{
    $data .= "\x13";
    $n = strlen($data);
    if ($n % 16) $data .= str_repeat("\0", 16 - ($n % 16));
    $i = 0;
    $enc_text = get_rnd_iv($ENCRYPTION_ALGORITHM);
    $iv = substr($ENCRYPTION_KEY ^ $enc_text, 0, 512);
    while ($i < $n) {
       $block = substr($data, $i, 16) ^ pack('H*', md5($iv));
       $enc_text .= $block;
       $iv = substr($block . $iv, 0, 512) ^ $ENCRYPTION_KEY;
       $i += 16;
    }
    return base64_encode($enc_text);
}
function decryptFormData($data, $ENCRYPTION_KEY, $ENCRYPTION_ALGORITHM)
{
   $data = base64_decode($data);
   $n = strlen($data);
   $i = $ENCRYPTION_ALGORITHM;
   $plain_text = '';
   $iv = substr($ENCRYPTION_KEY ^ substr($data, 0, $ENCRYPTION_ALGORITHM), 0, 512);
   while ($i < $n) {
	   $block = substr($data, $i, 16);
	   $plain_text .= $block ^ pack('H*', md5($iv));
	   $iv = substr($block . $iv, 0, 512) ^ $ENCRYPTION_KEY;
	   $i += 16;
   }
   return preg_replace('/\\x13\\x00*$/', '', $plain_text);
}
function getDataEncKeys($objDBCD14)
{
	$rsStngs = $objDBCD14->queryUniqueObject('SELECT EncDataKey, EncDataAlgo FROM tbl_gf_email_settings WHERE Id = 1');
	$key = $rsStngs->EncDataKey;
	$algo = $rsStngs->EncDataAlgo;
	return array($key, $algo);
}
function updateUnlockingWebInvoice($invId, $customerId, $objDBCD14)
{
	if($_SERVER['HTTP_HOST'] != 'localhost')
	{
		$BASE_URL = $_SERVER['DOCUMENT_ROOT'];
		require($BASE_URL.'/include/php/config.php');
		//echo $BASE_URL.'/'.$BACKEND_FOLDER;
		require($BASE_URL.'/'.$BACKEND_FOLDER.'/apis/gsmfusionapi/api.php');
	}
	else
	{
		require('../../../include/php/config.php');
		//echo $BASE_URL.'/'.$BACKEND_FOLDER;
		require('../../apis/gsmfusionapi/api.php');
	}
	$objAPI = new API();
	$msg = '';
	$row = $objDBCD14->queryUniqueObject("SELECT UserName, SecretAPIKey, SecretAPIKeyURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
	if(isset($row->SecretAPIKey) && $row->SecretAPIKey != '')
	{
		$ARR_KEYS = getDataEncKeys($objDBCD14);
		//$apiKey = decryptFormData($row->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]);
		$apiKey = $row->SecretAPIKey;
		$url = $row->SecretAPIKeyURL;
		$userName = encryptFormData($row->UserName, $ARR_KEYS[0], $ARR_KEYS[1]);

		$para = array();
		$rw = $objDBCD14->queryUniqueObject("SELECT OrderPrice, Amount, OrderToken, UnlockInvoiceId, TransactionId, PayerEmail FROM tbl_gf_order_payments 
						WHERE OrderPaymentId = '$invId'");
		$para['ecomInvId'] = encryptFormData($invId, $ARR_KEYS[0], $ARR_KEYS[1]);
		$para['invId'] = encryptFormData($rw->UnlockInvoiceId, $ARR_KEYS[0], $ARR_KEYS[1]);
		$para['credits'] = encryptFormData($rw->OrderPrice, $ARR_KEYS[0], $ARR_KEYS[1]);
		$para['amount'] = encryptFormData($rw->Amount, $ARR_KEYS[0], $ARR_KEYS[1]);
		$para['token'] = $rw->OrderToken;
		$para['transactionId'] = stripslashes($rw->TransactionId);
		$para['payerEml'] = stripslashes($rw->PayerEmail);
		$arrResponse = $objAPI->doAction('inv-ipn', $userName, $apiKey, $url, $para);
		/*echo '<pre>';
		print_r($arrResponse);
		echo '</pre>';*/
		if (is_array($arrResponse))
		{
			if (isset($arrResponse['ERROR'][0]))
				$msg = htmlspecialchars($arrResponse['ERROR'][0]['MESSAGE']);
			else if (isset($arrResponse['SUCCESS'][0]))
			{
				$msg = htmlspecialchars($arrResponse['SUCCESS'][0]['MESSAGE']);
			}
		}
	}
	return $msg;
}

function updateCustomerBalance($invId, $customerId, $type, $objDBCD14, $newCredits = '', $comments = '')
{
	$ARR_KEYS = getDataEncKeys($objDBCD14);
	$balance = 0;
	if($newCredits == '')
	{
		$rw = $objDBCD14->queryUniqueObject("SELECT OrderPrice FROM tbl_gf_order_payments WHERE OrderPaymentId = '$invId'");
		$newCredits = $rw->OrderPrice;
	}
	$rsCredits = $objDBCD14->queryUniqueObject("SELECT Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
	if (isset($rsCredits->Balance) && $rsCredits->Balance != '')
	{
		$balance = decryptFormData($rsCredits->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
	}
	if($type == 'add')
	{
		$balance += $newCredits;
		$updatedCredits = $newCredits;
		$hstDesc = "+ Add Funds (Invoice #$invId)";
	}
	else if($type == 'rebate')
	{
		$balance -= $newCredits;
		$updatedCredits = '-'.$newCredits;
		//$hstDesc = "- Rebated Funds (Invoice #$invId)";
		$hstDesc = "- Rebated Funds";
	}
	$newBalance = encryptFormData($balance, $ARR_KEYS[0], $ARR_KEYS[1]);

	$objDBCD14->execute("UPDATE tbl_gf_customers SET Balance = '$newBalance' WHERE CustomerId = '$customerId'");
	$dtTm = setDtTmWRTYourCountry($objDBCD14);

	$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$newCredits', Description = '$hstDesc', 
					HistoryDtTm = '$dtTm', CreditsLeft = '$balance', Comments = '$comments'");
}
function getDomainNameOnly($input)
{
	return preg_replace( "#^[^:/.]*[:/]+#i", "", preg_replace( "{/$}", "", urldecode($input)));
}
?>