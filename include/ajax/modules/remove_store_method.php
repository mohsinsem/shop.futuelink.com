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
	
	$custId = $_SESSION['GSM_FUS_ECustomerId'];
	if(isset($_POST['id'])){
		$id = isset($_POST['id']) ? $_POST['id'] : '';
		$rsRow = $objDBCD14->queryUniqueObject("SELECT MethodId FROM tbl_gf_shipping_method WHERE MethodId = '$id' AND CustomerId = '$custId' ");
		
		if(isset($rsRow->MethodId)){
			// check if record exist
			$objDBCD14->query("DELETE FROM tbl_gf_shipping_method WHERE MethodId = '$id' AND CustomerId = '$custId' ");
			$data['status'] = 1;
			$data['message'] = 'Deleted Successfully';
			
			$data['id'] = $id;
		}
		else{
			$data['status'] = 0;
			$data['message'] = 'You dont have access to delete this.';
		}
		
	}
	else{
		$data['status'] = 0;
		$data['message'] = 'You dont have access to delete this.';
	}

	echo json_encode($data);
	exit;	
}

?>