@extends('admin.layout.app')

@section('content')

<style>
    .card {
        border: 0 !important;
        border-radius: 17px !important;

    }

    .demo {
        border-left: 5px solid #7F73F1;
        border-radius: 12px;
        border-right: 5px solid #7F73F1;
    }
</style>

<!-- Main Wrapper -->
<div class="main-wrapper">

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <div class="row g-4">

                <!-- Total Admins -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Total Admins</h4>
                                    <h2 class="text-primary mb-1">{{ $adminCount }}</h2>
                                    <p class="text-muted small mb-0">Count of Admin Accounts</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Total Users -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Total Users</h4>
                                    <h2 class="text-primary mb-1">{{ $userCount }}</h2>
                                    <p class="text-muted small mb-0">Registered Users</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Categories -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Total Categories</h4>
                                    <h2 class="text-primary mb-1">{{ $categoryCount }}</h2>
                                    <p class="text-muted small mb-0">Active Categories</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Total Roles -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Total Roles</h4>
                                    <h2 class="text-primary mb-1">{{ $roleCount }}</h2>
                                    <p class="text-muted small mb-0">Defined User Roles</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Products -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Total Products</h4>
                                    <h2 class="text-primary mb-1">{{ $productCount }}</h2>
                                    <p class="text-muted small mb-0">Items Available</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Bills -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Total Bills</h4>
                                    <h2 class="text-primary mb-1">{{ $billCount }}</h2>
                                    <p class="text-muted small mb-0">Invoices Issued</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Total Allleads -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">All Leads</h4>
                                    <h2 class="text-primary mb-1">{{ $allLeads }}</h2>
                                    <p class="text-muted small mb-0">Total All Leads</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Totla Leads -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Leads</h4>
                                    <h2 class="text-primary mb-1">{{ $lead }}</h2>
                                    <p class="text-muted small mb-0">Marked as Leads</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Total Confirmed -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Confirmed Leads</h4>
                                    <h2 class="text-primary mb-1">{{ $confirmedLeads }}</h2>
                                    <p class="text-muted small mb-0">Marked as Confirmed</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Total Complate -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Complete Leads</h4>
                                    <h2 class="text-primary mb-1">{{ $completeLeads }}</h2>
                                    <p class="text-muted small mb-0">Marked as Completed</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Total Rejected -->
                <div class="col-xl-4 col-md-6">
                    <div class="card area-chart-box mb-30 shadow-sm">
                        <div class="card-body demo">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Rejected Leads</h4>
                                    <h2 class="text-primary mb-1">{{ $rejectedLeads }}</h2>
                                    <p class="text-muted small mb-0">Marked as Rejected</p>

                                </div>
                                <div class="text-end">

                                    <div class="widgets-icons-2 d-flex justify-content-center align-items-center rounded-circle bg-primary text-white ms-auto" style="width: 50px; height: 50px;">
                                        <i class='bx bxs-wallet fs-4'></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                
                <!-- Product Chart -->
                <div class="col-12 mt-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Product Overview</h5>
                            <canvas id="productChart" height="100"></canvas>
                        </div>
                    </div>
                </div>



            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('productChart').getContext('2d');

    const productChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($productNames) !!},
            datasets: [
                {
                    label: 'Quantity',
                    data: {!! json_encode($productQuantities) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Price',
                    data: {!! json_encode($productPrices) !!},
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Product Quantity and Price Overview',
                    font: {
                        size: 18
                    }
                },
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Value'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Products'
                    }
                }
            }
        }
    });
</script>



@endsection