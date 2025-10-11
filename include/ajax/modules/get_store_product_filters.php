<?
error_reporting(0);
require('../../php/startsession.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
	
		
	$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
	$defaultImg = $rowSettings->StoreDefaultImage;

	$html = '';	

	$type = isset($_POST['type']) ? $_POST['type'] : '';
	$text = isset($_POST['text']) ? $_POST['text'] : '';
	$customerId = isset($_POST['customerId']) ? $_POST['customerId'] : '';
	$ctId = isset($_POST['ctId']) ? $_POST['ctId'] : '';
	$brId = isset($_POST['brId']) ? $_POST['brId'] : '';
	
	$searchConcat = '';
	if($text != ''){
		$searchConcat = ' AND A.ServiceTitle LIKE "%'.$text.'%"';
	}

	if(isset($ctId)){
			
		$catID = str_replace('|','&',$ctId);
		
		$rowCat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_category WHERE Category = '".str_replace('-',' ',$catID)."' ");
		if(isset($rowCat->CategoryId)){
			$searchConcat .= ' AND B.CategoryId = ' . str_replace('-',' ',$rowCat->CategoryId);
		}	
	}
	if(isset($brId)){
		$rowBrand = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_category_brands WHERE BrandName = '".str_replace('-',' ',$brId)."' ");
		if(isset($rowBrand->BrandId)){
			$searchConcat .= ' AND B.BrandId = ' . str_replace('-',' ',$rowBrand->BrandId);
		}
	}
	
	$showLimit = 10;
	
	if($type == 'search'){
		
		$rsDataStoreServices = $objDBCD14->query("SELECT (SELECT count(*) FROM `tbl_gf_custom_store_fields` as PF WHERE `PF`.`StoreServiceId` = A.Id) AS `FieldsCount`, S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '$customerId' $searchConcat AND A.IsDisabled = 0 AND A.Status = 2 AND A.Price > 0  GROUP BY A.Id Order BY A.Id DESC LIMIT $showLimit");
		$countStoreServices = $objDBCD14->numRows($rsDataStoreServices);
		
	}
	
	else if($type == 'load_more'){
		
		if (isset($_POST['row'])) {
		  $start = $_POST['row'];
		  $limit = 10;
		}
		
		$rsDataStoreServices = $objDBCD14->query("SELECT (SELECT count(*) FROM `tbl_gf_custom_store_fields` as PF WHERE `PF`.`StoreServiceId` = A.Id) AS `FieldsCount`, S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '$customerId' $searchConcat AND A.IsDisabled = 0 AND A.Status = 2 AND A.Price > 0 GROUP BY A.Id Order BY A.Id DESC LIMIT ".$start.",".$limit);
		$countStoreServices = $objDBCD14->numRows($rsDataStoreServices);
		
	}
	
	
	$THEME = 1;
	if($countStoreServices != 0){
		
		$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
		$rwCurrPk = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'PKR'");
								
								
		$i = 0;
		while($row = $objDBCD14->fetchNextObject($rsDataStoreServices))
		{
			$amountCnvtAED = roundMe_2Digits($row->Price * $rwCurr->ConversionRate);
			$amountCnvtPk = roundMe_2Digits($row->Price * $rwCurrPk->ConversionRate);
									
									
			$image = getDomainName().'/'.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
			if(str_replace(' ','',$row->Pic)){
				$image = getDomainName().'/'.$UPLOAD_FOLDER.$THEME.'/'.$row->Pic;	
			}
			
			$htmlIcon = $icon = '';
			if($row->MinQty > 1){
				//$htmlIcon.='Qty: (' . $row->MinQty .'-' . $row->MaxQty.') <br/>';
			}
			
			if($row->DeliveryTime != ''){
				$htmlIcon.='<span class="text-primary qtyAndTime"> Delivery Time: ' . $row->DeliveryTime .'</span>';
			}
			
			if($htmlIcon != ''){
				$icon = $htmlIcon;
			}
			
			$type = '<span class="servT">Service Type: '.($row->ServiceType == 1 ? 'Digital' : 'Physical').'</span>';
			
			$html.='<div class="menu-itemstyles__MenuItemContainer-sc-wyx6cl-0 iTRDZL d-flex justify-content-between py-2 clickable">
			  <div class="img d-flex justify-content-center align-items-center mr-2 b-a">
				 <div class="lazyImagestyles__LazyContainer-sc-cl9o9m-2 frAsUK">
					<div class="lazyImagestyles__FadeContainer-sc-cl9o9m-1 hIekte d-flex justify-content-center align-items-center w-100">
					   <div style="transition: opacity 500ms ease-in-out 0s; opacity: 1; display: inline-block;"><img src="'.$image.'"  data-zoom-image="'.$image.'" class="zoomImg" height="58" alt="'.$row->ServiceTitle.'"></div>
					</div>
				 </div>
			  </div>
			  <div class="item-name">
				 <div class="f-15"><strong style="font-weight: 500; margin-bottom: 10px;">'.$row->ServiceTitle .'</strong><br/> '.$icon. ' ' . $type . '</div> 
				 
				 <div class="f-12 description">'.strip_tags(clean($row->ShortDetails)).'</div>
			  </div>
			  <div class="text-right price-rating">
				 <div class="price">
					
					<div class=""><span class="currency-symbol ">'.number_format($row->Price,2).' USD</span>									
											
					<div class="otherCurr">
					
						<p class="currency ">
							'.number_format($amountCnvtAED,2) .' AED'.'
						</p>
						
						<p class="currency ">
							'.number_format($amountCnvtPk,2) .' PKR'.'
						</p>
					</div>
					
					
				</div>
				<div class="align-self-end ml-1 ml-m-0">
						<a href="javascript:void(0)" style="background: #43c9db;" class="btn add-item d-flex justify-content-center align-items-center storeProductCopy" data-title="'.$row->ServiceTitle.'" data-id="'.$row->Id.'" data-slug="'.$row->Slug.'">
							<i class="fa fa-copy text-center"></i>
						</a>
					</div>

					
					<div class="align-self-end">
						<a href="javascript:void(0)" class="btn add-item d-flex justify-content-center align-items-center storeProductView" data-title="'.$row->ServiceTitle.'" data-id="'.$row->Id.'" data-slug="'.$row->Slug.'">
							<i class="fas fa-eye text-center"></i>
						</a>
					</div>

					
			  <div class="align-self-end ml-1 ml-m-0">
			  
				  <a href="javascript:void(0)" class="'.($row->FieldsCount == 0 ? 'addToCartBtnStore' : 'showModalProductDetailsStore').'"  data-title="'.$row->ServiceTitle.'" data-id="'.$row->Id.'">
					 <button class="btn add-item d-flex justify-content-center align-items-center">
					<span class="btn-icon">
					   <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="plus" class="svg-inline--fa fa-plus fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
						  <path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
					   </svg>
					</span>
					<span class="btn-text f-10">Add</span>
				 </button>
			  </a></div>					
				 </div>
			  </div>
			  </div>';
		}
		
		$data['status'] = 1;
		$data['html'] = $html;
		$data['countStoreServices'] = $countStoreServices;
	}
	else{
		$data['status'] = 0;
		$data['html'] = '';
		$data['countStoreServices'] = 0;
	}
	
	echo json_encode($data);
	exit;	

?>