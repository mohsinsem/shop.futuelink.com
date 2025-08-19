<?php
echo 'here';
exit;

require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
$purifier = new	HTMLPurifier(); 
$purpose = $_POST['purpose'];
$msg = '';
if ($purpose == 'save')
{
	$id = $purifier->purify(check_input($_POST['id'], $objDBCD14->dbh));
	$name = $purifier->purify(check_input($_POST['name'], $objDBCD14->dbh));
	$email = $purifier->purify(check_input($_POST['email'], $objDBCD14->dbh));
	$rating = $purifier->purify(check_input($_POST['rating'], $objDBCD14->dbh));
	$review = $purifier->purify(check_input($_POST['review'], $objDBCD14->dbh));
	$dt = setDtTmWRTYourCountry($objDBCD14);
	$objDBCD14->execute("INSERT INTO tbl_gf_product_reviews (ProductId, CustomerName, CustomerEmail, ReviewDate, Review, Rating, Enabled) 
					VALUES ('$id', '$name', '$email', '$dt', '$review', '$rating', '0')");
	$arr = getEmailDetails($objDBCD14);
	$emailMsg = '<p>A product review has been submitted.</p>
	<p>Name: '.$name.'</p>
	<p>Email: '.$email.'</p>
	<p>Rating: '.$rating.' star</p>
	<p>Review: '.$review.'</p>
	<p>Please click <a href="http://'.$arr[3].'/" target="_blank">here</a> to go to your website.</p>';
	sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Product Review Submitted at '.$arr[2], 'Product Review Submitted', $emailMsg, $objDBCD14);
	$msg =  "Your review has been submitted successfully!";
}
$objDBCD14->close();
echo $msg;
?>