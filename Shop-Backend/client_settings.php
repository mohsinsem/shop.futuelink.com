<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-reorder"></i>Client
        </div>
    </div>
    <div class="portlet-body form">
        <div class="form-body">
			<div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Enable Registraton'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkRegistration" id="chkRegistration" <?php echo $registration == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'OTP Registraton'; ?>:</label>
                <div class="col-md-4">
                    <select class="form-control" name="chkOtp" id="chkOtp">
                        <option value="0" <? echo ($otpType == 0 ? 'selected' : ''); ?>>Off</option>
                        <option value="1" <? echo ($otpType == 1 ? 'selected' : ''); ?>>OTP Mobile</option>
                        <option value="2" <? echo ($otpType == 2 ? 'selected' : ''); ?>>OTP Email</option>
                        <option value="3" <? echo ($otpType == 3 ? 'selected' : ''); ?>>OTP WhatsApp</option>
                    </select>
                </div>
            </div>

			<div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Active on Admin Approval'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkAdminApproval" id="chkAdminApproval" <?php echo $adminApproval == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Enable Registraton Files Validation'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkValidation" id="chkValidation" <?php echo $validation == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Enable 1st login Email on New Registrations'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkFirstLogin" id="chkFirstLogin" <?php echo $firstLogin == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Enable Transfer Funds on New Registrations'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkTransferFunds" id="chkTransferFunds" <?php echo $transferFunds == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Enable Add Funds on New Registrations'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkAddFunds" id="chkAddFunds" <?php echo $addFunds == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Enable Allow Pay From Url on New Registrations'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkAllowPayUrl" id="chkAllowPayUrl" <?php echo $payUrl == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Enable Allow WithDraw on New Registrations'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkAllowWithDraw" id="chkAllowWithDraw" <?php echo $withdraw == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Can Login from other country?'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkCanLoginFrmOtherCntry" id="chkCanLoginFrmOtherCntry" <?php echo $otherCountry == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Allow login with facebook'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkCanLoginFrmFacebook" id="chkCanLoginFrmFacebook" <?php echo $loginWithFb == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Allow login with google(+)'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkCanLoginFrmGoogle" id="chkCanLoginFrmGoogle" <?php echo $loginWithGoogle == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			
			<div class="form-group">
                <label class="col-md-3 control-label">Default Merchant Services:*</label>
                <div class="col-md-4">
                    <input type="number" class="form-control" placeholder="Enter default number of services can add" maxlength="1000" name="txtDefaultMercServ" id="txtDefaultMercServ" value="<?php echo($defaultServices);?>" >
                </div>
            </div>
			
        </div>
		
		<div class="form-group">
			<label class="col-md-3 control-label">Refund Invoice Note:</label>
			<div class="col-md-6">
				<textarea class="form-control" rows="5" id="txtRefundNote" name="txtRefundNote"><? echo $refundNote; ?></textarea>
			</div>
		</div>
		
        <div class="form-actions fluid">
            <div class="col-md-offset-4 col-md-8">
                <button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> id="btnClient" name="btnClient" class="btn green"><? echo $BE_LBL_72; ?></button>
                <img id="imgClient" style="display:none;" src="../assets/img/loading.gif" border="0" alt="Please wait..." />
            </div>
        </div>
		
    </div>
</div>