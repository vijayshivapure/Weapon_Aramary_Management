<?php
include "header.php";

// ================= Fetch All Users ==================
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL            => 'http://localhost:8080/api/workshop-user/getAll',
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
$data = json_decode($response, true);



// ================= Handle Delete Request (POST) ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user_id'])) {

  $id = (int) $_POST['delete_user_id'];
  $payload = json_encode(['id' => $id]);

  $curl = curl_init();
  curl_setopt_array($curl, [
    CURLOPT_URL => rtrim($base_url, '/') . '/api/workshop-user/delete',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
  ]);

  $delete_response = curl_exec($curl);

  if ($delete_response === false) {
    $_SESSION['error_status'] = "cURL Error: " . curl_error($curl);
    curl_close($curl);
  } else {
    curl_close($curl);
    $result = json_decode($delete_response, true);

    if ($result && isset($result['code']) && in_array($result['code'], [200, 204])) {
      $_SESSION['success_status'] = "User deleted successfully!";
    } else {
      $_SESSION['error_status'] = $result['message'] ?? "Error deleting user!";
    }
  }

  // ❌ NO REDIRECT HERE
}


// ================= Fetch All Users ==================
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => rtrim($base_url, '/') . '/api/workshop-user/getAll',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => 'POST',
));

$response = curl_exec($curl);
curl_close($curl);
$data = json_decode($response, true);
?>


<style>
  #buttons-datatables th,
  #buttons-datatables td {
    white-space: nowrap;
  }

  #buttons-datatables th:nth-child(2),
  #buttons-datatables td:nth-child(2) {
    width: 180px;
    text-align: center;
  }


  .main-content {
    font-family: Arial;
    font-size: 14px;
    color: grey;
  }

  .btn-action {
    padding: 3px 8px;
    font-size: 12px;
    margin: 2px;
  }

  .main-content {
    font-family: Arial;
    font-size: 14px;
    color: grey;
  }

  .btn-action {
    padding: 3px 8px;
    font-size: 12px;
    margin: 2px;
  }

  form.inline-form {
    display: inline;
  }
</style>


<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">User Report</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Master Data</li>
                <li class="breadcrumb-item active">Add User</li>

              </ol>
            </div>
          </div>
        </div>
      </div>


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



      <!-- ========================= WEAPON TABLE ========================= -->
      <div class="card">
        <div class="card-header d-flex align-items-center bg-primary">
          <h5 class="card-title mb-0 flex-grow-1  text-white">User Report</h5>
          <div>
            <button id="addRow" class="btn btn-info">
              <a href="add_user.php" class="nav-link text-white">Add User</a>
            </button>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table id="buttons-datatables"
              class="table table-bordered table-responsive dataTable no-footer custom-table"
              style="width: 100%;">

              <thead class="text-center bg-light">
                <tr>
                  <th>Sr.No</th>
                  <th>Action</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Mobile Number</th>
                  <th>Designation</th>

                  <th>Posting Date</th>
                  <th>Joining Date</th>
                  <th>Address</th>

                  <th>Department</th>
                  <th>Status</th>
                </tr>
              </thead>

              <tbody>
                <?php
                if (!empty($data['data']) && is_array($data['data'])) {
                  $sr = 1;
                  foreach ($data['data'] as $row) {

                    // 🔐 Encrypted ID for security
                    $encrypted_id = base64_encode($row['id']);
                ?>
                    <tr class="text-center">
                      <!-- Sr No -->
                      <td><?= $sr++; ?></td>

                      <!-- Actions -->
                      <td>
                        <form method="post" style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this user?');">
                          <input type="hidden" name="delete_user_id" value="<?= $row['id'] ?>">
                          <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>

                        <form action="user_update.php" method="post" style="display:inline;">
                          <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                          <button type="submit" class="btn btn-warning btn-sm">Update</button>
                        </form>

                        <form action="user_view.php" method="post" style="display:inline;">
                          <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                          <button type="submit" class="btn btn-success btn-sm">View</button>
                        </form>
                      </td>


                      <!-- Data -->
                      <td><?= htmlspecialchars($row['name']) ?></td>
                      <td><?= htmlspecialchars($row['email']) ?></td>
                      <td><?= htmlspecialchars($row['mobileno']) ?></td>
                      <td><?= htmlspecialchars($row['designation']) ?></td>

                      <td><?= htmlspecialchars($row['postingdate']) ?></td>
                      <td><?= htmlspecialchars($row['joiningdate']) ?></td>
                      <td><?= htmlspecialchars($row['address']) ?></td>


                      <td><?= htmlspecialchars($row['department']) ?></td>
                      <td>
                        <?= htmlspecialchars($row['status']) ?>
                      </td>

                    </tr>
                <?php
                  }
                } else {
                  echo '<tr>
                    <td colspan="8" class="text-center text-danger">
                        No users found
                    </td>
                  </tr>';
                }
                ?>
              </tbody>
            </table>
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