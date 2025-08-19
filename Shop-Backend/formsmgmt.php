<?
$fTypeId = isset($_REQUEST['fTypeId']) ? $_REQUEST['fTypeId'] : 0;
$frmId = isset($_REQUEST['frmId']) ? $_REQUEST['frmId'] : 0;
//============================================= ADMIN FORMS ================================================//
$strAndAdminForms = '';
$showTicketInHdr = false;
$showSettingsInHdr = false;
$showDashboard = false;
$ARR_ADMIN_FORMS = array();

if($_SESSION['IsAdmin'] == '1')
{
	$rsAdminForms = $objDBCD14->query("SELECT A.FormTypeId, FormType, HiddenForm, A.FormId, Form, FormURL, IsNew, Class, InHeader FROM tbl_gf_forms A, tbl_gf_form_type B 
		WHERE A.FormTypeId = B.FormTypeId  AND A.Status = 0 ORDER BY FTOrderBy, FormId");
}
else
{
	$rsAdminForms = $objDBCD14->query("SELECT A.FormTypeId, HiddenForm, FormType, A.FormId, Form, FormURL, IsNew, Class, InHeader FROM tbl_gf_forms A, tbl_gf_form_type B,
	tbl_gf_roles_forms C WHERE A.FormTypeId = B.FormTypeId AND A.FormId = C.FormId AND RoleId = '".$_SESSION['AdminRoleId']."'  AND A.Status = 0 ORDER BY FTOrderBy, FormId");
}

$totalAssignedForms = $objDBCD14->numRows($rsAdminForms);
if($totalAssignedForms > 0)
{
	$prevFTypeId = 0;
	$strLeftMenu = '';
	$prevH_FTypeId = 0;
	$strTopMenu = '';
	while($row = $objDBCD14->fetchNextObject($rsAdminForms))
	{
		$arrForm = explode('?', $row->FormURL);
		if(isset($arrForm[0] )&& $arrForm[0] != '')
			$ARR_ADMIN_FORMS[$row->FormId] = $arrForm[0];
		if($row->FormTypeId == '1')
			$showDashboard = true;
		if($row->FormTypeId == '12')
			$showTicketInHdr = true;
		if($row->FormTypeId == '13')
			$showSettingsInHdr = true;
		if(InStr($row->FormURL, '?'))
			$formURL = $row->FormURL.'&frmId='.$row->FormId.'&fTypeId='.$row->FormTypeId;
		else
			$formURL = $row->FormURL.'?frmId='.$row->FormId.'&fTypeId='.$row->FormTypeId;
			
		if($row->FormTypeId != '1' && $row->HiddenForm == '0')
		{
			if($row->InHeader == '0')
			{
				if($prevFTypeId > 0)
				{
					if($row->FormTypeId != $prevFTypeId)
					{
						$class = '';
						if($fTypeId == $row->FormTypeId) 
							$class = 'active';
						$strLeftMenu .= '</ul></li>';
						$strLeftMenu .= '<li class="'.$class.'">
										<a href="javascript:;">
											<i class="fa '.$row->Class.'"></i>
											<span class="title">'.stripslashes($row->FormType).'</span>
											<span class="arrow "></span>
										</a>
										<ul class="sub-menu">';
					}
				}
				else
				{
					$class = '';
					if($fTypeId == $row->FormTypeId) 
						$class = 'active';
					$strLeftMenu .= '<li class="'.$class.'">
									<a href="javascript:;">
										<i class="fa '.$row->Class.'"></i>
										<span class="title">'.stripslashes($row->FormType).'</span>
										<span class="arrow "></span>
									</a>
									<ul class="sub-menu">';
				}
				$prevFTypeId = $row->FormTypeId;
				$liClass = '';
				if($frmId == $row->FormId)
					$liClass = 'active';
				$strLeftMenu .=	'<li class="'.$liClass.'">
								<a href="'.$formURL.'" >';
				if($row->IsNew)
				{
					$strLeftMenu .=	'<span class="badge badge-roundless badge-warning">new</span>';
				}
				$strLeftMenu .=	stripslashes($row->Form) . ($row->FormId == 259 ? productsCount('new' , $objDBCD14) : '') .'</a></li>';
			}
			else if($row->InHeader == '1' && $row->HiddenForm == '0')
			{
				if($prevH_FTypeId > 0)
				{
					if($row->FormTypeId != $prevH_FTypeId)
					{
						$class = '';
						$strTopMenu .= '</ul></li>';
						$strTopMenu .= '<li>
											<a data-toggle="dropdown" data-hover="dropdown" data-close-others="true" class="dropdown-toggle" href="javascript:;">
											<span class="selected"></span>'.stripslashes($row->FormType).' <i class="fa fa-angle-down"></i></a><ul class="dropdown-menu">';
					}
				}
				else
				{
					$class = '';
					$strTopMenu .= '<li>
										<a data-toggle="dropdown" data-hover="dropdown" data-close-others="true" class="dropdown-toggle" href="javascript:;">
										<span class="selected"></span>'.stripslashes($row->FormType).' <i class="fa fa-angle-down"></i></a><ul class="dropdown-menu">';
				}
				$prevH_FTypeId = $row->FormTypeId;
				$liClass = '';
				if($CURRENT_PAGE == 'category.php')
					$liClass = 'active';
				$strTopMenu .=	'<li style="width:240px;"><a href="'.$formURL.'">';
				if($row->IsNew)
				{
					$strTopMenu .=	'<span class="badge badge-roundless badge-warning">new</span>';
				}
				$strTopMenu .=	stripslashes($row->Form).'</a></li>';			
			}
		}
	}
	$strLeftMenu .= '</ul></li>';
	$strTopMenu .= '</ul></li>';
}
//============================================= ADMIN FORMS ================================================//


/* echo "<pre>";
print_r($ARR_ADMIN_FORMS);
exit; */

//============================================= IF FORM NOT ALLOWED ================================================//
if($_SESSION['IsAdmin'] != '1')
{
	if($CURRENT_PAGE != 'error.php' && $CURRENT_PAGE != 'dashboard.php'  && $CURRENT_PAGE != 'brands.php'  && $CURRENT_PAGE != 'brand.php'  && $CURRENT_PAGE != 'department.php' && $CURRENT_PAGE != 'ticket.php' 
			&& $CURRENT_PAGE != 'lookuplist.php' && $CURRENT_PAGE != 'onlinecustomers.php'  && $CURRENT_PAGE != 'eorder_service_process.php'  && $CURRENT_PAGE != 'eorder_service_history.php' && $_SESSION['PMNT_WB_BckId'] != '1' && $_SESSION['AdminRoleId']!='1')
	{
		if (!in_array($CURRENT_PAGE, $ARR_ADMIN_FORMS))
		{
			echo "<script>window.location = 'error.php'</script>";
		}
	}
}
//============================================= IF FORM NOT ALLOWED ================================================//
?>