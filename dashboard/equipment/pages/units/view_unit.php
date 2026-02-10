<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
  <div class="d-flex" id="wrapper">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>

    <div id="page-content-wrapper" class="w-100">
      <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

      <div class="container-fluid p-4">
        <h3 class="mb-4">View Equipment Unit</h3>
<!-- Lease History -->
<div class="card mt-4 shadow-sm">
  <div class="card-header bg-light">
    <strong>Lease History</strong>
  </div>
  <div class="table-wrapper">
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>Contract #</th>
          <th>Customer</th>
          <th>Dates</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="leaseHistoryBody">
        <tr><td colspan="4" class="text-muted text-center">Loading...</td></tr>
      </tbody>
    </table>
  </div>
</div>



<!-- Unit Details Table -->
<div class="d-flex justify-content-center">
  <div id="unitDetails" class="w-100"></div>
</div>


        <!-- Status History -->
        <div class="view-section">
          <h5>Status Change History</h5>
          <div class="table-wrapper">
            <table class="table table-bordered table-striped" id="statusChangeTable">
              <thead class="table-light">
                <tr>
                  <th>Old Status</th>
                  <th>New Status</th>
                  <th>Changed By</th>
                  <th>Reason</th>
                  <th>Lease</th>
                  <th>Timestamp</th>
                </tr>
              </thead>
              <tbody id="statusChangeBody">
                <tr><td colspan="6" class="text-muted text-center">Loading...</td></tr>
              </tbody>
            </table>
          </div>
        </div>


      </div>

      <script src="../../js/view_unit.js"></script>
      <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
    </div>
  </div>
</body>
</html>
