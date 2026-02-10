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
    <li class="breadcrumb-item active"><h1>Edit Equipment Unit</h1></li>
  </ol>

  <form id="editUnitForm">
    <input type="hidden" name="id" id="unit_id">
<label for="status">Status</label>

<select name="status" id="status" class="form-control">
  <option value="" disabled>Select current status</option>
  <option value="available">Available</option>
  <option value="reserved">Reserved</option>
  <option value="on_lease">On Lease</option>
  <option value="maintenance">Maintenance</option>
  <option value="inactive">Inactive</option>
</select>
<div class="mb-2">
  <button type="button" class="btn btn-sm btn-outline-warning" onclick="enableStatusOverride()">Unlock Status Manually</button>
  <small class="text-muted d-block">Use only in emergencies — requires justification.</small>
</div>

<div class="mb-3 d-none" id="statusReasonBox">
  <label for="status_override_reason">Reason for Status Change</label>
  <textarea name="status_override_reason" id="status_override_reason" class="form-control" rows="2" placeholder="Explain why you're changing the unit status manually..." ></textarea>
</div>

    <div class="row">
      <div class="col-md-4 mb-3">
        <label>Template</label>
        <select name="template_id" id="template_id" class="form-control" ></select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Unit Number</label>
        <input type="text" name="unit_number" id="unit_number" class="form-control" required>
      </div>

      <div class="col-md-4 mb-3">
        <label>VIN</label>
        <input type="text" name="vin" id="vin" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Mileage</label>
        <input type="number" name="mileage" id="mileage" class="form-control">
      </div>


      <div class="col-md-4 mb-3">
        <label>GPS Device ID</label>
        <input type="text" name="gps_device_id" id="gps_device_id" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Tracking Provider</label>
        <select name="tracking_provider" id="tracking_provider" class="form-control">
          <option value="Samsara">Samsara</option>
          <option value="Geotab">Geotab</option>
          <option value="None">None</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Ownership Type</label>
        <select name="ownership_type" id="ownership_type" class="form-control">
          <option value="owned">Owned</option>
          <option value="leased">Leased</option>
          <option value="brokered">Brokered</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Owner Company</label>
        <input type="number" name="owner_company_id" id="owner_company_id" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Yard Location</label>
        <select name="yard_location" id="yard_location" class="form-control">
          <option value="Mainland Yard">Mainland Yard</option>
          <option value="Safeco Yard">Safeco Yard</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Wheel Size</label>
        <input type="text" name="wheel_size" id="wheel_size" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Tire Size</label>
        <input type="text" name="tire_size" id="tire_size" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Axle Count</label>
        <input type="number" name="axle_count" id="axle_count" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>License Plate</label>
        <input type="text" name="license_plate" id="license_plate" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>License State</label>
        <input type="text" name="license_state" id="license_state" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>CVI Expiry</label>
        <input type="date" name="cvi_expiry" id="cvi_expiry" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Registration Expiry</label>
        <input type="date" name="registration_expiry" id="registration_expiry" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>MVI Expiry</label>
        <input type="date" name="mvi_expiry" id="mvi_expiry" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Insurance Expiry</label>
        <input type="date" name="insurance_expiry" id="insurance_expiry" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>MVI Interval (days)</label>
        <input type="number" name="mvi_interval_days" id="mvi_interval_days" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>CVI Interval (days)</label>
        <input type="number" name="cvi_interval_days" id="cvi_interval_days" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Registration Interval (days)</label>
        <input type="number" name="registration_interval_days" id="registration_interval_days" class="form-control">
      </div>

      <div class="col-md-4 mb-3">
        <label>Tags</label>
        <select name="tags[]" id="tags" class="form-control" multiple>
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

      <div class="col-md-6 mb-3">
        <label>Inspection Notes</label>
        <textarea name="inspection_notes" id="inspection_notes" class="form-control"></textarea>
      </div>

      <div class="col-md-6 mb-3">
        <label>Additional Notes</label>
        <textarea name="notes" id="notes" class="form-control"></textarea>
      </div>
    </div>

    
<div class="col-md-6 mb-3">
  <label>Upload CVI Document (PDF)</label>
  <input type="file" name="cvi_document" id="cvi_document" class="form-control" accept="application/pdf">
</div>

<div class="col-md-6 mb-3">
  <label>Upload Registration Document (PDF)</label>
  <input type="file" name="registration_document" id="registration_document" class="form-control" accept="application/pdf">
</div>

    <button type="submit" class="btn btn-primary">Update Unit</button>
  </form>
</div>

<script src="../../js/edit_unit.js"> </script>


<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
</div>
</div>