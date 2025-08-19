<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$msg = '';
$purpose = $_REQUEST['purpose'];
if ($purpose == 'save')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$discounts = $_POST['discounts'];
	$minQty = $_POST['minQty'];
	$maxQty = $_POST['maxQty'];

	$total = sizeof($_POST['discounts']);
	$strData = '';
	for($k = 0; $k < $total; $k++)
	{
		if($k > 0)
			$strData .= ',';
		$strData .= "('$id', '".check_input($_POST['discounts'][$k], $objDBCD14->dbh)."', '".check_input($_POST['minQty'][$k], $objDBCD14->dbh)."', 
		'".check_input($_POST['maxQty'][$k], $objDBCD14->dbh)."')";
	}
	$objDBCD14->execute("DELETE FROM tbl_gf_product_discounts WHERE ProductId = '$id'");
	if($strData != '')
	{
		$objDBCD14->execute("INSERT INTO tbl_gf_product_discounts (ProductId, Discount, MinQty, MaxQty) VALUES $strData");
	}
	$msg = 'Operation has been completed successfully!';
}
$objDBCD14->close();
echo $msg;
?>