<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];

if($purpose == 'save')
{
	$val = check_input($_POST['val'], $objDBCD14->dbh);
	$disable = check_input($_POST['disable'], $objDBCD14->dbh);
	$fId = check_input($_POST['fId'], $objDBCD14->dbh);
	$id = check_input($_POST['id'], $objDBCD14->dbh);

	$msg = '';	
	$query = "SELECT Count(RegValueId) AS TotalRecs FROM tbl_gf_custom_field_values WHERE RegValue = '$val' AND FieldId = '$fId'";
	if($id > 0)
		$query .= " AND RegValueId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if ($row->TotalRecs > 0)
	{
		$msg = "Field Label '<b>".$val."</b>' $BE_GNRL_10~0"; 
	}
	else
	{
		if($id == 0)
		{
			$objDBCD14->execute("INSERT INTO tbl_gf_custom_field_values (RegValue, FieldId, DisableRegValue) VALUES ('$val', '$fId', '$disable')");
			$msg =  "$BE_GNRL_11~1";
		}
		else
		{
			$objDBCD14->execute("UPDATE tbl_gf_custom_field_values SET RegValue = '$val', FieldId = '$fId', DisableRegValue = '$disable' WHERE RegValueId = '$id'");
			$msg =  "$BE_GNRL_11~0";
		}
	}
}	
$objDBCD14->close();
echo $msg;
?>