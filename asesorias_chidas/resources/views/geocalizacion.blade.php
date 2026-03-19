@extends('layouts.app')

@section('titulo', 'Geocalización')

@section('contenido')
<div class="reddit-container">
    <div class="reddit-card p-3 mb-3">
        <h2 class="mb-2">Geocalización</h2>
        <p class="text-muted">Usa los botones para mostrar la ubicación de la universidad o para ingresar/usar tu ubicación.</p>

        <div class="mb-3">
            <button id="btn-universidad" class="btn btn-reddit btn-sm">Ubicación Universidad</button>
            <button id="btn-usuario" class="btn btn-outline-primary btn-sm">Ingresar/Usar mi ubicación</button>
        </div>

        <div id="map" style="height:500px; border:1px solid #ddd; border-radius:6px;"></div>
    </div>
</div>

<!-- Leaflet CSS/JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-sA+e2Hf6t8b4g1g9w3g2Q0w8yY7w4e1kYwFvVx0zRQo=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-o9N1j8kQxX2wQfQv1x4a6s9Gv0YbQ7s2o8p2uDkq3R0=" crossorigin=""></script>
@extends('layouts.app')

@section('titulo', 'Geocalización')

@section('contenido')
<div class="reddit-container">
    @include('partials.geocalizacion_section')
</div>

@endsection
            }
            var lat = parseFloat(parts[0].trim());
            var lng = parseFloat(parts[1].trim());
            if (isNaN(lat) || isNaN(lng)) {
                alert('Coordenadas inválidas');
                return;
            }
            if (userMarker) map.removeLayer(userMarker);
            userMarker = L.marker([lat, lng]).addTo(map).bindPopup('Ubicación ingresada').openPopup();
            map.setView([lat, lng], 15);
        }
    });
</script>

@endsection
