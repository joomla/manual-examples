import {LeafletMap, TileLayer, Marker} from "https://cdn.jsdelivr.net/npm/leaflet@2.0.0-alpha.1/dist/leaflet.js";

const params = Joomla.getOptions('com_example.mapParams');
let markersDisplayed = [];  // the Markers which are currently shown on the map
let map;

// Draw the map
if (params.locationDefined) {
    const latitude = parseFloat(params.latitude);
    const longitude = parseFloat(params.longitude);
    const zoom = parseInt(params.zoom);

    map = new LeafletMap('map').setView([latitude, longitude], zoom);

    new TileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    const marker = new Marker([latitude, longitude]).addTo(map)
        .bindPopup(params.landmark)
        .openPopup();
    markersDisplayed.push(marker);
} else {
    document.getElementById("map").innerText = Joomla.Text._("COM_EXAMPLE_LANDMARK_LOCATION_NOT_DEFINED");
}

// Set up onclick event on the search button - to find landmarks within the current map area
const searchButton = document.getElementById('search-map');
if (searchButton) {
    searchButton.addEventListener('click', search);
}

// Handle the onclick event on the search button
// by sending an Ajax request with the current map bounds
async function search(event) {
    if (!map) return;
    
    // Form the URL parameters for the Ajax request
    const params = new URLSearchParams();
    params.append("option", "com_example");
    params.append("task", "ajax.mapsearch");
    params.append("format", "json");
    const token = Joomla.getOptions('csrf.token', '');
    if (token) {
        params.append(token, '1');
    }
    // Find the map bounds using the leaflet API, and add to URL parameters
    const bounds = map.getBounds();
    params.append("west", bounds.getWest());
    params.append("east", bounds.getEast());
    params.append("north", bounds.getNorth());
    params.append("south", bounds.getSouth());

    try {
        const response = await fetch(`index.php?${params}`);
        
        if (!response.ok) {  // HTTP response status code outside 200 to 299
            Joomla.renderMessages({"error": [`Ajax Response status ${response.status} ${response.statusText}`]});
            console.log(response);
            return;
        }

        const result = await response.json();
        console.log(result);
        if (!result.success) {  // this is set within the server JsonResponse call
            Joomla.renderMessages({"error": [result.message]});
        } else {  // all is good!
            updateMarkers(result.data);
        }
        
    } catch (error) {  // can occur eg if there's a javascript syntax error
        Joomla.renderMessages({"error": ['exception caught', error.message]});
        console.error(error);
    }
}

function updateMarkers(data) {
    // Clear previously searched markers before adding new ones
    markersDisplayed.forEach(marker => marker.remove());
    markersDisplayed = [];

    // Add the new markers to the map
    data.forEach(location => {
        const popupContent = document.createElement('div');
        popupContent.textContent = location.title;  // this will escape the string passed down
        console.log(location.latitude, location.longitude, popupContent.textContent);
        const marker = new Marker([parseFloat(location.latitude), parseFloat(location.longitude)])
            .addTo(map)
            .bindPopup(popupContent);
        markersDisplayed.push(marker);
    });
}