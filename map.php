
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
			<input type="hidden" id="country">
			<input type="hidden" id="isoCode">
			<input type="hidden" id="latitude">
			<input type="hidden" id="longitude">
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
				
                //console.log(place);

                //var isoCountryCode = '';


                //var isoCountryCode = getIsoCountryCode(place);
				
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

        var geocoder = new google.maps.Geocoder();

        var latlng = {lat: lat, lng: lng, enableHighAccuracy: true};

        geocoder.geocode({'location': latlng}, function (results, status) {
            if (status === 'OK') {
                if (results[0]) {
                    var isoCountryCode = getIsoCountryCode(results[0]);
					$('#isoCode').val(isoCountryCode);

                } 
            } 
        });

		$('.mapAddressTitle').html(address);
		
        $('#latitude').val(lat);
        $('#longitude').val(lng);
       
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

		$('#latitude').val(event.latLng.lat());
		$('#longitude').val(event.latLng.lng());
		

		//alert(clickedLocation.lat);
		var imgUrl = '<?php echo @$BASE_URL."template1/img/marker.svg"?>';
		
		// Optionally, you can use the Geocoder to get the address
		var geocoder = new google.maps.Geocoder();
		geocoder.geocode({ location: clickedLocation }, function(results, status) {
			if (status === 'OK') {
				if (results[0]) {
					document.getElementById('locationDetails').innerHTML = '<img src="'+imgUrl+'"></img> Deliver to: ' + results[0].formatted_address;
					$('#searchInput').val(results[0].formatted_address);
					
					var isoCountryCode = getIsoCountryCode(results[0]);
					$('#isoCode').val(isoCountryCode);
							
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
							//alert(pos.lat);
							
							$('#latitude').val(pos.lat);
							$('#longitude').val(pos.lng);
							$('#country').val(country);
							$('#searchInput').val(pos.formatted_address);
                        
							var isoCountryCode = getIsoCountryCode(results[0]);
							//alert(isoCountryCode);
							
							$('#isoCode').val(isoCountryCode);
						}
                    } else {
                        console.error('Geocoder failed due to:', status);
                    }
                });
				
            }
        }
        //xht.open('GET', 'https://maps.googleapis.com/maps/api/geocode/json?latlng='+lat+','+lng+'&sensor=false&key=AIzaSyBY5yu3upg7d8ZtsPGNVWuYn9kY8VmghUc', true);
        //xht.send();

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
		
		var latitude = place.geometry.location.lat();
        var longitude = place.geometry.location.lng();
		
		$('#latitude').val(latitude);
		$('#longitude').val(longitude);
		
		//alert('999');
        var isoCountryCode = getIsoCountryCode(place);
		$('#isoCode').val(isoCountryCode);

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
 function getIsoCountryCode(result) {
	for (var i = 0; i < result.address_components.length; i++) {
		for (var j = 0; j < result.address_components[i].types.length; j++) {
			if (result.address_components[i].types[j] == 'country') {
				return result.address_components[i].short_name;
			}
		}
	}
	return null;
}

//searchStores

$(document).on('click','.searchStores',function (){	
	
	$('body').addClass('bodyOpacity');
	$('.ring').removeClass('d-none');
	 
	var country = $('#isoCode').val();
	var address = $('#searchInput').val();
	var latitude = $('#latitude').val();
	var longitude = $('#longitude').val();
	
	$.ajax
	({ 
		url: site_url+'include/ajax/modules/store_session.php',
		data: {"address": address, "latitude": latitude, "longitude": longitude},
		type: 'post',
		dataType: 'JSON',
		success: function(result)
		{
		}
	});
	
	setTimeout(function() { 
       
		// Build the URL with parameters
		var redirectUrl = '<?php echo @$BASE_URL; ?>shop/stores/' + country;

		// Redirect to the new page
		window.location.href = redirectUrl;
		
    }, 1000);	
	
});


function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition);

    } else { 
        alert( "Geolocation is not supported by this browser.");
    }
}

function showPosition(position) {
    
    $('#mapPopup').modal('show');
		
    var lat = parseFloat(position.coords.latitude);
    var lng = parseFloat(position.coords.longitude);
    
    console.log(position);
    console.log(lat);
    console.log(lng);

    var newLocation = {lat: lat, lng: lng, enableHighAccuracy: true};

    var address =  geocodeLatLng(newLocation);

    initMap(lat,lng);  // Initialize the map when the popup is opened

}

    function geocodeLatLng(latlng) {
            var geocoder = new google.maps.Geocoder();

            geocoder.geocode({'location': latlng}, function (results, status) {
                if (status === 'OK') {
                    if (results[0]) {
                        //console.log(results);
                        // Display the address in an alert (you can modify this part to suit your UI)
                        $('.mapAddressTitle').html(results[0].formatted_address);
                        //console.log('Latitude: ' + latlng.lat + ', Longitude: ' + latlng.lng;
                    } 
                } 
            });
        }




</script>


