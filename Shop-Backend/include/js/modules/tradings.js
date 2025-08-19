// When the document is ready set up our sortable with it's inherant function(s)
$(document).ready(function() {
var HW = $('#hw').val();
var fs = $('#fs').val();
$("#sortableLst").sortable({
	update : function () {
	var order = $('#sortableLst').sortable('serialize');
	$("#dvMsg").show();
	$("#dvMsg").load("include/ajax/modules/process-sortable.php?hw="+HW+"&fs="+fs+"&"+order+"&i="+13);
	}
});
});

$("#category").change(function () {
	var category = this.value;
	var newUrl = urlAjax.replace('category_id', category);
	$(location).attr('href',newUrl+'&frmId=353&fTypeId=14');
});