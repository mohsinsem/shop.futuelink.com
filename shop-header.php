<?php


$logCustId = isset($_SESSION['GSM_FUS_ECustomerId']) ? $_SESSION['GSM_FUS_ECustomerId'] : 0;

if (strpos($BASE_URL, 'text') !== false) {
    generateVisitorLogs($logCustId,'',$objDBCD14);
}


$CPANELTHEME = 1;
$rsLinks = $objDBCD14->query("SELECT PageId, Image, PageText, PageTitle, LinkTitle, HeaderLink, FooterLink, FileName,
				SEOURLName, HTMLTitle, MetaKW, MetaTags FROM tbl_gf_pages WHERE DisablePage = 0 AND PageType = 0 ORDER BY PageId");
$META_KW_CNTNTS = $META_DESC_CNTNTS = $META_KW_CONTENTS = $META_DESC_CONTENTS = $strFtrLnks = $strFtrLnks2 = $aboutUsTxt = $strHeaderLnks = $title1 = $text1 = $title2 = $text2 = $title3 = '';
$text3 = $title4 = $text4 = $title5 = $text5 = $title6 = $text6 = $title7 = $img7 = $title8 = $img8 = $title9 = $img9 = '';
$i = 1;
$footerNo = 1;
include ('switchweblanguage.php');

$activeLinkHome = '';
$activeLinkProducts = '';
$activeLinkBlogs = '';

$rowSettings = $objDBCD14->queryUniqueObject('SELECT MaintainanceMode, EncKeyPwd, EncKeyLen FROM tbl_gf_email_settings WHERE Id = 1');

if($rowSettings->MaintainanceMode == 1){
	include 'maintainancemode.php';
	exit;
}
$API_KEY_ENCRYPT_PWD = $rowSettings->EncKeyPwd;
$API_KEY_ENCRYPT_LEN = $rowSettings->EncKeyLen;
	
if(strpos(basename($_SERVER['SCRIPT_FILENAME']), 'product') !== false){
	$activeLinkProducts = 'active';
}
if(strpos(basename($_SERVER['SCRIPT_FILENAME']), 'blog') !== false || strpos($_SERVER['REQUEST_URI'], 'news') !== false){
	$activeLinkBlogs = 'active';
}
if(strpos(basename($_SERVER['SCRIPT_FILENAME']), 'index') !== false){
	$activeLinkHome = 'active';
}

$activeClass='';
while($row = $objDBCD14->fetchNextObject($rsLinks))
{
	if($row->FileName == '')
		$lnk = $BASE_URL."shop-page.php?id=".$row->PageId;
	if($row->SEOURLName != '')
		$lnk = $BASE_URL.'shop/pages/'.$row->SEOURLName;
	else if($row->FileName != '')
		$lnk = $BASE_URL.$row->FileName;
	if($row->PageId == '38')
	{
		$title1 = stripslashes($row->PageTitle);
		$text1 = substr(stripslashes(strip_tags($row->PageText)), 0, 50);
	}
	else if($row->PageId == '39')
	{
		$title2 = stripslashes($row->PageTitle);
		$text2 = substr(stripslashes(strip_tags($row->PageText)), 0, 50);
	}
	else if($row->PageId == '40')
	{
		$title3 = stripslashes($row->PageTitle);
		$text3 = substr(stripslashes(strip_tags($row->PageText)), 0, 50);
	}
	if($row->PageId == '41')
	{
		$title4 = stripslashes($row->PageTitle);
		$text4 = substr(stripslashes(strip_tags($row->PageText)), 0, 75);
	}
	else if($row->PageId == '42')
	{
		$title5 = stripslashes($row->PageTitle);
		$text5 = substr(stripslashes(strip_tags($row->PageText)), 0, 75);
	}
	else if($row->PageId == '43')
	{
		$title6 = stripslashes($row->PageTitle);
		$text6 = substr(stripslashes(strip_tags($row->PageText)), 0, 75);
	}
	else if($row->PageId == '44')
	{
		$title7 = $row->PageTitle;
		$img7 = $row->Image;
	}
	else if($row->PageId == '45')
	{
		$title8 = $row->PageTitle;
		$img8 = $row->Image;
	}
	else if($row->PageId == '46')
	{
		$title9 = $row->PageTitle;
		$img9 = $row->Image;
	}
	if($row->HeaderLink == '1')
	{
		if(isset($_GET['id'])){
			if($row->PageId == $_GET['id']){
				$activeClass = 'active';
			}
		}
		
		if($row->FileName != ''){
			if(strpos(basename($_SERVER['SCRIPT_FILENAME']), $row->FileName) !== false){
				$activeClass = 'active';
			}
			else{
				$activeClass = '';
			}
		}
		

		$edtLnk = '';
		if(trim($EDIT_TXT) != '') 
			$edtLnk = str_replace('ANCHORLINK','<a href="'.$BASE_URL.$BACKEND_FOLDER.'page.php?id='.$row->PageId.'&type=1&frmId=269&fTypeId=21" target="blank">Edit Link</a>', $EDIT_TXT);
		$strHeaderLnks .= '<li class="nav-item" '.$edtLnk.'><a class="nav-link '.$activeClass.'" href="'.$lnk.'">'.$row->LinkTitle.'</a></li>';
	}
	if($row->FooterLink == '1')
	{
		$edtLnk = '';
		if(trim($EDIT_TXT) != '') 
			$edtLnk = str_replace('ANCHORLINK', '<a href="'.$BASE_URL.$BACKEND_FOLDER.'page.php?id='.$row->PageId.'&type=1&frmId=269&fTypeId=21" target="blank">Edit Link</a>', $EDIT_TXT);
		
		if($footerNo <= 5){
			$strFtrLnks .= "<li $edtLnk><a href='$lnk'><i class='icon '></i>".$row->LinkTitle."</a></li>";
		}
		else{
			$strFtrLnks2 .= "<li $edtLnk><a href='$lnk'><i class='icon '></i>".$row->LinkTitle."</a></li>";
		}
		
		$footerNo++;
	}
	$i++;
}
include 'setcurrency.php';
?>