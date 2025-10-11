<?
$arrResponse = $api->action('imeiservicelist', $apiKey, $username, $url);
if (is_array($arrResponse))
{
	if (isset($arrResponse['SUCCESS'][0]))
	{
		$RESPONSE_ARR = array();
		if(isset($arrResponse['SUCCESS'][0]['LIST']) && is_array($arrResponse['SUCCESS'][0]['LIST']))
			$RESPONSE_ARR = $arrResponse['SUCCESS'][0]['LIST'];
		$str = $strFields = '';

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

						//SERVICE CUSTOM FIELDS
						foreach($v['Requires.Custom'] AS $FIELD)
						{
							if($strFields != '')
								$strFields .= ',';
							$strFields .= "('".$_SESSION['GSM_FUS_ECustomerId']."', 
							'".addslashes($v['SERVICEID'])."', '$id', 
							'".addslashes($FIELD['fieldname'])."', '".addslashes($FIELD['fieldtype'])."', 
							'".addslashes($FIELD['required'])."', '1')";
						}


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
					CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND APIId = '$id' AND ServiceType = '1'");

				$objDBCD14->execute("INSERT INTO tbl_gf_supplier_services_fields (CustomerId, ServiceId, APIId, FieldName, FieldType, FieldRequired, ServiceType) VALUES $strFields");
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
?>