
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
			<div data-test="show-guide" id="map-helper-tooltip" class="arrow_box text-left py-3 px-3 f16">Move the map and click on to your exact store location</div>
      </div>
      <div class="modal-footer">
	     <div class="w-100">
			<p id="locationDetails"></p>
		</div>
        <button type="button" class="btn btn-primary w-100 searchStores">Save Store Location</button>
      </div>
    </div>
  </div>
</div>



<script>


// Click event to open the map popup
$(document).on('click','#search-box-map-first',function (){	
	
	$('body').addClass('bodyOpacity');
	$('.ring').removeClass('d-none');
	
	var $this = $(this);
	
	setTimeout(function() { 
        
		$('#mapPopup').modal('show');
		
		var lat = '25.276987';
		var lng = '55.296249';
		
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
		$('#str_lat').val(event.latLng.lat());
		$('#str_long').val(event.latLng.lng());
					
		// Optionally, you can use the Geocoder to get the address
		var geocoder = new google.maps.Geocoder();
		geocoder.geocode({ location: clickedLocation }, function(results, status) {
			if (status === 'OK') {
				if (results[0]) {
					document.getElementById('locationDetails').innerHTML = '<img src="'+imgUrl+'"></img> Store Location: : ' + results[0].formatted_address;
					$('#searchInput').val(results[0].formatted_address);
					$('#search-box-map-first').val(results[0].formatted_address);
					
							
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
                //document.getElementById('locationDetails').innerHTML ='<img src="'+imgUrl+'"></img> Store Location: : ' +  place[0].formatted_address;
               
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
                            /* console.log('Latitude:', pos.lat);
                            console.log('Longitude:', pos.lng);
                            console.log('Country:', country); */
							$('#country').val(country);
							$('#str_lat').val(pos.lat);
							$('#str_long').val(pos.lng);
							$('#searchInput').val(pos.formatted_address);
							$('#search-box-map-first').val(pos.formatted_address);
					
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
		document.getElementById('locationDetails').innerHTML = '<img src="'+imgUrl+'"></img> Store Location: : ' + address;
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
	 
	var str_lat 	= $('#str_lat').val();
	var str_long 	= $('#str_long').val();
	var address 	= $('#search-box-map-first').val();
	
	$.ajax
	({ 
		url: site_url+'include/ajax/modules/store_address.php',
		data: {"str_lat": str_lat, "str_long": str_long, "address": address},
		type: 'post',
		dataType: 'JSON',
		success: function(result)
		{
		}
	});
	$('#mapPopup').modal('hide');	
	
});
</script>


