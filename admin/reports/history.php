<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px; /* Reduced from 20px */
            color: #333;
        }
        h1 {
            color: #444;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .filters {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        label {
            font-weight: bold;
        }
        input[type="date"] {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            padding: 6px 12px;
            background: #4285f4;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #3367d6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .amount {
            text-align: right;
        }
        @media (max-width: 600px) {
            .filters {
                flex-direction: column;
                gap: 10px;
            }
            .filter-group {
                width: 100%;
            }
            input[type="date"] {
                width: 100%;
            }
            table {
                font-size: 14px;
            }
            th, td {
                padding: 8px 5px;
            }
        }
    </style>
</head>
<body>
    <h1>Monthly History Sales Report</h1>
    
    <div class="filters">
        <div class="filter-group">
            <label for="start_date">Start Date:</label>
            <input type="date" id="start_date">
        </div>
        
        <div class="filter-group">
            <label for="end_date">End Date:</label>
            <input type="date" id="end_date">
        </div>
        
        <button id="applyFilter">Filter</button>
    </div>
    
    <div id="salesTable">
        <!-- Sales data table will be dynamically loaded here -->
    </div>
    
    <script>
        // Set default dates
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            
            document.getElementById('start_date').value = firstDay.toISOString().split('T')[0];
            document.getElementById('end_date').value = today.toISOString().split('T')[0];
        });

        document.getElementById('applyFilter').addEventListener('click', function() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;

            if (!startDate || !endDate) {
                alert('Please select both start and end dates.');
                return;
            }

            const url = `<?php echo base_url ?>admin/reports/fetch_sales.php?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}`;

            fetch(url)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('salesTable').innerHTML = data;
                })
                .catch(error => {
                    console.error('Error fetching sales data:', error);
                    document.getElementById('salesTable').innerHTML = '<p>Error loading sales data. Please try again later.</p>';
                });
        });

        window.addEventListener('load', function() {
            fetch('<?php echo base_url ?>admin/reports/fetch_sales.php')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('salesTable').innerHTML = data;
                })
                .catch(error => {
                    console.error('Error loading sales data:', error);
                    document.getElementById('salesTable').innerHTML = '<p>Error loading sales data. Please try again later.</p>';
                });
        });
    </script>
</body>
</html>