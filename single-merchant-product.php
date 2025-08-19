<?
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$INV_LOGO = '';
$validTransaction = false;
$amountPaid = 0;
$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$balanceUser = 0;

$row = $objDBCD14->queryUniqueObject("SELECT A.* , B.Country  FROM tbl_gf_customers A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");

$rwProductCodes = $objDBCD14->queryUniqueObject("SELECT Count(Id) as RemainingCodesCount FROM tbl_gf_product_pre_codes WHERE IsSold = 0 AND PId = '$id'");
$remainingStockCount = $rwProductCodes->RemainingCodesCount;
		
if (isset($row->CustomerId) && $row->CustomerId != '')
{
	if($row->Balance != '')
	{
		$ARR_KEYS = getDataEncKeys($objDBCD14);
		$balanceUser = roundMe(decryptFormData($row->Balance, $ARR_KEYS[0], $ARR_KEYS[1]));
	//	echo '<li><a href="JavaScript:void(0);">'.$balance.'</a></li>';
	}
}
		
if($id > 0)
{
	// If Merchant then check if Bulk group pricess added then use that.
	if(isset($_SESSION['EMerchantAccount'])){
		// Check Ig Group Reseller have discount pricess added then use that.
		$rsBulkPrices = $objDBCD14->query("SELECT ProductId, MinQty, MaxQty, Price FROM tbl_gf_product_bulk_group_prices WHERE ProductId = '$id' AND GroupId = 4 ORDER BY Id");
		$countBulkPrices = $objDBCD14->numRows($rsBulkPrices);
			if($countBulkPrices == 0){
				$rsBulkPrices = $objDBCD14->query("SELECT ProductId, MinQty, MaxQty, Price FROM tbl_gf_product_bulk_prices WHERE ProductId = '$id' ORDER BY Id");
				$countBulkPrices = $objDBCD14->numRows($rsBulkPrices);
			}
	}
	else{
		$rsBulkPrices = $objDBCD14->query("SELECT ProductId, MinQty, MaxQty, Price FROM tbl_gf_product_bulk_prices WHERE ProductId = '$id' ORDER BY Id");
		$countBulkPrices = $objDBCD14->numRows($rsBulkPrices);
	}
	
	
	if($countBulkPrices == 0)
	{
		$row = $objDBCD14->queryUniqueObject("SELECT ProductPrice FROM tbl_gf_products WHERE ProductId = '$id'");
		if (isset($row->ProductPrice) && $row->ProductPrice != '')
		{
			$price = roundMe($row->ProductPrice);
		}
	}
	
	$rwCrncy = $objDBCD14->queryUniqueObject('SELECT CurrencyId FROM tbl_gf_currency WHERE DefaultCurrency = 1 AND DisableCurrency = 0');
	$MY_CURRENCY_ID = 0;
	if (isset($rwCrncy->CurrencyId) && $rwCrncy->CurrencyId != '')
	{
		$MY_CURRENCY_ID = $rwCrncy->CurrencyId;
	}
	
	$rsGroups = $objDBCD14->query("SELECT PricePlanId, PricePlan FROM tbl_gf_price_plans WHERE DisablePricePlan = -1");
	$totalGroups = $objDBCD14->numRows($rsGroups);
	$strGroupHdrs = '';
	$strGroupFlds = '';
	$strHGroupFlds = '';
	$i = 1;
	$arrGroups = array();
	while($rw = $objDBCD14->fetchNextObject($rsGroups))
	{
		$strGroupHdrs .= '<th nowrap="nowrap">'.stripslashes($rw->PricePlan).'</th>';
		$nm = 'txtGPrice'.$i.'[]';
		$idNm = 'hdGrpId'.$i.'[]';
		$val = '';
		$idVal = $rw->PricePlanId;
		if(isset($PLAN_PRICES_PER_PACK[$rw->PricePlanId][$MY_CURRENCY_ID]) && $PLAN_PRICES_PER_PACK[$rw->PricePlanId][$MY_CURRENCY_ID] != '')
			$val = $PLAN_PRICES_PER_PACK[$rw->PricePlanId][$MY_CURRENCY_ID];

		$strHGroupFlds .= '<td><input type="text" placeholder = "Price" class="form-control" maxlength="10" name="'.$nm.'" value="'.$val.'" /><input type="hidden" name="'.$idNm.'" value="'.$idVal.'" /></td>';
		$i++;
		$arrGroups[$rw->PricePlanId] = $rw->PricePlanId;
	}
	
	$rsProd = $objDBCD14->queryUniqueObject("SELECT P.*, PromoStartDate, PromoEndDate, PromoDiscount, SEOURLName, DAY(PromoEndDate) AS DPED, MONTHNAME(PromoEndDate) AS MPED, YEAR(PromoEndDate) AS YPED FROM tbl_gf_products as P LEFT JOIN tbl_gf_product_categories as C on P.ProductId = C.ProductId WHERE Approved = '1' AND DisableProduct = '0' AND P.ProductId <> '1' AND ShowOnMerchantPanel = 1 AND P.ProductId = '$id' GROUP BY P.ProductId ORDER BY POrderBy, ProductName DESC");
	
	$TODAY_DT_TM = setDtTmWRTYourCountry($objDBCD14);
	
	$productPrice = getProductPrice($rsProd->ProductId, $rsProd->ProductPrice, $rsProd->PromoStartDate, $rsProd->PromoEndDate, $rsProd->PromoDiscount, $TODAY_DT_TM, 1, $objDBCD14);
	$originalPrice = roundMe($rsProd->ProductPrice);
	$pName = $rsProd->ProductName;
	$allowQty = $rsProd->AllowQty;
	$predefinedQty = $rsProd->PredefinedQty;
	$minQty = $rsProd->MinQty;
	$maxQty = $rsProd->MaxQty;
	$PROMO_END_DT = substr($rsProd->MPED, 0, 3).' '.$rsProd->DPED.', '.$rsProd->YPED;
	$IS_PROMO = ifPromoDiscountApplied($TODAY_DT_TM, $rsProd->PromoStartDate, $rsProd->PromoEndDate);
	$Percentage = get_percentage($rsProd->ProductPrice, $productPrice);
	
	$prodImg = 'uplds1/logos/5.jpg';
	if($rsProd->Picture != '')
		$prodImg = "uplds$THEME/".$rsProd->Picture;

	
	$rsProds = $objDBCD14->query("SELECT P.ProductId, ProductName, ShortDesc, ProductPrice, Picture FROM tbl_gf_products as P LEFT JOIN tbl_gf_product_categories as C on P.ProductId = C.ProductId WHERE Approved = '1' AND DisableProduct = '0' AND P.ProductId <> '1' AND ShowOnMerchantPanel = 1  GROUP BY P.ProductId ORDER BY POrderBy, ProductName DESC");

	$rsFields = $objDBCD14->query("SELECT A.FieldId, FieldLabel, FieldType, FieldColName, MaxLength,Mandatory FROM tbl_gf_product_fields A, tbl_gf_efields B 
		WHERE A.FieldId = B.FieldId AND ProductId = '$id' ORDER BY FieldLabel");
	$totalFields = $objDBCD14->numRows($rsFields);	
}

$errorMsg = $message = $qty = '';

if(isset($_POST['pId'])){
	
	
	/* echo "<pre>";
	print_r($_POST);
	exit;
	 */
	$id = check_input(trim($_POST['pId']), $objDBCD14->dbh);
	$qty = isset($_POST['qty']) && $_POST['qty'] != '' ? check_input(trim($_POST['qty']), $objDBCD14->dbh) : '1';
	
	
	//$qty = 1;	
	$rwProduct = $objDBCD14->queryUniqueObject("SELECT P.*, PromoStartDate, PromoEndDate, PromoDiscount, SEOURLName, DAY(PromoEndDate) AS DPED, MONTHNAME(PromoEndDate) AS MPED, YEAR(PromoEndDate) AS YPED FROM tbl_gf_products as P LEFT JOIN tbl_gf_product_categories as C on P.ProductId = C.ProductId WHERE Approved = '1' AND DisableProduct = '0' AND P.ProductId <> '1' AND ShowOnMerchantPanel = 1 AND P.ProductId = '$id'");
	
	$TODAY_DT_TM = setDtTmWRTYourCountry($objDBCD14);
		
	$productPrice = getProductPrice($rwProduct->ProductId, $rwProduct->ProductPrice, $rwProduct->PromoStartDate, $rwProduct->PromoEndDate, $rwProduct->PromoDiscount, $TODAY_DT_TM, 1, $objDBCD14);
	$originalPrice = roundMe($rwProduct->ProductPrice);
	
	$productName = $rwProduct->ProductName;
	$timeTaken = $rwProduct->TimeTaken;
	$allowQty = $rwProduct->AllowQty;
	$minQty = $rwProduct->MinQty;
	$maxQty = $rwProduct->MaxQty;
	
	$PROMO_END_DT = substr($rwProduct->MPED, 0, 3).' '.$rwProduct->DPED.', '.$rwProduct->YPED;
	$IS_PROMO = ifPromoDiscountApplied($TODAY_DT_TM, $rwProduct->PromoStartDate, $rwProduct->PromoEndDate);
	$Percentage = get_percentage($rwProduct->ProductPrice, $productPrice);


	$orderStatus = 1;
	if($rwProduct->UsePreCodes == 1){
		$orderStatus = 2;
	}
	
	if (isset($rwProduct->ProductId) && $rwProduct->ProductId != '')
	{
		if($allowQty == 1){
			// check posted Quanitity
			if($qty == ''){
				$errorMsg .= '<p>Please select quantity</p>';
			}
			else if(!is_numeric($qty)){
				$errorMsg .= '<p>Please add valid quantity</p>';
			}
			else if($minQty != '' && $maxQty != '' && $minQty > 0 && $maxQty > 0){
				// check if quantity exist in range.
				if ( !in_array($qty, range($minQty,$maxQty)) ) {
					$errorMsg .= '<p>Quantity should be between '.$minQty .' - ' . $maxQty.'</p>';
				}
			}
		}
		
		// Check Quantity available
		
		// Dnt need this because if quantity is more than STOCK then will place ORDER and make it pending.
		/* 
		if($qty > $remainingStockCount){
			if($remainingStockCount == 0){
				$errorMsg .= '<p>Sorry! Out of stock</p>';
			}
			else{
				$errorMsg .= '<p>Only '.$remainingStockCount.' Quanitity left</p>';	
			}
		} 
		*/
		
		/* if($qty > $remainingStockCount){
			$orderStatus = 1;
		} */
		
		
		//$prodPrice = getProductPrice($id, $rwProduct->ProductPrice, $rwProduct->PromoStartDate, $rwProduct->PromoEndDate, $rwProduct->PromoDiscount, $TODAY_DT_TM, $qty, $objDBCD14);
		//========================= IN CASE OF ANY CUSTOM FIELDS ===============================//
		//$ttlFields = isset($_POST["prodFlds"]) ? check_input($_POST["prodFlds"], $objDBCD14->dbh) : '0';
		
		$rsFields = $objDBCD14->query("SELECT A.FieldId, FieldLabel, FieldType, FieldColName, MaxLength,Mandatory FROM tbl_gf_product_fields A, tbl_gf_efields B WHERE A.FieldId = B.FieldId AND ProductId = '$id' ORDER BY FieldLabel");
		$totalFields = $objDBCD14->numRows($rsFields);

		for($x = 1; $x <= $totalFields; $x++)
		{
			$col = isset($_POST['colNm'.$x]) ? check_input(trim($_POST['colNm'.$x]), $objDBCD14->dbh) : '';
			$lblName = isset($_POST['lbl'.$x]) ? check_input(trim($_POST['lbl'.$x]), $objDBCD14->dbh) : '';
			
			if($col != '')
			{
				//$cols_cfields .= ", $col";
				
				$val = isset($_POST['fld'.$x]) ? check_input(trim($_POST['fld'.$x]), $objDBCD14->dbh) : '';
				/* if($lblName == 'Quantity'){
					$qty = $val;
				} */
				$mandatory = isset($_POST['mandatory'.$x]) ? check_input(trim($_POST['mandatory'.$x]), $objDBCD14->dbh) : '';
				//$vals_cfields .= ", '$val'";
				if($val != ''){
					$_SESSION['custom_fields_mertant_panel'][$lblName] = $val;
					//$PRODUCT[$col] = $val;
				}
				if($mandatory == 1 && $val == ''){
					$errorMsg .= "<p style='color:red; margin: 2px; font-weight: 400;' >".$_POST['lbl'.$x]." can not be empty.</p>";
				}
			}
		}
		
		//If product have option to use from STOCK then Check if this product have stock then use it from STOCK ELSE make it Recieved/Pending
		
		/* echo 'Status = ' . $orderStatus . '<br>';
		echo 'Qty = ' . $qty . '<br>';
		echo 'Remaining Codes Count = ' . $remainingStockCount . '<br>';
		exit;
		 */
		 
		$isLessStock = 0; 
		if($orderStatus == 2){
			if($qty > $remainingStockCount){
				$orderStatus = 1;
				$isLessStock = 1;
			}
		}
		
		$price = $rwProduct->ProductPrice;
		// Check is bulk prices.
		// Check if it merchant then get price of merchant
		if(isset($_SESSION['EMerchantAccount'])){
			
			// check if promotion
			if($IS_PROMO == 1){
				$price = $productPrice;
			}
			else{
				$rsGroup = $objDBCD14->queryUniqueObject("SELECT MinQty, MaxQty, GroupId, Price FROM tbl_gf_product_bulk_group_prices WHERE GroupId = 4 AND ProductId = '$id' AND MinQty <= '$qty' AND MaxQty >= '$qty'");
				if(isset($rsGroup->Price)){
					$price = $rsGroup->Price;
				}
				else{
					
					// If range not find then check if more than maximum quantity
					$rsGroup = $objDBCD14->queryUniqueObject("SELECT MinQty, MaxQty, GroupId, Price FROM tbl_gf_product_bulk_group_prices WHERE GroupId = 4 AND ProductId = '$id' AND MaxQty < '$qty' ORDER BY MaxQty DESC");
					if(isset($rsGroup->Price)){
						$price = $rsGroup->Price;
					}
				}
			}
		}
		
		$totalOrdrPrice = $price * $qty;
		
		/* 
			if($qty == ''){
				$errorMsg .= '<p>Quanitity can not be empty.</p>';
			} 
		*/
		
		if($balanceUser < $totalOrdrPrice){
			$errorMsg .= '<p>You dnt have enough balance. </p>';
		}
		
		if($errorMsg == ''){
			// Place Order
			
			$customerId = $_SESSION['GSM_FUS_ECustomerId'];
		    $rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId, Comments, FirstName, LastName, UserName, Phone, Address, State, City, Zip, tbl_gf_customers.CountryId,ISO FROM tbl_gf_customers LEFT JOIN tbl_gf_countries on tbl_gf_customers.CountryId = tbl_gf_countries.CountryId WHERE CustomerId = '$customerId'");
			
			$fName = $rowCustomer->FirstName;
			$lName = $rowCustomer->LastName;
			$customerName = $fName . ' ' . $lName;
			$userName = $rowCustomer->UserName;
			$currDtTm = setDtTmWRTYourCountry($objDBCD14);
			$mobile = $rowCustomer->Phone;
			$address = $rowCustomer->Address;
			$state = $rowCustomer->State;
			$city = $rowCustomer->City;
			$zip = $rowCustomer->Zip;
			$countryId = $rowCustomer->CountryId;
			$countryISO = $rowCustomer->ISO;
			$IP = getRealUserIp();
			$notes = '';
			$cols_cfields = '';
			$vals_cfields = '';
			$transactionId = date('dmyhis').rand(1,9);
			$uniqueId = 'FL' . date('dis',strtotime(date('d-m-y his')));
			
			$objDBCD14->execute("INSERT INTO tbl_gf_orders SET OrderStatusId = '5', OrderAmount = '$totalOrdrPrice', CartAmount = '$totalOrdrPrice', RequestedAt = '$currDtTm', 
			FirstName = '$fName', Email = '".$_SESSION['EUserName']."', LastName = '$lName', Currency = '".$_SESSION['CurrencyAbb']."', PaymentId = '0', Notes = '$notes', IsPendingDueToLackStock = '$isLessStock', 
			IP = '$IP', CustomerId = '$customerId', Mobile = '$mobile', Address = '$address', City = '$city', State = '$state', Zip = '$zip', CountryId = '$countryId', UniqueOrderId = '$uniqueId', IsRetailOrder = '1', 
			ShippingAmount = '".roundMe($totalOrdrPrice)."'");
			$orderId = $objDBCD14->lastInsertedId();
			
			
			$objDBCD14->execute("INSERT INTO tbl_gf_cart (OrderId, ProductId, Price, PromoDiscount, Quantity ,ProdStatus $cols_cfields) VALUES ('$orderId', '$id', '$totalOrdrPrice', '0', '$qty' , '5' $vals_cfields)");
			$cartId = $objDBCD14->lastInsertedId();
			
			
			$rsFields = $objDBCD14->query("SELECT A.FieldId, FieldLabel, FieldType, FieldColName, MaxLength,Mandatory FROM tbl_gf_product_fields A, tbl_gf_efields B WHERE A.FieldId = B.FieldId AND ProductId = '$id' ORDER BY FieldLabel");
			$totalFields = $objDBCD14->numRows($rsFields);
			
			if($totalFields){
				$i = 1;
				$fields = $_SESSION['custom_fields_mertant_panel'];
				if(isset($fields)){
					foreach($fields as $key=>$singleField){
						$MetaKey = $key;
						$MetaValue = $singleField;
						$CartId = $cartId;
						
						$objDBCD14->execute("INSERT INTO tbl_gf_cart_product_fields (MetaKey, MetaValue, CartId) VALUES ('$MetaKey	', '$MetaValue', '$CartId')");
						//$cartId = $objDBCD14->lastInsertedId();
						
					}
				}
				
			}
							
			$amountUpdated = $balanceUser - $totalOrdrPrice;
			$amountENC = encryptFormData($amountUpdated, $ARR_KEYS[0], $ARR_KEYS[1]);
			$objDBCD14->execute("UPDATE tbl_gf_customers SET Balance = '".$amountENC."' WHERE CustomerId = '".$customerId."'");
			 
			// Get Codes
			$rwProductCodes = $objDBCD14->query("SELECT * FROM tbl_gf_product_pre_codes WHERE IsSold = 0 AND PId = '$id' Order By Id ASC LIMIT " . $qty);
			
			$arr = getEmailDetails($objDBCD14);
		   
		    // Only update when option is set from stock to use.
			
			if($orderStatus == 2){
				
				while($row = $objDBCD14->fetchNextObject($rwProductCodes)){
					$codeId = $row->Id;
					$code = $row->PreCode;
					$objDBCD14->execute("INSERT INTO tbl_gf_cart_product_codes (CartId, Text) VALUES ('$cartId	', '$code')");
					
					// Update Pre Code Sold Details
					$objDBCD14->execute("UPDATE tbl_gf_product_pre_codes SET Price = '".$price."' , OrderId = '".$orderId."' , IsSold = 1 , CustId = '".$customerId."' , SoldDate = '".$currDtTm."' WHERE Id = '".$codeId."'");
				}
				
				$currDtTm = setDtTmWRTYourCountry($objDBCD14);
				// Update Order Status to Completed
				$objDBCD14->execute("UPDATE tbl_gf_orders SET OrderStatusId = '2' , IsUpdateAt = '$currDtTm' WHERE OrderId = '".$orderId."'");
			}
				
			
			$message = 'Order ||'. $orderId . ' Placed Successfully $' . $totalOrdrPrice .' has been deducted from your balance'; 
			$urlOrder = $BASE_URL.'single-merchant-product.php?id='.$id.'&msg=' . $message;
			
			// Deduct Balance
			$cmnts = 'Order# ' . $orderId;
			//updateCustomerBalance($invId, $customerId, 'order-rebate-codes', $objDBCD14,'',$cmnts,'',2);
			
			$dtTm = setDtTmWRTYourCountry($objDBCD14);
   
			$balance = '';
			$rsCredits = $objDBCD14->queryUniqueObject("SELECT Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		    if (isset($rsCredits->Balance) && $rsCredits->Balance != '')
		    {
				$balance = decryptFormData($rsCredits->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
		    }
			
			$comments = $pName . ' Service purchase in ' . $totalOrdrPrice.'$';
			$uniqueCode = date('HisYmd');
			$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$balanceUser', Description = '$cmnts', HistoryDtTm = '$dtTm', CreditsLeft = '$balance', Comments = '$comments', Fee = '0', UniqueCode = '$uniqueCode', Type = '2'");
			
			// This is for Notification
			$tcktNo = rand_integers(8);
			$ip = $_SERVER['REMOTE_ADDR'];
			$msg = convertNextLineToBRTag($comments);
			$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
				 VALUES ('$tcktNo', '".$customerId."', '', '', '', '2', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");
			
			$emailTemplateDetails = list($subject, $contents, $sendCopy) = getEmailContents(6, $objDBCD14);
			$arrSMTP = getSMTPDetails($objDBCD14);
			
			
			$url = "https://" . $_SERVER['SERVER_NAME'];
			$rwLogo = $objDBCD14->queryUniqueObject("SELECT LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId = '4'");
			$logoPath = $url."/uplds1/".$rwLogo->LogoPath;
			
			$orderFields = '';
			if($cartId != ''){
				$orderFields = str_replace('','',getCartFieldValues($cartId,$objDBCD14,'150px')); 
			}
			
			$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> We have received your New Order. Delivery Time '.$timeTaken.'. </p> <br />
			
			
			<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
			<table width="98%" cellspacing="0" cellpadding="0" border="0">
				<tbody>
				   <tr>
					  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Service</p>
					  </td>
					  <td valign="top" align="left">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$productName.'</p>
					  </td>
				   </tr>
				   <tr>
					  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Order Details</p>
					  </td>
					  <td valign="top" align="left">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.str_replace('300','auto',$orderFields).'</p>
					  </td>
				   </tr>
				   <tr>
					  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Credits</p>
					  </td>
					  <td valign="top" align="left">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$totalOrdrPrice.'$</p>
					  </td>
				   </tr>
				   <tr>
					  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Credits Left</p>
					  </td>
					  <td valign="top" align="left">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$balance.'$</p>
					  </td>
				   </tr>
				   <tr>
					  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Order Date</p>
					  </td>
					  <td valign="top" align="left">
						 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.date('Y m d h:i a').'</p>
					  </td>
				   </tr>
				</tbody>
			</table>
			
			</div>';
			sendGeneralEmail($userName, $arr[0], $arr[1], $customerName, 'New Order '.$arr[2], '', $emailMsg, $objDBCD14);
			
			if($orderStatus == 2){
				
				$codes = $codesHtml = '';

				$orderDetails1 = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_orders WHERE Id = " . $orderId);

				$qryCart = "SELECT c.CartId , p.ProductName FROM tbl_gf_cart c LEFT JOIN tbl_gf_products p on c.ProductId = p.ProductId WHERE OrderId = '".$orderId."'";
				$rowCart = $objDBCD14->queryUniqueObject($qryCart);
				$productName = $rowCart->ProductName;
				
				if($rowCart->CartId != ''){
					$codes = get_quotes_with_number($rowCart->CartId,$objDBCD14 ,'all');
					if(str_replace(' ','',strip_tags($codes))){
						$codesHtml =  $codes;
					}
				}
				
				$emailMsgCompleted = '
				
				<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; ">Available Credits: '.$balance.'$</p> <br />
				
				
				<p style="color: #2BC155;margin-bottom:0px;margin-left:0px;margin-right:0px;padding: 20px 12px 0px 12px;background: #fff;font-size: 17px;">Order# '.$orderDetails1->UniqueOrderId.' is successfully accepted.</p>
				
				<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 40px 10px; text-align:left">
				   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
					  <tr>
						 <th style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
						 <th style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Credit</th>
						 <th style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Order Code</th>
						 <th style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Values</th>
						 <th style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Status</th>
						
					  </tr>
				   </thead>
				   <tbody>
					  <tr>
						 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
							'.$productName.'                                                            
						 </td>
						 
						 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$totalOrdrPrice.'$</td>
						 
						 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$codesHtml.'</td>
						 
						 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$orderFields.'</td>
						 
						 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
							<span style="color:#2BC155;font-size:12px;padding-bottom:9px">COMPLETED </span>                                   
						 </td>
					  </tr>
				   </tbody>
				</table>';
				// Send Completed Email only if pre-codes set to AUTO
				
				//$userName = 'ahmedjavedsw15@gmail.com';
				sendGeneralEmail($userName, $arr[0], $arr[1], $customerName, 'Order# '.$orderId.' Completed '.$arr[2], '', $emailMsgCompleted, $objDBCD14);
			}
			
			sendBotMessage($customerId,str_replace('||','#',$message),$objDBCD14);
			echo "<script>window.location = '".$urlOrder."'</script>";
			exit;
			
			
		}
		
	}
}
include "template$THEME/single-merchant-product.php";
include 'clientfooter.php';
?>
<script>
function massPayFile(id)
{
	window.location.href = 'masspayfile.php?id='+id;
}
</script>