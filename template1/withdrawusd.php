<? 
include "template$THEME/shop-header-client.php";  

$myCurrency = $myCurrSymbol = $myCurrency = '$';
$CUST_BC_1 			= 'Credits';
$CUST_BC_HEADING 	= 'Add Funds';
$CUST_BC_4 			= 'Fee';
$minCr 				= $rsPMethodsFirst->MinCredits;
$maxCr 				= $rsPMethodsFirst->MaxCredits;
$CUST_LBL_41 		= 'Submit';

if($checkWithDraw == '0')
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
					<h2 class="text-black font-w600 mb-0">Payout amount <span style="font-size: 16px;" class="text-primary">(Note: Maximum payout amount is <? echo $maxCredits; ?>)</span></h2>

               </div>
               <? 
			    if($isMerchant == 0){
					echo '<div class="alert alert-danger">Your account is not a sales manager account, Please contact admin.</div>';
				}
				else if($verified == 0){
					echo '<div class="alert alert-danger">Your Account is not verified, Please <a style="color: #7a7070;" href="'.$BASE_URL.'shop-account.php#kyc">click here</a> to verify</div>';
				}
				else if($verified == 2){
					echo '<div class="alert alert-warning">Your Account is pending, Please wait for admin to verify.</div>';
				}
			    else if($checkWithDraw == 1){ 
			   
                if(strip_tags($message) != '')
                	echo '<div class="clsError alert alert-success" style="font-size:22px;">'.$message.'</div>';
				if($messageError != '')
                	echo '<div class="clsError alert alert-danger" style="font-size:22px;">'.$messageError.'</div>';
				if($checkWithDraw == '0')
			         echo '<div class="clsError alert alert-danger" style="font-size:22px;">You dnt have access, please contact the site admin!</div>';
				else
				{
				?>
				
				<div class="noMethod alert-danger alert">You Are Not Allowed Please Contact us!</div>
               <div class="basic-form">
                  <form  method="post" action="withdrawusd.php" name="frm" id="frm">
					  <!-- row -->
					<div class="row">
						<div class="col-xl-7 col-lg-7">
							<div class="card">
								
								<div class="card-body">
									<div class="basic-form">

											<div class="row align-items-center">
												<div class="col-xl-4 mb-4 col-xxl-4 col-md-4 col-sm-4">
													<div class="media align-items-center bgl-secondary rounded p-2">
														<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
															<span class="donut2" data-peity='{ "fill": ["rgb(172, 57, 212)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>8/8</span>
														</div>
														<div class="media-body">
															<a href="javascript:void(0);">
																<h4 class="fs-15 text-black font-w600 mb-0">Total USD Balance</h4>
																<span class="fs-14">$<? echo isset($totalUsdBalance) ? number_format($totalUsdBalance,2,",",".") : '0'; ?></span>
															</a>	
														</div>
													</div>
												</div>

												<div class="col-xl-4 mb-4 col-xxl-4 col-md-4 col-sm-4">
													<div class="media bgl-success rounded p-2 align-items-center">
														<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
															<span class="donut2" data-peity='{ "fill": ["rgb(43, 193, 85)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>10/10</span>
														</div>
														<div class="media-body">
															<a href="javascript:void(0);">
																<h4 class="fs-15 text-black font-w600 mb-0">Withdraw Allow</h4>
																<span class="fs-14">$<? echo isset($totalUsdBalanceWithDraw) ? number_format($totalUsdBalanceWithDraw,2,",",".") : '0'; ?></span>
															</a>
														</div>
													</div>
												</div>

												<div class="col-xl-4 mb-4 col-xxl-4 col-md-4 col-sm-4">
													<div class="media bgl-info rounded p-2 align-items-center">
														<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
															<span class="donut2" data-peity='{ "fill": ["rgb(70, 30, 231)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>10/10</span>
														</div>
														<div class="media-body">
															<a href="javascript:void(0);">
																<h4 class="fs-15 text-black font-w600 mb-0">On Hold</h4>
																<span class="fs-14">$<? echo isset($totalUsdBalanceHold) ? number_format($totalUsdBalanceHold,2,",",".") : '0'; ?></span>
															</a>	
														</div>
													</div>
												</div>
												
												
											</div>

										<div class="row-fluid boxes">
											<div class="form-group col-md-12">
											   <label class="">Amount<span class="required">*</span></label>
											   <input type='text' class="calculate updateno form-control" value="<? echo roundMe($amounEdit) > 0 ? roundMe($amounEdit) : isset($_POST['txtCredits']) ? $_POST['txtCredits'] : ''; ?>" maxlength="10" name="txtCredits" id="txtCredits" required="required" />
											</div>
											
											<div class="form-group col-md-12">
											   <label class="">Payment Method<span class="required">*</span></label>
											   <select  class=" form-control gateways" name="pMethod">
													<option value=""> Select Payment Method</option>
												
													<?
														if(isset($_POST['pMethod'])){
															$pID = $_POST['pMethod'];
														}
														$hide = 1;
														$k = 0;
														$details = '';
														while($row = $objDBCD14->fetchNextObject($rsPMethods2))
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
													?>
														<option value="<? echo $row->PaymentMethodId; ?>" <? if($k == 0 || $pID == $row->PaymentMethodId) echo 'selected'; ?>><? echo $row->PaymentMethod; ?></option>
														
														
													<?
														$k++;
													}
													?>
											
											 </select>
											</div>
											
											
											
											<? 
											while($row = $objDBCD14->fetchNextObject($rsPMethods))
											{?>
											 <input type="hidden" id="hdFee<? echo $row->PaymentMethodId; ?>" name="hdFee<? echo $row->PaymentMethodId; ?>" value="<? echo $row->Fee; ?>" />
											<input type="hidden" id="hdVat<? echo $row->PaymentMethodId; ?>" name="hdVat<? echo $row->PaymentMethodId; ?>" value="<? echo $row->Vat; ?>" />
											<input type="hidden" id="hdFlat<? echo $row->PaymentMethodId; ?>" name="hdFlat<? echo $row->PaymentMethodId; ?>" value="<? echo $row->Flat; ?>" />
											<span style="display:none" id="hdDtl<? echo $row->PaymentMethodId; ?>" name="hdDtl<? echo $row->PaymentMethodId; ?>"><? echo str_replace('"', "'", $pDetails); ?></span>
											<?
											}
											?>
											
										 </div>
									 
									 <div id="fields">
										<?	echo $html; ?>
									 </div>
									</div>
								</div>
							</div>
						</div>
						
						<? if($disableFeature == 0){ ?>
						<div class="col-xl-5 col-lg-5">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">PAYMENT DETAILS:</h4>
								</div>
								<div class="card-body">
									<div style="background:#fff;border:none;color:#666;" class="addfundsidebar alert1 alert-info" id="">
                                        <table cellspacing="0" cellpadding="10" style="width: 100%;">
                                        <tbody>
                                            <tr style="border: none;">
                                                  <td style="width:40px"><span style="margin-left:15px;"><? echo $myCurrSymbol; ?></span></td>
                                                  <td>Your Current USD Balance</td>
                                                  <td align="right"><span class=""><?php echo roundMe($totalUsdBalance); ?></span> <? echo $myCurrency; ?></td>
                                            </tr>
											
                                            <tr style="border: none;background: #f4f2fe; font-weight: 600;">
                                                  <td style="width:40px"><span style="margin-left:15px;"><? echo $myCurrSymbol; ?></span></td>
                                                  <td>WithDraw allow USD </td>
                                                  <td align="right"><span class="calculate balance"><?php echo roundMe($totalUsdBalanceWithDraw); ?></span> <? echo $myCurrency; ?></td>
                                            </tr>
                                            <tr>
                                                  <td><span>+ <? echo $myCurrSymbol; ?> </span></td>
                                                  <td><span class="taxname"></span></td>
                                                  <td align="right"><span class="calculate tax"></span> <? echo $myCurrency; ?></td>
                                            </tr>
                                            <tr>
                                                  <td><span>+ <? echo $myCurrSymbol; ?> </span></td>
                                                  <td><span class="vatname"></span></td>
                                                  <td align="right"><span class="calculate vat"></span> <? echo $myCurrency; ?></td>
                                            </tr>
                                            <tr>
                                                  <td><span>+ <? echo $myCurrSymbol; ?> </span></td>
                                                  <td><span class="flatname"></span></td>
                                                  <td align="right"><span class="calculate flat"></span> <? echo $myCurrency; ?></td>
                                            </tr>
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
                                        </tbody>
                                    </table>
                                    </div>
                                    <div style="padding-left: 44px; border-top: 1px solid #aeaeae; border-bottom: 1px solid #aeaeae; margin-bottom: 20px; height: 39px; padding-top: 9px; font-weight: 600; background: #f5f5f5;">
                                        <div>Total will deduct now &nbsp <span  class="pull-right"><? echo $myCurrency; ?> </span> <span style=" margin-right: 5px; " class="total-paynow pull-right" id="tdTotalToPay"> 0.0 </span></div>
										
                                    </div>
									
										<? if($disableFeature == 0){ ?>
											<button type="submit" class=" btn btn-primary pull-right" id="btnWithDraw" value="1" name="btnWithDraw">Request for payout</button>
										<? } ?>
										
										<div class="clsError font-w600 mb-0" id="dvError" style="display:none; font-size: 16px; color: red">&nbsp;</div>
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
						<? } ?>	
						</div>
					</form>	
					</div>
               </div>
			   <? } 
			   }else{ echo '<div style="color:red; font-size:17px;"><b>You dnt have access to withdrawamount, please talk to admin!</b></div>'; } ?>
            </div>
         </div>
      </div>
   </div>
</div>

<?php 
	if($hide == 1){
		echo '<style>.basic-form{display: none} .noMethod{display: block}  </style>';
	}
	else{
		echo '<style>.noMethod{display: none}  </style>';
	}
?>
<!--**********************************
   Content body end
   ***********************************-->
<? include "template$THEME/shop-footer-client.php";  ?>
