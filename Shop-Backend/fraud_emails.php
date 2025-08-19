<?
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$idDelete = isset($_REQUEST['idBlock']) ? check_input($_REQUEST['idBlock'], $objDBCD14->dbh) : 0;
$uName = $firstName = $lastName = $phone = $lastName = $message = $ip = $notes = $pwd = $webLink = '';
$disableUser = $subscribed = $sendSMS = $creditTransfer = $chkAddFunds = $allowPayFromUrl = $restriction = $merchant = 0;

$class = 'alert-danger';
				
if (isset($_POST['email']))
{
	if ($_POST['email'] != '0' && $_POST['email'] != '')
	{
		$email = $_POST['email'];
		$reason = $_POST['reason'];
		$objDBCD14->execute("INSERT INTO tbl_gf_fraud_emails (Email,Reason) VALUES ('$email' , '$reason')");
		$id = $objDBCD14->lastInsertedId();
		$message =  "<b>$email</b> has been added in fraud emails list.";
	}
	else{
		$message = 'Please add email!';
	}
}

if($idDelete != '0'){
	$emailData = $objDBCD14->queryUniqueObject("SELECT Email FROM tbl_gf_fraud_emails Where Id = '".$idDelete."'");
	$email = $emailData->Email;
	$objDBCD14->query("DELETE FROM tbl_gf_fraud_emails WHERE Id = '".$idDelete."'");
	$message = "<b>$email</b> has been removed from the fraud email list!";

}
$rsCntrs = $objDBCD14->query("SELECT * FROM tbl_gf_fraud_emails ORDER BY Id DESC");
$count = $objDBCD14->numRows($rsCntrs);

include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo 'Fraud Emails'; ?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="actions">
                                <a href="fraud_emails.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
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
															<label class="control-label">Email:*</label>
															<input type="email" placeholder="Enter Email" maxlength="50" name="email" id="email" value="" class="form-control" required>
															
															<label class="control-label">Reason:*</label>
															<input type="text" placeholder="Enter Reason" name="reason" id="reason" value="" class="form-control" required>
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
											<table class="table display mb-4 dataTablesCard " id="example5">
												<th width="30%">Fraud Emails</th>
												<th width="50%">Reason</th>
												<th width="20%">Action</th>
												<?
												if($count != 0)
												{
													$i = 0;
													$i = 0;
													while($row = $objDBCD14->fetchNextObject($rsCntrs))
													{
													?>
													<tr>
														<td><? echo stripslashes($row->Email);?></td>
														<td><? echo stripslashes($row->Reason);?></td>
														<td><a onclick="return confirm('Are you sure you want to remove this email from fraud list?')" href="<? echo $BASE_URL; ?>fraud_emails.php?id=<? echo $id; ?>&idBlock=<? echo($row->Id);?>" data-original-title="Delete this card" data-toggle="tooltip"><img src="../images/delete.png" /></a>
														
														&nbsp &nbsp
														<select class="form-control isVerified" style="display: inline-block; width: 63%;">
															<option value="<? echo($row->Id.'-0'); ?>" <? echo ($row->IsVerified == 0 ? 'selected' : ''); ?>>Not Verified</option>
															<option value="<? echo($row->Id.'-1'); ?>" <? echo ($row->IsVerified == 1 ? 'selected' : ''); ?>>Verified</option>
														</select>
														</td>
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
<script>
	
	$('.isVerified').change(function() {
		var status = $(this).val();
		$.ajax({
			type:"POST",
			url : "include/ajax/modules/change_fraud_email_status.php",
			data : "status="+status,
			async: false,
			success : function(response) {
				alert(response);
			},
			error: function() {
				alert('Error occured');
			}
		});
	});

</script>