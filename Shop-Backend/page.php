<?php
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$type = isset($_REQUEST['type']) ? check_input($_REQUEST['type'], $objDBCD14->dbh) : 0;
$lnkTitle = $message = $pageTitle = $pageText = $metaTags = $message = $existingImage = $file = $metaKW = $fileName = $url = $htmlTitle = $seoName = '';
$subMenuLnk = $disablePage = $headerLnk = $headerLnkCP = $footerLnk = $footerLnkCP = $actRtl = 0;

if (isset($_POST['txtLnkTitle']))
{
	$lnkTitle = check_input($_POST['txtLnkTitle'], $objDBCD14->dbh);
	$query = "SELECT PageId FROM tbl_gf_pages WHERE LinkTitle = '$lnkTitle' AND DisablePage = '$disablePage' AND PageType = '$type'";
	if($id > 0)
		$query .= " AND PageId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	
	if (isset($row->PageId) && $row->PageId != '')
		$message = "Page Title <b>'" . $lnkTitle . "'</b> ".$BE_GNRL_10; 
	else
	{
		require('include/php/filemanager.php');
		$filemanager = new FileManager();
		$fileExt = $filemanager->getFileExtension("txtImage");
		if($fileExt == '.png' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.gif' || $fileExt == '')
		{
			$pageTitle = check_input($_POST['txtPageTitle'], $objDBCD14->dbh);
			$pageText = check_input($_POST['txtPageText'], $objDBCD14->dbh, 1);
			$metaTags = check_input($_POST['txtMetaTags'], $objDBCD14->dbh);
			$seoName = check_input($_POST['txtSEOName'], $objDBCD14->dbh);
			$htmlTitle = check_input($_POST['txtHTMLTitle'], $objDBCD14->dbh);
			$metaKW = check_input($_POST['txtMetaKW'], $objDBCD14->dbh);
			$fileName = check_input($_POST['txtFileName'], $objDBCD14->dbh);
			$disablePage = isset($_POST['chkDisable']) ? 1 : 0;
			$headerLnk = isset($_POST['chkHeaderLnk']) ? 1 : 0;
			$footerLnk = isset($_POST['chkFooterLnk']) ? 1 : 0;
			$subMenuLnk = isset($_POST['chkSubMenuLnk']) ? 1 : 0;
			$headerLnkCP = isset($_POST['chkHeaderLnkCP']) ? 1 : 0;
			$footerLnkCP = isset($_POST['chkFooterLnkCP']) ? 1 : 0;
			$actRtl = isset($_POST['chkActRtl']) ? 1 : 0;
			$existingImage = check_input($_POST['existingImage'], $objDBCD14->dbh);
			$url = check_input($_POST['txtURL'], $objDBCD14->dbh);
		
			if($id == 0)
			{
				$objDBCD14->execute("INSERT INTO tbl_gf_pages (LinkTitle, PageTitle, FileName, MetaTags, PageText, HeaderLink, FooterLink, HeaderLinkCP, FooterLinkCP, 
							DisablePage, SEOURLName, MetaKW, HTMLTitle, PageType, ActivateRetail, URL, SubMenuLink) 
							VALUES ('$lnkTitle', '$pageTitle', '$fileName', '$metaTags', '$pageText', '$headerLnk', '$footerLnk', '$headerLnkCP', '$footerLnkCP', 
							'$disablePage', '$seoName', '$metaKW', '$htmlTitle', '$type', '$actRtl', '$url', '$subMenuLnk')");
				$pageId = $objDBCD14->lastInsertedId();
				if ($filemanager->getFileName('txtImage') != '')
					$file =	'pages/'.$pageId.$filemanager->getFileExtension("txtImage");
				$disablePage = $subMenuLnk = 0;
				$pageText = $metaTags = $lnkTitle = $fileName = $seoName = $htmlTitle = $metaKW = $url = $lnkTitle = $pageTitle = '';
			}			
			else
			{
				if ($filemanager->getFileName('txtImage') != '')
					$file =	'pages/'.$id.$filemanager->getFileExtension("txtImage");
				$objDBCD14->execute("UPDATE tbl_gf_pages SET LinkTitle = '$lnkTitle', FileName = '$fileName', PageTitle = '$pageTitle', MetaTags = '$metaTags', URL = '$url', 
							PageText = '$pageText', HeaderLink = '$headerLnk', FooterLink = '$footerLnk', HeaderLinkCP = '$headerLnkCP', FooterLinkCP = '$footerLnkCP', 
							DisablePage = '$disablePage', MetaKW = '$metaKW', SEOURLName = '$seoName', HTMLTitle = '$htmlTitle', ActivateRetail = '$actRtl', 
							SubMenuLink = '$subMenuLnk' WHERE PageId = '$id'");
				$pageId = $id;
			}
			if($file != '')
			{
				$objDBCD14->execute("UPDATE tbl_gf_pages SET Image = '$file' WHERE PageId = '$pageId'");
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
			$message = $BE_LBL_572;			
	}
}
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_pages WHERE PageId = '$id'");
	if (isset($row->LinkTitle) && $row->LinkTitle != '')
	{
		$lnkTitle = stripslashes($row->LinkTitle);
		$pageTitle = stripslashes($row->PageTitle);
		$pageText = stripslashes($row->PageText);
		$disablePage = $row->DisablePage;
		$headerLnk = $row->HeaderLink;
		$footerLnk = $row->FooterLink;
		$headerLnkCP = $row->HeaderLinkCP;
		$footerLnkCP = $row->FooterLinkCP;
		$subMenuLnk = $row->SubMenuLink;
		$actRtl = $row->ActivateRetail;
		$fileName = $row->FileName;
		if($row->Image != '')
			$existingImage = "$UPLOAD_FOLDER$THEME/".$row->Image;
		$htmlTitle = stripslashes($row->HTMLTitle);
		$metaKW = stripslashes($row->MetaKW);
		$seoName = $row->SEOURLName;
		$metaTags = stripslashes($row->MetaTags);
		$type = $row->PageType;
		$url = $row->URL;
	}
}
include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo $BE_MR_HD_12; ?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<?php if($existingImage != '') { ?>
                        <p align="center" valign="middle"><img style="width:500px;" src="../<?php echo $existingImage ?>" /></p>
                    <?php } ?>		 
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i><? echo $BE_MR_HD_12; ?>
                            </div>
                            <div class="actions">
                                <a href="pages.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>&type=<? echo $_REQUEST['type']?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            <form class="form-horizontal" name="frm" method="post" id="frm" enctype="multipart/form-data">
                                <input type="hidden" id="id" name="id" value="<?php echo($id); ?>">
								<input type="hidden" name="type" value="<? echo $type; ?>" />
                                <input type="hidden" id="existingImage" name="existingImage" value="<?php echo $existingImage; ?>">
								<div class="form-body">
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_MR_34; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Title" maxlength="100" name="txtLnkTitle" id="txtLnkTitle" value="<? echo($lnkTitle);?>"  />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_MR_35; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Page Title" maxlength="100" name="txtPageTitle" id="txtPageTitle" value="<? echo($pageTitle);?>" />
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
                                        <label for="txtImage" class="col-md-3 control-label"><? echo $BE_PCK_3; ?>:</label>
                                        <div class="col-md-9">
                                            <input type="file" id="txtImage" name="txtImage">
                                            <p class="help-block">
                                                .jpg, .gif, .png
                                            </p>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_LBL_104; ?>:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter File Name" maxlength="100" name="txtFileName" id="txtFileName" value="<? echo($fileName);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">URL Other than Your website:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter URL" maxlength="100" name="txtURL" value="<? echo($url);?>" />
                                        </div>
                                        <span class="help-block">
                                            http://www.example.com/
                                        </span>
                                    </div>
									<div class="form-group">
										<label class="control-label col-md-3"><? echo $BE_MR_39; ?>:</label>
										<div class="col-md-9">
											<textarea class="ckeditor form-control" name="txtPageText" rows="6"><? echo $pageText; ?></textarea>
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
                                        <label class="col-md-3 control-label"><? echo $BE_MR_40; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkHeaderLnk" id="chkHeaderLnk" <?php echo $headerLnk == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_MR_41; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" id="chkFooterLnk" name="chkFooterLnk" <?php echo $footerLnk == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
									
									<!--
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Sub Menu Link:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" id="chkSubMenuLnk" name="chkSubMenuLnk" <?php echo $subMenuLnk == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_LBL_734; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkHeaderLnkCP" id="chkHeaderLnkCP" <?php echo $headerLnkCP == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_LBL_735; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" id="chkFooterLnkCP" name="chkFooterLnkCP" <?php echo $footerLnkCP == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Activate Retail:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" id="chkActRtl" name="chkActRtl" <?php echo $actRtl == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
									-->
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_GNRL_1; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkDisable" id="chkDisable" <?php echo $disablePage == 1 ? 'checked' : '';?> class="toggle"/>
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
<script language="javascript" src="include/js/modules/page.js?v=<?=filemtime('include/js/modules/page.js');?>"></script>