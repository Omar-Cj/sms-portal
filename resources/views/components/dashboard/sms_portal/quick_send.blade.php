<!-- Quick Send Message -->
<div class="card border-0 px-25 h-100">
    <div class="card-header px-0 border-0">
        <h6 class="fw-500 fs-18 d-flex align-center">
            <i class="uil uil-message me-10"></i> Quick Send Message
        </h6>
        <p class="text-light fs-14 mb-0">Send a test SMS message instantly</p>
    </div>
    <div class="card-body p-0">
        <form id="quickSendForm" class="mb-0">
            <div class="edit-profile__body">
                <div class="form-group mb-20">
                    <label for="recipient" class="color-dark fs-14 fw-500 align-center mb-10">Recipient Phone Number</label>
                    <input type="text" class="form-control ih-medium ip-gray radius-xs b-light px-15" id="recipient" placeholder="+1234567890" required>
                </div>
                
                <div class="form-group mb-20">
                    <label for="message" class="color-dark fs-14 fw-500 align-center mb-10">Message Content</label>
                    <textarea class="form-control" id="message" rows="4" maxlength="160" placeholder="Enter your SMS message here..." required></textarea>
                    <div class="d-flex justify-content-between align-items-center mt-10">
                        <small class="text-light">Characters: <span id="charCount">0</span>/160</small>
                        <small class="text-info">Estimated cost: <span id="estimatedCost">$0.05</span></small>
                    </div>
                </div>
                
                <div class="form-group mb-20">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="saveTemplate">
                            <label class="custom-control-label" for="saveTemplate">Save as template</label>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-xs" data-bs-toggle="modal" data-bs-target="#templatesModal">
                            <i class="uil uil-bookmark"></i> Use Template
                        </button>
                    </div>
                </div>
                
                <div class="button-group d-flex pt-25 justify-content-end">
                    <button type="button" class="btn btn-outline-light btn-default btn-squared me-15">Clear</button>
                    <button type="submit" class="btn btn-primary btn-default btn-squared">
                        <i class="uil uil-message me-5"></i> Send Message
                    </button>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Recent Sending Activity -->
    <div class="card-footer px-0 border-0 pt-25 mt-25 border-top">
        <h6 class="fw-500 fs-16 mb-15">Quick Stats</h6>
        <div class="row">
            <div class="col-6">
                <div class="d-flex align-items-center mb-10">
                    <div class="dm-title-info__icon me-10">
                        <span class="color-success">
                            <i class="uil uil-check-circle"></i>
                        </span>
                    </div>
                    <div class="dm-title-info__content">
                        <span class="fs-12 color-light">Today's Delivered</span>
                        <h6 class="fw-500 fs-14">1,247</h6>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="d-flex align-items-center mb-10">
                    <div class="dm-title-info__icon me-10">
                        <span class="color-warning">
                            <i class="uil uil-clock"></i>
                        </span>
                    </div>
                    <div class="dm-title-info__content">
                        <span class="fs-12 color-light">Pending</span>
                        <h6 class="fw-500 fs-14">52</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messageTextarea = document.getElementById('message');
    const charCount = document.getElementById('charCount');
    
    messageTextarea.addEventListener('input', function() {
        const length = this.value.length;
        charCount.textContent = length;
        
        if (length > 160) {
            charCount.classList.add('text-danger');
            charCount.classList.remove('text-light');
        } else {
            charCount.classList.remove('text-danger');
            charCount.classList.add('text-light');
        }
    });
});
</script>