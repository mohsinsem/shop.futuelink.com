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
	$carrier = isset($_POST['carrier']) ? check_input($_POST['carrier'], $objDBCD14->dbh) : 0;
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	$countryId = isset($_POST['countryId']) ? check_input($_POST['countryId'], $objDBCD14->dbh) : 0;
	$disableVal = check_input($_REQUEST['disable'], $objDBCD14->dbh);
	$msg = '';
	$query = "SELECT CarrierId FROM tbl_gf_carriers WHERE Carrier = '$carrier' AND DisableCarrier = '$disableVal'";
	if($id > 0)
		$query .= " AND CarrierId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->CarrierId) && $row->CarrierId != '')
	{
		$msg = "'$carrier' $BE_GNRL_10~0"; 
	}
	else
	{
		if($id == 0)
			$query = "INSERT INTO tbl_gf_carriers (Carrier, DisableCarrier, CountryId) VALUES ('$carrier', '$disableVal', '$manufacturerId')";
		else
			$query = "UPDATE tbl_gf_carriers SET Carrier = '$carrier', DisableCarrier = '$disableVal', CountryId = '$countryId' WHERE CarrierId = '$id'";
		$objDBCD14->execute($query);
	}
	$msg = $BE_GNRL_11;
}
$objDBCD14->close();
echo $msg;
?>