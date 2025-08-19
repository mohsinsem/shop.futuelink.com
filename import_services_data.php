 <?php 
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
require_once dirname(__FILE__) . '/libraries/PHPExcel-1.8/Classes/PHPExcel.php';
require_once dirname(__FILE__) . '/libraries/PHPExcel-1.8/Classes/PHPExcel/IOFactory.php';

if($_SESSION['GSM_FUS_ECustomerId'] != 2501){
	exit;
}
if(isset($_POST['submit'])) {
     if(isset($_FILES['uploadFile']['name']) && $_FILES['uploadFile']['name'] != "") {
        $allowedExtensions = array("xls","xlsx");
        $ext = pathinfo($_FILES['uploadFile']['name'], PATHINFO_EXTENSION);
		
        if(in_array($ext, $allowedExtensions)) {
				// Uploaded file
               $file = "uplds1/".$_FILES['uploadFile']['name'];
               $isUploaded = copy($_FILES['uploadFile']['tmp_name'], $file);
			   
			   // check uploaded file
               if($isUploaded) {
				
                    try {
                        // load uploaded file
                        $objPHPExcel = PHPExcel_IOFactory::load($file);
                    } catch (Exception $e) {
                         die('Error loading file "' . pathinfo($file, PATHINFO_BASENAME). '": ' . $e->getMessage());
                    }
                    
                    // Specify the excel sheet index
                    $sheet = $objPHPExcel->getSheet(0);
                    $total_rows = $sheet->getHighestRow();
					$highestColumn      = $sheet->getHighestColumn();	
					$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);		
					
					//	loop over the rows
					for ($row = 1; $row <= $total_rows; ++ $row) {
						for ($col = 0; $col < $highestColumnIndex; ++ $col) {
							$cell = $sheet->getCellByColumnAndRow($col, $row);
							$val = $cell->getValue();
							$records[$row][$col] = $val;
						}
					}
					$html="<table border='1'>";
					$html.="<tr><th>Service Name</th>";
					$html.="<th>Price</th><th>Cost Price</th><th>Min Qty</th><th>Max Qty</th><th>Delivery Time</th><th>Status</th>";
					$html.="</tr>";
					
					$custId = $_SESSION['GSM_FUS_ECustomerId'];
					foreach($records as $key=>$row){
						
						// Check if record exist
			
						if($key > 1){
							$title = isset($row[0]) ? $row[0] : '';
							
							$rsRowForUser = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_services WHERE ServiceTitle = '$title' AND CustId = $custId");
							
							$status = '<span style="color: #fff; background: #4CAF50; margin: 14px; padding: 0px 10px;">Service added</span>';
							$insert = 1;
							
							if(isset($rsRowForUser->ServiceTitle)){
								$status = '<span style="color: #fff; background: #00BCD4; margin: 14px; padding: 0px 10px;"> Service updated </span>';
								$insert = 0;
							}
							
							// HTML content to render on webpage
							$html.="<tr>";
							
							
							$price = isset($row[1]) ? $row[1] : '';
							$cprice = isset($row[2]) ? $row[2] : '';
							$min = isset($row[3]) ? $row[3] : '';
							$max = isset($row[4]) ? $row[4] : '';
							$delvry = isset($row[5]) ? $row[5] : '';
							$shrtDes = isset($row[6]) ? $row[6] : '';
							$desc = isset($row[7]) ? $row[7] : '';
							
							$desc = str_replace("'", '', $desc);
							$shrtDes = str_replace("'", '', $shrtDes);
							
							$html.="<td>".$title."</td>";
							$html.="<td>".$price."</td>";
							$html.="<td>".$cprice."</td>";
							$html.="<td>".$min."</td>";
							$html.="<td>".$max."</td>";
							$html.="<td>".$delvry."</td>";
							$html.="<td>".$status."</td>";
							$html.="</tr>";
							
							
							if($insert == 1){
								
								$objDBCD14->execute("INSERT INTO tbl_gf_store_services SET CustId = '$custId', ServiceTitle = '$title', Price = '$price', 
								CostPrice = '$cprice', MinQty = '$min', MaxQty = '$max', ShortDetails = '$shrtDes', DeliveryTime = '$delvry', Description = '$desc', Status = 2");
								$servId = $objDBCD14->lastInsertedId();	
								
								// Insert category table data
								if($servId){
									
									// Get Service Categories
									$rsDataStoreServicesCat = $objDBCD14->query("SELECT * FROM tbl_gf_store_services_cat WHERE StoreServiceId = '$servId' ");
									$i = 0;
									while($row = $objDBCD14->fetchNextObject($rsDataStoreServicesCat))
									{
										$catId = $row->CategoryId;
										$brandId = $row->BrandId;
										
										$objDBCD14->execute("INSERT INTO tbl_gf_store_services_cat SET StoreServiceId = '$servId', CategoryId = '$catId', BrandId = '$brandId'");
									}
								}
					
								
								
							}
							else{
								
								$objDBCD14->execute("UPDATE tbl_gf_store_services SET CustId = '$custId', ServiceTitle = '$title', Price = '$price', 
								CostPrice = '$cprice', MinQty = '$min', MaxQty = '$max', ShortDetails = '$shrtDes', DeliveryTime = '$delvry', Description = '$desc' WHERE Id = '".$rsRowForUser->Id."'");
							}
						}
						
				
					}
					$html.="</table>";
					echo $html;
					echo "<br/>Services has been imported in your store.";
				
                    unlink($file);
                } else {
                    echo '<span class="msg">File not uploaded!</span>';
                }
        } else {
            echo '<span class="msg">Please upload excel sheet.</span>';
        }
    } else {
        echo '<span class="msg">Please upload excel file.</span>';
    }
}
 
 echo '<a href="shop-rtlservices.php">Go back to store</a>';
 ?>