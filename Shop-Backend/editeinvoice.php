<?
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$amountPaid = 0;
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT A.Vat as 'InvVat',A.Flat as InvFlat, A.RadarFee, A.OwnerFeeComm,A.IsOnceDeducted,A.InvGenerate,A.PaymentMethod as 'PMethodId', ProductName,OrderPaymentId, CustomerId, OrderPrice, B.PaymentMethod AS PaymentMode, Amount, PayerEmail, TransactionId, PayMethodTypeId, UnlockUserName,UnlockUserEmail, 
			Comments, DATE(PaymentDtTm) AS InvoiceDate, Currency, ByAdmin,ShippingFName ,ShippingEmail,ShippingAddress,ShippingState,ShippingCity,ShippingZip,ShippingCountry,ShippingIp,BillingFName
								,BillingEmail,BillingAddress,BillingState,BillingCity,BillingZip,BillingCountry, PaymentMethodId, D.PaymentStatus, A.Fee, 
			D.PaymentStatusId FROM tbl_gf_payment_status D, tbl_gf_order_payments A LEFT JOIN tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) 
			WHERE A.PaymentStatus = D.PaymentStatusId AND OrderPaymentId = '$id'");
	if (isset($row->OrderPaymentId) && $row->OrderPaymentId != '')
	{
		$ownerFeeComm = $row->OwnerFeeComm;
		$invGenerate = $row->InvGenerate;
		$customerId = $row->CustomerId;
		$invCredits = $row->OrderPrice;
		$invAmount = $row->Amount;
		if($invAmount == '')
			$invAmount = '0';
		$payerEmail = $row->PayerEmail == '' ? $row->UnlockUserEmail : $row->PayerEmail;
		$pMethod = $row->PaymentMode;
		$pMethodId = $row->PMethodId;
		$pStatus = $row->PaymentStatus;
		$pStatusId = $row->PaymentStatusId;
		if($row->PaymentStatusId == '1') //Unpaid
			$badgeColor = 'btn red';
		else if($row->PaymentStatusId == '2') //Paid
			$badgeColor = 'btn green';
		else if($row->PaymentStatusId == '3') //Cancel
			$badgeColor = 'btn red';
		else if($row->PaymentStatusId == '4') //Refunded
			$badgeColor = 'btn yellow';
		else// if($row->PaymentStatusId == '5') //Review
			$badgeColor = 'btn blue';
		$transactionId = $row->TransactionId == '' ? '-' : $row->TransactionId;
		$comments = stripslashes($row->Comments);
		$invDate = $row->InvoiceDate;
		$currency = $row->Currency;

        $vat = $row->InvVat;
		$flat = $row->InvFlat;
		$radarFee = $row->RadarFee;

		$fee = roundMe($row->Fee) + $ownerFeeComm + $vat + $flat + $radarFee;
		
		$shpFname = $row->ShippingFName ? $row->ShippingFName : $row->UnlockUserName;
		$shpEmail = $row->ShippingEmail ? $row->ShippingEmail : $row->UnlockUserEmail;
		$shpAddress = $row->ShippingAddress;
		$shpState = $row->ShippingState;
		$shpCity = $row->ShippingCity;
		$shpZip = $row->ShippingZip;
		$shpCountry = $row->ShippingCountry;
		$shpIp = $row->ShippingIp;
		$isOnceDeducted = $row->IsOnceDeducted;
		
	}
	$row = $objDBCD14->queryUniqueObject("SELECT CustomerId, UserName, FirstName, LastName, Phone, Address FROM tbl_gf_customers A, tbl_gf_countries B	
					WHERE CustomerId = '$customerId'");
	if (isset($row->CustomerId) && $row->CustomerId != '')
	{
		$userEmail = $row->UserName;
		$firstName = stripslashes($row->FirstName);
		$lastName = stripslashes($row->LastName);
		$uAddress = stripslashes($row->Address);
		$uPhone = stripslashes($row->Phone);
	}
	$row = $objDBCD14->queryUniqueObject('SELECT Phone, Company, PayTo, FromEmail, Address FROM tbl_gf_email_settings WHERE Id = 1');
	if (isset($row->PayTo) && $row->PayTo != '')
	{
		$myCompany = stripslashes($row->Company);
		$payTo = stripslashes($row->PayTo);
		$companyDtls = stripslashes($row->Address);
		$phone = stripslashes($row->Phone);
		$email = stripslashes($row->FromEmail);
	}
}
include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title">Invoice # <? echo $id;?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? //if($message != '')
                         //echo '<div class="alert alert-success">'.$message.'</div>'; ?>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Edit Invoice
                            </div>
							<div class="actions">
								<a href="vieweinvoice.php?id=<? echo $id;?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To Invoice</a>
							</div>
                        </div>
                        <div class="portlet-body form">
                            <form method="post" action="vieweditedeinvoice.php">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                    		<h4><strong>Client</strong></h4>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_345; ?></label>
                                                <input type="email" placeholder="Enter Email" maxlength="50" name="txtEmail" value="<? echo $userEmail;?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LS_7; ?></label>
                                                <select name="pStatusId" id="pStatusId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_257; ?>">
													<option value="0"><? echo $BE_LBL_257; ?></option>
													<?php FillCombo($pStatusId, 'SELECT PaymentStatusId AS Id, PaymentStatus As Value FROM tbl_gf_payment_status 
														WHERE DisablePaymentStatus = 0 ORDER BY PaymentStatus', $objDBCD14); ?>
												</select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_4; ?></label>
                                                <input type="text" placeholder="Enter First Name" name="txtFName" maxlength="50" value="<? echo($firstName);?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_5; ?></label>
                                                <input type="text" placeholder="Enter Last Name" maxlength="50" name="txtLName" value="<? echo($lastName);?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_6; ?></label>
                                                <input type="text" placeholder="Enter Phone" name="txtPhone" maxlength="30" value="<? echo($uPhone);?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Address</label>
                                                <textarea class="form-control" rows="3" name="txtAddress" readonly><? echo $uAddress; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="row">
                                        <div class="col-md-6">
                                    		<h4><strong>About Us</strong></h4>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">My Company</label>
                                                <input type="text" placeholder="Enter Company" name="txtCompany" value="<? echo $myCompany;?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <?
										$arr = explode("\n", $companyDtls);
										$details = '';
										foreach ($arr as $value)
										{
											$details .= $value;
										} 
                                        ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Company Details</label>
                                                <input type="text" placeholder="Enter Company Details" name="txtCompDtls" value="<? echo $details;?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Company Phone</label>
                                                <input type="text" placeholder="Enter Company Phone" name="txtCompPh" value="<? echo $phone;?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Company Email</label>
                                                <input type="text" placeholder="Enter Company Email" name="txtCompEmail" value="<? echo $email;?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="row">
                                        <div class="col-md-6">
                                    		<h4><strong>Company Details</strong></h4>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Payment Method</label>
												 <select name="txtPayMethod" id="txtPayMethod" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>">
													<option value="0"><? echo $BE_LBL_256; ?></option>
													<?php FillCombo($pMethodId, 'SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 ORDER BY PaymentMethod', $objDBCD14); ?>
												</select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Transaction ID</label>
                                                <input type="text" placeholder="Enter Transaction ID" name="txtTransactionID" value="<? echo $transactionId;?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Payer Email</label>
                                                <input type="text" placeholder="Enter Transaction ID" name="txtPayerEml" value="<? echo $payerEmail;?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Comments</label>
                                                <textarea class="form-control" rows="3" name="txtComments"><? echo $comments; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="row">
                                        <div class="col-md-6">
                                    		<h4><strong>Item Details</strong></h4>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <? if($invGenerate != 1){ ?>
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Item Description</label>
                                                <input type="text" placeholder="Enter Item Description" name="txtItemDesc" id="txtItemDesc" value="E-Commerce Wallet" class="form-control" >
                                            </div>
                                            <a href="javascript:void(0)" id="randomService">Generate Service Name</a>
                                        </div>
										<? } ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Unit Cost</label>
                                                <input type="text" placeholder="Enter Unit Cost" name="txtUnitCost" value="<? echo $currency.' '.roundMe($invCredits); ?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Total</label>
                                                <input type="text" placeholder="Enter Total" name="txtTotal" value="<? echo $currency.' '.roundMe($invCredits); ?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Sub Total</label>
                                                <input type="text" placeholder="Enter Unit Cost" name="txtSubTotal" value="<? echo $currency.' '.roundMe($invCredits); ?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Fee Amount</label>
                                                <input type="text" placeholder="Enter Unit Cost" name="txtFee" value="<? echo $currency.' '.$fee; ?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Grand Total</label>
                                                <input type="text" placeholder="Enter Grand Total" name="txtGrandTotal" value="<? echo $currency.' '.roundMe($invCredits + $fee); ?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
									<hr/>
                                    <div class="row">
                                        <div class="col-md-6">
                                    		<h4><strong>Shipping Details</strong></h4>
                                        </div>
                                    </div>
                                    <div class="row">
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Shipping Name</label>
                                                <input type="text" class="form-control" value="<?php echo $shpFname; ?>" name="ShippingFName" id="ShippingFName">
                                            </div>
                                        </div>
										
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Shipping Email</label>
                                                <input type="text" class="form-control" value="<?php echo $shpEmail; ?>" name="ShippingEmail" id="ShippingEmail">
                                            </div>
                                        </div>
										
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Shipping Address</label>
                                                <input type="text" class="form-control" value="<?php echo $shpAddress; ?>" name="ShippingAddress" id="ShippingAddress">
                                            </div>
                                        </div>
										
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Shipping State</label>
                                                <input type="text" class="form-control" value="<?php echo $shpState; ?>" name="ShippingState" id="ShippingState">
                                            </div>
                                        </div>
										
										
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Shipping City</label>
                                                <input type="text" class="form-control" value="<?php echo $shpCity; ?>" name="ShippingCity" id="ShippingCity">
                                            </div>
                                        </div>
										
										
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Shipping Zip</label>
                                                <input type="text" class="form-control" value="<?php echo $shpZip; ?>" name="ShippingZip" id="ShippingZip">
                                            </div>
                                        </div>
										
										
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Shipping Country</label>
                                                <input type="text" class="form-control" value="<?php echo $shpCountry; ?>" name="ShippingCountry" id="ShippingCountry">
                                            </div>
                                        </div>
										
										
										
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Shipping IP</label>
                                                <input type="text" class="form-control" value="<?php echo $shpIp; ?>" name="ShippingIp" id="ShippingIp">
                                            </div>
                                        </div>
										
										
                                    </div>
                                </div>
                                <div class="form-actions center" style="text-align:center">
                                    <button type="submit" class="btn green" id="btnSave" name="btnSave">Create Invoice</button>
                                    <input type="hidden" name="oldStatus" value="<? echo $pStatusId; ?>" />
                                    <input type="hidden" name="id" value="<? echo $id; ?>" />
                                    <input type="hidden" name="userId" value="<? echo $customerId; ?>" />
                                    <input type="hidden" name="isOnceDeducted" value="<? echo $isOnceDeducted; ?>" />
                                </div>
							</form>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<? include 'footer.php'; ?>
<? include 'jscomponents.php'; ?>

<script>
 $(document).ready(function () {
    let names = ["Sigma Plus 3 Days Digital License", "NCK Dongle", "Sigma Key", "Chimera Tool", "Borneo Schematics", "Octoplus Box"];

    $("#randomService").click(function () {
        let randomName = names[Math.floor(Math.random() * names.length)];
        $("#txtItemDesc").val(randomName);
    });
});
</script>    