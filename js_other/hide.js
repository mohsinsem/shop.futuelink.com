// JavaScript Document
function hideNews(id){
    if(confirm('Are you sure want to remove Announcement?'))
    {
    $.post('includes/hideAnnounce.php',{qid: id}, function (data, textStatus) {
       
    });
    }    
}