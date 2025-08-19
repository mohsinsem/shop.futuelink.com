<footer id="footer">
    <div class="container">
        <div class="row">
            <div class="footer-ribbon">
                <span>Get in Touch</span>
            </div>
            <div class="col-md-3" <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a style="color:#000;" href="'.$BASE_URL.$BACKEND_FOLDER.'page.php?id=25&frmId=44&fTypeId=8" target="blank">Edit Text</a>', $EDIT_TXT); ?>>
                <div class="newsletter">
                    <h4><? echo $title25; ?></h4>
                    <? echo $text25; ?>
                    <? if($FLAG_COUNTER_CODE != '') { ?>
                        <div <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a style="color:#000;" href="'.$BASE_URL.$BACKEND_FOLDER.'flagcounter.php?frmId=74&fTypeId=14" target="blank">Edit Flag Counter</a>', $EDIT_TXT); ?>>
    						<? echo $FLAG_COUNTER_CODE; ?>
                      	</div>
                    <? } ?>
				</div>
            </div>
            <div class="col-md-3">
                <h4>Main Pages</h4>
                <ul class="features">
                    <? echo $strFtrLnks; ?>
                </ul>
            </div>
            <div class="col-md-3">
                <div class="contact-details" <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a style="color:#000;" href="'.$BASE_URL.$BACKEND_FOLDER.'settings.php?frmId=57&fTypeId=13" target="blank">Edit Details</a>', $EDIT_TXT); ?>>
                    <h4>Contact Us</h4>
                    <ul class="contact">
                        <li><p><i class="fa fa-map-marker"></i> <strong>Address:</strong> <? echo $SITE_ADDRESS; ?></p></li>
                        <li><p><i class="fa fa-volume-control-phone"></i> <strong>Phone:</strong> <? echo $PHONE; ?></p></li>
                        <li><p><i class="fa fa-envelope"></i> <strong>E-Mail:</strong> <a href="mailto:<? echo $EMAIL; ?>"><? echo $EMAIL; ?></a></p></li>
                    </ul>
                    <ul class="social-icons" <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a style="color:#000;" href="'.$BASE_URL.$BACKEND_FOLDER.'socialmedialinks.php?frmId=43&fTypeId=8" target="blank">Edit Social Media Links</a>', $EDIT_TXT); ?>>
                        <li><i class="fa fa-group"></i> <strong>&nbsp;&nbsp;Follow Us:</strong>&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <? echo $strSocialMedia; ?>
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="newsletter">
                    <h4>Be the First to Know</h4>
                    <p class="newsletter-info">Get all the latest information on Products,<br> Sales and Offers. Sign up for newsletter today.</p>
                    <div class="alert alert-success" style="display:none;" id="newsletterSuccess"></div>
                    <div class="alert alert-danger" style="display:none;" id="newsletterError"></div>
                    <p>Enter your e-mail Address:</p>
                    <img style="display:none;" id="fLdrNL" src="<? echo $BASE_URL;?>assets/img/loading.gif" border="0" alt="Please wait..." />
                    <form id="fNL">
                        <div class="input-group">
                            <input class="form-control" maxlength="50" placeholder="Email Address" name="txtNLEmail" id="txtNLEmail" type="text" required="required" />
                            <span class="input-group-btn">
                                <input type="hidden" name="baseURL" id="baseURL" value="<? echo $purifier->purify($BASE_URL);?>" />
                                <input type="hidden" name="nlType" id="nlType" value="0" />
                                <button class="btn btn-primary" type="button" id="btnFNL">Submit</button>
                            </span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-5" <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a style="color:#000;" href="'.$BASE_URL.$BACKEND_FOLDER.'lookuplist.php?iFrm=4&frmId=47&fTypeId=8" target="blank">Edit Copyright Text</a>', $EDIT_TXT); ?>>
                    <p><? echo $COPY_RIGHTS; ?></p>
                </div>

                <div class="col-md-7">
                    <nav id="sub-menu">
                        <ul>
							<!--<img src="<?php echo $BASE_URL; ?>template1/img/payments.png" />-->
                            <? if($BRANDING_NAME != '') { ?>
                            <li>Powered By <a href="<? echo $BRANDING_URL; ?>" target="_blank"><? echo $BRANDING_NAME; ?></a></li>
                            <? } ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</footer>
</div>
<!-- Vendor -->
<script src="<?php echo $BASE_URL; ?>template1/vendor/jquery.appear/jquery.appear.min.js"></script>
<script src="<?php echo $BASE_URL; ?>template1/vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo $BASE_URL; ?>template1/vendor/isotope/jquery.isotope.min.js"></script>
<script src="<?php echo $BASE_URL; ?>template1/vendor/owl.carousel/owl.carousel.min.js"></script>

<!-- Theme Base, Components and Settings -->
<script src="<?php echo $BASE_URL; ?>template1/js/theme.js"></script>

<!-- Current Page Vendor and Views -->
<script src="<?php echo $BASE_URL; ?>template1/vendor/rs-plugin/js/jquery.themepunch.tools.min.js"></script>
<script src="<?php echo $BASE_URL; ?>template1/vendor/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>
<!-- Theme Custom -->

<!-- Theme Initialization Files -->
<script src="<? echo $BASE_URL;?>include/js/functions.js?v=<?= filemtime('include/js/functions.js'); ?>"></script>
<script src="<? echo $BASE_URL;?>include/js/modules/newsletter.js"></script>
<script>
	
    var originalLeave = $.fn.popover.Constructor.prototype.leave;
    $.fn.popover.Constructor.prototype.leave = function (obj) {
        var self = obj instanceof this.constructor ?
                obj : $(obj.currentTarget)[this.type](this.getDelegateOptions()).data('bs.' + this.type)
        var container, timeout;

        originalLeave.call(this, obj);

        if (obj.currentTarget) {
            container = $(obj.currentTarget).siblings('.popover')
            timeout = self.timeout;
            container.one('mouseenter', function () {
                //We entered the actual popover – call off the dogs
                clearTimeout(timeout);
                //Let's monitor popover content instead
                container.one('mouseleave', function () {
                    $.fn.popover.Constructor.prototype.leave.call(self, self);
                });
            })
        }
    };
    $('body').popover({selector: '[data-popover]', trigger: 'click hover', placement: 'auto', delay: {show: 50, hide: 400}});
</script>
<script src="<?php echo $BASE_URL; ?>template1/js/theme.init.js"></script>
</body>
</html>