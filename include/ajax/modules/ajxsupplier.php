<?php
require('../../php/startsession.php');
require("../../php/scheckexpiry.php");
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
if($purpose == 'save')
{
	$fName = $purifier->purify(check_input($_POST['fName'], $objDBCD14->dbh));
	$lName = $purifier->purify(check_input($_POST['lName'], $objDBCD14->dbh));
	$email = $purifier->purify(check_input($_POST['email'], $objDBCD14->dbh));
	$phone = $purifier->purify(check_input($_POST['phone'], $objDBCD14->dbh));
	$countryId = $purifier->purify(check_input($_POST['countryId'], $objDBCD14->dbh));
	$lang = $purifier->purify(check_input($_POST['lang'], $objDBCD14->dbh));
	$address = $purifier->purify(check_input($_POST['address'], $objDBCD14->dbh));
	$slype = $purifier->purify(check_input($_POST['skype'], $objDBCD14->dbh));
	$sonork = $purifier->purify(check_input($_POST['sonork'], $objDBCD14->dbh));
	$msg = '';	
	$objDBCD14->execute("UPDATE tbl_gf_suppliers SET FirstName = '$fName', LastName = '$lName', Phone = '$phone', SupplierEmail = '$email', CountryId = '$countryId',
				Address = '$address', Skype = '$skype', Sonork = '$sonork', Language = '$lang' WHERE SupplierId = '".$_SESSION['SupplierId']."'");
	$_SESSION['SupplierFullName'] = stripslashes($fName).' '.stripslashes($lName);
	$_SESSION['SupplierEmail'] = stripslashes($email);
	$_SESSION['SLANGUAGE'] = $lang;
	$msg =  "$CUST_GEN_MSG";
}	
$objDBCD14->close();
echo $msg;
?>