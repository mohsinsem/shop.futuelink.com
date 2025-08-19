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
	$currencyId = isset($_REQUEST['currencyId']) ? check_input($_REQUEST['currencyId'], $objDBCD14->dbh) : 0;
	$msg = '';
	$CONVERSION_RATE = 1;
	$rwCrncy = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$currencyId'");
	if (isset($rwCrncy->ConversionRate) && $rwCrncy->ConversionRate != '')
	{
		$CONVERSION_RATE = $rwCrncy->ConversionRate;
	}

	// Prices for IMEI and File Services
	$objDBCD14->execute("UPDATE tbl_gf_packages_currencies A, tbl_gf_packages B SET Price = PackagePrice * $CONVERSION_RATE WHERE A.PackageId = B.PackageId AND CurrencyId = '$currencyId'");
	// Prices for Server Services
	$objDBCD14->execute("UPDATE tbl_gf_log_packages_currencies A, tbl_gf_log_packages B SET Price = LogPackagePrice * $CONVERSION_RATE WHERE A.PackageId = B.LogPackageId AND CurrencyId = '$currencyId'");

	//User prices for IMEI and File Services
	$objDBCD14->execute("UPDATE tbl_gf_users_packages_prices A, tbl_gf_packages B, tbl_gf_users C SET Price = PackagePrice * $CONVERSION_RATE WHERE A.PackageId = B.PackageId AND 
					A.UserId = C.UserId AND CurrencyId = '$currencyId'");

	//User prices for Server Services
	$objDBCD14->execute("UPDATE tbl_gf_users_log_packages_prices A, tbl_gf_log_packages B, tbl_gf_users C SET Price = LogPackagePrice * $CONVERSION_RATE WHERE A.LogPackageId = B.LogPackageId 
					AND A.UserId = C.UserId AND CurrencyId = '$currencyId'");

	// Price Plans For IMEI and File services
	$objDBCD14->execute("UPDATE tbl_gf_plans_packages_prices A, tbl_gf_packages B SET Price = PackagePrice * $CONVERSION_RATE WHERE A.PackageId = B.PackageId AND 
					A.ServiceType IN (0, 1) AND CurrencyId = '$currencyId'");
	// Price Plans For Server services
	$objDBCD14->execute("UPDATE tbl_gf_plans_packages_prices A, tbl_gf_log_packages B SET Price = LogPackagePrice * $CONVERSION_RATE WHERE A.PackageId = B.LogPackageId AND 
					A.ServiceType = '2' AND CurrencyId = '$currencyId'");
	$msg =  "$BE_GNRL_11";
}
$objDBCD14->close();
echo $msg;
?>