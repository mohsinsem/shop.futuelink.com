<?
/* ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 */
//error_reporting(0);

ini_set('memory_limit', '1024M');

include('include/php/config.php');

include 'libraries/PHPExcel-1.8/Classes/PHPExcel.php';

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/functions.php');

@set_time_limit(0);
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

// Create new PHPExcel object
$objPHPExcel = new PHPExcel();


// Set document properties
$objPHPExcel->getProperties()->setCreator("Maarten Balliauw")
 ->setLastModifiedBy("Maarten Balliauw")
 ->setTitle("Office 2007 XLSX Test Document")
 ->setSubject("Office 2007 XLSX Test Document")
 ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
 ->setKeywords("office 2007 openxml php")
 ->setCategory("Test result file");

$objPHPExcel->getActiveSheet()
->getStyle('A1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');

$objPHPExcel->getActiveSheet()
->getStyle('B1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');

$objPHPExcel->getActiveSheet()
->getStyle('C1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');

$objPHPExcel->getActiveSheet()
->getStyle('D1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');

$objPHPExcel->getActiveSheet()
->getStyle('E1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');

$objPHPExcel->getActiveSheet()
->getStyle('F1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');

$objPHPExcel->getActiveSheet()
->getStyle('G1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');

$objPHPExcel->getActiveSheet()
->getStyle('H1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('I1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('J1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('K1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('L1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('M1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('N1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('O1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('P1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('Q1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('R1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('S1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('T1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');


$objPHPExcel->getActiveSheet()
->getStyle('U1')
->getFill()
->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
->getStartColor()
->setRGB('d1ceda');

// Add some data
$objPHPExcel->setActiveSheetIndex(0)
->setCellValue('A1', 'Order Id')
->setCellValue('B1', 'User Email')
->setCellValue('C1', 'User Name')
->setCellValue('D1', 'Payment Method')
->setCellValue('E1', 'Payment Date')
->setCellValue('F1', 'Credits')
->setCellValue('G1', 'Total Amount')
->setCellValue('H1', 'Payer Email')
->setCellValue('I1', 'Shipping Address')
->setCellValue('J1', 'Shipping Name')
->setCellValue('K1', 'Shipping Email')
->setCellValue('L1', 'Shipping State')
->setCellValue('M1', 'Shipping City')
->setCellValue('N1', 'Shipping Zip')
->setCellValue('O1', 'Shipping Country')
->setCellValue('P1', 'Shipping IP')
->setCellValue('Q1', 'Customer Phone')
->setCellValue('R1', 'Unlock Invoice ID')
->setCellValue('S1', 'Unlock UserName')
->setCellValue('T1', 'Unlock Email')
->setCellValue('U1', 'Product Name');

$return = '';
	
$arr = getEmailDetails($objDBCD14);
runEmails($objDBCD14, $objPHPExcel);

//$objDBCD14->close();
/* backup the db OR just a table */
function runEmails($objDBCD14, $objPHPExcel)
{
	$rs = $objDBCD14->query("SELECT A.*, CONCAT(`FirstName`, ' ', `LastName`) as CustName, DATE(PaymentDtTm) AS PaymentDtTm, B.PaymentMethod as 'PaymentMethodName' FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND PaymentStatus = 1 ORDER BY OrderPaymentId DESC");
	
	$totalSkipInvoices = $objDBCD14->numRows($rs);	

	$columnIndex = 2;
	if($totalSkipInvoices > 0){
		while($row = $objDBCD14->fetchNextObject($rs)){	
			if(isset($row->OrderPaymentId) && $row->PaymentStatus == 1){
				
				$phone = ' '.$row->CustPhone;

				$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('A'.$columnIndex, $row->OrderPaymentId)
				->setCellValue('B'.$columnIndex, $row->Email)
				->setCellValue('C'.$columnIndex, $row->CustName)
				->setCellValue('D'.$columnIndex, $row->PaymentMethodName)
				->setCellValue('E'.$columnIndex, $row->PaymentDtTm)
				->setCellValue('F'.$columnIndex, $row->OrderPrice)
				->setCellValue('G'.$columnIndex, $row->Amount)
				->setCellValue('H'.$columnIndex, $row->PayerEmail)
				->setCellValue('I'.$columnIndex, $row->ShippingAddress)
				->setCellValue('J'.$columnIndex, $row->ShippingFName)
				->setCellValue('K'.$columnIndex, $row->ShippingEmail)
				->setCellValue('L'.$columnIndex, $row->ShippingState)
				->setCellValue('M'.$columnIndex, $row->ShippingCity)
				->setCellValue('N'.$columnIndex, $row->ShippingZip)
				->setCellValue('O'.$columnIndex, $row->ShippingCountry)
				->setCellValue('P'.$columnIndex, $row->ShippingIp)
				->setCellValue('Q'.$columnIndex, $phone)
				->setCellValue('R'.$columnIndex, $row->UnlockInvoiceId)
				->setCellValue('S'.$columnIndex, $row->UnlockUserName)
				->setCellValue('T'.$columnIndex, $row->UnlockUserEmail)
				->setCellValue('U'.$columnIndex, $row->ProductName);
				
				$columnIndex++;
				
			}
		}	
	}	
}

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);

// Rename worksheet
$objPHPExcel->getActiveSheet()->setTitle('Simple');

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(30);

// // Redirect output to a client’s web browser (Excel5)
// header('Content-Type: application/vnd.ms-excel');
// header('Content-Disposition: attachment;filename="unpaid_invoices.xls"');
// header('Cache-Control: max-age=0');
// // If you're serving to IE 9, then the following may be needed
// header('Cache-Control: max-age=1');

// // If you're serving to IE over SSL, then the following may be needed
// header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
// header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
// header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
// header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
// $objWriter->save('php://output');

$name = $_SERVER['DOCUMENT_ROOT'].'/report_excel/unpaid_invoices.xlsx';

$objWriter->save($name);


// Get the current date
// Get the date from 15 days ago
$last15DaysDate = date('Y-m-d', strtotime('-15 days'));
$last30DaysDate = date('Y-m-d', strtotime('-30 days'));

// Attach in Email
$label = 'Unpaid Invoices Deleted From ' . date('d M Y', strtotime($last30DaysDate)) . ' -- ' . date('d M Y', strtotime($last15DaysDate)); 
$label2 = 'Unpaid Invoices Deleted From <b>' . date('d M Y', strtotime($last30DaysDate)) . ' -- ' . date('d M Y', strtotime($last15DaysDate)) .'</b>'; 

$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; ">'.$label2.' </p>';

sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', $label, '', $emailMsg, $objDBCD14,'','','','','','','','1');

exit;

?>