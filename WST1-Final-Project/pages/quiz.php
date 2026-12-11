<?php
session_start();
$profilePhoto = isset($_SESSION["profilePhoto"]) ? htmlspecialchars($_SESSION["profilePhoto"]) : null;
// Descriptions for each Nen type
$descriptions = [
    "Enhancer"    => "You are a simple-minded and determined individual, you are most often the honest person out of the group, you stay true to yourself. However, when it comes to your goals you are selfish and goal-oriented. You are like Gon, you strengthen your body to face the harshest resolve.",
    "Emitter"     => "You are spontaneous, you can't sit still with just idly waiting in the room, you react to things quickly and you make impulsive decisions. However, you quickly forgive people because you forget what you were mad at them in the first place. You are like Leorio, you can be deeply loyal and compassionate towards your allies.",
    "Manipulator" => "A different type of logical, you want to keep your families and loved one closer as ever. So, you do whatever it takes to keep them alive, you don't listen to what others say instead you make others do it for you. You are like a cold controlling nature, you are a loyal member of the Phantom Troupe. You are like Illumi Zoldyck",
    "Conjurer"    => "A stoic indivdual most often than not to be highly on guard despite the place being safeguarded by the people, you tend to be reserved and analyze things calmly, you want to take an opportunistic approach by being this way. You are like Kurapika, seen as an aloof and jugemental member yet you act as a strategist, every action you take is calculate.",
    "Transmuter"  => "A whimsical nature, has the tendency to deceive opponents or even allies that you don't deem worthy, you quickly discard them if they are not your attention. Nobody could get a read on you, you are most often misunderstood from how you feel and you keep it that way, you want your true intentions to not be shown to the world. Like Killua, a Yo-yo user, lightning speedster and a dangerous cunning threat.",
    "Specialist"  => "An independent suave individual that is well charismatic, they don't necessarily try to make any close friends rather thanks to their nature to stand out amongst the crowd. You have this natural charisma that attracts people making you alway surrounded by many people. You are like Chrollo Lucifer, you are similar to a conjurer but you don't fit in that category. You are much more special than that."];
// Accent color for each type (result card only)
$colors = [
    "Enhancer" => "#e8923a", "Emitter" => "#e05252", "Manipulator" => "#a67be0",
    "Conjurer" => "#4a90e2", "Transmuter" => "#3fae6a", "Specialist" => "#f2c94c",
];

// Retake: clear everything, then reload the page fresh
if (isset($_GET["retake"])) {
    $_SESSION["answers"] = [];
    $_SESSION["page"] = 1;
    unset($_SESSION["Nen_type"]);
    header("Location: quiz.php");
    exit;
}

// Create the saved list and page number if they don't exist yet
if (!isset($_SESSION["answers"])) {
    $_SESSION["answers"] = [];
}
if (!isset($_SESSION["page"])) {
    $_SESSION["page"] = 1;
}

// (only while the quiz is still running, so a stale form can't add extra answers)
if ($_SERVER["REQUEST_METHOD"] === "POST" && $_SESSION["page"] < 3) {
    $_SESSION["answers"] = array_merge($_SESSION["answers"], array_values($_POST));
    $_SESSION["page"]++;

    // Quiz finished: work out the result from ALL saved answers, not just this page's
    if ($_SESSION["page"] === 3) {
        $counts = array_count_values($_SESSION["answers"]); 
        arsort($counts);                          // Sorts the values from highest to lowest
        reset($counts);                           // Make sure the pointer is on the first element
        $_SESSION["Nen_type"] = key($counts);     // Collects the highest value
    }

    // Redirect so refreshing the page doesn't re-submit the form
    header("Location: quiz.php");
    exit;
}

$page   = $_SESSION["page"];
$done   = $page >= 3;
$result = isset($_SESSION["Nen_type"]) ? $_SESSION["Nen_type"] : "";
$accent = $colors[$result] ?? "#f2c94c";
$examNo = str_pad(crc32(session_id()) % 400 + 1, 3, "0", STR_PAD_LEFT); // examinee number, like the exam badges
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nen Type Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../stylesheet.css">

    <style>
        :root { --green:#0b5d3b; --crimson:#8e1b2e; --gold:#d4a72c; --ink:#2d2318; --accent:<?= $accent ?>; }
        body { font-family:'Special Elite','Courier New',monospace;}
        h1, h2, .exam-kicker, .hx-btn { font-family:'Cinzel',Georgia,serif; }

        .side { flex:0 0 18%; max-width:18%; }
        .side-l { border-right:4px solid #1a1a1a; }
        .side-r { border-left:4px solid #1a1a1a; }

        .exam-live::before { content:""; display:inline-block; width:.6rem; height:.6rem; margin-right:.6rem; border-radius:50%; background:#e5383b; animation:pulse 1.4s infinite; }
        .exam-live.done::before { background:#3fae6a; animation:none; }
        @keyframes pulse { 50% { opacity:.25; } }

        .exam-sheet { background:linear-gradient(180deg,#f8f0d8,#f1e6c6); color:var(--ink); border:3px solid #3b2412; box-shadow:0 14px 34px rgba(0,0,0,.65); }
        .exam-head { background:#14201a; border-bottom:4px solid var(--gold); }
        .exam-kicker { letter-spacing:.18em; font-size:.75rem; color:#c9b77a; }
        .exam-title { color:#fff; font-weight:800; letter-spacing:.04em; }
        .exam-tag { flex:none; width:68px; height:68px; display:grid; place-items:center; border-radius:50%; border:3px solid var(--gold); background:var(--green); color:#fff; font-family:'Cinzel',serif; font-weight:800; font-size:1.4rem; box-shadow:0 0 0 4px rgba(212,167,44,.25); }
        .exam-tag small { display:block; font-size:.55rem; letter-spacing:.1em; margin-bottom:-.35rem; opacity:.8; }
        .progress { height:8px; border-radius:0; background:#d8c9a0; }
        .progress-bar { background:var(--crimson); }

        /* Your radio buttons, styled in place */
        .exam-q { line-height:2.1; }
        .exam-q + .exam-q { border-top:1px dashed #b9a56e; margin-top:1.4rem; padding-top:1.4rem; }
        .exam-q p { font-family:'Cinzel',Georgia,serif; font-weight:800; font-size:1.1rem; line-height:1.5; margin-bottom:.8rem; padding-left:.8rem; border-left:6px solid var(--crimson); }
        .exam-q input[type=radio] { accent-color:var(--green); width:1.1rem; height:1.1rem; margin:0 .6rem 0 0; vertical-align:-.2rem; cursor:pointer; }

        .hx-btn { display:inline-block; padding:.8rem 2.4rem; color:#fff; font-weight:800; font-size:1.15rem; letter-spacing:.1em; text-decoration:none; border:3px solid var(--gold); box-shadow:inset 0 0 0 3px rgba(0,0,0,.35), 0 5px 10px rgba(0,0,0,.35); background:linear-gradient(180deg,#14804f,var(--green)); transition:transform .15s; }
        .hx-btn:hover { transform:translateY(-3px); color:#fff; }
        .hx-btn.alt { background:linear-gradient(180deg,#a8243a,#7a1424); }

        .exam-result { background:#14201a; background:radial-gradient(circle at 50% 0, color-mix(in srgb, var(--accent) 30%, #14201a), #14201a 70%); color:#f4ead2; border-top:4px solid var(--accent); }
        .exam-result h2 { color:var(--accent); font-weight:800; font-size:clamp(2.2rem,6vw,3.6rem); letter-spacing:.06em; text-shadow:0 0 24px color-mix(in srgb, var(--accent) 60%, transparent); }

        @media (prefers-reduced-motion: reduce) {
            .exam-live::before { animation:none; }
            .hx-btn:hover { transform:none; }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<!--Note: Specialist is a rare nen type, the achievable goal is to get at least 5 out of 10-->

<!--ALL NEN TYPES IN NUMBERS-->
<!--SEVEN ENHANCER-->
<!--SEVEN MANIPULATOR-->
<!--SEVEN EMITTER-->
<!--SEVEN CONJURER-->
<!--SEVEN TRANSMUTER-->
<!--FIVE SPECIALIST-->
<div class="hall-bg">
    <header class="text-white text-center py-3" style="background:var(--green); border-bottom:4px solid var(--gold);">
        <p class="m-0 exam-live <?= $done ? 'done' : '' ?>">
            Hunter Association <strong style="color:#f2c94c;">Examination Hall</strong>
            &middot; <?= $done ? "Examination complete" : "Examination in progress" ?>
        </p>
    </header>

    <main class="flex-grow-1 d-flex">

        <aside class="side side-l d-none d-lg-block position-relative overflow-hidden">
            <img src="../Resources/mangapanelsideL2.jpeg" alt="" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" style="filter:blur(6px); transform:scale(1.1);">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-75"></div>
        </aside>

        <section class="flex-grow-1 py-4 px-3" style="min-width:0;">
        <div class="mx-auto" style="max-width:860px;">

<?php if (!$done): ?>

            <form method="POST" class="exam-sheet">
                <div class="exam-head d-flex justify-content-between align-items-center gap-3 px-4 py-3">
                    <div>
                        <div class="exam-kicker">Part <?= $page ?> of 2 &middot; Questions <?= $page === 1 ? "1&ndash;5" : "6&ndash;10" ?> of 10</div>
                        <h1 class="exam-title h3 m-0">Nen Aptitude Examination</h1>
                    </div>
                    <div class="exam-tag" title="Your examinee number"><div><small>NO.</small><?= $examNo ?></div></div>
                </div>
                <div class="progress" role="progressbar" aria-label="Exam progress" aria-valuenow="<?= $page * 50 ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width:<?= $page * 50 ?>%"></div>
                </div>

                <div class="p-4">
                <p class="mb-4">Select one answer for each question. Answer honestly. You cannot return to a previous part.</p>

<?php if ($page === 1): ?>

                <div class="exam-q">
                    <p>1. You find a locked door. What do you do?</p>
                    <input type="radio" name="q1" value="Enhancer" required> Break it down, doors are meant to be opened<br>
                    <input type="radio" name="q1" value="Emitter"> Shoot it from far away, who knows there could be a trap behind it<br>
                    <input type="radio" name="q1" value="Manipulator"> Make someone else open it as you don't want your hands to be dirtied<br>
                    <input type="radio" name="q1" value="Conjurer"> You wait for the right time cause you know someone is out there watching<br>
                </div>

                <div class="exam-q">
                    <p>2. How do you fight?</p>
                    <input type="radio" name="q2" value="Transmuter" required> The weapon you use are unconvential... yet it's effective<br>
                    <input type="radio" name="q2" value="Specialist"> Anything can be a weapon to you<br> <!--ONE SPECIALIST-->
                    <input type="radio" name="q2" value="Conjurer"> You use traps or any means possible to win with prep time<br>
                    <input type="radio" name="q2" value="Manipulator"> You don't use objects, you use your intellect to win your opponent over<br>
                </div>

                <div class="exam-q">
                    <p>3. You are out in the woods, what do you bring?</p>
                    <input type="radio" name="q3" value="Enhancer" required> You just prepare the usual package that is needed to go on a journey<br>
                    <input type="radio" name="q3" value="Emitter"> You didn't bring anything cause an early bird gets the worm, instead you collect adapt in the forest<br>
                    <input type="radio" name="q3" value="Manipulator"> Make someone carry it for you, having a companion is great<br>
                    <input type="radio" name="q3" value="Transmuter"> The items you bring are not made for camping but who knows it might be useful to you eventually<br>
                </div>

                <div class="exam-q">
                    <p>4. You travel to the city that you don't know... what you do first is</p>
                    <input type="radio" name="q4" value="Enhancer" required> You go around greeting people to learn more about the city<br>
                    <input type="radio" name="q4" value="Transmuter"> You go to a bar and pay the town for a toast but you are there to collect information<br>
                    <input type="radio" name="q4" value="Manipulator"> You go to the playground and learn from the kids' perspective of what's the condition of the city<br>
                    <input type="radio" name="q4" value="Specialist"> All of the above<br> <!--TWO SPECIALIST-->
                </div>

                <div class="exam-q">
                    <p>5. Inside the cave there's two paths, there's a golem guiding the entrance of the cave, and the other there's a monster that no one heard about</p>
                    <input type="radio" name="q5" value="Enhancer" required> You chose option two cause you want to experience a challenge<br>
                    <input type="radio" name="q5" value="Emitter"> You chose option two cause you are not backing down for a challenge<br>
                    <input type="radio" name="q5" value="Transmuter"> You chose the golem and decide to befriend them, you are much more charismatic you've thought<br>
                    <input type="radio" name="q5" value="Specialist"> You are a risk-taker, you chose to see both paths through the end<br> <!--THREE SPECIALIST-->
                </div>

<?php else: ?>

                <div class="exam-q">
                    <p>6. Someone is screaming for help out in the woods you...</p>
                    <input type="radio" name="q6" value="Enhancer" required> You can't leave someone behind you decide to investigate the noise and help them<br>
                    <input type="radio" name="q6" value="Conjurer"> You try to understand what's happening before you take action<br>
                    <input type="radio" name="q6" value="Emitter"> You run away immediately without assessing the situation<br>
                    <input type="radio" name="q6" value="Manipulator"> You are not alone, you told your friend to go ahead and investigate the noise as you wait<br>
                </div>
                <div class="exam-q">
                    <p>7. A travelling salesman is selling you something you chose...</p>
                    <input type="radio" name="q7" value="Enhancer" required> You bought an apple cause you are feeling hungry<br>
                    <input type="radio" name="q7" value="Transmuter"> A Yo-Yo just to keep yourself entertained after all, it was for sale<br>
                    <input type="radio" name="q7" value="Manipulator"> You made a bargain with the salesman to lower the price, you lied under your teeth that you don't have money<br>
                    <input type="radio" name="q7" value="Conjurer"> You talked to the salesman to collect how to be an entrepreneur<br>
                </div>
                <div class="exam-q">
                    <p>8. You spot an injured swordsman they are on their last breath, you...</p>
                    <input type="radio" name="q8" value="Emitter" required> Without hesitation try to find a way to help him live<br>
                    <input type="radio" name="q8" value="Conjurer"> Carefully inspect the wound if it's treatable or not<br>
                    <input type="radio" name="q8" value="Enhancer"> You ask the swordsman if they are allowed to be carry, you try to bring them to the nearest town<br>
                    <input type="radio" name="q8" value="Specialist"> You make them stand up not because you care but you want them to see how far they'll get far<br> <!--FOUR SPECIALIST-->
                </div>
                <div class="exam-q">
                    <p>9. If you were to describe yourself, you are...</p>
                    <input type="radio" name="q9" value="Conjurer" required> An apple, cause the apple doesn't fall far from the tree like heritage<br>
                    <input type="radio" name="q9" value="Emitter"> A cola, you are spotaneous in terms of your energy you spread to<br>
                    <input type="radio" name="q9" value="Manipulator"> A mask, you can adapt to any situations by just simply reading the room<br>
                    <input type="radio" name="q9" value="Transmuter"> A Yo-Yo, you can bounce right back up after experiencing any hardships<br>
                </div>
                <div class="exam-q">
                    <p>10. Do you trust yourself?</p>
                    <input type="radio" name="q10" value="Conjurer" required> You don't know the answer but you assure yourself that you can be trusted<br>
                    <input type="radio" name="q10" value="Emitter"> You don't need trust cause you don't doubt yourself even for a second<br>
                    <input type="radio" name="q10" value="Transmuter"> You don't need to assure yourself cause you know how life will work out for you in the end<br>
                    <input type="radio" name="q10" value="Specialist"> You know who yourself is, you are bold enough to claim that yourself can't be doubted<br> <!--FIVE SPECIALIST-->
                </div>
<?php endif; ?>
                <div class="text-end mt-4">
                    <button class="hx-btn"><?= $page === 1 ? "Next" : "Finish" ?></button>
                </div>
                </div>
            </form>

<?php else: ?>
            <div class="exam-sheet">
                <div class="exam-head px-4 py-3">
                    <div class="exam-kicker">Results &middot; Examinee No. <?= $examNo ?></div>
                    <h1 class="exam-title h3 m-0">Nen Aptitude Examination</h1>
                </div>
                <div class="exam-result text-center px-4 py-5">
                    <div class="exam-kicker mb-2">Your Nen type</div>
                    <h2 class="mb-3"><?= htmlspecialchars($result) ?></h2>
                    <?php switch($result):
                        case "Enhancer":?>
                    <img src="../Resources/GonPfp.jpg"><br><br>
                    <p class="mx-auto fs-5" style="max-width:560px;"><?= $descriptions[$result] ?? "" ?></p>
                            <?php break;
                        case "Emitter":?>
                    <img src="../Resources/LeorioPfp.jpeg"><br><br>
                    <p class="mx-auto fs-5" style="max-width:560px;"><?= $descriptions[$result] ?? "" ?></p>
                            <?php break;
                        case "Manipulator":?>
                    <img src="../Resources/IllumiPfp.jpeg"><br><br>
                    <p class="mx-auto fs-5" style="max-width:560px;"><?= $descriptions[$result] ?? "" ?></p>
                            <?php break;
                        case "Transmuter":?>
                    <img src="../Resources/KilluaPfp.jpeg"><br><br>
                    <p class="mx-auto fs-5" style="max-width:560px;"><?= $descriptions[$result] ?? "" ?></p>
                            <?php break;
                        case "Specialist":?>
                    <img src="../Resources/ChrolloPfp.jpeg"><br><br>
                    <p class="mx-auto fs-5" style="max-width:560px;"><?= $descriptions[$result] ?? "" ?></p>
                            <?php break;
                        case "Conjurer":?>
                    <img src="../Resources/KurapikaPfp.jpeg"><br><br>
                    <p class="mx-auto fs-5" style="max-width:560px;"><?= $descriptions[$result] ?? "" ?></p>
                            <?php break;
                        default: ?>
                    <?php endswitch ?>
                    
                    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                        <a href="quiz.php?retake=1" class="hx-btn alt">Retake Exam</a>
                        <a href="Registration.php" class="hx-btn">Proceed</a>
                    </div>
                </div>
            </div>

<?php endif; ?>
        </div>
        </section>
        <aside class="side side-r d-none d-lg-block position-relative overflow-hidden">
            <img src="../Resources/mangapanelsideR2.jpeg" alt="" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" style="filter:blur(6px); transform:scale(1.1);">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-75"></div>
        </aside>
    </main>
    <footer class="text-white text-center py-3"
            style="background-color: var(--crimson); border-top: 4px solid var(--gold);">
        <a href="https://www.viz.com/hunter-x-hunter" target="_blank">©1998-2026 Hunter×Hunter, All rights are reserved</a>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>