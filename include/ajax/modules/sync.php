<?php
require('../../php/startsession.php');
include("../../php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once '../../php/htmlpurifier/library/HTMLPurifier.auto.php';
$purifier = new	HTMLPurifier(); 

$purpose = $_REQUEST['purpose'];
@set_time_limit(0);

$rsStngs = $objDBCD14->queryUniqueObject('SELECT EncKeyPwd, EncKeyLen FROM tbl_gf_email_settings WHERE Id = 1');
$API_KEY_ENCRYPT_PWD = $rsStngs->EncKeyPwd;
$API_KEY_ENCRYPT_LEN = $rsStngs->EncKeyLen;
$msg = '';

$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_api WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND Active = '1'");
if (isset($row->APIId) && $row->APIId != '')
{
	$apiKey = decryptAPIKey($row->APIKey, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN);
	$url = $row->APIURL;
	$apiType = $row->APIType;
	$username = $row->APIUsername;
	$id = $row->APIId;
}
require('../../../apis/dhru/dhrufusionapi.class.php');
$api = new DhruFusion();

$arrResponse = $api->action('imeiservicelist', $apiKey, $username, $url);
if (is_array($arrResponse))
{
	if (isset($arrResponse['SUCCESS'][0]))
	{
		$RESPONSE_ARR = array();
		if(isset($arrResponse['SUCCESS'][0]['LIST']) && is_array($arrResponse['SUCCESS'][0]['LIST']))
			$RESPONSE_ARR = $arrResponse['SUCCESS'][0]['LIST'];
		$str = $strFields = '';

		echo '<pre>';
		print_r($RESPONSE_ARR);
		echo '</pre>';
		foreach( $RESPONSE_ARR as $key => $value)
		{
			if(is_array($value['SERVICES']))
			{
				foreach($value['SERVICES'] as $k => $v)
				{
					if($apiType == '1')
					{
						if($v['SERVICETYPE'] == 'SERVER')
						{
							if($str != '')
								$str .= ',';
							$str .= "('".$_SESSION['GSM_FUS_ECustomerId']."', '$id', '".addslashes($v['SERVICEID'])."', '".addslashes($v['SERVICENAME'])."', '".addslashes($v['CREDIT'])."', '".addslashes($v['TIME'])."', 1)";							
						}

					}
					echo '<pre>';
					print_r($v['Requires.Custom']);
					echo '</pre>';
					//SERVICE CUSTOM FIELDS
					foreach($v['Requires.Custom'] AS $FIELD)
					{
						if($strFields != '')
							$strFields .= ',';
						$strFields .= "('".$_SESSION['GSM_FUS_ECustomerId']."', 
						'".addslashes($v['SERVICEID'])."', '$id', 
						'".addslashes($FIELD['fieldname'])."', '".addslashes($FIELD['fieldtype'])."', 
						'".addslashes($FIELD['required'])."')";
					}

				}


			}
		}
		if($str != '')
		{
			$objDBCD14->execute("DELETE FROM tbl_gf_supplier_services WHERE APIId = '$id' AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND ServiceType = '1'");
			$objDBCD14->execute("INSERT INTO tbl_gf_supplier_services (CustomerId, APIId, ServiceId, ServiceName, ServicePrice, ServiceTime, ServiceType) VALUES $str");

			if($strFields != '')
			{
				$objDBCD14->execute("DELETE FROM tbl_gf_supplier_services_fields WHERE 
					CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND APIId = '$id'");

				$objDBCD14->execute("INSERT INTO tbl_gf_supplier_services_fields (CustomerId, APIId, ServiceId, FieldName, FieldType, FieldRequired) VALUES $strFields");
			}

			$msg = 'Server services have been synchronized successfully!';
		}
	}
	else if (isset($arrResponse['ERROR'][0]))
		$msg = 'Connection Error: ' . htmlspecialchars($arrResponse['ERROR'][0]['MESSAGE']);
}
else
{
	$msg = 'Connection Error: Unknown error!';
}

$objDBCD14->close();
echo $msg;
?>