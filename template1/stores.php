<? include "template$THEME/shop-front-header.php"; 

?>
<!--Home page content start-->
<style>
    .hover_card .card p{
        margin-bottom: 0px !important;
    }
    .wrapper .card-body{
        padding: 10px 0px !important;
    }
    .pt-100{
        padding-top: 100px !important;
    }
	.advImage:hover{
		cursor: pointer;
	}
	.advImage:hover{
		
	}
	.c-preview:hover {
		 background-position: 100% 100%;
	}
	.product_title{
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	.product_title_store{
		font-weight: 700;
		font-size: 14px;
		line-height: 18px;
		color: #1d4293;
	}
	a.btn.add-item.d-flex.justify-content-center.align-items-center.viewIcon {
		float: right;
		color: #f44336;
		border: 1px solid;
		padding: 3px 5px;
	}
	.text {
		position: absolute;
		z-index: 999;
		left: 13%;
		right: 0;
		top: 60px;
		/* text-align: center; */
		width: 55%;
		color: #fff;
	}
	.text h1 {
		font-size: 23px;
		text-align: left;
	}
	a.btn.font-14.btn-black-custom {
		background: #000;
		color: #fff;
		border-radius: 50px;
		padding: 5px 16px;
		text-align: left;
		font-weight: 600;
	}
	span.storeDesc {
		color: #808080b0;
		display: block;
	}
	.banner-container {
		position: relative;
		width: 100%;
	}
	.banner-image {
		width: 100%;
		height: auto;
	}
	.text-input {
		position: absolute;
		top: 40%;
		left: 50%;
		transform: translate(-50%, -50%);
		padding: 10px;
		border-radius: 5px;
		display: flex;
		width: 50%;
	}
	#search-box-map-first{
		width: 100%;
		border: none !important;
		-webkit-box-pack: justify;
		border-radius: 8px;
		height: 51px;
		font-size: 17px;
	}
	.pd-0{
		padding: 0;
	}
	#search-box-map-first:focus {
		outline: none;
	}
	.gJwYAa{
		padding: 26px 10px;
		border-radius: 10px;
	}
	.kAZMlj{
		background: #1d4293;
		color: #fff;
		width: 102px;
		margin-left: 16px;
		box-shadow: none;
		font-size: 14px;
		display: inline-block;
		font-weight: 400;
		text-align: center;
		vertical-align: middle;
		touch-action: manipulation;
		cursor: pointer;
		border: 1px solid transparent;
		white-space: nowrap;
		padding: 6px 12px;
		line-height: 1.42857;
		border-radius: 4px;
		height: 52px;
		margin-top: 9% !important;
		font-weight: 600;
	}
	.gJwYAa img {
		width: 24px;
		height: 24px;
	}
	.text-banner{
		color: #1d4293;
		font-size: 35px !important;
		text-align: center;
		margin-bottom: 20px;
		background-color: rgba(255, 255, 255, .6);
	}
	.pt-50{
		padding-top: 50px;
	}
	
	#search-results{
		background-color: #fff;
		position: absolute!important;
		z-index: 1000;
		border-radius: 2px;
		border-top: 1px solid #d9d9d9;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
		-moz-box-sizing: border-box;
		-webkit-box-sizing: border-box;
		box-sizing: border-box;
		overflow: hidden;
		left: 14px;
		width: 82%;
		top: 90%;
		list-style: none;
		padding: 0px 10px;
		border-color: rgb(206, 212, 218);
		border-width: 0px 1px 1px;
		box-shadow: rgba(0, 0, 0, 0.1) 1px 1px 5px 0px;
		border-bottom-left-radius: 8px;
		border-bottom-right-radius: 8px;
		max-height: 285px;
		overflow-y: auto;
	}
	#search-results li:before{
		content:"";
		padding:1px 1px 1px 0;
		height:22px;
		text-align:right;
		display:inline-block;
		width: 24px;
		background: url("<?php echo @$BASE_URL; ?>img/custom-location-pin.svg") no-repeat center right !important;
		
	}
	#search-results li:first-child {
		margin-top: 10px;
	}
	
	#search-results .f-14{
		margin-left: 7%;
		font-size: 16px;
		display: inline-block;
		margin-left: 10px;
		width: 85%;
	}
	
	#search-results .dark-gray{
		color: rgb(114, 114, 114) !important;
		font-size: 13px;
		margin-left: 6.5%;
		margin-top: -7px;
		width: 85%;
	}
	#search-results li {
		margin-bottom: 3px;
		padding: 2px 0px 5px 3px;
		border-bottom: 1px solid #aeaeae73;
	}
	ul#search-results li:hover {
		background-color: rgb(229, 229, 229);
		cursor: pointer;
	}
	.controls{
		margin-bottom: 10px;
		border: 1px solid transparent;
		border-radius: 2px 0 0 2px;
		box-sizing: border-box;
		-moz-box-sizing: border-box;
		/* height: 32px; */
		outline: none;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
		width: 100%;
	}
	#locationDetails img{
		width: 20px;
	}
	#locationDetails{
		font-size: 17px;
		margin: 0px;
	}
	.pac-container{
		 z-index: 99999999999999999999;
	}
	.gmnoprint{
		display: none !important;
	}
	#searchInput{
		left: 0px !important;
	}
	#map-helper-tooltip {
		position: absolute;
		z-index: 999999;
		color: rgb(255, 255, 255);
		visibility: visible;
		opacity: 1;
		transition: visibility 0s linear 0s, opacity 300ms ease 0s;
		transform: translate(-50%, 0px);
		margin-left: auto;
		margin-right: auto;
		left: 50%;
		top: 55%;
		width: 60%;
		min-width: 275px;
		background: rgb(20, 30, 115);
		border-radius: 2px;
		box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 6px 0px, rgba(0, 0, 0, 0.12) 0px 0px 4px 0px;
		text-align: center !important;
	}
	.arrow_box::before {
		border-color: rgba(0, 0, 0, 0);
		border-width: 16px;
		margin-left: -16px;
	}
	.arrow_box::after {
		border-color: rgba(187, 61, 36, 0) rgba(187, 61, 36, 0) rgb(20, 30, 115);
		border-width: 10px;
		margin-left: -10px;
	}
	.arrow_box::after, .arrow_box::before {
		bottom: 100%;
		left: 50%;
		border: solid transparent;
		content: " ";
		height: 0px;
		width: 0px;
		position: absolute;
		pointer-events: none;
	}
</style>

<!--
<section>
    <div class="outer header position-relative">
		<div class="container-fluid pd-0">
			<header class="banner banner-container">
				<img src="<?php echo @$BASE_URL.'template1/img/banner1.png'?>" alt="Banner Image" class="banner-image img-fluid">

				<div class="text-input">
					<div class="sc-21989d75-2 kiLVkU FindLocator w-100">
						<h2 class="text-center text-banner">Place your order in <?php echo getIPDetails(); ?></h2>
						<div data-test="search-box-component" class="sc-21989d75-1 gJwYAa form-control d-flex justify-content-start align-items-center">
							<img src="<?php echo @$BASE_URL.'template1/img/custom-location-pin.svg'?>" class="pin-img mr-2" alt="pin location">
							
							<input type="text" id="search-box-map-first" class="f-16 f-m-14" value="" placeholder="Search for area, street name, landmark..." autocomplete="off">
							
							<div>
								<ul id="search-results"></ul>
							</div>
							
							<img data-testid="btn-locate-me" src="<?php echo @$BASE_URL.'template1/img/locate-mp.svg'?>" width="45" class="clickable" height="45"></div>
					</div>
					<button class="sc-21989d75-3 kAZMlj btn" data-testid="letsgo-btn">Let's go</button>
				</div>
			</header>
		</div>
    </div>
</section>
-->


<div class="container" id="stores">
   
    <!--Best Seller items section start-->
    <section class="wrapper pt-50">
        <div class="row borderd-bottom ml-0 mr-0 mb-3 align-items-center">
            <div class="col-md-12 pl-lg-0">
                <h2 class="text-blue font-weight-normal-50">Delivery from Stores Near Me <span style="font-weight: 400 !important;"><? echo isset($_SESSION['searchSession']) ? ' in ' . $_SESSION['searchSession'] : ''?></span></h2>
            </div>
            <div class="col-md-6 text-md-right text-left pr-lg-0">
            </div>
        </div>
        <div class="row">
		<?php 
		
		if($rsStoresInfo->StoreLogo != ''){
			$image = $BASE_URL.'uplds1/'.$rsStoresInfo->StoreLogo;
		}
		else{
			$image = $BASE_URL.'uplds1/no-image.webp';
		}

		?>
		<div class="col-md-3">
			<div id="product-front">
				<div class="product-image zoomWrapper">
					<div class="lazyImagestyles__LazyContainer-sc-cl9o9m-2 frAsUK">
						<div class="lazyImagestyles__FadeContainer-sc-cl9o9m-1 hIekte d-flex justify-content-center align-items-center w-100">
						   <div style="transition: opacity 500ms ease-in-out 0s; opacity: 1; display: inline-block;">
								 <img src="<? echo $image; ?>"  data-zoom-image="<? echo $image; ?>" class="zoomImg img-fluid img-responsive" alt="<? echo $rsStoresInfo->Name; ?>">
							</div>
						</div>
					</div>
					 
					<!--<img  class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />-->
				</div>
				<div class="stats">        	
					<div class="stats-container">
						<div class="">
							<div class="col-md-12">
								<p class="product_title_store"><? echo $rsStoresInfo->Name ? ucwords($rsStoresInfo->Name) : $rsStoresInfo->CustomerName; ?>

									<div class="ratingsDiv">
										<div id="rateYoStores<? echo $rsStoresInfo->CustomerId; ?>"></div>				  				  
									</div>    											
							
								</p>	

								<span class="storeDesc"> 
									Open Time: <? echo $rsStoresInfo->StoreInfoStartTime; ?>
								</span>	
								<span class="storeDesc">			  
									Close Time: <? echo $rsStoresInfo->StoreInfoEndTime; ?>
								</span>	
								<span class="storeDesc">			  
									Worldwide Provider
								</span>	
							</div>                        
						</div> 

						<div class="cvp">
							<a target="_blank" href="<?php echo $BASE_URL.'web/'.$rsStoresInfo->StoreConcatLink; ?>" class="btn px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $rsStoresInfo->CustomerId; ?>" data-store="<? echo $rsStoresInfo->CustomerId; ?>">Go to Store</a>
						</div>
						
					</div>                         
				</div>
			</div>
		  </div>
		  
		<?     

		$PROD_COUNTER = 0;            
		foreach ($rsStores as $singleStore){            	
			$qty = 1; 

			if($singleStore['StoreLogo'] != ''){
				$image = $BASE_URL.'uplds1/'.$singleStore['StoreLogo'];
			}
			else{
				$image = $BASE_URL.'uplds1/no-image.webp';
			}
			
           	        ?> 
				<div class="col-md-3">
					<div id="product-front">
						<div class="product-image zoomWrapper">
							<div class="lazyImagestyles__LazyContainer-sc-cl9o9m-2 frAsUK">
								<div class="lazyImagestyles__FadeContainer-sc-cl9o9m-1 hIekte d-flex justify-content-center align-items-center w-100">
								   <div style="transition: opacity 500ms ease-in-out 0s; opacity: 1; display: inline-block;">
								  		 <img src="<? echo $image; ?>"  data-zoom-image="<? echo $image; ?>" class="zoomImg img-fluid img-responsive" alt="<? echo $singleStore['Name']; ?>">
									</div>
								</div>
							</div>
							 
							<!--<img  class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />-->
						</div>
						<div class="stats">        	
							<div class="stats-container">
								<div class="">
									<div class="col-md-12">
										<p class="product_title_store">
										<? echo $singleStore['Name'] ? ucwords($singleStore['Name']) : $singleStore['CustomerName']; ?>	
									
											<div class="ratingsDiv">
												<div id="rateYoStores<? echo $singleStore['CustomerId']; ?>"></div>				  				  
											</div>    											
									
										</p>	

										<span class="storeDesc"> 
											Open Time: <? echo $singleStore['StoreInfoStartTime']; ?>
										</span>	
										<span class="storeDesc">			  
											Close Time: <? echo $singleStore['StoreInfoEndTime']; ?>
										</span>	
										<span class="storeDesc">			  
											Distance: <? echo isset($singleStore['distance']) ? $singleStore['distance'] . ' KM' : 'N/A'; ?>
										</span>	
									</div>                        
								</div> 

								<div class="cvp">
									<a target="_blank" href="<?php echo $BASE_URL.'web/'.$singleStore['StoreConcatLink']; ?>" class="btn px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $singleStore['ID']; ?>" data-store="<? echo $singleStore['CustomerId']; ?>">Go to Store</a>
								</div>
								
							</div>                         
						</div>
					</div>
				  </div>
				
		<? } ?>
        </div>
    </section>
	
</div>

<!--**********************************
   Content body end
   ***********************************-->
<? include "template$THEME/shop-front-footer.php"; ?>

<script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBY5yu3upg7d8ZtsPGNVWuYn9kY8VmghUc&libraries=places"></script>

<div class="modal fade" id="mapPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title mapAddressTitle" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<input id="searchInput" class="controls form-control" type="text" placeholder="Enter Road or Landmark">
			<input type="hidden" id="country" type="text">
			<div id="map" style="height: 450px;"></div>
			<div data-test="show-guide" id="map-helper-tooltip" class="arrow_box text-left py-3 px-3 f16">Move the map and click on to your exact delivery location</div>
      </div>
      <div class="modal-footer">
	     <div class="w-100">
			<p id="locationDetails"></p>
		</div>
        <button type="button" class="btn btn-primary w-100 searchStores" >Deliver Here</button>
      </div>
    </div>
  </div>
</div>

<script>
// JavaScript code to handle the search box
const searchInput = document.getElementById('search-box-map-first');
const searchResults = document.getElementById('search-results');

const placesService = new google.maps.places.PlacesService(document.createElement('li'));

searchInput.addEventListener('input', function () {
    const query = this.value;

    // Create a Places API request
    const request = {
        query: query,
        fields: ['name', 'formatted_address'],
    };

    // Send the request to the Places API
    placesService.textSearch(request, function (results, status) {
        if (status === google.maps.places.PlacesServiceStatus.OK) {
            searchResults.innerHTML = '';
			
			var html;
            results.forEach(function (place) {
				
				$("<li class='loadMap' data-lat='"+place.geometry.location.lat()+"' data-lng='"+place.geometry.location.lng()+"' data-address='"+place.formatted_address+"'> <div class='f-14 text-truncate'> "+place.name+" </div> <div class='dark-gray f-12 text-truncate'>"+place.formatted_address+"</div> </li>").appendTo("#search-results"); 
				
                //const resultItem = document.createElement('li');
                //resultItem.textContent = place.name + ' - ' + place.formatted_address;
                //searchResults.appendChild(resultItem);
				
            });
        } else {
            searchResults.innerHTML = 'No results found';
        }
    });
});


// Click event to open the map popup
$(document).on('click','.loadMap',function (){	
	
	$('body').addClass('bodyOpacity');
	$('.ring').removeClass('d-none');
	
	var $this = $(this);
	
	setTimeout(function() { 
        
		$('#mapPopup').modal('show');
		
		var lat = parseFloat($this.attr('data-lat'));
		var lng = parseFloat($this.attr('data-lng'));
		var address = $this.attr('data-address');
		
		$('.mapAddressTitle').html(address);
		
		initMap(lat,lng);  // Initialize the map when the popup is opened
		
    }, 1000);	
	
});

// Click event to close the map popup
$(document).on('click','#closeMap',function (){	
	$('#mapPopup').modal('hide');
});

function initMap(dynamicLat,dynamicLng) {
	$('body').removeClass('bodyOpacity');
	$('.ring').addClass('d-none');
				
	
	var map = new google.maps.Map(document.getElementById('map'), {
		center: { lat: dynamicLat, lng: dynamicLng }, // Initial map center coordinates
		zoom: 16
	});
	
	
	
	var infoWindow = new google.maps.InfoWindow();
	
	// Add click event listener to the map
	map.addListener('click', function(event) {
		// Get the clicked location details
		var clickedLocation = {
			lat: event.latLng.lat(),
			lng: event.latLng.lng()
		};

		
		//alert(clickedLocation.lat);
		var imgUrl = '<?php echo @$BASE_URL."template1/img/marker.svg"?>';
		
		// Optionally, you can use the Geocoder to get the address
		var geocoder = new google.maps.Geocoder();
		geocoder.geocode({ location: clickedLocation }, function(results, status) {
			if (status === 'OK') {
				if (results[0]) {
					document.getElementById('locationDetails').innerHTML = '<img src="'+imgUrl+'"></img> Deliver to: ' + results[0].formatted_address;
				} else {
					alert('No results found');
				}
			} else {
				alert('Geocoder failed due to: ' + status);
			}
		});

		
	});
	
	
	
    var input = document.getElementById('searchInput');
    map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);

    var autocomplete = new google.maps.places.Autocomplete(input);
    autocomplete.bindTo('bounds', map);

    var infowindow = new google.maps.InfoWindow();
    var marker = new google.maps.Marker({
        map: map,
        anchorPoint: new google.maps.Point(0, -29)
    });
    // Try HTML5 geolocation.
	
	var imgUrl = '<?php echo @$BASE_URL."template1/img/marker.svg"?>';
    var lng = lat = '';
    if (navigator.geolocation) {
		
		
      navigator.geolocation.getCurrentPosition(function(position) {
        var pos = {
          lat: position.coords.latitude,
          lng: position.coords.longitude
        };
        lat = pos.lat;
        lng = pos.lng;
		
		//console.log(position);
		
        //infowindow.setPosition(pos);
        //infowindow.setContent('Location found.');
        //infowindow.open(map);
        map.setCenter(pos);
        var xht = new XMLHttpRequest();
        xht.onreadystatechange = function() {
            if(this.readyState == 4 && this.status == 200) {
                var place = JSON.parse(this.response).results;
				
				//alert(place[0].formatted_address);
				
				//console.log(place);
                //document.getElementById('locationDetails').innerHTML ='<img src="'+imgUrl+'"></img> Deliver to: ' +  place[0].formatted_address;
               
                marker.setVisible(false);
                marker.setIcon(({
                    url: 'https://maps.gstatic.com/mapfiles/place_api/icons/geocode-71.png',
                    size: new google.maps.Size(71, 71),
                    origin: new google.maps.Point(0, 0),
                    anchor: new google.maps.Point(17, 34),
                    scaledSize: new google.maps.Size(35, 35)
                }));
                //marker.setPosition(place.geometry.location);
                marker.setVisible(true);
				
				
				//alert('Here');
				 // Use the Geocoder to get country name
                var geocoder = new google.maps.Geocoder();
                geocoder.geocode({ 'location': pos }, function(results, status) {
                    if (status === google.maps.GeocoderStatus.OK) {
                        if (results[1]) {
                            var country = getCountry(results[1]);
                            //console.log('Latitude:', pos.lat);
                            //console.log('Longitude:', pos.lng);
                            //console.log('Country:', country);
							$('#country').val(country);
							$('#searchInput').val(pos.formatted_address);
                        }
                    } else {
                        console.error('Geocoder failed due to:', status);
                    }
                });
				
            }
        }
        xht.open('GET', 'https://maps.googleapis.com/maps/api/geocode/json?latlng='+lat+','+lng+'&sensor=false&key=AIzaSyBY5yu3upg7d8ZtsPGNVWuYn9kY8VmghUc', true);
        xht.send();

      }, function() {
        handleLocationError(true, infowindow, map.getCenter());
      });
    } else {
      // Browser doesn't support Geolocation
      handleLocationError(false, infowindow, map.getCenter());
    }

    autocomplete.addListener('place_changed', function() {
        infowindow.close();
        marker.setVisible(false);
        var place = autocomplete.getPlace();
        if (!place.geometry) {
            window.alert("Autocomplete's returned place contains no geometry");
            return;
        }

        // If the place has a geometry, then present it on a map.
        if (place.geometry.viewport) {
            map.fitBounds(place.geometry.viewport);
        } else {
            map.setCenter(place.geometry.location);
            map.setZoom(17);
        }
        marker.setIcon(({
            url: place.icon,
            size: new google.maps.Size(71, 71),
            origin: new google.maps.Point(0, 0),
            anchor: new google.maps.Point(17, 34),
            scaledSize: new google.maps.Size(35, 35)
        }));
        marker.setPosition(place.geometry.location);
        marker.setVisible(true);

        var address = '';
        if (place.address_components) {
            address = [
                (place.address_components[0] && place.address_components[0].short_name || ''), (place.address_components[1] && place.address_components[1].short_name || ''), (place.address_components[2] && place.address_components[2].short_name || '')
            ].join(' ');
        }

        infowindow.setContent('<div><strong>' + place.name + '</strong><br>' + address);
        infowindow.open(map, marker);
		
		//alert(address);
		//alert(place.address_components.length);
		
        //Location details
		
        for (var i = 0; i < place.address_components.length; i++) {
            if (place.address_components[i].types[0] == 'country') {
				//alert(place.address_components[i].types[0]);
                $('#country').val(place.address_components[i].long_name);
            }
        }
		
        /*  
	    document.getElementById('location').innerHTML = place.formatted_address;
        document.getElementById('lat').innerHTML = place.geometry.location.lat();
        document.getElementById('lon').innerHTML = place.geometry.location.lng(); 
		*/
		
		$('#map-helper-tooltip').css('display','none');
		//console.log(place);
		document.getElementById('locationDetails').innerHTML = '<img src="'+imgUrl+'"></img> Deliver to: ' + address;
    });
	
	
	
	// You can add markers, polygons, etc., as needed.
}


function handleLocationError(browserHasGeolocation, infoWindow, pos) {
infoWindow.setPosition(pos);
infoWindow.setContent(browserHasGeolocation ?
					  'Error: The Geolocation service failed.' :
					  'Error: Your browser doesn\'t support geolocation.');
infoWindow.open(map);
}


 function getCountry(result) {
	for (var i = 0; i < result.address_components.length; i++) {
		for (var j = 0; j < result.address_components[i].types.length; j++) {
			if (result.address_components[i].types[j] == 'country') {
				return result.address_components[i].long_name;
			}
		}
	}
	return null;
}


//searchStores

$(document).on('click','.searchStores',function (){	
	
	$('body').addClass('bodyOpacity');
	$('.ring').removeClass('d-none');
	
	setTimeout(function() { 
        
		var country = $('#country').val();
		var address = $('#searchInput').val();
		
		// Build the URL with parameters
		var redirectUrl = '<?php echo @$BASE_URL; ?>stores/' + country;

		// Redirect to the new page
		window.location.href = redirectUrl;
		
    }, 1000);	
	
});

</script>

<? foreach ($rsStores as $singleStore){  ?>
<script>
	$("#rateYoStores<? echo $singleStore['CustomerId']; ?>").rateYo({
		starWidth:"20px",
		rating:<? echo $singleStore['Rate']; ?>
	});
	$("#rateYoStores<? echo $singleStore['CustomerId']; ?>").rateYo('option', 'readOnly', true);


	$("#rateYoStores2501").rateYo({
		starWidth:"20px",
		rating:5
	});
	$("#rateYoStores2501").rateYo('option', 'readOnly', true);

</script>
<?	} ?>


