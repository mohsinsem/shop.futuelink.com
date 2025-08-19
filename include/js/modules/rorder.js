$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtIMEI").val()=='')
			errors += "- "+LBL_4+"<br />";
		if (!isDigit($("#txtIMEI").val()))
			errors += "- "+LBL_18+"<br />";
		if ($("#txtIMEI").val() != '')
		{
			if ($("#txtIMEI").val().length < 15)
				errors += "- "+LBL_19+"<br />";
		}
		if ($("#txtEmail").val()=='')
			errors += "- "+LBL_2+"<br />";
		if(document.getElementById('txtFName'))
		{
			if ($("#txtFName").val()=='')
				errors += "- "+LBL_12+"<br>";
		}
		if(document.getElementById('txtLName'))
		{
			if ($("#txtLName").val()=='')
				errors += "- "+LBL_13+"<br>";
		}
		if(document.getElementById('txtName'))
		{
			if ($("#txtName").val()=='')
				errors += "- Please Enter Name<br>";
		}
		if (errors=='')
			return true;
		else
		{
			$("#errors_div").html("<b>"+ERR+"</b>"+errors);
			$("#errors_div").fadeIn("slow");
			return false;
		}
	}
	$("#nId").change(function()
	{
		document.getElementById('cldFrm').value = '1';
		document.getElementById('contactform').submit();
	});
	$("#contactform").submit(function()
	{
		document.getElementById('cldFrm').value = '2';
		return validate();
	});
});