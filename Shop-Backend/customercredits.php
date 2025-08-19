<?php
include 'header.php';
$customerId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$count = 0;
$transactionId = $message = $newCredits = $msg = $userName = $name = $messageError = '';
$ARR_KEYS = getDataEncKeys($objDBCD14);

if(isset($_POST['txtCredits']) && isset($_SESSION['PMNT_WB_BckId']))
{
	$newCredits = isset($_POST['txtCredits']) ? check_input($_POST['txtCredits'], $objDBCD14->dbh) : 0;
	if(!is_numeric($newCredits) && strlen($newCredits) >= 7)
	{
		$message = $BE_LBL_22;
	}
	else if(is_numeric($newCredits))
	{
		if($newCredits > 0)
		{
			$credits = 0;
			$updatedCredits = 0;
			if(is_numeric($newCredits))
			{
				$comments = isset($_POST['txtComments']) ? check_input($_POST['txtComments'], $objDBCD14->dbh) : '';
				$transId = isset($_POST['txtTransactionId']) ? check_input($_POST['txtTransactionId'], $objDBCD14->dbh) : '';
				$pStatusId = isset($_POST['pStatusId']) ? check_input($_POST['pStatusId'], $objDBCD14->dbh) : 0;
				$pMethodId = isset($_POST['pMethodId']) ? check_input($_POST['pMethodId'], $objDBCD14->dbh) : 0;
				$userEmail = isset($_POST['userEmail']) ? check_input($_POST['userEmail'], $objDBCD14->dbh) : '';
				$fName = isset($_POST['fName']) ? check_input($_POST['fName'], $objDBCD14->dbh) : '';
				$lName = isset($_POST['lName']) ? check_input($_POST['lName'], $objDBCD14->dbh) : '';
				$fees = isset($_POST['txtFee']) ? check_input($_POST['txtFee'], $objDBCD14->dbh) : 0;
				$currDtTm = setDtTmWRTYourCountry($objDBCD14);
				$arrCurrDt = explode(' ', $currDtTm);
				$currDt = $arrCurrDt[0];
				
				// check if transactionId is exist in system
				if($transId){
					$rowTransaction = $objDBCD14->queryUniqueObject("SELECT A.TransactionId,A.OrderPaymentId FROM tbl_gf_order_payments A WHERE TransactionId = '$transId' AND OrderPaymentId != '$id'");
				}	
				
				if(isset($rowTransaction->TransactionId)){
					$messageError = $rowTransaction->TransactionId . ' already exist';
				}
				else{
					
					$rowUser = $objDBCD14->queryUniqueObject("SELECT A.* , B.Country  FROM tbl_gf_customers A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE CustomerId = '$customerId'");
				
					if (isset($rowUser->CustomerId) && $rowUser->CustomerId != '')
					{
						$FirstName 	= $fName;
						$LastName 	= $lName;
						
						$FullName   = $FirstName . ' ' . $LastName;
						$Phone 		= $rowUser->Phone;
						$Address 	= $rowUser->Address;
						$City 		= $rowUser->City;
						$State 		= $rowUser->State;
						$Zip 		= $rowUser->Zip;
						$Country 	= $rowUser->Country;
					}
					if($_POST['rdCrdType'] == '0')
					{
						$pStatusId = isset($_POST['pStatusId']) ? check_input($_POST['pStatusId'], $objDBCD14->dbh) : 0;
						if($pStatusId == '2')
							$pMethodId = isset($_POST['pMethodId']) ? check_input($_POST['pMethodId'], $objDBCD14->dbh) : 0;
						else
							$pMethodId = 0;
						
						$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (TransactionId,OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus,CustomerId, ByAdmin, Fee,Comments,ShippingAddress,ShippingCity,ShippingState,ShippingZip,ShippingCountry,ShippingFName,ShippingEmail,PayerEmail) VALUES ('$transId','$newCredits', '$newCredits', '$fName', '$lName', '$userEmail', '$pMethodId', '$currDtTm', 'USD','$pStatusId', '$customerId', '1', '0','$comments','$Address','$City','$State','$Zip','$Country','$FullName','$userEmail','$userEmail')");
						$invId = $objDBCD14->lastInsertedId();
						updateCustomerBalance($invId, $customerId, 'add', $objDBCD14, $newCredits, $comments,'',1);
						$type = 'added';
						$msg = " (Invoice #$invId)";
					}
					else if($_POST['rdCrdType'] == '1')
					{
						// Withdraw Fee No
						if($_POST['feeCrdType'] == 0){
							$fees = 0;
						}
						else{
							
							// If fee addded, 7 is for Withdraw
							$newCredits = $newCredits + $fees;
						}
						updateCustomerBalance(0, $customerId, 'rebate', $objDBCD14, $newCredits, $comments,$fees,7);
						$type = 'rebated';
						$pStatusId = '3';
						$pMethodId = 0;
					}
					$message = "<b>$newCredits</b> credits have been successfully $type for $fName $lName <b>$msg</b>";
					if(isset($_POST['chkEmail']) && $_POST['rdCrdType'] == '0')
					{
						if($userEmail != '' && $invId != '')
						{
							if($pMethodId > 0)
							{
								$rwPM = $objDBCD14->queryUniqueObject("SELECT PaymentMethod FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 
											AND PaymentMethodId = '$pMethodId'");
								$paymentMethod = $rwPM->PaymentMethod;
							}
							else
								$paymentMethod = '-';
							invoiceEmail($userEmail, $_POST['user_name'], $invId, $newCredits, $newCredits, 'USD', $currDt, $paymentMethod, $objDBCD14, '6', '', '', $message,'',$transId);
						}
					}
				}
			}
		}
		else
		{
			$message = $BE_LBL_23;
		}
	}
}
$USER_EMAIL = '';
$myCredits = '0';
if($customerId > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT CustomerId, UserName, FirstName, LastName, Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
	if (isset($row->CustomerId) && $row->CustomerId != '')
	{
		$USER_EMAIL = $row->UserName;
		$fName = stripslashes($row->FirstName);
		$lName = stripslashes($row->LastName);
		if($row->Balance != '')
		{
			$myCredits = decryptFormData($row->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
		}
	}
	if($myCredits == '')
		$myCredits = '0';
}
include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo $BE_LBL_537; ?></h3>
				</div>
			</div>
			<?
            $USER_ID_BTNS = $customerId;
            if($USER_ID_BTNS > 0)
               include 'userbtns.php';
            ?>
			<div class="row">
				<div class="col-md-12">
					<? 
						if($message != '')
                          echo '<div class="alert alert-success">'.$message.'</div>'; 
						if($messageError != '')
                          echo '<div class="alert alert-danger">'.$messageError.'</div>'; 
					 
					 ?>
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i><? echo $BE_LBL_537; ?>
                            </div>
							<div class="actions">
								<a href="customers.php?frmId=26&fTypeId=5" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
							</div>
                        </div>
                        <div class="portlet-body form">
                            <form class="form-horizontal" method="post" name="frmAddCredits" id="frmAddCredits" action="customercredits.php">
                               <input type="hidden" value="<?php echo $customerId; ?>" name="userId" />
                               <input type="hidden" value="<?php echo $USER_EMAIL; ?>" name="userEmail" />
                               <input type="hidden" value="<?php echo $fName; ?>" name="fName" />
                               <input type="hidden" value="<?php echo $lName; ?>" name="lName" />
                               <input type="hidden" value="" id="hdPSTXT" name="hdPSTXT" />
                               
								<div class="form-body">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Current Balance:</label>
                                        <div class="col-md-4">
                                            <p class="form-control-static"><?php echo roundMe($myCredits). ' USD'; ?></p>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"><?php echo $BE_USR_25; ?>:</label>
                                        <div class="col-md-4 radio-list">
                                            <label class="radio-inline">
                                            <input type="radio" name="rdCrdType" id="rdCrdType1" value="0" checked /><?php echo $BE_GNRL_14; ?> </label>
                                            <label class="radio-inline">
                                            <input type="radio" name="rdCrdType" id="rdCrdType2" value="1" /><?php echo $BE_USR_26; ?> </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"><? echo $BE_USR_10; ?>:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" maxlength="6" name="txtCredits" id="txtCredits" value="<?php echo($newCredits);?>" />
                                        </div>
                                    </div>
									
									<div  id="feesDiv">
											
										<div class="form-group">
											<label class="col-md-4 control-label">Allow Profit/Withdraw Fee:</label>
											<div class="col-md-4 radio-list">
												<label class="radio-inline">
												<input type="radio" name="feeCrdType" id="feeCrdType1" value="0" checked />No</label>
												<label class="radio-inline">
												<input type="radio" name="feeCrdType" id="feeCrdType2" value="1" />Yes</label>
											</div>
										</div>
										
										<div class="form-group" id="feesDivSection">
											<label class="col-md-4 control-label">Fees:</label>
											<div class="col-md-4">
												<input type="text" class="form-control" maxlength="6" name="txtFee" id="txtFee" value="<?php echo($fee);?>" />
											</div>
										</div>
                                    </div>
                                    <div class="form-group" id="dvPS">
                                        <label class="col-md-4 control-label"><? echo $BE_LS_7; ?>:*</label>
                                        <div class="col-md-4">
                                            <select name="pStatusId" id="pStatusId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_257; ?>">
                                                <option value="0"><? echo $BE_LBL_257; ?></option>
												<?php FillCombo(0, 'SELECT PaymentStatusId AS Id, PaymentStatus As Value FROM tbl_gf_payment_status 
													WHERE PaymentStatusId IN (1, 2) AND DisablePaymentStatus = 0 ORDER BY PaymentStatus', $objDBCD14); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group" id="scPMethod" name="scPMethod" style="display:none;">
                                        <label class="col-md-4 control-label"><? echo $BE_PM_5; ?>:</label>
                                        <div class="col-md-4">
                                            <select name="pMethodId" id="pMethodId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>">
                                                <option value="0"><? echo $BE_LBL_256; ?></option>
                                                <?php FillCombo(0, 'SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 ORDER BY PaymentMethod', $objDBCD14); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group" id="dvTrans">
                                        <label class="col-md-4 control-label"><? echo $BE_PM_12; ?>:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="txtTransactionId" id="txtTransactionId" maxlength="50" value="<?php echo($transactionId);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"><? echo $BE_GNRL; ?>:</label>
                                        <div class="col-md-4">
                                            <textarea class="form-control" rows="3" id="txtComments" name="txtComments"><? echo @$comments; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"><? echo $BE_LBL_376; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" id="chkEmail" name="chkEmail" checked="checked" class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions fluid">
                                    <div class="col-md-offset-4 col-md-9">
                                        <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/user.js?v=<?=rand_string(5);?>"></script>