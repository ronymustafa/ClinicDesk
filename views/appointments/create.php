<?php
$pageTitle = "Create Appointment";

require_once __DIR__ . "/../partials/header.php";
require_once __DIR__ . "/../partials/navbar.php";
require_once __DIR__ . "/../partials/sidebar.php";
?>

<div class="content-wrapper">

<section class="content">
<div class="container-fluid">

<form method="POST" action="index.php?page=appointments&action=store">

    <div class="form-group">
        <label>Patient</label>
        <select name="patient_id" class="form-control">
            <?php foreach ($patients as $p): ?>
                <option value="<?= $p['id'] ?>"><?= $p['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Doctor</label>
        <select name="doctor_id" class="form-control">
            <?php foreach ($doctors as $d): ?>
                <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Date</label>
        <input type="date" name="appt_date" class="form-control">
    </div>

    <div class="form-group">
        <label>Time</label>
        <input type="time" name="appt_time" class="form-control">
    </div>

    <div class="form-group">
        <label>Reason</label>
        <textarea name="reason" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Book Appointment</button>

</form>

</div>
</section>

</div>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>