<?
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$type = isset($_REQUEST['type']) ? check_input($_REQUEST['type'], $objDBCD14->dbh) : 0;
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
	$query = "SELECT NewsId FROM tbl_gf_news WHERE NewsTitle = '$newsTitle' AND NewsType = '$type'";
	if($id > 0)
		$query .= " AND NewsId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->NewsId) && $row->NewsId != '')
	{
		$message = "'$newsTitle' $BE_GNRL_10";
	}
	else
	{
		require('include/php/filemanager.php');
		$filemanager = new FileManager();
		$fileExt = $filemanager->getFileExtension("txtImage");
		if($fileExt == '.png' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.gif' || $fileExt == '')
		{
			$file = '';
			$news = check_input($_POST['txtNews'], $objDBCD14->dbh, 1);
			$shortDesc = check_input($_POST['txtShortDesc'], $objDBCD14->dbh);
			$url = check_input($_POST['txtURL'], $objDBCD14->dbh);
			
			$categoryId = check_input($_POST['categoryId'], $objDBCD14->dbh);
			$existingImage = check_input($_POST['existingImage'], $objDBCD14->dbh);
			$disableNews = isset($_POST['chkDisableNews']) ? 1 : 0;
			$metaTags = check_input($_POST['txtMetaTags'], $objDBCD14->dbh);
			$seoName = check_input($_POST['txtSEOName'], $objDBCD14->dbh);
			$htmlTitle = check_input($_POST['txtHTMLTitle'], $objDBCD14->dbh);
			$metaKW = check_input($_POST['txtMetaKW'], $objDBCD14->dbh);
			$fileName = check_input($_POST['txtFileName'], $objDBCD14->dbh);
			if($type == '0')
				$atWebsite = isset($_POST['chkWebsite']) ? 1 : 0;
			else
				$atWebsite = check_input($_POST['chkWebsite'], $objDBCD14->dbh);
			$atIMEI = isset($_POST['chkIMEI']) ? 1 : 0;
			$atFile = isset($_POST['chkFile']) ? 1 : 0;
			$atServer = isset($_POST['chkServer']) ? 1 : 0;
		
			$dtTm = setDtTmWRTYourCountry($objDBCD14);
			if($id == 0)
			{
				$objDBCD14->execute("INSERT INTO tbl_gf_news (NewsTitle, News, ShortDescription, ImageURL, DisableNews, AddedAt, SEOURLName, MetaKW, HTMLTitle, FileName, MetaTags, CategoryId, NewsType, AtWebsite, AtIMEI, AtFile, AtServer) VALUES ('$newsTitle', '$news', '$shortDesc', '$url', '$disableNews', '$dtTm', '$seoName', 
				'$metaKW', '$htmlTitle', '$fileName', '$metaTags', '$categoryId', '$type', '$atWebsite', '$atIMEI', '$atFile', '$atServer')");
				$id = $objDBCD14->lastInsertedId();
				if ($filemanager->getFileName('txtImage') != '')
					$file =	'news/'.$id.$filemanager->getFileExtension("txtImage");
			}			
			else
			{
				if ($filemanager->getFileName('txtImage') != '')
					$file =	'news/'.$id.$filemanager->getFileExtension("txtImage");
	
				$objDBCD14->execute("UPDATE tbl_gf_news SET NewsTitle = '$newsTitle', News = '$news', ShortDescription = '$shortDesc', DisableNews = '$disableNews',
					MetaTags = '$metaTags', MetaKW = '$metaKW', SEOURLName = '$seoName', ImageURL = '$url', HTMLTitle = '$htmlTitle', FileName = '$fileName', CategoryId = '$categoryId', 
					AtWebsite = '$atWebsite', AtIMEI = '$atIMEI', AtFile = '$atFile', AtServer = '$atServer' WHERE NewsId = '$id'");
			}
			if($file != '')
			{
				$objDBCD14->execute("UPDATE tbl_gf_news SET NewsImage = '$file' WHERE NewsId = '$id'");
			}
			if ($filemanager->getFileName('txtImage') != '')
			{
				if($existingImage != '')
					@unlink("../$UPLOAD_FOLDER$THEME/$existingImage");
				$filemanager->uploadAs('txtImage', "../$UPLOAD_FOLDER$THEME/$file");
			}
			$message = $BE_GNRL_11;
		}
		else
		{
			$message = $BE_LBL_572;			
		}
	}
}
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_news WHERE NewsId = '$id'");
	if (isset($row->NewsTitle) && $row->NewsTitle != '')
	{
		$newsTitle = stripslashes($row->NewsTitle);
		$news = stripslashes($row->News);
		$shortDesc = stripslashes($row->ShortDescription);
		if($row->NewsImage != '')
			$existingImage = "$UPLOAD_FOLDER$THEME/".$row->NewsImage;
		$url = $row->ImageURL;
		$disableNews = $row->DisableNews;
		$htmlTitle = stripslashes($row->HTMLTitle);
		$metaKW = stripslashes($row->MetaKW);
		$seoName = $row->SEOURLName;
		$metaTags = stripslashes($row->MetaTags);
		$fileName = $row->FileName;
		$categoryId = $row->CategoryId;
		$type = $row->NewsType;
		$atWebsite = $row->AtWebsite;
		$atIMEI = $row->AtIMEI;
		$atFile = $row->AtFile;
		$atServer = $row->AtServer;
	}
}
include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo $BE_MENU_NEWS; ?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<? if($existingImage != '') { ?>
                        <p align="center" valign="middle"><img src="../<? echo $existingImage ?>" /></p>
                    <? } ?>				 
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i><? echo $BE_MENU_NEWS; ?>
                            </div>
                            <div class="actions">
                                <a href="viewnews.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>&type=<? echo $type;?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            <form action="news.php" class="form-horizontal" name="frm" method="post" id="frm" enctype="multipart/form-data">
                                <input type="hidden" id="id" name="id" value="<?php echo($id); ?>">
								<input type="hidden" name="type" value="<? echo $type; ?>" />
                                <input type="hidden" id="existingImage" name="existingImage" value="<?php echo $existingImage; ?>">
								<div class="form-body">
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_CAT_1; ?>:*</label>
                                        <div class="col-md-4">
                                            <select name="categoryId" id="categoryId" class="form-control select2me">
                                            	<option value="0">Select...</option>
                                                <? FillCombo($categoryId, 'SELECT CategoryId AS Id, Category AS Value FROM tbl_gf_news_cat WHERE DisableCategory = 0 AND IsNews = 1
												ORDER BY Category', $objDBCD14); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_N_1; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Title" maxlength="100" name="txtTitle" id="txtTitle1" value="<? echo($newsTitle);?>"  />
                                        </div>
                                    </div>
                                    <div class="form-group">
										<label class="col-md-3 control-label">Show News At HomePage:</label>
										<div class="col-md-9 radio-list">
											<label class="radio-inline">
											<input type="radio" name="chkWebsite" value="2" checked />No</label>
											<label class="radio-inline">
											<input type="radio" name="chkWebsite" value="3" <?php if($atWebsite == '3') echo 'checked'; ?> />Yes </label>
										</div>
									</div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_N_2; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Short Description" maxlength="255" name="txtShortDesc" id="txtShortDesc" value="<? echo($shortDesc);?>" />
                                        </div>
                                    </div>
                                    <!--
									<div class="form-group">
                                        <label class="col-md-3 control-label"><? //echo $BE_LBL_104; ?>:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter File Name" maxlength="100" name="txtFileName" id="txtFileName" value="<? //echo($fileName);?>" />
                                        </div>
                                    </div>
									-->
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
                                        <label for="txtImage" class="col-md-3 control-label"><? echo $BE_N_3; ?>:</label>
                                        <div class="col-md-9">
                                            <input type="file" id="txtImage" name="txtImage">
                                            <p class="help-block">
                                                .jpg, .gif, .png
                                                <? if($type == '1')	echo '<br />IDEAL Size: Width = 370, Height = 170';?>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo 'Youtube Video URL'; ?>:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Youtube Video URL (If Any)" maxlength="100" name="txtURL" id="txtURL" value="<? echo($url);?>" />
	                                        <span class="help-block"><? echo $BE_N_6; ?>&nbsp;http://www.anylink.com</span>
                                        </div>
                                    </div>
									
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_MR_38; ?>:</label>
                                        <div class="col-md-4">
                                            <textarea class="form-control" rows="3" id="txtMetaTags" name="txtMetaTags"><? echo $metaTags; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_LBL_214; ?>:</label>
                                        <div class="col-md-4">
                                            <textarea class="form-control" rows="3" id="txtMetaKW" name="txtMetaKW"><? echo $metaKW; ?></textarea>
                                        </div>
                                    </div>
									<div class="form-group">
										<label class="control-label col-md-3"><? echo $BE_N_5; ?>:</label>
										<div class="col-md-9">
											<textarea class="ckeditor form-control" name="txtNews" rows="6"><? echo $news; ?></textarea>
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
<script language="javascript" src="include/js/modules/news.js?v=<?=filemtime('include/js/modules/news.js');?>"></script>