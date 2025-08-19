
<div class="">
	<div class="card" style=" margin: 0 auto; ">
		<div class="card-body">
			<div class="basic-form">
				<form id="create_store_service" action="<? echo $BASE_URL; ?>shop-rtladd.php<? echo ($id ? '?id='.$id : ''); ?>" method="post" enctype="multipart/form-data" >
					<div class="row">
						<div class="col-md-6 mb-3">
							<div class="row">
								<label class="col-sm-4 col-form-label col-form-label-md"> Service Type*</label>
								<div class="col-sm-8">
									<label class="radio-inline">
										<input type="radio" name="serviceType" value="1" <?php echo ($serviceType == 1 ? 'checked' : ''); ?>> Digital Service
									</label>
									
									<label class="radio-inline ml-4">
										<input type="radio" name="serviceType" value="2" <?php echo ($serviceType == 2 ? 'checked' : ''); ?>> Physical Service
									</label>
									
									
									<div id="fieldToToggle" style="display: none; width: 100%;">
										
										<div class="col-sm-12 pl-0 ml-0">
											<span class="help-block d-block mb-2 mt-3">Please choose shipping type.</span>
											
											<label class="radio-inline">
												<input type="radio" name="shpType" value="1" <?php echo ($shpType == 1 ? 'checked' : ''); ?>> Flat Price <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Go to store shipping methods to set or change the flat price."></i>
											</label>
											
											<label class="radio-inline ml-4">
												<input type="radio" name="shpType" value="2" <?php echo ($shpType == 2 ? 'checked' : ''); ?>> On Weight
											</label>

										</div>
										
										<div class="col-sm-12 pl-0 ml-0 weightInfo d-none">
											<input type="text" class="form-control" id="serviceWeight" name="serviceWeight" placeholder="Enter Weight in KG:" value="<? echo $serviceWeight; ?>">

											<span class="help-block">Note: Shipping cost will be dependent on exact weight.</span>
										</div>
									</div>
									
								</div>
							</div>
						</div>
						
						<div class="col-md-6 mb-3">
							
						</div>
						
						<div class="col-md-6 mb-3">
							<div class="row">

								<label class="col-sm-4 col-form-label col-form-label-md">Category*</label>
								<div class="col-sm-8">
									<select class="multi-select-placeholder loadBrands" id="category" name="categories[]" required>
										 <option value="">Select Category</option>
										 <? FillSelectedList("SELECT CategoryId AS Id, Category AS Value FROM tbl_gf_category WHERE DisableCategory = 0 ORDER BY OrderBy, Category", 
										"SELECT CategoryId AS Id FROM tbl_gf_store_services_cat WHERE StoreServiceId = '$id'", 'CategoryId', $objDBCD14); ?>
									</select>
								</div>
								
							</div>
						</div>
						<div class="col-md-6 mb-3">
							<div class="row">
								<label class="col-sm-3 col-form-label col-form-label-md">Brand</label>
								<div class="col-sm-9">
									<select class="multi-select-placeholder" id="brand" name="brandId">
										 
									</select>
								</div>
								
							</div>
						</div>
						<div class="col-md-6 mb-3">
							<div class="row">
								<label class="col-sm-4 col-form-label col-form-label-md">Title*</label>
								<div class="col-sm-8">
									
									<input type="hidden" id="id" name="id" value="<? echo($id); ?>">
									<input type="hidden" id="existingImage" name="existingImage" value="<? echo $existingImage; ?>">
	
									<input type="text" class="form-control form-control-md"  placeholder="Enter Title" name="txtTitle" id="txtTitle" value="<? echo($productTitle);?>" required>
								</div>
							</div>
						</div>
						<div class="col-md-6 mb-3">
							<div class="row">
								<label class="col-sm-3 col-form-label col-form-label-md">Delivery Time*</label>
								<div class="col-sm-9">
									<input type="text" class="form-control form-control-md"  placeholder="Enter Delivery Time" name="txtDeliveryTime" id="txtDeliveryTime" value="<? echo($delTime);?>" required>
								</div>
							</div>
						</div>
						<div class="col-md-6 mb-3">
							<div class="row">
								<label class="col-sm-4 col-form-label col-form-label-md">Cost Price*</label>
								<div class="col-sm-8">
									<input type="text" class="form-control form-control-md"  placeholder="Enter Cost Price" name="txtCostPrice" id="txtCostPrice" value="<? echo($costPrice);?>" required>
								</div>
							</div>
						</div>
						
						<div class="col-md-6 mb-3">
							<div class="row">
								<label class="col-sm-3 col-form-label col-form-label-md">Sale Price*</label>
								<div class="col-sm-9">
									<input type="text" class="form-control form-control-md"  placeholder="Enter Sale Price" name="txtPrice" id="txtPrice" value="<? echo($price);?>" required>
								</div>
							</div>
						</div>
						<div class="col-md-6 mb-3">
							<div class="row">
								<label class="col-sm-4 col-form-label col-form-label-md">Min Quantity</label>
								<div class="col-sm-8">
									<input type="number" class="form-control form-control-md"  placeholder="Enter Min Quantity" name="txtMinQty" id="txtMinQty" value="<? echo($minQty);?>">
								</div>
							</div>
						</div>
						<div class="col-md-6 mb-3">
							<div class="row">
								<label class="col-sm-3 col-form-label col-form-label-md">Max Quantity</label>
								<div class="col-sm-9">
									<input type="number" class="form-control form-control-md"  placeholder="Enter Max Quantity" name="txtMaxQty" id="txtMaxQty" value="<? echo($maxQty);?>">
								</div>
							</div>
						</div>
					</div>
					
					<div class="row">
						<div class="col-md-6 mb-3">
							<div class="row">
								<label class="col-sm-4 col-form-label col-form-label-md">Short Details</label>
								<div class="col-sm-8">
									<textarea class="form-control form-control-md" name="txtDetails" rows="2"><? echo($details);?></textarea>
								</div>
							</div>
						</div>
						
						<div class="col-md-12 mb-3">
							<div class="row">
								<label class="col-sm-2 col-form-label col-form-label-md">Description</label>
								<div class="col-sm-10">
									<textarea class="form-control form-control-md richText" name="txtServDescription" rows="4"><? echo($description);?></textarea>
								</div>
							</div>
						</div>
						
						
							<div class="col-md-12 mb-3">
								<div class="row">
									<label class="col-sm-2 col-form-label col-form-label-md">Picture</label>
									
										<?php if($_SESSION['EUserName'] == 'info@futuelink.com'){ ?>
											<div class="col-sm-4">
												<div class="input-group">
													<div class="form-file">
														<input type="file" name="txtImage" class="form-file-input form-control">
													</div>
												</div>
											</div>
											
										<?php }else{ ?>
										
										<div class="col-sm-8">
											<div class="">
												<div class="form-file">
													<input type="text" class="form-control" name="txtImage" class="form-file-input form-control">
													<span class="help-block text-success"> <strong> Please add url of your image. It should be png or jpg format. <br/> Sample: <a class="help-block text-success" href="https://sample-videos.com/img/Sample-png-image-200kb.png" target="_blank"> https://sample-videos.com/img/Sample-png-image-200kb.png</a> </strong></span>
												</div>
											</div>
										</div>
										
										<?php } ?>
											
											
										<div class="col-sm-2">
											<?
											if($existingImage != '')
												echo '<p align="center" valign="middle"><img width="80" src="'.$BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$existingImage.'" /></p>';
											?>
										</div>
										
									</div>
								</div>
								
								
							</div>
						</div>
						
						<div class="col-md-12 mb-3">
							<div class="row">
								<label class="col-sm-2 col-form-label col-form-label-md">Publish on Main Website</label>
								  <div class="col-sm-10">
									  <div class="checkbox">
										 <input type="checkbox" id="checkbox" name="isShowMAinSiteHome" <? echo ($showSiteHome == 1 ? 'checked' : ''); ?>>
										 <label for="checkbox">
										 <span>Home 
										 <? if($allowFreePublish == 0){ ?>
											(<? echo $rwSettings->SerHomeShowPrice; ?>$)
										 <? } ?>
										 
										 
										 <? if($allowFreePublish == 0){ ?>

											 <span style="color:red; margin-left: 20px; width: 230px; font-weight: 600;">
												(Note: Only <? echo $rwSettings->SerDisableDays; ?> Days)
											 </span>
											 
											 <? }else{ ?>
											 
											  <span style="color:red; margin-left: 5px;  font-weight: 600; text-decoration: line-through;">
												(<? echo $rwSettings->SerHomeShowPrice; ?>$)
											  </span>
											 
											  <span class="alert alert-success" style=" padding: 10px; border-radius: 9px; margin: 0px 50px; width: 425px; font-weight: 600;">
												Note: VIP Marchant Free to Display Product Main Page.
											  </span>
										  
										 <? } ?>
										
										 
										 
										 </span></label>
									  </div>
								  </div>
							</div>	
						</div>	
						
						<div class="col-md-12 mb-3">
							<div class="" style=" background: #fafafb; ">
								<div class="">
									<div class="col-lg-12 text-right">
										<button type="button"  id="addrow" name="btnSave" class="btn btn-primary GreenThemeButton">+ Add</button>
									</div>
									<div class="col-lg-12 form-group">
										<div class="table-responsive">
											<table id="dynamic_field">
												<tr>
													<td>Field Type</td>
													<td>Field Label</td>
													<td>Description</td>
													<td>Action</td>
												</tr>
												<? if($id && $totalrsFields > 0){ 
													$i = 100;
													while($row = $objDBCD14->fetchNextObject($rsFields))
													{
												?>
													<tr style="vertical-align: top;">
														<td class="myselect">
															<select name="fieldType[]" class="form-control" data-placeholder="Select...">
																<option value="" selected>Please Select</option>
																<option value="text" <? echo ($row->FieldType == 'text' ? 'selected' : ''); ?>>Text Box</option>
																<option value="textarea" <? echo ($row->FieldType == 'textarea' ? 'selected' : ''); ?>>Text Area</option>
															</select>

														</td>
														<td>
															<input type="text" class="form-control" placeholder="Enter Field Label" maxlength="100" value="<? echo $row->FieldName; ?>" name="txtFieldName[]" >

														</td>
														<td>
															<textarea class="form-control" rows="2" name="txtDescription[]"><? echo $row->FieldDescription; ?></textarea>
														</td>
														<td>
															<button type="button" name="btnSave[]" id="row<? echo $i; ?>" class="btn btn-delete btn_remove"><i class="fa fa-trash"></i></button>
														</td>
													</tr>
												<? } } ?>
													<tr style="vertical-align: top;">
														<td class="myselect">
															<select name="fieldType[]" class="form-control" data-placeholder="Select...">
																<option value="" selected>Please Select</option>
																<option value="text">Text Box</option>
																<option value="textarea">Text Area</option>
															</select>

														</td>
														<td>
															<input type="text" class="form-control" placeholder="Enter Field Label" maxlength="100" name="txtFieldName[]" >

														</td>
														<td>
															<textarea class="form-control" rows="2" name="txtDescription[]"></textarea>
														</td>
														<td>
														</td>
													</tr>
											</table>
										</div>
									</div>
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
					</div>
				</form>
			</div>
		</div>
	</div>
</div>