<?php
include "header.php";

// --- Fetch Data from Butt Main Warehouse API ---
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/butt-main-warehouse/getAll',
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
$warehouseData = json_decode($response, true)['data'] ?? [];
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

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Butt Main Warehouse Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Butt Inventory</li>
                                    <li class="breadcrumb-item active">Main Warehouse Inward</li>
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

                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h5 class="card-title mb-0 flex-grow-1 text-white">Butt Main Warehouse Report</h5>

                            <div>
                                <button id="addRow" class="btn btn-info">
                                    <a href="butt_allocation_form.php" class="nav-link">Add Butt Inward</a>
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="buttons-datatables" class="display table table-bordered" style="width:100%">
                                    <thead class="table-light">
                                        <tr class="fs-6 text-center">
                                            <th>Sr. No.</th>
                                            <th>Action</th>

                                            <!-- <th>Weapon ID</th> -->
                                            <th>Weapon Name</th>
                                            <th>Total Qty</th>
                                            <th>Received Qty</th>
                                            <th>Available Qty</th>
                                            <!-- <th>Return Qty</th> -->

                                        </tr>
                                    </thead>

                                    <tbody class="fs-6 text-center">
                                        <?php
                                        if (!empty($warehouseData)) {
                                            $sr = 1;
                                            foreach ($warehouseData as $row) {
                                                $buttJson = htmlspecialchars(json_encode($row['buttNo']), ENT_QUOTES, 'UTF-8');
                                                $manuJson = htmlspecialchars(json_encode($row['manufactureNo']), ENT_QUOTES, 'UTF-8');

                                                // Handle nulls
                                                $buttDisplay = $row['buttNo'] ?? 'Not Available';
                                                $manuDisplay = $row['manufactureNo'] ?? 'Not Available';

                                                echo "<tr>
            <td>{$sr}</td>
            <td>
                <form action='butt_allocation_inward_report.php' method='POST' style='display:inline;'>
                    <input type='hidden' name='weaponId' value='{$row['weaponId']}'>
                    <button type='submit' class='btn btn-success btn-sm'>View</button>
                </form>
            </td>

            <td>{$row['weaponName']}</td>
            <td>{$row['totalQTY']}</td>
            <td>{$row['receivedButtQTY']}</td>
            <td>{$row['availableQTY']}</td>
        </tr>";

                                                $sr++;
                                            }
                                        } else {
                                            echo "<tr><td colspan='9' class='text-center text-danger'>No data found</td></tr>";
                                        }
                                        ?>
                                    </tbody>


                                </table>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>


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