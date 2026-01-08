<?php
include "header.php";

// Initialize cURL
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/sparepart/getAllShortWeapon',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode([
        "sparePartName" => "",
        "weaponName" => "",
        "weaponType" => "ShortWeapon",
        "status" => "",
        "action" => "",
        "name" => "",
        "designation" => "",
        "employeeNo" => "",
        "dateOfJoining" => "",
        "email" => "",
        "phone" => "",
        "departmentName" => "",
        "departmentId" => ""
    ]),
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);
curl_close($curl);

// Decode JSON response
$result = json_decode($response, true);
$data = $result['data'] ?? [];

?>

<body>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0"> Shot Weapon Sparepart Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="login.php">Home</a></li>
                                    <li class="breadcrumb-item active">Spare Part Report</li>
                                    <li class="breadcrumb-item active">Shot Wepoan Spare Part Report</li>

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


                <div class="table-content">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h5 class="card-title mb-0 flex-grow-1" style="color: black;font-weight: 600;">Short Weapon Report</h5>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card-body">
                                    <table id="buttons-datatables" class="display table table-bordered" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class='text-center'>Sr.No</th>
                                                <th class='text-center'>Spare Part Name</th>
                                                <th class='text-center'>Weapon Name</th>
                                                <th class='text-center'>Status</th>
                                                <th class='text-center'>Weapon Type</th>
                                                <!-- <th class="text-center">Action</th> -->

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!empty($data)) {
                                                $sr = 1;
                                                foreach ($data as $row) {

                                                    $id = $row['id']; // fetch ID from API

                                                    echo "<tr>";
                                                    echo "<td class='text-center'>{$sr}</td>";
                                                    echo "<td class='text-center'>{$row['sparePartName']}</td>";
                                                    echo "<td class='text-center'>{$row['weaponName']}</td>";
                                                    echo "<td class='text-center'>{$row['status']}</td>";
                                                    echo "<td class='text-center'>{$row['weaponType']}</td>";

            //                                         echo "<td class='text-center'>
            //     <a href='../view/view_spartPartBYid.php?id={$id}' 
            //        class='btn btn-success btn-sm'>View</a>
            //   </td>";


                                                    echo "</tr>";

                                                    $sr++;
                                                }
                                            } else {
                                                echo "<tr><td colspan='7' class='text-center'>No data found</td></tr>";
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
    </div>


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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?php include "footer.php"; ?>