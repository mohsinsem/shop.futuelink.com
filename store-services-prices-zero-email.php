<?
/* ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 */
//error_reporting(0);

ini_set('memory_limit', '1024M');

include('include/php/config.php');

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/functions.php');

@set_time_limit(0);
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);


$emailMsg = '';

$qryCart = "SELECT * FROM `tbl_gf_store_services` WHERE `Price` = 0 ORDER BY `Id` DESC";
$rowItems = $objDBCD14->query($qryCart);

$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
$imageDef = '/uplds1/'.$rowSettings->StoreDefaultImage;
		

$BASE_URL = getDomainName().'/';

$emailMsg .= '
   
    <p style="background:#ea3e08;border:1px solid #ea3e08;font:normal 14px Arial,Helvetica,sans-serif;color:#fff;border-radius:4px;margin:0 0 20px 0;padding:15px">
        Important Notice <br/> <br/>

        There are 85 services whose price is 0. Please update the prices of these services correctly from the panel so that they can be published on your store <a style="color: #fff;" href="https://shop.futuelink.com/web/ipustore" target="_blank"> Click to go store </a>
    </p>
    
    <table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 40px 10px; text-align:left">
        <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
            <tr>
                <th style=" font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Image</th>

                <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
                
                <th style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:bold;color:#8c8c8c;padding:10px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
                
            </tr>
        </thead>
        <tbody>';
        

        while($row = $objDBCD14->fetchNextObject($rowItems)){
        
        $image = $BASE_URL.'/'.$imageDef;
        if(str_replace(' ','',$row->Pic)){
            $image = $BASE_URL.'/uplds1/'.$row->Pic;	
        }
        
        $emailMsg .= '<tr>
                
                <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
                <img src="'.$image.'" width="60px"></img>                                                            
                </td>
                
                <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
                '.$row->ServiceTitle.'                                                            
                </td>
            
                
                <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;padding:10px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Price.'$</td>
                
            </tr>';
        }
        
        $emailMsg .= '</tbody>
    </table>';
    
    $arr = getEmailDetails($objDBCD14);

    sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], 'IPU SHOP', 'Store Prices Important Notification', '', $emailMsg, $objDBCD14);
    

    echo $emailMsg;
    exit;

?>