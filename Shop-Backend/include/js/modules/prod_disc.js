$(document).ready(function()
{
	$("#btnAdd").click(function(){
		$('#trNR').hide();
        $("#tblDisc").append($("#newRow").val());
	});
	$("#tblDisc").on('click','.remCF',function(){
        $(this).parent().parent().remove();
    });
	function getValues(ctrlName, type)
	{
		
		return $(type+"[name='"+ctrlName+"']").map(function(){return $(this).val();}).get();
	}
});