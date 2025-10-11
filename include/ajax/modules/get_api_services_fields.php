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
	
	$apiServiceId 	= isset($_POST['apiServiceId']) ? $_POST['apiServiceId'] : '0';
	$id 			= isset($_POST['id']) ? $_POST['id'] : '0';
	$apiId 			= isset($_POST['apiId']) ? $_POST['apiId'] : '0';

	$serviceId = 0;
	$rs = $objDBCD14->query("SELECT * FROM tbl_gf_supplier_services_fields WHERE APIId = '$apiId' AND ServiceId = '$apiServiceId' AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND ServiceType = '1' ORDER BY Id");
	$count = $objDBCD14->numRows($rs);
	
	$html = '';	
	$i = 0;
	if($count > 0){
		while($row = $objDBCD14->fetchNextObject($rs))
		{
			$class 		= 'missing';
			$classIcon  = 'clock';
			$fieldName  = $row->FieldName;

			// check if added already.
			if($id > 0){
				$rsCheckFieldDetails = $objDBCD14->queryUniqueObject("SELECT Id FROM tbl_gf_custom_store_fields WHERE StoreServiceId = '$id' AND APIField = '$fieldName'");
				
				if(isset($rsCheckFieldDetails->Id)){
					$class 		= 'present';
					$classIcon  = 'check';
				}
			}
			

			$html.='<li class="'.$class.'">
				<i class="fa fa-'.$classIcon.' status"></i>
				<span class="text">'.$fieldName.'</span>
				<button class="copy-btn" title="Copy field" data-copy="'.$fieldName.'"><i class="fa fa-copy"></i></button>
			</li>';
		}
	}
	$data['status'] = 1;
	$data['html'] = $html;
	
	echo json_encode($data);
	exit;	

?>