<!-- Account Balance & Credits -->
<div class="card border-0 px-25">
    <div class="card-header px-0 border-0">
        <h6 class="fw-500 fs-18 d-flex align-center justify-content-between">
            <span><i class="uil uil-wallet me-10"></i>Account Balance</span>
            <div class="dropdown dropleft">
                <a class="btn btn-link text-light btn-xs" href="#" role="button" id="balanceDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="uil uil-ellipsis-v"></i>
                </a>
                <div class="dropdown-menu" aria-labelledby="balanceDropdown">
                    <a class="dropdown-item" href="#">Purchase Credits</a>
                    <a class="dropdown-item" href="#">Billing History</a>
                    <a class="dropdown-item" href="#">Usage Reports</a>
                </div>
            </div>
        </h6>
    </div>
    <div class="card-body p-0">
        <!-- Main Balance Display -->
        <div class="balance-overview p-20 bg-light radius-xl mb-25">
            <div class="text-center">
                <h2 class="fw-600 text-primary mb-5">{{ number_format($smsData['stats']['account_balance']) }}</h2>
                <p class="fs-14 text-muted mb-15">SMS Credits Available</p>
                @if($smsData['stats']['balance_warning'])
                    <div class="alert alert-warning alert-sm mb-15">
                        <i class="uil uil-exclamation-triangle"></i> Low balance warning - Consider purchasing more credits
                    </div>
                @endif
                <button class="btn btn-primary btn-sm">
                    <i class="uil uil-plus"></i> Purchase Credits
                </button>
            </div>
        </div>
        
        <!-- Usage Breakdown -->
        <div class="row mb-20">
            <div class="col-12 mb-15">
                <h6 class="fw-500 fs-16">This Month's Usage</h6>
            </div>
            <div class="col-6">
                <div class="dm-title-info d-flex align-items-center mb-15">
                    <div class="dm-title-info__icon me-10">
                        <span class="color-primary">
                            <i class="uil uil-message"></i>
                        </span>
                    </div>
                    <div class="dm-title-info__content">
                        <span class="fs-12 color-light">Messages Sent</span>
                        <h6 class="fw-500 fs-14">{{ number_format($smsData['stats']['messages_this_month']) }}</h6>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="dm-title-info d-flex align-items-center mb-15">
                    <div class="dm-title-info__icon me-10">
                        <span class="color-success">
                            <i class="uil uil-dollar-sign"></i>
                        </span>
                    </div>
                    <div class="dm-title-info__content">
                        <span class="fs-12 color-light">Credits Used</span>
                        <h6 class="fw-500 fs-14">{{ number_format($smsData['stats']['messages_this_month']) }}</h6>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Credit Packages -->
        <div class="credit-packages">
            <h6 class="fw-500 fs-16 mb-15">Quick Purchase</h6>
            <div class="row">
                <div class="col-4">
                    <div class="credit-package text-center p-15 border radius-md">
                        <h6 class="fw-600 fs-14 mb-5">1,000</h6>
                        <p class="fs-12 text-muted mb-10">Credits</p>
                        <small class="text-success fw-500">$45</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="credit-package text-center p-15 border radius-md bg-primary text-white">
                        <h6 class="fw-600 fs-14 mb-5">5,000</h6>
                        <p class="fs-12 mb-10" style="color: rgba(255,255,255,0.8)">Credits</p>
                        <small class="fw-500">$200</small>
                        <div class="badge badge-round badge-warning badge-sm mt-5">Popular</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="credit-package text-center p-15 border radius-md">
                        <h6 class="fw-600 fs-14 mb-5">10,000</h6>
                        <p class="fs-12 text-muted mb-10">Credits</p>
                        <small class="text-success fw-500">$350</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Transactions -->
        <div class="recent-transactions mt-25">
            <h6 class="fw-500 fs-16 mb-15">Recent Transactions</h6>
            <div class="list-group list-group-flush">
                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div class="d-flex align-items-center">
                        <div class="transaction-icon me-10">
                            <i class="uil uil-plus text-success"></i>
                        </div>
                        <div>
                            <div class="fw-500 fs-14">Credit Purchase</div>
                            <small class="text-muted">Jan 10, 2025</small>
                        </div>
                    </div>
                    <span class="text-success fw-500">+5,000</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div class="d-flex align-items-center">
                        <div class="transaction-icon me-10">
                            <i class="uil uil-message text-primary"></i>
                        </div>
                        <div>
                            <div class="fw-500 fs-14">SMS Usage</div>
                            <small class="text-muted">Today</small>
                        </div>
                    </div>
                    <span class="text-muted fw-500">-247</span>
                </div>
            </div>
        </div>
    </div>
</div>