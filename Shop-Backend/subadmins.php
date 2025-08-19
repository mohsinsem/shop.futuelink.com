<?
include 'header.php';
$strWhere = '';
$fName = '';
$lName = '';
$uName = '';
$message = '';
$roleId = 0;
$del = isset($_REQUEST['del']) ? 1 : 0;
if($del == '1' && !$IS_DEMO)
{
	$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
	if ($id > 0 && $id != '1')
	{
		$objDBCD14->execute("DELETE FROM tbl_gf_admin WHERE AdminId = '$id'");
		$message = $BE_GNRL_12;
	}
}
if(isset($_POST['btnSubmit']) && isset($_SESSION['PMNT_WB_BckId']))
{
	$adminIds = isset($_POST['chkAdmins']) ? $_POST['chkAdmins'] : 0;
	$selectedAdmins = '0';
	if(is_array($adminIds))
		$selectedAdmins = implode(",", $adminIds);
	$allAdminIds = isset($_POST['strAdminIds']) ? check_input($_POST['strAdminIds'], $objDBCD14->dbh) : 0;
	if($allAdminIds != '0')
	{
		$objDBCD14->execute("UPDATE tbl_gf_admin SET DisableAdmin = 0 WHERE AdminId IN ($allAdminIds)");
		$objDBCD14->execute("UPDATE tbl_gf_admin SET DisableAdmin = 1 WHERE AdminId IN ($selectedAdmins)");
	}
	$message = $BE_GNRL_11;	
}
if(isset($_REQUEST['txtFName']) && $_REQUEST['txtFName'] != '')
{
	$fName = trim(check_input($_REQUEST['txtFName'], $objDBCD14->dbh));
	if($fName != '')
	{
		$strWhere .= " AND FirstName LIKE '%".$fName."%'";
	}
}
if(isset($_REQUEST['txtLName']) && $_REQUEST['txtLName'] != '')
{
	$lName = trim(check_input($_REQUEST['txtLName'], $objDBCD14->dbh));
	if($lName != '')
	{
		$strWhere .= " AND LastName LIKE '%".$lName."%'";
	}
}
if(isset($_REQUEST['txtUName']) && $_REQUEST['txtUName'] != '')
{
	$uName = trim(check_input($_REQUEST['txtUName'], $objDBCD14->dbh));
	if($uName != '')
	{
		$strWhere .= " AND AdminUserName LIKE '%".$uName."%'";
	}
}
if(isset($_REQUEST['roleId']) && $_REQUEST['roleId'] != '0')
{
	$roleId = check_input($_REQUEST['roleId'], $objDBCD14->dbh);
	$strWhere .= " AND A.RoleId = '$roleId'";
}
$rsAdmins = $objDBCD14->query("SELECT AdminId, AdminUserName, CONCAT(FirstName, ' ', LastName) AS Name, Phone, DisableAdmin, Role FROM tbl_gf_admin A LEFT JOIN tbl_gf_roles B 
				ON (A.RoleId = B.RoleId) $strWhere ORDER BY AdminUserName");
$count = $objDBCD14->numRows($rsAdmins);
include 'bckdmenu.php'; ?>
			<!-- BEGIN PAGE HEADER-->
			<div class="row">
				<div class="col-md-12">
					<!-- BEGIN PAGE TITLE & BREADCRUMB-->
					<h3 class="page-title"><? echo $BE_LBL_634; ?></h3>
				</div>
			</div>
			<!-- END PAGE HEADER-->
			<!-- BEGIN PAGE CONTENT-->
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<form action="users.php" class="horizontal-form" method="post" id="frm" name="frm">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_GNRL_BTN_1.' '.$BE_LBL_634; ?>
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
                                                <label class="control-label"><? echo $BE_USR_4; ?></label>
                                                <input type="text" placeholder="Enter First Name" name="txtFName" value="<? echo($fName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_5; ?></label>
                                                <input type="text" name="txtLName" placeholder="Enter Last Name" value="<? echo($lName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <!--/span-->
                                    </div>
                                    <!--/row-->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_1; ?></label>
                                                <input type="text" name="txtUName" placeholder="Enter Username" value="<? echo($uName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_636; ?></label>
                                                <select name="roleId" class="form-control select2me">
                                                    <option value="0"><? echo $BE_LBL_623.' '.$BE_LBL_636; ?></option>
                                                    <? FillCombo($roleId, 'SELECT RoleId AS Id, Role AS Value FROM tbl_gf_roles ORDER BY Role', $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions right">
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_GNRL_BTN_1; ?></button>
                                </div>
                            </div>
                        </div>
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_LBL_634; ?>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th><? echo $BE_USR_1; ?></th>
                                        <th><? echo $BE_USR_9; ?></th>
                                        <th><? echo $BE_LBL_636; ?></th>
                                        <th><? echo $BE_USR_6; ?></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
                                    if($count != 0)
                                    {
										$i = 0;
										$strAdminIds = '0';
                                        while($row = $objDBCD14->fetchNextObject($rsAdmins))
                                        {
											$strAdminIds .= ','.$row->AdminId;
											$fontColor = '';
											if($row->DisableAdmin == '1')
												$fontColor = ' style="color:grey;"';
                                        ?>
                                            <tr>
                                                <td class="highlight"><div class="success"></div><a href="subadmin.php?id=<? echo $row->AdminId; ?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>"><? echo stripslashes($row->AdminUserName);?></a></td>
                                                <td><? echo stripslashes($row->Name);?></td>
                                                <td><? echo $row->Role == '' ? '-' : stripslashes($row->Role); ?></td>
                                                <td><? echo $row->Phone == '' ? '-' : stripslashes($row->Phone); ?></td>
                                                <td style="text-align:center" valign="middle">
                                                    <a href="subadmin.php?id=<? echo($row->AdminId);?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-pencil"></i> </a></td>
                                                <td style="text-align:center" valign="middle">
                                                	<? if($row->AdminId != '1') { ?>
	                                                    <a href="subadmins.php?del=1&id=<?php echo($row->AdminId); ?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" onclick="return confirm('<?php echo $BE_LBL_32; ?>')"><i class="fa fa-trash-o"></i></a>
                                                        <? } else echo '-';?>
                                                </td> 
												<td style="text-align:center" valign="middle">
                                                	<? if($row->AdminId != '1') { ?>
	                                                    <!--
                                                        <a class="label label-info" href="commissionssrpt.php?id=<?php echo($row->AdminId); ?>">
															Commission
														</a>
                                                        -->
                                                        <? } else// echo '-';?>

                                                        <a class="" href="telegram.php?id=<?php echo($row->AdminId); ?>" title="Telegram Notifications">
															<img style=" width: 40px; border-radius: 50%; " src="../template1/img/telegram_logo.png"></img>
														</a>
                                                </td>

                                            </tr>
                                    <?
                                            $i++;
                                        }
                                    }
                                    else
                                        echo "<tr><td colspan='9'>$BE_GNRL_9</td></tr>";
                                    if(isset($_REQUEST['du']) && $_REQUEST['du'] == '1')
										echo '<input type="hidden" name="du" value="1" />';
                                    ?>
                                        <input type="hidden" value="<? echo $strAdminIds; ?>" name="strAdminIds" />
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
				</div>
			</div>
			<!-- END PAGE CONTENT-->
		</div>
	</div>
	<!-- END CONTENT -->
</div>
<!-- END CONTAINER -->
<? include 'footer.php'; ?>