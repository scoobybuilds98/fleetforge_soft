<?php
include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
<div class="d-flex" id="wrapper">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>
<div id="page-content-wrapper" class="w-100">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

<div class="container-fluid p-4">
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active"><h1>View Equipment Unit</h1></li>
  </ol>

<a href="view_leases.php" class="btn btn-outline-primary mb-4" id="leaseHistoryBtn">
  View Lease History
</a>


  <div id="unitDetails" class="table-responsive">
<?php if (!empty($unit['cvi_document'])): ?>
  <p><strong>CVI Document:</strong>
    <a href="<?= $unit['cvi_document'] ?>" target="_blank">View PDF</a>
  </p>
<?php endif; ?>


<?php if (!empty($unit['registration_document'])): ?>
  <p><strong>Registration Document:</strong> <a href="<?= $unit['registration_document'] ?>" target="_blank">View PDF</a></p>
<?php endif; ?>

</div>
</div>

<script src="../../js/view_unit.js"></script>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>


</div>
</div>
