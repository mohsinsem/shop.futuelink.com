<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Telegram extends CI_Controller
{
	private $defaultMessage = '';
	private $rsStngs = array();
	private $userId = null;

	public function __construct()
	{
		parent::__construct();
		$this->defaultMessage = 'Sorry, I do not understand.';
		$this->rsStngs = (object)array();
	}

	public function index()
	{
		$this->autobot();
	}

	public function generate_one_time_token()
	{
		$UserId = $this->userId;
		//@file_put_contents(FCPATH . 'tele.txt', "User ID:" . $UserId . "\n\n", FILE_APPEND);
		$token = '';
		if (!empty($UserId)) {
			//@file_put_contents(FCPATH . 'tele.txt', "before helper:\n\n\n" , FILE_APPEND);
			$this->load->helper('string');
			//@file_put_contents(FCPATH . 'tele.txt', "after helper:\n\n\n" , FILE_APPEND);
			$token = random_string('alnum', 30);
			//@file_put_contents(FCPATH . 'tele.txt', "after TOKEN:$token\n\n\n" , FILE_APPEND);
			$this->db->where('UserId', $UserId)
				->update('tbl_gf_users', ['onetimetoken' => $token]);
			//@file_put_contents(FCPATH . 'tele.txt', "after QUERY:\n\n\n" , FILE_APPEND);

			return $token;

		}
		else
			return 0;

	}

	public function generate_token()
	{
		$UserId = $this->session->userdata('GSM_FUS_UserId');
		$token = '';
		if (!empty($UserId)) {
			$this->load->helper('string');
			$token = random_string('numeric', 6);
			$failSafe = 0; # to prevent infinite while loop
			# checking if same token already exists
			while ((!!$this->db->query("SELECT * FROM tbl_gf_users WHERE TelegramToken = '$token'")->row()) && ($failSafe <= 1000)) {
				$token = random_string('numeric', 6);
				$failSafe++;
			}

			$this->db->where('UserId', $UserId)
				->update('tbl_gf_users', ['TelegramToken' => $token]);
		}
		$botName = '';
		$telegramBotKey = $this->db->query("SELECT TelegramBotKey FROM tbl_gf_email_settings WHERE Id = 1")->row();
		if ($telegramBotKey && $telegramBotKey->TelegramBotKey) {
			$bot = new \TelegramBot\Api\BotApi($telegramBotKey->TelegramBotKey);
			$botName = $bot->getMe()->getUsername();
		}
		$html = 'Connect your account with your Telegram to get security alerts, orders status, check orders etc...<br><br>';
		if (!empty($botName)) {
			$html .= 'Just search for "<b>' . $botName . '</b>" with contacts';
		}
		$html .= '<div style="text-align: center;background: #ddd;padding: 10px;width: 50%;margin: 15px auto 0 auto;"><h3>' . $token . '</h3>Pairing Code</div>';
		echo $html;
	}

	public function autobot()
	{
		try {
			$inline = false;
			$messageId = null;
			$stepNo = -1;
			$flag = "1";
			$this->rsStngs = $this->db->query("SELECT TelegramBotKey FROM tbl_gf_email_settings WHERE Id = 1")->row();
			$telegramBotKey = $this->rsStngs;

			if ($telegramBotKey && $telegramBotKey->TelegramBotKey) {
				$bot = new \TelegramBot\Api\Client($telegramBotKey->TelegramBotKey);
				// run, bot, run!
				$flag .= "2";
				$bot->run();

				$update = json_decode(file_get_contents("php://input"), TRUE);
				@file_put_contents(FCPATH . 'tele.txt', "newinstance v1.33:" . print_r($update, true) . "\n");

				if ($update['callback_query'])
				{
					$chatId = $update["callback_query"]["message"]["chat"]["id"];
				}
				else
				{
					$chatId = $update["message"]["chat"]["id"];
				}

				$message = $this->cleanEmojis($update["message"]["text"]);
				file_put_contents(FCPATH . 'tele.txt', "message was:[" . $message . "]\nflag=" . $flag . "\n\n", FILE_APPEND);



/*				$reply = "This is testing";
				$messageId = $bot->sendMessage($chatId, $reply, 'html', false, null, null);
*/
				//@file_put_contents(FCPATH . 'tele.txt', "message:" . $message . "\n", FILE_APPEND);
				$telegramAuth = $this->db->where('TelegramId', $chatId)->get('tbl_gf_telegram_auth')->row();
				@file_put_contents(FCPATH . 'tele.txt', "Query:\n\n\n" . print_r($telegramAuth, true) . "\n", FILE_APPEND);

				$pairAccount = true;
				$userId = null;
				
				if ($telegramAuth) {
					$flag .= "3";
					@file_put_contents(FCPATH . 'tele.txt', "IF:\n\n\n", FILE_APPEND);
					if($telegramAuth->stepNo)
						$stepNo = $telegramAuth->stepNo;
					if ($telegramAuth->UserId) {
						$flag .= "4";
						$this->userId = $userId = $telegramAuth->UserId;
						$pairAccount = false;
					}
				} else {
					@file_put_contents(FCPATH . 'tele.txt', "ELSE:\n\n\n", FILE_APPEND);
					$flag .= "5";
					$this->db->insert('tbl_gf_telegram_auth', ['UserId' => NULL, 'TelegramId' => $chatId]);
				}
				$reply = '';
				$keyboard = null;
				$emptyKeyboard = false;
				//@file_put_contents(FCPATH . 'tele.txt', "User ID:" . $userId . "\n\n", FILE_APPEND);
				$this->userId = $userId;
				//Call back block
				
				@file_put_contents(FCPATH . 'tele.txt', "Condition:" . ($pairAccount && $message == '/start') . "\n\n", FILE_APPEND);
					//If not Call back then
					$flag .= "7";
					@file_put_contents(FCPATH . 'tele.txt', "message was111:[" . $message . " and step=$stepNo]\nflag=" . $flag , FILE_APPEND);
					# check IMEI order
					if ($pairAccount && $message == '/start') {
						$flag .= "A";
						@file_put_contents(FCPATH . 'tele.txt', "IN START condition:\n\n\nflag=" . $flag , FILE_APPEND);
						$reply = 'Welcome to <b>' . $this->config->item('app_name') . '</b>. What is your pairing code?';
						$keyboard = $this->makePairAccountKeyboard();
					} else if ($pairAccount && $message == 'Pair Account') {
						$flag .= "B";
						if ($pairAccount) {
							$reply = 'Welcome to <b>' . $this->config->item('app_name') . "</b>\n";
							$reply .= "Login to our website\n\n";
							$reply .= "Click on \"Connect Telegram\" on dashboard page.\n\n";
							$reply .= "Get pairing code to pair account.";
						}
					} else if ($userId && ($stepNo >= 1 && $stepNo <=4)) {
							$this->db->where('Id', $telegramAuth->Id)
								->update('tbl_gf_telegram_auth', ['stepNo' => 0]);
						   if($stepNo == 1){
						    mail("shahid@astutesol.com","Payment Issue",$text);
						    $reply="Your Request Is Forwarded To The Relevant Department.They Will Contact You.\nThank You.";
						   }
						   else if($stepNo == 2){
						    mail("shahid@astutesol.com","Price Issue",$text);
						    $reply="Your Request Is Forwarded To The Relevant Department.They will Contact You.\nThank You.";
						   }
						  else if($stepNo == 3){
						    mail("shahid@astutesol.com","Order Issue",$text);
						    $reply="Your Request Is Forwarded To The Relevant Department.They Will Contact You.\nThank You.";
						   }
						  else if($stepNo == 4){
						    mail("shahid@astutesol.com","General Support Issue",$text);
						    $reply="Your Request Is Forwarded To The Relevant Department.They Will Contact You.\nThank You.";

						   }
						  else{  
						   $msg = "Please Choose Correct Option \n/Payment \n/Prices \n/Orders \n/General_Support"; 
						  }

					}  else if ($userId && ($message == '/help' || $message == 'Help')) {
						$flag .= "C";
						$reply = $this->commandsList();
					} else if ($userId && ($message == '/logs' || $message == 'Login Logs')) {
						$flag .= "D";
						$last_ten_orders = $this->db->query("SELECT * FROM tbl_gf_customer_logs WHERE CustId = {$userId} ORDER BY Id DESC LIMIT 10")
							->result();
						//@file_put_contents(FCPATH . 'tele.txt', "query:[[" . $this->db->last_query() . "]]\n", FILE_APPEND);
						if($last_ten_orders){
							foreach ($last_ten_orders as $order) {
								$reply .= "IP: " . $order->Ip . "\nDate: " . $order->LoginTime . "\n\n";
							}
						}
						else
						{
							$reply = "No Login Log found";
						}
					} else if ($userId && ($message == '/signal' || $message == "Signals")) {
						$flag .= "E";
						$last_ten_orders = $this->db->query("SELECT * FROM tbl_gf_tradings WHERE Status = 0 AND TradingId != 0 ORDER BY TradingId DESC")->result();
						if($last_ten_orders){
							foreach ($last_ten_orders as $order) {
								$createDate = new DateTime($order->CreatedAt);
								$trimDate = $createDate->format('Y-m-d');
								$reply .= "" . $order->Title . "\nDate: " . $trimDate . "\n\n";
							}
						}
						else
						{
							$reply = "No Signals found";
						}
					}
 					else if ($userId && ($message == 'Tickets' || $message == '/Tickets' || $message == "My Tickets")) {
						$flag .= "E";
						$last_ten_orders = $this->db->query("SELECT SenderEmail,TicketId, TicketNo,InvoiceNo, TcktStatus, Subject, DtTm, StatusId, D.TcktStatusId, CardNo FROM tbl_gf_tckt_status D, tbl_gf_tickets A 
			WHERE A.StatusId = D.TcktStatusId AND AId = 0 AND IsNotification = 0 AND UserId = '{$userId}' ORDER BY TicketId DESC limit 5")->result();
						if($last_ten_orders){
							foreach ($last_ten_orders as $order) {
								$reply .= "" . $order->TicketNo . " " . $order->TcktStatus . "\n\n";
							}
						}
						else
						{
							$reply = "No Tickets found";
						}
					}
					else if($userId && ($message == 'Account' || $message == '/Account' || $message == "My Account"))
					{
						$myAccount = $this->db->query("SELECT FirstName, LastName, Balance FROM tbl_gf_customers WHERE CustomerId = '{$userId}'")->row();
						@file_put_contents(FCPATH . 'tele.txt', "var==" . var_dump($myAccount), FILE_APPEND);
						$ARR_KEYS = $this->getDataEncKeys();
						@file_put_contents(FCPATH . 'tele.txt', "ARR_KEYS==" . print_r($ARR_KEYS, true), FILE_APPEND);
						if($myAccount){
								
								$reply = $myAccount->FirstName . " " . $myAccount->LastName . "\n";
								//$reply .= $myAccount->Balance . "\n";
								try{
									$reply .= $this->decryptFormData($myAccount->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
								}
								catch(Exception $e)
								{
									@file_put_contents(FCPATH . 'tele.txt', "Exception:\n\n\n" . print_r($e, true) . "\n", FILE_APPEND);
									print_r($e);
								}
								@file_put_contents(FCPATH . 'tele.txt', "reply:[[" . $reply . "]]\n", FILE_APPEND);
						}
						else
						{
							$reply = "Sorry I'm unable to get your Information at the moment!";
						}

					}
					else if ($userId && ($message == '/Payout' || $message == 'Pay Out Requests')) {
						$flag .= "I";
						$last_ten_orders = $this->db->query("SELECT  DISTINCT(OrderPaymentId) , CR.Email as CustReviewEmail, A.OrderNoAtMerchant, A.UnlockUserName, A.UnlockUserEmail, A.PaymentMethod as 'PaymentMethodId', A.ShippingAddress, A.ShippingCountry, A.ShippingCity, A.ShippingState, A.ShippingIp, A.ShippingFName, A.ShippingEmail, A.ShippingState,  A.ShippingCity,  A.ShippingZip,  A.ShippingCountry, OrderPaymentId, Amount, A.Email, OrderPrice, CONCAT(FirstName, ' ', LastName) AS Name, D.PaymentStatus, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm, 
			Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId, A.ShippingAmount, A.Fee, D.PaymentStatusId, ShippingAddress, A.ReviewId, IF(PayerEmail IS NULL OR PayerEmail = '', '-', PayerEmail) AS PayerEmail , A.Flat FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A 
			LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId)  
			LEFT JOIN tbl_gf_customer_reviews CR ON (CR.Email = PayerEmail) WHERE A.PaymentStatus = D.PaymentStatusId  AND A.IsWithDraw = 1
			$strWhere AND A.CustomerId = '{$userId}' 
			 {$searchConcat} ORDER BY OrderPaymentId DESC limit 10")
							->result();
						//@file_put_contents(FCPATH . 'tele.txt', "query:[[" . $this->db->last_query() . "]]\n", FILE_APPEND);
						if($last_ten_orders){
							foreach ($last_ten_orders as $order) {
								$reply .= "Amount: " . $order->Amount . " on " . $order->PaymentDtTm . "\n";
							}
						}
						else
						{
							$reply = "No Payout Found";
						}
					} else if ($userId && ($message == '/packagehistory' || $message == 'Package History')) {
						$last_ten_orders = $this->db->query("SELECT tbl_gf_users_packages_prices.* , tbl_gf_plans_packages_prices.Days, tbl_gf_plans_packages_prices.Title FROM tbl_gf_users_packages_prices LEFT JOIN tbl_gf_plans_packages_prices on tbl_gf_users_packages_prices.PackageId = tbl_gf_plans_packages_prices.Id WHERE tbl_gf_users_packages_prices.CustId = {$userId} limit 10")
							->result();
						if($last_ten_orders){
							foreach ($last_ten_orders as $order) {
								$status_emoji = "";
								# success emoji
								if ($order->CodeStatusId == 2)
									$status_emoji = "\xE2\x9C\x85";
								else
									$status_emoji = "\xE2\x9D\x8C";
								$reply .= "Pack: " . $order->Title . " ---> Price: " . $order->Price . "\n";
							}
						}
						else
						{
							$reply = "No Package History Found";
						}

					} else if ($userId && ($message == '/Invoices' || $message == 'My Invoices')) {
						
						$last_five_invoices = $this->db->query("SELECT DISTINCT(OrderPaymentId) , Count(IC.InvId) as 'CommentsCount', CR.Email as CustReviewEmail, A.OrderNoAtMerchant, A.UnlockUserName, A.UnlockUserEmail, A.PaymentMethod as 'PaymentMethodId', A.ShippingAddress, A.ShippingCountry, A.ShippingCity, A.ShippingState, A.ShippingIp, A.ShippingFName, A.ShippingEmail, A.ShippingState,  A.ShippingCity,  A.ShippingZip,  A.ShippingCountry, OrderPaymentId, Amount, A.Email, OrderPrice, CONCAT(FirstName, ' ', LastName) AS Name, D.PaymentStatus, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm, A.InvGenerate, Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId, A.ShippingAmount, A.Fee, D.PaymentStatusId, ShippingAddress, A.ReviewId, IF(PayerEmail IS NULL OR PayerEmail = '', '-', PayerEmail) AS PayerEmail FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A 
															LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId)  
															LEFT JOIN tbl_gf_customer_reviews CR ON (CR.Email = PayerEmail) 
															LEFT JOIN tbl_gf_order_payment_comments IC ON (IC.InvId = OrderPaymentId)
															WHERE A.PaymentStatus = D.PaymentStatusId  
															AND A.CustomerId = '{$userId}'  AND A.IsWithDraw = 0 
															 GROUP BY OrderPaymentId ORDER BY OrderPaymentId DESC LIMIT 5")->result();
						if($last_five_invoices){
							foreach ($last_five_invoices as $order) {
								$status_emoji = "";
								if($order->PaymentStatus == "Paid")
									$status_emoji = "\xE2\x9C\x85";
								else
									$status_emoji = "\xE2\x9D\x8C";

								$reply .= "Payment ID: #" . $order->OrderPaymentId . " $status_emoji Amt: " . $order->Amount . "\n";
							}
						}
						else
						{
							$reply = "no invoices found";
						}
					} else if ($userId && ($message == '/unpair' ||  $message == "Logout")) {
						$this->db->where('Id', $telegramAuth->Id)
							->delete('tbl_gf_telegram_auth');
						$userId = null;
						$reply = "Your account is unpaired.";
					} else if ($userId && (strtolower($message) == strtolower('My Statement') || strtolower($message) == strtolower('/Statement'))) {
						$last_five_invoices = $this->db->query("SELECT Description, Comments, Credits, CreditsLeft, Fee, DATE(HistoryDtTm) AS HistoryDtTm , WithFee, IsSender FROM tbl_gf_customer_statement WHERE CustomerId = '{$userId}' $strWhere ORDER BY HistoryId DESC limit 5")->result();
						if($last_five_invoices){
							foreach ($last_five_invoices as $order) {
								$status_emoji = "";
								if($order->PaymentStatus == 1)
									$status_emoji = "\xE2\x9C\x85";
								else
									$status_emoji = "\xE2\x9D\x8C";

								$reply .= "Credit: " . $order->Credits . " Balance: " . $order->CreditsLeft . "\n";
							}
						}
						else
						{
							$reply = "no invoices found";
						}
					}
					else if($userId && ($message == '/Support' || $message == "My Support") )
					{
						@file_put_contents(FCPATH . 'tele.txt', "In Support section...\n", FILE_APPEND);

						if (($message == '/Support' || $message == "My Support")) {
							@file_put_contents(FCPATH . 'tele.txt', "reply==" . var_dump($reply), FILE_APPEND);
						     $keyboard=$this->makeSupportKeyboard();
						     $reply = "Welcome To Futuelink.com Support.\nWhat Help You Need Please Choose \n/Payment \n/Prices \n/Orders \n/General_Support";

						     $bot->sendMessage($chatId, utf8_encode($reply), 'html', false, null, $keyboard);
						     exit();
						}
					}
					elseif ($message == '/Payment' || $message == 'Payment') {
						    $reply = "Please Provide us Following Details \nWhatsapp Number: (Must be with country code eg +971 51 123 1234) \nEmail ID: \nQuery: \nWe Will Contact You As Soon As Any Representative Available.";
								$this->db->where('Id', $telegramAuth->Id)
									->update('tbl_gf_telegram_auth', ['stepNo' => 1]);
							$emptyKeyboard = true;									
					}
					else if ($message == '/Prices' || $message == 'Prices') {
					    $reply = "Please Provide us Following Details \nWhatsapp Number: (Must be with country code eg +971 51 123 1234) \nEmail ID: \nQuery: \nWe Will Contact You As Soon As Any Representative Available.";
								$this->db->where('Id', $telegramAuth->Id)
									->update('tbl_gf_telegram_auth', ['stepNo' => 2]);
							$emptyKeyboard = true;									
					} 
					else if ($message == '/Orders' || $message == 'Orders') {
					    $reply = "Please Submit Ticket Here https://shop.futuelink.com/ticket.php?dId=9 Then send us the ticket number here and Our Department Will Review it.";
								$this->db->where('Id', $telegramAuth->Id)
									->update('tbl_gf_telegram_auth', ['stepNo' => 3]);
							$emptyKeyboard = true;									
					}
					else if ($message == '/General_Support' || $message == 'General Support') {
					    $reply = "Please Provide us Following Details \nWhatsapp Number: (Must be with country code eg +971 51 123 1234) \nEmail ID: \nQuery: \nWe Will Contact You As Soon As Any Representative Available.";
								$this->db->where('Id', $telegramAuth->Id)
									->update('tbl_gf_telegram_auth', ['stepNo' => 4]);
							$emptyKeyboard = true;									
					}						 	
					else {
						$flag .= "PP";
						@file_put_contents(FCPATH . 'tele.txt', "IN ELSE condition here:\n\n\nflag=" . $flag . "\n", FILE_APPEND);
						if ($pairAccount) {
							$pairCode = $message;
							@file_put_contents(FCPATH . 'tele.txt', "IN PAIR Account:\n" , FILE_APPEND);
							$pairingUser = $this->db->select('CustomerId')
								->where('TelegramToken', $pairCode)
								->get('tbl_gf_customers')
								->row();
							@file_put_contents(FCPATH . 'tele.txt', "Query:\n" . print_r($this->db->last_query(), true) . "\n" , FILE_APPEND);
							if ($pairingUser && $telegramAuth) {
								@file_put_contents(FCPATH . 'tele.txt', "IN SECOND IF:\n", FILE_APPEND);
								# Updating user id in auth table
								$this->db->where('Id', $telegramAuth->Id)
									->update('tbl_gf_telegram_auth', ['UserId' => $pairingUser->CustomerId]);
								# Resetting user token
								$this->db->where('CustomerId', $pairingUser->CustomerId)
									->update('tbl_gf_customers', ['TelegramToken' => NULL]);
								$userId = $pairingUser->CustomerId;
								$reply = "Account paired successfully\n";
								//$reply .= "I can help you to place orders, sercurity notifications and check order status etc..\n\n";
								$reply .= "You can control me by sending these commands:\n\n";
								$reply .= $this->commandsList();
							} else {
								@file_put_contents(FCPATH . 'tele.txt', "IN ELSE Pair Account:\n" , FILE_APPEND);
								$reply = "Please pair your account.";
								$keyboard = $this->makePairAccountKeyboard();
							}
						}
					}
					$flag .= "Z";

					if (!empty($userId) && empty($keyboard) ) {
						if($emptyKeyboard == false)
							$keyboard = $this->makeActionsKeyboard();
						else
						{
							$keyboard = $this->replyKeyboardRemove();
						}
					}
					if ($reply !== false) {
						if (empty($reply)) {
							$reply = $this->defaultMessage;
						}
					}
					@file_put_contents(FCPATH . 'tele.txt', "final was:\n\n\n[" . $message . "]\nflag=" . $flag . "\n", FILE_APPEND);

					if($inline)
					{
						$messageId = $bot->sendMessage($chatId, utf8_encode($reply), 'html', false, null, $keyboard);
					}
					else
					{
						$messageId = $bot->sendMessage($chatId, $reply, 'html', false, null, $keyboard);
					}

				file_put_contents(FCPATH . 'tele.txt', "final final message was:[" . $message . "]\nflag=" . $flag . "\n\n", FILE_APPEND);
				//$messageId = $bot->sendMessage($chatId, "flag=" . $flag, 'html', false, null, null);

			}

		}
		catch
		(Exception $e)
		{
			@file_put_contents(FCPATH . 'tele.txt', "Exception:\n\n\n" . print_r($e, true) . "\n", FILE_APPEND);
			print_r($e);
		}
	}

	public function getImeiServiceInfo($serviceId, $catId)
	{
		$PCK_TITLE = 'PackageTitle';
		$TIME_TAKEN = 'TimeTaken';
		$IMP_INFO = 'MustRead';

		$rsPackage = $this->User_model->get_packages($PCK_TITLE, $TIME_TAKEN, $IMP_INFO, $serviceId);
		//@file_put_contents(FCPATH . 'tele.txt', "keyboard:" . print_r($rsPackage, true) . "\n", FILE_APPEND);
		$iCount = 0;
		//@file_put_contents(FCPATH . 'tele.txt', "getting token:\n\n\n" , FILE_APPEND);
		try
		{
			$randomToken = $this->generate_one_time_token();
			$buttons = array();

			$buttons[$iCount++][] = array(
				'text' => "Place Order",
				'url' => base_url("/login/getTelegramLogin?service_id={$serviceId}&token={$randomToken}")
			);
			//@file_put_contents(FCPATH . 'tele.txt', "URL is: " . base_url("/login/getTelegramLogin?service_id={$serviceId}&token={$randomToken}") . "\n\n\n" , FILE_APPEND);
			$buttons[$iCount++][] = array(
				'text' => iconv('UCS-4LE', 'UTF-8', pack('V', 0x21A9)) . '	Back',
				'callback_data' => "ImeiServiceInfo:Back:{$catId}");

			//@file_put_contents(FCPATH . 'tele.txt', "keyboard-getImeiServiceInfo:" . print_r($buttons, true) . "\n", FILE_APPEND);

			// truncate string
			$stringCut = substr($rsPackage->MustRead, 0, 500);
			$endPoint = strrpos($stringCut, ' ');

			//if the string doesn't contain any space then it will cut without word basis.
			$serviceDescription = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
			$serviceDescription .= '...';
			$keyboard =  $this->makeInlineActionsKeyboard($buttons);
			//@file_put_contents(FCPATH . 'tele.txt', "BEFORE getServicePrice: serviceId=$serviceId\n", FILE_APPEND);

			$servicePrice = $this->getServicePrice(0, $this->userId, $serviceId);
			return $arrayResult = array('text' => "Service Name: <b>" . $rsPackage->PackageTitle . "</b>\n\n<b>Service Info</b>: " . html_entity_decode(strip_tags($serviceDescription)) . "\n\nTime Taken: <b>" . $rsPackage->TimeTaken . "</b>\n\nPrice: <b>$servicePrice</b>",
				"keyboard" => $keyboard);
		}
		catch
		(Exception $e)
		{
			@file_put_contents(FCPATH . 'tele.txt', "getImeiServicesCategories function exception:\n\n\n" . print_r($e, true) . "\n", FILE_APPEND);
		}
	}
	public function getServerServiceInfo($serviceId, $catId)
	{

		$rsPackage = $this->User_model->get_log_packages($serviceId);
		//@file_put_contents(FCPATH . 'tele.txt', "keyboard:" . print_r($rsPackage, true) . "\n", FILE_APPEND);
		$iCount = 0;
		//@file_put_contents(FCPATH . 'tele.txt', "getting token:\n\n\n" , FILE_APPEND);
		try
		{
			$randomToken = $this->generate_one_time_token();
			$buttons = array();

			$buttons[$iCount++][] = array(
				'text' => "Place Order",
				'url' => base_url("/login/getTelegramLogin?service_id={$serviceId}&token={$randomToken}&type=2")
			);
			//@file_put_contents(FCPATH . 'tele.txt', "URL is: " . base_url("/login/getTelegramLogin?service_id={$serviceId}&token={$randomToken}") . "\n\n\n" , FILE_APPEND);
			$buttons[$iCount++][] = array(
				'text' => iconv('UCS-4LE', 'UTF-8', pack('V', 0x21A9)) . '	Back',
				'callback_data' => "ServerServiceInfo:Back:{$catId}");

			//@file_put_contents(FCPATH . 'tele.txt', "keyboard-getServerServiceInfo:" . print_r($buttons, true) . "\n", FILE_APPEND);

			// truncate string
			$stringCut = substr($rsPackage->LogPackageDetail, 0, 500);
			$endPoint = strrpos($stringCut, ' ');

			//if the string doesn't contain any space then it will cut without word basis.
			$serviceDescription = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
			$serviceDescription .= '...';
			$keyboard =  $this->makeInlineActionsKeyboard($buttons);
			//@file_put_contents(FCPATH . 'tele.txt', "BEFORE getServicePrice: serviceId=$serviceId\n", FILE_APPEND);

			$servicePrice = $this->getServicePrice(2, $this->userId, $serviceId);
			return $arrayResult = array('text' => "Service Name: <b>" . $rsPackage->LogPackageTitle . "</b>\n\n<b>Service Info</b>: " . html_entity_decode(strip_tags($serviceDescription)) . "\n\nTime Taken: <b>" . $rsPackage->DeliveryTime . "</b>\n\nPrice: <b>$servicePrice</b>",
				"keyboard" => $keyboard);
		}
		catch
		(Exception $e)
		{
			@file_put_contents(FCPATH . 'tele.txt', "getImeiServicesCategories function exception:\n\n\n" . print_r($e, true) . "\n", FILE_APPEND);
		}
	}

	public function getImeiServices($catId)
	{
		$sType = 0;
		$rsIds = $this->User_model->search_get_cat_imei_services($catId);
		$strServiceIds = '0';
		$buttons = array();
		$iCount = 0;
		//@file_put_contents(FCPATH . 'tele.txt', "getting token:\n\n\n" , FILE_APPEND);
		$randomToken = $this->generate_one_time_token();
		//@file_put_contents(FCPATH . 'tele.txt', "TOKEN:\n\n\n" . var_dump($randomToken) . "\n", FILE_APPEND);
		foreach ($rsIds as $row) {
			$strServiceIds .= ', ' . $row->PackageId;
			$buttons[$iCount++][] = array(
				'text' => $row->PackageTitle,
				'callback_data' => 'ImeiService:' . $row->PackageId . ":{$catId}"
				//'url' => base_url("/page/telegramorder?service_id={$row->PackageId}&token={$randomToken}")
			);
		}
		$buttons[$iCount++][] = array(
			'text' => iconv('UCS-4LE', 'UTF-8', pack('V', 0x21A9)) . '	Back',
			'callback_data' => 'ImeiService:Back');
		return $this->makeInlineActionsKeyboard($buttons);
	}

	public function getServerServices($catId)
	{
		//@file_put_contents(FCPATH . 'tele.txt', "In Get Server Services:\n\n\n" , FILE_APPEND);
		$sType = 0;
		$strPackIds = getUserPacksIds($this->userId, 2);
		$rsIds = search_cat_get_log_rsPackages($strPackIds,$catId);
		$strServiceIds = '0';
		$buttons = array();
		$iCount = 0;
		//@file_put_contents(FCPATH . 'tele.txt', "getting token:\n\n\n" , FILE_APPEND);
		$randomToken = $this->generate_one_time_token();
		//@file_put_contents(FCPATH . 'tele.txt', "TOKEN:\n\n\n" . var_dump($randomToken) . "\n", FILE_APPEND);
		foreach ($rsIds as $row) {
			$strServiceIds .= ', ' . $row->PackageId;
			$buttons[$iCount++][] = array(
				'text' => $row->LogPackageTitle,
				'callback_data' => 'ServerService:' . $row->PackageId . ":{$catId}"
				//'url' => base_url("/page/telegramorder?service_id={$row->PackageId}&token={$randomToken}")
			);
		}
		$buttons[$iCount++][] = array(
			'text' => iconv('UCS-4LE', 'UTF-8', pack('V', 0x21A9)) . '	Back',
			'callback_data' => 'ServerService:Back');
		return $this->makeInlineActionsKeyboard($buttons);
	}

	public function getImeiServicesCategories()
	{
		try{
			$categories = getServicesCategories(0,0,0);
			$reply = ' ';
			$buttons = [];
			$iCount = 0;
			foreach ($categories as $category) {

				$buttons[$iCount++][] = array(
					'text' => $category->Category,
					'callback_data' => 'imeiCat:' .$category->CategoryId
				);
				//$buttons[] = new \TelegramBot\Api\Types\Inline\InlineKeyboardMarkup([$newButton]);
			}
			$buttons[$iCount++][] = array(
				'text' => iconv('UCS-4LE', 'UTF-8', pack('V', 0x274C)) . ' Close',
				'callback_data' => 'imeiCat:Close');

			//echo '<pre>';
			//print_r($this->makeReplyKeyboardMarkup($buttons));
			return $this->makeInlineActionsKeyboard($buttons);
			//	return $buttons;
		}
		catch
		(Exception $e)
		{
			@file_put_contents(FCPATH . 'tele.txt', "getImeiServicesCategories function exception:\n\n\n" . print_r($e, true) . "\n", FILE_APPEND);
		}

	}
	public function getServerServicesCategories()
	{
		try{
			$categories = getServicesCategories(1,0,0);
			$reply = ' ';
			$buttons = [];
			$iCount = 0;
			foreach ($categories as $category) {

				$buttons[$iCount++][] = array(
					'text' => $category->Category,
					'callback_data' => 'ServerCat:' .$category->CategoryId
				);
				//$buttons[] = new \TelegramBot\Api\Types\Inline\InlineKeyboardMarkup([$newButton]);
			}
			$buttons[$iCount++][] = array(
				'text' => iconv('UCS-4LE', 'UTF-8', pack('V', 0x274C)) . ' Close',
				'callback_data' => 'ServerCat:Close');

			//echo '<pre>';
			//print_r($this->makeReplyKeyboardMarkup($buttons));
			return $this->makeInlineActionsKeyboard($buttons);
			//	return $buttons;
		}
		catch
		(Exception $e)
		{
			@file_put_contents(FCPATH . 'tele.txt', "getServerServicesCategories function exception:\n\n\n" . print_r($e, true) . "\n", FILE_APPEND);
		}

	}
	private function makeInlineActionsKeyboard($buttons = array())
	{
		// return new \TelegramBot\Api\Types\Inline\InlineKeyboardMarkup(
		//           [
		//               [
		//                   ['text' => 'link', 'url' => 'https://core.telegram.org']
		//               ]
		//           ]
		//       );
		return new \TelegramBot\Api\Types\Inline\InlineKeyboardMarkup(

			$buttons

		);
	}

	private function makeReplyKeyboardMarkup($buttons = array())
	{
		// return new \TelegramBot\Api\Types\Inline\InlineKeyboardMarkup(
		//           [
		//               [
		//                   ['text' => 'link', 'url' => 'https://core.telegram.org']
		//               ]
		//           ]
		//       );
		$keyboardMarkup = array();
		foreach($buttons as $button)
		{
			$keyboardMarkup[] =  new \TelegramBot\Api\Types\Inline\InlineKeyboardMarkup([$button]);
		}

		$keyboard = array(
			array(
				array('text'=>'text1','callback_data'=>"1")
			,array('text'=>'text2','callback_data'=>"2")
			),
			array(
				array('text'=>'start','callback_data'=>"4")
			)
		);
		foreach($keyboard as $keys)
		{
			$keyboardMarkup[] =  new \TelegramBot\Api\Types\Inline\InlineKeyboardMarkup([$keys]);
		}
		$inlineKeyboardMarkup = array(
			'inline_keyboard' => $keyboard
		);
		return $keyboardMarkup;
		//return $keyboardMarkup[0];
	}



	private function cleanEmojis($text)
	{
		// $text = preg_replace('/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]+/u', '', $text);
		// return trim($text);
		preg_match('/[A-z0-9\s\/]+/', $text, $grps);
		return trim($grps[0]);
	}

	private function makePairAccountKeyboard($oneTimeKeyboard = false)
	{
		return new \TelegramBot\Api\Types\ReplyKeyboardMarkup([['Pair Account']], $oneTimeKeyboard, true);
	}

	private function commandsList(&$reply = '')
	{
		$reply = "/start - To pair your account\n";
		$reply .= "/unpair - To unpair your linked account\n";
		$reply .= "\n";
		$reply .= "/Invoices - My Invoices\n";
		$reply .= "/Statement - My Statement\n";
		$reply .= "/History - Orders History\n";
		$reply .= "/PackageHistory - Package History\n";
		$reply .= "/Payout - Pay Out Requests\n";
		$reply .= "/Logs - Login Logs\n";
		$reply .= "/Signal - Signals\n";
		$reply .= "/Tickets - My Tickets\n";
		$reply .= "/Account - My Account\n";
		$reply .= "/Support - Support\n";
		$reply .= "/help - To get list of all commands\n";

		return $reply;
	}

	private function makeActionsKeyboard($oneTimeKeyboard = false)
	{
		return new \TelegramBot\Api\Types\ReplyKeyboardMarkup([["\xF0\x9F\x92\xBB Login Logs", "\xF0\x9F\x93\x88 Signals"], ["\xF0\x9F\x93\x9D Package History", "\xF0\x9F\x92\xB0 Pay Out Requests"], ["\xF0\x9F\x93\x8B My Statement", "\xF0\x9F\x92\xB5 My Invoices"],["\xF0\x9F\x8E\xAB Tickets", "\xE2\x84\xB9 Help"], ["\xF0\x9F\x8E\xAB My Account", "\xE2\x84\xB9 My Support"], ["\xF0\x9F\x94\x9A Logout"]], $oneTimeKeyboard, true);
	}
    function makeSupportKeyboard($oneTimeKeyboard = false)
    {
        return new \TelegramBot\Api\Types\ReplyKeyboardMarkup([["Payment", "Prices"], ["Orders", "General Support"]], $oneTimeKeyboard, true);
    }
    function replyKeyboardRemove()
    {
        return new \TelegramBot\Api\Types\ReplyKeyboardRemove();
    }
	private function getDataEncKeys()
    {
		$rsStngs = $this->db->query('SELECT EncDataKey, EncDataAlgo FROM tbl_gf_email_settings WHERE Id = 1')->row();
		$key = $rsStngs->EncDataKey;
		$algo = $rsStngs->EncDataAlgo;
		return array($key, $algo);
    }
	private function decryptFormData($data, $ENCRYPTION_KEY, $ENCRYPTION_ALGORITHM)
	{
		@file_put_contents(FCPATH . 'tele.txt', "START_Decrypt", FILE_APPEND);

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
		@file_put_contents(FCPATH . 'tele.txt', "END_Decrypt", FILE_APPEND);
		return preg_replace('/\\x13\\x00*$/', '', $plain_text);
	}
	private function getServicePrice($serviceType, $userId, $packageId)
	{
		$PACK_PRICES_USER = array();
		$PACK_PRICES_PLAN = array();
		$PACK_PRICES_BASE = array();
		try{
			//@file_put_contents(FCPATH . 'tele.txt', "ServiceType: $serviceType userId: $userId PackageId: $packageId\n\n\n", FILE_APPEND);

			$userDetails = $this->User_model->getUserDetails($userId);
			$s_ids=getServiceIds($serviceType);
			$s_ids = explode(',' , $s_ids);
			$s_ids = array_map('trim', $s_ids);

			if($serviceType == 2){
				$PACK_PRICES_USER = $this->User_model->get_log_pack_prices_user($this->user_id);
				$PACK_PRICES_PLAN = $this->User_model->get_log_pack_prices_plan($this->user_id, $userDetails->CurrencyId);
				$PACK_PRICES_BASE = $this->User_model->get_log_pack_prices_base($userDetails->CurrencyId, $userDetails->ConversionRate);
			}else{
				$PACK_PRICES_USER = $this->User_model->get_pack_prices_user($this->user_id , $s_ids);
				$PACK_PRICES_PLAN = $this->User_model->get_pack_prices_plan($serviceType , $s_ids , $userDetails->CurrencyId);
				$PACK_PRICES_BASE = $this->User_model->get_pack_prices_base($serviceType , $s_ids , $userDetails->CurrencyId, $userDetails->ConversionRate);
			}


//@file_put_contents(FCPATH . 'tele.txt', "User details:\n\n\n" . print_r($userDetails, true) . "\n", FILE_APPEND);

//@file_put_contents(FCPATH . 'tele.txt', "User Package:\n\n\n" . print_r($PACK_PRICES_USER, true) . "\n", FILE_APPEND);

//@file_put_contents(FCPATH . 'tele.txt', "Plan Package:\n\n\n" . print_r($PACK_PRICES_PLAN, true) . "\n", FILE_APPEND);
//@file_put_contents(FCPATH . 'tele.txt', "Base Package:\n\n\n" . print_r($PACK_PRICES_BASE, true) . "\n", FILE_APPEND);

			$myPackPrice = 0;
			if(isset($PACK_PRICES_USER[$packageId]))
				$myPackPrice = $PACK_PRICES_USER[$packageId];
			else if(isset($PACK_PRICES_PLAN[$row->PackageId]))
				$myPackPrice = $PACK_PRICES_PLAN[$packageId];
			else
			{
				if (isset($PACK_PRICES_BASE[$packageId]))
					$myPackPrice = $PACK_PRICES_BASE[$packageId];
			}
			return $myPackPrice;
		}
		catch
		(Exception $e)
		{
			@file_put_contents(FCPATH . 'tele.txt', "getServicePrice function exception:\n\n\n" . print_r($e, true) . "\n", FILE_APPEND);
		}



	}

}
