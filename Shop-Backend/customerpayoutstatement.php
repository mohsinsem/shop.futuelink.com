<?php
include 'header.php';
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$strWhere = $dtFrom = $dtTo = $type = '';

if($userId != 0){
	$txtlqry = "&userId=".$userId;
	$strWhere .= " And CustomerId = '".$userId."'";
}

$type = 1;
$invNo = isset($_REQUEST['txtInv']) ? check_input($_REQUEST['txtInv'], $objDBCD14->dbh) : '';
$email = isset($_REQUEST['txtEmail']) ? check_input($_REQUEST['txtEmail'], $objDBCD14->dbh) : '';

if($type == 1){
	$strWhere .= " AND (
        (cs.Description LIKE '%Money out%' OR cs.Description LIKE '%Rebate%')
        AND cs.Description NOT LIKE '%Cancel%'
        AND cs.Comments NOT LIKE '%payment is deducted from your balance%'
        -- AND cs.Comments NOT LIKE '%We rebated%Total credits deducted%'
        AND cs.Comments NOT LIKE '%disputed%'
        AND cs.Comments NOT LIKE '%duplicate%'
    )";
	$txtlqry .= "&type=1";
}
if($invNo != ''){
	$strWhere .= " And  (Description LIKE '%$invNo%' || cs.Comments LIKE '%$invNo%')";
	$txtlqry .= "&invNo=$invNo";
}
if($email!= '')
{
	$strWhere .= " AND ct.UserName LIKE '%$email%'";
	$txtlqry .= "&txtEmail=".$email;
}
if(isset($_REQUEST['txtFromDt']))
{
	$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
	$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
	
	if($dtFrom != '')
	{
			$strWhere .= " And DATE(HistoryDtTm) >= '$dtFrom' ";
			$txtlqry .= "&txtFromDt=$dtFrom";
	}
	if($dtTo != '')
	{
			$strWhere .= " AND DATE(HistoryDtTm) <= '$dtTo'";
			$txtlqry .= "&txtToDt=$dtTo";
	}
	else
	{
		if($dtFrom != '')
		{
			$strWhere .= " AND DATE(HistoryDtTm) >= '$dtFrom'";
			$txtlqry .= "&txtFromDt=$dtFrom";
		}
		if($dtTo!= '')
		{
			$strWhere .= " AND DATE(HistoryDtTm) <= '$dtTo'";
			$txtlqry .= "&txtToDt=$dtTo";
		}
	}
}

$page_name = $_SERVER['PHP_SELF'];
if(!isset($start)){
	$start = 0;
}
if(isset($_REQUEST["start"])){
	$start = $_REQUEST["start"];
}
$eu = ($start - 0);
$limit = 100;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;

$rsHistoryTotal = $objDBCD14->queryUniqueObject("SELECT SUM(Fee) as TotalFee, SUM(REPLACE(Credits, '-', '')) as TotalCredits,ct.UserName, Description, cs.Comments, Credits, CreditsLeft, Fee, DATE(HistoryDtTm) AS HistoryDtTm FROM tbl_gf_customer_statement  cs LEFT JOIN tbl_gf_customers as ct ON cs.CustomerId = ct.CustomerId WHERE cs.CustomerId != '' $strWhere ORDER BY HistoryId DESC");

$totalMoneyOutFee = $rsHistoryTotal->TotalFee;
$totalMoneyOut = $rsHistoryTotal->TotalCredits;

$rsHistory = $objDBCD14->query("SELECT ct.UserName, Description, cs.Comments, Credits, CreditsLeft, Fee, DATE(HistoryDtTm) AS HistoryDtTm FROM tbl_gf_customer_statement  cs LEFT JOIN tbl_gf_customers as ct ON cs.CustomerId = ct.CustomerId WHERE cs.CustomerId != '' $strWhere ORDER BY HistoryId DESC limit $eu, $limit");

$count = $objDBCD14->numRows($rsHistory);
include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">Withdrawals Reports</h3>
				</div>
				<div class="col-md-2" style="text-align:right;">
                    <a href="customers.php?frmId=26&fTypeId=5" class="btn btn default"><span class="fa fa-angle-double-left"></span> Back To List</a>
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
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_7; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_8; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Invoice#'; ?></label><br />
                                                <input class="form-control form-control-inline input-largest" type="text" name="txtInv" value="<? echo($invNo);?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-3">
                                            <div class="form-group">
												<label class="control-label">Email</label><br />
												<input class="form-control form-control-inline input-largest" type="text" name="txtEmail" value="<? echo($email);?>" />
											</div>
                                        </div>
                                        <!--/span-->
                                    </div>
                                </div>
                                <div class="form-actions right">
								
									<input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="Export Payout Report"  onClick="return exportMoneyOutStatement();" name="btnSubmit" class="btn yellow" />
									
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_GNRL_BTN_1; ?></button>
                                    <input type="hidden" name="userId" id="userId" value="<? echo $userId; ?>" />
		                            <input type="hidden" name="start" id="start" value="0" />
                                </div>
                            </div>
                        </div>
                    </form>
					<?
                    if($count != 0)
                    {
						$row = $objDBCD14->queryUniqueObject("SELECT COUNT(cs.HistoryId) as TotalRecs FROM tbl_gf_customer_statement  cs LEFT JOIN tbl_gf_customers as ct ON cs.CustomerId = ct.CustomerId WHERE cs.CustomerId != '' $strWhere");
						$totalRows = $row->TotalRecs;
						if($totalRows > $limit)
							doPages_DropDown($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, 'frmSrch');
							//doPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
                    }
                    ?>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Customers Withdrawals Reports
                            </div>
                        </div>
                        <div class="portlet-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th><?php echo 'User Name'; ?></th>
                                    <th><?php echo $BE_CR_2; ?></th>
                                    <th><?php echo $BE_USR_10; ?></th>
                                    <th nowrap><?php echo $BE_CR_1; ?></th>
                                    <th><?php echo 'Fee'; ?></th>
                                    <th><?php echo $BE_CODE_7; ?></th>
                                    <th style=" width: 450px; "><?php echo $BE_GNRL; ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?
                                if($count != 0)
                                {
                                    while($row = $objDBCD14->fetchNextObject($rsHistory))
                                    {	
                                    ?>
                                        <tr>
                                            <td><?php echo stripslashes($row->UserName);?></td>
                                            <td><div class="success"></div>
												<? echo stripslashes($row->Description);?>
                                            </td>
                                            <td><?php echo $row->Credits >= 1 ? number_format($row->Credits, 2, '.', '') : $row->Credits;?></td>
                                            <td><?php echo $row->CreditsLeft >= 1 ? number_format($row->CreditsLeft, 2, '.', '') : $row->CreditsLeft;?></td>
                                            <td><?php echo $row->Fee >= 1 ? number_format($row->Fee, 2, '.', '') : $row->Fee;?></td>
                                            <td><?php echo convertDate($row->HistoryDtTm);?></td>
                                            <td><?php echo stripslashes($row->Comments);?></td>
                                        </tr>
                                <?
                                    }
									echo '
									<tr>
										<td></td>
										<td></td>
										<td style=" background: #dddddd; font-weight: 800; ">Total: '.number_format($totalMoneyOut,2).'</td>
										<td></td>
										<td style=" background: #dddddd; font-weight: 800; ">Total Fee: '.$totalMoneyOutFee.'</td>
										<td></td>
										<td></td>
									   
									</tr>';	
                                }
                                else
                                    echo "<tr><td colspan='8'>$BE_GNRL_9</td></tr>";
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
		window.location.href='exportpayoutstatement.php?<? echo trim($txtlqry,'&'); ?>';
	}
</script>