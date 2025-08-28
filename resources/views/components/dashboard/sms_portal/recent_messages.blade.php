<!-- Recent Messages -->
<div class="card border-0 px-25 h-100">
    <div class="card-header px-0 border-0">
        <h6 class="fw-500 fs-18 d-flex align-center">Recent Messages
            <span class="badge badge-round badge-success badge-sm ms-15">{{ count($smsData['recent_messages']) }} messages</span>
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table--default table-borderless">
                <thead>
                    <tr>
                        <th>Message ID</th>
                        <th>Recipient</th>
                        <th>Content</th>
                        <th>Status</th>
                        <th>Sent Time</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($smsData['recent_messages'] as $message)
                    <tr>
                        <td>
                            <span class="fw-500 text-dark">{{ $message['id'] }}</span>
                        </td>
                        <td>
                            <span class="text-body">{{ $message['recipient'] }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-center">
                                <span class="text-truncate" style="max-width: 200px;" title="{{ $message['message'] }}">{{ $message['message'] }}</span>
                            </div>
                        </td>
                        <td>
                            @switch($message['status'])
                                @case('delivered')
                                    <span class="badge badge-round badge-success badge-sm">
                                        <i class="uil uil-check-circle"></i> Delivered
                                    </span>
                                    @break
                                @case('pending')
                                    <span class="badge badge-round badge-warning badge-sm">
                                        <i class="uil uil-clock"></i> Pending
                                    </span>
                                    @break
                                @case('failed')
                                    <span class="badge badge-round badge-danger badge-sm">
                                        <i class="uil uil-exclamation-circle"></i> Failed
                                    </span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            <span class="text-light fs-13">{{ date('M j, H:i', strtotime($message['timestamp'])) }}</span>
                        </td>
                        <td>
                            <span class="text-success fw-500">${{ number_format($message['cost'], 2) }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer px-0 border-0 pt-0">
        <div class="d-flex justify-content-between align-items-center">
            <span class="text-light fs-14">Showing {{ count($smsData['recent_messages']) }} of latest messages</span>
            <a href="#" class="btn btn-outline-primary btn-xs">View All Messages</a>
        </div>
    </div>
</div>