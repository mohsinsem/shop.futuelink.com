<?php 
	
    require('../../php/startsession.php');
	require('../../php/config.php');
	require('../../../vendor/autoload.php');
	include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
	include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include("../../../".$BACKEND_FOLDER."include/php/config.php");
	include("../../../".$BACKEND_FOLDER."include/php/functions.php");
    if(isset($_SESSION['GSM_FUS_ECustomerId'])){
        
		$outgoing_id = $_SESSION['GSM_FUS_ECustomerId'];
        $incoming_id = isset($_POST['incoming_id']) ? $_POST['incoming_id'] : 0;
        $order_id = isset($_POST['order_id']) ? $_POST['order_id'] : 0;
        $type = isset($_POST['type']) ? $_POST['type'] : 0;
        $message = $_POST['message'];
        if(!empty($message)){						
			$objDBCD14->execute("INSERT INTO tbl_gf_messages (incoming_msg_id, outgoing_msg_id, msg,order_id,type) VALUES ('$incoming_id', '$outgoing_id', '$message', '$order_id', '$type')");		
			
			$messageBot = $message;
			sendBotMessage($incoming_id,$messageBot,$objDBCD14);

			$pusher = new Pusher\Pusher("480f877bb240a3294831", "d47e0518ec6c4ec8cd35", "1405374", array('cluster' => 'ap4'));
			
			if($type == 1){
				
				$rsOrder = $objDBCD14->queryUniqueObject("SELECT OrderId, CustomerId FROM tbl_gf_orders WHERE OrderId = '".$order_id."' AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
				
				if(isset($rsOrder) && ($_SESSION['GSM_FUS_ECustomerId'] == $rsOrder->CustomerId)){
					$url = 'https://'.$_SERVER['SERVER_NAME'] . '/' . $BACKEND_FOLDER . 'order_chat.php?id='.$order_id.'&type=1';
				}
				else{
					// Check if store owner chat request.
					$url = 'https://'.$_SERVER['SERVER_NAME'] . '/order_chat_store.php?id='.$order_id.'&type=2';
				}
			}
			else{
				
				$rsOrder = $objDBCD14->queryUniqueObject("SELECT Id as OrderId, CustomerId,StoreId FROM tbl_gf_store_orders WHERE Id = '".$order_id."'");
				
				if(isset($rsOrder) && ($_SESSION['GSM_FUS_ECustomerId'] == $rsOrder->CustomerId)){
					// Check if store owner chat request.
					$url = 'https://'.$_SERVER['SERVER_NAME'] . '/order_chat_store.php?id='.$order_id.'&type=1';
				}
				else if(isset($rsOrder) && ($_SESSION['GSM_FUS_ECustomerId'] == $rsOrder->StoreId)){
					$url = 'https://'.$_SERVER['SERVER_NAME'] . '/order_chat.php?id='.$order_id.'&type='.$type;
					
				}
				
			}
				
			
			$messageNotification = $message . '<br/> <br/> <a style="color: #1EAAE7; font-weight: 700;" href="'.$url.'">Click to see message</a>';
			$pusher->trigger('my-channel', 'facebook-chat-'.$incoming_id, array('message' => $messageNotification,'order_id' => $order_id));	
        }
    }else{
        header("location: shop/history");
    }


    
?>