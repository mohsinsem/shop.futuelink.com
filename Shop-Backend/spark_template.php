<?php
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$fs = isset($_REQUEST['fs']) ? check_input($_REQUEST['fs'], $objDBCD14->dbh) : 0;
$iFrm = isset($_REQUEST['iFrm']) ? $_REQUEST['iFrm'] : 0;

$name = '';
$disable = 0;
$isMerchantPanelOnly = 0;
$tblName = 'tbl_gf_schedule_emails_templates';
$message = '';
$htmlTitle = '';
$seoName = '';
$metaDesc = '';
$metaKW = '';
$desc = '';

if (isset($_POST['txtTemplateName']))
{
	$name = check_input($_POST['txtTemplateName'], $objDBCD14->dbh);

	$query = "SELECT Id FROM $tblName WHERE Name = '$name'";
	if($id > 0)
		$query .= " AND Id <> ".$id;
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->Id) && $row->Id != '')
		$message = "'" .$name . "' $BE_GNRL_10"; 
	else
	{
		
		$desc = check_input($_POST['txtDesc'], $objDBCD14->dbh, 1);
		if($id == 0)
		{
			$objDBCD14->execute("INSERT INTO $tblName (Name,Description) 
			VALUES ('$name','$desc')");
					
			$message =  $BE_GNRL_11;
			
		}
		else
		{
			$query = "UPDATE $tblName SET Name = '$name', Description = '$desc' WHERE Id = $id";
			$message = $BE_GNRL_11;
		}
		
		$objDBCD14->execute($query);
		
	}
}

if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_schedule_emails_templates WHERE Id = '$id'");
	if (isset($row->Name))
	{
		$name = stripslashes($row->Name);
		$desc = stripslashes($row->Description);

	}
}


include 'bckdmenu.php'; ?>
			
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title">Spark Templates</h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>';
					 
					?>
					
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Spark Templates
                            </div>
							<div class="actions">
								<a href="spark_email.php?iFrm=<? echo $iFrm; ?>&frmId=<? echo $_REQUEST['frmId']; ?>&fTypeId=<? echo $_REQUEST['fTypeId']; ?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
							</div>
                        </div>
                        <div class="portlet-body form">
                            <form class="form-horizontal" name="frm" method="post" id="frm"  enctype="multipart/form-data">
								<input type="hidden" id="id" name="id" value="<?php echo($id); ?>" />
								<input type="hidden" id="fs" name="fs" value="<?php echo($fs); ?>" />
								<input type="hidden" id="iFrm" name="iFrm" value="<?php echo($iFrm); ?>" />
								
								<div class="form-body">
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Template Name:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Template Name" maxlength="50" name="txtTemplateName" id="txtTemplateName" value="<?php echo($name);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-3"><? echo $BE_LBL_105; ?>:</label>
                                        <div class="col-md-9">
                                            <textarea class="form-control ckeditor" name="txtDesc" rows="6"><? echo $desc; ?></textarea>
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="form-actions fluid">
                                    <div class="col-md-offset-3 col-md-9">
                                        <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
                                    </div>
                                </div>
                            </form>
                            <!-- END FORM-->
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
<script type="text/javascript" src="../assets/plugins/ckeditor/ckeditor.js"></script>
<script language="javascript" src="include/js/modules/category.js?v=<?=filemtime('include/js/modules/category.js');?>"></script>