<?php

// $detailsIp = getIPDetails();

// $ipAddress = $_SERVER['REMOTE_ADDR'];
// unset($_SESSION['IPLat']);
// unset($_SESSION['IPLong']);
// unset($_SESSION['IPCountry_'.$ipAddress]);
// exit;

// echo "<pre>";
// print_r($_SESSION);
// exit;

if(@$INDEX_PAGE != '1')
{
	require('include/php/startsession.php');
	include 'header_includes.php';
}
include 'shop-header.php';

$qryStores = "SELECT c.CustomerId,c.StoreConcatLink,ShowStoreHome, StoreBrandName as Name, '5' as Rate ,StoreInfoStartTime,StoreInfoEndTime,StoreLogo
FROM tbl_gf_customers c 
LEFT JOIN tbl_gf_store_orders o ON c.CustomerId=o.StoreId AND o.OrderStatusId = 2 
LEFT JOIN tbl_gf_store_order_items as oi on oi.OrderId = o.Id 
WHERE IsDisableMerchantStore = 0 AND MerchantAccount = 1 AND ShowStoreHome = 1 GROUP BY c.CustomerId ORDER BY StoreOrdering ASC"; //SalePrice $orderBy

$rsStores = $objDBCD14->query($qryStores);


// $ipAddress = $_SERVER['REMOTE_ADDR']; // Replace with the IP address you want to look up

// if(isset($_SESSION['IPCountry_'.$ipAddress])){
	
// 	$lat	=	$_SESSION['IPLat'];
// 	$lng	=	$_SESSION['IPLong'];

// }
// else{
	
// 	$apiKey = '3a04b7a09116e7';
	
// 	// Create the API request URL
// 	$url = "http://ipinfo.io/{$ipAddress}?token={$apiKey}";

// 	// Perform the API request
// 	$response = file_get_contents($url);

// 	// Decode the JSON response
// 	$data = json_decode($response, true);
// 	// echo "<pre>";
// 	// print_r($data);
// 	// exit;
// 	// Extract and display the country name
// 	if (isset($data['country'])) {
		
// 		$latLong = $data['loc'];
// 		$latLongExploded = explode(',',$latLong);

// 		$country = $data['city'] . ' ' . $data['country'];
		
// 		$_SESSION['IPCountry_'.$ipAddress] = str_replace(' ','|',$country);
// 		$_SESSION['IPLat']  =   isset($latLongExploded[0]) ? $latLongExploded[0] : '';
// 		$_SESSION['IPLong'] = isset($latLongExploded[1]) ? $latLongExploded[1] : '';
		
// 	}
// }
	
// $lat	=	$_SESSION['IPLat'];
// $lng	=	$_SESSION['IPLong'];


$ipAddress = $_SERVER['REMOTE_ADDR']; // Replace with the IP address you want to look up

if(isset($_GET['unset']) && $_GET['unset'] == 1){
	unset($_SESSION['IP_Nearest_Country_'.$ipAddress]);
}

if(isset($_SESSION['IP_Nearest_Country_'.$ipAddress])){
	
	$lat	=	$_SESSION['IPNearestLat'];
	$lng	=	$_SESSION['IPNearestLong'];

}
else{
	
	$apiKey = '3a04b7a09116e7';
	
	// Create the API request URL
	$url = "http://ipinfo.io/{$ipAddress}?token={$apiKey}";

	// Perform the API request
	$response = file_get_contents($url);

	// Decode the JSON response
	$data = json_decode($response, true);
	
	// Extract and display the country name
	if (isset($data['country'])) {
		
		$latLong = $data['loc'];
		$latLongExploded = explode(',',$latLong);

		$country = $data['city'] . ' ' . $data['country'];
		
		$_SESSION['IP_Nearest_Country_'.$ipAddress] = str_replace(' ','|',$country);
		$_SESSION['IPNearestLat']  =   isset($latLongExploded[0]) ? $latLongExploded[0] : '';
		$_SESSION['IPNearestLong'] = isset($latLongExploded[1]) ? $latLongExploded[1] : '';
		$_SESSION['IPNearestISO'] = isset($data['country']) ? $data['country'] : '';
		
	}
}
	
$showNearest	= true;
$lat			=	$_SESSION['IPNearestLat'];
$lng			=	$_SESSION['IPNearestLong'];

$qryStoresNearest = "SELECT CONCAT(c.FirstName, ' ' , c.LastName) as CustomerName, c.CustomerId,c.StoreConcatLink,ShowStoreHome, StoreBrandName as Name, '5' as Rate ,StoreInfoStartTime,StoreInfoEndTime,StoreLogo,StoreLat,StoreLon,
Round(6371 * acos (cos ( radians({$lat}) ) * cos( radians( StoreLat ) ) * cos( radians(StoreLon) - radians({$lng}) ) + sin ( radians({$lat}) ) * sin( radians(StoreLat) )),1) AS distance
FROM tbl_gf_customers c 
LEFT JOIN tbl_gf_store_orders o ON c.CustomerId=o.StoreId AND o.OrderStatusId = 2 
LEFT JOIN tbl_gf_store_order_items as oi on oi.OrderId = o.Id 
LEFT JOIN tbl_gf_countries as ctr on ctr.CountryId = c.CountryId 
WHERE IsDisableMerchantStore = 0 AND MerchantAccount = 1 AND StoreConcatLink != '' GROUP BY c.CustomerId HAVING distance < 20 ORDER BY distance ASC"; //SalePrice $orderBy

//$_SESSION['nearest_query']	= $qryStores;

$rsStoresNearest = $objDBCD14->query($qryStoresNearest);
$countStores = $objDBCD14->numRows($rsStoresNearest);

$countStores = 0;
// If based on distance records not found then get based on country.
if($countStores == 0){
	
	$qryStoresNearest = "SELECT CONCAT(c.FirstName, ' ' , c.LastName) as CustomerName, c.CustomerId,c.StoreConcatLink,ShowStoreHome, StoreBrandName as Name, '5' as Rate ,StoreInfoStartTime,StoreInfoEndTime,StoreLogo,StoreLat,StoreLon, Round(6371 * acos (cos ( radians({$lat}) ) * cos( radians( StoreLat ) ) * cos( radians(StoreLon) - radians({$lng}) ) + sin ( radians({$lat}) ) * sin( radians(StoreLat) )),1) AS distance
	FROM tbl_gf_customers c 
	LEFT JOIN tbl_gf_store_orders o ON c.CustomerId=o.StoreId AND o.OrderStatusId = 2 
	LEFT JOIN tbl_gf_store_order_items as oi on oi.OrderId = o.Id 
	LEFT JOIN tbl_gf_country_services_provider as ctrp on c.CustomerId = ctrp.CustId
	LEFT JOIN tbl_gf_countries as ctr on ctr.CountryId = ctrp.CtryId 
	WHERE IsDisableMerchantStore = 0 AND MerchantAccount = 1 AND StoreConcatLink != '' AND ISO = '".$_SESSION['IPNearestISO']."' GROUP BY c.CustomerId 
	ORDER BY 
    CASE 
        WHEN c.CustomerId = 2501 THEN 0 -- Specific record first
        WHEN distance IS NULL THEN 2   -- NULL distances last
        ELSE 1                         -- All other records
    END,
    distance ASC
	"; //SalePrice $orderBy

	// echo $qryStoresNearest;
	// exit;

	//$_SESSION['nearest_query']	= $qryStores;

	$rsStoresNearest = $objDBCD14->query($qryStoresNearest);
	$countStores = $objDBCD14->numRows($rsStoresNearest);

}

//telegramInformToAdmin($objDBCD14,6,91810730);

//sendTwilioWhatsAppMessage('+923337276342','Test');

/* $paymentId = 79;
$customerId = 2608;

updateUnlockingWebInvoice($paymentId, $customerId, $objDBCD14);
exit; */

/* sendTwilioWhatsAppMessage(1,'Test');
exit; */

 


/* $ip = $_GET['ip'];
$email = $_GET['email'];
$phone = $_GET['phone'];
verifyMaxmind($ip,$email,$phone);
 */
//unset($_SESSION["CART_PRODUCTS_MAINWEB"]);

/* 
$customerId = 2526;
$message = 'Test By Ahmed';
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

echo 'here';
$telegramBotKey = $objDBCD14->queryUniqueObject("SELECT TelegramBotKey FROM tbl_gf_email_settings WHERE Id = 1");
		
if ($telegramBotKey && $telegramBotKey->TelegramBotKey) {
	$bot = new \TelegramBot\Api\BotApi($telegramBotKey->TelegramBotKey);
	$botName = $bot->getMe()->getUsername();
	
}
$telegramAuth = $objDBCD14->queryUniqueObject("SELECT TelegramId FROM tbl_gf_telegram_auth WHERE UserId = '".$customerId."'");
if ($telegramAuth) {
	if ($telegramAuth->TelegramId) {
		
		$chatId = $telegramAuth->TelegramId;
		$bot = new \TelegramBot\Api\Client($telegramBotKey->TelegramBotKey);
		$bot->run();
		$bot->sendMessage($chatId, $message, 'html', false, null, null);
		
	}
}
exit; */

$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
$defaultImg = $rowSettings->StoreDefaultImage;

$rsBanners = $objDBCD14->query("SELECT BannerId, BannerTitle, Detail, BannerPath, URL FROM tbl_gf_banner WHERE DisableBanner = 0 AND BannerType = 1 ORDER BY OrderBy");
$countBanner = $objDBCD14->numRows($rsBanners);

$rsBanners2 = $objDBCD14->query("SELECT BannerId, BannerTitle, Detail, BannerPath, URL FROM tbl_gf_banner WHERE DisableBanner = 0 AND BannerType = 1 ORDER BY OrderBy");
$countBanner2 = $objDBCD14->numRows($rsBanners2);

$rsProdCats = $objDBCD14->query("SELECT CategoryId, Category, SEOURLName, Picture FROM tbl_gf_category WHERE DisableCategory = 0 ORDER BY OrderBy, Category");
$rsProdCats2 = $objDBCD14->query("SELECT CategoryId, Category, SEOURLName, Picture FROM tbl_gf_category WHERE DisableCategory = 0 AND IsMerchantPanelOnly = 0 ORDER BY OrderBy, Category");

$rsCatProds = $objDBCD14->query("SELECT COUNT(C.ProductId) AS TotalProducts, C.CategoryId FROM tbl_gf_products B, tbl_gf_product_categories C 
			WHERE B.ProductId = C.ProductId	AND  Approved = '1' AND DisableProduct = 0 AND B.ProductId <> '1' GROUP BY C.CategoryId");

$ARR_CAT_PRODS = array();
while($row = $objDBCD14->fetchNextObject($rsCatProds))
{
	$ARR_CAT_PRODS[$row->CategoryId] = $row->TotalProducts;
}

$ARR_PRODS_NEW = array();
$ARR_PRODS_HOT = array();
$ARR_PRODS_SALE = array();
$ARR_PRODS_FTRD = array();
$ARR_NEWS = array();

$sliderNews = 0;
$rsProdsNewArrivals = $objDBCD14->query("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.*,StoreBrandName as CustomerName FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S, tbl_gf_customers C  WHERE A.Id = B.StoreServiceId AND C.CustomerId = A.CustId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND IsShowMAinSiteHome = 1 AND DisableFromHomeAfterDays > 0 AND A.CustId = 2501 GROUP BY A.Id ORDER BY RAND() DESC LIMIT 30");
					
while($row = $objDBCD14->fetchNextObject($rsProdsNewArrivals))
{
	$id = $row->Id;
	$rsAvg = $objDBCD14->queryUniqueObject("SELECT AVG(Rate) as 'Average' FROM tbl_gf_customer_reviews cr 
	LEFT JOIN tbl_gf_store_orders so on cr.OrderId = so.Id 
	LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = cr.InvoiceId 
	LEFT JOIN tbl_gf_store_order_items oi on oi.OrderId = so.Id 
	WHERE Type = 2 AND oi.ServiceId = '$id'");
	
	$average = ($rsAvg->Average ? $rsAvg->Average : '0');
	
	$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
	if(str_replace(' ','',$row->Pic)){
		$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$row->Pic;	
	}
	$productPrice = roundMe($row->Price);
	
	$ARR_PRODS_NEW[$row->Id]['ID'] = $row->Id;
	$ARR_PRODS_NEW[$row->Id]['Name'] = stripslashes($row->ServiceTitle);
	$ARR_PRODS_NEW[$row->Id]['Price'] = roundMe($row->Price);
	$ARR_PRODS_NEW[$row->Id]['Image'] = $prodImg;
	$ARR_PRODS_NEW[$row->Id]['MinQty'] = $row->MinQty;
	$ARR_PRODS_NEW[$row->Id]['MaxQty'] = $row->MaxQty;
	$ARR_PRODS_NEW[$row->Id]['CustomerName'] = $row->CustomerName;
	$ARR_PRODS_NEW[$row->Id]['IsNew'] = '';
	$ARR_PRODS_NEW[$row->Id]['Rate'] = $average;
	$ARR_PRODS_NEW[$row->Id]['StoreId'] = $row->CustId;
}

$rsProdsBestSeller = $objDBCD14->query("SELECT StoreConcatLink, ss.*,COUNT(oi.ServiceId) as TotalOrders ,ss.ServiceTitle ,c.StoreBrandName as CustomerName FROM tbl_gf_store_services as ss
LEFT JOIN tbl_gf_store_order_items as oi on oi.ServiceId = ss.Id
LEFT JOIN tbl_gf_store_orders as so on oi.OrderId = so.Id AND so.OrderStatusId = 2
LEFT JOIN tbl_gf_customers as c on c.CustomerId = ss.CustId 
WHERE ss.Status = 2 AND IsShowMAinSiteHome = 1 AND DisableFromHomeAfterDays > 0 AND IsDisabled = 0 AND c.CustomerId = 2501
GROUP BY ss.Id ORDER BY TotalOrders DESC LIMIT 5;");
					
while($row = $objDBCD14->fetchNextObject($rsProdsBestSeller))
{
	$id = $row->Id;
	$rsAvg = $objDBCD14->queryUniqueObject("SELECT AVG(Rate) as 'Average' FROM tbl_gf_customer_reviews cr 
	LEFT JOIN tbl_gf_store_orders so on cr.OrderId = so.Id 
	LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = cr.InvoiceId 
	LEFT JOIN tbl_gf_store_order_items oi on oi.OrderId = so.Id 
	WHERE Type = 2 AND oi.ServiceId = '$id'");
	
	$average = ($rsAvg->Average ? $rsAvg->Average : '0');
	
	$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
	if(str_replace(' ','',$row->Pic)){
		$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$row->Pic;	
	}
	$productPrice = roundMe($row->Price);
	
	$ARR_PRODS_BEST_SELLER[$row->Id]['ID'] = $row->Id;
	$ARR_PRODS_BEST_SELLER[$row->Id]['Name'] = stripslashes($row->ServiceTitle);
	$ARR_PRODS_BEST_SELLER[$row->Id]['Price'] = roundMe($row->Price);
	$ARR_PRODS_BEST_SELLER[$row->Id]['Image'] = $prodImg;
	$ARR_PRODS_BEST_SELLER[$row->Id]['MinQty'] = $row->MinQty;
	$ARR_PRODS_BEST_SELLER[$row->Id]['MaxQty'] = $row->MaxQty;
	$ARR_PRODS_BEST_SELLER[$row->Id]['CustomerName'] = $row->CustomerName;
	$ARR_PRODS_BEST_SELLER[$row->Id]['IsNew'] = '';
	$ARR_PRODS_BEST_SELLER[$row->Id]['Rate'] = $average;
	$ARR_PRODS_BEST_SELLER[$row->Id]['StoreId'] = $row->CustId;
	$ARR_PRODS_BEST_SELLER[$row->Id]['StoreConcatLink'] = $row->StoreConcatLink;
	$ARR_PRODS_BEST_SELLER[$row->Id]['Slug'] = $row->Slug;
}

$rsHomeCatProds = $objDBCD14->query("SELECT * FROM tbl_gf_category WHERE DisableCategory = 0 AND ArchivedCategory = 0 ORDER BY OrderBy, 
Category");
$homeCatProds = $objDBCD14->numRows($rsHomeCatProds);


$rsBlogs = $objDBCD14->query("SELECT NewsId, NewsTitle, ShortDescription, DisableNews, NewsImage, ImageURL, SEOURLName, A.AddedAt, Category FROM tbl_gf_news A LEFT JOIN tbl_gf_news_cat B ON (A.CategoryId = B.CategoryId) WHERE AtWebsite = 1 ORDER BY NewsTitle DESC");
$countBlogs = $objDBCD14->numRows($rsBlogs);


$currentDate = date('Y-m-d');
$rsBannerAdvertisements = $objDBCD14->query("SELECT pp.* , c.StoreConcatLink FROM tbl_gf_home_packages_purchase as pp JOIN tbl_gf_customers as c ON pp.CustId = c.CustomerId WHERE StartDate <= '$currentDate' AND EndDate >= '$currentDate' AND IsPublished = 1 GROUP BY PckgId ORDER BY pp.Id DESC LIMIT 7");
$countBannerAdvertisements = $objDBCD14->numRows($rsBannerAdvertisements);

$pckgBanners = array();
while($row = $objDBCD14->fetchNextObject($rsBannerAdvertisements))
{
	$pckgBanners[$row->PckgId] = $row;
}

$rsNewsTop = $objDBCD14->query("SELECT* FROM general_home_images WHERE Type = 1 AND IsDisable = 0 ORDER BY Id ASC");
$countTopNews = $objDBCD14->numRows($rsNewsTop);

$rsNewsBottom = $objDBCD14->query("SELECT* FROM general_home_images WHERE Type = 2 AND IsDisable = 0  ORDER BY Id ASC");
$countTopBottom = $objDBCD14->numRows($rsNewsBottom);

$rsNewsBannerOne 	= $objDBCD14->queryUniqueObject("SELECT* FROM general_home_images WHERE Id = 1 AND IsDisable = 0  ORDER BY Id ASC");
$rsNewsBannerSecond = $objDBCD14->queryUniqueObject("SELECT* FROM general_home_images WHERE Id = 2 AND IsDisable = 0  ORDER BY Id ASC");



$rsProds = $objDBCD14->query("SELECT BD.BrandId, BD.BrandName, BD.OrderBy, CT.OrderBy, CT.Category, CT.CategoryId, StoreConcatLink,Slug, S.Id as 'ServiceStatusId' , S.ServiceStatus, A.*,CONCAT(C.FirstName,' ',C.LastName) as CustomerName 
FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S, tbl_gf_customers C, tbl_gf_category as CT, tbl_gf_category_brands as BD
WHERE A.Id = B.StoreServiceId AND CT.CategoryId = B.CategoryId AND BD.BrandId = B.BrandId AND C.CustomerId = A.CustId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND (A.CustId = 2501 OR (DisableFromHomeAfterDays > 0 AND IsShowMAinSiteHome = 1)) AND IsShowHome = 1  GROUP BY A.Id ORDER BY CT.OrderBy, BD.OrderBy ASC");

$isPromotion = 0;
$titleProducts = 'All Products';

$productsByCategory = [];

while ($row = $objDBCD14->fetchNextObject($rsProds)) {

	$idService = $row->Id;
	$rsAvg = $objDBCD14->queryUniqueObject("SELECT AVG(Rate) as 'Average' FROM tbl_gf_customer_reviews cr 
	LEFT JOIN tbl_gf_store_orders so on cr.OrderId = so.Id 
	LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = cr.InvoiceId 
	LEFT JOIN tbl_gf_store_order_items oi on oi.OrderId = so.Id 
	WHERE Type = 2 AND oi.ServiceId = '$idService'");
	
	$average = ($rsAvg->Average ? $rsAvg->Average : '0');
	
	$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
	if(str_replace(' ','',$row->Pic)){
		$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$row->Pic;	
	}
	$productPrice = roundMe($row->Price);

    // Assuming category name is in $row->Category (adjust if it's CategoryName or similar)
    $categoryName = ($row->BrandId . '|' . $row->BrandName) ?? 'Uncategorized';

    // Initialize category if not exists
    if (!isset($productsByCategory[$categoryName])) {
        $productsByCategory[$categoryName] = [];
    }

    // Build product array
    $product = [
        'ID'             => $row->Id,
        'Name'           => stripslashes($row->ServiceTitle),
        'Price'          => roundMe($row->Price),
        'Image'          => $prodImg,
        'MinQty'         => $row->MinQty,
        'MaxQty'         => $row->MaxQty,
        'CustomerName'   => $row->CustomerName,
        'StoreId'        => $row->CustId,
        'IsNew'          => '',
        'Rate'           => $average,
        'StoreConcatLink'=> $row->StoreConcatLink,
        'Slug'           => $row->Slug,
        'BrandId'        => $row->BrandId,
        'CategoryId'     => $row->CategoryId
    ];

    // Save in flat array (if you still need it)
    $ARR_PRODS_FTRD[$row->Id] = $product;

    // Add into grouped category array
    $productsByCategory[$categoryName][] = $product;

	// 🔹 Sort categories by number of products (largest first)
	// uasort($productsByCategory, function($a, $b) {
	// 	return count($b) - count($a);
	// });
}

include "template$THEME/shop-index.php";
	
if(@$INDEX_PAGE != '1')
{
	include 'footer.php';
}
?>