<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
<div class="d-flex" id="wrapper">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>

    <div id="page-content-wrapper" class="w-100">
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

        <div class="container-fluid p-4">
            <h3>Edit Lease</h3>
            <form id="editLeaseForm">
                <input type="hidden" id="lease_id" name="id">

                        <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active">Active</option>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="contract_number" class="form-label">Contract Number</label>
                        <input type="text" class="form-control" id="contract_number" name="contract_number" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="customer_id" class="form-label">Customer</label>
                        <!-- Disabled dropdown for display -->
                        <select class="form-select" id="customer_id" disabled></select>
                        <!-- Hidden field for actual submission -->
                        <input type="hidden" name="customer_id" id="customer_id_hidden" />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="equipment_unit_id" class="form-label">Equipment Unit</label>
                        <select class="form-select" id="equipment_unit_id" name="equipment_unit_id" required ></select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="daily_rate" class="form-label">Daily Rate</label>
                        <input type="number" step="0.01" class="form-control" id="daily_rate" name="daily_rate">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="weekly_rate" class="form-label">Weekly Rate</label>
                        <input type="number" step="0.01" class="form-control" id="weekly_rate" name="weekly_rate">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="monthly_rate" class="form-label">Monthly Rate</label>
                        <input type="number" step="0.01" class="form-control" id="monthly_rate" name="monthly_rate">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="rate_notes" class="form-label">Pricing Notes</label>
                        <textarea class="form-control" name="rate_notes" id="rate_notes" rows="2"></textarea>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="estimated_mileage" class="form-label">Estimated Mileage</label>
                        <input type="number" class="form-control" id="estimated_mileage" name="estimated_mileage">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="estimated_mileage_rate" class="form-label">Mileage Rate</label>
                        <input type="number" step="0.01" class="form-control" id="estimated_mileage_rate" name="estimated_mileage_rate">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="early_return_credit" class="form-label">Early Return Credit</label>
                        <input type="number" step="0.01" class="form-control" id="early_return_credit" name="early_return_credit">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="late_return_penalty" class="form-label">Late Return Penalty</label>
                        <input type="number" step="0.01" class="form-control" id="late_return_penalty" name="late_return_penalty">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="manual_adjustments" class="form-label">Manual Adjustments</label>
                        <input type="number" step="0.01" class="form-control" id="manual_adjustments" name="manual_adjustments">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="insurance_opt_in" class="form-label">Insurance</label>
                        <select class="form-select" id="insurance_opt_in" name="insurance_opt_in">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="insurance_cost" class="form-label">Insurance Cost</label>
                        <input type="number" step="0.01" class="form-control" id="insurance_cost" name="insurance_cost">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="warranty_opt_in" class="form-label">Warranty</label>
                        <select class="form-select" id="warranty_opt_in" name="warranty_opt_in">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="warranty_cost" class="form-label">Warranty Cost</label>
                        <input type="number" step="0.01" class="form-control" id="warranty_cost" name="warranty_cost">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label">Lease Notes</label>
                        <textarea class="form-control" name="notes" id="notes" rows="3"></textarea>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="contract_file" class="form-label">Contract File (PDF)</label>
                        <input type="file" class="form-control" id="contract_file" name="contract_file" accept="application/pdf">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="inspection_in_file" class="form-label">Inspection-In File (PDF)</label>
                        <input type="file" class="form-control" id="inspection_in_file" name="inspection_in_file" accept="application/pdf">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="inspection_out_file" class="form-label">Inspection-Out File (PDF)</label>
                        <input type="file" class="form-control" id="inspection_out_file" name="inspection_out_file" accept="application/pdf">
                    </div>



                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Update Lease</button>
                        <a href="/fleetforge/dashboard/leases/leases.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>

        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
    </div>
</div>

<script src="/fleetforge/dashboard/leases/js/edit_lease.js"></script>
</body>
</html>
