<!-- Start::app-content -->



<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Start::row -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card shadow-sm">
                    <div class="card-header bg-light d-flex align-items-center justify-content-between">
                        <div class="card-title mb-0">
                            <h5 class="mb-0 text-primary"><?= $page_title ?></h5>
                        </div>
                        <!-- <div class="btn-group">
                            <button class="btn btn-primary" onclick="window.print()">
                                <i class="fe fe-printer me-1"></i> Print
                            </button>
                            <button class="btn btn-primary" id="exportReport">
                                <i class="fe fe-download me-1"></i> Export
                            </button>
                        </div> -->
                    </div>
                    <div class="card-body">
                        <!-- Filter Form -->
                        <div class="card border shadow-none mb-4">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0"><i class="fe fe-filter me-1"></i> Filter Options</h6>
                            </div>
                            <div class="card-body">
                                <form method="get" action="<?= current_url() ?>">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Select Crops</label>
                                                <select class="form-control" name="crop_name" id="crop_name">
                                                    <option value="">All Crops</option>
                                                    <?php
                                                    $unique_crops = [];
                                                    foreach ($all_varieties as $variety) {
                                                        if (!in_array($variety['crop_name'], $unique_crops)) {
                                                            $unique_crops[] = $variety['crop_name'];
                                                            $selected = (!empty($selected_crop) && $selected_crop == $variety['crop_name']) ? 'selected' : '';
                                                            echo '<option value="' . $variety['crop_name'] . '" ' . $selected . '>' . $variety['crop_name'] . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Plant Variety Code Dropdown -->
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                            <label class="form-label">Plant Variety</label>
                                            <select class="form-control" name="variety_codes[]" id="plant_variety_code" multiple>
                                                <option value="">All Varieties</option>
                                                <?php if (!empty($selected_crop)): ?>
                                                    <?php foreach ($all_varieties as $variety): ?>
                                                        <?php if ($variety['crop_name'] == $selected_crop): ?>
                                                            <option value="<?= $variety['plant_variety_code'] ?>"
                                                                <?= in_array($variety['plant_variety_code'], $selected_varieties) ? 'selected' : '' ?>>
                                                                <?= $variety['plant_variety_code'] ?>
                                                                <?= !empty($variety['variety_name']) ? '(' . $variety['variety_name'] . ')' : '' ?>
                                                            </option>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="form-label">Start Date</label>
                                                <input type="date" class="form-control" name="start_date" value="<?= $start_date ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="form-label">End Date</label>
                                                <input type="date" class="form-control" name="end_date" value="<?= $end_date ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fe fe-refresh-cw me-1"></i> Apply
                                            </button>

                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Summary Cards -->
                        <div class="row mb-4">
                            <div class="col-xl-4 col-md-6">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm bg-primary-gradient text-white rounded p-1 me-3">
                                                <i class="fe fe-package fs-16"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fs-12 text-muted">Total Yield</p>
                                                <h4 class="mb-0"><?= number_format($total_yield, 2) ?> kg</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm bg-danger-gradient text-white rounded p-1 me-3">
                                                <i class="fe fe-activity fs-16"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fs-12 text-muted">Total Expenses</p>
                                                <h4 class="mb-0">₹ <?= number_format($total_expenses, 2) ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm bg-success-gradient text-white rounded p-1 me-3">
                                                <i class="fe fe-dollar-sign fs-16"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fs-12 text-muted">Total Income</p>
                                                <h4 class="mb-0">₹ <?= number_format($total_income, 2) ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Trends Chart -->
                        <div class="card border shadow-none mb-4">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0"><i class="fe fe-trending-up me-1"></i> Financial Trends</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="financialTrendsChart" height="300"></canvas>
                            </div>
                        </div>

                        <!-- Comparison Charts -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border shadow-none h-100">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fe fe-bar-chart me-1"></i> Yield Comparison</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="yieldComparisonChart" height="250"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border shadow-none h-100">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fe fe-pie-chart me-1"></i> Profit Comparison</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="profitComparisonChart" height="250"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detailed Performance Table -->
                        <div class="card border shadow-none">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0"><i class="fe fe-grid me-1"></i> Crop Performance Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="performanceTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Crop</th>
                                                <!-- <th>Duration (Days)</th> -->
                                                <th>Yield (kg)</th>
                                                <th>Expenses (₹)</th>
                                                <th>Income (₹)</th>
                                                <th>Profit (₹)</th>
                                                <th>ROI (%)</th>
                                                <th>Yield/Expense</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($crop_performance as $crop): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?= htmlspecialchars($crop['crop_name']) ?></strong>
                                                        <div class="text-muted fs-11"><?= htmlspecialchars($crop['variety_code']) ?></div>
                                                    </td>
                                                    <!-- <td><?= $crop['duration_in_days'] ?></td> -->
                                                    <td><?= number_format($crop['total_yield'], 2) ?></td>
                                                    <td>₹ <?= number_format($crop['total_expenses'], 2) ?></td>
                                                    <td>₹ <?= number_format($crop['total_income'], 2) ?></td>
                                                    <td>
                                                        <div class="<?= ($crop['profit'] >= 0) ? 'text-success' : 'text-danger' ?>">
                                                            ₹ <?= number_format($crop['profit'], 2) ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="<?= ($crop['roi'] >= 0) ? 'text-success' : 'text-danger' ?>">
                                                            <?= number_format($crop['roi'], 1) ?>%
                                                        </div>
                                                    </td>
                                                    <td><?= number_format($crop['yield_expense_ratio'], 2) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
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
</div>
<!-- End::app-content -->

<!-- Chart Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 for multiple selection
        $('#plant_variety_code').select2({
            placeholder: "All Varieties",
            allowClear: true
        });

        // Get variety on crop change
        $('#crop_name').on('change', function() {
            const crop = $(this).val();
            const varietySelect = $('#plant_variety_code');

            if (!crop) {
                // If "All Crops" is selected, show just "All Varieties" option
                varietySelect.html('<option value="">All Varieties</option>');
                varietySelect.val('').trigger('change');
                return;
            }

            $.post("<?= base_url('crop_analysis/get_varieties') ?>", {
                crop_name: crop
            }, function(data) {
                let options = '<option value="">All Varieties</option>';
                if (data && data.length > 0) {
                    data.forEach(function(variety) {
                        // Check if this variety was previously selected
                        const selectedVarieties = <?= !empty($selected_varieties) ? json_encode($selected_varieties) : '[]' ?>;
                        const isSelected = selectedVarieties.includes(variety.plant_variety_code);
                        options += `<option value="${variety.plant_variety_code}" ${isSelected ? 'selected' : ''}>${variety.plant_variety_code}${variety.variety_name ? '('+variety.variety_name+')' : ''}</option>`;
                    });
                } else {
                    options += '<option value="">No varieties found</option>';
                }
                varietySelect.html(options);
                varietySelect.trigger('change');
            }, 'json').fail(function() {
                varietySelect.html('<option value="">Error loading varieties</option>');
                varietySelect.trigger('change');
            });
        });

        // Set initial state based on submitted values
        <?php if (!empty($selected_crop)): ?>
            $('#crop_name').val('<?= $selected_crop ?>').trigger('change');
        <?php else: ?>
            // If no crop selected, show "All Varieties" placeholder
            $('#plant_variety_code').html('<option value="">All Varieties</option>');
            $('#plant_variety_code').val('').trigger('change');
        <?php endif; ?>
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Select2 for multi-select dropdown
        $('.select2').select2({
            placeholder: "Select crops...",
            width: '100%'
        });

        // Define chart colors globally
        const chartColors = {
            income: {
                border: 'rgba(40, 167, 69, 1)',
                background: 'rgba(40, 167, 69, 0.1)'
            },
            expenses: {
                border: 'rgba(220, 53, 69, 1)',
                background: 'rgba(220, 53, 69, 0.1)'
            },
            profit: {
                border: 'rgba(23, 162, 184, 1)',
                background: 'rgba(23, 162, 184, 0.1)'
            },
            yield: {
                border: 'rgba(13, 110, 253, 1)',
                background: 'rgba(13, 110, 253, 0.7)'
            },
            doughnut: [
                'rgba(40, 167, 69, 0.7)',
                'rgba(13, 110, 253, 0.7)',
                'rgba(255, 193, 7, 0.7)',
                'rgba(111, 66, 193, 0.7)',
                'rgba(214, 51, 132, 0.7)'
            ],
            doughnutBorder: [
                'rgba(40, 167, 69, 1)',
                'rgba(13, 110, 253, 1)',
                'rgba(255, 193, 7, 1)',
                'rgba(111, 66, 193, 1)',
                'rgba(214, 51, 132, 1)'
            ]
        };

        // Global Chart.js configuration for stability
        Chart.defaults.font.family = "'Helvetica Neue', 'Helvetica', 'Arial', sans-serif";
        Chart.defaults.responsive = true;
        Chart.defaults.maintainAspectRatio = false;
        Chart.defaults.animations = false;
        Chart.defaults.transitions.active.animation.duration = 0;

        // Wait a bit for DOM to be fully ready
        setTimeout(function() {
            // Financial Trends Chart (Line Chart)
            const financialTrendsCtx = document.getElementById('financialTrendsChart');
            if (!financialTrendsCtx) return;

            const financialTrendsChart = new Chart(financialTrendsCtx, {
                type: 'line',
                data: {
                    labels: <?= json_encode($monthly_financials['labels']) ?>,
                    datasets: [{
                            label: 'Income',
                            data: <?= json_encode($monthly_financials['income']) ?>,
                            borderColor: chartColors.income.border,
                            backgroundColor: chartColors.income.background,
                            borderWidth: 2,
                            tension: 0.1,
                            fill: true,
                            pointRadius: 0
                        },
                        {
                            label: 'Expenses',
                            data: <?= json_encode($monthly_financials['expenses']) ?>,
                            borderColor: chartColors.expenses.border,
                            backgroundColor: chartColors.expenses.background,
                            borderWidth: 2,
                            tension: 0.1,
                            fill: true,
                            pointRadius: 0
                        },
                        {
                            label: 'Profit',
                            data: <?= json_encode($monthly_financials['profit']) ?>,
                            borderColor: chartColors.profit.border,
                            backgroundColor: chartColors.profit.background,
                            borderWidth: 2,
                            tension: 0.1,
                            fill: true,
                            pointRadius: 0
                        }
                    ]
                },
                options: {
                    animation: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            enabled: true,
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ₹' + context.parsed.y.toLocaleString('en-IN');
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                borderDash: [2, 2]
                            },
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value.toLocaleString('en-IN');
                                }
                            }
                        }
                    }
                }
            });

            // Create chart container with fixed height to prevent layout shifts
            const yieldContainer = document.getElementById('yieldComparisonChart').parentNode;
            yieldContainer.style.height = '300px';

            // Yield Comparison Chart (Bar Chart)
            const yieldComparisonCtx = document.getElementById('yieldComparisonChart');
            if (!yieldComparisonCtx) return;

            const yieldComparisonChart = new Chart(yieldComparisonCtx, {
                type: 'bar',
                data: {
                    labels: <?= json_encode(array_column($yield_comparison, 'label')) ?>,
                    datasets: [{
                        label: 'Yield (kg)',
                        data: <?= json_encode(array_column($yield_comparison, 'total_yield')) ?>,
                        backgroundColor: chartColors.yield.background,
                        borderColor: chartColors.yield.border,
                        borderWidth: 1,
                        borderRadius: 2,
                        barPercentage: 0.6,
                        categoryPercentage: 0.8
                    }]
                },
                options: {
                    animation: false,
                    layout: {
                        padding: {
                            left: 10,
                            right: 10,
                            top: 10,
                            bottom: 10
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: true,
                            callbacks: {
                                label: function(context) {
                                    return 'Yield: ' + context.parsed.y.toLocaleString('en-IN') + ' kg';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                borderDash: [2, 2]
                            },
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString('en-IN') + ' kg';
                                }
                            }
                        }
                    }
                }
            });

            // Create chart container with fixed height to prevent layout shifts
            const profitContainer = document.getElementById('profitComparisonChart').parentNode;
            profitContainer.style.height = '300px';

            // Profit Comparison Chart (Doughnut Chart) - Switched to Pie for stability
            const profitComparisonCtx = document.getElementById('profitComparisonChart');
            if (!profitComparisonCtx) return;

            const profitComparisonChart = new Chart(profitComparisonCtx, {
                type: 'pie', // Changed from doughnut to pie for better stability
                data: {
                    labels: <?= json_encode(array_column($profit_comparison, 'label')) ?>,
                    datasets: [{
                        data: <?= json_encode(array_column($profit_comparison, 'profit')) ?>,
                        backgroundColor: chartColors.doughnut,
                        borderColor: chartColors.doughnutBorder,
                        borderWidth: 1
                    }]
                },
                options: {
                    animation: false,
                    layout: {
                        padding: 20
                    },
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                boxWidth: 12,
                                padding: 15,
                                font: {
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ₹' + context.raw.toLocaleString('en-IN');
                                }
                            }
                        }
                    }
                }
            });

            // Fix for ChartDataLabels - conditionally apply only if the plugin is available
            if (typeof ChartDataLabels !== 'undefined') {
                // Apply datalabels configuration separately to avoid errors if plugin is missing
                profitComparisonChart.options.plugins.datalabels = {
                    formatter: (value) => {
                        if (Math.abs(value) < 1000) return '';
                        return '₹' + Math.round(value).toLocaleString('en-IN');
                    },
                    color: '#fff',
                    font: {
                        weight: 'bold',
                        size: 10
                    },
                    display: function(context) {
                        return Math.abs(context.dataset.data[context.dataIndex]) > 1000;
                    }
                };
                Chart.register(ChartDataLabels);
            }
        }, 100); // Small delay to ensure DOM is ready

        // Additional stability measures
        // Prevent chart redraws during window resize which can cause oscillation
        let isResizing = false;
        let resizeTimer;

        window.addEventListener('resize', function() {
            if (!isResizing) {
                // Hide charts during resize
                document.querySelectorAll('canvas').forEach(canvas => {
                    canvas.style.opacity = '0.5';
                });
                isResizing = true;
            }

            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                // Show charts after resize complete and force redraw
                document.querySelectorAll('canvas').forEach(canvas => {
                    canvas.style.opacity = '1';
                });
                isResizing = false;
            }, 300);
        });


    });
</script>