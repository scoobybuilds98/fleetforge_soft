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
            <a href="/fleetforge/dashboard/leases/leases.php" class="btn btn-secondary mt-3">Back to Leases</a>
        </div>

        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
    </div>
</div>

<script src="/fleetforge/dashboard/leases/js/view_lease.js"></script>
</body>
</html>
