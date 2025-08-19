$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtLbl").val()=='')
			errors = "-Please enter Field Label<br />";
		if ($("#fieldType").val()=='0')
			errors += "- Please select Field Type";
		if($('#fieldType').val() == 'Text Box')
		{
			if (!isDigit($("#txtMaxLen").val()))
				errors += "- Invalid value of Max Length<br />";
		}
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#fieldType").change(function(){
		if($('#fieldType').val() == 'Text Box')
			$('#dvMaxLen').show();
		else
			$('#dvMaxLen').hide();

		if($('#fieldType').val() == 'Text Box' || $('#fieldType').val() == 'Text Area')
		{
			$('#dvVal').hide();
		}
		else
			$('#dvVal').show();
	});
	$("#btnSave").click(function()
	{
		if(validate())
		{
			saveData(0);
		}
	});
	$("#btnSave1").click(function()
	{
		if(validate())
		{
			saveData(1);
		}
	});
	function saveData(i)
	{
		$('#dvLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxproductfield.php", 
		   {
			   fieldLbl:$('#txtLbl').val(), 
			   fieldType:$('#fieldType').val(), 
			   maxLen:$('#txtMaxLen').val(), 
			   mandatory:$('#fieldMandatory').val(), 
			   purpose:'save',
			   fldId:$('#fldId').val()
		   },
			function(response){
				if(response)
				{
					if(i == '0')
					{
						arrResponse = response.split('~');
						if(arrResponse[1] == 1)
						{
						   $('#txtLbl').val('');
						   $('#fieldType').val('0');
						   $("#txtMaxLen").val('');
						}
						showStickyErrorToast(arrResponse[0], '', 'success');
					}
					if(i == '1')
						window.location.href = 'product.php?id='+$('#id').val()+'&frmId=258&fTypeId=21';
				}
			});			
	}
});