<?php
session_start();

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable" data-theme="default" data-theme-colors="default">

<head>
    <meta charset="utf-8" />
    <title>Weapon Armary System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/custom.min.css" rel="stylesheet" type="text/css" />
</head>

<body>

    <!-- ✅ Session Message Section -->
    <!-- ✅ Session Message Section -->

<!-- Session & GET error messages -->
<?php 
// Show session success message
if (isset($_SESSION['message'])) { ?>
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show shadow" role="alert"
        style="min-width:300px;">
        <strong>✅</strong> <?= $_SESSION['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<script>
setTimeout(() => {
    const alert = document.getElementById('sessionAlert');
    if(alert) alert.classList.remove('show');
}, 3000);
</script>
<?php unset($_SESSION['message']); } ?>

<?php
// Show session error message
if (isset($_SESSION['error_status'])) { ?>
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show shadow" role="alert"
        style="min-width:300px;">
        <strong>⚠️</strong> <?= $_SESSION['error_status']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<script>
setTimeout(() => {
    const alert = document.getElementById('sessionAlert');
    if(alert) alert.classList.remove('show');
}, 3000);
</script>
<?php unset($_SESSION['error_status']); } ?>

<?php
// Show GET error message (from checklogin.php redirect)
if (isset($_GET['error'])) { ?>
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show shadow" role="alert"
        style="min-width:300px;">
        <strong>⚠️</strong> <?= htmlspecialchars($_GET['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<script>
setTimeout(() => {
    const alert = document.getElementById('sessionAlert');
    if(alert) alert.classList.remove('show');
}, 3000);
</script>
<?php } ?>



    <style>
    /* ✅ Style for left image section */
    .login-left-image {
        background: url('http://localhost/army/WeaponArmaryManagementSystem/assets/images/plolice_Ayuktalay2.png') no-repeat center center;
        background-size: cover;
        height: 100%;
        width: 100%;
        border-radius: 0;
    }

    .login-overlay {
        background: rgba(0, 0, 0, 0.3);
        height: 100%;
        width: 100%;
        border-radius: 0;
    }
    </style>
    <style>
    /* ✅ Full-height left image with overlay */
    .login-image-container {
        position: relative;
        height: 100%;
        width: 100%;
    }

    label {
        font-weight: 600;
    }

    .login-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-top-left-radius: .5rem;
        border-bottom-left-radius: .5rem;
    }

    .login-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4);
        /* ✅ semi-transparent dark overlay */
        border-top-left-radius: .5rem;
        border-bottom-left-radius: .5rem;
    }

    /* Optional: to keep the image hidden on smaller screens */
    @media (max-width: 991px) {
        .login-image-container {
            display: none;
        }
    }
    </style>
    <!-- auth-page wrapper -->
    <div class="auth-page-wrapper py-5 d-flex justify-content-center align-items-center min-vh-100"
        style="background:linear-gradient(135deg, #0f172a 0%, #1e3a8a 40%, #2563eb 100%)">
        <div class="auth-page-content overflow-hidden pt-lg-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card overflow-hidden shadow-lg border-0 rounded-4">
                            <div class="row g-0">

                                <!-- ✅ Left Image with Overlay -->
                                <div class="col-lg-6">
                                    <div class="login-image-container">
                                        <img src="assets/images/plolice_Ayuktalay2.png" alt="Police Department">
                                        <div class="login-image-overlay"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="p-lg-5 p-4">
                                        <div class="text-center mb-4">
                                            <!-- ✅ Logo -->
                                            <img src="assets/images/maharashtra-police-logo.png"
                                                alt="Weapon Armary Logo" style="width: 80%;
    height: 80px;
    object-fit: contain;
    margin-top: -8%;">

                                            <!-- ✅ Welcome Text -->
                                            <h4 class="text-primary fw-bold mb-1">Weapon Armary System</h4>
                                            <!-- <p class="text-muted mb-0">Login to continue to <strong>Weapon Armary System</strong></p> -->
                                        </div>


                                        <div class="mt-4">
                                            <form method="POST" action="checklogin.php">

                                                <div class="mb-3">
                                                    <label for="username" class="form-label">Username</label>
                                                    <input type="text" class="form-control" name="username"
                                                        id="username" placeholder="Enter username" required>
                                                </div>

                                                <div class="mb-3">
                                                    <div class="float-end">
                                                        <a href="auth-pass-reset-cover.html" class="text-muted">Forgot
                                                            password?</a>
                                                    </div>
                                                    <label class="form-label" for="password-input">Password</label>
                                                    <div class="position-relative auth-pass-inputgroup mb-3">
                                                        <input type="password" name="password"
                                                            class="form-control pe-5 password-input"
                                                            placeholder="Enter password" id="password-input" required>
                                                        <button
                                                            class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                            type="button" id="password-addon">
                                                            <i class="ri-eye-fill align-middle"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- <div class="mb-3">
                                                    <label for="departmentId" class="form-label">Department</label>
                                                    <select class="form-control" name="departmentId" required>
                                                        <option value="1">Admin Department</option>
                                                        <option value="2">Warehouse</option>
                                                        <option value="3">Magzine</option>
                                                        <option value="4">Bell of Arms</option>
                                                        <option value="5">Workshop Servicing</option>
                                                        <option value="6">Butt Department</option>
                                                        <option value="7">Police Station</option>
                                                    </select>
                                                </div> -->


                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="auth-remember-check">
                                                    <label class="form-check-label" for="auth-remember-check">Remember
                                                        me</label>
                                                </div>

                                                <div class="mt-4">
                                                    <button class="btn btn-success w-100" type="submit">Sign In</button>
                                                </div>

                                                <div class="mt-4 text-center">
                                                    <div class="signin-other-title">
                                                        <h5 class="fs-13 mb-4 title">Sign In with</h5>
                                                    </div>

                                                    <div>
                                                        <button type="button" class="btn btn-primary btn-icon"><i
                                                                class="ri-facebook-fill fs-16"></i></button>
                                                        <button type="button" class="btn btn-danger btn-icon"><i
                                                                class="ri-google-fill fs-16"></i></button>
                                                        <button type="button" class="btn btn-dark btn-icon"><i
                                                                class="ri-github-fill fs-16"></i></button>
                                                        <button type="button" class="btn btn-info btn-icon"><i
                                                                class="ri-twitter-fill fs-16"></i></button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                        <!-- <div class="mt-5 text-center">
                                            <p class="mb-0">Don't have an account?
                                                <a href="auth-signup-cover.html"
                                                    class="fw-semibold text-primary text-decoration-underline">Signup</a>
                                            </p>
                                        </div> -->
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer galaxy-border-none">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <p class="mb-0" style="color:white;">
                            © <script>
                            document.write(new Date().getFullYear())
                            </script>
                            <strong style="color:white;">Design & Develop by Arinoz Technologies PVT LTD</strong>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- JS -->
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/libs/node-waves/waves.min.js"></script>
    <script src="assets/libs/feather-icons/feather.min.js"></script>
    <script src="assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="assets/js/plugins.js"></script>
    <script src="assets/js/pages/password-addon.init.js"></script>

    <!-- ✅ Auto-hide alert -->
    <script>
    const alertBox = document.getElementById('sessionAlert');
    if (alertBox) {
        setTimeout(() => {
            const alert = new bootstrap.Alert(alertBox);
            alert.close();
        }, 3000); // Auto close after 3 seconds
    }
    </script>
</body>

</html>