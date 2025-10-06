<?php
header('Content-Type: application/json');
include('../../admincp/modules/config.php');

$query = isset($_POST['query']) ? $_POST['query'] : '';
$results = [];

if (strlen($query) >= 2) {
    $query = mysqli_real_escape_string($conn, $query);
    $sql = "SELECT id, ten_san_pham, gia_ban, hinh_anh 
            FROM san_pham 
            WHERE ten_san_pham LIKE '%$query%' 
            ORDER BY ten_san_pham 
            LIMIT 10";
    
    $result = mysqli_query($conn, $sql);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = [
            'id' => $row['id'],
            'ten_san_pham' => htmlspecialchars($row['ten_san_pham']),
            'gia_ban' => (int)$row['gia_ban'],
            'hinh_anh' => htmlspecialchars($row['hinh_anh'])
        ];
    }
}

mysqli_close($conn);
echo json_encode($results);
?>