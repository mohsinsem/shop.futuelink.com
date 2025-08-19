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
	$fieldLbl = check_input($_POST['fieldLbl'], $objDBCD14->dbh);
	$disable = check_input($_POST['disable'], $objDBCD14->dbh);
	$fieldType = check_input($_POST['fieldType'], $objDBCD14->dbh);
	$srvType = check_input($_POST['srvType'], $objDBCD14->dbh);
	$mandatory = check_input($_POST['mandatory'], $objDBCD14->dbh);
	$minLen = check_input($_POST['minLen'], $objDBCD14->dbh);
	$maxLen = check_input($_POST['maxLen'], $objDBCD14->dbh);
	$inst = check_input($_POST['inst'], $objDBCD14->dbh);
	$useAsQty = check_input($_POST['useAsQty'], $objDBCD14->dbh);
	$restriction = check_input($_POST['restriction'], $objDBCD14->dbh);
	if(trim($minLen) == '')
		$minLen = 0;
	if(trim($maxLen) == '')
		$maxLen = 0;
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	switch($srvType)
	{
		case '0':
			$tbl = 'tbl_gf_codes';
			break;
		case '1':
			$tbl = 'tbl_gf_codes_slbf';
			break;
		case '2':
			$tbl = 'tbl_gf_log_requests';
			break;
	}

	$msg = '';	
	$query = "SELECT Count(FieldId) AS TotalRecs FROM tbl_gf_custom_fields WHERE FieldLabel = '$fieldLbl' AND ServiceType = '$srvType'";
	if($id > 0)
		$query .= " AND FieldId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if ($row->TotalRecs > 0)
	{
		$msg = "Field Label '<b>".$fieldLbl."</b>' $BE_GNRL_10~0"; 
	}
	else
	{
		if($id == 0)
		{
			$colName = strtoupper(str_replace(' ', '_', $fieldLbl));

			/*
			for ($i = 0; $i < 9; $i++)
			{
				$colName .= chr(rand(65,90)).chr(rand(48,57));
			}*/
			$objDBCD14->execute("INSERT INTO tbl_gf_custom_fields (FieldLabel, FieldType, FieldColName, Mandatory, DisableField, ServiceType, MinLength, MaxLength, 
			FInstructions, Restriction) VALUES ('$fieldLbl', '$fieldType', '$colName', '$mandatory', '$disable', '$srvType', '$minLen', '$maxLen', '$inst', '$restriction')");
			if($fieldType == 'Text Box')
			{
				$objDBCD14->execute("ALTER TABLE $tbl ADD $colName VARCHAR( 255 ) NULL");
				if($srvType == '0' || $srvType == '2')
					$objDBCD14->execute("ALTER TABLE tbl_gf_retail_orders ADD $colName VARCHAR( 255 ) NULL");
			}
			else if($fieldType == 'Text Area')
			{
				$objDBCD14->execute("ALTER TABLE $tbl ADD $colName TEXT NULL");
				if($srvType == '0' || $srvType == '2')
					$objDBCD14->execute("ALTER TABLE tbl_gf_retail_orders ADD $colName TEXT NULL");
			}
			else if($fieldType == 'Drop Down' || $fieldType == 'Radio Button')
			{
				$objDBCD14->execute("ALTER TABLE $tbl ADD $colName VARCHAR( 255 ) NULL");
				if($srvType == '0' || $srvType == '2')
					$objDBCD14->execute("ALTER TABLE tbl_gf_retail_orders ADD $colName VARCHAR( 255 ) NULL");
			}
			$msg =  "$BE_GNRL_11~1";
		}
		else
		{
			$objDBCD14->execute("UPDATE tbl_gf_custom_fields SET FieldLabel = '$fieldLbl', Mandatory = '$mandatory', DisableField = '$disable', ServiceType = '$srvType', 
				MaxLength = '$maxLen', MinLength = '$minLen', FInstructions = '$inst', UseAsQuantity = '$useAsQty', Restriction = '$restriction' WHERE FieldId = '$id'");
			$msg =  "$BE_GNRL_11~0";
		}
	}
}	
$objDBCD14->close();
echo $msg;
?>