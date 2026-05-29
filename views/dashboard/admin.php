<?php
$pageTitle = "Admin Dashboard";

require_once __DIR__ . "/../partials/header.php";
require_once __DIR__ . "/../partials/navbar.php";
require_once __DIR__ . "/../partials/sidebar.php";

$totalUsers = 0;
if(!empty($users)){
    foreach($users as $user){
        $totalUsers += $user['total'];
    }
}
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Dashboard</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-6 col-12">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= $appointmentsToday['total'] ?? 0 ?></h3>
                            <p>Appointments Today</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-12">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= $totalUsers ?></h3>
                            <p>Users</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

</div>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>