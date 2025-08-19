$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtUName").val()=='')
			errors += "- "+BE_13+"<br />";
		if ($("#txtUName").val()!='')
		{
			if (!isValidEmail($("#txtUName").val()))
				errors += "- "+BE_191+"<br />";
		}
		if ($("#id").val() == 0)
		{
			if ($("#txtPass").val()=='')
				errors += "- "+BE_14+"<br>";
			if ($("#txtPass").val().length < 8)
				errors += "- "+BE_195+"<br>";
			if ($("#txtCPass").val()=='')
				errors += "- "+BE_15+"<br>";
			if ($("#txtCPass").val().length < 8)
				errors += "- "+BE_196+"<br>";
			if ($("#txtPass").val() != $("#txtCPass").val())
				errors += "- "+BE_16+"<br>";
		}
		else
		{
			if ($("#txtPass").val()!='')
			{
				if ($("#txtPass").val().length < 8)
					errors += "- "+BE_195+"<br>";
				if ($("#txtCPass").val()=='')
					errors += "- "+BE_15+"<br>";
				if ($("#txtCPass").val().length < 8)
					errors += "- "+BE_196+"<br>";
				if ($("#txtPass").val() != $("#txtCPass").val())
					errors += "- "+BE_16+"<br>";
			}
		}
		if ($("#txtFName").val()=='')
			errors += "- "+BE_17+"<br />";
		if ($("#txtLName").val()=='')
			errors += "- "+BE_18+"<br />";
		if ($("#txtPhone").val()=='')
			errors += "- "+BE_19+"<br />";
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#chkDisable").click(function(){
		if(document.getElementById('chkDisable').checked)
		{
			$('#dvReason').show();
		}
		else
			$('#dvReason').hide();
	});
	$("#frm").submit(function(){
		return validate();
	});
	$("#btnEnDis").click(function(){
		$('#statusULdr').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});

		$.post("include/ajax/modules/ajxuser.php", 
		   {
			   uStatus:$('#hdUStatus').val(), 
			   purpose:'updStatus',
			   id:$('#id').val()
		   },
			function(response){
				if(response)
				{
					showStickyErrorToast(response, '', 'success');
					if($('#hdUStatus').val() == '1')
					{
						$('#fntStatus').html('Disable');
						$('#hdUStatus').val('0');
					}
					else if($('#hdUStatus').val() == '0')
					{
						$('#fntStatus').html('Enable');
						$('#hdUStatus').val('1');
					}
				}
			});	
	});
	
	$("#currencyId").change(function()
	{
		$("#hdCurrency").val($("#currencyId option:selected").text());
	});
	$("#pStatusId").change(function()
	{
		if($("#pStatusId").val() == '2')
			$("#scPMethod").show();		
		else
			$("#scPMethod").hide();
	});
	
});