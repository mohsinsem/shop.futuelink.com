<?php
require('include/php/startsession.php');
include 'header_includes.php';
$storeId = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$storeUrl = isset($_REQUEST['storeUrl']) ? check_input($_REQUEST['storeUrl'], $objDBCD14->dbh) : 0;

if($storeId > 0)
{
	// Get Merchant ID according to above 2 variables.
	
	$storerInfo = $objDBCD14->queryUniqueObject("SELECT CustomerId,CONCAT(`FirstName`, ' ', `LastName`) as StoreName FROM tbl_gf_customers WHERE CustomerId = '".$storeId."'");
	
	$storeName = '';
	if(isset($storerInfo->CustomerId)){
		
		$customerId = $storerInfo->CustomerId;
		$storeName = $storerInfo->StoreName;
		
		$rowUserCurrentPackage = $objDBCD14->queryUniqueObject("SELECT tbl_gf_users_packages_prices.* , tbl_gf_plans_packages_prices.Days, tbl_gf_plans_packages_prices.Title,NoOfServices FROM tbl_gf_users_packages_prices LEFT JOIN tbl_gf_plans_packages_prices on tbl_gf_users_packages_prices.PackageId = tbl_gf_plans_packages_prices.Id WHERE tbl_gf_users_packages_prices.IsStore = 1 AND tbl_gf_users_packages_prices.CustId = " . $customerId . " ORDER BY Id DESC");
		if($rowUserCurrentPackage){
				
			$dt1 = strtotime(date('Y-m-d')); //Enter your first date
			$dt2 = strtotime(date('Y-m-d',strtotime($rowUserCurrentPackage->CreatedAt))); //Enter your second date
			$daysLeft =  $rowUserCurrentPackage->Days - abs(($dt1 - $dt2) / (60 * 60 * 24));
			
			//$daysLeft = 0;
		}
		$allow = 1;
		$loginRequired = 0;
		$tittle = $message = '';
		$url = $_SESSION['storeURL'] = $storeUrl . "/storecheckout";
		
		// temporary
		$daysLeft = 10;
		if($daysLeft > 0){
			
			$totalItems = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();
			
			if($totalItems <= 0){
				
				$allow = 0;
				$tittle = 'Empty Cart';
				$message = 'Please select products to process.';
			}
			else{
				
				if(!isset($_SESSION['GSM_FUS_ECustomerId'])){
					$allow = 0;
					$loginRequired = 1;
					$tittle = 'Login Required';
					$message = 'Please login with customer account to process.';

					// This is old process, which was changed on OCT 09
					//$url = $BASE_URL . "shop-login.php?login_msg=1&redirect=storeUrl";

					$url = $BASE_URL . "retail-checkout.php?redirect=storeUrl&storeId=".$storeId;
				}
			}
		}
		else{
			
			$allow = 0;
			$tittle = 'Store Disabled';
			$message = 'Store is disabled due to some reasons.';
		}
		
		$data['allow']  	= $allow;
		$data['loginRequired']  	= $loginRequired;
		$data['tittle']  	= $tittle;
		$data['url']  	= $url;
		$data['message']  	= $message;
		
		echo json_encode($data);
		exit;
	
	}
}

?>