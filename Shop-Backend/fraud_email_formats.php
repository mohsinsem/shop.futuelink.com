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
		$objDBCD14->execute("INSERT INTO tbl_gf_fraud_emails_formats (Email) VALUES ('$email')");
		$id = $objDBCD14->lastInsertedId();
		$message =  "<b>$email</b> has been added in fraud email formats list.";
	}
	else{
		$message = 'Please add email format!';
	}
}

if($idDelete != '0'){
	$emailData = $objDBCD14->queryUniqueObject("SELECT Email FROM tbl_gf_fraud_emails_formats Where Id = '".$idDelete."'");
	$email = $emailData->Email;
	$objDBCD14->query("DELETE FROM tbl_gf_fraud_emails_formats WHERE Id = '".$idDelete."'");
	$message = "<b>$email</b> has been removed from the fraud email format list!";

}
$rsCntrs = $objDBCD14->query("SELECT * FROM tbl_gf_fraud_emails_formats ORDER BY Id DESC");
$count = $objDBCD14->numRows($rsCntrs);

include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo 'Fraud Emails Formats'; ?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="actions">
                                <a href="fraud_email_formats.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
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
															<label class="control-label">Email Formats:*</label>
															<input type="text" placeholder="Enter Email Format" maxlength="50" name="email" id="email" value="" class="form-control" required>
															<p class="text text-danger"> <b>Emails containing suspicious domains (e.g., powerscrews, powtl, etc.) are not allowed during registration to ensure account security and prevent spam. </b></p>
															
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
														<td><a onclick="return confirm('Are you sure you want to remove this email from fraud list?')" href="<? echo $BASE_URL; ?>fraud_email_formats.php?id=<? echo $id; ?>&idBlock=<? echo($row->Id);?>" data-original-title="Delete this card" data-toggle="tooltip"><img src="../images/delete.png" /></a>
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