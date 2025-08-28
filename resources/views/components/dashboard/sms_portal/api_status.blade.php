<!-- API Status & Performance -->
<div class="card border-0 px-25">
    <div class="card-header px-0 border-0">
        <h6 class="fw-500 fs-18 d-flex align-items-center justify-content-between">
            <span><i class="uil uil-server me-10"></i>API Status</span>
            <span class="badge badge-round badge-success badge-md">
                <i class="uil uil-check-circle"></i> Operational
            </span>
        </h6>
    </div>
    <div class="card-body p-0">
        <!-- System Status -->
        <div class="system-status mb-25">
            <div class="status-item d-flex justify-content-between align-items-center mb-15 p-15 bg-success-transparent radius-md">
                <div class="d-flex align-items-center">
                    <div class="status-icon me-10">
                        <span class="badge badge-dot badge-success pulse"></span>
                    </div>
                    <div>
                        <span class="fw-500 fs-14 color-dark">SMS Gateway</span>
                        <div class="fs-12 text-muted">All systems operational</div>
                    </div>
                </div>
                <div class="text-success fw-500">99.9%</div>
            </div>
            
            <div class="status-item d-flex justify-content-between align-items-center mb-15 p-15 bg-success-transparent radius-md">
                <div class="d-flex align-items-center">
                    <div class="status-icon me-10">
                        <span class="badge badge-dot badge-success pulse"></span>
                    </div>
                    <div>
                        <span class="fw-500 fs-14 color-dark">API Endpoint</span>
                        <div class="fs-12 text-muted">Response time: 120ms</div>
                    </div>
                </div>
                <div class="text-success fw-500">Online</div>
            </div>
            
            <div class="status-item d-flex justify-content-between align-items-center mb-15 p-15 bg-success-transparent radius-md">
                <div class="d-flex align-items-center">
                    <div class="status-icon me-10">
                        <span class="badge badge-dot badge-success pulse"></span>
                    </div>
                    <div>
                        <span class="fw-500 fs-14 color-dark">Webhook Service</span>
                        <div class="fs-12 text-muted">Processing callbacks</div>
                    </div>
                </div>
                <div class="text-success fw-500">Active</div>
            </div>
        </div>
        
        <!-- API Performance Metrics -->
        <div class="api-metrics mb-25">
            <h6 class="fw-500 fs-16 mb-15">Performance Metrics</h6>
            <div class="row">
                <div class="col-6 mb-15">
                    <div class="metric-card text-center p-15 bg-light radius-md">
                        <div class="fw-600 fs-18 text-primary">1.2s</div>
                        <small class="text-muted">Avg Response</small>
                    </div>
                </div>
                <div class="col-6 mb-15">
                    <div class="metric-card text-center p-15 bg-light radius-md">
                        <div class="fw-600 fs-18 text-success">99.8%</div>
                        <small class="text-muted">Success Rate</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="metric-card text-center p-15 bg-light radius-md">
                        <div class="fw-600 fs-18 text-info">15.2K</div>
                        <small class="text-muted">API Calls Today</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="metric-card text-center p-15 bg-light radius-md">
                        <div class="fw-600 fs-18 text-warning">5</div>
                        <small class="text-muted">Rate Limited</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Active API Keys -->
        <div class="api-keys mb-25">
            <h6 class="fw-500 fs-16 mb-15">Active API Keys</h6>
            <div class="api-key-list">
                <div class="api-key-item d-flex justify-content-between align-items-center mb-10 p-15 border radius-md">
                    <div class="d-flex align-items-center">
                        <div class="key-icon me-10">
                            <i class="uil uil-key-skeleton text-primary"></i>
                        </div>
                        <div>
                            <span class="fw-500 fs-14 color-dark">Production Key</span>
                            <div class="fs-12 text-muted">sk_prod_•••••••••••••••••••••••••2a4f</div>
                        </div>
                    </div>
                    <span class="badge badge-round badge-success badge-md">Active</span>
                </div>
                
                <div class="api-key-item d-flex justify-content-between align-items-center mb-10 p-15 border radius-md">
                    <div class="d-flex align-items-center">
                        <div class="key-icon me-10">
                            <i class="uil uil-key-skeleton text-warning"></i>
                        </div>
                        <div>
                            <span class="fw-500 fs-14 color-dark">Test Key</span>
                            <div class="fs-12 text-muted">sk_test_•••••••••••••••••••••••••8b1c</div>
                        </div>
                    </div>
                    <span class="badge badge-round badge-warning badge-md">Testing</span>
                </div>
                
                <div class="api-key-item d-flex justify-content-between align-items-center p-15 border radius-md">
                    <div class="d-flex align-items-center">
                        <div class="key-icon me-10">
                            <i class="uil uil-key-skeleton text-info"></i>
                        </div>
                        <div>
                            <span class="fw-500 fs-14 color-dark">Development Key</span>
                            <div class="fs-12 text-muted">sk_dev_•••••••••••••••••••••••••9d7e</div>
                        </div>
                    </div>
                    <span class="badge badge-round badge-info badge-md">Dev</span>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="api-actions">
            <div class="row">
                <div class="col-6">
                    <a href="#" class="btn btn-outline-primary btn-sm w-100 mb-10">
                        <i class="uil uil-plus me-5"></i> New API Key
                    </a>
                </div>
                <div class="col-6">
                    <a href="#" class="btn btn-outline-info btn-sm w-100 mb-10">
                        <i class="uil uil-book-open me-5"></i> API Docs
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
    }
}
</style>