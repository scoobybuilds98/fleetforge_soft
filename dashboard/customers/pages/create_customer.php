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
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active"><h1> Create New Customer</h1></li>
            </ol>
          

<div class="card shadow-sm">
          <div class="card-body">
            <form id="addCustomerForm" class="customer-form">
              <div class="form-row">
                <div class="form-group col-md-4"><label>Company Name *</label><input type="text" name="company_name" class="form-control" required></div>
                <div class="form-group col-md-4"><label>Contact Name *</label><input type="text" name="contact_name" class="form-control" required></div>
                <div class="form-group col-md-4"><label>Email *</label><input type="email" name="email" class="form-control" required></div>

                <div class="form-group col-md-4"><label>Phone *</label><input type="text" name="phone" class="form-control" required></div>
                <div class="form-group col-md-4"><label>Alt Phone</label><input type="text" name="alt_phone" class="form-control"></div>
                <div class="form-group col-md-4"><label>Website</label><input type="text" name="website" class="form-control"></div>

                <div class="form-group col-md-4"><label>Tax ID</label><input type="text" name="tax_id" class="form-control"></div>
                <div class="form-group col-md-4"><label>DOT Number</label><input type="text" name="dot_number" class="form-control"></div>
                <div class="form-group col-md-4"><label>MC Number</label><input type="text" name="mc_number" class="form-control"></div>

                <div class="form-group col-md-4"><label>City</label><input type="text" name="city" class="form-control"></div>
                <div class="form-group col-md-4"><label>State</label><input type="text" name="state" class="form-control"></div>
                <div class="form-group col-md-4"><label>Postal Code</label><input type="text" name="postal_code" class="form-control"></div>

                <div class="form-group col-md-4"><label>Country</label><input type="text" name="country" class="form-control"></div>
                <div class="form-group col-md-4"><label>Credit Limit</label><input type="number" step="0.01" name="credit_limit" class="form-control"></div>
                <div class="form-group col-md-4"><label>Payment Terms</label><input type="text" name="payment_terms" class="form-control"></div>

                <div class="form-group col-md-4"><label>Status</label>
                  <select name="status" class="form-control">
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                  </select>
                </div>

                <div class="form-group col-md-4">
                  <label>Tags</label>
                  <select name="tags[]" id="tags" class="form-control" multiple>
                    <option value="Priority">Priority</option>
                    <option value="High Risk">High Risk</option>
                    <option value="Credit Hold">Credit Hold</option>
                    <option value="Volume Account">Volume Account</option>
                    <option value="New Lead">New Lead</option>
                    <option value="Inactive">Inactive</option>
                  </select>
                  <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple.</small>
                </div>

                <div class="form-group col-md-6"><label>Billing Contact Name</label><input type="text" name="billing_contact_name" class="form-control"></div>
                <div class="form-group col-md-6"><label>Billing Email</label><input type="email" name="billing_email" class="form-control"></div>
                <div class="form-group col-md-6"><label>Billing Phone</label><input type="text" name="billing_phone" class="form-control"></div>
              </div>

              <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
              <div class="form-group"><label>Billing Address</label><textarea name="billing_address" class="form-control" rows="2"></textarea></div>
              <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control" rows="3"></textarea></div>

              <button type="submit" class="btn btn-primary">Create Customer</button>
            </form>
          </div>
        </div>



  </div>
    </div>
    <script src="/fleetforge/assets/validation.js"></script>
        <script src="js/customers.js"></script>
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
    </div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

  <script src="../js/create_customer.js"></script>
