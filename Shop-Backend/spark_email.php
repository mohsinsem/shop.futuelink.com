<?php
include 'header.php';
$merType = isset($_REQUEST['merType']) ? check_input($_REQUEST['merType'], $objDBCD14->dbh) : 0;
$txtDesc = isset($_REQUEST['txtDesc']) ? check_input($_REQUEST['txtDesc'], $objDBCD14->dbh) : 0;
$file = $bannerUrl = '';
require('include/php/filemanager.php');
$filemanager = new FileManager();

// Get Email template of spark whose Id is 53.
$arr = getEmailDetails($objDBCD14);
$emailTemplateDetails = list($subject, $contents, $sendCopy) = getEmailContents(53, $objDBCD14);
$arrSMTP = getSMTPDetails($objDBCD14);
$url = "https://" . $_SERVER['SERVER_NAME'];

$fromEmail = 'info@futuelink.com';

$rwLogo = $objDBCD14->queryUniqueObject("SELECT LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId = '4'");
$logoPath = $url."/uplds$THEME/".$rwLogo->LogoPath;
	
$message = $messageError = $bannerUrlStore = '';
$file = '';
$messageError = '';
$html = '';

$cat = isset($_REQUEST['catType']) ? check_input($_REQUEST['catType'], $objDBCD14->dbh) : 0;
$typeId = isset($_REQUEST['typeId']) ? check_input($_REQUEST['typeId'], $objDBCD14->dbh) : 0;
$txtDesc = isset($_REQUEST['txtDesc']) ? check_input($_REQUEST['txtDesc'], $objDBCD14->dbh) : 0;
$sendType = isset($_REQUEST['sendType']) ? check_input($_REQUEST['sendType'], $objDBCD14->dbh) : 0;
$scheduleDate = isset($_REQUEST['scheduleDate']) ? check_input($_REQUEST['scheduleDate'], $objDBCD14->dbh) : '';
$scheduleTime = isset($_REQUEST['scheduleTime']) ? check_input($_REQUEST['scheduleTime'], $objDBCD14->dbh) : '';
$subject = isset($_REQUEST['txtSubject']) ? check_input($_REQUEST['txtSubject'], $objDBCD14->dbh) : '';
$storeId = isset($_REQUEST['storeId']) ? check_input($_REQUEST['storeId'], $objDBCD14->dbh) : '';
$emails = isset($_REQUEST['txtEmails']) ? check_input($_REQUEST['txtEmails'], $objDBCD14->dbh) : '';
$templateId = isset($_REQUEST['templateId']) ? check_input($_REQUEST['templateId'], $objDBCD14->dbh) : '';
//$serviceIds = isset($_REQUEST['serviceIds']) ? check_input($_REQUEST['serviceIds'], $objDBCD14->dbh) : '';
	
if($sendType == 1){
	$scheduleDate = '';
}
else{
	$scheduleDate = $scheduleDate;
}

$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');

$defaultImg = $rowSettings->StoreDefaultImage;

if (isset($_POST['catType']))
{	
	$rowTemplate = $objDBCD14->queryUniqueObject('SELECT * FROM tbl_gf_schedule_emails_templates WHERE Id = '.$templateId);

	$fileExt = $filemanager->getFileExtension("txtBanner");
	
	if($fileExt == '.JPG' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.png' || $fileExt == '.gif' || $fileExt == '')
	{
		$bannerId = date('Ymdhis');
		if ($filemanager->getFileName('txtBanner') != ''){
			$file =	'emailSparks/'.$bannerId.$filemanager->getFileExtension("txtBanner");
			$filemanager->uploadAs('txtBanner', "../$UPLOAD_FOLDER$THEME/$file");
			$bannerUrl = '<img alt="Banner Image" src="'.$url.'/'."$UPLOAD_FOLDER$THEME".'/'.$file.'" style="border:0;width: 100%;max-height: 200px;" />';
			$bannerUrlStore = $url.'/'."$UPLOAD_FOLDER$THEME".'/'.$file;
		}
	}

	if($cat == 1){
		$groupIds = $_POST['groupIds'];
	}
	else{
		$groupIds[] = 4;
	}
	$serviceIds = $_POST['serviceIds'];
	if($groupIds){
		
		$groupIdsDb = implode(',',$groupIds);
		$serviceIdsDb = implode(',',$serviceIds);
		
		if($scheduleDate == '' || $scheduleDate == '1970-01-01'){
			//$scheduleDate = date('Y-m-d');

			$date = new DateTime();

			// Add 5 hours to the current date and time
			$date->modify('+5 hours');

			// Format the date in 'Y-m-d' format
			$scheduleDate = $date->format('Y-m-d');

			//echo $formattedDate; 

		}
		
		if($bannerUrl){
			$html.=$bannerUrl;
		}
		//$scheduleDate = date('Y-m-d',strtotime($scheduleDate));
		$txtDesc = '' . $txtDesc;
		// Check if General, Store , Services
		if($typeId == 1){
			$html.= $txtDesc;
		}
		else if($typeId == 2){
			
			$html = '';
			$rsStoreDetails = $objDBCD14->queryUniqueObject("SELECT CustomerId, StoreConcatLink , CONCAT(FirstName, ' ', LastName) as 'MerchantName' FROM tbl_gf_customers WHERE CustomerId = '$storeId' ORDER BY StoreConcatLink ASC");
			
			$ownerName = $rsStoreDetails->MerchantName;
			$link = getDomainName().'/web/'.$rsStoreDetails->StoreConcatLink;
			
			$html.='<p style="background:#0097d8;border:1px solid #bce8f1;font:normal 14px/20px Arial,Helvetica,sans-serif;color:#fff;border-radius:4px;margin:0 0 20px 0;padding:15px">
				Store By <b>'.$ownerName.'</b>
			</p>';
			
			//$html.= $txtDesc;
			
			$rsServicesSelectedStore = $objDBCD14->query("SELECT Id,ServiceTitle,Price,CostPrice,MinQty,MaxQty,ShortDetails,Pic,DeliveryTime,Status FROM tbl_gf_store_services WHERE Status = '2' AND CustId = '$storeId' ORDER BY Id DESC LIMIT 6");
			$servicesSelectedStore = $objDBCD14->numRows($rsServicesSelectedStore);
			
			$rsServicesSelectedStore4 = $objDBCD14->query("SELECT Id,ServiceTitle,Price,CostPrice,MinQty,MaxQty,ShortDetails,Pic,DeliveryTime,Status FROM tbl_gf_store_services WHERE Status = '2' AND CustId = '$storeId' ORDER BY Id DESC LIMIT 4");
			$servicesSelectedStor4 = $objDBCD14->numRows($rsServicesSelectedStore4);
			
			$html.='
			
			<table align="center" bgcolor="#ffffff" border="0" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-collapse:collapse;margin:0;padding:0" width="100%">
			<tbody>
				<tr>
					<td>
						<table align="center" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-collapse:collapse;width:100%;max-width:650px" width="100%">
						<tbody>
							<tr>
								<td align="center" style="padding:25px;border-right:1px solid #888888;border-left:1px solid #888888;border-top:1px solid #888888" valign="top">
									<table align="left" border="0" cellpadding="0" cellspacing="0" style="width:100%" width="100%">
									<tbody>
										<tr>
											<td align="center" style="padding-top:10px" valign="middle">
												<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
												<tbody>
													<tr>
														<td align="center" valign="middle"><font face="arial" style="font-size:14px;font: bold 12px; color: #fff; text-decoration: none; padding: 8px 16px; background-color: #0097da; border-radius: 4px;">Go to Store <a style="color: #fff;" href="'.$link.'">Click here</a></font></td>
													</tr>
												</tbody>
												</table>
											</td>
										</tr>
										<tr>
											<td height="20" style="border-bottom:3px solid #191e21">&nbsp;</td>
										</tr>
									</tbody>
									</table>
								</td>
							</tr>
						</tbody>
						</table>
            <table align="center" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:650px" width="100%">
               <tbody>
                  <tr>
                     <td align="center" style="padding:0px;border-right:1px solid #888888;border-left:1px solid #888888;border-bottom: 1px solid #888888;" valign="top">';
                        
						if($bannerUrlStore){
							$html.='<table align="left" border="0" cellpadding="0" cellspacing="0" style="width:100%" width="100%">
							   <tbody>
								  <tr>
									 <td align="center" valign="top"><a href="'.$link.'"><img alt="Future Now" src="'.$bannerUrlStore.'" style="display:block" width="600" class="CToWUd" data-bit="iit">
										</a>
									 </td>
								  </tr>
								  <tr></tr>
							   </tbody>
							</table>';
						}
						
						
						
                        $html.='
						<table align="center" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:650px" width="100%">
					   <tbody>
						  <tr>
							 <td align="center" style="padding:0px 0px 0px;border-right:0px solid #888888;border-left:0px solid #888888" valign="top">
								<table align="left" border="0" cellpadding="0" cellspacing="20" style="width:100%" width="100%">
								   <tbody>
									  <tr>
										 <td align="center" style="line-height:28px;padding:0px 10px 0px 10px" valign="top"><font style="font-size:26px;font-family:Montserrat;color:#000000"><b>Whats
											next? Which breakthroughs really matter? What will the future look like? </b> </font>
										 </td>
									  </tr>
									  <tr>
										 <td align="left" style="line-height:26px;padding:0px 0px 5px" valign="top">&nbsp;</td>
									  </tr>';
									  
									//   $html.='<tr>
									// 	 <td align="center" valign="top"><a href="#" target="_blank" >
									// 	 <img alt="Panel" src="'.getDomainName().'/img/services.jpg?v=1.1" style="display:block" width="600" class="CToWUd" data-bit="iit"> </a></td>
									//   </tr>';
									  
								   $html.='</tbody>
								</table>
							 </td>
						  </tr>
					   </tbody>
					</table>
						<table align="center" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:650px" width="100%">
                           <tbody>
                              <tr>
                                 <td align="center" style="padding:0px 0px 0px;border-right:0px solid #888888;border-left:0px solid #888888" valign="top">
                                    <table align="left" border="0" cellpadding="0" cellspacing="0" style="width:100%" width="100%">
                                       <tbody>
                                          <tr></tr>
                                       </tbody>
                                    </table>
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:650px" width="100%">
                                       <tbody>
                                          <tr>
                                             <td align="center" style="padding:0px 0px 0px;border-right:0px solid #888888;border-left:0px solid #888888" valign="top">
                                                <table align="left" border="0" cellpadding="0" cellspacing="20" style="width:100%" width="100%">
                                                   <tbody>
                                                      <tr>
                                                         <td align="left" style="line-height:28px;padding:0px 10px 0px 10px" valign="top"><font style="font-size:20px;font-family:Montserrat;color:#05080d">'.$txtDesc.'</font>
                                                         </td>
                                                      </tr>
                                                   </tbody>
                                                </table>
                                                <table bgcolor="#F3F6FA" cellpadding="5" cellspacing="15" width="100%">
                                                   <tbody>
                                                      <tr>
                                                         <td><font style="font-size:18px;font-family:Arial;color:#051016"><b>Services:</b> </font></td>
                                                      </tr>
                                                      <tr>
                                                         <td>
                                                            <table cellpadding="10" cellspacing="0" width="100%">
                                                               <tbody>';
															   if($servicesSelectedStore > 0){
																   $number = 1;
																   foreach($rsServicesSelectedStore as $singleService){
																
																	$image = getDomainName().'/uplds1/'.$defaultImg;
																	if($singleService['Pic']){
																		$image = getDomainName().'/uplds1/'.$singleService['Pic'];
																	}
																		if($number == 1){
																			$html.='<tr>
																			 <td bgcolor="#3670C4"><font style="font-size:16px;font-family:Arial;color:#ffffff"><b>'.$singleService['ServiceTitle'].'</b> </font><br><font style="font-size:12px;font-family:Arial;color:#ffffff">Delivery Time: '.$singleService['DeliveryTime'].' </font></td>
																			 <td bgcolor="#3670C4" width="65"><a href="#" target="_blank"><img border="0" src="'.$image.'" width="45" class="CToWUd" data-bit="iit"> </a></td>
																		  </tr>';
																		}
																		else{
																			$html.='<tr><td bgcolor="#FFFAEF"><font style="font-size:16px;font-family:Arial;color:#31576d"><b>'.$singleService['ServiceTitle'].'</b> </font><br><font style="font-size:12px;font-family:Arial;color:#717273">Delivery Time: '.$singleService['DeliveryTime'].'  </font></td><td bgcolor="#FFFAEF" width="65"><a href="#" target="_blank" ><img border="0" src="'.$image.'" width="45" class="CToWUd" data-bit="iit"> </a></td></tr>';
																		}
																	  
																	   $number++;
																   }
															   }
															   
                                                               $html.='</tbody>
                                                            </table>
                                                         </td>
                                                      </tr>
                                                   </tbody>
                                                </table>
                                                <table align="center" bgcolor="#111111" border="0" cellpadding="0" cellspacing="0" style="background-color:#f3f6fa;border-collapse:collapse;width:100%;max-width:650px" width="100%">
                                                   <tbody>
                                                      
                                                   </tbody>
                                                </table>
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </td>
                              </tr>
                           </tbody>
                        </table>
                     </td>
                  </tr>
               </tbody>
            </table>
         </td>
      </tr>
   </tbody>
</table>';
			
		}
		else if($typeId == 3){
			
			$html.=$txtDesc;
			$ids = join("','",$serviceIds); 
			
			$rsServicesSelected = $objDBCD14->query("SELECT Id,ServiceTitle,Price,CostPrice,MinQty,MaxQty,ShortDetails,Pic,DeliveryTime,Status FROM tbl_gf_store_services WHERE Status = '2' AND Id IN ('$ids') ORDER BY ServiceTitle ASC");
			$servicesSelected = $objDBCD14->numRows($ids);
			
			
			if($rowTemplate->Id == 3){
				// Boxex Products Templates
				
				$html.='<table cellpadding="0" cellspacing="0" border="0" style="width:100%; background:#fff;">
				   <tbody>
					<tr>
					 <td style="padding:0px 12px">
					  
					  <div style="margin:0px auto;max-width:640px">
					   <table cellpadding="0" cellspacing="0" width="100%" style="width:100%;font-size:0vw;letter-spacing:-5px">
						<tbody>
						 <tr>
						  <td>';
						  
						  $number = 1;
						   foreach($rsServicesSelected as $singleService){
						
							$image = getDomainName().'/uplds1/'.$defaultImg;
							if($singleService['Pic']){
								$image = getDomainName().'/uplds1/'.$singleService['Pic'];
							}	
							if ($number % 2 != 0) {
							  
							
						   $html.='<div style="text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:50%">
							
							<table cellpadding="0" cellspacing="0" border="0" align="left" width="100%">
							 <tbody>
							  <tr>
							   <td style="padding:0px 8px;letter-spacing:0px">
								<table cellpadding="0" cellspacing="0" style="border-collapse:separate;width:100%">
								 <tbody>
								  <tr>
								   <td>
									<table cellpadding="0" cellspacing="0" border="0">
									 <tbody>
									  <tr>
									   <td style="background-color:rgb(255,255,255)">
										<table cellpadding="0" cellspacing="0" width="100%" style="border-collapse:separate;width:100%">
										 <tbody>
										  <tr>
										   <td><a href="" style="color:rgb(22,134,204);text-decoration:none;font-size:14px;font-family:Roboto;line-height:0" target="_blank" ><img src="'.$image.'" alt="" style="max-width: 220px; max-height: 220px; height: 220px; margin-top: 30px;max-height: 172px;width:100%;border-radius:8px" border="0px" class="CToWUd" data-bit="iit"></a></td>
										  </tr>
										  <tr>
										   <td style="padding-top:8px"><a href="" style="color:rgb(102,102,102);text-decoration:none;font-size:14px;font-family:Roboto;line-height:18px;display: inline-block; width: 200px; white-space: nowrap; overflow: hidden !important; text-overflow: ellipsis;" target="_blank" data-saferedirecturl="">'.$singleService['ServiceTitle'].' </a></td>
										  </tr>
										  <tr>
										   <td style="padding-top:12px">
											
											<span style="color:rgb(51,51,51);font-size:16px;font-family:Roboto;line-height:20px;font-weight:bold">'.number_format($singleService['Price'],2).'$ </span></td>
										  </tr>
										  <tr>
										   <td style="padding-top:8px"><span style="color:rgb(51,51,51);font-size:12px;font-family:Roboto,Helvetica,Tahoma,Arial,line-height:14px">Delivery Time</span><span style="color:rgb(153,153,153);font-size:12px;font-family:Roboto,Helvetica,Tahoma,Arial,line-height:14px">&nbsp;&nbsp;('.$singleService['DeliveryTime'].')</span></td>
										  </tr>
										 </tbody>
										</table></td>
									  </tr>
									 </tbody>
									</table>
									<table cellpadding="0" cellspacing="0" width="100%">
									 <tbody>
									  <tr>
									   <td style="color:rgb(51,51,51);font-size:1px;font-family:Roboto,Helvetica,Tahoma,Arial,line-height:20px;height:20px">&nbsp;</td>
									  </tr>
									 </tbody>
									</table></td>
								  </tr>
								 </tbody>
								</table></td>
							  </tr>
							 </tbody>
							</table>
							
						   </div>';
						   }
						   else{
						   
						   $html.='<div style="text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:50%">
							
							<table cellpadding="0" cellspacing="0" border="0" align="left" width="100%">
							 <tbody>
							  <tr>
							   <td style="padding:0px 8px;letter-spacing:0px">
								<table cellpadding="0" cellspacing="0" style="border-collapse:separate;width:100%">
								 <tbody>
								  <tr>
								   <td>
									<table cellpadding="0" cellspacing="0" border="0">
									 <tbody>
									  <tr>
									   <td style="background-color:rgb(255,255,255)">
										<table cellpadding="0" cellspacing="0" width="100%" style="border-collapse:separate;width:100%">
										 <tbody>
										  <tr>
										   <td><a href="" style="color:rgb(22,134,204);text-decoration:none;font-size:14px;font-family:Roboto;line-height:0" target="_blank"><img src="'.$image.'" alt="" style="max-width: 220px; max-height: 220px; height: 220px; margin-top: 30px;max-height: 172px;width:100%;border-radius:8px" border="0px" class="CToWUd" data-bit="iit"></a></td>
										  </tr>
										  <tr>
										   <td style="padding-top:8px"><a href="" style="color:rgb(102,102,102);text-decoration:none;font-size:14px;font-family:Roboto;line-height:18px;display: inline-block; width: 200px; white-space: nowrap; overflow: hidden !important; text-overflow: ellipsis;" target="_blank" >'.$singleService['ServiceTitle'].'</a></td>
										  </tr>
										  <tr>
										   <td style="padding-top:12px">
											
											<span style="color:rgb(51,51,51);font-size:16px;font-family:Roboto;line-height:20px;font-weight:bold">'.number_format($singleService['Price'],2).'$ </span></td>
										  </tr>
										  <tr>
										   <td style="padding-top:8px"><span style="color:rgb(51,51,51);font-size:12px;font-family:Roboto;line-height:14px">Delivery Time</span><span style="color:rgb(153,153,153);font-size:12px;font-family:Roboto;line-height:14px">&nbsp;&nbsp;('.$singleService['DeliveryTime'].')</span></td>
										  </tr>
										 </tbody>
										</table></td>
									  </tr>
									 </tbody>
									</table>
									<table cellpadding="0" cellspacing="0" width="100%">
									 <tbody>
									  <tr>
									   <td style="color:rgb(51,51,51);font-size:1px;font-family:Roboto;line-height:20px;height:20px">&nbsp;</td>
									  </tr>
									 </tbody>
									</table></td>
								  </tr>
								 </tbody>
								</table></td>
							  </tr>
							 </tbody>
							</table>
							
						   </div>';
						   }
					}
						   
					   $html.='</td>
							 </tr>
							</tbody>
						   </table>
						  </div>
						  </td>
						</tr>
					   </tbody>
					  </table>';
			
			}
			else{
				// Listing Products Templates	
				// Get 6 latest services
				$html.='<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#fff;padding:25px 10px 40px 10px;text-align:left">
				   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
					  <tr>
						  <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Image</th>
						 <th style="width:60%;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
						 <th style="width:30%;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
						 <th style="width:30%;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Delivery Time</th>
						
					  </tr>
				   </thead>
				   <tbody>';
					
					foreach($rsServicesSelected as $singleService){
						
						$image = getDomainName().'/uplds1/'.$defaultImg;
						if($singleService['Pic']){
							$image = getDomainName().'/uplds1/'.$singleService['Pic'];
						}	
						$html.='<tr>
							 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
								<img src="'.$image.'" width="60px" class="CToWUd" data-bit="iit">                                                            
							 </td>
							 
							 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
								'.$singleService['ServiceTitle'].'                                                            
							 </td>
							 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
								'.number_format($singleService['Price'],2).'$                                                            
							 </td>
							 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
								'.$singleService['DeliveryTime'].'                                                            
							 </td>
						  </tr>';
					  }
					$html.='</tbody>
				</table>';
			}
		}
		
		$uniqueNo = generatePin(8);
		foreach($groupIds as $groupIdSingle){
			
			$totalRecords = 0;

			// Registered Customers
			if($groupIdSingle == 1){
				
				$rsCustomers = $objDBCD14->queryUniqueObject("SELECT COUNT(CustomerId) as TotalRecords FROM tbl_gf_customers A WHERE CustomerId != '' AND MerchantAccount = 1 AND IsOtpVerified = 1 ORDER BY A.FirstName ASC");
				$totalRecords = $rsCustomers->TotalRecords;
			}
			else if($groupIdSingle == 2){
				
				// Customers who paid invoices.
				$rsCustomers = $objDBCD14->queryUniqueObject("SELECT COUNT(DISTINCT(PayerEmail)) as TotalRecords FROM tbl_gf_order_payments WHERE PayerEmail NOT IN (SELECT UserName FROM tbl_gf_customers) ORDER BY `OrderPaymentId` DESC");
				$totalRecords = $rsCustomers->TotalRecords;
			}
			else if($groupIdSingle == 3){
				
				$rsCustomers = $objDBCD14->queryUniqueObject("SELECT Email, CONCAT(FName, ' ', LName) AS Name FROM tbl_gf_subscriptions Group BY Email");
				$totalRecords = $rsCustomers->TotalRecords;
			}				
			
			$objDBCD14->execute("INSERT INTO tbl_gf_schedule_emails (GroupIds, Subject, Description, Banner, ScheduleDate, ScheduleTime, ServicesId, StoreId, Type,TotalRecords,UniqueId,Category,Emails) VALUES ('$groupIdSingle', '$subject', '$html', '$file', '$scheduleDate','$scheduleTime','$serviceIdsDb','$storeId','$typeId','$totalRecords','$uniqueNo','$cat','$emails')");
		}
		
		$scheduleId = $objDBCD14->lastInsertedId();
		
		if($scheduleDate){
			$message = 'Email has been schedule successfully on date ' . date('M d Y h:i',strtotime($scheduleDate));
		}
		else{
			$message = 'Email has been sent';
		}	
	}
	else{
		$messageError = 'Please Select group to send email';
	}
}
else{
	//$messageError = 'Please Select Group';
}


$name = '';
$enabled = 0;
$review = '';
$custEmail = '';
$rating = 5;
$schId = isset($_REQUEST['schId']) ? check_input($_REQUEST['schId'], $objDBCD14->dbh) : 0;

$del = isset($_REQUEST['del']) ? 1 : 0;
if($del == '1')
{
	$schId = isset($_REQUEST['schId']) ? check_input($_REQUEST['schId'], $objDBCD14->dbh) : 0;
	$objDBCD14->query("DELETE FROM tbl_gf_schedule_emails WHERE UniqueId = '$schId'");
	$message = $BE_GNRL_12;
}

$rsSchedules = $objDBCD14->query("SELECT * FROM tbl_gf_schedule_emails GROUP BY UniqueId ORDER BY ScheduleDate ASC");
$schedules = $objDBCD14->numRows($rsSchedules);

$rsStores = $objDBCD14->query("SELECT CustomerId, StoreConcatLink , CONCAT(FirstName, ' ', LastName) as 'MerchantName' FROM tbl_gf_customers WHERE StoreConcatLink != '' ORDER BY StoreConcatLink ASC");
$stores = $objDBCD14->numRows($rsStores);

$rsServices = $objDBCD14->query("SELECT CONCAT(FirstName ,' ', LastName) as 'StoreOwnerName' ,Id,ServiceTitle,Price,CostPrice,MinQty,MaxQty,ShortDetails,Pic,DeliveryTime,Status FROM tbl_gf_store_services as ss LEFT JOIN tbl_gf_customers as c on c.CustomerId = ss.CustId WHERE Status = '2' ORDER BY ServiceTitle ASC");
$services = $objDBCD14->numRows($rsServices);

$rsTemplates = $objDBCD14->query("SELECT * FROM tbl_gf_schedule_emails_templates");
$templates = $objDBCD14->numRows($rsTemplates);

$rsTemplates1 = $objDBCD14->query("SELECT * FROM tbl_gf_schedule_emails_templates");
$templates1 = $objDBCD14->numRows($rsTemplates1);

include 'bckdmenu.php';
?>
<style>
.d-none{
	display: none !important;
}
</style>
<div class="row">
	<div class="col-md-12">
		<h3 class="page-title"><? echo 'Emails'; ?></h3>
	</div>
</div>

<div class="row">
	<div class="col-md-12">
		<? if($message != '')
			 echo '<div class="alert alert-success">'.$message.'</div>'; ?>	
		<? if($messageError != '')
			 echo '<div class="alert alert-danger">'.$messageError.'</div>'; ?>	
		 
		<div class="tabbable tabbable-custom boxless">
			<ul class="nav nav-tabs">
				<li class="active">
					<a href="#tab_99" data-toggle="tab"><? echo $BE_LBL_380; ?></a>
				</li>
				<li class="">
					<a href="#tab_88" data-toggle="tab">Templates</a>
				</li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane active" id="tab_99">
					<? include 'spark_tab_form.php'; ?>
				</div>
				<div class="tab-pane" id="tab_88">
					<? include 'spark_tab_templates.php'; ?>
				</div>
			</div>
		</div>
	</div>
</div>

	
<?php include 'footer.php'; ?>
<script>

	$('.limitedEmails').fadeOut();
	$('.storeDiv').fadeOut();
	$('.serviceDiv').fadeOut();
	
	$('.typeId').change(function() {
		if (this.value == '1') {
			$('.storeDiv').fadeOut();
			$('.serviceDiv').fadeOut();
		}
		else if (this.value == '2') {
			$('.storeDiv').fadeIn();
			$('.serviceDiv').fadeOut();
		}
		else if (this.value == '3') {
			$('.storeDiv').fadeOut();
			$('.serviceDiv').fadeIn();
		}
	});
	
	$('.catType').change(function() {
		if (this.value == '2') {
			$('.groupsDiv').fadeOut();
			$('.limitedEmails').fadeIn();
		}
		else if (this.value == '1') {
			$('.groupsDiv').fadeIn();
			$('.limitedEmails').fadeOut();
		}
	});
	
	$('input[type=radio][name=merType]').change(function() {
		if (this.value == '1') {
			$("#customerIds > option").prop("selected","selected");
			$("#customerIds").trigger("change");
		}
		else if (this.value == '0') {
			$("#customerIds > option").removeAttr("selected");
			$("#customerIds").trigger("change");
		}
	});
	
	 $(".sendType").change(function() {
		 
	   if ($(this).val() == 0) {
		   $('.scheduleDate').removeClass('d-none');
	   }
	   else {
		   $('.scheduleDate').addClass('d-none');
	   }
   });
   
	 $(".sendType").change(function() {
		 
		   if ($(this).val() == 0) {
			   $('.scheduleDate').removeClass('d-none');
		   }
		   else {
			   $('.scheduleDate').addClass('d-none');
		   }
	   });
	
//    $('#templateId').click(function (event) {
	
// 		var id = $(this).val();
// 		$.ajax({
// 			url: "include/ajax/modules/spark_template.php",
// 			type: "POST",
// 			data: {
// 				id:id
// 			},
// 			success: function (response) {

// 				var editor = CKEDITOR.replace('desc');
// 				editor.setData(response);
// 				//$('.desc').html(response);

// 				// reload ck editor.

// 				//CKEDITOR.replace('desc');
// 				//showStickyErrorToast(response, '', 'success');
// 			}
// 		});
// 	});


$(document).ready(function () {
    // Initialize CKEditor only once
    var editor = CKEDITOR.replace('desc');

    // On change event for the select box
    $('#templateId').change(function (event) {
        var id = $(this).val();
        
        // Perform AJAX request to fetch the content
        $.ajax({
            url: "include/ajax/modules/spark_template.php",
            type: "POST",
            data: {
                id: id
            },
            success: function (response) {
                // Set the content into CKEditor
                editor.setData(response);
            },
            error: function () {
                alert("Error loading template.");
            }
        });
    });
});

    $( function() {
		$( "#datepicker" ).datepicker();
	  } );
   
</script>


<script type="text/javascript" src="../assets/plugins/ckeditor/ckeditor.js"></script>