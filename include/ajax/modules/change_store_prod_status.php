<?

error_reporting(0);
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
	$id = isset($_POST['id']) ? $_POST['id'] : '';
	$rsRow = $objDBCD14->queryUniqueObject("SELECT ServiceTitle,Id,IsDisabled FROM tbl_gf_store_services WHERE Id = '$id' AND CustId = '$custId' ");
		
	if(isset($rsRow->Id)){
		// check if record exist
		$status = 1;
		$data['message'] = $rsRow->ServiceTitle . ' Disabled Successfully';
		if($rsRow->IsDisabled == 1){
			$status = 0;
			$data['message'] = $rsRow->ServiceTitle . ' Enabled Successfully';
		}
		
		$objDBCD14->execute("UPDATE tbl_gf_store_services SET IsDisabled = '".$status."' WHERE Id = '".$id."'");
		
		$data['status'] = $status;
		
	}
	else{
		$data['status'] = 2;
		$data['message'] = 'You dont have access to modify this.';
	}
	$data['id'] = $id;
	echo json_encode($data);
	exit;	
}

?>