<? 
include "template$THEME/shop-header-client.php";  
?>
<!--**********************************
   Content body start
   ***********************************-->
 <style>
	tr > td{
		min-width: 50px;
		text-align: left;
	}
	tr > td:nth-child(2) {
	 min-width: 200px;
	 height: 40px;
	}
	tr > td:nth-child(3) {
	text-align: right;
	padding-right: 5px;
	}
	.card-body {
		padding: 5px 10px;
	}
	.alert p{
		margin-bottom: 0rem;
	}
	#fields{
		padding: 0px 14px;
	}
	.container-fluid{
		margin-top: 3px;
	}
 </style>
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="col-lg-12">
            <div class="card-body">
               <div class="form-head mb-4">
					<h2 class="text-black font-w600 mb-0">API</h2>
               </div>
				<? if($message != '')
	                 echo '<div class="alert alert-success">'.$message.'</div>'; ?>

	                 <div id="dvMsg" style="display: none;" class="alert alert-success"></div>
               	<div class="basic-form">
				<? if($showBtns) { ?>
					<div class="row">
						<div class="form-group col-md-12">
							<img style="display:none;" id="syncLoader" src="assets/img/loading.gif" border="0" alt="Please wait..." />
							<button type="button" class=" btn btn-danger pull-right" id="btnServerSync">Sync Server Services</button>
							<button type="button" class=" btn btn-danger pull-right" id="btnIMEISync">Sync IMEI Services</button>
							<button type="button" class=" btn btn-danger pull-right" id="btnVC">Check API Connection</button>
						</div>
					</div>
				<? } ?>

                  <form  method="post" name="frm" id="frm">
					  <!-- row -->
					<div class="row">
						<div class="col-xl-12 col-lg-12">
							<div class="card">
								
								<div class="card-body">
									<div class="basic-form">
										<div class="row-fluid boxes">
											<div class="form-group col-md-12">
											   <label class="">API Type<span class="required">*</span></label>
											   <select  class=" form-control gateways" name="apiType">
													<option value="1" selected="selected">DHRU</option>
											 </select>
											</div>

											<div class="form-group col-md-12">
											   <label class="">API Title<span class="required">*</span></label>
											   <input type='text' class="calculate updateno form-control" value="<? echo $apiTitle; ?>" maxlength="50" name="txtTitle" required="required" />
											</div>
											
											<div class="form-group col-md-12">
											   <label class="">Website URL<span class="required">*</span></label>
											   <input type='text' class="calculate updateno form-control" value="<? echo $url; ?>" maxlength="50" name="txtURL" required="required" />
											</div>
											<div class="form-group col-md-12">
											   <label class="">API Username<span class="required">*</span></label>
											   <input type='text' class="calculate updateno form-control" value="<? echo $username; ?>" maxlength="50" name="txtUsername" required="required" />
											</div>
											<div class="form-group col-md-12">
											   <label class="">API Key<span class="required">*</span></label>
											   <input type='text' class="calculate updateno form-control" maxlength="50" name="txtAPIKey" />
											</div>


											<div class="form-group col-md-6">
                                       			<label class="">Active<span class="required">*</span></label><br/>
												<label class="radio-inline mr-3"><input type="radio" class="radioBtn" value="1" name="rdAction" checked> Yes</label>
												<label class="radio-inline mr-3"><input type="radio" class="radioBtn" value="0" name="rdAction" <? if($active == '0') echo 'checked';?> > No</label>
                                    		</div>
											<div class="form-group col-md-12">
												<button type="submit" class=" btn btn-primary pull-right">Submit</button>
											</div>
										 </div>
									 
									</div>
								</div>
							</div>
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
<? include "template$THEME/shop-footer-client.php";  ?>
