<?php
require_once '../../../includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
  die("Invalid customer ID");
}

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
  die("Customer not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Customer</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/fleetforge/assets/customers.css">
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/components/sidebar.php'); ?>

<div class="main-content p-4">
  <h2 class="mb-4">Edit Customer</h2>
  <form id="editCustomerForm" class="card p-4 bg-light customer-form">
     <div class="form-row">
    <input type="hidden" name="id" value="<?= $customer['id'] ?>">

    <?php
    $fields = [
      'contact_name' => 'Customer Name',
      'company_name' => 'Company Name',
      'email' => 'Email',
      'phone' => 'Phone',
      'alt_phone' => 'Alternate Phone',
      'address' => 'Address',
      'city' => 'City',
      'state' => 'Province / State',
      'postal_code' => 'Postal Code',
      'country' => 'Country',
      'website' => 'Website',
      'tax_id' => 'Tax ID',
      'dot_number' => 'DOT Number',
      'mc_number' => 'MC Number',
      'billing_contact_name' => 'Billing Contact Name',
      'billing_email' => 'Billing Email',
      'billing_phone' => 'Billing Phone',
      'billing_address' => 'Billing Address',
      'notes' => 'Notes',
      'status' => 'Status',
      'credit_limit' => 'Credit Limit',
      'payment_terms' => 'Payment Terms'
    ];

    foreach ($fields as $name => $label) {
      echo "<div class='form-group'>";
      echo "<label>$label</label>";

      if (in_array($name, ['notes', 'billing_address', 'address'])) {
        echo "<textarea name='$name' class='form-control'>" . htmlspecialchars($customer[$name]) . "</textarea>";
      } elseif ($name === 'status') {
        $selectedActive = $customer[$name] === 'active' ? 'selected' : '';
        $selectedInactive = $customer[$name] === 'inactive' ? 'selected' : '';
        $selectedPending = $customer[$name] === 'pending' ? 'selected' : '';
        $selectedSuspended= $customer[$name] === 'suspended' ? 'selected' : '';
        echo "<select name='status' class='form-control'>";
        echo "<option value='active' $selectedActive>Active</option>";
        echo "<option value='inactive' $selectedInactive>Inactive</option>";
        echo "<option value='pending' $selectedPending>Pending</option>";
        echo "<option value='suspended' $selectedSuspended>Suspended</option>";
        echo "</select>";
      } else {
        $value = htmlspecialchars($customer[$name]);
        echo "<input type='text' name='$name' value='$value' class='form-control'>";
      }

      echo "</div>";
    }
  ?>

    <div class="form-group">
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



   </div> 
    <button type="submit" class="btn btn-primary">Save Changes</button>
    <a href="../customers.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<script src="../js/edit_customer.js" ></script>

</body>
</html>
