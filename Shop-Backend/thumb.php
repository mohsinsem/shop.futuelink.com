<?

include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$type = 1;
$newsTitle = '';
$news = '&nbsp;';
$shortDesc = '';
$url = '';
$disableNews = 0;
$existingImage = '';
$message = '';
if (isset($_POST['existingImage']))
{
	$newsTitle = check_input($_POST['txtTitle'], $objDBCD14->dbh);
	require('include/php/filemanager.php');
	$filemanager = new FileManager();
	$fileExt = $filemanager->getFileExtension("txtImage");
	if($fileExt == '.png' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.gif' || $fileExt == '')
	{
		$file = '';
		$url = check_input($_POST['txtUrl'], $objDBCD14->dbh);
		$newsTitle = check_input($_POST['txtTitle'], $objDBCD14->dbh);
		$shortDesc = check_input($_POST['txtShortDesc'], $objDBCD14->dbh);
		$existingImage = check_input($_POST['existingImage'], $objDBCD14->dbh);
		$disableNews = isset($_POST['chkDisableNews']) ? 1 : 0;
		$type = $_POST['chkType'];
		
		if($id == 0)
		{
			$objDBCD14->execute("INSERT INTO general_home_images (Title, ShortDesc, IsDisable, Type, Url) VALUES ('$newsTitle', '$shortDesc', '$disableNews', '$type', '$url')");
			$id = $objDBCD14->lastInsertedId();
			if ($filemanager->getFileName('txtImage') != '')
				$file =	$id.$filemanager->getFileExtension("txtImage");
		}			
		else
		{
			if ($filemanager->getFileName('txtImage') != '')
				$file =	$id.$filemanager->getFileExtension("txtImage");
			
			if($id == 1 || $id == 2){
				$type = 0;
			}
			$objDBCD14->execute("UPDATE general_home_images SET Title = '$newsTitle', ShortDesc = '$shortDesc', IsDisable = '$disableNews',
				Type = '$type', Url = '$url'WHERE Id = '$id'");
		}
		if($file != '')
		{
			$objDBCD14->execute("UPDATE general_home_images SET Thumb = '$file' WHERE Id = '$id'");
		}
		if ($filemanager->getFileName('txtImage') != '')
		{
			if($existingImage != '')
				@unlink("../$UPLOAD_FOLDER$THEME/thumbs/$existingImage");
			$filemanager->uploadAs('txtImage', "../$UPLOAD_FOLDER$THEME/thumbs/$file");
		}
		$message = $BE_GNRL_11;
	}
	else
	{
		$message = $BE_LBL_572;			
	}
}
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM general_home_images WHERE Id = '$id'");
	if (isset($row->Title) && $row->Title != '')
	{
		$newsTitle = stripslashes($row->Title);
		$shortDesc = stripslashes($row->ShortDesc);
		if($row->Thumb != '')
			$existingImage = "$UPLOAD_FOLDER$THEME/thumbs/".$row->Thumb;
		$url = $row->Url;
		$disableNews = $row->IsDisable;
		$type = $row->Type;
	}
}
include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title">New Thumb</h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<? if($existingImage != '') { ?>
                        <p align="center" valign="middle"><img width="150" src="../<? echo $existingImage ?>" /></p>
                    <? } ?>				 
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i><? echo $BE_MENU_NEWS; ?>
                            </div>
                            <div class="actions">
                                <a href="home_thumb_images.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>&type=<? echo $type;?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            <form action="thumb.php" class="form-horizontal" name="frm" method="post" id="frm" enctype="multipart/form-data">
                                <input type="hidden" id="id" name="id" value="<?php echo($id); ?>">
                                <input type="hidden" id="existingImage" name="existingImage" value="<?php echo $existingImage; ?>">
								<div class="form-body">
                                    
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Title:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Title" maxlength="100" name="txtTitle" id="txtTitle1" value="<? echo($newsTitle);?>"  />
                                        </div>
                                    </div>
									<? if($id > 2){ ?> 
                                    <div class="form-group">
										<label class="col-md-3 control-label">Show on Home Page:</label>
										<div class="col-md-9 radio-list">
											<label class="radio-inline">
											<input type="radio" name="chkType" value="1" <?php if($type == '1' || $type == '') echo 'checked'; ?>  />Top</label>
											<label class="radio-inline">
											<input type="radio" name="chkType" value="2" <?php if($type == '2') echo 'checked'; ?> />Bottom </label>
										</div>
									</div>
									<?php } ?>
                                    <div class="form-group">
                                        <label for="txtImage" class="col-md-3 control-label"><? echo $BE_N_3; ?>:</label>
                                        <div class="col-md-9">
                                            <input type="file" id="txtImage" name="txtImage">
											<? if($id > 2){ ?> 
                                            <p class="help-block">
                                                .jpg, .gif, .png
                                                <span class="image-size"><? 	echo '<br />IDEAL Size: Width = 350, Height =242';?></span>
                                            </p>
											<? }else{ ?> 
												<p class="help-block">
                                                .jpg, .gif, .png
													<span class="image-size"><? 	echo '<br />IDEAL Size: Width = 1180, Height =182';?></span>
												</p>
											<? } ?> 
                                        </div>
                                    </div>
									<? if($id > 2){ ?> 
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_N_2; ?>:</label>
                                        <div class="col-md-4">
                                            <textarea class="form-control" rows="3" id="txtShortDesc" name="txtShortDesc"><? echo $shortDesc; ?></textarea>
                                        </div>
                                    </div>
									<? } ?> 
									<div class="form-group">
                                        <label class="col-md-3 control-label">Link</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Link" maxlength="100" name="txtUrl" id="txtUrl" value="<? echo($url);?>"  />
                                        </div>
                                    </div>
									<div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_GNRL_1; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkDisableNews" id="chkDisableNews" <? echo $disableNews == 1 ? 'checked' : '';?> class="toggle"/>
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
<? include 'footer.php'; ?>
<script type="text/javascript" src="../assets/plugins/ckeditor/ckeditor.js"></script>
<script>
	$(document).ready(function () {
        $('input:radio[name=chkType]:checked').change(function () {
            if ($("input[name='chkType']:checked").val() == '1') {
                $('.image-size').html('<? 	echo '<br />IDEAL Size: Width = 350, Height =242';?>');
            }
            if ($("input[name='chkType']:checked").val() == '2') {
                $('.image-size').html('<? 	echo '<br />IDEAL Size: Width = 570, Height =270';?>');
            }
        });
    });
</script>