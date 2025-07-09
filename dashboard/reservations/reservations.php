<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">
<body>
<div class="d-flex" id="wrapper">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>
<div id="page-content-wrapper" class="w-100">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

<div class="container-fluid p-4">
  <h2 class="mb-4">Create Reservation</h2>
  <form id="reservationForm">
    <div class="row">
      <div class="col-md-4">
        <label for="contact_name">Contact Name</label>
        <select id="contact_name" class="form-control" required></select>
      </div>
      <div class="col-md-4">
        <label for="company_name">Company Name</label>
        <select id="company_name" class="form-control" required></select>
      </div>
      <div class="col-md-4">
        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity" class="form-control" min="1" required>
      </div>

      <div class="col-md-4">
        <label for="pickup_date">Pickup Date</label>
        <input type="date" id="pickup_date" name="pickup_date" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label for="yard_location">Yard Location</label>
        <select id="yard_location" name="yard_location" class="form-control">
          <option value="Mainland Yard">Mainland Yard</option>
          <option value="Safeco Yard">Safeco Yard</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="purpose">Purpose</label>
        <input type="text" id="purpose" name="purpose" class="form-control">
      </div>

      <div class="col-md-6">
        <label for="notes">Customer Notes</label>
        <textarea id="notes" name="notes" class="form-control" rows="3"></textarea>
      </div>
      <div class="col-md-6">
        <label for="internal_notes">Internal Notes</label>
        <textarea id="internal_notes" name="internal_notes" class="form-control" rows="3"></textarea>
      </div>
    </div>

    <hr>
    <h4>Select Equipment Units</h4>
    <div class="row">
      <div class="col-md-6">
        <label for="unit_dropdown">Select Leased Units</label>
        <select id="unit_dropdown" class="form-control" multiple></select>
      </div>
      <div class="col-md-6">
        <label for="manual_unit_input">Manually Enter Unit Numbers</label>
        <textarea id="manual_unit_input" class="form-control" rows="3" placeholder="Enter one per line"></textarea>
      </div>
    </div>

    <div class="mt-3">
      <h6>Selected Units:</h6>
      <ul id="selected_units_list" class="list-group mb-3"></ul>
    </div>

    <button type="submit" class="btn btn-primary">Create Reservation</button>
  </form>
</div>

<div class="container-fluid p-4">
  <h2 class="mb-4">Reservations Overview</h2>

  <h5>Equipment In (Pending / Confirmed)</h5>
  <div class="table-wrapper mb-5">
    <table id="reservationsInTable" class="table table-bordered">
      <thead>
        <tr>
          <th>Status</th>
          <th>Customer</th>
          <th>Quantity</th>
          <th>Pickup Date</th>
          <th>Yard</th>
          <th>Notes</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tfoot class="filter-row">
        <tr>
          <th><input type="text" placeholder="Status"></th>
          <th><input type="text" placeholder="Customer"></th>
          <th><input type="text" placeholder="Qty"></th>
          <th><input type="text" placeholder="Pickup"></th>
          <th><input type="text" placeholder="Yard"></th>
          <th><input type="text" placeholder="Notes"></th>
          <th></th>
        </tr>
      </tfoot>
      <tbody></tbody>
    </table>
  </div>

  <h5>Equipment Out (Completed)</h5>
  <div class="table-wrapper">
    <table id="reservationsOutTable" class="table table-bordered">
      <thead>
        <tr>
          <th>Status</th>
          <th>Customer</th>
          <th>Quantity</th>
          <th>Pickup Date</th>
          <th>Yard</th>
          <th>Notes</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tfoot class="filter-row">
        <tr>
          <th><input type="text" placeholder="Status"></th>
          <th><input type="text" placeholder="Customer"></th>
          <th><input type="text" placeholder="Qty"></th>
          <th><input type="text" placeholder="Pickup"></th>
          <th><input type="text" placeholder="Yard"></th>
          <th><input type="text" placeholder="Notes"></th>
          <th></th>
        </tr>
      </tfoot>
      <tbody></tbody>
    </table>
  </div>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
<script src="/fleetforge/dashboard/reservations/js/reservations.js"></script>
</body>
</html>
