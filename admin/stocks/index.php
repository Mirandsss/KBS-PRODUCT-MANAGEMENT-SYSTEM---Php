<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">List of Stocks</h3>
    </div>
    <div class="card-body">
        <div class="container-fluid">
            <table class="table table-bordered table-stripped">
                <colgroup>
                    <col width="5%">
                    <col width="20%">
                    <col width="15%">
                    <col width="30%">
                    <col width="10%">
                    <col width="20%">
                </colgroup>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item Name</th>
                        <th>Unit</th>
                        <th>Description</th>
                        <th>Available Stocks</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
$i = 1;
$qry = $conn->query("SELECT i.name, i.unit, i.description, 
    COALESCE(SUM(CASE WHEN sl.type = 1 THEN sl.quantity ELSE 0 END), 0) as initial_stock,
    COALESCE(SUM(CASE WHEN sl.type = 1 THEN sl.quantity ELSE 0 END), 0) - 
    COALESCE(SUM(CASE WHEN sl.type = 2 THEN sl.quantity ELSE 0 END), 0) 
    AS available 
    FROM item_list i 
    LEFT JOIN stock_list sl ON i.id = sl.item_id 
    GROUP BY i.name, i.unit, i.description 
    ORDER BY i.name DESC");

while($row = $qry->fetch_assoc()):
    $available = $row['available'];
    $initial_stock = $row['initial_stock'];

    // Stock Status Logic
    if ($available < 300) {
        $status = '<span class="text-warning">Low Stock</span>';
    } elseif ($available > 500) {
        $status = '<span class="text-success">Sufficient</span>';
    } else {
        $status = '<span class="text-info">Moderate</span>'; // For stocks between 300 and 500
    }
?>
    <tr>
        <td class="text-center"><?php echo $i++; ?></td>
        <td><?php echo $row['name'] ?></td>
        <td><?php echo $row['unit'] ?></td>
        <td><?php echo $row['description'] ?></td>
        <td class="text-right"><?php echo number_format($available) ?></td>
        <td class="text-center"><?php echo $status; ?></td>
    </tr>
<?php endwhile; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $('.table').dataTable();
    });
</script>
