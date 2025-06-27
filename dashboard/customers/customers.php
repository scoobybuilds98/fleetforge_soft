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
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Customers</h3>
    <a href="pages/create_customer.php" class="btn btn-primary">Create New Customer</a>
  </div>

  
    <table class="table table-bordered table-striped align-middle" id="customersTable">
      <thead class="table-light">
        <tr>
          <th>Name</th>
          <th>Company</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tfoot>
        <tr class="filter-row">
          <th><input type="text" class="form-control form-control-sm" placeholder="Name"></th>
          <th><input type="text" class="form-control form-control-sm" placeholder="Company"></th>
          <th><input type="text" class="form-control form-control-sm" placeholder="Email"></th>
          <th><input type="text" class="form-control form-control-sm" placeholder="Phone"></th>
          <th>
            <select class="form-select form-select-sm">
              <option value="">All</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="pending">Pending</option>
              <option value="suspended">Suspended</option>
            </select>
          </th>
          <th></th>
        </tr>
      </tfoot>
      <tbody></tbody>
    </table>
  
</div>


        </div>
        <script src="js/customers.js"></script>
       
    </div>
</div>
 <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
