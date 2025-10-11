<?php
include 'header.php';
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$strWhere = $dtFrom = $dtTo = $type = $email = '';
$txtlqry = "&userId=".$userId;

$type = 1;

$strWhere .= " WHERE HistoryId > 0 ";
$txtlqry .= "&type=1";

$email = isset($_REQUEST['txtEmail']) ? check_input($_REQUEST['txtEmail'], $objDBCD14->dbh) : '';

$strWhereOrders = $strWhereOpeningBalance = $strWhereClosingBalance = '';
if($_REQUEST['txtEmail'] != '')
{
	$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
	$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
	
	if($dtFrom != '')
	{
		$strWhereOpeningBalance .= " AND DATE(RequestedAt) >= '$dtFrom'";
		$strWhereOrders .= " AND DATE(RequestedAt) >= '$dtFrom'";
		$strWhere .= " AND DATE(HistoryDtTm) >= '$dtFrom'";
		$txtlqry .= "&txtFromDt=$dtFrom";
	}
	if($dtTo!= '')
	{
		$strWhereOrders .= " AND DATE(RequestedAt) <= '$dtTo'";
		$strWhereClosingBalance .= " AND DATE(RequestedAt) <= '$dtTo'";
		$strWhere .= " AND DATE(HistoryDtTm) <= '$dtTo'";
		$txtlqry .= "&txtToDt=$dtTo";
	}

    $rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId, FirstName, LastName, UserName, Balance from tbl_gf_customers WHERE UserName = '$email'");

    $strWhere .= " AND CustomerId = '$rowUser->CustomerId'";

    $strWhereFundsAdd = str_replace('HistoryDtTm','PaymentDtTm',$strWhere);
    $strWhereFundsAdd = str_replace('HistoryId','OrderPaymentId',$strWhereFundsAdd);

    $rowUserP2P = $objDBCD14->queryUniqueObject("SELECT SUM(Credits) as 'TotalAmount' FROM `tbl_gf_customer_statement` $strWhere AND `Description` LIKE '%Money In%'");

    $qryTotal = "SELECT SUM(OrderPrice) as 'TotalAmount', Count(*) as 'totalInvoices' FROM tbl_gf_order_payments $strWhereFundsAdd AND PaymentStatus = 2";
   
    $qryTotalRow = $objDBCD14->queryUniqueObject($qryTotal);

    $qry = "SELECT 
        SUM(
            CASE 
                WHEN Description LIKE '%Add funds%' 
                THEN Credits 
                ELSE 0 
            END
        ) AS total_add_funds,

        SUM(
            CASE 
                WHEN Description LIKE '%Add funds%' 
                THEN Fee 
                ELSE 0 
            END
        ) AS total_add_funds_fee,

        SUM(
            CASE 
                WHEN (Description LIKE '%Rebated Funds%'  OR Description LIKE '%Money out%' OR Comments LIKE '%Rebate%'  OR Comments LIKE '%Rejected Store Order Invoice%' OR Description LIKE '%Rejected Store Order Invoice%') 
                    -- AND Description NOT LIKE '%Cancel%' AND Comments NOT LIKE '%Cancel%'
                    -- AND Comments NOT LIKE '%payment is deducted from your balance%'
                    -- AND Comments NOT LIKE '%We rebated%Total credits deducted%'
                    -- AND Comments NOT LIKE '%disputed%'
                    -- AND Comments NOT LIKE '%duplicate%'
                THEN ABS(Credits) 
                ELSE 0 
            END
        ) AS total_rebate,

        SUM(
            CASE 
                WHEN Description LIKE '%Money out%' 
                THEN Fee 
                ELSE 0 
            END
        ) AS total_money_out_fee

    FROM tbl_gf_customer_statement $strWhere";
   
    $row = $objDBCD14->queryUniqueObject($qry);

    // get last date last record, Credit left. It will be suppose to be opening balance.
    $rowOpeningBalance = $objDBCD14->queryUniqueObject("SELECT HistoryId, CreditsLeft from tbl_gf_customer_statement WHERE CustomerId = '$rowUser->CustomerId' AND DATE(HistoryDtTm) < '$dtFrom' ORDER BY HistoryId DESC"); 

    $rowClosingBalance = $objDBCD14->queryUniqueObject("SELECT HistoryId, CreditsLeft from tbl_gf_customer_statement WHERE CustomerId = '$rowUser->CustomerId' AND DATE(HistoryDtTm) <= '$dtTo' ORDER BY HistoryId DESC"); 
  
    $qryStoreOrdersAmount = "SELECT 
    SUM(oi.Price * oi.Qty) AS total_amount
    FROM 
        tbl_gf_store_order_items oi
    LEFT JOIN tbl_gf_store_services ss ON oi.ServiceId = ss.Id 
    LEFT JOIN tbl_gf_store_orders so ON so.Id = oi.OrderId 
    LEFT JOIN tbl_gf_customers c ON c.CustomerId = so.CustomerId 
    LEFT JOIN tbl_gf_order_payments op ON op.OrderPaymentId = so.InvoiceId 
    LEFT JOIN tbl_gf_store_services_status sss ON oi.Status = sss.Id
    LEFT JOIN tbl_gf_customers ct ON so.CustomerId = ct.CustomerId  
    LEFT JOIN tbl_gf_api ap ON ap.APIId = oi.ItemAPIId  
    WHERE 
    so.StoreId = '".$rowUser->CustomerId."' $strWhereOrders
    AND op.PaymentStatus = 2";

    $qryStoreOrdersAmountStatement = "SELECT SUM( CASE WHEN (Description LIKE '%Add Store Order%') THEN ABS(Credits) ELSE 0 END ) AS total_amount FROM tbl_gf_customer_statement $strWhere";
   
    $rsDataStoreOrders = $objDBCD14->queryUniqueObject($qryStoreOrdersAmountStatement);

    // This is combine for all, add credits, store orders, money in (P2P)
    $rowStatementsAddFunds = $objDBCD14->queryUniqueObject("SELECT Count(*) as 'total_invoices_add_funds', SUM(Credits) as 'total_invoices_sum_add_funds'  FROM `tbl_gf_customer_statement` $strWhere AND (Description LIKE '%Add Funds%')"); 

    $rowStatementsCancelFunds = $objDBCD14->queryUniqueObject("SELECT Count(*) as 'total_invoices_cancel_funds', SUM(Credits) as 'total_invoices_sum_cancel_funds'  FROM `tbl_gf_customer_statement` $strWhere AND (`Description` LIKE '%Rebated Funds%' AND Comments LIKE '%Cancel and payment is deducted%')"); 

   $queryAddFundsDouble = $objDBCD14->query("SELECT Description, COUNT(HistoryId) AS total_count, SUM(DISTINCT Credits) AS unique_amount FROM `tbl_gf_customer_statement` $strWhere  AND Description LIKE '%Add Funds%' GROUP BY Description HAVING COUNT(HistoryId) > 1");

   	$countOtherRebate = $objDBCD14->numRows($queryAddFundsDouble);
    $otherRebateAmount      = 0;
    $otherRebateAmountCount = 0;
	if($countOtherRebate > 0){
		while($row1 = $objDBCD14->fetchNextObject($queryAddFundsDouble)){
            $otherRebateAmount += $row1->unique_amount;
            $otherRebateAmountCount +=1;
        }
    }
}


$cancelCredits = $rowStatementsCancelFunds->total_invoices_sum_cancel_funds;

$rebateOtherDates = $rebateOtherDatesCount = $addOtherDates = $addOtherDatesCount = 0;
// These are those rebate amounts from statements, whose dates rely on different dates.
if(isset($_REQUEST['txtFromDt']) && isset($_REQUEST['txtToDt'])){

    // for rebate
    $qryTotalRebateFunds = $objDBCD14->queryUniqueObject("SELECT GROUP_CONCAT(OrderPaymentId) AS OrderPaymentIds FROM tbl_gf_order_payments $strWhereFundsAdd AND PaymentStatus = 3");

    $searchedIds = $qryTotalRebateFunds->OrderPaymentIds;
    $searchedIds = trim($searchedIds, ',');
    if($searchedIds){
        $rowStatementsRebateOtherDates = $objDBCD14->queryUniqueObject("SELECT Count(*) as 'total_invoices', SUM(Credits) as 'rebate_amount'  FROM `tbl_gf_customer_statement` WHERE CustomerId = '$rowUser->CustomerId' AND (Description LIKE '%Rebated Funds%' AND DATE(HistoryDtTm) NOT BETWEEN '$dtFrom' AND '$dtTo' AND TRIM(REGEXP_SUBSTR(Comments, '[0-9]+')) IN ($searchedIds))"); 

        $rebateOtherDates       = $rowStatementsRebateOtherDates->rebate_amount;
        $rebateOtherDatesCount  = $rowStatementsRebateOtherDates->total_invoices;
    }

    // For add funds
    $qryTotalAddFundsOther = $objDBCD14->queryUniqueObject("SELECT GROUP_CONCAT(OrderPaymentId) AS OrderPaymentIds FROM tbl_gf_order_payments $strWhereFundsAdd AND PaymentStatus = 2");

    $searchedIds = $qryTotalAddFundsOther->OrderPaymentIds;
    $searchedIds = trim($searchedIds, ',');

    if($searchedIds){

        $rowStatementsAddFundsOtherDates = $objDBCD14->queryUniqueObject("SELECT Count(*) as 'total_invoices', SUM(Credits) as 'add_amount'  FROM `tbl_gf_customer_statement` WHERE CustomerId = '$rowUser->CustomerId' AND (Description LIKE '%Add Funds%' AND DATE(HistoryDtTm) NOT BETWEEN '$dtFrom' AND '$dtTo' AND TRIM(REGEXP_SUBSTR(Description, '[0-9]+')) IN ($searchedIds))"); 

        $addOtherDates       = $rowStatementsAddFundsOtherDates->add_amount;
        $addOtherDatesCount  = $rowStatementsAddFundsOtherDates->total_invoices;
    }
}

include 'bckdmenu.php';
?>

<style>
    td .badge {
        font-size: 13px !important;
        height: 22px;
        padding: 5px 10px 5px 11px;
    }
</style>

			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">Balance report</h3>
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
                                                <input class="form-control form-control-in  ne input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" autocomplete="off" required />
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_8; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>"  autocomplete="off" required/>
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
                                <i class="fa fa-reorder"></i>Balance report
                            </div>
                        </div>
                        <div class="portlet-body">
							
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th>Name</th>
                                    <!-- <th>Email</th> -->
                                    <th>Closing Balance</th>
                                    <th>Opening Balance</th>
                                    <th>Credits Summary</th>
                                    <th>Total Credits</th>
                                    <th>Rebate Credits</th>
                                    <th>Cancel Credits</th>
                                    <th width="160">Closing Balance</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <? 
                                    $ARR_KEYS = getDataEncKeys($objDBCD14);
                                    if($row){ 
                                        
                                        $total_rebate_only = $row->total_rebate + $rebateOtherDates;
                                        $row->total_rebate = ($row->total_rebate + $row->total_money_out_fee + $rebateOtherDates);

                                        //$currentBalance   = $rowUser->Balance != '' ? roundMe(decryptFormData($rowUser->Balance, $ARR_KEYS[0], $ARR_KEYS[1])) : 0;

                                        $closingBalanceDate = $rowClosingBalance->CreditsLeft;

                                        $total_add_funds  = $total_credits    = $qryTotalRow->TotalAmount ? (float) $qryTotalRow->TotalAmount : 0;
                                        
                                        $total_add_funds_fee = $row->total_add_funds_fee ? (float) $row->total_add_funds_fee : 0;

                                        $total = $total_credits - $total_add_funds_fee;

                                        // Format for display
                                        $total_add_funds     = number_format($total_credits, 2);
                                        $total_add_funds_fee = number_format($total_add_funds_fee, 2);
                                        $total               = number_format($total, 2);

                                        
                                        // add other dates add funds.
                                        $rowStatementsAddFunds->total_invoices_sum_add_funds = $rowStatementsAddFunds->total_invoices_sum_add_funds + $addOtherDates;

                                        $finalAmount = number_format(($rowStatementsAddFunds->total_invoices_sum_add_funds + $rsDataStoreOrders->total_amount + $rowUserP2P->TotalAmount), 2);
                                        
                                        $finalAmountClosing = str_replace(',', '', $finalAmount) - $row->total_rebate; 

                                        $openingBalanceFinal = stripslashes($rowOpeningBalance->CreditsLeft ? number_format($rowOpeningBalance->CreditsLeft,2) : 0);
                                        ?>
                                        <tr>
                                            <td>
                                                <?php echo stripslashes($rowUser->FirstName . ' ' . $rowUser->LastName); ?>
                                                </br>
                                                <?php echo stripslashes($rowUser->UserName); ?>
                                            </td>
                                            <!-- <td></td> -->
                                            <td><?php echo stripslashes($closingBalanceDate); ?></td>

                                            <td> <span class="badge badge-info"><b> <?php echo $openingBalanceFinal; ?> </span> </b></td>
                                            
                                            <td> 
                                                
                                               Invoices Funds: <span class="text text-success"><b> <?php echo number_format($total_credits, 2); 
                                               
                                               
                                               $total_credits = $total_credits + $rowUserP2P->TotalAmount + $rsDataStoreOrders->total_amount;
                                               ?> </span> </b> </br>

                                               Money In (P2P): <span class="text text-success"><b> <?php echo number_format($rowUserP2P->TotalAmount, 2); ?> </span> </b> </br>

                                               Credits: <span class="text text-success"><b> <?php echo number_format(($total_credits) ,2); ?> </span> </b> </br>

                                            <span class="help-block">Invoices Count:  <?php echo $qryTotalRow->totalInvoices; ?> </span>  
                                            
                                               <hr style="margin: 8px 1px 20px 0">

                                               Statements Add Credits: <span class="text text-success"><b> <?php echo number_format(($rowStatementsAddFunds->total_invoices_sum_add_funds), 2); ?> </span> </b> </br>
                                               
                                               <span class="help-block">Statements Count:  <?php echo $rowStatementsAddFunds->total_invoices_add_funds; ?> </span> </br>

                                               Money In (P2P): <span class="text text-success"><b> <?php echo number_format($rowUserP2P->TotalAmount, 2); ?> </span> </b> </br>

                                               Store Orders: <span class="text text-success"><b> <?php echo number_format($rsDataStoreOrders->total_amount, 2); ?> </span> </b> </br>

                                               <hr style="margin: 8px 1px 20px 0">

                                               Rebate: <span class="text text-danger"><b> <?php echo number_format($total_rebate_only, 2); ?> </span> </b> </br>

                                               Money out: <span class="text text-danger"><b> <?php echo number_format($row->total_money_out_fee, 2); ?> </span> </b> 

                                               <hr style="margin: 8px 1px 20px 0">

                                               Final Credits: <span class="text text-success"><b> <?php echo $finalAmount; ?> </span> </b> </br>

                                               <!-- Invoices funds should match (Final Credits - Cancel Credits) </br>  -->
                                               
                                               <hr style="margin: 8px 1px 20px 0">

                                               <? 
                                                    $ct1 = str_replace(',', '', $finalAmount) - str_replace(',', '', $cancelCredits);
                                                    $ct2 = number_format(str_replace(',', '', $total_credits), 2);

                                                    $diff = $ct1 - $total_credits;
                                                    echo '<b>Final Credits - Cancel Credits:</b> ' . number_format($ct1,2);
                                                    echo '</br>';
                                                    echo '<b>Add Funds Credits:</b> ' . number_format($total_credits, 2);
                                                    echo '</br>';

                                                    if($ct1 == $ct2){
                                                        echo '<span class="alert alert-success" style="display: block; padding: 5px; margin-top: 10px;"><b> All good.</b> </span>';
                                                    }
                                                    else{
                                                        echo '<span class="text text-danger" style="display: block; padding: 5px 0px; margin-top: 10px;"><b>Calculation differences:  '.number_format($diff, 2).'.</b> </span>';


                                                        echo '<hr style="margin: 8px 1px 20px 0">';

                                                        echo '<span class="text text-danger" style="display: block; padding: 5px 0px; margin-top: 0px;"><b>Duplicate Funds Rebate:  '.number_format($otherRebateAmount, 2).'. </br> Invoices ('.$otherRebateAmountCount.') </b> </span>';


                                                        echo '<span class="text text-danger" style="display: block; padding: 5px 0px; margin-top: 0px;"><b>Other Dates Rebate:  '.number_format($rebateOtherDates, 2).'. </br> Invoices ('.$rebateOtherDatesCount.') </b> </span>';

                                                        if (abs((int)$diff - (int)($otherRebateAmount + $rebateOtherDates)) <= 1) {
                                                            echo '<span class="alert alert-success" style="display: block; padding: 5px; margin-top: 10px;">
                                                                    <b>All good.</b>
                                                                </span>'; 
                                                        }
                                                        else{
                                                            echo '<span class="alert alert-danger" style="display: block; padding: 5px; margin-top: 10px;"><b> Final differences:  '.number_format(($diff - $otherRebateAmount), 2).'.</b> </span>';
                                                        }   
                                                    }
                                               ?>
                                            </td>

                                            <td> <span class="badge badge-success"><b> <?php echo number_format(($total_credits + $rsDataStoreOrders->total_amount), 2); ?> </span> </b></td>

                                            <td>  <span class="badge badge-danger"><b>  <?php echo stripslashes($row->total_rebate ? number_format($row->total_rebate,2) : 0); ?> </b> </span> 
                                                    
                                            <span class="help-block">Including money out</span>
                                            </td>

                                            <td>  <span class="badge badge-danger"><b>  <?php echo stripslashes($cancelCredits ? number_format($cancelCredits,2) : 0); ?> </b> </span> </td>

                                            <td>  <span class=""><b>  
                                                
                                            <?php 
                                            if(str_replace(',', '', $openingBalanceFinal) > 0){
                                                $finalAmountClosing+= str_replace(',', '', $openingBalanceFinal);
                                            }
                                            
                                            echo number_format($finalAmountClosing, 2); 
                                            
                                            ?>
                                         </b> </span> 
                                         </br>
                                        
                                        <? 
                                            if(number_format($finalAmountClosing, 2) == number_format($closingBalanceDate, 2)){
                                                echo '<span class="text text-success"><b>Amount is verified.</b></span>';
                                            }
                                            else{
                                                 echo '<span class="text text-danger"><b>Amount is not verified.</b></span>';
                                            }
                                        
                                        ?>
                                        
                                        </td>
                                        </tr>
                                    <? }else{
                                        echo '<tr><td colspan="6"> </td></tr>';
                                    } ?>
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