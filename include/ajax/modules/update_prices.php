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
$arr = getEmailDetails($objDBCD14);	
	
if(isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '') {
	
	$custId = $_SESSION['GSM_FUS_ECustomerId'];
	
	$type 	= $_POST['type'];
	$price 	= $_POST['price'];
	
	$ids = isset($_REQUEST['id']) ? $_REQUEST['id'] : '';
	$idsExplode = explode(',',$ids);
	
	
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	$rwCurrPk = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'PKR'");
												
	$rsDataStoreServices = $objDBCD14->query("SELECT (SELECT count(*) FROM `tbl_gf_custom_store_fields` as PF WHERE `PF`.`StoreServiceId` = A.Id) AS `FieldsCount`,S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '2501' AND IsDisabled = 0 AND Status = 2 AND A.Id IN ($ids) GROUP BY  A.Id ORDER BY A.SortOrder ASC");
			
	$countStoreTotalServices = $objDBCD14->numRows($rsDataStoreServices);
	
	$data = array();
	
	if($countStoreTotalServices > 0){
		$i = 0;
		while($row = $objDBCD14->fetchNextObject($rsDataStoreServices)){ 
			
			$costPrice = isset($_REQUEST['cost_service_id_'.$row->Id]) ? $_REQUEST['cost_service_id_'.$row->Id] : $row->CostPrice;
			
			// Fixed
			if($type == 1){
				$priceCost = $costPrice + $price;
			}
			else if($type == 2){
				$priceCost = $costPrice + ($costPrice * ($price/100));
			}
			
			$amountCnvtAED = roundMe_2Digits($priceCost * $rwCurr->ConversionRate);
			$amountCnvtPk = roundMe_2Digits($priceCost * $rwCurrPk->ConversionRate);
			
			$data[$row->Id]['SalePrice'] 	= number_format($priceCost,2);
			$data[$row->Id]['UaePrice'] 	= number_format($amountCnvtAED,2) .' AED';
			$data[$row->Id]['PkPrice'] 		= number_format($amountCnvtPk,2) .' Rs';
		}
	}
	
	echo json_encode($data);
	exit;	
}

?>