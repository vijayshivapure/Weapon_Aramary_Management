<?php
include "header.php";

// ✅ Initialize variables to prevent warnings
$totalWeaponItems = 0;
$totalSparePartItems = 0;
$totalStockQuantity = 0;
$totalReceivedQuantity = 0;
$totalDistributedQuantity = 0;
$totalReturnedQuantity = 0;
$totalAvailableQuantity = 0;
$errorMessage = "";

// Chart data arrays
$chartLabels = ['Weapons', 'Sparepart', 'Stock', 'Received', 'Distributed', 'Returned', 'Available'];
$chartData = [];
$chartColors = ['#727cf5', '#6c757d', '#0acf97', '#ffbc00', '#39afd1', '#fa5c7c', '#e3eaef'];

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/warehouse/dashboard/summary',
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

// ✅ Decode JSON Response
$data = json_decode($response);

// ✅ Extract Data Safely
if (isset($data->code) && $data->code == 200 && isset($data->data)) {
    $summary = $data->data;

    $totalWeaponItems = $summary->totalWeaponItems ?? 0;
    $totalSparePartItems = $summary->totalSparePartItems ?? 0;
    $totalStockQuantity = $summary->totalStockQuantity ?? 0;
    $totalReceivedQuantity = $summary->totalReceivedQuantity ?? 0;
    $totalDistributedQuantity = $summary->totalDistributedQuantity ?? 0;
    $totalReturnedQuantity = $summary->totalReturnedQuantity ?? 0;
    $totalAvailableQuantity = $summary->totalAvailableQuantity ?? 0;

    // Populate chart data array
    $chartData = [
        $totalWeaponItems,
        $totalSparePartItems,
        $totalStockQuantity,
        $totalReceivedQuantity,
        $totalDistributedQuantity,
        $totalReturnedQuantity,
        $totalAvailableQuantity
    ];
} else {
    $errorMessage = "Unable to fetch dashboard data.";
}
?>

<!-- Include Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                        <h5 class="mb-sm-0"><b>Workshop Service Dashboard</b></h5>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Workshop Service Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <?php if (!empty($errorMessage)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $errorMessage; ?>
                </div>
            <?php endif; ?>

            <div class="container-fluid">
                <!-- Summary Cards Row -->
                <div class="row g-3 mb-3">

                    <!-- Total Weapon Items -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-animate border-0 shadow-sm overflow-hidden">
                            <div class="card-body position-relative">
                                <div class="position-absolute end-0 top-0 p-3">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-primary bg-gradient rounded-circle">
                                            <i class="ri-shield-star-line text-white fs-20"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column h-100">
                                    <div class="mb-4">
                                        <p class="text-uppercase fw-semibold text-muted mb-2 fs-13">
                                            <i class="bx bx-building-house me-1"></i>Total Weapon Items
                                        </p>
                                        <div class="d-flex align-items-baseline">
                                            <h2 class="mb-0 fw-bold"><?php echo $totalWeaponItems; ?></h2>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge badge-soft-primary px-3 py-2">
                                                <i class="bx bx-building-house me-1"></i>Weapon
                                            </span>
                                            <small class="text-muted">Updated Now</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-primary bg-opacity-10 border-0 py-2 text-center">
                                <small class="text-primary fw-semibold">
                                    <i class="bx bx-building-house me-1"></i>Total Weapon Items
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Total Spare Part Items -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-animate border-0 shadow-sm overflow-hidden">
                            <div class="card-body position-relative">
                                <div class="position-absolute end-0 top-0 p-3">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-secondary bg-gradient rounded-circle">
                                            <i class="ri-tools-line text-white fs-20"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column h-100">
                                    <div class="mb-4">
                                        <p class="text-uppercase fw-semibold text-muted mb-2 fs-13">
                                            <i class="ri-store-2-line me-1"></i>Total Spare Part Items
                                        </p>
                                        <div class="d-flex align-items-baseline">
                                            <h2 class="mb-0 fw-bold"><?php echo $totalSparePartItems; ?></h2>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge badge-soft-info px-3 py-2">
                                                <i class="ri-archive-line me-1"></i>Sparepart
                                            </span>
                                            <small class="text-muted">Updated Now</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-info bg-opacity-10 border-0 py-2 text-center">
                                <small class="text-info fw-semibold">
                                    <i class="ri-store-2-line me-1"></i>Total Sparepart Items
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Total Stock Quantity -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-animate border-0 shadow-sm overflow-hidden">
                            <div class="card-body position-relative">
                                <div class="position-absolute end-0 top-0 p-3">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-success bg-gradient rounded-circle">
                                            <i class="bx bx-package fs-4 text-white"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column h-100">
                                    <div class="mb-4">
                                        <p class="text-uppercase fw-semibold text-muted mb-2 fs-13">
                                            <i class="bx bx-database me-1"></i>Total Stock Quantity
                                        </p>
                                        <div class="d-flex align-items-baseline">
                                            <h2 class="mb-0 fw-bold"><?php echo $totalStockQuantity; ?></h2>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge badge-soft-success px-3 py-2">
                                                <i class="bx bx-archive me-1"></i> Stock
                                            </span>
                                            <small class="text-muted">Updated Now</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-success bg-opacity-10 border-0 py-2 text-center">
                                <small class="text-success fw-semibold">
                                    <i class="bx bx-database me-1"></i>Total Stock Quantity
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Total Received Quantity -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-animate border-0 shadow-sm overflow-hidden">
                            <div class="card-body position-relative">
                                <div class="position-absolute end-0 top-0 p-3">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-info bg-gradient rounded-circle">
                                            <i class="bx bx-download fs-4 text-white"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column h-100">
                                    <div class="mb-4">
                                        <p class="text-uppercase fw-semibold text-muted mb-2 fs-13">
                                            <i class="ri-download-2-line me-1"></i>Total Received Quantity
                                        </p>
                                        <div class="d-flex align-items-baseline">
                                            <h2 class="mb-0 fw-bold"><?php echo $totalReceivedQuantity; ?></h2>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge badge-soft-info px-3 py-2">
                                                <i class="ri-download-2-line me-1"></i>Received
                                            </span>
                                            <small class="text-muted">Updated Now</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-info bg-opacity-10 border-0 py-2 text-center">
                                <small class="text-info fw-semibold">
                                    <i class="ri-download-2-line me-1"></i>Total Received Quantity
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Total Distributed Quantity -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-animate border-0 shadow-sm overflow-hidden">
                            <div class="card-body position-relative">
                                <div class="position-absolute end-0 top-0 p-3">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-danger bg-gradient rounded-circle">
                                            <i class="bx bx-upload fs-4 text-white"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column h-100">
                                    <div class="mb-4">
                                        <p class="text-uppercase fw-semibold text-muted mb-2 fs-13">
                                            <i class="ri-send-plane-line me-1"></i>Total Distributed Quantity
                                        </p>
                                        <div class="d-flex align-items-baseline">
                                            <h2 class="mb-0 fw-bold"><?php echo $totalDistributedQuantity; ?></h2>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge badge-soft-danger px-3 py-2">
                                                <i class="ri-send-plane-line me-1"></i>Distributed
                                            </span>
                                            <small class="text-muted">Updated Now</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-danger bg-opacity-10 border-0 py-2 text-center">
                                <small class="text-danger fw-semibold">
                                    <i class="ri-send-plane-line me-1"></i>Total Distributed Quantity
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Total Returned Quantity -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-animate border-0 shadow-sm overflow-hidden">
                            <div class="card-body position-relative">
                                <div class="position-absolute end-0 top-0 p-3">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-warning bg-gradient rounded-circle">
                                            <i class="bx bx-undo fs-4 text-white"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column h-100">
                                    <div class="mb-4">
                                        <p class="text-uppercase fw-semibold text-muted mb-2 fs-13">
                                            <i class="ri-repeat-line me-1"></i>Total Returned Quantity
                                        </p>
                                        <div class="d-flex align-items-baseline">
                                            <h2 class="mb-0 fw-bold"><?php echo $totalReturnedQuantity; ?></h2>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge badge-soft-warning px-3 py-2">
                                                <i class="ri-repeat-line me-1"></i>Returned
                                            </span>
                                            <small class="text-muted">Updated Now</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-warning bg-opacity-10 border-0 py-2 text-center">
                                <small class="text-warning fw-semibold">
                                    <i class="ri-repeat-line me-1"></i>Total Returned Quantity
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Total Available Quantity -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-animate border-0 shadow-sm overflow-hidden">
                            <div class="card-body position-relative">
                                <div class="position-absolute end-0 top-0 p-3">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-success bg-gradient rounded-circle">
                                            <i class="bx bx-check-shield fs-4 text-white"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column h-100">
                                    <div class="mb-4">
                                        <p class="text-uppercase fw-semibold text-muted mb-2 fs-13">
                                            <i class="ri-checkbox-circle-line me-1"></i>Total Available Quantity
                                        </p>
                                        <div class="d-flex align-items-baseline">
                                            <h2 class="mb-0 fw-bold"><?php echo $totalAvailableQuantity; ?></h2>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge badge-soft-success px-3 py-2">
                                                <i class="ri-checkbox-circle-line me-1"></i>Available
                                            </span>
                                            <small class="text-muted">Updated Now</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-success bg-opacity-10 border-0 py-2 text-center">
                                <small class="text-success fw-semibold">
                                    <i class="ri-checkbox-circle-line me-1"></i>Total Available Quantity
                                </small>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Charts Row -->
                <div class="row">
                    <!-- Bar Chart -->
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Warehouse Summary - Bar Chart</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="barChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Pie Chart -->
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Distribution Overview - Pie Chart</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="pieChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Chart Row -->
                <div class="row">
                    <!-- Line Chart -->
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Quantity Trends - Line Chart</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="lineChart" height="350"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Chart data from PHP
        const chartLabels = <?php echo json_encode($chartLabels); ?>;
        const chartData = <?php echo json_encode($chartData); ?>;
        const chartColors = <?php echo json_encode($chartColors); ?>;

        // Check if data is available
        console.log('Chart Labels:', chartLabels);
        console.log('Chart Data:', chartData);

        // Bar Chart
        const barCtx = document.getElementById('barChart');
        if (barCtx) {
            const barChart = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: 'Quantity',
                        data: chartData,
                        backgroundColor: chartColors,
                        borderColor: chartColors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.label}: ${context.parsed.y}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Quantity'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Categories'
                            }
                        }
                    }
                }
            });
        }

        // Pie Chart - Only show if there's data
        const pieCtx = document.getElementById('pieChart');
        if (pieCtx) {
            const pieChart = new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        data: chartData,
                        backgroundColor: chartColors,
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        // Line Chart
        const lineCtx = document.getElementById('lineChart');
        if (lineCtx) {
            const lineChart = new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: 'Warehouse Metrics',
                        data: chartData,
                        backgroundColor: 'rgba(114, 124, 245, 0.1)',
                        borderColor: '#727cf5',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Quantity'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Categories'
                            }
                        }
                    }
                }
            });
        }
    });
</script>

<?php
include "footer.php";
