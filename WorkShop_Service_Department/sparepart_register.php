<?php
include "header.php";

$encrypted_weaponName = $_GET['weaponName'];
$weaponName = base64_decode($encrypted_weaponName);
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
                  <li class="breadcrumb-item active">WorkShop Service Department</li>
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
        
        <div class="row">
          <div class="col-xl-12">
            <div class="card">
              <div class="card-header">
                <h4 class="card-title mb-0" style="color: black; font-weight: 600; font-size: 15px;">Add SparePart</h4>
              </div>

              <div class="card-body">
                <form action="../view/check_sparepart_register.php" method="post">
                  <div class="row">
                    <div class="col-md-6 mt-3">
                      <label for="weaponName" class="form-label">Weapon Name</label>
                      <input type="text" id="weaponName" name="weaponName" class="form-control"
                        value="<?php echo htmlspecialchars($weaponName); ?>" readonly>
                    </div>

                    <div class="col-md-6 mt-3">
                      <label for="sparePartName" class="form-label">Sparepart Name</label>
                      <input type="text" id="sparePartName" name="sparePartName"
                        class="form-control" placeholder="Enter Sparepart Name" required>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-4 mt-3">
                      <button type="submit" name="submit" class="btn btn-success">Save</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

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

<?php include "footer.php"; ?>