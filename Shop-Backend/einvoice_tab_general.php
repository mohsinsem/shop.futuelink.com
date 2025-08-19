<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-reorder"></i><?php echo $BE_DB_ICON4; ?>
        </div>
    </div>
    <div class="portlet-body form">
        <div class="form-body">
            <div class="portlet-body form">
                <!-- BEGIN FORM-->
				
				
                <form class="form-horizontal" name="frm" id="frm">
                    <input type="hidden" id="id" name="id" value="<? echo($id); ?>">
                    <div class="form-body">
						<div class="form-group">
                            <label class="col-md-3 control-label"><? echo 'Merchant Name'; 
							?>:</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" placeholder="Merchant Name" name="" id="" maxlength="50" value="<?php echo($full_name);?>" disabled />	
                            </div>
                            <label class="col-md-2">
							 <a title="Overview" href="overview.php?id=<?php echo $customerId; ?>"><i class="fa fa-user" aria-hidden="true" style=" font-size: 24px; margin-top: 10px; margin-left: -19px;"></i></a>
							</label>
                            <div class="col-md-3">
								<!--<a class="btn btn-danger float-right fraudEmail" href="javascript:void(0)" data-id="<?php echo $id; ?>">Add in fraud list? </a> -->
							</div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><? echo $BE_PM_5; ?>:*</label>
                            <div class="col-md-4">
                                <select id="pMethodId" name="pMethodId" class="form-control select2me" data-placeholder="Select...">
                                    <? FillCombo($pMethodId, 'SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 ORDER BY PaymentMethod', $objDBCD14); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><? echo $BE_LS_7; ?>:*</label>
                            <div class="col-md-4">
                                <select name="pStatusId" id="pStatusId" class="form-control select2me" data-placeholder="Select...">
                                    <?php FillCombo($pStatusId, 'SELECT PaymentStatusId AS Id, PaymentStatus AS Value FROM tbl_gf_payment_status WHERE DisablePaymentStatus = 0 ORDER BY PaymentStatus', $objDBCD14); ?>
                                </select>
                            </div>
                        </div>
						
						<div id="feesDiv">
							<div class="form-group">
								<div class="row">
									<label class="col-md-3 control-label">Add Chargeback Fee:</label>
									<div class="col-md-4 radio-list">
										<label class="radio-inline">
										<input type="radio" name="feeCrdType" id="feeCrdType1" value="0" checked />No</label>
										<label class="radio-inline">
										<input type="radio" name="feeCrdType" id="feeCrdType2" value="1" />Yes</label>
									</div>
									<div class="col-md-5"></div>
								</div>
								
								
								<div id="feesDivSection" style="padding: 13px 6px 1px; background: #e1f0fe;">
									<div class="form-group row">
										<label class="col-md-3 control-label"><b style=" padding: 7px 31px;"> Charge back Fees: </b></label>
										<div class="col-md-4">
											<input type="text" class="form-control" maxlength="6" name="txtFee" id="txtFee" value="" />
										</div>
										<div class="col-md-5"></div>
										
									</div>
									<div class="form-group row">
										
										<label class="col-md-3 control-label"><b style="padding: 7px 31px;"> Charge back Comments: </b></label>
										<div class="col-md-4">
											<textarea type="text" class="form-control" name="txtChargeBackComments" id="txtChargeBackComments"> We rebated #Amount# with Fee #FEE# Total credits deducted #Total#.  </textarea>
										</div>
										<div class="col-md-5"></div>
										
									</div>
								</div>
								
							</div>
							
						</div>
									
                        <div class="form-group">
                            <label class="col-md-3 control-label"><? echo $BE_PM_12; ?>:</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" placeholder="Enter Transaction #" name="txtTransactionId" id="txtTransactionId" maxlength="50" value="<?php echo($transactionId);?>" />

                                <a href="javascript:void(0)" class="generateTransId" style="text-decoration:underline;">Generate Transaction Id</a>
                            </div>
                        </div>
                        <? if($unlockInvId != '') { ?>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Unlocking Site Invoice #:</label>
                                <div class="col-md-4">
                                    <p class="form-control-static"><strong><?php echo $unlockInvId; ?></strong></p>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Unlocking Invoice Username:</label>
                                <div class="col-md-4">
                                    <p class="form-control-static"><strong><?php echo $unlockUName; ?></strong></p>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Unlocking Invoice Email:</label>
                                <div class="col-md-4">
                                    <p class="form-control-static"><strong><?php echo $unlockUEmail; ?></strong></p>
                                </div>
                            </div>
                        <? } ?>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Cart Amount:</label>
                            <div class="col-md-4">
                                <p class="form-control-static"><?php echo $oPrice.' '.$currency; ?></p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Shipping Price:</label>
                            <div class="col-md-4">
                                <p class="form-control-static"><?php echo $shipping.' '.$currency; ?></p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Payment Fee:</label>
                            <div class="col-md-4">
                                <p class="form-control-static"><?php echo $fee.' '.$currency; ?></p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Order Price:</label>
                            <div class="col-md-4">
                                <p class="form-control-static"><?php echo $amount.' '.$currency; ?></p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><b>Payment Date/Time:</b></label>
                            <div class="col-md-4">
                                <p class="form-control-static"><b><?php echo $paidDtTm; ?></b></p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><? echo $BE_LBL_525; ?>:</label>
                            <div class="col-md-4">
								<input type="checkbox" name="chkNotify" id="chkNotify" />
                            </div>
                        </div>
                        <? if($unlockInvId > 0) { ?>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Add Credits to Unlock Web:</label>
                                <div class="col-md-4">
                                    <input type="checkbox" name="chkTransfer" id="chkTransfer" />
                                </div>
                            </div>
                        <? } ?>
                        <? if($merchant == '1') { ?>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Add Credits to Customer Account:</label>
                                <div class="col-md-4">
                                    <input type="checkbox" name="chkAddCredits" id="chkAddCredits" />
                                </div>
                            </div>
                        <? } ?>
                        <div class="form-group" style="display:none;" id="dvNType">
                            <label class="col-md-3 control-label">&nbsp;</label>
                            <div class="col-md-9 radio-list">
                                <label class="radio-inline">
                                <input type="radio" name="chkNotificationType" id="chkNotificationType1" checked><? echo $BE_LBL_526; ?></label>
                                <label class="radio-inline">
                                <input type="radio" name="chkNotificationType" id="chkNotificationType2"><? echo $BE_LBL_527; ?></label>
                            </div>
                        </div>
                       
						<div class="form-group">
                            <label class="col-md-3 control-label">Shipping Name:</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="<?php echo $shpFname; ?>" name="ShippingFName" id="ShippingFName" disabled>
                            </div>
                        </div>
						
						<div class="form-group">
                            <label class="col-md-3 control-label">Shipping Email:</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="<?php echo $shpEmail; ?>" name="ShippingEmail" id="ShippingEmail" disabled>
                            </div>
                        </div>
						
						<div class="form-group">
                            <label class="col-md-3 control-label">Shipping Address:</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="<?php echo $shpAddress; ?>" name="ShippingAddress" id="ShippingAddress" disabled>
                            </div>
                        </div>
						
						<? if($shpState){ ?>
							<div class="form-group">
								<label class="col-md-3 control-label">Shipping State:</label>
								<div class="col-md-4">
									<input type="text" class="form-control" value="<?php echo $shpState; ?>" name="ShippingState" id="ShippingState" disabled>
								</div>
							</div>
						<? } ?>
						
						<div class="form-group">
                            <label class="col-md-3 control-label">Shipping City:</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="<?php echo $shpCity; ?>" name="ShippingCity" id="ShippingCity" disabled>
                            </div>
                        </div>
						
						<? if($shpZip){ ?>
							<div class="form-group">
								<label class="col-md-3 control-label">Shipping Zip:</label>
								<div class="col-md-4">
									<input type="text" class="form-control" value="<?php echo $shpZip; ?>" name="ShippingZip" id="ShippingZip" disabled>
								</div>
							</div>
						<? } ?>
						
						 <div class="form-group">
                            <label class="col-md-3 control-label"><? echo $BE_GNRL; ?>:</label>
                            <div class="col-md-4">
                                <textarea class="form-control" rows="3" id="txtComments" name="txtComments"><? echo $comments; ?></textarea>
                            </div>
                        </div>
						<div class="form-group">
							<label class="col-md-3 control-label">Skip Invoice</label>
							<div class="col-md-4">
								<div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
									<input type="checkbox" name="chkSkip" id="chkSkip" <?php echo $skip == 1 ? 'checked' : '';?> class="toggle"/>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label class="col-md-3 control-label">Shipping Email Verified</label>
							<div class="col-md-1">
								<div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
									<input type="checkbox" name="chkVerified" id="chkVerified" <?php echo $verified == 1 ? 'checked' : '';?> class="toggle"/>
								</div>
							</div>
							<div class="col-md-5">
								<span style="color: red;">Note: Verified Emails will AUTO Pay, Even if its added in <strong> Fraud </strong> list.  </span>
							</div>
						</div>
						
                    </div>
                </form>
                <!-- END FORM-->
            </div>
        </div>
        <div class="form-actions fluid">
            <div class="col-md-offset-3 col-md-9">
                <button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> id="btnSave" name="btnSave" class="btn green"><?php echo $BE_LBL_72; ?></button>
                <img style="display:none;" id="statusLoader" src="../assets/img/loading.gif" border="0" alt="Please wait..." />
            </div>
        </div>
    </div>
</div>