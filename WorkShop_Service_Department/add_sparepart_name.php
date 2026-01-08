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
                                <li class="breadcrumb-item active">Master Data</li>
                                <li class="breadcrumb-item active"> <a href="add_sparepart_report.php">Spare Part Report</a></li>
                                <li class="breadcrumb-item active">Add Spare Part</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>


            <!-- ✅ Form Section -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h4 class="card-title mb-0 text-white">Add Spare Part </h4>
                        </div>

                        <div class="card-body">
                            <form action="Controller/check_addsparepart_name.php" method="POST">
                                <div class="row">
                                    <div class="col-md-6 mt-3">
                                        <label for="spare_part_name" class="form-label">Spare Part Name</label>
                                        <input type="text" id="spare_part_name" name="spare_part_name" class="form-control" placeholder="Enter Spare Part Name" required>
                                    </div>


                                    <div class="col-md-6 mt-3">
                                        <label for="weapon_type" class="form-label">Weapon Type</label>
                                        <select class="form-select" name="weapon_type" id="weapon_type" required>
                                            <option value="">-- Select Weapon Type --</option>
                                            <option value="Short">Short</option>
                                            <option value="Long">Long</option>
                                        </select>

                                    </div>

                                    <!-- ✅ Status Dropdown -->
                                    <div class="col-md-6 mt-3">
                                        <label for="status_name" class="form-label">Status</label>
                                        <select class="form-select" name="status_name" id="status_name" required>
                                            <option value="">-- Select Status --</option>
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <!--  -->
                                <div class="row mt-4">
                                    <div class="col-md-12 d-flex justify-content-center">
                                        <button type="button" onclick="window.history.back()" class="btn btn-success me-2">Back</button>
                                        <button type="submit" name="add_sparepart" value="submit" class="btn btn-primary">Submit</button>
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

<?php include "footer.php"; ?>