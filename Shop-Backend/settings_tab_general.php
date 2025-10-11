<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-reorder"></i><?php echo $BE_LBL_500; ?>
        </div>
    </div>
    <div class="portlet-body form">
        <div class="form-body">
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_MR_28; ?>:*</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter text" maxlength="100" name="txtCompany" id="txtCompany" value="<?php echo($company);?>" >
                    <input type="hidden" id="customDsgn" name="customDsgn" value="<? echo $customDesign; ?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_MR_29; ?>:*</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter text" maxlength="100" name="txtFName" id="txtFName" value="<?php echo($fromName);?>">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_MR_31; ?>:*</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter text" name="txtURL" maxlength="100" id="txtURL" value="<?php echo($url);?>">
                </div>
                <span class="help-block">
                    www.example.com
                </span>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Admin Panel Title:*</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter Admin Panel Title" maxlength="100" name="txtATitle" id="txtATitle" value="<? echo $aTitle;?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Website Title:*</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter Website Title" maxlength="100" name="txtSTitle" id="txtSTitle" value="<? echo $sTitle;?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Shop Website Title:*</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter Shop Website Title" maxlength="100" name="txtShTitle" id="txtShTitle" value="<? echo $shopSTitle;?>" />
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-3 control-label">Copyrights:*</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter Copyrights" maxlength="100" name="txtCopyright" id="txtCopyright" value="<? echo $copyRights;?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_MR_30; ?>:*</label>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="fa fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control" placeholder="Email Address" name="txtFEmail" id="txtFEmail" maxlength="50" value="<?php echo($fromEmail);?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">To Email:*</label>
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="fa fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control" placeholder="To Email Address" name="txtTEmail" id="txtTEmail" maxlength="100" value="<?php echo($toEmail);?>" >
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Contact Us Email:*</label>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="fa fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control" placeholder="To Email Address" name="txtCUEmail" id="txtCUEmail" maxlength="50" value="<?php echo($contactEmail);?>" >
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_USR_6; ?>:</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter text" name="txtPhone" maxlength="50" id="txtPhone" value="<?php echo($phone);?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'PK ' .  $BE_USR_6; ?>:</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter text" name="txtPhonePk" maxlength="50" id="txtPhonePk" value="<?php echo($phonePk);?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Google Captcha Site Key:*</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter Google Captcha Site Key" name="txtGCSiteKey" maxlength="100" id="txtGCSiteKey" required="required" value="<? echo($gCaptchaSiteKey);?>" />
                </div>
                <span class="help-block">
                    <a target="_blank" href="https://www.google.com/recaptcha/admin#list" style="text-decoration:underline;">Get Google Captcha Keys</a>
                    <br />Register your site here by choosing the option reCAPTCHA V2
                </span>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Google Captcha Secret Key:*</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter Google Captcha Secret Key" name="txtGCSecKey" maxlength="100" id="txtGCSecKey" required="required" value="<? echo($gCaptchaSecretKey);?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><? echo $BE_LBL_39; ?>:</label>
                <div class="col-md-2">
                    <select id="dtTmDiffType" name="dtTmDiffType" class="form-control select2me">
                        <option value="0" selected >Choose</option>
                        <option value="+" <?php if($dtTmDiffType == '+') echo 'selected';?>>Add</option>
                        <option value="-" <?php if($dtTmDiffType == '-') echo 'selected';?>>Subtract</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select id="dtTmDiffHours" name="dtTmDiffHours" class="form-control select2me">
                        <option value="0" selected >Choose</option>
                        <?
                            for($z = 1; $z <= 24; $z++)
                            {
                                $selected = '';
                                if($dtTmDiffHours == $z)
                                    $selected = 'selected';
                                echo '<option value="'.$z.'" '.$selected.'>'.$z.'</option>';
                            }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select id="dtTmDiffMins" name="dtTmDiffMins" class="form-control select2me">
                        <option value="0" selected >Choose</option>
                        <?
                            for($z = 1; $z <= 60; $z++)
                            {
                                $selected = '';
                                if($dtTmDiffMins == $z)
                                    $selected = 'selected';
                                echo '<option value="'.$z.'" '.$selected.'>'.$z.'</option>';
                            }
                        ?>
                    </select>
                </div>
                <span class="help-block">
                    <? echo "$BE_LBL_607: ".date('Y-m-d H:i:s'); ?>
                </span>
            </div>
            <!--            
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_LBL_39; ?>:</label>
                <div class="col-md-4">
      				<input class="form-control form-control-inline input-largest date-picker" type="text" name="txtLclDt" id="txtLclDt" value="<? echo($lclDt);?>" readonly />
                </div>
                <div class="col-md-2">
                    <div class="input-group bootstrap-timepicker">
                        <input type="text" class="form-control timepicker-24" name="txtLclTm" id="txtLclTm" value="<? echo $lclTm; ?>">
                        <span class="input-group-btn">
                            <button class="btn default" type="button"><i class="fa fa-clock-o"></i></button>
                        </span>
                    </div>
                </div>
                <span class="help-block">
                    <? echo "$BE_LBL_607: ".date('Y-m-d H:i:s'); ?>
                </span>
            </div>-->
            <div class="form-group">
                <label class="col-md-3 control-label">Email Signature:</label>
                <div class="col-md-4">
                    <textarea class="form-control" rows="5" id="txtSignature" name="txtSignature"><? echo replaceBRTag($signature); ?></textarea>
                </div>
            </div>
            <!--
			<div class="form-group">
                <label class="col-md-3 control-label"><?php //echo $BE_LBL_633; ?>:</label>
                <div class="col-md-4">
                    <textarea class="form-control" rows="3" id="txtInvPayTo" name="txtInvPayTo"><?php //echo $payTo; ?></textarea>
                </div>
            </div>
			-->
            
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_LBL_153; ?>:</label>
                <div class="col-md-4">
                    <textarea class="form-control" rows="3" id="txtAddress" name="txtAddress"><?php echo $address; ?></textarea>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'PK ' . $BE_LBL_153; ?>:</label>
                <div class="col-md-4">
                    <textarea class="form-control" rows="3" id="txtAddressPk" name="txtAddressPk"><?php echo $addressPk; ?></textarea>
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Login Attempts'; ?>:</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter text" name="txtLoginAttempts" maxlength="50" id="txtLoginAttempts" value="<?php echo($loginAttempts);?>" />
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Bank Name'; ?>:</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter text" name="txtBankName" maxlength="50" id="txtBankName" value="<?php echo($bankName);?>" />
                </div>
            </div>
			<div class="form-group">
                <label class="col-md-3 control-label"><?php echo 'Account Details'; ?>:</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Enter text" name="txtAccountDetails" maxlength="100" id="txtAccountDetails" value="<?php echo($accountInfo);?>" />
                </div>
            </div>
			
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_LBL_581; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkRtl" id="chkRtl" <?php echo $retail == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_LBL_804; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkKB" id="chkKB" <?php echo $knowledgeBase == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_LBL_805; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkTcktSys" id="chkTcktSys" <?php echo $ticketSys == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_MR_HD_9; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkFAQs" id="chkFAQs" <?php echo $faqs == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $BE_LBL_806; ?>:</label>
                <div class="col-md-4">
                    <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                        <input type="checkbox" name="chkVdeos" id="chkVdeos" <?php echo $videos == 1 ? 'checked' : '';?> class="toggle"/>
                    </div>
                </div>
            </div>
            
			<div class="form-group">
                <label class="col-md-3 control-label">Fee while transfering credits in User Accounts:*</label>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-addon">
                        </span>
                        <input type="email" class="form-control" placeholder="Fee Transfering" name="crdtsTrnsfrFee" id="txtCrdtsTrsfrFee" maxlength="50" value="<?php echo($crdtsTrnsfrFee);?>" >
                    </div>
                </div>
				<span class="help-block">
                    % - If you want to set a fee while transfering credits in to user accounts!
                </span>
            </div>
			
			<div class="form-group">
                <label class="col-md-3 control-label">Delete Admin Notes After Days</label>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Delete Notes After Days" name="notesDeleteDays" maxlength="100" id="notesDeleteDays" value="<? echo($notesDeleteDays);?>" >
                </div>
                <span class="help-block">
                    days
                </span>
            </div>
			
			<div class="form-group">
                <label class="col-md-3 control-label">Notify Admin When Minimum % Stock Left:*</label>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-addon">
                        </span>
                        <input type="number" class="form-control" placeholder="Minimum % Stock" name="minStockLeftPercent" id="minStockLeftPercent" maxlength="50" value="<?php echo($minStockLeftPercent);?>" >
                    </div>
                </div>
				<span class="help-block">
                    %
                </span>
            </div>

            <div class="form-group">
                <label class="col-md-3 control-label">Other webs user attempt:</label>
                <div class="col-md-4">
                    <select name="otherWebAttempt" id="otherWebAttempt" class="form-control">
                        <? 
                        for ($i = 1; $i <= 20; $i++) {
                            $selected = '';
                            if($otherWebAttempt == $i){
                                $selected = 'selected="selected"';
                            }
                            echo '<option value="'.$i.'" '.$selected.'>'.$i.'</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>  

            <div class="form-group">
                <label class="col-md-3 control-label">Other webs user attempt block time:</label>
                <div class="col-md-4">
                    <select name="otherWebAttemptTime" id="otherWebAttemptTime" class="form-control">
                        <? 
                        for ($i = 5; $i <= 60; $i += 5) {
                            $selected = '';
                            if($otherWebAttemptTime == $i){
                                $selected = 'selected="selected"';
                            }
                            echo '<option value="'.$i.'" '.$selected.'>'.$i.' Minutes</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>    
            
			<!-- <div class="form-group">
                <label class="col-md-3 control-label">Payment Commission Fees (%):*</label>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-addon">
                        </span>
                        <input type="number" class="form-control" placeholder="Payment Commission Fees" name="paymentCommission" id="paymentCommission" maxlength="50" value="<?php echo($paymentCommission);?>" >
                    </div>
                </div>
				<span class="help-block">
                    %
                </span>
            </div> -->
            
			
			<!--
			<div class="form-group">
                <label class="col-md-3 control-label">Minimum Withdraw Amount:*</label>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-addon">
                        </span>
                        <input type="email" class="form-control" placeholder="Minimum Withdraw Amount" name="minWithrawAmount" id="minWithrawAmount" maxlength="50" value="<?php echo($minWithrawAmount);?>" >
                    </div>
                </div>
				<span class="help-block">
                </span>
            </div>
			-->
        </div>
        <div class="form-actions fluid">
            <div class="col-md-offset-4 col-md-8">
                <button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> id="btnGeneral" name="btnGeneral" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><?php echo $BE_LBL_72; ?></button>
                <div style="display:none;" id="dvLoader"><img src="../assets/img/loading.gif" border="0" alt="Please wait..." /></div>
            </div>
        </div>
    </div>
</div>