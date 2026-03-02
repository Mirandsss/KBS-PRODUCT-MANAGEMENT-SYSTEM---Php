<?php
// IMPORTANT: Adjust the path to correctly point to your config file.
// Since this file is in 'admin/', the config is one level up in 'sms/'.
require_once('../config.php'); 

// Database credentials from your config file
// Ensure these constants are defined in your ../config.php file:
// DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME
$host = DB_SERVER;
$username = DB_USERNAME;
$password = DB_PASSWORD;
$database_name = DB_NAME;

// List of tables to back up their structure AND full data for sales records.
// In this case, only sales_list is selected for a full dump.
$tables = array('sales_list');

// Connect to the database
$conn = new mysqli($host, $username, $password, $database_name);
if ($conn->connect_error) {
    // Stop the script and report error if connection fails
    die("Connection failed: " . $conn->connect_error);
}

// Build the SQL script string
$sqlScript = "-- Sales Backup for Database: " . $database_name . "\n";
$sqlScript .= "-- Generated on: " . date("Y-m-d H:i:s") . "\n\n";

// === 1. Backup Structure and Data for Primary Sales Tables (sales_list) ===
foreach ($tables as $table) {
    // Get table structure (CREATE TABLE statement)
    $sqlScript .= "-- --------------------------------------------------------\n";
    $sqlScript .= "-- Table structure for table `$table`\n";
    $sqlScript .= "-- --------------------------------------------------------\n";
    $sqlScript .= "DROP TABLE IF EXISTS `$table`;\n"; // Add DROP for safe restore

    $query_structure = "SHOW CREATE TABLE `$table`";
    $result_structure = $conn->query($query_structure);
    $row_structure = $result_structure->fetch_row();
    $sqlScript .= $row_structure[1] . ";\n\n";

    // Get table data
    $query_data = "SELECT * FROM `$table`";
    $result_data = $conn->query($query_data);

    if ($result_data->num_rows > 0) {
        $sqlScript .= "-- Dumping data for table `$table`\n";
        
        // Prepare insert statements
        while ($row = $result_data->fetch_assoc()) {
            $sqlScript .= "INSERT INTO `$table` VALUES(";
            $first = true;
            foreach ($row as $value) {
                if (!$first) {
                    $sqlScript .= ", ";
                }
                if (isset($value)) {
                    // Escape string to handle quotes and special characters
                    $sqlScript .= "'" . $conn->real_escape_string($value) . "'";
                } else {
                    $sqlScript .= "NULL";
                }
                $first = false;
            }
            $sqlScript .= ");\n";
        }
        $sqlScript .= "\n";
    }
}

// === 2. Add Sold Items Data from stock_list (type = 2) ===
$sqlScript .= "\n\n-- Data from stock_list for sold items (type = 2 - OUT)\n";
$query_stock = "SELECT * FROM stock_list WHERE `type` = 2";
$result_stock = $conn->query($query_stock);

if($result_stock->num_rows > 0){
    while($row = $result_stock->fetch_assoc()){
        // Build INSERT statement with explicit columns
        $sqlScript .= "INSERT INTO stock_list (`id`, `item_id`, `quantity`, `unit`, `price`, `total`, `type`, `date_created`) VALUES(";
        $sqlScript .= "'" . $conn->real_escape_string($row['id']) . "', ";
        $sqlScript .= "'" . $conn->real_escape_string($row['item_id']) . "', ";
        $sqlScript .= "'" . $conn->real_escape_string($row['quantity']) . "', ";
        $sqlScript .= "'" . $conn->real_escape_string($row['unit']) . "', ";
        $sqlScript .= "'" . $conn->real_escape_string($row['price']) . "', ";
        $sqlScript .= "'" . $conn->real_escape_string($row['total']) . "', ";
        $sqlScript .= "'2', "; // Force type = 2 for OUT/Sale
        $sqlScript .= "'" . $conn->real_escape_string($row['date_created']) . "'";
        $sqlScript .= ");\n";
    }
}


$conn->close();

// === 3. Force File Download ===
if (!empty($sqlScript)) {
    // Set file name
    $backup_file_name = $database_name . '_sales_backup_' . date("Y-m-d_H-i-s") . '.sql';
    
    // Set headers to force the download dialogue
    header('Content-Type: application/octet-stream');
    header("Content-Transfer-Encoding: Binary");
    header("Content-disposition: attachment; filename=\"" . $backup_file_name . "\"");
    
    // Output the SQL script content
    echo $sqlScript;
    exit;
}
?>