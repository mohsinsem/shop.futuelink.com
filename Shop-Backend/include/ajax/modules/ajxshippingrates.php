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
	$fromWt = $_POST['fromWt'];
	$toWt = $_POST['toWt'];
	$zoneIds = $_POST['zoneIds'];
	$rates = $_POST['rates'];

	$totalRows = sizeof($_POST['fromWt']);
	$strData = '';
	for($k = 0; $k < $totalRows; $k++)
	{
		if($k > 0)
			$strData .= ',';
		$strData .= "('".$id."', '".check_input($_POST['fromWt'][$k], $objDBCD14->dbh)."', '".check_input($_POST['toWt'][$k], $objDBCD14->dbh)."', 
		'".check_input($_POST['rates'][$k], $objDBCD14->dbh)."', '".check_input($_POST['zoneIds'][$k], $objDBCD14->dbh)."')";
	}
	$objDBCD14->execute("DELETE FROM tbl_gf_shipping_rates WHERE ShippingMethodId = '$id'");
	if($strData != '')
	{
		$objDBCD14->execute("INSERT INTO tbl_gf_shipping_rates (ShippingMethodId, FromWeight, ToWeight, ShippingRate, ZoneId) VALUES $strData");
	}
	$msg = 'Operation has been completed successfully!';
}	
$objDBCD14->close();
echo $msg;
?>