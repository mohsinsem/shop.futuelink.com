	<form class="form-horizontal" name="frm" method="post" id="frm" enctype="multipart/form-data">
						<div class="form-body">
							<div class="form-group">
								<label for="catType" class="col-md-3 control-label">Category:</label>
								<div class="col-md-9 radio-list">
									<label class="radio-inline">
									<input type="radio" name="catType" class="catType" value="1" checked />Groups </label>
									<label class="radio-inline">
									<input type="radio" name="catType" class="catType" value="2"  />Limited Numbers </label>
								</div>
							</div>
							
							<div class="form-group groupsDiv">
								<label class="col-md-3 control-label"><? echo "Groups"; ?>:*</label>
								<div class="col-md-3">
									<select name="groupIds[]" id="groupId" class="form-control select2me" multiple>
										<option value=""> Select Group...</option>
										<option value="1"> Merchants </option>
										<option value="2"> Customers </option>
										<!--<option value="3"> Newsletter Subscriptions</option>-->
									</select>
								</div>
							</div>
							<div class="form-group limitedEmails">
								<label class="col-md-3 control-label">Numbers:*</label>
								<div class="col-md-5">
									<input type="text" value="<? echo($txtEmails);?>" name="txtEmails" class="form-control">
								</div>
								<label class="col-md-4 help-block">Ex: (+921234567,+7123456)</label>
							</div>
							
							<div class="form-group">
								<label for="sendType" class="col-md-3 control-label">Send To:</label>
								<div class="col-md-9 radio-list">
									<label class="radio-inline">
									<input type="radio" name="mobType" class="sendType" value="1" checked />Mobile Number </label>
									<label class="radio-inline">
									<input type="radio" name="mobType" class="sendType" value="2"  />Whats App </label>
									<label class="radio-inline">
									<input type="radio" name="mobType" class="sendType" value="3"  />Both </label>
								</div>
							</div>
							
							<div class="form-group">
								<label class="control-label col-md-3"><? echo $BE_CR_2; ?>:</label>
								<div class="col-md-6">
									<textarea class="form-control desc" name="txtDesc" rows="6"><? echo $desc; ?></textarea>
								</div>
								
								<label class="control-label col-md-3" style="color:red; text-align: left">Please Note that Whats App messages suppot templates. you need to add templates 1st in Twilio account. <br/> <br/>
								<strong>Only Twilio whatsApp approved templates will be sent on whatsApp.</strong> <br>
								<a href="../img/twilio_template.png" target="_blank"> Click to see template</a>
							</label>
							</div>
							<div class="form-group scheduleDate d-none">
								<label class="col-md-3 control-label">Schedule Date:*</label>
								<div class="col-md-3">
									<input type="text" value="<? echo($scheduleDate);?>" name="scheduleDate" class="form-control" id="datepicker">
								</div>
								<div class="col-md-3">
									<select name="scheduleTime" id="scheduleTime" class="form-control">
										<? echo get_times(); ?>
									</select>	
								</div>
							</div>
							<div class="form-group">
								<label for="sendType" class="col-md-3 control-label">Type:</label>
								<div class="col-md-9 radio-list">
									<label class="radio-inline">
									<input type="radio" name="sendType" class="sendType" value="1" checked />Send Now </label>
									<label class="radio-inline">
									<input type="radio" name="sendType" class="sendType" value="0"  />Later </label>
								</div>
							</div>
						</div>
						<div class="form-actions fluid">
							<div class="col-md-offset-3 col-md-9">
								<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green">Send Message</button>
							</div>
						</div>
					</form>
					<!-- END FORM-->
				