<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
<div class="d-flex" id="wrapper">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>

    <div id="page-content-wrapper" class="w-100">
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>
<?php
$lease_id = $_GET['id'] ?? null;
$contract_number = $contract_number ?? 'N/A';
?>

        <div class="container-fluid p-4">
            <h3>Lease Details</h3>
            <div id="leaseDetails" class="mt-4">
                <!-- Populated by JS -->
            </div>

            <button class="btn btn-danger mt-3" onclick="openDeleteLeaseModal(<?= $lease_id ?>)">Delete Lease</button>

<button class="btn btn-danger mt-3"
        data-lease-id="<?= $lease_id ?>"
        data-contract="<?= htmlspecialchars($contract_number, ENT_QUOTES) ?>"
        onclick="triggerPermanentDelete(this)">
  Delete from Database
</button>

        </div>

        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
    </div>
</div>

<!-- Permanent Delete Modal -->
<div class="modal fade" id="deletePermanentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-danger">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Permanently Delete Lease</h5>
      </div>
      <div class="modal-body">
        <p>
          This will <strong>permanently delete</strong> Lease <span id="permDeleteLeaseLabel"></span> and all associated records (including custom pricing).
          <br><br>
          To confirm, type: <strong>delete</strong>
        </p>
        <input type="text" class="form-control" id="permDeleteLeaseKeyword" placeholder="Type delete to confirm">
        <input type="hidden" id="permDeleteLeaseId">
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger" onclick="submitPermanentLeaseDelete()">Delete Permanently</button>
      </div>
    </div>
  </div>
</div>

<!-- Soft Delete Lease Modal -->
<div class="modal fade" id="deleteLeaseModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-warning">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Delete Lease</h5>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to delete this lease?</p>
        <p class="text-muted">Type <strong>DELETE</strong> to confirm.</p>
        <input type="text" id="deleteConfirmationInput" class="form-control mb-2" placeholder="Type DELETE to confirm">
        <input type="hidden" id="deleteLeaseId">
        <div id="deleteError" class="text-danger d-none">You must type DELETE to confirm.</div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger" onclick="confirmLeaseDeletion()">Delete</button>
      </div>
    </div>
  </div>
</div>




<script src="/fleetforge/dashboard/leases/js/view_lease.js"></script>
</body>
</html>
