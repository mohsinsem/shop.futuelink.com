<link rel = "stylesheet" href = "https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"/>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script>  
<style>
	.containerCustom{
		display:none;
	}
	.control-group{
		width: 48%;
		display: inline-block;
		margin: 5px 10px;
	}
	.page-title , h3{
		font-size: 28px;
		margin: 0px;
		padding: 0px;
	}
</style>
<div class="page-header">
	<div class="container">
		<div>
            <h1 class="page-title">Debit / Credit Card
			<? 
			if(isset($invId)) { ?>
                    <h3><b>Amount: <?php echo $amount.'$'; ?></b></h3>
            <? 
				echo '<h3><b> Chargeable Amount: '.$INV_AMOUNT.' '.$cCurr.'</b></h3>';
			
			} ?>
            </h1>
        </div>
    </div>
</div>
<div class="container-main">
<div class="container">
	<div>
		<div class="row-fluid contentment">
			<div class="span8 align-left body-content">
				<style>
                    textarea{height:250px;}
                </style> 
                <div class="subcontainerfullwidth">
				<?php if($payTypeId == 18){ ?>
					<form  method="post" name="contact" id="contact" action="../process_bitmap_rak.php">
				<?php }else{ ?>
					<form  method="post" name="contact" id="contact" action="../process_bitmap_new.php">
				<?php } ?>
				
                        <div  class="form-vertical">
							<?
                            if(isset($_REQUEST['success']) && $_REQUEST['success'] == '1')
                                echo '<div class="clsError" style="font-size:22px;">Your card has been charged successfully. Credits added to your account!</div>';
                            else if(isset($_REQUEST['success']) && $_REQUEST['success'] == '2')
                                echo '<div class="clsError" style="font-size:22px;">Your card has been charged successfully. Payment in REVIEW, please contact admin to add!</div>';
                            if(isset($_REQUEST['failure']) && $_REQUEST['failure'] != '')
                                echo '<div class="clsError" style="font-size:22px;">Payment failed: '.$_REQUEST['failure'].'</div>';?>
                            <div class="span6">
                                <h4>DETAILS</h4>
                                <div class="control-group">
                                    <label class="control-label">First Name*</label>
                                    <div class="controls"><input type="text" maxlength="50" name="txtFName" class="form-control" value="" required /></div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Last Name*</label>
                                    <div class="controls"><input type="text" name="txtLName" maxlength="50" class="form-control"  value="" required /></div>
                                </div>      
                                <div class="control-group">
                                    <label class="control-label">Email*</label>
                                    <div class="controls"><input type="text" name="txtEmail" maxlength="50" class="form-control"  value="" required /> </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Phone # *</label>
                                    <div class="controls"><input type="text" name="txtPhone" maxlength="50" value="" class="form-control" required /> </div>
                                </div>
	                        </div>  
                            <div class="span6">
                                <div class="control-group">
                                    <label class="control-label">Address*</label>
                                    <div class="controls">
										<input class="form-control" name="txtAddress" placeholder="Address" required type="text" value=""> 
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">State*</label>
                                    <div class="controls">
										<input class="form-control" name="txtState" placeholder="State" required type="text" value=""> 
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">City*</label>
                                    <div class="controls">
										<input class="form-control" name="txtCity" placeholder="City" required maxlength="50" type="text" value=""> 
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Zip*</label>
                                    <div class="controls">
										<input class="form-control" name="txtZip" placeholder="Zip" maxlength="20" required type="text"  value=""> 
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Country*</label>
                                    <div class="controls">
                                      <select class="form-control" name="country" style="width:495px;">
                                      	<option value="">Please Select Country</option>
                                        <? FillCombo('', 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
										</select> 
                                    </div>
                                </div>
                                <div class="clear"></div> 
                            </div>
							
							
							<div class="control-group">
								<div class="controls">
									<input type="submit" class="btn btn-success" name="btnPPPro" value="Submit" />
									<input type="hidden" name="payTypeId" value="<? echo $payTypeId; ?>" />
									<input type="hidden" name="invId" value="<? echo $invId; ?>" />
									<input type="hidden" name="amount" value="<? echo $amount; ?>" />
									<input type="hidden" name="amount_converted" value="<? echo $INV_AMOUNT; ?>" />
									<input type="hidden" name="rstrctdCurrId" value="<? echo $rstrctdCurrId; ?>" />
								</div>
							</div>
                </div>   
                <div class="clear"></div> 
       
                <hr style="border-top:#eee solid 1px" /> <br />
			</form>
			<hr />
		</div>
    </div>
    <div style="text-align: center;"></div>
            </div>
        </div>        
     </div>                
</div>  