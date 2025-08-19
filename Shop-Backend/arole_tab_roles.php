<?
/*
$rsForms = $objDBCD14->query("SELECT FormId, Form, A.FormTypeId, FormType FROM tbl_gf_forms A, tbl_gf_form_type B WHERE A.FormTypeId = B.FormTypeId 
		ORDER BY FormTypeId, FormType");
$ARR_ROLE_TYPES = array();
$ARR_ROLES = array();
$i = 0;
while($row = $objDBCD14->fetchNextObject($rsForms))
{
	$ARR_ROLE_TYPES[$i][0] = $row->FormTypeId;
	$ARR_ROLE_TYPES[$i][1] = $row->FormType;
	$ARR_ROLES[$i][0] = $row->FormTypeId;
	$ARR_ROLES[$i][1] = $row->FormId;
	$ARR_ROLES[$i][2] = $row->Form;
	$i++;
}
$ARR_ROLE_TYPES_DISTINCT = array_map('unserialize', array_unique(array_map('serialize', $ARR_ROLE_TYPES)));
$totalFormTypes = count($ARR_ROLE_TYPES_DISTINCT);
$totalForms = count($ARR_ROLES);
*/
$count = 0;
$strTypeBsdFrms = '0';

$formTypeId = isset($_POST['formTypeId']) ? check_input($_POST['formTypeId'], $objDBCD14->dbh) : 0;
$ARR_ASGND_FORMS = array();
if(isset($_REQUEST['btnSave']))
{
	$formIds = $_POST['chkForms'];
	$ids = $_POST['typeBsdFrms'];
	$totalForms = count($formIds);
	$str = '';
	for ($j = 0; $j < $totalForms; $j++)
	{
		if($j > 0)
			$str .= ',';
		$str .= "('$id','".check_input($formIds[$j], $objDBCD14->dbh)."')";
	}
	$objDBCD14->execute("DELETE FROM tbl_gf_roles_forms WHERE RoleId = '$id' AND FormId IN ($ids)");
	if($str != '')
		$objDBCD14->execute("INSERT INTO tbl_gf_roles_forms (RoleId, FormId) VALUES ".$str);
	$message = $BE_GNRL_11;
}
if($id > 0)
{
	$rsAssignedForms = $objDBCD14->query("SELECT FormId FROM tbl_gf_roles_forms WHERE RoleId = '$id'");
	while($row = $objDBCD14->fetchNextObject($rsAssignedForms))
	{
		$ARR_ASGND_FORMS[$row->FormId] = $row->FormId;
	}
}
if($formTypeId != '0')
{
	$rsForms = $objDBCD14->query("SELECT FormId, Form, A.FormTypeId, FormType FROM tbl_gf_forms A, tbl_gf_form_type B WHERE A.FormTypeId = B.FormTypeId AND 
		A.FormTypeId = '$formTypeId' AND A.Status = 0 ORDER BY FormTypeId, FormId");
	$count = $objDBCD14->numRows($rsForms);
}
?>
<!--<form class="form-horizontal well" method="post" id="frmAsForms" name="frmAsForms">-->
    <form method="post" name="frm" id="frm" action="adminrole.php?mn=10#tab_1">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label"><? echo $BE_LBL_827; ?></label>
                    <select name="formTypeId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>" onChange="document.getElementById('frm').submit();">
                        <option value="0"><? echo $BE_LBL_623.' '.$BE_LBL_827; ?></option>
                        <? FillCombo($formTypeId, "SELECT FormTypeId AS Id, FormType AS Value FROM tbl_gf_form_type ORDER BY FormTypeId", $objDBCD14); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">&nbsp;</div>
            <input type="hidden" value="<? echo $id; ?>" name="id" />
        </div>
        <!--/row-->
    </form>
    <div class="row">
        <div class="col-md-12">
            <form class="horizontal-form" method="post" id="frm1" name="frm1">
                <div class="portlet box blue">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-reorder"></i><?php echo $BE_LBL_828; ?>
                        </div>
                    </div>
                    <div class="portlet-body">
                        <div class="table-responsive">
                            <? if($count > 0) { ?>
                                <div class="row">
                                    <div class="col-md-6">&nbsp;</div>
                                    <div class="col-md-6">
                                        <div class="form-group" align="right">
                                            <input type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<? echo $BE_LBL_72; ?>" class="btn green" name="btnSave" />
                                        </div>
                                    </div>
                                    <!--/span-->
                                </div>
                                <!--/row-->
                            <? } ?>
                            <table class="table table-striped table-bordered table-advance table-hover">
                            <thead>
                            <tr>
                                <th>Form Type</th>
                                <th>Form</th>
                                <th style="text-align:center" nowrap="nowrap"><input type="checkbox" id="chkSelect" name="chkSelect" onClick="selectAllChxBxs('chkSelect', 'chkForms', <? echo $count; ?>);" value="true"></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?
							if($count != 0)
							{
								$i = 0;
								while($row = $objDBCD14->fetchNextObject($rsForms))
								{
									$checked = '';
									if(isset($ARR_ASGND_FORMS[$row->FormId]))
										$checked = "checked";
									$strTypeBsdFrms .= ', '.$row->FormId;
								?>
									<tr>
										<td class="highlight"><div class="success"></div><a href="javascript:void(0);"><? echo stripslashes($row->FormType);?></a></td>
										<td><? echo stripslashes($row->Form);?></td>
										<td style="text-align:center">
										<input type="checkbox" id="chkForms<? echo $i; ?>" name="chkForms[]" value="<? echo $row->FormId; ?>" <? echo $checked; ?> />
										</td>
									</tr>
							<?
									$i++;
								}
							}
							else
								echo "<tr><td colspan='3'>$BE_GNRL_9</td></tr>";
                            ?>
                                <input type="hidden" value="<? echo $count; ?>" name="totalForms" />
                                <input type="hidden" value="<? echo $id; ?>" name="id" />
	                            <input type="hidden" name="formTypeId" value="<? echo $formTypeId; ?>" />
                                <input type="hidden" value="<? echo $strTypeBsdFrms; ?>" id="typeBsdFrms" name="typeBsdFrms" />
                            </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>    
<!--</form>-->