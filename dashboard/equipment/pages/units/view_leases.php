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
    <li class="breadcrumb-item active"><h1>Lease History</h1></li>
  </ol>

  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="mb-3">All Leases for This Equipment Unit</h5>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Customer</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th>Status</th>
              <th>Rates</th>
              <th>Mileage (Est/Actual)</th>
              <th>Total (Est/Final)</th>
              <th>View</th>

            </tr>
          </thead>
          <tbody id="leaseHistoryTable">
            <tr><td colspan="8">Loading...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="../../js/view_leases.js"> </script>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
</div>
</div>
