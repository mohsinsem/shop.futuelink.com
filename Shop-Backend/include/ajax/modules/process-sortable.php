<?php
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$i = isset($_REQUEST['i']) ? check_input($_REQUEST['i'], $objDBCD14->dbh) : '0';

// This is for brands
$tblTypeCheck = isset($_REQUEST['hw']) ? check_input($_REQUEST['hw'], $objDBCD14->dbh) : '0';
if($tblTypeCheck == 7){
	$i = 14;
}

if($i == 0)
{
	$tblType = isset($_REQUEST['hw']) ? check_input($_REQUEST['hw'], $objDBCD14->dbh) : '0';
	$fs = isset($_REQUEST['fs']) ? check_input($_REQUEST['fs'], $objDBCD14->dbh) : '0';
	$strWhere = '';
	if($tblType == '0')
	{
		$tblName = 'tbl_gf_package_category';
		$strWhere = " AND SL3BF = '$fs'";
	}
	else if($tblType == '1')
		$tblName = 'tbl_gf_log_package_category';
	else if($tblType == '2')
		$tblName = 'tbl_gf_category';
	else if($tblType == '3')
		$tblName = 'tbl_gf_knowledgebase_cat';
	else if($tblType == '4')
		$tblName = 'tbl_gf_manufacturer';
	else if($tblType == '5')
		$tblName = 'tbl_gf_news_cat';
	else if($tblType == '6')
		$tblName = 'tbl_gf_newsltrs_cat';
	foreach ($_GET['listItem'] as $position => $item) :
		echo "UPDATE $tblName SET OrderBy = '$position' WHERE CategoryId = '$item' $strWhere" . '<br/>';
	endforeach;
	echo 'Data has been sorted successfully!';
}
else if($i == 1)
{
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_payment_methods SET OrderBy = '$position' WHERE PaymentMethodId = '$item'");
	endforeach;
	echo 'Payment Methods have been sorted successfully!';
}
else if($i == 2)
{
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_models SET OrderBy = '$position' WHERE ModelId = '$item'");
	endforeach;
	echo 'Models have been sorted successfully!';
}
else if($i == 3) //Done
{
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_make_country SET OrderBy = '$position' WHERE CountryId = '$item'");
	endforeach;
	echo 'Countries have been sorted successfully!';
}
else if($i == 4)
{
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_retail_services SET OrderBy = '$position' WHERE PackageId = '$item'");
	endforeach;
	echo 'Services have been sorted successfully!';
}
else if($i == 5)
{
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_category SET OrderBy = '$position' WHERE CategoryId = '$item'");
	endforeach;
	echo 'Product Categories have been sorted successfully!';
}
else if($i == 6)
{
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_carriers SET OrderBy = '$position' WHERE CarrierId = '$item'");
	endforeach;
	echo 'Carriers have been sorted successfully!';
}
else if($i == 7)
{
	$cId = isset($_REQUEST['cId']) ? check_input($_REQUEST['cId'], $objDBCD14->dbh) : '0';
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_products SET POrderBy = '$position' WHERE ProductId = '$item'");
	endforeach;
	echo 'Products have been sorted successfully!';
}
else if($i == 8)
{
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_eheader_cats SET EOrderBy = '$position' WHERE ECategoryId = '$item'");
	endforeach;
	echo 'Header Categories have been sorted successfully!';
}
else if($i == 9)
{
	$sc = isset($_REQUEST['sc']) ? check_input($_REQUEST['sc'], $objDBCD14->dbh) : '0';
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_custom_fields SET FieldOrderBy = '$position' WHERE FieldId = '$item' AND ServiceType = '$sc'");
	endforeach;
	echo 'Custom Fields have been sorted successfully!';
}
else if($i == 10)
{
	$sc = isset($_REQUEST['sc']) ? check_input($_REQUEST['sc'], $objDBCD14->dbh) : '0';
	switch($sc)
	{
		case '0': // IMEI services
			$tblPckName = 'tbl_gf_packages';
			$colId = 'PackageId';
			$sortCol = 'PackOrderBy';
			break;
		case '1': // File services
			$tblPckName = 'tbl_gf_packages';
			$colId = 'PackageId';
			$sortCol = 'PackOrderBy';
			break;
		case '2': // Server services
			$tblPckName = 'tbl_gf_log_packages';
			$colId = 'LogPackageId';
			$sortCol = 'PackOrderBy';
			break;
		case '3': // Retail services
			$tblPckName = 'tbl_gf_retail_services';
			$colId = 'PackageId';
			$sortCol = 'OrderBy';
			break;
	}
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE $tblPckName SET $sortCol = '$position' WHERE $colId = '$item'");
	endforeach;
	echo 'Services have been sorted successfully!';
}
else if($i == '11')
{
	$sc = isset($_REQUEST['sc']) ? check_input($_REQUEST['sc'], $objDBCD14->dbh) : '0';
	$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : '0';
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_alternate_apis SET AltAPISortBy = '$position' WHERE AltAPISrvcId = '$item' AND AltServiceId = '$id' AND AltServiceType = '$sc'");
	endforeach;
	echo 'Alternate APIs have been sorted successfully!';
}
else if($i == '12')
{
	$type = isset($_REQUEST['type']) ? check_input($_REQUEST['type'], $objDBCD14->dbh) : '0';
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_banner SET OrderBy = '$position' WHERE BannerId = '$item' AND BannerType = '$type'");
	endforeach;
	echo 'Banners have been sorted successfully!';
}
else if($i == '13')
{
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_tradings SET OrderBy = '$position' WHERE TradingId = '$item'");
	endforeach;
	echo 'Data have been sorted successfully!';
}
else if($i == '14')
{
	foreach ($_GET['listItem'] as $position => $item) :
		$objDBCD14->execute("UPDATE tbl_gf_category_brands SET OrderBy = '$position' WHERE BrandId = '$item'");
	endforeach;
	echo 'Data have been sorted successfully!';
}
$objDBCD14->close();
?>