<?php
session_start();
$firstname    = isset($_SESSION["firstname"]) ? htmlspecialchars($_SESSION["firstname"]) : "Hunter";
$profilePhoto = isset($_SESSION["profilePhoto"]) ? htmlspecialchars($_SESSION["profilePhoto"]) : null;
$lastname     = isset($_SESSION["lastname"]) ? htmlspecialchars($_SESSION["lastname"]) : "Hunter";
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hunter Association</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../stylesheet.css">
</head>
<body class="d-flex flex-column min-vh-100">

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

        <p class="m-0">This'll be an informational and a registration page of how to be a
            <strong style="color: #f2c94c;">Hunter</strong></p>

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
        <main class="container py-4" style="max-width: 800px;">

            <div class="wood p-3">
                <div class="cork p-4 pt-5">

                    <div class="wood sign d-inline-flex align-items-center gap-3 px-4 py-3 mb-4">
                        <h1 class="m-0">History about the Hunters</h1>
                    </div>

                    <div class="note">
                        <p>The World of Hunters. Hunters are licensed, elite members of humanity who can track down secret treasures, rare beasts, and even specific individuals.
                        Their license also grants access to locations, information, and items that ordinary people cannot reach. Earning a license: Applicants must pass the annual
                        Hunter Exam, which has a success rate of less than one in a hundred thousand. Even reaching the exam hall is a one-in-ten-thousand feat.</p>
                        <img src="../Resources/HxHGroupShot.jpeg" alt="The main Hunter×Hunter cast">
                    </div>

                    <div class="wood sign d-inline-flex align-items-center gap-3 px-4 py-3 mb-4">
                        <h2 class="m-0">About the Hunter Association</h2>
                    </div>

                    <div class="note">
                        <p>The Hunter Association (also called the H. Association) is a non-governmental organization that tests and licenses Hunters.
                        Passing the exam grants the title of Pro Hunter and a license to go almost anywhere in the world and do almost anything. Most Hunters devote themselves to finding priceless items,
                        mystical places, and the unseen wonders of the world.</p>
                        <img src="../Resources/HxHAssocGroup.jpg" alt="Members of the Hunter Association">
                    </div>

                    <div class="wood sign d-inline-flex align-items-center gap-3 px-4 py-3 mb-4">
                        <h2 class="m-0">Nen types Explained</h2>
                    </div>

                    <div class="note">
                        <h5>What Is Nen?</h5>
                        <p>Nen is a technique that lets a living being use and manipulate their own life energy, known as aura. The word "Nen"
                        is also used in conversation to refer to aura itself. A person who can use it is called a Nen User, while those who cannot are called Non-Users.</p>
                        <ul>
                            <li><strong>Ten (Wrap)</strong> — Once a user's aura nodes are open, Ten keeps aura flowing around the body instead of leaking away. It forms a thin shroud that feels like standing in lukewarm, viscous fluid.
                            It is never forgotten once learned, and together with Ren, it determines the strength and smoothness of a user's aura flow.</li>
                            <li><strong>Zetsu (Extinction)</strong> — Closes all aura nodes to stop aura outflow completely, like closing a valve. This makes the user's presence much harder, or even impossible, to sense.</li>
                            <li><strong>Ren (Refine)</strong> — Outputs a much larger amount of aura than Ten, projecting it outward explosively. It boosts physical strength and durability and supplies aura for advanced techniques, at the cost of expending that aura.</li>
                            <li><strong>Hatsu (Generate)</strong> — A user's personal expression of Nen, which creates a unique ability called a Nen Ability. Its qualities are influenced by, but not limited to, the user's natural Nen type, one of six categories.</li>
                        </ul>
                    </div>

                    <div class="wood sign d-inline-flex align-items-center gap-3 px-4 py-3 mb-4">
                        <h2 class="m-0">Nen types in</h2>
                        <div class="logo-plate">
                            <img src="../Resources/HxHAniLogo.jpg" alt="Hunter x Hunter">
                        </div>
                    </div>

                    <div class="note">
                        <ul>
                            <li><strong>Enhancer:</strong> Strengthens the body or holds objects. As the most balanced type, they learn other types with little loss.</li>
                            <li><strong>Emitter:</strong> Sends aura away from the body to act on its own. Their abilities weaken with distance.</li>
                            <li><strong>Transmuter:</strong> Changes aura's properties, like turning it into electricity or rubber. They tend to be deceptive and capricious.</li>
                            <li><strong>Conjurer:</strong> Creates physical objects out of aura. It takes a strong imagination, and conditions often boost the power.</li>
                            <li><strong>Manipulator:</strong> Controls objects, animals, or people, often through set rules. Their abilities usually depend on a specific trigger.</li>
                            <li><strong>Specialist:</strong> Has unique abilities that fit no other category. They are the rarest type and hard to generalize.</li>
                        </ul>
                            <img src="../Resources/nenTypesImages/Nen_Types_Diagram.jpg"
                                alt="Diagram of the six Nen types"
                                class="img-fluid d-block mx-auto"></div>

                </div><!-- /.cork -->
            </div><!-- /.wood -->

        </main>
    </section>

    <!-- FOOTER -->
       <footer class="text-white text-center py-3"
            style="background-color: var(--crimson); border-top: 4px solid var(--gold);">
        <a href="https://www.viz.com/hunter-x-hunter" target="_blank">©1998-2026 Hunter×Hunter, All rights are reserved</a>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>