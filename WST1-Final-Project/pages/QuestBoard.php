<?php
session_start();

function sessionValue($key, $fallback = "") {
    return isset($_SESSION[$key]) && $_SESSION[$key] !== "" ? htmlspecialchars($_SESSION[$key]) : $fallback;
}

$profilePhoto = isset($_SESSION["profilePhoto"]) ? htmlspecialchars($_SESSION["profilePhoto"]) : null;
$firstname    = sessionValue("firstname", "Hunter");
$middlename   = sessionValue("middlename");
$lastname     = sessionValue("lastname");

/* ---------- Load every quest from the text file ---------- */
$raw = @file_get_contents("../Resources/questfile.txt");
$allQuests = $raw ? array_values(array_filter(array_map('trim', explode(" | ", trim($raw))))) : [];

// Picks a quest that isn't on the board and hasn't been completed yet.
// If every quest has been used, it starts over.
function pickNewQuest(array $all, array $exclude) {
    $pool = array_values(array_diff($all, $exclude));
    if (!$pool) {
        $pool = $all;
    }
    return $pool[array_rand($pool)];
}

/* ---------- First visit: deal three random quests ---------- */
if (!isset($_SESSION["quests"]) && $allQuests) {
    $deal = $allQuests;
    shuffle($deal);
    $_SESSION["quests"] = [];
    foreach (array_slice($deal, 0, 3) as $text) {
        $_SESSION["quests"][] = ["text" => $text, "status" => "available"];
    }
    $_SESSION["completedQuests"] = [];
}

/* ---------- Button clicks (start / finish) ---------- */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION["quests"])) {
    $slot   = (int)($_POST["slot"] ?? -1);
    $action = $_POST["action"] ?? "";

    if (isset($_SESSION["quests"][$slot])) {
        $status     = $_SESSION["quests"][$slot]["status"];
        $anyOngoing = in_array("ongoing", array_column($_SESSION["quests"], "status"), true);

        if ($action === "start" && $status === "available" && !$anyOngoing) {
            $_SESSION["quests"][$slot]["status"] = "ongoing";

        } elseif ($action === "finish" && $status === "ongoing") {
            $_SESSION["completedQuests"][] = $_SESSION["quests"][$slot]["text"];

            // Swap the finished quest for a fresh one
            $exclude = array_merge($_SESSION["completedQuests"], array_column($_SESSION["quests"], "text"));
            $_SESSION["quests"][$slot] = [
                "text"   => pickNewQuest($allQuests, $exclude),
                "status" => "available",
            ];
            $_SESSION["flash"] = "Quest complete! A new quest has been posted.";
        }
    }

    // Redirect so refreshing the page doesn't resubmit the form
    header("Location: QuestBoard.php");
    exit;
}

$quests         = $_SESSION["quests"] ?? [];
$anyOngoing     = in_array("ongoing", array_column($quests, "status"), true);
$completedCount = count($_SESSION["completedQuests"] ?? []);
$flash          = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);

// Splits "Task, and reward." into two parts for the card
function splitQuest($text) {
    $pos = strpos($text, ", and ");
    if ($pos === false) {
        return [$text, null];
    }
    $task   = substr($text, 0, $pos) . ".";
    $reward = rtrim(substr($text, $pos + 6), ".");
    return [$task, ucfirst($reward)];
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quest Board</title>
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

        <p class="m-0">A dedicated Quest Board for you...
            <strong style="color: crimson;">Hunters</strong></p>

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
    <main class="container flex-grow-1 py-5">

        <?php if ($flash): ?>
            <div class="alert alert-success text-center" role="status"><?= htmlspecialchars($flash) ?></div>
        <?php endif; ?>

        <?php if (!$quests): ?>
            <p class="text-center">No quests are available right now. Check that <code>Resources/questfile.txt</code> exists.</p>
        <?php else: ?>
            <div class="row g-4 justify-content-center">
                <?php foreach ($quests as $i => $quest):
                    [$task, $reward] = splitQuest($quest["text"]);
                    $isOngoing = $quest["status"] === "ongoing";
                ?>
                    <div class="col-md-4 d-flex">
                        <article class="note quest-card w-100 <?= $isOngoing ? 'quest-ongoing' : '' ?>">
                            <p class="quest-task"><?= htmlspecialchars($task) ?></p>

                            <?php if ($reward): ?>
                                <p class="quest-reward"><strong>Reward:</strong> <?= htmlspecialchars($reward) ?></p>
                            <?php endif; ?>

                            <form method="post" action="QuestBoard.php">
                                <input type="hidden" name="slot" value="<?= $i ?>">
                                <?php if ($isOngoing): ?>
                                    <input type="hidden" name="action" value="finish">
                                    <button type="submit" class="hx-btn hx-no" title="Click again when you've finished this quest">
                                        Ongoing
                                        <small>Click when you're done</small>
                                    </button>
                                <?php else: ?>
                                    <input type="hidden" name="action" value="start">
                                    <button type="submit" class="hx-btn hx-yes" <?= $anyOngoing ? 'disabled title="Finish your current quest first"' : '' ?>>
                                        Start quest
                                    </button>
                                <?php endif; ?>
                            </form>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <p class="text-center mt-4 mb-0">
                <span class="quest-counter">Quests completed: <?= $completedCount ?></span>
            </p>        
            <?php endif; ?>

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