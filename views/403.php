<?php require base_path('views/partials/head.php') ?>

<title>Unauthorized</title>

<div class="ht-100v bg-sl-primary d-flex align-items-center justify-content-center">
    <div class="wd-lg-70p wd-xl-50p tx-center pd-x-40">
        <h1 class="tx-100 tx-xs-140 tx-normal tx-white mg-b-0">403!</h1>
        <h5 class="tx-xs-24 tx-normal tx-info mg-b-30 lh-5">You are not authorized to view this page.</h5>
        <p class="tx-16 mg-b-30 tx-white-5">Log in with an account that has the required permissions.</p>

        <div class="tx-center mg-t-20">Back to <a href="<?= $_SESSION['user']['is_admin'] === 1 ? '/dashboard-admin' : '/dashboard' ?>">Dashboard</a></div>
    </div>
</div>

<?php require base_path('views/partials/footer.php') ?>