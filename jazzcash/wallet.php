<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>


<div class="container">
  
        
<img src="img/logo_JazzCash.png" alt="Loading..." />
  <div class="panel panel-default">
    <div class="panel-heading">JazzCash Wallet Transaction</div>
    <div class="panel-body">

        <form action="" method="post">
            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="text" class="form-control" id="amount" value="30" name="amount" aria-describedby="emailHelp" placeholder="Enter amount">
            </div>
            <div class="form-group">
                <label for="mobile">Mobile #</label>
                <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile #" value="03123456789">
            </div>

            
            <div class="form-group">
                <label for="cnic">CNIC # (Last 6 digits)</label>
                <input type="text" class="form-control" id="cnic" name="cnic" placeholder="Enter CNIC #" value="345678">
            </div>
            
            <button type="button" id="getDataBtn" class="btn btn-primary">Submit</button>
        </form>

                <!-- Loader (Initially Hidden) -->
        <div id="loader" style="display:none;">
            <img src="https://shopvseven.futuelink.com/img/preview2.gif" alt="Loading..." style="width: 60px; margin-top: 10px;" />
            <p>Please wait, your request has been processing.</p>
        </div>


    </div>
  </div>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#getDataBtn').click(function() {
        // Show the loader before making the AJAX request
        $('#loader').show();
        $(this).prop('disabled', true);
        // Perform the AJAX request
        $.ajax({
            url: 'ajax/walletTransaction.php',  // Replace with your URL
            method: 'POST',                // Or POST, depending on your needs
            dataType: 'json',
            data: {
                amount: $('#amount').val(),
                cnic:  $('#cnic').val(),
                mobile:  $('#mobile').val()
            },
            success: function(response) {
                // Process the response and display it
                alert(response.msg);
            },
            error: function(xhr, status, error) {
                alert(response.msg);
            },
            complete: function() {
                // Hide the loader when the request is complete (success or error)
                $('#loader').hide();
                $('#getDataBtn').prop('disabled', false);
            }
        });
    });
});
</script>

</body>
</html>