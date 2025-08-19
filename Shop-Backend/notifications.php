<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-reorder"></i>Notifications
        </div>
    </div>
    <div class="portlet-body form">
        <div class="form-body" style="height: 290px;">
		  <div class="col-md-6">
			<h3><strong>Mobile Notification</strong></h3>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable New Order'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkMobNewOrder" id="chkMobNewOrder" <?php echo $mob_new_order == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Merchant Payments'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkMobPayments" id="chkMobPayments" <?php echo $mob_payments == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Successful Login'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkMobSuccessLogin" id="chkMobSuccessLogin" <?php echo $mob_success_login == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Failure Login'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkMobFailureLogin" id="chkMobFailureLogin" <?php echo $mob_failure_login == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Block Account'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkMobBlocAccount" id="chkMobBlocAccount" <?php echo $mob_block_account == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Transfer Funds'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkMobTransferFunds" id="chkMobTransferFunds" <?php echo $mob_transfer == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
         </div>
		 
         <div class="col-md-6">
			<h3><strong>WhatsApp Notification</strong></h3>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable New Order'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkWaNewOrder" id="chkWaNewOrder" <?php echo $wa_new_order == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Merchant Payments'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkWaPayments" id="chkWaPayments" <?php echo $wa_payments == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Successful Login'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkWaSuccessLogin" id="chkWaSuccessLogin" <?php echo $wa_success_login == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Failure Login'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkWaFailureLogin" id="chkWaFailureLogin" <?php echo $wa_failure_login == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Block Account'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkWaBlocAccount" id="chkWaBlocAccount" <?php echo $wa_block_account == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-6 control-label"><?php echo 'Enable Transfer Funds'; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkWaTransferFunds" id="chkWaTransferFunds" <?php echo $wa_transfer == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
		 </div>
			
        </div>
		
        <div class="form-actions fluid">
            <div class="col-md-offset-4 col-md-8">
                <button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> id="btnNotification" name="btnNotification" class="btn green"><? echo $BE_LBL_72; ?></button>
                <img id="imgNotification" style="display:none;" src="../assets/img/loading.gif" border="0" alt="Please wait..." />
            </div>
        </div>
		
    </div>
</div>