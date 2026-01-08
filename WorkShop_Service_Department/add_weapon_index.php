<?php
include "header.php";

// ========================= DELETE FUNCTIONALITY (POST – NO REDIRECT) =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_weapon_id'])) {

  $decoded_id = base64_decode($_POST['delete_weapon_id']);

  $curl = curl_init();
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/workshop/delete',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode([
      "id" => (int)$decoded_id
    ]),
    CURLOPT_HTTPHEADER => array(
      'Content-Type: application/json'
    ),
  ));

  $response = curl_exec($curl);
  $err = curl_error($curl);
  curl_close($curl);

  if ($err) {
    $_SESSION['error_status'] = "cURL Error: " . $err;
  } else {
    $deleteResponse = json_decode($response, true);

    if (isset($deleteResponse['code']) && $deleteResponse['code'] == 200) {
      $_SESSION['success_status'] = "Weapon deleted successfully!";
    } else {
      $_SESSION['error_status'] =
        $deleteResponse['message'] ?? "Failed to delete weapon.";
    }
  }

  // ❌ NO REDIRECT HERE
}


// ========================= FETCH DATA FROM API =========================
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'http://localhost:8080/api/workshop/getAll',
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
?>


<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Workshop Weapon List</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Masterdata</li>
                <li class="breadcrumb-item active">Add Weapon Name</li>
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
          <h5 class="card-title mb-0 flex-grow-1 text-white">Weapon Report</h5>
          <div>
            <button id="addRow" class="btn btn-info">
              <a href="add_weapon_name.php" class="nav-link text-white" data-key="t-starter">Add Weapon Name</a>
            </button>
          </div>
        </div>

        <div class="card-body">
          <table id="buttons-datatables" class="display table table-bordered dataTable" style="width:100%;">
            <thead>
              <tr class="text-center">
                <th>Sr.no</th>
                <th>Action</th>
                <th>Weapon Name</th>
                <th>Weapon Type</th>
                <th>Spare Part Name</th>
                <th>Status</th>

              </tr>
            </thead>
            <tbody>
              <?php
              if (!empty($data['data']) && is_array($data['data'])) {
                foreach ($data['data'] as $row) {
                  $encrypted_id = base64_encode($row['id']);
                  // Prepare spare part names
                  $sparePartsNames = '';
                  if (!empty($row['spareParts']) && is_array($row['spareParts'])) {
                    $names = array_map(function ($sp) {
                      return htmlspecialchars($sp['sparePartName'] ?? '');
                    }, $row['spareParts']);
                    $sparePartsNames = implode(', ', $names);
                  }
              ?>
                  <tr class="text-center">
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td>

                      <!-- DELETE (can stay GET or convert to POST later) -->
                      <form method="post" style="display:inline;"
                        onsubmit="return confirm('Are you sure you want to delete this record?');">

                        <input type="hidden" name="delete_weapon_id"
                          value="<?= base64_encode($row['id']) ?>">

                        <button type="submit" class="btn btn-danger btn-sm">
                          Delete
                        </button>
                      </form>


                      <!-- UPDATE -->
                      <form action="update_add_weapon_name.php" method="post" style="display:inline;">
                        <input type="hidden" name="weapon_id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn btn-warning btn-sm">Update</button>
                      </form>

                      <!-- VIEW -->
                      <form action="view_weaponBYid.php" method="post" style="display:inline;">
                        <input type="hidden" name="weapon_id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn btn-success btn-sm">View</button>
                      </form>

                    </td>
                    <td><?= htmlspecialchars($row['weaponName']) ?></td>
                    <td><?= htmlspecialchars($row['weaponType']) ?></td>
                    <td><?= $sparePartsNames ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>


                  </tr>
                <?php
                }
              } else { ?>
                <tr>
                  <td colspan="6" class="text-center">No weapons found</td>
                </tr>
              <?php } ?>
            </tbody>

          </table>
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