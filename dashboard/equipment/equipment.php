<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">

<body>
<div class="d-flex" id="wrapper">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>
    <div id="page-content-wrapper" class="w-100">
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

        <div class="container-fluid p-4">

            <!-- Equipment Templates Heading -->
            <ol class="breadcrumb mb-2 justify-content-center">
                <li class="breadcrumb-item active"><h1 class="mb-0">Equipment Templates</h1></li>
            </ol>

            <div class="d-flex justify-content-end align-items-center mb-3">
                <a href="pages/templates/create_template.php" class="btn btn-primary">Create Master Template</a>
            </div>

            <div id="templateTableContainer" class="mb-5">
                <!-- Templates table rendered by JS -->
            </div>

            <!-- Equipment Units Heading -->
            <ol class="breadcrumb mb-2 justify-content-center">
                <li class="breadcrumb-item active"><h1 class="mb-0">Units</h1></li>
            </ol>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="toggleInactiveUnits">
                    <label class="form-check-label" for="toggleInactiveUnits">Show Inactive Units</label>
                </div>
                <a href="pages/units/create_unit.php" class="btn btn-success">Create Equipment Unit</a>
            </div>

            <div id="unitTableContainer">
                <!-- Units table rendered by JS -->
            </div>

        </div>

        <script src="js/equipment.js"></script>
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
    </div>
</div>
