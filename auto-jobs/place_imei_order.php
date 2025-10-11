<?php

/**

 *	@author Dhru.com

 *	@APi kit version 2.0 March 01, 2012

 *	@Copyleft GPL 2001-2011, Dhru.com

 **/
//require ('header.php');
include ('dhrufusionapi.class.php');
define("REQUESTFORMAT", "JSON"); // we recommend json format (More information http://php.net/manual/en/book.json.php)
define('DHRUFUSION_URL', "https://www.gsm007.com/");
define("USERNAME", "hammad");
define("API_ACCESS_KEY", "WQ8-22W-SP4-RBB-0FN-WNT-49D-TPS");
$api = new DhruFusion();


// Debug on
//$api->debug = true;


$para['IMEI'] = "111111111111112";
$para['ID'] = "22226"; // got from 'imeiservicelist' [SERVICEID]
$arrCustomFields = array();
$arrCustomFields['Email'] = 'hello';
$para['customfield'] = base64_encode(json_encode($arrCustomFields));
// PARAMETRES IS REQUIRED

// $para['MODELID'] = "";
// $para['PROVIDERID'] = "";
// $para['MEP'] = "";
// $para['PIN'] = "";
// $para['KBH'] = "";
// $para['PRD'] = "";
// $para['TYPE'] = "";
// $para['REFERENCE'] = "";
// $para['LOCKS'] = "";


$request = $api->action('placeimeiorder', $para);


echo '<PRE>';
print_r($request);
echo '</PRE>';

?>