<?php

include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">
<?php echo "<!-- MODAL CHECK -->"; ?>

<body>
<div class="d-flex" id="wrapper">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>

    <div id="page-content-wrapper" class="w-100">
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

        <div class="container-fluid p-4">
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active"><h1> Customer Profile</h1></li>
            </ol>
          
        <div id="customerInfo" class="card p-4 mb-4"></div>

        <!-- <div class="container-fluid p-4"> -->
        <div class="container-fluid p-4">
        <h3 class="mb-3">Lease History</h3>

  <div class="table-wrapper">
    <table class="table table-bordered table-striped align-middle" id="customerLeaseHistoryTable">
      <thead class="table-light">
        <tr>
          <th>Lease ID</th>
          <th>Equipment</th>
          <th>Start</th>
          <th>End</th>
          <th>Status</th>
          <th>Est. / Final</th>
          <th>View</th>
        </tr>
      </thead>
        <tfoot>
          <tr class="filter-row">
            <th><input type="text" class="form-control form-control-sm" placeholder="Lease ID"></th>
            <th><input type="text" class="form-control form-control-sm" placeholder="Equipment"></th>
            <th><input type="date" class="form-control form-control-sm"></th> <!-- Start Date -->
            <th><input type="date" class="form-control form-control-sm"></th> <!-- End Date -->
            <th>
              <select class="form-select form-select-sm">
                <option value="">All</option>
                <option value="active">Active</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </th>
            <th></th>
            <th></th>
          </tr>
        </tfoot>
      <tbody id="customerLeaseTable">
        <tr><td colspan="7" class="text-muted text-center">Loading leases...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<div class="container-fluid p-4">
  <h1 class="mt-4">Custom Lease Rates</h1>
  <div class="card mt-3 shadow-sm">
    <div class="table-wrapper">
      <table class="table table-bordered table-striped align-middle" id="customRatesTable">
        <thead class="table-light">
          <tr>
            <th>Lease ID</th>
            <th>Equipment</th>
            <th>Start</th>
            <th>End</th>
            <th>Daily</th>
            <th>Weekly</th>
            <th>Monthly</th>
            <th>Mileage Rate</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tfoot>
          <tr class="filter-row">
            <th><input type="text" class="form-control form-control-sm" placeholder="Lease ID"></th>
            <th><input type="text" class="form-control form-control-sm" placeholder="Equipment"></th>
            <th><input type="date" class="form-control form-control-sm"></th>
            <th><input type="date" class="form-control form-control-sm"></th>
            <th><input type="number" class="form-control form-control-sm" placeholder="Daily"></th>
            <th><input type="number" class="form-control form-control-sm" placeholder="Weekly"></th>
            <th><input type="number" class="form-control form-control-sm" placeholder="Monthly"></th>
            <th><input type="number" class="form-control form-control-sm" placeholder="Mileage"></th>
            <th><input type="text" class="form-control form-control-sm" placeholder="Notes"></th>
          </tr>
        </tfoot>
        <tbody id="customPricingHistory">
          <tr><td colspan="9" class="text-muted text-center">Loading custom lease rates...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>



      <div class="mb-3">
        <strong>Tags:</strong>
        <div id="customerTags" class="mt-2"></div>
      </div>

        <div class="card p-4 mb-4">
          <h5>Documents</h5>
          <p class="text-muted">Document upload and tracking will appear here.</p>
        </div>
        </div>
      </div>

        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
    </div>
</div>
<script src="../js/view_customer.js"></script>
