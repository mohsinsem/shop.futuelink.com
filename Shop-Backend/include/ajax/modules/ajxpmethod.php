<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if ($purpose == 'save')
{
	$id = check_input($_REQUEST['id'], $objDBCD14->dbh);
	$pMethod = check_input($_REQUEST['pMethod'], $objDBCD14->dbh);
	$disableVal = check_input($_REQUEST['disable'], $objDBCD14->dbh);
	$uName = check_input($_REQUEST['uName'], $objDBCD14->dbh);
	$fee = check_input($_REQUEST['fee'], $objDBCD14->dbh);
	echo '========'.$desc = check_input($_REQUEST['desc'], $objDBCD14->dbh);
	$msg = '';
	$query = "SELECT PaymentMethodId FROM tbl_gf_payment_methods WHERE PaymentMethod = '".$pMethod."' AND DisablePaymentMethod = ".$disableVal;
	if($id > 0)
		$query .= " AND PaymentMethodId <> ".$id;

	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->PaymentMethodId) && $row->PaymentMethodId != '')
		$msg = "'" .$pMethod . "' $BE_GNRL_10~0"; 
	else
	{
		$objDBCD14->execute("UPDATE tbl_gf_payment_methods SET Fee = '$fee', PaymentMethod = '$pMethod', Username = '$uName', DisablePaymentMethod = '$disableVal', 
					Description = '$desc' WHERE PaymentMethodId = $id");
		$msg = $BE_GNRL_11."~0";
	}
	$objDBCD14->close();
	echo $msg;
}
?>