<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];
if($purpose == 'snl')
{
	set_time_limit(0);
	$ltrId = check_input($_POST['ltrId'], $objDBCD14->dbh);
	$planId = check_input($_POST['planId'], $objDBCD14->dbh);
	$msg = '';	
	if($ltrId > 0)
	{
		$row = $objDBCD14->queryUniqueObject("SELECT NewsLtrTitle, NewsLtr FROM tbl_gf_news_letter WHERE NewsLtrId = '$ltrId'");
		if (isset($row->NewsLtrTitle) && $row->NewsLtrTitle != '')
		{
			$newsLtrTitle = stripslashes($row->NewsLtrTitle);
			$newsLtr = decodeHTML(stripslashes($row->NewsLtr));
		}
		$rwStngs = $objDBCD14->queryUniqueObject("SELECT SendNLViaCron FROM tbl_gf_email_settings WHERE Id = '1'");
		$nlViaCron = $rwStngs->SendNLViaCron;
		$strWhere = '';
		if($planId !='0')
			$strWhere = " AND PricePlanId = '$planId'";
		$arr = getEmailDetails($objDBCD14);
		$rsEmailIds = $objDBCD14->query("SELECT UserId, UserEmail FROM tbl_gf_users WHERE DisableUser = 0 AND UserArchived = 0 AND Subscribed = 1 $strWhere");
		$strQry = '';
		while($row = $objDBCD14->fetchNextObject($rsEmailIds))
		{
			if($nlViaCron == '1')
			{
				if($strQry != '')
					$strQry .= ',';
				$lnkToUnsub = "<p style='color:#999999; font-family:Arial; font-size:12px;'><br />If you don't want to receive these emails in the future, 
				please click <a target='_blank' href='http://".$arr[3]."/unsubscribe.php?v=".urlsafe_b64encode($row->UserId)."' 
				style='color:#000000; font-family:Arial; font-size:12px;'> here</a> to unsubscribe.</p>";				
				$strQry .= "('".check_input($newsLtrTitle, $objDBCD14->dbh)."',
				'".check_input($newsLtr, $objDBCD14->dbh).check_input($lnkToUnsub, $objDBCD14->dbh)."','".$row->UserEmail."')";
			}
			else
			{
				sendGeneralEmail($row->UserEmail, $arr[0], $arr[1], 'Customer', $newsLtrTitle, '', $newsLtr, $objDBCD14);
			}
		}

		$rsEmailIds = $objDBCD14->query("SELECT Id, Email FROM tbl_gf_subscriptions");
		$strQry1 = '';
		while($row = $objDBCD14->fetchNextObject($rsEmailIds))
		{
			if($strQry1 != '')
				$strQry1 .= ',';
			$lnkToUnsub = "<p style='color:#999999; font-family:Arial; font-size:12px;'><br />If you don't want to receive these emails in the future, 
			please click <a target='_blank' href='http://".$arr[3]."/unsubscribe_w.php?v=".urlsafe_b64encode($row->Id)."' 
			style='color:#000000; font-family:Arial; font-size:12px;'> here</a> to unsubscribe.</p>";				
			$strQry1 .= "('".check_input($newsLtrTitle, $objDBCD14->dbh)."',
			'".check_input($newsLtr, $objDBCD14->dbh).check_input($lnkToUnsub, $objDBCD14->dbh)."','".$row->Email."')";
		}
		if($strQry1 != '')
			$strQry = $strQry.', '.$strQry1;
		if($strQry != '' && $nlViaCron == '1')
		{
			$objDBCD14->execute("INSERT INTO tbl_gf_newsletter_to_send (Title, Newsletter, Email) VALUES $strQry");
		}
		$msg =  "$BE_GNRL_11~1";
	}
	else
		$msg =  "$BE_LBL_523~0";
}	
$objDBCD14->close();
echo $msg;
?>