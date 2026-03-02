<?php
include('config.php');
header('Content-Type: application/json');

$query = $conn->query("SELECT 
    SUM(status = 1) as active,
    SUM(status = 1 AND quantity <= reorder_level) as low_stock,
    SUM(status = 1 AND quantity = 0) as out_of_stock
    FROM item_list");

$row = $query->fetch_assoc();

echo json_encode([
    'labels' => ['Active', 'Low Stock', 'Out of Stock'],
    'datasets' => [[
        'data' => [
            (int)$row['active'],
            (int)$row['low_stock'],
            (int)$row['out_of_stock']
        ],
        'backgroundColor' => [
            'rgba(40, 167, 69, 0.7)',
            'rgba(255, 193, 7, 0.7)',
            'rgba(220, 53, 69, 0.7)'
        ]
    ]]
]);
?>