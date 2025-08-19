<div class="tab-pane" id="tab_1_3">
    <div class="row profile-account">
        <div class="col-md-3">
            <ul class="ver-inline-menu tabbable margin-bottom-10">
                <li class="active">
                    <a data-toggle="tab" href="#tab_1-1">
                    <i class="fa fa-cog"></i> <? echo $BE_LBL_328; ?> </a>
                    <span class="after">
                    </span>
                </li>
                <li>
                    <a data-toggle="tab" href="#tab_1-5"><i class="fa fa-pencil"></i> <? echo $BE_LBL_310; ?></a>
                </li>
                <li>
                    <a data-toggle="tab" href="#tab_1-2"><i class="fa fa-lock"></i> <? echo $BE_PWD_HEADING; ?></a>
                </li>
                <li>
                    <a data-toggle="tab" href="#tab_1-3"><i class="fa fa-eye"></i> <? echo $BE_LBL_391; ?></a>
                </li>
                <li>
                    <a data-toggle="tab" href="#tab_1-4"><i class="fa fa-envelope"></i> Send Custom Email</a>
                </li>
                <li>
                    <a data-toggle="tab" href="#tab_1-6"><i class="fa fa-dollar"></i> Remove Payment Methods</a>
                </li>
                <li>
                    <a data-id="<? echo stripslashes(base64_encode($USER_ID_BTNS.'|'.$name));?>" data-name="<? echo stripslashes($name);?>" href="javascript:void(0);" class="showPayTabCustomerLink"><i class="fa fa-copy"></i> Payment Link</a>
                </li>
                <li>
                    <a data-name="<? echo $name;?>" store-name="<? echo $storeName;?>" data-link="<? echo $fullNameLink;?>" href="javascript:void(0);" class="showStoreCustomerLink"><i class="fa fa-copy"></i> Store Link</a>
                </li>
            </ul>
        </div>
        <div class="col-md-9">
            <div class="tab-content">
                <div id="tab_1-1" class="tab-pane active">
<!--
                    <div class="form-group">
                        <label class="control-label"><? echo $BE_LBL_329; ?></label>
                        <div>
                            <input type="checkbox" name="chkTransfrCrdts" id="chkTransfrCrdts" <? if($transferCredits == '1') echo 'checked'?> />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label"><? echo $BE_LBL_330; ?></label>
                        <div>
                            <input type="checkbox" name="disableAutoFill" id="disableAutoFill" <? if($autoFillCredits == '0') echo 'checked'?> />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Remove All Services From Client's Account</label>
                        <div>
                            <input type="checkbox" name="chkRmAllSrvcs" id="chkRmAllSrvcs" <? if($rmvAllSrvcs == '1') echo 'checked'?> />
                        </div>
                    </div>
-->
                    <div class="margiv-top-10">
						<button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> name="btnChPwd" id="btnChPwd" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn default"><?php echo $BE_LBL_331; ?></button>
                        
						<!--
						<a href="lgn_a_s_clint.php?uId=<? echo $USER_ID_BTNS; ?>" target="_blank" class="btn default" name="btnLoginAsClient" id="btnLoginAsClient"><?php echo $BE_LBL_384; ?></a>
						<button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> name="btnChPin" id="btnChPin" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn default"><?php echo $BE_LBL_650; ?></button>
                        -->
						
						<input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<? echo $BE_LBL_321; ?>" class="btn red" onClick="deleteClient();" />
                        <img style="display:none;" id="statusLoader" src="../assets/img/loading.gif" border="0" alt="Please wait..." />
                        <input type="hidden" name="id" id="id" value="<? echo $USER_ID_BTNS; ?>" />
                    </div>
                </div>
                <div id="tab_1-2" class="tab-pane">
                    <div class="form-group">
                        <div class="form-group">
                            <div class="col-md-4">
                                <input type="text" class="form-control" placeholder="Password" maxlength="20" name="txtPass" id="txtPass" />
                            </div>
							<button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> id="btnChangePwd" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green">Change Password and Notify Client</button>
	                        <img style="display:none;" id="statusLoader98" src="../assets/img/loading.gif" border="0" alt="Please wait..." />
                        </div>
                    </div>
                </div>
                <div id="tab_1-3" class="tab-pane">
                    <form method="post">
                        <div class="form-group">
                            <label class="control-label">IP:*</label>
                            <textarea class="form-control" rows="3" name="txtIP"></textarea>
                            <span class="help-block" style="font-size:11px;">&nbsp; Seperated By Commas</span>
                        </div>
                        <div class="form-group">
                            <label class="control-label"><?php echo $BE_GNRL; ?></label>
                            <textarea class="form-control" name="txtComments" rows="3"></textarea>
                        </div>
                        <div class="margin-top-10">
                        	<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
                            <input type="hidden" name="id" id="id" value="<? echo $USER_ID_BTNS; ?>" />
                        </div>
                    </form>
                </div>
                <div id="tab_1-5" class="tab-pane">
                    <form action="#" class="">
						<table class="table table-bordered table-striped">
                        <tr>
                            <td>
                                 Merchant Account
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdMerchantAccount" id="rdMerchantAccount1" <? if($merchant == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdMerchantAccount" id="rdMerchantAccount2"  <? if($merchant == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
						<!--
						<tr>
                            <td>
                                 Backend Admin Rights
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdBackend" id="rdBackend1" <? // if($allowBackend == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdBackend" id="rdBackend2"  <? // if($allowBackend == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
						-->
						<tr>
                            <td>
                                 1st login Email
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdNewSystemSecurity" id="rdNewSystemSecurity1" <? if($newSystemSecurity == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdNewSystemSecurity" id="rdNewSystemSecurity2"  <? if($newSystemSecurity == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                 <? echo $BE_LBL_329; ?>
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowCrdtTransfr" id="rdAllowCrdtTransfr1" onclick="showReasonTransferFunds();" <? if($transferCredits == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowCrdtTransfr" id="rdAllowCrdtTransfr2" onclick="showReasonTransferFunds();" <? if($transferCredits == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
						<tr id="rwReasonCreditTransfer" <? if($transferCredits == '1') echo 'style="display:none;"'?>>
                            <td>
                                 Deactivation Credits Transferring
                            </td>
                            <td>
                                <textarea class="form-control" rows="3" id="txtReasonCreditTransfer" name="txtReasonCreditTransfer"><? echo $reasonTransferCredits ?></textarea>
                            </td>
                        </tr>
						
						<tr>
                            <td>
                                 Allow Add Funds
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAddFunds" id="rdAddFunds1" onclick="showReasonAddFunds();" <? if($addFunds == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAddFunds" id="rdAddFunds2" onclick="showReasonAddFunds();" <? if($addFunds == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
						<tr id="rwReasonAddFunds" <? if($addFunds == '1') echo 'style="display:none;"'?>>
                            <td>
                                 Deactivation Add Funds
                            </td>
                            <td>
                                <textarea class="form-control" rows="3" id="txtReasonAddFunds" name="txtReasonAddFunds"><? echo $reasonAddFunds ?></textarea>
                            </td>
                        </tr>
						
						<tr>
                            <td>
                                 Allow Pay From Url
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowPayFromUrl" id="rdAllowPayFromUrl1" onclick="showReasonPayFromURL();" <? if($allowPayFromUrl == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowPayFromUrl" id="rdAllowPayFromUrl2" onclick="showReasonPayFromURL();" <? if($allowPayFromUrl == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
						
						<tr id="rwReasonPayURL" <? if($allowPayFromUrl == '1') echo 'style="display:none;"'?>>
                            <td>
                                 Deactivation Pay from URL
                            </td>
                            <td>
                                <textarea class="form-control" rows="3" id="txtReasonPayURL" name="txtReasonPayURL"><? echo $reasonPayFromUrl ?></textarea>
                            </td>
                        </tr>
						
						<tr>
                            <td>
                                 Allow WithDraw
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowWithDraw" id="rdAllowWithDraw1" <? if($allowWithDraw == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowWithDraw" id="rdAllowWithDraw2" <? if($allowWithDraw == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
                        
						<tr>
                            <td>
                                 Allow USD WithDraw
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowWithDrawUsd" id="rdAllowWithDrawUsd1" <? if($allowWithDrawUsd == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowWithDrawUsd" id="rdAllowWithDrawUsd2" <? if($allowWithDrawUsd == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
						<tr>
                            <td>
                                 Allow Trading
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowTrading" id="rdAllowTrading1" <? if($allowTrading == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowTrading" id="rdAllowTrading2" <? if($allowTrading == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
						<tr>
                            <td>
                                 Remove Country Restriction
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowRestriction" id="rdAllowRestriction1" <? if($restriction == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowRestriction" id="rdAllowRestriction2" <? if($restriction == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
						<tr>
                            <td>
                                 ID/KYC
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowFiles" id="rdAllowFiles1" <? if($filesManual == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowFiles" id="rdAllowFiles2" <? if($filesManual == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                 Activate/Deactivate Client Account
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdActivate" id="rdUserStatus1" onclick="showReason();" <? if($status == '0') echo 'checked'?> />
                                Activate </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdActivate" id="rdActivate2" onclick="showReason();" <? if($status == '1') echo 'checked'?> />
                                Deactivate </label>
                            </td>
                        </tr>
                        <tr id="rwReason" <? if($status != '1') echo 'style="display:none;"'?>>
                            <td>
                                 Deactivation Reason
                            </td>
                            <td>
                                <textarea class="form-control" rows="3" id="txtReason" name="txtReason"><? echo $reason ?></textarea>
                            </td>
                        </tr>
						
						
						<!--
                        <tr>
                            <td>
                                 Client Group
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <select name="planId" id="planId" class="form-control select2me" style="width:200px;">
                                    <option value="0"><? //echo "$BE_LBL_623...";?></option>
                                    <? //FillCombo($planId, 'SELECT PricePlanId AS Id, PricePlan AS Value FROM tbl_gf_price_plans WHERE DisablePricePlan = 0 ORDER BY PricePlan', $objDBCD14); ?>
                                </select>
                            </td>
                        </tr>
						-->
						
                        <tr id="rwAdmin" <? if($allowBackend == '0') echo 'style="display:none;"'?>>
                            <td>
                                 Admin Group
                            </td>
                            <td>
                                <select name="adminGroupId" id="adminGroupId" class="form-control" style="width:200px;">
                                    <option value="0"><? echo "$BE_LBL_623...";?></option>
                                    <? 									
									FillCombo($backendRoldId, 'SELECT RoleId AS Id, Role AS Value , DisableRole FROM tbl_gf_roles WHERE RoleId != 1 ORDER BY Role', $objDBCD14); ?>
                                </select>
                            </td>
                        </tr>
						
						
						<tr>
                            <td>
                                 Merchant Store
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdMerchantStore" id="rdMerchantStore2"  <? if($merchantStore == '0') echo 'checked'?> />
                                Activate </label>
								
                                <label class="uniform-inline">
                                <input type="radio" name="rdMerchantStore" id="rdMerchantStore1" <? if($merchantStore == '1') echo 'checked'?> />
                                Deactivate </label>
                            </td>
                        </tr>
						
						<tr>
                            <td>
                                 Allow Services To Show on Main Website
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowServToHome" id="rdAllowServToHome1"  <? if($allowServToHome == '1') echo 'checked'?> />
                                Allow Freely</label>
								
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowServToHome" id="rdAllowServToHome2" <? if($allowServToHome == '0') echo 'checked'?> />
                                Not Allow </label>
                            </td>
                        </tr>
						
                        
						<tr>
                            <td>
                                 Allow OTP Verified
                            </td>
                            <td>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowOtp" id="rdAllowOtp1"  <? if($allowOtp == '1') echo 'checked'?> />
                                Yes</label>
								
                                <label class="uniform-inline">
                                <input type="radio" name="rdAllowOtp" id="rdAllowOtp2" <? if($allowOtp == '0') echo 'checked'?> />
                                No</label>
                            </td>
                        </tr>
						
						
						<tr>
                            <td style=" background: #fbcabb; color: #ff5722; font-weight: 700; margin-top: 20px;">
                                Allow Admin Group
                            </td>
                            <td style=" background: #fbcabb; color: #ff5722; font-weight: 700; ">
                                <label class="uniform-inline">
                                <input type="radio" name="rdAdminRights" id="rdAdminRights1" onclick="showAdminRghts();" <? if($allowBackend == '1') echo 'checked'?> />
                                Yes </label>
                                <label class="uniform-inline">
                                <input type="radio" name="rdAdminRights" id="rdAdminRights2" onclick="showAdminRghts();" <? if($allowBackend == '0') echo 'checked'?> />
                                No </label>
                            </td>
                        </tr>
						
                        </table>
                        <div class="margin-top-10">
							<button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> name="btnSave" id="btnSave" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><?php echo $BE_LBL_72; ?></button>
	                        <img style="display:none;" id="statusLoader99" src="../assets/img/loading.gif" border="0" alt="Please wait..." />
							<input type="hidden" name="id" id="id" value="<? echo $USER_ID_BTNS; ?>" />
                        </div>
                    </form>
                </div>
                <div id="tab_1-4" class="tab-pane">
										
					<form class="form-horizontal" name="frm" method="post" id="frm" enctype="multipart/form-data">
						<div class="form-body">
							<div class="form-group">
								<label class="col-md-12">Subject:*</label>
								<div class="col-md-12">
									<input type="text" value="" name="txtSubject" class="form-control">
								</div>
							</div>
							<div class="form-group">
								<label class="col-md-12"><? echo $BE_CR_2; ?>:</label>
								<div class="col-md-12">
									<textarea class="ckeditor form-control" name="txtDesc" rows="6"><? echo $desc; ?></textarea>
								</div>
							</div>
						</div>
						<div class="form-actions fluid">
							<div class="col-md-offset-3 col-md-9">
								<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn blue">Send Email</button>
							</div>
						</div>
					</form>
                </div>
				<div id="tab_1-6" class="tab-pane">
                    <h3><b>Remove Payment Methods</b></h3>
                    <form method="post">
                        <div class="form-group">
                            <label class="col-md-3 control-label"><? echo $BE_LBL_124; ?>:</label>
                            <div class="col-md-4">
                                <select multiple="multiple" class="multi-select" id="my_multi_select1" name="pMethodIds[]">
                                    <? FillSelectedList('SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 
										ORDER BY PaymentMethod', "SELECT PaymentMethodId AS Id FROM tbl_gf_customer_payment_methods WHERE CustomerId = '$USER_ID_BTNS'", 
										'PaymentMethodId', $objDBCD14); ?>
                                </select>
                            </div>
                        </div>
                        <div align="center" class="margin-top-10">
                        	<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
                            <input type="hidden" name="id" id="id" value="<? echo $USER_ID_BTNS; ?>" />
                            <input type="hidden" name="hdRmvPMs" />
                        </div>
                    </form>
                </div>                
            </div>
        </div>
        <!--end col-md-9-->
    </div>
</div>
<!--end tab-pane-->
<script>
function deleteClient()
{
	var id = document.getElementById('id').value;
	if(id != '')
	{
		if(confirm('System will delete this selected client and the operation is not reversible. ARE YOUR SURE you want to delete the selected client?'))
			window.location.href = 'customers.php?id='+id+'&del=1';
	}
	else
	{
		alert('Invalid Client');	
	}
}
</script>