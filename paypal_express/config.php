<?php
require('../include/php/startsession.php');
require("../include/php/checkexpiry.php");
require("../include/php/config.php");

include("../".$BACKEND_FOLDER."/include/php/db_c_n_f_g.php");
include("../".$BACKEND_FOLDER."/include/php/cd14db.class.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../include/php/htmlpurifier/library/HTMLPurifier.auto.php' : '../include/php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';

$BASE_URL = 'https://www.futuelink.com';
$purifier = new	HTMLPurifier(); 
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
$api = $objDBCD14->queryUniqueObject('SELECT APIUsername, APIPassword,APISignature FROM tbl_gf_payment_methods WHERE PayMethodTypeId = 9');

  //start session in all pages
  if (session_status() == PHP_SESSION_NONE) { session_start(); } //PHP >= 5.4.0
  //if(session_id() == '') { session_start(); } //uncomment this line if PHP < 5.4.0 and comment out line above

	// sandbox or live
	define('PPL_MODE', 'live');

	if(PPL_MODE=='sandbox'){
		
		 define('PPL_API_USER', 'vipasha.m_api1.macrew.net');
		 define('PPL_API_PASSWORD', 'RX2UQCYC3WZXK8JU');
		 define('PPL_API_SIGNATURE', 'AFcWxV21C7fd0v3bYYYRCpSSRl31ArGG8MSvLOFy6zwnhqhuMpVBnfJJ');
	}
	else{
		
		define('PPL_API_USER',"$api->APIUsername");
		define('PPL_API_PASSWORD',"$api->APIPassword");
		define('PPL_API_SIGNATURE', "$api->APISignature");
	}
	
	
	
	define('PPL_LANG', 'EN');
	define('PPL_LOGO_IMG', $BASE_URL.'/logo.png');
	define('PPL_RETURN_URL', $BASE_URL.'/paypal_express/process.php');
	define('PPL_CANCEL_URL', $BASE_URL.'/paypal_express/cancel_url.php');
	define('PPL_CURRENCY_CODE', 'USD');
