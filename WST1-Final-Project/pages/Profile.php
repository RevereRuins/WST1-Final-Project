<?php
session_start();

function sessionValue($key, $fallback = "") {
    return isset($_SESSION[$key]) && $_SESSION[$key] !== "" ? htmlspecialchars($_SESSION[$key]) : $fallback;
}

$profilePhoto = isset($_SESSION["profilePhoto"]) ? htmlspecialchars($_SESSION["profilePhoto"]) : null;

$firstname  = sessionValue("firstname", "Hunter");
$middlename = sessionValue("middlename");
$lastname   = sessionValue("lastname");
$fullName   = trim("$firstname $middlename $lastname");
$gender     = sessionValue("gender", "Not provided");
$address    = sessionValue("address", "Not provided");
$interests  = sessionValue("interests");
$About      = sessionValue("About");
$nenType    = sessionValue("nenType", "yet to be known");

// Easier way to call the images without retyping the whole file directory
$nenImages = [
    "Enhancer"    => "../Resources/nenTypesImages/Enhancer_Diagram.jpg",
    "Emitter"     => "../Resources/nenTypesImages/Emitter_Diagram.jpg",
    "Manipulator" => "../Resources/nenTypesImages/Manipulator_Diagram.jpg",
    "Transmuter"  => "../Resources/nenTypesImages/Transmuter_Diagram.jpg",
    "Conjurer"    => "../Resources/nenTypesImages/Conjurer_Diagram.jpg",
    "Specialist"  => "../Resources/nenTypesImages/Specialist_Diagram.jpg",
];

$nenImage = $nenImages[$nenType] ?? null;
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../stylesheet.css">
</head>
<body class="profile-page">

    <!-- HEADER -->
    <header class="text-white text-center py-4 position-relative"
            style="background-color: var(--green); border-bottom: 4px solid var(--gold);">

        <!-- Profile shortcut, far left -->
        <a href="profile.php" class="profile-link d-inline-flex align-items-center gap-2"
           aria-label="Open your profile" title="Profile">
            <?php if ($profilePhoto): ?>
                <img src="<?= $profilePhoto ?>" alt="" class="profile-avatar">
            <?php else: ?>
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            <?php endif; ?>
            <span class="d-none d-md-inline"><?= $lastname ?></span>
        </a>

        <p class="m-0">Your Hunter profile</p>

        <!-- Menu, far right -->
        <div class="dropdown gear-menu">
            <button type="button" class="gear-link" data-bs-toggle="dropdown" aria-expanded="false"
                    aria-label="Open menu" title="Menu">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <line x1="4" y1="6" x2="20" y2="6"></line>
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <line x1="4" y1="18" x2="20" y2="18"></line>
                </svg>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="Homepage.php">Homepage</a></li>
                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="QuestBoard.php">Quest Board</a></li>
            </ul>
        </div>
    </header>

    <!-- BODY -->
    <section class="hall-bg flex-grow-1 py-4 px-3" style="min-width: 0;">
    <main class="container py-5">
        <form class="profile-card" method="post" action="save_profile.php" enctype="multipart/form-data">
            <div class="row g-4">

                <!-- Left: details + nen type -->
                <div class="col-lg-7">
                    <dl class="details mb-3">
                        <dt>Full name</dt>
                        <dd><?= $fullName ?></dd>

                        <dt>Gender</dt>
                        <dd><?= $gender ?></dd>

                        <dt>Address</dt>
                        <dd><?= $address ?></dd>

                        <dt><label for="interests">Interests</label></dt>
                        <dd>
                            <input type="text" id="interests" name="interests"
                                   class="form-control" value="<?= $interests ?>"
                                   placeholder="e.g. fishing, treasure hunting, Greed Island">
                        </dd>

                        <dt><label for="About">About me</label></dt>
                        <dd>
                            <input type="text" id="About" name="About"
                                   class="form-control" value="<?= $About ?>"
                                   placeholder="I like eating apples...">
                        </dd>

                        <dt>Nen type</dt>
                    </dl>

                    <div class="nen-box">
                        <h2><?= $nenType ?></h2>
                        <?php if ($nenImage): ?>
                            <img src="<?= $nenImage ?>" alt="<?= $nenType ?> Nen diagram">
                        <?php else: ?>
                            <p class="text-muted my-4">Your Nen type hasn't been determined yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Right: photo picker + save -->
                <div class="col-lg-5 d-flex flex-column">
                    <div class="photo-box">
                        <img id="photoPreview" class="photo-preview" alt="Profile picture preview"
                             src="<?= sessionValue('profilePhoto', 'data:image/svg+xml;utf8,<svg xmlns=%27http://www.w3.org/2000/svg%27 width=%2710%27 height=%2710%27/>') ?>">
                        <label for="profilePhoto" class="form-label fw-bold">Choose a profile picture from your files or drive</label>
                        <input type="file" id="profilePhoto" name="profilePhoto" class="form-control" accept="image/*">
                    </div>
                    <div class="mt-auto pt-4 text-lg-end text-center">
                        <button type="submit" class="hx-btn hx-yes save-btn d-inline-flex">
                            Save changes
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </main>
</section>

    <!-- FOOTER -->
    <footer class="text-white text-center py-3"
            style="background-color: var(--crimson); border-top: 4px solid var(--gold);">
        <a href="https://www.viz.com/hunter-x-hunter" target="_blank">©1998-2026 Hunter×Hunter, All rights are reserved</a>
    </footer>

    <script>
        // Show the chosen picture in the preview box
        document.getElementById('profilePhoto').addEventListener('change', function () {
            var file = this.files[0];
            if (file) {
                document.getElementById('photoPreview').src = URL.createObjectURL(file);
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>