<?php
include 'header.php';

$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;
$isPublished = isset($_POST['chkPublish']) ? 1 : 0;;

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

require('include/php/filemanager.php');
$filemanager = new FileManager();

if(isset($_FILES['txtThumbImage']) && $_FILES['txtThumbImage'] != ''){
	$fileExt = $filemanager->getFileExtension("txtThumbImage");
	if($fileExt == '.JPG' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.png' || $fileExt == '.PNG'  || $fileExt == '.gif')
	{
		if($fileExt != ''){
			$fileThumb =	'advertisement_home/'.$id.rand().rand().$fileExt;
			$objDBCD14->execute("UPDATE tbl_gf_home_packages_purchase SET ThumbImg = '$fileThumb' Where Id = '$id'");
			$filemanager->uploadAs("txtThumbImage", "../$UPLOAD_FOLDER$THEME/$fileThumb");
			
			$message = 'Advertisement has been updated successfully!';
		}
	}
}


if(isset($_POST['chkPublish'])){
	$objDBCD14->execute("UPDATE tbl_gf_home_packages_purchase SET IsPublished = '$isPublished' WHERE Id = '$id'");
	
	$message = 'Advertisement has been updated successfully!';
}


if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT pp.*, c.UserName,CONCAT(c.FirstName,' ',c.LastName) as FullName,hp.Name FROM tbl_gf_home_packages_purchase as pp JOIN tbl_gf_customers as c on pp.CustId = c.CustomerId LEFT JOIN tbl_gf_store_home_packages as hp ON pp.PckgId = hp.Id WHERE pp.Id = '$id' ORDER BY Id ASC");
	if (isset($row->Id) && $row->Id != '')
	{
		$fName = stripslashes($row->FullName);
		$name = $row->Name;
		$pckgMonth = $row->PckgMonth;
		$pckgDays = $row->PckgDays;
		$thumb = $row->ThumbImg;
		$isPublished = $row->IsPublished;
		$pckgId = $row->PckgId;
		$startDate = date('d M Y',strtotime($row->StartDate));
		$endDate = date('d M Y',strtotime($row->EndDate));
	}
	
}

$url = "https://" . $_SERVER['SERVER_NAME'];

include 'bckdmenu.php';
?>
<!-- BEGIN PAGE HEADER-->
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">
						<? echo $id == '0' ? 'Publish Advertisement ' : 'Edit Publish Advertisement  - '.$name; ?>
                    </h3>
				</div>
				<div class="col-md-2" style="text-align:right;">
                    <a href="advertisement_requests.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" class="btn btn default"><span class="fa fa-angle-double-left"></span> Back To List</a>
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
													<label class="col-md-3 control-label">Full Name:*</label>
													<div class="col-md-5">
														<input type="text" class="form-control" placeholder="" maxlength="100" name="" id="" value="<? echo($fName);?>" readonly />
													</div>
												</div>
												
												<div class="form-group">
													<label class="col-md-3 control-label">Package Name:*</label>
													<div class="col-md-5">
														<input type="text" class="form-control" placeholder="" maxlength="100" name="" id="" value="<? echo($name);?>" readonly />
													</div>
												</div>
												
												<div class="form-group">
													<label class="col-md-3 control-label">Package Days:*</label>
													<div class="col-md-5">
														<input type="text" class="form-control" placeholder="" maxlength="100" name="" id="" value="<? echo($pckgDays);?>" readonly />
													</div>
												</div>
												
												<div class="form-group">
													<label class="col-md-3 control-label">Start Date:*</label>
													<div class="col-md-5">
														<input type="text" class="form-control" placeholder="" maxlength="100" name="" id="" value="<? echo($startDate);?>" readonly />
													</div>
												</div>
												
												<div class="form-group">
													<label class="col-md-3 control-label">End Date:*</label>
													<div class="col-md-5">
														<input type="text" class="form-control" placeholder="" maxlength="100" name="" id="" value="<? echo($endDate);?>" readonly />
													</div>
												</div>
												
												<div class="form-group">
													<label for="txtThumbImage" class="col-md-3 control-label">Advertisement Image:</label>
													<div class="col-md-6">
														
														<? if($thumb){ ?>
															<img src="<? echo $BASE_URL.'/uplds1/'.$thumb; ?>" style="width:100px;"></img>
														<? } ?>
														
														<input type="file" id="txtThumbImage" name="txtThumbImage">
														<p class="help-block">
															.jpg, .gif, .png 
															<span style="color:red; font-weight: 600;"> 
																<? if($pckgId == 1 || $pckgId == 2 || $pckgId == 3){ ?>
																	Size: (350*242)  
																<? }else if($pckgId == 4){ ?>
																	Size: (1180*182)  
																<? } 
																else if($pckgId == 5 || $pckgId == 6){ ?>
																	Size: (570*270)  
																<? } 
																else if($pckgId == 7){ ?>
																	Size: (1180*182) 
																<? } ?>
															<span>
														</p>
														
													</div>
												</div>
												
												<div class="form-group">
													<label class="col-md-3 control-label">Publish to Main Website:</label>
													<div class="col-md-4">
														<div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
															<input type="checkbox" name="chkPublish" id="chkPublish" <? echo $isPublished == 1 ? 'checked' : '';?> class="toggle"/>
														</div>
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
