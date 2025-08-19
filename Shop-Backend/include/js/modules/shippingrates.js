$(document).ready(function()
{
	$("#btnAdd").click(function(){
        $("#tblRates").append('<tr><td><select name="zoneId[]" class="form-control select2me" style="width:150px;">'+$('#hdZones').val()+'</select></td><td><input type="text" class="form-control" style="width:160px;" maxlength="10" name="txtFromWt[]" /></td><td><input type="text" class="form-control" style="width:160px;" maxlength="10" name="txtToWt[]" /></td><td><input class="form-control" style="width:160px;" maxlength="10" type="text" name="txtRate[]" /></td><td style="text-align:center"><a href="javascript:void(0);" class="remCF"><img src="../images/delete.png" /></a></td></tr>');
	});
	$("#tblRates").on('click','.remCF',function(){
        $(this).parent().parent().remove();
    });
	function getValues(ctrlName, type)
	{
		
		return $(type+"[name='"+ctrlName+"']").map(function(){return $(this).val();}).get();
	}
	$("#btnSaveRates").click(function(){
		$('#statusLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		var zoneIds = getValues('zoneId[]', 'select');
		var fromWt = getValues('txtFromWt[]', 'input');
		var toWt = getValues('txtToWt[]', 'input');
		var rates = getValues('txtRate[]', 'input');
		var i;
		var row;
		var errors = '';
		for (i = 0; i < fromWt.length; i++) 
		{
			row = i+1;
			if (Trim(fromWt[i]) == '')
				errors += "- Please enter From Weight in Row "+row+"<br />";
			if (!isFloat(Trim(fromWt[i])))
				errors += "- Please enter valid From Weight in Row "+row+"<br />";
			if (Trim(toWt[i]) == '')
				errors += "- Please enter To Weight in Row "+row+"<br />";
			if (!isFloat(Trim(toWt[i])))
				errors += "- Please enter valid To Weight in Row "+row+"<br />";
			if (Trim(rates[i]) == '')
				errors += "- Please Enter Shipping Rate in Row "+row+"<br />";
			if (!isFloat(Trim(rates[i])))
				errors += "- Please enter valid Shipping Rate in Row "+row+"<br />";
		}
		if (errors != '')
		{
			showStickyErrorToast(errors, 'Errors', 'error');
		}
		else
		{
			$.post("include/ajax/modules/ajxshippingrates.php", 
			   {
				   fromWt:fromWt, 
				   toWt:toWt, 
				   rates:rates, 
				   zoneIds:zoneIds, 
				   purpose:'save',
				   id:$('#id').val()
			   },
				function(response){
					if(response)
					{
						arrResponse = response.split('~');
						showStickyErrorToast(arrResponse[0], '', 'success');
					}
				});	
		}
	});
});