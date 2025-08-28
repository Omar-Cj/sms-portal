<!-- Usage Analytics Chart -->
<div class="card border-0 px-25">
    <div class="card-header px-0 border-0">
        <h6 class="fw-500 fs-18 d-flex align-center">SMS Usage Analytics
            <span class="badge badge-round badge-light badge-md ms-15">Last 30 days</span>
        </h6>
    </div>
    <div class="card-body p-0">
        <!-- Chart container -->
        <div class="parentContainer position-relative">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-12">
                        <div class="chart-container">
                            <canvas id="smsUsageChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Usage Summary -->
        <div class="row mt-25">
            <div class="col-6 col-sm-3">
                <div class="dm-title-info d-flex align-items-center mb-15">
                    <div class="dm-title-info__icon me-10">
                        <span class="color-primary">
                            <i class="uil uil-arrow-up"></i>
                        </span>
                    </div>
                    <div class="dm-title-info__content">
                        <span class="fs-12 color-light">Peak Day</span>
                        <h6 class="fw-500 fs-14">1,500 messages</h6>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="dm-title-info d-flex align-items-center mb-15">
                    <div class="dm-title-info__icon me-10">
                        <span class="color-info">
                            <i class="uil uil-chart"></i>
                        </span>
                    </div>
                    <div class="dm-title-info__content">
                        <span class="fs-12 color-light">Daily Average</span>
                        <h6 class="fw-500 fs-14">1,280 messages</h6>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="dm-title-info d-flex align-items-center mb-15">
                    <div class="dm-title-info__icon me-10">
                        <span class="color-success">
                            <i class="uil uil-dollar-sign"></i>
                        </span>
                    </div>
                    <div class="dm-title-info__content">
                        <span class="fs-12 color-light">This Month</span>
                        <h6 class="fw-500 fs-14">$787.10</h6>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="dm-title-info d-flex align-items-center mb-15">
                    <div class="dm-title-info__icon me-10">
                        <span class="color-warning">
                            <i class="uil uil-clock"></i>
                        </span>
                    </div>
                    <div class="dm-title-info__content">
                        <span class="fs-12 color-light">Avg Response</span>
                        <h6 class="fw-500 fs-14">1.2 seconds</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer px-0 border-0 pt-0">
        <div class="d-flex justify-content-between align-items-center">
            <span class="text-light fs-14">Updated 5 minutes ago</span>
            <a href="#" class="btn btn-outline-primary btn-xs">View Detailed Report</a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // SMS Usage Chart
    const ctx = document.getElementById('smsUsageChart');
    if (ctx) {
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($smsData['usage_chart_data']['labels']) !!},
                datasets: [{
                    label: 'Messages Sent',
                    data: {!! json_encode($smsData['usage_chart_data']['data']) !!},
                    borderColor: 'rgb(54, 162, 235)',
                    backgroundColor: 'rgba(54, 162, 235, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgb(54, 162, 235)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    }
                },
                elements: {
                    point: {
                        hoverRadius: 6
                    }
                }
            }
        });
    }
});
</script>