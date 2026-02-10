<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
<div class="d-flex" id="wrapper">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>

    <div id="page-content-wrapper" class="w-100">
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Create New Lease</h3>
                <a href="/fleetforge/dashboard/leases/leases.php" class="btn btn-secondary">Back to Leases</a>
            </div>

            <div class="row">
                <!-- Left Column: Form -->
                <div class="col-lg-8">
                    <form id="createLeaseForm" enctype="multipart/form-data">
                        <div class="row">
                            <!-- Contract Number -->
                            <div class="col-md-6 mb-3">
                                <label for="contract_number" class="form-label">Contract Number *</label>
                                <input type="text" class="form-control" id="contract_number" name="contract_number" required>
                            </div>

                            <!-- Customer -->
                            <div class="col-12 mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label for="customer_id" class="form-label mb-0">Select Customer *</label>
                                    <a href="/fleetforge/dashboard/customers/pages/create_customer.php" class="btn btn-sm btn-outline-primary">+ New Customer</a>
                                </div>
                                <select class="form-select mt-2" id="customer_id" name="customer_id" required></select>
                            </div>

                            <!-- Equipment -->
                            <div class="col-12 mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label for="equipment_unit_id" class="form-label mb-0">Select Equipment Unit *</label>
                                    <a href="/fleetforge/dashboard/equipment/pages/units/create_unit.php" class="btn btn-sm btn-outline-primary">+ New Equipment</a>
                                </div>
                                <select class="form-select mt-2" id="equipment_unit_id" name="equipment_unit_id" required></select>
                            </div>

                            <!-- Lease Dates -->
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Start Date *</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">End Date <small class="text-muted">(optional)</small></label>
                                <input type="date" class="form-control" id="end_date" name="end_date">
                            </div>

                            <!-- Pricing -->
                            <div class="col-md-4 mb-3">
                                <label for="daily_rate" class="form-label">Daily Rate *</label>
                                <input type="number" step="0.01" class="form-control" id="daily_rate" name="daily_rate" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="weekly_rate" class="form-label">Weekly Rate *</label>
                                <input type="number" step="0.01" class="form-control" id="weekly_rate" name="weekly_rate" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="monthly_rate" class="form-label">Monthly Rate *</label>
                                <input type="number" step="0.01" class="form-control" id="monthly_rate" name="monthly_rate" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="rate_notes" class="form-label">Pricing Notes</label>
                                <textarea class="form-control" name="rate_notes" id="rate_notes" rows="2"></textarea>
                            </div>

                            <!-- Mileage -->
                            <div class="col-md-4 mb-3">
                                <label for="estimated_mileage" class="form-label">Estimated Mileage</label>
                                <input type="number" class="form-control" id="estimated_mileage" name="estimated_mileage">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="estimated_mileage_rate" class="form-label">Mileage Rate</label>
                                <input type="number" step="0.01" class="form-control" id="estimated_mileage_rate" name="estimated_mileage_rate">
                            </div>

                            <!-- Charges -->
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

                            <!-- Add-ons -->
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

                            <!-- Notes and Files -->
                            <div class="col-12 mb-3">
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

                            <div class="col-12 mt-2">
                                <button type="submit" class="btn btn-success">Create Lease</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Right Column: Notes -->
                <div class="col-lg-4">
                    <div class="form-note p-3 mt-4 mt-lg-0" style="background-color: #f8f9fa; border-left: 3px solid #dee2e6; font-size: 0.9rem; border-radius: 6px;">
                        <strong class="d-block mb-2 text-dark">Before you create a lease:</strong>
                        <ul class="mb-0 ps-3">
                            <li>Ensure the <strong>contract number</strong> is unique.</li>
                            <li>The selected <strong>customer</strong> must already exist in the system.</li>
                            <li>The selected <strong>equipment</strong> must be available (not on lease).</li>
                            <li><strong>Daily, Weekly, and Monthly rates</strong> are required.</li>
                            <li>You can optionally upload a contract PDF and inspection reports.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
    </div>
</div>
<script src="/fleetforge/assets/validation.js"></script>
<script src="/fleetforge/dashboard/leases/js/create_lease.js"></script>
</body>
</html>
