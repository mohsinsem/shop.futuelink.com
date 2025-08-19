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

	$offerFor = check_input($_REQUEST['offerFor'], $objDBCD14->dbh);
	$disableVal = check_input($_REQUEST['disableVal'], $objDBCD14->dbh);
	$credits = check_input($_REQUEST['credits'], $objDBCD14->dbh);
	$amount = check_input($_REQUEST['amount'], $objDBCD14->dbh);
	$offerDesc = check_input($_REQUEST['offerDesc'], $objDBCD14->dbh);
	$comments = check_input($_REQUEST['comments'], $objDBCD14->dbh);
	$msg = '';
	$dtTm = setDtTmWRTYourCountry($objDBCD14);
	if($id == 0)
	{
		$query = "INSERT INTO tbl_gf_credits_offers (OfferDesc, Credits, OfferFor, Amount, Comments, AddedAt, UpdatedAt, DisableOffer) 
				VALUES ('$offerDesc', $credits, $offerFor, $amount, '$comments', '$dtTm', '$dtTm', $disableVal)";
		$msg =  "$BE_GNRL_11~1";
	}			
	else
	{
		$query = "UPDATE tbl_gf_credits_offers SET OfferDesc = '$offerDesc', Credits = '$credits', Amount = '$amount', OfferFor = $offerFor, DisableOffer = '$disableVal', UpdatedAt = '$dtTm', 
					Comments = '$comments' WHERE OfferId = " . $id;		
		$msg = "$BE_GNRL_11~0";
	}
	$objDBCD14->execute($query);
	$objDBCD14->close();
	echo $msg;
}
?>