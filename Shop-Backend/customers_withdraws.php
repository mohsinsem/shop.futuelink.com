<?
include 'header.php';
$txtlqry = $name = $email = $uName = $strWhere = $strWhere1 = $message = '';

$strWhere .=' AND A.IsWithDraw = 1 ';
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
$pStatusId = isset($_REQUEST['pStatusId']) ? check_input($_REQUEST['pStatusId'], $objDBCD14->dbh) : 0;
if($pStatusId != '0')
{
	$strWhere .= " AND A.PaymentStatus = '".$pStatusId."'";
	$txtlqry .= "&pStatusId=$pStatusId";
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
	$reviewInvoices = isset($_REQUEST['reviewInvoices']) ? check_input($_REQUEST['reviewInvoices'], $objDBCD14->dbh) : '';


	if($dtFrom != '')
		$txtlqry .= "&txtFromDt=$dtFrom";
	if($dtTo != '')
		$txtlqry .= "&txtToDt=$dtTo";
	if($dtFrom != '' && $dtTo != '')
		$strWhere .= " And DATE(PaymentDtTm) >= '" . $dtFrom . "' AND DATE(PaymentDtTm) <= '" . $dtTo . "'";
	else
	{
		if($dtFrom != '')
			$strWhere .= " AND DATE(PaymentDtTm) = '" . $dtFrom . "'";
		if($dtTo!= '')
			$strWhere .= " AND DATE(PaymentDtTm) = '" . $dtTo . "'";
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
		$strWhere .= " AND Email LIKE '%".$email."%'";
		$txtlqry .= "&txtEmail=$email";
	}
	if($paymentId != '')
	{
		$strWhere .= " AND OrderPaymentId LIKE '%".$paymentId."%'";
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
}

$qry = "	SELECT  DISTINCT(OrderPaymentId) , USD.InvoiceId as USDInvoiceId, A.UnlockUserName, A.UnlockUserEmail, A.PaymentMethod as 'PaymentMethodId', A.ShippingAddress, A.ShippingCountry, A.ShippingCity, A.ShippingState, A.ShippingIp, A.ShippingFName, A.ShippingEmail, A.ShippingState,  A.ShippingCity,  A.ShippingZip,  A.ShippingCountry, OrderPaymentId, A.Amount, A.Email, OrderPrice, CONCAT(FirstName, ' ', LastName) AS Name, D.PaymentStatus, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm, A.Flat, Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId, A.ShippingAmount, A.Fee, D.PaymentStatusId, ShippingAddress, A.ReviewId, IF(PayerEmail IS NULL OR PayerEmail = '', '-', PayerEmail) AS PayerEmail FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A 
			LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId)  
			LEFT JOIN withdraw_usd_payments USD ON (USD.InvoiceID = A.OrderPaymentId) WHERE A.PaymentStatus = D.PaymentStatusId  
			$strWhere ORDER BY OrderPaymentId DESC";
$_SESSION['qryPayments'] = $qry;
$rsPayments = $objDBCD14->query($qry." LIMIT $eu, $limit");
$count = $objDBCD14->numRows($rsPayments);


include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo 'Withdrawal Requests'; ?></h3>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<form action="#" class="horizontal-form" method="post"  id="frmSrch" name="frmSrch">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_GNRL_BTN_1; ?>
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" id="collapseId" class="expand"></a>
                                </div>
                            </div>
                            <div class="portlet-body form display-hide">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Transaction ID'; ?></label>
                                                <input type="text" name="txtTransactionId" value="<? echo($transactionId);?>" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_1; ?></label>
                                                <input type="text" name="txtName" value="<? echo($name);?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_2; ?></label>
                                                <input type="text" name="txtEmail" value="<? echo($email);?>" class="form-control">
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
                                </div>
                                <div class="form-actions right">
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green" name="submit"><? echo $BE_GNRL_BTN_1; ?></button>
                                    <input type="hidden" name="cldFrm" id="cldFrm" value="0" />
									<input type="hidden" name="start" id="start" value="0" />
                                </div>
                            </div>
                        </div>
    
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i>Withdrawal Requests
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th><? echo $BE_LBL_345; ?></th>
                                        <th><? echo $BE_PM_9; ?></th>
                                        <th><? echo 'Transaction ID'; ?></th>
                                        <th><? echo $BE_LBL_657; ?></th>
                                        <th>Fee</th>
                                        <th>Flat</th>
                                        <th><? echo $BE_LBL_658; ?></th>
                                        <th><? echo $BE_LBL_100; ?></th>
                                        <th><? echo 'Type'; ?></th>
                                        <th><? echo $BE_CODE_5; ?></th>
                                        <th><? echo 'Date'; ?></th>
                                        <th style="text-align:center"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
                                    if($count != 0)
                                    {
                                        $i = 0;
                                        while($row = $objDBCD14->fetchNextObject($rsPayments))
                                        {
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
												
                                        ?>
                                            <tr>
												<td><? echo($row->Email);?></td>
                                                <td><? echo stripslashes($row->Name);?></td>
                                                <td><? echo($row->TransactionId);?></td>
                                                <td><? echo $row->Currency.' '.$row->OrderPrice; ?></td>
                                                <td><? echo $row->Currency.' '.roundMe($row->Fee);?></td>
                                                <td><? echo $row->Currency.' '.roundMe($row->Flat);?></td>
												<td><? echo $row->Currency.' '. roundMe($row->Amount < $row->OrderPrice ? ($row->OrderPrice + $row->Fee) : $row->Amount);?></td>
                                                <td><? echo($row->PaymentMethod == '' ? '-' : $row->PaymentMethod);?></td>
                                                <td> <span class="label label-primary"><? echo $row->USDInvoiceId > 0 ? 'USD' : 'Normal' ;?></span></td>
                                                <td>
                                                    <span class="label label-<? echo $badgeColor;?>">
                                                        <? echo($row->PaymentStatus);?>
                                                    </span>
												</td>
												<td><? echo convertDate($row->PaymentDtTm);?></td>
                                                <td style="text-align:center" valign="middle" nowrap="nowrap">
                                                	<a href="withdraw_request.php?id=<?php echo $row->OrderPaymentId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-eye"></i> </a>
                                                    
                                                </td>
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
                            $row = $objDBCD14->queryUniqueObject("SELECT COUNT(OrderPaymentId) AS TotalRecs FROM tbl_gf_order_payments A  WHERE (1) $strWhere");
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


<? 
include 'footer.php';
?>
<script type="text/javascript">

<? if(isset($_POST['submit'])){ ?>
		setTimeout(function(){ $('#collapseId').trigger('click'); }, 500);
<?	} ?>

$(document).ready(function(){
   $('#pagingId').change(function(){
	   $('.green').click();
    });
});

</script>
<? include 'jscomponents.php'; ?>