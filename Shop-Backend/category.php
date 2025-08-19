<?php
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$fs = isset($_REQUEST['fs']) ? check_input($_REQUEST['fs'], $objDBCD14->dbh) : 0;
$iFrm = isset($_REQUEST['iFrm']) ? $_REQUEST['iFrm'] : 0;

$category = '';
$disable = 0;
$isMerchantPanelOnly = 0;
$tblName = 'tbl_gf_category';
$message = '';
$htmlTitle = '';
$seoName = '';
$metaDesc = '';
$metaKW = '';
$desc = '';
//$iFrm = 2;
/* if(isset($_REQUEST['fTypeId']) && $_REQUEST['fTypeId'] == 25){
	$isMerchantPanelOnly = 1;
	$iFrm = 4;
}
 */
if($iFrm == '1')
	$tblName = 'tbl_gf_log_package_category';
else if($iFrm == '2')
	$tblName = 'tbl_gf_category';
else if($iFrm == '3')
	$tblName = 'tbl_gf_home_ecategory';

if (isset($_POST['txtCategory']))
{
	$category = check_input($_POST['txtCategory'], $objDBCD14->dbh);

	$query = "SELECT CategoryId FROM $tblName WHERE Category = '$category'";
	if($id > 0)
		$query .= " AND CategoryId <> ".$id;
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->CategoryId) && $row->CategoryId != '')
		$message = "'" .$category . "' $BE_GNRL_10"; 
	else
	{
		
		$disable = isset($_POST['disable']) ? 1 : 0;
		$isMerchantPanelOnly = isset($_POST['isMerchantPanelOnly']) ? 1 : 0;
		$seoName = check_input($_REQUEST['txtSEOName'], $objDBCD14->dbh);
		$metaDesc = check_input($_REQUEST['txtMetaTags'], $objDBCD14->dbh);
		$metaKW = check_input($_REQUEST['txtMetaKW'], $objDBCD14->dbh);
		$htmlTitle = check_input($_REQUEST['txtHTMLTitle'], $objDBCD14->dbh);
		$existingImage = check_input($_POST['existingImage'], $objDBCD14->dbh);
		$desc = check_input($_POST['txtDesc'], $objDBCD14->dbh, 1);
		
		require('include/php/filemanager.php');
		$filemanager = new FileManager();
		$fileExt = $filemanager->getFileExtension("txtImage");
		
		if($fileExt == '.JPG' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.png' || $fileExt == '.PNG'  || $fileExt == '.gif' || $fileExt == '')
		{
			
			if($id == 0)
			{
				$col1 = '';
				$col2 = '';
				if($iFrm == '0')
				{
					//$col1 = ", SL3BF";
					//$col2 = ", '$fs'";
				}
				
				
				$objDBCD14->execute("INSERT INTO $tblName (Category, DisableCategory, SEOURLName, MetaTags, MetaKW, Description, HTMLTitle, Picture ,IsMerchantPanelOnly) 
				VALUES ('$category', $disable, '$seoName', '$metaDesc', '$metaKW', '$desc', '$htmlTitle', '$file', '$isMerchantPanelOnly')");
				
				if ($filemanager->getFileName('txtImage') != '')
				{
					$id = $objDBCD14->lastInsertedId();
					$file =	'categories/'.$id.$fileExt;
				}		
				$message =  $BE_GNRL_11;
				$category = '';
				$metaDesc = '';
				$metaKW = '';
				$htmlTitle = '';
				$desc = '';
				$seoName = '';
			}
			else
			{
				if ($filemanager->getFileName('txtImage') != '')
					$file =	'categories/'.$id.$fileExt;
				
				$col = '';
					//$col = ", SL3BF = '$fs'";
				$query = "UPDATE $tblName SET Category = '$category', MetaKW = '$metaKW', SEOURLName = '$seoName', MetaTags = '$metaDesc', 
							MetaTags = '$metaDesc', HTMLTitle = '$htmlTitle', Description = '$desc', DisableCategory = '$disable', IsMerchantPanelOnly = '$isMerchantPanelOnly' $col
							WHERE CategoryId = $id";
				$message = $BE_GNRL_11;
			}
			
			if($file != '')
			{
				$objDBCD14->execute("UPDATE $tblName SET Picture = '$file' WHERE CategoryId = '$id'");
			}
			
			if ($filemanager->getFileName('txtImage') != '')
			{
				if($existingImage != '')
					@unlink("../$existingImage");
				$filemanager->uploadAs('txtImage', "../$UPLOAD_FOLDER$THEME/$file");
			}
			
			
			$objDBCD14->execute($query);
		}
		else
			$message = $BE_LBL_572;
	}
}

if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_category WHERE CategoryId = '$id'");
	if (isset($row->Category))
	{
		$category = stripslashes($row->Category);

		$disable = $row->DisableCategory;
		$htmlTitle = stripslashes($row->HTMLTitle);
		$metaDesc = stripslashes($row->MetaTags);
		$metaKW = stripslashes($row->MetaKW);
		$desc = stripslashes($row->Description);
		$seoName = $row->SEOURLName;
		//$fs = $row->SL3BF;
		$existingImage = $row->Picture;
		$isMerchantPanelOnly = $row->IsMerchantPanelOnly;
	}
}
if(isset($_REQUEST['rmv']) && $_REQUEST['rmv'] != '')
{
	@unlink("../$UPLOAD_FOLDER$THEME/".$_REQUEST['rmv']);
	$objDBCD14->execute("UPDATE tbl_gf_category SET Picture = '' WHERE CategoryId = '$id'");
	$message = 'Picture has been removed successfully!';
}

include 'bckdmenu.php'; ?>
			<? 
		
			if($iFrm == '1')
				include 'serverservices_header.php';
			else if($iFrm == '0')
				include 'services_header.php';
			
			?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo $BE_CAT_1; ?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>';
					 if($existingImage != '')
						echo '<p align="center" valign="middle"><img style="width: 200px;"  src="../'.$UPLOAD_FOLDER.$THEME.'/'.$existingImage.'" /></p>';
					
					?>
					
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i><? echo $BE_CAT_1; ?>
                            </div>
							<div class="actions">
								<a href="categories.php?iFrm=<? echo $iFrm; ?>&frmId=<? echo $_REQUEST['frmId']; ?>&fTypeId=<? echo $_REQUEST['fTypeId']; ?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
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
                                        <label class="col-md-3 control-label"><? echo $BE_CAT_1; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Category" maxlength="50" name="txtCategory" id="txtCategory" value="<?php echo($category);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_LBL_212; ?>:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter HTML Title" maxlength="100" name="txtHTMLTitle" id="txtHTMLTitle" value="<? echo($htmlTitle);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_LBL_213; ?>:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter SEO Name" maxlength="100" name="txtSEOName" id="txtSEOName" value="<? echo($seoName);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_MR_38; ?>:</label>
                                        <div class="col-md-4">
                                            <textarea class="form-control" rows="3" id="txtMetaTags" name="txtMetaTags"><? echo $metaDesc; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_LBL_214; ?>:</label>
                                        <div class="col-md-4">
                                            <textarea class="form-control" rows="3" id="txtMetaKW" name="txtMetaKW"><? echo $metaKW; ?></textarea>
                                        </div>
                                    </div>
									<div class="form-group">
										<label for="txtImage" class="col-md-3 control-label"><? echo $BE_LBL_203; ?>:</label>
										<div class="col-md-4">
											<input type="file" id="txtImage" name="txtImage">
											<p class="help-block">
												.jpg, .gif, .png
											</p>
										</div>
										<!--<a href="imggallery.php" class="fancybox fancybox.ajax btn yellow" title="Choose from Current Uploaded Pictures">Choose from Gallery</a>-->
									</div>
									<?
									if($existingImage != '')
									{ ?>
										<div class="form-group">
											<label class="col-md-3 control-label">&nbsp;</label>
											<div class="col-md-4">
												<a href="category.php?id=<? echo $id;?>&rmv=<? echo $existingImage?>" style="text-decoration:underline;"><strong>CLICK HERE TO REMOVE CURRENT PICTURE</strong></a>
											</div>
										</div>
										
									<?
									}
									?>
									
                                    <div class="form-group">
                                        <label class="control-label col-md-3"><? echo $BE_LBL_105; ?>:</label>
                                        <div class="col-md-9">
                                            <textarea class="ckeditor form-control" name="txtDesc" rows="6"><? echo $desc; ?></textarea>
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
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo 'Show on Merchant Panel'; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="isMerchantPanelOnly" id="isMerchantPanelOnly" <?php echo $isMerchantPanelOnly == 1 ? 'checked' : '';?> class="toggle"/>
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