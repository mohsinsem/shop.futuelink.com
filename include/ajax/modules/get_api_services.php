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
	
	$apiId = isset($_POST['apiId']) ? $_POST['apiId'] : '0';
	$serviceId = 0;
	$rs = $objDBCD14->query("SELECT * FROM tbl_gf_supplier_services WHERE APIId = '$apiId' AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND ServiceType = '1' ORDER BY ServiceName");
	$count = $objDBCD14->numRows($rs);
	
	$html = '<option value="">Select a Service</option>';	
	$i = 0;
	if($count > 0){
		while($row = $objDBCD14->fetchNextObject($rs))
		{
			$selected = '';
			if($serviceId == $row->ServiceId){
				$selected = 'selected';
			}
			$html.='<option value="'.$row->ServiceId.'" '.$selected.'>'.$row->ServiceName  . ' ('.$row->ServiceTime . ' - '. $row->ServicePrice.'$)' .'</option>';
		}
	}
	$data['status'] = 1;
	$data['html'] = $html;
	
	echo json_encode($data);
	exit;	

?>