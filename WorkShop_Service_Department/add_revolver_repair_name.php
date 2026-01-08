<?php
include "header.php";
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Add Revolver repair Name</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Master Data</li>
                                <li class="breadcrumb-item active">Add Revolver repair Name</li>
                                <li class="breadcrumb-item active">Workshop Service Department</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            if (isset($_SESSION['success_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>✅</strong> <?php echo $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php } elseif (isset($_SESSION['error_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>⚠️</strong> <?php echo $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php }
            unset($_SESSION['success_status']);
            unset($_SESSION['error_status']);
            ?>
            <div class="row">

                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h4 class="card-title mb-0 text-white">Add Revolver repair Name </h4>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <form action="Controller/check_add_repair_revolver.php" method="POST">

                                <div class="row">
                                    <div class="col-md-6 mt-3">
                                        <label for="revolver_name" class="form-label">Revolver Repair Name</label>
                                        <input type="text" id="revolver_name" name="revolver_name" class="form-control"
                                            placeholder="Enter Revolver Repair Name" required>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <label for="status_name" class="form-label">Status</label>
                                        <select class="form-select" name="status_name" id="status_name" required>
                                            <option value="">-- Select Status --</option>
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="row mt-4">
                                    <div class="col-md-12 d-flex justify-content-center">
                                        <button type="button" onclick="window.history.back()" class="btn btn-success me-2">Back</button>
                                        <button type="submit" name="add_weapon" value="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JavaScript Libraries -->




<script>
    // Auto-hide the alert after 3 seconds (3000ms)
    setTimeout(function() {
        var alert = document.getElementById('sessionAlert');
        if (alert) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }
    }, 3000);
</script>

<?php
include "footer.php";
?>