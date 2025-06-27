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
                <li class="breadcrumb-item active"><h1>Equipment Templates</h1></li>
            </ol>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"> Equipment Templates</h4>
                <a href="pages/templates/create_template.php" class="btn btn-primary">Create Master Template</a>

            </div>

            <div class="container-fluid p-4">
                 <h2>All Equipment Templates</h2>
                <div id="templateTableContainer">
        <!-- Templates table loaded here via JS -->
                </div> 
            </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Units</h4>
                    <a href="pages/units/create_unit.php" class="btn btn-success">Create Equipment Unit</a>
                </div>

                        <div class="container-fluid p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="mb-0">All Units</h3>
                            <a href="pages/units/create_unit.php" class="btn btn-primary">Create New Unit</a>
                        </div>

                        <div class="table-wrapper">
                            <div id="unitTableContainer">
                            <!-- Table injected by JS -->
                            </div>
                        </div>
                        </div> 
                 </div>
        <script src="js/equipment.js"></script>
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
    </div>
</div>
