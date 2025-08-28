<!-- Key Metrics Cards -->
<div class="col-12 mb-25">
    <div class="row">
        <!-- Messages This Month -->
        <div class="col-xxl-3 col-sm-6 mb-25">
            <div class="ap-po-details ap-po-details--2 p-25 radius-xl d-flex justify-content-between">
                <div class="overview-content w-100">
                    <div class="ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <p class="ap-po-details__title">Messages This Month</p>
                            <h1 class="ap-po-details__amount">{{ number_format($smsData['stats']['messages_this_month']) }}</h1>
                            <div class="ap-po-details__progress">
                                <span class="color-success"><i class="uil uil-arrow-up"></i>{{ $smsData['stats']['messages_trend'] }}</span>
                                <small>Since last month</small>
                            </div>
                        </div>
                        <div class="ap-po-details__icon-area">
                            <div class="svg-icon order-bg-opacity-primary">
                                <i class="uil uil-message text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delivery Rate -->
        <div class="col-xxl-3 col-sm-6 mb-25">
            <div class="ap-po-details ap-po-details--2 p-25 radius-xl d-flex justify-content-between">
                <div class="overview-content w-100">
                    <div class="ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <p class="ap-po-details__title">Delivery Rate</p>
                            <h1 class="ap-po-details__amount">{{ $smsData['stats']['delivery_rate'] }}%</h1>
                            <div class="ap-po-details__progress">
                                <span class="color-success"><i class="uil uil-arrow-up"></i>{{ $smsData['stats']['delivery_trend'] }}</span>
                                <small>Since last month</small>
                            </div>
                        </div>
                        <div class="ap-po-details__icon-area">
                            <div class="svg-icon order-bg-opacity-success">
                                <i class="uil uil-check-circle text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Balance -->
        <div class="col-xxl-3 col-sm-6 mb-25">
            <div class="ap-po-details ap-po-details--2 p-25 radius-xl d-flex justify-content-between">
                <div class="overview-content w-100">
                    <div class="ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <p class="ap-po-details__title">Credits Remaining</p>
                            <h1 class="ap-po-details__amount">{{ number_format($smsData['stats']['account_balance']) }}</h1>
                            <div class="ap-po-details__progress">
                                @if($smsData['stats']['balance_warning'])
                                    <span class="color-danger"><i class="uil uil-exclamation-triangle"></i>Low Balance</span>
                                @else
                                    <span class="color-info"><i class="uil uil-wallet"></i>Good Balance</span>
                                @endif
                                <small>SMS Credits</small>
                            </div>
                        </div>
                        <div class="ap-po-details__icon-area">
                            <div class="svg-icon order-bg-opacity-info">
                                <i class="uil uil-dollar-sign text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active API Keys -->
        <div class="col-xxl-3 col-sm-6 mb-25">
            <div class="ap-po-details ap-po-details--2 p-25 radius-xl d-flex justify-content-between">
                <div class="overview-content w-100">
                    <div class="ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <p class="ap-po-details__title">Active API Keys</p>
                            <h1 class="ap-po-details__amount">{{ $smsData['stats']['active_api_keys'] }}</h1>
                            <div class="ap-po-details__progress">
                                <span class="color-secondary"><i class="uil uil-key-skeleton"></i>Active</span>
                                <small>API Integrations</small>
                            </div>
                        </div>
                        <div class="ap-po-details__icon-area">
                            <div class="svg-icon order-bg-opacity-secondary">
                                <i class="uil uil-key-skeleton-alt text-secondary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>