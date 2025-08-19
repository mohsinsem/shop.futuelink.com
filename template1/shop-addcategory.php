<? include "template$THEME/shop-header-client.php"; ?>
<link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>assets/plugins/bootstrap-switch/static/stylesheets/bootstrap-switch.css"/>

<style>
	
	.switch {
	  position: relative;
	  display: inline-block;
	  width: 62px;
	  height: 20px;
	}

	.switch input {display:none;}

	.slider {
	  position: absolute;
	  cursor: pointer;
	  top: 0;
	  left: 0;
	  right: 0;
	  bottom: 0;
	  background-color: #7676769e;
	  -webkit-transition: .4s;
	  transition: .4s;
	}

	.slider:before {
	  position: absolute;
	  content: "";
	  height: 12px;
		width: 12px;
		left: 5px;
		bottom: 4px;
	  background-color: white;
	  -webkit-transition: .4s;
	  transition: .4s;
	}

	input:checked + .slider {
	  background-color: #2ab934;
	}

	input:focus + .slider {
	  box-shadow: 0 0 1px #2196F3;
	}

	input:checked + .slider:before {
	  -webkit-transform: translateX(40px);
	  -ms-transform: translateX(40px);
	  transform: translateX(40px);
	}

	/*------ ADDED CSS ---------*/
	.on
	{
	  display: none;
	}

	.on, .off
	{
	  color: white;
	  position: absolute;
	  transform: translate(-50%,-50%);
	  top: 50%;
	  left: 50%;
	  font-size: 10px;
	  font-family: Verdana, sans-serif;
	  font-weight: 700;
	}

	input:checked+ .slider .on
	{display: block;}

	input:checked + .slider .off
	{display: none;}
</style>
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
		<div class="mb-4">
		
		<div class="row">
			<div class="col-lg-12">
				<h2 class="text-black font-w600 mb-0">Add Store Category</h2>
				<div class="card">
					<div class="card-header">
						<div class="basic-form">
							<!-- Nav tabs -->
							<div class="custom-tab-1">
							<ul class="nav nav-tabs">
								<li class="nav-item">
									<a class="nav-link active" data-bs-toggle="tab" href="#service"><i class="la la-home me-2"></i> Categories </a>
								</li>
								
								<? //if($id > 0) { ?>
									<!--
									<li class="nav-item">
										<a class="nav-link" data-bs-toggle="tab" href="#fields"><i class="la la-user me-2"></i> Fields</a>
									</li>
									
									<li class="nav-item">
										<a class="nav-link" data-bs-toggle="tab" href="#seo"><i class="la la-tags me-2"></i> &nbsp SEO Stuff</a>
									</li>
									-->
								<? //} ?>
								
							</ul>
								
						<?
						if ($message != '')
							echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div>';
						if(trim($errorMsg) != '')
							echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Errors!</strong> '.$errorMsg.'</div>';
						?>
					</div>
							<div class="card-body" style=" padding: 5px; ">
								
								<div class="tab-content">
									<div class="tab-pane fade show active" id="service" role="tabpanel">
										<div class="">
											<form id="" action="<? echo $BASE_URL; ?>shop-addcategory.php<? echo ($id ? '?id='.$id : ''); ?>" method="post" enctype="multipart/form-data" >
											
												<div class="col-md-12 mb-3">
													<div class="row">
														<label class="col-sm-2 col-form-label col-form-label-md">Title*</label>
														<div class="col-sm-6">
															<input type="text" class="form-control form-control-md"  placeholder="Enter Title" name="txtTitle" id="txtTitle" value="<? echo($catTitle);?>" required>
														</div>
													</div>
												</div>
												
												<div class="col-md-12 mb-3">
													<div class="row">
														<label class="col-sm-2 col-form-label col-form-label-md">Status </label>
														<div class="col-sm-6">
															<label class="switch">
															 <input type="checkbox" id="togBtn" class="togBtn swtichCheckbox" name="statusCat"  <? echo ($statusCat == 1 ? '' : 'checked'); ?> >
															 <div class="slider round">
															  <!--ADDED HTML -->
															  <span class="on">ON</span>
															  <span class="off">OFF</span>
															  <!--END-->
															 </div>
															</label>
														</div>
													</div>
												</div>
												
												<div class="col-md-12 mb-3">
													<div class="row">
														<label class="col-sm-2 col-form-label col-form-label-md"></label>
														<div class="col-sm-10">
															<div class="input-group">
																<button type="submit" class="btn btn-primary btn-lg" name="btnSaveService" style=" margin-top: 25px; width: 160px;">Save</button>
															</div>
														</div>
													</div>
												</div>
												
											</form>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<? include "template$THEME/shop-footer-client.php"; ?>
<script src="<? echo $BASE_URL;?>assets/plugins/bootstrap-switch/static/js/bootstrap-switch.js"></script>
