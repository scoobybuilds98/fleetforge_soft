<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
<div class="d-flex" id="wrapper">
  <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>

  <div id="page-content-wrapper" class="w-100">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

    <div class="container-fluid p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">
          Customer Profile 
          <small id="customerLabel" class="text-muted ms-3" style="font-size: 1rem;"></small>
        </h3>
        <a href="/fleetforge/dashboard/customers/customers.php" class="btn btn-secondary">Back to Customers</a>
      </div>

      <!-- Customer Info Section -->
      <div class="card p-4 mb-4 shadow-sm">
        <div class="row gy-3" id="customerInfo">
          <!-- Populated by JS -->
        </div>
      </div>

      <!-- Lease History -->
      <div class="mb-4">
        <h4 class="mb-3">Lease History</h4>
        <div class="card shadow-sm">
          <div class="table-wrapper">
            <table class="table table-bordered table-striped align-middle" id="customerLeaseHistoryTable">
              <thead class="table-light">
                <tr>
                  <th>Contract #</th>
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
                  <th><input type="text" class="form-control form-control-sm" placeholder="Contract #"></th>
                  <th><input type="text" class="form-control form-control-sm" placeholder="Equipment"></th>
                  <th><input type="date" class="form-control form-control-sm"></th>
                  <th><input type="date" class="form-control form-control-sm"></th>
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
      </div>

      <!-- Custom Lease Rates -->
      <div class="mb-4">
        <h4 class="mb-3">Custom Lease Rates</h4>
        <div class="card shadow-sm">
          <div class="table-wrapper">
            <table class="table table-bordered table-striped align-middle" id="customRatesTable">
              <thead class="table-light">
                <tr>
                  <th>Contract #</th>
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
                  <th><input type="text" class="form-control form-control-sm" placeholder="Contract #"></th>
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

            <!-- Toggle Button -->
<div class="mb-3">
  <button class="btn btn-outline-primary" onclick="toggleRateHistory()">Show Custom Rate History</button>
</div>

<!-- Custom Rate History -->
<div id="rateHistorySection" class="mb-4 d-none">
  <h4 class="mb-3">Custom Rate History</h4>
  <div class="card shadow-sm">
    <div class="table-wrapper">
      <table class="table table-bordered table-striped align-middle" id="rateHistoryTable">
              <thead class="table-light">
                <tr>
                  <th>Date</th>
                  <th>Equipment</th>
                  <th>Contract #</th>
                  <th>Daily</th>
                  <th>Weekly</th>
                  <th>Monthly</th>
                  <th>Change Type</th>
                  <th>Source</th>
                  <th>By</th>
                  <th>Notes</th>
                </tr>
              </thead>
              <tfoot>
                <tr class="filter-row">
                  <th><input type="text" class="form-control form-control-sm" placeholder="Date"></th>
                  <th><input type="text" class="form-control form-control-sm" placeholder="Equipment"></th>
                  <th><input type="text" class="form-control form-control-sm" placeholder="Contract #"></th>
                  <th><input type="number" class="form-control form-control-sm" placeholder="Daily"></th>
                  <th><input type="number" class="form-control form-control-sm" placeholder="Weekly"></th>
                  <th><input type="number" class="form-control form-control-sm" placeholder="Monthly"></th>
                  <th>
                    <select class="form-control form-control-sm">
                      <option value="">All</option>
                      <option value="created">Created</option>
                      <option value="updated">Updated</option>
                      <option value="used_in_lease">Used in Lease</option>
                      <option value="deleted">Deleted</option>
                    </select>
                  </th>
                  <th>
                    <select class="form-control form-control-sm">
                      <option value="">All</option>
                      <option value="manual">Manual</option>
                      <option value="lease_creation">Lease Creation</option>
                      <option value="system">System</option>
                    </select>
                  </th>
                  <th><input type="text" class="form-control form-control-sm" placeholder="By"></th>
                  <th><input type="text" class="form-control form-control-sm" placeholder="Notes"></th>
                </tr>
              </tfoot>
              <tbody id="rateHistoryBody">
                <tr><td colspan="10" class="text-muted text-center">Loading rate history...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Tags -->
      <div class="mb-4">
        <strong>Tags:</strong>
        <div id="customerTags" class="mt-2"></div>
      </div>

      <!-- Documents Placeholder -->
      <div class="card p-4 shadow-sm">
        <h5>Documents</h5>
        <p class="text-muted mb-0">Document upload and tracking will appear here.</p>
      </div>
    </div>

    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
  </div>
</div>

<script src="../js/view_customer.js"></script>
</body>
</html>
