<?php
session_start();
$profilePhoto = isset($_SESSION["profilePhoto"]) ? htmlspecialchars($_SESSION["profilePhoto"]) : null;
// Nen type from the quiz (falls back if the quiz hasn't been taken yet)
$nenType = htmlspecialchars($_SESSION["Nen_type"] ?? "");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../stylesheet.css">


    <style>
        :root { --green:#0b5d3b; --crimson:#8e1b2e; --gold:#d4a72c; --nail:radial-gradient(circle,#d9d0bd 0 2.5px,#2b1a0c 3px 4px,transparent 4.5px) no-repeat; }
        body { font-family:'Special Elite','Courier New',monospace; }
        h1, h2, .hx-btn { font-family:'Cinzel',Georgia,serif; }

        .side { flex:0 0 20%; max-width:20%; }
        .side-l { border-right:4px solid #1a1a1a; }
        .side-r { border-left:4px solid #1a1a1a; }

        .nav-hx a { color:#f2c94c; text-decoration:none; margin:0 .8rem; }
        .nav-hx a:hover { text-decoration:underline; }

        .wood {
            background:
                var(--nail) left 9px top 9px / 16px 16px, var(--nail) right 9px top 9px / 16px 16px,
                var(--nail) left 9px bottom 9px / 16px 16px, var(--nail) right 9px bottom 9px / 16px 16px,
                repeating-linear-gradient(0deg,rgba(60,30,10,.22) 0 1px,transparent 1px 6px),
                repeating-linear-gradient(0deg,rgba(255,225,170,.12) 0 2px,transparent 2px 11px),
                repeating-linear-gradient(0deg,rgba(40,20,5,.15) 0 3px,transparent 3px 17px),
                linear-gradient(180deg,#b0814a,#8f6234);
            border:3px solid #3b2412;
            box-shadow:0 5px 12px rgba(0,0,0,.35), inset 0 0 0 2px rgba(255,225,170,.18);
        }
        .sign h2 { color:#2b1708; text-shadow:0 1px 0 rgba(255,225,170,.45); font-weight:800; letter-spacing:.04em; }

        .cork {
            background:
                radial-gradient(rgba(70,40,15,.35) 1px,transparent 1.6px) 0 0 / 9px 9px,
                radial-gradient(rgba(255,230,180,.28) 1px,transparent 1.6px) 4px 5px / 13px 13px,
                radial-gradient(rgba(60,30,10,.25) 1.5px,transparent 2.2px) 7px 2px / 17px 17px,
                #b98650;
            box-shadow:inset 0 0 28px rgba(0,0,0,.5);
        }
        .note { position:relative; background:linear-gradient(180deg,#f8f0d8,#f1e6c6); color:#2d2318; padding:1.3rem 1.4rem; margin-bottom:1.6rem; box-shadow:2px 5px 9px rgba(0,0,0,.38); }
        .note::before { content:''; position:absolute; top:-9px; left:50%; width:16px; height:16px; margin-left:-8px; border-radius:50%; background:radial-gradient(circle at 35% 30%,#ff8f85,#c0222c 55%,#6e0f16); box-shadow:0 3px 4px rgba(0,0,0,.45); }
        .note h2 { color:var(--crimson); font-weight:800; border-bottom:2px solid var(--gold); padding-bottom:.4rem; margin-bottom:1rem; }
        .note-key { background:linear-gradient(180deg,#f2dfa4,#e8d08a); }

        .note .form-control { background:#fffdf5; border:2px solid #c9b78a; border-radius:0; }
        .note .form-control:focus { border-color:var(--gold); box-shadow:0 0 0 .2rem rgba(212,167,44,.35); }
        .note .form-check-input { border:2px solid #8f6234; }
        .note .form-check-input:checked { background-color:var(--green); border-color:var(--green); }

        .hx-btn { display:inline-block; padding:.8rem 2.8rem; color:#fff; font-weight:800; font-size:1.15rem; letter-spacing:.1em; text-decoration:none; border:3px solid var(--gold); box-shadow:inset 0 0 0 3px rgba(0,0,0,.35), 0 5px 10px rgba(0,0,0,.35); background:linear-gradient(180deg,#14804f,var(--green)); cursor:pointer; transition:transform .15s; }
        .hx-btn:hover { transform:translateY(-3px); color:#fff; }
        @media (prefers-reduced-motion: reduce) { .hx-btn:hover { transform:none; } }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<header class="text-white text-center py-3" style="background-color:var(--green); border-bottom:4px solid var(--gold);">
    <h1 class="h2 m-0">HunterXHunter</h1>
    <p class="nav-hx m-0 mt-1">
        <a href="#home">Home</a>
        <a href="#about">About us</a>
        <a href="#faq">FAQ</a>
    </p>
</header>

    <main class="flex-grow-1 d-flex">

        <!-- LEFT PANEL: Gon -->
        <aside class="side side-l d-none d-lg-flex position-relative overflow-hidden align-items-center justify-content-center">
            <img src="../Resources/mangapanelsideL3.jpeg" alt="" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" style="filter:blur(6px); transform:scale(1.1);">
        </aside>

        <!-- CENTER CONTENT -->
        <section class="hall-bg flex-grow-1 py-4 px-3" style="min-width: 0;">
        <div class="mx-auto" style="max-width:860px;">

            <div class="wood sign d-inline-flex align-items-center px-4 py-3 mb-4">
                <h2 class="m-0">Registration</h2>
            </div>

            <form action="register.php" method="POST">

                <div class="wood p-3">
                <div class="cork p-4 pt-5">

                    <div class="note">
                        <h2 class="h4">Personal Information</h2>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="firstname" class="form-label">First Name</label>
                                <input type="text" class="form-control"
                                       id="firstname"
                                       name="firstname"
                                       placeholder="Enter your first name"
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label for="lastname" class="form-label">Last Name</label>
                                <input type="text" class="form-control"
                                       id="lastname"
                                       name="lastname"
                                       placeholder="Enter your last name"
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label for="middlename" class="form-label">Middle Name</label>
                                <input type="text" class="form-control"
                                       id="middlename"
                                       name="middlename"
                                       placeholder="Enter your middle name"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control"
                                       id="email"
                                       name="email"
                                       placeholder="example@gmail.com"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control"
                                       id="password"
                                       name="password"
                                       placeholder="Enter your password"
                                       minlength="8"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="age" class="form-label">Age</label>
                                <input type="number" class="form-control"
                                       id="age"
                                       name="age"
                                       min="15"
                                       max="100"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="birthdate" class="form-label">Birth date</label>
                                <input type="date" class="form-control"
                                       id="birthdate"
                                       name="birthdate"
                                       required>
                            </div>
                        </div>
                    </div>

                    <div class="note">
                        <h2 class="h4">Hunter Information</h2>

                        <div class="mb-3">
                            <p class="form-label mb-1">Gender</p>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input"
                                       id="male"
                                       name="gender"
                                       value="Male">
                                <label for="male" class="form-check-label">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input"
                                       id="female"
                                       name="gender"
                                       value="Female">
                                <label for="female" class="form-check-label">Female</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h2 class="h5 m-0"><strong style="color:var(--crimson);"></strong>Type of nen user: <?= $nenType ?> </h2>                        
                        </div>

                        <div>
                            <h5 for="address" class="form-label" style="color:var(--crimson);">Address</h5>
                            <textarea class="form-control"
                                      id="address"
                                      name="address"
                                      rows="4"
                                      cols="30"
                                      placeholder="Enter your complete address"></textarea>
                        </div>
                    </div>

                </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="hx-btn">Register</button>
                </div>

            </form>

        </div>
        </section>

        <!-- RIGHT PANEL: Killua -->
        <aside class="side side-r d-none d-lg-flex position-relative overflow-hidden align-items-center justify-content-center">
            <img src="../Resources/mangapanelsideR3.jpeg" alt="" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" style="filter:blur(6px); transform:scale(1.1);">
        </aside>

    </main>

<footer class="text-white text-center py-3" style="background-color:var(--crimson); border-top:4px solid var(--gold);">
    ©1998-2026 Hunter×Hunter, All rights are reserved
</footer>
</body>
</html>