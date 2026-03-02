<h1 class="">Welcome to <?php echo $_settings->info('name') ?></h1>
<hr>
<div class="row">
    <?php
    // First, fetch all counts at the beginning to avoid duplicate queries
    $po_count = $conn->query("SELECT COUNT(id) FROM `purchase_order_list`")->fetch_array()[0] ?? 0;
    $receiving_count = $conn->query("SELECT COUNT(id) FROM `receiving_list`")->fetch_array()[0] ?? 0;
    $bo_count = $conn->query("SELECT COUNT(id) FROM `back_order_list`")->fetch_array()[0] ?? 0;
    $return_count = $conn->query("SELECT COUNT(id) FROM `return_list`")->fetch_array()[0] ?? 0;
    $sales_count = $conn->query("SELECT COUNT(id) FROM `sales_list`")->fetch_array()[0] ?? 0;
    $suppliers_count = $conn->query("SELECT COUNT(id) FROM `supplier_list` WHERE `status` = 1")->fetch_array()[0] ?? 0;
    $items_count = $conn->query("SELECT COUNT(id) FROM `item_list` WHERE `status` = 1")->fetch_array()[0] ?? 0;
    $users_count = ($_settings->userdata('type') == 1) ? $conn->query("SELECT COUNT(id) FROM `users` WHERE id != 1")->fetch_array()[0] ?? 0 : 0;
    ?>
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-th-list"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">PO Records</span>
                <span class="info-box-number text-right"><?= number_format($po_count) ?></span>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-boxes"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Receiving Records</span>
                <span class="info-box-number text-right"><?= number_format($receiving_count) ?></span>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-exchange-alt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">BO Records</span>
                <span class="info-box-number text-right"><?= number_format($bo_count) ?></span>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-undo"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Return Records</span>
                <span class="info-box-number text-right"><?= number_format($return_count) ?></span>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-file-invoice-dollar"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Sales Records</span>
                <span class="info-box-number text-right"><?= number_format($sales_count) ?></span>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-navy elevation-1"><i class="fas fa-truck-loading"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Suppliers</span>
                <span class="info-box-number text-right"><?= number_format($suppliers_count) ?></span>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-lightblue elevation-1"><i class="fas fa-th-list"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Items</span>
                <span class="info-box-number text-right"><?= number_format($items_count) ?></span>
            </div>
        </div>
    </div>
    
    <?php if($_settings->userdata('type') == 1): ?>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-teal elevation-1"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Users</span>
                <span class="info-box-number text-right"><?= number_format($users_count) ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#monthlyTab">Monthly Statistics</a>
            </li>
            
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <!-- Monthly Statistics Tab -->
            <div class="tab-pane fade show active" id="monthlyTab">
                <div class="row">
                    <!-- Monthly Charts (same as before) -->
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title">Monthly Sales Records (<?= date('Y') ?>)</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlySalesChart" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title">Monthly Purchase Orders</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlyPOChart" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="card-title">Monthly Receiving Records</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlyReceivingChart" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title">Monthly Back Orders</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlyBOChart" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weekly Statistics Tab -->
            <div class="tab-pane fade" id="weeklyTab">
                <div class="row">
                    <!-- Weekly Charts -->
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title">Weekly Sales Records</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="weeklySalesChart" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title">Weekly Purchase Orders</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="weeklyPOChart" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="card-title">Weekly Receiving Records</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="weeklyReceivingChart" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title">Weekly Back Orders</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="weeklyBOChart" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Get monthly data (existing code)
$current_year = date('Y');
$monthly_data = [
    'sales' => [],
    'po' => [],
    'receiving' => [],
    'bo' => []
];

for ($i = 1; $i <= 12; $i++) {
    // Sales
    $query = $conn->query("SELECT COUNT(id) as count FROM `sales_list` 
                          WHERE YEAR(date_created) = '$current_year' 
                          AND MONTH(date_created) = '$i'");
    $monthly_data['sales'][$i] = $query ? $query->fetch_assoc()['count'] ?? 0 : 0;
    
    // Purchase Orders
    $query = $conn->query("SELECT COUNT(id) as count FROM `purchase_order_list` 
                          WHERE YEAR(po_date) = '$current_year' 
                          AND MONTH(po_date) = '$i'");
    $monthly_data['po'][$i] = $query ? $query->fetch_assoc()['count'] ?? 0 : 0;
    
    // Receiving
    $query = $conn->query("SELECT COUNT(id) as count FROM `receiving_list` 
                          WHERE YEAR(date_created) = '$current_year' 
                          AND MONTH(date_created) = '$i'");
    $monthly_data['receiving'][$i] = $query ? $query->fetch_assoc()['count'] ?? 0 : 0;
    
    // Back Orders
    $query = $conn->query("SELECT COUNT(id) as count FROM `back_order_list` 
                          WHERE YEAR(date_created) = '$current_year' 
                          AND MONTH(date_created) = '$i'");
    $monthly_data['bo'][$i] = $query ? $query->fetch_assoc()['count'] ?? 0 : 0;
}

// Get weekly data for current month
$weekly_data = [
    'sales' => [],
    'po' => [],
    'receiving' => [],
    'bo' => []
];

// Get weeks for current month
$current_month = date('n');
$weeks_in_month = ceil(date('t') + date('w', strtotime(date('Y-m-01')) - 1) / 7);

for ($week = 1; $week <= $weeks_in_month; $week++) {
    $start_date = date('Y-m-d', strtotime("$current_year-$current_month-01 +".($week-1)." weeks"));
    $end_date = date('Y-m-d', strtotime($start_date.' +6 days'));
    
    // Sales
    $query = $conn->query("SELECT COUNT(id) as count FROM `sales_list` 
                          WHERE date_created BETWEEN '$start_date' AND '$end_date'");
    $weekly_data['sales'][$week] = $query ? $query->fetch_assoc()['count'] ?? 0 : 0;
    
    // Purchase Orders
    $query = $conn->query("SELECT COUNT(id) as count FROM `purchase_order_list` 
                          WHERE po_date BETWEEN '$start_date' AND '$end_date'");
    $weekly_data['po'][$week] = $query ? $query->fetch_assoc()['count'] ?? 0 : 0;
    
    // Receiving
    $query = $conn->query("SELECT COUNT(id) as count FROM `receiving_list` 
                          WHERE date_created BETWEEN '$start_date' AND '$end_date'");
    $weekly_data['receiving'][$week] = $query ? $query->fetch_assoc()['count'] ?? 0 : 0;
    
    // Back Orders
    $query = $conn->query("SELECT COUNT(id) as count FROM `back_order_list` 
                          WHERE date_created BETWEEN '$start_date' AND '$end_date'");
    $weekly_data['bo'][$week] = $query ? $query->fetch_assoc()['count'] ?? 0 : 0;
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    
    // Generate week labels (Week 1, Week 2, etc.)
    const weeklyLabels = [];
    <?php for ($i = 1; $i <= $weeks_in_month; $i++): ?>
        weeklyLabels.push('Week <?= $i ?>');
    <?php endfor; ?>
    
    // Common chart options
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0,
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.y.toLocaleString();
                    }
                }
            }
        }
    };

    // Monthly Charts (existing code)
    new Chart(document.getElementById('monthlySalesChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Sales',
                data: [<?= implode(',', $monthly_data['sales']) ?>],
                backgroundColor: 'rgba(40, 167, 69, 0.7)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            }]
        },
        options: chartOptions
    });

    new Chart(document.getElementById('monthlyPOChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Purchase Orders',
                data: [<?= implode(',', $monthly_data['po']) ?>],
                backgroundColor: 'rgba(23, 162, 184, 0.7)',
                borderColor: 'rgba(23, 162, 184, 1)',
                borderWidth: 1
            }]
        },
        options: chartOptions
    });

    new Chart(document.getElementById('monthlyReceivingChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Receiving',
                data: [<?= implode(',', $monthly_data['receiving']) ?>],
                backgroundColor: 'rgba(255, 193, 7, 0.7)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 1
            }]
        },
        options: chartOptions
    });

    new Chart(document.getElementById('monthlyBOChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Back Orders',
                data: [<?= implode(',', $monthly_data['bo']) ?>],
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1
            }]
        },
        options: chartOptions
    });

    // Weekly Charts
    new Chart(document.getElementById('weeklySalesChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: weeklyLabels,
            datasets: [{
                label: 'Sales',
                data: [<?= implode(',', $weekly_data['sales']) ?>],
                backgroundColor: 'rgba(40, 167, 69, 0.7)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            }]
        },
        options: chartOptions
    });

    new Chart(document.getElementById('weeklyPOChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: weeklyLabels,
            datasets: [{
                label: 'Purchase Orders',
                data: [<?= implode(',', $weekly_data['po']) ?>],
                backgroundColor: 'rgba(23, 162, 184, 0.7)',
                borderColor: 'rgba(23, 162, 184, 1)',
                borderWidth: 1
            }]
        },
        options: chartOptions
    });

    new Chart(document.getElementById('weeklyReceivingChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: weeklyLabels,
            datasets: [{
                label: 'Receiving',
                data: [<?= implode(',', $weekly_data['receiving']) ?>],
                backgroundColor: 'rgba(255, 193, 7, 0.7)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 1
            }]
        },
        options: chartOptions
    });

    new Chart(document.getElementById('weeklyBOChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: weeklyLabels,
            datasets: [{
                label: 'Back Orders',
                data: [<?= implode(',', $weekly_data['bo']) ?>],
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1
            }]
        },
        options: chartOptions
    });
});
</script>