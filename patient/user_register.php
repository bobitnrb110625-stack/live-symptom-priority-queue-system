<?php

include "../includes/db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    /* CHECK PASSWORDS */

    if ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "error";

    } else {

        /* CHECK IF EMAIL ALREADY EXISTS */

        $check_sql = "SELECT * FROM users WHERE email = '$email'";

        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "An account with this email already exists.";
            $message_type = "error";

        } else {

            /* CREATE PATIENT ACCOUNT */

            $sql = "INSERT INTO users
                    (full_name, email, password, role)
                    VALUES
                    ('$full_name', '$email', '$password', 'patient')";

            if (mysqli_query($conn, $sql)) {

                $message = "Account created successfully! You can now login.";
                $message_type = "success";

            } else {

                $message = "Error creating account: " . mysqli_error($conn);
                $message_type = "error";

            }

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

```
<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Create Patient Account | Live Symptom Queue</title>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {

        font-family: Arial, sans-serif;

        background:
            linear-gradient(
                135deg,
                #eef5fb,
                #f7f9fc
            );

        min-height: 100vh;

        padding: 35px 20px;

        color: #263238;

    }

    /* MAIN CONTAINER */

    .register-container {

        width: 100%;

        max-width: 1000px;

        margin: auto;

        background: white;

        border-radius: 22px;

        overflow: hidden;

        display: flex;

        box-shadow:
            0 20px 60px rgba(31,78,121,0.14);

        min-height: 650px;

    }

    /* LEFT INFORMATION PANEL */

    .info-section {

        width: 42%;

        background:
            linear-gradient(
                145deg,
                #173c61,
                #1f4e79,
                #286090
            );

        color: white;

        padding: 55px 45px;

        display: flex;

        flex-direction: column;

        justify-content: center;

        position: relative;

        overflow: hidden;

    }

    .info-section::before {

        content: "";

        position: absolute;

        width: 300px;

        height: 300px;

        border-radius: 50%;

        background: rgba(255,255,255,0.06);

        top: -120px;

        right: -100px;

    }

    .info-section::after {

        content: "";

        position: absolute;

        width: 230px;

        height: 230px;

        border-radius: 50%;

        background: rgba(0,198,255,0.08);

        bottom: -100px;

        left: -80px;

    }

    .info-content {

        position: relative;

        z-index: 2;

    }

    /* ICON */

    .register-icon {

        width: 78px;

        height: 78px;

        border-radius: 20px;

        background: rgba(255,255,255,0.14);

        border: 1px solid rgba(255,255,255,0.18);

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 34px;

        margin-bottom: 28px;

        box-shadow:
            0 10px 25px rgba(0,0,0,0.12);

    }

    .info-label {

        font-size: 12px;

        letter-spacing: 2px;

        font-weight: bold;

        color: #7de8ff;

        margin-bottom: 12px;

    }

    .info-section h1 {

        font-size: 36px;

        line-height: 1.2;

        margin-bottom: 18px;

    }

    .info-section > .info-content > p {

        color: rgba(255,255,255,0.88);

        line-height: 1.8;

        font-size: 15px;

    }

    /* BENEFITS */

    .benefits {

        margin-top: 30px;

        display: flex;

        flex-direction: column;

        gap: 14px;

    }

    .benefit {

        display: flex;

        align-items: center;

        gap: 12px;

        font-size: 14px;

        color: rgba(255,255,255,0.9);

    }

    .benefit i {

        width: 31px;

        height: 31px;

        border-radius: 50%;

        background: rgba(255,255,255,0.12);

        display: flex;

        align-items: center;

        justify-content: center;

        color: #7de8ff;

    }

    .system-name {

        margin-top: 35px;

        padding-top: 20px;

        border-top: 1px solid rgba(255,255,255,0.15);

        font-size: 12px !important;

        color: rgba(255,255,255,0.7) !important;

    }

    /* FORM SECTION */

    .form-section {

        width: 58%;

        padding: 50px 65px;

        display: flex;

        flex-direction: column;

        justify-content: center;

    }

    .form-header {

        margin-bottom: 25px;

    }

    .form-header h2 {

        color: #1f4e79;

        font-size: 30px;

        margin-bottom: 8px;

    }

    .form-header p {

        color: #7b8794;

        font-size: 14px;

    }

    /* MESSAGE */

    .message {

        padding: 13px 15px;

        border-radius: 9px;

        margin-bottom: 20px;

        font-size: 14px;

        display: flex;

        align-items: center;

        gap: 10px;

    }

    .message.success {

        background: #eaf8ef;

        border: 1px solid #c9ecd5;

        color: #20743b;

    }

    .message.error {

        background: #fff0f0;

        border: 1px solid #ffd0d0;

        color: #b30000;

    }

    /* FORM GROUP */

    .form-group {

        margin-bottom: 18px;

    }

    .form-group label {

        display: block;

        color: #37474f;

        font-size: 14px;

        font-weight: bold;

        margin-bottom: 8px;

    }

    .input-wrapper {

        position: relative;

    }

    .input-icon {

        position: absolute;

        left: 15px;

        top: 50%;

        transform: translateY(-50%);

        color: #8a9aaa;

    }

    .form-group input {

        width: 100%;

        padding: 14px 45px;

        border: 1px solid #dce3e9;

        border-radius: 9px;

        font-size: 15px;

        outline: none;

        background: #fbfcfd;

        transition: 0.3s;

    }

    .form-group input:focus {

        background: white;

        border-color: #1976d2;

        box-shadow:
            0 0 0 4px rgba(25,118,210,0.08);

    }

    /* PASSWORD TOGGLE */

    .password-toggle {

        position: absolute;

        right: 15px;

        top: 50%;

        transform: translateY(-50%);

        border: none;

        background: none;

        color: #8795a5;

        cursor: pointer;

    }

    .password-toggle:hover {

        color: #1976d2;

    }

    /* PASSWORD STRENGTH */

    .password-strength {

        margin-top: 8px;

        height: 5px;

        width: 100%;

        background: #e9edf1;

        border-radius: 10px;

        overflow: hidden;

    }

    .strength-bar {

        height: 100%;

        width: 0%;

        transition: 0.3s;

    }

    .strength-text {

        font-size: 12px;

        color: #8995a0;

        margin-top: 5px;

    }

    /* BUTTON */

    .register-button {

        width: 100%;

        padding: 15px;

        border: none;

        border-radius: 9px;

        background:
            linear-gradient(
                135deg,
                #1976d2,
                #1f4e79
            );

        color: white;

        font-size: 16px;

        font-weight: bold;

        cursor: pointer;

        transition: 0.3s;

        margin-top: 8px;

        box-shadow:
            0 8px 18px rgba(25,118,210,0.2);

    }

    .register-button:hover {

        transform: translateY(-2px);

        box-shadow:
            0 12px 25px rgba(25,118,210,0.3);

    }

    .register-button:disabled {

        opacity: 0.75;

        cursor: not-allowed;

        transform: none;

    }

    /* LOGIN LINK */

    .login-link {

        text-align: center;

        margin-top: 22px;

        color: #707b84;

        font-size: 14px;

    }

    .login-link a {

        color: #1976d2;

        text-decoration: none;

        font-weight: bold;

    }

    .login-link a:hover {

        text-decoration: underline;

    }

    /* HOME LINK */

    .home-link {

        text-align: center;

        margin-top: 14px;

    }

    .home-link a {

        color: #68757f;

        text-decoration: none;

        font-size: 13px;

    }

    .home-link a:hover {

        color: #1976d2;

    }

    /* SECURITY */

    .security-note {

        margin-top: 25px;

        padding-top: 17px;

        border-top: 1px solid #edf0f2;

        text-align: center;

        font-size: 12px;

        color: #9aa4ad;

    }

    .security-note i {

        color: #2e8b57;

        margin-right: 5px;

    }

    /* RESPONSIVE */

    @media (max-width: 850px) {

        .register-container {

            max-width: 650px;

        }

        .info-section {

            width: 40%;

            padding: 40px 30px;

        }

        .form-section {

            width: 60%;

            padding: 45px 35px;

        }

        .info-section h1 {

            font-size: 30px;

        }

        .benefits {

            display: none;

        }

    }

    @media (max-width: 700px) {

        body {

            padding: 15px;

        }

        .register-container {

            flex-direction: column;

            min-height: auto;

        }

        .info-section,

        .form-section {

            width: 100%;

        }

        .info-section {

            padding: 40px 30px;

            text-align: center;

        }

        .register-icon {

            margin-left: auto;

            margin-right: auto;

        }

        .benefits {

            display: none;

        }

        .system-name {

            margin-top: 20px;

        }

        .form-section {

            padding: 40px 30px;

        }

    }

    @media (max-width: 400px) {

        .info-section {

            padding: 35px 20px;

        }

        .form-section {

            padding: 30px 20px;

        }

    }

</style>
```

</head>

<body>

<div class="register-container">

```
<!-- LEFT INFORMATION SECTION -->

<div class="info-section">

    <div class="info-content">

        <div class="register-icon">

            <i class="fa-solid fa-user-plus"></i>

        </div>

        <div class="info-label">
            PATIENT REGISTRATION
        </div>

        <h1>
            Start Your Patient Journey
        </h1>

        <p>
            Create your patient account to report
            symptoms, monitor your queue priority
            and stay informed about your treatment
            progress.
        </p>


        <div class="benefits">

            <div class="benefit">

                <i class="fa-solid fa-user-check"></i>

                <span>
                    Easy patient registration
                </span>

            </div>

            <div class="benefit">

                <i class="fa-solid fa-notes-medical"></i>

                <span>
                    Report your symptoms
                </span>

            </div>

            <div class="benefit">

                <i class="fa-solid fa-ranking-star"></i>

                <span>
                    Receive priority assessment
                </span>

            </div>

            <div class="benefit">

                <i class="fa-solid fa-clock"></i>

                <span>
                    Monitor your queue status
                </span>

            </div>

        </div>


        <p class="system-name">

            Live Symptom Patient Priority Queue System

        </p>

    </div>

</div>


<!-- REGISTRATION FORM -->

<div class="form-section">

    <div class="form-header">

        <h2>
            Create Patient Account
        </h2>

        <p>
            Enter your details below to create your account.
        </p>

    </div>


    <?php if ($message != "") { ?>

        <div class="message <?php echo $message_type; ?>">

            <?php if ($message_type == "success") { ?>

                <i class="fa-solid fa-circle-check"></i>

            <?php } else { ?>

                <i class="fa-solid fa-circle-exclamation"></i>

            <?php } ?>

            <span>
                <?php echo $message; ?>
            </span>

        </div>

    <?php } ?>


    <form method="POST" onsubmit="registerAccount()">

        <!-- FULL NAME -->

        <div class="form-group">

            <label>
                Full Name
            </label>

            <div class="input-wrapper">

                <i class="fa-solid fa-user input-icon"></i>

                <input
                    type="text"
                    name="full_name"
                    placeholder="Enter your full name"
                    required
                    autocomplete="name"
                >

            </div>

        </div>


        <!-- EMAIL -->

        <div class="form-group">

            <label>
                Email Address
            </label>

            <div class="input-wrapper">

                <i class="fa-solid fa-envelope input-icon"></i>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email address"
                    required
                    autocomplete="email"
                >

            </div>

        </div>


        <!-- PASSWORD -->

        <div class="form-group">

            <label>
                Password
            </label>

            <div class="input-wrapper">

                <i class="fa-solid fa-lock input-icon"></i>

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Create a password"
                    required
                    oninput="checkPasswordStrength()"
                    autocomplete="new-password"
                >

                <button
                    type="button"
                    class="password-toggle"
                    onclick="togglePassword('password', 'eyeIcon1')"
                >

                    <i
                        class="fa-solid fa-eye"
                        id="eyeIcon1"
                    ></i>

                </button>

            </div>


            <div class="password-strength">

                <div
                    class="strength-bar"
                    id="strengthBar"
                ></div>

            </div>

            <div
                class="strength-text"
                id="strengthText"
            >
                Password strength
            </div>

        </div>


        <!-- CONFIRM PASSWORD -->

        <div class="form-group">

            <label>
                Confirm Password
            </label>

            <div class="input-wrapper">

                <i class="fa-solid fa-lock input-icon"></i>

                <input
                    type="password"
                    name="confirm_password"
                    id="confirm_password"
                    placeholder="Confirm your password"
                    required
                    autocomplete="new-password"
                >

                <button
                    type="button"
                    class="password-toggle"
                    onclick="togglePassword('confirm_password', 'eyeIcon2')"
                >

                    <i
                        class="fa-solid fa-eye"
                        id="eyeIcon2"
                    ></i>

                </button>

            </div>

        </div>


        <!-- SUBMIT -->

        <button
            type="submit"
            class="register-button"
            id="registerBtn"
        >

            <i class="fa-solid fa-user-plus"></i>

            Create Patient Account

        </button>

    </form>


    <div class="login-link">

        Already have an account?

        <a href="login.php">
            Login here
        </a>

    </div>


    <div class="home-link">

        <a href="../index.php">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Home

        </a>

    </div>


    <div class="security-note">

        <i class="fa-solid fa-shield-halved"></i>

        Your information is used to create your patient account.

    </div>

</div>
```

</div>

<script>

/* SHOW / HIDE PASSWORD */

function togglePassword(inputId, iconId) {

    const password =
        document.getElementById(inputId);

    const icon =
        document.getElementById(iconId);

    if (password.type === "password") {

        password.type = "text";

        icon.classList.remove("fa-eye");

        icon.classList.add("fa-eye-slash");

    } else {

        password.type = "password";

        icon.classList.remove("fa-eye-slash");

        icon.classList.add("fa-eye");

    }

}


/* PASSWORD STRENGTH */

function checkPasswordStrength() {

    const password =
        document.getElementById("password").value;

    const bar =
        document.getElementById("strengthBar");

    const text =
        document.getElementById("strengthText");

    let strength = 0;

    if (password.length >= 6) {
        strength++;
    }

    if (/[A-Z]/.test(password)) {
        strength++;
    }

    if (/[0-9]/.test(password)) {
        strength++;
    }

    if (/[^A-Za-z0-9]/.test(password)) {
        strength++;
    }


    if (password.length === 0) {

        bar.style.width = "0%";

        text.innerHTML = "Password strength";

    }

    else if (strength === 1) {

        bar.style.width = "25%";

        bar.style.background = "#e74c3c";

        text.innerHTML = "Weak password";

    }

    else if (strength === 2) {

        bar.style.width = "50%";

        bar.style.background = "#f39c12";

        text.innerHTML = "Fair password";

    }

    else if (strength === 3) {

        bar.style.width = "75%";

        bar.style.background = "#3498db";

        text.innerHTML = "Good password";

    }

    else {

        bar.style.width = "100%";

        bar.style.background = "#2e8b57";

        text.innerHTML = "Strong password";

    }

}


/* SUBMIT BUTTON */

function registerAccount() {

    const password =
        document.getElementById("password").value;

    const confirmPassword =
        document.getElementById("confirm_password").value;

    if (password !== confirmPassword) {

        alert("Passwords do not match.");

        return false;

    }

    const button =
        document.getElementById("registerBtn");

    button.innerHTML =
        '<i class="fa-solid fa-spinner fa-spin"></i> Creating Account...';

    button.disabled = true;

    return true;

}

</script>

</body>

</html>
