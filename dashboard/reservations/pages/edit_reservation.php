<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php';
$reservation_id = $_GET['id'] ?? null;

if (!$reservation_id) {
  echo "<div class='container-fluid p-4'><h4>Invalid Reservation ID</h4></div>";
  exit;
}
?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">
<body>
<div class="d-flex" id="wrapper">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>
<div id="page-content-wrapper" class="w-100">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

<div class="container-fluid p-4">
  <h2>Edit Reservation #<?= htmlspecialchars($reservation_id) ?></h2>
  <form id="editReservationForm">
    <input type="hidden" id="reservation_id" value="<?= htmlspecialchars($reservation_id) ?>">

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
        <input type="number" id="quantity" class="form-control" required>
      </div>

      <div class="col-md-4">
        <label for="pickup_date">Pickup Date</label>
        <input type="date" id="pickup_date" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label for="yard_location">Yard Location</label>
        <select id="yard_location" class="form-control">
          <option value="Mainland Yard">Mainland Yard</option>
          <option value="Safeco Yard">Safeco Yard</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="priority">Priority</label>
        <select id="priority" class="form-control">
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
        </select>
      </div>

      <div class="col-md-6">
        <label for="notes">Customer Notes</label>
        <textarea id="notes" class="form-control" rows="3"></textarea>
      </div>
      <div class="col-md-6">
        <label for="internal_notes">Internal Notes</label>
        <textarea id="internal_notes" class="form-control" rows="3"></textarea>
      </div>
    </div>

    <hr>
    <h4>Edit Equipment Units</h4>
    <div class="row">
      <div class="col-md-6">
        <label for="unit_dropdown">Select Leased Units</label>
        <select id="unit_dropdown" class="form-control" multiple></select>
      </div>
      <div class="col-md-6">
        <label for="manual_unit_input">Manual Unit Numbers</label>
        <textarea id="manual_unit_input" class="form-control" rows="3"></textarea>
      </div>
    </div>

    <div class="mt-3">
      <h6>Selected Units:</h6>
      <ul id="selected_units_list" class="list-group mb-3"></ul>
    </div>

    <button type="submit" class="btn btn-success">Save Changes</button>
    <a href="view_reservation.php?id=<?= htmlspecialchars($reservation_id) ?>" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
<script src="/fleetforge/dashboard/reservations/js/edit_reservation.js"></script>
</body>
</html>
