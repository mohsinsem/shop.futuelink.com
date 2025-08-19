<?php
include 'header.php';
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$strWhere = $dtFrom = $dtTo = $type = $email = '';
$txtlqry = "&userId=".$userId;

$type = 1;

$strWhere .= " WHERE HistoryId > 0 ";
$txtlqry .= "&type=1";

$email = isset($_REQUEST['txtEmail']) ? check_input($_REQUEST['txtEmail'], $objDBCD14->dbh) : '';

if($_REQUEST['txtEmail'] != '')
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

    $rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId, FirstName, LastName, UserName from tbl_gf_customers WHERE UserName = '$email'");

    $strWhere .= " AND CustomerId = '$rowUser->CustomerId'";
    $qry = "SELECT 
    SUM(CASE WHEN Description LIKE '%Add funds%' THEN Credits ELSE 0 END) AS total_add_funds,
    SUM(CASE WHEN Description LIKE '%Rebate%' THEN Credits ELSE 0 END) AS total_rebate
    FROM tbl_gf_customer_statement $strWhere";
   
    $row = $objDBCD14->queryUniqueObject($qry);

    // get last date last record, Credit left. It will be suppose to be opening balance.
    $rowOpeningBalance = $objDBCD14->queryUniqueObject("SELECT HistoryId, CreditsLeft from tbl_gf_customer_statement WHERE CustomerId = '$rowUser->CustomerId' AND DATE(HistoryDtTm) = '$dtFrom'");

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
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" autocomplete="off" required />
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
                                    <th>Email</th>
                                    <th>Opening Balance</th>
                                    <th>Credit Amount</th>
                                    <th>Rebate Amount</th>
                                    <th width="160">Closing Balance</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <? if($row){ ?>
                                        <tr>
                                            <td><?php echo stripslashes($rowUser->FirstName . ' ' . $rowUser->LastName); ?></td>
                                            <td><?php echo stripslashes($rowUser->UserName); ?></td>

                                            <td> <span class="badge badge-info"><b> <?php echo stripslashes($rowOpeningBalance->CreditsLeft ? number_format($rowOpeningBalance->CreditsLeft,2) : 0); ?> </span> </b></td>
                                            
                                            <td> <span class="badge badge-success"><b> <?php echo stripslashes($row->total_add_funds ? number_format($row->total_add_funds,2) : 0); ?> </span> </b></td>

                                            <td>  <span class="badge badge-danger"><b>  <?php echo stripslashes($row->total_rebate ? number_format($row->total_rebate,2) : 0); ?> </b> </span> </td>

                                            <td>  <span class="badge badge-warning"><b>  
                                                
                                            <?php echo number_format(($rowOpeningBalance->CreditsLeft + $row->total_add_funds) - $row->total_rebate, 2); ?>
                                         </b> </span> </td>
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