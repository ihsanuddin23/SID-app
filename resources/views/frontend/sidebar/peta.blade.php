<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Wilayah Desa Cikedokan</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .widget {
            background-color: white;
            margin: 20px auto;
            padding: 20px;
            max-width: 900px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .widget-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }

        #maps_cikedokan {
            height: 400px;
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .leaflet-control-layers-selector {
            margin-right: 5px;
        }

        .leaflet-container {
            font-size: 1rem;
        }

        .foliumtooltip {
            max-height: 200px;
            overflow-y: auto;
        }

        .foliumtooltip table {
            margin: auto;
        }

        .foliumtooltip tr {
            text-align: left;
        }

        .foliumtooltip th {
            padding: 2px;
            padding-right: 8px;
        }

        .search-tooltip {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 10;
            background-color: white;
            border: 1px solid rgba(0, 0, 0, 0.2);
            border-radius: 4px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 0;
            margin-top: 5px;
            width: 300px;
            max-height: 200px;
            overflow-y: auto;
            list-style: none;
        }

        .search-tooltip li {
            padding: 10px 15px;
            font-size: 14px;
            color: #333;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }

        .search-tooltip li:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .search-tooltip li:active {
            background-color: rgba(0, 0, 0, 0.1);
            color: #000;
        }

        .search-cancel {
            font-size: 20px;
            color: #999;
            cursor: pointer;
            position: absolute;
            top: 45%;
            right: 10px;
            transform: translateY(-50%);
        }

        .search-cancel:hover {
            color: #333;
        }

        /* Responsif untuk tampilan peta */
        @media (max-width: 768px) {
            #maps_cikedokan {
                height: 300px;
            }

            .widget {
                padding: 15px;
            }

            .widget-title {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="widget">
        <div class="widget-title">Peta Wilayah Desa Cikedokan</div>
        <div id="maps_cikedokan"></div>
    </div>
    <div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="infoModalLabel">Informasi Wilayah</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="modalContent">Informasi wilayah akan muncul di sini.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        getAPIDemografi();
        L_NO_TOUCH = false;
        L_DISABLE_3D = false;

        var maps_cikedokan = L.map("maps_cikedokan", {
            center: [-6.335308176296929, 107.08108500113212],
            crs: L.CRS.EPSG3857,
            zoom: 13,
            zoomControl: true,
            preferCanvas: false,
        });

        var tile_layer_371484c5fdafe1b3d9dc2dd007b04024 = L.tileLayer(
            "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                attribution: "Data by &copy; <a target='_blank' href='http://openstreetmap.org'>OpenStreetMap</a>, under <a target='_blank' href='http://www.openstreetmap.org/copyright'>ODbL</a>.",
                detectRetina: false,
                maxNativeZoom: 18,
                maxZoom: 18,
                minZoom: 0,
                opacity: 1,
                subdomains: "abc",
            }
        ).addTo(maps_cikedokan);

        function geo_json_52fb9820c019ba755c848e9fee7b4918_styler(feature) {
            return {
                "color": "red",
                "fillColor": "blue",
                "fillOpacity": 0.2,
                "weight": 3
            };
        }

        function geo_json_52fb9820c019ba755c848e9fee7b4918_onEachFeature(feature, layer) {
            layer.on({
                click: function() {
                    var wilayah = feature.properties.nmsls;
                    document.getElementById("modalContent").textContent = "Wilayah: " + wilayah;
                    $('#infoModal').modal('show');
                }
            });
        }

        var geo_json_52fb9820c019ba755c848e9fee7b4918 = L.geoJson(null, {
            onEachFeature: geo_json_52fb9820c019ba755c848e9fee7b4918_onEachFeature,
            style: geo_json_52fb9820c019ba755c848e9fee7b4918_styler,
        });

        function geo_json_52fb9820c019ba755c848e9fee7b4918_add(data) {
            geo_json_52fb9820c019ba755c848e9fee7b4918.addData(data).addTo(maps_cikedokan);
        }

        function getAPIDemografi() {
            $.ajax({
                url: "{{ url('api/demografi') }}",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    geo_json_52fb9820c019ba755c848e9fee7b4918_add(response);
                },
                error: function(xhr, status, error) {
                    alert("Gagal memuat data peta. Silakan coba lagi nanti.");
                    console.log("Error:", error);
                }
            });
        }

        geo_json_52fb9820c019ba755c848e9fee7b4918.bindTooltip(function(layer) {
            let div = L.DomUtil.create('div');
            let handleObject = feature => typeof(feature) == 'object' ? JSON.stringify(feature) : feature;
            let fields = ["nmsls", "nmketuart", "muatan", "nmkec", "nmdesa", "jm_kk", "laki_laki", "perempuan"];
            let aliases = ["SLS", "Ketua RT", "Muatan", "Kecamatan", "Desa", "Jumlah KK", "Laki-Laki", "Perempuan"];
            let table = '<table>' +
                String(
                    fields.map((v, i) =>
                        `<tr><th>${aliases[i]}</th><td>${handleObject(layer.feature.properties[v])}</td></tr>`)
                    .join('')
                ) + '</table>';
            div.innerHTML = table;
            return div
        }, {
            className: "foliumtooltip",
            sticky: true
        });

        var tile_layer_85461bb8d42a332f5493a1a627d66a2a = L.tileLayer(
            "https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}", {
                attribution: "Esri",
                detectRetina: false,
                maxNativeZoom: 18,
                maxZoom: 18,
                minZoom: 0,
                opacity: 1,
                subdomains: "abc",
            }
        ).addTo(maps_cikedokan);

        var layer_control_81ade1fbc58fbfda850b0cd051029005 = {
            base_layers: {
                "openstreetmap": tile_layer_371484c5fdafe1b3d9dc2dd007b04024,
                "Satellite Map": tile_layer_85461bb8d42a332f5493a1a627d66a2a,
            },
            overlays: {
                "CIKEDOKAN": geo_json_52fb9820c019ba755c848e9fee7b4918,
            },
        };

        L.control.layers(
            layer_control_81ade1fbc58fbfda850b0cd051029005.base_layers,
            layer_control_81ade1fbc58fbfda850b0cd051029005.overlays,
        ).addTo(maps_cikedokan);
    </script>
</body>

</html>
