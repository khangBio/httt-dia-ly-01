<?php
$conn = new mysqli('localhost', 'root', '', 'gisdatabase');
if ($conn->connect_error) {
    die('Kết nối thất bại: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$typeLabels = [
    'KhachSan' => 'Khách sạn',
    'NhaHang'  => 'Nhà hàng'
];

$locations = [];
$result = $conn->query('SELECT Name, Latitude, Longitude, Image, Type FROM locations');
while ($row = $result->fetch_assoc()) {
    $locations[] = [
        'name'  => $row['Name'],
        'lat'   => (float) $row['Latitude'],
        'lng'   => (float) $row['Longitude'],
        'image' => $row['Image'],
        'type'  => $row['Type'],
        'label' => isset($typeLabels[$row['Type']]) ? $typeLabels[$row['Type']] : $row['Type']
    ];
}
$result->free();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>BaiTap15_LocationMarkers</title>
    <link rel="stylesheet" href="leaflet/leaflet.css">
    <link rel="stylesheet" href="style.css">
    <script src="leaflet/leaflet.js"></script>
    <style>
        .pin {
            width: 18px; height: 18px;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 0 4px rgba(0,0,0,.6);
        }
        .pin-KhachSan { background: #1e6fd9; }
        .pin-NhaHang  { background: #e0302a; }
        .popup-img { width: 180px; display: block; margin-top: 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <div id="left"></div>
    <div id="map"></div>
    <div id="right"></div>

    <script>
        var map = new L.map('map', { center: [10.0345, 105.7870], zoom: 14 });
        map.addLayer(new L.TileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://openstreetmap.org">OpenStreetMap</a> contributors'
        }));

        var locations = <?php echo json_encode($locations, JSON_UNESCAPED_UNICODE); ?>;
        var group = L.featureGroup().addTo(map);

        function makeIcon(type) {
            return L.divIcon({
                className: '',
                html: '<div class="pin pin-' + type + '"></div>',
                iconSize: [18, 18],
                iconAnchor: [9, 9],
                popupAnchor: [0, -10]
            });
        }

        function esc(s) {
            return String(s).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        locations.forEach(function (loc) {
            var html = '<b>' + esc(loc.name) + '</b><br>' +
                       'Loại: ' + esc(loc.label) +
                       '<img class="popup-img" src="images/' + encodeURIComponent(loc.image) + '" alt="' + esc(loc.name) + '">';

            var marker = L.marker([loc.lat, loc.lng], {
                title: loc.name,
                icon: makeIcon(loc.type)
            }).bindPopup(html);

            group.addLayer(marker);
        });

        if (locations.length) {
            map.fitBounds(group.getBounds(), { padding: [40, 40] });
        }

        document.getElementById('right').innerHTML =
            '<b>Chú thích</b><br>' +
            '<span class="pin pin-KhachSan" style="display:inline-block"></span> Khách sạn<br>' +
            '<span class="pin pin-NhaHang" style="display:inline-block"></span> Nhà hàng';
    </script>
</body>
</html>