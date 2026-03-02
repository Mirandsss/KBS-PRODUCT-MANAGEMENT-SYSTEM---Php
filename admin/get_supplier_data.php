<?php
include('config.php');
$data = array();

$suppliers = $conn->query("SELECT id, name FROM supplier_list WHERE status = 1");
while($supplier = $suppliers->fetch_assoc()) {
    $supplier_data = array(
        'name' => $supplier['name'],
        'scores' => array(
            rand(70, 100), // On-Time Delivery
            rand(70, 100), // Product Quality
            rand(70, 100), // Pricing
            rand(70, 100), // Communication
            rand(70, 100)  // Support
        )
    );
    $data['suppliers'][] = $supplier_data;
}

echo json_encode($data);
?>