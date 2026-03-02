<?php
include('config.php');
header('Content-Type: application/json');

$data = [];
$labels = [];
$values = [];

for ($i = 5; $i >= 0; $i--) {
    $month = date('M Y', strtotime("-$i months"));
    $start = date('Y-m-01', strtotime("-$i months"));
    $end = date('Y-m-t', strtotime("-$i months"));
    
    $query = $conn->query("SELECT COUNT(*) as count FROM purchase_order_list 
                          WHERE date_created BETWEEN '$start' AND '$end'");
    $row = $query->fetch_assoc();
    
    $labels[] = $month;
    $values[] = (int)$row['count'];
}

echo json_encode([
    'labels' => $labels,
    'datasets' => [[
        'label' => 'Purchase Orders',
        'data' => $values,
        'backgroundColor' => 'rgba(23, 162, 184, 0.7)'
    ]]
]);
?>