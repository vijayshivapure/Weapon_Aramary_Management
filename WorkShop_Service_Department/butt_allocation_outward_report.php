<?php
include "header.php";

// Get weaponId from POST (form) or GET (URL) or default to 1
$weaponId = $_POST['weaponId'] ?? $_GET['weaponId'] ?? 1;

// Initialize cURL
$curl = curl_init();

// Set cURL options
curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/butt-outward/getByWeaponId',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(['weaponId' => $weaponId]),
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
));

// Execute request
$response = curl_exec($curl);
curl_close($curl);

// Decode JSON response
$data = json_decode($response, true);
$outwardData = $data['data'] ?? [];

// ------------------------------------
// Display Data in Table
// ------------------------------------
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
                            <h4 class="mb-sm-0">Butt Outward Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Butt Inventory</li>
                                    <li class="breadcrumb-item active">Outward</li>
                                    <li class="breadcrumb-item active">Butt Outward Report</li>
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



                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h5 class="card-title mb-0 flex-grow-1 text-white">Butt Outward Report</h5>
                            <a href="butt_mainwarehouse_outward_report.php" class="btn btn-info">Back to Report</a>
                            <!-- <div>
                                <button id="addRow" class="btn btn-primary">
                                    <a href="add_butt_outward.php" class="nav-link">Add Butt Outward</a>
                                </button>
                            </div> -->
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="buttons-datatables" class="display table table-bordered" style="width:100%">
                                    <thead class="table-light">
                                        <tr class="fs-6 text-center">
                                            <th>Sr. No.</th>
                                            <th>Action</th>
                                            <th>Date</th>
                                            <th>Outward No</th>
                                            <th>Butt Request No</th>
                                            <th>Weapon Name</th>
                                            <th>Total Qty</th>
                                            <th>Received Qty</th>
                                            <th>Available Qty</th>
                                            <th>Return Qty</th>
                                            <th>Returned By</th>
                                            <th>Remark</th>
                                            <th>Butt No</th>
                                            <th>Manufacture No</th>
                                        </tr>
                                    </thead>

                                    <tbody class="fs-6 text-center">
                                        <?php
                                        if (!empty($outwardData)) {
                                            $sr = 1;
                                            foreach ($outwardData as $row) {

                                                $buttJson = htmlspecialchars(json_encode($row['buttNo']), ENT_QUOTES, 'UTF-8');
                                                $manuJson = htmlspecialchars(json_encode($row['manufactureNo']), ENT_QUOTES, 'UTF-8');

                                                // Display buttons or "Not Available"
                                                $buttDisplay = !empty($row['buttNo']) ? "<button class='btn btn-primary btn-sm show-butt' data-butt='{$buttJson}'>View</button>" : "Not Available";
                                                $manuDisplay = !empty($row['manufactureNo']) ? "<button class='btn btn-warning btn-sm show-manu' data-manu='{$manuJson}'>View</button>" : "Not Available";

                                                echo "<tr>
                                                    <td>{$sr}</td>
                                                    <td>
                                                        <form action='butt_allocation_outward_view.php' method='POST' style='display:inline;'>
                                                            <input type='hidden' name='id' value='{$row['id']}'>
                                                            <button type='submit' class='btn btn-success btn-sm'>View</button>
                                                        </form>
                                                    </td>
                                                    <td>" . htmlspecialchars($row['date'] ?? $row['createdAt'] ?? 'N/A') . "</td>
                                                    <td>" . htmlspecialchars($row['outwardNo'] ?? 'N/A') . "</td>
                                                    <td>" . htmlspecialchars($row['buttrequestno'] ?? 'N/A') . "</td>
                                                    <td>" . htmlspecialchars($row['weaponName'] ?? 'N/A') . "</td>
                                                    <td>" . htmlspecialchars($row['totalQTY'] ?? '0') . "</td>
                                                    <td>" . htmlspecialchars($row['receivedButtQTY'] ?? '0') . "</td>
                                                    <td>" . htmlspecialchars($row['availableQTY'] ?? '0') . "</td>
                                                    <td>" . htmlspecialchars($row['returnQTY'] ?? '0') . "</td>
                                                    <td>" . htmlspecialchars($row['received_by'] ?? 'N/A') . "</td>
                                                    <td>" . htmlspecialchars($row['remark'] ?? 'N/A') . "</td>
                                                    <td>{$buttDisplay}</td>
                                                    <td>{$manuDisplay}</td>
                                                </tr>";

                                                $sr++;
                                            }
                                        } else {
                                            echo "<tr><td colspan='13' class='text-center text-danger'>No data found</td></tr>";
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




    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Show Butt Numbers in Popup
        $(document).on("click", ".show-butt", function() {
            let buttArray = JSON.parse($(this).attr("data-butt"));
            let html = "<ol>";
            buttArray.forEach(num => html += `<li>${num}</li>`);
            html += "</ol>";
            Swal.fire({
                title: "Butt Numbers",
                html: html,
                icon: "none",
                width: 500,
                confirmButtonText: "Close"
            });
        });

        // Show Manufacture Numbers in Popup
        $(document).on("click", ".show-manu", function() {
            let manuArray = JSON.parse($(this).attr("data-manu"));
            let html = "<ol>";
            manuArray.forEach(num => html += `<li>${num}</li>`);
            html += "</ol>";
            Swal.fire({
                title: "Manufacture Numbers",
                html: html,
                icon: "none",
                width: 500,
                confirmButtonText: "Close"
            });
        });
    </script>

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