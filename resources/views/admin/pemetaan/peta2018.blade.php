@extends('layouts.master')
@section('content')

    <style type="text/css">
    .leaflet-tooltip.no-background{
        background: transparent;
        border:0;
        box-shadow: none;
        font-size:10px;
    }
    </style>
    <div id="app">
    <div class="main-wrapper">
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Peta Penyebaran Pneumonia Balita 2018</h1>
          </div>
          <div class="section-body">
            <div class="row mt-4">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <div class="float-left">
                        <select class="form-control" id="selectMap">
                            <option value="2016">2016</option>
                            <option value="2017">2017</option>
                            <option value="2018" selected>2018</option>
                            <option value="2019">2019</option>
                        </select>
                    </div>
                    <div class="float-left ml-3 mt-1">
                        <span class="badge badge-success p-2">Rendah</span>
                        <span class="badge badge-warning p-2">Sedang</span>
                        <span class="badge badge-danger p-2">Tinggi</span>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div id="map" style="height: 440px;"></div>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>

@endsection

@push('scripts')
<script type="text/javascript">
    document.getElementById('selectMap').onchange = function() {
        var year = this.value;
        var routes = {
            '2016': '{{ route("home") }}',
            '2017': '{{ route("peta2017") }}',
            '2018': '{{ route("peta2018") }}',
            '2019': '{{ route("peta2019") }}'
        };
        window.location.href = routes[year];
    }

    var peta = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    });

    var map = L.map('map', {
        center: [-7.1524786, 111.8869293],
        zoom: 11.4,
        layers: [peta]
    });

    var api = '{{ url("/api/clustering2018") }}';
    var dataCluster = [];

    getData();

    function getColor(kluster) {
        if (kluster == 1) return "#00ff00";
        if (kluster == 2) return "#ffff00";
        if (kluster == 3) return "#ff0000";
        return "#cccccc";
    }

    function style(f) {
        var kecamatan = f.properties.kecamatan;
        var result = dataCluster[kecamatan];
        if (!result) return { weight: 0.5, opacity: 1, color: 'white', fillOpacity: 0.3, fillColor: '#ccc' };
        return {
            weight: 0.5, opacity: 1, color: 'white', dashArray: '5',
            fillOpacity: 0.8, fillColor: getColor(result.cluster)
        };
    }

    function highlightFeature(e) {
        var layer = e.target;
        layer.setStyle({ weight: 2, color: '#f00', dashArray: '', fillOpacity: 0.9 });
        if (!L.Browser.ie && !L.Browser.opera && !L.Browser.edge) layer.bringToFront();
    }

    function resetHighlight(e) {
        e.target.setStyle({ weight: 0.5, opacity: 1, color: 'white', dashArray: '3', fillOpacity: 0.8 });
    }

    function onEachFeature(f, layer) {
        layer.on({ mouseover: highlightFeature, mouseout: resetHighlight });
        var kecamatan = f.properties.kecamatan;
        var data = dataCluster[kecamatan];
        var popupContent = '<b>' + kecamatan + '</b>';
        if (data) popupContent += '<br>Kategori: <b>' + data.kategori + '</b>';
        layer.bindPopup(popupContent);
        layer.bindTooltip(kecamatan, { permanent: true, direction: "center", className: "no-background" });
    }

    function getData() {
        $.ajax({
            url: api,
            dataType: 'JSON',
            success: function(data) {
                for (var i = 0; i < data.length; i++) {
                    dataCluster[data[i].kecamatan] = data[i];
                }
                $.getJSON("{{ asset('assets') }}/bojonegoro.geojson", function(data_coordinate) {
                    L.geoJSON(data_coordinate, { onEachFeature: onEachFeature, style: style }).addTo(map);
                }).fail(function(err) { console.log("GeoJSON error:", err); });
            },
            error: function(err) { console.log("API error:", err); }
        });
    }
</script>
@endpush