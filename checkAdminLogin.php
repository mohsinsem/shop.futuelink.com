<?
require('include/php/startsession.php');
include 'header_includes.php';

if($_SERVER['HTTP_HOST'] == 'localhost')
{
    error_reporting(0);
}
//include('include/php/checkshopexpiry.php');
include 'shop-header.php';
		 
if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '') {
	
	$id = $_SESSION['GSM_FUS_ECustomerId'];
	
	// Check if user have Allow access of backend
	$rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId,UserName,AllowBackend,BackendRoldId FROM tbl_gf_customers WHERE AllowBackend = 1 AND CustomerId = '$id'");
	if(isset($rowUser->CustomerId)){
		
		$roleId = $rowUser->BackendRoldId;
		$email = $rowUser->UserName;
		
		// check admin record exist;
		$rowAdminUser = $objDBCD14->queryUniqueObject("SELECT AdminId, CONCAT(FirstName,' ', LastName) AS FullName,AdminUserName,RoleId,IsAdmin FROM tbl_gf_admin WHERE DisableAdmin = 0 AND AdminUserName = '$email'");
		
		$ip = $_SERVER['REMOTE_ADDR'];
		$currDtTm = setDtTmWRTYourCountry($objDBCD14);
		$newIP = encryptThe_String($ip, 'WLIP', 10);
		
		$process = false;
		
		// Also check if IP is added in database.	
		$rsIPs = $objDBCD14->query("SELECT Id, IP FROM tbl_gf_allowed_ips WHERE IPType = '0' ORDER BY Id DESC");
		while($row = $objDBCD14->fetchNextObject($rsIPs))
	    {
			$ipDb = stripslashes(theString_Decrypt($row->IP, 'WLIP', 10));
			if($ipDb == $ip){
				$process = true;
			}
	    }
		
		if(isset($rowAdminUser->AdminId)){
			
			if($process == true){
				/* 
					unset($_SESSION['UserLoginSession']);
					unset($_SESSION['LANGUAGE_BE']);
					unset($_SESSION['PMNT_WB_BckId']);
					unset($_SESSION['AdminName']);
					unset($_SESSION['AdminUserName']);	
					unset($_SESSION['AdminLoginId']);
					unset($_SESSION['AdminLogo']);
					unset($_SESSION['AdminRoleId']);
					unset($_SESSION['gsmfsnAdmn_CSRFToken']);
					unset($_SESSION['LOCAL_LANGUAGE']);
					unset($_SESSION['LOCAL_LANG_NAME']);
					unset($_SESSION['IsAdmin']); 
				*/
				
				if(!isset($_SESSION['AdminRoleId'])){
					
					// SAVE THE IP IN THE DATABASE
					//$newIP = encryptThe_String($ip, 'WLIP', 10);
					//$objDBCD14->execute("INSERT INTO tbl_gf_allowed_ips (IP) VALUES ('$newIP')");
					// CREATE .HTACCESS
					/* 
					if($_SERVER['HTTP_HOST'] != 'localhost')
					{
						createIPHtaccess($objDBCD14, $BACKEND_FOLDER);
					} 
					*/
					$_SESSION["AdminLoginId"] = '';
					
					if(!isset($_SESSION['PMNT_WB_BckId'])){
						$objDBCD14->execute("INSERT INTO tbl_gf_admin_login_log SET AdminId = '".$rowAdminUser->AdminId."', LoginTime='$currDtTm', IP = '$ip', CldFrm = '1'");
						$_SESSION["AdminLoginId"] = $objDBCD14->lastInsertedId();
							
						$_SESSION['IsAdmin'] = $rowAdminUser->IsAdmin;
						$_SESSION['PMNT_WB_BckId'] = $rowAdminUser->AdminId;
						$_SESSION['AdminName'] = stripslashes($rowAdminUser->FullName);
						$_SESSION['AdminUserName'] = $rowAdminUser->AdminUserName;
						$_SESSION['AdminRoleId'] = $rowAdminUser->RoleId;
						$_SESSION['gsmfsnAdmn_CSRFToken'] = md5(uniqid(rand(), true));
						
						$_SESSION['loginTimeCountry'] = $currDtTm;
						$_SESSION['loginTimeServer'] = date('Y-m-d H:i:s');
					}
				}
				$data['status'] = true;
				$data['allowAccess'] = 1;
				
				// Delete Notes 
				$rowSettings = $objDBCD14->queryUniqueObject('SELECT NotesDeleteDays FROM tbl_gf_email_settings WHERE Id = 1');
				$notesDeleteDays = stripslashes($rowSettings->NotesDeleteDays);
				
				if($notesDeleteDays > 0){
					$objDBCD14->execute("Delete from tbl_gf_notes where IsArchieve = 1 AND ReminderDate < now() - interval ".$notesDeleteDays." DAY;");
				}
				
				//check if last url set
				if(isset($_SESSION['admin_last_visited_'.$_SESSION['PMNT_WB_BckId']])){
					$data['url'] = $_SESSION['admin_last_visited_'.$_SESSION['PMNT_WB_BckId']];
				}
				else{
					$data['url'] = $BASE_URL.$BACKEND_FOLDER.'dashboard.php';				
				}

			}
			else{
				$data['status'] = false;
				$data['allowAccess'] = 0;
				$data['error_message'] = "Permission Denied";
			}	
		}
		else{
			$data['status'] = false;
			$data['allowAccess'] = 0;
			$data['error_message'] = "You dnt have access";
		}
		
	}
	else{
		$data['status'] = false;
		$data['allowAccess'] = 0;
		$data['error_message'] = "You dnt have access";
	}
	echo json_encode($data);
	exit;	
}

?>