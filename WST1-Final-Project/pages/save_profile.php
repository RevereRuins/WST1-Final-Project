<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: profile.php");
    exit;
}

// Interests
$_SESSION["interests"] = trim($_POST["interests"] ?? "");
$_SESSION["About"] = trim($_POST["About"] ?? "");

// Profile picture
if (isset($_FILES["profilePhoto"]) && $_FILES["profilePhoto"]["error"] === UPLOAD_ERR_OK) {
    $file = $_FILES["profilePhoto"];
    $allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/gif" => "gif", "image/webp" => "webp"];
    $info = getimagesize($file["tmp_name"]);   // false if it isn't a real image

    if ($info && isset($allowed[$info["mime"]]) && $file["size"] <= 2 * 1024 * 1024) {
        if (!is_dir("uploads")) {
            mkdir("uploads", 0755, true);
        }
        $name = "uploads/" . bin2hex(random_bytes(8)) . "." . $allowed[$info["mime"]];
        if (move_uploaded_file($file["tmp_name"], $name)) {
            $_SESSION["profilePhoto"] = $name;
        }
    }
}

header("Location: Profile.php");
exit;