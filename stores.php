<?php

if(@$INDEX_PAGE != '1')
{
	require('include/php/startsession.php');
	include 'header_includes.php';
}
include 'shop-header.php';

$currentUrl = $_SERVER['REQUEST_URI'];

// Explode the URL into an array of segments
$segments = explode('/', trim($currentUrl, '/'));

// Get the desired segment (e.g., the second segment)
$ctr = isset($segments[2]) ? $segments[2] : null;

$lat = isset($_SESSION['latitude']) ? $_SESSION['latitude'] : (isset($_SESSION['IPLat']) ? $_SESSION['IPLat'] : '25.276987');
$lng = isset($_SESSION['longitude']) ? $_SESSION['longitude'] : (isset($_SESSION['IPLong']) ? $_SESSION['IPLong'] : '55.296249');

if($ctr == 'nearest'){

	$qryStores = "SELECT CONCAT(c.FirstName, ' ' , c.LastName) as CustomerName, c.CustomerId,c.StoreConcatLink,ShowStoreHome, StoreBrandName as Name, '5' as Rate ,StoreInfoStartTime,StoreInfoEndTime,StoreLogo,StoreLat,StoreLon,
	Round(6371 * acos (cos ( radians({$lat}) ) * cos( radians( StoreLat ) ) * cos( radians(StoreLon) - radians({$lng}) ) + sin ( radians({$lat}) ) * sin( radians(StoreLat) )),1) AS distance
	FROM tbl_gf_customers c 
	LEFT JOIN tbl_gf_store_orders o ON c.CustomerId=o.StoreId AND o.OrderStatusId = 2 
	LEFT JOIN tbl_gf_store_order_items as oi on oi.OrderId = o.Id 
	LEFT JOIN tbl_gf_countries as ctr on ctr.CountryId = c.CountryId 
	WHERE IsDisableMerchantStore = 0 AND MerchantAccount = 1 AND StoreConcatLink != '' GROUP BY c.CustomerId HAVING distance < 20 ORDER BY distance ASC"; //SalePrice $orderBy

}
else if($ctr == 'worldwide'){

	$qryStores = "SELECT CONCAT(c.FirstName, ' ' , c.LastName) as CustomerName, c.CustomerId,c.StoreConcatLink,ShowStoreHome, StoreBrandName as Name, '5' as Rate ,StoreInfoStartTime,StoreInfoEndTime,StoreLogo,StoreLat,StoreLon,
	Round(6371 * acos (cos ( radians({$lat}) ) * cos( radians( StoreLat ) ) * cos( radians(StoreLon) - radians({$lng}) ) + sin ( radians({$lat}) ) * sin( radians(StoreLat) )),1) AS distance
	FROM tbl_gf_customers c 
	LEFT JOIN tbl_gf_store_orders o ON c.CustomerId=o.StoreId AND o.OrderStatusId = 2 
	LEFT JOIN tbl_gf_store_order_items as oi on oi.OrderId = o.Id 
	LEFT JOIN tbl_gf_countries as ctr on ctr.CountryId = c.CountryId 
	WHERE IsDisableMerchantStore = 0 AND MerchantAccount = 1 AND StoreConcatLink != '' AND c.CustomerId != 2501 GROUP BY c.CustomerId"; //SalePrice $orderBy

}
else{
	// $qryStoresOld = "SELECT CONCAT(c.FirstName, ' ' , c.LastName) as CustomerName, c.CustomerId,c.StoreConcatLink,ShowStoreHome, StoreBrandName as Name, '5' as Rate ,StoreInfoStartTime,StoreInfoEndTime,StoreLogo,StoreLat,StoreLon,
	// Round(6371 * acos (cos ( radians({$lat}) ) * cos( radians( StoreLat ) ) * cos( radians(StoreLon) - radians({$lng}) ) + sin ( radians({$lat}) ) * sin( radians(StoreLat) )),1) AS distance
	// FROM tbl_gf_customers c 
	// LEFT JOIN tbl_gf_store_orders o ON c.CustomerId=o.StoreId AND o.OrderStatusId = 2 
	// LEFT JOIN tbl_gf_store_order_items as oi on oi.OrderId = o.Id 
	// LEFT JOIN tbl_gf_country_services_provider as ctrp on c.CustomerId = ctrp.CustId
	// LEFT JOIN tbl_gf_countries as ctr on ctr.CountryId = c.CountryId 
	// WHERE IsDisableMerchantStore = 0 AND MerchantAccount = 1 AND ctr.ISO = '$ctr' AND StoreConcatLink != '' AND c.CustomerId != 2501 GROUP BY c.CustomerId ORDER BY distance ASC"; //SalePrice $orderBy


	$qryStores = "SELECT CONCAT(c.FirstName, ' ' , c.LastName) as CustomerName, c.CustomerId,c.StoreConcatLink,ShowStoreHome, StoreBrandName as Name, '5' as Rate ,StoreInfoStartTime,StoreInfoEndTime,StoreLogo,StoreLat,StoreLon, Round(6371 * acos (cos ( radians({$lat}) ) * cos( radians( StoreLat ) ) * cos( radians(StoreLon) - radians({$lng}) ) + sin ( radians({$lat}) ) * sin( radians(StoreLat) )),1) AS distance
		FROM tbl_gf_customers c 
		LEFT JOIN tbl_gf_store_orders o ON c.CustomerId=o.StoreId AND o.OrderStatusId = 2 
		LEFT JOIN tbl_gf_store_order_items as oi on oi.OrderId = o.Id 
		LEFT JOIN tbl_gf_country_services_provider as ctrp on c.CustomerId = ctrp.CustId
		LEFT JOIN tbl_gf_countries as ctr on ctr.CountryId = ctrp.CtryId 
		WHERE IsDisableMerchantStore = 0 AND MerchantAccount = 1 AND StoreConcatLink != '' AND c.CustomerId != 2501 AND ISO = '".$_SESSION['IPNearestISO']."' GROUP BY c.CustomerId "; //SalePrice $orderBy	
}


$rsStores = $objDBCD14->query($qryStores);

$qryStoresInfo = "SELECT c.CustomerId,c.StoreConcatLink,ShowStoreHome, StoreBrandName as Name, '5' as Rate ,StoreInfoStartTime,StoreInfoEndTime,StoreLogo,StoreLat,StoreLon FROM tbl_gf_customers c WHERE CustomerId = 2501"; //SalePrice $orderBy

$rsStoresInfo = $objDBCD14->queryUniqueObject($qryStoresInfo);

$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
$defaultImg = $rowSettings->StoreDefaultImage;

include "template$THEME/stores.php";
	
if(@$INDEX_PAGE != '1')
{
	include 'footer.php';
}
?>