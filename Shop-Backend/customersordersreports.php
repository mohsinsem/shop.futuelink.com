<?php
include 'header.php';
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$strWhere = $dtFrom = $dtTo = $type = $email = '';
$txtlqry = "&userId=".$userId;

$type = 1;

$strWhere .= " WHERE op.PaymentStatus = 2 ";
$txtlqry .= "&type=1";

$email = isset($_REQUEST['txtEmail']) ? check_input($_REQUEST['txtEmail'], $objDBCD14->dbh) : '';

if($_REQUEST['txtFromDt'] != '')
{
	$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
	$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
	
	if($dtFrom != '')
	{
		$strWhere .= " AND DATE(PaymentDtTm) >= '$dtFrom'";
		$txtlqry .= "&txtFromDt=$dtFrom";
	}
	if($dtTo!= '')
	{
		$strWhere .= " AND DATE(PaymentDtTm) <= '$dtTo'";
		$txtlqry .= "&txtToDt=$dtTo";
	}
}
if($email != '')
{
	$strWhere .= " AND CU.UserName = '$email'";
	$txtlqry .= "&txtEmail=$dtTo";
}
$page_name = $_SERVER['PHP_SELF'];
if(!isset($start)){
	$start = 0;
}
if(isset($_REQUEST["start"])){
	$start = $_REQUEST["start"];
}
$eu = ($start - 0);
$limit = 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;

/* 

$qry = "SELECT SUM(AMOUNT) as 'TotalAmount' ,PaymentId, OrderId, A.FirstName, A.LastName, A.Email, A.OrderStatusId, D.PaymentStatus,E.PaymentStatus as PaymentStatusTxt, OrderStatus, DATE(RequestedAt) AS RequestedAt, A.Email, OrderAmount, D.Vat, D.Flat, A.Currency, Mobile, PaymentId, A.ShippingAmount, CartAmount, PaymentFee FROM tbl_gf_customers CU, tbl_gf_orders A, tbl_gf_order_status C, tbl_gf_order_payments D, tbl_gf_payment_status E WHERE A.PaymentId = D.OrderPaymentId AND A.OrderStatusId = C.OrderStatusId  AND D.PaymentStatus = E.PaymentStatusId $strWhere GROUP BY A.CustomerId  ORDER BY OrderId DESC";
 */

 
$qryTotal = "SELECT SUM(op.OrderPrice) as 'TotalAmount' , SUM(op.Fee + op.OwnerFeeComm + op.FeeProfit) as 'TotalFee' ,  COUNT(op.OrderPaymentId) as 'TotalTransactions' , CU.UserName , CU.CustomerId , CU.UserName, CU.FirstName, CU.LastName, CU.Phone, CU.Address FROM `tbl_gf_customers` as CU LEFT JOIN tbl_gf_order_payments op on op.CustomerId = CU.CustomerId $strWhere Order BY TotalAmount DESC ";
$qryTotalRow = $objDBCD14->queryUniqueObject($qryTotal);
$totalSum = $qryTotalRow->TotalAmount;
$totalFee = $qryTotalRow->TotalFee;

$qry = "SELECT SUM(op.OrderPrice) as 'TotalAmount', SUM(op.Fee + op.OwnerFeeComm + op.FeeProfit) as 'TotalFee' ,  COUNT(op.OrderPaymentId) as 'TotalTransactions' , CU.UserName , CU.CustomerId , CU.UserName, CU.FirstName, CU.LastName, CU.Phone, CU.Address FROM `tbl_gf_customers` as CU LEFT JOIN tbl_gf_order_payments op on op.CustomerId = CU.CustomerId $strWhere GROUP BY CU.CustomerId Order BY TotalAmount DESC LIMIT 50";

$rsHistory = $objDBCD14->query($qry);

include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">Top Merchants</h3>
				</div>
			</div>
			<?
			
			$USER_ID_BTNS = $userId;
			if($USER_ID_BTNS > 0)
				include 'userbtns.php';
            ?>
			<div class="row">
				<div class="col-md-12">
					<form action="#" class="horizontal-form" method="post" id="frmSrch" name="frmSrch">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_GNRL_BTN_1; ?>
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="collapse"></a>
                                    <a href="javascript:;" class="remove"></a>
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_7; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_8; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label">Email</label><br />
                                                <input class="form-control form-control-inline input-largest" type="text" name="txtEmail" value="<? echo($email);?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                    </div>
                                </div>
                                <div class="form-actions right">
								
									<!--
									<input type="button" <?php //if($IS_DEMO) echo 'disabled="disabled"';?> value="Export Report"  onClick="return exportMoneyOutStatement();" name="btnSubmit" class="btn default" />
									-->
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_GNRL_BTN_1; ?></button>
                                    <input type="hidden" name="userId" id="userId" value="<? echo $userId; ?>" />
		                            <input type="hidden" name="start" id="start" value="0" />
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Top Merchants 
                            </div>
                        </div>
                        <div class="portlet-body">
							<a href="javasript:void(0)" class="btn blue pull-right">Total Balance: $<?php echo roundMe($totalSum); ?></a>
							
							<a href="javasript:void(0)" class="btn blue pull-right" style=" margin-right: 10px; ">Total Fees: $<?php echo roundMe($totalFee); ?></a>
					
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Amount</th>
                                    <th>Fees</th>
                                    <th>Total With Fees</th>
                                    <th width="160">Total Transactions</th>
                                    <th width="160">Phone</th>
                                    <th>Address</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?
									$k = 1;
                                    while($row = $objDBCD14->fetchNextObject($rsHistory))
                                    {	
                                    ?>
                                        <tr>
                                            <td><?php echo $k; ?></td>
                                            <td><?php echo stripslashes($row->FirstName . ' ' . $row->LastName); ?></td>
                                            <td><?php echo stripslashes($row->UserName); ?></td>
                                            <td><?php echo stripslashes($row->TotalAmount ? number_format($row->TotalAmount,2) : 0); ?></td>
                                            <td><?php echo stripslashes($row->TotalFee ? number_format($row->TotalFee,2) : 0); ?></td>

                                            <td><?php echo number_format(($row->TotalAmount + $row->TotalFee) , 2); ?></td>
                                            <td><a target="_blank" href="einvoices.php?frmId=274&fTypeId=7&<?php echo 'txtEmail='.$row->UserName.'&pStatusId=2';?>"><?php echo stripslashes($row->TotalTransactions); ?> Invoices</a></td>
                                            <td><?php echo stripslashes($row->Phone); ?></td>
                                            <td><?php echo stripslashes($row->Address); ?></td>
                                        </tr>
                                <?
									$k++;
                                    }
                                ?>
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>
<? include 'jscomponents.php'; ?>

<script>
	function exportMoneyOutStatement()
	{
		var totalRecords = <? echo $count; ?>;
		
		window.location.href='exportmoneyoutstatementall.php?<? echo trim($txtlqry,'&'); ?>';
	}
</script>