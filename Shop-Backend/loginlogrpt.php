<?php
include 'header.php';
$strWhere = '';
$dtFrom = '';
$dtTo = '';
$ip = '';
$txtlqry = '';
$sqlwhere = '';
$page_name = $_SERVER['PHP_SELF'];

if(!isset($start))
	$start = 0;

if(isset($_REQUEST["start"]))
	$start = $_REQUEST["start"];

$eu = ($start - 0);
$limit = 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;
$message = '';
$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
if(isset($_REQUEST['txtFromDt']))
{
	$dtFrom = check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh);
	$dtTo = check_input($_REQUEST['txtToDt'], $objDBCD14->dbh);
	if($dtFrom != '')
    {
        $strWhere .= " AND DATE(start_time) >= '" . $dtFrom . "'";
        $txtlqry .= "&txtFromDt=$dtFrom";
    }
    if($dtTo!= '')
    {
        $strWhere .= " AND DATE(end_time) <= '" . $dtTo . "'";
        $txtlqry .= "&txtToDt=$dtTo";
    }
}
//$rsCats = $objDBCD14->query("SELECT Id, IP, LoginTime, LogoutTime, InActiveTime, FirstName,LastName FROM tbl_gf_admin_login_log LEFT JOIN tbl_gf_admin on tbl_gf_admin_login_log.AdminId = tbl_gf_admin.AdminId WHERE (1) ".$strWhere." ORDER BY Id DESC LIMIT $eu, $limit");

/* $rsCats = $objDBCD14->query("SELECT lg. AdminId,FirstName, LastName, AdminUserName, LoginTime ,LogoutTime, SUM(TIMESTAMPDIFF(MINUTE, LoginTime, LogoutTime)) AS MinutesLogin , SUM(InActiveTime) as InActiveTime , (SUM(TIMESTAMPDIFF(MINUTE, LoginTime, LogoutTime)) - SUM(InActiveTime)) AS 'TotalTime' FROM tbl_gf_admin_login_log as lg  LEFT JOIN tbl_gf_admin on lg.AdminId = tbl_gf_admin.AdminId WHERE  LogoutTime > 0 AND DATE(LoginTime) >= '2023-07-27 00:00:00'  AND FirstName != '' ".$strWhere." GROUP BY lg.AdminId ORDER BY Id DESC ");
*/


$rsCats = $objDBCD14->query("SELECT ad.AdminId,FirstName, LastName, AdminUserName, SUM(total_time) AS 'TotalTime' FROM time_track as lg 
LEFT JOIN tbl_gf_admin as ad on lg.user_id = ad.AdminId WHERE FirstName != '' ".$strWhere." GROUP BY lg.user_id ORDER BY id DESC ");

$count = $objDBCD14->numRows($rsCats);

include 'bckdmenu.php'; ?>
			<!-- BEGIN PAGE HEADER-->
			<div class="row">
				<div class="col-md-12">
					<!-- BEGIN PAGE TITLE & BREADCRUMB-->
					<h3 class="page-title">Login Hours History </h3>
				</div>
			</div>
			<!-- END PAGE HEADER-->
			<!-- BEGIN PAGE CONTENT-->
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<?
                   
                    ?>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Login Hours Report
                            </div>

                           
                        </div>
                        <div class="portlet-body">

                        <form action="#" class="horizontal-form" method="post">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="control-label"><? echo $BE_PM_7; ?></label><br />
                                    <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" readonly />
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="control-label"><? echo $BE_PM_8; ?></label><br />
                                    <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>" readonly />
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <button style="margin-top: 22px;" type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_GNRL_BTN_1; ?></button>
                            </div>
                            <!--/span-->
                        </div>
                    </form>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th><?php echo 'Name'; ?></th>
                                    <th><?php echo 'Email'; ?></th>
                                    <th>Total Time</th>
                                    <th>Details</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?

                                if($count != 0)
                                {
                                    $i = 0;
                                    while($row = $objDBCD14->fetchNextObject($rsCats))
                                    {
										
                                    ?>
                                        <tr>
                                            <td><? echo $row->FirstName . ' ' . $row->LastName;?></td>
                                            <td><? echo $row->AdminUserName;?></td>
                                            <td><? echo minutesToHoursFormat(round($row->TotalTime));?></td>
                                            <td><a class="btn btn-sm btn-info" href="logdetails.php?id=<?php echo $row->AdminId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId'].$txtlqry?>">Details</a></td>
                                        </tr>
                                <?
                                        $i++;
                                    }
                                }
                                else
                                    echo "<tr><td colspan='5'>$BE_GNRL_9</td></tr>";
                                ?>
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
			<!-- END PAGE CONTENT-->
		</div>
	</div>
	<!-- END CONTENT -->
</div>
<!-- END CONTAINER -->
<?php include 'footer.php'; ?>
<? include 'jscomponents.php'; ?>