<? include "template$THEME/shop-header-client.php";//error_reporting(0);?>

<style>

.font-w500 {

    display: block;

    font-size: 16px !important;

}



.table tbody tr td {

    border-color: #181f395e;

    padding: 7px 9px;

}



.container-fluid,

.card-header,

.card-body {

    padding-top: 2px !important;

}



.card-header {

    margin-bottom: 15px;

}



.fs-34 {

    font-size: 27px !important;

}

</style>

<!--**********************************   Content body start   ***********************************-->

<div class="content-body">

    <!-- row -->

    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-12">

                <div class="">

                    <div class="row">

                        <div class="col-xl-12" style="margin-top: 30px;">

                            <div class="row">

                                <div class="col-xl-12 m-auto">

                                    <div class="card">

                                        <div class="card-body border-bottom">

                                            <div class="card card-body"

                                                style="padding: 20px; margin-top:20px;  margin-bottom : 40px; background: #f1f1f1; ">

                                                <div class="form-row">

                                                    <div class="col-md-12">

                                                        <? 												if($message != '')													echo '<div style="margin: 10px 2px;" class="alert alert-success text-center">'.$message.'</div><br />'; 												if($errorMsgCountry != ''){													echo '<div style="margin: 10px 2px;" class="alert alert-danger text-center">'.$errorMsgCountry.'</div>';													$errorMsg = '';													echo '<script>														setTimeout(function(){ 															$(".alert").fadeOut("slow");														}, 4000);													</script>';												}												?>

                                                        <form method="post" class="form-horizontal"

                                                            action="loginsecurity.php">  <div class="form-group">

                                                                <label style="margin-top: 12px;">Country:*</label>

                                                                <select id="countryId" name="countryId"

                                                                    class="form-control select2">

                                                                    <option value="0" selected="selected">Select

                                                                        Country...</option>

                                                                    <? FillCombo('', 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>

                                                                </select> </div>

                                                            <div class="text-right mt-3">

                                                                <input type="submit" value="Submit"

                                                                    class="btn btn-primary">

                                                            </div>

                                                        </form>

                                                    </div>

                                                </div>

                                                <?                                            if($count != 0)                                            {	                                            ?>

                                                <div class="table-responsive table-hover fs-14"

                                                    style="margin-top: 30px;">

                                                    <table class="table display mb-4 dataTablesCard " id="example5">

                                                        <th width="80%">Country</th>

                                                        <th width="20%"></th>

                                                        <?                                                    if($count != 0)                                                    {                                                        $i = 0;                                                        $i = 0;                                                        while($row = $objDBCD14->fetchNextObject($rsCntrs))                                                        {                                                        ?>

                                                        <tr>

                                                            <td>

                                                                <? echo stripslashes($row->Country);?>

                                                            </td>

                                                            <td class="text-right"><a onclick="return confirm('Are you sure you want to remove this country?')"

                                                                    href="/loginsecurity.php?id=<? echo($row->ISO);?>"

                                                                    data-original-title="Delete this country"

                                                                    data-toggle="tooltip"><img

                                                                        src="images/delete.png" /></a></td>

                                                        </tr>

                                                        <?                                                        }                                                    }                                                    else                                                        echo "<tr><td colspan='2'>$CUST_LBL_10</td></tr>";                                                    ?>

                                                        </tbody>

                                                    </table>

                                                </div>

                                                <? } ?>

                                            </div>

                                        </div>

                                        <div class="card-body border-bottom">
											<? if($googleAuth != 1){ ?>		
													<div class="col-md-12 alert alert-warning text-center">Two-Factor Authentication security app that can protect your accounts. 
													</div>
											<? } ?>
                                            <div class="card card-body"

                                                style="padding: 20px; margin-top:20px;  margin-bottom : 40px; background: #f1f1f1; ">

                                                <div class="form-row">
													
                                                    <div class="col-md-12">

                                                        <? if($messageGoogle != '')													echo '<div style="margin: 10px 2px;" class="alert alert-success text-center">'.$messageGoogle.'</div>';												if($errorMsg != ''){													echo '<div style="margin: 10px 2px;" class="alert alert-danger text-center">'.$errorMsg.'</div>';													$errorMsg = '';													echo '<script>														setTimeout(function(){ 															$(".alert").fadeOut("slow");														}, 4000);													</script>';												}												?>

                                                        <form method="post" class="form-horizontal"

                                                            action="loginsecurity.php"> <input type='hidden'

                                                                name='csrfToken' value='<? echo($_SESSION['

                                                                gsmfsnShop_CSRFToken']) ?>' /> <div

                                                                class="form-group"> <label

                                                                    class="font-weight-normal"

                                                                    style="padding-top:4px;">Google Authenticator &nbsp;

                                                                    <!--													   <span style="color:red; display: block; font-size: 16px;"> (Note: Please scan first then Enter the 6-digit code that you see in the app )</span>													   -->

                                                                </label>

                                                                <div class="onoffswitch"> <input type="checkbox"

                                                                        name="chkGAuth"

                                                                        class="onoffswitch-checkbox chkGAuth"

                                                                        id="myonoffswitch1" tabindex="0" <? echo

                                                                        $gAuth==1 ? 'checked' : '' ;?>> <label

                                                                        class="onoffswitch-label" for="myonoffswitch1">

                                                                        <span class="onoffswitch-inner"></span> <span

                                                                            class="onoffswitch-switch"></span> </label>

                                                                </div>

                                                                <div id="imgGAuth"

                                                                    <?php if ($gAuth == '0') echo 'style="display:none;"'; ?>>

                                                                    <img src='<?php echo $qrCodeUrl; ?>' /> <br />

                                                                    <br />

                                                                    <h2>Set up Authenticator</h2>

                                                                    <p>Enter the 6-digit code that you see in the app

                                                                    </p> <input name="auth_code" id="auth_code"

                                                                        maxlength="6"

                                                                        placeholder="Enter the 6-digit code *" value=""

                                                                        type="text" class="form-control"> <br />

                                                                </div> <input type="hidden" id="gAuthSecret"

                                                                    name="gAuthSecret"

                                                                    value="<?php echo $secretKey; ?>" />

                                                                <div  class="text-right mt-3"> <input type="submit"

                                                                        value="Submit" class="btn btn-primary">

                                                                    <!--																<a href="loginsecurity.php?refresh_token=1" class="btn btn-primary" style=" float: left; margin-left: 10px; ">Refresh Authenticator</a>															-->

                                                                </div>

                                                            </div>

                                                        </form>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!--**********************************   Content body end   ***********************************-->

<? include "template$THEME/shop-footer-client.php";  ?>

<script>

setTimeout(function() {

    $(document).ready(function() {

        if (window.location.href.indexOf('?') > -1) {

            history.pushState('', document.title, window.location.pathname);

        }

    });

}, 2000);

$(".chkGAuth").change(function() {

    if ($(this).prop("checked")) {

        $(this).checked = false;

        $('#imgGAuth').fadeIn();

        $('#auth_code').fadeIn();

    } else {

        $(this).checked = true;

        $('#imgGAuth').fadeOut();

        $('#auth_code').fadeOut();

    }

});

</script>