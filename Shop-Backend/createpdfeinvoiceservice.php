<? 

require_once 'mpdf/vendor/autoload.php';
//$Vdata = file_get_contents('mpdf/html/index.php');


$rsDataService = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_goods WHERE Id = ".$serviceId);
$serviceName = $rsDataService->ServiceTitle;
$html = '';
$html.='<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Tax Invoice</title>
    <link rel="stylesheet" href="style.css" media="all" />
	
	<style>
		@font-face {
  font-family: Arial;
}
@font-face {
font-family: "Brittany Signature";
font-style: normal;
font-weight: 600;
src: local("Brittany Signature"), url("https://fonts.cdnfonts.com/s/39082/BrittanySignature-LjyZ.woff") format("woff");
}
.signature{
font-family: "Brittany Signature";
font-weight: 700;
font-style: bold;
margin-left: 15px;
display: inline-block;
margin: 0px;
}
.clearfix:after {
  content: "";
  display: table;
  clear: both;
}

a {
  color: #0087C3;
  text-decoration: none;
}

body {
  position: relative;
  width: 21cm;  
  height: 29.7cm; 
  margin: 0 auto; 
  color: #555555;
  background: #FFFFFF; 
  font-family: Arial, sans-serif; 
  font-size: 12px; 
}

header {
  padding: 10px 0;
  margin-bottom: 20px;
  border-bottom: 1px solid #AAAAAA;
}

#logo {
  float: left;
  margin-bottom: -45px;
  position: absolute;
}

#logo img {
  height: 70px;
}

#company {
  float: right;
  text-align: right;
}


#details {
  margin-bottom: 50px;
}

#client {
  padding-left: 6px;
  margin-left: 15px;
  width: 190px;
  display: inline-table;
  float: left;
  min-height: 110px;
}

#client .to {
  color: #777777;
}

h2.name {
  font-size: 13px;
  font-weight: normal;
  margin: 0;
}

#invoice {
  display: block;
}

#invoice h1 {
  color: #0087C3;
  font-size: 2.4em;
  line-height: 1em;
  font-weight: normal;
  margin: 0  0 10px 0;
}

#invoice .date {
  font-size: 1.1em;
  color: #777777;
}

table {
  width: 100%;
  border-collapse: collapse;
  border-spacing: 0;
  margin-bottom: 20px;
}

table th,
table td {
  padding: 6px 20px;
  background: #EEEEEE;
  text-align: center;
  border-bottom: 1px solid #FFFFFF;
}

table th {
  white-space: nowrap;        
  font-weight: normal;
}

table td {
  text-align: right;
}

table td h3{
  color: #555555;
  font-size: 13px;
  font-weight: normal;
  margin: 0 0 0.2em 0;
}

table .no {
  font-size: 1.6em;
}
.even td{
	background: #fff !important;
}
.odd td{
	background: #f9f9f9 !important;
}
table .desc {
  text-align: left;
}

table .unit {
  background: #DDDDDD;
}

table .qty {
}


table td.unit,
table td.qty,
table td.total {
  font-size: 1.2em;
}

table tbody tr:last-child td {
  border: none;
}

table tfoot td {
  padding: 4px;
  background: #FFFFFF;
  border-bottom: none;
  font-size: 1.2em;
  white-space: nowrap; 
  border-top: 1px solid #AAAAAA; 
}

table tfoot tr:first-child td {
  border-top: none; 
}

table tfoot tr:last-child td {
  color: #555555;
  font-size: 1.4em;
  border-top: 1px solid #555555; 

}

table tfoot tr td:first-child {
  border: none;
}

#thanks{
  font-size: 2em;
  margin-bottom: 50px;
}

#notices{
  padding-left: 6px;
  border-left: 6px solid #0087C3;  
}

#notices .notice {
  font-size: 1.2em;
}

footer {
  color: #777777;
  width: 100%;
  height: 30px;
  position: absolute;
  bottom: 0;
  border-top: 1px solid #AAAAAA;
  padding: 8px 0;
  text-align: center;
}
.bg-dark > th{
	border-color: #fff !important;
    color: #fff !important;
	font-size: 12px;
}

	</style>
  </head>
			
  <body>
    <header class="clearfix">
      <div id="logo">
        <img width="200" src="'.$INV_LOGO.'">
      </div>
      <div id="company">
        <h2 style="margin: 0px;" >INVOICE # '.$id.' - '.$pStatus.'</h2>
          <div class="date">Date of Invoice: '.convertDate($invDate).'</div>
      </div>
    </header>
							
    <main>
      <div id="details" class="clearfix">
        <div id="client">
		<span>
          <div class="to">Client:</div>
          <h2 class="name"><strong>Name:</strong> '.$shippingFName.'</h2>
          <h2 class="name"><strong>Shipping Address:</strong> '.$shippingAddress.'</h2>
          <div class="address"><strong>State:</strong> '.$shippingState.'</div>
          <div class="address"><strong>City:</strong> '.$shippingCity.'</div>
          <div class="address"><strong>Zip:</strong> '.$shippingZip.'</div>
          <div class="address"><strong>Country:</strong> '.$shippingCountry.'</div>
          <div class="address"><strong>IP:</strong> '.$shippingIp.'</div>
          
		</span>
	   </div>
        <div id="client">	
		 <span>	
		  <div class="to">About Us:</div>
		<h2 class="name">'.$myCompany.'</h2>
        <div>';
		
		$arr = explode("\n", $companyDtls);
		
		foreach ($arr as $value)
		{
			if($value != '')
				$html.='<h2 class="name">'.$value.'</h2>';	
		}
		
		$html.='</div>
        <div>'.$phone.'</div>
        <div><a href="mailto:'.$email.'">'.$email.'</a></div>';
		if($pMethod == ''){
			$rsStngs = $objDBCD14->queryUniqueObject('SELECT Company,Address,Phone,ContactUsEmail,SiteURL,BankName,AccountNo FROM tbl_gf_email_settings WHERE Id = 1');
			if($rsStngs->Address){
				$html.='<div>'.$rsStngs->Address.'</div>';
			}
			if($rsStngs->BankName){
				$html.='<div>'.$rsStngs->BankName.'</div>';
			}
			if($rsStngs->AccountNo){
				$html.='<div>'.$rsStngs->AccountNo.'</div>';
			}	
		}
        $html.='</span>
        </div>
		<div id="client">
          <span>
		  <div class="to">Payment Details:</div>
          <h2 class="name"><strong>Payment Method:</strong> '.$pMethod.'</h2>
          <h2 class="name"><strong>Transaction ID:</strong> '.$transactionId.'</h2>
          <div class="email"><strong>Email: </strong><a href="mailto:'.$payerEmail.'">'.$payerEmail.'</a></div>
          <h2 class="name"><strong>Comments:</strong> '.$comments.'</h2>
          </span>
		</div>
      </div>
      <table border="0" cellspacing="0" cellpadding="0">
        <thead>
          <tr>
            <th class="no">#</th>
            <th class="desc" >DESCRIPTION</th>
            <th class="qty"  style="text-align: right;">QUANTITY</th>
            <th class=""  style="text-align: right;">UNIT COST</th>
            <th class="total"  style="text-align: right;">TOTAL</th>
          </tr>
        </thead>
        <tbody>';
		  
		  if($invGenerate == 1){
			  
			  $rsProducts = $objDBCD14->query("SELECT * FROM tbl_gf_order_payments_products WHERE OrderPaymentId = " . $orderId);
			  $totalRecords = $objDBCD14->numRows($rsProducts);
			  if($totalRecords != 0)
				{
					$total = 0;
					$i = 1;
					
					while($row = $objDBCD14->fetchNextObject($rsProducts))
					{
						$class = 'even';
						if($i % 2 == 0){
							$class = 'odd';
						}
						 $html.='<tr class="'.$class.'" style="border: none !important; ">
							<td class="no">'.$i.'</td>
							<td class="desc"><h3>'.$row->Item.'</h3></td>
							<td class="qty" style="text-align: right;">'.$row->Qty.'</td>
							<td class="qty"  style="text-align: right;">'.$currency.''.roundMe($row->Price).'</td>
							<td class="total"  style="text-align: right;">'.$currency.''.roundMe($row->Qty*$row->Price).'</td>				
						  </tr>';
						$i++;
					}
				}
		  }
		  else if($isPckgPurchase > 0){
			  $rowPackg = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_plans_packages_prices WHERE Id = '".$isPckgPurchase."'");
			  
			  $html.='<tr style="border: none !important; ">
				<td class="no">1</td>
				<td class="desc"><h3>'.$rowPackg->Title.'</h3></td>
				<td class="unit">1</td>
				<td class="qty">'.$currency.''.roundMe($rowPackg->Price).'</td>
				<td class="total">'.$currency.''.roundMe($rowPackg->Price).'</td>				
			  </tr>';
		  }
		 else if($orderNoAtMerchant > 0){ 
			  $rsCart = $objDBCD14->query("SELECT A.*, C.OrderStatus, ProductName, Picture FROM tbl_gf_cart A, tbl_gf_products B, tbl_gf_order_status C  WHERE A.ProductId = B.ProductId AND C.OrderStatusId = A.ProdStatus AND A.OrderId = '$orderNoAtMerchant' ORDER BY CartId");
			  $count = $objDBCD14->numRows($rsCart);

			 if($count != 0)
				{
					$total = 0;
					$i = 1;
					
					while($row = $objDBCD14->fetchNextObject($rsCart))
					{
						$class = 'even';
						if($i % 2 == 0){
							$class = 'odd';
						}
						$html.='<tr class="'.$class.'" style="border: none !important; ">
							<td class="no">'.$i.'</td>
							<td class="desc"><h3>'.$row->ProductName.'</h3></td>
							<td class="qty" style="text-align: right;">'.$row->Quantity.'</td>
							<td class="qty"  style="text-align: right;">'.$currency.''.roundMe($row->Price).'</td>
							<td class="total"  style="text-align: right;">'.$currency.''.roundMe($row->Quantity*$row->Price).'</td>				
						  </tr>';
						$i++;
					}
				}
		  }
		 else if($isStore == 1){ 
			  $rsCart = $objDBCD14->query("SELECT CONCAT(c.FirstName, ' ', c.LastName) AS StoreName, c.StoreConcatLink, ss.CustId as StoreId, oi.* ,ss.ServiceTitle as 'ProductName', ss.Pic, o.UniqueOrderId FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId LEFT JOIN tbl_gf_customers as c on c.CustomerId = ss.CustId WHERE o.InvoiceId ='".$orderId."'");
			  $count = $objDBCD14->numRows($rsCart);
							
			 if($count != 0)
				{
					$total = 0;
					$i = 1;
					
					while($row = $objDBCD14->fetchNextObject($rsCart))
					{
						$class = 'even';
						if($i % 2 == 0){
							$class = 'odd';
						}
						$html.='<tr class="'.$class.'" style="border: none !important; ">
							<td class="no">'.$i.'</td>
							<td class="desc"><h3>'.$row->ProductName.'</h3></td>
							<td class="qty" style="text-align: right;">'.$row->Qty.'</td>
							<td class="qty"  style="text-align: right;">'.$currency.''.roundMe($row->Price).'</td>
							<td class="total"  style="text-align: right;">'.$currency.''.roundMe($row->Qty*$row->Price).'</td>				
						  </tr>';
						$i++;
					}
				}
		  }
		  else{
			  $html.='<tr style="border: none !important; ">
				<td class="no">1</td>
				<td class="desc"><h3>'.$serviceName.'</h3></td>
				<td class="unit">1</td>
				<td class="qty">'.$currency.''.roundMe($invCredits).'</td>
				<td class="total">'.$currency.''.roundMe($invCredits).'</td>				
			  </tr>';
		  }
          
          
        $html.='</tbody>
        <tfoot>
						
          <tr>
            <td colspan="3"></td>
            <td>Sub Total:</td>
            <td>'.$currency.''.roundMe($invCredits).'</td>
          </tr>
          <tr>
            <td colspan="3"></td>
            <td>Fee Amount:</td>
            <td>'.$currency.''.$fee. '+' . ($flat+$radarFee+$vat+$ownerFeeComm).'</td>
          </tr>
          
          <tr>
            <td colspan="3"></td>
            <td>Discount:</td>
            <td>'.$currency.''.$discount.'</td>
          </tr>';
          
		  $html.='
          <tr>
            <td colspan="3"></td>
            <td>Grand Total:</td>
            <td>'.$currency.''.roundMe($invAmount).'</td>
          </tr>';
		  
		  if($pMethod != ''){
		  $html.='
		  <tr style="padding-top: 15px;">
			<td colspan="3"></td>
			<td style="padding-top: 15px;">Product Recieved:</td>
			<td style="padding-top: 15px;"><span class="f18" style="font-family: frutiger; font-size: 15px; margin-top: 10px; ">'.($signature ? $shippingFName : '') .'</span></td>
		  </tr>';
		  }
			if($discount > 0){
				$html.='<tr style=""><td colspan="6"><div style="background-color: #EEEEEE;">Discount Reason: '.$discountReason.'</div></td></tr>';
			}
        $html.='</tfoot>
      </table>';
	  if($isAdminCreated == 1){
		$html.='<main>
      <div id="details" class="clearfix" style="margin-top: 30px;">
        <div id="client" style="width: 200px; border-left: 0px solid #fff;">
          <span>
          <h2 class="name" style="margin-top: 12px;"><strong>Seller: </strong> '.$rsStngs->Company.'</h2>
          <h2 class="name" style="margin-top: 12px;"><strong>Stamp: </strong> </h2>
          <h2 class="name" style="margin-top: 12px;"><strong>Signature: </strong> </h2>
          </span>
		  </div>
		  
		  <div id="client" style="width: 200px; margin-left: 400px; border-left: 0px solid #fff;">
		  <span>
		  <h2 class="name" style="margin-top: 12px;"><strong>Buyer: </strong> '.$shippingFName.'</h2>
          <h2 class="name" style="margin-top: 12px;"><strong>Stamp: </strong> </h2>
          <h2 class="name" style="margin-top: 12px;"><strong>Signature: </strong></h2>
		  </span>
		</div>
		</div></main>';
	  } 
	  $html.='</main></body></html>';
	  
$defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

$mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge($fontDirs, [
        __DIR__ . '/custom/font/directory',
    ]),
    'fontdata' => $fontData + [
        'frutiger' => [
            'R' => 'BrittanySignature.ttf',
            'I' => 'BrittanySignature.ttf',
        ]
    ],
    'default_font' => 'frutiger'
]);

$mpdf->WriteHTML($html);
//$mpdf->Output();

$file = "service-invoice-".$id;
$pdfFilePath = $file.".pdf";

//save in folder
$mpdf->Output("e_invoices/".$pdfFilePath, "F");


?>