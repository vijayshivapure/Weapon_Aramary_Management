<?php
include "header.php";
?>
<style>
    .mt-4 {
        position: relative;
        justify-content: center;
    }
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Workshop Service Department</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Master Data </li>
                                <li class="breadcrumb-item active"> <a href="add_user_report.php"> User Report </a></li>
                                <li class="breadcrumb-item active"> Add User </a></li>

                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ Success / Error Alert Messages -->
            <?php
            if (isset($_SESSION['success_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Hey!</strong> <?php echo $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php } elseif (isset($_SESSION['error_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Hey!</strong> <?php echo $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php }
            unset($_SESSION['success_status']);
            unset($_SESSION['error_status']);
            ?>

            <!-- ✅ Form Section -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Add User</h4>
                        </div>

                        <div class="card-body">
                            <form action="Controller/check_add_user.php" method="POST">

                                <div class="row">

                                    <!-- Name -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Name <span style="color:red">*</span> </label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Enter Name" required>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Email <span style="color:red">*</span> </label>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="Enter Email" required>
                                    </div>

                                    <!-- Password -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Password <span style="color:red">*</span> </label>
                                        <div class="input-group">
                                            <input type="password" id="password" name="password"
                                                class="form-control" placeholder="Enter Password" required>
                                            <button class="btn btn-outline-secondary" type="button"
                                                onclick="togglePassword()">
                                                👁
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Mobile -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Mobile No <span style="color:red">*</span> </label>
                                        <input type="tel" name="mobileno" class="form-control"
                                            placeholder="10 digit mobile number" maxlength="10" required>
                                    </div>

                                    <!-- Designation -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Designation <span style="color:red">*</span> </label>
                                        <input type="text" name="designation" class="form-control"
                                            placeholder="Enter Designation" required>
                                    </div>


                                    <!-- Posting Date -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Posting Date <span style="color:red">*</span> </label>
                                        <input type="date" name="postingdate" class="form-control">
                                    </div>

                                    <!-- Joining Date -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Joining Date <span style="color:red">*</span> </label>
                                        <input type="date" name="joiningdate" class="form-control">
                                    </div>

                                    <!-- Address -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Address <span style="color:red">*</span> </label>
                                        <input type="address" name="address" class="form-control">
                                    </div>

                                    <!-- Department -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Department <span style="color:red">*</span></label>
                                        <select class="form-select" name="department" required="">
                                            <option value="">Select Department</option>
                                            <option value="Workshop Service Department" selected="">Workshop Service Department
                                            </option>
                                            <option value="Butt Department">Butt Department</option>
                                            <option value="Admin">Distribution Department</option>
                                            <option value="Admin">Go-down Stock Department</option>
                                            <option value="Admin">Maxzine Department</option>
                                            <option value="Admin">Workshop Department</option>
                                        </select>
                                    </div>


                                    <!-- Status -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Status <span style="color:red">*</span> </label>
                                        <select class="form-select" name="status_name" required="">
                                            <option value="">-- Select Status --</option>
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>
                                    </div>





                                </div>

                                <!-- Buttons -->
                                <div class="row mt-4">
                                    <div class="col-md-12 d-flex justify-content-center">
                                        <button type="button"
                                            onclick="window.history.back()"
                                            class="btn btn-secondary me-2">
                                            Back
                                        </button>

                                        <button type="submit"
                                            name="add_weapon"
                                            value="submit"
                                            class="btn btn-primary">
                                            Submit
                                        </button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- container-fluid -->
    </div> <!-- page-content -->
</div> <!-- main-content -->


<script>
    function togglePassword() {
        const pwd = document.getElementById("password");
        pwd.type = pwd.type === "password" ? "text" : "password";
    }
</script>



<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<script>
    setTimeout(function() {
        var alert = document.getElementById('sessionAlert');
        if (alert) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }
    }, 3000);
</script>

<?php include "footer.php"; ?>