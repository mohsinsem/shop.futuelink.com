<?php
require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';
$strWhere = '';
$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : 0;
$brandid = isset($_REQUEST['brandid']) ? $purifier->purify(check_input($_REQUEST['brandid'], $objDBCD14->dbh)) : 0;
$ob = isset($_REQUEST['ob']) ? $purifier->purify(check_input($_REQUEST['ob'], $objDBCD14->dbh)) : 0;
$ord = isset($_REQUEST['ord']) ? $purifier->purify(check_input($_REQUEST['ord'], $objDBCD14->dbh)) : 'ASC';
$limit = isset($_REQUEST['records']) && is_numeric($_REQUEST['records']) ? $purifier->purify(check_input($_REQUEST['records'], $objDBCD14->dbh)) : 50;
$catID = isset($_POST['catID']) ? $purifier->purify(check_input($_POST['catID'], $objDBCD14->dbh)) : '';
$glblSearch = isset($_POST['txtGlblSearch']) ? $purifier->purify(check_input($_POST['txtGlblSearch'], $objDBCD14->dbh)) : '';

$uriSegments = explode("/", parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$catName = '';
if(isset($uriSegments[3]))
	$strWhere = " AND B.CategoryId = '$uriSegments[3]'";
if(isset($uriSegments[4]))
	$strWhere = " AND B.BrandId = '$uriSegments[4]'";
if($id)
{
	//$strWhere = " AND C.SEOURLName = '$id'";
	$rwCatDtl = $objDBCD14->queryUniqueObject("SELECT HTMLTitle, MetaKW, MetaTags,Category FROM tbl_gf_category A WHERE CategoryId = '$id'");
	if($rwCatDtl->MetaKW != '')
		$META_KW_CONTENTS = stripslashes($rwCatDtl->MetaKW);
	if($rwCatDtl->MetaTags != '')
		$META_DESC_CONTENTS = stripslashes($rwCatDtl->MetaTags);
	if($rwCatDtl->HTMLTitle != '')
		$SITE_TITLE = stripslashes($rwCatDtl->HTMLTitle);
	if($rwCatDtl->Category != '')
		$catName = stripslashes($rwCatDtl->Category);
}

$eu = 0;
$txtlqry = "&id=$id";
$txtlqry .= "&ord=$ord";
$txtlqry .= "&ob=$ob";
$txtlqry .= "&records=$limit";
$page_name = $_SERVER['PHP_SELF'];
if(!isset($start))
	$start = 0;

if(isset($_GET["start"]))
	$start = $_GET["start"];

$eu = ($start - 0);
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;
$orderBy = 'POrderBy';
if($ob == '1')
	$orderBy = 'ServiceTitle';
else if($ob == '2')
	$orderBy = 'ProductPrice';

if(trim($glblSearch) != '')
{
	$strWhere .= " AND (ServiceTitle LIKE '%$glblSearch%')";
}
if(trim($catID) != '')
{
	$strWhere .= " AND (B.CategoryId = '$catID')";
}

$ARR_PRODS_NEW = array();
$ARR_PRODS_HOT = array();
$ARR_PRODS_SALE = array();
$ARR_PRODS_FTRD = array();
$ARR_NEWS = array();
$sliderNews = 0;		

$rsProdsCount = $objDBCD14->query("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.*,CONCAT(C.FirstName,' ',C.LastName) as CustomerName FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S, tbl_gf_customers C
  WHERE A.Id = B.StoreServiceId AND C.CustomerId = A.CustId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND IsShowMAinSiteHome = 1 AND DisableFromHomeAfterDays > 0  $strWhere GROUP BY A.Id ORDER BY A.SortOrder ASC");
$number_of_result = $objDBCD14->numRows($rsProdsCount);

if (!isset ($_GET['page']) ) {  
    $page = 1;  
} else {  
    $page = $_GET['page'];  
}  
$results_per_page = 9;  
$page_first_result = ($page-1) * $results_per_page; 


//determine the total number of pages available  
$number_of_page = ceil ($number_of_result / $results_per_page);
$TODAY_DT_TM = setDtTmWRTYourCountry($objDBCD14);

//$rsProds = $objDBCD14->query("SELECT (SELECT count(*) FROM `tbl_gf_product_fields` as PF WHERE `PF`.`ProductId` = P.ProductId) AS `FieldsCount`, P.ProductId, ProductName, IsNew, ProductPrice, Picture, FeaturedProduct, IsHot, OnSale, PromoStartDate, PromoEndDate, PromoDiscount, SEOURLName, DAY(PromoEndDate) AS DPED, MONTHNAME(PromoEndDate) AS MPED, YEAR(PromoEndDate) AS YPED FROM tbl_gf_products as P LEFT JOIN tbl_gf_product_categories as C on P.ProductId = C.ProductId WHERE Approved = '1' AND DisableProduct = '0' AND P.ProductId <> '1' {$strWhere}  GROUP BY P.ProductId ORDER BY POrderBy, ProductName DESC LIMIT " . $page_first_result . ',' . $results_per_page);

$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
$defaultImg = $rowSettings->StoreDefaultImage;

$rsProds = $objDBCD14->query("SELECT BD.BrandId, BD.BrandName, BD.OrderBy, CT.OrderBy, CT.Category, StoreConcatLink,Slug, S.Id as 'ServiceStatusId' , S.ServiceStatus, A.*,CONCAT(C.FirstName,' ',C.LastName) as CustomerName 
FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S, tbl_gf_customers C, tbl_gf_category as CT, tbl_gf_category_brands as BD
WHERE A.Id = B.StoreServiceId AND CT.CategoryId = B.CategoryId AND BD.BrandId = B.BrandId AND C.CustomerId = A.CustId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND (A.CustId = 2501 OR (DisableFromHomeAfterDays > 0 AND IsShowMAinSiteHome = 1)) $strWhere GROUP BY A.Id ORDER BY CT.OrderBy, BD.OrderBy ASC");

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
        'BrandId'        => $row->BrandId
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

// echo "<pre>";
// print_r($productsByCategory);
// exit;

// while($row = $objDBCD14->fetchNextObject($rsProds))
// {
// 	$idService = $row->Id;
// 	$rsAvg = $objDBCD14->queryUniqueObject("SELECT AVG(Rate) as 'Average' FROM tbl_gf_customer_reviews cr 
// 	LEFT JOIN tbl_gf_store_orders so on cr.OrderId = so.Id 
// 	LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = cr.InvoiceId 
// 	LEFT JOIN tbl_gf_store_order_items oi on oi.OrderId = so.Id 
// 	WHERE Type = 2 AND oi.ServiceId = '$idService'");
	
// 	$average = ($rsAvg->Average ? $rsAvg->Average : '0');
	
// 	$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
// 	if(str_replace(' ','',$row->Pic)){
// 		$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$row->Pic;	
// 	}
// 	$productPrice = roundMe($row->Price);
	
// 	$ARR_PRODS_FTRD[$row->Id]['ID'] = $row->Id;
// 	$ARR_PRODS_FTRD[$row->Id]['Name'] = stripslashes($row->ServiceTitle);
// 	$ARR_PRODS_FTRD[$row->Id]['Price'] = roundMe($row->Price);
// 	$ARR_PRODS_FTRD[$row->Id]['Image'] = $prodImg;
// 	$ARR_PRODS_FTRD[$row->Id]['MinQty'] = $row->MinQty;
// 	$ARR_PRODS_FTRD[$row->Id]['MaxQty'] = $row->MaxQty;
// 	$ARR_PRODS_FTRD[$row->Id]['CustomerName'] = $row->CustomerName;
// 	$ARR_PRODS_FTRD[$row->Id]['StoreId'] = $row->CustId;
// 	$ARR_PRODS_FTRD[$row->Id]['IsNew'] = '';
// 	$ARR_PRODS_FTRD[$row->Id]['Rate'] = $average;
// 	$ARR_PRODS_FTRD[$row->Id]['StoreConcatLink'] = $row->StoreConcatLink;
// 	$ARR_PRODS_FTRD[$row->Id]['Slug'] = $row->Slug;
// }

include "template$THEME/shop-products.php";
include 'footer.php';
?>