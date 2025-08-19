<?
   include "template$THEME/shop-front-header.php";
   //$count = $objDBCD14->numRows($rsMethods);
   
   ?>
<style>
   body{
   background: #ffffff !important;
   background: linear-gradient(to bottom, #ffffff 0%,#e1e8ed 100%) !important;
   filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#e1e8ed',GradientType=0 );
   height: 100%;
   margin: 0;
   background-repeat: no-repeat;
   background-attachment: fixed;
   }
   .list-group-flush>.list-group-item {
		padding: 2px;
	}
	.address .card-body{
		padding: 3px;
	}
	.address{
		padding: 0;
		display: inline-block;
		margin-left: 8px;
	}
   .wrapper-1{
   width:100%;
   height:100vh;
   display: flex;
   flex-direction: column;
   }
   #swal2-content{
	   font-weight: 400 !important;
   }
   .wrapper-2{
   padding :15px;
   text-align:center;
   }
   h1{
   font-family: 'Kaushan Script', cursive;
   font-size:2.5em;
   letter-spacing:3px;
   color:#5892FF ;
   margin:0;
   margin-bottom:20px;
   background: aliceblue;
   }
   .wrapper-2 p{
   margin:0;
   font-size:1.3em;
   color:#aaa;
   font-family: 'Source Sans Pro', sans-serif;
   letter-spacing:1px;
   ine-height: 26px;
   margin-bottom: 20px;
   }
   .go-home{
   color:#fff;
   background:#5892FF;
   border:none;
   padding:10px 50px;
   margin:30px 0;
   border-radius:30px;
   text-transform:capitalize;
   box-shadow: 0 10px 16px 1px rgba(174, 199, 251, 1);
   }
   .footer-like{
   margin-top: auto; 
   background:#D7E6FE;
   padding:6px;
   text-align:center;
   }
   .footer-like p{
   margin:0;
   padding:4px;
   color:#5892FF;
   font-family: 'Source Sans Pro', sans-serif;
   letter-spacing:1px;
   }
   .footer-like p a{
   text-decoration:none;
   color:#5892FF;
   font-weight:600;
   }
   @media (min-width:360px){
   h1{
   font-size:2.3em;
   }
   .go-home{
   margin-bottom:20px;
   }
   }
   @media (min-width:600px){
   .content{
   max-width:1000px;
   margin: 52px auto;
   }
   .wrapper-1{
   height: initial;
   max-width:820px;
   margin:0 auto;
   margin-top:50px;
   box-shadow: 4px 8px 40px 8px rgba(88, 146, 255, 0.2);
   min-width: 650px;
   } 
   #frm{
   margin-bottom: 20px;
   }
   }
   .card{
   padding: 5px 20px;
   margin-top: 20px;
   }
   label.error{
	   color: red;
   }
   select.error{
	   color: #000 !important;
   }
   
   .boxes .span4 div {
      display: -webkit-box;
      display: -ms-flexbox;
      display: flex;
      padding: 30px;
      -webkit-box-sizing: border-box;
      box-sizing: border-box;
      border: 2px solid #e1e2e7;
      border-radius: 10px;
      -webkit-transition: -webkit-box-shadow 0.4s;
      transition: -webkit-box-shadow 0.4s;
      -o-transition: box-shadow 0.4s;
      transition: box-shadow 0.4s;
      transition: box-shadow 0.4s, -webkit-box-shadow 0.4s;
      position: relative;
	  -left: 28px;
    }
    .boxes .span4 input[type="radio"] {
		position: absolute;
		opacity: 0;
	}
    .boxes .span4{
		margin-left: 30px;
	}
    .boxes .span4 div{
      color: #646a79;
      font-size: 14px;
      line-height: 18px;
    }
    
    .boxes .span4 div:hover {
      -webkit-box-shadow: 0px 3px 5px 0px #e8e8e8;
      box-shadow: 0px 3px 5px 0px #e8e8e8;
    }
    
    .boxes .span4 input[type="radio"]:checked + div:after {
      content: "";
      position: absolute;
      height: 8px;
      display: none;
      width: 8px;
      background: #216fe0;
      right: 20px;
      top: 20px;
      border-radius: 100%;
      border: 3px solid #fff;
      -webkit-box-shadow: 0px 0px 0px 2px #0066ff;
      box-shadow: 0px 0px 0px 2px #0066ff;
    }
    
    .boxes .span4 input[type="radio"]:checked + div {
      border: 2px solid #216ee0 !important;
      background: #eaf1fe;
      -webkit-transition: ease-in 0.3s;
      -o-transition: ease-in 0.3s;
      transition: ease-in 0.3s;
    }
    
    .custom-file-label::after{
        display: none !important;
    }
    .theme-button {
		background: #103178 !important;
		border-color: #103178 !important;
		color: white !important;
		border: 1px solid !important;
	}
	.theme-button:hover {
		background: #fec739 !important;
		border-color: #fec739 !important;;
	}
	.btn-block {
		display: block;
		width: 100%;
	}
	.shopping-cart .products {
    padding: 0px;
    border: 1px solid #1d429329;
}
.shopping-cart ul.products li.product {
    margin: 0 0 10px 0;
    padding: 0;
    width: 100%;
    min-height: 30px;
    background: #f7f7f7c4;
    border-radius: 3px;
    color: #98989b;
    position: relative;
    z-index: 1;
    display: flex;
    flex-flow: row nowrap;
    transition: all 0.5s linear;
}
.shopping-cart ul.products li.product a.product-link {
    width: 100%;
    color: #354165;
    padding: 10px;
    margin: 0;
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
}
.shopping-cart ul.products li.product a.product-link span.product-image {
    display: inline-block;
    width: 75px;
    height: 50px;
    padding-right: 10px;
}
.shopping-cart ul.products li.product a.product-link span.product-image img {
    width: 60px;
    height: 50px;
    border: 1px solid #d7d7de;
    transition: all 0.5s linear;
}
.shopping-cart ul.products li.product a.product-link span.product-details h3 {
    margin: 3px 25px 5px 0;
    font-size: 13px;
    font-weight: 500;
    color: #44444a;
    transition: all 0.5s linear;
}
.shopping-cart ul.products li.product a.product-link span.product-details span.qty-price {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    align-content: center;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    position: relative;
    z-index: 5;
    margin-top: 8px;
}
span.qty {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    align-content: center;
    align-items: center;
    justify-content: flex-start;
}
ul.products li.product a.product-link span.product-details span.qty-price span.price {
    color: #103178 !important;
    font-weight: 500;
    font-size: 16px;
    display: inline-flex;
}
.qty form {
    display: none !important;
}
li.product.list-group-item.d-flex.justify-content-between.totalSub {
    padding: 5px;
    border: none;
    color: #000 !important;
}
.title {
    background-color: rgb(29 66 147);
    color: rgb(255, 255, 255);
    padding: 10px;
    font-weight: 600;
    margin-bottom: 13px;
}
.shopping-cart i.fas.fa-times {
    padding-right: 16px;
}
	.shopping-cart {
     background: white;
     border-radius: 3px;
     margin-top: 50px;
     box-shadow: #fff 0px 0px 0px 0px;
     margin-left: 10px;
     margin-bottom: 20px;
}
 .shopping-cart .shopping-cart-header {
     border-bottom: 1px solid #e8e8e8;
     padding-bottom: 15px;
}
 .shopping-cart .shopping-cart-header .shopping-cart-total {
     float: right;
}
 .shopping-cart .shopping-cart-items {
     padding: 0px;
     list-style: none;
}
 .shopping-cart .shopping-cart-items li {
     margin-bottom: 3px;
     border-bottom: 1px solid #e9dcdc;
}
 .shopping-cart .shopping-cart-items img {
     float: left;
     margin-right: 12px;
     max-width: 55px;
}
 .shopping-cart .shopping-cart-items .item-name {
     display: block;
     padding-top: 10px;
     font-size: 13px;
}
 .shopping-cart .shopping-cart-items .item-price {
     color: #6394f8;
     margin-right: 8px;
}
 .shopping-cart .shopping-cart-items .item-quantity {
     color: #abb0be;
}
 .shopping-cart:after {
     bottom: 100%;
     left: 89%;
     border: solid transparent;
     content: " ";
     height: 0;
     width: 0;
     position: absolute;
     pointer-events: none;
     border-bottom-color: white;
     border-width: 8px;
     margin-left: -8px;
}
 .cart-icon {
     color: #515783;
     font-size: 24px;
     margin-right: 7px;
     float: left;
}
span.product-details {
    margin-left: 10px;
	width: 100%;
}

    @media screen and (min-width: 991px) {
		#addressesModalhtml .address{
			max-width: 31.333333%;
		}
	}
    @media screen and (max-width: 991px) {
      .boxes {
        margin: 0 20px;
        -webkit-box-orient: vertical;
        -webkit-box-direction: normal;
        -ms-flex-direction: column;
        flex-direction: column;
        -webkit-box-align: start;
        -ms-flex-align: start;
        align-items: flex-start;
        padding: 40px;
      }
    
      .boxes .span4 {
        width: 100%;
      }
    
      .plan.complete-span4 {
        margin-top: 20px;
      }
    }
    .table td, .table th{
      padding: 0.45rem;
    }
</style>

   <div class="content-body" style="min-height: 388px;">
      <div class="container-fluid">
         <div class="row">
            <div class="col-xl-12">
               <div class="card">
                  <div class="card-body" style=" margin-top: 1px; ">
                     <div class="row">
						<div class="col-xl-12">
                        <?
                           if ($message != ''){
                           	echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div> <style>.card{margin-top: 300px !important;} </style>';
                           }
                           if ($messageShp != ''){
                           	echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$messageShp.'</div>';
                           }
                           if (isset($_REQUEST['invId']) && $_REQUEST['invId'] != '' && !isset($_REQUEST['errormsg'])){

                              $paymentId = $_REQUEST['invId'];
                            
                              
                              $rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
                              $imageDef = '/uplds1/'.$rowSettings->StoreDefaultImage;
                              
                              
                              $rsOrders = $objDBCD14->query("SELECT A.*,OP.CustPhone,OP.OrderPaymentId,OP.Amount,OP.OrderPrice,OP.Flat,OP.Vat,OP.Email,OP.Fee,OP.FirstName,OP.LastName,OP.TransactionId,P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders A 
                              JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
                              JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
                              WHERE A.InvoiceId = '$paymentId'");
                              
                              $count = $objDBCD14->numRows($rsOrders);
                              $cart = $emailMsg = '';
                              while($rsOrder = $objDBCD14->fetchNextObject($rsOrders)){
                              
                                 $storeId = $rsOrder->StoreId;
                                 $invoiceId = $rsOrder->InvoiceId;
                                 $mobNo = $rsOrder->CustPhone;
                                 $gateway = $rsOrder->PaymentMethod;
                                 
                                 $total = $rsOrder->Amount;
                                 $subTotal = $rsOrder->OrderPrice;
                                 $fee = $rsOrder->Fee;
                                 $flat = $rsOrder->Flat;
                                 $vat = $rsOrder->Vat;
                                 $orderNo = $rsOrder->Id;
                                 $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
                                 $email = $rsOrder->Email;
                                 $transactionId = $rsOrder->TransactionId;
                                 //$email = 'ahmedjavedsw15@gmail.com';
                                 
                                 $feesTotal = $fee+$vat+$flat;
                                 $currency = '$';
                                 
                                 $cartAmount = roundMe($rsOrder->Amount).' '.$currency;
                                 $orderAmount = roundMe($rsOrder->Amount).' '.$currency;
                              }
                                               
                              // Get All orders based on INVOICE ID
                              $qryCart = "SELECT CONCAT(c.FirstName, ' ', c.LastName) AS StoreName, c.StoreConcatLink, ss.CustId as StoreId, oi.* ,ss.ServiceTitle, ss.Pic, o.UniqueOrderId FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId LEFT JOIN tbl_gf_customers as c on c.CustomerId = ss.CustId WHERE o.InvoiceId ='".$paymentId."'";
                              
                              $rowItems = $objDBCD14->query($qryCart);
                              $count2 = $objDBCD14->numRows($rowItems);
                              
                              $customArray = array();
                              while($row = $objDBCD14->fetchNextObject($rowItems)){
                                $customArray[] = $row;
                                
                                $storeName   = $row->StoreName;
                              }

                              $htmlMsg = '';   
                           	$htmlMsg .= '<div class="content" style="margin-top: 0px;"> <div class="wrapper-1" style="margin-top: 0px;"> <div class="wrapper-2"> <h1>Thank you! Order Completed!</h1> <p>Invoice# <b>'. $paymentId . '</b> ' . str_replace('_',' ', $_REQUEST['msg']).' <br/> Store <b>'.$storeName.'</b></p>'; 
                              
                              $htmlMsg .= '<table class="table">
                                    <thead>
                                       <tr>
                                          <th scope="col">Order Id</th>
                                          <th scope="col">Image</th>
                                          <th scope="col">Service</th>
                                       </tr>
                                    </thead>
                                    <tbody>';

                                    foreach($customArray as $row){
                                       $image = $BASE_URL.'/'.$imageDef;
                                       if(str_replace(' ','',$row->Pic)){
                                          $image = $BASE_URL.'uplds1/'.$row->Pic;	
                                       }

                                       $htmlMsg .= ' <tr>
					 
                                       <td style="">
                                         '.$row->UniqueOrderId.'                                                            
                                       </td>
                                       
                                       <td style="">
                                         <img src="'.$image.'" width="40px"></img>                                                            
                                       </td>
                                       
                                       <td style="">
                                         '.$row->ServiceTitle.'                                                            
                                       </td>
                                      
                                     </tr>';
                                    }   
                                    
                                    $htmlMsg .= '</tbody>
                                 </table>';
                              
                              $htmlMsg .= '<p>Thank you for being our valued customer. We are so grateful for the pleasure of serving you and hope we met your expectations</p> <a class="go-home px-auto main_btn_m hvr-underline-from-left_m" href="'.$BASE_URL.'shop/history?invId='.$_REQUEST['invId'].'"> Click here to review order </a> </div> <div class="footer-like"> </div> </div> </div> <link href="https://fonts.googleapis.com/css?family=Kaushan+Script|Source+Sans+Pro" rel="stylesheet">';

                              echo $htmlMsg;


                           }
                           if(trim($errorMsg) != ''){
                           	echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Errors!<br /></strong> '.$errorMsg.'</div> <style>.green_footer{margin-top: 300px !important;} </style>';
                           }
                           if (isset($_REQUEST['errormsg']) && $_REQUEST['errormsg'] != ''){
                           	echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Errors!</strong> '.$_REQUEST['errormsg'].'</div> <style>.green_footer{margin-top: 300px !important;} </style>';
                           }
                           ?>
						  </div> 
                        <? if (!isset($_REQUEST['msg']) &&  !isset($_REQUEST['invId'])){ ?>
                        <div class="col-lg-4 order-lg-2 mb-4">
                           <div class="my-sticky-element cartSide">
							   <div class="shopping-cart" id="">
									
									<div class="title f-20 f-500 pa-2">Your Cart</div>
										 
										 <ul class="products">
											
											<?
											$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
											$defaultImg = $rowSettings->StoreDefaultImage;

											$htmlCart = '';
											$totalItems = isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : array();	
											
											$total = $subtotal = 0;
											$cartItems = 0;
											if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
											{
												foreach ($_SESSION["CART_PRODUCTS_MAINWEB"] as $cartItem)
												{
													$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
													if(str_replace(' ','',$cartItem['productPic'])){
														$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$cartItem['productPic'];	
													}
													
													$subtotal += roundMe($cartItem['productPrice'] * $cartItem['productQty']);
													$total = ($subtotal);
									
													$htmlCart.= '<li class="product" id="p_'.$cartItem['Id'].'">
													<a href="" class="product-link">
														<span class="product-image">
															<img src="'.$image.'" alt="'.$cartItem['ServiceTitle'].'">
														</span>
														<span class="product-details">
															<h3>'.$cartItem['ServiceTitle'].'</h3>
															<span class="qty-price">
																<span class="qty">
																	Quantity: '.$cartItem['productQty'].'
																	
																	<form action="#" name="qty-form" id="qty-form-1" onsubmit="return false">
																		
																		<button class="minus-button cartQtyMinus" data-id="1" id="minus-button-1">-</button>
																		
																		<input type="number" id="qty-input-3" class="qty-input" step="1" min="1" max="1000" name="qty-input-1" value="'.$cartItem['productQty'].'" pattern="[0-9]*" title="Quantity" inputmode="numeric">
																		
																		<button class="plus-button cartQtyPlus" data-id="1" id="plus-button-1">+</button>
																		<input type="hidden" name="item-price" id="item-price-3" value="5">
																	</form>
																</span>
																<span class="price productPrice">$'.number_format($cartItem['productPrice'],2).'</span>
															</span>
														</span>
													</a>
													<a href="javascript:void(0);" data-id="'.$cartItem['Id'].'" data-title="'.cleanText($cartItem['ServiceTitle']).'"  title="Remove Item from cart" class="remove-button text-danger removeCartAjx">
														<i class="fas fa-times"></i>
													</a>
												</li>';	
												
												} }
												
												echo $htmlCart;
												?>	
												
											  <li class="product list-group-item d-flex justify-content-between totalSub">
												 <span>Subtotal</span>
												 <strong><? echo $_SESSION['CurrencySymbol'].roundMe($subtotal); ?></strong>
											  </li>
											  <li class="product list-group-item d-flex justify-content-between totalSub">
												 <span>Gateway Fee</span>
												 <strong>$<span class="paymentFee"> 0</span></strong>
											  </li>
											  <li class="product list-group-item d-flex justify-content-between totalSub">
												 <span>Grand Total</span>
												 <strong class="grandTotal"><? echo$_SESSION['CurrencySymbol']. roundMe($total); ?></strong>
											  </li>
										 </ul>
									 
									 
							   </div>
							   <!--end shopping-cart -->
							</div>
							
                        </div>
                        <div class="col-lg-8 order-lg-1">
						
						<? if($allowShipping == true){ ?>
                           <h4 class="mb-3">
						    <? if($ifShippingAddrs > 0){ ?>
								Shipping address 
							<? } ?>	
						   
						   <button class="btn theme-button float-right addressesModal" style=" font-size: 13px;" type="button">Add new shipping address</button></h4>
						    
							<div id="addressesModalhtml">
							<?
							$j = 1;
                            while($row = $objDBCD14->fetchNextObject($rsShippingAddrs))
							{ 
							   ?>	
							   
								<div class="col-md-4 col-sm-12 mb-4 address">
									<div class="card mb-4">
									  <div class="card-header">
										<h5 class="mb-0">Address <? echo $j; ?>
											<a onclick="return confirm('Are you sure you want to remove this shipping address?')" href="<? echo $BASE_URL; ?>shop-checkout.php?deleteId=<? echo $row->ShipAddressId; ?>" data-original-title="Delete this shipping address" data-toggle="tooltip" class="float-right"><img src="<? echo $BASE_URL;?>images/delete.png" /></a>
										</h5>
									  </div>
									  <div class="card-body">
										<ul class="list-group list-group-flush">
										  <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
											F Name
											<span><? echo $row->FirstName; ?></span>
										  </li>
										  <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
											L Name
											<span><? echo $row->LastName; ?></span>
										  </li>
										  <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
											Mobile
											<span><? echo $row->Mobile; ?></span>
										  </li>
										  <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
											Address
											<span><? echo $row->Address; ?></span>
										  </li>
										 <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
											City
											<span><? echo $row->City; ?></span>
										  </li>
										  <li class="list-group-item d-flex justify-content-between align-items-center px-0">
											Country
											<span><? echo $row->Country; ?></span>
										  </li>
										  <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mt-1">
											<button type="button" class="btn theme-button userAddress" data-id="<? echo $row->ShipAddressId; ?>"  data-fname="<? echo $row->FirstName; ?>"  data-lname="<? echo $row->LastName; ?>"  data-city="<? echo $row->City; ?>" data-country="<? echo $row->ISO; ?>" data-mobile="<? echo $row->Mobile; ?>" data-address="<? echo $row->Address; ?>" style=" font-size: 13px;">
											  Use address
											</button>
										  </li>
										</ul>
									  </div>
									</div>
								</div>
							<? $j++; } ?>  
							</div>
						<? } ?>
						
						<h4 class="mb-3">Billing address </h4>
						   <form id="shop_checkout" action="<? echo $BASE_URL; ?>shop-checkout.php" method="post" onsubmit="return false">
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label for="txtFName">First name*</label>
                                 <input type="text" class="form-control" id="txtFName" name="txtFName" placeholder="" value="<? echo $fName; ?>" required="">
                                 <input type="hidden" name="baseURL" id="baseURL" value="<? echo $BASE_URL; ?>">
                                 <input type="hidden" id="hdAmnt" name="hdAmnt" value="<? echo $total; ?>">
                                 <input type="hidden" id="hdSubAmnt" name="hdSubAmnt" value="<? echo $total; ?>">
                                 <input type="hidden" name="ifShippingAddrs" value="0">
                                 <input type="hidden" name="hdCurr" id="hdCurr" value="$">
                                 <input type="hidden" name="shippingMethod" id="address_id_hidden" value="0">
                                 <input type="hidden" name="allowShipping" id="allowShipping" value="<? echo ($allowShipping == true ? 1 : 0); ?>">
                                 <div class="invalid-feedback">
                                    Valid first name is required.
                                 </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label for="txtLName">Last name*</label>
                                 <input type="text" class="form-control" id="txtLName" name="txtLName" placeholder="" value="<? echo $lName; ?>" required="">
                                 <div class="invalid-feedback">
                                    Valid last name is required.
                                 </div>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label for="txtEmail">Email*</label>
                                 <input type="email" class="form-control" id="txtEmail" name="txtEmail" value="<? echo $userEmail; ?>" placeholder="you@example.com">
                                 <div class="invalid-feedback">
                                    Please enter a valid email address for shipping updates.
                                 </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label for="txtMobile">Mobile no*</label>
                                 <input type="text" class="form-control" id="txtMobile" name="txtMobile" value="<? echo $mobile; ?>" placeholder="Mobile no">
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label for="txtAddress">Address*</label>
                                 <input type="text" class="form-control" id="txtAddress" name="txtAddress" value="<? echo $address; ?>" placeholder="1234 Main St" required="">
                                 <div class="invalid-feedback">
                                    Please enter your shipping address.
                                 </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label for="address">City*</label>
                                 <input type="text" class="form-control" name="txtCity" id="txtCity" value="<? echo $city; ?>" placeholder="City" required="">
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label for="address">Notes/Comments</label>
                                 <textarea class="form-control" name="txtNotes" rows="4" placeholder="Any Notes/Comments related to this order"></textarea>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label class="control-label">Country*</label>
                                 <div class="controls">
                                    <select class="form-control" name="country" id="countryVat">
                                       <option value="">Please Select Country</option>
                                       <? FillCombo($countryISO, 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="clearfix"></div>
                        <? } ?>
                     </div>
                  </div>
				  <? if (!isset($_REQUEST['msg']) &&  !isset($_REQUEST['invId'])){ ?>
                  <div class="col-lg-12">
                     <hr class="mb-4">
                     <h4 class="mb-3">Payment</h4>
                     <div class="d-block my-3">
                        <?
                           $k = 0;
                           $firstPaymentMethod = '';
                           while($row = $objDBCD14->fetchNextObject($rsPMethods))
                           { 
                           	if($k == 0){
                           		$firstPaymentMethod = 'firstPaymentMethod';
                           	}
                           ?>		
                        <div class="custom-control custom-radio mb-2">
                           <input id="<? echo $row->PaymentMethod; ?>" name="pMethod" value="<? echo $row->PaymentMethodId.'|'.$row->PaymentMethod; ?>" type="radio" class="custom-control-input pMethod <? echo $firstPaymentMethod; ?>" <? echo ($k == 0 ? 'checked=""' : ''); ?> required="">
                           <label class="custom-control-label" for="<? echo $row->PaymentMethod; ?>"><? echo $row->PaymentMethod; ?></label>
                        </div>
                        <? $k++; } ?>	
                     </div>
                     
						 <hr class="mb-4">
						 <? if($totalPmntMthdscust > 0){ ?>
							<button class="btn btn-block px-auto main_btn_m hvr-underline-from-left_m mb-4" type="submit">Place Order</button>
						<? } ?>
						 <div id="oFrmError">
						 </div>
                  </div>
				  <? } ?>
               </div>
            </div>
         </div>
      </div>
   </div>
</form>

<? include "template$THEME/shop-front-footer.php"; ?>


<script src="<? echo $BASE_URL;?>libraries/jquery-validation-1.19.1/dist/jquery.validate.js"></script>
<script>
	
	jQuery.validator.addMethod("lettersonly", function(value, element) {
	return this.optional(element) || /^[a-z\s]+$/i.test(value);
	}, "Only alphabetical characters");
	
	
	$.validator.addMethod("validemail", function(value, element) {
		return this.optional(element) || /^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/i.test(value);
	}, "Please enter a valid email address.");
	
	jQuery.validator.addMethod( "phoneno", function(value, element, regexp) {
        var re = new RegExp(regexp);
        return this.optional(element) || re.test(value);
		},
		"Invalid mobile no."
	);
	
	$('#shop_checkout').validate({
		rules: {
			txtFName: {
				required: true,
				lettersonly: true
			},
			txtLName: {
				required: true,
				lettersonly: true
			},
			txtMobile: {
				required: true,
				phoneno: /^(?=.*[0-9])[- +()0-9]+$/
			},
			txtEmail: {
				required: true,
				email: true,
				validemail: true
			},
			txtAddress: "required",
			txtCity: "required",
			country: "required"
		},
		messages: {
			txtFName: {
				required: "<span class='error_msg'>Please enter first name</span>",
				lettersonly: "<span class='error_msg'>Letters only</span>"
			},
			txtLName: {
				required: "<span class='error_msg'>Please enter last name</span>",
				lettersonly: "<span class='error_msg'>Letters only</span>"
			},
			txtMobile: {
				required: "<span class='error_msg'>Please enter mobile no</span>"
			},
			txtEmail: {
				required: "<span class='error_msg'>Please enter email</span>"
			},
			txtAddress: "<span class='error_msg'>Please enter address</span>",
			txtCity: "<span class='error_msg'>Please enter city</span>",
			country: "<span class='error_msg'>Please select country</span>"
		},
		submitHandler: function(form) {
			form.submit();
		}
	});
	
	$(document).on('click','.addressesModal',function (){
		$('#addressesModal').modal('show');
		
		setTimeout(function() {
			$('#shop_checkout_address').validate({
				rules: {
					txtFNameCh: {
						required: true,
						lettersonly: true
					},
					txtLNameCh: {
						required: true,
						lettersonly: true
					},
					txtMobileCh: {
						required: true,
						phoneno: /^(?=.*[0-9])[- +()0-9]+$/
					},
					txtAddressCh: "required",
					txtCityCh: "required",
					countryCh: "required"
				},
				messages: {
					txtFNameCh: {
						required: "<span class='error_msg'>Please enter first name</span>",
						lettersonly: "<span class='error_msg'>Letters only</span>"
					},
					txtLNameCh: {
						required: "<span class='error_msg'>Please enter last name</span>",
						lettersonly: "<span class='error_msg'>Letters only</span>"
					},
					txtMobileCh: {
						required: "<span class='error_msg'>Please enter mobile no</span>"
					},
					txtAddressCh: "<span class='error_msg'>Please enter address</span>",
					txtCityCh: "<span class='error_msg'>Please enter city</span>",
					countryCh: "<span class='error_msg'>Please select country</span>"
				},
				submitHandler: function(form) {
					var txtFNameCh = $('#txtFNameCh').val();
					$.ajax({
						type: "POST",
						async: false,
						url: '<? echo $BASE_URL; ?>user_addresses.php',
						dataType: 'json',
						data: {
						txtFNameCh: $('#txtFNameCh').val(), 
						txtLNameCh: $('#txtLNameCh').val(), 
						txtMobileCh: $('#txtMobileCh').val(), 
						txtEmailCh: $('#txtEmailCh').val(), 
						txtAddressCh: $('#txtAddressCh').val(),
						txtCityCh: $('#txtCityCh').val(),
						countryCh: $('#countryVatCh').val(), 
						type:'add'},
						success: function (result) {
							if(result.status == 1){
								swal({
								  buttons: false,
								  title:'Success',
								  icon: "success",
								  type: "success",
								  html: result.message,
								  timer: 3000
								});
								
								$('#addressesModalhtml').html(result.html);
								$('#shop_checkout_address')[0].reset();
								$('#addressesModal').modal('hide');
							}
							else{
								swal({
								  buttons: false,
								  title:'Error',
								  icon: "error",
								  type: "error",
								  html: result.message,
								  closeOnConfirm: true
								});
							}
						}
					});
				}
			});
		}, 1000);
	});


   $(document).ready(function(){
		$(document).on('change','.pMethod',function (){		
			//$("body").addClass("loading");
			var id = $(this).val();
			var country = $('#countryVat').val();
			$.ajax({
				type: "POST",
				async: false,
				url: '<? echo $BASE_URL; ?>get_payment_method_details.php',
				dataType: 'json',
				data: {id: id, payment_id: '', type:'order', country:country},
				success: function (result) {
					$('.paymentFee').html(result.fee_html);
					$('.paymentFeeOnly').html('$'+result.percentage);
					$('.vat').html('$'+result.vat);
					$('.grandTotal').html('$'+result.grandtotal);
					$('#hdAmnt').val(result.grandtotal);
					setTimeout(function(){ $("body").removeClass("loading"); }, 1500);
				}
			});
		});
		
		var first = $('.firstPaymentMethod').val();
		var country = $('#countryVat').val();
		$.ajax({
			type: "POST",
			async: false,
			url: '<? echo $BASE_URL; ?>get_payment_method_details.php',
			dataType: 'json',
			data: {id: first, payment_id: '', type:'order', country:country},
			success: function (result) {
				$('.paymentFee').html(result.fee_html);
				$('.paymentFeeOnly').html('$'+result.percentage);
				$('.vat').html('$'+result.vat);
				$('.grandTotal').html('$'+result.grandtotal);
				$('#hdAmnt').val(result.grandtotal);
			}
		});
		
		
		
			$(document).on('click','.userAddress',function (){	
				$('.address').removeAttr('style');
				$(this).parent().parent().parent().parent().parent().css('background','#103178');
				$(this).parent().parent().parent().parent().parent().css('border','1px solid');
				var address_id = $(this).attr('data-id');
				$('#address_id_hidden').val(address_id);
				$('#contactError').fadeOut();
				/* 
				var address_fname = $(this).attr('data-fname');
				var address_lname = $(this).attr('data-lname');
				var address_city = $(this).attr('data-city');
				var address_country = $(this).attr('data-country');
				var address_mobile = $(this).attr('data-mobile');
				var address_address = $(this).attr('data-address');
				
				$('#txtFName').val(address_fname);
				$('#txtLName').val(address_lname);
				$('#txtCity').val(address_city);
				$('#countryVat').val(address_country);
				$('#txtMobile').val(address_mobile);
				$('#txtAddress').val(address_address); */
			}); 
		
   });
   
 
</script>