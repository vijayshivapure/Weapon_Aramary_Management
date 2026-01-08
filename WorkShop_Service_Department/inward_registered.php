<?php
include "header.php";

// --- Fetch API data using cURL ---
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/workshop/inward-registered/getAll',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
));

$response = curl_exec($curl);
curl_close($curl);

// Decode JSON response
$result = json_decode($response, true);
?>

<style>
    .report a {
        color: white;
    }

    .margin {
        margin-top: 20px;
    }
</style>

<body>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <!-- Page Title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Inward Registered Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Inward/Outward Registered</li>
                                    <li class="breadcrumb-item active">Inward Registered</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Success and Error Messages -->
                <?php
                if (isset($_SESSION['success_status'])) {
                ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>

                <?php
                } elseif (isset($_SESSION['error_status'])) {
                ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                <?php
                }
                unset($_SESSION['success_status']);
                unset($_SESSION['error_status']);
                ?>
                <!-- Ends Here -->

                <!-- Card -->
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h5 class="card-title mb-0 flex-grow-1 text-white">Inward Registered</h5>
                            <!-- <div>
                                <button id="addRow" class="btn btn-primary">
                                    <a href="add_inward_registered.php" class="nav-link" style="color:white">Add Inward Registered</a>
                                </button>
                            </div> -->
                        </div>

                        <!-- Filter Form -->
                        <!-- <div class="row">
                            <div class="col-lg-12">
                                <div class="card-body">
                                    <form class="needs-validation " novalidate method="post">
                                        <div class="d-flex" style="gap:20px;">
                                            <div class="col-md-2 mt-3">
                                                <label for="startDate" class="form-label mx-3" style="color:grey;">Start Date:</label>
                                                <input type="date" class="form-control mx-3" id="startDate" name="startDate" required>
                                            </div>
                                            <div class="col-md-2 mt-3 ml-5">
                                                <label for="endDate" class="form-label" style="color:grey;">End Date:</label>
                                                <input type="date" class="form-control" id="endDate" name="endDate" required>
                                            </div>
                                            <div class="col-md-2 ml-3 mt-4" style="margin-top: 2.6rem !important;">
                                                <button type="submit" id="submitButton" class="btn btn-primary report" style="color:white">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> -->

                        <!-- Table -->
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="buttons-datatables" class="display table table-bordered" style="width:100%">
                                    <thead class="table-light">
                                        <tr class="fs-6 text-center">
                                            <th>Sr No.</th>
                                            <th>Action</th>
                                            <th>Date</th>
                                            <th>Inward No</th>

                                            <th>Weapon Type</th>
                                            <th>Weapon Name </th>
                                            <th> Spare Part Name</th>

                                            <th>Location</th>
                                            <th>Total Quantity Register</th>
                                            <th>Remark</th>
                                            <!-- <th>Manufacturer No</th>
                                            <th>Butt No</th> -->

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($result && $result['code'] == 200 && !empty($result['data'])):
                                            $serial = 1;
                                            foreach ($result['data'] as $row):
                                        ?>
                                                <tr class="text-center">
                                                    <td><?= $serial++; ?></td>
                                                    <td>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <form action='view_partcular_inward_registered_report.php' method='POST' style="display:inline;">
                                                                <!-- Encode ID in base64 to pass securely -->
                                                                <input type='hidden' name='id_no' value='<?= base64_encode($row['id']); ?>'>
                                                                <button type='submit' class='btn btn-success btn-sm'>View</button>
                                                            </form>

                                                        </div>
                                                    </td>
                                                    <td><?= !empty($row['date']) ? date('d/m/Y', strtotime($row['date'])) : '-'; ?></td>
                                                    <td><?= htmlspecialchars($row['inward_no']); ?></td>

                                                    <td><?= htmlspecialchars($row['weaponType']); ?></td>
                                                    <td><?= htmlspecialchars($row['weaponName']); ?> </td>
                                                    <td><?= htmlspecialchars($row['sparePartName']); ?> </td>
                                                    <td><?= htmlspecialchars($row['location']); ?></td>
                                                    <td><?= htmlspecialchars($row['totalQuantity']); ?></td>
                                                    <td><?= htmlspecialchars($row['remark']); ?></td>


                                                </tr>
                                        <?php
                                            endforeach;
                                        else:
                                            echo '<tr><td colspan="14" class="text-center text-danger">No data available</td></tr>';
                                        endif;
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div><!-- container-fluid -->
        </div><!-- page-content -->
    </div><!-- main-content -->


    
    <!-- EXISTING AJAX & TOTAL CALCULATIONS UNTOUCHED -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>
    <?php include "footer.php"; ?>