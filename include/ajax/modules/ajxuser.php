<?php
require('../../php/startsession.php');
require("../../php/checkexpiry.php");
require('../../../switchlanguage.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
$purifier = new	HTMLPurifier(); 
$purpose = $_POST['purpose'];
$msg = '';
if($purpose == 'save')
{
	$fName = $purifier->purify(check_input($_POST['fName'], $objDBCD14->dbh));
	$lName = $purifier->purify(check_input($_POST['lName'], $objDBCD14->dbh));
	$email = $purifier->purify(check_input($_POST['email'], $objDBCD14->dbh));
	$phone = $purifier->purify(check_input($_POST['phone'], $objDBCD14->dbh));
	$countryId = $purifier->purify(check_input($_POST['countryId'], $objDBCD14->dbh));
	$lang = $purifier->purify(check_input($_POST['lang'], $objDBCD14->dbh));
	$subscribe = $purifier->purify(check_input($_POST['subscribe'], $objDBCD14->dbh));
	$dtTm = setDtTmWRTYourCountry($objDBCD14);
	$objDBCD14->execute("UPDATE tbl_gf_users SET FirstName = '$fName', LastName = '$lName', Phone = '$phone', UserEmail = '$email', CountryId = '$countryId',
				UpdatedAt = '$dtTm', UserLang = '$lang', Subscribed = '$subscribe' WHERE UserId = '".$_SESSION['GSM_FUS_UserId']."'");
	$_SESSION['UserFullName'] = stripslashes($fName).' '.stripslashes($lName);
	$_SESSION['UserEmail'] = stripslashes($email);
	$_SESSION['LANGUAGE'] = $lang;
	$msg =  $CUST_GEN_MSG;
}	
else if($purpose == 'thdamount')
{
	$amount = $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh));
	$objDBCD14->execute("UPDATE tbl_gf_users SET ThresholdAmount = '$amount' WHERE UserId = '".$_SESSION['GSM_FUS_UserId']."'");
	$msg =  $CUST_GEN_MSG;
}	
$objDBCD14->close();
echo $msg;
?>