<? 
include "template$THEME/shop-header-client.php";  

//$CAN_BUY_CREDITS = 1;

$myCurrency = $myCurrSymbol = $myCurrency = '$';
$CUST_BC_1 			= 'Credits';
$CUST_BC_HEADING 	= 'Add Funds';
$CUST_BC_4 			= 'Fee';

//$minCr 				= 0;
//$maxCr 				= 0;


if(isset($rsPMethodsFirst)){
	$minCr 				= $rsPMethodsFirst->MinCredits;
	$maxCr 				= $rsPMethodsFirst->MaxCredits;
}


$CUST_LBL_41 		= 'Submit';

if($CAN_BUY_CREDITS == '0')
	echo "<script>window.location = '".$BASE_URL."shop/orders'</script>";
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
	}
	.card-body {
		padding: 1rem;
	}
	.alert p{
		margin-bottom: 0rem;
	}
 </style>
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="col-lg-12">
            <div class="card-body">
               <div class="form-head mb-4">
                  <h2 class="text-black font-w600 mb-0">Add Funds</h2>
				  
				  <p id="pmMsg"></p>
               </div>
               <? 
				if($isMerchant == 1){
					if($verified == 0){
						echo '<div class="alert alert-danger">Your Account is not verified, Please <a style="color: #7a7070;" href="'.$BASE_URL.'shop-account.php#kyc">click here</a> to verify</div>';
					}
					else if($verified == 2){
						echo '<div class="alert alert-warning">Your Account is pending, Please wait for admin to verify.</div>';
					}
				}
				
			    if($checkAddFunds == 1){ 
			   
				if(isset($_REQUEST['success']) && $_REQUEST['success'] == '1')
                	echo '<div class="clsError alert alert-success" style="font-size:22px;">Your card has been charged successfully and credits have been added into your account!</div>';
				else if(isset($_REQUEST['success']) && $_REQUEST['success'] == '2')
                	echo '<div class="clsError alert alert-success" style="font-size:22px;">Your card has been charged successfully. Please contact admin to add credits into your account!</div>';
				if(isset($_REQUEST['failure']) && $_REQUEST['failure'] != '')
                	echo '<div class="clsError alert alert-danger" style="font-size:22px;">Payment failed: '.$_REQUEST['failure'].'</div>';
				
                if($message != '')
                	echo '<div class="clsError alert alert-danger" style="font-size:22px;">'.$message.'</div>';
				if($CAN_BUY_CREDITS == '0')
			         echo '<div class="clsError alert alert-danger" style="font-size:22px;">You can not add payment right now, please contact the site admin!</div>';
				else
				{
					
				?>
				
               <div class="basic-form">
                  <form  method="post" action="submitpayment.php" name="frm" id="frm">
                     <div class="form-row">
                        <div class="form-group col-md-12">	
                           <label class="">Credits<span class="required">*</span>  <span style=" color: #1eaae7; font-weight: 600; " id="txtCreditsMsg"></span>	</label>
                           <input type='text' class="calculate updateno form-control" value="0" name="txtCredits" id="txtCredits" required="required" />
                        </div>
                       
                     </div>
                  
				  
					  <!-- row -->
					<div class="row">
						<div class="col-xl-7 col-lg-7">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">Payment Methods</h4>
								</div>
								<div class="card-body">
									<div class="basic-form">
										<div class="row-fluid boxes">
										<?
											$hide = 1;
                                            $k = 0;
                                            $details = '';
                                            while($row = $objDBCD14->fetchNextObject($rsPMethods))
                                            {
												$hide = 0;
												if($row->PaymentMethodId == '21')
												{
													$pDetails = 'Please Contact At WhatsApp +923007859995 for more details!';
												}
												else
												{
													if($k == 0)
													{
														$details = str_replace('<span', '<font', stripslashes($row->Description));
														$details = str_replace('</span>', '</font>', $details);
													}
													$pDetails = str_replace('<span', '<font', stripslashes($row->Description));
													$pDetails = str_replace('</span>', '</font>', $pDetails);
												}
												$discountTxt = $CUST_BC_4.': + '.$row->Fee.'%';
												$imgName = 'images/payment/mobile-payment.png';
												if($row->PayImage != '')
													$imgName = "uplds$THEME/".$row->PayImage;
												
												/* $vat = 0;
												$feeActual = $credits * ($row->FeeReal/100);
												$feeActual = $feeActual + $row->FlatReal;
												$flatPercent = $row->FeeTax;
												$vat = $feeActual * ($row->FeeTax/100); */
                                        ?>
                                        <input type="hidden" id="hdMinCredits<? echo $row->PaymentMethodId; ?>" name="hdMinCredits<? echo $row->PaymentMethodId; ?>" value="<? echo $row->MinCredits; ?>" />

										<input type="hidden" id="hdMaxCredits<? echo $row->PaymentMethodId; ?>" name="hdMaxCredits<? echo $row->PaymentMethodId; ?>" value="<? echo $row->MaxCredits; ?>" />

                                        <input type="hidden" id="hdFee<? echo $row->PaymentMethodId; ?>" name="hdFee<? echo $row->PaymentMethodId; ?>" value="<? echo $row->Fee; ?>" />
										<input type="hidden" id="hdFileName" name="hdFileName" value="buycredits.php?" />
	                                    <input type="hidden" id="hdVat<? echo $row->PaymentMethodId; ?>" name="hdVat<? echo $row->PaymentMethodId; ?>" value="<? echo $row->Vat; ?>" />
										<input type="hidden" id="hdFeeReal<? echo $row->PaymentMethodId; ?>" name="hdVat<? echo $row->PaymentMethodId; ?>" value="<? echo $row->FeeReal; ?>" />
										<input type="hidden" id="hdFlatReal<? echo $row->PaymentMethodId; ?>" name="hdFlatReal<? echo $row->PaymentMethodId; ?>" value="<? echo $row->FlatReal; ?>" />
										<input type="hidden" id="hdFeeTax<? echo $row->PaymentMethodId; ?>" name="hdFeeTax<? echo $row->PaymentMethodId; ?>" value="<? echo $row->FeeTax; ?>" />
										<input type="hidden" id="hdFlat<? echo $row->PaymentMethodId; ?>" name="hdFlat<? echo $row->PaymentMethodId; ?>" value="<? echo $row->Flat; ?>" />
										<input type="hidden" id="hdRadarFee<? echo $row->PaymentMethodId; ?>" name="hdRadarFee<? echo $row->PaymentMethodId; ?>" value="<? echo $row->RadarFee; ?>" />
                                        <span style="display:none" id="hdDtl<? echo $row->PaymentMethodId; ?>" name="hdDtl<? echo $row->PaymentMethodId; ?>"><? echo str_replace('"', "'", $pDetails); ?></span>
                                        
                                        <label class="span4">
                                        <input type="radio" style="margin:0;" class="gateways" name="pMethod" id="pMethod<? echo $row->PaymentMethodId; ?>" value="<? echo $row->PaymentMethodId; ?>" <? if($k == 0) echo 'checked'; ?> />
                                        
                                        <div style="height:140px;width: 140px; border-radius: 100%; padding: 0px;text-align: center; align-items: center;justify-content: center; display: flex; margin: 0 auto;">
                                            <span class="w-100">
                                                <img src="<? echo $imgName; ?>" class="w-100" style="border-radius: 100%;" />
                                            </span>
                                        </div>
                                        <p class="mt-3" style="line-height: 19px;text-align: center;font-weight: bold; font-size: 14px;"> <? echo $row->PaymentMethod; ?></p>
                                        </label> 
                                        <?
                                            $k++;
                                        }
                                        ?>
                                     </div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-5 col-lg-5">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">PAYMENT DETAILS:</h4>
								</div>
								<div class="card-body">
                                    <div style="background: #f9f9f9; border: none; color: #666; padding: 8px;" class="addfundsidebar alert1 alert-info" id="tdPmntMthdDtls">
										
									</div>
									<div style="background:#fff;border:none;color:#666;" class="addfundsidebar alert1 alert-info" id="">
                                        <table cellspacing="0" cellpadding="10" style="width: 100%;">
                                        <tbody>
                                            <tr>
                                                  <td style="width:40px"><span style="margin-left:15px;"><? echo $myCurrSymbol; ?></span></td>
                                                  <td>Your Current Balance</td>
                                                  <td align="right"><span class="calculate balance"><?php echo roundMe($myCredits); ?></span> <? echo $myCurrency; ?></td>
                                            </tr>
                                            <tr>
                                                  <td><span>+ <? echo $myCurrSymbol; ?> </span></td>
                                                  <td><span class="taxname"></span></td>
                                                  <td align="right"><span class="calculate tax"></span> <? echo $myCurrency; ?></td>
                                            </tr>
                                            <!-- <tr>
                                                  <td><span>+ <? echo $myCurrSymbol; ?> </span></td>
                                                  <td><span class="vatname"></span></td>
                                                  <td align="right"><span class="calculate vat"></span> <? echo $myCurrency; ?></td>
                                            </tr> -->
                                            <tr style="display:none;">
                                                  <td><span>+ <? echo $myCurrSymbol; ?> </span></td>
                                                  <td><span class="taxname2"></span></td>
                                                  <td align="right"><span class="calculate tax2"></span> <? echo $myCurrency; ?></td>
												  
                                            </tr>
                                            <tr style="">
												<td colspan="3" style="border-top: 1px solid #aeaeae;">
													
												</td>
                                            </tr>
                                            <tr>
                                                  <td><span style=""> </span></td>
                                                  <td>Will have balance</td>
                                                  <td align="right"><span class="calculate total"></span> <? echo $myCurrency; ?></td>
                                            </tr>
                                            <tr style="display:none;" id="trTransaction">
                                                <td><span style="margin-left:15px;"> </span></td>
                                                <td>Transaction ID:</td>
                                            	<td>
                                                	<input type="text" class="form-control" value="" maxlength="100" name="txtTransactionId" id="txtTransactionId" />
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    </div>
                                    <div style="padding-left: 44px; border-top: 1px solid #aeaeae; border-bottom: 1px solid #aeaeae; margin-bottom: 20px; height: 39px; padding-top: 9px; font-weight: 600; background: #f5f5f5;">
                                        <div>Total have to pay now &nbsp <span  class="pull-right"><? echo $myCurrency; ?> </span> <span style=" margin-right: 5px; " class="total-paynow pull-right" id="tdTotalToPay"> 0.0 </span></div>
										
                                    </div>
									
									
                                        <button type="submit" class=" btn btn-primary pull-right" id="btnBuyCredits" name="btnBuyCredits"><? echo $CUST_LBL_41; ?></button>
										<div class="clsError" id="dvError" style="display:none; font-size:22px; color: red">&nbsp;</div>
                                        <input type="hidden" id="currSymbol" name="currSymbol" value="<? echo $myCurrSymbol; ?>">
                                        <input type='hidden' name='csrfToken' value='<? echo($_SESSION['gsmfsnShop_CSRFToken']) ?>' />
                                        <input type="hidden" id="myCurrency" name="myCurrency" value="<? echo $myCurrency; ?>">
                                        <input type="hidden" id="amount" name="amount" value="0">
                                        <input type="hidden" id="minCr" name="minCr" value="<? echo $minCr; ?>">
                                        <input type="hidden" id="maxCr" name="maxCr" value="<? echo $maxCr; ?>">
                                        <input type="hidden" id="grdTotal" name="grdTotal" value="0">
                                        <input type="hidden" id="clcr" name="clcr" value="<? echo $CONVERSION_RATE; ?>">
									</div>

								</div>
							</div>
						</div>
					</form>	
					</div>
               </div>
			   <? } 
			   }
			   else{ ?>
				<div class="card">
					<div class="card-body">
						<div class="col-xl-12">
							<div class="card text-white bg-primary" style="margin-top: 40px;">
								<div class="card-header">
									<h5 class="card-title text-white" style="margin-top: 17px;">Access Denied</h5>
								</div>
								<div class="card-body mb-0" style="padding: 1.875rem;">
								<? echo '<p>You dnt have access to add credits, please talk to admin!</p>'; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			 <?	} ?>
			 
            </div>
         </div>
      </div>
   </div>
</div>

<!--**********************************
   Content body end
   ***********************************-->
<? include "template$THEME/shop-footer-client.php";  ?>

<?php 
	if($hide == 1){
		echo '<style>.basic-form{display: none} .noMethod{display: block}  </style>';
		?>
			<script>$("#pmMsg").html("<div class='alert alert-danger'>No any payment method allowed. please contact admin</div>");</script>
		<?
	}
	else{
		echo '<style>.noMethod{display: none}  </style>';
	}
?>

	