<?php
include "header.php";

// --- Fetch API data using cURL ---
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/outward-registered/getAll',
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
                            <h4 class="mb-sm-0"> Outward Registered Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Inward/Outward Registered</li>
                                    <li class="breadcrumb-item active">Outward Registered</li>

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
                            <h5 class="card-title mb-0 flex-grow-1 text-white">Outward Registered</h5>
                            <div>
                                <button id="addRow" class="btn btn-info text-white">
                                    <a href="add_outward_registered.php" class="nav-link">Add Outward Registered</a>
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="buttons-datatables" class="display table table-bordered" style="width:100%">
                                    <thead class="table-light">
                                        <tr class="fs-6 text-center">
                                        <tr class="fs-6 text-center">
                                            <th>Sr. No</th>
                                            <th>Action</th>
                                            <th>Date</th>
                                            <th>Outward No</th>
                                            <th>Weapon Type</th>
                                            <th>Weapon Name</th>
                                            <th> Spare Part Name</th>
                                            <!-- <th>Weapon ID</th> -->
                                            <th>Location</th>
                                            <th>Total Quantity</th>
                                            <th>Balance Quantity</th>
                                            <!-- <th>Inward No</th> -->
                                            <!-- <th>Outward No</th> -->
                                            <th>Remark</th>
                                        </tr>

                                        </tr>
                                    </thead>
                                    <tbody class="fs-6 text-center">
                                        <?php
                                        if (isset($data['code']) && $data['code'] == 200 && !empty($data['data'])):
                                            $counter = 1; // Serial number
                                            foreach ($data['data'] as $row):
                                                $encrypted_id = base64_encode($row['id']); // optional encryption
                                                // Generate static outward number
                                                $staticOutwardNumber = "OUT-" . str_pad($counter, 3, '0', STR_PAD_LEFT);
                                        ?>
                                                <tr>
                                                    <td><?= $counter++; ?></td>

                                                    <!-- Action Buttons -->
                                                    <td>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <form action='view_partcular_outward_registered_report.php' method='POST' style="display:inline;">
                                                                <input type='hidden' name='id_no' value='<?= base64_encode($row['id']); ?>'>
                                                                <button type='submit' class='btn btn-success btn-sm'>View</button>
                                                            </form>

                                                            <?php
                                                            // Check if quantity is 0 or less
                                                            $balanceQty = (int) ($row['balanceQuantity'] ?? 0);
                                                            $isDisabled = ($balanceQty <= 0);
                                                            ?>
                                                            <form action='add_inward_registered.php' method='POST' style="display:inline;">
                                                                <input type='hidden' name='id_no' value='<?= base64_encode($row['id']); ?>'>
                                                                <button type='submit'
                                                                    class='btn btn-primary btn-sm'
                                                                    <?= $isDisabled ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''; ?>>
                                                                    Return
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>

                                                    <td><?= !empty($row['date']) ? date('d/m/Y', strtotime($row['date'])) : '-'; ?></td>
                                                    <td><?= htmlspecialchars($staticOutwardNumber); ?></td>
                                                    <td><?= htmlspecialchars($row['weaponType'] ?? '-'); ?></td>
                                                    <td><?= htmlspecialchars($row['weaponName'] ?? '-'); ?></td>
                                                    <td><?= htmlspecialchars($row['sparePartName'] ?? '-'); ?></td>

                                                    <td><?= htmlspecialchars($row['location'] ?? '-'); ?></td>
                                                    <td><?= htmlspecialchars($row['totalQuantity'] ?? '-'); ?></td>
                                                    <td><?= htmlspecialchars($row['balanceQuantity'] ?? '-'); ?></td>


                                                    <td><?= htmlspecialchars($row['remark'] ?? '-'); ?></td>
                                                </tr>
                                            <?php
                                            endforeach;
                                        else:
                                            ?>
                                            <tr>
                                                <td colspan="12" class="text-center text-danger">No outward records found.</td>
                                            </tr>
                                        <?php endif; ?>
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