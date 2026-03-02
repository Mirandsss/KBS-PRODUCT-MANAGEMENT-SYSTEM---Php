<?php
include('config.php');
$data = array();
$labels = array();
$values = array();

// Get last 6 months sales
for ($i = 5; $i >= 0; $i--) {
    $month = date('M Y', strtotime("-$i months"));
    $labels[] = $month;
    
    $start_date = date('Y-m-01', strtotime("-$i months"));
    $end_date = date('Y-m-t', strtotime("-$i months"));
    
    $query = $conn->query("SELECT SUM(total_amount) as total FROM sales_list 
                          WHERE date(date_created) BETWEEN '$start_date' AND '$end_date'");
    $row = $query->fetch_assoc();
    $values[] = $row['total'] ? $row['total'] : 0;
}

echo json_encode(array('labels' => $labels, 'values' => $values));
?>