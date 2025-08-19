<?
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$idEdit = isset($_REQUEST['idEdit']) ? check_input($_REQUEST['idEdit'], $objDBCD14->dbh) : 0;
$text = $message = $messageDanger = '';

$class = 'alert-danger';
				
if (isset($_POST['text']))
{
	if ($_POST['text'] != '0' && $_POST['text'] != '')
	{
		if($idEdit != ''){
			$text = trim($_POST['text'],' ');
			$text = str_replace(', ',',',$text);
			$objDBCD14->execute("UPDATE tbl_gf_blocked_words SET Text = '$text' WHERE id = $idEdit");
			$id = $objDBCD14->lastInsertedId();
			$message =  " Word Blocked";
		}
		else{
			$messageDanger = 'Please select any record!';
		}
		
	}
	else{
		$messageDanger = 'Please add text!';
	}
}

$editIds = '';
if($idEdit != '0'){
	$editRecord = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_blocked_words WHERE id = '$idEdit' ORDER BY Id DESC");
	
	$textEdit = $editRecord->Text;
}
$rsCntrs = $objDBCD14->query("SELECT * FROM tbl_gf_blocked_words ORDER BY Id DESC");
$count = $objDBCD14->numRows($rsCntrs);

include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo 'Blocked Words'; ?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? 
					if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; 
					 if($messageDanger != '')
                         echo '<div class="alert alert-danger">'.$messageDanger.'</div>'; 
					 
					 ?>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="actions">
                                <a href="blockcards.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
                            </div>
                        </div>
                        <div class="portlet-body form">
							<div class="card" style=" display: inline-block; width: 100%; ">
								<div class="card-body border-bottom">
									<div class="card card-body" style="padding: 20px;  background: #f1f1f1; ">
										<div class="form-row">
											<div class="col-md-12" style=" margin-top: 19px; ">
											<form method="post" class="form-horizontal" action="">
												<div class="form-group">
													<div class="col-md-12">
														<div class="form-group">
															<label class="control-label">Word:* <span class="text-danger"> Note: Add comma saparated words Ex: ( Unlock,Template,Attack ) </span></label>
															
															<textarea type="text" placeholder="Enter Words" name="text" id="text" rows="4" class="form-control"> <? echo $textEdit; ?></textarea>
															
														</div>
													</div>
													<input type="submit" value="Submit" class="btn green">
												</div>
												</form>	
											</div>
										</div>
										
										
										<?
										if($count != 0)
										{	
										?>
										<div class="table-responsive table-hover fs-14" style="margin-top: 30px;">
											<table class="table display mb-4 dataTablesCard " id="example5"  style="background: #fff;">
												<th width="10%">Type</th>
												<th width="30%">Blocked Word</th>
												<th width="20%">Action</th>
												<?
												if($count != 0)
												{
													$i = 0;
													$i = 0;
													while($row = $objDBCD14->fetchNextObject($rsCntrs))
													{
														$textList = '';
														$textExploded = explode(',',$row->Text);
														foreach($textExploded as $single){
															$textList.= '<p>'.$single.'</p>';
														}
													?>
													<tr>
														<td>
														<? echo $row->Type == 0 ? 'Store Category' : 'Store  Services';?>
														
														</td>
														<td><? echo $textList;?></td>
														<td><a href="<? echo $BASE_URL; ?>blockwords.php?idEdit=<? echo($row->id);?>" data-original-title="Edit words" data-toggle="tooltip">
														<i class="fa fa-pencil"></i>
														</a></td>
													</tr>
												<?
													}
												}
												else
													echo "<tr><td colspan='2'>$CUST_LBL_10</td></tr>";
												?>
												</tbody>
											</table>
										</div>
										<? } ?>
									</div>
									
								</div>
							</div>
	
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<? include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/customer.js?v=<?=filemtime('include/js/modules/customer.js');?>"></script>