
<?php
session_start();

require_once "../includes/db.php";

$error = "";

/* =====================================
   PATIENT LOGIN
===================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $error = "Please enter your email and password.";

    } else {

        $sql = "SELECT user_id, full_name, email, password, role
                FROM users
                WHERE email = ? AND role = 'patient'
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $patient = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);

            if ($patient) {

                $stored_password = $patient["password"];

                // Check whether the password is hashed.
                $password_info = password_get_info($stored_password);

                $is_hashed = $password_info["algo"] !== null
                             && $password_info["algo"] !== 0;

                if ($is_hashed) {

                    $password_correct = password_verify(
                        $password,
                        $stored_password
                    );

                } else {

                    // Support older accounts with plain-text passwords.
                    $password_correct = hash_equals(
                        (string)$stored_password,
                        (string)$password
                    );

                    // Upgrade the old password to a secure hash.
                    if ($password_correct) {

                        $new_hash = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        $update_sql = "UPDATE users
                                       SET password = ?
                                       WHERE user_id = ?";

                        $update_stmt = mysqli_prepare($conn, $update_sql);

                        if ($update_stmt) {

                            mysqli_stmt_bind_param(
                                $update_stmt,
                                "si",
                                $new_hash,
                                $patient["user_id"]
                            );

                            mysqli_stmt_execute($update_stmt);
                            mysqli_stmt_close($update_stmt);
                        }
                    }
                }

                if ($password_correct) {

                    session_regenerate_id(true);

                    $_SESSION["user_id"] = $patient["user_id"];
                    $_SESSION["role"] = "patient";
                    $_SESSION["full_name"] = $patient["full_name"];
                    $_SESSION["email"] = $patient["email"];

                    header("Location: dashboard.php");
                    exit();

                } else {

                    $error = "Invalid patient email or password.";
                }

            } else {

                $error = "Invalid patient email or password.";
            }

        } else {

            $error = "Unable to process your login. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Patient Login | Live Symptom Queue</title>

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
    background: linear-gradient(135deg, #eef5fb, #f7f9fc);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
    color: #263238;
}

.login-wrapper {
    width: 100%;
    max-width: 1050px;
    min-height: 620px;
    background: white;
    border-radius: 22px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 20px 60px rgba(31,78,121,0.15);
}

/* LEFT SECTION */

.welcome-section {
    width: 45%;
    background: linear-gradient(145deg, #173c61, #1f4e79, #286090);
    color: white;
    padding: 55px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.patient-icon {
    width: 75px;
    height: 75px;
    border-radius: 20px;
    background: rgba(255,255,255,0.14);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    margin-bottom: 30px;
}

.welcome-label {
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 2px;
    color: #7de8ff;
    margin-bottom: 12px;
}

.welcome-section h1 {
    font-size: 42px;
    margin-bottom: 20px;
}

.welcome-section p {
    font-size: 15px;
    line-height: 1.8;
}

.welcome-features {
    margin-top: 35px;
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.welcome-feature {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
}

.welcome-feature i {
    color: #7de8ff;
}

.system-name {
    margin-top: 35px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.2);
    color: #dce8f2;
    font-size: 13px;
}

/* RIGHT SECTION */

.login-section {
    width: 55%;
    padding: 60px 70px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-header {
    margin-bottom: 30px;
}

.login-header h2 {
    color: #1f4e79;
    font-size: 32px;
    margin-bottom: 8px;
}

.subtitle {
    color: #7b8794;
    font-size: 15px;
}

/* ERROR */

.error {
    background: #fff0f0;
    border: 1px solid #ffd0d0;
    color: #b30000;
    padding: 13px;
    border-radius: 9px;
    margin-bottom: 22px;
    font-size: 14px;
}

/* INPUTS */

.form-group {
    margin-bottom: 21px;
}

.form-group label {
    display: block;
    color: #37474f;
    font-weight: bold;
    font-size: 14px;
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
}

.form-group input:focus {
    background: white;
    border-color: #1976d2;
    box-shadow: 0 0 0 4px rgba(25,118,210,0.08);
}

/* PASSWORD */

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

/* BUTTON */

.login-button {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(135deg, #1976d2, #1f4e79);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 5px;
}

.login-button:hover {
    background: #173c61;
}

.login-button:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

/* CREATE ACCOUNT */

.create-account {
    text-align: center;
    margin-top: 25px;
    color: #777;
    font-size: 14px;
}

.create-account a {
    display: inline-block;
    color: #1976d2;
    font-weight: bold;
    text-decoration: none;
    padding: 5px;
    cursor: pointer;
}

.create-account a:hover {
    text-decoration: underline;
}

/* BACK HOME */

.back-home {
    text-align: center;
    margin-top: 18px;
}

.back-home a {
    color: #68757f;
    text-decoration: none;
    font-size: 13px;
}

/* SECURITY */

.security-note {
    margin-top: 28px;
    padding-top: 18px;
    border-top: 1px solid #edf0f2;
    text-align: center;
    font-size: 12px;
    color: #9aa4ad;
}

/* RESPONSIVE */

@media (max-width: 850px) {

    .welcome-section {
        width: 40%;
        padding: 35px;
    }

    .login-section {
        width: 60%;
        padding: 45px 35px;
    }

    .welcome-section h1 {
        font-size: 32px;
    }
}

@media (max-width: 700px) {

    .login-wrapper {
        flex-direction: column;
    }

    .welcome-section,
    .login-section {
        width: 100%;
        padding: 35px 25px;
    }

    .welcome-section {
        text-align: center;
    }

    .patient-icon {
        margin: 0 auto 20px;
    }

    .welcome-features {
        display: none;
    }
}

</style>

</head>

<body>

<div class="login-wrapper">

    <!-- LEFT WELCOME SECTION -->

    <div class="welcome-section">

        <div class="patient-icon">
            <i class="fa-solid fa-user-injured"></i>
        </div>

        <div class="welcome-label">PATIENT PORTAL</div>

        <h1>Welcome Back</h1>

        <p>
            Access your patient account and manage your symptoms,
            priority status and treatment progress through our
            Live Symptom Patient Priority Queue System.
        </p>

        <div class="welcome-features">

            <div class="welcome-feature">
                <i class="fa-solid fa-notes-medical"></i>
                Report and manage symptoms
            </div>

            <div class="welcome-feature">
                <i class="fa-solid fa-chart-line"></i>
                Monitor your priority status
            </div>

            <div class="welcome-feature">
                <i class="fa-solid fa-clock"></i>
                Follow your queue progress
            </div>

        </div>

        <p class="system-name">
            Live Symptom Patient Priority Queue System
        </p>

    </div>

    <!-- LOGIN SECTION -->

    <div class="login-section">

        <div class="login-header">

            <h2>Patient Login</h2>

            <p class="subtitle">
                Sign in to access your patient dashboard.
            </p>

        </div>

        <?php if ($error !== ""): ?>

            <div class="error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>

        <form method="POST"
              action="login.php"
              onsubmit="disableLoginButton()">

            <div class="form-group">

                <label for="email">Email Address</label>

                <div class="input-wrapper">

                    <i class="fa-solid fa-envelope input-icon"></i>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        placeholder="Enter your email address"
                        required
                        autocomplete="email"
                    >

                </div>

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <div class="input-wrapper">

                    <i class="fa-solid fa-lock input-icon"></i>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                        aria-label="Show or hide password"
                    >
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>

                </div>

            </div>

            <button
                type="submit"
                class="login-button"
                id="loginBtn"
            >
                <i class="fa-solid fa-right-to-bracket"></i>
                Sign In
            </button>

        </form>

        <!-- FIXED CREATE ACCOUNT LINK -->

        <div class="create-account">

            Don't have a patient account?

            <a href="/php_project/patient/register.php">
                Create Account
            </a>

        </div>

        <div class="back-home">

            <a href="/php_project/index.php">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Home
            </a>

        </div>

        <div class="security-note">

            <i class="fa-solid fa-shield-halved"></i>
            Your patient account is protected by secure login.

        </div>

    </div>

</div>

<script>

/* SHOW AND HIDE PASSWORD */

function togglePassword() {

    const password = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (password.type === "password") {

        password.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");

    } else {

        password.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");

    }
}

/* LOGIN BUTTON LOADING */

function disableLoginButton() {

    const button = document.getElementById("loginBtn");

    button.innerHTML =
        '<i class="fa-solid fa-spinner fa-spin"></i> Signing In...';

    button.disabled = true;
}

</script>

</body>
</html>
