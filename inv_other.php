<? 
include "template$THEME/shop-header-client.php";
$CUST_CH_114 = 'Phone no'; 
$currency = '$';

?>
<style>
	.font-w500 {
		display: block;
		font-size: 16px !important;
	}
	.table tbody tr td {
		border-color: #181f395e;
		padding: 7px 9px;
	}
	.container-fluid , .card-header , .card-body{
		padding-top: 2px !important;
	}
	.card-header{
		margin-bottom: 15px;
	}
	.fs-34 {
		font-size: 27px !important;
	}
	@font-face {
	font-family: "Brittany Signature";
	font-style: normal;
	font-weight: 600;
	src: local("Brittany Signature"), url("https://fonts.cdnfonts.com/s/39082/BrittanySignature-LjyZ.woff") format("woff");
	}
	.signature{
	font-family: "Brittany Signature";
	font-weight: 700;
	margin-left: 15px;
	display: inline-block;
	margin: 0px;
	font-size: 30px;
	border-bottom: 1px solid #cac4c4;
	min-width: 120px;
 	}
	.p_email{
   display: none;
   }
   .pay-form {
   position: relative;
   width: 100%;
   max-width: 590px;
   padding: 5px 30px;
   border: 2px solid hsl(199deg 100% 43% / 15%);
   border-radius: 20px;
   background-color: #fff;
   box-shadow: 0 -20px 60px 0 hsl(0deg 0% 86% / 30%);
   }
   .pay-h1 {
   margin-top: 15px;
   margin-bottom: 15px;
   color: #000;
   font-size: 28px;
   line-height: 38px;
   font-weight: 400;
   text-align: center;
   text-transform: none;
   }
   .merchant-card {
   display: flex;
   padding: 35px 30px;
   flex-direction: column;
   justify-content: flex-start;;
   border: 1px hsla(0,0%,74.1%,.15);
   border-radius: 0;
   background-color: rgba(231,231,255,.3);
   }
   .touchless-button:hover {
   background-color: #4b8df8ad;
   color: #fff;
   }
   .touchless-button {
   min-height: 40px;
   margin-top: 20px;
   border-radius: 30px;
   background-color: #0098da;
   transition: all .4s ease;
   font-family: "Mamo Sans",sans-serif;
   color: #fff;
   font-size: 16px;
   font-weight: 500;
   text-align: center;
   border: none;
   }
   .alert h2{
   font-size: 25px;
   margin: 10px
   }
   .imgBinance{
   width: 100px;
   }
   .binanceDesc{
   font-size: 16px;
   margin-top: 10px;
   }
   .binanceBtn{
   display: block;
   text-align: center;
   width: 100%;
   min-height: 28px !important;
    margin-top: 3px !important;
   }
   .alignleft {
   float: left;
   font-size: 18px;
   }
   .alignright {
   float: right;
   }
   .amountBinance{
   color: #2cbb2a;
   font-weight: 700;
   font-size: 21px;
   }
   .imgBinanceLogo{
   clear: both;
   display: block;
   margin: 0 auto;
   width: 200px;
   }
   @media (max-width: 768px) {
   .pay-form , .merchant-card{
   padding: 9px;
   }
   }
   .product-view{
   min-height: 260px !important;
   }
   .loader {
   border: 16px solid #f3f3f3;
   border-radius: 50%;
   border-top: 16px solid #3498db;
   width: 39px;
   height: 40px;
   left: 52%;
   top: 33%;
   -webkit-animation: spin 2s linear infinite; /* Safari */
   animation: spin 2s linear infinite;
   }
   .loader_msg{
   height: 40px;
   left: 50%;
   top: 48%;
   position: absolute;
   color: #000 !important;
   font-size: 25px;
   }
   .binanceBtn{
   display: block;
   text-align: center;
   width: 100%;
   }
   .alignleft {
   float: left;
   font-size: 18px;
   }
   .alignright {
   float: right;
   }
   .amountBinance{
   color: #2cbb2a;
   font-weight: 700;
   font-size: 21px;
   }
   /* Safari */
   @-webkit-keyframes spin {
   0% { -webkit-transform: rotate(0deg); }
   100% { -webkit-transform: rotate(360deg); }
   }
   @keyframes spin {
   0% { transform: rotate(0deg); }
   100% { transform: rotate(360deg); }
   }
   #time_left{
	font-size: 18px;
    font-weight: 600;
    text-shadow: 0 0 20px #48c8ff;
    margin-bottom: -2px;
   }
   #time_left div {
		display: inline-block;
		margin: 3px;
	}
	.content-body .container{
		margin-top: 0px;
	}
	<? if($pMethodId == 41){ ?>
		.currency_binance{
			display: block;
		}
	<?	}else{	?>
		.currency_binance{
			display: none;
		}
	<?	}	?>
</style>
<!--**********************************
   Content body start
   ***********************************-->
 
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="col-lg-12">
            <div class="">
				<div class="row">
					<div class="col-xl-12">
						<div class="row">
							<div class="col-xl-12">
								<div class="card">
									<?
									if(isset($_REQUEST['success']) && $_REQUEST['success'] == '1')
										echo '<div class="clsError alert alert-success" style="font-size:22px;">Your card has been charged successfully and credits have been added into your account!</div>';
									else if(isset($_REQUEST['success']) && $_REQUEST['success'] == '2')
										echo '<div class="clsError alert alert-success" style="font-size:22px;">Your card has been charged successfully. Please contact admin to add credits into your account!</div>';
									if(isset($_REQUEST['failure']) && $_REQUEST['failure'] != '')
										echo '<div class="clsError alert alert-danger" style="font-size:22px;">Payment failed: '.$_REQUEST['failure'].'</div>';
									if($message != '')
										echo '<div class="clsError alert alert-danger" style="font-size:22px;">'.$message.'</div>';
									if(isset($_REQUEST['msg']))
										echo '<div class="clsError alert alert-success" style="font-size:22px;">'.$_REQUEST['msg'].'</div>';
									if(isset($_REQUEST['msg_error']))
										echo '<div class="clsError alert alert-danger" style="font-size:22px;">'.$_REQUEST['msg_error'].'</div>';
									?>
									<div class="card-header d-sm-flex d-block border-0 pb-0" style="margin-top: 20px;">
										<div class="mr-auto mb-sm-0 mb-3">
											<p class="fs-14 mb-1">
												<? if($isWithDraw == 0){ ?>
												ID Payment 
												<span class="fs-18 text-black font-w600">#<? echo $id; ?></span> 
												<?
												}
													if($pStatusId == '1')
													echo "<label class='badge badge-danger' style='margin-left: 20px;'>Unpaid</label> ";
													else if($pStatusId == '2')
													echo "<label class='badge badge-success' style='margin-left: 20px;'>Paid</label>";
													else if($pStatusId == '3')
													echo "<label class='badge badge-danger' style='margin-left: 20px;'>Canceled</label>";
													else if($pStatusId == '5')
													echo "<label class='badge badge-primary' style='margin-left: 20px;'>Review</label>";
												?>
												<? if($paidDtTm != '') { ?>
												<label class="label"><? echo $CUST_CH_125; ?> : <? echo $paidDtTm; ?></label>
												<? } ?>
												
												<label class="label"><? echo ($isWithDraw == 0 ? 'Invoice Date' : 'Submission Date' ); ?> : <? echo $invDate; ?></label>

												<a href="buycredits.php" class="text-primary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
											</p>
										</div>
										<div>
										<? if($pStatusId == '1' && $withDrawInvoice != 1){ ?>
											<a class=" btn btn-success btn-rounded mb-sm-0 mb-2" data-toggle="collapse" href="#payNow" role="button" aria-expanded="false" aria-controls="payNow">
												Pay Now 
											</a>
										
											
											<a href="javascript:void(0)"  data-id="<? echo $id; ?>" class="pdfDownload btn btn-primary btn-rounded mb-sm-0 mb-2"><i class="las la-download scale5 mr-3"></i>Download Report</a>
											
											<? } ?>  
										</div>
									</div>
									<div class="card-body border-bottom">
										<div class="collapse" id="payNow">
											<div class="card card-body" style="padding: 20px; margin-bottom : 40px; background: #f1f1f1; ">
												<div class="form-row">
													<div class="col-md-6">
													<form  method="post" action="submitpayment.php" name="frm" id="frm">
														<div class="form-group">
															<label style="margin-top: 10px;">Payment Method:*</label>
															<select class="form-control select2" name="pMethod" id="pMethod" required style="width: 100%; color: inherit;">
																<option value="">Please Select Payment Method</option>
																<?
																$bq = $strHiddenFlds = $details = '';
																$k = 0;
																while($row = $objDBCD14->fetchNextObject($rsPMethods))
																{
																	$fee = $row->Fee;
																	if(isset($FEES[$row->PaymentMethodId]) && $FEES[$row->PaymentMethodId] != '' && is_numeric($FEES[$row->PaymentMethodId]))
																		$fee = $FEES[$row->PaymentMethodId];
																	$imgName = 'images/payment/mobile-payment.png';
																	if($row->PayImage != '')
																		$imgName = "uplds$THEME/".$row->PayImage;
																	$strHiddenFlds .= '<input type="hidden" id="hdFee'.$row->PaymentMethodId.'" name="hdFee'.$row->PaymentMethodId.'" value="'.$fee.'" /><input type="hidden" id="hdVat'.$row->PaymentMethodId.'" name="hdVat'.$row->PaymentMethodId.'" value="'.$row->Vat.'" />';                                                    ?>
																<option <? echo ($row->PaymentMethodId == $pMethodId ? 'selected' : ''); ?> value="<? echo $row->PaymentMethodId; ?>"><? echo $row->PaymentMethod; ?></option>
																<?php $k++; } ?>
															</select>
														</div>
														
														<div class="form-group currency_binance">
														   <label for="amount">Currency: </label>
														   <select class="form-control" id="currencyBinance" placeholder="Currency you want to Pay" name="currencyBinance">
																<option value="USDT">USDT</option>
																<option value="BUSD">BUSD</option>
														   </select>
														</div>
														
														<div class="form-group transactionIdDiv">
															<label>Transaction ID:*</label>
															<input type="text" value="" name="transactionId" class="form-control">
														</div>
														<div class="form-group">
															<label>First Name:*</label>
															<input type="text" value="<? echo $firstName; ?>" name="fname" class="form-control">
														</div>
														<div class="form-group">
															<label>Last Name:*</label>
															<input type="text" value="<? echo $lastName; ?>" name="lname" class="form-control">
														</div>
														<div class="form-group">
															<label>Address:*</label>
															<input type="text" value="<? echo $address; ?>" name="address" class="form-control">
														</div>
														<div class="form-group">
															<label>City:*</label>
															<input type="text" value="<? echo $city; ?>" name="city" class="form-control">
														</div>
														 <div class="form-group">
															<label class="control-label">Country*</label>
															<div class="controls">
															  <select class="form-control" name="country" id="countryVat">
																<option value="">Please Select Country</option>
																<? FillCombo($countryIOS, 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
																</select> 
															</div>
														</div>
														<div class="form-group">
														
															<input type="hidden" class="form-control" required="required" style="font-size:24px; color:#E81516;" value="<? echo $invCredits; ?>" maxlength="10" name="txtCredits" id="txtCredits" />
															<? echo $strHiddenFlds;?>
															<input type="hidden" id="hdFileName" name="hdFileName" value="invoice.php?id=<? echo $id.'&'; ?>" />
															<input type="hidden" id="currSymbol" name="currSymbol" value="<? echo $myCurrSymbol; ?>">
															<input type='hidden' name='csrfToken' value='<? echo($_SESSION['gsmfsnShop_CSRFToken']) ?>' />
															<input type="hidden" id="myCurrency" name="myCurrency" value="<? echo $myCurrency; ?>">
															<input type="hidden" id="amount" name="amount" value="0">
															<input type="hidden" id="grdTotal" name="grdTotal" value="0">
															<input type="hidden" id="clcr" name="clcr" value="<? echo $CONVERSION_RATE; ?>">
															<input type="hidden" id="invoiceId" name="invoiceId" value="<? echo $id; ?>">
															<input type="hidden" id="minCr" name="minCr" value="<? echo $minCr; ?>">
															<input type="hidden" id="maxCr" name="maxCr" value="<? echo $maxCr; ?>">
															<input type="submit" value="Submit" name="btnBuyCredits" class="btn btn-primary">
														
														</div>
														
														</form>	
													</div>
													<div class="col-md-6">
														<div style="background: #f1f1f1; border: none; color: #666; padding: 8px; margin-top: 31px;" class="addfundsidebar alert1 alert-info" id="tdPmntMthdDtls">
															<?
																$bq = $strHiddenFlds = $details = '';
																$k = 0;
																while($row = $objDBCD14->fetchNextObject($rsPMethods2))
																{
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
															?>	
																<span style=" <? echo ($row->PaymentMethodId == $pMethodId ? '' : 'display:none') ?>" id="hdDtl<? echo $row->PaymentMethodId; ?>" name="hdDtl<? echo $row->PaymentMethodId; ?>"><? echo str_replace('"', "'", $pDetails); ?></span>
															<?php $k++; } ?>	
														</div>
													</div>
												</div>
											</div>
										</div>
										
									
										<div class="d-flex flex-wrap mb-sm-2 justify-content-between">
											<div class="pr-3 mb-3">
												<p class="fs-14 mb-1">Client:</p>
												<span class="text-black fs-18 font-w500">Name: <? echo " $firstName $lastName </span>"; ?></span>
                                                <span class="text-black fs-18 font-w500">Email:<? echo $email; ?></span>
                                                <span class="text-black fs-18 font-w500">Phone:<? if($phone != '')	echo " $phone"; ?></span>
											</div>
											<div class="pr-3 mb-3">
												<p class="fs-14 mb-1">Address:</p>
                                                <span class="text-black fs-18 font-w500">Address: <? if($address != '')	echo $address; ?></span>
                                                <span class="text-black fs-18 font-w500">City: <? if($city != '')	echo "$city"; ?></span>
                                                <span class="text-black fs-18 font-w500">State: <? if($state != '')	echo ", $state"; ?></span>
                                                <span class="text-black fs-18 font-w500">Zip: <? if($zip != '')	echo ", $zip"; ?></span>
                                                <span class="text-black fs-18 font-w500">Country: <? if($country != '')	echo ", $country"; ?></span>
											</div>
											<div class="pr-3 mb-3">
												<p class="fs-14 mb-1">Pay To:</p>
												<span class="text-black fs-18 font-w500"><? echo '<span class="text-black fs-18 font-w500">' . $rowSettings->Company."</span>";  ?></span>
												<span class="text-black fs-18 font-w500"><? echo '<span class="text-black fs-18 font-w500">' . $rowSettings->ContactUsEmail."</span>";  ?></span>
											</div>
											<div class="pr-3 mb-3">
												<p class="fs-14 mb-1">Payment Details:</p>
												<span class="text-black fs-18 font-w500"><? echo 'Payment Method'; ?>: <? echo $pMethod; ?></span>
                                                <span class="text-black fs-18 font-w500"><? echo 'Transaction #'; ?>: <? echo $transactionId; ?></span>
                                                <span class="text-black fs-18 font-w500"><? echo 'Invoice Credits'; ?>: <? echo $currency.''.roundMe($invCredits); ?></span>
                                                <span class="text-black fs-18 font-w500"><? echo 'Invoice Amount '; ?>: <? echo $currency.''.roundMe($invAmount); ?></span>
                                                <span class="text-black fs-18 font-w500"> <? echo 'Payer Email'; ?>: <? echo $payerEmail; ?></span>
                                                <span class="text-black fs-18 font-w500"> <? echo 'Name'; ?>: <? echo $name; ?></span>
											</div>
										</div>
										<div class="p-3 rounded fs-14" style="display: flow-root;">
											<table class="table table-bordered table-striped">
											<? if($isPackage != 0){ ?>
												<tr>
													<td><strong><? echo 'Package'; ?></strong></td>
													<td><strong><? echo 'Days'; ?></strong></td>
													<td width="90x"><div style="text-align:right"><strong><? echo 'Price'; ?></strong></div> </td>
												</tr>
												<tr>
													<td><? echo $rowPackg->Title; ?></td>
													<td><? echo $rowPackg->Days; ?></td>
													<td style="text-align:right"><? echo $currency.''.roundMe($rowPackg->Price); ?></td>
												</tr>
											<? }
											else if($invGenerate == 1){ ?>
												<tr>
													<td><strong><? echo 'Item'; ?></strong></td>
													<td><strong><? echo 'Quantity'; ?></strong></td>
													<td><strong><? echo 'Price'; ?></strong></td>
													<td width="90x"><div style="text-align:right"><strong><? echo 'Total Price'; ?></strong></div> </td>
												</tr>
												<?
												if($totalRecords != 0)
												{
													$total = 0;
													$i = 0;
													while($row = $objDBCD14->fetchNextObject($rsProducts))
													{ ?>
													<tr>
														<td><? echo $row->Item; ?></td>
														<td><? echo $row->Qty; ?></td>
														<td><? echo $currency.''.roundMe($row->Price); ?></td>
														<td style="text-align:right"><? echo $currency.''.roundMe($row->Price*$row->Qty); ?></td>
													</tr>
													<? } } ?>
											<? }else if($isStore == 1){ ?>
												<tr>
													<td><strong><? echo 'Image'; ?></strong></td>
													<td><strong><? echo 'Service'; ?></strong></td>
													<td><strong><? echo 'Quantity'; ?></strong></td>
													<td><strong><? echo 'Unit Cost'; ?></strong></td>
													<td width="90x"><div style="text-align:right"><strong><? echo 'Total Price'; ?></strong></div> </td>
												</tr>
												<?
												if($totalRecords != 0)
												{
													$total = 0;
													$i = 0;
													while($row = $objDBCD14->fetchNextObject($rsProducts))
													{ 
														$image = $BASE_URL.'img/noImageFound.png';
														if(str_replace(' ','',$row->Pic)){
															$image = $BASE_URL.'uplds1/'.$row->Pic;	
														}
												
													?>
													<tr>
														<td><img src="<? echo $image; ?>" width="40px"></img>    </td>
														<td><? echo $row->ServiceTitle; ?></td>
														<td><? echo $row->Qty; ?></td>
														<td><? echo $currency.''.roundMe($row->Price); ?></td>
														<td style="text-align:right"><? echo $currency.''.roundMe($row->Price*$row->Qty); ?></td>
													</tr>
													<? } } ?>
											<? }else{ ?>	
												<tr>
													<td><strong><? echo 'Description'; ?></strong></td>
													<td><strong><? echo 'Quantity'; ?></strong></td>
													<td><strong><? echo 'Unit Cost'; ?></strong></td>
													<td width="90x"><div style="text-align:right"><strong><? echo 'Total'; ?></strong></div> </td>
												</tr>
												<tr>
													<td><? 
														if($withDrawInvoice == 0){
															echo $byAdmin == '1' ? 'Funds added by Admin' : 'Funds purchased by Client'; 
														}
														else{
															echo 'Withdraw amount'; 
														}
														?></td>
													<td>1</td>
													<td><? echo $currency.''.roundMe($invCredits); ?></td>
													<td style="text-align:right"><? echo $currency.''.roundMe($invCredits); ?></td>
												</tr>
											<? }?>	
												
											</table>  
											
												<? if($paymentStatus == 1 && $pMethodId == 39 && $pngAbsoluteFilePath != ''){ ?>
												<table class="table align-right table-bordered" style="width:70%;float:left;">
													<div class="signatureDiv" style=" position: absolute; ">
														<div class="container containerCustom pay-form-wrap pay-form timerDiv">
														  <div class="col-sm-12">
															 <div class="text-center">
																<h3 class="binanceDesc" style=" margin-bottom: 3px; color: #ef2222;">Unpaid Invoice will be expire in</h3>
																 <div id="time_left" class="amountBinance"> </div>
																<img class="imgBinanceLogo text-center" src="../images_pr/BinancePay.png" />
																<h3 class="binanceDesc">Open the Binance app and scan the QR Code</h3>
																<img class="imgBinance text-center" src="<? echo $pngAbsoluteFilePath; ?>" />
																<button type="button" class="touchless-button binanceBtn">After pay click here</button>
															 </div>
														  </div>
													   </div>
													</div>
												</table>
												<? } ?>
											
											<table class="table align-right table-bordered" style="width:30%;float:right;">   
												<tr>
													<td><div align="right"><? echo 'Sub Total'; ?>:</div></td>
													<td align="right" width="96px"><strong><? echo $currency.''.(roundMe($invCredits)+roundMe($discount)); ?></strong></td>
												</tr>
												<tr>
													<td><div align="right"><? echo 'Fee Amount'; ?>:</div></td>
													<td align="right" width="96px"><strong class="paymentFee"><? echo $currency.''; echo $feeInv + $flat +$radarFee; ?></strong></td>
												</tr>
												
												<tr>
													<td><div align="right"><? echo 'Vat'; ?>:</div></td>
													<td align="right" width="96px"><strong class="vatHmlt"><? echo $currency.''.roundMe($vat); ?></strong></td>
												</tr>
												
												<? if($discount > 0) { ?>
												<tr>
													<td><div align="right"><? echo 'Discount'; ?>:</div></td>
													<td align="right" width="96px"><strong><? echo $currency.''.roundMe($discount); ?></strong></td>
												</tr>
												<? } ?>
												
												<? if($shpAmount > 0) { ?>
												<tr>
													<td><div align="right"><? echo 'Shipping Amount'; ?>:</div></td>
													<td align="right" width="96px"><strong><? echo $currency.''.roundMe($shpAmount); ?></strong></td>
												</tr>
												<? } ?>
												
												<? if($amountPaid > 0) { ?>
												<tr>
													<td><div align="right"><b><? echo 'Grand Total'; ?>:</b></div></td>
													<td align="right" width="96px"><strong class="amountTotal"><? echo $currency.''.roundMe($amountPaid); ?></strong></td>
												</tr>
												<? } ?>
												
												<tr>
													<td><div align="right"><b><? echo 'Grand Total'; ?>:</b></div></td>
													<td align="right" width="96px"><strong class="amountTotal"><? echo $currency.''.roundMe($invAmount + $shpAmount); ?></strong></td>
												</tr>
												
												<tr>
													<td><div align="right"><b><? echo 'Amount Left'; ?>:</b></div></td>
													<td align="right" width="96px"><strong><? echo $currency.''.roundMe($balanceUser); ?></strong></td>
												</tr>
											</table>
											<? if($discount > 0){ ?>
												<span style=" color: #7e7e7e; font-size: 16px; font-weight: 500; ">Discount Reason: <? echo $discountReason; ?></span>
											<? } ?>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
            </div>
         </div>
      </div>
   </div>
</div>
<!--**********************************
   Content body end
   ***********************************-->
<? include "template$THEME/shop-footer-client.php";  ?>
 <script language="javascript" src="include/js/modules/buy_credits.js?v=<? echo rand_string(5);?>"></script>
 <script type="text/javascript" src="js/timer.js"></script>

<? 
	/* 
	$date1 = strtotime(date("Y-m-d H:i:s", strtotime($createdAt))); 
	$date2 = strtotime(date("Y-m-d H:i:s"));

	$diff = abs($date2 - $date1);
	$minutes = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60); 
	$seconds = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $minutes*60)); 
	*/
?>	
<script>
	$("#countryVat").change(function () {
		var country = $(this).val();
		var p_id = $('#pMethod').val();
		
		$.ajax({
			type: "POST",
			url: " <? echo $BASE_URL; ?>get_country_vat_details.php",
			dataType: "JSON",
			data: {
				country: country,
				invId: <? echo $id; ?> , 
				selectedPaymentMethod: p_id
			},
			success: function (response) {
				$('.amountTotal').html('$'+response.amount);
				$('.vatHmlt').html('$'+response.vat);
				$('.amountTotal').html('$'+response.amountWithoutFormat);
			}
		});
	});
	
	$(document).ready(function(){
		$(document).on('change','#pMethod',function (){		  
			var id = $(this).val();
			
			if(id == 41){
				$('.currency_binance').fadeIn();
			}
			else{
				$('.currency_binance').fadeOut();
			}
			
			$.ajax({
				type: "POST",
				async: false,
				url: '<? echo $BASE_URL; ?>get_payment_method_details.php',
				dataType: 'json',
				data: {id: id, payment_id: <? echo $id; ?>},
				success: function (result) {
					$('.paymentFee').html(result.percentage);
					$('.amountTotal').html('$'+result.grandtotal);
				}
			});
		});
	});
	
    function printNow(divName) {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
	
	</script>
	
	<script>
	<? if($paymentStatus == 1){ ?>
		var minute = <? echo 59-$minutes; ?>;
		var sec = <? echo 60-$seconds; ?>;
		
		set_timer($('#time_left'), ['' , '', minute+0, sec], function(block) {
			block.html('<h1 color: Red>Time is over</h1>');
		});
		<? } ?>
		
		$('.binanceBtn').click(function(){
			$.ajax
			({ 
				url : '<? echo $BASE_URL; ?>inv_status_change.php',
				data: {"invId": <? echo $id; ?> , "type": 'checkStatus'},
				type: 'post',
				dataType:'json',
				async: false,
				success: function(data)
				{
					swal({
						title: 'Invoice Details',
						text: '',
						html: data.html,
						type: data.type
					});
					if(data.paymentStatus == 2){
						setTimeout(function(){ $(location).attr('href', data.url); }, 3000);
					}
					
				}
			});
		});
		
		
		<? if($paymentStatus == 1){ ?>
			setInterval(function()
			{ 
				$.ajax
				({ 
					url : '<? echo $BASE_URL; ?>inv_status_change.php',
					data: {"invId": <? echo $id; ?> , "type": 'checkStatus'},
					type: 'post',
					dataType:'json',
					async: false,
					success: function(data)
					{
						if(data.paymentStatus == 2){
							swal({
								title: 'Invoice Paid',
								text: '',
								html: 'This Invoice is Paid and, link is no more available',
								type: 'success'
							});
							window.location.reload();
						}
						else if(data.paymentStatus == 5){
							swal({
								title: 'Invoice In Review',
								text: '',
								html: 'This Invoice is in Review and, link is no more available',
								type: 'success'
							});
							window.location.reload();
						}
					}
				});
			}, 5000);//time in milliseconds 
		<? } ?>
	</script>
	
	<link rel="stylesheet" href="https://mophy.dexignzone.com/laravel/demo/vendor/sweetalert2/dist/sweetalert2.min.css">	
	<script src="https://mophy.dexignzone.com/laravel/demo/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
	<script src="https://mophy.dexignzone.com/laravel/demo/js/plugins-init/sweetalert.init.js" type="text/javascript"></script>
		