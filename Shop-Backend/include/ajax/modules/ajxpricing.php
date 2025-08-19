<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if ($purpose == 'update')
{
	$price = isset($_POST['price']) ? check_input($_POST['price'], $objDBCD14->dbh) : 0;
	$type = isset($_POST['type']) ? check_input($_POST['type'], $objDBCD14->dbh) : 0;
	$pricing = isset($_POST['pricing']) ? check_input($_POST['pricing'], $objDBCD14->dbh) : 0;
	$otherCurr = isset($_POST['otherCurr']) ? check_input($_POST['otherCurr'], $objDBCD14->dbh) : 0;
	$srvc = isset($_POST['srvc']) ? check_input($_POST['srvc'], $objDBCD14->dbh) : 0;
	$categoryId = isset($_POST['categoryId']) ? check_input($_POST['categoryId'], $objDBCD14->dbh) : 0;
	switch($srvc)
	{
		case '0';
			$tbl = 'tbl_gf_packages';
			$col = 'PackagePrice';
			$colId = 'PackageId';
			$where = ' WHERE sl3lbf = 0';
			break;
		case '1';
			$tbl = 'tbl_gf_packages';
			$col = 'PackagePrice';
			$colId = 'PackageId';
			$where = ' WHERE sl3lbf = 1';
			break;
		case '2';
			$tbl = 'tbl_gf_log_packages';
			$col = 'LogPackagePrice';
			$colId = 'LogPackageId';
			$where = ' WHERE (1) ';
			break;
	}
	$strCategory = '';
	if($categoryId > 0)
		$strCategory = " AND CategoryId = '$categoryId'";
	if(is_numeric($price) && $price > 0)
	{
		$operator = $type == 0 ? '+' : '-';
		$setClause = '';
		if($pricing == '0')
		{
			$setClause = " $col $operator $price ";
		}
		else if($pricing == '1')
		{
			$setClause = " $col $operator ($col * $price/100) ";
		}
		$objDBCD14->execute("UPDATE $tbl SET $col = $setClause $where $strCategory");
	}
	if($otherCurr == '1')
	{
		$rsCurrencies = $objDBCD14->query("SELECT CurrencyId FROM tbl_gf_currency WHERE DisableCurrency = 0 AND DefaultCurrency = 0");
		$strCurrencies = '0';
		while($row = $objDBCD14->fetchNextObject($rsCurrencies))
		{
			$strCurrencies .= ', '.$row->CurrencyId;
		}
		if($strCurrencies != '0')
		{
			if($srvc =='0' || $srvc == '1')
				$objDBCD14->execute("DELETE FROM tbl_gf_packages_currencies WHERE CurrencyId IN ($strCurrencies) AND PackageId IN (SELECT PackageId FROM tbl_gf_packages 
					WHERE sl3lbf = '$srvc' $strCategory)");
			else
			{
				$strLogCategory = '';
				if($categoryId > 0)
					$strLogCategory = " AND PackageId IN (SELECT LogPackageId FROM tbl_gf_log_packages WHERE CategoryId = '$categoryId')";
				$objDBCD14->execute("DELETE FROM tbl_gf_log_packages_currencies WHERE CurrencyId IN ($strCurrencies) $strLogCategory");
			}
			
			//========================================== FOR PACKS PRICES =================================================//
			$strPlanCategory = '';
			if($categoryId > 0)
				$strPlanCategory = " AND PackageId IN (SELECT $colId FROM $tbl WHERE CategoryId = '$categoryId')";
			$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE CurrencyId IN ($strCurrencies) AND ServiceType = '$srvc' $strPlanCategory");
			//========================================== CONVERT PACKS PRICES =================================================//
		
			//========================================== FOR USERS PRICES =================================================//
			$strUserCategory = '';
			if($categoryId > 0)
				$strUserCategory = " AND $colId IN (SELECT $colId FROM $tbl WHERE CategoryId = '$categoryId')";

			$strUserIds = '0';
			$rsUsers = $objDBCD14->query("SELECT UserId FROM tbl_gf_users WHERE CurrencyId IN ($strCurrencies)");
			while($row = $objDBCD14->fetchNextObject($rsUsers))
			{
				$strUserIds .= ", ".$row->UserId;
			}
			if($strUserIds != '0')
			{
				if($srvc =='0' || $srvc == '1')
					$objDBCD14->execute("DELETE FROM tbl_gf_users_packages_prices WHERE UserId IN ($strUserIds) $strUserCategory");
				else
					$objDBCD14->execute("DELETE FROM tbl_gf_users_log_packages_prices WHERE UserId IN ($strUserIds) $strUserCategory");
			}
			//========================================== CONVERT USERS PRICES =================================================//
		}
	}
	$msg = $BE_GNRL_11;
}
if ($purpose == 'update_g')
{
	$price = isset($_POST['price']) ? check_input($_POST['price'], $objDBCD14->dbh) : 0;
	$type = isset($_POST['type']) ? check_input($_POST['type'], $objDBCD14->dbh) : 0;
	$pricing = isset($_POST['pricing']) ? check_input($_POST['pricing'], $objDBCD14->dbh) : 0;
	$srvc = isset($_POST['srvc']) ? check_input($_POST['srvc'], $objDBCD14->dbh) : 0;
	$groupId = isset($_POST['groupId']) ? check_input($_POST['groupId'], $objDBCD14->dbh) : 0;
	if(is_numeric($price) && $price > 0)
	{
		$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyId FROM tbl_gf_currency WHERE DisableCurrency = '0' AND DefaultCurrency = '1'");
        if(isset($rwCurr->CurrencyId) && $rwCurr->CurrencyId > 0)
        {
            switch($srvc)
            {
                case '0';
                    $tbl = 'tbl_gf_packages';
                    $col = 'PackagePrice';
                    $colId = 'PackageId';
                    $colD = 'DisablePackage';
                    $where = ' WHERE sl3lbf = 0';
                    break;
                case '1';
                    $tbl = 'tbl_gf_packages';
                    $col = 'PackagePrice';
                    $colId = 'PackageId';
                    $colD = 'DisablePackage';
                    $where = ' WHERE sl3lbf = 1';
                    break;
                case '2';
                    $tbl = 'tbl_gf_log_packages';
                    $col = 'LogPackagePrice';
                    $colId = 'LogPackageId';
                    $colD = 'DisableLogPackage';
                    $where = ' WHERE (1) ';
                    break;
            }

            $rsPrices = $objDBCD14->query("SELECT $colId AS PackId, $col AS PackPrice FROM $tbl $where AND $colD = '0' AND ArchivedPack = '0'");
            $str = '';
			echo $pricing.'===='.$type;
            while($row = $objDBCD14->fetchNextObject($rsPrices))
            {
				$newPrice = 0;
                if($pricing == '0')
                {
	                if($type == '0')
	                    $newPrice = $row->PackPrice + $price;
	                else if($type == '1')
	                    $newPrice = $row->PackPrice - $price;
					echo $newPrice.'&'.$row->PackPrice.'<br>';
                }
                else if($pricing == '1')
                {
	                if($type == '0')
	                    $newPrice = $row->PackPrice + ($row->PackPrice * $price/100);
	                else if($type == '1')
	                    $newPrice = $row->PackPrice - ($row->PackPrice * $price/100);
                }
                if(is_numeric($newPrice) && $newPrice > 0)
                {
					if($str != '')
						$str .= ',';
                    $str .= "('$groupId', '".check_input($rwCurr->CurrencyId, $objDBCD14->dbh)."', '".check_input($row->PackId, $objDBCD14->dbh)."', '$newPrice', '$srvc')";
				}
            }
            if($str != '')
            {
                $objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE PlanId = '$groupId' AND ServiceType = '$srvc'");
                $objDBCD14->execute("INSERT INTO tbl_gf_plans_packages_prices (PlanId, CurrencyId, PackageId, Price, ServiceType) VALUES $str");
				echo "INSERT INTO tbl_gf_plans_packages_prices (PlanId, CurrencyId, PackageId, Price, ServiceType) VALUES $str";
            }
		}
	}
	$msg = $BE_GNRL_11;
}
$objDBCD14->close();
echo $msg;
?>