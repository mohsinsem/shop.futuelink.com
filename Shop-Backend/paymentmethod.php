<?php
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$pMethod = $userName = $message = $fee = $vat = $desc = $existingImage = $rFee = $sFee = $apiUN = $apiPwd = $apiSign = '';
$disable = $feeType = $typeId = $auto = $signature = $vatCounty = $withdraw = $retail = $shop =  0;
if (isset($_POST['txtPM']))
{
	$pMethod = check_input($_POST['txtPM'], $objDBCD14->dbh);
	if(isset($_POST['chkDisable']))
		$disable = 1;
	$userName = check_input($_POST['txtUName'], $objDBCD14->dbh);
	$feePayMethTax = check_input($_POST['txtFeeTax'], $objDBCD14->dbh);
	$fee = check_input($_POST['txtFee'], $objDBCD14->dbh);
	$feeReal = check_input($_POST['txtFeeReal'], $objDBCD14->dbh);
	$flatReal = check_input($_POST['txtFlatReal'], $objDBCD14->dbh);
	$rFee = check_input($_POST['txtRFee'], $objDBCD14->dbh);
	$sFee = check_input($_POST['txtSFee'], $objDBCD14->dbh);
	$paymentCommission = check_input($_POST['txtpaymentCommission'], $objDBCD14->dbh);
	$desc = check_input($_POST['txtDesc'], $objDBCD14->dbh, 1);
	$apiUN = check_input($_POST['txtAPIUN'], $objDBCD14->dbh);
	$apiPwd = check_input($_POST['txtAPIPwd'], $objDBCD14->dbh);
    $apiUNDev = check_input($_POST['txtAPIUNDev'], $objDBCD14->dbh);
	$apiPwdDev = check_input($_POST['txtAPIPwdDev'], $objDBCD14->dbh);
	$apiSign = check_input($_POST['txtAPISign'], $objDBCD14->dbh);
	$apiSignDev = check_input($_POST['txtAPISignDev'], $objDBCD14->dbh);
	$typeId = check_input($_POST['typeId'], $objDBCD14->dbh);
	$withdraw = isset($_POST['chkWithdraw']) ? 1 : 0;
	$auto = isset($_POST['chkAuto']) ? 1 : 0;
	$signature = isset($_POST['chkSignature']) ? 1 : 0;
	$vatCounty = isset($_POST['chkVatCounty']) ? 1 : 0;
	$retail = isset($_POST['chkRetail']) ? 1 : 0;
	$shop = isset($_POST['chkShop']) ? 1 : 0;
	$linkPayment = isset($_POST['chkLinkPayment']) ? 1 : 0;
	$otherWebs = isset($_POST['chkOtherWebs']) ? 1 : 0;
	$shopCheckout = isset($_POST['chkShopCheckout']) ? 1 : 0;
	$addFunds = isset($_POST['chkAddFunds']) ? 1 : 0;
	$pacPurchase = isset($_POST['chkPacPurchase']) ? 1 : 0;
	$mode = isset($_POST['chkMode']) ? 1 : 0;
	$feeType = check_input($_POST['rdFeeType'], $objDBCD14->dbh);
	$minCred = check_input($_POST['minCred'], $objDBCD14->dbh);
	$maxCred = check_input($_POST['maxCred'], $objDBCD14->dbh);
	$vat = check_input($_POST['txtVat'], $objDBCD14->dbh);
	$flat = check_input($_POST['txtFlat'], $objDBCD14->dbh);
	$radarFee = check_input($_POST['txtRadarFee'], $objDBCD14->dbh);
	$existingImage = check_input($_POST['existingImage'], $objDBCD14->dbh);
	if(!is_numeric($vat))
		$vat  = 0;
	if(!is_numeric($flat))
		$flat  = 0;
	if(!is_numeric($radarFee))
		$radarFee  = 0;
	$massPayDays = isset($_POST['massPayDays']) ? check_input($_POST['massPayDays'], $objDBCD14->dbh) : '0';

	$message = '';
	$query = "SELECT PaymentMethodId FROM tbl_gf_payment_methods WHERE PaymentMethod = '$pMethod' AND DisablePaymentMethod = '$disable' AND PayMethodTypeId = '$typeId'";
	if($id > 0)
		$query .= " AND PaymentMethodId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->PaymentMethodId) && $row->PaymentMethodId != '')
		$message = "'$pMethod' $BE_GNRL_10"; 
	else
	{
		require('include/php/filemanager.php');
		$filemanager = new FileManager();

		if($id == 0)
		{
			$qry = "INSERT INTO tbl_gf_payment_methods (RadarFee, Fee, Vat,FeeReal, RetailFee, ShopFee, PaymentMethod, Username, PayMethodTypeId, DisablePaymentMethod, Description, APIUsername, APIPassword, APIUsernameDev, APIPasswordDev, APISignature, APISignatureDev, AutoPayment, ForRetail, ForShop, MassPaymentTime, FeeType, MinCredits, MaxCredits, IsWithDraw, Flat, FlatReal ,Signature,AllowCountryVat,IsOtherWeb,IsShopCheckout,IsAddFunds,IsPackagePurchase,IsLinkPayment,FeeTax,IsLiveMode,OwnerFeeComm) VALUES ('$radarFee', '$fee', '$feeReal', '$vat', '$rFee', '$sFee', '$pMethod', '$userName', '$typeId', '$disable', '$desc', '$apiUN', '$apiPwd', '$apiUNDev', '$apiPwdDev', '$apiSign', '$apiSignDev', '$auto', '$retail', '$shop', '$massPayDays', '$feeType', '$minCred', '$maxCred', '$withdraw', '$flat', '$flatReal', '$signature', '$vatCounty', '$otherWebs', '$shopCheckout', '$addFunds', '$pacPurchase', '$linkPayment', '$feePayMethTax', '$mode','$paymentCommission')";
			$id = $objDBCD14->lastInsertedId();
			if ($filemanager->getFileName('txtImage') != '')
				$file =	'payments/'.$id.$filemanager->getFileExtension("txtImage");
		}
		else
		{
			$qry = "UPDATE tbl_gf_payment_methods SET RadarFee = '$radarFee' ,Fee = '$fee' ,FeeReal = '$feeReal', RetailFee = '$rFee', ShopFee = '$sFee', PaymentMethod = '$pMethod', Username = '$userName', Vat = '$vat', 
			PayMethodTypeId = '$typeId', DisablePaymentMethod = '$disable', Description = '$desc', APIUsername = '$apiUN', APIPassword = '$apiPwd', APIUsernameDev = '$apiUNDev', APIPasswordDev = '$apiPwdDev', APISignature = '$apiSign', APISignatureDev = '$apiSignDev', 
			AutoPayment = '$auto', ForRetail = '$retail', ForShop = '$shop', MassPaymentTime = '$massPayDays', FeeType = '$feeType', MinCredits = '$minCred', MaxCredits = '$maxCred', IsWithDraw = '$withdraw' , Flat = '$flat' , FlatReal = '$flatReal' , Signature = '$signature' , AllowCountryVat = '$vatCounty' , IsOtherWeb = '$otherWebs' , IsShopCheckout = '$shopCheckout' , IsAddFunds = '$addFunds' , IsPackagePurchase = '$pacPurchase' , IsLinkPayment = '$linkPayment'  , FeeTax = '$feePayMethTax' , IsLiveMode = '$mode' , OwnerFeeComm = '$paymentCommission'
			WHERE PaymentMethodId = '$id'";

			if ($filemanager->getFileName('txtImage') != '')
				$file =	'payments/'.$id.$filemanager->getFileExtension("txtImage");
		}
		if($file != '')
		{
			$objDBCD14->execute("UPDATE tbl_gf_payment_methods SET PayImage = '$file' WHERE PaymentMethodId = '$id'");
		}
		if ($filemanager->getFileName('txtImage') != '')
		{
			if($existingImage != '')
				@unlink("../$UPLOAD_FOLDER$THEME/$existingImage");
			$filemanager->uploadAs('txtImage', "../$UPLOAD_FOLDER$THEME/$file");
		}
		$objDBCD14->execute($qry);
		$message = $BE_GNRL_11;
	}
}
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '$id'");
	if (isset($row->PaymentMethodId) && $row->PaymentMethodId > 0)
	{
		$pMethod = stripslashes($row->PaymentMethod);
		$userName = $row->Username;
		$disable = $row->DisablePaymentMethod;
		$fee = $row->Fee;
		$feeReal = $row->FeeReal;
		$radarFee = $row->RadarFee;
		$rFee = $row->RetailFee;
		$sFee = $row->ShopFee;
		$desc = stripslashes($row->Description);
		$vat = $row->Vat;
		$apiUN = stripslashes($row->APIUsername);
		$apiPwd = stripslashes($row->APIPassword);
        $apiUNDev = stripslashes($row->APIUsernameDev);
		$apiPwdDev = stripslashes($row->APIPasswordDev);
		$apiSign = stripslashes($row->APISignature);
		$apiSignDev = stripslashes($row->APISignatureDev);
		$typeId = $row->PayMethodTypeId;
		$auto = $row->AutoPayment;
		$signature = $row->Signature;
		$vatCounty = $row->AllowCountryVat;
		$massPayDays = $row->MassPaymentTime;
		$minCred = $row->MinCredits;
		$maxCred = $row->MaxCredits;
		$feeType = $row->FeeType;
		$withdraw = $row->IsWithDraw;
		$flat = $row->Flat;
		$linkPayment = $row->IsLinkPayment;
		$otherWebs = $row->IsOtherWeb;
		$shopCheckout = $row->IsShopCheckout;
		$addFunds = $row->IsAddFunds;
		$pacPurchase = $row->IsPackagePurchase;
		$flatReal = $row->FlatReal;
		$feePayMethTax = $row->FeeTax;
		$mode = $row->IsLiveMode;
		$paymentCommission = $row->OwnerFeeComm > 0 ? $row->OwnerFeeComm : '';
		
		if($row->PayImage != '')
			$existingImage = "$UPLOAD_FOLDER$THEME/".$row->PayImage;
	}
}
include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo $BE_PM_5; ?></h3>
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
                                <i class="fa fa-reorder"></i><? echo $BE_PM_5; ?>
                            </div>
                            <div class="actions">
                                <a href="paymentmethods.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId'].($typeId == 30 ? '&t=withdraw' : ''); ?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            <form class="form-horizontal" name="frm" method="post" id="frm" enctype="multipart/form-data">
                                <input type="hidden" id="id" name="id" value="<?php echo($id); ?>" />
                                <input type="hidden" id="existingImage" name="existingImage" value="<?php echo $existingImage; ?>">
								<div class="form-body">
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Mode:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="Live" data-off-label="Test">
                                                <input type="checkbox" name="chkMode" id="chkMode" <?php echo $mode == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_LBL_365; ?>:*</label>
                                        <div class="col-md-4">
                                            <select name="typeId" id="typeId" class="form-control select2me">
                                            	<option value="0">Select...</option>
                                                <? FillCombo($typeId, 'SELECT PayMethodTypeId AS Id, PayMethodType AS Value FROM tbl_gf_pay_method_types ORDER BY PayMethodType', $objDBCD14); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_PM_5; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Payment Method" maxlength="100" name="txtPM" id="txtPM" value="<?php echo($pMethod);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="txtImage" class="col-md-3 control-label"><? echo $BE_N_3; ?>:</label>
                                        <div class="col-md-9">
                                            <input type="file" id="txtImage" name="txtImage">
                                            <p class="help-block">
                                                .jpg, .gif, .png
                                                <br />IDEAL Size: Width = 120, Height = Around 80
                                            </p>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_PM_3; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Username" maxlength="255" name="txtUName" id="txtUName" value="<? echo($userName);?>"  />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Mass Payment Fee Type:</label>
                                        <div class="col-md-6 radio-list">
                                            <label class="radio-inline">
                                            <input type="radio" name="rdFeeType" value="0" checked />Fee Applied By PayPal </label>
                                            <label class="radio-inline">
                                            <input type="radio" name="rdFeeType" value="1" <? if($feeType == '1') echo 'checked'; ?> />Fee Set In Backend </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_LBL_125; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Payment Fee" maxlength="5" name="txtFee" id="txtFee" value="<?php echo($fee);?>" required="required" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Payment Fee Actual:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Payment Fee Actual" maxlength="5" name="txtFeeReal" id="txtFeeReal" value="<?php echo($feeReal);?>" required="required" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Payment Fee Charge in % as TAX:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Payment Fee in Percent" maxlength="2" name="txtFeeTax" id="txtFeeTax" value="<?php echo($feePayMethTax);?>" required="required" />
                                        </div>
                                    </div>
									<!--
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">VAT (If any):</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter VAT" maxlength="5" name="txtVat" value="<?php //echo($vat);?>" />
                                        </div>
                                    </div>
									-->
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Flat (If any) $:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Flat Amount in $" maxlength="5" name="txtFlat" value="<?php echo($flat);?>" />
                                        </div>
                                    </div>
									
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Flat Actual:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Flat Actual" maxlength="5" name="txtFlatReal" id="txtFlatReal" value="<?php echo($flatReal);?>" required="required" />
                                        </div>
                                    </div>
									<? if($id == 38){ ?>
										<div class="form-group">
											<label class="col-md-3 control-label">Radar Fee (If any) $:</label>
											<div class="col-md-4">
												<input type="text" class="form-control" placeholder="Enter Radar Fee Amount in $" maxlength="5" name="txtRadarFee" value="<?php echo($radarFee);?>" />
											</div>
											
											<label class="col-md-2 control-label" style="text-align: left; ">Fixed Amount</label>
										</div>
									<? } ?>
									
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Retail Payment Fee:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Retail Fee" maxlength="5" name="txtRFee" id="txtRFee" value="<?php echo($rFee);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Shop Payment Fee:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter Shop Payment Fee" maxlength="5" name="txtSFee" id="txtSFee" value="<?php echo($sFee);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                    <label class="col-md-3 control-label">Marchant Fees (%):*</label>
                                    <div class="col-md-4">
                                         <input type="text" class="form-control" placeholder="Marchant Fees" name="txtpaymentCommission" id="txtpaymentCommission" maxlength="50" value="<?php echo($paymentCommission);?>" >
                                    </div>
                                    <span class="help-block text-danger" style=" color: red; font-weight: 600; ">
                                            If you make this empty then Fee will not apply ( This is only for Other webs & links payment).
                                    </span>
                                </div> 
                                    <div class="form-group" <? if($typeId != '2') echo ' style="display:none;"';?> id="dvMP">
                                        <label class="col-md-3 control-label">Mass Payment Expiry:</label>
                                        <div class="col-md-4">
                                            <select id="massPayDays" name="massPayDays" class="form-control select2me" data-placeholder="Select...">
                                                <option value="0" <? if($massPayDays == '0') echo 'selected';?>>Do Not Apply</option>
                                                <option value="1" <? if($massPayDays == '1') echo 'selected';?>>1 Day</option>
                                                <option value="2" <? if($massPayDays == '2') echo 'selected';?>>2 Days</option>
                                                <option value="3" <? if($massPayDays == '3') echo 'selected';?>>3 Days</option>
                                                <option value="4" <? if($massPayDays == '4') echo 'selected';?>>4 Days</option>
                                                <option value="5" <? if($massPayDays == '5') echo 'selected';?>>5 Days</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Live <? echo $BE_LBL_730; ?>:</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control" placeholder="Enter <? echo $BE_LBL_730; ?>"  name="txtAPIUN" value="<?php echo($apiUN);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Live <? echo $BE_LBL_731; ?>:</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control" placeholder="Enter <? echo $BE_LBL_731; ?>"  name="txtAPIPwd" value="<?php echo($apiPwd);?>" />
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Live <? echo $BE_LBL_732; ?>:</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control" placeholder="Enter Live <? echo $BE_LBL_732; ?>" maxlength="100" name="txtAPISign" value="<?php echo($apiSign);?>" />
                                        </div>
                                    </div>

                                    <div class="form-group" style=" background: #26323821; font-weight: 800; padding: 6px 0px; ">
                                        <label class="col-md-3 control-label" style=" font-weight: 700; ">Testing <? echo $BE_LBL_730; ?>:</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control" placeholder="Enter <? echo $BE_LBL_730; ?>"  name="txtAPIUNDev" value="<?php echo($apiUNDev);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group" style=" background: #26323821; font-weight: 800; padding: 6px 0px; ">
                                        <label class="col-md-3 control-label" style=" font-weight: 700; ">Testing <? echo $BE_LBL_731; ?>:</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control" placeholder="Enter <? echo $BE_LBL_731; ?>"  name="txtAPIPwdDev" value="<?php echo($apiPwdDev);?>" />
                                        </div>
                                    </div>

                                    
                                    <div class="form-group" style=" background: #26323821; font-weight: 800; padding: 6px 0px; ">
                                        <label class="col-md-3 control-label" style=" font-weight: 700; ">Testing <? echo $BE_LBL_732; ?>:</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control" placeholder="Enter Testing <? echo $BE_LBL_732; ?>" maxlength="100" name="txtAPISignDev" value="<?php echo($apiSignDev);?>" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo 'Minimum Credits'; ?>:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter <? echo 'Minimum Credits'; ?>" maxlength="100" name="minCred" value="<?php echo($minCred);?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo 'Maximum Credits'; ?>:</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" placeholder="Enter <? echo 'Maximum Credits'; ?>" maxlength="100" name="maxCred" value="<?php echo($maxCred);?>" />
                                        </div>
                                    </div>
									<div class="form-group">
										<label class="control-label col-md-3"><? echo $BE_CR_2; ?>:</label>
										<div class="col-md-9">
											<textarea class="ckeditor form-control" name="txtDesc" rows="6"><? echo $desc; ?></textarea>
										</div>
									</div>

                                  
                                
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Signature:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkSignature" id="chkSignature" <?php echo $signature == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Allow Country VAT:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkVatCounty" id="chkVatCounty" <?php echo $vatCounty == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Auto Payments:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkAuto" id="chkAuto" <?php echo $auto == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">For Only Withdraw:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkWithdraw" id="chkWithdraw" <?php echo $withdraw == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Show on Link Payment</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkLinkPayment" id="chkLinkPayment" <?php echo $linkPayment == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Show on Other Webs checkout</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkOtherWebs" id="chkOtherWebs" <?php echo $otherWebs == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Show on Ecommerece checkout</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkShopCheckout" id="chkShopCheckout" <?php echo $shopCheckout == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Show on Add Funds</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkAddFunds" id="chkAddFunds" <?php echo $addFunds == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Show on Package Purchasing</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkPacPurchase" id="chkPacPurchase" <?php echo $pacPurchase == 1 ? 'checked' : '';?> class="toggle"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_GNRL_1; ?>:</label>
                                        <div class="col-md-4">
                                            <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                <input type="checkbox" name="chkDisable" id="chkDisable" <?php echo $disable == 1 ? 'checked' : '';?> class="toggle"/>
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
<script language="javascript" src="include/js/modules/paymentmethod.js?v=<?=filemtime('include/js/modules/paymentmethod.js');?>"></script>