<!-- Top Destinations -->
<div class="card border-0 px-25">
    <div class="card-header px-0 border-0">
        <h6 class="fw-500 fs-18">Top Destinations</h6>
        <p class="fs-14 text-muted mb-0">Countries receiving most messages</p>
    </div>
    <div class="card-body p-0">
        <!-- Destination List -->
        <div class="destination-list">
            @foreach($smsData['top_destinations'] as $index => $destination)
            <div class="destination-item d-flex justify-content-between align-items-center mb-20 p-15 {{ $index === 0 ? 'bg-primary-transparent' : 'bg-light' }} radius-md">
                <div class="d-flex align-items-center">
                    <div class="destination-rank me-15">
                        <span class="badge badge-round {{ $index === 0 ? 'badge-primary' : 'badge-light' }} badge-md">{{ $index + 1 }}</span>
                    </div>
                    <div class="destination-info">
                        <div class="fw-500 fs-14 color-dark">{{ $destination['country'] }}</div>
                        <div class="fs-12 text-muted">{{ number_format($destination['count']) }} messages</div>
                    </div>
                </div>
                <div class="destination-stats text-end">
                    <div class="fw-600 fs-16 {{ $index === 0 ? 'text-primary' : 'color-dark' }}">
                        {{ round($destination['count'] / $smsData['stats']['messages_this_month'] * 100, 1) }}%
                    </div>
                    <div class="progress progress-sm mt-5" style="height: 4px;">
                        <div class="progress-bar {{ $index === 0 ? 'bg-primary' : 'bg-light' }}" 
                             style="width: {{ $destination['count'] / $smsData['stats']['messages_this_month'] * 100 }}%"></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Summary Stats -->
        <div class="destination-summary mt-25 p-15 bg-info-transparent radius-md">
            <div class="row">
                <div class="col-6">
                    <div class="text-center">
                        <div class="fw-600 fs-16 text-info">{{ count($smsData['top_destinations']) }}</div>
                        <small class="text-muted">Countries</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-center">
                        <div class="fw-600 fs-16 text-info">
                            {{ round(array_sum(array_column($smsData['top_destinations'], 'count')) / $smsData['stats']['messages_this_month'] * 100, 1) }}%
                        </div>
                        <small class="text-muted">Coverage</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Regional Insights -->
        <div class="regional-insights mt-20">
            <h6 class="fw-500 fs-16 mb-15">Regional Insights</h6>
            <div class="insight-item d-flex align-items-center mb-10">
                <i class="uil uil-globe text-info me-10"></i>
                <span class="fs-14 text-muted">Most active region: North America</span>
            </div>
            <div class="insight-item d-flex align-items-center mb-10">
                <i class="uil uil-clock text-warning me-10"></i>
                <span class="fs-14 text-muted">Peak sending time: 2-4 PM EST</span>
            </div>
            <div class="insight-item d-flex align-items-center">
                <i class="uil uil-chart-growth text-success me-10"></i>
                <span class="fs-14 text-muted">Growing markets: UK, Australia</span>
            </div>
        </div>
    </div>
    <div class="card-footer px-0 border-0 pt-20">
        <a href="#" class="btn btn-outline-primary btn-sm w-100">
            <i class="uil uil-map me-5"></i> View Geographic Report
        </a>
    </div>
</div>