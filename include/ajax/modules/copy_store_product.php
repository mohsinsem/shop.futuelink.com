<?
require('../../php/startsession.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
if($_SERVER['HTTP_HOST'] == 'localhost')
{
    error_reporting(0);
}
$html = $emailMsg = '';	
	
$arr = getEmailDetails($objDBCD14);		
if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '') {
	
	$custId = $_SESSION['GSM_FUS_ECustomerId'];
	
	$rwUser = $objDBCD14->queryUniqueObject("SELECT AllowPublishServToHome,CustomerId,UserName,StoreConcatLink,CONCAT(FirstName,' ',LastName) as 'CustName' FROM tbl_gf_customers WHERE CustomerId = '$custId'");

	$custName = $rwUser->CustName;
	$emailMerchant = $rwUser->UserName;
	$storeName = $rwUser->StoreConcatLink;
	$allowFreePublish = $rwUser->AllowPublishServToHome;
	
	
	// Send Email to Admin
	$emailMsg .= '<p style="background:#0097d8; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; ">  <a style="color: #f7f7f7 !important;"> Merchant: '.$emailMerchant.'</a> 
	<br/>
	<a href="'.getDomainName().'/web/'.$storeName.'" target="_blank" style="color: #f7f7f7; font-weight: 700;"> Store Link: '.getDomainName().'/web/'.$storeName.' </a> <br />';
						
						
	if(isset($_REQUEST['id'])){
		$ids = isset($_REQUEST['id']) ? $_REQUEST['id'] : '';
		$idsExplode = explode(',',$ids);
		
		$serviceTitleAll = '';
		foreach($idsExplode as $id){
			
			$rsRow = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_services WHERE Id = '$id' AND CustId = 2501");
			
			if(isset($rsRow->Id)){
					
				//Copy service for your store
				$costPrice = isset($_REQUEST['cost_service_id_'.$rsRow->Id]) ? $_REQUEST['cost_service_id_'.$rsRow->Id] : $rsRow->CostPrice;
				$salePrice = isset($_REQUEST['sale_price_original_'.$rsRow->Id]) ? $_REQUEST['sale_price_original_'.$rsRow->Id] : $rsRow->Price;
				
				$serviceTitleAll .= $rsRow->ServiceTitle . ' <br>';
				$serviceTitle = $rsRow->ServiceTitle;
				$price  = $salePrice;
				$cPrice = $costPrice;
				$minQty = $rsRow->MinQty;
				$maxQty = $rsRow->MaxQty;
				$shortDetails = $rsRow->ShortDetails;
				$desc 		  = str_replace("/\b'\b/", '"',$rsRow->Description);
				$dTime 		  = $rsRow->DeliveryTime;
				$pic 		  = $rsRow->Pic;
				
				$desc = str_replace("'", '', $desc);
				$shortDetails = str_replace("'", '', $shortDetails);
								
				// Check if record exist
				
				$rsRowForUser = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_services WHERE ServiceTitle = '$serviceTitle' AND CustId = $custId");
		
		
				if(isset($rsRowForUser->ServiceTitle)){
					$data['status'] = 0;
					$data['message'] = $serviceTitle . ' service is already added on your store';
				}
				else{
				
					$objDBCD14->execute("INSERT INTO tbl_gf_store_services SET CustId = '$custId', ServiceTitle = '$serviceTitle', Price = '$price', 
					CostPrice = '$cPrice', MinQty = '$minQty', MaxQty = '$maxQty', ShortDetails = '$shortDetails', DeliveryTime = '$dTime', Description = '$desc', Pic = '$pic', Status = 2");
					$servId = $objDBCD14->lastInsertedId();	
					
					if($servId){
						
						$IP = $_SERVER['REMOTE_ADDR'];
						
						// Get Service Categories
						$rsDataStoreServicesCat = $objDBCD14->query("SELECT * FROM tbl_gf_store_services_cat WHERE StoreServiceId = '$id' ");
						$i = 0;
						while($row = $objDBCD14->fetchNextObject($rsDataStoreServicesCat))
						{
							$catId = $row->CategoryId;
							$brandId = $row->BrandId;
							
							$objDBCD14->execute("INSERT INTO tbl_gf_store_services_cat SET StoreServiceId = '$servId', CategoryId = '$catId', BrandId = '$brandId'");
						}
						
						$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreNoOfProductsCanAdd = StoreNoOfProductsCanAdd - 1 WHERE CustomerId = '$custId';");
						
						
						// Service Fields
						$rsRowFields = $objDBCD14->query("SELECT * FROM tbl_gf_custom_store_fields WHERE StoreServiceId = '$id' ");
						while($row2 = $objDBCD14->fetchNextObject($rsRowFields))
						{
							$fType 		= $row2->FieldType;
							$fName 		= $row2->FieldName;
							$fDesc 		= $row2->FieldDescription;
							
							$objDBCD14->execute("INSERT INTO tbl_gf_custom_store_fields SET StoreServiceId = '$servId', FieldType = '$fType', FieldName = '$fName', FieldDescription = '$fDesc'");
						}
			
						// Send Email to Admin
						$emailMsg .= '<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
						<table width="98%" cellspacing="0" cellpadding="0" border="0">
							<tbody>
							   <tr>
								  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Service Name:</p>
								  </td>
								  <td valign="top" align="left">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$serviceTitle.'</p>
								  </td>
							   </tr>
							   <tr>
								  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Cost Price:</p>
								  </td>
								  <td valign="top" align="left">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.number_format($cPrice,2).' $</p>
								  </td>
							   </tr>
							   <tr>
								  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Sale Price:</p>
								  </td>
								  <td valign="top" align="left">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.number_format($price,2).' $</p>
								  </td>
							   </tr>
							</tbody>
						</table>
						
						</div>';
						
						$data['status'] = 1;
						$data['message'] = $serviceTitleAll. ' has been copied successfully for your store.';
						
						$data['id'] = $ids;
						
					}
				
				}
				
			}
			else{
				$data['status'] = 0;
				$data['message'] = 'Something wrong please contant with admin.';
			}
		}
		
		//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], 'Test', 'New Store Services Copied '.$arr[2], '', $emailMsg, $objDBCD14);
		sendGeneralEmail($arr[4], $arr[0], $arr[1], '', 'New Store Service Copied '.$arr[2], '', $emailMsg, $objDBCD14);
		
		
	}
	else{
		$data['status'] = 0;
		$data['message'] = 'You dont have access to delete this.';
	}

	echo json_encode($data);
	exit;	
}

?>