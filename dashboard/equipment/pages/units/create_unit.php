<?php
include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php');
?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
<div class="d-flex" id="wrapper">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>
<div id="page-content-wrapper" class="w-100">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

<div class="container-fluid p-4">
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active"><h1>Create Equipment Unit</h1></li>
  </ol>

  <form id="createUnitForm">
    <div class="row">
    <div class="col-md-4 mb-3">
    <label for="status">Status</label>
      <select name="status" class="form-control">
        <option value="available">Available</option>
        <option value="reserved">Reserved</option>
        <option value="on_lease">On Lease</option>
        <option value="maintenance">Maintenance</option>
        <option value="inactive">Inactive</option>
      </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Template</label>
        <select name="template_id" id="template_id" class="form-control" required>
          <option value="">Select Template</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Unit Number</label>
        <input type="text" name="unit_number" class="form-control" required>
      </div>

      <div class="col-md-4 mb-3">
        <label>VIN</label>
        <input type="text" name="vin" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
  <label for="mileage" class="form-label">Mileage</label>
  <input type="number" class="form-control" name="mileage" id="mileage" placeholder="Enter mileage (optional)">
      </div>
      
      <div class="col-md-4 mb-3">
        <label>GPS Device ID</label>
        <input type="text" name="gps_device_id" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Tracking Provider</label>
        <select name="tracking_provider" class="form-control">
          <option value="Samsara">Samsara</option>
          <option value="Geotab">Geotab</option>
          <option value="None">None</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Ownership Type</label>
        <select name="ownership_type" class="form-control">
          <option value="">Select</option>
          <option value="owned">Owned</option>
          <option value="leased">Leased</option>
          <option value="brokered">Brokered</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Owner Company (Customer)</label>
        <select name="owner_company_id" class="form-control">
          <option value="">Select Customer</option>
          <!-- You can populate dynamically from API -->
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Yard Location</label>
        <select name="yard_location" class="form-control">
          <option value="">Select Yard</option>
          <option value="Mainland Yard" selected>Mainland Yard</option>
          <option value="Safeco Yard">Safeco Yard</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Wheel Size</label>
        <input type="text" name="wheel_size" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Tire Size</label>
        <input type="text" name="tire_size" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Axle Count</label>
        <input type="number" name="axle_count" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Length (ft)</label>
        <input type="number" name="length_ft" step="0.01" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Height (ft)</label>
        <input type="number" name="height_ft" step="0.01" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>License Plate</label>
        <input type="text" name="license_plate" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>License State</label>
        <input type="text" name="license_state" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Registration Expiry</label>
        <input type="date" name="registration_expiry" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>CVI Expiry</label>
        <input type="date" name="cvi_expiry" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>MVI Expiry</label>
        <input type="date" name="mvi_expiry" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Insurance Expiry</label>
        <input type="date" name="insurance_expiry" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>MVI Interval (days)</label>
        <input type="number" name="mvi_interval_days" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>CVI Interval (days)</label>
        <input type="number" name="cvi_interval_days" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Registration Interval (days)</label>
        <input type="number" name="registration_interval_days" class="form-control">
      </div>

<div class="col-md-4 mb-3">
  <label>Tags</label>
  <select name="tags[]" class="form-control" multiple>
    <option value="In Service">In Service</option>
    <option value="Maintenance">Maintenance</option>
    <option value="Total Loss">Total Loss</option>
    <option value="Out of Service">Out of Service</option>
    <option value="Ready for Lease">Ready for Lease</option>
    <option value="Under Inspection">Under Inspection</option>
    <option value="Damaged">Damaged</option>
    <option value="Decommissioned">Decommissioned</option>
  </select>
  <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple.</small>
</div>

      <div class="col-md-12 mb-3">
        <label>Inspection Notes</label>
        <textarea name="inspection_notes" class="form-control" rows="2"></textarea>
      </div>

      <div class="col-md-12 mb-3">
        <label>Additional Notes</label>
        <textarea name="notes" class="form-control" rows="2"></textarea>
      </div>


      <div class="col-md-6 mb-3">
  <label>Upload CVI Document (PDF)</label>
  <input type="file" name="cvi_document" accept="application/pdf" class="form-control">
</div>

<div class="col-md-6 mb-3">
  <label>Upload Registration Document (PDF)</label>
  <input type="file" name="registration_document" accept="application/pdf" class="form-control">
</div>


    </div>
    <button type="submit" class="btn btn-success">Create Unit</button>
  </form>
</div>

<script src="../../js/create_unit.js" ></script>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
</div>
</div>
