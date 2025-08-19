$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtPrice").val() == '')
			errors += "- Please Enter Price<br />";
		if ($("#txtPrice").val() != '')
		{
			if(!isFloat($("#txtPrice").val()))
				errors += "- Invalid value of Price<br />";
		}
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#btnSave").click(function(){
		if(validate())
		{			
			$('#statusLoader').ajaxStart(function() {
				$(this).show();
			}).ajaxStop(function() {
				$(this).hide();
			});
			var otherCurr = 0;
			var type = 0;
			var pricing = 0;
			if(document.getElementById('chkOtherCurrPrices').checked)
				otherCurr = 1;
			if(document.getElementById('rdPrType1').checked)
				type = 1;
			if(document.getElementById('rdPricing1').checked)
				pricing = 1;
			$.post("include/ajax/modules/ajxpricing.php", 
			   {
				   price:$('#txtPrice').val(), 
				   type:type, 
				   pricing:pricing, 
				   otherCurr:otherCurr, 
				   purpose:'update',
				   categoryId:$('#categoryId').val(), 
				   srvc:$('#srvc').val(), 
				   id:$('#id').val()
			   },
				function(response){
					if(response)
					{
						showStickyErrorToast(response, '', 'success');
					}
				});	
		}
	});
});