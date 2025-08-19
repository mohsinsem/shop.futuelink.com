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
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	$fldId = isset($_POST['fldId']) ? check_input($_POST['fldId'], $objDBCD14->dbh) : 0;
	$values = $_POST['values'];

	$totalValues = sizeof($_POST['values']);
	$strData = '';
	for($k = 0; $k < $totalValues; $k++)
	{
		if($k > 0)
			$strData .= ',';
		$strData .= "('$id', '$fldId', '".check_input($_POST['values'][$k], $objDBCD14->dbh)."')";
	}
	$objDBCD14->execute("DELETE FROM tbl_gf_product_field_values WHERE ProductId = '$id' AND FieldId = '$fldId'");
	if($strData != '')
	{
		$objDBCD14->execute("INSERT INTO tbl_gf_product_field_values (ProductId, FieldId, Value) VALUES $strData");
	}
	$msg = 'Operation has been completed successfully!';
}
$objDBCD14->close();
echo $msg;
?>