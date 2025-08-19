<?php

// echo 'On Maintainance';
// exit;

error_reporting(0);
/* 
error_reporting(E_ALL);
ini_set('display_errors', '1'); 
*/
@header('P3P: CP="CAO PSA OUR"');
@header('X-Frame-Options: SAMEORIGIN');// To FIX Clickjacking: X-Frame-Options header 
// **PREVENTING SESSION HIJACKING**
// Prevents javascript XSS attacks aimed to steal the session ID
@ini_set('session.cookie_httponly', 1);

// **PREVENTING SESSION FIXATION**
// Session ID cannot be passed through URLs
@ini_set('session.use_only_cookies', 1);

// Uses a secure connection (HTTPS) if possible
@ini_set('session.cookie_secure', 1);
include_once('include/php/config.php');
include_once($BACKEND_FOLDER."include/php/config.php");
include_once($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include_once($BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include_once($BACKEND_FOLDER.'include/php/functions.php');
include_once('getlogoandtitle.php');
$CURRENT_PAGE = basename ($_SERVER['PHP_SELF']);
if (strstr($CURRENT_PAGE, '?'))
{
	$currPageArr = explode ('?', $CURRENT_PAGE);
	$CURRENT_PAGE = $currPageArr[0];
}
$BASE_URL = getBaseUrl();
if($_SERVER['REQUEST_URI'] == '/index.php' || $_SERVER['REQUEST_URI'] == '/unlock')
	$COMPLETE_URL = substr($BASE_URL, 0, -1).'/';
else
	$COMPLETE_URL = substr($BASE_URL, 0, -1).$_SERVER['REQUEST_URI'];

require_once $HTML_PURIFIER_TYPE == '0' ? 'include/php/htmlpurifier/library/HTMLPurifier.auto.php' : 'include/php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';

$purifier = new	HTMLPurifier(); 
$EDIT_TXT = '';
if(isset($_SESSION['GSM_FSN_AdmId']) && $_SESSION['GSM_FSN_AdmId'] != '')
{
	$EDIT_TXT = "data-popover='true' data-html='true' data-content='ANCHORLINK'";
}
?>