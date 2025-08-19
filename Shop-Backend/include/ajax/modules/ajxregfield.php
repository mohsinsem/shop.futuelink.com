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
	$mandatory = check_input($_POST['mandatory'], $objDBCD14->dbh);
	$id = check_input($_POST['id'], $objDBCD14->dbh);

	$msg = '';	
	$query = "SELECT Count(FieldId) AS TotalRecs FROM tbl_gf_registration_fields WHERE FieldLabel = '$fieldLbl'";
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
			$colName = '';
			for ($i = 0; $i < 9; $i++)
			{
				$colName .= chr(rand(65,90)).chr(rand(48,57));
			}
			
			$objDBCD14->execute("INSERT INTO tbl_gf_registration_fields (FieldLabel, FieldType, FieldColName, Mandatory, DisableField) 
			VALUES ('$fieldLbl', '$fieldType', '$colName', '$mandatory', '$disable')");
			if($fieldType == 'Text Box')
				$objDBCD14->execute("ALTER TABLE tbl_gf_users ADD $colName VARCHAR( 100 ) NULL");
			else if($fieldType == 'Text Area')
				$objDBCD14->execute("ALTER TABLE tbl_gf_users ADD $colName TEXT NULL");
			else if($fieldType == 'Drop Down' || $fieldType == 'Radio Button')
				$objDBCD14->execute("ALTER TABLE tbl_gf_users ADD $colName VARCHAR( 100 ) NULL");
			$msg =  "$BE_GNRL_11~1";
		}
		else
		{
			$objDBCD14->execute("UPDATE tbl_gf_registration_fields SET FieldLabel = '$fieldLbl', Mandatory = '$mandatory', DisableField = '$disable' WHERE FieldId = '$id'");
			$msg =  "$BE_GNRL_11~0";
		}
	}
}	
$objDBCD14->close();
echo $msg;
?>