$(document).ready(function()
{
	$("#btnAdd").click(function(){
        $("#tblVals").append('<tr><td><input class="form-control" maxlength="255" type="text" name="txtValue[]" /></td><td style="text-align:center"><a href="javascript:void(0);" class="remCF"><i class="fa fa-trash-o"></i></a></td></tr>');
	});
	$("#tblVals").on('click','.remCF',function(){
        $(this).parent().parent().remove();
    });
	function getValues(ctrlName, type)
	{
		
		return $(type+"[name='"+ctrlName+"']").map(function(){return $(this).val();}).get();
	}
	$("#btnSave").click(function(){
		$('#statusLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		var values = getValues('txtValue[]', 'input');
		var i;
		var row;
		var errors = '';
		for (i = 0; i < values.length; i++) 
		{
			row = i+1;
			if (Trim(values[i]) == '')
				errors += "- Please Enter Value in Row "+row+"<br />";
		}
		if (errors != '')
		{
			showStickyErrorToast(errors, 'Errors', 'error');
		}
		else
		{
			$.post("include/ajax/modules/ajxprodfldvals.php", 
			   {
				   values:values, 
				   purpose:'save',
				   fldId:$('#fldId').val(),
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