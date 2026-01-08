<?php
include "header.php";
// include 'config.php';
?>

<body>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0"></h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="login.php">Home</a></li>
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

                <div class="table-content">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h5 class="card-title mb-0 flex-grow-1 text-white" style="color: black; font-weight: 600;">
                                Long Weapon List
                            </h5>
                            <div>
                                <button id="addRow" class="btn btn-info text-white">
                                    <a href="add_long_daily_spareparts.php" class="nav-link text-white" data-key="t-starter">Add Weapon Name</a>
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card-body">
                                    <table id="buttons-datatables" class="display table table-bordered"
                                        style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Sr.No</th>
                                                <th class="text-center">Long Weapon Name</th>
                                                <th class="text-center">Today's Count</th>
                                                <th class="text-center">Summary</th>
                                                <th class="text-center">Report Date</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // === Fetch Data from API ===
                                            $curl = curl_init();

                                            curl_setopt_array($curl, array(
                                                CURLOPT_URL => $base_url . '/api/workshop/dailySparePartLongWeapon/getAll',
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

                                            if ($data && isset($data['data']) && count($data['data']) > 0) {
                                                $sr = 1;
                                                foreach ($data['data'] as $row) {
                                                    $id = htmlspecialchars($row['id']);
                                                    $weaponName = htmlspecialchars($row['weaponName']);
                                                    $todaysCount = htmlspecialchars($row['todaysCount']);
                                                    $summary = htmlspecialchars($row['summary']);
                                                    $reportDate = $row['reportDate'] ? htmlspecialchars($row['reportDate']) : 'N/A';

                                                    echo "<tr>
        <td class='text-center'>{$sr}</td>
        <td class='text-center'>{$weaponName}</td>
        <td class='text-center'>{$todaysCount}</td>
        <td class='text-center'>{$summary}</td>
        <td class='text-center'>{$reportDate}</td>
        <td class='text-center'>
            <a href='view_dailylongspare_part.php?id={$id}' class='btn btn-success btn-sm'>View</a>
            <a href='update_dailysapre_longweapon.php?id={$id}' class='btn btn-warning btn-sm'>Update</a>
            <a href='../controller/delete_longdailySparepart.php?id={$id}' 
               class='btn btn-danger btn-sm'
               onclick=\"return confirm('Are you sure you want to delete this record?');\">
               Delete
            </a>
        </td>
      </tr>";


                                                    $sr++;
                                                }
                                            } else {
                                                echo "<tr><td colspan='6' class='text-center text-danger'>No data available</td></tr>";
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

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"></script>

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