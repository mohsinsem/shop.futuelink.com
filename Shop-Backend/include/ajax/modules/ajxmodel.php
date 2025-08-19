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
	$manufacturerId = check_input($_REQUEST['manufacturerId'], $objDBCD14->dbh);
	$model = check_input($_REQUEST['model'], $objDBCD14->dbh);
	$disableVal = check_input($_REQUEST['disable'], $objDBCD14->dbh);
	$msg = '';
	$query = "SELECT ModelId FROM tbl_gf_models WHERE Model = '$model' AND DisableModel = '$disableVal'";
	if($id > 0)
		$query .= " AND ModelId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->ModelId) && $row->ModelId != '')
	{
		$msg = "'$model' $BE_GNRL_10~0"; 
	}
	else
	{
		if($id == 0)
			$query = "INSERT INTO tbl_gf_models (Model, DisableModel, CategoryId) VALUES ('$model', '$disableVal', '$manufacturerId')";
		else
			$query = "UPDATE tbl_gf_models SET Model = '$model', DisableModel = '$disableVal', CategoryId = '$manufacturerId' WHERE ModelId = '$id'";

		$objDBCD14->execute($query);
		$msg = "$BE_GNRL_11";
	}
	$objDBCD14->close();
	echo $msg;
}
?>