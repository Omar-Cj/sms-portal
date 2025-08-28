<!-- Delivery Status Breakdown -->
<div class="card border-0 px-25">
    <div class="card-header px-0 border-0">
        <h6 class="fw-500 fs-18">Delivery Status</h6>
        <p class="fs-14 text-muted mb-0">Message delivery breakdown</p>
    </div>
    <div class="card-body p-0">
        <!-- Delivery Chart -->
        <div class="chart-container mb-25">
            <canvas id="deliveryChart" width="200" height="200"></canvas>
        </div>
        
        <!-- Status Breakdown List -->
        <div class="delivery-stats">
            <div class="d-flex justify-content-between align-items-center mb-15 p-15 bg-success-transparent radius-md">
                <div class="d-flex align-items-center">
                    <div class="status-indicator me-10">
                        <span class="badge badge-dot badge-success"></span>
                    </div>
                    <div>
                        <span class="fw-500 fs-14 color-dark">Delivered</span>
                        <div class="fs-12 text-muted">Successfully delivered messages</div>
                    </div>
                </div>
                <div class="text-end">
                    <div class="fw-600 fs-16 text-success">{{ $smsData['delivery_breakdown']['delivered'] }}%</div>
                    <small class="text-muted">{{ number_format($smsData['stats']['messages_this_month'] * $smsData['delivery_breakdown']['delivered'] / 100) }} msgs</small>
                </div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-15 p-15 bg-warning-transparent radius-md">
                <div class="d-flex align-items-center">
                    <div class="status-indicator me-10">
                        <span class="badge badge-dot badge-warning"></span>
                    </div>
                    <div>
                        <span class="fw-500 fs-14 color-dark">Pending</span>
                        <div class="fs-12 text-muted">In queue for delivery</div>
                    </div>
                </div>
                <div class="text-end">
                    <div class="fw-600 fs-16 text-warning">{{ $smsData['delivery_breakdown']['pending'] }}%</div>
                    <small class="text-muted">{{ number_format($smsData['stats']['messages_this_month'] * $smsData['delivery_breakdown']['pending'] / 100) }} msgs</small>
                </div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-15 p-15 bg-danger-transparent radius-md">
                <div class="d-flex align-items-center">
                    <div class="status-indicator me-10">
                        <span class="badge badge-dot badge-danger"></span>
                    </div>
                    <div>
                        <span class="fw-500 fs-14 color-dark">Failed</span>
                        <div class="fs-12 text-muted">Delivery failures</div>
                    </div>
                </div>
                <div class="text-end">
                    <div class="fw-600 fs-16 text-danger">{{ $smsData['delivery_breakdown']['failed'] }}%</div>
                    <small class="text-muted">{{ number_format($smsData['stats']['messages_this_month'] * $smsData['delivery_breakdown']['failed'] / 100) }} msgs</small>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="delivery-actions mt-20">
            <div class="row">
                <div class="col-12 mb-10">
                    <a href="#" class="btn btn-outline-primary btn-sm w-100">
                        <i class="uil uil-file-search-alt me-5"></i> View Failed Messages
                    </a>
                </div>
                <div class="col-12">
                    <a href="#" class="btn btn-outline-info btn-sm w-100">
                        <i class="uil uil-refresh me-5"></i> Retry Failed Messages
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Delivery Status Chart
    const deliveryCtx = document.getElementById('deliveryChart');
    if (deliveryCtx) {
        const deliveryChart = new Chart(deliveryCtx, {
            type: 'doughnut',
            data: {
                labels: ['Delivered', 'Pending', 'Failed'],
                datasets: [{
                    data: [
                        {{ $smsData['delivery_breakdown']['delivered'] }},
                        {{ $smsData['delivery_breakdown']['pending'] }},
                        {{ $smsData['delivery_breakdown']['failed'] }}
                    ],
                    backgroundColor: [
                        '#28a745',  // Success green
                        '#ffc107',  // Warning yellow
                        '#dc3545'   // Danger red
                    ],
                    borderWidth: 0,
                    cutout: '70%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
});
</script>