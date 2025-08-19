<?php
// $input=file_get_contents('php://input');
// //var_dump($input);
// $data=json_decode($input);
// print_r($data);
include('db.php');
require 'vendor/autoload.php';

try{
    

$input = file_get_contents('php://input');
$data = json_decode($input);
//$uname=$data->message->from->first_name;
$chat_id = $data->message->chat->id;
$text = $data->message->text;
$res=mysqli_query($conn,"select * from bot where chat_id= '$chat_id'");
@file_put_contents('tele.txt', "select * from bot where chat_id= '$chat_id'" . "\n");
if($res->num_rows != 0){
    @file_put_contents('tele.txt', print_r($res,true) . "\n", FILE_APPEND);
}else{
    $sql= mysqli_query($conn,"insert into bot (chat_id,flag) VALUES ('$chat_id','testing')");
    @file_put_contents('tele.txt', "insert into bot (chat_id,flag) VALUES ('$chat_id','testing')" . "\n", FILE_APPEND);

}


//$bot = new \TelegramBot\Api\Client($telegramBotKey->TelegramBotKey);
$bot = new \TelegramBot\Api\Client('2060004448:AAFxKa694Bb-M0DVLopeDlp6BmE2TAyGvsE');
//$keyboard= new \TelegramBot\Api\Types\ReplyKeyboardMarkup([["\xF0\x9F\x93\x85 IMEI Orders", "\xF0\x9F\x93\x85 Server Orders"], ["\xF0\x9F\x86\x95 New IMEI Order", "\xF0\x9F\x86\x95 New Server Order"],["\xF0\x9F\x91\xA4 My Account", "\xE2\x84\xB9 Help"]], true);
//$bot->sendMessage($chat_id, $text, null, false, null, $keyboard); 

    function makeActionsKeyboard($oneTimeKeyboard = false)
    {
        return new \TelegramBot\Api\Types\ReplyKeyboardMarkup([["Payment", "Prices"], ["Orders", "General Support"]], $oneTimeKeyboard, true);
    }



//@file_put_contents('tele.txt', "chat_id:" . $chat_id . "\n");
$msg ='';
if ($text == '/start') {
    //  $msg="Welcome To Futuelink.com. %0APlease enter your roll number";
     $msg = "Welcome To Futuelink.com.\nWhat Help You Need Please Choose \n/Payment \n/Prices \n/Orders \n/General_Support";
     $keyboard=makeActionsKeyboard();
}
 else if ($text == '/Payment' || $text == 'Payment') {
    $msg = "Please Provide us Following Details \nWhatsapp Number: (Must be with country code eg +971 51 123 1234) \nEmail ID: \nQuery: \nWe Will Contact You As Soon As Any Representative Available.";
    $sql= mysqli_query($conn,"update bot set flag='payment' where chat_id='$chat_id'");
    
}
 else if ($text == '/Prices' || $text == 'Prices') {
    $msg = "Please Provide us Following Details \nWhatsapp Number: (Must be with country code eg +971 51 123 1234) \nEmail ID: \nQuery: \nWe Will Contact You As Soon As Any Representative Available.";
    $sql= mysqli_query($conn,"update bot set flag='price' where chat_id='$chat_id'");
} 
else if ($text == '/Orders' || $text == 'Orders') {
    $msg = "Please Submit Ticket Here https://shop.futuelink.com/ticket.php?dId=9 Our Department Will Review And Update Your There Further Information.";
    $sql= mysqli_query($conn,"update bot set flag='order' where chat_id='$chat_id'");
}
else if ($text == '/General_Support' || $text == 'General Support') {
    $msg = "Please Provide us Following Details \nWhatsapp Number: (Must be with country code eg +971 51 123 1234) \nEmail ID: \nQuery: \nWe Will Contact You As Soon As Any Representative Available.";
    $sql= mysqli_query($conn,"update bot set flag='general' where chat_id='$chat_id'");
}
else { 
   // $msg = "please choose correct option %0A/Payment %0A/Prices %0A/Orders %0A/General_Support";
   $p= mysqli_query($conn,"select * from bot where chat_id='$chat_id'");
   $row=$p->fetch_array();
 
   if($row['flag'] == 'payment'){
    mail("touseef@astutesol.com","Payment Issue",$text);
    $msg="Your Request Is Forwarded To The Relevant Department.They Will Contact You.\nThank You.";
   }
   else if($row['flag'] == 'price'){
    mail("touseef@astutesol.com","Price Issue",$text);
    $msg="Your Request Is Forwarded To The Relevant Department.They will Contact You.\nThank You.";
   }
  else if($row['flag'] == 'order'){
    mail("touseef@astutesol.com","Order Issue",$text);
    $msg="Your Request Is Forwarded To The Relevant Department.They Will Contact You.\nThank You.";
   }
  else if($row['flag'] == 'general'){
    mail("touseef@astutesol.com","General Support Issue",$text);
    $msg="Your Request Is Forwarded To The Relevant Department.They Will Contact You.\nThank You.";

   }
  else{  
   $msg = "Please Choose Correct Option \n/Payment \n/Prices \n/Orders \n/General_Support"; 
  }
  $sql= mysqli_query($conn,"update bot set flag='' where chat_id='$chat_id'");
}

$url = "https://api.telegram.org/bot2060004448:AAFxKa694Bb-M0DVLopeDlp6BmE2TAyGvsE/sendMessage?text=$msg&chat_id=$chat_id&parse_mode=html";
$bot->sendMessage($chat_id, $msg,'html', false, null, $keyboard);
}
catch(Exception $e){
    @file_put_contents('error.txt',  print_r($e, true) . "\n", FILE_APPEND); 
}
//file_get_contents($url);