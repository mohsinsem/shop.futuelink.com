<?php
include 'header.php';
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$strWhere = $dtFrom = $dtTo = $type = $txtEmail = '';

if($userId != 0){
	$txtlqry = "&userId=".$userId;
	$strWhere .= " And CustomerId = '".$userId."'";
}

$type = isset($_REQUEST['type']) ? check_input($_REQUEST['type'], $objDBCD14->dbh) : '0';
$invNo = isset($_REQUEST['txtInv']) ? check_input($_REQUEST['txtInv'], $objDBCD14->dbh) : '';
$email = isset($_REQUEST['txtEmail']) ? check_input($_REQUEST['txtEmail'], $objDBCD14->dbh) : '';
$code = isset($_REQUEST['txtCode']) ? check_input($_REQUEST['txtCode'], $objDBCD14->dbh) : '';
$hisId = isset($_REQUEST['txtHistory']) ? check_input($_REQUEST['txtHistory'], $objDBCD14->dbh) : '';

if($type == 1){
	$strWhere .= " And (Description LIKE '%Money out%' || Description LIKE '%Rebate%')";
	$txtlqry .= "&type=1";
}
if($email != ''){
	$strWhere .= " And (Description LIKE '%$email%')";
	$txtlqry .= "&txtEmail=$email";
}
if($code != ''){
	$strWhere .= " And (UniqueCode LIKE '%$code%')";
	$txtlqry .= "&txtCode=$code";
}
if($invNo != ''){
	$strWhere .= " And Description LIKE '%$invNo%'";
	$txtlqry .= "&invNo=$invNo";
}
if($hisId != ''){
	$strWhere .= " And HistoryId = '$hisId'";
	$txtlqry .= "&txtHistory=$hisId";
}
if(isset($_REQUEST['txtFromDt']))
{
	$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
	$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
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


$rsHistory = $objDBCD14->query("SELECT UniqueCode,Description, Comments, Credits, CreditsLeft, Fee, DATE(HistoryDtTm) AS HistoryDtTm FROM tbl_gf_customer_statement WHERE CustomerId != '' $strWhere ORDER BY HistoryId DESC limit $eu, $limit");
$count = $objDBCD14->numRows($rsHistory);
include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">Customer Statement</h3>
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
                                                <label class="control-label"><? echo 'Email'; ?></label><br />
                                                <input class="form-control form-control-inline input-largest" type="text" name="txtEmail" value="<? echo($email);?>" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Invoice#'; ?></label><br />
                                                <input class="form-control form-control-inline input-largest" type="text" name="txtInv" value="<? echo($invNo);?>" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Transaction ID'; ?></label><br />
                                                <input class="form-control form-control-inline input-largest" type="text" name="txtCode" value="<? echo($code);?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Type'; ?></label><br />
                                                <select class="form-control" name="type">
													<option value="0">All</option>
													<option value="1" <? echo ($type == 1 ? 'selected="selected"' : ''); ?>>Payout</option>
												</select>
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
						$row = $objDBCD14->queryUniqueObject("SELECT COUNT(HistoryId) AS TotalRecs FROM tbl_gf_customer_statement A WHERE CustomerId = $userId $strWhere");
						$totalRows = $row->TotalRecs;
						if($totalRows > $limit)
							doPages_DropDown($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, 'frmSrch');
							//doPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
                    }
                    ?>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Customer Statement
                            </div>
                        </div>
                        <div class="portlet-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th><?php echo $BE_CR_2; ?></th>
                                    <th><?php echo $BE_USR_10; ?></th>
                                    <th nowrap><?php echo $BE_CR_1; ?></th>
                                    <th><?php echo 'Fee'; ?></th>
                                    <th><?php echo $BE_CODE_7; ?></th>
                                    <th><?php echo $BE_GNRL; ?></th>
                                    <th><?php echo 'Transaction ID'; ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?
								$totalMoneyOut = '';
								$totalMoneyOutFee = '';
                                if($count != 0)
                                {
                                    while($row = $objDBCD14->fetchNextObject($rsHistory))
                                    {
										if($type == 1){
											$totalMoneyOut += $row->Credits;
											$totalMoneyOutFee+=$row->Fee;
										}	
                                    ?>
                                        <tr>
                                            <td><div class="success"></div>
												<? echo stripslashes($row->Description);?>
                                            </td>
                                            <td><?php echo $row->Credits >= 1 ? number_format($row->Credits, 2, '.', '') : $row->Credits;?></td>
                                            <td><?php echo $row->CreditsLeft >= 1 ? number_format($row->CreditsLeft, 2, '.', '') : $row->CreditsLeft;?></td>
                                            <td><?php echo $row->Fee >= 1 ? number_format($row->Fee, 2, '.', '') : $row->Fee;?></td>
                                            <td><?php echo convertDate($row->HistoryDtTm);?></td>
                                            <td><?php echo stripslashes($row->Comments);?></td>
                                            <td><?php echo ($row->UniqueCode ? $row->UniqueCode : '-');?></td>
                                        </tr>
                                <?
                                    }
									if($type == 1){
										echo '
										<tr>
											<td></td>
											<td style=" background: #dddddd; font-weight: 800; ">Total: '.$totalMoneyOut.'</td>
											<td></td>
											<td style=" background: #dddddd; font-weight: 800; ">Total Fee: '.$totalMoneyOutFee.'</td>
											<td></td>
											<td></td>
                                           
                                        </tr>';
									}	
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
		
		window.location.href='exportmoneyoutstatement.php?<? echo trim($txtlqry,'&'); ?>';
	}
</script>