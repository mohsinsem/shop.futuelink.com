<?
include "template$THEME/shop-header.php";
//$count = $objDBCD14->numRows($rsMethods);
?>
<div role="main" class="main">
    <section class="page-header mb-lg">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="<? echo $BASE_URL;?>shop">Home</a></li>
                <li class="active">Checkout</li>
            </ul>
        </div>
    </section>        
</div>
<div role="main" class="main shop">
    <div class="container">
		<?
        if ($message != '')
            echo '<div class="row"><div class="col-md-9"><div class="alert alert-success">'.$message;
        if ($paymentMsg != '')
			echo '<br />'.$paymentMsg;
        if ($message != '')
			echo '</div></div>';
        if(trim($errorMsg) != '')
            echo '<div class="row"><div class="col-md-9"><div class="alert alert-danger">'.$errorMsg.'</div></div>';
        ?>
        <? if(isset($_SESSION["CART_PRODUCTS"]) && count($_SESSION["CART_PRODUCTS"]) > 0) { ?>
            <div class="row">
                <form action="<? echo $BASE_URL;?>shop/checkout" id="frm" name="frm" method="post">
                    <div class="col-md-8">
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default" id="dvBilling">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseFour">
                                            Billing Details
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapseFour" class="accordion-body collapse in">
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label>First Name</label>
                                                    <input type="text" class="form-control" id="txtBFName" name="txtBFName" placeholder="Your First Name" />
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Last Name</label>
                                                    <input type="text" class="form-control" name="txtBLName" id="txtBLName" placeholder="Your Last Name" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label>Country </label><br />
                                                    <select name="bCountryId" id="bCountryId" style="width:100%">
	                                                    <option selected="selected" value="">Please Select Country</option>
                                                        <? FillCombo($bCountryId, 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Mobile No.</label>
                                                    <input type="text" class="form-control" name="txtBMobile" id="txtBMobile" placeholder="Your Mobile No. With Complete Country Code" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label>Street Address </label>
                                                    <input type="text" class="form-control" maxlength="255" id="txtBAddress" name="txtBAddress" placeholder="Your Street Address" />
                                                </div>
                                                <div class="col-md-6">
                                                    <label>State</label>
                                                    <input type="text" class="form-control" maxlength="75" id="txtBState" name="txtBState" placeholder="Your State" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label>City </label>
                                                    <input type="text" class="form-control" maxlength="100" name="txtBCity" id="txtBCity" placeholder="Your City" />
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Zip/Postal Code </label>
                                                    <input type="text" class="form-control" maxlength="50" name="txtBZip" id="txtBZip" placeholder="Your Zip/Postal Code" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                                            Shipping Details
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapseOne" class="accordion-body collapse in">
                                	
                                    <div class="ship-list" style="padding-left:15px;">
                                    	<?
										while($rwSA = $objDBCD14->fetchNextObject($rsShippingAddrs))
										{
/*
  `Mobile` varchar(50) default NULL,
*/
											?>
											<div class="radio">
												<label>
													<input type="radio" value="<? echo $rwSA->ShipAddressId;?>" name="rdAddNewShipping" onclick="newShippingAddress('0');" <? if($rwSA->DefaultAddress == '1') echo ' checked="checked"'; ?> />
													<? echo stripslashes($rwSA->FirstName).' '.stripslashes($rwSA->LastName);?><br />
													<? echo stripslashes($rwSA->Address); ?><br />
													<? echo stripslashes($rwSA->State).', '.stripslashes($rwSA->City).', '.stripslashes($rwSA->Zip);?><br />
													<? echo stripslashes($rwSA->Country);?><br />
													<? echo stripslashes($rwSA->Mobile);?>
												</label>
											</div>
										<?
                                        }
										?>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" value="0" name="rdAddNewShipping" onclick="newShippingAddress('1');" <? if($ifShippingAddrs == 0) echo ' checked="checked"'; ?> />
                                                <strong>Add New Shipping Address</strong>
                                            </label>
                                        </div>
                                    </div>
                                    <div style="display:none;" id="dvSMLdr"><img src="<? echo $BASE_URL;?>assets/img/loading.gif" border="0" alt="Please wait..." /></div>
                                    
                                    <div class="panel-body" id="dvNewShipping" <? if($ifShippingAddrs > 0) echo ' style="display:none;"'; ?> >
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label>First Name</label>
                                                    <input type="text" class="form-control" id="txtFName" name="txtFName" placeholder="Your First Name" />
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Last Name</label>
                                                    <input type="text" class="form-control" name="txtLName" id="txtLName" placeholder="Your Last Name" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label>Country </label><br />
                                                    <select name="countryId" id="countryId" style="width:100%" required="required">
	                                                    <option selected="selected" value="">Please Select Country</option>
                                                        <?
                                                        while($row = $objDBCD14->fetchNextObject($rsCountries))
                                                        {
                                                            $selected = '';
                                                            if($row->ISO == $countryISO)
                                                                $selected = 'selected';
                                                        ?>
                                                            <option <? echo $selected; ?> value="<? echo $row->CountryId; ?>"><? echo stripslashes($row->Country); ?></option>
                                                        <?
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Mobile No.</label>
                                                    <input type="text" class="form-control" name="txtMobile" id="txtMobile" placeholder="Your Mobile No. With Complete Country Code" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label>Street Address </label>
                                                    <input type="text" class="form-control" maxlength="255" id="txtAddress" name="txtAddress" placeholder="Your Street Address" />
                                                </div>
                                                <div class="col-md-6">
                                                    <label>State</label>
                                                    <input type="text" class="form-control" maxlength="75" id="txtState" name="txtState" placeholder="Your State" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label>City </label>
                                                    <input type="text" class="form-control" maxlength="100" name="txtCity" id="txtCity" placeholder="Your City" />
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Zip/Postal Code </label>
                                                    <input type="text" class="form-control" maxlength="50" name="txtZip" id="txtZip" placeholder="Your Zip/Postal Code" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">
                                            Cart Review
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapseTwo" class="accordion-body collapse in">
                                    <div class="panel-body">
                                        <table class="shop_table cart">
                                            <thead>
                                                <tr>
                                                    <th class="product-thumbnail">&nbsp;
                                                        
                                                    </th>
                                                    <th class="product-name">
                                                        Product
                                                    </th>
                                                    <th class="product-price">
                                                        Price
                                                    </th>
                                                    <th class="product-quantity">
                                                        Quantity
                                                    </th>
                                                    <th class="product-subtotal">
                                                        Total
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $totalItems = count($_SESSION["CART_PRODUCTS"]);
                                                if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS"]))
                                                {
                                                    $total = 0;
                                                    $cartItems = 0;
                                                    foreach ($_SESSION["CART_PRODUCTS"] as $cartItem)
                                                    {
                                                        $subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);
                                                        $total = ($total + $subtotal);
                                                        $cartItems += $cartItem['productQty'];
														include 'item_options.php';
														if($cartItem['SEOURLName'] != '')
															$prodURL = 'shop/product/'.$cartItem['SEOURLName'];
														else
															$prodURL = "shop-product.php?id=".$cartItem['productId'];
                                                    ?>
                                                        <tr class="cart_table_item">
                                                            <td class="product-thumbnail">
                                                                <a href="<? echo $BASE_URL.$prodURL;?>">
                                                                    <img width="100" height="100" alt="" class="img-responsive" src="<? echo $BASE_URL.$cartItem['productPic'];?>">
                                                                </a>
                                                            </td>
                                                            <td class="product-name">
                                                                <a href="<? echo $BASE_URL.$prodURL;?>"><? echo $cartItem['productName'];?></a>
																<? if ($itemOptions != '') echo '<br />'.$itemOptions; ?>
                                                            </td>
                                                            <td class="product-price">
                                                                <span class="amount"><? echo $_SESSION['CurrencySymbol'].$cartItem['productPrice']; ?></span>
                                                            </td>
                                                            <td class="product-quantity">
                                                                <? echo $cartItem['productQty']; ?>
                                                            </td>
                                                            <td class="product-subtotal">
                                                                <span class="amount"><? echo $_SESSION['CurrencySymbol'].$subtotal;?></span>
                                                            </td>
                                                        </tr>
                                                    <?
                                                    }
                                                }
                                                else
                                                {
                                                    echo '<tr><td colspan="5">No items found in the cart!</td></tr>';	
                                                }
                                                ?>
                                            </tbody>
                                        </table>
        
                                        <hr class="tall">
        
                                        <h4 class="heading-primary">Cart Totals</h4>
                                        <table class="cart-totals">
                                            <tbody>
                                                <tr class="cart-subtotal">
                                                    <th>
                                                        <strong>Cart Subtotal</strong>
                                                    </th>
                                                    <td>
                                                        <strong><span class="amount"><? echo $_SESSION['CurrencySymbol'].roundMe($total);?></span></strong>
                                                    </td>
                                                </tr>
                                                <tr class="shipping">
                                                    <th>
                                                        Shipping
                                                    </th>
                                                    <td id="tdShippingCart">
                                                        -
                                                    </td>
                                                </tr>
                                                <tr class="shipping">
                                                    <th>
                                                        Payment Fee
                                                    </th>
                                                    <td id="tdPFeeCart">
                                                        -
                                                    </td>
                                                </tr>
                                                <tr class="total">
                                                    <th>
                                                        <strong>Order Total</strong>
                                                    </th>
                                                    <td id="tdAmountCart">
                                                        <strong><span class="amount"><? echo $_SESSION['CurrencySymbol'].roundMe($total);?></span></strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
        
                                    </div>
                                </div>
                            </div>
                            
                            
                            <!--
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseThree">
                                            Payment Method
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapseThree" class="accordion-body collapse in">
                                    <div class="panel-body">
										<div class="checkout-payment-method">
											<?
                                            /*$k = 0;
                                            while($row = $objDBCD14->fetchNextObject($rsPMethods))
                                            {
                                                $imgName = 'file.png';
                                                if($row->PayMethodTypeId == '1')
                                                    $imgName = 'paypal.png';
                                                else if($row->PayMethodTypeId == '10')
                                                    $imgName = 'DalPay.png';*/
                                            ?>
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" class="payment-card-check" name="pMethod" value="<? echo $row->PayMethodTypeId.'|'.$row->PaymentMethodId; ?>" <? if($row->PaymentMethodId == 1 || $k == 0) echo 'checked'; ?> />
                                                        <? //echo stripslashes($row->PaymentMethod).' ('.$row->RetailFee.'% fee)'; ?>
                                                    </label>
                                                </div>
                                            <? $k++;
                                            //}
                                            ?>
										</div>
                                    </div>
                                </div>
                            </div>-->
                        </div>
                        <!--
                        <div class="actions-continue">
                            <input type="submit" value="Place Order" name="proceed" class="btn btn-lg btn-primary mt-xl">
                            <input type="hidden" id="hdAmnt" name="hdAmnt" value="<? echo roundMe($total);?>" />
                            <input type="hidden" name="hdCurr" id="hdCurr" value="<? echo $_SESSION['CurrencySymbol']; ?>" />
                        </div>-->
                    </div>
                    <div class="col-md-4">
                        <h3><strong>Shipping Method</strong></h3>
                        <div class="ship-list">
                            <?
                            while($rwS = $objDBCD14->fetchNextObject($rsShippingMethods))
                            { ?>
                                <div class="radio">
                                    <label>
                                        <input type="radio" value="<? echo $rwS->MethodId; ?>" name="shippingMethod" onclick="calculateShipping();" required="required" />
                                        <? echo stripslashes($rwS->Method); ?> (<? echo stripslashes($rwS->DeliveryTime); ?>)
                                    </label>
                                </div>
                            <?
                            }
                            ?>
                        </div>
                        <div style="display:none;" id="dvSMLdr"><img src="<? echo $BASE_URL;?>assets/img/loading.gif" border="0" alt="Please wait..." /></div>
    
                        <table class="cart-totals">
                            <tbody>
                                <tr class="cart-subtotal">
                                    <th>
                                        <strong>Cart Subtotal</strong>
                                    </th>
                                    <td>
                                        <strong><span class="amount"><? echo $_SESSION['CurrencySymbol'].roundMe($total);?></span></strong>
                                    </td>
                                </tr>
                                <tr class="shipping">
                                    <th>
                                        Shipping
                                    </th>
                                    <td id="tdShipping">
                                        -
                                    </td>
                                </tr>
                                <tr class="shipping">
                                    <th>
                                        Payment Fee
                                    </th>
                                    <td id="tdPFee">
                                        -
                                    </td>
                                </tr>
                                <tr class="total">
                                    <th>
                                        <strong>Order Total</strong>
                                    </th>
                                    <td id="tdOrderTotal">
                                        <strong><span class="amount"><? echo $_SESSION['CurrencySymbol'].roundMe($total);?></span></strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <br />
                        <h3><strong>Payment Method</strong></h3>
                        
                        <div class="checkout-payment-method">
                            <?
                            $k = 0;
                            while($row = $objDBCD14->fetchNextObject($rsPMethods))
                            {
                                $imgName = 'file.png';
                                if($row->PayMethodTypeId == '1')
                                    $imgName = 'paypal.png';
                                else if($row->PayMethodTypeId == '10')
                                    $imgName = 'DalPay.png';
                            ?>
                                <div class="radio">
                                    <label>
                                        <input type="radio" class="payment-card-check" onclick="calculateShipping();" name="pMethod" value="<? echo $row->PayMethodTypeId.'|'.$row->PaymentMethodId; ?>" <? if($row->PaymentMethodId == 1 || $k == 0) echo 'checked'; ?> />
                                        <? echo stripslashes($row->PaymentMethod).' ('.$row->ShopFee.'% fee)'; ?>
                                    </label>
                                </div>
                            <? $k++;
                            }
                            ?>
                            <div style="display:none;" id="dvPMLdr"><img src="<? echo $BASE_URL;?>assets/img/loading.gif" border="0" alt="Please wait..." /></div>
                        </div>
                        <h3><strong>Notes/Comments</strong></h3>
                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <textarea class="form-control" name="txtNotes" rows="4" placeholder="Any Notes/Comments related to this order"><? echo @$notes; ?></textarea>
                                </div>
                            </div>
                        </div>
						<? if($ifShippingAddrs > 0) { ?>
                            <h3><strong>Shipping Address</strong></h3>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <input type="checkbox" name="chkDefaultAddress" class="toggle" />&nbsp;&nbsp;Make selected address as my <strong>Default Address</strong>
                                    </div>
                                </div>
                            </div>
						<? } ?>
                        <div align="center" class="checkout-review-action">
							<? if($totalPmntMthds > 0) { ?>
	                            <input type="submit" value="Place Order" name="proceed" class="btn btn-lg btn-primary mt-xl">
							<? } else { echo '<p><b>No payment Method Available for checkout</b></p>'; }?>
                            <input type="hidden" id="hdAmnt" name="hdAmnt" value="<? echo roundMe($total);?>" />
                            <input type="hidden" name="ifShippingAddrs" value="<? echo $ifShippingAddrs;?>" />
                            <input type="hidden" name="hdCurr" id="hdCurr" value="<? echo $_SESSION['CurrencySymbol']; ?>" />
                        </div>
                        <div class="row" style="padding-top:10px;">
                            <div class="col-md-9">
                                <div class="alert alert-danger" id="oFrmError" style="display:none;">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="row" style="padding-top:10px;">
                <div class="col-md-9">
                    <div class="alert alert-danger" id="oFrmError" style="display:none;">
                        &nbsp;
                    </div>
                </div>
            </div>
		<? } ?>
    </div>
</div>
<? include "template$THEME/shop-footer.php"; ?>