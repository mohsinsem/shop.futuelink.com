<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if ($purpose == 'save')
{
	$id = check_input($_REQUEST['id'], $objDBCD14->dbh);
	$iFrm = isset($_REQUEST['iFrm']) ? $_REQUEST['iFrm'] : 0;
	$category = check_input($_REQUEST['category'], $objDBCD14->dbh);
	$catLcl = check_input($_REQUEST['catLcl'], $objDBCD14->dbh);
	$disableVal = check_input($_REQUEST['disableVal'], $objDBCD14->dbh);
	$orderBy = check_input($_REQUEST['orderBy'], $objDBCD14->dbh);
	$comments = check_input($_REQUEST['comments'], $objDBCD14->dbh);
	$msg = '';
	$tblName = 'tbl_gf_package_category';
	if($iFrm == '1')
		$tblName = 'tbl_gf_log_package_category';
	else if($iFrm == '2')
		$tblName = 'tbl_gf_category';

	$query = "SELECT CategoryId FROM $tblName WHERE Category = '$category' AND DisableCategory = $disableVal";
	if($id > 0)
		$query .= " AND CategoryId <> ".$id;
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->CategoryId) && $row->CategoryId != '')
		$msg = "'" .$category . "' $BE_GNRL_10~0"; 
	else
	{
		if($orderBy == '')
			$orderBy = 0;
		if($id == 0)
		{
			$query = "INSERT INTO $tblName (Category, OrderBy, Category_Local, DisableCategory) 
					VALUES ('$category', $orderBy, '$catLcl', $disableVal)";
			$msg =  $BE_GNRL_11."~1";
		}			
		else
		{
			$strLocal = '';
			if($_SESSION['LOCAL_LANGUAGE'] == '1')
				$strLocal = ", Category_Local = '$catLcl'";
			$query = "UPDATE $tblName SET Category = '$category', OrderBy = '$orderBy', DisableCategory = '$disableVal' $strLocal
						WHERE CategoryId = $id";	
			$msg = $BE_GNRL_11."~0";
		}
		$objDBCD14->execute($query);
	}
	$objDBCD14->close();
	echo $msg;
}
else if ($purpose == 'sort')
{
	foreach ($_GET['listItem'] as $position => $item) :
		$sql[] = "UPDATE `table` SET `position` = $position WHERE `id` = $item";
	endforeach;
	
	print_r ($sql);

}
?>