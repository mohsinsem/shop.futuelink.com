<?
include 'header.php';
$txtlqry = $name = $email = $uName = $strWhere = $strWhere1 = $message = '';
$page_name = $_SERVER['PHP_SELF'];
$strWhere = 'WHERE op.PaymentStatus = 2 ';
$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
if(isset($_REQUEST['pMethodId']))
{
	$pMethodId = isset($_REQUEST['pMethodId']) ? check_input($_REQUEST['pMethodId'], $objDBCD14->dbh) : 0;
	
	if($dtFrom != '')
		$txtlqry .= "&txtFromDt=$dtFrom";
	if($dtTo != '')
		$txtlqry .= "&txtToDt=$dtTo";
	if($dtFrom != '' && $dtTo != '')
		$strWhere .= " And DATE(op.PaymentDtTm) >= '" . $dtFrom . "' AND DATE(op.PaymentDtTm) <= '" . $dtTo . "'";
	else
	{
		if($dtFrom != '')
			$strWhere .= " AND DATE(op.PaymentDtTm) >= '" . $dtFrom . "'";
		if($dtTo!= '')
			$strWhere .= " AND DATE(op.PaymentDtTm) <= '" . $dtTo . "'";
	}
	if($pMethodId != '0')
	{
		$strWhere .= " AND op.PaymentMethod = '".$pMethodId."'";
		$txtlqry .= "&pMethodId=$pMethodId";
	}
}
$qry = "SELECT Count(op.OrderPaymentId) as 'TotalInvoices', pm.PaymentMethodId, SUM(op.OrderPrice) as 'Amount', SUM(op.Amount) as 'AmountWithFee', SUM(op.Fee) as 'Fee' , SUM(op.Vat) as 'Vat' , pm.PaymentMethod FROM `tbl_gf_payment_methods` as pm LEFT JOIN `tbl_gf_order_payments` as op on op.PaymentMethod = pm.PaymentMethodId {$strWhere} GROUP BY pm.PaymentMethodId ORDER BY pm.PaymentMethod ASC";
$_SESSION['qryPayments'] = $qry;
$rsPayments = $objDBCD14->query($qry);
$count = $objDBCD14->numRows($rsPayments);
include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo 'Reports'?></h3>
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
                                    <i class="fa fa-reorder"></i><? echo $BE_GNRL_BTN_1.' Reports'; ?>
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" id="collapseId" class="expand"></a>
                                </div>
                            </div>
                            <div class="portlet-body form display-hide">
                                <div class="form-body">
                                    <div class="row">
										<div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_5; ?></label>
                                                <select name="pMethodId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>">
                                                    <option value="0"><? echo $BE_LBL_256; ?></option>
                                                    <? FillCombo($pMethodId, 'SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 ORDER BY PaymentMethod', $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_7; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_8; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>" autocomplete="off" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions right">
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green" name="submit"><? echo $BE_GNRL_BTN_1; ?></button>
                                </div>
                            </div>
                        </div>
    
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i>Gateway Reports
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                        <tr>
                                            <th><? echo 'Payment Method'; ?></th>
                                            <th><? echo 'Fee'; ?></th>
                                            <th><? echo 'Vat'; ?></th>
                                            <th><? echo 'Amount'; ?></th>
                                            <th><? echo 'Amount Conversion'; ?></th>
                                            <th><? echo 'Amount With Fee'; ?></th>
                                            <th><? echo 'Amount Conversion With Fee'; ?></th>
                                            <th><? echo 'Total Invoices'; ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?
									$totalAmount = $totalFee = $totalVat = 0;
                                    if($count != 0)
                                    {
                                        $i = 0;
                                        $rwCurrencyAed = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = 2");
                                        if (isset($rwCurrencyAed->CurrencyAbb) && $rwCurrencyAed->CurrencyAbb != '')
                                        {
                                            $cCurrAed = $rwCurrencyAed->CurrencyAbb;
                                            $cRateAed = $rwCurrencyAed->ConversionRate;
                                        }
                                        $rwCurrencyPkr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = 3");
                                        if (isset($rwCurrencyPkr->CurrencyAbb) && $rwCurrencyPkr->CurrencyAbb != '')
                                        {
                                            $cCurrPkr = $rwCurrencyPkr->CurrencyAbb;
                                            $cRatePkr = $rwCurrencyPkr->ConversionRate;
                                        }
                                        
                                        while($row = $objDBCD14->fetchNextObject($rsPayments))
                                        {
                                            $amountconversion = $amountconversionFee = '';

                                            $amount = $row->Amount;
                                            $fee    = $row->Fee;
                                            $vat    = $row->Vat;
                                            $total  = $row->Amount + $row->Fee + $row->Vat;

                                            //For rak and stripe
                                            if($row->PaymentMethodId == 28 || $row->PaymentMethodId == 38){
                                               $amountconversionFee  = $total * $cRateAed;
                                               $amountconversion     = $amount * $cRateAed;
                                               $cCurr                = $cCurrAed;

                                            }
                                            //For JazzCash
                                            else if($row->PaymentMethodId == 46){
                                               $amountconversionFee     = $total * $cRatePkr;
                                               $amountconversion        = $amount * $cRatePkr;
                                               $cCurr                   = $cCurrPkr;
                                            }
                                            else{
                                                $cCurr = $totalPckAmount = '';
                                            }

                                            
                                        ?>
                                            <tr>
												<td><? echo $row->PaymentMethod;?></td>
												<td><? echo number_format($fee,2);?></td>
												<td><? echo number_format($vat,2);?></td>
												<td><? echo number_format($amount,2);?></td>
												<td><? echo number_format($amountconversion,2) . ' ' . $cCurr;?></td>
												<td><? echo number_format($total,2);?></td>
												<td><? echo number_format($amountconversionFee,2) . ' ' . $cCurr;?></td>
                                                <td><? echo $row->TotalInvoices;?></td>
                                            </tr>
                                    <? 
                                            $totalAmount+=$row->Amount;
                                            $totalFee+=$row->Fee;
                                            $totalVat+=$row->Vat;
                                            $totalWithFee+=$total;
									}  } ?>
                                    </tbody>
									<tfoot>
										<tr style=" background: #dddddd; ">
											<td>Total: </td>
											<td><? echo number_format($totalFee,2);?></td>
											<td><? echo number_format($totalVat,2);?></td>
                                            <td><? echo number_format($totalAmount,2);?></td>
                                            <td></td>
											<td><? echo number_format($totalWithFee,2);?></td>
                                            <td></td>   
                                            <td></td>   
										</tr>
									</tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
				</div>
			</div>
		</div>
	</div>
</div>
<? 
include 'footer.php';
?>
<script type="text/javascript">
<? include 'jscomponents.php'; ?>