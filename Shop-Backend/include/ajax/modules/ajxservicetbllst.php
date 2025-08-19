<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if ($purpose == 'add')
{
	$id = check_input($_REQUEST['id'], $objDBCD14->dbh);
	$valueToSend = check_input($_REQUEST['valueToSend'], $objDBCD14->dbh);
	$valueToShow = check_input($_REQUEST['valueToShow'], $objDBCD14->dbh);
	$disableVal = check_input($_REQUEST['disableVal'], $objDBCD14->dbh);
	$tbl = check_input($_REQUEST['tblName'], $objDBCD14->dbh);
	$comments = check_input($_REQUEST['comments'], $objDBCD14->dbh);
	$msg = '';
	$query = "SELECT Id FROM ".$tbl." WHERE ValueToSend = '".$valueToSend."' AND DisableValue = ".$disableVal;
	if($id > 0)
		$query .= " AND Id <> ".$id;
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->Id) && $row->Id != '')
	{
		$msg = "'" .$valueToSend . "' $BE_GNRL_10~0"; 
	}
	else
	{
		$dtTm = setDtTmWRTYourCountry($objDBCD14);
		if($id == 0)
		{
			$query = "INSERT INTO ".$tbl." (ValueToSend, ValueToShow, Comments, DisableValue) 
					VALUES ('$valueToSend', '$valueToShow', '$comments', $disableVal)";
			$msg =  "$BE_GNRL_11~1";
		}			
		else
		{
			$query = "UPDATE ".$tbl." SET ValueToSend = '" . $valueToSend . "', DisableValue = '" . $disableVal . "', ValueToShow = '" . $valueToShow. "', 
						Comments = '".$comments."' WHERE Id = " . $id;
			$msg = "$BE_GNRL_11~0";
		}
		$objDBCD14->execute($query);
	}
	$objDBCD14->close();
	echo $msg;
}
?>