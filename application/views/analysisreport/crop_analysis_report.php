<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Start::row -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card shadow-sm">
                    <div class="card-header bg-light d-flex align-items-center justify-content-between">
                        <div class="card-title mb-0">
                            <h5 class="mb-0 text-primary"><?= $card_title ?></h5>
                        </div>
                        <a href="<?= base_url('crop_analysis') ?>" class="btn btn-primary">
                            <i class="fe fe-bar-chart-2 me-1"></i> Analysis
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Left Column - Crop Details & Financial Metrics -->
                            <div class="col-xl-4 col-lg-5">
                                <!-- Crop Details Card -->
                                <div class="card border shadow-none mb-4">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fe fe-info me-1"></i> Crop Details</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="avatar avatar-sm bg-light rounded p-1 me-3">
                                                <i class="fe fe-tag fs-16 text-primary"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fs-12 text-muted">Crop Name</p>
                                                <h6 class="mb-0"><?= $crop_details['crop_name'] ?></h6>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="avatar avatar-sm bg-light rounded p-1 me-3">
                                                <i class="fe fe-package fs-16 text-primary"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fs-12 text-muted">Crop Variety</p>
                                                <h6 class="mb-0"><?= $crop_details['plant_variety_code'] ?></h6>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm bg-light rounded p-1 me-3">
                                                <i class="fe fe-calendar fs-16 text-primary"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fs-12 text-muted">Duration</p>
                                                <h6 class="mb-0"><?= $crop_details['duration_in_days'] ?> days</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Financial Metrics Card -->
                                <div class="card border shadow-none">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fe fe-dollar-sign me-1"></i> Financial Metrics</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="avatar avatar-sm bg-light rounded p-1 me-3">
                                                <i class="fe fe-arrow-down fs-16 text-danger"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fs-12 text-muted">Total Expenses</p>
                                                <h6 class="mb-0">₹ <?= number_format($total_expenses ?? 0, 2) ?></h6>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="avatar avatar-sm bg-light rounded p-1 me-3">
                                                <i class="fe fe-arrow-up fs-16 text-success"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fs-12 text-muted">Total Income</p>
                                                <h6 class="mb-0">₹ <?= number_format($total_income ?? 0, 2) ?></h6>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm bg-light rounded p-1 me-3">
                                                <i class="fe fe-trending-up fs-16 <?= ($profit >= 0) ? 'text-success' : 'text-danger' ?>"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fs-12 text-muted">Profit/Loss</p>
                                                <h6 class="mb-0 <?= ($profit >= 0) ? 'text-success' : 'text-danger' ?>">
                                                ₹ <?= number_format($profit ?? 0, 2) ?>
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column - Charts & Yield Data -->
                            <div class="col-xl-8 col-lg-7">
                                <!-- Income Trends Chart -->
                                <div class="card border shadow-none mb-4">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fe fe-activity me-1"></i> Income Trends</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="incomeChart" height="250"></canvas>
                                    </div>
                                </div>

                                <!-- Yield Metrics Table -->
                                <div class="card border shadow-none">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fe fe-layers me-1"></i> Yield Metrics</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Month</th>
                                                        <th>Total Yield (kg)</th>
                                                        <th>Yield Percentage</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $total_yield = array_sum(array_column($yield_data, 'total_yield'));
                                                    foreach ($yield_data as $yield):
                                                        $percentage = ($total_yield > 0) ? round(($yield['total_yield'] / $total_yield) * 100, 1) : 0;
                                                    ?>
                                                        <tr>
                                                            <td><?= $yield['month'] ?></td>
                                                            <td><?= number_format($yield['total_yield'], 2) ?></td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="progress flex-grow-1 ms-3 me-3" style="height: 5px;">
                                                                        <div class="progress-bar bg-primary" role="progressbar"
                                                                            style="width: <?= $percentage ?>%"
                                                                            aria-valuenow="<?= $percentage ?>"
                                                                            aria-valuemin="0"
                                                                            aria-valuemax="100">
                                                                        </div>
                                                                    </div>
                                                                    <span class="text-muted fs-12"><?= $percentage ?>%</span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                                <tfoot class="table-light">
                                                    <tr>
                                                        <th>Total</th>
                                                        <th><?= number_format($total_yield, 2) ?> kg</th>
                                                        <th>100%</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End::app-content -->

<!-- Chart Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Income Chart - Modified to Bar Chart
        const incomeData = <?= json_encode($income_trends ?? []) ?>;

        if (incomeData && incomeData.length > 0) {
            const labels = incomeData.map(item => item.income_date);
            const data = incomeData.map(item => parseFloat(item.total_income || 0));

            const ctx = document.getElementById('incomeChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Income',
                        data: data,
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 1,
                        borderRadius: 4,
                        hoverBackgroundColor: 'rgba(40, 167, 69, 0.9)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                maxTicksLimit: 10
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₹ ' + value;
                                }
                            },
                            grid: {
                                drawBorder: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Income: ₹ ' + context.parsed.y;
                                }
                            }
                        }
                    }
                }
            });
        } else {
            // Handle empty data
            document.getElementById('incomeChart').innerHTML =
                '<div class="text-center p-4 text-muted">No income data available</div>';
        }
    });
</script>