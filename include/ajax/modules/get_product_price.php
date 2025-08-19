<?
require('../../php/startsession.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
if($_SERVER['HTTP_HOST'] == 'localhost')
{
    error_reporting(0);
}
$html = '';	
	
		
if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '') {
	
	$qty = isset($_POST['qty']) ? $_POST['qty'] : '1';
	$id = isset($_POST['productId']) ? $_POST['productId'] : '0';
	
	if($id){
		
		$rwProduct = $objDBCD14->queryUniqueObject("SELECT P.*, PromoStartDate, PromoEndDate, PromoDiscount, SEOURLName, DAY(PromoEndDate) AS DPED, MONTHNAME(PromoEndDate) AS MPED, YEAR(PromoEndDate) AS YPED FROM tbl_gf_products as P LEFT JOIN tbl_gf_product_categories as C on P.ProductId = C.ProductId WHERE Approved = '1' AND DisableProduct = '0' AND P.ProductId <> '1' AND ShowOnMerchantPanel = 1 AND P.ProductId = '$id' GROUP BY P.ProductId ORDER BY POrderBy, ProductName DESC");
	
		$TODAY_DT_TM = setDtTmWRTYourCountry($objDBCD14);
		
		$productPrice = getProductPrice($rwProduct->ProductId, $rwProduct->ProductPrice, $rwProduct->PromoStartDate, $rwProduct->PromoEndDate, $rwProduct->PromoDiscount, $TODAY_DT_TM, 1, $objDBCD14);
		$originalPrice = roundMe($rwProduct->ProductPrice);
	
		$productName = $rwProduct->ProductName;
		$timeTaken = $rwProduct->TimeTaken;
		$allowQty = $rwProduct->AllowQty;
		$minQty = $rwProduct->MinQty;
		$maxQty = $rwProduct->MaxQty;
		$PROMO_END_DT = substr($rwProduct->MPED, 0, 3).' '.$rwProduct->DPED.', '.$rwProduct->YPED;
		$IS_PROMO = ifPromoDiscountApplied($TODAY_DT_TM, $rwProduct->PromoStartDate, $rwProduct->PromoEndDate);
		$Percentage = get_percentage($rwProduct->ProductPrice, $productPrice);
	
	
		$price = $productPrice;
		// Check is bulk prices.
		// Check if it merchant then get price of merchant
		if(isset($_SESSION['EMerchantAccount']) && $_SESSION['EMerchantAccount'] == 1){
			
			$rsGroup = $objDBCD14->queryUniqueObject("SELECT MinQty, MaxQty, GroupId, Price FROM tbl_gf_product_bulk_group_prices WHERE GroupId = 4 AND ProductId = '$id' AND MinQty <= '$qty' AND MaxQty >= '$qty'");
			if(isset($rsGroup->Price)){
				$price = $rsGroup->Price;
			}
			else{
				
				// check if merchant discount price added
				$rsMerchantPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_plans_packages_prices_services WHERE PricePlanId = 4 AND PackageId = '$id'");
				if(isset($rsMerchantPrice->Price)){
					$price = $rsMerchantPrice->Price;
				}
				else{
					// If range not find then check if more than maximum quantity
					$rsGroup = $objDBCD14->queryUniqueObject("SELECT MinQty, MaxQty, GroupId, Price FROM tbl_gf_product_bulk_group_prices WHERE GroupId = 4 AND ProductId = '$id' AND MaxQty < '$qty' ORDER BY MaxQty DESC");
					if(isset($rsGroup->Price)){
						$price = $rsGroup->Price;
					}
				}
			}
			
		}
		
		$totalOrdrPrice = $price * $qty;
		
		$html .= '<h2>Total: $'.$price*$qty.'</h2><p style="font-size: 20px; font-weight: 600;">Your price per Item is $'.$price.'</p>';
		
		$data['status'] = 1;
		$data['html'] = $html;
	}
	else{
		$data['status'] = 0;
		$data['html'] = $html;
	}
	
	echo json_encode($data);
	exit;	
}

?>