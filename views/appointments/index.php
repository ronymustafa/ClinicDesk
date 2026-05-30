<?php
$pageTitle = "Appointments";

require_once __DIR__ . "/../partials/header.php";
require_once __DIR__ . "/../partials/navbar.php";
require_once __DIR__ . "/../partials/sidebar.php";
?>

<div class="content-wrapper">

<section class="content">
<div class="container-fluid">

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($appointments as $a): ?>
        <tr>
            <td><?= $a['patient_name'] ?></td>
            <td><?= $a['doctor_name'] ?></td>
            <td><?= $a['appt_date'] ?></td>
            <td><?= $a['appt_time'] ?></td>
            <td>
                <?php if ($a['status'] == 'pending'): ?>
                    <span class="badge bg-warning">Pending</span>

                <?php elseif ($a['status'] == 'confirmed'): ?>
                    <span class="badge bg-success">Confirmed</span>

                <?php elseif ($a['status'] == 'cancelled'): ?>
                    <span class="badge bg-danger">Cancelled</span>

                <?php else: ?>
                    <span class="badge bg-secondary"><?= $a['status'] ?></span>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($a['status'] == 'pending'): ?>
                    <a href="index.php?page=appointments&action=confirm&id=<?= $a['id'] ?>" class="btn btn-success btn-sm">Confirm</a>
                    <a href="index.php?page=appointments&action=cancel&id=<?= $a['id'] ?>" class="btn btn-danger btn-sm">Cancel</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</div>
</section>

</div>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>