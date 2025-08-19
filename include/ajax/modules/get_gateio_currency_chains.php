<?
//error_reporting(0);

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require('../../php/startsession.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
	
	$currency = isset($_POST['currency']) ? $_POST['currency'] : '';
	$html = '';
	if($currency){
		
		$currenciesResponse = getCoinIoCurrencyChains($currency,$objDBCD14);
		$currencies = array();
		if($currenciesResponse['status'] == 'SUCCESS'){
			$currencies = $currenciesResponse['data']['chains'];
		}

		foreach($currencies as $key=>$single){
			$checked = '';
			$needle = '_TRX';
			
			if (strpos($single['full_curr_type'], $needle) !== false) {
				$checked = 'checked="checked"';
			}
			elseif($key == 0){
				$checked = 'checked="checked"';
			}

			$html .='<div class="radio-item radio-chains">
					<input name="txtChain" '.$checked.' class="txtChain" id="radioChain'.$key.'" type="radio"  value="'.$single['chain'].'||'.$single['full_curr_type'].'">
					<label for="radioChain'.$key.'">'.$single['full_curr_type'].'</label></div>';
			
			
			//$html .='<option value="'.$single['chain'].'||'.$single['full_curr_type'].'">'.$single['full_curr_type'].'</option>';
		}

		$html 			= $html;
		$data['status'] = 1;
		$data['html'] = $html;
	}
	else{
		$data['status'] = 0;
		$data['html'] = '';
	}
	
	echo json_encode($data);
	exit;	

?>