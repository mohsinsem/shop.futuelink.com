<?
include 'header.php';
$txtlqry = $name = $email = $uName = $strWhere = $strWhere1 = $message = '';

$strWhere .=' AND A.IsWithDraw = 0 ';
$page_name = $_SERVER['PHP_SELF'];

if(!isset($start))
	$start = 0;

if(isset($_REQUEST["start"]))
	$start = $_REQUEST["start"];

$eu = ($start - 0);
$limit = isset($_POST['records']) ? check_input($_POST['records'], $objDBCD14->dbh) : 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;
$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
$cldFrm = isset($_REQUEST['cldFrm']) ? check_input($_REQUEST['cldFrm'], $objDBCD14->dbh) : 0;
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$pStatusId = isset($_REQUEST['pStatusId']) ? check_input($_REQUEST['pStatusId'], $objDBCD14->dbh) : 0;
$byAdmin = isset($_REQUEST['byAdmin']) ? check_input($_REQUEST['byAdmin'], $objDBCD14->dbh) : 0;
$reviewInvoices = isset($_REQUEST['reviewInvoices']) ? check_input($_REQUEST['reviewInvoices'], $objDBCD14->dbh) : '';

if($pStatusId != '0')
{
	$strWhere .= " AND A.PaymentStatus = '".$pStatusId."'";
	$txtlqry .= "&pStatusId=$pStatusId";
}
if($userId != '0')
{
	$USER_ID_BTNS = $userId;
	$strWhere .= " AND A.CustomerId = '".$userId."'";
	$txtlqry .= "&userId=$userId";
}
if($byAdmin != '0')
{
	$strWhere .= " AND A.byAdmin = '".$byAdmin."'";
	$txtlqry .= "&byAdmin=$byAdmin";
}
if(isset($_REQUEST))
{
	if($cldFrm == '1')
	{
		$arrIds = isset($_REQUEST['chkPayments']) ? $_REQUEST['chkPayments'] : 0;
		$ids = implode(',', $arrIds);
		$objDBCD14->execute("DELETE FROM tbl_gf_order_payments WHERE OrderPaymentId IN ($ids)");
		$message = 'Payment(s) have been deleted succesfully!';
	}

	$name = isset($_REQUEST['txtName']) ? trim(check_input($_REQUEST['txtName'], $objDBCD14->dbh)) : '';
	$email = isset($_REQUEST['txtEmail']) ? trim(check_input($_REQUEST['txtEmail'], $objDBCD14->dbh)) : '';
	$uName = isset($_REQUEST['txtUName']) ? trim(check_input($_REQUEST['txtUName'], $objDBCD14->dbh)) : '';
	$pUName = isset($_REQUEST['txtPUName']) ? trim(check_input($_REQUEST['txtPUName'], $objDBCD14->dbh)) : '';
	$paymentId = isset($_REQUEST['txtPaymentId']) ? trim(check_input($_REQUEST['txtPaymentId'], $objDBCD14->dbh)) : '';
	$pMethodId = isset($_REQUEST['pMethodId']) ? check_input($_REQUEST['pMethodId'], $objDBCD14->dbh) : 0;
	$invoicesBy = isset($_REQUEST['invoicesBy']) ? check_input($_REQUEST['invoicesBy'], $objDBCD14->dbh) : 0;
	$transactionId = isset($_REQUEST['txtTransactionId']) ? check_input($_REQUEST['txtTransactionId'], $objDBCD14->dbh) : '';
	$shpName = isset($_REQUEST['txtShippingName']) ? check_input($_REQUEST['txtShippingName'], $objDBCD14->dbh) : '';
	$shpEmail = isset($_REQUEST['txtShippingEmail']) ? check_input($_REQUEST['txtShippingEmail'], $objDBCD14->dbh) : '';
	
	if($dtFrom != '')
		$txtlqry .= "&txtFromDt=$dtFrom";
	if($dtTo != '')
		$txtlqry .= "&txtToDt=$dtTo";
	if($dtFrom != '' && $dtTo != '')
		$strWhere .= " And DATE(PaymentDtTm) >= '" . $dtFrom . "' AND DATE(PaymentDtTm) <= '" . $dtTo . "'";
	else
	{
		if($dtFrom != '')
			$strWhere .= " AND DATE(PaymentDtTm) >= '" . $dtFrom . "'";
		if($dtTo!= '')
			$strWhere .= " AND DATE(PaymentDtTm) <= '" . $dtTo . "'";
	}
	if($name != '')
	{
		$strWhere .= " AND (A.FirstName LIKE '%".$name."%' || A.LastName LIKE '%".$name."%')";
		$txtlqry .= "&txtName=$name";
	}
	if($transactionId != '')
	{
		$strWhere .= " AND TransactionId LIKE '%".$transactionId."%'";
		$txtlqry .= "&txtTransactionId=$transactionId";
	}
	if($shpName != '')
	{
		$strWhere .= " AND ShippingFName LIKE '%".$shpName."%'";
		$txtlqry .= "&txtShippingName=$shpName";
	}
	if($shpEmail != '')
	{
		$strWhere .= " AND (UnlockUserEmail LIKE '%".$shpEmail."%' OR ShippingEmail LIKE '%".$shpEmail."%')";
		$txtlqry .= "&ShippingEmail=$shpEmail";
	}
	if($email != '')
	{
		$strWhere .= " AND CT.UserName LIKE '%".$email."%'";
		$txtlqry .= "&txtEmail=$email";
	}
	if($paymentId != '')
	{
		$strWhere .= " AND (OrderPaymentId LIKE '".$paymentId."' OR OrderNoCustom LIKE '".$paymentId."')";
		$txtlqry .= "&txtPaymentId=$paymentId";
	}
	if($pMethodId != '0')
	{
		$strWhere .= " AND A.PaymentMethod = '".$pMethodId."'";
		$txtlqry .= "&pMethodId=$pMethodId";
	}
	if($reviewInvoices == 1)
	{
		$strWhere .= " AND ReviewId > 0";
		//$txtlqry .= "&reviewInvoices=$transactionId";
	}
	
	if($reviewInvoices == 2)
	{
		$strWhere .= " AND (IsPckgPurchase = 1 || ByAdmin = 1 || InvGenerate = 1)";
		//$txtlqry .= "&reviewInvoices=$transactionId";
	}
	if($reviewInvoices == 3)
	{
		$strWhere .= " AND (A.Vat > 0)";
		//$txtlqry .= "&reviewInvoices=$transactionId";
	}
	if($reviewInvoices == 4)
	{
		$strWhere .= " AND (A.IsSkip = 1 AND A.PaymentStatus = 1)";
		//$txtlqry .= "&reviewInvoices=$transactionId";
	}
	if($reviewInvoices == 5)
	{
		$strWhere .= " AND (A.IsPckgPurchase > 0)";
		//$txtlqry .= "&reviewInvoices=$transactionId";
	}
	if($reviewInvoices == 6)
	{
		$strWhere .= " AND (A.ByAdmin = 0)";
		//$txtlqry .= "&reviewInvoices=$transactionId";
	}
	
	if($reviewInvoices == 7)
	{
		$strWhere .= " AND (A.UnlockInvoiceId > 0)";
		//$txtlqry .= "&reviewInvoices=$transactionId";
	}
	
	if($reviewInvoices == 8)
	{
		$strWhere .= " AND (A.IsStore = 1)";
		//$txtlqry .= "&reviewInvoices=$transactionId";
	}
	
	if($reviewInvoices == 9)
	{
		$strWhere .= " AND (A.PayFromLink = 1)";
		//$txtlqry .= "&reviewInvoices=$transactionId";
	}
}

// $qryBk16Jan2025 = "SELECT  DISTINCT(OrderPaymentId) , A.OrderNoCustom, A.OwnerFeeComm,UnlockInvoiceId,OrderNoAtMerchant, PayFromLink, IsStore, A.IsWithDraw,  IsPckgPurchase, CR.Email as CustReviewEmail,A.ProductName, A.UnlockUserName, A.UnlockUserEmail, A.PaymentMethod as 'PaymentMethodId', A.ShippingAddress, A.ShippingCountry, A.ShippingCity, A.ShippingState, A.ShippingIp, A.ShippingFName, A.ShippingEmail, A.ShippingState,  A.ShippingCity,  A.ShippingZip,  A.ShippingCountry, OrderPaymentId, Amount, A.Email, OrderPrice, CONCAT(FirstName, ' ', LastName) AS Name, D.PaymentStatus, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm, lgs.JsonResponse as 'PaymentResponse' , AddInvoiceCount, 
// 			Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId, IsMaxMindFraud, MaxMindId, A.ShippingAmount, A.Fee, A.Vat, A.Flat, A.RadarFee, D.PaymentStatusId, A.IsAdminCreated, ShippingAddress, A.ReviewId, IF(PayerEmail IS NULL OR PayerEmail = '', '-', PayerEmail) AS PayerEmail FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A 
// 			LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId)  
// 			LEFT JOIN tbl_gf_customer_reviews CR ON (CR.Email = PayerEmail) 
// 			LEFT JOIN cron_payment_logs as lgs ON (OrderPaymentId = lgs.InvId AND ActualResponse = 2)
// 			WHERE A.PaymentStatus = D.PaymentStatusId 
// 			$strWhere ORDER BY OrderPaymentId DESC";

$qry = "SELECT  A.OrderPaymentId,
    A.OrderNoCustom,
    A.OwnerFeeComm,
    A.UnlockInvoiceId,
    A.OrderNoAtMerchant,
    A.PayFromLink,
    A.IsStore,
    A.IsWithDraw,
    A.IsPckgPurchase,
    A.ProductName,
    A.UnlockUserName,
    A.UnlockUserEmail,
    A.PaymentMethod as PaymentMethodId,
    A.ShippingAddress,
    A.ShippingCountry,
    A.ShippingCity,
    A.ShippingState,
    A.ShippingIp,
    A.ShippingFName,
    A.ShippingEmail,
    A.ShippingZip,
    A.Email,
    A.OrderPrice,
    CONCAT(A.FirstName, ' ', A.LastName) AS Name,
    D.PaymentStatus,
    C.PaymentMethod,
    DATE(A.PaymentDtTm) AS PaymentDtTm,
    A.AddInvoiceCount,
    A.Currency,
    IF(A.TransactionId IS NULL OR A.TransactionId = '', '-', A.TransactionId) AS TransactionId,
    A.IsMaxMindFraud,
    A.MaxMindId,
    A.ShippingAmount,
    A.Fee,
    A.Vat,
    A.Flat,
    A.RadarFee,
    D.PaymentStatusId,
    A.IsAdminCreated,
    A.ReviewId,
    IF(A.PayerEmail IS NULL OR A.PayerEmail = '', '-', A.PayerEmail) AS PayerEmail,
	CT.UserName
	FROM 
		tbl_gf_order_payments A
	JOIN 
		tbl_gf_ecommerce_pstatus D ON A.PaymentStatus = D.PaymentStatusId
	LEFT JOIN 
		tbl_gf_payment_methods C ON A.PaymentMethod = C.PaymentMethodId 
	LEFT JOIN 
		tbl_gf_customers CT ON CT.CustomerId = A.CustomerId 	
	WHERE A.PaymentStatus = D.PaymentStatusId 
	$strWhere ORDER BY OrderPaymentId DESC";

$_SESSION['qryPayments'] = $qry;

$qryExport = "SELECT ShippingEmail, UnlockUserEmail FROM tbl_gf_order_payments as A WHERE PayerEmail NOT IN (SELECT UserName FROM tbl_gf_customers) $strWhere Group BY PayerEmail ORDER BY `OrderPaymentId` DESC";

$_SESSION['qryPaymentsclients'] = $qryExport;

$rsPayments = $objDBCD14->query($qry." LIMIT $eu, $limit");
$count = $objDBCD14->numRows($rsPayments);

if($count != 0)
{
	
	// $row = $objDBCD14->queryUniqueObject("SELECT COUNT(OrderPaymentId) AS TotalRecs FROM tbl_gf_order_payments A  WHERE (1) $strWhere");
	// $totalRows = $row->TotalRecs;
	
	// $rowTotalSum = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance , SUM(Vat) AS TotalVat FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 2 $strWhere");
	// $totalSum = $rowTotalSum->TotalBalance;
	// $totalVat = $rowTotalSum->TotalVat;
	
}

include 'bckdmenu.php'; ?>

<style>
	td img{
		width: 19px;
	}
	.highlightRow td {
		background: #fdcbcb !important;
		border: 1px solid #bb7e7e4f !important;
	}
</style>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo $BE_LBL_315;?></h3>
				</div>
				
				<?
				if(isset($_REQUEST['byAdmin']))
					include 'userbtns.php';
				?>
			</div>

			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<form action="#" class="horizontal-form" method="post"  id="frmSrch" name="frmSrch">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_GNRL_BTN_1.' '.$BE_LBL_315; ?>
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" id="collapseId" class="expand"></a>
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Transaction ID'; ?></label>
                                                <input type="text" name="txtTransactionId" value="<? echo($transactionId);?>" class="form-control">
                                            </div>
                                        </div>
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_4; ?></label>
                                                <input type="text" name="txtPaymentId" value="<? echo($paymentId);?>" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'First or Last Name'; ?></label>
                                                <input type="text" name="txtName" value="<? echo($name);?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Email'; ?></label>
                                                <input type="text" name="txtEmail" value="<? echo($email);?>" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Shipping Name'; ?></label>
                                                <input type="text" name="txtShippingName" value="<? echo($shpName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Shipping Email'; ?></label>
                                                <input type="text" name="txtShippingEmail" value="<? echo($shpEmail);?>" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_5; ?></label>
                                                <select name="pMethodId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>">
                                                    <option value="0"><? echo $BE_LBL_256; ?></option>
                                                    <? FillCombo($pMethodId, 'SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 ORDER BY PaymentMethod', $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_6; ?></label>
                                                <select name="pStatusId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_257; ?>">
                                                    <option value="0"><? echo $BE_LBL_257; ?></option>
                                                    <? FillCombo($pStatusId, 'SELECT PaymentStatusId AS Id, PaymentStatus AS Value FROM tbl_gf_ecommerce_pstatus WHERE DisablePaymentStatus = 0 ORDER BY PaymentStatus', $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_7; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" />
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_8; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_60; ?></label>
                                                <select name="records" class="form-control select2me" data-placeholder="Select...">
                                                    <?php
                                                        foreach ($NO_OF_RECORDS as $key => $value)
                                                        {
                                                            $selected = '';
                                                            if($limit == $key)
                                                                $selected = 'selected';
                                                            echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Invoice Type ?'; ?></label>
                                                <select name="reviewInvoices" class="form-control" data-placeholder="Select...">
                                                    <option value="0" <? echo ($reviewInvoices == 0 ? 'selected' : '' ); ?>>All</option>
                                                    <option value="1" <? echo ($reviewInvoices == 1 ? 'selected' : '' ); ?>>Only Review Invoices</option>
                                                    <option value="2" <? echo ($reviewInvoices == 2 ? 'selected' : '' ); ?>>Admin Created</option>
                                                    <option value="6" <? echo ($reviewInvoices == 6 ? 'selected' : '' ); ?>>Client Invoices</option>
                                                    <option value="3" <? echo ($reviewInvoices == 3 ? 'selected' : '' ); ?>>Vat Invoices</option>
                                                    <option value="4" <? echo ($reviewInvoices == 4 ? 'selected' : '' ); ?>>Skip Invoices</option>
                                                    <option value="5" <? echo ($reviewInvoices == 5 ? 'selected' : '' ); ?>>Package Invoices</option>
                                                    <option value="7" <? echo ($reviewInvoices == 7 ? 'selected' : '' ); ?>>Other Webs Invoices</option>
                                                    <option value="8" <? echo ($reviewInvoices == 8 ? 'selected' : '' ); ?>>Store Invoices</option>
                                                    <option value="9" <? echo ($reviewInvoices == 9 ? 'selected' : '' ); ?>>Pay from link Invoices</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions right">
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green greenSubmit" name="submit"><? echo $BE_GNRL_BTN_1; ?></button>
                                    <input type="hidden" name="cldFrm" id="cldFrm" value="0" />
									<input type="hidden" name="start" id="start" value="0" />
                                </div>
                            </div>
                        </div>
    
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i>Ecommerce <? echo $BE_LBL_315; ?>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <p align="right">
                                        <!-- <a href="javasript:void(0)" class="btn yellow"><?php echo 'Total VAT: $' .number_format((float)$totalVat, 2, '.', ''); ?></a>
                                        <a href="javasript:void(0)" class="btn blue"><?php echo 'Total Paid Balance: $' .number_format((float)$totalSum, 2, '.', ''); ?></a> -->
										
                                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<? echo $BE_LBL_102; ?>"  onClick="return exportPayments();" name="btnSubmit" class="btn yellow" />
                                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="Export Clients Emails"  onClick="return exportPaymentEmails();" name="btnSubmit" class="btn yellow" />
                                        <input type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<? echo $BE_LBL_303; ?>" onClick="return validate();" class="btn red" name="btnSubmit" />
                                    </p>
                                    <table class="table table-striped table-bordered table-advance table-hover" >
                                    <thead>
                                    <tr>
                                        <th><? echo $BE_LBL_101; ?></th>
                                        <th><? echo $BE_LBL_345; ?></th>
                                        <th><? echo $BE_PM_9; ?></th>
                                        <th><? echo $BE_LBL_657; ?></th>
                                        <!-- <th>Shipping</th> -->
                                        <th width="180">Payment Fee</th>
                                        <th><? echo $BE_LBL_658; ?></th>
                                        <!-- <th><? echo $BE_LBL_100; ?></th> -->
                                        <th><? echo $BE_CODE_5; ?></th>
                                        <th></th>
                                        <th style="text-align:center">
                                            <input type="checkbox" id="chkSelect" name="chkSelect" onClick="selectAllChxBxs('chkSelect', 'chkPayments', <? echo $count; ?>);" value="true">
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
                                    if($count != 0)
                                    {
										$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	
										$domain = getDomainName();
                                        $i = 0;
                                        while($row = $objDBCD14->fetchNextObject($rsPayments))
                                        {
											
											$icon = '';
                                            $dtTm = explode(" ", $row->PaymentDtTm);
											if($row->PaymentStatusId == '1') //Unpaid
												$badgeColor = 'warning';
											else if($row->PaymentStatusId == '2') //Paid
												$badgeColor = 'success';
											else if($row->PaymentStatusId == '3') //Cancel
												$badgeColor = 'danger';
											else if($row->PaymentStatusId == '4') //Refunded
												$badgeColor = 'info';
											else if($row->PaymentStatusId == '5') //Review
												$badgeColor = 'info';
												
											
											// check Invoice Type 
											if($row->UnlockInvoiceId > 0){	
												$icon = '<img style=""  data-toggle="tooltip"  title="Other Webs" src="'.$domain.'/template1/img/icons/otherweb_grey.png"></img>';	
											}
											else if($row->PayFromLink == 1){	
												$icon = '<img style=""  data-toggle="tooltip"  title="Link Payment" src="'.$domain.'/template1/img/icons/link_grey.png"></img>';	
											}
											else if($row->IsStore == 1){	
												$icon = '<img style="" data-toggle="tooltip"   title="Store Checkout" src="'.$domain.'/template1/img/icons/store_grey.png"></img>';	
											}	
											else if($row->IsWithDraw == 1){	
												$icon = '<img style=""  data-toggle="tooltip"  title="Amount Withdraw" src="'.$domain.'/template1/img/icons/withdraw.jpg"></img>';	
											}
											else if($row->IsPckgPurchase > 0){	
												$icon = '<img style=""  data-toggle="tooltip" title="Package Purchase" src="'.$domain.'/template1/img/icons/package_grey.png"></img>';	
											}
											else{	
												$icon = '<img style=""  data-toggle="tooltip"  title="Credits Purchase" src="'.$domain.'/template1/img/icons/shop_grey.png"></img>';	
											}
									
											$cssContact = '';
											if(strtolower($row->CustReviewEmail) == strtolower($row->PayerEmail)){
												$cssContact = 'background-color: red; font-weight: 700; color: #fff; padding: 3px;';
											}
											if((strtolower($row->CustReviewEmail) != strtolower($row->PayerEmail)) && $row->PaymentStatusId == 2){
												$cssContact = 'background-color: red; font-weight: 700; color: #fff; padding: 3px;';
											}
											
											$cssContactTr = '';
											// if(strpos($row->TransactionId, '-SYS') !== false){
											// 	$cssContactTr = 'background: #ffb8482e !important;';
											// }
											
											$checkRakValid = true;
											$checkRakValidMsg = '';
											$rakDate = '';
											// if(isset($row->PaymentResponse) && $row->PaymentResponse != ''){
											// 	$jsonData = json_decode($row->PaymentResponse);
											// 	if (json_last_error() === JSON_ERROR_NONE) {
													
											// 		$json = json_decode($row->PaymentResponse);

											// 		if(isset($json->order->amount)){

											// 			$aedAmount = $json->order->amount;
											// 			$usdAmount = roundMe_2Digits($aedAmount / $rwCurr->ConversionRate);
														

											// 			$difference = abs($row->Amount - $usdAmount);
											// 			if($difference > 2){
											// 				$checkRakValidMsg .= ' Amount is mismatch';
											// 				$checkRakValid = false;
											// 				$cssContactTr = 'highlightRow';
											// 			}
														
											// 			if(isset($json->order->creationTime)){
											// 				$rakDate = $json->order->creationTime;
														
											// 				if(date('dmY',strtotime($rakDate)) != date('dmY',strtotime($row->PaymentDtTm))){	
											// 					$checkRakValidMsg .= ' Dates are mismatch';
											// 					$checkRakValid = false;
											// 					$cssContactTr = 'highlightRow';
											// 				}
															
											// 			}

											// 		}
													
											// 	}
											// }

											
											if($row->AddInvoiceCount > 1){
												$cssContactTr = 'highlightRow';

												$checkRakValidMsg .= ' Duplicate Invoices Added';
											}
											

											$rakRequest = '';
											if($row->PaymentMethodId == 28 && $row->PaymentStatusId == 1){
												
												//$rakRequest = '<a href="javascript:void(0)" class="verifyPayment" data-id="'.$row->OrderPaymentId.'" title="Skip payment verify from RakBank">Verify Rakbank</a>';
												
												$rakRequest = '<a href="javascript:void(0)" class="verifyPayment" data-id="'.$row->OrderPaymentId.'" title="Skip payment verify from RakBank"><img style=""  data-toggle="tooltip"  title="Skip payment verify from RakBank" src="'.getDomainName().'/template1/img/icons/verifyicon.png"></img></a>';
											}	
                                        ?>
                                            <tr  class="<? echo $cssContactTr; ?>">
                                                <td class="highlight"><div class="success"></div>

												<div  style="width: 150px; text-align: left;">

													<a style="text-decoration:underline; <?php echo $cssContact; ?>" href="einvoice.php?id=<?php echo $row->OrderPaymentId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>"><? echo($row->OrderPaymentId);
													
													if($row->OrderNoCustom != ''){
														echo '<p  style="text-decoration:underline; margin-left: 10%; margin-top: 5%; color: #000000ad;" >'. $row->OrderNoCustom.'</p>';
													}
													?>
												
													</a>
												</div>
												</td>
													
													<td>
														<?	
															echo($row->Email);
															if($row->IsPckgPurchase > 0){
																echo '<sup class="" style="margin-left: 2px; background: #4d90fe;padding: 2px;color: #fff;">Package</sup>';
															}
															
														?>
													</td>
												
                                                <td><? echo stripslashes($row->Name);?></td>
                                                <td><? echo $row->Currency.' '.roundMe($row->OrderPrice); ?></td>
                                                <!-- <td><? echo $row->Currency.' '.roundMe($row->ShippingAmount);?></td> -->
                                                <td>
													Fee: <? echo $row->Currency.' '.roundMe($row->Fee);?> <br/>
													Vat: <? echo $row->Currency.' '.roundMe($row->Vat);?> <br/>
													Flat: <? echo $row->Currency.' '.roundMe($row->Flat);?> <br/>
													Radar: <? echo $row->Currency.' '.roundMe($row->RadarFee);?> <br/>
													Comm: <? echo $row->Currency.' '.roundMe($row->OwnerFeeComm);?> <br/>
												</td>
												<td><? echo $row->Currency.' '. roundMe($row->Amount < $row->OrderPrice ? ($row->OrderPrice + $row->Fee) : $row->Amount);?></td>
                                                <!-- <td></td> -->
                                                <td>
                                                    <span class="label label-<? echo $badgeColor;?>">
                                                        <? echo($row->PaymentStatus);?>
                                                    </span>
												</td>
                                                <td style="text-align:center" valign="middle" nowrap="nowrap">
                                                	<a href="einvoice.php?id=<?php echo $row->OrderPaymentId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-pencil"></i> </a>
                                                    <a href="vieweinvoice.php?id=<?php echo $row->OrderPaymentId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-print"></i> </a>
                                                    <a href="vieweinvoice.php?id=<?php echo $row->OrderPaymentId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-envelope"></i> </a>
													
													<? if($row->PaymentStatusId == 2){ ?>
														<a  data-id="<? echo stripslashes(base64_encode($row->OrderPaymentId));?>" href="javascript:void(0);" class="reviewLink"><i class="fa fa-comments" aria-hidden="true"></i></a>
													<? } ?>	
													
													<? if($row->IsAdminCreated == 1){ ?>
														<a  data-id="<? echo stripslashes(base64_encode($row->OrderPaymentId));?>" data-name="<? echo stripslashes($row->Name);?>" href="javascript:void(0);" class="showPayTabCustomerLink"><i class="fa fa-copy"></i></a>
													<? } ?>	
													
													<? 
													echo $icon; 
													
													echo $rakRequest;
													?>
													
                                                </td>
                                                
                                                <td align="center">
                                                    <input type="checkbox" id="chkPayments<? echo $i; ?>" name="chkPayments[]" value="<? echo $row->OrderPaymentId; ?>">
                                                </td>
                                            </tr>
                                            <tr  class="<? echo $cssContactTr; ?>">
                                                <td colspan="2">
													<? echo $BE_PM_12; ?>: <? echo($row->TransactionId); ?>
													<? echo '<br> Method: ' . ($row->PaymentMethod == '' ? '-' : $row->PaymentMethod);?>

													<? 
													if($checkRakValidMsg){
														echo '</br> </br> <b>' . $checkRakValidMsg . '</b>';
													}
													?>
												
												
												<? 
												if($row->IsMaxMindFraud == 1){
													echo($row->IsMaxMindFraud == 1 ? '<p class="text-danger" style="margin-top: 12px; ">Maxmind Fraud <a href="javascript:void(0);" class="btn btn-sm btn-danger reportTrans" data-id="'.$row->MaxMindId.'"> Report it <i class="fa fa-ban" aria-hidden="true"></i></a></p>' : '');
												}
												
												else if($row->IsMaxMindFraud == 2){
													echo($row->IsMaxMindFraud == 2 ? '<p class="text-danger" style="margin-top: 12px; ">Maxmind Fraud <a class="btn btn-sm btn-success"> Reported to maxmind <i class="fa fa-check-circle" aria-hidden="true"></i></a></p>' : '');
												}
												
												if(strpos($row->TransactionId, '-SYS') !== false){
													echo '<p class="btn btn-sm btn-warning" style="margin-top: 12px; "> Manual Transaction ID</p>';
												}
													
													?>
												</td>
                                                <td colspan="2">
													<? echo $BE_LBL_594; ?>: <? echo($row->PayerEmail ? $row->PayerEmail : $row->UnlockUserEmail);?>
													<? echo '<br/>' .$BE_PM_13; ?>: <? echo convertDate($row->PaymentDtTm);?>
													<? 
														
														if($rakDate){
															echo '<br/> <br/>  Rak Amount USD: ' . $usdAmount . ' USD';
															echo '<br/> Rak Amount AED: ' . $aedAmount . ' AED';

															echo '<br/> Rak Date: ' . convertDate($rakDate);
														}

														if($checkRakValidMsg != ''){
															echo $checkRakValidMsg;
														}
														
													
													?>
												</td>
                                          
                                                    <td colspan="5">
															<? 
															if($row->ShippingAddress){ ?>	
																<p style=" margin-bottom: 1px; "><? echo $BE_LBL_595; ?>: <? echo stripslashes($row->ShippingAddress);?> </p>
															<? }
															if($row->ShippingFName || $row->UnlockUserName){ ?>		
																<p style=" margin-bottom: 1px; "style=" margin-bottom: 1px; "><? echo 'Shipping Name'; ?>: <? echo stripslashes($row->ShippingFName ? $row->ShippingFName : $row->UnlockUserName);?></p>
                                                            <? } if($row->ShippingEmail || $row->UnlockUserEmail){  ?>
																<p style=" margin-bottom: 1px; "><? echo 'Shipping Email'; ?>: <? echo stripslashes($row->ShippingEmail ? $row->ShippingEmail : $row->UnlockUserEmail);?></p>
                                                            <? } if($row->ShippingState){  ?>
																 <p style=" margin-bottom: 1px; "><? echo 'Shipping State'; ?>: <? echo stripslashes($row->ShippingState);?></p> 
                                                            <? } if($row->ShippingCity){  ?>
																<p style=" margin-bottom: 1px; "><? echo 'Shipping City'; ?>: <? echo stripslashes($row->ShippingCity);?></p> 
                                                            <? } if($row->ShippingZip){  ?>
																<p style=" margin-bottom: 1px; "><? echo 'Shipping Zip'; ?>: <? echo stripslashes($row->ShippingZip);?></p>
                                                            <? } if($row->ShippingCountry){  ?>
																<p style=" margin-bottom: 1px; "><? echo 'Shipping Country'; ?>: <? echo stripslashes($row->ShippingCountry);?></p>
                                                            <? } if($row->ShippingIp){  ?>
																<p style=" margin-bottom: 1px; "><? echo 'IP Address'; ?>: <? echo stripslashes($row->ShippingIp);?></p>
                                                            <? } ?>  
                                                    </td>
													<!-- <td colspan="2"></td> -->

                                            </tr>
                                    <?
                                            $i++;
                                        }
                                    }
                                    else
                                        echo "<tr><td colspan='10'>$BE_GNRL_9</td></tr>";
                                    ?>
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
					
					
                        <?
                        $totalSum = '';
                        if($count != 0)
                        {
                            $row = $objDBCD14->queryUniqueObject("SELECT COUNT(OrderPaymentId) AS TotalRecs FROM tbl_gf_order_payments A LEFT JOIN tbl_gf_customers CT ON CT.CustomerId = A.CustomerId WHERE (1) $strWhere");
                            $totalRows = $row->TotalRecs;
                            
                            if($totalRows > $limit)
                                doPages_DropDown($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
                        }
                        ?>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Modal Generate Link -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div id="linkHtml"></div>
			<div id="reviewTable" style="margin-top: 20px;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<? 
include 'footer.php';
?>
<script type="text/javascript">
function validate()
{
	var totalPayments = <? echo $count; ?>;
	var strIds = '0';
	for(var i=0; i<totalPayments; i++)
	{
		if(document.getElementById('chkPayments'+i).checked)
		{
			arr = document.getElementById('chkPayments'+i).value.split('|');
			strIds += ',' + arr[0];
		}
	}
	if(strIds == '0')
	{
		alert('<? echo $BE_LBL_53; ?>');
		return false;
	}
	if(confirm('Are your sure you want to delete the payment(s)?'))
	{
		document.getElementById('cldFrm').value = '1';
		return true;
	}
	else
		return false;
}
function exportPayments()
{
	var totalPayments = <? echo $count; ?>;
	var strIds = '0';
	for(var i=0; i<totalPayments; i++)
	{
		if(document.getElementById('chkPayments'+i).checked)
		{
			arr = document.getElementById('chkPayments'+i).value.split('|');
			strIds += ',' + arr[0];
		}
	}
	window.location.href='exportrinvoices.php?ids='+strIds;
}

function exportPaymentEmails()
{
	var totalPayments = <? echo $count; ?>;
	var strIds = '0';
	for(var i=0; i<totalPayments; i++)
	{
		if(document.getElementById('chkPayments'+i).checked)
		{
			arr = document.getElementById('chkPayments'+i).value.split('|');
			strIds += ',' + arr[0];
		}
	}
	window.location.href='exportrinvoicesclientsemails.php?ids='+strIds;
}
<? if(isset($_POST['submit'])){ ?>
		setTimeout(function(){ $('#collapseId').trigger('click'); }, 500);
<?	} ?>

$(document).ready(function(){
   $('#pagingId').change(function(){
	   $('.greenSubmit').click();
    });
});

$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]/".$BACKEND_FOLDER; ?>";
	
	//alert(url);
	
    $(document).on('click','a.reviewLink',function (){
        var id = $(this).attr('data-id');
		var name = $(this).attr('data-name');
		var link = url+'review.php?invId='+id;
		
		$.ajax({
			url: url+"get_review.php",
			type: "post",
			data: {id:id},
			success: function (response) {
				$('#showModal').modal('show');
				$('.modal-title').html('Customer Review');
				$('#linkHtml').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
				$('#linkHtml').html('<input type="text" value="'+link+'" id="myInput" class="form-control"> <button onclick="myFunction()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
				
				$('#reviewTable').html(response);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
    });
	
    $(document).on('click','.reportTrans',function (){
        var id = $(this).attr('data-id');
		
		$.ajax({
			url: url+"include/ajax/modules/maxmind_report_transaction.php",
			type: "post",
			data: {id:id},
			success: function (response) {
				alert(response);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
    });
	
    $(document).on('click','.verifyPayment',function (){
        var id = $(this).attr('data-id');
		
		$.ajax({
			url: url+"include/ajax/modules/verify_skip_transaction.php",
			type: "post",
			data: {id:id},
			success: function (response) {
				alert(response);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
    });
});	
function myFunction() {
  /* Get the text field */
  var copyText = document.getElementById("myInput");

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");

  /* Alert the copied text */
  alert("Copied the text: " + copyText.value);
}


$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
	$(document).on('click','a.showPayTabCustomerLink',function (){
        var id = $(this).attr('data-id');
        var name = $(this).attr('data-name');
		var link = url+'/shop/pay_invoice?f='+id;
		
		$('#showModal').modal('show');
		$('.modal-title').html('Customer ' +name);
		$('#linkHtml').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
		$('#linkHtml').html('<input type="text" value="'+link+'" id="myInput" class="form-control"> <button onclick="myFunction2()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
				
		
    });
});	

function myFunction2() {
  /* Get the text field */
  var copyText = document.getElementById("myInput");

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");

  /* Alert the copied text */
  alert("Copied the text: " + copyText.value);
}

$(function () {
  $('[data-toggle="tooltip"]').tooltip()
})
</script>
<? include 'jscomponents.php'; ?>