<nav class="m-3">
    <div class="nav nav-tabs" id="inner-nav-tab" role="tablist">
        <a class="nav-item nav-link active" id="inner-nav-home-tab" data-toggle="tab" href="#inner-nav-home" role="tab"
            aria-controls="inner-nav-home" aria-selected="true">Beneficiary Request</a>
        <a class="nav-item nav-link" id="inner-nav-profile-tab" data-toggle="tab" href="#inner-nav-profile" role="tab"
            aria-controls="inner-nav-profile" aria-selected="false">Account
            Number</a>

    </div>
</nav>
<div class="tab-content" id="inner-nav-tabContent">
    <div class="tab-pane fade show active" id="inner-nav-home" role="tabpanel" aria-labelledby="inner-nav-home-tab">
        <?php include_once 'bankRequest.php'; ?>
    </div>
    <div class="tab-pane fade" id="inner-nav-profile" role="tabpanel" aria-labelledby="inner-nav-profile-tab">
    </div>
</div>