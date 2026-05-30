<?php
$pageTitle = "Edit User";

require_once __DIR__ . "/../partials/header.php";
require_once __DIR__ . "/../partials/navbar.php";
require_once __DIR__ . "/../partials/sidebar.php";
?>

<div class="content-wrapper">

    <section class="content">
        <div class="container-fluid">

            <form method="POST" action="index.php?page=users&action=update">

                <input type="hidden" name="id" value="<?= $user['id'] ?>">

                <input type="text" name="name" value="<?= $user['name'] ?>" class="form-control mb-2">

                <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control mb-2">

                <select name="role" class="form-control mb-2">
                    <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
                    <option value="doctor" <?= $user['role']=='doctor'?'selected':'' ?>>Doctor</option>
                    <option value="patient" <?= $user['role']=='patient'?'selected':'' ?>>Patient</option>
                </select>

                <input type="text" name="phone" value="<?= $user['phone'] ?>" class="form-control mb-2">

                <button class="btn btn-primary">Update</button>

            </form>

        </div>
    </section>

</div>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>