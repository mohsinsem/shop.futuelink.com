<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];

if($purpose == 'save')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	if($id > 0)
	{
		$apiName = check_input($_POST['apiName'], $objDBCD14->dbh);
		$apiKey = check_input($_POST['apiKey'], $objDBCD14->dbh);
		$group = check_input($_POST['group'], $objDBCD14->dbh);
		$row = $objDBCD14->queryUniqueObject("SELECT Id FROM tbl_gf_email_integrations WHERE APIName = '$apiName' AND Id <> '$id'");
		if (isset($row->Id) && $row->Id != '')
			$msg = "'$apiName' $BE_GNRL_10~1"; 
		else
		{
			$objDBCD14->execute("UPDATE tbl_gf_email_integrations SET APIkey = '$apiKey', APIName = '$apiName', GroupId = '$group' WHERE Id = '$id'");
			$msg =  "$BE_GNRL_11!~0";
		}
	}
	else
		$msg =  "Invalid request!~1";
}
else if($purpose == 'sync')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$planId = check_input($_POST['planId'], $objDBCD14->dbh);
	if($id > 0)
	{
		$row = $objDBCD14->queryUniqueObject("SELECT APIKey, GroupId FROM tbl_gf_email_integrations WHERE Id = '$id'");
		if (isset($row->APIKey) && $row->APIKey != '')
		{
			$apiKey = $row->APIKey;
			$groupId = $row->GroupId;
			$strWhere = '';
			if($planId != '0')
				$strWhere = " AND PricePlanId = '$planId'";
			$arr = getEmailDetails($objDBCD14);
			$rsEmailIds = $objDBCD14->query("SELECT UserId, UserEmail , FirstName, LastName FROM tbl_gf_users WHERE DisableUser = 0 AND UserArchived = 0 $strWhere");
			$strXML = '';

			if($id == '1')
			{
				// SEMS BLAST
				while($row = $objDBCD14->fetchNextObject($rsEmailIds))
				{
					$strXML .= "
						<subscriber>
							<email>".$row->UserEmail."</email>
							<firstName>".$row->FirstName."</firstName>
							<lastName>".$row->LastName."</lastName>
						</subscriber>";
				}
				if($strXML != '')
				{
					$strXML = '
					<xml>
				      <apiKey>'.$apiKey.'</apiKey>
				      <groupID>'.$groupId.'</groupID>
					  <subscribers>'.$strXML.'</subscribers></xml>';
					$objCurl = curl_init();
					curl_setopt( $objCurl, CURLOPT_HEADER, false );
					curl_setopt( $objCurl, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
					@curl_setopt( $objCurl, CURLOPT_FOLLOWLOCATION, true );
					curl_setopt( $objCurl, CURLOPT_RETURNTRANSFER, true );
					curl_setopt( $objCurl, CURLOPT_URL, 'http://cp.semsblast.com/api/v3.0/subscribers/addSubscribers/');
					curl_setopt( $objCurl, CURLOPT_POST, true );
					curl_setopt( $objCurl, CURLOPT_POSTFIELDS, $strXML);
					$result = curl_exec( $objCurl );
					curl_close($objCurl);
					$arrayData = createArrayFromXML($result);
				}
			}
			$msg =  "$BE_GNRL_11!~0";
		}
	}
	else
		$msg =  "Invalid request!~1";
}
$objDBCD14->close();
echo $msg;
?>