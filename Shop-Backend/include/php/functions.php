<?php
	
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	use PHPMailer\PHPMailer\Exception;
	// require('phpmailer/class.phpmailer.php');
	
	require realpath(__DIR__ . '/../../../vendor/autoload.php');
	define('MY_ROOT_DIR', __DIR__);
	
	require realpath(__DIR__ . '/../../../vendor/maxmind/vendor/autoload.php');	
	use MaxMind\MinFraud;
	
	require realpath(__DIR__ . '/../../../vendor/twilio/vendor/autoload.php');
	use Twilio\Rest\Client;	
	use Twilio\Exceptions\TwilioException;
	
	require realpath(__DIR__ . '/../../../twilio-latest/vendor/autoload.php');
	use Twilio\Rest\Client as ClientNew;
	
	function calculateAdminCommFeeBk($invId, $objDBCD14) {
		
		$rowPayment = $objDBCD14->queryUniqueObject("SELECT OrderPrice FROM tbl_gf_order_payments WHERE OrderPaymentId = '$invId'");
		if(isset($rowPayment->OrderPrice)){
			$amount = $rowPayment->OrderPrice;

			$rowSettings = $objDBCD14->queryUniqueObject("SELECT OwnerFeeComm FROM tbl_gf_email_settings WHERE Id = '1'");
			$percent 	 = $rowSettings->OwnerFeeComm;

			$adminComm = get_percentage($amount, $percent);
			//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET OwnerFeeComm = '$adminComm' WHERE OrderPaymentId = '$invId'");

			return $adminComm;
		}
	}

	function calculateAdminCommFee($methdId, $amount, $objDBCD14) {
	
		$rowPmt = $objDBCD14->queryUniqueObject("SELECT PaymentMethodId, OwnerFeeComm FROM `tbl_gf_payment_methods` WHERE `PaymentMethodId` = " . $methdId);
		$percent 	 = $rowPmt->OwnerFeeComm;

		$adminComm = $percent/100 * $amount;
		//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET OwnerFeeComm = '$adminComm' WHERE OrderPaymentId = '$invId'");

		// echo 'amount - ' . $amount . '<br>';
		// echo 'percent - ' . $percent . '<br>';
		// echo 'adminComm - ' . $adminComm . '<br>';
		// exit;
		
		return $adminComm;
	}

	function checkTrcAmountExistLast2Days($amount, $objDBCD14) {
		
		$rowPayment = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId FROM tbl_gf_order_payments WHERE PaymentMethod = '46' AND AmountTrc = '$amount' AND PaymentDtTm >= DATE_SUB(NOW(), INTERVAL 2 DAY)");
		return $rowPayment;
	}
	function generateRandomNumber($min, $max) {
		return mt_rand($min, $max);
	}

	function getTokenPriceInTrx($token_contract){
        $fp = fopen("https://apilist.tronscan.org/api/token_trc20?contract={$token_contract}&showAll=1", 'r', false);
        $data = json_decode(stream_get_contents($fp));
        return $data->trc20_tokens[0]->market_info->priceInTrx;
    }

	function convert($token_contract, $usd_amount){
        //convert the usd to trx
        $fp = fopen('https://apilist.tronscan.org/api/token_trc20?contract=TR7NHqjeKQxGTCi8q8ZY4pL8otSzgjLj6t&showAll=1', 'r', false);
        $data = json_decode(stream_get_contents($fp));
        $amount_of_trx_per_usd = $data->trc20_tokens[0]->market_info->priceInTrx;
        $total_trx = $usd_amount * $amount_of_trx_per_usd;

        //get token price in trx
        $token_price_in_trx = getTokenPriceInTrx($token_contract);
        $token_amount = $total_trx / $token_price_in_trx;
        return $token_amount;
    }

	function convertToTrx($usd_amount){
        $fp = fopen('https://apilist.tronscan.org/api/token_trc20?contract=TR7NHqjeKQxGTCi8q8ZY4pL8otSzgjLj6t&showAll=1', 'r', false);
        $data = json_decode(stream_get_contents($fp));
        $amount_of_trx_per_usd = $data->trc20_tokens[0]->market_info->priceInTrx;
        $total_trx = $usd_amount * $amount_of_trx_per_usd;
        return $total_trx;
    }

	function getCoinIoCurrencyChains($currency,$objDBCD14){

		$currentTimeSeconds = microtime(true);
		$timestamp = round($currentTimeSeconds * 1000); // use milliseconds as timestamp
		$nonce = "coin-io-currency-chains"; // random string, whatever you want, no more than 32 characters

		$rowPayment = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '45'");
		$clientIdV2     = $rowPayment->APIUsername;
		$secretKey      = $rowPayment->APIPassword;
		$domainPayment  = 'openplatform.gateapi.io';
		
		$url = 'https://openplatform.gateapi.io/v1/pay/address/chains?currency='.$currency;
		// Data to be sent in the request body
		
		
		$signature = generateSignature($timestamp, $nonce, '', $secretKey);
		//echo "Signature: " . $signature . "\n";
		// Set the HTTP headers for the request
		$headers = array(
			'Content-Type: application/json', // Set content type to JSON
			'X-GatePay-Certificate-ClientId: ' . $clientIdV2,
			'X-GatePay-Timestamp: '. $timestamp,
			'x-GatePay-Nonce: '. $nonce,
			'x-GatePay-Signature: '. $signature,
		);
		// Initialize cURL session
		$ch = curl_init($url);
		// Set cURL options
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET'); // Use POST method
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); // Set the headers
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response instead of outputting it
		// Execute the cURL session and get the response
		$response = curl_exec($ch);
		

		return $ed = json_decode($response, true);
	}

	
	function getCoinIoCurrencies($objDBCD14){

		$currentTimeSeconds = microtime(true);
		$timestamp = round($currentTimeSeconds * 1000); // use milliseconds as timestamp
		$nonce = "coin-io-currencies"; // random string, whatever you want, no more than 32 characters

		$rowPayment = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '45'");
		$clientIdV2     = $rowPayment->APIUsername;
		$secretKey      = $rowPayment->APIPassword;
		$domainPayment  = 'openplatform.gateapi.io';
		
		
		// create order as example
		// URL to which the POST request will be sent
		$url = 'https://openplatform.gateapi.io/v1/pay/address/currencies';
		// Data to be sent in the request body
		
		
		$signature = generateSignature($timestamp, $nonce, '', $secretKey);
		//echo "Signature: " . $signature . "\n";
		// Set the HTTP headers for the request
		$headers = array(
			'Content-Type: application/json', // Set content type to JSON
			'X-GatePay-Certificate-ClientId: ' . $clientIdV2,
			'X-GatePay-Timestamp: '. $timestamp,
			'x-GatePay-Nonce: '. $nonce,
			'x-GatePay-Signature: '. $signature,
		);
		// Initialize cURL session
		$ch = curl_init($url);
		// Set cURL options
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET'); // Use POST method
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); // Set the headers
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response instead of outputting it
		// Execute the cURL session and get the response
		$response = curl_exec($ch);
		
		return $ed = json_decode($response, true);
	}	

	function generateSignature($timestamp, $nonce, $body, $secretKey) {
		$payload = "$timestamp\n$nonce\n$body\n";
		$signature = hash_hmac('sha512', $payload, $secretKey, true);
		return bin2hex($signature);
	}

	function compressImage($source, $destination, $quality, $maxSizeKB){
		$info = getimagesize($source);

		if ($info['mime'] == 'image/jpeg') {
			$image = imagecreatefromjpeg($source);
		} elseif ($info['mime'] == 'image/gif') {
			$image = imagecreatefromgif($source);
		} elseif ($info['mime'] == 'image/png') {
			$image = imagecreatefrompng($source);
		} else {
			return false;
		}

		// Get the original image size in bytes
		$originalSize = filesize($source);

		// Calculate the target size in bytes
		$targetSize = $maxSizeKB * 1024;

		// Adjust the quality based on the target size
		if ($originalSize > $targetSize) {
			$quality = ceil(($targetSize / $originalSize) * $quality);
		}

		// Save the compressed image
		return imagejpeg($image, $destination, $quality);
	}
	
   function sendTwilioWhatsAppMessage($number,$message, $otpCode = ''){
	
		$fromNo	= stripslashes('+15737790999');
		
		if ( preg_match("/^\\+?[1-9][0-9]{7,14}$/", $number) && $otpCode != ''){

			// Your Account SID and Auth Token from twilio.com/console
			$sid = 'ACc4934ff420a3f645d124bf7908870706';
			$token = 'db2bd4add3a9b52a916ac8d4e4f148c4';
			$client = new ClientNew($sid, $token);

			//$number = '+923337276342'; // recipient
			$fromNo = '+15737790999'; // your Twilio WhatsApp number

			$response = $client->messages->create(
				"whatsapp:" . $number,
				[
					"from" => "whatsapp:" . $fromNo,
					"contentSid" => "HXbf562348a5c61eb54359657a679e1c14",
					"contentVariables" => json_encode([
						"1" => "Futuelink Trading",
						"2" => $otpCode // replace with your OTP
					])
				]
			);
			
			// echo "<pre>";
			// print_r($response);
			// exit;
		}

	   /* 
	   // Generated by curl-to-PHP: http://incarnate.github.io/curl-to-php/
		$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, 'https://api.twilio.com/2010-04-01/Accounts/ACc4934ff420a3f645d124bf7908870706/Messages.json');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, "Body=Hello from my phone number&To=+923337276342&From=FutueLink");
		curl_setopt($ch, CURLOPT_USERPWD, 'ACc4934ff420a3f645d124bf7908870706' . ':' . 'db2bd4add3a9b52a916ac8d4e4f148c4');

		$headers = array();
		$headers[] = 'Content-Type: application/x-www-form-urlencoded';
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		$result = curl_exec($ch);
		if (curl_errno($ch)) {
			echo 'Error:' . curl_error($ch);
		}
		curl_close($ch);
	   
	    echo "<pre>";
	    print_r($result);
	    exit; */
	   
   }

   function sendTwilioMobileMessage($number,$message){
		
		if($_SERVER['HTTP_HOST'] != 'shopvseven.futuelink.com1'){
			
		    // Your Account SID and Auth Token from twilio.com/console
			$sid = 'ACc4934ff420a3f645d124bf7908870706';
			$token = 'db2bd4add3a9b52a916ac8d4e4f148c4';
			$client = new Client($sid, $token);
			try {
				// Use the client to do fun stuff like send text messages!
				$client->messages->create(
					// the number you'd like to send the message to
					$number,
					[
						// A Twilio phone number you purchased at twilio.com/console
						'from' => '+1 573 779 0999',
						// the body of the text message you'd like to send
						'body' => $message
					]
				);
			   // Message sent successfully
				//echo 'Message sent with SID: ' . $message->sid;
			} catch (TwilioException $e) {
				// Handle Twilio-specific exceptions
				//echo 'Twilio Exception: ' . $e->getMessage();
			} catch (Exception $e) {
				// Handle the error
				//echo 'Error: ' . $e->getMessage();
			}
		}
    }

   function verifyMaxmind($invId,$objDBCD14){
	   return 1;
   }
   function verifyMaxmindBkup($invId,$objDBCD14){
	   
	    $rowTransaction = $objDBCD14->queryUniqueObject("SELECT * FROM `tbl_gf_order_payments` WHERE `OrderPaymentId` = '$invId'");
		
		if($rowTransaction->OrderPaymentId){
			
			$session_id 		= $rowTransaction->OrderPaymentId;
			$transaction_id 	= $rowTransaction->TransactionId;
			$shp_name 			= $rowTransaction->ShippingFName;
			$shp_email 			= $rowTransaction->ShippingEmail;
			$shp_f_name 		= $rowTransaction->ShippingFName;
			$shp_address 		= $rowTransaction->ShippingAddress;
			$shp_city 			= $rowTransaction->ShippingCity;
			$shp_country 		= $rowTransaction->ShippingCountry;
			$shp_phone 			= $rowTransaction->ShippingPhoneNo;
			$b_name 			= $rowTransaction->BillingFName . ' ' .$rowTransaction->BillingLName;
			$b_phone 			= $rowTransaction->BillingPhone;
			$b_address 			= $rowTransaction->BillingAddress;
			$amount 			= $rowTransaction->Amount;
		
			$rowFraudEmail = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_fraud_emails WHERE Email = '".$shp_email."' AND IsVerified = 1");
			if(isset($rowFraudEmail->Email)){
				return 1;
			}
			else{
					
				$ip = $_SERVER['REMOTE_ADDR'];
				$userAgent = $_SERVER['HTTP_USER_AGENT'];
				
				$url = getDomainName();
				$parse = parse_url($url);
				$domain = $parse['host'];

				$mf = new MinFraud(691023, '8a4QXIAf7O9B3KmW');
				
				/* echo $shp_name;
				exit; */
				
				// Fraud IP
				$ip = '197.164.180.55';
				//$email = 'dendur7363@gmail.com';
				
				try {
					
					$request = $mf->withDevice([
						'ip_address'  => $ip,
						'session_age' => 3600.5,
						'session_id'  => $session_id,
						'user_agent'  => $userAgent,'accept_language' => 'en-US,en;q=0.8',
					])->withEvent([
						'transaction_id' => isset($transaction_id) ? $transaction_id : date('Ymd'),
						'shop_id'        => '',
						'time'           => date('Y-m-d').'T01:02:03+00:00',
						'type'           => 'purchase',
					])->withAccount([
						'user_id'      => 3132,
						'username_md5' => md5($shp_name),
					])->withEmail([
						'address' => md5(strtolower(str_replace(' ','',$shp_email))),
						'domain'  => $domain,
					])->withBilling([
						'first_name'         => $b_name,
						'last_name'          => '',
						'company'            => '',
						'address'            => $b_address,
						'address_2'          => '',
						'city'               => '',
						'postal'             => '',
						'phone_number'       => $b_phone,
						'phone_country_code' => '1',
					])->withShipping([
						'first_name'         => $shp_f_name,
						'last_name'          => '',
						'company'            => '',
						'address_2'          => '',
						'city'               => $shp_city,
						'postal'             => '',
						'phone_number'       => $shp_phone,
						'phone_country_code' => '1',
						'delivery_speed'     => 'same_day',
					])->withPayment([
						'processor'             => 'stripe',
						'was_authorized'        => false,
						'decline_code'          => 'invalid number',
					])->withOrder([
						'amount'           => $amount,
						'currency'         => 'USD',
						'discount_code'    => '',
						'is_gift'          => false,
						'has_gift_message' => false,
						'affiliate_id'     => '',
						'subaffiliate_id'  => '',
						'referrer_uri'     => getDomainName(),
					])->withShoppingCartItem([
						'category' => 'collect payment',
						'item_id'  => 'collect payment',
						'quantity' => 1,
						'price'    => $amount,
					])->withShoppingCartItem([
						'category' => 'collect payment',
						'item_id'  => 'collect payment',
						'quantity' => 1,
						'price'    => $amount,
					])->withCustomInputs([
						'section'            => 'collect payment',
						'previous_purchases' => 0,
						'discount'           => 0,
						'previous_user'      => true,
					]);

					# To get the minFraud Factors response model, use ->factors():
					//$factorsResponse = $request->factors();
					
					# print($factorsResponse->subscores->email . "\n");

					# To get the minFraud Insights response model, use ->insights():
					$insightsResponse = $request->insights();
					
					echo "<pre>";
					print_r($insightsResponse);
					exit;
					
					
					$minfraud_id = $insightsResponse->id;
					
					if($insightsResponse->riskScore > 70){
						
						$reason = 'Suspicious activity has been seen on this IP ('.$ip.') across minimum fraud customers. Risk Score is ' . $insightsResponse->riskScore;
						// Add IP to Database in Fraud List Also update the invoice with maxmind ID and fraud IP
						$objDBCD14->execute("INSERT INTO tbl_gf_fraud_emails SET Email = '".$shp_email."', Reason='$reason'");
						$objDBCD14->execute("UPDATE tbl_gf_order_payments SET IsMaxMindFraud = '1' , MaxMindId = '$minfraud_id', ShippingIp = '$ip' WHERE OrderPaymentId = '$invId'");
						
						return 0;
					}
					else{
						
						// Okay to go
						return 1;
					}
				}
				catch (\Exception $e) {
					echo $e->getMessage();
					exit;
				}		
			}
			
		}
   } 
   
   function get_times ($default = '00:00', $interval = '+60 minutes') {

		$output = '';

		$current = strtotime('00:00');
		$end = strtotime('23:59');

		while ($current <= $end) {
			$time = date('H:i', $current);
			$sel = ($time == $default) ? ' selected' : '';

			$output .= "<option value=\"{$time}\"{$sel}>" . date('h.i A', $current) .'</option>';
			$current = strtotime($interval, $current);
		}

		return $output;
	}

   function query_order_binance($merchant_trade_no,$nonce='',$timestamp='',$secret_key='',$api_key='') {
	   // Request body
        $request = [
            'merchantTradeNo' => base64_decode($merchant_trade_no)
        ];

        $json_request = json_encode($request);
        $payload = $timestamp."\n".$nonce."\n".$json_request."\n";
        $signature = strtoupper(hash_hmac('SHA512', $payload, $secret_key));

        $headers[] = "Content-Type: application/json";
        $headers[] = "BinancePay-Timestamp: " . $timestamp;
        $headers[] = "BinancePay-Nonce: " . $nonce;
        $headers[] = "BinancePay-Certificate-SN: " . $api_key;
        $headers[] = "BinancePay-Signature: $signature";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_URL, "https://bpay.binanceapi.com/binancepay/openapi/v2/order/query");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_request);

        $result = curl_exec($ch);
        if (curl_errno($ch)) { echo 'Error:' . curl_error($ch); }
        curl_close ($ch);

        $result = json_decode($result, true);
        return $result;
   }
   function nonce() {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $nonce_str = '';
        for($i=1; $i <= 32; $i++)
        {
            $pos = mt_rand(0, strlen($chars) - 1);
            $char = $chars[$pos];
            $nonce_str .= $char;
        }
        return $nonce_str;
    }
	
   function create_order_binance($merchant_trade_no, $amount, $currency, $description = '', $p_name = '',$invId,$return_url='',$cancel_url='',$nonce='',$timestamp='',$secret_key='',$api_key='') {

        // Request body
        $request = [
            'env' => [
                'terminalType' => 'WEB',
            ],
            'merchantTradeNo' => $merchant_trade_no,
            'orderAmount' => $amount,
            'currency' => $currency,
            'returnUrl' => $return_url  . '&invId=' . base64_encode($invId). '&mtno=' . base64_encode($merchant_trade_no),
            'cancelUrl' => $cancel_url  . '&invId=' . base64_encode($invId). '&mtno=' . base64_encode($merchant_trade_no),
            'goods' => [
				'goodsType' => '01',
                'goodsCategory' => 'D000',
                'referenceGoodsId' => $invId,
                'goodsName' => $p_name,
                'goodsDetail' => 'Futue Product',
            ]
        ];
		
        $json_request = json_encode($request);
        $payload = $timestamp."\n".$nonce."\n".$json_request."\n";
        $signature = strtoupper(hash_hmac('SHA512', $payload, $secret_key));

        $headers[] = "Content-Type: application/json";
        $headers[] = "BinancePay-Timestamp: " . $timestamp;
        $headers[] = "BinancePay-Nonce: " . $nonce;
        $headers[] = "BinancePay-Certificate-SN: " . $api_key;
        $headers[] = "BinancePay-Signature: $signature";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_URL, "https://bpay.binanceapi.com/binancepay/openapi/v2/order");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_request);

        $result = curl_exec($ch);
		
		
		echo "<pre>";
		print_r($result);
		exit;
		
		
        if (curl_errno($ch)) { echo 'Error:' . curl_error($ch); }
        curl_close ($ch);

        $result = json_decode($result, true);
        return $result;
    }
	
	function sendBotImage($imageName,$objDBCD14){
		
		$rowSettings = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_email_settings WHERE Id = '1'");
		
		$bot = $rowSettings->TelegramGroupBot;
		$chatId = $rowSettings->TelegramGroupChatId;
		
		$bot_url    = "https://api.telegram.org/bot".$bot."/";
		$url        = $bot_url . "sendPhoto?chat_id=" . $chatId ;

		$post_fields = array('chat_id'   => $chatId,
			'photo'     => new CURLFile(realpath($_SERVER['DOCUMENT_ROOT']."/uplds1/mail/".$imageName))
		);

		$ch = curl_init(); 
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			"Content-Type:multipart/form-data"
		));
		curl_setopt($ch, CURLOPT_URL, $url); 
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields); 
		$output = curl_exec($ch);
	}
		
    function updateFeeVatProfitForInvoices($objDBCD14){
		$rs = $objDBCD14->query("SELECT op.OrderPaymentId, op.Amount, op.OrderPrice,op.PaymentStatus,op.Fee,op.PaymentMethod,op.FeeProfit,pt_mt.FeeReal,pt_mt.Fee as 'PaymentMethodFee',op.flat,op.FlatProfit,pt_mt.Flat as 'PMethodFlat',pt_mt.FlatReal FROM `tbl_gf_order_payments` as op LEFT JOIN tbl_gf_payment_methods as pt_mt on op.PaymentMethod = pt_mt.PaymentMethodId WHERE `PaymentStatus` = 2 AND FeeProfit < 1 AND op.PaymentMethod != 36 AND op.Fee > 0 ORDER BY `OrderPaymentId` DESC");
		while($row = $objDBCD14->fetchNextObject($rs))
		{
			$orderPaymentId = $row->OrderPaymentId;
			//$orderFee = $row->Fee;
			$orderPrice = $row->OrderPrice;
			$paymentFee = $row->FeeReal;
			$paymentFeeWeCharge = $row->PaymentMethodFee;
			$feeReal = $flatProfit = $orderFee = 0;
			if($paymentFee > 0)
				$feeReal = ($orderPrice * $paymentFee)/100;
			
			$feeReal = roundMe_2Digits($feeReal);
			
			if($paymentFeeWeCharge > 0)
				$orderFee = ($orderPrice * $paymentFeeWeCharge)/100;
			
			$orderFee = roundMe_2Digits($orderFee);
			if($row->FlatReal > 0){
				$flatProfit = $row->PMethodFlat - $row->FlatReal;
			}
			
			if($feeReal != 0){				
				$feeProfit = $orderFee - $feeReal;
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET FeeProfit = '".$feeProfit."', FlatProfit = '".$flatProfit."' WHERE OrderPaymentId = '".$orderPaymentId."'");
			}
		}
    }
	
    function con_min_days($mins)
    {
		$hours = str_pad(floor($mins /60),2,"0",STR_PAD_LEFT);
		$mins  = str_pad($mins %60,2,"0",STR_PAD_LEFT);
		$days = "00";
		if((int)$hours > 24){
		$days = str_pad(floor($hours /24),2,"0",STR_PAD_LEFT);
		$hours = str_pad($hours %24,2,"0",STR_PAD_LEFT);
		}
		if(isset($days)) { $days = $days."-";}

		return $days.$hours."-".$mins."";
    }
   function get_percentage($total, $number)
	{
	  if ( $total > 0 ) {
	   return round(($number * 100) / $total, 2);
	  } else {
		return 0;
	  }
	}
   
	function get_quotes_with_number($cartId , $objDBCD14, $type="plan"){
		$rs = $objDBCD14->query('SELECT cp.* , c.OrderId FROM tbl_gf_cart_product_codes cp LEFT JOIN tbl_gf_cart c ON cp.CartId = c.CartId Where cp.CartId = ' . $cartId);
		$count = $objDBCD14->numRows($rs);
		$html = '';
		
		$number = 3;
		if($type == 'all'){
			$number = 300;
		}
		if($count > 0){
			$orderId = '';
			$k = 1;
			while($row = $objDBCD14->fetchNextObject($rs))
			{
				if($row->OrderId != ''){
					$orderId = $row->OrderId;
				}	
				
				if($k <= $number){
					if(str_replace(' ','',strip_tags(clean($row->Text))) != ''){
						$html .= $k . '. ' .trim($row->Text, " \t\n\r") . ' ' . PHP_EOL . '<br/>';	
					}
				}
				$k++;
			}
			
			if($count > 3 && $type != 'all'){
				$html .= '<a href="javascript:void(0)" class="clickOrderDetails" data-id="'.$orderId.'" style=" color: #1eaae7; font-weight: 600; ">See more</a>';
			}
		}
		return $html;
	}
	
	function get_quotes($cartId , $objDBCD14, $type="")
	{
		$rs = $objDBCD14->query('SELECT * FROM tbl_gf_cart_product_codes Where CartId = ' . $cartId);
		$count = $objDBCD14->numRows($rs);
		$html = '';
		
		if($type == 'merchant'){
			if($count > 3){
				//$html = '<div style="text-align: left; min-width: 500px; line-height: 20px; overflow:hidden;  white-space:nowrap; text-overflow: ellipsis;">';
				
				$html = '<div>';
			}
			else{
				$html = '<div>';
			}
		}
			
		$k = 1;
		while($row = $objDBCD14->fetchNextObject($rs))
		{
			if($type == 'merchant'){
				if(str_replace(' ','',strip_tags(clean($row->Text))) != ''){
					$html .= $k . ' - ' . $row->Text . '</br>';	
				}
			}
			else{
				if(str_replace(' ','',strip_tags(clean($row->Text))) != ''){
					$html .= $row->Text . PHP_EOL;	
				}
			}
			$k++;
		}
		if($type == 'merchant'){
			$html.='</div>';
			
			return $html;
		}
		else{
			return trim($html,' ');
		}
	}
	
	function remove_numbers($string) {
		$num = array();
		for($i = 1; $i<=100; $i++){
			$num[] = $i.' - ';
		}
		
		return str_replace($num, null, $string);
	}
	function get_store_order_item_codes($orderServiceId , $objDBCD14)
	{
		$rs = $objDBCD14->query('SELECT * FROM tbl_gf_store_order_service_codes Where OrderServiceId = ' . $orderServiceId);
		$count = $objDBCD14->numRows($rs);
		$html = '';
		
			$k = 1;
			while($row = $objDBCD14->fetchNextObject($rs))
			{
				if(str_replace(' ','',strip_tags(clean($row->Text))) != ''){
					if($count > 1){
						$html .= $k . ' - ' . $row->Text . PHP_EOL;	
					}else{
						$html .= $row->Text . PHP_EOL;	
					}
				}
				$k++;
			}
			return trim($html,' ');
	}
	
	function get_store_order_item_codes_with_br($orderServiceId , $objDBCD14)
	{
		$rs = $objDBCD14->query('SELECT * FROM tbl_gf_store_order_service_codes Where OrderServiceId = ' . $orderServiceId);
		$count = $objDBCD14->numRows($rs);
		$html = '';
			
		$k = 1;
		while($row = $objDBCD14->fetchNextObject($rs))
		{
			if(str_replace(' ','',strip_tags(clean($row->Text))) != ''){
				$html .= $k . ' - ' . $row->Text . '</br>';	
			}
			$k++;
		}
		return trim($html,' ');
	}
	
	function clean($string) {
	   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

	   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
	}
	function cleanText($string) {
	   $string = str_replace("'", '', $string); // Replaces all spaces with hyphens.
	   return preg_replace("/[^A-Za-z0-9@ ]/", '', $string); // Removes special chars.
	}
   function getBaseUrl() 
   {
       // output: /myproject/index.php
       $currentPath = $_SERVER['PHP_SELF']; 
   
       // output: Array ( [dirname] => /myproject [basename] => index.php [extension] => php [filename] => index ) 
       $pathInfo = pathinfo($currentPath); 
   
       // output: localhost
       $hostName = $_SERVER['HTTP_HOST'];
   
       // output: http://
       //$protocol = strtolower(substr($_SERVER["SERVER_PROTOCOL"],0,5))=='https'?'https':'http';
   	$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https" : "http";
   	if($pathInfo['dirname'] == '/')
   		return $protocol = $protocol.'://'.$hostName.$pathInfo['dirname'];
   	else
   		return $protocol = $protocol.'://'.$hostName.$pathInfo['dirname']."/";
   }
   function getDomainName() 
   {
   	$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https" : "http";
   	return $protocol.'://'.$_SERVER['HTTP_HOST'];
   }
   function sanitizeXXS($str)
   {
   	return strip_tags($str);
   }
   function escapingXXSOutput($str)
   {
   	return htmlspecialchars($str);
   }
   function sanitizeAndEscapingXXS($str)
   {
   	return strip_tags($str);
   }
   
   function get_x_words($string, $x = 25)
	{

		$parts = explode(' ', $string);

		if (sizeof($parts) > $x) {

			$parts = array_slice($parts, 0, $x);

		}

		return implode(' ', $parts);

	}

   function getLocationInfoByIp($ip)
   {
   	$countryCode = '';
   	$ip_data = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=".$ip));   
   	if($ip_data && $ip_data->geoplugin_countryName != null)
   	{
   		$countryCode = $ip_data->geoplugin_countryCode;
   	}
   	return $countryCode;
   }
   function validEmailAddress($email)
   {
   	if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/", $email))
   		return false;
   	return true;
   }
   function urlsafe_b64encode($string)
   {
   	$data = base64_encode($string);
   	$data = str_replace(array('+','/','='),array('-','_','.'),$data);
   	return $data;
   }
   function urlsafe_b64decode($string)
   {
   	$data = str_replace(array('-','_','.'),array('+','/','='),$string);
   	$mod4 = strlen($data) % 4;
   	if ($mod4) {
   	$data .= substr('====', $mod4);
   }
   return base64_decode($data);
   }
   
   function rand_string($length)
   {
   	$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";	
   	$str = '';
   	$size = strlen( $chars );
   	for( $i = 0; $i < $length; $i++ )
   	{
   		$str .= $chars[ rand( 0, $size - 1 ) ];
   	}
   	return $str;
   }
   function rand_integers($length)
   {
   	$chars = "0123456789";	
   	$str = '';
   	$size = strlen( $chars );
   	for( $i = 0; $i < $length; $i++ )
   	{
   		$str .= $chars[ rand( 0, $size - 1 ) ];
   	}
   	return $str;
   }
   function generatePin($length)
   {
   	$chars = "0123456789";	
	$str = '';
   	$size = strlen($chars);
   	for( $i = 0; $i < $length; $i++ )
   	{
   		$str .= $chars[ rand( 0, $size - 1 ) ];
   	}
   	return $str;
   }
   function productsCount($type = '' , $objDBCD14)
   {
	    

	   $where = ' WHERE ProductId != "0" AND ';
	   if($type == 'new'){
			$where .= ' IsNew = 1 ';
	   }
	    if($_SESSION['IsAdmin'] == 0){
			$where .= " AND EmpId = '".$_SESSION['AdminLoginId']."'";
		}
	   $row = $objDBCD14->queryUniqueObject('SELECT COUNT(*) as totalProduct FROM tbl_gf_products '. $where);
		if($row->totalProduct > 0)	
			return '<span class="badge badge-roundless badge-primary" style="font-weight: 700; "> New ('.$row->totalProduct.')</span>';
		else
			return '';
   }
   
   
	function minutesToHoursFormat($time, $format = '%02d:%02d')
	{
		if ($time < 1) {
			return;
		}
		$hours = floor($time / 60);
		$minutes = ($time % 60);
		return sprintf($format, $hours, $minutes);
	}
	
   function generatePassword($length=6,$level=2)
   {
   	list($usec, $sec) = explode(' ', microtime());
   	srand((float) $sec + ((float) $usec * 100000));
   	
   	$validchars[1] = "0123456789abcdfghjkmnpqrstvwxyz";
   	$validchars[2] = "0123456789abcdfghjkmnpqrstvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
   	$validchars[3] = "0123456789_!@#$%&*()-=+/abcdfghjkmnpqrstvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ_!@#$%&*()-=+/";
   	$validchars[4] = "0123456789";
   	
   	$password  = "";
   	$counter   = 0;
   	
   	while ($counter < $length)
   	{
   		$actChar = substr($validchars[$level], rand(0, strlen($validchars[$level])-1), 1);
   	
   		// All character must be different
   		if (!strstr($password, $actChar))
   		{
   			$password .= $actChar;
   			$counter++;
   		}
   	}
   	return $password;
   }
   function generateString($length=6,$level=2)
   {
   	list($usec, $sec) = explode(' ', microtime());
   	srand((float) $sec + ((float) $usec * 100000));
   	
   	$validchars[1] = "abcdfghjkmnpqrstvwxyz";
   	
   	$password  = "";
   	$counter   = 0;
   	
   	while ($counter < $length)
   	{
   		$actChar = substr($validchars[$level], rand(0, strlen($validchars[$level])-1), 1);
   	
   		// All character must be different
   		if (!strstr($password, $actChar))
   		{
   			$password .= $actChar;
   			$counter++;
   		}
   	}
   	return $password;
   }
   function FillCombo($id, $query, $objDBCD14)
   {
   	$rs = $objDBCD14->query($query);
   	while($row = $objDBCD14->fetchNextObject($rs))
   	{
   		if($row->Id==$id)
   			echo "<option value='$row->Id' selected>$row->Value</option>";
   		else
   			echo "<option value='$row->Id' >$row->Value</option>";
   	}
   }
   function FillComboId($id, $query, $objDBCD14)
   {
   	$rs = $objDBCD14->query($query);
   	while($row = $objDBCD14->fetchNextObject($rs))
   	{
   		if($row->CountryId==$id)
   			echo "<option value='$row->Id' selected>$row->Value</option>";
   		else
   			echo "<option value='$row->Id' >$row->Value</option>";
   	}
   }
   function FillSelectedList($lstQry, $idQry, $Column, $objDBCD14)
   {
   	$rs = $objDBCD14->query($lstQry);
   	while($row = $objDBCD14->fetchNextObject($rs))
   	{
   		$currIdQry = $idQry . " AND " . $Column . " = '$row->Id'";
   		$rw = $objDBCD14->queryUniqueObject($currIdQry);
   		if (isset($rw->Id) && $rw->Id != '')
   			echo "<option value='$row->Id' selected>$row->Value</option>";
   		else
   			echo "<option value='$row->Id' >$row->Value</option>";
   	}
   }
   function fillListFromString($lstQry, $ids, $objDBCD14)
   {
   	$arrIds = array();
   	if($ids != '' && $ids != '0')
   	{
   		$arrIds = explode(',', $ids);
   	}
   	$rs = $objDBCD14->query($lstQry);
   	while($row = $objDBCD14->fetchNextObject($rs))
   	{
   		if(in_array($row->Id, $arrIds))
   			echo "<option value='$row->Id' selected>$row->Value</option>";
   		else
   			echo "<option value='$row->Id' >$row->Value</option>";
   	}
   }
   function convertDate($datex)
   {
   	$vdate = 0;
   	$datex = explode("-",$datex);
   	if($datex[1] != '' && $datex[1] != '' && $datex[1] != '')
   		$vdate = checkdate($datex[1],$datex[2],$datex[0]);
   	if($vdate==1)
   	{
   		$vdate = mktime(00,00,00,$datex[1],$datex[2],$datex[0]);
   		$vdate = @date("F d, Y",$vdate);
   		return $vdate;
   	}
   	else
   		return "-";
   	return $datex;
   }
   
   function convrtDate($dt)
   {
   	list($year,$month,$day) = explode("-",$dt);
   	return @date("M d, Y",mktime(0,0,0,$month,$day,$year));
   }
   function daysBetweenTwoDates($dtTm1, $dtTm2)
   {
   	$start = strtotime($dtTm1);
   	$end = strtotime($dtTm2);	
   	$days_between = ceil(abs($end - $start) / 86400);
   	return $days_between;
   }
   function differenceInDates($dtTm1, $dtTm2)
   {
   	$time1 = strtotime($dtTm1);
   	$time2 = strtotime($dtTm2);
   	$diff = abs($time2 - $time1);
   	$years = floor($diff / (365*60*60*24)); 
   	$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
   	$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24) / (60*60*24));
   	$hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
   	return $days;
   }
   function differenceInMins($dtTm1, $dtTm2)
   {
   	$time1 = strtotime($dtTm1);
   	$time2 = strtotime($dtTm2);
   	$diff = abs($time2 - $time1);
   	//$years = floor($diff / (365*60*60*24)); 
   	//$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
   	//$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24) / (60*60*24));
   	//$hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
   	$minutes  = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60); 
   	return $minutes;
   }
   function minutesDiffInDates($dtTm1, $dtTm2)
   {
   //	echo $dtTm1.'<br>';
   //	echo $dtTm2.'<br>';
   	$to_time = strtotime($dtTm1);
   	$from_time = strtotime($dtTm2);
   	return round(abs($to_time - $from_time) / 60, 2);
   	
   }
   function daysDiff($date1,$date2)// date format of date1 and date2 is yyyy-mm-dd
   {
   	if($date1 != '' && $date2 != '')
   	{
   		 $datex=explode("-",$date1); 
   		 $fdate = mktime(00,00,00,$datex[1],$datex[2],$datex[0]);
   		 $datex=explode("-",$date2);
   		 $fdate2 = mktime(00,00,00,$datex[1],$datex[2],$datex[0]);
   		
   		 $suDateDiff=($fdate2-$fdate)/86400;
   		 return round($suDateDiff);
   	}
   	else
   		return 0;
   }
   function redirect($goto)
   {
   	echo "<a href=\"$goto\"><font size=\"1\" face=\"arial\">Processing...</font></a>";
   	echo "<META HTTP-EQUIV='Refresh' Content='0; URL=".$goto."'>";
   	exit;
    }
   function dateSelection(&$dtFrom,&$dtTo,&$dtFrom1,&$dtTo1)
   {
   	$dtFrom = $_REQUEST['txtDtFrom'];
   	$dtTo = $_REQUEST['txtDtTo'];
   	$dtFrom1 = $_REQUEST['txtDtFrom'];
   	$dtTo1 = $_REQUEST['txtDtTo'];
   	if($dtFrom != "")
   	{
   		list($month, $day, $year) = explode("-", $dtFrom, 3);
   		$dtFrom = $year."-".$month."-".$day;
   	}
   	if($dtTo != "")
   	{
   		list($month, $day, $year) = explode("-", $dtTo, 3);
   		$dtTo = $year."-".$month."-".$day;
   	}
   }
   // InStr function 
   // checks for an occurance of a string 
   // within another string 
   function InStr($String,$Find,$CaseSensitive = false) { 
   $i=0; 
   while (strlen($String)>=$i) { 
    unset($substring); 
    if ($CaseSensitive) { 
     $Find=strtolower($Find); 
     $String=strtolower($String); 
    } 
    $substring=substr($String,$i,strlen($Find)); 
    if ($substring==$Find) return true; 
    $i++; 
   } 
   return false; 
   } 
   
   // A similar function, returns the number of occurances 
   function InStrCount($String,$Find,$CaseSensitive = false) { 
   $i=0; 
   $x=0; 
   while (strlen($String)>=$i) { 
    unset($substring); 
    if ($CaseSensitive) { 
     $Find=strtolower($Find); 
     $String=strtolower($String); 
    } 
    $substring=substr($String,$i,strlen($Find)); 
    if ($substring==$Find) $x++; 
    $i++; 
   } 
   return $x; 
   } 
   
   // Another similar function, this will return the position of 
   // the string. returns -1 if the string does not exist 
   function InStrPos($String,$Find,$CaseSensitive = false) { 
   $i=0; 
   while (strlen($String)>=$i) { 
    unset($substring); 
    if ($CaseSensitive) { 
     $Find=strtolower($Find); 
     $String=strtolower($String); 
    } 
    $substring=substr($String,$i,strlen($Find)); 
    if ($substring==$Find) return $i; 
    $i++; 
   } 
   return -1; 
   } 
   function encryptThe_String($plain_text, $password = 'P@88W04D', $iv_len = 16)
   {
      $plain_text .= "\x13";
      $n = strlen($plain_text);
      if ($n % 16) $plain_text .= str_repeat("\0", 16 - ($n % 16));
      $i = 0;
      $enc_text = get_rnd_iv($iv_len);
      $iv = substr($password ^ $enc_text, 0, 512);
      while ($i < $n) {
   	   $block = substr($plain_text, $i, 16) ^ pack('H*', md5($iv));
   	   $enc_text .= $block;
   	   $iv = substr($block . $iv, 0, 512) ^ $password;
   	   $i += 16;
      }
      return base64_encode($enc_text);
   }
   function theString_Decrypt($enc_text, $password = 'P@88W04D', $iv_len = 16)
   {
      $enc_text = base64_decode($enc_text);
      $n = strlen($enc_text);
      $i = $iv_len;
      $plain_text = '';
      $iv = substr($password ^ substr($enc_text, 0, $iv_len), 0, 512);
      while ($i < $n) {
   	   $block = substr($enc_text, $i, 16);
   	   $plain_text .= $block ^ pack('H*', md5($iv));
   	   $iv = substr($block . $iv, 0, 512) ^ $password;
   	   $i += 16;
      }
      return preg_replace('/\\x13\\x00*$/', '', $plain_text);
   }	
   function get_rnd_iv($iv_len)
   {
      $iv = '';
      while ($iv_len-- > 0) {
   	   $iv .= chr(mt_rand() & 0xff);
      }
      return $iv;
   }
   function check_input($value, $connection='', $ckEditor = 0)
   {
   	$value = addslashes($value);
   	mysqli_real_escape_string($connection, $value);
   	if($ckEditor == '0')
   		$val = replaceRN($value);
   	return $value;
   }
   function getDepartmentEmail($deptId, $objDBCD14)
   {
   	$row = $objDBCD14->queryUniqueObject("SELECT DeptEmail FROM tbl_gf_tckt_dept WHERE DeptId = '$deptId'");
   	return $row->DeptEmail;
   }
   function getEmailDetails($objDBCD14)
   {
   	$fromName = $fromEmail = $company = $url = '';
   	$row = $objDBCD14->queryUniqueObject('SELECT FromName, FromEmail, ToEmail, Company, SiteURL, ContactUsEmail,Phone FROM tbl_gf_email_settings WHERE Id = 1');
   	if (isset($row->FromName) && $row->FromName != '')
   	{
   		$fromName = stripslashes($row->FromName);
   		$fromEmail = stripslashes($row->FromEmail);
   		$toEmail = stripslashes($row->ToEmail);
   		$company = stripslashes($row->Company);
   		$url = $row->SiteURL;
   		$contactEmail = stripslashes($row->ContactUsEmail);
   		$phone = stripslashes($row->Phone);
   	}
   
   	return array($fromName, $fromEmail, $company, $url, $toEmail, $contactEmail,$phone);
   }
   function getSMTPDetails($objDBCD14)
   {
   	$smtp = '';
   	$smtpAuth = '';
   	$smtpHost = '';
   	$smtpPort = '';
   	$smtpUN = '';
   	$smtpPwd = '';
   	$row = $objDBCD14->queryUniqueObject('SELECT SMTP, SMTPAuth, SMTPHost, SMTPPort, SMTPUN, SMTPPwd,EmailSignature,Theme,SiteURL, ToEmail,ContactUsEmail FROM tbl_gf_email_settings WHERE Id=1');
   	$smtp = $row->SMTP;
   	$smtpAuth = $row->SMTPAuth;
   	$smtpHost = stripslashes($row->SMTPHost);
   	$smtpPort = stripslashes($row->SMTPPort);
   	$smtpUN = stripslashes($row->SMTPUN);
   	$smtpPwd = stripslashes($row->SMTPPwd);
   	$signature = stripslashes($row->EmailSignature);
   	$THEME = $row->Theme;
   	$fromEmail = stripslashes($row->ToEmail);
   	$url = $row->SiteURL;
   	$contactEmail = $row->ContactUsEmail;
   	
   	$rwLogo = $objDBCD14->queryUniqueObject("SELECT LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId = '4'");
   	$LOGO_PATH = "uplds$THEME/".$rwLogo->LogoPath;	
   	return array($smtp, $smtpAuth, $smtpHost, $smtpPort, $smtpUN, $smtpPwd, $signature, $LOGO_PATH, $fromEmail, $url, $contactEmail);
   }
   function sendMail($objDBCD14, $to, $fromName, $fromEmail, $subject, $message, $cc = '', $bcc = '', $multipleBCC = '', $attachment = '', $attachment2 = '', $attachment3 = '', $attachment4 = '', $attachment5 = '')
   { 
   	$message = replaceRN($message);
   
   	$mail = new PHPMailer();
   	$mail->From = $fromEmail;
   	$mail->FromName = $fromName;
   	
	// check if $email has comma then send to multiple emails
	if( strpos($to, ',') !== false ) {
		 if($to != '')	
		{
			$arrBCC = array();
			$arrBCC = explode(',', $to);
			foreach ($arrBCC as $value)
			{
				$bccVal = trim($value);
				if($bccVal != '')
				{
					$mail->AddBCC($bccVal, $fromName);
				}
			} 
		}
	}
	else{
		$mail->AddAddress($to, $fromName);
	}
	
   	/* if($cc != '')
   		$mail->AddCC($cc, $fromName); */
	
	// check if $cc has comma then send to multiple emails
	
	if( strpos($cc, ',') !== false ) {
		 if($cc != '')	
		{
			$arrBCC = array();
			$arrBCC = explode(',', $cc);
			foreach ($arrBCC as $value)
			{
				$bccVal = trim($value);
				if($bccVal != '')
				{
					$mail->AddBCC($bccVal, $fromName);
				}
			} 
		}
	}
	else{
		if($cc != '')
			$mail->AddBCC($cc, $fromName);
	}
   	
   	if($attachment != '')
   	{
   	$mail->AddAttachment("pdfs/".$attachment);
   	}
   	if($attachment2 != '')
   	{
   		$mail->AddAttachment("pdfs/".$attachment2);
   	}
	
	// attachment always supports absolute path
   	if($attachment3 != '')
   	{
		include('include/php/config.php');
   		$filename = "customers.csv";
		$file_path = str_replace('/'.$BACKEND_FOLDER.'include/php','',dirname(__FILE__));		
		$mail->AddAttachment("$file_path/$filename");
   	}
	// attachment always supports absolute path
   	if($attachment4 != '')
   	{
		include('include/php/config.php');
   		$filename = str_replace('http://futuelink.com/','',$attachment4);
		$file_path = str_replace('/'.$BACKEND_FOLDER.'include/php','',dirname(__FILE__));
		$file_path = "$file_path/db_backup/$filename";
		
		$mail->AddAttachment("$file_path");
   	}
	
	
	// attachment always supports absolute path
	if($attachment5 != ''){
		 include('include/php/config.php');

		 $file_path = str_replace('/'.$BACKEND_FOLDER.'include/php','',dirname(__FILE__));;
		 $file_path = $file_path."/report_excel/unpaid_invoices.xlsx";
	 
	 	$mail->AddAttachment("$file_path");
	}
	

	if (!function_exists('set_magic_quotes_runtime')) {
		function set_magic_quotes_runtime($new_setting) {
			return true;
		}
	}
   	
	//$mail->AddAttachment('/pdfs/invoice-2435.pdf','invoice-2435.pdf');
   	//$mail->AddAttachment('/pdfs/invoice-2435.pdf');
   	//$mail->addAttachment('/tmp/pdfs/invoice-2435.pdf', 'new.jpg');    //Optional name
   	
   	$mail->IsHTML(true);
   	$mail->Subject = $subject;
    
   	$arrSMTP = getSMTPDetails($objDBCD14);
   	if($arrSMTP[0] == '1')
   	{		
   		$mail->IsSMTP();
   		$mail->SMTPSecure = 'tls';
   		$mail->SMTPAuth   = $arrSMTP[1] == '1' ? true : false;                  // enable SMTP authentication
   		$mail->Host       = $arrSMTP[2]; // sets the SMTP server
   		$mail->Port       = $arrSMTP[3];                    // set the SMTP port for the GMAIL server
   		$mail->Username   = $arrSMTP[4]; // SMTP account username
   		$mail->Password   = $arrSMTP[5];   
   	}
	
	$signature = $arrSMTP[6];
   	$finalEmailMsg = finalEmailMessage($message, $signature, $arrSMTP[7], $arrSMTP[10], $arrSMTP[9]);
    
	$rowSettings = $objDBCD14->queryUniqueObject('SELECT JoinTelegramLink, FacebookPage, EnableTelegramSocialLink FROM tbl_gf_email_settings WHERE Id = 1');
	
   	$placeholders  = array("https://www.facebook.com","https://www.telegram.com","http://https://");
   	$replacedData = array($rowSettings->FacebookPage,$rowSettings->JoinTelegramLink,"https://");
   	$finalEmailMsg = str_replace($placeholders, $replacedData, $finalEmailMsg);
   
	$mail->Body = $finalEmailMsg;
   	if($_SERVER['HTTP_HOST'] != 'localhost')
   	{
   		if (!$mail->send()) {
            $msg = 'Mailer Error: ' . $mail->ErrorInfo;
        } else {
            $msg = 'Message sent!';
        }
   	}
	
	
	
   /*	
   	if($_SERVER['HTTP_HOST'] != 'localhost')
   	{
   		if(!$mail->Send())
   		{
   			//echo 'Error in sending email: '.$mail->ErrorInfo;
   			sendMailViaPHP($to, $fromName, $fromEmail, $subject, $message, $cc = '', $bcc = '');
   		}
   	}*/
   }
   function sendBotMessage($customerId ,$message, $objDBCD14)
   {  
		$telegramBotKey = $objDBCD14->queryUniqueObject("SELECT TelegramBotKey FROM tbl_gf_email_settings WHERE Id = 1");
				
		if ($telegramBotKey && $telegramBotKey->TelegramBotKey) {
			$bot = new \TelegramBot\Api\BotApi($telegramBotKey->TelegramBotKey);
			$botName = $bot->getMe()->getUsername();
			
		}
		$telegramAuth = $objDBCD14->queryUniqueObject("SELECT TelegramId FROM tbl_gf_telegram_auth WHERE UserId = '".$customerId."'");
		if ($telegramAuth) {
			if ($telegramAuth->TelegramId) {
				$chatId = $telegramAuth->TelegramId;
				
				if($_SERVER['REMOTE_ADDR'] != '::1'){
					$bot = new \TelegramBot\Api\Client($telegramBotKey->TelegramBotKey);
					$bot->sendMessage($chatId, $message, 'html', false, null, null);	
				}
			}
		}
   }
   function sendBotMessageAdmins($message, $objDBCD14)
   {  
		$telegramBotKey = $objDBCD14->queryUniqueObject("SELECT TelegramBotKey FROM tbl_gf_email_settings WHERE Id = 1");
		
		$rsAdmins = $objDBCD14->query("SELECT AdminId, AdminUserName, CONCAT(FirstName, ' ', LastName) AS Name, Phone, TelegramToken FROM tbl_gf_admin WHERE AdminId = 1");
		$count = $objDBCD14->numRows($rsAdmins);
		
		if ($telegramBotKey && $telegramBotKey->TelegramBotKey) {
			$bot = new \TelegramBot\Api\BotApi($telegramBotKey->TelegramBotKey);
			$botName = $bot->getMe()->getUsername();
			
		}
		if($count > 0){
			//$telegramAuth = $objDBCD14->queryUniqueObject("SELECT TelegramId FROM tbl_gf_telegram_auth WHERE UserId = '".$customerId."'");
			while($row = $objDBCD14->fetchNextObject($rsAdmins)){
				$telegramAuth = $row->TelegramToken;
				if ($telegramAuth) {
					if ($telegramAuth->TelegramId) {
						$chatId = $telegramAuth->TelegramId;
						
						if($_SERVER['REMOTE_ADDR'] != '::1'){
							$bot = new \TelegramBot\Api\Client($telegramBotKey->TelegramBotKey);
							$bot->sendMessage($chatId, $message, 'html', false, null, null);	
						}
					}
				}	
			}
		}	
   }
   function finalEmailMessage($message, $signature, $logoPath, $fromEmail, $url)
   {  
   
   	$placeholders  = array("#LOGO_LINK#", "#LOGO#", "#LOGIN_LINK#", "#SIGNATURE#", "#COMPANY_EMAIL_ADDRESS#", "#UNSUBSCRIBE_LINK#","#ED8446","d9edf7","31708f","http://domain.com","Ã‚Â©");
   	$replacedData = array($url, $url.'/'.$logoPath, $url.'/shop-login.php', $signature, '<a href="mailto:'.$fromEmail.'" style="color: #0f68b4; font-weight: bold; text-decoration: none">'.$fromEmail.'</a>', 'http://'.$url.'/unsubscribe.php',"#0097d8","0097d8","fff",getDomainName(),"");
   	return str_replace($placeholders, $replacedData, $message);
   
	$finalEmailMsg = array_replace($finalEmailMsg, $a1,$a2);
	
   }
   function sendMailViaPHP($to, $fromName, $fromEmail, $subject, $message, $cc = '', $bcc = '')
   {
   	// Always set content-type when sending HTML email
   	$headers = "MIME-Version: 1.0" . "\r\n";
   	$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
   	
   	// More headers
   //		$headers .= 'From: <admin>' . "\r\n";
   	if($cc != '')
   		$headers .= 'Cc: '.$cc.'' . "\r\n";
   	if($bcc != '')
   		$headers .= 'BCc: '.$bcc.'' . "\r\n";
   	mail($to, $subject, $message, $headers);
   }
   function setDtTmWRTYourCountry($objDBCD14)
   {
   	$strTimeDiff = '';
   	$row = $objDBCD14->queryUniqueObject('SELECT TimeDifference FROM tbl_gf_email_settings WHERE Id = 1');
   	if($row->TimeDifference != '' || $row->TimeDifference != '0|0|0')
   	{
   		$arr = explode('|', $row->TimeDifference);
   		if(is_array($arr))
   		{
   			if($arr[0] == '+' || $arr[0] == '-')
   			{
   				if($arr[1] != '0')
   				{
   					$strTimeDiff = $arr[0].$arr[1].' hour';
   				}
   				if($arr[2] != '0')
   				{
   					if($strTimeDiff == '')
   						$strTimeDiff = $arr[0].$arr[2].' minutes';
   					else
   						$strTimeDiff .= ' '.$arr[0].$arr[2].' minutes';
   				}
   				if($strTimeDiff != '')
   				{
   					$serverDtTm = date('Y-m-d H:i:s');
   					return date('Y-m-d H:i:s', strtotime($strTimeDiff, strtotime($serverDtTm)));
   				}
   			}
   		}
   
   	}
   	return date('Y-m-d H:i:s');
   }
   function getUserPacksIds($userId, $serviceType, $objDBCD14)
   {
   	$strIds = '0';
   	$rsUserPacks = $objDBCD14->query("SELECT PackageId FROM tbl_gf_user_packages WHERE UserId = '$userId' AND ServiceType = '$serviceType'");
   	while($row = $objDBCD14->fetchNextObject($rsUserPacks))
   	{
   		$strIds .= ', ' . $row->PackageId;
   	}
   	return $strIds;
   }
   function getSupplierPacks($supplierId, $serviceType, $objDBCD14)
   {
   	$strIds = '0';
   	$rsSupplierPacks = $objDBCD14->query("SELECT PackageId FROM tbl_gf_supplier_packages WHERE SupplierId = '$supplierId' AND ServiceType = '$serviceType'");
   	while($row = $objDBCD14->fetchNextObject($rsSupplierPacks))
   	{
   		$strIds .= ', ' . $row->PackageId;
   	}
   	return $strIds;
   }
   function getAlreadyAssignedSupplierPacks($supplierId, $serviceType, $objDBCD14)
   {
   	$strIds = '0';
   	$rsSupplierPacks = $objDBCD14->query("SELECT PackageId FROM tbl_gf_supplier_packages WHERE SupplierId <> '$supplierId' AND ServiceType = '$serviceType'");
   	while($row = $objDBCD14->fetchNextObject($rsSupplierPacks))
   	{
   		$strIds .= ', ' . $row->PackageId;
   	}
   	return $strIds;
   }
   function ifPackIdAssignedToSupplier($packageId, $serviceType, $objDBCD14)
   {
   	$packId =  0;
   	$price =  0;
   	$supplierId = 0;
   	$row = $objDBCD14->queryUniqueObject("SELECT SupplierId, PackageId, PurchasePrice FROM tbl_gf_supplier_packages WHERE PackageId='$packageId' AND ServiceType='$serviceType'");
   	if(isset($row->PackageId) && $row->PackageId != '')
   		$packId =  $row->PackageId;
   	if(isset($row->PurchasePrice) && $row->PurchasePrice != '')
   		$price =  $row->PurchasePrice;
   	if(isset($row->SupplierId) && $row->SupplierId != '')
   		$supplierId = $row->SupplierId;
   	return array($packId, $price, $supplierId);
   }
   function ifAutoAdminArchived($objDBCD14)
   {
   	$autoAdmnArchvd = 0;
   	$row = $objDBCD14->queryUniqueObject('SELECT AutoAdminArchived FROM tbl_gf_email_settings WHERE Id = 1');
   	if (isset($row->AutoAdminArchived) && $row->AutoAdminArchived != '')
   		$autoAdmnArchvd = $row->AutoAdminArchived;
   	return $autoAdmnArchvd == 0 ? false : true;
   }
   function getDefaultCurrency($objDBCD14)
   {
   	$defaultCurrencyId = 0;
   	$defaultCurrency = '';
   	$row = $objDBCD14->queryUniqueObject('SELECT CurrencyId, CurrencyAbb FROM tbl_gf_currency WHERE DefaultCurrency = 1');
   	if (isset($row->CurrencyId) && $row->CurrencyId != '')
   	{
   		$defaultCurrencyId = $row->CurrencyId;
   		$defaultCurrency = $row->CurrencyAbb;
   	}
   	return $defaultCurrencyId.','.$defaultCurrency;
   }
   function getCurrencyData($objDBCD14, $currencyId)
   {
   	$data = '';
   	$row = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$currencyId'");
   	if (isset($row->CurrencyAbb) && $row->CurrencyAbb != '')
   	{
   		$data = $row->CurrencyAbb.'|'.$row->ConversionRate;
   	}
   	return $data;
   }
   function getPlansPricesForService($serviceId, $sc, $objDBCD14,$planId='')
   {
   	$PACK_PRICES = array();
	
   	$rs = $objDBCD14->query("SELECT PricePlanId, PlanId, CurrencyId, Price FROM tbl_gf_plans_packages_prices_services WHERE PackageId = '$serviceId' AND ServiceType = '$sc'");
   	while($row = $objDBCD14->fetchNextObject($rs))
   	{
   		$PACK_PRICES[$row->PricePlanId][$row->CurrencyId] = roundMe($row->Price);
   	}
   	return $PACK_PRICES;
   }
   function getPlansPricesForServiceNew($serviceId, $sc, $objDBCD14)
   {
   	$PACK_PRICES = array();
	
   	$rs = $objDBCD14->query("SELECT PlanId, CurrencyId, Price FROM tbl_gf_plans_packages_prices_services WHERE PackageId = '$serviceId' AND ServiceType = '$sc'");
   	while($row = $objDBCD14->fetchNextObject($rs))
   	{
   		$PACK_PRICES[$row->PlanId][$row->CurrencyId] = roundMe($row->Price);
   	}
   	return $PACK_PRICES;
   }
   function getCurrencyPricesForPlans($objDBCD14, $planId = 0, $sc = 0)
   {
   	$strWhere = " AND ServiceType = '$sc'";
   	$strCurrIds = '';
   	if($planId > 0)
   		$strWhere .= " AND PlanId = '$planId'";
   	$PACK_PRICES = array();
   	$rsCurrencyIds = $objDBCD14->query("SELECT CurrencyId FROM tbl_gf_currency WHERE DefaultCurrency <> 1 AND DisableCurrency = 0");
   	while($row = $objDBCD14->fetchNextObject($rsCurrencyIds))
   	{
   		if($strCurrIds == '')
   			$strCurrIds = $row->CurrencyId;
   		else
   			$strCurrIds .= ', '.$row->CurrencyId;
   	}
   	if($strCurrIds != '')
   	{
   		$rs = $objDBCD14->query("SELECT PackageId, CurrencyId, Price FROM tbl_gf_plans_packages_prices WHERE CurrencyId IN ($strCurrIds) $strWhere");
   		while($row = $objDBCD14->fetchNextObject($rs))
   		{
   			$PACK_PRICES[$row->PackageId][$row->CurrencyId] = roundMe($row->Price);
   		}
   		if(count($PACK_PRICES) == 0)// No price found in above criteria
   		{
   			if($cs == '2')
   				$tbl = 'tbl_gf_log_packages_currencies';
   			else
   				$tbl = 'tbl_gf_packages_currencies';
   			$rs = $objDBCD14->query("SELECT PackageId, Price, CurrencyId FROM $tbl WHERE CurrencyId IN ($strCurrIds)");
   			while($row = $objDBCD14->fetchNextObject($rs))
   			{
   				$PACK_PRICES[$row->PackageId][$row->CurrencyId] = roundMe($row->Price);
   			}
   		}
   	}
   	return $PACK_PRICES;
   }
   function getServiceIds($objDBCD14, $sType = 0)
   {
   	$strIds = '0';
   	$rsIds = $objDBCD14->query("SELECT PackageId FROM tbl_gf_packages WHERE sl3lbf = '$sType' AND DisablePackage = 0");
   	while($row = $objDBCD14->fetchNextObject($rsIds))
   	{
   		$strIds .= ', '.$row->PackageId;
   	}
   	return $strIds;
   }
   function getPackPricesInOtherCurrency($objDBCD14, $currencyId = 0, $serviceType = 0)
   {
   		$PACK_PRICES = array();
   		switch($serviceType)
   		{
   			case '0': // IMEI services
   				$tblName = 'tbl_gf_packages_currencies';
   				break;
   			case '1': // File services
   				$tblName = 'tbl_gf_packages_currencies';
   				break;
   			case '2': // File services
   				$tblName = 'tbl_gf_log_packages_currencies';
   				break;
   		}
   		$rs = $objDBCD14->query("SELECT PackageId, Price FROM $tblName WHERE CurrencyId = '$currencyId'");
   		while($row = $objDBCD14->fetchNextObject($rs))
   		{
   			$PACK_PRICES[$row->PackageId] = number_format($row->Price, 2, '.', '');
   		}
   		return $PACK_PRICES;
   }
   function getCurrencyPrices($objDBCD14, $currencyId = 0, $type = 0)
   {
   	$PACK_PRICES = array();
   	if($type == '0' || $type == '1')
   		$tbl = 'tbl_gf_packages_currencies';
   	else
   		$tbl = 'tbl_gf_log_packages_currencies';
   	$rs = $objDBCD14->query("SELECT PackageId, Price FROM $tbl WHERE CurrencyId = '$currencyId'");
   	while($row = $objDBCD14->fetchNextObject($rs))
   	{
   		$PACK_PRICES[$row->PackageId] = number_format($row->Price, 2, '.', '');
   	}
   	return $PACK_PRICES;
   }
   function deleteAPI($apiId, $objDBCD14)
   {
   	$row = $objDBCD14->queryUniqueObject("SELECT APIId FROM tbl_gf_api WHERE SystemAPI = 0 AND APIId = '$apiId'");
   	if (isset($row->APIId) && $row->APIId != '')
   	{
   		$objDBCD14->execute("UPDATE tbl_gf_packages SET APIId = 0 WHERE APIId = '".$row->APIId."'");
   		$objDBCD14->execute("DELETE FROM tbl_gf_supplier_services WHERE APIId = '".$row->APIId."'");
   		$objDBCD14->execute("DELETE FROM tbl_gf_api WHERE APIId = '".$row->APIId."'");
   	}
   }
   function deleteUser($userIds, $objDBCD14)
   {
   	$objDBCD14->execute("UPDATE tbl_gf_users SET UserArchived = '1' WHERE UserId IN ($userIds)");
   }
   function deletePack($packId, $objDBCD14)
   {
   	$objDBCD14->execute("UPDATE tbl_gf_packages SET ArchivedPack = '1' WHERE PackageId = '$packId'");
   /*
   	$objDBCD14->execute("DELETE FROM tbl_gf_codes WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_codes_slbf WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_credit_history WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_plans_offers_packages_prices WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE PackageId = $packId AND ServiceType IN (0, 1)");
   	$objDBCD14->execute("DELETE FROM tbl_gf_users_packages_prices WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_user_packages WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_api_srv_history WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_packages WHERE PackageId = $packId");
   */
   }
   function deleteRetailPack($packId, $objDBCD14)
   {
   	$objDBCD14->execute("UPDATE tbl_gf_retail_services SET ArchivedPack = '1' WHERE PackageId = '$packId'");
   /*
   	$objDBCD14->execute("DELETE FROM tbl_gf_codes WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_codes_slbf WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_credit_history WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_plans_offers_packages_prices WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE PackageId = $packId AND ServiceType IN (0, 1)");
   	$objDBCD14->execute("DELETE FROM tbl_gf_users_packages_prices WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_user_packages WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_api_srv_history WHERE PackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_packages WHERE PackageId = $packId");
   */
   }
   function deleteLogPack($packId, $objDBCD14)
   {
   	$objDBCD14->execute("UPDATE tbl_gf_log_packages SET ArchivedPack = '1' WHERE LogPackageId = '$packId'");
   /*
   	$objDBCD14->execute("DELETE FROM tbl_gf_log_requests WHERE LogPackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE PackageId = $packId AND ServiceType = 2");
   	$objDBCD14->execute("DELETE FROM tbl_gf_users_log_packages_prices WHERE LogPackageId = $packId");
   	$objDBCD14->execute("DELETE FROM tbl_gf_log_packages WHERE LogPackageId = $packId");
   */
   }
   function deletePricePlan($planId, $objDBCD14)
   {
   	$objDBCD14->execute("UPDATE tbl_gf_users SET PricePlanId = 0 WHERE PricePlanId = '$planId'");
   	$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE PlanId = '$planId'");
   	$objDBCD14->execute("DELETE FROM tbl_gf_price_plans WHERE PricePlanId = '$planId'");
   }
   function failedLoginAttempt($uName, $objDBCD14)
   {
   	$objDBCD14->execute("UPDATE tbl_gf_customers SET LoginAttempts = LoginAttempts + 1 WHERE UserName = '$uName'");
   }
   function ipBlocked($objDBCD14)
   {
   	$rwIPInfo = $objDBCD14->queryUniqueObject("SELECT COUNT(Id) AS Data FROM tbl_gf_blocked_ips WHERE IP = '".$_SERVER['REMOTE_ADDR']."'");
   	if($rwIPInfo->Data > 0)
   		return true;
   	else
   		return false;
   }
   function getEmailContents($id, $objDBCD14)
   {
   	$subject = '';
   	$contents = '';
   	$sendCopy = 0;
   	$row = $objDBCD14->queryUniqueObject("SELECT Subject, Contents, SendCopyToAdmin FROM tbl_gf_email_templates WHERE TemplateId = '$id'");
   	if (isset($row->Subject) && $row->Subject != '')
   	{
   		$subject = stripslashes($row->Subject);
   		$contents = stripslashes($row->Contents);
   		$sendCopy = $row->SendCopyToAdmin;
   	}
	
	$contents = str_replace('domain.com',getDomainName(),$contents);
	$contents = str_replace('Ã‚Â© ','',$contents);
	
   	return array($subject, $contents, $sendCopy);
   }
   function successIMEIOrderEmailContents($serviceId, $objDBCD14)
   {
   	list($subject, $contents, $sendCopy) = getEmailContents(7, $objDBCD14);
   	return array($subject, $contents, $sendCopy);
   }
   function compileSuccessIMEIOrderEmail($name, $service, $imei, $code, $orderDt, $contents, $notes = '', $orderNo = '')
   {
   	$code = str_replace('\r', '', $code);
   	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", '#NOTES#', '#ORDER_NO#');
   	$replacedData = array($name, $service, $imei, $code, $orderDt, $notes == '' ? '-' : $notes, $orderNo);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	return $emailMsg.'<br /><br />';
   }
   function sendSuccessIMEIOrderEmail($email, $altEmail, $subject, $sendCopy, $contents, $objDBCD14)
   {
   	$arr = getEmailDetails($objDBCD14);
   	$placeholders  = array("#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#");
   	$replacedData = array(stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   	if($altEmail != '')
   		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   }
   function sendRejectedIMEIOrderEmail($email, $altEmail, $subject, $sendCopy, $contents, $objDBCD14)
   {
   	$arr = getEmailDetails($objDBCD14);
   	$placeholders  = array("#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#");
   	$replacedData = array(stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   	if($altEmail != '')
   		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   }
   function newIMEIOrderEmail($email, $customerName, $serviceName, $myIMEI, $ip, $creditsDeducted, $finalCredits, $orderDt, $serviceId, $altEmail, $objDBCD14, $bccEmails = '', $notes = '')
   {
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(4, $objDBCD14);
   			
   	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#CREDITS_DEDUCTED#", "#FINAL_CREDITS#", "#ORDER_DATE#", "#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#TRACK_ORDER_PAGE#", "#NOTES#");
   	$replacedData = array($customerName, $serviceName, $myIMEI, $creditsDeducted, $finalCredits, $orderDt, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '<a href="http://'.$arr[3].'/trackorder.php" target="_blank">here</a>', $notes == '' ? '-' : $notes);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '', $bccEmails);
   	if($altEmail != '')
   		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);		
   }
   function successfulIMEIOrderEmail($email, $name, $service, $imei, $code, $orderDt, $serviceId, $altEmail, $objDBCD14, $credits, $userId, $notes = '', $orderNo = '')
   {
   	if(sendOrderEmail('SendSuccessIMEIOrderEmail', $objDBCD14))
   	{
   		$arr = getEmailDetails($objDBCD14);
   		list($subject, $contents, $sendCopy) = getEmailContents(7, $objDBCD14);
   		$creditsLeft = 	getUserCredits($userId, $objDBCD14);
   		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", 
   		'#NOTES#', '#ORDER_NO#', "#CREDITS#", "#CREDITS_LEFT#");
   		$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits, $creditsLeft);
   		$emailMsg = str_replace($placeholders, $replacedData, $contents);
   		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   		if($altEmail != '')
   			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   	}
   }
   function resubmittedIMEIOrderEmail($email, $name, $service, $imei, $orderDt, $altEmail, $objDBCD14, $notes = '')
   {
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(24, $objDBCD14);
   	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", '#NOTES#');
   	$replacedData = array($name, $service, $imei, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   	if($altEmail != '')
   		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   }
   
   function rejectedIMEIOrderEmail($email, $name, $service, $imei, $code, $orderDt, $serviceId, $altEmail, $creditsReturned, $creditsLeft, $objDBCD14, $notes='', $orderNo = '')
   {
   	if(sendOrderEmail('SendFailureIMEIOrderEmail', $objDBCD14))
   	{
   		$arr = getEmailDetails($objDBCD14);
   		$row = $objDBCD14->queryUniqueObject("SELECT CancelTplSubject, CancelTplBody, SendRejectCopyToAdmin FROM tbl_gf_packages WHERE PackageId = '$serviceId' AND CancelledTplType = '1'");
   		if (isset($row->CancelTplSubject) && $row->CancelTplSubject != '')
   		{
   			$subject = stripslashes($row->CancelTplSubject);
   			$contents = stripslashes($row->CancelTplBody);
   			$sendCopy = $row->SendRejectCopyToAdmin;
   		}
   		else
   		{
   			list($subject, $contents, $sendCopy) = getEmailContents(13, $objDBCD14);
   		}
   				
   		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", "#CREDITS_LEFT#", '#NOTES#', '#ORDER_NO#');
   		$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $creditsLeft, $notes == '' ? '-' : $notes, $orderNo);
   		$emailMsg = str_replace($placeholders, $replacedData, $contents);
   		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   		if($altEmail != '')
   			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);		
   	}
   }
   function newFileOrderEmail($email, $name, $service, $myIMEI, $ip, $creditsDeducted, $finalCredits, $orderDt, $serviceId, $altEmail, $hash, $objDBCD14, $bccEmails = '', $notes = '')
   {
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(5, $objDBCD14);
   			
   	$placeholders  = array("#USER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#CREDITS_DEDUCTED#", "#FINAL_CREDITS#", "#ORDER_DATE#", "#IP#", 
   			"#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#TRACK_ORDER_PAGE#", "#HASH#", "#NOTES#");
   	$replacedData = array($name, $service, $myIMEI, $creditsDeducted, $finalCredits, $orderDt, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '<a href="http://'.$arr[3].'/trackorder.php" target="_blank">here</a>', $hash, $notes == '' ? '-' : $notes);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '', $email, $bccEmails);
   	if($altEmail != '')
   		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   }
   function successfulFileOrderEmail($email, $name, $service, $imei, $code, $orderDt, $serviceId, $altEmail, $objDBCD14, $credits, $userId, $notes = '', $orderNo = '')
   {
   	if(sendOrderEmail('SendSuccessFileOrderEmail', $objDBCD14))
   	{
   		$arr = getEmailDetails($objDBCD14);
   		list($subject, $contents, $sendCopy) = getEmailContents(8, $objDBCD14);
   
   		$creditsLeft = 	getUserCredits($userId, $objDBCD14);
   		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", '#NOTES#', '#ORDER_NO#', "#CREDITS#", "#CREDITS_LEFT#");
   		$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits, $creditsLeft);
   		$emailMsg = str_replace($placeholders, $replacedData, $contents);
   		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   		if($altEmail != '')
   			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   	}
   }
   function rejectedFileOrderEmail($email, $name, $service, $imei, $code, $orderDt, $serviceId, $altEmail, $creditsReturned, $creditsLeft, $objDBCD14, $notes='', $orderNo = '')
   {
   	if(sendOrderEmail('SendFailureFileOrderEmail', $objDBCD14))
   	{
   		$arr = getEmailDetails($objDBCD14);
   		$row = $objDBCD14->queryUniqueObject("SELECT CancelTplSubject, CancelTplBody, SendRejectCopyToAdmin FROM tbl_gf_packages WHERE PackageId = '$serviceId' AND CancelledTplType = '1'");
   		if (isset($row->CancelTplSubject) && $row->CancelTplSubject != '')
   		{
   			$subject = stripslashes($row->CancelTplSubject);
   			$contents = stripslashes($row->CancelTplBody);
   			$sendCopy = $row->SendRejectCopyToAdmin;
   		}
   		else
   		{
   			list($subject, $contents, $sendCopy) = getEmailContents(14, $objDBCD14);
   		}
   		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", "#CREDITS_LEFT#", '#NOTES#', '#ORDER_NO#');
   		$replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $creditsLeft, $notes == '' ? '-' : $notes, $orderNo);
   		$emailMsg = str_replace($placeholders, $replacedData, $contents);
   		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   		if($altEmail != '')
   			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   	}
   }
   
   function newServerOrderEmail($email, $name, $service, $orderData, $ip, $creditsDeducted, $finalCredits, $orderDt, $serviceId, $altEmail, $serial, $objDBCD14, $bccEmails = '', $notes = '')
   {
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(6, $objDBCD14);
   			
   	$placeholders  = array("#CUSTOMER_NAME#", "#USER_NAME#", "#SERVICE_NAME#", "#ORDER_DATA#", "#CREDITS_DEDUCTED#", "#FINAL_CREDITS#", "#ORDER_DATE#", 
   			"#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#TRACK_ORDER_PAGE#", "#SERIAL_NO#", "#NOTES#");
   	$replacedData = array($name, $name, $service, $orderData, $creditsDeducted, $finalCredits, $orderDt, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '<a href="http://'.$arr[3].'/trackorder.php" target="_blank">here</a>', $serial, $notes == '' ? '-' : $notes);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '', $email, $bccEmails);
   	if($altEmail != '')
   		sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   }
   function successfulServerOrderEmail($email, $name, $service, $code, $orderDt, $serviceId, $altEmail, $objDBCD14, $credits, $userId, $details, $notes = '', $orderNo = '')
   {
   	if(sendOrderEmail('SendSuccessSrvrOrderEmail', $objDBCD14))
   	{
   		$arr = getEmailDetails($objDBCD14);
   		list($subject, $contents, $sendCopy) = getEmailContents(9, $objDBCD14);
   		$creditsLeft = 	getUserCredits($userId, $objDBCD14);
   		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", '#NOTES#', '#ORDER_NO#', "#CREDITS#", "#CREDITS_LEFT#", "#ORDER_DETAILS#");
   		$replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits, $creditsLeft, $details);
   		$emailMsg = str_replace($placeholders, $replacedData, $contents);
   		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   		if($altEmail != '')
   			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   	}
   }
   function rejectedServerOrderEmail($email, $name, $service, $code, $orderDt, $serviceId, $altEmail, $creditsReturned, $creditsLeft, $objDBCD14, $orderData, $notes = '', $orderNo = '')
   {
   	if(sendOrderEmail('SendFailureSrvrOrderEmail', $objDBCD14))
   	{
   		$arr = getEmailDetails($objDBCD14);
   		$row = $objDBCD14->queryUniqueObject("SELECT CancelTplSubject, CancelTplBody, SendRejectCopyToAdmin FROM tbl_gf_log_packages WHERE LogPackageId = '$serviceId' AND CancelledTplType = '1'");
   		if (isset($row->CancelTplSubject) && $row->CancelTplSubject != '')
   		{
   			$subject = stripslashes($row->CancelTplSubject);
   			$contents = stripslashes($row->CancelTplBody);
   			$sendCopy = $row->SendRejectCopyToAdmin;
   		}
   		else
   		{
   			list($subject, $contents, $sendCopy) = getEmailContents(15, $objDBCD14);
   		}
   		$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", "#CREDITS_LEFT#", '#NOTES#', '#ORDER_NO#', "#ORDER_DETAILS#");
   		$replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $creditsLeft, $notes == '' ? '-' : $notes, $orderNo, $orderData);
   		$emailMsg = str_replace($placeholders, $replacedData, $contents);
   		sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   		if($altEmail != '')
   			sendMail($objDBCD14, $altEmail, $arr[0], $arr[1], $subject, $emailMsg);
   	}
   }
   function frgtPwdEmail($email, $name, $password, $objDBCD14)
   {
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(3, $objDBCD14);		
   	$placeholders  = array("#CUSTOMER_NAME#", "#PASSWORD#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#");
   	$replacedData = array($name, $password, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   
   function ResetPwdEmail($email, $name, $password, $objDBCD14)
   {
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(3, $objDBCD14);		
   	$placeholders  = array("#CUSTOMER_NAME#", "#PASSWORD#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#");
   	$replacedData = array($name, $password, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	$subject = 'Reset Password';
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function ticketDetailsEmail($tcktId, $type, $objDBCD14)
   {
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(20, $objDBCD14);
   	$welcomeMsg = '';
   	list($userName, $userEmail,	$subj, $tcktNo, $category, $priority, $department, $status, $date, $ip, $msg, $deptEmail, $name) = getTicketDetails($tcktId, $objDBCD14);
   	
   	if($type == '0')
   	{
   		$subject = "New Ticket Created - [#$tcktNo]";
       	$welcomeMsg = '<p style="background: #d9edf7; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New ticket [#'.$tcktNo.'] has been created.</p>';
   	}
   	else if($type == '1')
   	{
   		$subject = "New reply for the Ticket - [#$tcktNo]";
       	$welcomeMsg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New reply for the ticket [#'.$tcktNo.']</p>';
   	}
   	else if($type == '2')
   	{
   		$subject = "New reply for the Ticket - [#$tcktNo]";
       	$welcomeMsg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New reply for the ticket [#'.$tcktNo.']</p>';
   	}
   
   	$placeholders  = array("#WELCOME_NOTE#", "#USER_NAME#", "#NAME#", "#TICKET_NO#", "#SUBJECT#", "#CATEGORY#", "#PRIORITY#", "#DEPARTMENT#", "#STATUS#", "#TICKET_DATE#", "#IP#", "#TICKET_MSG#");
   	
   	$replacedData = array($welcomeMsg, $userName, $userName, $tcktNo, $subj, $category, $priority, $department, $status, $date, $ip, $msg);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	if($type == '1')
   		$deptEmail = '';
   	if($type == '2')
   	{
   		$placeholders  = array("#WELCOME_NOTE#", "#USER_NAME#", "#NAME#", "#TICKET_NO#", "#SUBJECT#", "#CATEGORY#", "#PRIORITY#", "#DEPARTMENT#", "#STATUS#", "#TICKET_DATE#", "#IP#", "#TICKET_MSG#");
   		
   		$replacedData = array($welcomeMsg, 'Admin', $userName, $tcktNo, $subj, $category, $priority, $department, $status, $date, $ip, $msg);
   		$emailMsg = str_replace($placeholders, $replacedData, $contents);
   		sendMail($objDBCD14, $deptEmail, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   	}
   	else
   	{
   		sendMail($objDBCD14, $userEmail, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   		$placeholders  = array("#WELCOME_NOTE#", "#USER_NAME#", "#NAME#", "#TICKET_NO#", "#SUBJECT#", "#CATEGORY#", "#PRIORITY#", "#DEPARTMENT#", "#STATUS#", "#TICKET_DATE#", "#IP#", "#TICKET_MSG#");
   		$replacedData = array($welcomeMsg, 'Admin', $userName, $tcktNo, $subj, $category, $priority, $department, $status, $date, $ip, $msg);
   		$emailMsg = str_replace($placeholders, $replacedData, $contents);
   		sendMail($objDBCD14, $deptEmail, $arr[0], $arr[1], $subject, $emailMsg);
   	}
	
	telegramInformToAdmin($objDBCD14,6,$tcktId);
   }
   function answeredTicketEmail($email, $message, $tcktNo, $tcktId, $subject, $deptId, $objDBCD14)
   {
   	$arr = getEmailDetails($objDBCD14);
   	$subject = "[#$tcktNo] $subject";
   	$emailMsg = "$message<br /><br />======================================================================<br /><br />
   Ticket No.: $tcktNo<br /><br />
   Subject: $subject<br /><br />
   Status: Answered<br /><br />".
   '<a href="http://'.$arr[3].'/viewticket.php?tkn1='.urlsafe_b64encode($tcktId).'">http://'.$arr[3].'/viewticket.php?tkn1='.urlsafe_b64encode($tcktId).'</a>'."<br /><br />
   ======================================================================<br /><br />
   ";
   	$deptEmail = getDepartmentEmail($deptId, $objDBCD14);
   //	if($deptEmail == '')
   //		$deptEmail = $arr[1];
   	sendGeneralEmail($email, $arr[0], $arr[1], 'Customer', $subject, '', $emailMsg, $objDBCD14, $deptEmail);
   }
   function customerRepliedTicketEmail($department, $subject, $message, $deptId, $objDBCD14)
   {
   	$arr = getEmailDetails($objDBCD14);
   	$subject = "Customer Replied for Ticket [#$tcktNo] $subject";
   	$deptEmail = getDepartmentEmail($deptId, $objDBCD14);
   	if($deptEmail == '')
   		$deptEmail = $arr[1];
   	sendGeneralEmail($deptEmail, $arr[0], $arr[1], 'Admin', $subject, '', $message, $objDBCD14);
   }
   function apiKeyGnrtnEmail($email, $name, $apiKey, $objDBCD14)
   {
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(16, $objDBCD14);
   	$placeholders  = array("#CUSTOMER_NAME#", "#API_KEY#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#API_DOWNLOAD_LINK#");
   	$replacedData = array($name, $apiKey, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '<a href="http://'.$arr[3].'/api.rar">here</a>');
   	$subject = str_replace($placeholders, $replacedData, $subject);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function transferCreditsEmailToAdmin($email, $name, $credits, $currCredits, $dt, $type, $objDBCD14,$fee,$sender,$reciever,$feePerson){
		$fee = $fee; 
		$arr = getEmailDetails($objDBCD14);
		list($subject, $contents, $sendCopy) = getEmailContents(40, $objDBCD14);
				
		$placeholders  = array("#CUSTOMER_NAME#", "#CREDITS#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CURRENT_CREDITS#", "#CREDITS_UPDATED_DATE#", "#ADDED_REBATED#","#SENDER#","#RECIEVER#","#FEE#","#FEEUSER#");
		$replacedData = array($name, $credits, stripslashes($arr[2]), '<a href="mailto:'.$arr[5].'">'.$arr[5].'</a>', $currCredits, $dt, $type,$sender,$reciever,$fee,$feePerson);
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function transferCreditsEmail($email, $name, $credits, $currCredits, $dt, $type, $objDBCD14,$fee,$sender,$reciever)
   {
	$fee = $fee.'%';   
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(41, $objDBCD14);
   			
   	$placeholders  = array("#CUSTOMER_NAME#", "#CREDITS#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CURRENT_CREDITS#", "#CREDITS_UPDATED_DATE#", "#ADDED_REBATED#","#SENDER#","#RECIEVER#","#FEE#");
   	$replacedData = array($name, $credits, stripslashes($arr[2]), '<a href="mailto:'.$arr[5].'">'.$arr[5].'</a>', $currCredits, $dt, $type,$sender,$reciever,$fee);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function updateCreditsEmail($email, $name, $credits, $currCredits, $dt, $type, $objDBCD14)
   {
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(10, $objDBCD14);
   			
   	$placeholders  = array("#CUSTOMER_NAME#", "#CREDITS#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CURRENT_CREDITS#", "#CREDITS_UPDATED_DATE#", "#ADDED_REBATED#");
   	$replacedData = array($name, $credits, stripslashes($arr[2]), '<a href="mailto:'.$arr[5].'">'.$arr[5].'</a>', $currCredits, $dt, $type);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   
   function unpaidInvoiceEmail($email, $name, $credits, $currCredits, $invoiceId, $fee, $objDBCD14,$msg='',$sendAdminEmail='')
   {
    
	$rowTransaction = $objDBCD14->queryUniqueObject("SELECT CreatedAt,CustomerId FROM `tbl_gf_order_payments` WHERE `OrderPaymentId` = '$invoiceId'");
	$date = date('d M Y H:i a',strtotime($rowTransaction->CreatedAt)); 
	
	$messageBot = $msg;
	sendBotMessage($rowTransaction->CustomerId,$messageBot,$objDBCD14);
			
   	$arr = getEmailDetails($objDBCD14);
   	list($subject, $contents, $sendCopy) = getEmailContents(42, $objDBCD14);
   	
   	$placeholders  = array("#CUSTOMER_NAME#", "#CREDITS#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CURRENT_CREDITS#", "#CREDITS_UPDATED_DATE#", "#ADDED_REBATED#","#INVOICEID#","#FEE#","#MSG#","#DATE#");
   	$replacedData = array($name, $credits, stripslashes($arr[2]), '<a href="mailto:'.$arr[5].'">'.$arr[5].'</a>', $currCredits,'','', $invoiceId, $fee,$msg,$date);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendAdminEmail == '1' ? $arr[4] : '');
   }
   function invoiceEmail($email, $name, $invoiceNo, $credits, $amount, $currency, $currDt, $paymentMethod, $objDBCD14, $invType=0, $BACKEND_FOLDER='', $userName='', $customMsg='',$fee='0',$transactionId='',$sendCopy='',$sendCopy2='',$amountCnvtAED='',$responseRakPayment='',$isMismatch='',$flat=0,$vat=0,$discount='',$discountReason='')
   {
    
	$merchantEmail = '';
	$raddarFee = 0;
	
	$rowTransaction = $objDBCD14->queryUniqueObject("SELECT * FROM `tbl_gf_order_payments` WHERE `TransactionId` = '$transactionId'");
	if(isset($rowTransaction->Email)){

		$merchantEmail = $rowTransaction->Email;
		$raddarFee = $rowTransaction->RadarFee;
	
		$customerIdInvoice = $rowTransaction->CustomerId;
	
		$rowCustomerTransaction = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName , Phone, UserName, SecretAPIKey, SecretAPIKeyURL, IPNURL FROM tbl_gf_customers WHERE CustomerId = '$customerIdInvoice'");
		
		$registerCustomerName = '';
		$registerCustomerPhNo = '';
		$payerName = '';
		// Replace name with Shipping name if invoice have any shipping name then it will be used else the name we pass in parameter.
		if(isset($rowCustomerTransaction->UserName)){
			$registerCustomerName = $rowCustomerTransaction->FirstName . ' ' . $rowCustomerTransaction->LastName;
		}
		if(isset($rowTransaction->ShippingFName)){
			$payerName = $rowTransaction->ShippingFName;
		}
		if(isset($rowCustomerTransaction->Phone)){
			$registerCustomerPhNo = $rowCustomerTransaction->Phone;
		}
	}
	
   	$lnk = '';
   	$unRow = '';
   	$msg = '';
   	$arr = getEmailDetails($objDBCD14);
	list($subject, $contents, $sendCopy) = getEmailContents(11, $objDBCD14);
	
	//Check if transaction have any Unlock ID it means its from other website then add that website name in email template. the link of web is in customers table to which invoice is Sent.
	$typeHtml = '';
	
	if(isset($rowTransaction->UnlockInvoiceId) && $rowTransaction->UnlockInvoiceId > 0){
		
		$unlockInvoiceId = $rowTransaction->UnlockInvoiceId;
		$unRow .= '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				   <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Web URL:</p>
			</td>
			<td valign="top" align="left">
				<span style="background: #dff0d8; width: 100%; font-weight: 600; padding: 5px 15px; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$rowCustomerTransaction->SecretAPIKeyURL.'</span>
			</td>
		</tr>';	

		
		$unRow .= '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				   <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Other Web ID:</p>
			</td>
			<td valign="top" align="left">
				<span style="background: #dff0d8; width: 100%; font-weight: 600; padding: 5px 15px; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$unlockInvoiceId.'</span>
			</td>
		</tr>';		
	}
	if(isset($rowTransaction->PayFromLink) && $rowTransaction->PayFromLink == 1){	
		
		$unRow .= '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				   <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Type:</p>
			</td>
			<td valign="top" align="left">
				<span style="background: #dff0d8; width: 100%; font-weight: 600; padding: 5px 15px;  margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">Payment From Link</span>
			</td>
		</tr>';
	}
   	if(isset($registerCustomerName) && $registerCustomerName != '')
   	{
   		$unRow .= '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
                       <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Registered Customer:</p>
   				</td>
   				<td valign="top" align="left">
   					<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$registerCustomerName.'</p>
   				</td>
   			</tr>';
   	}
   	if(isset($payerName) && $payerName != '')
   	{
   		$unRow .= '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				   <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Payer Name:</p>
			</td>
			<td valign="top" align="left">
				<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$payerName.'</p>
			</td>
		</tr>';
			
   	}
   	if(isset($rowTransaction->PayerEmail) && $rowTransaction->PayerEmail != '')
   	{
   		$unRow .= '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				   <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Payer Email:</p>
			</td>
			<td valign="top" align="left">
				<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$rowTransaction->PayerEmail.'</p>
			</td>
		</tr>';
			
   	}
   	if($transactionId != '')
   	{
   		$unRow .= '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
                       <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Transaction Id:</p>
   				</td>
   				<td valign="top" align="left">
   					<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$transactionId.'</p>
   				</td>
   			</tr>';
   	}

   	if($BACKEND_FOLDER != '')
   	{
   		if($invType == '7')
   		{
   			$lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a class="linkReplace" href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'rinvoice.php?id='.$invoiceNo.'" style="color: #08a2f8" target="_blank">here</a> to update invoice.</p>';
   		}
   		else if($invType == '8')
   		{
   			$lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a class="linkReplace" href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'einvoice.php?id='.$invoiceNo.'" style="color: #08a2f8" target="_blank">here</a> to update invoice.</p>';
   		}
   		else
   		{
   			$lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a class="linkReplace" href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'einvoice.php?id='.$invoiceNo.'" style="color: #08a2f8" target="_blank">here</a> to update his credits.</p>';
   		}
   		
   	}
   	if($invType == '0')
   	{
   		$msg = '<p style="background: #d9edf7; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New invoice has been added for invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>.</p>';
   	}
   	else if($invType == '1') //PAID
   	{
   		$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been added successfully for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>.</p>';
   		$subject = 'Payment successfully added for Invoice # '.$invoiceNo;
   	}
   	else if($invType == '2') // UNPAID
   	{
   		$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Unpaid [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
   		$subject = "Unpaid [Manually process Invoice # $invoiceNo]";
   	}
   	else if($invType == '3')
   	{
   		$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been received for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span></p>';
   		$subject = "Payment received for Invoice # $invoiceNo";
   	}
   	else if($invType == '4')
   	{
   		$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Your Payment is Over Due for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
   		$subject = "Payment Over Due Reminder for Invoice # $invoiceNo";
   	}
   	else if($invType == '5') // REVIEW
   	{
   		$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Review [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
   		$subject = "Review [Manually process Invoice # $invoiceNo]";
   	}
   	else if($invType == '6') // CUSTOM MESSAGE
   	{
   		$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">'.$customMsg.'</p>';
   		//$subject = strip_tags($customMsg);
   		$subject = "Invoice # $invoiceNo - Your Credits have been updated!";
   	}
   	else if($invType == '7') // RETAIL
   	{
   		$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been received for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span></p>';
   		$subject = "Payment received for Invoice # $invoiceNo";
   	}
   	else if($invType == '8') // E-Com REVIEW
   	{
   		$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Review [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
   		$subject = "Review [Manually process Invoice # $invoiceNo]";
   	}
   	else if($invType == '9') // Order Completed
   	{
   		$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Order Completed Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span></p>';
   		$subject = "Order Completed for Invoice # $invoiceNo";
   	}
   	if($isMismatch == 1){
		$subject = "Mismatch Amount # $invoiceNo";
	}
	
	/* 
	if($paymentMethod != 'Paytabs')
       	$fee = $amount - ($credits + $vat + $flat); 
	*/
	
   	/* 
	if($paymentMethod == 'Mass PayPal')
   		$fee = '-'; 
	*/
	
	
	/* if($vat != '' || $flat != ''){
		$fee = $fee . '<span class="flatAndVat" style="color: #9a9797;font-weight: 600;"> ('. $vat .' + '.$flat.') </span>';
	} */
	
	$fee = $fee + $vat + $raddarFee;
	$currency	= '$';
   	$placeholders  = array("#CUSTOMER_NAME#", "#INVOICE_NO#", "#INVOICE_AMOUNT#", "#CURRENCY#", "#AMOUNT_PAID#", "#FEE#", "#NET_AMOUNT#", "#INVOICE_DATE#", "#PAYMENT_METHOD#", "#INVOICE_LINK#", "#INTRO_MSG#", "#USER_NAME#","#AEDPAYMENT#","#RESPONSEPAYMENT#","#VAT#","#FLAT#","#DISCOUNT#","#DISCOUNTREASON#");
   	$replacedData = array($name, $invoiceNo, $credits, $currency, $amount, $fee, $amount, $currDt, $paymentMethod, $lnk, $msg, $unRow,$amountCnvtAED,$responseRakPayment,$vat,$flat,$discount,$discountReason);
   	$subject = str_replace($placeholders, $replacedData, $subject);
   	
	
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	$emailMsg = str_replace("https://shopvseven.futuelink.com/https://shopvseven.futuelink.com", "https://shopvseven.futuelink.com/", $emailMsg);
	
	$emailMsg = str_replace("https://shop.futuelink.com/https://shop.futuelink.com", "https://shop.futuelink.com/", $emailMsg);
   
	// Send Bot Message
	if(isset($rowTransaction->IsPckgPurchase) && $rowTransaction->IsPckgPurchase == 0){
		
		$botHtml = '';
		$botHtml .= 'Amount: ' . $rowTransaction->OrderPrice . ' USD ' . PHP_EOL;
		$botHtml .= 'Name: ' . $rowTransaction->ShippingFName . PHP_EOL;
		$botHtml .= 'Email: ' . $rowTransaction->ShippingEmail . PHP_EOL;
		$botHtml .= 'Address: ' . $rowTransaction->ShippingAddress . PHP_EOL;
		$botHtml .= 'Country: ' . $rowTransaction->ShippingCountry .', ' . $rowTransaction->ShippingCity . PHP_EOL;
		
		$messageBot = $subject . PHP_EOL . PHP_EOL . 'Details: ' . PHP_EOL . $botHtml;
		sendBotMessage($customerIdInvoice,$messageBot,$objDBCD14);
		
		//$mobTest = 'Hi '.$name.', New order #'.$invoiceNo.' has been placed.';
		
		$mobTest = 'Hi '.$registerCustomerName.', Invoice #'.$invoiceNo.' amount $'.$amount.', Payment has been receive.';
		
		$rowSettings = $objDBCD14->queryUniqueObject('SELECT MobNewPayment,WaNewPayment FROM tbl_gf_email_settings WHERE Id = 1');
		if($registerCustomerPhNo){
			
			if($rowSettings->WaNewPayment == 1){
				sendTwilioWhatsAppMessage($registerCustomerPhNo,$mobTest);
			}
			if($rowSettings->MobNewPayment == 1){
				sendTwilioMobileMessage($registerCustomerPhNo,$mobTest);
			}
		}
		
	}
	
	// Send Telegram to Admins
	if(isset($rowTransaction->Email) && ($rowTransaction->UnlockInvoiceId > 0 || $rowTransaction->PayFromLink == 1)){
		telegramInformToAdmin($objDBCD14,1,$invoiceNo);
	}
	
	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $sendCopy2 == '1' ? $arr[4] : '', '');
	
	if($merchantEmail){
		
		$emailMsg = str_replace('Admin',$merchantEmail,$emailMsg);
		$emailMsg = str_replace('update his credits','check invoice',$emailMsg);
		$invMerchantLink = '<a href="'.$arr[3].'/invoice.php?id='.$invoiceNo.'">here</a>';
		$emailMsg = preg_replace('#<a class=".*?linkReplace.*?">(.*?)</a>#', $invMerchantLink, $emailMsg);
		
		sendMail($objDBCD14, $merchantEmail, $arr[0], $arr[1], $subject, $emailMsg, $sendCopy2 == '1' ? $arr[4] : '', '');
	}
   	//sendMail($objDBCD14, 'ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $subject, $emailMsg, $sendCopy2 == '1' ? $arr[4] : '', '');
   }
   
   function saveEmailLog($userId, $title, $text, $objDBCD14)
   {
   	/*
   	$dtTm = setDtTmWRTYourCountry($objDBCD14);
   	$objDBCD14->execute("INSERT INTO tbl_email_log (UserId, DtTm, Title, EmailText) VALUES 
   				('$userId', '$dtTm', '".addslashes($title)."', '".addslashes($text)."')");*/
   }
   
   function IPNTEST($paymentId,$email,$objDBCD14,$response = '')
   {
	   $arr = getEmailDetails($objDBCD14);
	   
	   $emailMsg = '';
	   $emailMsg .= ' Payment ID = ' . $paymentId;
	   $emailMsg .= '<br> <br> <br> Array Ed3 = ' . print_r($response, true );
	   
	   $subject = 'IPN hit' . $paymentId;
	   $sendCopy2 = 1;
	   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $sendCopy2 == '1' ? $arr[4] : '', '');
   }
   
   function CRONTEST($email,$objDBCD14,$ids = '')
   {
	   $arr = getEmailDetails($objDBCD14);
	   
	   $emailMsg = '';
	   $emailMsg .= ' IDs = ' . $ids;
	  
	   $subject = 'Rak Cronjob';
	   $sendCopy2 = 0;
	   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $sendCopy2 == '1' ? $arr[4] : '', '');
   }
   
   function debugInfo($email,$objDBCD14,$details = '')
   {
	   $arr = getEmailDetails($objDBCD14);
	   
	   $emailMsg = '';
	   $emailMsg .= ' Details = ' . $details;
	  
	   $subject = 'Invoice Details';
	   $sendCopy2 = 0;
	   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $sendCopy2 == '1' ? $arr[4] : '', '');
   }
   function debuggingTransaction($email, $paymentId="", $autoPayment='',$transactionId='',$resultFinal='',$statusFinal='',$objDBCD14,$type='',$edArray = '',$ed3Array = '')
   {
	   $arr = getEmailDetails($objDBCD14);
	   
	   $emailMsg = '';
	   $emailMsg .= ' Payment ID = ' . $paymentId;
	   $emailMsg .= '<br> Auto Payment = ' . $autoPayment;
	   $emailMsg .= '<br> Transaction ID = ' . $transactionId;
	   $emailMsg .= '<br> Result = ' . $resultFinal;
	   $emailMsg .= '<br> Status = ' . $statusFinal;
	   $emailMsg .= '<br> Type = ' .print_r($edArray, true );;
	   $emailMsg .= '<br> <br> <br> Array Ed = ' . $type;
	   $emailMsg .= '<br> <br> <br> Array Ed3 = ' . print_r($ed3Array, true );;
	   
	   $subject = 'Rakbank Response ' . $paymentId;
	   $sendCopy2 = 1;
	   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $sendCopy2 == '1' ? $arr[4] : '', '');
   }

   function failurePaymentEmailToAdmin($email, $paymentId="", $reason = '',$objDBCD14)
    {
	   $arr = getEmailDetails($objDBCD14);
	   
	   //$emailMsg = '';
	   //$emailMsg .= 'Invoice ID = ' . $paymentId . '<br/>';
	   //$emailMsg .= 'Reason = ' . $reason;
	    
		if($paymentId){
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET IsSkip = '1' WHERE OrderPaymentId = '$paymentId'");
		}
	   
	   $row = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName, OrderPaymentId, Email,OrderPrice, A.Fee,CustomerId, Amount, B.PaymentMethod AS PaymentMode, Amount, PaymentStatus, PayerEmail, TransactionId, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate,  Currency, ByAdmin,  PaymentMethodId FROM tbl_gf_order_payments A LEFT JOIN  tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) WHERE OrderPaymentId = '$paymentId'");
	   
	   $name = $row->FirstName . ' ' . $row->LastName;
	   list($subject, $contents, $sendCopy) = getEmailContents('54', $objDBCD14);
	   $placeholders  = array("#FIRST_NAME#","#COMPANY_NAME#","#INVOICE_NO#","#REASON#");
	   $replacedData = array($name,stripslashes($arr[2]),$paymentId,$reason);
	   
	   $subject = 'Review Payment For Invoice# ' . $paymentId;
	   
	   $subject = str_replace($placeholders, $replacedData, $subject);
	   $emailMsg = str_replace($placeholders, $replacedData, $contents);
	   
	   $emailMerchant = $row->Email;
	   
	   sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, $arr[4], '');
	   sendMail($objDBCD14, $emailMerchant, $arr[0], $arr[1], $subject, $emailMsg, '', '');
	   sendMail($objDBCD14, 'ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $subject, $emailMsg, '', '');
    }
   function failurePaymentMaxmindEmailToAdmin($paymentId="", $reason = '',$objDBCD14)
    {
	   $arr = getEmailDetails($objDBCD14);
	   
	   $row = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName, OrderPaymentId, Email,OrderPrice, A.Fee,CustomerId, Amount, B.PaymentMethod AS PaymentMode, Amount, PaymentStatus, PayerEmail, TransactionId, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate,  Currency, ByAdmin,  PaymentMethodId FROM tbl_gf_order_payments A LEFT JOIN  tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) WHERE OrderPaymentId = '$paymentId'");
	   
	   $name = $row->FirstName . ' ' . $row->LastName;
	   list($subject, $contents, $sendCopy) = getEmailContents('54', $objDBCD14);
	   $placeholders  = array("#FIRST_NAME#","#COMPANY_NAME#","#INVOICE_NO#","#REASON#");
	   $replacedData = array($name,stripslashes($arr[2]),$paymentId,$reason);
	   
	   $subject = 'Review Payment, Maxmind Fraud IP For Invoice# ' . $paymentId;
	  
	   $subject = str_replace($placeholders, $replacedData, $subject);
	   $emailMsg = str_replace($placeholders, $replacedData, $contents);
	   
	   $emailMerchant = $row->Email;
	   
	   //sendMail($objDBCD14, $emailMerchant, $arr[0], $name, $subject, $emailMsg, '', '');
	   sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, $arr[4], '');
	   sendMail($objDBCD14, 'ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $subject, $emailMsg, '', '');
    }
   
   function customInvoiceEmail($email, $name, $paymentId="", $objDBCD14,$BASE_URL='')
   {
	   $url = $BASE_URL.'shop/pay_invoice?f='.base64_encode($paymentId);
	   
		$btn = '<a style="font:bold; font-size: 12px; color:#fff; text-decoration:none; padding:8px 16px;background-color:#0097da;border-radius:4px" target="_blank" href='.$url.'>View Invoice</a>';
   
	   $arr = getEmailDetails($objDBCD14);
	   list($subject, $contents, $sendCopy) = getEmailContents('52', $objDBCD14);
	   $placeholders  = array("#URL#", "#FIRST_NAME#","#COMPANY_NAME#");
	   $replacedData = array($btn, $name,stripslashes($arr[2]));
	   $subject = str_replace($placeholders, $replacedData, $subject);
	   $emailMsg = str_replace($placeholders, $replacedData, $contents);
	   $sendCopy2 = 1;
	   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $sendCopy2 == '1' ? $arr[4] : '', '');
	   
   }
   
   function checkBlockWord($text = '',$objDBCD14 , $type = 0)
   {
	    //$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_blocked_cards WHERE CardNo LIKE '%".$cardNo."'");
		
		$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_blocked_words WHERE Type = '$type'");
		$textsInput = $textsDb = '';
		
		$response = 1;
		$textDbClean = str_replace(' ', '',$row->Text);
		$textsInput = explode(' ',$text);
		$textsDb = explode(',',$textDbClean);
		
		foreach($textsInput as $single){
			if (in_array(trim($single,' '), $textsDb)){	
				$response = $single;
			}
		}
		
		return $response;
		
   }
   function checkBlockedCards($cardNo = '',$objDBCD14)
   {
	    //$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_blocked_cards WHERE CardNo LIKE '%".$cardNo."'");
	    $row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_blocked_cards WHERE CardNo = '".$cardNo."'");
		if($row){
			return $row->Text;
		}
		else{
			return 1;
		}
   }
   function checkFraudEmail($payerEmail = '',$objDBCD14)
   {
	    $row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_fraud_emails WHERE Email = '".$payerEmail."' AND IsVerified = 0");
		if($row){
			return $row->Reason;
		}
		else{
			return 1;
		}
   }
   function doShopPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next)
   {
   	echo '<ul class="pagination paginationCustom">';
   	if($back < 0) {
   		echo '<li class="active"><a href="JavaScript:void(0);"><i class="fas fa-chevron-left"></i> </a></li>';
   	} else {
   		echo '<li><a href="'.$page_name.'?start='.$back.$txtlqry.'"><i class="fas fa-chevron-left"></i></a>';
   	}
   	$l = 1;
   	for($i = 0; $i < $totalRows; $i = $i+$limit)
   	{
   		if($i == $eu)
   			echo '<li class="active"><a href="JavaScript:void(0);">'.$l.'</a></li>';
   		else
   		{
   			echo '<li><a href="'.$page_name.'?start='.$i.$txtlqry.'">'.$l.'</a></li>';
   		}
   		if($l != 0)
   		{
   			if($l % 25 == 0)
   				echo '<br /><br />';
   		}
   		$l = $l+1;
   		if($i < $totalRows)
   			$pLast=$i;
   	}
   	if($thisp < $totalRows)
   	{
   		echo '<li><a href="'.$page_name.'?start='.$next.$txtlqry.'"><i class="fas fa-chevron-right"></i></a></li>';
   	}
   	else
   		echo '<li class="active"><a href="JavaScript:void(0);"><i class="fas fa-chevron-right"></i></a></li>';
   	echo '</ul>';
   	$r = $start + 1;
   	echo "<div><p><b>Showing $r - $next of $totalRows results</b></p></div>";
   }
   function doPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, $formSubmit = 0, $frmName = '')
   {
   	echo '<br /><br /><div class="paging">';
   	if($back < 0) {
   		echo '<span class="prn">&lt;&lt; </span>&nbsp;';
   	} else {
   		if($formSubmit == '0')
   			echo '<a href="'.$page_name.'?start='.$back.$txtlqry.'" class="prn" rel="nofollow">&lt;&lt; </a>&nbsp;';
   		else if($formSubmit == '1')
   		{ ?>
<a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $back; ?>;
   document.getElementById('<? echo $frmName; ?>').submit();">&lt; Previous</a>&nbsp;
<?
   }
   }
   $l = 1;
   for($i = 0; $i < $totalRows; $i = $i+$limit)
   {
   if($i == $eu)
   	echo '<span>'.$l.'</span>&nbsp;';
   else
   {
   	if($formSubmit == '0')
   		echo '<a href="'.$page_name.'?start='.$i.$txtlqry.'">'.$l.'</a>&nbsp;';
   	else if($formSubmit == '1')
   	{ ?>
<a href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $i; ?>;
   document.getElementById('<? echo $frmName; ?>').submit();"><? echo $l; ?></a>&nbsp;
<?
   }
   }
   if($l != 0)
   {
   if($l % 25 == 0)
   	echo '<br /><br />';
   }
   $l = $l+1;
   if($i < $totalRows)
   $pLast=$i;
   }
   if($thisp < $totalRows)
   {
   if($formSubmit == '0')
   echo '<a href="'.$page_name.'?start='.$next.$txtlqry.'" class="prn" rel="nofollow">&gt;&gt;</a>&nbsp;';
   else if($formSubmit == '1')
   { ?>
<a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $next; ?>;
   document.getElementById('<? echo $frmName; ?>').submit();">&gt;&gt;</a>&nbsp;
<?
   }
   }
   else
   echo '<span class="prn">&gt;&gt;</span>&nbsp;';
   echo '<p id="total_count">(Total '.$totalRows.' results)</p></div>';
   }
   function doPages_DropDown($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, $frmName = '')
   {
   $l = 1;
   $strOptions = '';
   $currPage = 0;
   for($i = 0; $i < $totalRows; $i = $i+$limit)
   {
   $selected = '';
   if($i == $eu)
   {
   	$selected = 'selected';
   	$currPage = $l;
   }
   $strOptions .= '<option '.$selected.' value="'.$i.'">'.$l.'</option>';
   $l = $l+1;
   }
   ?>
<br />
<div class="form-group" align="right">
   <label class="control-label">Page Number</label>
   <select id="pagingId" name="pagingId" onchange="document.getElementById('start').value = document.getElementById('pagingId').value;
      document.getElementById('<? echo $frmName; ?>').submit();" class="form-control" style="width:75px;">
   <? echo $strOptions; ?>
   </select>
   <span class="help-block">(Total <? echo $totalRows; ?> results)</span>
</div>
<?
   }
   function do_Pages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, $formSubmit = 0, $frmName = '')
   {
   	echo '<ul style="float:right;list-style:none;">';
   	if($back < 0) {
   		echo '<li style="float:left;"><a href="JavaScript:void(0);"><<</a></li>';
   	} else {
   		if($formSubmit == '0')
   			echo '<li style="float:left;"><a href="'.$page_name.'?start='.$back.$txtlqry.'" class="prn" rel="nofollow"><<</a></li>';
   		else if($formSubmit == '1')
   		{ ?>
<li style="float:left;"><a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $back; ?>;
   document.getElementById('<? echo $frmName; ?>').submit();"><<</a></li>
<?
   }
   }
   $l = 1;
   for($i = 0; $i < $totalRows; $i = $i+$limit)
   {
   if($i == $eu)
   	echo '<li style="float:left;"><a href="JavaScript:void(0);">'.$l.'</a></li>';
   else
   {
   	if($formSubmit == '0')
   		echo '<li style="float:left;"><a href="'.$page_name.'?start='.$i.$txtlqry.'">'.$l.'</a></li>';
   	else if($formSubmit == '1')
   	{ ?>
<li style="float:left;"><a href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $i; ?>;
   document.getElementById('<? echo $frmName; ?>').submit();"><? echo $l; ?></a></li>
<?
   }
   }
   if($l != 0)
   {
   if($l % 25 == 0)
   	echo '<br /><br />';
   }
   $l = $l+1;
   if($i < $totalRows)
   $pLast=$i;
   }
   if($thisp < $totalRows)
   {
   if($formSubmit == '0')
   echo '<li style="float:left;"><a href="'.$page_name.'?start='.$next.$txtlqry.'" class="prn" rel="nofollow">>></a></li>';
   else if($formSubmit == '1')
   { ?>
<li style="float:left;"><a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $next; ?>;
   document.getElementById('<? echo $frmName; ?>').submit();">>></a></li>
<?
   }
   }
   else
   echo '<li style="float:left;"><a href="JavaScript:void(0);">>></a></li>';
   if($totalRows > 0)
   echo '<br /><br /><div id="total_count"><b>(Total '.$totalRows.' results)<b></div>';
   echo '</ul>';
   }
   
   function do_Pages_CPanel($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next, $formSubmit = 0, $frmName = '')
   {
   if($back < 0) {
   echo '<li><a style="background-color:#124371;color:#FFF;" href="JavaScript:void(0);" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>';
   } else {
   if($formSubmit == '0')
   	echo '<li><a href="'.$page_name.'?start='.$back.$txtlqry.'" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>';
   else if($formSubmit == '1')
   { ?>
<li><a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $back; ?>;
   document.getElementById('<? echo $frmName; ?>').submit();"><<</a></li>
<?
   }
   }
   $l = 1;
   for($i = 0; $i < $totalRows; $i = $i+$limit)
   {
   if($i == $eu)
   	echo '<li><a style="background-color:#124371;color:#FFF;" href="JavaScript:void(0);">'.$l.'</a></li>';
   else
   {
   	if($formSubmit == '0')
   		echo '<li><a href="'.$page_name.'?start='.$i.$txtlqry.'">'.$l.'</a></li>';
   	else if($formSubmit == '1')
   	{ ?>
<li><a href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $i; ?>;
   document.getElementById('<? echo $frmName; ?>').submit();"><? echo $l; ?></a></li>
<?
   }
   }
   if($l != 0)
   {
   if($l % 25 == 0)
   	echo '<br /><br />';
   }
   $l = $l+1;
   if($i < $totalRows)
   $pLast=$i;
   }
   if($thisp < $totalRows)
   {
   if($formSubmit == '0')
   echo '<li><a href="'.$page_name.'?start='.$next.$txtlqry.'" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>';
   else if($formSubmit == '1')
   { ?>
<li><a class="prn" rel="nofollow" href="JavaScript:void(0);" onclick="document.getElementById('start').value = <? echo $next; ?>;
   document.getElementById('<? echo $frmName; ?>').submit();">>></a></li>
<?
   }
   }
   else
   echo '<li><a href="JavaScript:void(0);" style="background-color:#124371;color:#FFF;" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>';
   if($totalRows > 0)
   echo '<br /><br /><div style="color:#124371;"><b>(Total '.$totalRows.' results)</b></div>';
   }
   function numberOfDecimals($value)
   {
     if ((int)$value == $value)
     {
         return 0;
     }
     else if (! is_numeric($value))
     {
         // throw new Exception('numberOfDecimals: ' . $value . ' is not a number!');
         return false;
     }
     return strlen($value) - strrpos($value, '.') - 1;
   }
   function roundMe_2Digits($value)
   {
   if($value != '' && is_numeric($value))
   {
   return number_format($value, 2, '.', '');
   }
   else
   return '0.00';
   }
   function roundMe($value)
   {
   if($value != '' && is_numeric($value))
   {
   if(numberOfDecimals($value) <= 2)
   	return number_format($value, 2, '.', '');
   else if(numberOfDecimals($value) > 2)
   	return number_format($value, 3, '.', '');
   }
   else
   return '0.00';
   }
   function decodeHTML($str)
   {
   return htmlspecialchars_decode($str);
   }
   function getTicketBGColor($oStatusId)
   {
   $strBGColor = '';
   switch($oStatusId)
   {
   case '1';
   	$strBGColor = 'style="background-color:#FFFFC0; color:#000000;"';
   	break;
   case '2';
   	$strBGColor = 'style="background-color:#CCCCCC; color:#000000;"';
   	break;
   case '3';
   	$strBGColor = 'style="background-color:#FFCF7F; color:#000000;"';
   	break;
   case '4';
   	$strBGColor = 'style="background-color:#F35959; color:#FFFFFF;"';
   	break;
   }
   return $strBGColor;
   }
   function getOrderBGColor($oStatusId)
   {
   $strBGColor = '';
   switch($oStatusId)
   {
   case '1';
   	$strBGColor = 'style="background-color:#F0AD4E; color:#FFFFFF;"';
   	break;
   case '2';
   	$strBGColor = 'style="background-color:#1D943B; color:#FFFFFF;"';
   	break;
   case '3';
   	$strBGColor = 'style="background-color:#BB2413; color:#FFFFFF;"';
   	break;
   case '4';
   	$strBGColor = 'style="background-color:#F0AD4E; color:#FFFFFF;"';
   	break;
   }
   return $strBGColor;
   }
   function getStatusBGColor($oStatusId)
   {
   $strBGColor = '';
   switch($oStatusId)
   {
   case '1';
   	$strBGColor = 'blue';
   	break;
   case '2';
   	$strBGColor = 'green';
   	break;
   case '3';
   	$strBGColor = 'red';
   	break;
   case '4';
   	$strBGColor = 'orange';
   	break;
   }
   return $strBGColor;
   }
   function getPaymentBGColor($pStatusId)
   {
   $strBGColor = '';
   switch($pStatusId)
   {
   case '1';
   	$strBGColor = 'style="background-color:#BB2413; color:#FFFFFF; font-size:15px;"';
   	break;
   case '2';
   	$strBGColor = 'style="background-color:#1D943B; color:#FFFFFF; font-size:15px;"';
   	break;
   case '3';
   	$strBGColor = 'style="background-color:red; color:#FFFFFF; font-size:15px;"';
   	break;
   case '4';
   	$strBGColor = 'style="background-color:#F0AD4E; color:#FFFFFF; font-size:15px;"';
   	break;
   case '5';
   	$strBGColor = 'style="background-color:#4B8DF8; color:#FFFFFF; font-size:15px;"';
   	break;
   }
   return $strBGColor;
   }
   function xmltest($xml)
   {
   $arr = array();
   
   foreach($xml as $element)
   {
   $arr[$element->getName()]=array();
   foreach($element->attributes() as $key=>$value)
   {
   	$arr[$element->getName()][$key]=(string)$value;
   }
   foreach($element as $key=>$value)
   {
   	$arr[$element->getName()][$key]=array();		
   	if(!$value->children() && (!empty($value)))
   	{
   	$arr[$element->getName()][$key]=(string)$value;
   	} 
   }
   }
   return $arr;
   }
   function convertPostToArray()
   {
   static $post;
   if (!isset($post))
   {
   $pairs = explode("&", file_get_contents("php://input"));
   $post = array();
   foreach ($pairs as $pair)
   {
   	$x = explode("=", $pair);
   	$post[rawurldecode($x[0])] = rawurldecode($x[1]);
   }
   }
   return $post;
   }
   function imeiOrderRefunded($orderId, $objDBCD14)
   {
   $row = $objDBCD14->queryUniqueObject("SELECT Refunded FROM tbl_gf_codes WHERE CodeId = '$orderId'");		
   return $row->Refunded;
   }
   function fileOrderRefunded($orderId, $objDBCD14)
   {
   $row = $objDBCD14->queryUniqueObject("SELECT Refunded FROM tbl_gf_codes_slbf WHERE CodeId = '$orderId'");		
   return $row->Refunded;
   }
   function serverOrderRefunded($orderId, $objDBCD14)
   {
   $row = $objDBCD14->queryUniqueObject("SELECT Refunded FROM tbl_gf_log_requests WHERE LogRequestId = '$orderId'");		
   return $row->Refunded;
   }
   function refundIMEICredits($userId, $orderId, $imei, $packTitle, $currDtTm, $packageId, $amountToRefund, $byAdmin, $objDBCD14, $crypt = '', $comments = '')
   {
   if(!is_object($crypt))
   {
   require_once("include/php/crypt.php");
   $crypt = new crypt;
   }
   $crypt->crypt_key($userId);
   if($amountToRefund > 0)
   {
   $points = 0;
   $row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
   if (isset($row->Credits) && $row->Credits != '')
   	$points = $row->Credits;	
   
   $dec_points = $crypt->decrypt($points);
   $dec_points += $amountToRefund;
   $enc_points = $crypt->encrypt($dec_points);
   $objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
   $orderCustomData = getOrderCustomData($orderId, 0, $objDBCD14);
   $desc = 'Credits Refunded, IMEI Order Rejected for '.addslashes($packTitle);
   $objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amountToRefund', 
   		Description = '$desc', IMEINo = '".addslashes($orderCustomData)."', HistoryDtTm = '$currDtTm', 
   		CreditsLeft = '$enc_points', PackageId = '$packageId', Comments = '$comments', LogRequestId = '$orderId', OType = '0'");
   }
   return $dec_points;
   }
   function rebateIMEICredits($userId, $orderId, $imei, $packTitle, $currDtTm, $packageId, $amount, $byAdmin, $objDBCD14)
   {
   require_once("include/php/crypt.php");
   $crypt = new crypt;
   $crypt->crypt_key($userId);
   if($amount > 0)
   {
   $points = 0;
   $row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
   if (isset($row->Credits) && $row->Credits != '')
   	$points = $row->Credits;	
   
   $dec_points = $crypt->decrypt($points);
   $dec_points -= $amount;
   $enc_points = $crypt->encrypt($dec_points);
   $objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
   
   $orderCustomData = getOrderCustomData($orderId, 0, $objDBCD14);
   
   $objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amount', 
   		Description = 'Credits Rebated - IMEI Order for $packTitle', IMEINo = '".addslashes($orderCustomData)."', HistoryDtTm = '$currDtTm', 
   		CreditsLeft = '$enc_points', PackageId = '$packageId', LogRequestId = '$orderId', OType = '0'");
   }
   }
   
   function refundFileCredits($userId, $orderId, $imei, $packTitle, $currDtTm, $packageId, $amountToRefund, $byAdmin, $objDBCD14, $crypt = '', $comments = '')
   {
   if(!is_object($crypt))
   {
   require_once("include/php/crypt.php");
   $crypt = new crypt;
   }
   $crypt->crypt_key($userId);
   if($amountToRefund > 0)
   {
   $points = 0;
   $row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
   if (isset($row->Credits) && $row->Credits != '')
   	$points = $row->Credits;	
   
   $dec_points = $crypt->decrypt($points);
   $dec_points += $amountToRefund;
   $enc_points = $crypt->encrypt($dec_points);
   $objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
   $desc = 'Credits Refunded, File Order Rejected for '.addslashes($packTitle);
   $objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amountToRefund', 
   		Description = '$desc', IMEINo = '$imei', HistoryDtTm = '$currDtTm', LogRequestId = '$orderId', OType = '1', 
   		CreditsLeft = '$enc_points', PackageId = '$packageId', Comments = '$comments'");
   }
   return $dec_points;
   }
   function rebateFileCredits($userId, $orderId, $imei, $packTitle, $currDtTm, $packageId, $amount, $byAdmin, $objDBCD14)
   {
   require_once("include/php/crypt.php");
   $crypt = new crypt;
   $crypt->crypt_key($userId);
   if($amount > 0)
   {
   $points = 0;
   $row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
   if (isset($row->Credits) && $row->Credits != '')
   	$points = $row->Credits;	
   
   $dec_points = $crypt->decrypt($points);
   $dec_points -= $amount;
   $enc_points = $crypt->encrypt($dec_points);
   $objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
   
   $objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amount', 
   		Description = 'Credits Rebated - File Order for $packTitle', IMEINo = '$imei', HistoryDtTm = '$currDtTm', LogRequestId = '$orderId', OType = '1', 
   		CreditsLeft = '$enc_points', PackageId = '$packageId'");
   }
   }
   
   function refundServerCredits($userId, $orderId, $packTitle, $currDtTm, $amountToRefund, $byAdmin, $objDBCD14, $crypt = '', $comments = '')
   {
   if(!is_object($crypt))
   {
   require_once("include/php/crypt.php");
   $crypt = new crypt;
   }
   $crypt->crypt_key($userId);
   if($amountToRefund > 0)
   {
   $points = 0;
   $row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
   if (isset($row->Credits) && $row->Credits != '')
   	$points = $row->Credits;	
   
   $dec_points = $crypt->decrypt($points);
   $dec_points += $amountToRefund;
   $enc_points = $crypt->encrypt($dec_points);
   $objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
   $orderCustomData = getOrderCustomData($orderId, 2, $objDBCD14);
   $desc = 'Credits Refunded, Server Order Rejected for '.addslashes($packTitle);
   $objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amountToRefund', IMEINo = '$orderCustomData', 
   		Description = '$desc', HistoryDtTm = '$currDtTm', CreditsLeft = '$enc_points', OType = '2', 
   		LogRequestId = '$orderId', Comments = '$comments'");
   }
   return $dec_points;
   }
   function rebateServerCredits($userId, $orderId, $packTitle, $currDtTm, $amount, $byAdmin, $objDBCD14)
   {
   require_once("include/php/crypt.php");
   $crypt = new crypt;
   $crypt->crypt_key($userId);
   if($amount > 0)
   {
   $points = 0;
   $row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
   if (isset($row->Credits) && $row->Credits != '')
   	$points = $row->Credits;	
   
   $dec_points = $crypt->decrypt($points);
   $dec_points -= $amount;
   $enc_points = $crypt->encrypt($dec_points);
   $objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$enc_points' WHERE UserId = '$userId'");
   $orderCustomData = getOrderCustomData($orderId, 2, $objDBCD14);
   $objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = '$byAdmin', UserId = '$userId', Credits = '$amountToRefund', IMEINo = '$orderCustomData', 
   		Description = 'Credits Rebated, Server Order for $packTitle', HistoryDtTm = '$currDtTm', CreditsLeft = '$enc_points', LogRequestId = '$orderId', OType = '2'");
   }
   }
   function sendOrderEmail($colName, $objDBCD14)
   {
   $row = $objDBCD14->queryUniqueObject("SELECT $colName FROM tbl_gf_email_settings WHERE Id = 1");
   return $row->$colName;	
   }
   function trimCode($code)
   {
   $arr = explode('Download Your report', $code);
   if(isset($arr[0]))
   $code = $arr[0];
   return $code;
   }
   function checkAndSendSMS($userPhone, $adminPhone, $templateId, $name, $service, $imei, $code, $orderDt, $notes = '', $objDBCD14)
   {
   $row = $objDBCD14->queryUniqueObject("SELECT SMSGatewayId, Username, Password FROM tbl_gf_sms_gateways WHERE DisableSMSGateway = 0");
   if (isset($row->SMSGatewayId) && $row->SMSGatewayId != '' && $row->Username != '')
   {
   $userPhone = str_replace(' ', '', $userPhone);
   $userPhone = str_replace('-', '', $userPhone);
   
   $adminPhone = str_replace(' ', '', $adminPhone);
   $adminPhone = str_replace('-', '', $adminPhone);
   
   $contents = getSMSContents($templateId, $objDBCD14);
   if($contents != '')
   {
   	$placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", '#NOTES#');
   	$replacedData = array($name, $service, $imei, $code, $orderDt, $notes);
   	$smsMsg = str_replace($placeholders, $replacedData, $contents);
   	sendSMS($row->SMSGatewayId, $row->Username, $row->Password, $smsMsg, $userPhone, $adminPhone);
   }
   }
   }
   function getSMSContents($id, $objDBCD14)
   {
   $contents = '';
   $row = $objDBCD14->queryUniqueObject("SELECT Contents FROM tbl_gf_sms_templates WHERE TemplateId = '$id'");
   if (isset($row->Contents) && $row->Contents != '')
   {
   $contents = stripslashes($row->Contents);
   }
   return $contents;
   }
   function sendSMS($smsGatewayId, $userName, $password, $smsMsg, $userPhone, $adminPhone)
   {
   switch($smsGatewayId)
   {
   case '1':
   	include_once 'apis_sms/infobip.com/api.php';
   	$obj = new infoBipSMS;
   	$obj->send_sms_infobip($adminPhone, $userPhone, $smsMsg, $userName, $password);
   	break;
   }
   
   }
   function convertCredits($credits, $currencyId, $objDBCD14)
   {
   $rate = 1;
   $row = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$currencyId'");
   if (isset($row->ConversionRate) && $row->ConversionRate != '')
   {
   $rate = $row->ConversionRate;
   }
   return roundMe($credits * $rate);
   }
   function userStatusEmail($userId, $objDBCD14)
   {
   $rwUN = $objDBCD14->queryUniqueObject("SELECT CONCAT(FirstName, '', LastName) AS UName, UserEmail, DisableUser FROM tbl_gf_users WHERE UserId = '$userId'");
   if (isset($rwUN->DisableUser) && $rwUN->DisableUser != '')
   {
   $name = $rwUN->UName;
   $dUser = $rwUN->DisableUser;
   $email = $rwUN->UserEmail;
   }
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents($dUser == '1' ? '22' : '21', $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#LOGIN_LINK#");
   $replacedData = array($name, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', 
   			'<a href="http://'.$arr[3].'/login.php">http://'.$arr[3].'/login.php</a>');
   $subject = str_replace($placeholders, $replacedData, $subject);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function registrationEmail($email, $name, $phone, $userId, $uName, $allowUserToLogin, $objDBCD14, $country, $ip)
   {
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents($allowUserToLogin == '1' ? '1' : '23', $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#USERNAME#", "#PHONE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#ACTIVATION_LINK#", "#EMAIL#", "#COUNTRY#", "#IP#");
   $replacedData = array($name, $uName, $phone, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', 
   '<a href="http://'.$arr[3].'/activateclient.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($uName).'">http://'.$arr[3].'/activateclient.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($uName).'</a>', $email, $country, $ip);
   $subject = str_replace($placeholders, $replacedData, $subject);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function getRealUserIp()
   {
     switch(true)
   {
   case (!empty($_SERVER['HTTP_X_REAL_IP'])) : return $_SERVER['HTTP_X_REAL_IP'];
   case (!empty($_SERVER['HTTP_CLIENT_IP'])) : return $_SERVER['HTTP_CLIENT_IP'];
   case (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) : return $_SERVER['HTTP_X_FORWARDED_FOR'];
   default : return $_SERVER['REMOTE_ADDR'];
     }
   }
   function curPageURL($adminFolder)
   {
   $pageURL = 'http';
   if ($_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
   $pageURL .= "://";
   if ($_SERVER["SERVER_PORT"] != "80") {
   $pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
   } else {
   $pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
   }
   $arr = explode($adminFolder, $pageURL);
   return $arr[0];
   }
   function _struct_to_array1($values, &$i)
   {
   $child = array(); 
   if (isset($values[$i]['value'])) array_push($child, $values[$i]['value']); 
   
   while ($i++ < count($values)) { 
   switch ($values[$i]['type']) { 
   	case 'cdata': 
   	array_push($child, $values[$i]['value']); 
   	break; 
   	
   	case 'complete': 
   		$name = $values[$i]['tag']; 
   		if(!empty($name)){
   		$child[$name]= ($values[$i]['value'])?($values[$i]['value']):''; 
   		if(isset($values[$i]['attributes'])) {					
   			$child[$name] = $values[$i]['attributes']; 
   		} 
   	}	
   break; 
   	
   	case 'open': 
   		$name = $values[$i]['tag']; 
   		$size = isset($child[$name]) ? sizeof($child[$name]) : 0;
   		$child[$name][$size] = $this->_struct_to_array1($values, $i); 
   	break;
   	
   	case 'close': 
   	return $child; 
   	break; 
   }
   }
   return $child; 
   }
   function createArrayFromXML($xml)
   { 
   $values = array(); 
   $index  = array(); 
   $array  = array(); 
   $parser = xml_parser_create(); 
   xml_parser_set_option($parser, XML_OPTION_SKIP_WHITE, 1);
   xml_parser_set_option($parser, XML_OPTION_CASE_FOLDING, 0);
   xml_parse_into_struct($parser, $xml, $values, $index);
   xml_parser_free($parser);
   $i = 0; 
   $name = $values[$i]['tag']; 
   $array[$name] = isset($values[$i]['attributes']) ? $values[$i]['attributes'] : ''; 
   $array[$name] = $this->_struct_to_array1($values, $i); 
   return $array; 
   }
   function applyAPIOnPendingOrders($serviceType, $apiId, $apiServiceId, $packageId, $objDBCD14)
   {
   $rsAPI = $objDBCD14->queryUniqueObject("SELECT APIId, APIKey, APITitle, APIType, ServerURL, AccountId FROM tbl_gf_api WHERE APIId = '$apiId' AND DisableAPI = 0");
   if (isset($rsAPI->APIId) && $rsAPI->APIId != '')
   {
   $apiType = $rsAPI->APIType;
   $apiKey = $rsAPI->APIKey;
   $serverURL = $rsAPI->ServerURL;
   $apiUserName = $rsAPI->AccountId;
   $apiName = stripslashes($rsAPI->APITitle);
   
   switch($serviceType)
   {
   	case '0';
   		$tblName = 'tbl_gf_codes';
   		$statusCol = 'CodeStatusId';
   		$serviceCol = 'PackageId';
   		break;
   	case '1';
   		$tblName = 'tbl_gf_codes_slbf';
   		$statusCol = 'CodeStatusId';
   		$serviceCol = 'PackageId';
   		break;
   	case '2';
   		$tblName = 'tbl_gf_log_requests';
   		$statusCol = 'StatusId';
   		$serviceCol = 'LogPackageId';
   		break;
   	case '3';
   		$tblName = 'tbl_gf_retail_orders';
   		$statusCol = 'OrderStatusId';
   		$serviceCol = 'PackageId';
   		break;
   }
   $objDBCD14->execute("UPDATE $tblName SET OrderAPIId = '$apiId', OrderAPIURL = '$serverURL', OrderAPIUserName = '$apiUserName', OrderAPIType = '$apiType', 
   OrderAPIKey = '$apiKey', OrderAPIServiceId = '$apiServiceId', OrderAPIName = '$apiName' WHERE $serviceCol = '$packageId' AND $statusCol = '1' AND OrderAPIId = 0");	
   }
   }
   function differenceInMinutes($toDate, $fromDate)
   {
   $to_time = strtotime($toDate);
   $from_time = strtotime($fromDate);
   return round(abs($to_time - $from_time)/60, 0);
   }
   function serviceAPIHistory($packageId, $apiId, $extNetworkId, $currDtTm, $serviceType, $objDBCD14)
   {
   $objDBCD14->execute("INSERT INTO tbl_gf_api_srv_history (PackageId, APIId, APIServiceId, DtTm, ServiceType)
   VALUES ('$packageId', '$apiId', '$extNetworkId', '$currDtTm', '$serviceType')");
   }
   function showAcceptedIMEIs($ids, $objDBCD14, $download = 0)
   {
   $strIMEIs = '';
   $strCustomCols = '';
   $colIndex = 1;
   $lineBreaker = $download == 0 ? "<br />" : "\r\n";
   $startBoldTag = $download == 0 ? "<b>" : "";
   $endBoldTag = $download == 0 ? "</b>" : "";
   $rsFields = $objDBCD14->query("SELECT FieldColName FROM tbl_gf_custom_fields WHERE ServiceType = 0 ORDER BY FieldLabel");
   while($row = $objDBCD14->fetchNextObject($rsFields))
   {
   $strCustomCols .= ', '.$row->FieldColName.' AS Col'.$colIndex;
   $colIndex++;
   }
   $currDtTm = setDtTmWRTYourCountry($objDBCD14);
   $rsPData = $objDBCD14->query("SELECT A.PackageId, PackageTitle, IMEINo, ModelNo $strCustomCols FROM tbl_gf_codes A, tbl_gf_packages B WHERE A.PackageId = B.PackageId 
   			AND CodeId IN ($ids) ORDER BY A.PackageId");
   $prevPackId = 0;
   while($row = $objDBCD14->fetchNextObject($rsPData))
   {
   $serviceName = stripslashes($row->PackageTitle);
   if($prevPackId > 0)
   {
   	if($row->PackageId != $prevPackId)
   	{
   		if($download == '0')
   			$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
   		$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
   						================================================================================================================$lineBreaker";
   	}
   }
   else
   {
   	if($download == '0')
   		$strIMEIs .= "================================================================================================================$lineBreaker";
   	$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
   }
   if($row->IMEINo != '')
   	$strIMEIs .= $row->IMEINo;
   if($row->ModelNo != '')
   	$strIMEIs .= ' '.$row->ModelNo;
   for($i = 1; $i < $colIndex; $i++)
   {
   	$colName = 'Col'.$i;
   	if(isset($row->$colName) && $row->$colName != '')
   		$strIMEIs .= ' '.$row->$colName;
   }
   $strIMEIs .= "$lineBreaker";
   $prevPackId = $row->PackageId;
   }
   return $strIMEIs;
   }
   function showAcceptedRtlIMEIs($ids, $objDBCD14, $download = 0)
   {
   $strIMEIs = '';
   $strCustomCols = '';
   $colIndex = 1;
   $lineBreaker = $download == 0 ? "<br />" : "\r\n";
   $startBoldTag = $download == 0 ? "<b>" : "";
   $endBoldTag = $download == 0 ? "</b>" : "";
   $rsFields = $objDBCD14->query("SELECT FieldColName FROM tbl_gf_custom_fields WHERE ServiceType = 0 ORDER BY FieldLabel");
   while($row = $objDBCD14->fetchNextObject($rsFields))
   {
   $strCustomCols .= ', '.$row->FieldColName.' AS Col'.$colIndex;
   $colIndex++;
   }
   $currDtTm = setDtTmWRTYourCountry($objDBCD14);
   $rsPData = $objDBCD14->query("SELECT A.PackageId, PackageTitle, IMEINo $strCustomCols FROM tbl_gf_retail_orders A, tbl_gf_retail_services B 
   	WHERE A.PackageId = B.PackageId AND RetailOrderId IN ($ids) ORDER BY A.PackageId");
   $prevPackId = 0;
   while($row = $objDBCD14->fetchNextObject($rsPData))
   {
   $serviceName = stripslashes($row->PackageTitle);
   if($prevPackId > 0)
   {
   	if($row->PackageId != $prevPackId)
   	{
   		if($download == '0')
   			$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
   		$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
   						================================================================================================================$lineBreaker";
   	}
   }
   else
   {
   	if($download == '0')
   		$strIMEIs .= "================================================================================================================$lineBreaker";
   	$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
   }
   if($row->IMEINo != '')
   	$strIMEIs .= $row->IMEINo;
   if($row->ModelNo != '')
   	$strIMEIs .= ' '.$row->ModelNo;
   for($i = 1; $i < $colIndex; $i++)
   {
   	$colName = 'Col'.$i;
   	if(isset($row->$colName) && $row->$colName != '')
   		$strIMEIs .= ' '.$row->$colName;
   }
   $strIMEIs .= "$lineBreaker";
   $prevPackId = $row->PackageId;
   }
   return $strIMEIs;
   }
   function showAcceptedFileOrders($ids, $objDBCD14, $download = 0)
   {
   $strIMEIs = '';
   $lineBreaker = $download == 0 ? "<br />" : "\r\n";
   $startBoldTag = $download == 0 ? "<b>" : "";
   $endBoldTag = $download == 0 ? "</b>" : "";
   $currDtTm = setDtTmWRTYourCountry($objDBCD14);
   $rsPData = $objDBCD14->query("SELECT A.PackageId, PackageTitle, IMEINo $strCustomCols FROM tbl_gf_codes_slbf A, tbl_gf_packages B WHERE A.PackageId = B.PackageId 
   				AND CodeId IN ($ids) ORDER BY A.PackageId");
   $prevPackId = 0;
   while($row = $objDBCD14->fetchNextObject($rsPData))
   {
   $serviceName = stripslashes($row->PackageTitle);
   if($prevPackId > 0)
   {
   	if($row->PackageId != $prevPackId)
   	{
   		if($download == '0')
   			$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
   		$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
   						================================================================================================================$lineBreaker";
   	}
   }
   else
   {
   	if($download == '0')
   		$strIMEIs .= "================================================================================================================$lineBreaker";
   	$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
   }
   if($row->IMEINo != '')
   	$strIMEIs .= $row->IMEINo;
   $prevPackId = $row->PackageId;
   }
   return $strIMEIs;
   }
   function showAcceptedServerOrders($ids, $objDBCD14, $download = 0)
   {
   $strIMEIs = '';
   $strCustomCols = '';
   $colIndex = 1;
   $lineBreaker = $download == 0 ? "<br />" : "\r\n";
   $startBoldTag = $download == 0 ? "<b>" : "";
   $endBoldTag = $download == 0 ? "</b>" : "";
   $CUST_COL_LBL = array();
   $rsFields = $objDBCD14->query("SELECT FieldLabel, FieldColName FROM tbl_gf_custom_fields WHERE ServiceType = 2 ORDER BY FieldLabel");
   $currDtTm = setDtTmWRTYourCountry($objDBCD14);
   while($row = $objDBCD14->fetchNextObject($rsFields))
   {
   $strCustomCols .= ', '.$row->FieldColName.' AS Col'.$colIndex;
   $CUST_COL_LBL['Col'.$colIndex] = $row->FieldLabel;
   $colIndex++;
   }
   $rsIPData = $objDBCD14->query("SELECT A.LogPackageId AS PackageId, LogPackageTitle $strCustomCols FROM tbl_gf_log_requests A, tbl_gf_log_packages B 
   					WHERE A.LogPackageId = B.LogPackageId AND LogRequestId IN ($ids) ORDER BY A.LogPackageId");
   $prevPackId = 0;
   
   while($row = $objDBCD14->fetchNextObject($rsIPData))
   {
   $serviceName = stripslashes($row->LogPackageTitle);
   if($prevPackId > 0)
   {
   	if($row->PackageId != $prevPackId)
   	{
   		if($download == '0')
   			$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
   		$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
   						================================================================================================================$lineBreaker";
   	}
   }
   else
   {
   	if($download == '0')
   		$strIMEIs .= "================================================================================================================$lineBreaker";
   	$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
   }
   for($i = 1; $i < $colIndex; $i++)
   {
   	$colName = 'Col'.$i;
   	if(isset($row->$colName) && trim($row->$colName) != '')
   	{
   		if(isset($CUST_COL_LBL[$colName]) && $CUST_COL_LBL[$colName] != '')
   			$strIMEIs .= ' '.$CUST_COL_LBL[$colName].':';
   		$strIMEIs .= ' '.$row->$colName;
   	}
   }
   $strIMEIs .= "$lineBreaker";
   $prevPackId = $row->PackageId;
   }
   return $strIMEIs;
   }
   function showAcceptedRtlServerOrders($ids, $objDBCD14, $download = 0)
   {
   $strIMEIs = '';
   $strCustomCols = '';
   $colIndex = 1;
   $lineBreaker = $download == 0 ? "<br />" : "\r\n";
   $startBoldTag = $download == 0 ? "<b>" : "";
   $endBoldTag = $download == 0 ? "</b>" : "";
   $CUST_COL_LBL = array();
   $rsFields = $objDBCD14->query("SELECT FieldLabel, FieldColName FROM tbl_gf_custom_fields WHERE ServiceType = 2 ORDER BY FieldLabel");
   $currDtTm = setDtTmWRTYourCountry($objDBCD14);
   while($row = $objDBCD14->fetchNextObject($rsFields))
   {
   $strCustomCols .= ', '.$row->FieldColName.' AS Col'.$colIndex;
   $CUST_COL_LBL['Col'.$colIndex] = $row->FieldLabel;
   $colIndex++;
   }
   $rsIPData = $objDBCD14->query("SELECT A.PackageId, PackageTitle $strCustomCols FROM tbl_gf_retail_orders A, tbl_gf_retail_services B 
   					WHERE A.PackageId = B.PackageId AND RetailOrderId IN ($ids) ORDER BY A.PackageId");
   $prevPackId = 0;
   
   while($row = $objDBCD14->fetchNextObject($rsIPData))
   {
   $serviceName = stripslashes($row->PackageTitle);
   if($prevPackId > 0)
   {
   	if($row->PackageId != $prevPackId)
   	{
   		if($download == '0')
   			$strIMEIs .= "$lineBreaker================================================================================================================$lineBreaker";
   		$strIMEIs .= "			$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker
   						================================================================================================================$lineBreaker";
   	}
   }
   else
   {
   	if($download == '0')
   		$strIMEIs .= "================================================================================================================$lineBreaker";
   	$strIMEIs .= "$startBoldTag Service: $serviceName - $currDtTm $endBoldTag $lineBreaker================================================================================================================$lineBreaker";
   }
   for($i = 1; $i < $colIndex; $i++)
   {
   	$colName = 'Col'.$i;
   	if(isset($row->$colName) && trim($row->$colName) != '')
   	{
   		if(isset($CUST_COL_LBL[$colName]) && $CUST_COL_LBL[$colName] != '')
   			$strIMEIs .= ' '.$CUST_COL_LBL[$colName].':';
   		$strIMEIs .= ' '.$row->$colName;
   	}
   }
   $strIMEIs .= "$lineBreaker";
   $prevPackId = $row->PackageId;
   }
   return $strIMEIs;
   }
   function replaceRN($message)
   {
   return str_replace('\r\n','<br />', $message);	
   }
   function replaceBRTag($str)
   {
   return str_replace('<br />', "\r\n", $str);
   }
   function ifIMEIValid($imei)
   {
   if((trim($str) != '') && ($str <> 0))
   {
   $odd = !strlen($str)%2;
   $sum = 0;
   for($i = 0; $i < strlen($str); ++$i)
   {
   	$n = 0 + $str[$i];
   	$odd=!$odd;
   	if($odd)
   	{
   		$sum+=$n;
   	}
   	else
   	{
   		$x=2*$n;
   		$sum+=$x>9?$x-9:$x;
   	}
   }
   }
   else
   {
   $sum = 11;
   }
   return(($sum%10)==0);
   }
   function convertPrice($price)
   {
   if(isset($_SESSION['ConversionRate']) && $_SESSION['ConversionRate'] > 0)
   $price = $price * $_SESSION['ConversionRate'];
   return roundMe($price);
   }
   function changePricesAsPerCustomer($currencyId, $TODAY_DT_TM, $objDBCD14)
   {
   
   //================================ UPDATE CART ITEMS WITH GROUP PRICES ============================//
   if(isset($_SESSION['EUserPriceGroupId']) && $_SESSION['EUserPriceGroupId'] > 0 && $_SESSION['EUserPriceGroupId'] != '')
   {
   foreach ($_SESSION["CART_PRODUCTS"] as $cartItem)
   {
   	$productPrice = getProductGroupPrice($_SESSION['GSM_FUS_ECustomerId'], $currencyId, $cartItem['productId'], $cartItem['productPrice'], $cartItem['productQty'], $objDBCD14);
   	$productPrice = ifProductInPromotion($cartItem['productId'], $productPrice, $TODAY_DT_TM, $cartItem['promoStDt'], $cartItem['promoEndDt'], $cartItem['promoDiscount'],
   	$objDBCD14);
   	if($productPrice != '0')
   	{
   		$_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productPrice"] = roundMe($productPrice);
   		$cartSubTotal += roundMe($_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productPrice"] * $_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productQty"]);
   		$_SESSION['CART_TOTAL'] = roundMe($cartSubTotal);
   	}
   }
   }
   //================================ UPDATE CART ITEMS WITH GROUP PRICES ============================//
   else
   {
   $rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyId, Currency, CurrencySymbol, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$currencyId'");
   if (isset($rwCurr->ConversionRate) && $rwCurr->ConversionRate != '')
   {
   	$_SESSION['CurrencyID'] = $rwCurr->CurrencyId; 
   	$_SESSION['Currency'] = $rwCurr->Currency;
   	$_SESSION['CurrencySymbol'] = $rwCurr->CurrencySymbol;
   }
   //================================ UPDATE CART ITEMS AS PER CURRENCY RATE ============================//
   if(isset($_SESSION["CART_PRODUCTS"]) && count($_SESSION["CART_PRODUCTS"]) > 0)
   {
   	$cartSubTotal = 0;
   	foreach ($_SESSION["CART_PRODUCTS"] as $cartItem)
   	{
   		$productPrice = $_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productOriginalPrice"] * $rwCurr->ConversionRate;
   		$productPrice = ifProductInPromotion($_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productId"], $productPrice, $TODAY_DT_TM, $cartItem['promoStDt'], $cartItem['promoEndDt'], $cartItem['promoDiscount'], $objDBCD14);
   		$_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productPrice"] = number_format($productPrice, 2, '.', '');
   		$cartSubTotal += roundMe($_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productPrice"] * $_SESSION["CART_PRODUCTS"][$cartItem['productId']]["productQty"]);
   		$_SESSION['CART_TOTAL'] = roundMe($cartSubTotal);
   	}
   }	
   //================================ UPDATE CART ITEMS AS PER CURRENCY RATE ============================//
   }
   }
   function getProductGroupPrice($userId, $currencyId, $productId, $prodPrice, $quantity, $objDBCD14)
   {
   $rsPackPrice = $objDBCD14->queryUniqueObject("SELECT PackageId, Price FROM tbl_gf_customers A, tbl_gf_plans_packages_prices B WHERE A.PricePlanId = B.PlanId 
   AND B.CurrencyId = '$currencyId' AND PackageId = '$productId' AND ServiceType = '3' AND CustomerId = '$userId' AND PricePlanId = '".$_SESSION['EUserPriceGroupId']."'");
   if (isset($rsPackPrice->Price) && $rsPackPrice->Price != '')
   {
   $prodPrice = number_format($rsPackPrice->Price, 2, '.', '');
   }
   else
   {
   $prodPrice = convertPrice($prodPrice);
   }
   $prodPrice = ifGroupBulkQuantity($productId, $prodPrice, $quantity, $objDBCD14);
   return $prodPrice;
   }
   function getProductPrice($productId, $prodPrice, $promoStartDate, $promoEndDate, $promoDiscount, $TODAY_DT_TM, $quantity, $objDBCD14)
   {
   if(isset($_SESSION['EUserPriceGroupId']) && $_SESSION['EUserPriceGroupId'] > 0 && $_SESSION['EUserPriceGroupId'] != '')
   {
   $prodPrice = getProductGroupPrice($_SESSION['GSM_FUS_ECustomerId'], $_SESSION['CurrencyID'], $productId, $prodPrice, $quantity, $objDBCD14);
   }
   else
   {
   $prodPrice = ifBulkQuantity($productId, $prodPrice, $quantity, $objDBCD14);
   $prodPrice = convertPrice($prodPrice);
   }
   $prodPrice = ifProductInPromotion($productId, $prodPrice, $TODAY_DT_TM, $promoStartDate, $promoEndDate, $promoDiscount, $objDBCD14);
   return $prodPrice;
   }
   function ifBulkQuantity($productId, $prodPrice, $quantity, $objDBCD14)
   {
   $rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_product_bulk_prices WHERE ProductId = '$productId' AND MinQty <= '$quantity' AND MaxQty >= '$quantity'");
   if (isset($rsPrice->Price) && $rsPrice->Price != '')
   {
   $prodPrice = number_format($rsPrice->Price, 2, '.', '');
   }
   return $prodPrice;
   }
   function ifGroupBulkQuantity($productId, $prodPrice, $quantity, $objDBCD14)
   {
   $rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_product_bulk_group_prices WHERE ProductId = '$productId' AND GroupId = '".$_SESSION['EUserPriceGroupId']."' 
   AND MinQty <= '$quantity' AND MaxQty >= '$quantity'");
   if (isset($rsPrice->Price) && $rsPrice->Price != '')
   {
   $prodPrice = number_format($rsPrice->Price, 2, '.', '');
   }
   return $prodPrice;
   }
   function getOriginalProductPrice($productId, $prodPrice, $objDBCD14)
   {
   $rsPrice = $objDBCD14->queryUniqueObject("SELECT ProductPrice FROM tbl_gf_products WHERE ProductId = '$productId'");
   if (isset($rsPrice->ProductPrice) && $rsPrice->ProductPrice != '')
   {
   $prodPrice = number_format($rsPrice->ProductPrice, 2, '.', '');
   }
   return $prodPrice;
   }
   function ifProductInPromotion($productId, $prodPrice, $currDt, $stDt, $endDt, $discount, $objDBCD14)
   {
   if(is_numeric($discount) && $stDt != '0000-00-00' && $endDt != '0000-00-00')
   {
   $arr = explode(' ', $currDt);
   if(isset($arr[0]) && $arr[0] != '')
   {
   	$daysFromStDt = daysDiff($stDt, $arr[0]);
   	$daysFromEndDt = daysDiff($endDt, $arr[0]);
   	if($daysFromStDt >= 0 && $daysFromEndDt <= 0)
   	{
   		$discountedPrice = convertPrice($discount);
   		$prodPrice = $prodPrice - $discountedPrice;
   		$prodPrice = number_format($prodPrice, 2, '.', '');
   	}
   }
   }
   return $prodPrice;
   }
   function ifPromoDiscountApplied($currDt, $stDt, $endDt)
   {
   $discountApplied = 0;
   if($stDt != '0000-00-00' && $stDt != '' && $endDt != '0000-00-00' && $endDt != '')
   {
   $arr = explode(' ', $currDt);
   
   if(isset($arr[0]) && $arr[0] != '')
   {
   	$daysFromStDt = daysDiff($stDt, $arr[0]);
   	$daysFromEndDt = daysDiff($endDt, $arr[0]);
   	if($daysFromStDt >= 0 && $daysFromEndDt <= 0)
   	{
   		$discountApplied = '1';
   	}
   }
   }
   return $discountApplied;
   }
   function eRegistrationEmail($email, $name, $ip, $userId, $uName, $objDBCD14)
   {
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents('27', $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#");
   $replacedData = array($name, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
   $subject = str_replace($placeholders, $replacedData, $subject);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function deleteCustomer($userIds, $objDBCD14)
   {
   $objDBCD14->execute("DELETE FROM tbl_gf_orders WHERE CustomerId IN ($userIds)");
   $objDBCD14->execute("DELETE FROM tbl_gf_order_payments WHERE CustomerId IN ($userIds)");
   $objDBCD14->execute("DELETE FROM tbl_gf_customers WHERE CustomerId IN ($userIds)");
   }
   function shopRegistrationEmail($email, $name, $ip, $userId, $objDBCD14,$fileIdent='',$fileAdd='',$proofIdentType='',$proofAddType='',$phone='',$webLink='')
   {
       $rsStngs = $objDBCD14->queryUniqueObject('SELECT Phone,ContactUsEmail,AdminApproval FROM tbl_gf_email_settings WHERE Id = 1');
	   $phoneAdmin = $rsStngs->Phone;
	   $emailAdmin = $rsStngs->ContactUsEmail;
	   $adminApproval = $rsStngs->AdminApproval;
	   $arr = getEmailDetails($objDBCD14);
	   $link = '';
	   
	   if($adminApproval == 0){
		   $link = '<tr>
			  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Activation Link:</p>
			  </td>
			  <td valign="top" align="left">
				<a style="color: blue;" href="http://'.$arr[3].'/shop-activateclient.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($email).'">Click here to active</a>
			  </td>
		   </tr>';
		   
		   $phoneAdmin = $emailAdmin = '';
		   $text = ' Your activation link is below. </br>';
	   }
	   else{
		   
		   $text = '';
		   $text .= ' To activate your account, Please contact admin. <br> <br>';
		   $text .= ' Email: ' . '<a style="color: #fff;" href="mailto:'.$emailAdmin.'">'.$emailAdmin.'</a> <br>';
		   $text .= ' Phone: '.$phoneAdmin.'<br>';
	   }
	   
	   $phone = str_replace(' ','',$phone);
	   $phoneWhatsApp = '<a href="http://wa.me/'.$phone.'">'.$phone.'</a>';
	   list($subject, $contents, $sendCopy) = getEmailContents('1', $objDBCD14);
	   $placeholders  = array("#CUSTOMER_NAME#", "#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#ACTIVATION_LINK#", "#EMAIL#", "#FIRSTNAME#", "#PHONE#", "#WEBLINK#", "#PROOFIDENT#", "#PROOFADD#", "#ADMINPHONE#", "#ADMINEMAIL#", "#TEXT#");
	   $replacedData = array($name, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[5].'">'.$arr[5].'</a>',$link,$email,$name,$phoneWhatsApp,$webLink,$proofIdentType,$proofAddType,$phoneAdmin,'<a style="color: #fff;" href="mailto:'.$emailAdmin.'">'.$emailAdmin.'</a>',$text);
	   $subject = str_replace($placeholders, $replacedData, $subject);
	   $emailMsg = str_replace($placeholders, $replacedData, $contents);
	  
	  
	   sendMail($objDBCD14, 'ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $subject, $emailMsg, '', '','',$fileIdent,$fileAdd);
	   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', '','',$fileIdent,$fileAdd);
	   sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '', '','',$fileIdent,$fileAdd);
	   
	   telegramInformToAdmin($objDBCD14,5,$userId);
   }
   
   function shopRegistrationEmailThroughFb($email, $password, $name, $ip, $userId, $objDBCD14,$phone='',$countryId='')
   {
       $rsStngs = $objDBCD14->queryUniqueObject('SELECT Phone,ContactUsEmail,AdminApproval FROM tbl_gf_email_settings WHERE Id = 1');
	   
       $rsCountry = $objDBCD14->queryUniqueObject("SELECT Country FROM tbl_gf_countries WHERE CountryId = '$countryId'");
	   
	   $country = $rsCountry->Country;
	   $phoneAdmin = $rsStngs->Phone;
	   $emailAdmin = $rsStngs->ContactUsEmail;
	   $adminApproval = $rsStngs->AdminApproval;
	   $arr = getEmailDetails($objDBCD14);
	   $link = '';
	   
	   if($adminApproval == 0){
		   $link = '<tr>
			  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Activation Link:</p>
			  </td>
			  <td valign="top" align="left">
				<a style="color: blue;" href="http://'.$arr[3].'/shop-activateclient.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($email).'">Click here to active</a>
			  </td>
		   </tr>';
		   
		   $phoneAdmin = $emailAdmin = '';
		   $text = ' Your activation link is below. </br>';
	   }
	   else{
		   
		   $text = '';
		   $text .= ' To activate your account, Please contact admin. <br> <br>';
		   $text .= ' Email: ' . '<a style="color: #fff;" href="mailto:'.$emailAdmin.'">'.$emailAdmin.'</a> <br>';
		   $text .= ' Phone: '.$phoneAdmin.'<br>';
	   }
	   
	   list($subject, $contents, $sendCopy) = getEmailContents('62', $objDBCD14);
	   $placeholders  = array("#CUSTOMER_NAME#", "#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#ACTIVATION_LINK#", "#EMAIL#", "#FIRSTNAME#", "#PHONE#", "#COUNTRY#", "#PASSWORD#", "#ADMINEMAIL#", "#TEXT#");
	   $replacedData = array($name, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[5].'">'.$arr[5].'</a>',$link,$email,$name,$phone,$country,$password,'<a style="color: #fff;" href="mailto:'.$emailAdmin.'">'.$emailAdmin.'</a>',$text);
	   $subject = str_replace($placeholders, $replacedData, $subject);
	   $emailMsg = str_replace($placeholders, $replacedData, $contents);
	  
	   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', '','','','');
	   sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '', '','','','');
   }
   
   function updateAccountFileEmail($email, $name, $ip, $userId, $objDBCD14,$fileIdent='',$fileAdd='',$proofIdentType='',$proofAddType='',$phone,$webLink)
   {
     
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents('1', $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#IP#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#EMAIL#", "#FIRSTNAME#", "#PROOFIDENT#", "#PROOFADD#","Thank you for registering with Futue Link Trading FZE. To activate your account, please contact Admin", "#PHONE#", "#WEBLINK#","Your New ","Account Information");
   $replacedData = array($name, $ip, stripslashes($arr[2]), '<a href="mailto:'.$arr[5].'">'.$arr[5].'</a>',$email,$name,$proofIdentType,$proofAddType,"Files Updated",$phone,$webLink,ucfirst($name)." KYC updated ","");
   $subject = str_replace($placeholders, $replacedData, $subject);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', '','',$fileIdent,$fileAdd);
   sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '', '','',$fileIdent,$fileAdd);
   }
   
   function emailToAdminForCustomerBlanace($objDBCD14,$file='',$db_file_url='')
   {
    $arr = getEmailDetails($objDBCD14);
    list($subject, $contents, $sendCopy) = getEmailContents('34', $objDBCD14);
    
	$db_file_url = 'http://futuelink.com/'.str_replace('/home/futuelink/public_html/','',$db_file_url);
    $message = '';
    $message .= '<div style="padding: 5px 0 15px 0; margin: 0"> Customers Balance Report and Database File Attached for '.date('l jS \of F Y',strtotime("-1 days")).'</div>';
	$link = '<a target="_blank" style="background: #0097da; color: #fff; padding: 8px 40px; text-align: center; " target="_blank" href="'.$db_file_url.'"> Click here to download</a>';
    //$message .= '<div style="padding: 5px 0 15px 0; margin: 0"> Database Link: '.$link.' </div>';
   
   $placeholders  = array("#NAME#","#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#","#CONTENTS1#","#CONTENTS2#");
   $replacedData = array('Admin', stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>',$message,'');
   $subject = 'Backup Data for date ' . date('l jS \of F Y',strtotime("-1 days"));
   $subject = str_replace($placeholders, $replacedData, $subject);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
  
   sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, $arr[4], '','','','',$file,$db_file_url);
   sendMail($objDBCD14, 'ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $subject, $emailMsg, $arr[4], '','','','',$file,$db_file_url);
   }
   function getCartItemsWeight()
   {
   $totalWeight = 0;
   foreach ($_SESSION["CART_PRODUCTS"] as $cartItm)
   {
   $quantity = $cartItm['productQty'];
   $weight = $cartItm['productWeight'] == '' ? 0 : $cartItm['productWeight'];
   if($cartItm['isShipping'] == '1')
   {
   	
   	$totalWeight += $weight * $quantity;
   }
   }
   return $totalWeight;
   }
   function calculateShipping($methodId, $countryId, $currencyId, $amount, $objDBCD14)
   {
   $SHIPPING_AMOUNT = 0;
   $totalCartWeight = 0;
   $totalCartWeight = getCartItemsWeight();
   if($totalCartWeight == '')
   $totalCartWeight = 0;
   //$rw = $objDBCD14->queryUniqueObject("SELECT ShippingAmount FROM tbl_gf_shipping_prices WHERE CountryId = '$countryId' AND MethodId = '$methodId'");
   $rw = $objDBCD14->queryUniqueObject("SELECT ShippingRate FROM tbl_gf_shipping_rates A, tbl_gf_zone_country B WHERE A.ZoneId = B.ZoneId AND CountryId = '$countryId' 
   			AND ShippingMethodId = '$methodId' AND $totalCartWeight BETWEEN FromWeight AND ToWeight");
   
   if(isset($rw->ShippingRate) && is_numeric($rw->ShippingRate) && $rw->ShippingRate > 0)
   {
   $SHIPPING_AMOUNT = $rw->ShippingRate;
   }
   else
   {
   $rw = $objDBCD14->queryUniqueObject("SELECT ShippingRate FROM tbl_gf_shipping_rates A, tbl_gf_zone_country B WHERE A.ZoneId = B.ZoneId AND CountryId = '$countryId' 
   			AND ShippingMethodId = '$methodId' ORDER BY ShippingRate DESC");
   if(isset($rw->ShippingRate) && is_numeric($rw->ShippingRate) && $rw->ShippingRate > 0)
   {
   	$SHIPPING_AMOUNT = $rw->ShippingRate;
   }
   }
   /*
   else
   {
   $rw = $objDBCD14->queryUniqueObject("SELECT ShippingAmount FROM tbl_gf_shipping_method WHERE MethodId = '$methodId'");
   if(isset($rw->ShippingAmount) && is_numeric($rw->ShippingAmount) && $rw->ShippingAmount > 0)
   {
   	$SHIPPING_AMOUNT = $rw->ShippingAmount;
   }
   }*/
   //======================= CHECK FOR FREE SHIPPING ===================================//
   /*
   if($countryId > 0)
   {
   $rw = $objDBCD14->queryUniqueObject("SELECT MinShippingAmount FROM tbl_gf_shipping_country WHERE CountryId = '$countryId' AND FreeShipping = '1'");
   if (isset($rw->MinShippingAmount) && $rw->MinShippingAmount != '')
   {
   	if($amount >= $rw->MinShippingAmount)
   		$SHIPPING_AMOUNT = 0;
   }
   }*/
   //======================= CHECK FOR FREE SHIPPING ===================================//
   return convertPrice($SHIPPING_AMOUNT);
   }
   function bulkQuantity_ServerService($packId, $quantity, $userId, $objDBCD14)
   {
   $rw = $objDBCD14->queryUniqueObject("SELECT PricePlanId FROM tbl_gf_users WHERE UserId = '$userId'");
   $price = '0';
   if (isset($rw->PricePlanId) && $rw->PricePlanId > 0)
   {
   $rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_server_bulk_group_prices WHERE ServiceId = '$packId' AND GroupId = '".$rw->PricePlanId."' 
   AND MinQty <= '$quantity' AND MaxQty >= '$quantity'");
   if (isset($rsPrice->Price) && $rsPrice->Price != '')
   {
   	//$price = number_format($rsPrice->Price, 2, '.', '');
   	$price = $rsPrice->Price;
   }
   else
   {
   	$rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_server_bulk_group_prices WHERE ServiceId = '$packId' AND GroupId = '".$rw->PricePlanId."' 
   			AND MaxQty < '$quantity' ORDER BY Id DESC");
   	if (isset($rsPrice->Price) && $rsPrice->Price != '')
   	{
   		//$price = number_format($rsPrice->Price, 2, '.', '');
   		$price = $rsPrice->Price;
   	}
   }
   }
   else
   {
   $rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_server_bulk_prices WHERE ServiceId = '$packId' AND MinQty <= '$quantity' AND MaxQty >= '$quantity'");
   if (isset($rsPrice->Price) && $rsPrice->Price != '')
   {
   	//$price = number_format($rsPrice->Price, 2, '.', '');
   	$price = $rsPrice->Price;
   }
   else
   {
   	$rsPrice = $objDBCD14->queryUniqueObject("SELECT Price FROM tbl_gf_server_bulk_prices WHERE ServiceId = '$packId' AND MaxQty < '$quantity' ORDER BY Id DESC");
   	if (isset($rsPrice->Price) && $rsPrice->Price != '')
   	{
   		//$price = number_format($rsPrice->Price, 2, '.', '');
   		$price = $rsPrice->Price;
   	}
   }
   }
   return $price;
   }
   function array_repeat($arr)
   {
   if(!is_array($arr))
   return $arr;
   $arr1 = array_unique($arr);
   $arr3 = array_diff_key($arr,$arr1);
   return array_values(array_filter(array_unique($arr3)));
   }
   function getOrderCustomData($orderId, $sc, $objDBCD14)
   {
   switch($sc)
   {
   case '0': // IMEI Orders
   	$tblOrders = 'tbl_gf_codes';
   	$orderCol = 'CodeId';
   	break;
   case '2': // Server Orders
   	$tblOrders = 'tbl_gf_log_requests';
   	$orderCol = 'LogRequestId';
   	break;
   }
   $rw = $objDBCD14->queryUniqueObject("SELECT OrderData FROM $tblOrders WHERE $orderCol = '$orderId'");
   return $rw->OrderData;	
   }
   function daysHoursMinsDifferenceInDates($dt1, $dt2)
   {
   $time1 = strtotime($dt1);
   $time2 = strtotime($dt2);
   $diff = abs($time2 - $time1);
   $years = floor($diff / (365*60*60*24)); 
   $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
   $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24) / (60*60*24));
   $hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));
   $minutes  = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60); 
   
   $strData = '';
   if($days > 0)
   $strData = $days." Days ";
   if($hours > 0)
   $strData .= $hours." Hours ";
   if($minutes > 0)
   $strData .= $minutes." Minutes";
   return $strData;
   }
   function addMinutesToDtTm($dt, $mins)
   {
   $newtimestamp = strtotime("$dt + $mins minute");
   return date('Y-m-d H:i:s', $newtimestamp);
   }
   function getDefaultPlansPrices($sc, $objDBCD14, $currencyId, $categoryId = 0)
   {
   $PACK_PRICES = array();
   
   switch($sc)
   {
   case '0': // IMEI services
   	$tblPckName = 'tbl_gf_packages';
   	$colId = 'PackageId';
   	break;
   case '1': // File services
   	$tblPckName = 'tbl_gf_packages';
   	$colId = 'PackageId';
   	break;
   case '2': // Server services
   	$tblPckName = 'tbl_gf_log_packages';
   	$colId = 'LogPackageId';
   	break;
   }	
   if($categoryId > 0)
   $query = "SELECT PlanId, A.PackageId, Price FROM tbl_gf_plans_packages_prices A, $tblPckName B WHERE A.PackageId = B.$colId AND A.ServiceType = '$sc' 
   			AND CategoryId = '$categoryId' AND CurrencyId = '$currencyId'";
   else
   $query = "SELECT PlanId, PackageId, Price FROM tbl_gf_plans_packages_prices WHERE ServiceType = '$sc' AND CurrencyId = '$currencyId'";
   $rs = $objDBCD14->query($query);
   while($row = $objDBCD14->fetchNextObject($rs))
   {
   $PACK_PRICES[$row->PlanId][$row->PackageId] = roundMe($row->Price);
   }
   return $PACK_PRICES;
   }
   function extractFloatFromString($str)
   {
   return (float) filter_var( $str, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION );	
   }
   function packageOrder($paymentId, $arr, $objDBCD14, $supplierEmail = '',$BASE_URL='')
   {
   
   //$rsOrderOld = $objDBCD14->queryUniqueObject("SELECT OrderId, A.FirstName, B.LastName, A.Email, C.PaymentMethod, A.Address, A.City, A.State, A.Mobile, Country, CONCAT(Method, ' (', DeliveryTime, ')') AS ShippingMethod, F.PaymentStatus, A.Currency, CartAmount, A.ShippingAmount, PaymentFee, OrderAmount, Notes FROM tbl_gf_orders A, tbl_gf_order_payments B, tbl_gf_payment_methods C, tbl_gf_countries D, tbl_gf_shipping_method E, tbl_gf_ecommerce_pstatus F  WHERE A.PaymentId = B.OrderPaymentId AND B.PaymentMethod = C.PaymentMethodId AND A.CountryId = D.CountryId AND A.ShippingMethodId = E.MethodId AND B.PaymentStatus = F.PaymentStatusId AND A.PaymentId = '$paymentId'");
   
	$row = $objDBCD14->queryUniqueObject("SELECT CustPhone, FirstName, LastName, OrderPaymentId, Email,OrderPrice, A.Fee,CustomerId,  B.PaymentMethod AS PaymentMode, Amount, PaymentStatus, PayerEmail, TransactionId, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate,  Currency, ByAdmin,  PaymentMethodId FROM tbl_gf_order_payments A LEFT JOIN  tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) WHERE OrderPaymentId = '$paymentId'");
	
	$isPackage = $row->IsPckgPurchase;
	$rowPackg = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_plans_packages_prices WHERE Id = '".$isPackage."'");
	
    $email = $row->Email;
    $name = $row->FirstName . ' ' . $row->LastName;
    $mob = $row->CustPhone;
    $transId = $row->TransactionId;
    $invId = $row->OrderPaymentId;
    $paymentMeth = $row->PaymentMode;
	
   if($email != '')
   {
	
	$messageBot = $rowPackg->Title .' has been purchased for ' . $rowPackg->Days . ' Days';
	sendBotMessage($customerIdInvoice,$messageBot,$objDBCD14);
		
   $currency = '$';	   
   $cartAmount = roundMe($row->Amount).' '.$currency;
   $shippingAmount = roundMe($row->Amount).' '.$currency;
   $fee = roundMe($row->Fee);
   $orderAmount = roundMe($row->Amount).' '.$currency;
   $itemTotal = $total = $rowPackg->Price + $fee;
   $cart = '';
   
   	$cart .= '
	 <tr>
	  <td>
			 <div style="">
			 </div>
			 <div style="float: right; width: 100%">
				 <table width="100%" cellpadding="0" cellspacing="0" border="0">
				  <tbody>
					<tr>
						<td>
							 <div style="float: left; width: 82%; margin-bottom: 20px">
								 <table width="100%" cellspacing="0" cellpadding="0" border="0">
								 <tbody>
								 <tr>
									 <td style="color: #222; padding-bottom: 5px; font-size: 12px">'.stripslashes($rowPackg->Title).'</td>
								</tr>                          
								 <tr>
									 <td style="color: #999; font-size: 12px">
										 Days:
										 <span style="color: #222">'.$rowPackg->Days.'</span>
									 </td>
								 </tr>                         
								 <tr>
									 <td style="color: #999; font-size: 12px">
										 Payment Method:
										 <span style="color: #222">'.$row->PaymentMode.'</span>
									 </td>
								 </tr>
								 <tr>
						</tr>
								 <tr>
									 <td style="color: #999"></td>
						</tr>
						</tbody>
								 </table>
					</div>
							 <div style="float: right; width: 18%">
								 <table width="100%" cellspacing="0" cellpadding="0" border="0">
								 <tbody>';
						if($rowPackg->Price)
						{
							$cart .= '
								<tr>
									<td align="right" style="color:#222;font-size:12px; font-weight:bold">'.roundMe($rowPackg->Price).' '.$currency.'</td>
								</tr>';
						}
						$cart .= ' 
								 </tbody>
								 </table>
							 </div>
						 </td>
					 </tr>
					 
					 <tr>
						<td>
						<table cellpadding="0" cellspacing="0" style="border-bottom:1px solid #ebebeb;font-size:12px;padding:4px;width:100%">
							<tbody>
								<tr>
									<td>Payment Fee</td>
									<td style="text-align:right">'.$fee.'$</td>
								</tr>
							</tbody>
						</table>

						<table cellpadding="0" cellspacing="0" style="border-bottom:1px solid #222222;border-top:1px solid #222222;color:#222222;font-size:12px;font-weight:bold;padding:6px 4px;width:100%">
							<tbody>
								<tr>
									<td>Amount to be paid</td>
									<td style="text-align:right">'.$total.'$</td>
								</tr>
							</tbody>
						</table>
						</td>
					</tr>
			</tbody>
		</table>
			 </div>
		 </td>
	 </tr>';
  
   $name = $row->FirstName . ' ' . $row->LastName;
   list($subject, $contents, $sendCopy) = getEmailContents('49', $objDBCD14);			
   $placeholders  = array("#CART#",'#FIRST_NAME#','#LINK#','#COMPANY_NAME#','#WEBNAME#','#CUSTNAME#','#CUSTEMAIL#','#CUSTMOB#','#TRANSACTIONID#','#INVOICE#');
   
   $replacedData = array($cart,$name,$arr[3],$arr[2],$arr[2],$name,$email,$mob,$transId,$invId);
   $subject = str_replace("#COMPANY_NAME#", $arr[2], $subject);
   
	
	$emailMsg = str_replace($placeholders, $replacedData, $contents);
	
   $email = 'ahmedjavedsw15@gmail.com';
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $arr[4]);
   }
   }
   
   function withdrawEmail($paymentId, $arr, $objDBCD14)
   {
	   
	$row = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName, OrderPaymentId, OrderPrice,Email,OrderPrice, A.Fee,CustomerId, Amount, B.PaymentMethod AS PaymentMode, Amount, PaymentStatus, PayerEmail, TransactionId, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate,  Currency, ByAdmin,  PaymentMethodId, A.FLAT FROM tbl_gf_order_payments A LEFT JOIN  tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) WHERE OrderPaymentId = '$paymentId'");
	
	$email = $row->Email;
	//$email = 'ahmedjavedsw15@gmail.com';
	
   if($email != '')
   {
	$merchantName = $row->FirstName . ' ' .	$row->LastName;    
   $currency = '$';	   
   $cartAmount = roundMe($row->Amount).' '.$currency;
   $shippingAmount = roundMe($row->Amount).' '.$currency;
   $fee = roundMe($row->Fee);
   $total = roundMe($row->Amount);
   $withdrawAmount = roundMe($row->OrderPrice);
   $flat = roundMe($row->FLAT);
   $cart = '';
   $rsFields = $objDBCD14->query("SELECT * FROM tbl_gf_invoice_withdraw_details WHERE InvId = '$paymentId'");
   
   
			$cart.='<tr>
              <td>
                     <div style="">
                     </div>
                     <div style="float: right; width: 100%">
						  <table border="0" cellpadding="0" cellspacing="0" style="width:98%">
						<tbody>';
						
						$cart.='<tr>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px"><span class="il">Merchant Name</span></p>
							</td>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px">'.$merchantName.'</p>
							</td>
						</tr>';
						
						$cart.='<tr>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px"><span class="il">Payment Method</span></p>
							</td>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px">'.$row->PaymentMode.'</p>
							</td>
						</tr>';
						
						while($rowFld = $objDBCD14->fetchNextObject($rsFields)) {
							$cart.='<tr>
								<td style="vertical-align:top; height: 30px;">
								<p style="margin-left:15px;margin-right:15px"><span class="il">'.$rowFld->MetaKey.'</span></p>
								</td>
								<td style="vertical-align:top; height: 30px;">
								<p style="margin-left:15px;margin-right:15px">'.$rowFld->MetaValue.'</p>
								</td>
							</tr>';
						}
						$cart.='</tbody>
					</table>
                         <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 30px;">
                          <tbody>
							 <tr>
								<td>
								<table cellpadding="0" cellspacing="0" style="border-bottom:1px solid #ebebeb;font-size:12px;padding:4px;width:100%">
									<tbody>
										<tr>
											<td>Fee</td>
											<td style="text-align:right">'.$fee.$currency.'</td>
										</tr>
									</tbody>
								</table>
								<table cellpadding="0" cellspacing="0" style="border-bottom:1px solid #ebebeb;font-size:12px;padding:4px;width:100%">
									<tbody>
										<tr>
											<td>Flat</td>
											<td style="text-align:right">'.$flat.$currency.'</td>
										</tr>
									</tbody>
								</table>

							<table cellpadding="0" cellspacing="0" style="border-bottom:1px solid #222222;border-top:1px solid #222222;color:#222222;font-size:12px;font-weight:bold;padding:6px 4px;width:100%">
								<tbody>
									<tr>
										<td>Amount withdraw</td>
										<td style="text-align:right">'.$withdrawAmount.'$</td>
									</tr>
								</tbody>
							</table>
							<table cellpadding="0" cellspacing="0" style="border-bottom:1px solid #222222;border-top:1px solid #222222;color:#222222;font-size:12px;font-weight:bold;padding:6px 4px;width:100%">
								<tbody>
									<tr>
										<td>Total Amount</td>
										<td style="text-align:right">'.$total.'$</td>
									</tr>
								</tbody>
							</table>
								</td>
							</tr>
   					</tbody>
   				</table>
                     </div>
                 </td>
             </tr>';
			 
   $name = $row->FirstName . ' ' . $row->LastName;
   list($subject, $contents, $sendCopy) = getEmailContents('50', $objDBCD14);			
   $placeholders  = array("#CART#",'#FIRST_NAME#');
   $replacedData = array($cart,$name);
   $subject = str_replace("#COMPANY_NAME#", $arr[2], $subject);
   
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $arr[4]);
   
   telegramInformToAdmin($objDBCD14,4,$paymentId);
   //sendMail($objDBCD14, 'ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $subject, $emailMsg, $arr[4]);
   }
   }
   
   function withdrawEmailUpdate($paymentId, $arr, $objDBCD14)
   {
	 	 
	$row = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName, OrderPaymentId, Email,OrderPrice, A.Fee,CustomerId, Amount, B.PaymentMethod AS PaymentMode, Amount, C.PaymentStatus, PayerEmail, TransactionId, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate,  Currency, ByAdmin,  PaymentMethodId FROM tbl_gf_order_payments A LEFT JOIN  tbl_gf_payment_status C ON (C.PaymentStatusId = A.PaymentStatus) LEFT JOIN  tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) WHERE OrderPaymentId = '$paymentId'");
	
	$email = $row->Email;
	
	//$email = 'ahmedjavedsw15@gmail.com';
	
   if($email != '')
   {
   $merchantName = $row->FirstName . ' ' .	$row->LastName; 
   $currency = '$';	   
   $cartAmount = roundMe($row->Amount).' '.$currency;
   $shippingAmount = roundMe($row->Amount).' '.$currency;
   $fee = roundMe($row->Fee);
   $total = roundMe($row->Amount);
   $withdrawAmount = roundMe($row->OrderPrice);
   $comments = $row->Comments;
   $transactionId = $row->TransactionId;
   $status = $row->PaymentStatus;
   
   $cart = '';
   $rsFields = $objDBCD14->query("SELECT * FROM tbl_gf_invoice_withdraw_details WHERE InvId = '$paymentId'");
	
		
	$cart.='<tr>
              <td>
                     <div style="">
                     </div>
                     <div style="float: right; width: 100%">
						  <table border="0" cellpadding="0" cellspacing="0" style="width:98%">
						<tbody>';
						
						$cart.='<tr>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px"><span class="il">Merchant Name</span></p>
							</td>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px">'.$merchantName.'</p>
							</td>
						</tr>';
						
						$cart.='<tr>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px"><span class="il">Transaction Id</span></p>
							</td>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px">'.$transactionId.'</p>
							</td>
	`					</tr>';
						
						$cart.='<tr>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px"><span class="il">Payment Mehod</span></p>
							</td>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px">'.$row->PaymentMode.'</p>
							</td>
						</tr>';
						

						$cart.='<tr>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px"><span class="il">Status</span></p>
							</td>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px">'.$status.'</p>
							</td>
						</tr>';
						

						$cart.='<tr>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px"><span class="il">Comments</span></p>
							</td>
							<td style="vertical-align:top; height: 30px;">
							<p style="margin-left:15px;margin-right:15px">'.$comments.'</p>
							</td>
						</tr>';
						
						while($rowFld = $objDBCD14->fetchNextObject($rsFields)) {
							$cart.='<tr>
								<td style="vertical-align:top; height: 30px;">
								<p style="margin-left:15px;margin-right:15px"><span class="il">'.$rowFld->MetaKey.'</span></p>
								</td>
								<td style="vertical-align:top; height: 30px;">
								<p style="margin-left:15px;margin-right:15px">'.$rowFld->MetaValue.'</p>
								</td>
							</tr>';
						}
						$cart.='</tbody>
					</table>
                        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 30px;">
						  <tbody>
								<tr>
									<td>Fee</td>
									<td style="text-align:right">'.$fee.$currency.'</td>
								</tr>
							</tbody>
						</table>

						<table cellpadding="0" cellspacing="0" style="border-bottom:1px solid #222222;border-top:1px solid #222222;color:#222222;font-size:12px;font-weight:bold;padding:6px 4px;width:100%">
							<tbody>
								<tr>
									<td>Amount withdraw</td>
									<td style="text-align:right">'.$withdrawAmount.'$</td>
								</tr>
							</tbody>
						</table>
						<table cellpadding="0" cellspacing="0" style="border-bottom:1px solid #222222;border-top:1px solid #222222;color:#222222;font-size:12px;font-weight:bold;padding:6px 4px;width:100%">
							<tbody>
								<tr>
									<td>Total Amount</td>
									<td style="text-align:right">'.$total.'$</td>
								</tr>
							</tbody>
						</table>
								</td>
							</tr>';
		
   $name = $row->FirstName . ' ' . $row->LastName;
   list($subject, $contents, $sendCopy) = getEmailContents('51', $objDBCD14);			
   $placeholders  = array("#CART#",'#FIRST_NAME#');
   $replacedData = array($cart,$name);
   $subject = str_replace("#COMPANY_NAME#", $arr[2], $subject);
   
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $arr[4]);
   }
   }
   function storeLinkEnable($custId, $arr, $objDBCD14)
   {
	
	   $rsStore = $objDBCD14->queryUniqueObject("SELECT CustomerId,CONCAT(`FirstName`, ' ', `LastName`) as Name, FirstName, LastName,StoreConcatLink FROM tbl_gf_customers WHERE CustomerId = '$custId'");
	
	   $emailMsg = '';
	   if (isset($rsStore->CustomerId) && $rsStore->CustomerId != '')
	   {
		   $customerId = $rsStore->CustomerId;
		   $storeConcatLink = $rsStore->StoreConcatLink;
		   $cName = $rsStore->Name;
		   
		   $fullNameLink = $rsStore->FirstName . '_' . $rsStore->LastName;
		   $fullNameLink = str_replace(' ','-',strtolower($fullNameLink));
		   $linkStore = getDomainName().'/web/'.$storeConcatLink;   
	
	   }
	   if($customerId != '')
	   {
			// Get All Packages
			$qryPckg = "SELECT * FROM tbl_gf_plans_packages_prices WHERE IsStore ='1'";
			$rowItems = $objDBCD14->query($qryPckg);
			$count = $objDBCD14->numRows($rowItems);
			
			$emailMsg .= '
			<p style="background:#dff0d8;border:1px solid #0097d8;font:normal 14px Arial,Helvetica,sans-serif;color:#3c763d;border-radius:4px;margin:0 0 20px 0;padding:15px">
			
			Store link is <b>Enabled</b> <br/> <br/> Link <b><a href="'.$linkStore.'">'.$linkStore.'</a></b> <br/>
			<b>Merchant Name" '.$cName.'</b>
			</p>
			
			
			<div style="background: #fff; padding:15px 10px 40px 10px; text-align:left">
			<h4>In order to add more services, Please check below packages. </h4>
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="  ">
				
			   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
				  
				  <tr>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">
						Title
					 </th>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Services</th>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Days</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Description</th>
					
				  </tr>
			   </thead>
			   <tbody>';
			   

			   while($row = $objDBCD14->fetchNextObject($rowItems)){
				 
			    $pattern = "/<p[^>]*><\\/p[^>]*>/"; // regular expression
				$desc = preg_replace($pattern, '', $row->Description);
				
			   $emailMsg .= '<tr>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						<a href="'.getDomainName().'/shop-packages.php?type=store">'.$row->Title.'</a>                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->NoOfServices.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Price.'$</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Days.'</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$desc.'</td>
				  </tr>';
			   }
			    
			   $emailMsg .= '</tbody>
			</table></div>';
			
			$emailMsg = str_replace('<ul>','<ul style="padding:0px;">',$emailMsg);
			
			//$email = 'ahmedjavedsw15@gmail.com';
			// Customer
			sendGeneralEmail($email, $arr[0], $arr[1], $cName, 'Store Enable '.$arr[2], '', $emailMsg, $objDBCD14);
			
			// Main Admin
			sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Store Enable '.$arr[2], '', $emailMsg, $objDBCD14);
			
	   }
   }
   function newShopStoreOrderEmail($orderId, $arr, $objDBCD14, $supplierEmail = '',$BASE_URL='')
   {
	
		$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
		$imageDef = '/uplds1/'.$rowSettings->StoreDefaultImage;
		
	   $rsOrder = $objDBCD14->queryUniqueObject("SELECT A.Id, A.InvoiceId,A.StoreId,OP.*,P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders A 
			JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
			JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
			WHERE A.Id = '$orderId' AND OP.PaymentStatus = 2 AND OP.IsStore = 1");
	
	   $cart = $emailMsg = '';
	   if (isset($rsOrder->InvoiceId) && $rsOrder->InvoiceId != '')
	   {
		   $storeId = $rsOrder->StoreId;
		   $invoiceId = $rsOrder->InvoiceId;
		   $mobNo = $rsOrder->CustPhone;
		   $gateway = $rsOrder->PaymentMethod;
		   
		   
		   $rsStore = $objDBCD14->queryUniqueObject("SELECT Phone as 'StoreOwnerNo', A.UserName , CONCAT(FirstName, '', LastName) AS UName , StoreConcatLink, FirstName , LastName FROM tbl_gf_customers A WHERE A.CustomerId = '$storeId'");
		   
		   $storeEmail = $rsStore->UserName;
		   $storeName = $rsStore->StoreConcatLink;
		   $ownerNo = $rsStore->StoreOwnerNo;

		   $fullNameLink = $rsStore->FirstName . '_' . $rsStore->LastName;
		   $fullNameLink = str_replace(' ','-',strtolower($fullNameLink));
		   $linkStore = getDomainName().'/web/'.$storeName;   
	
		   $total = $rsOrder->Amount;
		   $subTotal = $rsOrder->OrderPrice;
		   $fee = $rsOrder->Fee;
		   $flat = $rsOrder->Flat;
		   $vat = $rsOrder->Vat;
		   $orderNo = $rsOrder->Id;
		   $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
		   $email = $rsOrder->Email;
		   $transactionId = $rsOrder->TransactionId;
		   $shpAmount = $rsOrder->ShippingAmount;
		   //$email = 'ahmedjavedsw15@gmail.com';
		   
		   $feesTotal = $fee+$vat+$flat;
		   $currency = '$';
	   }
	   if($invoiceId != '')
	   {
		   $cartAmount = roundMe($rsOrder->Amount).' '.$currency;
		   $orderAmount = roundMe($rsOrder->Amount).' '.$currency;
		   
		    $codes = $codesHtml = '';
			
			// Get All orders based on INVOICE ID
			$qryCart = "SELECT oi.* ,ss.ServiceTitle, ss.Pic, o.UniqueOrderId, o.ShpId,o.ShpAmount FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId WHERE o.InvoiceId ='".$invoiceId."'";
			
			$rowItems = $objDBCD14->query($qryCart);
			$count = $objDBCD14->numRows($rowItems);
			
			$shpQty  = 0;
			$shpAmt   = '';

			$htmlAdmin = '<p style=" margin: 6px 0px; ">Store Name: '.$storeName.'</p>';
			
			$emailMsg .= '
			<p style="background:#dff0d8;border:1px solid #0097d8;font:normal 14px Arial,Helvetica,sans-serif;color:#3c763d;border-radius:4px;margin:0 0 20px 0;padding:15px">
				Payment has been added successfully for Invoice # '.$invoiceId.' <b>PAID</b>
			</p>
			
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 40px 10px; text-align:left">
			   <thead style="border:1px solid #e5e5e5;background-color:#ffffff">
				  <tr style="background: #f4f4f4;">
					 
					 <th style="text-align:left;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color: #4a4444;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;width:50%;">
						<p style="margin:6px 0px"> Store Details </p>
					 </th>
					 
					 <th style="text-align:left;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color: #645959;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;width:50%;">
						 <p style="margin:6px 0px"> Payment Details </p>
					</th>
				  </tr>
				  <tr>
					 
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px; width: 50%;">
						#HTMLADMIN#
						<p style=" margin: 6px 0px; ">Store Link: <a style="color: #1EAAE7 !important; " target="_blank" href="'.$linkStore.'"> '.$linkStore.'</a> </p>
					 </th>
					 
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;  width: 50%;">
						 <p style=" margin: 6px 0px; ">Customer Name: '.$cName.'</p>
						 <p style=" margin: 6px 0px; ">Email: '.$email.'</p>
						 <p style=" margin: 6px 0px; ">Mobile #:  '.$mobNo.'</p>
						 <p style=" margin: 6px 0px; ">Transaction ID:  '.$transactionId.'</p>
						 <p style=" margin: 6px 0px; ">Gateway Details:  '.$gateway.'</p>
						 
					 </th>
				  </tr>
				</thead>
			</table>
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 40px 10px; text-align:left">
			   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
				  <tr>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Order Id</th>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Image</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Custom Fields</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Qty</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Amount</th>
					
				  </tr>
			   </thead>
			   <tbody>';
			   

			   while($row = $objDBCD14->fetchNextObject($rowItems)){
				   
				if($row->ShpId > 0 && $row->ShpAmount > 0){

					$shpQty = $shpQty+1;
					$shpAmt += $row->ShpAmount;
				}
				

			   $image = $BASE_URL.'/'.$imageDef;
			   if(str_replace(' ','',$row->Pic)){
					$image = $BASE_URL.'/uplds1/'.$row->Pic;	
			   }
			   
			   $qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
				
				$rowFields = $objDBCD14->query($qryFields);
				$countFields = $objDBCD14->numRows($rowFields);
				$fields = '-';
			    if($countFields > 0){
					$fields = '';
					while($rowField = $objDBCD14->fetchNextObject($rowFields)){
						$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
					}
				}
			   
			   $emailMsg .= '<tr>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->UniqueOrderId.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						<img src="'.$image.'" width="60px"></img>                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->ServiceTitle.'                                                            
					 </td>
					
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$fields.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Price.'$</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty.'</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty*$row->Price.'$</td>
				  </tr>';
			   }
			   
			   $emailMsg .= '<tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Sub Total: '.$subTotal.'$</td>
				  </tr>';
				
			   $emailMsg .= '
				  <tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Fee: '.$feesTotal.'$</td>
				  </tr>';
				
				if($shpQty > 0){
					$emailMsg .= '<tr>
							<td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Shipping Fee: '.$shpAmount.'$</td>
						</tr>';
				}  
			   $emailMsg .= '
				  <tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Total: '.$orderAmount.'</td>
				  </tr>';
				  
			   $emailMsg .= '</tbody>
			</table>';
			// Send Completed Email only if pre-codes set to AUTO
			
			$highlightTextAdmin = '';
			
			$emailMsgStore = str_replace('#NOTE#','',$emailMsg);
			$emailMsgStore = str_replace('#HTMLADMIN#','',$emailMsgStore);
			
			$emailMsgCustomer = str_replace('#NOTE#','',$emailMsg);
			$emailMsgCustomer = str_replace('#HTMLADMIN#','',$emailMsgCustomer);
			
			$emailMsgAdmin = str_replace('#NOTE#',$highlightTextAdmin,$emailMsg);
			$emailMsgAdmin = str_replace('#HTMLADMIN#',$htmlAdmin,$emailMsgAdmin);
			
			//$email = 'ahmedjavedsw15@gmail.com';
			sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $storeName, 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsgStore, $objDBCD14);
			
			sendGeneralEmail($storeEmail, $arr[0], $arr[1], $storeName, 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsgStore, $objDBCD14);
			
			// Customer
			sendGeneralEmail($email, $arr[0], $arr[1], $cName, 'Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsgCustomer, $objDBCD14);
			
			// Main Admin
			sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsgAdmin, $objDBCD14);
			
			telegramInformToAdmin($objDBCD14,3,$invoiceId);
			
			$rowSettings = $objDBCD14->queryUniqueObject('SELECT MobNewOrder,WaNewOrder FROM tbl_gf_email_settings WHERE Id = 1');
			$mobTest = 'Hi '.$storeName.', New order #'.$invoiceId.' has been placed.';

			if($ownerNo){
				if($rowSettings->WaNewOrder == 1){
					sendTwilioWhatsAppMessage($ownerNo,$mobTest);
				}
				if($rowSettings->MobNewOrder == 1){
					sendTwilioMobileMessage($ownerNo,$mobTest);
				}
			}
			
	   }
   }
   
   
   function storeOrderReminderEmail($orderId, $arr, $objDBCD14, $supplierEmail = '',$BASE_URL='', $messageDynamic, $dynamicSubject)
   {
	
		$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
		$imageDef = '/uplds1/'.$rowSettings->StoreDefaultImage;
		
	   $rsOrder = $objDBCD14->queryUniqueObject("SELECT A.Id, A.InvoiceId,A.StoreId,OP.*,P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders A 
			JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
			JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
			WHERE A.Id = '$orderId' AND OP.PaymentStatus = 2 AND OP.IsStore = 1");
	
	   $cart = $emailMsg = '';
	   if (isset($rsOrder->InvoiceId) && $rsOrder->InvoiceId != '')
	   {
		   $storeId = $rsOrder->StoreId;
		   $invoiceId = $rsOrder->InvoiceId;
		   $mobNo = $rsOrder->CustPhone;
		   $gateway = $rsOrder->PaymentMethod;
		   
		   
		   $rsStore = $objDBCD14->queryUniqueObject("SELECT Phone as 'StoreOwnerNo', A.UserName , CONCAT(FirstName, '', LastName) AS UName , StoreConcatLink, FirstName , LastName FROM tbl_gf_customers A WHERE A.CustomerId = '$storeId'");
		   
		   $storeEmail = $rsStore->UserName;
		   $storeName = $rsStore->StoreConcatLink;
		   $ownerNo = $rsStore->StoreOwnerNo;

		   $fullNameLink = $rsStore->FirstName . '_' . $rsStore->LastName;
		   $fullNameLink = str_replace(' ','-',strtolower($fullNameLink));
		   $linkStore = getDomainName().'/web/'.$storeName;   
	
		   $total = $rsOrder->Amount;
		   $subTotal = $rsOrder->OrderPrice;
		   $fee = $rsOrder->Fee;
		   $flat = $rsOrder->Flat;
		   $vat = $rsOrder->Vat;
		   $orderNo = $rsOrder->Id;
		   $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
		   $email = $rsOrder->Email;
		   $transactionId = $rsOrder->TransactionId;
		   $shpAmount = $rsOrder->ShippingAmount;
		   //$email = 'ahmedjavedsw15@gmail.com';
		   
		   $feesTotal = $fee+$vat+$flat;
		   $currency = '$';
	   }
	   if($invoiceId != '')
	   {
		   $cartAmount = roundMe($rsOrder->Amount).' '.$currency;
		   $orderAmount = roundMe($rsOrder->Amount).' '.$currency;
		   
		    $codes = $codesHtml = '';
			
			// Get All orders based on INVOICE ID
			$qryCart = "SELECT oi.* ,ss.ServiceTitle, ss.Pic, o.UniqueOrderId, o.ShpId,o.ShpAmount FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId WHERE o.InvoiceId ='".$invoiceId."'";
			
			$rowItems = $objDBCD14->query($qryCart);
			$count = $objDBCD14->numRows($rowItems);
			
			$shpQty  = 0;
			$shpAmt   = '';

			$htmlAdmin = '<p style=" margin: 6px 0px; ">Store Name: '.$storeName.'</p>';
			
			$emailMsg .= '
			<p style="background:#ee261040;border:1px solid #d80000;font:normal 14px Arial,Helvetica,sans-serif;color:#d80000;border-radius:4px;margin:0 0 20px 0;padding:15px">
				<b>'.$messageDynamic.'</b>
			</p>
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 40px 10px; text-align:left">
			   <thead style="border:1px solid #e5e5e5;background-color:#ffffff">
				  <tr style="background: #f4f4f4;">
					 
					 <th style="text-align:left;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color: #4a4444;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;width:50%;">
						<p style="margin:6px 0px"> Store Details </p>
					 </th>
					 
					 <th style="text-align:left;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color: #645959;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;width:50%;">
						 <p style="margin:6px 0px"> Payment Details </p>
					</th>
				  </tr>
				  <tr>
					 
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px; width: 50%;">
						#HTMLADMIN#
						<p style=" margin: 6px 0px; ">Store Link: <a style="color: #1EAAE7 !important; " target="_blank" href="'.$linkStore.'"> '.$linkStore.'</a> </p>
					 </th>
					 
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;  width: 50%;">
						 <p style=" margin: 6px 0px; ">Customer Name: '.$cName.'</p>
						 <p style=" margin: 6px 0px; ">Email: '.$email.'</p>
						 <p style=" margin: 6px 0px; ">Mobile #:  '.$mobNo.'</p>
						 <p style=" margin: 6px 0px; ">Transaction ID:  '.$transactionId.'</p>
						 <p style=" margin: 6px 0px; ">Gateway Details:  '.$gateway.'</p>
						 
					 </th>
				  </tr>
				</thead>
			</table>
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 40px 10px; text-align:left">
			   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
				  <tr>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Order Id</th>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Image</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Custom Fields</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Qty</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Amount</th>
					
				  </tr>
			   </thead>
			   <tbody>';
			   

			   while($row = $objDBCD14->fetchNextObject($rowItems)){
				   
				if($row->ShpId > 0 && $row->ShpAmount > 0){

					$shpQty = $shpQty+1;
					$shpAmt += $row->ShpAmount;
				}
				

			   $image = $BASE_URL.'/'.$imageDef;
			   if(str_replace(' ','',$row->Pic)){
					$image = $BASE_URL.'/uplds1/'.$row->Pic;	
			   }
			   
			   $qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
				
				$rowFields = $objDBCD14->query($qryFields);
				$countFields = $objDBCD14->numRows($rowFields);
				$fields = '-';
			    if($countFields > 0){
					$fields = '';
					while($rowField = $objDBCD14->fetchNextObject($rowFields)){
						$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
					}
				}
			   
			   $emailMsg .= '<tr>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->UniqueOrderId.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						<img src="'.$image.'" width="60px"></img>                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->ServiceTitle.'                                                            
					 </td>
					
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$fields.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Price.'$</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty.'</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty*$row->Price.'$</td>
				  </tr>';
			   }
			   
			   $emailMsg .= '<tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Sub Total: '.$subTotal.'$</td>
				  </tr>';
				
			   $emailMsg .= '
				  <tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Fee: '.$feesTotal.'$</td>
				  </tr>';
				
				if($shpQty > 0){
					$emailMsg .= '<tr>
							<td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Shipping Fee: '.$shpAmount.'$</td>
						</tr>';
				}  
			   $emailMsg .= '
				  <tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Total: '.$orderAmount.'</td>
				  </tr>';
				  
			   $emailMsg .= '</tbody>
			</table>';
			// Send Completed Email only if pre-codes set to AUTO
			
			$highlightTextAdmin = '';
			
			$emailMsgStore = str_replace('#NOTE#','',$emailMsg);
			$emailMsgStore = str_replace('#HTMLADMIN#','',$emailMsgStore);
			
			$emailMsgCustomer = str_replace('#NOTE#','',$emailMsg);
			$emailMsgCustomer = str_replace('#HTMLADMIN#','',$emailMsgCustomer);
			
			$emailMsgAdmin = str_replace('#NOTE#',$highlightTextAdmin,$emailMsg);
			$emailMsgAdmin = str_replace('#HTMLADMIN#',$htmlAdmin,$emailMsgAdmin);
			
			//$email = 'ahmedjavedsw15@gmail.com';
			sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $storeName, $dynamicSubject .' '.$arr[2], '', $emailMsgStore, $objDBCD14);
			
			//sendGeneralEmail($storeEmail, $arr[0], $arr[1], $storeName, 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsgStore, $objDBCD14);
			
			// Customer
			//sendGeneralEmail($email, $arr[0], $arr[1], $cName, 'Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsgCustomer, $objDBCD14);
			
			// Main Admin
			//sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsgAdmin, $objDBCD14);
			
			//telegramInformToAdmin($objDBCD14,3,$invoiceId);
			
			$rowSettings = $objDBCD14->queryUniqueObject('SELECT MobNewOrder,WaNewOrder FROM tbl_gf_email_settings WHERE Id = 1');
			$mobTest = 'Hi '.$storeName.', New order #'.$invoiceId.' has been placed.';

			if($ownerNo){
				if($rowSettings->WaNewOrder == 1){
					//sendTwilioWhatsAppMessage($ownerNo,$mobTest);
				}
				if($rowSettings->MobNewOrder == 1){
					//sendTwilioMobileMessage($ownerNo,$mobTest);
				}
			}
			
	   }
   }

   function newMainSiteShopOrderEmailAdmin($paymentId, $arr, $objDBCD14, $supplierEmail = '',$BASE_URL='')
   {
	
		$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
		$imageDef = '/uplds1/'.$rowSettings->StoreDefaultImage;
		
		
		$rsOrders = $objDBCD14->query("SELECT A.*,OP.CustPhone,OP.OrderPaymentId,OP.Amount,OP.OrderPrice,OP.Flat,OP.Vat,OP.Email,OP.Fee,OP.FirstName,OP.LastName,OP.TransactionId,P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders A 
		JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
		JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
		WHERE A.InvoiceId = '$paymentId'");
		
		$count = $objDBCD14->numRows($rsOrders);
		$cart = $emailMsg = '';
		while($rsOrder = $objDBCD14->fetchNextObject($rsOrders)){
	    
		   $storeId = $rsOrder->StoreId;
		   $invoiceId = $rsOrder->InvoiceId;
		   $mobNo = $rsOrder->CustPhone;
		   $gateway = $rsOrder->PaymentMethod;
		   
		   $total = $rsOrder->Amount;
		   $subTotal = $rsOrder->OrderPrice;
		   $fee = $rsOrder->Fee;
		   $flat = $rsOrder->Flat;
		   $vat = $rsOrder->Vat;
		   $orderNo = $rsOrder->Id;
		   $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
		   $email = $rsOrder->Email;
		   $transactionId = $rsOrder->TransactionId;
		   //$email = 'ahmedjavedsw15@gmail.com';
		   
		   $feesTotal = $fee+$vat+$flat;
		   $currency = '$';
		   
		   $cartAmount = roundMe($rsOrder->Amount).' '.$currency;
		   $orderAmount = roundMe($rsOrder->Amount).' '.$currency;
	   }
	   if($count != '')
	   {
		   
		    $codes = $codesHtml = '';
			
			// Get All orders based on INVOICE ID
			$qryCart = "SELECT CONCAT(c.FirstName, ' ', c.LastName) AS StoreName, c.StoreConcatLink, ss.CustId as StoreId, oi.* ,ss.ServiceTitle, ss.Pic, o.UniqueOrderId FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId LEFT JOIN tbl_gf_customers as c on c.CustomerId = ss.CustId WHERE o.InvoiceId ='".$invoiceId."'";
			
			$rowItems = $objDBCD14->query($qryCart);
			$count = $objDBCD14->numRows($rowItems);
			
			$emailMsg .= '
			<p style="background:#dff0d8;border:1px solid #0097d8;font:normal 14px Arial,Helvetica,sans-serif;color:#3c763d;border-radius:4px;margin:0 0 20px 0;padding:15px">
				Payment has been added successfully for Invoice # '.$invoiceId.' <b>PAID</b>
			</p>
			
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 10px 10px; text-align:left">
			   <thead style="border:1px solid #e5e5e5;background-color:#ffffff">
				  <tr style="background: #f4f4f4;">
					 
					 <th style="text-align:left;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color: #645959;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;width:50%;">
						 <p style="margin:6px 0px"> Payment Details </p>
					</th>
				  </tr>
				  <tr>
					 
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;  width: 50%;">
						 <p style=" margin: 6px 0px; ">Customer Name: '.$cName.'</p>
						 <p style=" margin: 6px 0px; ">Email: '.$email.'</p>
						 <p style=" margin: 6px 0px; ">Mobile #:  '.$mobNo.'</p>
						 <p style=" margin: 6px 0px; ">Transaction ID:  '.$transactionId.'</p>
						 <p style=" margin: 6px 0px; ">Gateway Details:  '.$gateway.'</p>
						 
					 </th>
				  </tr>
				</thead>
			</table>
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 10px 10px; text-align:left">
			   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
				  <tr>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Order Id</th>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Image</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Custom Fields</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Qty</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Amount</th>
					
				  </tr>
			   </thead>
			   <tbody>';
			   
			   $customArray = array();
			   while($row = $objDBCD14->fetchNextObject($rowItems)){
				  $customArray[] = $row;		
			   }
			
			$j = 0;	
			foreach($customArray as $row){
			   $newStoreHtml = $storeLink = $storeName = '';
				   
				if($j == 0){
					 
					$storeLink = getDomainName().'/web/'.$row->StoreConcatLink;	
					 $storeName = $row->StoreName;	
					 $newStoreHtml = '<tr>
					 <td colspan="7" style="font-family: Arial,Helvetica,sans-serif; font-size: 13px; padding: 11px 4px; border: 1px solid #e5e5e5; border-width: 0 1px 1px 1px; background: #f5f5f547;">
					 <p style="margin: 3px 0px;">Store Name: '.$storeName.' </p>
					 <p style="margin: 3px 0px;"> Store Link: <a href="'.$storeLink.'">'.$storeLink.'</a></p>
					 </td>
				   </tr>';  
				 }
				 else if($row->StoreId != $customArray[$j-1]->StoreId){
					 
					 $storeLink = getDomainName().'/web/'.$row->StoreConcatLink;	
					 $storeName = $row->StoreName;	
					 $newStoreHtml = '<tr>
					 <td colspan="7" style="font-family: Arial,Helvetica,sans-serif; font-size: 13px; padding: 11px 4px; border: 1px solid #e5e5e5; border-width: 0 1px 1px 1px; background: #f5f5f547;">
					 <p style="margin: 3px 0px;">Store Name: '.ucwords($storeName).' </p>
					 <p style="margin: 3px 0px;"> Store Link: <a href="'.$storeLink.'">'.$storeLink.'</a></p>
					 </td>
				   </tr>';  
				 }
			   
			   $image = $BASE_URL.'/'.$imageDef;
			   if(str_replace(' ','',$row->Pic)){
					$image = $BASE_URL.'uplds1/'.$row->Pic;	
			   }
			   
			   $qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
				
				$rowFields = $objDBCD14->query($qryFields);
				$countFields = $objDBCD14->numRows($rowFields);
				$fields = '-';
			    if($countFields > 0){
					$fields = '';
					while($rowField = $objDBCD14->fetchNextObject($rowFields)){
						$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
					}
				}
			   
			   $emailMsg .= $newStoreHtml;
			   $emailMsg .= '<tr>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->UniqueOrderId.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						<img src="'.$image.'" width="60px"></img>                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->ServiceTitle.'                                                            
					 </td>
					
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$fields.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Price.'$</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty.'</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty*$row->Price.'$</td>
				  </tr>';
				  
				  $j++;
			   }
			   
			   $emailMsg .= '<tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Sub Total: '.$subTotal.'$</td>
				  </tr>';
				  
			   $emailMsg .= '
				  <tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Fee: '.$feesTotal.'$</td>
				  </tr>';
				  
			   $emailMsg .= '
				  <tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Total: '.$total.'$</td>
				  </tr>';
				  
				  
			   $emailMsg .= '</tbody>
			</table>';
			
			//$email = 'ahmedjavedsw15@gmail.com';
			//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], 'Ahmed Admin Invoice', 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsg, $objDBCD14);
			
			// Main Admin
			sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsg, $objDBCD14);
			
			telegramInformToAdmin($objDBCD14,2,$invoiceId);
			
	   }
   }
   function newMainSiteShopOrderEmailStoreOwners($paymentId, $arr, $objDBCD14, $supplierEmail = '',$BASE_URL='',$storeId='')
   {
	
		$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
		$imageDef = '/uplds1/'.$rowSettings->StoreDefaultImage;
		
		
		$rsOrders = $objDBCD14->query("SELECT A.*,OP.CustPhone,OP.OrderPaymentId,SOP.Amount,OP.Flat,OP.Vat,C.UserName as 'Email',OP.Email as 'CustomerEmail',CONCAT(C.FirstName, ' ', C.LastName) AS StoreName, C.Phone as 'StoreOwnerNo', OP.Fee,OP.FirstName,OP.LastName,OP.TransactionId,P.PaymentMethod FROM tbl_gf_store_orders A 
		JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
		JOIN tbl_gf_store_order_payments SOP ON A.InvoiceId = SOP.PaymentId 
		JOIN tbl_gf_customers C ON C.CustomerId = A.StoreId 
		JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
		WHERE A.InvoiceId = '$paymentId' AND A.StoreId = '$storeId'");
		
		$count = $objDBCD14->numRows($rsOrders);
		$cart = $emailMsg = '';
		while($rsOrder = $objDBCD14->fetchNextObject($rsOrders)){
	    
		   $storeName = $rsOrder->StoreName;
		   $storeId = $rsOrder->StoreId;
		   $invoiceId = $rsOrder->InvoiceId;
		   $mobNo = $rsOrder->CustPhone;
		   $ownerNo = $rsOrder->StoreOwnerNo;
		   $gateway = $rsOrder->PaymentMethod;
		   
		   $total = $rsOrder->Amount;
		   $subTotal = $rsOrder->Amount;
		   $fee = $rsOrder->Fee;
		   $flat = $rsOrder->Flat;
		   $vat = $rsOrder->Vat;
		   $orderNo = $rsOrder->Id;
		   $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
		   $email = $rsOrder->Email;
		   $emailCustomer = $rsOrder->CustomerEmail;
		   $transactionId = $rsOrder->TransactionId;
		   //$email = 'ahmedjavedsw15@gmail.com';
		   
		   $feesTotal = $fee+$vat+$flat;
		   $currency = '$';
		   
		   $cartAmount = roundMe($rsOrder->Amount).' '.$currency;
		   $orderAmount = roundMe($rsOrder->Amount).' '.$currency;
	   }
	   if($count != '')
	   {
		   
		    $codes = $codesHtml = '';
			
			// Get All orders based on INVOICE ID
			$qryCart = "SELECT CONCAT(c.FirstName, ' ', c.LastName) AS StoreName, c.StoreConcatLink, ss.CustId as StoreId, oi.* ,ss.ServiceTitle, ss.Pic, o.UniqueOrderId FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId LEFT JOIN tbl_gf_customers as c on c.CustomerId = ss.CustId WHERE o.InvoiceId ='".$invoiceId."' AND  o.StoreId ='".$storeId."'";
			
			$rowItems = $objDBCD14->query($qryCart);
			$count = $objDBCD14->numRows($rowItems);
			
			$emailMsg .= '
			<p style="background:#dff0d8;border:1px solid #0097d8;font:normal 14px Arial,Helvetica,sans-serif;color:#3c763d;border-radius:4px;margin:0 0 20px 0;padding:15px">
				Payment has been added successfully for Invoice # '.$invoiceId.' <b>PAID</b>
			</p>
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 40px 10px; text-align:left">
			   <thead style="border:1px solid #e5e5e5;background-color:#ffffff">
				  <tr style="background: #f4f4f4;">
					 
					 <th style="text-align:left;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color: #645959;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;width:50%;">
						 <p style="margin:6px 0px"> Payment Details </p>
					</th>
				  </tr>
				  <tr>
					 
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px;  width: 50%;">
						 <p style=" margin: 6px 0px; ">Customer Name: '.$cName.'</p>
						 <p style=" margin: 6px 0px; ">Email: '.$emailCustomer.'</p>
						 <p style=" margin: 6px 0px; ">Mobile #:  '.$mobNo.'</p>
						 <p style=" margin: 6px 0px; ">Transaction ID:  '.$transactionId.'</p>
						 <p style=" margin: 6px 0px; ">Gateway Details:  '.$gateway.'</p>
						 
					 </th>
				  </tr>
				</thead>
			</table>
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 10px 10px; text-align:left">
			   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
				  <tr>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Order Id</th>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Image</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Custom Fields</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Qty</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Amount</th>
					
				  </tr>
			   </thead>
			   <tbody>';
			   
			   $customArray = array();
			   while($row = $objDBCD14->fetchNextObject($rowItems)){
				  $customArray[] = $row;		
			   }
			
			$j = 0;	
			foreach($customArray as $row){
			   
			   $image = $BASE_URL.'/'.$imageDef;
			   if(str_replace(' ','',$row->Pic)){
					$image = $BASE_URL.'uplds1/'.$row->Pic;	
			   }
			   
			   $qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
				
				$rowFields = $objDBCD14->query($qryFields);
				$countFields = $objDBCD14->numRows($rowFields);
				$fields = '-';
			    if($countFields > 0){
					$fields = '';
					while($rowField = $objDBCD14->fetchNextObject($rowFields)){
						$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
					}
				}
			   
			   $emailMsg .= '<tr>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->UniqueOrderId.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						<img src="'.$image.'" width="60px"></img>                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->ServiceTitle.'                                                            
					 </td>
					
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$fields.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Price.'$</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty.'</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty*$row->Price.'$</td>
				  </tr>';
				  
				  $j++;
			   }
			   
			   $emailMsg .= '<tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Total: '.$subTotal.'$</td>
				  </tr>';
			
			   $emailMsg .= '</tbody>
			</table>';
			
			// Send Completed Email only if pre-codes set to AUTO
			
			//$email = 'ahmedjavedsw15@gmail.com';
			//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], 'Ahmed Store Invoice', 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsg, $objDBCD14);
				
			
			$rowSettings = $objDBCD14->queryUniqueObject('SELECT MobNewOrder,WaNewOrder FROM tbl_gf_email_settings WHERE Id = 1');
			$mobTest = 'Hi '.$storeName.', New order #'.$invoiceId.' has been placed.';
			if($ownerNo){
				
				if($rowSettings->WaNewOrder == 1){
					sendTwilioWhatsAppMessage($ownerNo,$mobTest);
				}
				if($rowSettings->MobNewOrder == 1){
					sendTwilioMobileMessage($ownerNo,$mobTest);
				}
			}
			// Store Owner
			sendGeneralEmail($email, $arr[0], $arr[1], $storeName, 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsg, $objDBCD14);
			
	   }
   }
  
   function newMainSiteShopOrderEmailPayer($paymentId, $arr, $objDBCD14, $supplierEmail = '',$BASE_URL='')
   {
	
		$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
		$imageDef = '/uplds1/'.$rowSettings->StoreDefaultImage;
		
		
		$rsOrders = $objDBCD14->query("SELECT A.*,OP.CustPhone,OP.OrderPaymentId,OP.Amount,OP.OrderPrice,OP.Flat,OP.Vat,OP.Email,OP.Fee,OP.FirstName,OP.LastName,OP.TransactionId,P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders A 
		JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
		JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
		WHERE A.InvoiceId = '$paymentId'");
		
		$count = $objDBCD14->numRows($rsOrders);
		$cart = $emailMsg = '';
		while($rsOrder = $objDBCD14->fetchNextObject($rsOrders)){
	    
		   $storeId = $rsOrder->StoreId;
		   $invoiceId = $rsOrder->InvoiceId;
		   $mobNo = $rsOrder->CustPhone;
		   $gateway = $rsOrder->PaymentMethod;
		   
		   $total = $rsOrder->Amount;
		   $subTotal = $rsOrder->OrderPrice;
		   $fee = $rsOrder->Fee;
		   $flat = $rsOrder->Flat;
		   $vat = $rsOrder->Vat;
		   $orderNo = $rsOrder->Id;
		   $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
		   $email = $rsOrder->Email;
		   $transactionId = $rsOrder->TransactionId;
		   $customername = $rsOrder->PayerName;
		   //$email = 'ahmedjavedsw15@gmail.com';
		   
		   $feesTotal = $fee+$vat+$flat;
		   $currency = '$';
		   
		   $cartAmount = roundMe($rsOrder->Amount).' '.$currency;
		   $orderAmount = roundMe($rsOrder->Amount).' '.$currency;
	   }
	   if($count != '')
	   {
		   
		    $codes = $codesHtml = '';
			
			// Get All orders based on INVOICE ID
			$qryCart = "SELECT c.CustomerId,CONCAT(c.FirstName, ' ', c.LastName) AS StoreName, c.StoreConcatLink, ss.CustId as StoreId, oi.* ,ss.ServiceTitle, ss.Pic, o.UniqueOrderId FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId LEFT JOIN tbl_gf_customers as c on c.CustomerId = o.CustomerId WHERE o.InvoiceId ='".$invoiceId."'";
			
			$rowItems = $objDBCD14->query($qryCart);
			$count = $objDBCD14->numRows($rowItems);
			
			$emailMsg .= '
			<p style="background:#dff0d8;border:1px solid #0097d8;font:normal 14px Arial,Helvetica,sans-serif;color:#3c763d;border-radius:4px;margin:0 0 20px 0;padding:15px">
				Payment has been added successfully for Invoice # '.$invoiceId.' <b>PAID</b>
			</p>
			
			<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 10px 10px; text-align:left">
			   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
				  <tr>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Order Id</th>
					 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Image</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
					 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Custom Fields</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Qty</th>
					 <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Amount</th>
					
				  </tr>
			   </thead>
			   <tbody>';
			   
			   $customArray = array();
			   while($row = $objDBCD14->fetchNextObject($rowItems)){
				  $customArray[] = $row;		
			   }
			
			$j = 0;	
			foreach($customArray as $row){
				
			   $customerId = $row->CustomerId;	
			   $newStoreHtml = $storeLink = $storeName = '';
				  
			   $image = $BASE_URL.'/'.$imageDef;
			   if(str_replace(' ','',$row->Pic)){
					$image = $BASE_URL.'uplds1/'.$row->Pic;	
			   }
			   
			   $qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
				
				$rowFields = $objDBCD14->query($qryFields);
				$countFields = $objDBCD14->numRows($rowFields);
				$fields = '-';
			    if($countFields > 0){
					$fields = '';
					while($rowField = $objDBCD14->fetchNextObject($rowFields)){
						$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
					}
				}
			   
			   $emailMsg .= $newStoreHtml;
			   $emailMsg .= '<tr>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->UniqueOrderId.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						<img src="'.$image.'" width="60px"></img>                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->ServiceTitle.'                                                            
					 </td>
					
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$fields.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Price.'$</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty.'</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty*$row->Price.'$</td>
				  </tr>';
				  
				  $j++;
			   }
			   
			   $emailMsg .= '<tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Sub Total: '.$subTotal.'$</td>
				  </tr>';
				  
			   $emailMsg .= '
				  <tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Fee: '.$feesTotal.'$</td>
				  </tr>';
				  
			   $emailMsg .= '
				  <tr>
					 <td colspan="7" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Total: '.$total.'$</td>
				  </tr>';
				  
				  
			   $emailMsg .= '</tbody>
			</table>';
			// Send Completed Email only if pre-codes set to AUTO
			
			//$email = 'ahmedjavedsw15@gmail.com';
			//sendGeneralEmail($email, $arr[0], $arr[1], $customername, 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsg, $objDBCD14);
			
		   $newCredits = $total;
		   $balance = '';
		   $ARR_KEYS = getDataEncKeys($objDBCD14);		
		   $rsCredits = $objDBCD14->queryUniqueObject("SELECT Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		   if (isset($rsCredits->Balance) && $rsCredits->Balance != '')
		   {
		   $balance = decryptFormData($rsCredits->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
		   }
		   
			$dtTm = setDtTmWRTYourCountry($objDBCD14);
			$category = 6;
			$comments = $hstDesc = 'Store Order Invoice# '.$invoiceId;
			$fees = $feesTotal;
			
				
			$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$newCredits', Description = '$hstDesc', 
   			HistoryDtTm = '$dtTm', CreditsLeft = '$balance', Comments = '$comments', Fee = '$fees', Type = '$category'");
	
			//$details = "INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$newCredits', Description = '$hstDesc', HistoryDtTm = '$dtTm', CreditsLeft = '$balance', Comments = '$comments', Fee = '$fees', Type = '$category'";

			//debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
			
			//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], 'Ahmed Customer Invoice', 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsg, $objDBCD14);
			
			sendGeneralEmail($email, $arr[0], $arr[1], $customername, 'Store Order Invoice# '.$invoiceId.' '.$arr[2], '', $emailMsg, $objDBCD14);
			
			
	   }
   }
   
   
   function newShopOrderEmail($paymentId, $arr, $objDBCD14, $supplierEmail = '',$BASE_URL='')
   {
   
	$rsOrder = $objDBCD14->queryUniqueObject("SELECT OrderId, A.FirstName, B.LastName, A.Email, C.PaymentMethod, A.Address, A.City, A.State, A.Mobile, F.PaymentStatus, A.Currency, CartAmount, A.ShippingAmount, PaymentFee, OrderAmount, Notes, B.Fee,B.Flat,B.Vat FROM tbl_gf_orders A, tbl_gf_order_payments B, tbl_gf_payment_methods C, tbl_gf_ecommerce_pstatus F WHERE A.PaymentId = B.OrderPaymentId AND B.PaymentStatus = F.PaymentStatusId AND B.PaymentMethod = C.PaymentMethodId AND A.PaymentId = '$paymentId'");
	
	
   if (isset($rsOrder->OrderId) && $rsOrder->OrderId != '')
   {
   $orderNo = $rsOrder->OrderId;
   $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
   $email = $rsOrder->Email;
   //$email = 'ahmedjavedsw15@gmail.com';
   $currency = $rsOrder->Currency;
   }
   if($email != '')
   {
   $cartAmount = roundMe($rsOrder->CartAmount).' '.$currency;
   $shippingAmount = roundMe($rsOrder->ShippingAmount).' '.$currency;
   $fee = roundMe($rsOrder->PaymentFee).' '.$currency;
   $vat = roundMe($rsOrder->Vat).'$';
   $orderAmount = roundMe($rsOrder->OrderAmount).' '.$currency;
   
   $cart = getCartHTML($orderNo, $currency, $objDBCD14);
   $url = str_replace('stripe_new/','',$BASE_URL).'order_details.php?id='.$orderNo;
   $btn = '<a style="font:bold; font-size: 12px; color:#fff; text-decoration:none; padding:8px 16px;background-color:#0097da;border-radius:4px" target="_blank" href='.$url.'>View Order</a>';
   
   $shippingDetails = '<p style="margin: 0">'.stripslashes($rsOrder->Address).'</p><p style="margin: 0">'.stripslashes($rsOrder->State).'</p><p style="margin: 0">'.stripslashes($rsOrder->City).'</p><p style="margin: 0">'.stripslashes($rsOrder->Zip).'</p><p style="margin: 0">'.stripslashes($rsOrder->Country).'<p style="margin: 0">'.stripslashes($rsOrder->Mobile).'</p>';
   list($subject, $contents, $sendCopy) = getEmailContents('30', $objDBCD14);			
   $placeholders  = array("#FIRST_NAME#", "#ORDER_NO#", "#PAYMENT_METHOD#", "#SHIPPING_METHOD#", "#SHIPPING_DETAILS#", "#PAYMENT_STATUS#", "#CART_PRICE#", "#SHIPPING_AMOUNT#", 
   "#FEE#", "#TOTAL#", "#CART#", "#NOTE#", "#COMPANY_NAME#", "#LOGIN_LINK#", "#ORDER_BUTTON#"," USD","#VAT#","#NUMBER#");
   $replacedData = array($cName, $orderNo, stripslashes($rsOrder->PaymentMethod), stripslashes($rsOrder->ShippingMethod), $shippingDetails, 
   stripslashes($rsOrder->PaymentStatus), $cartAmount, $shippingAmount, $fee, $orderAmount, $cart, $rsOrder->Notes == '' ? '-' : stripslashes($rsOrder->Notes), 
   stripslashes($arr[2]), getBaseUrl().'shop/login' , $btn,'$',$vat,$arr[6]);
   $subject = str_replace("#COMPANY_NAME#", $arr[2], $subject);
   
   //Set commission
   /*  
	  $rsCart = $objDBCD14->query("SELECT A.*, ProductName, Picture, B.ProductPrice,B.CostPrice,B.EmpCommission as 'EmpCommissionCalculate', B.EmpId FROM tbl_gf_cart A, tbl_gf_products B WHERE A.ProductId = B.ProductId AND A.OrderId = '$orderNo' ORDER BY CartId");
	   $count = $objDBCD14->numRows($rsCart);
	   while($row = $objDBCD14->fetchNextObject($rsCart))
	   {
		   if($row->EmpId != 1 && $row->EmpCommissionCalculate > 0){
			   $profitAdmin = $row->ProductPrice - $row->CostPrice;
			   if($profitAdmin > 0){
					$profitAdmin = $profitAdmin * $row->Quantity;
				
					//$empCommision = get_percentage($profitAdmin,$row->EmpCommissionCalculate);
					$total = $row->EmpCommissionCalculate;
					$portion = $profitAdmin;
					$empCommision = ($portion / $total); // 20
					
					//$empCommision = ($empCommision / 100);
					$profitAdminFinal = $profitAdmin - $empCommision;
					
					$objDBCD14->execute("UPDATE tbl_gf_cart SET EmpCommission = '".$empCommision."' , AdminProfit = '".$profitAdminFinal."' WHERE CartId = '".$row->CartId."'");
				}
		   }
	   }
   */
   
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   
   if($supplierEmail != '')
   	sendMail($objDBCD14, $supplierEmail, $arr[0], $arr[1], $subject, $emailMsg, '', '');
   else
   	sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $arr[4]);
   }
   
   sendMail($objDBCD14, 'ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $subject, $emailMsg, $arr[4]);
   }
   
   function newShopOrderStatusChangeEmail($paymentId, $objDBCD14, $supplierEmail = '',$BASE_URL='',$orderMsg='',$comments='')
   {
	$rsOrder = $objDBCD14->queryUniqueObject("SELECT OrderId, A.FirstName, B.LastName, A.Email, C.PaymentMethod, A.Address, A.City, A.State, A.Mobile, F.PaymentStatus, A.Currency, CartAmount, A.ShippingAmount, PaymentFee, B.OrderPrice, OrderAmount, Notes, B.ShippingAddress,B.ShippingFName,B.ShippingEmail,B.ShippingState,B.ShippingCity,B.ShippingZip,B.ShippingCountry FROM tbl_gf_orders A, tbl_gf_order_payments B, tbl_gf_payment_methods C, tbl_gf_ecommerce_pstatus F WHERE A.PaymentId = B.OrderPaymentId AND B.PaymentStatus = F.PaymentStatusId AND B.PaymentMethod = C.PaymentMethodId AND A.PaymentId = '$paymentId'");
	
	$arr = getEmailDetails($objDBCD14);
   if (isset($rsOrder->OrderId) && $rsOrder->OrderId != '')
   {
   $orderNo = $rsOrder->OrderId;
   $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
   $email = $rsOrder->Email;
   
   //$email = 'ahmedjavedsw15@gmail.com';
   $currency = $rsOrder->Currency;
   }
   if($email != '')
   {
	   
	$currency = '$';	
   $cartAmount = roundMe($rsOrder->CartAmount).' '.$currency;
   $shippingAmount = roundMe($rsOrder->ShippingAmount).' '.$currency;
   $fee = roundMe($rsOrder->PaymentFee).' '.$currency;
   $orderAmountTotal = roundMe($rsOrder->OrderAmount).' '.$currency;
   $orderAmount = roundMe($rsOrder->OrderPrice).' '.$currency;
   
   $cart = getCartHTML($orderNo, $currency, $objDBCD14);
   
   if($comments != ''){
	   $comments = 'Note: ' . $comments;
   }
   $url = $_SERVER['SERVER_NAME'].'/order_details.php?id='.$rsOrder->OrderId;
   $btn = '<a style="font:bold; font-size: 12px; color:#fff; text-decoration:none; padding:8px 16px;background-color:#0097da;border-radius:4px" target="_blank" href='.$url.'>View Order</a>';
   
   $shippingDetails = '<p style="margin: 0">'.stripslashes($rsOrder->Address).'</p><p style="margin: 0">'.stripslashes($rsOrder->State).'</p><p style="margin: 0">'.stripslashes($rsOrder->City).'</p><p style="margin: 0">'.stripslashes($rsOrder->Zip).'</p><p style="margin: 0">'.stripslashes($rsOrder->Country).'<p style="margin: 0">'.stripslashes($rsOrder->Mobile).'</p>';
   list($subject, $contents, $sendCopy) = getEmailContents('48', $objDBCD14);			
   $placeholders  = array("#FIRST_NAME#", "#ORDER_NO#", "#PAYMENT_METHOD#", "#SHIPPING_METHOD#", "#SHIPPING_DETAILS#", "#PAYMENT_STATUS#", "#CART_PRICE#", "#SHIPPING_AMOUNT#", 
   "#FEE#", "#TOTAL#", "#CART#", "#NOTE#", "#COMPANY_NAME#", "#LOGIN_LINK#", "#ORDER_BUTTON#"," USD","#ORDER_MSG#","ED8446","#SHIPPINGNAME#","#SHIPPINGZIP#","#SHIPPINGCITY#","#SHIPPINGCOUNTRY#","#PRICE#","#TAX#","#TOTAL#");
   $replacedData = array($cName, $orderNo, stripslashes($rsOrder->PaymentMethod), stripslashes($rsOrder->ShippingMethod), $shippingDetails, 
   stripslashes($rsOrder->PaymentStatus), $cartAmount, $shippingAmount, $fee, $orderAmount, $cart, $comments, 
   stripslashes($arr[2]), getBaseUrl().'shop/login' , $btn,'$',$orderMsg,'0097da',$rsOrder->ShippingFName,$rsOrder->ShippingZip,$rsOrder->ShippingCity,$rsOrder->ShippingCountry,$orderAmount,$fee,$orderAmountTotal);
   $subject = str_replace("#COMPANY_NAME#", $arr[2], $subject);
   
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $arr[4]);
   
   }
   }
   function getCartHTML($id, $currency, $objDBCD14)
   {
   $rsCart = $objDBCD14->query("SELECT A.*, ProductName, Picture FROM tbl_gf_cart A, tbl_gf_products B WHERE A.ProductId = B.ProductId AND A.OrderId = '$id' ORDER BY CartId");
   $count = $objDBCD14->numRows($rsCart);
   $cart = '';
   if($count != 0)
   {
   $rsFields = $objDBCD14->query("SELECT DISTINCT A.FieldId, FieldLabel, FieldType, FieldColName FROM tbl_gf_efields A, tbl_gf_product_fields B WHERE A.FieldId = B.FieldId 
   			ORDER BY FieldLabel");
   $rsStngs = $objDBCD14->queryUniqueObject('SELECT Theme FROM tbl_gf_email_settings WHERE Id = 1');
   $THEME = $rsStngs->Theme;
   
   $itemTotal = 0;
   while($row = $objDBCD14->fetchNextObject($rsCart))
   {
   	$itemTotal = $row->Price * $row->Quantity;
   	$itemTotal = roundMe($itemTotal).' '.$currency;
   	$pic = $row->Picture == '' ? 'template1/img/products/product.jpg' : "uplds$THEME/".$row->Picture;
   	$pic = getDomainName().'/'.$pic;
   	$itemOptions = '';
   	while($rowFld = $objDBCD14->fetchNextObject($rsFields))
   	{
   		$fldColName = $rowFld->FieldColName;
   		if(isset($row->$fldColName) && $row->$fldColName != '')
   		{
   			$itemOptions .= '<b>'.$rowFld->FieldLabel.': </b>';
   			$itemOptions .= $row->$fldColName.'<br />';
   		}
   	}
   	$cart .= '
             <tr>
              <td>
                     <div style="float: left; width: 9%">
                         <a href="./#NOP" onclick="return false" rel="noreferrer"><img style="float: left; margin-right: 15px; width: 100%" src="'.$pic.'" class="m_-1745578390758302642m_5039124010708184881CToWUd" /></a>
                     </div>
                     <div style="float: right; width: 90%">
                         <table width="100%" cellpadding="0" cellspacing="0" border="0">
                          <tbody>
     	                    <tr>
         		                <td>
                                     <div style="float: left; width: 82%; margin-bottom: 20px">
                                         <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                         <tbody>
                                         <tr>
                                             <td style="color: #222; padding-bottom: 5px; font-size: 12px">'.stripslashes($row->ProductName).'</td>
   	                            </tr>                          
                                         <tr>
                                             <td style="color: #999; font-size: 12px">
                                                 Quantity:
                                                 <span style="color: #222"> '.$row->Quantity.' </span>
                                             </td>
                                         </tr>
                                         <tr>
                                             <td style="color: #999; font-size: 12px">                              
                                                 '.$itemOptions.'
                                             </td>
   								</tr>
                                         <tr>
                                             <td style="color: #999"></td>
   								</tr>
   								</tbody>
                                         </table>
   							</div>
                                     <div style="float: right; width: 18%">
                                         <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                         <tbody>';
   								if($row->PromoDiscount > 0)
   								{
   									$cart .= '
   										<tr>
   											<td align="right" style="font-size: 10px; text-decoration: line-through; color: #999">'.roundMe($row->PromoDiscount).' '.$currency.'</td>
   										</tr>';
   								}
   								$cart .= '
                                             <tr>
                                                 <td align="right" style="color: #222; font-size: 12px"><span style="font-weight: bold">'.$itemTotal.'</span></td>
                                             </tr>
                                         </tbody>
                                         </table>
                                     </div>
                                 </td>
                             </tr>
   					</tbody>
   				</table>
                     </div>
                 </td>
             </tr>';
   
   }
   }
   else
   {
   $cart = '<tr><td><strong>No item found</strong></td></tr>';
   }
   return $cart;
   }
   function deleteProduct($prodId, $objDBCD14)
   {
   $objDBCD14->execute("DELETE FROM tbl_gf_product_bulk_group_prices WHERE ProductId = '$prodId'");
   $objDBCD14->execute("DELETE FROM tbl_gf_product_bulk_prices WHERE ProductId = '$prodId'");
   $objDBCD14->execute("DELETE FROM tbl_gf_product_categories WHERE ProductId = '$prodId'");
   $objDBCD14->execute("DELETE FROM tbl_gf_product_field_values WHERE ProductId = '$prodId'");
   $objDBCD14->execute("DELETE FROM tbl_gf_product_fields WHERE ProductId = '$prodId'");
   $objDBCD14->execute("DELETE FROM tbl_gf_product_reviews WHERE ProductId = '$prodId'");
   $objDBCD14->execute("DELETE FROM tbl_gf_products WHERE ProductId = '$prodId'");
   }
   function sendGeneralEmail($email, $fromName, $fromEmail, $toName, $subject, $message1, $message2, $objDBCD14, $bcc = '', $subInEmail = '', $attachment = '', $attachmen1 = '', $attachmen2 = '', $attachmen3 = '', $attachmen4 = '', $attachment5 = '')
   {

   list($subject1, $contents, $sendCopy1) = getEmailContents('34', $objDBCD14);
   if($email != '')
   {
   if($subInEmail != '')
   {
   	$subInEmail = '<div style="padding: 5px 0 15px 0; margin: 0"><p style="background: #bce8f1; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">'.$subInEmail.'</p></div>';
   }
   if($message1 != '')
   {
   	$message1 = '<div style="padding: 5px 0 15px 0; margin: 0"><p style="background: #0097d8; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">'.$message1.'</p></div>';
   }
   if($message2 != '')
   {
   	$message2 = '<div style="padding: 5px 0 15px 0; margin: 0">'.$message2.'</div>';
   }
   	$arr = getEmailDetails($objDBCD14);
	$row = $objDBCD14->queryUniqueObject('SELECT EmailSignature FROM tbl_gf_email_settings WHERE Id=1');
    $signature = stripslashes($row->EmailSignature);
	
   $placeholders  = array("#NAME#", "#CONTENTS1#", "#CONTENTS2#","#SIGNATURE#","#COMPANY_EMAIL_ADDRESS#");
   $replacedData = array($toName, $subInEmail.$message1, $message2,$signature, '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>');
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   
   sendMail($objDBCD14, $email, $fromName, $fromEmail, $subject, $emailMsg, '', $bcc, '', $attachment, $attachment,'','',$attachment5);
   }
   }
   function getUserCredits($userId, $objDBCD14)
   {
   require_once("include/php/crypt.php");
   $crypt = new crypt;
   $crypt->crypt_key($userId);
   $points = 0;
   $row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
   if (isset($row->Credits) && $row->Credits != '')
   $points = $row->Credits;	
   
   $userCredits = $crypt->decrypt($points);
   return roundMe($userCredits);	
   }
   function getCartFieldValues($cartId, $objDBCD14,$width="300px")
   {
	   $rsCart = $objDBCD14->queryUniqueObject("SELECT Quantity FROM tbl_gf_cart WHERE CartId = '$cartId'");
	   $rs = $objDBCD14->query("SELECT * FROM tbl_gf_cart_product_fields WHERE CartId = '$cartId'");
	   $html = '';
	   while($row = $objDBCD14->fetchNextObject($rs))
	   {
			$html .= '<div style="line-height: 1; width: '.$width.'; height: auto; /* border-style: solid; */ /* border-color: red; */ margin:1px; padding:1px; word-wrap:break-word; "><span>'.$row->MetaKey.': '.$row->MetaValue.'</span></div>';
	   }
	  
	   if(isset($rsCart->Quantity)){
		   $html .= '<div style="line-height: 1; width: '.$width.'; height: auto; /* border-style: solid; */ /* border-color: red; */ margin:1px; padding:1px; word-wrap:break-word; "><span>Quantity: '.$rsCart->Quantity.'</span></div>';
	   }
	   if($html == ''){
		    $html = '-';
	   }
	   return $html;	
   }
   function getCartFieldValuesSimple($cartId, $objDBCD14)
   {
	   $rsCart = $objDBCD14->queryUniqueObject("SELECT Quantity FROM tbl_gf_cart WHERE CartId = '$cartId'");
	   $rs = $objDBCD14->query("SELECT * FROM tbl_gf_cart_product_fields WHERE CartId = '$cartId'");
	   $html = '';
	   while($row = $objDBCD14->fetchNextObject($rs))
	   {
			$html .= clean($row->MetaKey) .': '. clean($row->MetaValue) . '<br/>';
	   }
	   
	   return $html;	
   }
   function orderVerificationEmail($orderType, $BACKEND_FOLDER, $orderNo, $service, $code, $credits, $ip, $orderDt, $objDBCD14, $imei = '', $vData = '')
   {
   $imeiRow = '';
   $vLnkRow = '';
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents('35', $objDBCD14);
   if($imei != '')
   {
   $imeiRow = '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
                     <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">IMEI #:</p>
   		</td>
   		<td valign="top" align="left">
   			<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$imei.'</p>
   		</td>
   	</tr>';
   }
   if($vData != '')
   {
   $vLnkRow = '<tr>
   		<td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
                     <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">GSX Data/Video Link:</p>
   		</td>
   		<td valign="top" align="left">
   			<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$vData.'</p>
   		</td>
   	</tr>';
   }
   if($orderType == '0')
   {
   $lnk = '<a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'verifyorders.php" style="color: #08a2f8" target="_blank">here</a>';
   $subject = 'IMEI Order for verification!';
   $alertMsg = 'New Imei Order came for Verification';
   }
   else if($orderType == '1')
   {
   $lnk = '<a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'verifyorders.php" style="color: #08a2f8" target="_blank">here</a>';
   $subject = 'File Order for verification!';
   $alertMsg = 'New File Order came for Verification';
   }
   else if($orderType == '2')
   {
   $lnk = '<a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'verifyorders.php" style="color: #08a2f8" target="_blank">here</a>';
   $subject = 'Server Order for verification!';
   $alertMsg = 'New Server Order came for Verification';
   }
   $placeholders  = array("#ORDER_NO#", "#SERVICE#", "#IMEI#", "#CODE#", "#CREDITS#", "#IP#", "#ORDER_DATE#", "#VIDEO_LINK#", "#ORDER_ADMIN_LINK#", "#MESSAGE#");
   $replacedData = array($orderNo, $service, $imeiRow, $code, $credits, $ip, $orderDt, $vLnkRow, $lnk, $alertMsg);
   $subject = str_replace($placeholders, $replacedData, $subject);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg);
   }
   function getTicketDetails($id, $objDBCD14)
   {
   $userName = '';
   $userEmail = '';
   $subject = '';
   $tcktNo = '';
   $category = '';
   $priority = '';
   $department = '';
   $status = '';
   $date = '';
   $ip = '';
   $msg = '';
   $deptEmail = '';
   $name = '';
   $row = $objDBCD14->queryUniqueObject("SELECT UserName, UserEmail, Subject, TicketNo, TcktCategory, TcktPriority, DeptName, TcktStatus, DATE(DtTm) AS Dt, A.IP, Message, 
   DeptEmail, F.FirstName, F.LastName FROM tbl_gf_tickets A, tbl_gf_tckt_category B, tbl_gf_tckt_priority C, tbl_gf_tckt_dept D, tbl_gf_tckt_status E, tbl_gf_users F 
   WHERE A.CategoryId = B.TcktCategoryId AND A.PriorityId = C.TcktPriorityId AND A.DepartmentId = D.DeptId AND A.StatusId = E.TcktStatusId AND A.UserId = F.UserId 
   AND TicketId = '$id'");
   if (isset($row->TicketNo) && $row->TicketNo != '')
   {
   $userName = stripslashes($row->UserName);
   $userEmail = stripslashes($row->UserEmail);
   $name = stripslashes($row->FirstName).' '.stripslashes($row->LastName);
   $subject = stripslashes($row->Subject);
   $tcktNo = $row->TicketNo;
   $category = stripslashes($row->TcktCategory);
   $priority = stripslashes($row->TcktPriority);
   $department = stripslashes($row->DeptName);
   $status = stripslashes($row->TcktStatus);
   $date = $row->Dt;
   $ip = $row->IP;
   $msg = stripslashes($row->Message);
   $deptEmail = stripslashes($row->DeptEmail);
   }
   return array($userName, $userEmail,	$subject, $tcktNo, $category, $priority, $department, $status, $date, $ip, $msg, $deptEmail, $name);
   }
   function convertNextLineToBRTag($message)
   {
   $message = nl2br($message);
   return trim($message);
   }
   function validIMEI($imei)
   {
   if((trim($imei) != '') && ($imei <> 0))
   {
   $odd = !strlen($imei)%2;
   $sum = 0;
   for($i = 0; $i < strlen($imei); ++$i)
   {
   	$n=0+$imei[$i];
   	$odd=!$odd;
   	if($odd)
   	{
   		$sum+=$n;
   	}
   	else
   	{
   		$x=2*$n;
   		$sum+=$x>9?$x-9:$x;
   	}
   }
   }
   else
   {
     	$sum = 11;
   }
   return(($sum%10)==0);
   }
   function checkCustomField($field, $value)
   {
   $strError = '';
   $arr = explode('|', $field);
   if(trim($value) == '')
   {
   $strError = $arr[0].' is required, ';
   }
   /*
   if($arr[1] > 0 && $value != '')
   {
   if(strlen($value) != $arr[1])
   	$strError .= 'Invalid length for '.$arr[0].', ';
   }*/
   return $strError;
   }
   function encryptAPIKey($key, $password, $iv_len)
   {
   $key .= "\x13";
   $n = strlen($key);
   if ($n % 16) $key .= str_repeat("\0", 16 - ($n % 16));
   $i = 0;
   $enc_text = get_rnd_iv($iv_len);
   $iv = substr($password ^ $enc_text, 0, 512);
   while ($i < $n)
   {
     $block = substr($key, $i, 16) ^ pack('H*', md5($iv));
     $enc_text .= $block;
     $iv = substr($block . $iv, 0, 512) ^ $password;
     $i += 16;
   }
   return base64_encode($enc_text);
   }
   function decryptAPIKey($enc_text, $password, $iv_len)
   {
    $enc_text = base64_decode($enc_text);
    $n = strlen($enc_text);
    $i = $iv_len;
    $key = '';
    $iv = substr($password ^ substr($enc_text, 0, $iv_len), 0, 512);
    while ($i < $n) {
     $block = substr($enc_text, $i, 16);
     $key .= $block ^ pack('H*', md5($iv));
     $iv = substr($block . $iv, 0, 512) ^ $password;
     $i += 16;
    }
    return preg_replace('/\\x13\\x00*$/', '', $key);
   }	
   function checkDBIMEIOrder($imeiNo, $packageId, $orderId, $objDBCD14)
   {
   $rwCode = $objDBCD14->queryUniqueObject("SELECT CodeId FROM tbl_gf_codes WHERE IMEINo = '$imeiNo' AND PackageId = '$packageId' AND CodeStatusId IN (2, 4)");
   if(isset($rwCode->CodeId) && $rwCode->CodeId != '')
   {
   $objDBCD14->execute("UPDATE tbl_gf_codes SET CodeStatusId = '4', LinkedOrderId = '".check_input($rwCode->CodeId, $objDBCD14->dbh)."' WHERE CodeId = '$orderId'");
   }
   else
   {
   $objDBCD14->execute("UPDATE tbl_gf_codes SET OrderType = '1' WHERE CodeId = '$orderId'");
   }
   }
   function checkDBFileOrder($imeiNo, $packageId, $orderId, $objDBCD14)
   {
   $rwCode = $objDBCD14->queryUniqueObject("SELECT CodeId FROM tbl_gf_codes_slbf WHERE IMEINo = '$imeiNo' AND PackageId = '$packageId' AND CodeStatusId IN (2, 4)");
   if(isset($rwCode->CodeId) && $rwCode->CodeId != '')
   {
   $objDBCD14->execute("UPDATE tbl_gf_codes_slbf SET CodeStatusId = '4', LinkedOrderId = '".check_input($rwCode->CodeId, $objDBCD14->dbh)."' WHERE CodeId = '$orderId'");		
   }
   else
   {
   $objDBCD14->execute("UPDATE tbl_gf_codes_slbf SET OrderType = '1' WHERE CodeId = '$orderId'");
   }
   }
   function checkDBServerOrder($serialNo, $packageId, $orderId, $objDBCD14)
   {
   $rwCode = $objDBCD14->queryUniqueObject("SELECT LogRequestId FROM tbl_gf_log_requests WHERE serialno_U4L6 = '$serialNo' AND LogPackageId = '$packageId' AND StatusId IN (2,4)");
   if(isset($rwCode->LogRequestId) && $rwCode->LogRequestId != '')
   {
   $objDBCD14->execute("UPDATE tbl_gf_log_requests SET StatusId = '4', LinkedOrderId = '".check_input($rwCode->LogRequestId, $objDBCD14->dbh)."' 
   				WHERE LogRequestId = '$orderId'");		
   }
   else
   {
   $objDBCD14->execute("UPDATE tbl_gf_log_requests SET OrderType = '1' WHERE LogRequestId = '$orderId'");
   }
   }
   function replicateService($serviceId, $newTitle, $objDBCD14)
   {
   $objDBCD14->execute("INSERT INTO tbl_gf_packages (PackageTitle, PackagePrice, ExternalNetworkId, APIId, CategoryId, TimeTaken, MustRead, sl3lbf, DisablePackage, 
   			ToolForUnlockBase, DuplicateIMEIsNotAllowed, SEOURLName, MetaKW, HTMLTitle, FileName, MetaTags, IMEIFieldType, NewTplType, SuccessTplType, CancelledTplType, 
   			NewTplSubject, NewTplBody, SuccessTplSubject, SuccessTplBody, CancelTplSubject, CancelTplBody, SendNewCopyToAdmin, SendSuccessCopyToAdmin, 
   			SendRejectCopyToAdmin, CostPrice, EditedAt, Supplier, CalculatePreCodes, SendSMS, CustomFieldId, ServiceType, ResponseDelayTm, CronDelayTm, CancelOrders,
   			VerifyOrders, OrderVerifyMins, RedirectionURL, TOCs, CostPriceFromAPI, NewOrderEmailIDs
   ) 
   SELECT '$newTitle' AS PackageTitle, PackagePrice, ExternalNetworkId, APIId, CategoryId, TimeTaken, MustRead, sl3lbf, DisablePackage, 
   ToolForUnlockBase, DuplicateIMEIsNotAllowed, SEOURLName, MetaKW, HTMLTitle, FileName, MetaTags, IMEIFieldType, NewTplType, SuccessTplType, CancelledTplType, 
   NewTplSubject, NewTplBody, SuccessTplSubject, SuccessTplBody, CancelTplSubject, CancelTplBody, SendNewCopyToAdmin, SendSuccessCopyToAdmin, 
   SendRejectCopyToAdmin, CostPrice, EditedAt, Supplier, CalculatePreCodes, SendSMS, CustomFieldId, ServiceType, ResponseDelayTm, CronDelayTm, CancelOrders,
   VerifyOrders, OrderVerifyMins, RedirectionURL, TOCs, CostPriceFromAPI, NewOrderEmailIDs FROM tbl_gf_packages WHERE PackageId = '$serviceId'");
   return $objDBCD14->lastInsertedId();
   }
   function replicateSrvrService($serviceId, $newTitle, $objDBCD14)
   {
   $objDBCD14->execute("INSERT INTO tbl_gf_log_packages (LogPackageTitle, CategoryId, LogPackageDetail, LogPackagePrice, DisableLogPackage, DeliveryTime, CronDelayTm,
   				CostPrice, EditedAt, Supplier, CalculatePreCodes, SendSMS, PricePerQuantity, ServiceType, CancelOrders, VerifyOrders, OrderVerifyMins, RedirectionURL, 
   				NewOrderEmailIDs
   ) 
   SELECT '$newTitle' AS LogPackageTitle, CategoryId, LogPackageDetail, LogPackagePrice, DisableLogPackage, DeliveryTime, CronDelayTm,
   				CostPrice, EditedAt, Supplier, CalculatePreCodes, SendSMS, PricePerQuantity, ServiceType, CancelOrders, VerifyOrders, OrderVerifyMins, RedirectionURL, 
   				NewOrderEmailIDs FROM tbl_gf_log_packages WHERE LogPackageId = '$serviceId'");
   return $objDBCD14->lastInsertedId();
   }
   function replicateRtlService($serviceId, $newTitle, $objDBCD14)
   {
   $objDBCD14->execute("INSERT INTO tbl_gf_retail_services (PackageTitle, PackagePrice, ExternalNetworkId, APIId, CategoryId, TimeTaken, MustRead, DisablePackage, 
   DuplicateIMEIsNotAllowed, SEOURLName, MetaKW, HTMLTitle, MetaTags, IMEIFieldType, CostPrice, Supplier, CustomFieldId, ServiceType, CostPriceFromAPI
   ) 
   SELECT '$newTitle' AS PackageTitle, PackagePrice, ExternalNetworkId, APIId, CategoryId, TimeTaken, MustRead, DisablePackage, DuplicateIMEIsNotAllowed, SEOURLName, MetaKW,
   HTMLTitle, MetaTags, IMEIFieldType, CostPrice, Supplier, CustomFieldId, ServiceType, CostPriceFromAPI FROM tbl_gf_retail_services WHERE PackageId = '$serviceId'");
   return $objDBCD14->lastInsertedId();
   }
   function rebateUserCredits($invId, $crypt, $objDBCD14)
   {
   $row = $objDBCD14->queryUniqueObject("SELECT A.UserId, B.UserName, UserEmail, A.Credits AS InvCredits, B.Credits AS UserCredits, CreditsTransferred, A.Currency, 
   			C.PaymentMethod FROM tbl_gf_payments A, tbl_gf_users B, tbl_gf_payment_methods C WHERE A.UserId = B.UserId AND A.PaymentMethod = C.PaymentMethodId 
   			AND PaymentId = '$invId' AND CreditsTransferred = '1' ");
   $crypt->crypt_key($row->UserId);
   $credits = 0;
   $updatedCredits = 0;
   if (isset($row->UserCredits) && $row->UserCredits != '')
   $credits = $row->UserCredits;
   
   $decCredits = $crypt->decrypt($credits);
   $newCredits = $crypt->decrypt($row->InvCredits);
   $decCredits -= $newCredits;
   $updatedCredits = $newCredits;
   if(is_numeric($decCredits))
   {
   $encNewCredits = $crypt->encrypt($newCredits);
   $encCredits = $crypt->encrypt($decCredits);
   $objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$encCredits' WHERE UserId = '".$row->UserId."'");
   $currDtTm = setDtTmWRTYourCountry($objDBCD14);
   $arrCurrDt = explode(' ', $currDtTm);
   $currDt = $arrCurrDt[0];
   $objDBCD14->execute("UPDATE tbl_gf_payments SET CreditsTransferred = 0 WHERE PaymentId = '$invId'");
   
   $objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = 1, UserId = '".$row->UserId."', Credits = '-$updatedCredits', 
   Description = 'Rebated Funds for Invoice # $invId', IMEINo = '', HistoryDtTm = '$currDtTm', CreditsLeft = '$encCredits', Comments = '$comments'");
   
   $message = "<b>$updatedCredits</b> credits have been successfully rebated for ".$row->UserName." <b>(Invoice #$invId)</b>, set as Cancelled";
   invoiceEmail($row->UserEmail, $row->UserName, $invId, $newCredits, $newCredits, $row->Currency, $currDt, $row->PaymentMethod, $objDBCD14, '6', '', '', $message);
   }
   }
   function apiDisconnectionEmail($pack, $api, $serviceType, $objDBCD14)
   {
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents('38', $objDBCD14);
   $placeholders  = array("#SERVICE_NAME#", "#API_NAME#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#SERVICE_TYPE#");
   $replacedData = array($pack, $api, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $serviceType);
   $subject = str_replace($placeholders, $replacedData, $subject);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, '');
   }
   function successfulIMEIRetailOrderEmail($email, $name, $service, $imei, $code, $orderDt, $objDBCD14, $credits, $notes = '', $orderNo = '')
   {
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(18, $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", 
   '#NOTES#', '#ORDER_NO#', "#CREDITS#");
   $replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function rejectedIMEIRetailOrderEmail($email, $name, $service, $imei, $code, $orderDt, $objDBCD14, $creditsReturned, $notes='', $orderNo = '')
   {
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(19, $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#IMEI_NO#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", "#CREDITS_LEFT#", '#NOTES#', '#ORDER_NO#');
   $replacedData = array($name, $service, $imei, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $creditsLeft, 
   $notes == '' ? '-' : $notes, $orderNo);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function successfulServerRTLOrderEmail($email, $name, $service, $code, $orderDt, $objDBCD14, $credits, $details, $notes = '', $orderNo = '')
   {
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(36, $objDBCD14);
   $creditsLeft = 	getUserCredits($userId, $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", '#NOTES#', '#ORDER_NO#', '#CUSTOMER_BALANCE#', "#CREDITS#", "#ORDER_DETAILS#", "#ORDER_NO#");
   $replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $notes == '' ? '-' : $notes, $orderNo, $credits, $details, $orderNo);
   echo $emailMsg = str_replace($placeholders, $replacedData, $contents);
   exit;
   
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   
   function acceptedServicesOrders($email, $name, $service, $code, $orderDt, $creditsReturned, $objDBCD14, $orderData, $notes = '', $orderNo = '',$customerBalance='0')
   {
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(58, $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", '#NOTES#', '#ORDER_NO#', "#ORDER_DETAILS#", "#ORDER_NO#", "#STATUS#", "#CUSTOMER_BALANCE#");
   $replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned.'$', $notes == '' ? '-' : $notes, $orderNo, $orderData, $orderNo,"Completed",$customerBalance);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function acceptedStoreServiceOrder($email, $name, $service, $orderDt, $objDBCD14, $orderData, $orderNo = '',$image = '',$BASE_URL='',$itemId)
   {
	if($image == ''){
		$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
		$image = 'uplds1/'.$rowSettings->StoreDefaultImage;
	}   
   $image = '<img width="70px" src="'.$BASE_URL.$image.'"></img>';	   
   $codes = get_store_order_item_codes($itemId,$objDBCD14);
   $codes = str_replace(PHP_EOL,'</br>',$codes);
   
   $qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$itemId."' ORDER BY `Id` ASC";
					
	$rowFields = $objDBCD14->query($qryFields);
	$countFields = $objDBCD14->numRows($rowFields);
	$fields = '-';
	if($countFields > 0){
		$fields = '';
		while($rowField = $objDBCD14->fetchNextObject($rowFields)){
			$fields.= '<p style="line-height: 18px; padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
		}
	}
														
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(61, $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", '#NOTES#', '#ORDER_NO#', "#ORDER_DETAILS#", "#ORDER_NO#", "#STATUS#", "#IMG#");
   
   $replacedData = array($name, $service, $codes, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '', '', $orderNo, $fields, $orderNo,"Answered",$image);
    $emailMsg = str_replace($placeholders, $replacedData, $contents);
    
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function InProcessStoreServicesOrders($email, $name, $service, $orderDt, $objDBCD14, $orderData, $orderNo = '',$image = '',$BASE_URL='')
   {
	   
   $image = '<img width="70px" src="'.$BASE_URL.$image.'"></img>';	   
   
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(59, $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", '#NOTES#', '#ORDER_NO#', "#ORDER_DETAILS#", "#ORDER_NO#", "#STATUS#", "#IMG#");
   
   $replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '', '', $orderNo, $orderData, $orderNo,"In-Process",$image);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
    
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function RejectedStoreServicesOrders($email, $name, $service, $orderDt, $objDBCD14, $orderData, $orderNo = '',$image = '',$BASE_URL='',$addToCustomer = 0)
   {
	
	if($image == ''){
		$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
		$image = 'uplds1/'.$rowSettings->StoreDefaultImage;
	}
	

   $image = '<img width="70px" src="'.$BASE_URL.$image.'"></img>';	   
   
   
   // Order Details
   $rowOrderDetails = $objDBCD14->queryUniqueObject('SELECT so.* ,soi.ServiceId,c.Balance,soi.Id as ItemId,so.IsOnceDetected FROM tbl_gf_store_orders as so LEFT JOIN tbl_gf_store_order_items soi ON so.Id = soi.OrderId LEFT JOIN tbl_gf_store_services as ss ON soi.ServiceId = ss.Id LEFT JOIN tbl_gf_customers as c ON c.CustomerId = so.CustomerId WHERE ss.ServiceTitle = "'.$service.'" AND so.Id = '.$orderNo);
   
   
   $balance = '';
   if (isset($rowOrderDetails->Balance) && $rowOrderDetails->Balance != ''){
	   $ARR_KEYS = getDataEncKeys($objDBCD14);
	   $balance = decryptFormData($rowOrderDetails->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
   }
		
   $orderItemId = $rowOrderDetails->ItemId;
   $serviceId = $rowOrderDetails->ServiceId;
   $invId = $rowOrderDetails->InvoiceId;
   $storeId = $rowOrderDetails->StoreId;
   $customerId = $rowOrderDetails->CustomerId;
   
   $qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$orderItemId."' ORDER BY `Id` ASC";
					
	$rowFields = $objDBCD14->query($qryFields);
	$countFields = $objDBCD14->numRows($rowFields);
	$fields = '-';
	if($countFields > 0){
		$fields = '';
		while($rowField = $objDBCD14->fetchNextObject($rowFields)){
			$fields.= '<p style="line-height: 18px; padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
		}
	}
														
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(60, $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", '#NOTES#', '#ORDER_NO#', "#ORDER_DETAILS#", "#ORDER_NO#", "#STATUS#", "#IMG#","#CREDITS#","#FIELDS#");
   
   $cmnts = 'Rejected '.$service.' Order '.$orderNo.', Invoice# ' . $invId;
   
   $replacedData = array($name, $service, '', $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', '', '', $orderNo, $orderData, $orderNo,"Rejected",$image,$balance,$fields);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   
   if($rowOrderDetails->IsOnceDetected == 0){
	    // Detuct balance from Owner Accout
	   updateCustomerBalanceForStoreOrder($orderNo, $storeId, 'order-rebate-reject', $objDBCD14,'',$cmnts,'',2);
		
		// only add to customer if $addToCustomer variable is 0
		if($addToCustomer == 0 || $addToCustomer == 2){

			// Add balance to customer Account.
			updateCustomerBalanceForStoreOrder($orderNo, $customerId, 'add-order-payment-reject', $objDBCD14,'',$cmnts,'',2);
		}
	   $objDBCD14->execute("UPDATE tbl_gf_store_orders SET IsOnceDetected = '1' WHERE Id  = '$orderNo'");
   }
		
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function rejectedServicesOrders($email, $name, $service, $code, $orderDt, $creditsReturned, $objDBCD14, $orderData, $notes = '', $orderNo = '',$customerBalance='0')
   {
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(57, $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", '#NOTES#', '#ORDER_NO#', "#ORDER_DETAILS#", "#ORDER_NO#", "#STATUS#", "#CUSTOMER_BALANCE#");
   $replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned.'$', $notes == '' ? '-' : $notes, $orderNo, $orderData, $orderNo,"REJECTED",$customerBalance);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function rejectedServerRTLOrderEmail($email, $name, $service, $code, $orderDt, $creditsReturned, $objDBCD14, $orderData, $notes = '', $orderNo = '')
   {
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(37, $objDBCD14);
   $placeholders  = array("#CUSTOMER_NAME#", "#SERVICE_NAME#", "#DETAILS#", "#ORDER_DATE#", "#COMPANY_NAME#", "#COMPANY_EMAIL_ADDRESS#", "#CREDITS_RETURNED#", '#NOTES#', '#ORDER_NO#', "#ORDER_DETAILS#", "#ORDER_NO#");
   $replacedData = array($name, $service, $code, $orderDt, stripslashes($arr[2]), '<a href="mailto:'.$arr[4].'">'.$arr[4].'</a>', $creditsReturned, $notes == '' ? '-' : $notes, $orderNo, $orderData, $orderNo);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   function ifRetailServiceInPromotion($price, $promoStartDate, $promoEndDate, $discount, $currDt)
   {
   if(is_numeric($discount) && $promoStartDate != '0000-00-00' && $promoEndDate != '0000-00-00')
   {
   $arr = explode(' ', $currDt);
   if(isset($arr[0]) && $arr[0] != '')
   {
   	$daysFromStDt = daysDiff($promoStartDate, $arr[0]);
   	$daysFromEndDt = daysDiff($promoEndDate, $arr[0]);
   	if($daysFromStDt >= 0 && $daysFromEndDt <= 0)
   	{
   		$discountedPrice = convertPrice($discount);
   		$price = $price - $discountedPrice;
   		$price = number_format($price, 2, '.', '');
   	}
   }
   }
   return $price;
   }
   function updateRetailOrderAndSendEmails($paymentId, $BACKEND_FOLDER, $objDBCD14, $invType, $sendToAdmin, $checkPendingStatus, $updateOrder, $transactionId = '')
   {
   $strCheckStatus = '';
   if($checkPendingStatus)
   {
   $strCheckStatus = 'AND PaymentStatus = 1';
   }
   $rs = $objDBCD14->queryUniqueObject("SELECT RetailPaymentId, Amount, Email, Name, Currency, OrderPrice, PaymentDtTm, B.PaymentMethod FROM tbl_gf_retail_payments A, 
   	tbl_gf_payment_methods B WHERE A.PaymentMethod=B.PaymentMethodId AND RetailPaymentId = '$paymentId' $strCheckStatus");
   if (isset($rs->RetailPaymentId) && $rs->RetailPaymentId != '')
   {
   if($updateOrder)
   {
   	$objDBCD14->execute("UPDATE tbl_gf_retail_payments SET ReceiverEmail = '$receiver_email', PayerEmail = '$payer_email', TransactionId = '$transactionId', 
   		PaymentStatus = '5' WHERE RetailPaymentId = '$paymentId'");
   }
   
   if(trim($rs->Email) != '')
   {
   	$arr = getEmailDetails($objDBCD14);
   	$rwOrder = $objDBCD14->queryUniqueObject("SELECT Email, Name, IMEINo, PackageTitle, IP, RequestedAt, A.PackageId, A.Price, Currency, RetailOrderType, OrderData
   			FROM tbl_gf_retail_orders A, tbl_gf_retail_services B WHERE A.PackageId = B.PackageId AND PaymentId = '$paymentId'");
   	if (isset($rwOrder->Email) && $rwOrder->Email != '')
   	{				
   		$orderData = $rwOrder->RetailOrderType == 0 ? 'IMEI: '.$rwOrder->IMEINo : $rwOrder->OrderData;
   		if($sendToAdmin == '1')
   		{
   			invoiceAndOrderEmail($arr[4], 'Admin', $paymentId, roundMe($rs->OrderPrice), roundMe($rs->Amount), stripslashes($rs->Currency), $rs->PaymentDtTm, $rs->PaymentMethod, $objDBCD14, $invType, $BACKEND_FOLDER, $rwOrder->Name, $rwOrder->PackageTitle, $orderData, $rwOrder->IP, roundMe($rwOrder->Price).' '.$rwOrder->Currency, $rwOrder->RequestedAt);
   		}
   		invoiceAndOrderEmail($rwOrder->Email, $rwOrder->Name, $paymentId, roundMe($rs->OrderPrice), roundMe($rs->Amount), $rs->Currency, $rs->PaymentDtTm, $rs->PaymentMethod, $objDBCD14, $invType, '', $rwOrder->Name, $rwOrder->PackageTitle, $orderData, $rwOrder->IP, roundMe($rwOrder->Price).' '.$rwOrder->Currency, $rwOrder->RequestedAt);
   	}
   }
   }	
   }
   function invoiceAndOrderEmail($email, $name, $invoiceNo, $credits, $amount, $currency, $currDt, $paymentMethod, $objDBCD14, $invType=0, $BACKEND_FOLDER='', $userName='', $oService, $oData, $oIP, $oPrice, $oDate)
   {
   $lnk = '';
   $unRow = '';
   $msg = '';
   $arr = getEmailDetails($objDBCD14);
   list($subject, $contents, $sendCopy) = getEmailContents(17, $objDBCD14);
   if($userName != '')
   {
   $unRow = '<tr><td width="150" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
                     <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Name:</p>
   		</td>
   		<td valign="top" align="left">
   			<p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$userName.'</p>
   		</td>
   	</tr>';
   }
   if($BACKEND_FOLDER != '')
   {
   $lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a href="http://'.$arr[3].'/'.$BACKEND_FOLDER.'rinvoice.php?id='.$invoiceNo.'" style="color: #08a2f8" target="_blank">here</a> to update his credits.</p>';
   }
   if($invType == '0')
   {
   $msg = '<p style="background: #d9edf7; border: 1px solid #bce8f1; font: normal 14px/20px Arial,Helvetica,sans-serif; color: #31708f; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">New invoice has been added for invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>.</p>';
   }
   else if($invType == '1') //PAID
   {
   $msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been added successfully for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>.</p>';
   $subject = 'Payment successfully added for Invoice # '.$invoiceNo;
   }
   else if($invType == '2') // UNPAID
   {
   $msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Unpaid [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
   $subject = "Unpaid [Manually process Invoice # $invoiceNo]";
   }
   else if($invType == '3')
   {
   $msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been received for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>. Your order will be processed shortly.</p>';
   $subject = "Payment received for Invoice # $invoiceNo";
   }
   else if($invType == '4')
   {
   $msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Your Payment is Over Due for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
   $subject = "Payment Over Due Reminder for Invoice # $invoiceNo";
   }
   else if($invType == '5') // REVIEW
   {
   if($BACKEND_FOLDER != '')
   {
   	$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Review [Manually process Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span>].</p>';
   	$subject = "New Retail Order Review [Manually process Invoice # $invoiceNo]";
   }
   else
   {
   	$msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Your Invoice # <span style="font-weight: 700">['.$invoiceNo.'</span>] is under a Review and will be processed shortly.</p>';
   	$subject .= " - In Review";
   }
   }
   else if($invType == '6') // CUSTOM MESSAGE
   {
   $msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">'.$customMsg.'</p>';
   //$subject = strip_tags($customMsg);
   $subject = "Invoice # $invoiceNo - Your Credits have been updated!";
   }
   else if($invType == '7') // RETAIL
   {
   $msg = '<p style="background: #dff0d8; border: 1px solid #0097d8; font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d; border-radius: 4px; margin: 0 0 20px 0; padding: 15px">Payment has been received for Invoice # <span style="font-weight: 700">'.$invoiceNo.'</span></p>';
   $subject = "Payment received for Invoice # $invoiceNo";
   }
   $fee = $amount - $credits;
   if($paymentMethod == 'Mass PayPal')
   $fee = '-';
   $placeholders  = array("#CUSTOMER_NAME#", "#INVOICE_NO#", "#INVOICE_AMOUNT#", "#CURRENCY#", "#AMOUNT_PAID#", "#FEE#", "#NET_AMOUNT#", "#INVOICE_DATE#", "#PAYMENT_METHOD#", "#INVOICE_LINK#", "#INTRO_MSG#", "#USER_NAME#", "#SERVICE_NAME#", "#ORDER_DATA#", "#CREDITS_DEDUCTED#", "#ORDER_DATE#", "#IP#");
   $replacedData = array($name, $invoiceNo, $credits, $currency, $credits, $fee, $amount, $currDt, $paymentMethod, $lnk, $msg, $unRow, $oService, $oData, $oPrice, $oDate, $oIP);
   $subject = str_replace($placeholders, $replacedData, $subject);
   $emailMsg = str_replace($placeholders, $replacedData, $contents);
   sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, '', $sendCopy == '1' ? $arr[4] : '');
   }
   
   function getServiceFeatures($packId, $serviceType, $objDBCD14)
   {
   $strFeatures = '';
   $rs = $objDBCD14->query("SELECT Icon, Feature FROM tbl_gf_service_features A, tbl_gf_pack_selected_features B 
   WHERE A.FeatureId = B.FeatureId AND ServiceId = '$packId' AND ServiceType = '$serviceType'");
   while($row = $objDBCD14->fetchNextObject($rs))
   {
   $strFeatures .= '<i class="'.$row->Icon.'" title="'.stripslashes($row->Feature).'"></i>&nbsp;&nbsp;&nbsp;';
   }
   return $strFeatures;
   }
   function strip_param_from_url( $url, $param ) {
		$base_url = strtok($url, '?');              // Get the base url
		$parsed_url = parse_url($url);              // Parse it 
		if(isset($parsed_url['query'])){
			$query = $parsed_url['query'];              // Get the query string
			parse_str( $query, $parameters );           // Convert Parameters into array
			unset( $parameters[$param] );               // Delete the one you want
			$new_query = http_build_query($parameters); // Rebuilt query string
			return $base_url.'?'.$new_query;            // Finally url is ready
		}
	}

   function getMenuCategories($objDBCD14 , $storeId = 0,$isStore=0)
   {
	   if($isStore == 1){
		   $rsHomeCatProds = $objDBCD14->query("SELECT c.* FROM tbl_gf_category as c LEFT JOIN tbl_gf_store_services_cat as ssc ON c.CategoryId = ssc.CategoryId  LEFT JOIN tbl_gf_store_services as ss ON ss.Id = ssc.StoreServiceId WHERE c.DisableCategory = 0 AND c.ArchivedCategory = 0 AND ss.CustId = '$storeId'  GROUP BY c.CategoryId ORDER BY c.OrderBy, 
		  Category");
	      return $rsHomeCatProds;
	   }
	   else{
		  $rsHomeCatProds = $objDBCD14->query("SELECT * FROM tbl_gf_category WHERE DisableCategory = 0 AND ArchivedCategory = 0 ORDER BY OrderBy, 
		  Category");
	      return $rsHomeCatProds; 
	   }
   }
   function getMenuCategoriesWithBrands($objDBCD14)
   {
	   $rsHomeCatProds = $objDBCD14->query("SELECT * FROM tbl_gf_category WHERE DisableCategory = 0 AND ArchivedCategory = 0 ORDER BY OrderBy, Category");
	   return $rsHomeCatProds;
   }
   function getServiceFeaturesForEmail($packId, $serviceType, $objDBCD14)
   {
   $strFeatures = '';
   $rs = $objDBCD14->query("SELECT Feature, IF(B.FeatureId IS NULL, 'No', 'Yes') AS Featured FROM tbl_gf_service_features A LEFT JOIN tbl_gf_pack_selected_features B ON (A.FeatureId = B.FeatureId AND ServiceId = '$packId' AND ServiceType = '$serviceType')");
   while($row = $objDBCD14->fetchNextObject($rs))
   {
   $strFeatures .= '<p>'.stripslashes($row->Feature).' - <b>'.$row->Featured.'</b></p>';
   }
   return $strFeatures;
   }
   function checkCustomFieldRestriction($custFldRes, $objForm, $arrValue)
   {
   $strCustError = '';
   if($custFldRes == '1') // DIGITS ONLY
   {
   $strCustError = $objForm->digits_validation($arrValue, '');
   }
   else if($custFldRes == '2') // CHARACTERS ONLY
   {
   $strCustError = $objForm->characters_validation($arrValue, '');
   }				
   else if($custFldRes == '3') // DIGITS & CHARACTERS ONLY
   {
   $strCustError = $objForm->validateAlphabetsAndDigits($arrValue, '');
   }
   return $strCustError;
   }
   function ifIMEIRestricted($myIMEI, $IMEI_SERIES)
   {
   $arrIMEISeries = explode(',', $IMEI_SERIES);
   $shortIMEI = substr($myIMEI, 0, 8);
   if(in_array($shortIMEI, $arrIMEISeries))
   return true;
   else
   return false;
   }
   function fixTextInTD($text, $stIndex, $mainIndex)
   {
   $strTxt = '';
   $arrPckTitle = explode(' ', stripslashes($text));
   foreach($arrPckTitle as $pKey => $pVal)
   {
   if($pKey > $stIndex)
   {
   	if($pKey % $mainIndex == 0)
   	{
   		$strTxt .= '<br />';
   	}
   	else
   		$strTxt .= ' ';
   }
   else if ($pKey != 0)
   	$strTxt .= ' ';
   if($strTxt == '')
   	$strTxt = $pVal;
   else
   	$strTxt = $strTxt.$pVal;
   }
   return $strTxt;
   }
   function checkLastPayerEmail($paymentId, $userId, $payerEmail, $arr, $uName, $BACKEND_FOLDER, $objDBCD14)
   {
   $rs = $objDBCD14->queryUniqueObject("SELECT PayerEmail FROM tbl_gf_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId 
   					AND PayMethodTypeId = '1' AND PaymentId < '$paymentId' AND PaymentStatus = '2' AND UserId = '$userId' AND PayerEmail <> ''");
   if (isset($rs->PayerEmail) && $rs->PayerEmail != $payerEmail)
   {
   $lnk = '<p style="font: normal 14px Arial,Helvetica,sans-serif; color: #3c763d">Please click <a href="'.getBaseUrl().$BACKEND_FOLDER.'payment.php?id='.$paymentId.'" style="color: #08a2f8" target="_blank">here</a> to view the invoice.</p>';
   $emailMsg = "PayPal Payer Email has been changed for invoice # $paymentId from the last paid invoice.<br /><br />
   			Username: $uName<br /><br />
   			Current Payer Email: $payerEmail<br /><br />
   			Last Payer Email: ".$rs->PayerEmail."<br /><br />
   			$lnk<br /><br />";
   sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'PayPay Payer From Email Changed', $emailMsg, '', $objDBCD14);
   }
   }
   function createIPHtaccess($objDBCD14, $backend = '')
   {
   if($backend == '')
   {
   if(!file_exists(".htaccess")) fopen(".htaccess","w+");
   }
   else
   {
   if(!file_exists($backend.".htaccess")) fopen(".htaccess","w+");
   }
   $rsIPs = $objDBCD14->query("SELECT Id, IP FROM tbl_gf_allowed_ips WHERE IPType = '0' ORDER BY Id DESC");
   $strIPs = $ip = '';
   $arrIPs = array();
   $z = 0;
   while($row = $objDBCD14->fetchNextObject($rsIPs))
   {
   $ip = stripslashes(theString_Decrypt($row->IP, 'WLIP', 10));
   $strIPs .= "allow from $ip\n";
   $arrIPs[$z] = $ip;
   $z++;
   }
   $strIPs = substr($strIPs, 0, -1);
   $strData = "<Limit GET POST>
   order deny,allow
   deny from all
   ".$strIPs."
   </Limit>";
   if($backend == '')
   {
   $fp = fopen(".htaccess","w");
   }
   else
   {
   $fp = fopen($backend.".htaccess","w");
   }
   fwrite($fp, $strData); fclose($fp);
   //============================================STOP ACCESS VIA CODE AS WELL===================================/
   if (!in_array($_SERVER['REMOTE_ADDR'], $arrIPs))
   {
   $url = getDomainName().'/404.php';
   //$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
   header("Location: $url");
   }
   //============================================STOP ACCESS VIA CODE AS WELL===================================/
   }
   function bFEncrypt($password)
   {
   require_once(MY_ROOT_DIR."/phpass/PasswordHash.php");
   $t_hasher = new PasswordHash(8, FALSE);
   $hash = $t_hasher->HashPassword($password);
     return $hash;
   }
   function isPasswordOK($enteredPwd, $storedHash)
   {
   require_once(MY_ROOT_DIR."/phpass/PasswordHash.php");
   $t_hasher = new PasswordHash(8, FALSE);
   return $t_hasher->CheckPassword($enteredPwd, $storedHash);
   }
   
   /**
   * send_push_notification()
   * 
   * @param string $title
   * @param string $message
   * @param mixed $userId
   * @param mixed $objDBCD14
   * @return
   */
   function send_push_notification($message = '', $userId, $objDBCD14)
   {
   /*
   $rw = $objDBCD14->queryUniqueObject('SELECT MobileApp, Company FROM tbl_gf_email_settings WHERE Id = 1');
   if($rw->MobileApp == '1')
   {
   $title = stripslashes($rw->Company);
   $tokensQuery = $objDBCD14->query("SELECT token FROM tbl_gf_fcm_tokens WHERE user_id = '{$userId}'");
   $registration_ids = array();
   while($row = $objDBCD14->fetchNextObject($tokensQuery))
   	$registration_ids[] = $row->token;
   //fcm_key
   define( 'API_ACCESS_KEY', '' );	
   $fields = array(
   	"registration_ids" => $registration_ids,
   	"content_available" => true,
   	"priority" => "high",
   	"notification" => array
   	(
   		"title" => $title,
   		"body" => $message,				
   		"sound" => "default"
   	),
   );
   
   
   $headers = array(		
   	'Authorization:key='.API_ACCESS_KEY,
   	'Content-Type: application/json'
   );
   
   // Open connection
   $ch = curl_init();
   
   // Set the url, number of POST vars, POST data
   curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/');
   curl_setopt($ch, CURLOPT_POST, true);
   curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   // Disabling SSL Certificate support temporarly
   curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
   curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
   
   // Execute post
   $result = curl_exec ( $ch );
   //echo $result.'<br>';
   curl_close ( $ch );
   
   return $result;
   }*/
   }
   function checkCountryRestriction($userId, $email, $userName, $oType, $objDBCD14)
   {
   /*
   $IP = $_SERVER['REMOTE_ADDR'];
   $countryISO = '00';
   if (!empty($IP))
   {
   $countryISO = getLocationInfoByIp($IP);
   $rwUsrCntry = $objDBCD14->queryUniqueObject("SELECT COUNT(UserId) AS UserValidity FROM tbl_gf_user_login_countries WHERE ISO = '$countryISO' AND UserId = '$userId'");
   if ($rwUsrCntry->UserValidity == 0)
   {
   	//send_push_notification('A recent login attempt failed due to the Country you are trying to login from is Not allowed.', $rowUser->UserId, $objDBCD14);
   	$arr = getEmailDetails($objDBCD14);
   	$emailMsg = 'A recent '.$oType.' order attempt failed due to the Country you are trying to place an order is Not allowed.<br />
   	Details of the attempt are below<br />
   	Login Attempted At: '.setDtTmWRTYourCountry($objDBCD14).'<br />
   	IP Address: '.$IP.'<br />
   	Please click <a href="http://'.$arr[3].'/ipwhitelisting.php?tkn1='.urlsafe_b64encode($userId).'&tkn2='.urlsafe_b64encode($countryISO).'" target="_blank">here</a> to add this IP Country to your whitelist.<br />';
   	sendGeneralEmail($email, $arr[0], $arr[1], $userName, 'Unsuccessful '.$oType.' Order Placement Attempt '.$arr[2], '', $emailMsg, $objDBCD14);
   	return false;
   }
   }*/
   return true;
   }
   function encryptFormData($data, $ENCRYPTION_KEY, $ENCRYPTION_ALGORITHM)
   {
     $data .= "\x13";
     $n = strlen($data);
     if ($n % 16) $data .= str_repeat("\0", 16 - ($n % 16));
     $i = 0;
     $enc_text = get_rnd_iv($ENCRYPTION_ALGORITHM);
     $iv = substr($ENCRYPTION_KEY ^ $enc_text, 0, 512);
     while ($i < $n) {
        $block = substr($data, $i, 16) ^ pack('H*', md5($iv));
        $enc_text .= $block;
        $iv = substr($block . $iv, 0, 512) ^ $ENCRYPTION_KEY;
        $i += 16;
     }
     return base64_encode($enc_text);
   }
   function decryptFormData($data, $ENCRYPTION_KEY, $ENCRYPTION_ALGORITHM)
   {
    $data = base64_decode($data);
    $n = strlen($data);
    $i = $ENCRYPTION_ALGORITHM;
    $plain_text = '';
    $iv = substr($ENCRYPTION_KEY ^ substr($data, 0, $ENCRYPTION_ALGORITHM), 0, 512);
    while ($i < $n) {
     $block = substr($data, $i, 16);
     $plain_text .= $block ^ pack('H*', md5($iv));
     $iv = substr($block . $iv, 0, 512) ^ $ENCRYPTION_KEY;
     $i += 16;
    }
    return preg_replace('/\\x13\\x00*$/', '', $plain_text);
   }
   function getDataEncKeys($objDBCD14)
   {
   $rsStngs = $objDBCD14->queryUniqueObject('SELECT EncDataKey, EncDataAlgo FROM tbl_gf_email_settings WHERE Id = 1');
   $key = $rsStngs->EncDataKey;
   $algo = $rsStngs->EncDataAlgo;
   return array($key, $algo);
   }
   
   function phpinfo_array()
	{
		ob_start();
		phpinfo();
		$info_arr = array();
		$info_lines = explode("\n", strip_tags(ob_get_clean(), "<tr><td><h2>"));
		$cat = "General";
		foreach($info_lines as $line)
		{
			// new cat?
			preg_match("~<h2>(.*)</h2>~", $line, $title) ? $cat = $title[1] : null;
			if(preg_match("~<tr><td[^>]+>([^<]*)</td><td[^>]+>([^<]*)</td></tr>~", $line, $val))
			{
				$info_arr[$cat][$val[1]] = $val[2];
			}
			elseif(preg_match("~<tr><td[^>]+>([^<]*)</td><td[^>]+>([^<]*)</td><td[^>]+>([^<]*)</td></tr>~", $line, $val))
			{
				$info_arr[$cat][$val[1]] = array("local" => $val[2], "master" => $val[3]);
			}
		}
		return $info_arr;
	}


   function getOS($user_agent = null)
	{
		if(!isset($user_agent) && isset($_SERVER['HTTP_USER_AGENT'])) {
			$user_agent = $_SERVER['HTTP_USER_AGENT'];
		}

		// https://stackoverflow.com/questions/18070154/get-operating-system-info-with-php
		$os_array = [
			'windows nt 10'                              =>  'Windows 10',
			'windows nt 6.3'                             =>  'Windows 8.1',
			'windows nt 6.2'                             =>  'Windows 8',
			'windows nt 6.1|windows nt 7.0'              =>  'Windows 7',
			'windows nt 6.0'                             =>  'Windows Vista',
			'windows nt 5.2'                             =>  'Windows Server 2003/XP x64',
			'windows nt 5.1'                             =>  'Windows XP',
			'windows xp'                                 =>  'Windows XP',
			'windows nt 5.0|windows nt5.1|windows 2000'  =>  'Windows 2000',
			'windows me'                                 =>  'Windows ME',
			'windows nt 4.0|winnt4.0'                    =>  'Windows NT',
			'windows ce'                                 =>  'Windows CE',
			'windows 98|win98'                           =>  'Windows 98',
			'windows 95|win95'                           =>  'Windows 95',
			'win16'                                      =>  'Windows 3.11',
			'mac os x 10.1[^0-9]'                        =>  'Mac OS X Puma',
			'macintosh|mac os x'                         =>  'Mac OS X',
			'mac_powerpc'                                =>  'Mac OS 9',
			'ubuntu'                                     =>  'Linux - Ubuntu',
			'iphone'                                     =>  'iPhone',
			'ipod'                                       =>  'iPod',
			'ipad'                                       =>  'iPad',
			'android'                                    =>  'Android',
			'blackberry'                                 =>  'BlackBerry',
			'webos'                                      =>  'Mobile',
			'linux'                                      =>  'Linux',

			'(media center pc).([0-9]{1,2}\.[0-9]{1,2})'=>'Windows Media Center',
			'(win)([0-9]{1,2}\.[0-9x]{1,2})'=>'Windows',
			'(win)([0-9]{2})'=>'Windows',
			'(windows)([0-9x]{2})'=>'Windows',

			// Doesn't seem like these are necessary...not totally sure though..
			//'(winnt)([0-9]{1,2}\.[0-9]{1,2}){0,1}'=>'Windows NT',
			//'(windows nt)(([0-9]{1,2}\.[0-9]{1,2}){0,1})'=>'Windows NT', // fix by bg

			'Win 9x 4.90'=>'Windows ME',
			'(windows)([0-9]{1,2}\.[0-9]{1,2})'=>'Windows',
			'win32'=>'Windows',
			'(java)([0-9]{1,2}\.[0-9]{1,2}\.[0-9]{1,2})'=>'Java',
			'(Solaris)([0-9]{1,2}\.[0-9x]{1,2}){0,1}'=>'Solaris',
			'dos x86'=>'DOS',
			'Mac OS X'=>'Mac OS X',
			'Mac_PowerPC'=>'Macintosh PowerPC',
			'(mac|Macintosh)'=>'Mac OS',
			'(sunos)([0-9]{1,2}\.[0-9]{1,2}){0,1}'=>'SunOS',
			'(beos)([0-9]{1,2}\.[0-9]{1,2}){0,1}'=>'BeOS',
			'(risc os)([0-9]{1,2}\.[0-9]{1,2})'=>'RISC OS',
			'unix'=>'Unix',
			'os/2'=>'OS/2',
			'freebsd'=>'FreeBSD',
			'openbsd'=>'OpenBSD',
			'netbsd'=>'NetBSD',
			'irix'=>'IRIX',
			'plan9'=>'Plan9',
			'osf'=>'OSF',
			'aix'=>'AIX',
			'GNU Hurd'=>'GNU Hurd',
			'(fedora)'=>'Linux - Fedora',
			'(kubuntu)'=>'Linux - Kubuntu',
			'(ubuntu)'=>'Linux - Ubuntu',
			'(debian)'=>'Linux - Debian',
			'(CentOS)'=>'Linux - CentOS',
			'(Mandriva).([0-9]{1,3}(\.[0-9]{1,3})?(\.[0-9]{1,3})?)'=>'Linux - Mandriva',
			'(SUSE).([0-9]{1,3}(\.[0-9]{1,3})?(\.[0-9]{1,3})?)'=>'Linux - SUSE',
			'(Dropline)'=>'Linux - Slackware (Dropline GNOME)',
			'(ASPLinux)'=>'Linux - ASPLinux',
			'(Red Hat)'=>'Linux - Red Hat',
			// Loads of Linux machines will be detected as unix.
			// Actually, all of the linux machines I've checked have the 'X11' in the User Agent.
			//'X11'=>'Unix',
			'(linux)'=>'Linux',
			'(amigaos)([0-9]{1,2}\.[0-9]{1,2})'=>'AmigaOS',
			'amiga-aweb'=>'AmigaOS',
			'amiga'=>'Amiga',
			'AvantGo'=>'PalmOS',
			//'(Linux)([0-9]{1,2}\.[0-9]{1,2}\.[0-9]{1,3}(rel\.[0-9]{1,2}){0,1}-([0-9]{1,2}) i([0-9]{1})86){1}'=>'Linux',
			//'(Linux)([0-9]{1,2}\.[0-9]{1,2}\.[0-9]{1,3}(rel\.[0-9]{1,2}){0,1} i([0-9]{1}86)){1}'=>'Linux',
			//'(Linux)([0-9]{1,2}\.[0-9]{1,2}\.[0-9]{1,3}(rel\.[0-9]{1,2}){0,1})'=>'Linux',
			'[0-9]{1,2}\.[0-9]{1,2}\.[0-9]{1,3}'=>'Linux',
			'(webtv)/([0-9]{1,2}\.[0-9]{1,2})'=>'WebTV',
			'Dreamcast'=>'Dreamcast OS',
			'GetRight'=>'Windows',
			'go!zilla'=>'Windows',
			'gozilla'=>'Windows',
			'gulliver'=>'Windows',
			'ia archiver'=>'Windows',
			'NetPositive'=>'Windows',
			'mass downloader'=>'Windows',
			'microsoft'=>'Windows',
			'offline explorer'=>'Windows',
			'teleport'=>'Windows',
			'web downloader'=>'Windows',
			'webcapture'=>'Windows',
			'webcollage'=>'Windows',
			'webcopier'=>'Windows',
			'webstripper'=>'Windows',
			'webzip'=>'Windows',
			'wget'=>'Windows',
			'Java'=>'Unknown',
			'flashget'=>'Windows',

			// delete next line if the script show not the right OS
			//'(PHP)/([0-9]{1,2}.[0-9]{1,2})'=>'PHP',
			'MS FrontPage'=>'Windows',
			'(msproxy)/([0-9]{1,2}.[0-9]{1,2})'=>'Windows',
			'(msie)([0-9]{1,2}.[0-9]{1,2})'=>'Windows',
			'libwww-perl'=>'Unix',
			'UP.Browser'=>'Windows CE',
			'NetAnts'=>'Windows',
		];

		// https://github.com/ahmad-sa3d/php-useragent/blob/master/core/user_agent.php
		$arch_regex = '/\b(x86_64|x86-64|Win64|WOW64|x64|ia64|amd64|ppc64|sparc64|IRIX64)\b/ix';
		$arch = preg_match($arch_regex, $user_agent) ? '64' : '32';

		foreach ($os_array as $regex => $value) {
			if (preg_match('{\b('.$regex.')\b}i', $user_agent)) {
				return $value.' x'.$arch;
			}
		}

		return 'Unknown';
	}

   function updateUnlockingWebInvoice($invId, $customerId, $objDBCD14, $action = '')
   {
	   
	  // This logic is for to check iF PAID invoice of other webs reached to this state.
	  $objDBCD14->execute("UPDATE tbl_gf_order_payments SET OtherWebsFuncReach = OtherWebsFuncReach + 1 WHERE OrderPaymentId = '$invId'");
	
	
      if($_SERVER['HTTP_HOST'] != 'localhost')
      {
         $BASE_URL = $_SERVER['DOCUMENT_ROOT'];
         require($BASE_URL.'/include/php/config.php');
         //echo $BASE_URL.'/'.$BACKEND_FOLDER;
         require($BASE_URL.'/'.$BACKEND_FOLDER.'/apis/gsmfusionapi/api.php');
      }
      else
      {
         //require('../../../include/php/config.php');
         //echo $BASE_URL.'/'.$BACKEND_FOLDER;
         require('../admincp/apis/gsmfusionapi/api.php');
      }
      $objAPI = new API();
      $msg = '';
      $row = $objDBCD14->queryUniqueObject("SELECT UserName, SecretAPIKey, SecretAPIKeyURL, IPNURL FROM tbl_gf_customers 
               WHERE CustomerId = '$customerId'");
		

      if(isset($row->SecretAPIKey) && $row->SecretAPIKey != '')
      {
         $ARR_KEYS = getDataEncKeys($objDBCD14);
         //$apiKey = decryptFormData($row->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]);
         $apiKey = $row->SecretAPIKey;
         $url = $row->SecretAPIKeyURL;
         $ipnURL = $row->IPNURL;
         $userName = encryptFormData($row->UserName, $ARR_KEYS[0], $ARR_KEYS[1]);
      
         $para = array();
         $rw = $objDBCD14->queryUniqueObject("SELECT OrderPrice, Amount, OrderToken, UnlockInvoiceId, TransactionId, PayerEmail, 
                     FutueLinkOtherAPI FROM tbl_gf_order_payments WHERE OrderPaymentId = '$invId'");
         
		 
		 if($rw->FutueLinkOtherAPI == '0')
         {
            $para['ecomInvId'] = encryptFormData($invId, $ARR_KEYS[0], $ARR_KEYS[1]);
            $para['invId'] = encryptFormData($rw->UnlockInvoiceId, $ARR_KEYS[0], $ARR_KEYS[1]);
            $para['credits'] = encryptFormData($rw->OrderPrice, $ARR_KEYS[0], $ARR_KEYS[1]);
            $para['amount'] = encryptFormData($rw->Amount, $ARR_KEYS[0], $ARR_KEYS[1]);
            $para['token'] = $rw->OrderToken;
            $para['transactionId'] = stripslashes($rw->TransactionId);
            $para['payerEml'] = stripslashes($rw->PayerEmail);
            
			if($action == '')
               $action = 'inv-ipn';
            $arrResponse = $objAPI->doAction($action, $userName, $apiKey, $url, $para);
            
			if (is_array($arrResponse))
            {
               if (isset($arrResponse['ERROR'][0]))
                  $msg = htmlspecialchars($arrResponse['ERROR'][0]['MESSAGE']);
               else if (isset($arrResponse['SUCCESS'][0]))
               {
                  $msg = htmlspecialchars($arrResponse['SUCCESS'][0]['MESSAGE']);
               }
            }
         }
         else if($rw->FutueLinkOtherAPI == '1' && $ipnURL != '')
         {
            $para['ecomInvId'] = $invId;
            $para['invId'] = $rw->UnlockInvoiceId;
            $para['credits'] = $rw->OrderPrice;
            $para['amount'] = $rw->Amount;
            $para['token'] = $rw->OrderToken;
            $para['status'] = 'success';
            $para['transactionId'] = stripslashes($rw->TransactionId);
            $objAPI->doAction_Other($ipnURL, $para);
            $msg = 'Operation has been completed successfully!';
         }

		 //$details = "Results: " . print_r( $para, true );
		 //debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);


      }
      return $msg;
   }
   function updateUnlockingWebInvoiceBk($invId, $customerId, $objDBCD14, $action = '')
   {
   if($_SERVER['HTTP_HOST'] != 'localhost')
   {
   $BASE_URL = $_SERVER['DOCUMENT_ROOT'];
   require($BASE_URL.'/include/php/config.php');
   //echo $BASE_URL.'/'.$BACKEND_FOLDER;
   require($BASE_URL.'/'.$BACKEND_FOLDER.'/apis/gsmfusionapi/api.php');
   }
   else
   {
   //require('../../../include/php/config.php');
   //echo $BASE_URL.'/'.$BACKEND_FOLDER;
   require('../admincp/apis/gsmfusionapi/api.php');
   }
   $objAPI = new API();
   $msg = '';
   $row = $objDBCD14->queryUniqueObject("SELECT UserName, SecretAPIKey, SecretAPIKeyURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
   if(isset($row->SecretAPIKey) && $row->SecretAPIKey != '')
   {
   $ARR_KEYS = getDataEncKeys($objDBCD14);
   //$apiKey = decryptFormData($row->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]);
   $apiKey = $row->SecretAPIKey;
   $url = $row->SecretAPIKeyURL;
   $userName = encryptFormData($row->UserName, $ARR_KEYS[0], $ARR_KEYS[1]);
   
   $para = array();
   $rw = $objDBCD14->queryUniqueObject("SELECT OrderPrice, Amount, OrderToken, UnlockInvoiceId, TransactionId, PayerEmail, Vat FROM tbl_gf_order_payments 
   				WHERE OrderPaymentId = '$invId'");
   $para['ecomInvId'] = encryptFormData($invId, $ARR_KEYS[0], $ARR_KEYS[1]);
   $para['invId'] = encryptFormData($rw->UnlockInvoiceId, $ARR_KEYS[0], $ARR_KEYS[1]);
   $para['credits'] = encryptFormData($rw->OrderPrice, $ARR_KEYS[0], $ARR_KEYS[1]);
   $para['amount'] = encryptFormData($rw->Amount, $ARR_KEYS[0], $ARR_KEYS[1]);
   $para['token'] = $rw->OrderToken;
   $para['vat'] = $rw->Vat;
   $para['transactionId'] = stripslashes($rw->TransactionId);
   $para['payerEml'] = stripslashes($rw->PayerEmail);
   if($action == '')
   	$action = 'inv-ipn';
   $arrResponse = $objAPI->doAction($action, $userName, $apiKey, $url, $para);
   /*echo '<pre>';
   print_r($arrResponse);
   echo '</pre>';*/
   if (is_array($arrResponse))
   {
   	if (isset($arrResponse['ERROR'][0]))
   		$msg = htmlspecialchars($arrResponse['ERROR'][0]['MESSAGE']);
   	else if (isset($arrResponse['SUCCESS'][0]))
   	{
   		$msg = htmlspecialchars($arrResponse['SUCCESS'][0]['MESSAGE']);
   	}
   }
   }
   return $msg;
   }
   function updateUnlockingWebInvoice123($invId, $customerId, $objDBCD14, $action = '')
   {
   if($_SERVER['HTTP_HOST'] != 'localhost')
   {
   $BASE_URL = $_SERVER['DOCUMENT_ROOT'];
   require($BASE_URL.'/include/php/config.php');
   //echo $BASE_URL.'/'.$BACKEND_FOLDER;
   require($BASE_URL.'/'.$BACKEND_FOLDER.'/apis/gsmfusionapi/api.php');
   }
   else
   {
   //require('../../../include/php/config.php');
   //echo $BASE_URL.'/'.$BACKEND_FOLDER;
   require('../admincp/apis/gsmfusionapi/api.php');
   }
   $objAPI = new API();
   $msg = '';
   $row = $objDBCD14->queryUniqueObject("SELECT UserName, SecretAPIKey, SecretAPIKeyURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
   if(isset($row->SecretAPIKey) && $row->SecretAPIKey != '')
   {
   echo '11111111111111111111111111';
   $ARR_KEYS = getDataEncKeys($objDBCD14);
   //$apiKey = decryptFormData($row->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]);
   $apiKey = $row->SecretAPIKey;
   $url = $row->SecretAPIKeyURL;
   $userName = encryptFormData($row->UserName, $ARR_KEYS[0], $ARR_KEYS[1]);
   
   $para = array();
   $rw = $objDBCD14->queryUniqueObject("SELECT OrderPrice, Amount, OrderToken, UnlockInvoiceId, TransactionId, PayerEmail FROM tbl_gf_order_payments 
   				WHERE OrderPaymentId = '$invId'");
   $para['ecomInvId'] = encryptFormData($invId, $ARR_KEYS[0], $ARR_KEYS[1]);
   $para['invId'] = encryptFormData($rw->UnlockInvoiceId, $ARR_KEYS[0], $ARR_KEYS[1]);
   $para['credits'] = encryptFormData($rw->OrderPrice, $ARR_KEYS[0], $ARR_KEYS[1]);
   $para['amount'] = encryptFormData($rw->Amount, $ARR_KEYS[0], $ARR_KEYS[1]);
   $para['token'] = $rw->OrderToken;
   $para['transactionId'] = stripslashes($rw->TransactionId);
   $para['payerEml'] = stripslashes($rw->PayerEmail);
   echo '<pre>';
   print_r($para);
   echo '</pre>';
   echo '================='.$action.'<br>'.$userName.'<br>'.$apiKey.'<br>'.$url;
   if($action == '')
   	$action = 'inv-ipn';
   $arrResponse = $objAPI->doAction($action, $userName, $apiKey, $url, $para);
   echo '<pre>';
   print_r($arrResponse);
   echo '</pre>';
   if (is_array($arrResponse))
   {
   	if (isset($arrResponse['ERROR'][0]))
   		$msg = htmlspecialchars($arrResponse['ERROR'][0]['MESSAGE']);
   	else if (isset($arrResponse['SUCCESS'][0]))
   	{
   		$msg = htmlspecialchars($arrResponse['SUCCESS'][0]['MESSAGE']);
   	}
   }
   }
   return $msg;
   }
   function updateCustomerBalance($invId, $customerId, $type, $objDBCD14, $newCredits = '', $comments = '', $fees = '', $category = '')
   {
   $ARR_KEYS = getDataEncKeys($objDBCD14);
   $balance = 0;
   if($newCredits == '')
   {
   $rw = $objDBCD14->queryUniqueObject("SELECT OrderPrice FROM tbl_gf_order_payments WHERE OrderPaymentId = '$invId'");
   $newCredits = $rw->OrderPrice;
   }
   $rsCredits = $objDBCD14->queryUniqueObject("SELECT Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
   if (isset($rsCredits->Balance) && $rsCredits->Balance != '')
   {
   $balance = decryptFormData($rsCredits->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
   }
   if($type == 'add')
   {
   $balance += $newCredits;
   $updatedCredits = $newCredits;
   $hstDesc = "+ Add Funds (Invoice #$invId)";
   
    // This logic is for to check how many add funds generated for each invoice
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET AddInvoiceCount = AddInvoiceCount + 1 WHERE OrderPaymentId = '$invId'");
	
	// Logs add for Invoice Add
	$objDBCD14->execute("INSERT INTO tbl_gf_order_payments_add_logs SET InvId = '$invId', AddAmount = '$newCredits', Details = '$hstDesc', 
	IsManual = 1");
	
   }
   else if($type == 'add-order-payment')
   {
   $balance += $newCredits;
   $updatedCredits = $newCredits;
   $hstDesc = "+ Add Store Order (Invoice #$invId)";
   }
   else if($type == 'add-order-payment-reject')
   {
   $balance += $newCredits;
   $updatedCredits = $newCredits;
   $hstDesc = "+ Rejected Store Order (Invoice #$invId)";
   }
   else if($type == 'rejected-payment')
   {
   $balance += $newCredits;
   $updatedCredits = $newCredits;
   $hstDesc = "+ Rejected (Invoice #$invId)";
   }
   else if($type == 'rebate')
   {
   $balance -= $newCredits;
   $updatedCredits = '-'.$newCredits;
   //$hstDesc = "- Rebated Funds (Invoice #$invId)";
   $hstDesc = "- Rebated Funds";
   }
   else if($type == 'order-rebate')
   {
   $balance -= $newCredits;
   $updatedCredits = '-'.$newCredits;
   //$hstDesc = "- Rebated Funds (Invoice #$invId)";
   $hstDesc = "- Shop Order Invoice# " . $invId;
   }
   else if($type == 'order-rebate-reject')
   {
   $balance -= $newCredits;
   $updatedCredits = '-'.$newCredits;
   //$hstDesc = "- Rebated Funds (Invoice #$invId)";
   $hstDesc = "Rejected Store Order Invoice# " . $invId;
   }
   else if($type == 'order-rebate-codes')
   {
   $balance -= $newCredits;
   $newCredits = '-'.$newCredits;
   //$hstDesc = "- Rebated Funds (Invoice #$invId)";
   $hstDesc = "- Order Invoice# " . $invId;
   }
   else if($type == 'package-purchase')
   {
   $balance -= $newCredits;
   $updatedCredits = '-'.$newCredits;
   //$hstDesc = "- Rebated Funds (Invoice #$invId)";
   $hstDesc = "- Package Purchase Invoice# " . $invId;
   }
   else if($type == 'withdraw')
   {
   $balance -= $newCredits;
   $updatedCredits = '-'.$newCredits;
   //$hstDesc = "- Rebated Funds (Invoice #$invId)";
   $hstDesc = "- Withdraw Amount";
   }
   $newBalance = encryptFormData($balance, $ARR_KEYS[0], $ARR_KEYS[1]);
   
   $objDBCD14->execute("UPDATE tbl_gf_customers SET Balance = '$newBalance' WHERE CustomerId = '$customerId'");
   $dtTm = setDtTmWRTYourCountry($objDBCD14);
   

   //$details = "INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$newCredits', Description = '$hstDesc', HistoryDtTm = '$dtTm', CreditsLeft = '$balance', Comments = '$comments', Fee = '$fees', Type = '$category'";
   //debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);

   $objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$newCredits', Description = '$hstDesc', 
   			HistoryDtTm = '$dtTm', CreditsLeft = '$balance', Comments = '$comments', Fee = '$fees', Type = '$category'");
	
	
	// This is for Notification
	$tcktNo = rand_integers(8);
	$ip = $_SERVER['REMOTE_ADDR'];
	$msg = convertNextLineToBRTag($hstDesc);
	$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
		 VALUES ('$tcktNo', '".$customerId."', '$invId', '', '', '$type', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");	
   }
   
   
   function updateCustomerBalanceForStoreOrder($invId, $customerId, $type, $objDBCD14, $newCredits = '', $comments = '', $fees = '', $category = '')
   {
   $ARR_KEYS = getDataEncKeys($objDBCD14);
   $balance = 0;
   
   $rsCredits = $objDBCD14->queryUniqueObject("SELECT Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
   if (isset($rsCredits->Balance) && $rsCredits->Balance != '')
   {
   $balance = decryptFormData($rsCredits->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
   }
   if($type == 'add-order-payment')
   {
	   
	   if($newCredits == '')
	   {
	   //$rw = $objDBCD14->queryUniqueObject("SELECT Amount FROM tbl_gf_store_orders WHERE Id = '$invId'");
		//$details = "SELECT Amount FROM tbl_gf_store_orders WHERE InvoiceId = '$invId'  AND StoreId = '$customerId'";
		//debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);

	   $rw = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) as 'Amount'  FROM tbl_gf_store_orders WHERE InvoiceId = '$invId'  AND StoreId = '$customerId'");
	   $newCredits = $rw->Amount;
	   }
	   
	   $balance += $newCredits;
	   $updatedCredits = $newCredits;
	   $hstDesc = "+ Add Store Order (Invoice #$invId)";
   }
   else if($type == 'refund-order-payment')
   {
	   if($newCredits == '')
	   {
	   //$rw = $objDBCD14->queryUniqueObject("SELECT Amount FROM tbl_gf_store_orders WHERE Id = '$invId'");
		//$details = "SELECT Amount FROM tbl_gf_store_orders WHERE InvoiceId = '$invId'  AND StoreId = '$customerId'";
		//debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);

		   $rw = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) as 'Amount'  FROM tbl_gf_store_orders WHERE InvoiceId = '$invId'  AND StoreId = '$customerId'");
		   $newCredits = $rw->Amount;
	   }
	   
	   $balance += $newCredits;
	   $updatedCredits = $newCredits;
	   $hstDesc = "+ Rejected Store Order (Invoice #$invId), Amount has been Refund";
   }
   else if($type == 'order-rebate-reject')
   {
	   
	   if($newCredits == '')
	   {
	   $rw = $objDBCD14->queryUniqueObject("SELECT Amount FROM tbl_gf_store_orders WHERE Id = '$invId'");
	   
	   $newCredits = $rw->Amount;
	   }
	   
	   $balance -= $newCredits;
	   $updatedCredits = '-'.$newCredits;
	   //$hstDesc = "- Rebated Funds (Invoice #$invId)";
	   $hstDesc = "Rejected Store Order Invoice# " . $invId;
   }
    else if($type == 'add-order-payment-reject'){

	   if($newCredits == '')
	   {
	   $rw = $objDBCD14->queryUniqueObject("SELECT Amount FROM tbl_gf_store_orders WHERE Id = '$invId'");
	   
	   $newCredits = $rw->Amount;
	   }
	   $balance += $newCredits;
	   $updatedCredits = $newCredits;
	   $hstDesc = "+ Rejected Store Order (Invoice #$invId) Amount has been Refund";
   }
   $newBalance = encryptFormData($balance, $ARR_KEYS[0], $ARR_KEYS[1]);

    if($newCredits > 0){

		$objDBCD14->execute("UPDATE tbl_gf_customers SET Balance = '$newBalance' WHERE CustomerId = '$customerId'");
	    $dtTm = setDtTmWRTYourCountry($objDBCD14);
	   
		$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$newCredits', Description = '$hstDesc', HistoryDtTm = '$dtTm', CreditsLeft = '$balance', Comments = '$comments', Fee = '$fees', Type = '$category'");
				
		// This is for Notification
		$tcktNo = rand_integers(8);
		$ip = $_SERVER['REMOTE_ADDR'];
		$msg = convertNextLineToBRTag($hstDesc);
		$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
			 VALUES ('$tcktNo', '".$customerId."', '$invId', '', '', '$type', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");
	}
	   	
   }
   
   function getDomainNameOnly($input)
   {
   return preg_replace( "#^[^:/.]*[:/]+#i", "", preg_replace( "{/$}", "", urldecode($input)));
   }
   
   function sendWhatsAppMsg($number,$message)
   { 
	$chatApiToken = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE2MTc4MTQ2MTAsInVzZXIiOiI5MjMxODQwMzQxMTIifQ.SU8JewojjuMnZcFi59QkYDSXg82WOj49DTwL0Fw0gFo";
	//$number = "+923337276342"; // Number
	//$message = "Hello :)"; // Message
	 
	$curl = curl_init();
	curl_setopt_array($curl, array(
	  CURLOPT_URL => 'http://chat-api.phphive.info/message/send/text',
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'POST',
	  CURLOPT_POSTFIELDS =>json_encode(array("jid"=> $number."@s.whatsapp.net", "message" => $message)),
	  CURLOPT_HTTPHEADER => array(
		'Authorization: Bearer '.$chatApiToken,
		'Content-Type: application/json'
	  ),
	));
	 
	$response = curl_exec($curl);
	echo "<pre>";
	print_r($response);
	exit;
	
	curl_close($curl);
	echo $response;
   }
   
   
   function checkKYCLimit($merchantName,$merchantEmail,$custEmail,$objDBCD14,$invId='',$INV_AMOUNT='',$fees='',$PAYMENT_METHOD='')
   {
		$rowKYC = $objDBCD14->queryUniqueObject("SELECT KycLimit1, KycLimit2, KycLimit3 FROM tbl_gf_email_settings");
		$rowCustomerTotalAmount = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) as TotalAmount FROM tbl_gf_order_payments WHERE PaymentStatus = 2 AND UnlockUserEmail = '$custEmail' || ShippingEmail = '$custEmail' ");
		
		$case_no = '';
		if(isset($rowCustomerTotalAmount)){
			if($rowCustomerTotalAmount->TotalAmount >= $rowKYC->KycLimit1 && $rowCustomerTotalAmount->TotalAmount <= $rowKYC->KycLimit2){
				$case_no = 1;
				$comments = 'This is the 1st warning to <b>'.$custEmail.'</b> for KYC';
			}
			
			else if($rowCustomerTotalAmount->TotalAmount >= $rowKYC->KycLimit2 && $rowCustomerTotalAmount->TotalAmount <= $rowKYC->KycLimit3){
				$case_no = 2;
				$comments = 'This is the 2nd warning to <b>'.$custEmail.'</b> for KYC';
			}
			
			else if($rowCustomerTotalAmount->TotalAmount >= $rowKYC->KycLimit3){
				$case_no = 3;
				$comments = 'This is the 3rd warning to <b>'.$custEmail.'</b> for KYC';
			}
			
			if($case_no != ''){
				sendKYCEmailToMerchant($merchantName,$merchantEmail,$custEmail,$case_no,$objDBCD14,$comments,$invId,$INV_AMOUNT,$fees,$PAYMENT_METHOD);
			}
		}	
   }
   function sendKYCEmailToMerchant($merchantName,$merchantEmail,$custEmail,$case_no,$objDBCD14,$comments = '',$invId='',$INV_AMOUNT='',$fees='',$PAYMENT_METHOD='')
   {
	
	$lnk = '';
   	$unRow = '';
   	$msg = '';
   	$arr = getEmailDetails($objDBCD14);
   	
	$template = 43;
	if($case_no == 1){
		$template = 43;
	}
	else if($case_no == 2){
		$template = 44;
	}
	else if($case_no == 3){
		$template = 45;
	}
	
	list($subject, $contents, $sendCopy) = getEmailContents($template, $objDBCD14);
	
	$total = $INV_AMOUNT + $fees;
	$netAmount = number_format($total, 2);
	
   	$placeholders  = array("#CUSTOMER_NAME#", "#MSG#", "#INVOICEID#", "#AMOUNT#", "#FEE#", "#TOTAL#", "#PAYMENT_METHOD#");
   	$replacedData = array($merchantName,$comments,$invId,$INV_AMOUNT,$fees,$netAmount,$PAYMENT_METHOD);
   	$subject = str_replace($placeholders, $replacedData, $subject);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	
   	sendMail($objDBCD14, $merchantEmail, $arr[0], $arr[1], $subject, $emailMsg, $arr[4], '');
   	//sendMail($objDBCD14, 'ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $subject, $emailMsg, '', '');
   
   }
   
   function ReviewEmailLink($Name,$Email,$InvId='',$objDBCD14)
   {
	
	$lnk = '';
   	$unRow = '';
   	$msg = '';
   	$arr = getEmailDetails($objDBCD14);
   	
	list($subject, $contents, $sendCopy) = getEmailContents(46, $objDBCD14);
	
	$url = 'https://'.$_SERVER['HTTP_HOST'].'/review.php?invId='.base64_encode($InvId);
	
    $link = '<a style="background: #e03434; color: #fff; padding: 15px 40px; text-align: center; " target="_blank" href="'.$url.'"> Click here</a>';
	
   	$placeholders  = array("#CUSTOMER_NAME#", "#INVOICEID#", "#LINK#");
   	$replacedData = array($Name,$InvId,$link);
   	$subject = str_replace($placeholders, $replacedData, $subject);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   	
   	sendMail($objDBCD14, $Email, $arr[0], $arr[1], $subject, $emailMsg, $arr[4], '');
   	
   }
   
   
   function CustomerReview($Name,$Email,$InvId='',$Rate='',$Satisfied='',$Comments='',$objDBCD14)
   {
	$lnk = '';
   	$unRow = '';
   	$msg = '';
   	$arr = getEmailDetails($objDBCD14);
   	
	list($subject, $contents, $sendCopy) = getEmailContents(47, $objDBCD14);
	
	$unRow = '';
	if($InvId != '')
   	{
   		$unRow .= '
		  <td width="120" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
			 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Invoice Id:</p>
		  </td>
		  <td valign="top" align="left">
			 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$InvId.'</p>
		  </td>
	   </tr>';
   	}
	$placeholders  = array("#CUSTOMER_NAME#", "#INVOICEID#", "#NAME#", "#EMAIL#", "#RATE#", "#SATISFIED#", "#COMMENTS#","#LINK#","#INVOICEIDTR#");
   	$replacedData = array($Name,$InvId,$Name,$Email,$Rate,$Satisfied,$Comments,$link,$unRow);
   	$subject = str_replace($placeholders, $replacedData, $subject);
   	$emailMsg = str_replace($placeholders, $replacedData, $contents);
   
   	sendMail($objDBCD14, $arr[4], $arr[0], $arr[1], $subject, $emailMsg, $arr[4], '');
   	
   }

   function telegramInformToAdmin($objDBCD14, $type = 1, $invoiceId=''){

		//$apiToken = '5055254194:AAGit0XKshxAocNOqA6ahbtsWRzTam0Amyo'; 	
		$apiToken = '6725921732:AAFp5s-gXvu27pXT8WgmrFJpfRkrxhIkVjI';
		$concat = 'ChatId > 0 ';
		$messageDynamic = '';
		//$message   = 'Hi #NAME#' . PHP_EOL;
		$message   = '';
		
		// Link Payment and Other Webs
		if($type == 1){
			
			$row = $objDBCD14->queryUniqueObject("SELECT CONCAT(FirstName, ' ', LastName) AS Name, OrderPaymentId, Email,OrderPrice, A.Fee,CustomerId, Amount, PayFromLink,UnlockInvoiceId, B.PaymentMethod AS PaymentMode, OrderPrice,Amount, PaymentStatus, PayerEmail, TransactionId, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate,  Currency, ByAdmin,  PaymentMethodId FROM tbl_gf_order_payments A LEFT JOIN  tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) WHERE OrderPaymentId = '$invoiceId'");

			// Status
			$status = 'Pending';
			if($row->PaymentStatus == 2){
				$status = 'PAID';
			}
			if($row->PaymentStatus == 5){
				$status = 'REVIEWED';
			}

			// Payment Type
			$paymenttype = '';
			if($row->PayFromLink == 1){
				$paymenttype = 'Link Payment';
				
				$concat .= ' AND LinkPayments = 1 ';
			}
			else if($row->UnlockInvoiceId > 0){
				$paymenttype = 'Other Webs';
				
				$concat .= ' AND OtherWebs = 1 ';
			}

			//$messageDynamic .= 'A New Payment has been marked as <b>' .$status . '</b>. ' .PHP_EOL.PHP_EOL.'<b>Below are the Details:</b> ' . PHP_EOL;	
			$messageDynamic .= ' <b>'.$status.' Invoice#:</b> '.$row->OrderPaymentId  . PHP_EOL;	
			$messageDynamic .= ' <b>Amount: </b>'.$row->OrderPrice .' USD' . PHP_EOL;	
			$messageDynamic .= ' <b>Merchant Name:</b> '.ucwords($row->Name) . PHP_EOL;	
			$messageDynamic .= ' <b>Payer Email:</b> '.$row->PayerEmail . PHP_EOL;	
			$messageDynamic .= ' <b>Payment Method:</b> '.$row->PaymentMode . PHP_EOL;	
			$messageDynamic .= ' <b>Payment Type:</b> '.$paymenttype . PHP_EOL;	

		}
		
		// Check Out Orders Main Website for 2 Store Website for 3
		if($type == 2 || $type == 3){
					
			$rsOrders = $objDBCD14->query("SELECT A.*,OP.CustPhone,OP.OrderPaymentId,OP.Amount,OP.OrderPrice,OP.Flat,OP.Vat,OP.Email,OP.Fee,OP.FirstName,OP.LastName,OP.TransactionId,P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders A 
			JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
			JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
			WHERE A.InvoiceId = '$invoiceId'");
			
			$count = $objDBCD14->numRows($rsOrders);
			
			while($rsOrder = $objDBCD14->fetchNextObject($rsOrders)){
			
			   $storeId = $rsOrder->StoreId;
			   $invoiceId = $rsOrder->InvoiceId;
			   $mobNo = $rsOrder->CustPhone;
			   $gateway = $rsOrder->PaymentMethod;
			   
			   $total = $rsOrder->Amount;
			   $subTotal = $rsOrder->OrderPrice;
			   $fee = $rsOrder->Fee;
			   $flat = $rsOrder->Flat;
			   $vat = $rsOrder->Vat;
			   $orderNo = $rsOrder->Id;
			   $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
			   $email = $rsOrder->Email;
			   $transactionId = $rsOrder->TransactionId;
			   //$email = 'ahmedjavedsw15@gmail.com';
			   
			   $feesTotal = $fee+$vat+$flat;
			   $currency = '$';
			   
			   $cartAmount = roundMe($rsOrder->Amount).' '.$currency;
			   $orderAmount = roundMe($rsOrder->Amount).' '.$currency;
		   }
		   
		   // Main Website
		   if($type == 2){
			   $messageDynamic .= 'A New Order has been placed from Main Website ' . PHP_EOL . PHP_EOL . '<b>Below are the Details:</b> ' . PHP_EOL;	
				$messageDynamic .= ' <b>Invoice#:</b> '.$invoiceId  . PHP_EOL;	
				$messageDynamic .= ' <b>Name:</b> '.$cName  . PHP_EOL;	
				$messageDynamic .= ' <b>Amount: </b>'.$orderAmount . PHP_EOL;	
				
				$concat .= ' AND CheckoutOrders = 1 ';
		   }
		   
		   // Merchant Store
		   if($type == 3){
			   
			   
			    $custId = $storeId;
			    $rsStore = $objDBCD14->queryUniqueObject("SELECT CustomerId,CONCAT(`FirstName`, ' ', `LastName`) as Name, FirstName, LastName,StoreConcatLink FROM tbl_gf_customers WHERE CustomerId = '$custId'");
	
			    $emailMsg = '';
			    if (isset($rsStore->CustomerId) && $rsStore->CustomerId != '')
			   {
				   $customerId = $rsStore->CustomerId;
				   $storeConcatLink = $rsStore->StoreConcatLink;
				  
				   $fullNameLink = $rsStore->FirstName . ' ' . $rsStore->LastName;
				   //$fullNameLink = str_replace(' ','-',strtolower($fullNameLink));
				   $linkStore = getDomainName().'/web/'.$storeConcatLink;   
			
			    }
			   
			    $messageDynamic .= 'A New Order has been placed from <b>'.$fullNameLink.'</b> Merchant Store '.$linkStore .  PHP_EOL . PHP_EOL . '<b>Below are the Details:</b> ' . PHP_EOL;	
				$messageDynamic .= ' <b>Invoice#:</b> '.$invoiceId  . PHP_EOL;	
				$messageDynamic .= ' <b>Customer:</b> '.$cName  . PHP_EOL;	
				$messageDynamic .= ' <b>Amount:</b> '.$orderAmount  . PHP_EOL . PHP_EOL;	
				
				$concat .= ' AND MerchantStoreOrder = 1 ';
		   }
			
		}
		
		// Payout
		if($type == 4){
			
			$rowWithdraw = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName, OrderPaymentId, OrderPrice,Email,OrderPrice, A.Fee,CustomerId, Amount, B.PaymentMethod AS PaymentMode, Amount, PaymentStatus, PayerEmail, TransactionId, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate,  Currency, ByAdmin,  PaymentMethodId, A.FLAT FROM tbl_gf_order_payments A LEFT JOIN  tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) WHERE OrderPaymentId = '$invoiceId'");
	
			$email = $rowWithdraw->Email;
			//$email = 'ahmedjavedsw15@gmail.com';
			
		    if($email != '')
		    {
			   $merchantName = $rowWithdraw->FirstName . ' ' .	$rowWithdraw->LastName;    
			   $currency = '$';	   
			   $cartAmount = roundMe($rowWithdraw->Amount).' '.$currency;
			   $shippingAmount = roundMe($rowWithdraw->Amount).' '.$currency;
			   $fee = roundMe($rowWithdraw->Fee);
			   $total = roundMe($rowWithdraw->Amount);
			   $withdrawAmount = roundMe($rowWithdraw->OrderPrice) . ' USD';
			   $flat = roundMe($rowWithdraw->FLAT);
			   $cart = '';
			   $rsFields = $objDBCD14->query("SELECT * FROM tbl_gf_invoice_withdraw_details WHERE InvId = '$invoiceId'");
		    }  
			
			$messageDynamic .= 'A New Withdraw request from <b>'.$merchantName.'</b>' . PHP_EOL . PHP_EOL . '<b>Below are the Details:</b> ' . PHP_EOL;	
			$messageDynamic .= ' <b>Amount:</b> '.$withdrawAmount  . PHP_EOL;
			$messageDynamic .= ' <b>Payment Mode:</b> '.$rowWithdraw->PaymentMode  . PHP_EOL;	
			while($rowFld = $objDBCD14->fetchNextObject($rsFields)) {
				$messageDynamic .= ' <b>' .  str_replace('_',' ',ucwords($rowFld->MetaKey)). ':</b> '.$rowFld->MetaValue  . PHP_EOL;	
			}
				
			$concat .= ' AND PAyout = 1 ';
		}
		
		// New Registration
		if($type == 5){
			
			$custId = $invoiceId;
			$IP = $_SERVER['REMOTE_ADDR'];
			
			$userInfo = $objDBCD14->queryUniqueObject("SELECT CustomerId,CONCAT(`FirstName`, ' ', `LastName`) as Name, FirstName, LastName,Phone,City,Address,State,CountryId,WebLink FROM tbl_gf_customers WHERE CustomerId = '$custId'");
			
			$rsCountry = $objDBCD14->queryUniqueObject("SELECT CountryId, Country, ISO FROM tbl_gf_countries WHERE CountryId = '".$userInfo->CountryId."' ORDER BY Country");
			
			$messageDynamic .= 'A New Registration ' . PHP_EOL . PHP_EOL . '<b>Below are the Details:</b> ' . PHP_EOL;	
			
			$messageDynamic .= ' <b>First Name:</b> '.$userInfo->FirstName  . PHP_EOL;
			$messageDynamic .= ' <b>Last Name:</b> '.$userInfo->LastName  . PHP_EOL;
			$messageDynamic .= ' <b>Phone#:</b> '.$userInfo->Phone  . PHP_EOL;
			$messageDynamic .= ' <b>Address:</b> '.$userInfo->Address  . PHP_EOL;
			$messageDynamic .= ' <b>Country:</b> '.$rsCountry->Country  . PHP_EOL;
			$messageDynamic .= ' <b>City:</b> '.$userInfo->City  . PHP_EOL;
			$messageDynamic .= ' <b>State:</b> '.$userInfo->State  . PHP_EOL;
			$messageDynamic .= ' <b>Website:</b> '.$userInfo->WebLink  . PHP_EOL;
			$messageDynamic .= ' <b>IP:</b> '.$IP  . PHP_EOL;
			
			$concat .= ' AND NewRegistration = 1 ';
			
		}
		// New Ticket
		if($type == 6){
			
			$tckId = $invoiceId;
			$rsTcktsB = $objDBCD14->queryUniqueObject("SELECT t.*, CONCAT(`FirstName`, ' ', `LastName`) as Name FROM tbl_gf_tickets t LEFT JOIN tbl_gf_customers as c on c.CustomerId = t.UserId WHERE TicketId = '".$tckId."' ORDER BY TicketId DESC");
			
			$messageDynamic .= 'A New Ticket ' . PHP_EOL . PHP_EOL . '<b>Below are the Details:</b> ' . PHP_EOL;	
			
			$messageDynamic .= ' <b>Ticket No:</b> '.$rsTcktsB->TicketNo  . PHP_EOL;
			$messageDynamic .= ' <b>Name:</b> '.$rsTcktsB->Name  . PHP_EOL;
			$messageDynamic .= ' <b>Subject:</b> '.$rsTcktsB->Subject  . PHP_EOL;
			$messageDynamic .= ' <b>Message:</b> '.$rsTcktsB->Message  . PHP_EOL;
			
			$concat .= ' AND NewTicket = 1 ';
			
		}
		
		$rsAdmins = $objDBCD14->query("SELECT *, CONCAT(FirstName, ' ', LastName) AS Name FROM tbl_gf_admin WHERE $concat");
		$count = $objDBCD14->numRows($rsAdmins);

		if($count != 0){
			while($row = $objDBCD14->fetchNextObject($rsAdmins)){

				$name = $row->Name;
				$message = str_replace('#NAME#',$name,$message);
				$message = $message . $messageDynamic;
				
				$data = array();
				$data = [ 
					'chat_id' => $row->ChatId, 
					'text' => $message, 
					'parse_mode' => 'HTML' 
				];
				
				if (($data1 = @file_get_contents("http://api.telegram.org/bot$apiToken/sendMessage?" . http_build_query($data) )) !== false) {
					//$response = file_get_contents("http://api.telegram.org/bot$apiToken/sendMessage?" . http_build_query($data) ); 
				}

			}
		}
		
		//$response = file_get_contents("http://api.telegram.org/bot$apiToken/sendMessage?" . http_build_query($data) ); 

   }
   
   
function getIPDetails(){
	
	$ipAddress = $_SERVER['REMOTE_ADDR']; // Replace with the IP address you want to look up

	//unset($_SESSION['IPCountry_'.$ipAddress]);
	
	if(isset($_SESSION['IPCountry_'.$ipAddress])){
		return str_replace('|',' ', $_SESSION['IPCountry_'.$ipAddress]);
	}
	else{
		
		$apiKey = '3a04b7a09116e7';
		
		// Create the API request URL
		$url = "http://ipinfo.io/{$ipAddress}?token={$apiKey}";

		// Perform the API request
		$response = file_get_contents($url);

		// Decode the JSON response
		$data = json_decode($response, true);
		// echo "<pre>";
		// print_r($data);
		// exit;
		// Extract and display the country name
		if (isset($data['country'])) {
			
			$latLong = $data['loc'];
			$latLongExploded = explode(',',$latLong);

			$country = $data['city'] . ' ' . $data['country'];
			
			$_SESSION['IPCountry_'.$ipAddress] = str_replace(' ','|',$country);
			$_SESSION['IPLat']  =   isset($latLongExploded[0]) ? $latLongExploded[0] : '';
			$_SESSION['IPLong'] = isset($latLongExploded[1]) ? $latLongExploded[1] : '';
			
			return $country;
		}
	}

	function checkInvoicesCount($indicatorId,$objDBCD14){
		$rsCount = $objDBCD14->queryUniqueObject("SELECT COUNT(*) as RecordCount FROM tbl_gf_order_payments WHERE PaymentStatus = 2 AND RakIndicator = '$indicatorId'");
		return isset($rsCount->RecordCount) ? $rsCount->RecordCount : 0;
	}
	function getRakPaymentDetailsOnUrl($url_curl, $authorization, $objDBCD14, $paymentId) {
		$attempts = 0;            // Initialize attempts
		$maxAttempts = 5;         // Maximum number of attempts
		$response = false;        // Initialize response
		$ch = curl_init();        // Initialize cURL
	
		// Keep trying until we get a response or reach max attempts
		while ($attempts < $maxAttempts && !$response) {
			$attempts++;
			
			// Set cURL options
			curl_setopt_array($ch, [
				CURLOPT_URL => $url_curl,
				CURLOPT_POST => false,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'],
				CURLOPT_HTTPHEADER => array(
					"authorization: Basic " . $authorization,
				)
			]);
	
			// Execute cURL request
			$e = curl_exec($ch);
			
			// Check if there was an error in the cURL request
			if (curl_errno($ch)) {
				$msg = "cURL error: " . curl_error($ch) . "\n";

				$edJsonDb1	= str_replace("'",'', $msg);
				$objDBCD14->execute("INSERT INTO cron_payment_logs (JsonResponse, InvId, ActualResponse) VALUES ('$edJsonDb1', '$paymentId', 1)");

				
				$response = false; // Set to false to retry
			} else {
				// Decode the JSON response
				$ed = json_decode(utf8_encode($e), true);
				
				$edJsonDb1	= str_replace("'",'',utf8_encode($e));
				$objDBCD14->execute("INSERT INTO cron_payment_logs (JsonResponse, InvId, ActualResponse) VALUES ('$edJsonDb1', '$paymentId', 1)");


				// Check if the response data is valid
				if ($ed && !empty($ed)) {
					// Data found, set response and break the loop
					$response = $ed;
					break;
				}
			}
	
			// Optional: Delay between retries (e.g., 2 seconds)
			sleep(2);
		}
	
		// Close cURL session
		curl_close($ch);
	
		// Return the response (or false if no valid response found)
		return $response ? $response : false;
	}

	function checkOrderDetailsFromRak($url_curl = '', $authorization  = '', $objDBCD14  = '', $paymentId  = '', $orderNo  = '') {

		echo 'hereee';
		exit;
		
		$attempts = 0;            // Initialize attempts
		$maxAttempts = 5;         // Maximum number of attempts
		$response = false;        // Initialize response
		$ch = curl_init();        // Initialize cURL
	
		
		// Keep trying until we get a response or reach max attempts
		while ($attempts < $maxAttempts && !$response) {
			$attempts++;
			
			$ch = curl_init($url_curl);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
				
			$headers = array();
			$headers[] = 'Authorization: Basic '. $authorization;
			$headers[] = 'Cache-Control: no-cache';
			$headers[] = 'Content-Type: application/json';

			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			$response = curl_exec($ch);
			
			echo "<pre>";
			print_r($response);
			exit;

			// Execute cURL request
			$e = curl_exec($ch);
			
			// Check if there was an error in the cURL request
			if (curl_errno($ch)) {
				$msg = "cURL error: " . curl_error($ch) . "\n";

				$edJsonDb1	= str_replace("'",'', $msg);
				$objDBCD14->execute("INSERT INTO cron_payment_logs (JsonResponse, InvId, ActualResponse) VALUES ('$edJsonDb1', '$paymentId', 1)");

				
				$response = false; // Set to false to retry
			} else {
				// Decode the JSON response
				$ed = json_decode(utf8_encode($e), true);
				
				$edJsonDb1	= str_replace("'",'',utf8_encode($e));
				$objDBCD14->execute("INSERT INTO cron_payment_logs (JsonResponse, InvId, ActualResponse) VALUES ('$edJsonDb1', '$paymentId', 1)");


				// Check if the response data is valid
				if ($ed && !empty($ed)) {
					// Data found, set response and break the loop
					$response = str_replace("'",'',$ed);
					break;
				}
			}
	
			// Optional: Delay between retries (e.g., 2 seconds)
			sleep(2);
		}
	
		// Close cURL session
		curl_close($ch);
	
		// Return the response (or false if no valid response found)
		return $response ? $response : false;
	}

	function cleanInputFields($input) {
		return preg_replace("/[\'\"\\\\;`:,]/", '', $input);
	}
}
  
   ?>