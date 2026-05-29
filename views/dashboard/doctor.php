<div class="content-wrapper">
    <section class="content">

        <h3>Doctor Dashboard</h3>

        <h4>Today's Appointments</h4>

        <?php foreach ($todayAppointments as $a): ?>
            <p><?= $a["appt_time"] ?> - <?= $a["status"] ?></p>
        <?php endforeach; ?>

    </section>
</div>