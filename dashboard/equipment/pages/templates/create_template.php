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
    <li class="breadcrumb-item active"><h1>Create Master Equipment Template</h1></li>
  </ol>

  <form id="createTemplateForm">
    <div class="row">
      <div class="col-md-4 mb-3"><label>Template Name</label><input type="text" name="name" class="form-control" required></div>
      <div class="col-md-4 mb-3"><label>Category</label><select name="category" class="form-control">
  <option value="">Select category</option>
  <option value="Chassis">Chassis</option>
  <option value="Dry Van">Dry Van</option>
  <option value="Reefer">Reefer</option>
  <option value="Container">Container</option>
  <option value="Flatbed">Flatbed</option>
  <option value="Other">Other</option>
</select>
</div>
      <div class="col-md-4 mb-3"><label>Description</label><input type="text" name="description" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Brand</label><input type="text" name="brand" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Model</label><input type="text" name="model" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Length (ft)</label><input type="number" step="0.01" name="default_length_ft" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Height (ft)</label><input type="number" step="0.01" name="default_height_ft" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Wheel Size</label><input type="text" name="default_wheel_size" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Tire Size</label><input type="text" name="default_tire_size" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Axle Count</label><input type="number" name="default_axle_count" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Ownership Type</label>
        <select name="default_ownership_type" class="form-control">
          <option value="">Select</option>
          <option value="owned">Owned</option>
          <option value="leased">Leased</option>
          <option value="brokered">Brokered</option>
        </select>
      </div>
      <div class="col-md-4 mb-3"><label>Yard Location</label><input type="text" name="default_yard_location" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Notes</label><textarea name="default_notes" class="form-control" rows="2"></textarea></div>
      <div class="col-md-4 mb-3"><label>MVI Interval (days)</label><input type="number" name="default_mvi_interval_days" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>CVI Interval (days)</label><input type="number" name="default_cvi_interval_days" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Registration Interval (days)</label><input type="number" name="default_registration_interval_days" class="form-control"></div>
    </div>

    <button type="submit" class="btn btn-success">Save Template</button>
  </form>
</div>

<script src="../../js/create_template.js"></script>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
</div>
</div>
