<?php
require('../../php/startsession.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
$purifier = new	HTMLPurifier(); 
$purpose = $_REQUEST['purpose'];

if($purpose == 'shipping')
{
	$countryId = isset($_POST['countryId']) ? $purifier->purify(check_input($_POST['countryId'], $objDBCD14->dbh)) : '0';
	$sMId = isset($_POST['sMId']) ? $purifier->purify(check_input($_POST['sMId'], $objDBCD14->dbh)) : '0';
	$pMId = isset($_POST['pMId']) ? $purifier->purify(check_input($_POST['pMId'], $objDBCD14->dbh)) : '0';
	$amount = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '0';
	$SHIPPING = '0.00';
	$FEE = '0.00';
	$FLAT = '0.00';
	$RadarFee = '0.00';
	$Vat = '0.00';
	if($sMId > 0)
		$SHIPPING = calculateShipping($sMId, $countryId, $_SESSION['CurrencyID'], $amount, $objDBCD14);

	if($pMId > 0)
	{
		$rw = $objDBCD14->queryUniqueObject("SELECT PaymentMethodId, OwnerFeeComm, ShopFee AS Fee, Flat,RadarFee, MinCredits, MaxCredits,FeeReal,FlatReal,FeeTax FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 AND PaymentMethodId = '$pMId'");
		if(isset($rw->Fee) && is_numeric($rw->Fee) && $rw->Fee > 0)
		{
			$FEE = $rw->Fee;
		}
		if(isset($rw->Flat) && is_numeric($rw->Flat) && $rw->Flat > 0)
		{
			$FLAT = $rw->Flat;
		}
		if(isset($rw->RadarFee) && is_numeric($rw->RadarFee) && $rw->RadarFee > 0)
		{
			$RadarFee = $rw->RadarFee;
		}

		$FLAT = $FLAT + $RadarFee;
		$MINCREDITS = $rw->MinCredits;
		$MAXCREDITS = $rw->MaxCredits;
		
		$feeActual = $amount * ($rw->FeeReal/100);
	    $feeActual = $feeActual + $rw->FlatReal;
	    $flatPercent = $rw->FeeTax;
	    $VAT = $feeActual * ($rw->FeeTax/100);
				
		
		$commFee = 0;
		if(isset($rw->PaymentMethodId)){
			$commFee = calculateAdminCommFee($rw->PaymentMethodId, $amount, $objDBCD14);
		}
		

		// check amount min and max credits
		$message = '';
		if(($amount < $MINCREDITS) && $MINCREDITS > 0){
			$message = 'Minimum credits to checkout is ' . $MINCREDITS;	
		}
		if(($amount > $MAXCREDITS) && $MAXCREDITS > 0){
			$message = 'Maximum credits to checkout is ' . $MAXCREDITS;	
		}
	}
	$msg = $SHIPPING.'|'.$FEE.'|'.$FLAT.'|'.$MINCREDITS.'|'.$MAXCREDITS.'|'.$message.'|'.$VAT.'|'.$commFee;
/*
	if($pMId > 0)
	{
		$FEE = 0;
		$rw = $objDBCD14->queryUniqueObject("SELECT RetailFee AS Fee FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 AND PaymentMethodId = '$pMId'");
		if(isset($rw->Fee) && is_numeric($rw->Fee) && $rw->Fee > 0)
		{
			$FEE = $rw->Fee;
		}
		$percentAmnt = 0;
		if($FEE > 0)
			$percentAmnt = $amount * ($FEE/100);
	
		$orderAmount = $amount + $percentAmnt;
		$msg =  roundMe($orderAmount).'|'.roundMe($percentAmnt);
	}*/
}	
$objDBCD14->close();
echo $msg;
?>