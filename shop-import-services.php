<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$isRetail = 0;
$customerId = $_SESSION['GSM_FUS_ECustomerId'];	
$searchConcat = $searchOrdering = '';
$page_name = $_SERVER['PHP_SELF'];

if(!isset($start))
	$start = 0;
if(isset($_REQUEST["start"]))
	$start = $_REQUEST["start"];

$pLast = '';	
$eu = ($start - 0);

$limit  = 0;
$limit = isset($_REQUEST['records']) ? $purifier->purify(check_input($_REQUEST['records'], $objDBCD14->dbh)) : 50;
$thisp = $eu + $limit-50;
$back = $eu - $limit;
$next = $eu + $limit;

$ordering = isset($_REQUEST['ordering']) ? check_input($_REQUEST['ordering'], $objDBCD14->dbh) : '1';
$service_title   = isset($_REQUEST['service_title']) ? check_input($_REQUEST['service_title'], $objDBCD14->dbh) : '';
$category   = isset($_REQUEST['category']) ? check_input($_REQUEST['category'], $objDBCD14->dbh) : '';

$textPckg = '';
$daysLeft = 0;
$isExpired = 0;

$rowSettings = $objDBCD14->queryUniqueObject('SELECT DefaultServicesAdd FROM tbl_gf_email_settings WHERE Id = 1');
$defaultServices = $rowSettings->DefaultServicesAdd;

$rowUserCurrentPackage = $objDBCD14->queryUniqueObject("SELECT tbl_gf_users_packages_prices.* , tbl_gf_plans_packages_prices.Days, tbl_gf_plans_packages_prices.Title,NoOfServices FROM tbl_gf_users_packages_prices LEFT JOIN tbl_gf_plans_packages_prices on tbl_gf_users_packages_prices.PackageId = tbl_gf_plans_packages_prices.Id WHERE tbl_gf_users_packages_prices.IsStore = 1 AND tbl_gf_users_packages_prices.CustId = " . $_SESSION['GSM_FUS_ECustomerId'] . " ORDER BY Id DESC");

if($rowUserCurrentPackage){
		
	$dt1 = strtotime(date('Y-m-d')); //Enter your first date
	$dt2 = strtotime(date('Y-m-d',strtotime($rowUserCurrentPackage->CreatedAt))); //Enter your second date
	$daysLeft =  $rowUserCurrentPackage->Days - abs(($dt1 - $dt2) / (60 * 60 * 24));
	
	if($daysLeft <= 0){
				
		$rsDataStoreServicesCustomer = $objDBCD14->query("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '$customerId' GROUP BY A.Id");
		$countStoreServicesCustomer = $objDBCD14->numRows($rsDataStoreServicesCustomer);

		$allowServicesToAdd = $defaultServices - $countStoreServicesCustomer;
		if($allowServicesToAdd < 0){
			$allowServicesToAdd = 0;
		}
		$textPckg = ' Your package is Expired, Please upgrade your package';
		// Updated the count of remaining products.
		
		$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreNoOfProductsCanAdd = $allowServicesToAdd WHERE CustomerId = '$customerId';");
		
		$rsCustomer = $objDBCD14->queryUniqueObject("SELECT StoreNoOfProductsCanAdd FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		$totalservicesAllow = $rsCustomer->StoreNoOfProductsCanAdd;
		
		$isExpired = 1;
			
		//$objDBCD14->execute("UPDATE tbl_gf_store_services SET IsDisabledBczOfPackExpire = 1 WHERE CustId = '$customerId' LIMIT 1000 OFFSET 5;");
		
		$objDBCD14->execute("UPDATE tbl_gf_store_services SET IsDisabledBczOfPackExpire = 0 WHERE CustId = '$customerId'");
		
		$objDBCD14->execute("UPDATE tbl_gf_store_services SET IsDisabledBczOfPackExpire = 1
		WHERE Id IN (SELECT Id FROM (SELECT Id FROM tbl_gf_store_services WHERE CustId = '$customerId' LIMIT {$defaultServices},1000)x )");
			
	}
	else{
		
		$objDBCD14->execute("UPDATE tbl_gf_store_services SET IsDisabledBczOfPackExpire = 0
		WHERE Id IN (SELECT Id FROM (SELECT Id FROM tbl_gf_store_services WHERE CustId = '$customerId' LIMIT {$defaultServices},1000)x )");
		
		$textPckg = ' Your current package is <strong>' . $rowUserCurrentPackage->Title . '</strong> and will Expire after <strong>' . $daysLeft . '</strong> Days';
	}	
}
else{
	//$isExpired = 2;
	// Check if NoOfServices exist more than 0 it means its quantity  were there but packageis expired.
	//$textPckg = ' Your package is Expired, Please upgrade your package';
	
	$rsDataStoreServicesCustomer = $objDBCD14->query("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '$customerId' GROUP BY A.Id");
	$countStoreServicesCustomer = $objDBCD14->numRows($rsDataStoreServicesCustomer);

	$allowServicesToAdd = $defaultServices - $countStoreServicesCustomer;
	if($allowServicesToAdd < 0){
		$allowServicesToAdd = 0;
	}
	$textPckg = ' Please upgrade your package to add more services';
	// Updated the count of remaining products.
	
	$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreNoOfProductsCanAdd = $allowServicesToAdd WHERE CustomerId = '$customerId';");
	
}


if($ordering == 1){
	$searchOrdering = " ORDER BY A.SortOrder ASC";
}

if($ordering)
{
	if($ordering == 2){
		$searchOrdering = " ORDER BY A.ServiceTitle DESC";
	}
	else if($ordering == 3){
		$searchOrdering = " ORDER BY A.Price ASC";
	}
	else if($ordering == 4){
		$searchOrdering = " ORDER BY A.Price DESC";
	}
	else if($ordering == 5){
		$searchOrdering = " ORDER BY A.Id ASC";
	}
	else if($ordering == 6){
		$searchOrdering = " ORDER BY A.Id DESC";
	}
}
if(isset($_REQUEST['service_title']) && $_REQUEST['service_title'] != '')
{
	$searchConcat .= " And ServiceTitle LIKE '%$service_title%'";
}
if(isset($_REQUEST['category']) && $_REQUEST['category'] != '')
{
	$searchConcat .= " And B.CategoryId = '$category'";
}

$rsDataCat = $objDBCD14->query("SELECT CategoryId AS Id, Category AS Value FROM tbl_gf_category WHERE DisableCategory = 0 ORDER BY OrderBy, Category");
$countrsDataCat = $objDBCD14->numRows($rsDataCat);

$rsDataStoreServices = $objDBCD14->query("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* ,CT.Category as CategoryName FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S, tbl_gf_category CT WHERE A.Id = B.StoreServiceId AND CT.CategoryId = B.CategoryId AND A.Status = S.Id AND A.CustId = '2501' AND IsDisabled = 0 AND Status = 2  $searchConcat AND NOT EXISTS(SELECT ServiceTitle FROM tbl_gf_store_services WHERE CustId = '$customerId' AND A.ServiceTitle = ServiceTitle) GROUP BY A.Id ORDER BY A.SortOrder ASC;");

$countStoreTotalServices = $objDBCD14->numRows($rsDataStoreServices);


$rsCustomer = $objDBCD14->queryUniqueObject("SELECT StoreNoOfProductsCanAdd,StoreConcatLink,IsDisableMerchantStore,MerchantAccount,AllowPublishServToHome FROM tbl_gf_customers WHERE CustomerId = '$customerId'");

$totalservicesAllow = $rsCustomer->StoreNoOfProductsCanAdd;
$isMerchant = $rsCustomer->MerchantAccount;
$storeName = $rsCustomer->StoreConcatLink;
$isDisableMerchantStore = $rsCustomer->IsDisableMerchantStore;
$allowFreeHand = $rsCustomer->AllowPublishServToHome;

/* 
	$rsDataStoreServicesTotal = $objDBCD14->query("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '$customerId' GROUP BY  A.Id ORDER BY A.Id ");
	$countStoreTotalServices = $objDBCD14->numRows($rsDataStoreServicesTotal); 	
*/

$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
$defaultImage = $rowSettings->StoreDefaultImage;
		
include "template$THEME/shop-import-services.php";
include 'footer.php';
?>