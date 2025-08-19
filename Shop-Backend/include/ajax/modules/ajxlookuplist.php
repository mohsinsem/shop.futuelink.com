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
	$txtBx = check_input($_REQUEST['txtVal'], $objDBCD14->dbh);
	$isNews = check_input($_REQUEST['isNews'], $objDBCD14->dbh);
	$idCol = check_input($_REQUEST['idField'], $objDBCD14->dbh);
	$textCol = check_input($_REQUEST['nameField'], $objDBCD14->dbh);
	$disableCol = check_input($_REQUEST['disableField'], $objDBCD14->dbh);
	$disableVal = check_input($_REQUEST['disableVal'], $objDBCD14->dbh);
	$tbl = check_input($_REQUEST['tblName'], $objDBCD14->dbh);
	$msg = '';
	$query = "SELECT $idCol FROM $tbl WHERE $textCol = '$txtBx' AND $disableCol = '$disableVal'";
	if($id > 0)
		$query .= " AND $idCol <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->$idCol) && $row->$idCol != '')
	{
		$msg = "'$txtBx' $BE_GNRL_10~0"; 
	}
	else
	{
		if($id == 0)
		{
			$query = "INSERT INTO $tbl ($textCol, $disableCol, IsNews) VALUES ('$txtBx', $disableVal, $isNews)";
			$msg =  "$BE_GNRL_11~1";
		}			
		else
		{
		
			$query = "UPDATE $tbl SET $textCol = '$txtBx', $disableCol = '$disableVal' WHERE $idCol = '$id'";
			$msg = "$BE_GNRL_11~0";
		}
		$objDBCD14->execute($query);
	}
	$objDBCD14->close();
	echo $msg;
}
?>