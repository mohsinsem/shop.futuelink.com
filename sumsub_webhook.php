<?php
require('include/php/startsession.php');

include 'header_includes.php';

// Handle Sumsub webhook notifications
$body = file_get_contents('php://input');

$arr = getEmailDetails($objDBCD14);

$emailMsg = 'Sumsub webhook called<br>' . print_r($body, TRUE);
										
sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], 'Ahmed', 'SumSub Test '.$arr[2], '', $emailMsg, $objDBCD14);

// Parse JSON payload
$payload = json_decode($body, true);

// Extract relevant data from the payload
$applicantId = $payload['applicantId'];
$externalUserId = $payload['externalUserId'];
$levelName = $payload['levelName'];
$reviewStatus = $payload['reviewStatus'];
$reviewResult = $payload['reviewResult']['reviewAnswer'];

// Determine if the review was successful
$isReviewSuccessful = ($reviewStatus === 'completed' && $reviewResult === 'GREEN');
$isReviewFailed = ($reviewStatus === 'completed' && $reviewResult === 'RED');

if ($isReviewSuccessful) {

    $objDBCD14->query("UPDATE tbl_gf_customers SET IsSumSubVerified = '1', SumSubID = '$applicantId' WHERE CustomerId = $externalUserId");
    sleep(1);
    $objDBCD14->query("DELETE FROM `tbl_gf_customer_payment_methods` WHERE `CustomerId` = $externalUserId");

}

if($isReviewFailed)
{
	$dtTm = @date('Y-m-d H:i:s');
    $objDBCD14->query("UPDATE tbl_gf_customers SET IsSumSubVerified = '2', SumSubID = '$applicantId', SumSubUpdateDate='$dtTm' WHERE CustomerId = $externalUserId");
}

http_response_code(200);
?>
