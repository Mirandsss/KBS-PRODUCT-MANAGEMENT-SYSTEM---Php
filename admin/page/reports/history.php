<?php
// admin/pages/reports/history.php
require_once('../../includes/header.php');

// Check permissions
if($_settings->userdata('type') != 1){
  echo '<script>alert("You don\'t have permission");location.href="'.base_url.'admin"</script>';
  exit;
}
?>

<div class="content py-3">
  <div class="card card-outline card-primary rounded-0 shadow">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-history mr-2"></i> Transaction History Report</h3>
    </div>
    <div class="card-body">
      <?php include('../../includes/reports/history_report.php'); ?>
    </div>
  </div>
</div>

<?php require_once('../../includes/footer.php'); ?>