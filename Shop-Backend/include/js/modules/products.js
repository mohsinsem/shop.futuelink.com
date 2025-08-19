$(document).ready(function() {
$("#sortableLst").sortable({
	update : function () {
	var order = $('#sortableLst').sortable('serialize');
	var cId = $('#categoryId').val();
	$("#dvMsg").show();
	$("#dvMsg").load("include/ajax/modules/process-sortable.php?cId="+cId+"&i=7&"+order);
	}
});
});