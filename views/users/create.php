<?php
$pageTitle = "Create User";

require_once __DIR__ . "/../partials/header.php";
require_once __DIR__ . "/../partials/navbar.php";
require_once __DIR__ . "/../partials/sidebar.php";
?>

<div class="content-wrapper">

    <section class="content">
        <div class="container-fluid">

            <form method="POST" action="index.php?page=users&action=store">

                <input type="text" name="name" class="form-control mb-2" placeholder="Name">
                <input type="email" name="email" class="form-control mb-2" placeholder="Email">
                <input type="password" name="password" class="form-control mb-2" placeholder="Password">

                <select name="role" class="form-control mb-2">
                    <option value="admin">Admin</option>
                    <option value="doctor">Doctor</option>
                    <option value="patient">Patient</option>
                </select>

                <input type="text" name="phone" class="form-control mb-2" placeholder="Phone">

                <button class="btn btn-success">Save</button>

            </form>

        </div>
    </section>

</div>

<?php require_once __DIR__ . "/../partials/footer.php"; ?>