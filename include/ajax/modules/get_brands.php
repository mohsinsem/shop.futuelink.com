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
	
	$catId = isset($_POST['catId']) ? $_POST['catId'] : '';
	$brandId = isset($_POST['brandId']) ? $_POST['brandId'] : '';
	$rsCats = $objDBCD14->query("SELECT * FROM tbl_gf_category_brands WHERE CatId = '$catId' $strWhere ORDER BY BrandId");
	$count = $objDBCD14->numRows($rsCats);
	
	$html = '<option value="">Select Brand</option>';	
	$i = 0;
	if($count > 0){
		while($row = $objDBCD14->fetchNextObject($rsCats))
		{
			$selected = '';
			if($brandId == $row->BrandId){
				$selected = 'selected';
			}
			$html.='<option value="'.$row->BrandId.'" '.$selected.'>'.$row->BrandName.'</option>';
		}
	}
	$data['status'] = 1;
	$data['html'] = $html;
	
	echo json_encode($data);
	exit;	

?>