<?
error_reporting(0);
require('../../php/startsession.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
	
	if(isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != ''){
		
		$customerId = $_SESSION['GSM_FUS_ECustomerId'];
		$pckgId = isset($_POST['pckgId']) ? $_POST['pckgId'] : '';
		$pckgMonth = isset($_POST['pckgMonth']) ? $_POST['pckgMonth'] : '';
		$type = isset($_POST['type']) ? $_POST['type'] : '';
		$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
		$endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';
		$bannerYes = isset($_POST['bannerYes']) ? $_POST['bannerYes'] : '0';
		
		$bannerPrice = $discount = $subTotal = $grandTotal = $disCountPrice = 0;
		
		
		// Set Date Format;
		$explodedStart  = explode(' ',$startDate);
		$explodedEnd 	= explode(' ',$endDate);
		
		$startDate = $explodedStart[0] . ' ' . $explodedStart[1] .' '.$explodedStart[2] . ' ' . $explodedStart[3];
		$endDate = $explodedEnd[0] . ' ' . $explodedEnd[1] .' '.$explodedEnd[2] . ' ' . $explodedEnd[3];
		
		// Calculate from both dates and see days rely in which advertisement range.
		$start_date = strtotime(date('Y-m-d',strtotime($startDate)));
		$end_date =  strtotime(date('Y-m-d',strtotime($endDate)));
		
		
		//$startDate = date('Y-m-d',strtotime($startDate));
		//$endDate = date('Y-m-d',strtotime($endDate));
		
		$rowPckDetails = $objDBCD14->queryUniqueObject("SELECT stp.* FROM tbl_gf_store_home_packages  as stp WHERE Id = '$pckgId' ORDER BY Id ASC" );
		
		// This is for discount logic
		$pckgDays = ($end_date - $start_date)/60/60/24;
		
		
		// Per day price * Days	
		$subTotal = $rowPckDetails->PerDayPrice * $pckgDays;
		
		if($pckgDays < 30){
			$month = 0;
		}
		else if($pckgDays >= 30 && $pckgDays < 90){
			
			// Package Discount 1 month
			$month = 1;
			
		}
		else if($pckgDays >= 90 && $pckgDays < 180){
			
			// Package Discount 3 month
			$month = 3;
		}
		else if($pckgDays >= 180 && $pckgDays < 360){
			
			// Package Discount 3 month
			$month = 6;
		}
		else{
			$month = 12;
		}
		
		
		if($month > 0){
			
			$rowAdv = $objDBCD14->queryUniqueObject("SELECT stl.*, stp.Name, stp.ThumbImg, stp.PopUpImg, stp.Description, stp.BannerPrice FROM tbl_gf_store_home_packages_listing as stl JOIN tbl_gf_store_home_packages as stp ON stp.Id = stl.PckgId  WHERE Month = '$month' AND PckgId = '$pckgId' ORDER BY Id ASC" );	
			$discount = $rowAdv->Price;
		
		}
		
		$disCountPrice = get_percentage($subTotal,$discount);
		
		$imgThumb = getDomainName().'/uplds1/'.$rowPckDetails->ThumbImg;
		$imgPopUp = getDomainName().'/uplds1/'.$rowPckDetails->PopUpImg;
		
		// Calculate Discount
		$planName = $rowPckDetails->Name;
		if($bannerYes == 1){
			$bannerPrice = $rowPckDetails->BannerPrice;
		}
		
		$grandTotal = ($bannerPrice + $subTotal) - $disCountPrice;
		
		$html = '';
		if($type == 'check_fairs'){
			
			$queryPckgs = "SELECT * FROM tbl_gf_store_home_packages_listing WHERE PckgId = '$pckgId' ORDER BY Month ASC";
			$recordsPckgs = $objDBCD14->query($queryPckgs);
	
			$queryPckgsTd = "SELECT * FROM tbl_gf_store_home_packages_listing WHERE PckgId = '$pckgId' ORDER BY Month ASC";
			$recordsPckgsTd = $objDBCD14->query($queryPckgsTd);
			
			
			$html = '';
			$html .= '<div class="row">
			 <div class="col-md-3 col-sm-12">
				<div class="brooker_detail_img">
				   <a href="" class="img-fluid">
					 
					  <img src="'.$BASE_URL.'uplds1/'.$rowPckDetails->ThumbImg.'" class="img-fluid" alt="">
				   </a>
				</div>
			 </div>
			 <div class="col-md-9 col-sm-12">
				<div class="brooker_detail">
				   <div class="brooker_detail_inner">
					  <div class="broker_head">
						 <h4 class="agent_property_head">
							<a href="" title="" data-id="35">
							'.$rowPckDetails->Name.' 
							</a>
								<div class="rate">
									<input type="radio" id="star5" name="rate" value="5" checked />
									<label for="star5" title="text">5 stars</label>
									<input type="radio" id="star4" name="rate" value="4" checked />
									<label for="star4" title="text">4 stars</label>
									<input type="radio" id="star3" name="rate" value="3" checked />
									<label for="star3" title="text">3 stars</label>
									<input type="radio" id="star2" name="rate" value="2" checked />
									<label for="star2" title="text">2 stars</label>
									<input type="radio" id="star1" name="rate" value="1" checked />
									<label for="star1" title="text">1 star</label>
								</div>
						 </h4>
						 <h4 class="agent_property_price">
							<sup>$</sup>'.$rowPckDetails->PerDayPrice.'<span>/Day </span>
						 </h4>
					  </div>
				   </div>
				   <div class="row no-gutters align-items-center">
					  <div class="col-12 col-sm-12 mb-2 mb-sm-0">
						 <div class="adp">
							<p>'.$rowPckDetails->Description.'</p>
							
							<p style="color: #000; font-weight: 700; margin-top: 22px;">Discounted Ofers</p>
							<table class="table table-bordered prices-table">
								<thead>';
									while($rowPckg = $objDBCD14->fetchNextObject($recordsPckgs)){
										$html.='<th> '.$rowPckg->Month.' Month </th>';
									}	
								$html.='</thead>
								<tbody>';
									while($rowPckg = $objDBCD14->fetchNextObject($recordsPckgsTd)){
										$html.='<td> '.$rowPckg->Price.'%</td>';
									}	
								$html.='</tbody>
							</table>
						 </div>
					  </div>
				   </div>
				</div>
			 </div>
		  </div>';
			
			
			$message = $html_msg = '';
			if($_POST['startDate'] == '' || $_POST['endDate'] == ''){
				$data['status'] 				= 0;
				$message = 'Please select the dates from calender.';
			}
			else{
				$html_msg = '<div class="alert alert-primary" style="width: 100%;font-size: 22px;font-weight: 600;">
					An amount of '.number_format($grandTotal ,2). ' will be deduct from your futue wallet.
					<br/><br/>
					<p class="text-danger"><strong>Are you  sure you want to continue? </strong></p>
				</div>';		
			}			
			
			$data['bannerPrice'] 		= number_format($bannerPrice,2) . ' $';
			$data['discount'] 	 		= number_format($disCountPrice,2) . ' $ ('.$discount.'%)';
			$data['subTotal']    		= number_format($subTotal,2) . ' $';
			$data['grandTotal'] 		= number_format($grandTotal ,2). ' $';
			$data['grandTotalPlan'] 	= $grandTotal;
			$data['htmlMsg'] 			= $html_msg;
			$data['html'] 				= $html;
			$data['message'] 			= $message;
			
		} else if($type == 'purchase'){
			
			$row = $objDBCD14->queryUniqueObject("SELECT A.CustomerId,A.Balance,A.UserName,CONCAT(A.FirstName,' ',A.LastName) as FullName , A.StoreConcatLink,A.Phone FROM tbl_gf_customers A WHERE A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
			
			$storeEmail = $row->UserName;
		    $storeName = $row->StoreConcatLink;
		   
		    $mobNo = $row->Phone;
		    $cName = $row->FullName;
		    $linkStore = getDomainName().'/web/'.$storeName;  
		   
			if (isset($row->CustomerId) && $row->CustomerId != '')
			{
				$userName = $row->UserName;
				$name = $row->FullName;
				
				$balance = 0;
				if($row->Balance != '')
				{
					$ARR_KEYS = getDataEncKeys($objDBCD14);
					$balanceUser = roundMe(decryptFormData($row->Balance, $ARR_KEYS[0], $ARR_KEYS[1]));
					
					if($grandTotal <= $balanceUser){
						
						$startDate = date('Y-m-d',strtotime($startDate));
						$endDate = date('Y-m-d',strtotime($endDate));
						
						// Check if package is already purchased
						
						$rowPckgAvalablity = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_home_packages_purchase WHERE PckgId = '".$pckgId."' AND ('$startDate' BETWEEN StartDate AND EndDate OR '$endDate' BETWEEN StartDate AND EndDate) ");
						
						if($rowPckgAvalablity){
							$data['status']  = '0';
							$data['message'] = 'Sorry, <strong>'.$planName.'</strong> is booked up to ' . date('d M Y',strtotime($rowPckgAvalablity->EndDate)). '<br> Please select any other dates and proceed';
						}
						else{
								
							
							// Package Details
							$objDBCD14->execute("INSERT INTO tbl_gf_home_packages_purchase (CustId, StartDate, EndDate, PckgId, PckgDays,Status,BannerPrice,TotalPrice,DiscountPrice)
							VALUES ('$customerId', '$startDate', '$endDate', '$pckgId', '$pckgDays',1, '$bannerPrice', '$grandTotal', '$disCountPrice')");
							
							// Deduct Balance
							$balance = $balanceUser - $grandTotal;
							$newBalance = encryptFormData($balance, $ARR_KEYS[0], $ARR_KEYS[1]);
							
							$objDBCD14->execute("UPDATE tbl_gf_customers SET Balance = '$newBalance' WHERE CustomerId = '$customerId'");
							$dtTm = setDtTmWRTYourCountry($objDBCD14);
							
							$comments = '';
							$hstDesc = 'Advertisement Purchase ' . $rowPckDetails->Name;
							$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$balanceUser', Description = '$hstDesc', HistoryDtTm = '$dtTm', CreditsLeft = '$balance', Comments = '$comments', Fee = '0', Type = '5'");
							
							// This is for Notification
							$tcktNo = rand_integers(8);
							$ip = $_SERVER['REMOTE_ADDR'];
							$msg = convertNextLineToBRTag($hstDesc);
							$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
							 VALUES ('$tcktNo', '".$customerId."', '0', '', '', '5', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");	
						   
							$arr = getEmailDetails($objDBCD14);
							$IP = $_SERVER['REMOTE_ADDR'];
							
							$htmlAdmin ='';
							if($bannerYes == 1){
									  $htmlAdmin.='<p style="background:#dff0d8;border:1px solid #0097d8;font:normal 14px Arial,Helvetica,sans-serif;color:#3c763d;border-radius:4px;margin:0 0 20px 0;padding:15px">
										<b>Merchant has requested to make a banner for him</b>
									</p>';
							 }
							$htmlAdmin .= '<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;   text-align:left">
							   <thead style="border:1px solid #e5e5e5;background-color:#ffffff">
								  <tr style="background: #f4f4f4;">';

									 $htmlAdmin.='<th style="text-align:left;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color: #645959;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;width:50%;">';
										 $htmlAdmin.='<p style="margin:6px 0px"> Store Details </p>
									</th>
								  </tr>
								  <tr>
									 
									 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;  width: 50%;">
										 <p style=" margin: 6px 0px; ">Store Link: <a style="color: #1EAAE7 !important; " target="_blank" href="'.$linkStore.'"> '.$linkStore.'</a> </p>
										 <p style=" margin: 6px 0px; ">Customer Name: '.$cName.'</p>
										 <p style=" margin: 6px 0px; ">Email: '.$storeEmail.'</p>
										 <p style=" margin: 6px 0px; ">Mobile #:  '.$mobNo.'</p>
										 
									 </th>
								  </tr>
								</thead>
							</table>';
				
							$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> Thank you for purchasing the advertisement '.$rowPckDetails->Name.'. </p> <br />
							
							#HTMLADMIN#
							
							<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
							
							<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;   text-align:left">
							   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
								  <tr>
									 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #d5d3d3;border-width:1px 0 1px 1px">Image</th>
									 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #d5d3d3;border-width:1px 0 1px 1px">Publish Date</th>
									 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #d5d3d3;border-width:1px 0 1px 1px">Expire Date</th>
									 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #d5d3d3;border-width:1px 0 1px 1px">Payment Method</th>
									 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #d5d3d3;border-width:1px 0 1px 1px">Amount</th>
									
								  </tr>
							   </thead>
							   <tbody>
									<tr>
					 
									 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #d5d3d3;border-width:0 1px 1px 1px">
										<img src="'.$imgThumb.'" width="80px"></img>                                                            
									 </td>
									 
									 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #d5d3d3;border-width:0 1px 1px 1px">
										'.date('d M Y',strtotime($startDate)).'                                                            
									 </td>
									
									 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #d5d3d3;border-width:0 1px 1px 1px">
										'.date('d M Y',strtotime($endDate)).'                                                            
									 </td>
									 
									 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #d5d3d3;border-width:0 1px 1px 1px">Futue Wallet</td>
									 
									 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #d5d3d3;border-width:0 1px 1px 1px">'.$subTotal.'$</td>
									 
								  </tr>';
								  
							$emailMsg .= '<tr>
								 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #d5d3d3;border-width:0 1px 1px 1px">Sub Total: '.$subTotal.'$</td>
							  </tr>';
							  
						   $emailMsg .= '
							  <tr>
								 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #d5d3d3;border-width:0 1px 1px 1px">Banner Price: '.$bannerPrice.'$</td>
							  </tr>';
							  
						   $emailMsg .= '
							  <tr>
								 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #d5d3d3;border-width:0 1px 1px 1px">Discount: '.$disCountPrice.'$</td>
							  </tr>';
							  
						   $emailMsg .= '
							  <tr>
								 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #d5d3d3;border-width:0 1px 1px 1px">Total: '.$grandTotal.'$</td>
							  </tr>';
							  
							  
						   $emailMsg .= '</tbody>
						</table>
			
							</div>';
							
							$emailMsgMerchant = str_replace('#HTMLADMIN#','',$emailMsg);
							$emailMsgAdmin = str_replace('#HTMLADMIN#',$htmlAdmin,$emailMsg);
							
							
							 $message = 'Thank you for purchasing <strong>' . $rowPckDetails->Name . '</strong>, Publishing Date <strong>' . date('d M Y',strtotime($startDate)). '</strong> - Expire Date <strong>' . date('d M Y',strtotime($endDate)) .'</strong>   
							Amount of <strong>'.number_format($grandTotal,2).'</strong> has been deducted from your futue wallet';
							
							$messageBot = $message;
							sendBotMessage($customerId,$messageBot,$objDBCD14);
							
							//Customer Email
							sendGeneralEmail($userName, $arr[0], $arr[1], $name, 'Advertisement Purchase '.$arr[2], '', $emailMsgMerchant, $objDBCD14);
							
							// Admin
							sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Advertisement Purchase '.$arr[2], '', $emailMsgAdmin, $objDBCD14);
							
							$data['status']  = '1';
							$data['message'] = $message;
						}
						
					}
					else{
						$data['status']  = '0';
						$data['message'] = 'You dont have enough balance';
					}
				}
			}
		}
			
		echo json_encode($data);
		exit;
	}
		

?>