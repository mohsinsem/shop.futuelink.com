<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];
if ($purpose == 'getModels')
{
	$categoryId = isset($_POST['categoryId']) ? check_input($_POST['categoryId'], $objDBCD14->dbh) : 0;
	$rs = $objDBCD14->query("SELECT ModelId AS Id, Model AS Value FROM tbl_gf_models WHERE ArchivedModel = '0' AND DisableModel = 0 AND CategoryId = '$categoryId' 
	ORDER BY OrderBy");
	$msg = '';
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$msg .= "<option value='".$row->Id."'>".stripslashes($row->Value)."</option>";
	}
}
if ($purpose == 'getCarriers')
{
	$countryId = isset($_POST['countryId']) ? check_input($_POST['countryId'], $objDBCD14->dbh) : 0;
	echo "SELECT CarrierId AS Id, Carrier AS Value FROM tbl_gf_models WHERE DisableCarrier = 0 AND CountryId = '$countryId' ORDER BY OrderBy";
	$rs = $objDBCD14->query("SELECT CarrierId AS Id, Carrier AS Value FROM tbl_gf_carriers WHERE DisableCarrier = 0 AND CountryId = '$countryId' ORDER BY OrderBy");
	$msg = '';
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$msg .= "<option value='".$row->Id."'>".stripslashes($row->Value)."</option>";
	}
}
$objDBCD14->close();
echo $msg;
?>