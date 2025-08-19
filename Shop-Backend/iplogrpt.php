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
if(isset($_REQUEST['txtIP']))
{
	$dtFrom = check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh);
	$dtTo = check_input($_REQUEST['txtToDt'], $objDBCD14->dbh);
	$ip = trim($_REQUEST['txtIP']);
	if($ip != '')
	{
		$strWhere .= " AND IP LIKE '%".$ip."%'";
		$txtlqry .= "&txtIP=$ip";
	}
	if($dtFrom != '' && $dtTo != '')
	{
		$strWhere .= " And DATE(LoginTime) >= '" . $dtFrom . "' AND DATE(LoginTime) <= '" . $dtTo . "'";
		$txtlqry .= "&txtFromDt=$dtFrom&txtToDt=$dtTo";
	}
	else
	{
		if($dtFrom != '')
		{
			$strWhere .= " AND DATE(LoginTime) >= '" . $dtFrom . "'";
			$txtlqry .= "&txtFromDt=$dtFrom";
		}
		if($dtTo!= '')
		{
			$strWhere .= " AND DATE(LoginTime) <= '" . $dtTo . "'";
			$txtlqry .= "&txtToDt=$dtTo";
		}
	}
}
$rsCats = $objDBCD14->query("SELECT Id, IP, LoginTime, LogoutTime, InActiveTime, FirstName,LastName FROM tbl_gf_admin_login_log LEFT JOIN tbl_gf_admin on tbl_gf_admin_login_log.AdminId = tbl_gf_admin.AdminId WHERE (1) ".$strWhere." ORDER BY Id DESC LIMIT $eu, $limit");
$count = $objDBCD14->numRows($rsCats);

include 'bckdmenu.php'; ?>
			<!-- BEGIN PAGE HEADER-->
			<div class="row">
				<div class="col-md-12">
					<!-- BEGIN PAGE TITLE & BREADCRUMB-->
					<h3 class="page-title"><? echo $BE_LBL_42; ?></h3>
				</div>
			</div>
			<!-- END PAGE HEADER-->
			<!-- BEGIN PAGE CONTENT-->
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<form action="#" class="horizontal-form" method="post">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_GNRL_BTN_1; ?>
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="expand"></a>
                                </div>
                            </div>
                            <div class="portlet-body form display-hide">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_7; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_8; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">IP</label>
                                                <input type="text" name="txtIP" value="<? echo($ip);?>" class="form-control">
                                            </div>
                                        </div>
                                        <!--/span-->
                                    </div>
                                    <!--/row-->
                                    
                                </div>
                                <div class="form-actions right">
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_GNRL_BTN_1; ?></button>
                                </div>
                            </div>
                        </div>
                    </form>
					<?
                    if($count != 0)
                    {
						$row = $objDBCD14->queryUniqueObject("SELECT COUNT(Id) AS TotalRecs FROM tbl_gf_admin_login_log WHERE (1) ".$strWhere);
						$totalRows = $row->TotalRecs;
						
						if($totalRows > $limit)
							doPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
                    }
                    ?>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i><? echo $BE_LBL_42; ?>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th><?php echo $BE_LBL_43; ?></th>
                                    <th><?php echo 'User Name'; ?></th>
                                    <th><?php echo $BE_LBL_44; ?></th>
                                    <th><?php echo $BE_LBL_45; ?></th>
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
                                            <td class="highlight"><div class="success"></div><a href="javascript:void(0);"><? echo($row->IP);?></a></td>
                                            <td><? echo $row->FirstName . ' ' . $row->LastName;?></td>
                                            <td><? echo $row->LoginTime;?></td>
                                            <td><? echo $row->LogoutTime;?></td>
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