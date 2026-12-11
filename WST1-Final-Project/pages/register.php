<?php
session_start();
$profilePhoto = isset($_SESSION["profilePhoto"]) ? htmlspecialchars($_SESSION["profilePhoto"]) : null;
$firstname  = htmlspecialchars($_POST["firstname"] ?? "");
$lastname   = htmlspecialchars($_POST["lastname"] ?? "");
$middlename = htmlspecialchars($_POST["middlename"] ?? "");
$email      = htmlspecialchars($_POST["email"] ?? "");
$age        = htmlspecialchars($_POST["age"] ?? "");
$birthdate  = htmlspecialchars($_POST["birthdate"] ?? "");
$gender     = htmlspecialchars($_POST["gender"] ?? "Not specified");
$address    = htmlspecialchars($_POST["address"] ?? "");
$nenType    = htmlspecialchars($_SESSION["Nen_type"] ?? "Not determined");

$submitted = ($_SERVER["REQUEST_METHOD"] === "POST");

// Save the name for later pages, but only when the form was really submitted
// (otherwise just opening this page would wipe the saved name)
if ($submitted) {
    $_SESSION["firstname"]  = $firstname;
    $_SESSION["lastname"]   = $lastname;
    $_SESSION["middlename"] = $middlename;
    $_SESSION["nenType"] = $nenType;
    $_SESSION["address"] = $address;
    $_SESSION["gender"] = $gender;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../stylesheet.css">

    <style>
        /* only rule specific to this page: crimson labels on the details note */
        .note dt { color: var(--crimson); }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <header class="text-white text-center py-4"
            style="background-color: var(--green); border-bottom: 4px solid var(--gold);">
        <p class="m-0">Registration complete, welcome, <strong style="color: #f2c94c;">Hunter</strong></p>
    </header>

    <main class="flex-grow-1 d-flex">

        <!-- LEFT PANEL: Gon -->
        <aside class="side side-l d-none d-lg-flex position-relative overflow-hidden align-items-center justify-content-center">
            <img src="../Resources/mangapanelsideL.jpeg" alt=""
                 class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
                 style="filter: blur(6px); transform: scale(1.1);">
            <img src="../Resources/GonSuit.png" alt="Gon"
                 class="img-fluid position-relative px-3">
        </aside>

        <!-- CENTER CONTENT -->
        <section class="hall-bg flex-grow-1 py-4 px-3" style="min-width: 0;">
            <div class="mx-auto" style="max-width: 860px;">

                <!-- Wooden sign -->
                <div class="wood sign d-inline-flex align-items-center px-4 py-3 mb-4">
                    <h1 class="m-0">Registered</h1>
                </div>

                <!-- Postboard -->
                <div class="wood p-3">
                    <div class="cork p-4 pt-5">

<?php if ($submitted): ?>
                        <div class="note">
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Name</dt>      <dd class="col-sm-8"><?= $firstname ?>, <?= $middlename ?>, <?= $lastname ?></dd>
                                <dt class="col-sm-4">Email</dt>     <dd class="col-sm-8"><?= $email ?></dd>
                                <dt class="col-sm-4">Age</dt>       <dd class="col-sm-8"><?= $age ?></dd>
                                <dt class="col-sm-4">Birthdate</dt> <dd class="col-sm-8"><?= $birthdate ?></dd>
                                <dt class="col-sm-4">Gender</dt>    <dd class="col-sm-8"><?= $gender ?></dd>
                                <dt class="col-sm-4">Nen type</dt>  <dd class="col-sm-8 mb-0"><strong><?= $nenType ?></strong></dd>
                            </dl>
                        </div>

                        <div class="note note-key">
                            <p>Since you've now registered you are now ready to understand the world of HunterXHunter</p>
                        </div>
<?php else: ?>
                        <div class="note note-key">
                            <p>No registration found. Please fill in the registration form first.</p>
                        </div>
<?php endif; ?>

                    </div>
                </div>

                <!-- Proceed -->
                <form class="mx-auto mt-4" style="max-width: 360px;">
<?php if ($submitted): ?>
                    <button type="submit" formaction="Homepage.php" class="hx-btn hx-yes">
                        Proceed
                        <small>Enter the world of Hunter x Hunter</small>
                    </button>
<?php else: ?>
                    <a href="Registration.php" class="hx-btn hx-yes text-decoration-none">
                        Go to registration
                        <small>Fill in the form first</small>
                    </a>
<?php endif; ?>
                </form>

            </div>
        </section>

        <!-- RIGHT PANEL: Killua -->
        <aside class="side side-r d-none d-lg-flex position-relative overflow-hidden align-items-center justify-content-center">
            <img src="../Resources/mangapanelsideR.jpeg" alt=""
                 class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
                 style="filter: blur(6px); transform: scale(1.1);">
            <img src="../Resources/Killuasuit.png" alt="Killua"
                 class="img-fluid position-relative px-3">
        </aside>

    </main>

    <footer class="text-white text-center py-3"
            style="background-color: var(--crimson); border-top: 4px solid var(--gold);">
        <a href="https://www.viz.com/hunter-x-hunter" target="_blank">©1998-2026 Hunter×Hunter, All rights are reserved</a>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>