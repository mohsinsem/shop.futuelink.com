<?php

if(@$INDEX_PAGE != '1')
{
	require('include/php/startsession.php');
	include 'header_includes.php';
}
include 'shop-header.php';

/* $orderId = 50006;
$arr = getEmailDetails($objDBCD14);
newShopStoreOrderEmail($orderId, $arr, $objDBCD14, '',$BASE_URL);
exit;
	 */	
			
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

//$daysLeft = 0;
$catID   = isset($_REQUEST['ct_id']) ? check_input($_REQUEST['ct_id'], $objDBCD14->dbh) : '';
$brandID   = isset($_REQUEST['b_id']) ? check_input($_REQUEST['b_id'], $objDBCD14->dbh) : '';

$rsProdCats = $objDBCD14->query("SELECT CategoryId, Category, SEOURLName, Picture FROM tbl_gf_category WHERE DisableCategory = 0 ORDER BY OrderBy, Category");

$rsCatProds = $objDBCD14->query("SELECT COUNT(C.ProductId) AS TotalProducts, C.CategoryId FROM tbl_gf_products B, tbl_gf_product_categories C WHERE B.ProductId = C.ProductId	AND  Approved = '1' AND DisableProduct = 0 AND B.ProductId <> '1' GROUP BY C.CategoryId");
/* 
$rsReviews = $objDBCD14->query("SELECT * FROM tbl_gf_customer_reviews ORDER BY Id DESC LIMIT 7");
$countReviews = $objDBCD14->numRows($rsReviews); */

include "template$THEME/web-index.php";
	
if(@$INDEX_PAGE != '1')
{
	include 'footer.php';
}
?>