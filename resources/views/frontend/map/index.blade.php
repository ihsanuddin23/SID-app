@extends('frontend.master')

@section('content')
    <main class="main">
        <!-- Page Title tetap sama -->
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Map Desa Cikedokan</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Map Desa Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>

        @include('frontend.layanan-mandiri.index')

        <!-- Container peta -->
        <div class="container my-4">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card map-card shadow-lg border-0">
                        <div class="card-header text-center">
                            <h5 class="mb-0">Peta Wilayah Desa Cikedokan</h5>
                        </div>
                        <div class="card-body p-0">
                            <div id="map"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Styling tambahan -->
    <style>
        /* Animasi fadeIn untuk card */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Card peta dengan tampilan modern */
        .map-card {
            border-radius: 15px;
            overflow: hidden;
            animation: fadeIn 1s ease-in-out;
            border: 1px solid #e0e0e0;
        }

        .card-header {
            background: #060606;
            padding: 15px;
            font-size: 1.25rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h5 {
            color: #fff;
        }

        /* Map container dengan efek hover */
        #map {
            height: 600px;
            border: 5px solid #fff;
            border-top: none;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #map:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
        }

        /* Search control styling */
        .leaflet-control-search {
            z-index: 1100;
        }

        .leaflet-control-search input {
            border: 2px solid #ff416c;
            border-radius: 4px;
            padding: 4px 8px;
            background: #fff;
            font-weight: bold;
            transition: border-color 0.3s ease;
        }

        .leaflet-control-search input:focus {
            border-color: #ff4b2b;
        }

        .leaflet-control-search button {
            background: #ff416c;
            border: none;
            color: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background 0.3s ease;
        }

        .leaflet-control-search button:hover {
            background: #ff4b2b;
        }

        /* Styling popup detail */
        .leaflet-popup-content-wrapper {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .leaflet-popup-tip {
            background: #fff;
        }

        .leaflet-popup-content {
            font-family: 'Segoe UI', sans-serif;
            font-size: 0.9rem;
            color: #333;
            margin: 8px;
        }

        /* Optional: custom tooltip styling */
        .leaflet-tooltip {
            background: rgba(0, 0, 0, 0.75);
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 6px 8px;
            font-size: 0.9rem;
        }
    </style>
@endsection

@section('scripts')
    <script>
        console.log("L.Control.Search:", L.Control.Search);

        var allLatLongData = @json($allLatLong);
        console.log("Data semua koordinat:", allLatLongData);

        // Inisialisasi peta
        var map = L.map('map', {
            zoomSnap: 0.5,
            zoomDelta: 0.5,
            fadeAnimation: true,
            attributionControl: false
        }).setView([0, 0], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        var featureGroup = L.featureGroup();

        if (allLatLongData && allLatLongData.length) {
            allLatLongData.forEach(function(data) {
                // Konversi koordinat dari [lng, lat] ke [lat, lng]
                var coordinates = data.coordinates.map(function(coord) {
                    return [coord[1], coord[0]];
                });

                var polygon = L.polygon(coordinates, {
                    color: 'blue',
                    weight: 3,
                    opacity: 0.8,
                    fillOpacity: 0.5
                }).addTo(featureGroup);

                // Format nama ketua RT: huruf awal kapital, sisanya kecil
                var formattedNamaKetua = data.nama_ketua_rt.charAt(0).toUpperCase() +
                    data.nama_ketua_rt.slice(1).toLowerCase();

                polygon.myData = data;
                polygon.options.searchText = 'Dusun ' + data.no_dusun +
                    ' - RW ' + data.nomor_rw +
                    ' - RT ' + data.nomor_rt +
                    ' | Total KK: ' + data.total +
                    ' | Total Warga: ' + data.total_warga;

                // Buat konten detail untuk popup
                var detailContent = '<b>Wilayah</b>: Dusun ' + data.no_dusun +
                    ' - RW ' + data.nomor_rw +
                    ' - RT ' + data.nomor_rt +
                    '<br><b>Ketua RT</b>: ' + formattedNamaKetua +
                    '<br><b>Total KK</b>: ' + data.total +
                    '<br><b>Total Warga</b>: ' + data.total_warga +
                    '<br><b>Kecamatan</b>: Cikarang barat' +
                    '<br><b>Desa</b>: Cikedokan';
                // Simpan konten detail ke properti custom
                polygon.myPopup = detailContent;

                // Bind tooltip (opsional)
                polygon.bindTooltip(detailContent, {
                    sticky: true,
                    direction: 'top'
                });

                polygon.on('mouseover', function(e) {
                    this.openTooltip(e.latlng);
                    this.setStyle({
                        fillOpacity: 0.7,
                        color: "#ff5733"
                    });
                });

                polygon.on('mouseout', function(e) {
                    this.closeTooltip();
                    this.setStyle({
                        fillOpacity: 0.5,
                        color: "blue"
                    });
                });
            });

            featureGroup.addTo(map);
            map.fitBounds(featureGroup.getBounds(), {
                animate: true,
                duration: 1.5
            });
            // Sesuaikan level zoom untuk tampilan lebih in (zoom in)
            map.setZoom(map.getZoom() - 0.5);
        } else {
            console.error("Tidak ada data koordinat yang tersedia.");
        }

        if (typeof L.Control.Search === 'function') {
            var searchControl = new L.Control.Search({
                layer: featureGroup,
                propertyName: 'searchText',
                initial: false,
                zoom: 16,
                marker: false,
                textPlaceholder: 'Cari Dusun, RW, RT, Ketua RT, Total KK atau Total Warga...'
            });
            map.addControl(searchControl);

            searchControl.on('search:locationfound', function(e) {
                // Reset style untuk seluruh polygon (opsional)
                featureGroup.eachLayer(function(layer) {
                    layer.setStyle({
                        color: 'blue',
                        fillOpacity: 0.5
                    });
                });
                // Highlight polygon yang ditemukan
                e.layer.setStyle({
                    color: '#28a745', // warna hijau
                    fillOpacity: 0.9
                });
                // Buka popup dengan informasi detail
                e.layer.bindPopup(e.layer.myPopup).openPopup();
            });
        } else {
            console.error("L.Control.Search tidak tersedia. Pastikan plugin leaflet-search sudah termuat.");
        }
    </script>
@endsection
