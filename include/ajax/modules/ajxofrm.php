<?php
require('../../php/startsession.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
$purifier = new	HTMLPurifier(); 
$purpose = $_POST['purpose'];
if ($purpose == 'models')
{
	$categoryId = isset($_POST['categoryId']) ? $purifier->purify(check_input($_POST['categoryId'], $objDBCD14->dbh)) : 0;
	$rs = $objDBCD14->query("SELECT ModelId AS Id, Model AS Value FROM tbl_gf_models WHERE ArchivedModel='0' AND DisableModel=0 AND CategoryId='$categoryId' ORDER BY OrderBy");
	$msg = '';
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$msg .= "<option value='".$row->Id."'>".stripslashes($row->Value)."</option>";
	}
}
else if ($purpose == 'carriers')
{
	$categoryId = isset($_POST['categoryId']) ? $purifier->purify(check_input($_POST['categoryId'], $objDBCD14->dbh)) : 0;
	$modelId = isset($_POST['modelId']) ? $purifier->purify(check_input($_POST['modelId'], $objDBCD14->dbh)) : 0;
	$countryId = isset($_POST['countryId']) ? $purifier->purify(check_input($_POST['countryId'], $objDBCD14->dbh)) : 0;
	$rs = $objDBCD14->query("SELECT PackageId, Carrier, PackagePrice FROM tbl_gf_retail_services A, tbl_gf_carriers B WHERE A.CarrierId = B.CarrierId AND CategoryId = '$categoryId' 
	AND ModelId = '$modelId' AND A.CountryId = '$countryId' AND ArchivedPack = '0' AND DisablePackage = 0 ORDER BY A.OrderBy, B.OrderBy, Carrier");
	$msg = '';
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$price = convertPrice($row->PackagePrice);
		$msg .= "<option value='".$row->PackageId."'>".stripslashes($row->Carrier).' - '.$_SESSION['CurrencySymbol'].$price.' '.$_SESSION['Currency']."</option>";
	}
	if($msg == '')
		$msg = 'no data';
}
$objDBCD14->close();
echo $msg;
?>