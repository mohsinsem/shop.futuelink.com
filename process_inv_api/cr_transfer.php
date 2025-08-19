<?php
if ($apiKey == $API_KEY && $ACTION == 'transferCr')
{
/*	echo '<pre>';
	print_r($_POST);
	echo '</pre>';*/
	$accountUN = isset($_POST['accountUN']) ? $purifier->purify(check_input($_POST['accountUN'], $objDBCD14->dbh)) : '';
	$accountUPWD = isset($_POST['accountUPWD']) ? $purifier->purify(check_input($_POST['accountUPWD'], $objDBCD14->dbh)) : '';
	$accountUN = decryptFormData($accountUN, $ARR_KEYS[0], $ARR_KEYS[1]);
	$accountUPWD = decryptFormData($accountUPWD, $ARR_KEYS[0], $ARR_KEYS[1]);
	$newCredits = decryptFormData($credits_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$feeType = $pMFee = $AUTO_PAYMENT = 0;
	$processPayment = true;

	$rwCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId, FirstName, LastName, UserName, UserPassword, Balance FROM tbl_gf_customers 
							WHERE UserName = '$accountUN' AND DisableUser = '0' AND MerchantAccount = '1'");


	if (isset($rwCustomer->CustomerId) && $rwCustomer->CustomerId != '')
	{
		if(theString_Decrypt($rwCustomer->UserPassword) == $accountUPWD)
		{
			$balance = decryptFormData($rwCustomer->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
			if($balance < $newCredits)
			{
				$apiResult['ERROR'][] = array( 'MESSAGE' => 'Insufficient balance to transfer!');
			}
			else
			{
				// IF ALL OK
				updateCustomerBalance(0, $rwCustomer->CustomerId, 'rebate', $objDBCD14, $newCredits, 'Credits Transferred to unlocking website! - Invoice #'.$invId);
				$apiResult['SUCCESS'][] = array( 'MESSAGE' => 'trnsfrcrdts');
			}
		}
		else
		{
			$processPayment = false;
			$apiResult['ERROR'][] = array( 'MESSAGE' => 'Invalid Password!');
		}
	}
	else
	{
		$processPayment = false;
		$apiResult['ERROR'][] = array( 'MESSAGE' => 'Invalid Username!');
	}
}
?>