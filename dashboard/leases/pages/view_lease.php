<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
<div class="d-flex" id="wrapper">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>

    <div id="page-content-wrapper" class="w-100">
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

        <div class="container-fluid p-4">
            <h3>Lease Details</h3>
            <div id="leaseDetails" class="mt-4">
                <!-- Populated by JS -->
            </div>
            <button class="btn btn-danger mt-3" onclick="openDeleteLeaseModal()">Delete Lease</button>
            <a href="/fleetforge/dashboard/leases/leases.php" class="btn btn-secondary mt-3">Back to Leases</a>
        </div>

        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
        
    </div>
</div>
<!-- Delete Lease Modal -->
<div class="modal fade" id="deleteLeaseModal" tabindex="-1" aria-labelledby="deleteLeaseModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-danger">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Confirm Lease Deletion</h5>
        <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>To permanently delete this lease, type <strong>DELETE</strong> below:</p>
        <input type="text" id="deleteConfirmationInput" class="form-control" placeholder="Type DELETE to confirm">
        <div id="deleteError" class="text-danger mt-2 d-none">You must type DELETE exactly.</div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger" onclick="confirmLeaseDeletion()">Delete Lease</button>
      </div>
    </div>
  </div>
</div>
<script src="/fleetforge/dashboard/leases/js/view_lease.js"></script>


</body>
</html>
