<?
$mn = isset($_REQUEST['mn']) ? $_REQUEST['mn'] : '';
//$iFrm = isset($_REQUEST['iFrm']) ? $_REQUEST['iFrm'] : 0;
$rsTcktStatus = $objDBCD14->query('SELECT TcktStatusId, TcktStatus FROM tbl_gf_tckt_status WHERE DisableTcktStatus = 0 ORDER BY TcktStatusId');
?>
<!-- BEGIN CONTAINER -->
<div class="page-container">
	<!-- BEGIN SIDEBAR -->
	<div class="page-sidebar-wrapper">
		<div class="page-sidebar navbar-collapse collapse">
			<!-- BEGIN SIDEBAR MENU -->
			<form action="advancesearch.php" method="get">
				<div class="input-group">
					<input type="text" class="form-control" placeholder="Search" name="search" id="search" value="<? echo $search; ?>">
					<span class="input-group-btn">
						<button class="btn btn-info btn-lg" type="submit" style=" padding: 5px 13px;  height: 34px;">
							<i class="glyphicon glyphicon-search"></i>
						</button>
					</span>
				</div>
			</form>
			<ul class="page-sidebar-menu">
				<!--
				<li class="sidebar-toggler-wrapper">
					<div class="sidebar-toggler hidden-phone">
					</div>
				</li>
                <li class="sidebar-search-wrapper">
                	&nbsp;<br />
				</li>
				-->
				<li>
					
				</li>
				<li class="start <? if($CURRENT_PAGE == 'dashboard.php') echo 'active'; ?>">
					<a href="dashboard.php?frmId=1">
					<i class="fa fa-home"></i>
					<span class="title">
						<? echo $BE_LBL_301; ?>
					</span>
					<span class="selected">
					</span>
					</a>
				</li>
				<? echo $strLeftMenu; ?>
			</ul>
		</div>
	</div>
	<div class="page-content-wrapper">
		<div class="page-content">
            <? //include 'stylecustomizer.php'; ?>