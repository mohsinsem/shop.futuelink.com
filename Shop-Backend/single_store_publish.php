<?php
include 'header.php';

$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;

$name = $desc = '';

$urlConcat = '';
if($_REQUEST['frmId']){
	$urlConcat = '&frmId='.$_REQUEST['frmId'].'&fTypeId='.$_REQUEST['fTypeId'].'&msg=#MSG#';
}	

$name = check_input($_POST['txtTitle'], $objDBCD14->dbh);
$desc = check_input($_POST['txtShortDesc'], $objDBCD14->dbh);
$details = check_input($_POST['txtDetails'], $objDBCD14->dbh);

$oneMonth = check_input($_POST['txt1Month'], $objDBCD14->dbh);
$threeMonth = check_input($_POST['txt3Month'], $objDBCD14->dbh);
$sixMonth = check_input($_POST['txt6Month'], $objDBCD14->dbh);
$tlwMonth = check_input($_POST['txt12Month'], $objDBCD14->dbh);

$perDay = check_input($_POST['txtPerDay'], $objDBCD14->dbh);
$bannerPrice = check_input($_POST['txtBannerPrice'], $objDBCD14->dbh);

require('include/php/filemanager.php');
$filemanager = new FileManager();

if(isset($_FILES['txtThumbImage']) && $_FILES['txtThumbImage'] != ''){
	$fileExt = $filemanager->getFileExtension("txtThumbImage");
	if($fileExt == '.JPG' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.png' || $fileExt == '.PNG'  || $fileExt == '.gif')
	{
		if($fileExt != ''){
			$fileThumb =	'advertisement/'.$id.rand().rand().$fileExt;
			$objDBCD14->execute("UPDATE tbl_gf_store_home_packages SET ThumbImg = '$fileThumb' Where Id = '$id'");
			$filemanager->uploadAs("txtThumbImage", "../$UPLOAD_FOLDER$THEME/$fileThumb");
		}
	}
}
	
if(isset($_FILES['txtPopUpImage']) && $_FILES['txtPopUpImage'] != ''){
	$fileExt = $filemanager->getFileExtension("txtPopUpImage");
	if($fileExt == '.JPG' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.png' || $fileExt == '.PNG'  || $fileExt == '.gif')
	{
		if($fileExt != ''){
			$filePopUp =	'advertisement/'.$id.rand().rand().$fileExt;
			$objDBCD14->execute("UPDATE tbl_gf_store_home_packages SET PopUpImg = '$filePopUp' Where Id = '$id'");
			$filemanager->uploadAs("txtPopUpImage", "../$UPLOAD_FOLDER$THEME/$filePopUp");
		}
	}
}

if(isset($_POST['name']) && $_POST['name'] == 'general'){
	$objDBCD14->execute("UPDATE tbl_gf_store_home_packages SET Name = '$name', Description = '$desc' WHERE Id = '$id'");
	
	$message = 'Advertisement has been updated successfully!';
}

if(isset($_POST['name']) && $_POST['name'] == 'prices'){
	
	$objDBCD14->execute("UPDATE tbl_gf_store_home_packages_listing SET Price = '$oneMonth' WHERE PckgId = '$id' AND Month = 1");
	
	$objDBCD14->execute("UPDATE tbl_gf_store_home_packages_listing SET Price = '$threeMonth' WHERE PckgId = '$id' AND Month = 3");
	
	$objDBCD14->execute("UPDATE tbl_gf_store_home_packages_listing SET Price = '$sixMonth' WHERE PckgId = '$id' AND Month = 6");
	
	$objDBCD14->execute("UPDATE tbl_gf_store_home_packages_listing SET Price = '$tlwMonth' WHERE PckgId = '$id' AND Month = 12");
	
	$objDBCD14->execute("UPDATE tbl_gf_store_home_packages SET PerDayPrice = '$perDay' , BannerPrice = '$bannerPrice' WHERE Id = '$id'");
	$message = 'Advertisement has been updated successfully!';
}

if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_home_packages WHERE Id = '$id'");
	if (isset($row->Id) && $row->Id != '')
	{
		$name = stripslashes($row->Name);
		$desc = $row->Description;
		$details = $row->Details;
		$thumb = $row->ThumbImg;
		$popup = $row->PopUpImg;
		$perDay = $row->PerDayPrice;
		$bannerPrice = $row->BannerPrice;
	}
	
	$pckg1 = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_home_packages_listing WHERE PckgId = '$id' AND Month = 1");
	$pckg3 = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_home_packages_listing WHERE PckgId = '$id' AND Month = 3");
	$pckg6 = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_home_packages_listing WHERE PckgId = '$id' AND Month = 6");
	$pckg12 = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_home_packages_listing WHERE PckgId = '$id' AND Month = 12");
	
	$oneMonth = $pckg1->Price;
	$threeMonth = $pckg3->Price;
	$sixMonth = $pckg6->Price;
	$tlwMonth = $pckg12->Price;
}

$url = "https://" . $_SERVER['SERVER_NAME'];

include 'bckdmenu.php';
?>
<!-- BEGIN PAGE HEADER-->
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">
						<? echo $id == '0' ? 'Add Advertisement ' : 'Edit Advertisement  - '.$name; ?>
                    </h3>
				</div>
				<div class="col-md-2" style="text-align:right;">
                    <a href="store_publish.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" class="btn btn default"><span class="fa fa-angle-double-left"></span> Back To List</a>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<?
                    if($message != '')
                    	echo '<div class="alert alert-success">'.$message.'</div>';
					elseif($messageError != '')
                         echo '<div class="alert alert-danger">'.$messageError.'</div>';
					 ?>
                    <div class="tabbable tabbable-custom boxless">
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <a href="#tab_011" data-toggle="tab"><? echo $BE_LBL_380; ?></a>
                            </li>
							<? if($id > 0) { ?>
                                <li>
                                    <a href="#tab_1" data-toggle="tab">Prices</a>
                                </li>
                            <? } ?>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tab_011">
                                <form class="form-horizontal well" method="post" id="frm" name="frm" enctype="multipart/form-data" action="">
									
									<input type="hidden" id="tab" name="tab" value="tab_011">
									<input type="hidden" id="id" name="id" value="<? echo($id); ?>">
								    <input type="hidden" value="<? echo $_REQUEST['fTypeId']; ?>" name="fTypeId" />
									
									<div class="portlet box blue">
										<div class="portlet-title">
											<div class="caption">
												<i class="fa fa-reorder"></i><? echo $BE_LBL_380; ?>
											</div>
										</div>
										<div class="portlet-body form">
											<div class="form-body">
												
												<div class="form-group">
													<label class="col-md-3 control-label"><? echo $BE_MR_26; ?>:*</label>
													<div class="col-md-5">
														<input type="text" class="form-control" placeholder="Enter Package Name" maxlength="100" name="txtTitle" id="txtTitle" value="<? echo($name);?>" required />
													</div>
												</div>
												
												<div class="form-group">
													<label class="col-md-3 control-label"><? echo $BE_N_2; ?>:</label>
													<div class="col-md-5">
														<textarea class="form-control" rows="3" name="txtShortDesc" required><? echo $desc; ?></textarea>
													</div>
												</div>
												
												<div class="form-group">
													<label for="txtThumbImage" class="col-md-3 control-label">Thumb Image (W:400 H:230):</label>
													<div class="col-md-6">
														
														<img src="<? echo $BASE_URL.'/uplds1/'.$thumb; ?>" style="width:100px;"></img>
														<input type="file" id="txtThumbImage" name="txtThumbImage">
														<p class="help-block">
															.jpg, .gif, .png
														</p>
														
													</div>
												</div>
												
												
												<div class="form-group">
													<label for="txtPopUpImage" class="col-md-3 control-label">PopUp Image(W:1260 H:600):</label>
													<div class="col-md-6">
														<img src="<? echo $BASE_URL.'/uplds1/'.$popup; ?>" style="width:300px;"></img>
														<input type="file" id="txtPopUpImage" name="txtPopUpImage">
														<p class="help-block">
															.jpg, .gif, .png
														</p>
													</div>
												</div>
												
												
												<div class="form-actions fluid">
													<div class="col-md-offset-6 col-md-6">
														<button type="submit" name="name" value="general" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
													</div>
												</div>
											</div>
										</div>
									</div>
								</form>
                            </div>
							<? if($id > 0) { ?>
                                <div class="tab-pane" id="tab_1">
                                    <form class="form-horizontal well" method="post" id="frm" name="frm" enctype="multipart/form-data" action="">
									
										<input type="hidden" id="tab" name="tab" value="tab_1">
										<input type="hidden" id="id" name="id" value="<? echo($id); ?>">
										<input type="hidden" value="<? echo $_REQUEST['fTypeId']; ?>" name="fTypeId" />
										
										<div class="portlet box blue">
											<div class="portlet-title">
												<div class="caption">
													<i class="fa fa-reorder"></i><? echo $BE_LBL_380; ?>
												</div>
											</div>
											<div class="portlet-body form">
												<div class="form-body">
													
													<div class="form-group">
														<label class="col-md-3 control-label">Dicount % for 1 Month:*</label>
														<div class="col-md-5">
															<input type="text" class="form-control" placeholder="Enter Dicount % for 1 Month" maxlength="" name="txt1Month" id="txt1Month" value="<? echo($oneMonth);?>" required />
														</div>
													</div>
													
													<div class="form-group">
														<label class="col-md-3 control-label">Dicount % for 3 Month:*</label>
														<div class="col-md-5">
															<input type="text" class="form-control" placeholder="Enter Dicount % for 3 Month" maxlength="" name="txt3Month" id="txt3Month" value="<? echo($threeMonth);?>" required />
														</div>
													</div>
													
													<div class="form-group">
														<label class="col-md-3 control-label">Dicount % for 6 Month:*</label>
														<div class="col-md-5">
															<input type="text" class="form-control" placeholder="Enter Dicount % for 6 Month" maxlength="" name="txt6Month" id="txt6Month" value="<? echo($sixMonth);?>" required />
														</div>
													</div>
													
													<div class="form-group">
														<label class="col-md-3 control-label">Dicount % for 12 Month:*</label>
														<div class="col-md-5">
															<input type="text" class="form-control" placeholder="Enter Dicount % for 12 Month" maxlength="" name="txt12Month" id="txt12Month" value="<? echo($tlwMonth);?>" required />
														</div>
													</div>
													
													<div class="form-group">
														<label class="col-md-3 control-label">Per Day Price:*</label>
														<div class="col-md-5">
															<input type="text" class="form-control" placeholder="Enter Price Per Day" maxlength="" name="txtPerDay" id="txtPerDay" value="<? echo($perDay);?>" required />
														</div>
													</div>
													
													<div class="form-group">
														<label class="col-md-3 control-label">Banner From Us Price:*</label>
														<div class="col-md-5">
															<input type="text" class="form-control" placeholder="Enter Price of Banner if we make it" maxlength="" name="txtBannerPrice" id="txtBannerPrice" value="<? echo($bannerPrice);?>" required />
														</div>
													</div>
													
													<div class="form-actions fluid">
														<div class="col-md-offset-6 col-md-6">
															<button type="submit" name="name" value="prices" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
														</div>
													</div>
												</div>
											</div>
										</div>
									</form>
                                </div>
                            <? } ?>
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
<? include 'jscomponents.php'; ?>


<script>

function setValue(i)
{
	document.getElementById('cldFrm').value = i;
}
function validate()
{
	if($("#cldFrm").val() > 0)
	{
		var totalUsers = <? echo $reviewsStock; ?>;
		var strIds = '0';
		for(var i = 0; i < totalUsers; i++)
		{
			if(document.getElementById('chkUsers'+i).checked)
			{
				strIds += ',' + document.getElementById('chkUsers'+i).value;
			}
		}
		
		if(strIds == '0')
		{
			alert('<? echo $BE_LBL_53; ?>');
			return false;
		}
		else
			return true;
	}
	else
		return true;
}
$(document).ready(function()
{
	$("#frm").submit(function(){
		return validate();
	});
});


var val = '<?php echo isset($_REQUEST['tab']) ? $_REQUEST['tab'] : ''; ?>';

if(val != ''){
    //alert(val);

var tab = "#"+val;
$(function () {
	$('a[href='+tab+']').tab('show');
	});
}


</script>
