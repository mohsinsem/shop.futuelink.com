<?php
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$fs = isset($_REQUEST['fs']) ? check_input($_REQUEST['fs'], $objDBCD14->dbh) : 0;
$iFrm = isset($_REQUEST['iFrm']) ? $_REQUEST['iFrm'] : 0;
$categoryId = isset($_REQUEST['categoryId']) ? check_input($_REQUEST['categoryId'], $objDBCD14->dbh) : 0;

$rsCatInfo = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_category WHERE CategoryId = '$categoryId'");
$category = '';
$disable  = $isShowHome = 0;
$tblName = 'tbl_gf_category_brands';
$message = '';
$desc = '';


if (isset($_POST['txtBrand']))
{
	$brandname = check_input($_POST['txtBrand'], $objDBCD14->dbh);

	$query = "SELECT BrandId FROM $tblName WHERE BrandName = '$brandname' AND CatId = '$categoryId'";
	if($id > 0)
		$query .= " AND BrandId <> ".$id;
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->BrandId) && $row->BrandId != '')
		$message = "'" .$brandname . "' $BE_GNRL_10"; 
	else
	{
		
		$disable 	= isset($_POST['disable']) ? 1 : 0;
		$isShowHome = isset($_POST['isShowHome']) ? 1 : 0;
		$brandname = check_input($_REQUEST['txtBrand'], $objDBCD14->dbh);
	
		if($id == 0)
		{
			$col1 = '';
			$col2 = '';
			if($iFrm == '0')
			{
				//$col1 = ", SL3BF";
				//$col2 = ", '$fs'";
			}
			
			$objDBCD14->execute("INSERT INTO $tblName (BrandName, IsDisable, CatId, IsShowHome) 
			VALUES ('$brandname', $disable, '$categoryId', '$isShowHome')");
			
			$id = $objDBCD14->lastInsertedId();		
			$message =  $BE_GNRL_11;
			$seoName = '';
		}
		else
		{
			$col = '';
				//$col = ", SL3BF = '$fs'";
			$query = "UPDATE $tblName SET BrandName = '$brandname',IsDisable = '$disable', CatId = '$categoryId', IsShowHome = '$isShowHome' WHERE BrandId = $id";
			$message = $BE_GNRL_11;
		}
		
		$objDBCD14->execute($query);
	}
}

if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_category_brands WHERE BrandId = '$id'");
	if (isset($row->BrandName))
	{
		$brandname = stripslashes($row->BrandName);
		$disable = $row->IsDisable;
		$categoryId = $row->CatId;
		$isShowHome = $row->IsShowHome;
	}
}

include 'bckdmenu.php'; ?>
			
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo $BE_CAT_1; ?> <? echo $rsCatInfo->Category; ?></h3>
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
                                <i class="fa fa-reorder"></i>Brand
                            </div>
							<div class="actions">
								<a href="brands.php?iFrm=<? echo $iFrm; ?>&frmId=<? echo $_REQUEST['frmId']; ?>&fTypeId=<? echo $_REQUEST['fTypeId']; ?>&categoryId=<? echo $_REQUEST['categoryId']; ?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
							</div>
                        </div>
                        <div class="portlet-body form">
                            <form class="form-horizontal" name="frm" method="post" id="frm"  enctype="multipart/form-data">
								<input type="hidden" id="id" name="id" value="<?php echo($id); ?>" />
								<input type="hidden" id="fs" name="fs" value="<?php echo($fs); ?>" />
								<input type="hidden" id="iFrm" name="iFrm" value="<?php echo($iFrm); ?>" />
								
								<!--
								<input type="hidden" name="isMerchantPanelOnly" id="isMerchantPanelOnly" value="<?php echo $isMerchantPanelOnly; ?>"/>
								-->
								
								<div class="form-body">
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo 'Brand Name'; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Brand" maxlength="50" name="txtBrand" id="txtBrand" value="<?php echo($brandname);?>" />
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Show Home:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="isShowHome" id="isShowHome" <?php echo $isShowHome == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>

									
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_GNRL_1; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="disable" id="disable" <?php echo $disable == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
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