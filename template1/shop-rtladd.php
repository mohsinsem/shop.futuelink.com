<? include "template$THEME/shop-header-client.php"; ?>
<link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>assets/plugins/jquery-multi-select/css/multi-select.css"/>
<link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>assets/plugins/richtext/src/richtext.min.css"/>
<style>
	.check-list {
	list-style: none;
	padding: 0;
	margin: 0;
	max-width: 300px;
	}
	.check-list li {
	display: flex;
	align-items: center;
	gap: 5px;
	padding: 4px 12px;
	border-bottom: 1px solid #eee;
	font-size: 15px;
	color: #212121;
	}
	.status {
	width: 20px;
	text-align: center;
	}
	.present .status {
	color: green;
	}
	.missing .status {
	color: #ff2e2ebf;
	}
	.text {
	flex: 1;
	}
	.copy-btn {
	background: none;
	border: none;
	cursor: pointer;
	color: #555;
	font-size: 16px;
	}
	.copy-btn:hover {
	color: #000;
	}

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
	.remove-api-field{
		padding: 1px 5px 0px 6px !important;
		height: 24px;
		width: 24px;
	}
</style>
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
		<div class="row form-head mb-4">
			<div class="col-lg-3">
				<h2 class="text-black font-w600 mb-0">Add Store Service</h2>
			</div>
		
		<div class="col-lg-9">
			<div class="header__news">
				<h5 class="note text-primary">Note: Remaining services to add <? echo $totalservicesAllow; ?></h5>
				</div>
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
									<a href="<? echo $BASE_URL; ?>shop-rtlservices.php" class="btn btn-primary" style="background: #fff; color: #1eaae7;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to services</a>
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
							echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Errors!<br /></strong> '.$errorMsg.'</div>';
						?>
					</div>
							<div class="card-body" style=" padding: 5px; ">
								
								<div class="tab-content">
									<div class="tab-pane fade show active" id="service" role="tabpanel">
										<div class="">
											<? include 'merchant_service_general.php'; ?>
										</div>
									</div>
									<div class="tab-pane fade" id="fields">
										<div class="pt-4">
											<? //include 'merchant_service_fields.php'; ?>
										</div>
									</div>
									
									<div class="tab-pane fade" id="seo">
										<div class="pt-4">
											<? //include 'merchant_service_seo.php'; ?>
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
<script type="text/javascript" src="<? echo $BASE_URL;?>assets/plugins/richtext/src/jquery.richtext.js"></script>
<script type="text/javascript" src="<? echo $BASE_URL;?>assets/plugins/jquery-multi-select/js/jquery.multi-select.js"></script>
<script type="text/javascript" src="<? echo $BASE_URL;?>assets/plugins/jquery-multi-select/js/jquery.quicksearch.js"></script>


<link rel="stylesheet" href="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.css">
<script src="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>

<script>

	$(document).ready(function() {
		$('input[type=radio][name=serviceType]').change(function() {
			
			if (this.value == '2') {
				$('#fieldToToggle').show();
				$('#dvAPI').hide();
				$('#dvAPIService').hide();
			} else {
				$('#fieldToToggle').hide();
				$('#dvAPI').show();
				$('#dvAPIService').show();
			}
		});
		
		$('input[type=radio][name=shpType]').change(function() {
			
			if (this.value == '2') {
				$('.weightInfo').removeClass('d-none');
			} else {
				$('.weightInfo').addClass('d-none');
			}
		});
	});

	<?php if(isset($id) && $serviceType == 2){ ?>
		$('#fieldToToggle').show();
		
	<?php if(isset($id) && $shpType == 2){ ?>
			$('.weightInfo').removeClass('d-none');
	<?php } } ?>	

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
	
	<? if($id && $totalrsFields > 0){ ?>
		var i= <? echo $totalrsFields + 1; ?>;
	<? }else{ ?>
		var i=1;
	<? } ?>

	var field_to_clone = $('#dynamic_field tr').last();
	$('#addrow').click(function(){
		i++;
		var new_field_temp = field_to_clone.clone(true, true);
		 // set id and data-id on new row
		new_field_temp.attr({
			id: 'row_' + i,
			class: 'dynamic-added'
		}).attr('data-id', i);

		new_field_temp.find('.removeInClone').remove();
		new_field_temp.find('td').last().html('<button type="button" name="btnSave[]" id="row`+i+`" class="btn btn-delete btn_remove"><i class="fa fa-trash"></i></button>');
		new_field_temp.find('input:not(:checkbox), select, textarea').val('');
		new_field_temp.find('input:checkbox').prop('checked', false);

		new_field_temp.find('.api-field-wrapper').find('.input-group').remove();
		
		// 🔹 update apiField names dynamically
		new_field_temp.find('[name^="apiField_"]').each(function(){
			$(this).attr('name', 'apiField_' + i + '[]');
		});

		new_field_temp.find('.add-api-field').each(function(){
			$(this).attr('id', i);
		});

		 new_field_temp.find('.add-api-field').each(function() {
			$(this).attr('data-id', i); // e.g. add_api_field_3
		});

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
	
	$('#apiId').change(function(){

		var apiId = $('#apiId').val();
		if(apiId > 0)
		{
			$.ajax({
				type: "POST",
				async: false,
				dataType: "json",
				url: site_url+'include/ajax/modules/get_api_services.php',
				data: {
					apiId: apiId
				},
				success: function(result) {
					$('#apiServiceId').html(result.html);
				}
			});
		}
		else
		{
			$('#apiServiceId').html('<option value="0">Select a Service</option>');			
		}
	});

	$('#apiServiceId').change(function(){

		var apiServiceId = $('#apiServiceId').val();
		var apiId 		 = $('#apiId').val();

		var urlParams = new URLSearchParams(window.location.search);
		var id = urlParams.get('id') ? urlParams.get('id') : 0;
		if(apiServiceId > 0)
		{
			$.ajax({
				type: "POST",
				async: false,
				dataType: "json",
				url: site_url+'include/ajax/modules/get_api_services_fields.php',
				data: {
					apiServiceId: apiServiceId,
					id: id,
					apiId: apiId
				},
				success: function(result) {
					$('#checkList').html(result.html);
				}
			});
		}
		else
		{
			$('#checkList').html('');			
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
 
$(document).on("click", ".add-api-field", function() {
    let wrapper = $(this).closest("td").find(".api-field-wrapper");

	// Get the data-id from parent <tr>
    //let rowId = $(this).closest("tr").data("id");
	// let rowId = $(this).parent().parent().data("id"); 
	let rowId = $(this).attr('data-id');

	//$(this).hide();
	
    // Create a wrapper div for input + remove icon
    let newField = $(`
        <div class="input-group mt-2">
            <input type="text" name="apiField_${rowId}[]" class="form-control" placeholder="Enter API Field">
            <button class="btn btn-outline-danger remove-api-field" type="button">
                <i class="fa fa-times"></i>
            </button>
        </div>
    `);

    wrapper.append(newField);
});

// Remove field on click
$(document).on("click", ".remove-api-field", function() {
    $(this).closest(".input-group").remove();
});

document.addEventListener('click', function(e) {
  const btn = e.target.closest('.copy-btn');
  if (!btn) return; // only run for .copy-btn clicks

  e.preventDefault(); // stop form submission if button is inside form

  // Get value from data-attribute (example: data-copy="something")
  const valueToCopy = btn.getAttribute('data-copy') || btn.dataset.copy;

  //alert(valueToCopy);

  if (!valueToCopy) return;

  // ✅ Copy to clipboard
  navigator.clipboard.writeText(valueToCopy).then(() => {
    // ✅ change icon to checkmark
    const icon = btn.querySelector('i');
    if (icon) {
      //icon.classList.replace('fa-copy', 'fa-check');
      setTimeout(() => {
        //icon.classList.replace('fa-check', 'fa-copy');
      }, 1200);
    }
  }).catch(err => {
    console.error('Failed to copy text:', err);
  });
});

</script>