<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
<div class="d-flex" id="wrapper">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>

    <div id="page-content-wrapper" class="w-100">
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Leases</h3>
        <a href="pages/create_lease.php" class="btn btn-primary">Create New Lease</a>
    </div>

   <!-- Active / Pending Leases -->
<h4>Active / Pending Leases</h4>
<div class="table-wrapper">
  <table class="table table-bordered table-striped align-middle" id="openLeasesTable">
    <colgroup>
      <col style="width: 10%">
      <col style="width: 30%">
      <col style="width: 20%">
      <col style="width: 15%">
      <col style="width: 10%">
      <col style="width: 15%">
    </colgroup>
    <thead class="table-light">
      <tr>
        <th>Contract #</th>
        <th>Customer</th>
        <th>Equipment</th>
        <th>Start</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tfoot>
      <tr class="filter-row">
        <th><input type="text" placeholder="Contract #" class="form-control form-control-sm" /></th>
        <th><input type="text" placeholder="Customer" class="form-control form-control-sm" /></th>
        <th><input type="text" placeholder="Unit" class="form-control form-control-sm" /></th>
        <th><input type="text" class="form-control form-control-sm date-filter" placeholder="Start Date" /></th>
        <th>
          <select class="form-select form-select-sm">
            <option value="">All</option>
            <option value="active">Active</option>
            <option value="pending">Pending</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
            <option value="deleted">Deleted</option>
          </select>
        </th>
        <th></th>
      </tr>
    </tfoot>
    <tbody></tbody>
  </table>
</div>

<!-- Closed Leases -->
<h4 class="mt-5">Closed Leases (Completed / Cancelled)</h4>
<div class="table-wrapper">
  <table class="table table-bordered table-striped align-middle" id="closedLeasesTable">
    <colgroup>
      <col style="width: 10%">
      <col style="width: 30%">
      <col style="width: 20%">
      <col style="width: 15%">
      <col style="width: 10%">
      <col style="width: 15%">
    </colgroup>
    <thead class="table-light">
      <tr>
        <th>Contract #</th>
        <th>Customer</th>
        <th>Equipment</th>
        <th>Start</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tfoot>
      <tr class="filter-row">
        <th><input type="text" placeholder="Contract #" class="form-control form-control-sm" /></th>
        <th><input type="text" placeholder="Customer" class="form-control form-control-sm" /></th>
        <th><input type="text" placeholder="Unit" class="form-control form-control-sm" /></th>
        <th><input type="text" class="form-control form-control-sm date-filter" placeholder="Start Date" /></th>
        <th>
          <select class="form-select form-select-sm">
            <option value="">All</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </th>
        <th></th>
      </tr>
    </tfoot>
    <tbody></tbody>
  </table>
</div>

<h4 class="mt-5">Deleted Leases</h4>
<div class="table-wrapper mt-3">
  <table class="table table-bordered table-striped align-middle" id="deletedLeasesTable">
    <colgroup>
      <col style="width: 10%">
      <col style="width: 30%">
      <col style="width: 20%">
      <col style="width: 15%">
      <col style="width: 10%">
      <col style="width: 15%">
    </colgroup>
    <thead class="table-light">
      <tr>
        <th>Contract #</th>
        <th>Customer</th>
        <th>Equipment</th>
        <th>Start</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tfoot>
      <tr class="filter-row">
        <th><input type="text" placeholder="Contract #" class="form-control form-control-sm" /></th>
        <th><input type="text" placeholder="Customer" class="form-control form-control-sm" /></th>
        <th><input type="text" placeholder="Unit" class="form-control form-control-sm" /></th>
        <th><input type="text" class="form-control form-control-sm date-filter" placeholder="Start Date" /></th>
        <th>
          <select class="form-select form-select-sm">
            <option value="">All</option>
            <option value="deleted">Deleted</option>
          </select>
        </th>
        <th></th>
      </tr>
    </tfoot>
    <tbody></tbody>
  </table>
</div>
</div>


    </div>
</div>

<script src="js/leases.js"></script>
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
</body>
</html>