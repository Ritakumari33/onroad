<!DOCTYPE html>
<html>
<head>
  <title>Nearby Petrol Pumps</title>
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places"></script>
  <style>
    #map {
      height: 100vh;
      width: 100%;
    }
  </style>
</head>
<body>

<h2 style="text-align:center;">Nearby Petrol Pumps (within 500 meters)</h2>
<div id="map"></div>

<script>
  let map, service, infowindow;

  function initMap() {
    // Get user's current location
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function(position) {
        const userLocation = new google.maps.LatLng(position.coords.latitude, position.coords.longitude);

        map = new google.maps.Map(document.getElementById('map'), {
          center: userLocation,
          zoom: 15
        });

        // Marker for user's location
        new google.maps.Marker({
          position: userLocation,
          map: map,
          title: "You are here"
        });

        const request = {
          location: userLocation,
          radius: 500, // 500 meters
          type: ['gas_station'] // Petrol pump
        };

        service = new google.maps.places.PlacesService(map);
        service.nearbySearch(request, callback);

      }, function() {
        alert("Geolocation failed. Please allow location access.");
      });
    } else {
      alert("Geolocation is not supported by this browser.");
    }
  }

  function callback(results, status) {
    if (status === google.maps.places.PlacesServiceStatus.OK) {
      for (let i = 0; i < results.length; i++) {
        createMarker(results[i]);
      }
    }
  }

  function createMarker(place) {
    const marker = new google.maps.Marker({
      map: map,
      position: place.geometry.location,
      title: place.name
    });

    google.maps.event.addListener(marker, 'click', function() {
      if (!infowindow) {
        infowindow = new google.maps.InfoWindow();
      }
      infowindow.setContent(place.name);
      infowindow.open(map, marker);
    });
  }

  window.onload = initMap;
</script>

</body>
</html>