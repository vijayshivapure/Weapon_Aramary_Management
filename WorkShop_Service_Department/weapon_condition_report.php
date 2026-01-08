<?php
include "header.php";

// Fetch data from API using cURL
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/weapon-condition-registered/getAll',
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
$data = json_decode($response, true);
$rows = $data['data'] ?? [];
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
                            <h4 class="mb-sm-0">Weapon Condition Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="login.php">Home</a></li>
                                    <li class="breadcrumb-item active">Workshop Service Department</li>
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

                <!-- Table Card -->
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h5 class="card-title mb-0 flex-grow-1 text-white">Weapon Condition Report</h5>
                            <div>
                                <button id="addRow" class="btn btn-info text-white">
                                    <a href="weapon_condition_form.php" class="nav-link" data-key="t-starter">Add Weapon Condition Report</a>
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- Filter Form -->
                            <form action="" class="needs-validation" novalidate method="post" enctype="multipart/form-data">
                                <div class="d-flex" style="gap:20px;">
                                    <div class="col-md-2 mt-3">
                                        <label for="startDate" class="form-label mx-3" style="color:grey;">Start Date:</label>
                                        <input type="date" class="form-control mx-3" id="startDate" name="startDate" required>
                                    </div>
                                    <div class="col-md-2 mt-3 ml-5">
                                        <label for="endDate" class="form-label" style="color:grey;">End Date:</label>
                                        <input type="date" class="form-control" id="endDate" name="endDate" required>
                                    </div>
                                    <div class="col-md-2 ml-5 mt-5"  style="margin-top: 2.7rem !important;">
                                        <button type="submit" id="submitButton" class="btn btn-primary report" style="color:white">Submit</button>
                                    </div>
                                </div>
                                <input type="hidden" name="startDate" id="hiddenStartDate">
                                <input type="hidden" name="endDate" id="hiddenEndDate">
                            </form>

                            <!-- Data Table -->
                            <div class="table-responsive mt-4">
                                <table id="buttons-datatables" class="display table table-bordered" style="width:100%">
                                    <thead class="table-light">
                                        <tr class="fs-6 text-center">
                                            <th>Sr. No.</th>
                                            <th>Action</th>

                                            <th>Date</th>
                                            <th>Weapon Name</th>
                                            <th>Butt No</th>
                                            <th>Manufactured No</th>
                                            <th>Weapon Condition</th>
                                            <th>Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-6 text-center">
                                        <?php if (!empty($rows)): ?>
                                            <?php $srNo = 1;
                                            foreach ($rows as $row): ?>
                                                <?php
                                                $id = $row['id'];
                                                $encrypted_id = base64_encode($id);
                                                $details = $row['weaponConditionDetails'];
                                                ?>
                                                <tr>
                                                    <td><?php echo $srNo++; ?></td>
                                                    <td>
                                                        <form method="POST" action="weapon_condition_view.php">
                                                            <input type="hidden" name="id_no" value="<?= base64_encode($row['id']) ?>">
                                                            <button type="submit" class="btn btn-sm btn-success">View</button>
                                                        </form>
                                                    </td>
                                                    <td><?php echo date('d/m/Y', strtotime($row['date'])); ?></td>
                                                    <td><?php echo htmlspecialchars($row['weaponName']); ?></td>
                                                    <td><?php echo htmlspecialchars($details['buttNo']); ?></td>
                                                    <td><?php echo htmlspecialchars($details['manufactureNo']); ?></td>
                                                    <td><?php echo htmlspecialchars($details['weaponCondition']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['remark']); ?></td>

                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="8" class="text-center text-danger">Data Not Available</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div><!-- table responsive -->
                        </div><!-- card body -->
                    </div>
                </div><!-- col -->
            </div>
        </div>
    </div>

    <!-- Date Validation Script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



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