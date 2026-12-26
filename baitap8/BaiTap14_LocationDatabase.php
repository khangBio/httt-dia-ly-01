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

$result = $conn->query('SELECT Name, Latitude, Longitude, Image, Type FROM locations ORDER BY Type, Name');
$total  = $result->num_rows;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>BaiTap14_LocationDatabase</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; vertical-align: middle; }
        th { background: #2c6fbb; color: #fff; }
        tr:nth-child(even) { background: #f2f2f2; }
        img { height: 60px; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Danh sách địa điểm (<?php echo $total; ?>)</h2>
    <table>
        <tr>
            <th>STT</th>
            <th>Tên</th>
            <th>Loại</th>
            <th>Vĩ độ</th>
            <th>Kinh độ</th>
            <th>Hình ảnh</th>
            <th>Bản đồ</th>
        </tr>
        <?php
        $i = 1;
        while ($row = $result->fetch_assoc()) {
            $type = isset($typeLabels[$row['Type']]) ? $typeLabels[$row['Type']] : $row['Type'];
            $osm  = 'https://www.openstreetmap.org/?mlat=' . $row['Latitude'] . '&mlon=' . $row['Longitude'] . '#map=17/' . $row['Latitude'] . '/' . $row['Longitude'];
        ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($row['Name']); ?></td>
            <td><?php echo htmlspecialchars($type); ?></td>
            <td><?php echo $row['Latitude']; ?></td>
            <td><?php echo $row['Longitude']; ?></td>
            <td><img src="images/<?php echo htmlspecialchars($row['Image']); ?>" alt="<?php echo htmlspecialchars($row['Name']); ?>"></td>
            <td><a href="<?php echo $osm; ?>" target="_blank">Xem</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
<?php
$result->free();
$conn->close();
?>