<? include "template$THEME/shop-header-client.php"; ?>
<link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>assets/plugins/jquery-multi-select/css/multi-select.css"/>
<link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>assets/plugins/richtext/src/richtext.min.css"/>
<style>
	.checkbox {
		width: 25%;
		margin: 9px auto;
		position: relative;
		display: inline-block;
	}

	.checkbox input[type="checkbox"] {
		width: auto;
		opacity: 0.00000001;
		position: absolute;
		left: 0;
		margin-left: -20px;
	}
	.checkbox label {
		position: relative;
	}
	.checkbox label:before {
		content: '';
		position: absolute;
		left: 0;
		top: 0;
		margin: 4px;
		width: 22px;
		height: 22px;
		transition: transform 0.28s ease;
		border-radius: 3px;
		border: 2px solid #1eaae7;
	}
	.checkbox label:after {
	  content: '';
		display: block;
		width: 10px;
		height: 5px;
		border-bottom: 2px solid #1eaae7;
		border-left: 2px solid #1eaae7;
		-webkit-transform: rotate(-45deg) scale(0);
		transform: rotate(-45deg) scale(0);
		transition: transform ease 0.25s;
		will-change: transform;
		position: absolute;
		top: 12px;
		left: 10px;
	}
	.checkbox input[type="checkbox"]:checked ~ label::before {
		color: #1eaae7;
	}

	.checkbox input[type="checkbox"]:checked ~ label::after {
		-webkit-transform: rotate(-45deg) scale(1);
		transform: rotate(-45deg) scale(1);
	}

	.checkbox label {
		min-height: 34px;
		display: block;
		padding-left: 40px;
		margin-bottom: 0;
		font-weight: normal;
		cursor: pointer;
		vertical-align: sub;
	}
	.checkbox label span {
		position: absolute;
		top: 50%;
		-webkit-transform: translateY(-50%);
		transform: translateY(-50%);
	}
	.checkbox input[type="checkbox"]:focus + label::before {
		outline: 0;
	}
	.filter-option{
		margin-top: 5px;
	}
	
	.btn-delete {
		color: #f44336;
	}
	#addrow{
		margin-right: 10px;
		margin-top: 10px;
	}
	.customBgCss{
		margin: 15px 0px;
		background: #f9f9f9;
		width: 100%;
		display: block;
		padding: 10px 10px 1px 10px;
	}
	.select2-container--default .select2-selection--multiple {
		border: 1px solid #f1f1f1 !important;
		box-shadow: 0px 0px 5px 0px #efefef !important;
		border-radius: 5px !important;
	}
	.select2-container--default .select2-search--inline .select2-search__field{
		padding-left: 10px;
	}
	#fields .select2-selection--multiple{
		opacity: 0;
	}
	.ms-container .ms-list{
		height: 300px;
	}
	.ms-container{
		width: 460px;
	}
	.ms-container .ms-selectable li.ms-elem-selectable, .ms-container .ms-selection li.ms-elem-selection{
		padding: 7px 12px;
	}
	.header__news h5, .header__news p {
		margin-bottom: 0 !important;
	}
	.header__news h5 {
		color: red;
		font-weight: bold;
	}

	.blink-soft {
		animation: blinker 1.5s linear infinite;
	}
	.header__news {
		text-align: center;
		padding: 5px 0;
	}
	.color_change {
		color: #1eaae7;
		font-weight: 500;
	}
	#dynamic_field {
		width: 100%;
	}
	#dynamic_field td {
		padding: 10px;
	}
	.card-header{
		padding: 3px;
	}
	.note{
		float: right;
	}
	.richText .richText-editor ul li{
		list-style: auto !important;
	}
	.richText .richText-editor ol li{
		list-style: disc !important;
	}
	.select2-container--default .select2-selection--single{
		border: 1px solid #aaaaaa4a !important;
	}
	.select2-container--default .select2-selection--single .select2-selection__rendered {
		color: #444;
		line-height: 41px !important;
	}
	.select2-container--default .select2-selection--single .select2-selection__rendered {
		line-height: 40px !important;
		color: #7e7e7e;
		padding-left: 15px;
		min-height: 40px !important;
	}
	.select2-container .select2-selection--single{
		height: 40px !important;
	}
	
</style>
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
		<div class="row form-head mb-4">
			<div class="col-lg-12">
				<h2 class="text-black font-w600 mb-0">Add Store Shipping Methods</h2>
				</div>
			</div>
	
		<div class="row">
			<div class="col-lg-12">
				<div class="card">
					<div class="card-header">
						<div class="basic-form">
							<!-- Nav tabs -->
							<div class="custom-tab-1">
							<ul class="nav nav-tabs">
								<li class="nav-item">
									<a class="nav-link active" data-bs-toggle="tab" href="#service"><i class="la la-home me-2"></i> Service</a>
								</li>
								<li class="float-right" style="  position: absolute; right: 2%; top: 7px;">
									<a href="<? echo $BASE_URL; ?>shop-storeshippings.php" class="btn btn-primary" style="background: #fff; color: #1eaae7;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to shipping methods</a>
								</li>
								
							</ul>
								
						<?
						if ($message != '')
							echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div>';
						if(trim($errorMsg) != '')
							echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Errors!<br /></strong> '.$errorMsg.'</div>';
						?>
					</div>
							<div class="card-body" style=" padding: 20px; ">
								
								<div class="tab-content">
									<div class="tab-pane fade show active" id="service" role="tabpanel">
										<form method="post">
										<div class="row">

											<div class="col-md-6 mb-3">
												<div class="row">
													<label class="col-sm-4 col-form-label col-form-label-md">Shipping Name*</label>
													<div class="col-sm-8">
														<input type="text" class="form-control form-control-md"  placeholder="Enter Shipping Name" name="txtName" id="txtName" value="<? echo($name);?>" required>
													</div>
												</div>
											</div>
											<div class="col-md-6 mb-3"></div>

											<div class="col-md-6 mb-3">
												<div class="row">
													<label class="col-sm-4 col-form-label col-form-label-md">Shipping Fee (USD)*</label>
													<div class="col-sm-8">
														<input type="text" class="form-control form-control-md"  placeholder="Enter Shipping Fee" name="txtPrice" id="txtPrice" value="<? echo($price);?>" required>
														<!--<span class="help-block">Price is for per KG</span> -->
													</div>
												</div>
											</div>
											<div class="col-md-6 mb-3"></div>

											<div class="col-md-6 mb-3">
												<div class="row">
													<label class="col-sm-4 col-form-label col-form-label-md">Status</label>
													<div class="col-sm-8">
														<select class="form-control" id="status" name="status">
															<option value="0">Enable</option>
															<option value="1">Disable</option>
														</select>
													</div>
													
												</div>
											</div>
											<div class="col-md-6 mb-3"></div>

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
										<form>	
											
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

<link rel="stylesheet" href="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.css">
<script src="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>

<script>

	$(document).on('click','#addCategory',function (){	
		swal({
			title: "Add New Category",
			html: '<input type="text" id="category_field" class="swal2-input" name="category">',
			showCancelButton: true,
			confirmButtonColor: "#1FAB45",
			confirmButtonText: "Save",
			cancelButtonText: "Cancel",
			buttonsStyling: true
		}).then(function () {       
			$.ajax({
				type: "POST",
				dataType: "JSON",
				url: "<? echo $BASE_URL; ?>include/ajax/modules/addcategory.php",
				data: { 'category' : $('#category_field').val()},
				cache: false,
				success: function(response) {
					
					if(response.catId > 0){
						
						$('#category').append($('<option>', { value: response.catId , text: response.category }));
						
						setTimeout(function() {
							$('#category').trigger("liszt:updated");
						},300);
						
						swal(
						"Success!",
						"Category has been saved!",
						"success"
						)
					}
					else{
						swal(
						"Error!",
						response.msg,
						"error"
						)
					}
						
				},
				failure: function (response) {
					swal(
					"Error",
					"Oops, category was not saved.", // had a missing comma
					"error"
					)
				}
			});
		});
	});

	$('#my_multi_select1').multiSelect();
	$(document).ready(function() {
		$('.richText').richText({

		  // text formatting
		  bold: true,
		  italic: true,
		  underline: true,

		  // text alignment
		  leftAlign: true,
		  centerAlign: true,
		  rightAlign: true,
		  justify: true,

		  // lists
		  ol: true,
		  ul: true,

		  // title
		  heading: true,

		  // fonts
		  fonts: true,
		  fontList: [
			  "Arial", 
			  "Arial Black", 
			  "Comic Sans MS", 
			  "Courier New", 
			  "Geneva", 
			  "Georgia", 
			  "Helvetica", 
			  "Impact", 
			  "Lucida Console", 
			  "Tahoma", 
			  "Times New Roman",
			  "Verdana"
		  ],
		  fontColor: true,
		  fontSize: true,

		  // uploads
		  imageUpload: false,
		  fileUpload: false,

		  // media
		  videoEmbed: false,

		  // link
		  urls: false,

		  // tables
		  table: true,

		  // code
		  removeStyles: true,
		  code: false,

		  // colors
		  colors: [],

		  // dropdowns
		  fileHTML: '',
		  imageHTML: '',

		  // translations
		  translations: {
			  'title': 'Title',
			  'white': 'White',
			  'black': 'Black',
			  'brown': 'Brown',
			  'beige': 'Beige',
			  'darkBlue': 'Dark Blue',
			  'blue': 'Blue',
			  'lightBlue': 'Light Blue',
			  'darkRed': 'Dark Red',
			  'red': 'Red',
			  'darkGreen': 'Dark Green',
			  'green': 'Green',
			  'purple': 'Purple',
			  'darkTurquois': 'Dark Turquois',
			  'turquois': 'Turquois',
			  'darkOrange': 'Dark Orange',
			  'orange': 'Orange',
			  'yellow': 'Yellow',
			  'imageURL': 'Image URL',
			  'fileURL': 'File URL',
			  'linkText': 'Link text',
			  'url': 'URL',
			  'size': 'Size',
			  'responsive': 'Responsive',
			  'text': 'Text',
			  'openIn': 'Open in',
			  'sameTab': 'Same tab',
			  'newTab': 'New tab',
			  'align': 'Align',
			  'left': 'Left',
			  'center': 'Center',
			  'right': 'Right',
			  'rows': 'Rows',
			  'columns': 'Columns',
			  'add': 'Add',
			  'pleaseEnterURL': 'Please enter an URL',
			  'videoURLnotSupported': 'Video URL not supported',
			  'pleaseSelectImage': 'Please select an image',
			  'pleaseSelectFile': 'Please select a file',
			  'bold': 'Bold',
			  'italic': 'Italic',
			  'underline': 'Underline',
			  'alignLeft': 'Align left',
			  'alignCenter': 'Align centered',
			  'alignRight': 'Align right',
			  'addOrderedList': 'Add ordered list',
			  'addUnorderedList': 'Add unordered list',
			  'addHeading': 'Add Heading/title',
			  'addFont': 'Add font',
			  'addFontColor': 'Add font color',
			  'addFontSize' : 'Add font size',
			  'addImage': 'Add image',
			  'addVideo': 'Add video',
			  'addFile': 'Add file',
			  'addURL': 'Add URL',
			  'addTable': 'Add table',
			  'removeStyles': 'Remove styles',
			  'code': 'Show HTML code',
			  'undo': 'Undo',
			  'redo': 'Redo',
			  'close': 'Close'
		  },
					
		  // privacy
		  youtubeCookies: false,
			
		  // preview
		  preview: false,

		  // placeholder
		  placeholder: '',
		  
		  // developer settings
		  useSingleQuotes: false,
		  height: 0,
		  heightPercentage: 0,
		  adaptiveHeight: false,
		  id: "",
		  class: "",
		  useParagraph: true,
		  maxlength: 0,
		  callback: undefined,
		  useTabForNext: false
		});
	});
	
	var i=1;
	var field_to_clone = $('#dynamic_field tr').last();
	$('#addrow').click(function(){
		i++;
		var new_field_temp = field_to_clone.clone(true, true);
		new_field_temp.attr({
			id: i,
			class: 'dynamic-added'
		});
		new_field_temp.find('.removeInClone').remove();
		new_field_temp.find('td').last().html('<button type="button" name="btnSave[]" id="row`+i+`" class="btn btn-delete btn_remove"><i class="fa fa-trash"></i></button>');
		new_field_temp.find('input:not(:checkbox), select, textarea').val('');
		new_field_temp.find('input:checkbox').prop('checked', false);
		$('#dynamic_field').append(new_field_temp);
	});

	$(document).on('click', '.btn_remove', function(){
		$(this).parents('tr').first().remove();
	});
	
	
	$('#create_store_service').validate({
		ignore: ".ignore",
		rules: {
			"categories[]": {
				required: true
			},
			txtTitle: {
				required: true
			},
			txtPrice: {
				required: true
			}
		},
		messages: {
			"categories[]": {
				required: "<span class='error_msg'>Please select category</span>",
			},
			txtTitle: {
				required: "<span class='error_msg'>Please enter service title</span>"
			},
			txtPrice: "<span class='error_msg'>Please enter price</span>"
		}
	});
	

//alert('<? echo $totalservicesAllow; ?>');
<? 

if($id != 0){ ?>

	var brandIdDb = '<? echo $brandIdDb; ?>';
	var catId = '<? echo $catIdDb; ?>';
	$.ajax({
		type: "POST",
		async: false,
		dataType: "json",
		url: site_url+'include/ajax/modules/get_brands.php',
		data: {
			catId: catId,
			brandId: brandIdDb
		},
		success: function(result) {
			$('#brand').html(result.html);
		}
	});

<? }if($totalservicesAllow <= 0 && $id == 0){ ?>	
	
	swal({
	  title: 'Limit Completed',
	  text: "Limit of product is completed buy Premium to add more product",
	  timer: 4000,
	  type: 'warning',
	  showCancelButton: false,
	  showConfirmButton: false
	}).then(
	  function () {},
	  // handling the promise rejection
	  function (dismiss) {
		if (dismiss === 'timer') {
		  //console.log('I was closed by the timer')
		}
	  }
	)

	
	setTimeout(function(){ 
		window.location.replace("<? echo $BASE_URL.'shop-packages.php?type=store'; ?>");
	}, 4000); 
	
<? } ?>	

$(".multi-select-placeholder").select2({
    placeholder: "Please Select",
    allowClear: true
});
 

</script>