<div class="reddit-card p-3 mb-3" id="geocalizacion-section">
    <h2 class="mb-2">Geocalización</h2>
    <p class="text-muted">Usa los botones para mostrar la ubicación de la universidad o para ingresar/usar tu ubicación.</p>

    <div class="mb-3">
        <button id="btn-universidad" class="btn btn-reddit btn-sm">Ubicación Universidad</button>
        <button id="btn-usuario" class="btn btn-outline-primary btn-sm">Ingresar/Usar mi ubicación</button>
        <span id="geo-status" style="margin-left:10px;color:#666;font-size:0.9em;"></span>
    </div>

    <div id="map" style="height:420px; border:1px solid #ddd; border-radius:6px;"></div>

    <!-- Leaflet CSS/JS (sin SRI para evitar bloqueo si hay mismatch) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Coordenadas reales de la universidad proporcionadas
            var universityLat = 20.4811801;
            var universityLng = -97.0972193;

            // Centro por defecto del mapa en la universidad
            var defaultLat = universityLat;
            var defaultLng = universityLng;

            var universityAddress = "A Boca de Lima, Cuauhtemoc, 93554 Boca de Lima, 93557 Gutiérrez Zamora, Ver.";

            var map = L.map('map').setView([defaultLat, defaultLng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            var userMarker = null;
            var uniMarker = null;

            var statusEl = document.getElementById('geo-status');

            function setStatus(text) {
                if (statusEl) statusEl.textContent = text;
            }

            function geocodeUniversity() {
                setStatus('Buscando ubicación universidad...');
                var url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(universityAddress) + '&email=dev@example.com';
                return fetch(url)
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (data && data.length > 0) {
                            universityLat = parseFloat(data[0].lat);
                            universityLng = parseFloat(data[0].lon);
                            setStatus('Ubicación universitaria encontrada.');
                            return true;
                        }
                        setStatus('No se encontró la dirección.');
                        return false;
                    })
                    .catch(function (err) {
                        console.warn('Error geocoding university address', err);
                        setStatus('Error al geocodificar.');
                        return false;
                    });
            }

            // No es necesario geocodificar al cargar porque ya tenemos coordenadas.
            setStatus('Ubicación universitaria precargada.');

            document.getElementById('btn-universidad').addEventListener('click', function () {
                var btn = this;
                btn.disabled = true;
                btn.textContent = 'Buscando...';
                // Si ya tenemos coordenadas, úsalas directamente
                if (universityLat && universityLng) {
                    btn.disabled = false;
                    btn.textContent = 'Ubicación Universidad';
                    if (uniMarker) map.removeLayer(uniMarker);
                    uniMarker = L.marker([universityLat, universityLng]).addTo(map).bindPopup('Universidad').openPopup();
                    map.setView([universityLat, universityLng], 15);
                    setStatus('Mostrando ubicación de la universidad.');
                    return;
                }
                // Si no, intentar geocodificar
                geocodeUniversity().then(function (ok) {
                    btn.disabled = false;
                    btn.textContent = 'Ubicación Universidad';
                    if (!ok || !universityLat || !universityLng) {
                        var tryManual = confirm('No se pudo ubicar automáticamente la universidad. ¿Quieres ingresar las coordenadas manualmente?');
                        if (tryManual) {
                            manualInput(true); // true = etiqueta Universidad
                        }
                        return;
                    }
                    if (uniMarker) map.removeLayer(uniMarker);
                    uniMarker = L.marker([universityLat, universityLng]).addTo(map).bindPopup('Universidad').openPopup();
                    map.setView([universityLat, universityLng], 15);
                    setStatus('Mostrando ubicación de la universidad.');
                });
            });

            document.getElementById('btn-usuario').addEventListener('click', function () {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function (pos) {
                        var lat = pos.coords.latitude;
                        var lng = pos.coords.longitude;
                        if (userMarker) map.removeLayer(userMarker);
                        userMarker = L.marker([lat, lng]).addTo(map).bindPopup('Tu ubicación').openPopup();
                        map.setView([lat, lng], 15);
                    }, function (err) {
                        manualInput();
                    });
                } else {
                    manualInput();
                }
            });

            function manualInput(asUniversity) {
                var input = prompt('Ingresa latitud y longitud separadas por coma (ej: 21.880,-102.291)');
                if (!input) return;
                var parts = input.split(',');
                if (parts.length !== 2) {
                    alert('Formato inválido. Usa lat,lng');
                    return;
                }
                var lat = parseFloat(parts[0].trim());
                var lng = parseFloat(parts[1].trim());
                if (isNaN(lat) || isNaN(lng)) {
                    alert('Coordenadas inválidas');
                    return;
                }
                if (asUniversity) {
                    universityLat = lat; universityLng = lng;
                    if (uniMarker) map.removeLayer(uniMarker);
                    uniMarker = L.marker([lat, lng]).addTo(map).bindPopup('Universidad (manual)').openPopup();
                    map.setView([lat, lng], 15);
                    setStatus('Ubicación de la universidad fijada manualmente.');
                } else {
                    if (userMarker) map.removeLayer(userMarker);
                    userMarker = L.marker([lat, lng]).addTo(map).bindPopup('Ubicación ingresada').openPopup();
                    map.setView([lat, lng], 15);
                }
            }
        });
    </script>
</div>
