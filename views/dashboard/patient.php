<div class="content-wrapper">
    <section class="content">

        <h3>My Appointments</h3>

        <?php foreach ($myAppointments as $a): ?>
            <p><?= $a["appt_date"] ?> - <?= $a["status"] ?></p>
        <?php endforeach; ?>

    </section>
</div>