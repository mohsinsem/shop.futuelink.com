$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtTitle").val()=='')
			errors += "- Please Enter Product Title<br />";
		if ($("#txtPrice").val()=='')
			errors += "- Please Enter Product Price<br />";
		if (!isFloat($("#txtPrice").val()))
			errors += "- "+BE_87+"<br />";
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	
	$("#frm").submit(function(){
		return validate();
	});

	$("#btnOrderEml").click(function()
	{
		$('#imgEmlLdr').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxprodpromo.php", 
		   {
			   id:$("#id").val(), 
			   email:$("#txtSEmail").val(), 
			   purpose:'eorderemail'
		   },
			function(response){
				if(response)
				{
					showStickyErrorToast(response, '', 'success');
				}
			});	
	});
	
	$(".checkInvByEmpl").click(function()
	{
		$('#imgEmlLdrEmpAjax').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxinvdetails.php", 
		   {
			   id:$("#id").val(),
			   purpose:'check_invoice_details'
		   },
			function(response){
				if(response)
				{
					$('#invModal').modal('show');
					$('#html_inv').html(response);
				}
			});	
	});
	
	$(document).on('click','.assignUrself',function (){
		
		$('#imgEmlLdrEmpAjax').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		
		var id = $("#id").val();
		var purpose = 'assign_urself';
		
		$.ajax
		({ 
			url: "include/ajax/modules/ajxinvdetails.php",
			data: {"id": id, "purpose": purpose},
			type: 'post',
			cache: false,
			success: function(response)
			{
				showStickyErrorToast(response, '', 'success');
				setTimeout(function(){ window.location.reload(); }, 1000);
			}
		});
	});
	
});