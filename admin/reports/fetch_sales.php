<?php
// fetch_sales.php - Sales data fetcher using config.php
header('Content-Type: text/html; charset=utf-8');

require_once('../../config.php');
require_once('../../classes/DBConnection.php');

try {
    $db = new DBConnection();
    $conn = $db->conn;
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
    $sales_data = [];

    if (!empty($start_date) && !empty($end_date)) {
        $query = $conn->prepare("SELECT id, sales_code, client, amount, date_created FROM sales_list WHERE date_created BETWEEN ? AND ? ORDER BY date_created DESC");
        if (!$query) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $query->bind_param("ss", $start_date, $end_date);
        $query->execute();
        $result = $query->get_result();
        $sales_data = $result->fetch_all(MYSQLI_ASSOC);
        $query->close();
    } else {
        $result = $conn->query("SELECT id, sales_code, client, amount, date_created FROM sales_list ORDER BY date_created DESC");
        if (!$result) {
            throw new Exception("Query failed: " . $conn->error);
        }
        $sales_data = $result->fetch_all(MYSQLI_ASSOC);
    }

    // Generate HTML table
    if (!empty($sales_data)) {
        echo '<table>';
        echo '<thead>';
        echo '<tr>';
        echo '<th>ID</th>';
        echo '<th>Sales Code</th>'; 
        echo '<th>Customer</th>';
        echo '<th>Amount</th>';
        echo '<th>Date Created</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        $total_amount = 0;
        foreach ($sales_data as $sale) {
            $total_amount += floatval($sale['amount']);
            echo '<tr>';
            echo '<td>' . htmlspecialchars($sale['id']) . '</td>';
            echo '<td>' . htmlspecialchars($sale['sales_code']) . '</td>';
            echo '<td>' . htmlspecialchars($sale['client']) . '</td>';
            echo '<td class="amount">₱' . number_format($sale['amount'], 2) . '</td>';
            echo '<td>' . date('M d, Y H:i', strtotime($sale['date_created'])) . '</td>';
            echo '</tr>';
        }
        echo '</tbody>';
        echo '<tfoot>';
        echo '<tr style="background-color: #f8f9fa; font-weight: bold;">';
        echo '<td colspan="3">Total</td>';
        echo '<td class="amount">₱' . number_format($total_amount, 2) . '</td>';
        echo '<td></td>';
        echo '</tr>';
        echo '</tfoot>';
        echo '</table>';
    } else {
        echo '<p>No sales data found for the selected date range.</p>';
    }

} catch (Exception $e) {
    echo '<p style="color: red;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
}
?>