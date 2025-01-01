<nav class="m-3">
    <div class="nav nav-tabs" id="inner-nav-tab" role="tablist">
        <a class="nav-item nav-link active" id="beneficiary-request-tab" data-toggle="tab"
            href="#beneficiary-request-content" role="tab" aria-controls="beneficiary-request-content"
            aria-selected="true">Beneficiary Request</a>
        <a class="nav-item nav-link" id="account-number-tab" data-toggle="tab" href="#account-number-content" role="tab"
            aria-controls="account-number-content" aria-selected="false">Account Freeze Request</a>
        <a class="nav-item nav-link" id="social-request-tab" data-toggle="tab" href="#social-request-content" role="tab"
            aria-controls="social-request-content" aria-selected="false">Social Media Request</a>
    </div>
</nav>
<div class="tab-content" id="inner-nav-tabContent">
    <div class="tab-pane fade show active" id="beneficiary-request-content" role="tabpanel"
        aria-labelledby="beneficiary-request-tab">
        <?php include_once 'BeneficiaryRequest.php'; ?>
    </div>
    <div class="tab-pane fade" id="account-number-content" role="tabpanel" aria-labelledby="account-number-tab">
        <?php include_once 'AccountFreeze.php'; ?>
    </div>
    <div class="tab-pane fade" id="social-request-content" role="tabpanel" aria-labelledby="social-request-tab">
        <?php include_once 'SocialMediaRequest.php'; ?>
    </div>
</div>