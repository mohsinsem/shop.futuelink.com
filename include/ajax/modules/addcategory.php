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
        
		$success = 0;
		$msg = $html = $catId ='';
		$store_id = $_SESSION['GSM_FUS_ECustomerId'];
        $category = isset($_POST['category']) ? $_POST['category'] : '';
        
		$response = checkBlockWord($category,$objDBCD14,0);
		if($response != 1){
			$msg = $response . ' word is blocked!';
		}
		else{
				
			if(empty($category)){
				$msg = 'Please type category name';
			}
			else{	
			
				$checkIfExist = $objDBCD14->queryUniqueObject("SELECT Category FROM tbl_gf_category WHERE IsMerchantPanelOnly = '$store_id' AND Category = '$category'");
			
				if(isset($checkIfExist->Category)){
					$msg = $category . ' already added!';
				}
				else{
					
					$objDBCD14->execute("INSERT INTO tbl_gf_category (Category, IsMerchantPanelOnly) VALUES ('$category', '$store_id')");
					$success = 1;
					
					$catId = $objDBCD14->lastInsertedId();
					$arr = getEmailDetails($objDBCD14);
					
					$rowUser = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName FROM tbl_gf_customers WHERE CustomerId = '$store_id'");
					
					$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> '.$rowUser->FirstName . ' ' . $rowUser->LastName .' has added a new category '.$category.' . </p> <br />
					';
					
					sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Category Added '.$arr[2], '', $emailMsg, $objDBCD14);
					
				}
			}
        }
		
		$data['catId'] 		= $catId;
		$data['category'] 	= $category;
		$data['msg'] 		= $msg;
		
		echo json_encode($data);
		exit;
    }else{
        header("location: shop/rtladd");
    }


    
?>