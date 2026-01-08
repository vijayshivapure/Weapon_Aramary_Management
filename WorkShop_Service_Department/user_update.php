<?php
include "header.php";

if (!isset($_POST['user_id'])) {
    echo "<script>alert('No ID provided!'); window.location.href='user_report.php';</script>";
    exit;
}

$id = (int) $_POST['user_id'];

// ======== Fetch Data from API by ID =========
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/workshop-user/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(['id' => (int)$id]),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

if (!isset($data['code']) || (int)$data['code'] !== 200 || empty($data['data'])) {
    $_SESSION['error_status'] = "Error fetching user details!";
    header("Location: add_user_report.php");
    exit;
}

$user = $data['data'];
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Update User</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Master Data</li>
                                <li class="breadcrumb-item active"><a href="add_user_report.php">User Report</a></li>
                                <li class="breadcrumb-item active">Update User</li>

                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ Show Session Alerts -->
            <?php
            if (isset($_SESSION['success_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>✅</strong> <?= $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php } elseif (isset($_SESSION['error_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>⚠️</strong> <?= $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php }
            unset($_SESSION['success_status']);
            unset($_SESSION['error_status']);
            ?>

            <div class="card">
                <div class="card-header d-flex align-items-center bg-primary">
                    <h4 class="card-title mb-0 text-white">Edit User Information</h4>
                </div>

                <div class="card-body">
                    <form action="Controller/check_add_userUpdate.php" method="POST">

                        <!-- Hidden ID -->
                        <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

                        <div class="row">

                            <!-- Name -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name"
                                    value="<?= htmlspecialchars($user['name']) ?>"
                                    class="form-control" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email"
                                    value="<?= htmlspecialchars($user['email']) ?>"
                                    class="form-control" required>
                            </div>

                            <!-- Mobile -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Mobile No</label>
                                <input type="text" name="mobileno"
                                    value="<?= htmlspecialchars($user['mobileno']) ?>"
                                    class="form-control" required>
                            </div>

                            <!-- Designation -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Designation</label>
                                <input type="text" name="designation"
                                    value="<?= htmlspecialchars($user['designation']) ?>"
                                    class="form-control" required>
                            </div>

                            <!-- Posting Date -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Posting Date</label>
                                <input type="date" name="postingdate"
                                    value="<?= htmlspecialchars($user['postingdate']) ?>"
                                    class="form-control" required>
                            </div>

                            <!-- Joining Date -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Joining Date</label>
                                <input type="date" name="joiningdate"
                                    value="<?= htmlspecialchars($user['joiningdate']) ?>"
                                    class="form-control" required>
                            </div>

                            <!-- Address -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address"
                                    value="<?= htmlspecialchars($user['address']) ?>"
                                    class="form-control" required>
                            </div>

                            <!-- Department -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Department</label>
                                <select name="department" class="form-select" required>
                                    <option value="">Select Department</option>
                                    <option value="Workshop Service Department"
                                        <?= $user['department'] === 'Workshop Service Department' ? 'selected' : '' ?>>
                                        Workshop Service Department
                                    </option>
                                    <option value="Butt Department"
                                        <?= $user['department'] === 'Butt Department' ? 'selected' : '' ?>>
                                        Butt Department
                                    </option>
                                    <option value="Distribution Department"
                                        <?= $user['department'] === 'Distribution Department' ? 'selected' : '' ?>>
                                        Distribution Department
                                    </option>
                                    <option value="Go-down Stock Department"
                                        <?= $user['department'] === 'Go-down Stock Department' ? 'selected' : '' ?>>
                                        Go-down Stock Department
                                    </option>
                                    <option value="Magazine Department"
                                        <?= $user['department'] === 'Magazine Department' ? 'selected' : '' ?>>
                                        Magazine Department
                                    </option>
                                    <option value="Workshop Department"
                                        <?= $user['department'] === 'Workshop Department' ? 'selected' : '' ?>>
                                        Workshop Department
                                    </option>
                                </select>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="ACTIVE"
                                        <?= $user['status'] === 'ACTIVE' ? 'selected' : '' ?>>
                                        Active
                                    </option>
                                    <option value="INACTIVE"
                                        <?= $user['status'] === 'INACTIVE' ? 'selected' : '' ?>>
                                        Inactive
                                    </option>
                                </select>
                            </div>

                            <!-- Password (Optional) -->
                            <!-- <div class="col-md-6 mt-3">
                                <label class="form-label">New Password (optional)</label>
                                <input type="password" name="password"
                                    class="form-control"
                                    placeholder="Leave blank to keep existing password">
                            </div> -->

                        </div>

                        <!-- Buttons -->
                        <div class="row mt-4 text-center">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-warning px-4">Update</button>
                                <a href="add_user_report.php" class="btn btn-secondary px-4 ms-2">Back</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>


        </div>
    </div>
</div>

<script>
    // Auto-hide session alerts after 3 seconds
    setTimeout(function() {
        var alert = document.getElementById('sessionAlert');
        if (alert) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }
    }, 3000);
</script>

<?php include "footer.php"; ?>