<?php

session_start();

include "../includes/db.php";

$error = "";

$email = "";


/* =========================
   STAFF LOGIN
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";


    if ($email == "" || $password == "") {

        $error = "Please enter your email and password.";

    } else {

        $sql = "SELECT * FROM users
                WHERE email = '$email'
                AND password = '$password'
                AND role = 'nurse'
                LIMIT 1";

        $result = mysqli_query($conn, $sql);


        if ($result && mysqli_num_rows($result) == 1) {

            $staff = mysqli_fetch_assoc($result);


            /* CREATE STAFF SESSION */

            $_SESSION["user_id"] = $staff["user_id"];
            $_SESSION["role"] = $staff["role"];
            $_SESSION["full_name"] = $staff["full_name"];


            /* REDIRECT */

            header("Location: dashboard.php");
            exit();

        } else {

            $error = "Invalid staff email or password.";

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
   content="width=device-width, initial-scale=1.0">

<title>Staff Login | Live Symptom Queue</title>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* =========================
   RESET
========================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


/* =========================
   BODY
========================= */

body {

    font-family: Arial, sans-serif;

    background:
        linear-gradient(
            135deg,
            #eef5fb,
            #f7f9fc
        );

    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 30px 20px;

    color: #263238;

}


/* =========================
   MAIN LOGIN CONTAINER
========================= */

.login-wrapper {

    width: 100%;

    max-width: 1000px;

    min-height: 600px;

    background: white;

    border-radius: 22px;

    overflow: hidden;

    display: flex;

    box-shadow:
        0 20px 60px rgba(31,78,121,0.15);

}


/* =========================
   LEFT WELCOME SECTION
========================= */

.welcome-section {

    width: 45%;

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


/* DECORATIVE CIRCLE */

.welcome-section::before {

    content: "";

    position: absolute;

    width: 330px;

    height: 330px;

    border-radius: 50%;

    background:
        rgba(255,255,255,0.05);

    top: -150px;

    right: -120px;

}


/* SECOND CIRCLE */

.welcome-section::after {

    content: "";

    position: absolute;

    width: 250px;

    height: 250px;

    border-radius: 50%;

    background:
        rgba(33,150,243,0.10);

    bottom: -120px;

    left: -100px;

}


.welcome-content {

    position: relative;

    z-index: 2;

}


/* =========================
   STAFF ICON
========================= */

.staff-icon {

    width: 82px;

    height: 82px;

    border-radius: 22px;

    background:
        rgba(255,255,255,0.13);

    border:
        1px solid rgba(255,255,255,0.18);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 36px;

    margin-bottom: 28px;

    box-shadow:
        0 10px 25px rgba(0,0,0,0.12);

}


/* LABEL */

.welcome-label {

    font-size: 12px;

    letter-spacing: 2px;

    font-weight: bold;

    color: #5bbcff;

    margin-bottom: 12px;

}


/* HEADING */

.welcome-section h1 {

    font-size: 37px;

    line-height: 1.2;

    margin-bottom: 18px;

}


/* DESCRIPTION */

.welcome-section p {

    font-size: 15px;

    line-height: 1.8;

    color:
        rgba(255,255,255,0.88);

}


/* =========================
   STAFF FEATURES
========================= */

.staff-features {

    margin-top: 30px;

    display: flex;

    flex-direction: column;

    gap: 14px;

}


.staff-feature {

    display: flex;

    align-items: center;

    gap: 12px;

    font-size: 14px;

    color:
        rgba(255,255,255,0.92);

}


.staff-feature i {

    width: 32px;

    height: 32px;

    border-radius: 50%;

    background:
        rgba(255,255,255,0.12);

    display: flex;

    align-items: center;

    justify-content: center;

    color: #5bbcff;

}


/* SYSTEM NAME */

.system-name {

    margin-top: 35px;

    padding-top: 20px;

    border-top:
        1px solid rgba(255,255,255,0.15);

    font-size: 12px !important;

    color:
        rgba(255,255,255,0.65) !important;

}


/* =========================
   RIGHT LOGIN SECTION
========================= */

.login-section {

    width: 55%;

    padding: 55px 65px;

    display: flex;

    flex-direction: column;

    justify-content: center;

}


/* HEADER */

.login-header {

    margin-bottom: 28px;

}


.login-header h2 {

    color: #1f4e79;

    font-size: 30px;

    margin-bottom: 8px;

}


.login-header p {

    color: #7b8794;

    font-size: 14px;

    line-height: 1.5;

}


/* =========================
   ERROR MESSAGE
========================= */

.error {

    background:
        #fff0f0;

    border:
        1px solid #ffd0d0;

    color:
        #b30000;

    padding:
        13px 15px;

    border-radius: 9px;

    margin-bottom: 22px;

    display: flex;

    align-items: center;

    gap: 10px;

    font-size: 14px;

}


.error i {

    font-size: 17px;

}


/* =========================
   FORM
========================= */

.form-group {

    margin-bottom: 20px;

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

    transform:
        translateY(-50%);

    color: #1f4e79;

    font-size: 15px;

}


.form-group input {

    width: 100%;

    padding:
        14px 45px;

    border:
        1px solid #dce3e9;

    border-radius: 9px;

    font-size: 15px;

    outline: none;

    background:
        #fbfcfd;

    transition: 0.3s;

}


.form-group input:focus {

    background: white;

    border-color:
        #1976d2;

    box-shadow:
        0 0 0 4px rgba(25,118,210,0.08);

}


/* =========================
   PASSWORD TOGGLE
========================= */

.password-toggle {

    position: absolute;

    right: 15px;

    top: 50%;

    transform:
        translateY(-50%);

    border: none;

    background: none;

    color: #1f4e79;

    cursor: pointer;

    font-size: 15px;

}


.password-toggle:hover {

    color: #1976d2;

}


/* =========================
   STAFF NOTICE
========================= */

.staff-notice {

    background:
        #eef6ff;

    border-left:
        4px solid #1f4e79;

    padding: 13px 15px;

    border-radius: 7px;

    margin-bottom: 22px;

    color: #52616b;

    font-size: 12px;

    line-height: 1.5;

}


.staff-notice i {

    color: #1f4e79;

    margin-right: 5px;

}


/* =========================
   LOGIN BUTTON
========================= */

.login-button {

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

    box-shadow:
        0 8px 18px rgba(25,118,210,0.2);

}


.login-button:hover {

    transform:
        translateY(-2px);

    box-shadow:
        0 12px 25px rgba(25,118,210,0.3);

}


.login-button:disabled {

    opacity: 0.75;

    cursor: not-allowed;

    transform: none;

}


/* =========================
   HOME LINK
========================= */

.home-link {

    text-align: center;

    margin-top: 22px;

}


.home-link a {

    color: #1f4e79;

    text-decoration: none;

    font-size: 13px;

}


.home-link a:hover {

    color: #1976d2;

}


/* =========================
   SECURITY NOTE
========================= */

.security-note {

    text-align: center;

    margin-top: 22px;

    padding-top: 17px;

    border-top:
        1px solid #edf0f2;

    color: #9aa4ad;

    font-size: 12px;

}


.security-note i {

    color: #1976d2;

    margin-right: 5px;

}


/* =========================
   MOBILE
========================= */

@media (max-width: 850px) {

    .login-wrapper {

        max-width: 700px;

    }

    .welcome-section {

        width: 40%;

        padding:
            40px 30px;

    }

    .login-section {

        width: 60%;

        padding:
            45px 35px;

    }

    .welcome-section h1 {

        font-size: 30px;

    }

    .staff-features {

        display: none;

    }

}


@media (max-width: 700px) {

    body {

        padding: 15px;

    }

    .login-wrapper {

        flex-direction: column;

        min-height: auto;

    }

    .welcome-section,
    .login-section {

        width: 100%;

    }

    .welcome-section {

        padding:
            40px 30px;

        text-align: center;

    }

    .staff-icon {

        margin-left: auto;

        margin-right: auto;

    }

    .login-section {

        padding:
            40px 30px;

    }

}


@media (max-width: 400px) {

    .welcome-section {

        padding:
            35px 20px;

    }

    .login-section {

        padding:
            30px 20px;

    }

}

</style>

</head>

<body>

<div class="login-wrapper">

```
<!-- =========================
     LEFT SIDE
========================== -->

<div class="welcome-section">

    <div class="welcome-content">


        <div class="staff-icon">

            <i class="fa-solid fa-user-doctor"></i>

        </div>


        <div class="welcome-label">

            STAFF PORTAL

        </div>


        <h1>

            Welcome Back

        </h1>


        <p>

            Access the staff panel of the
            Live Symptom Patient Priority
            Queue System and help manage
            patients according to their urgency.

        </p>


        <div class="staff-features">


            <div class="staff-feature">

                <i class="fa-solid fa-users"></i>

                <span>
                    Manage patient records
                </span>

            </div>


            <div class="staff-feature">

                <i class="fa-solid fa-triangle-exclamation"></i>

                <span>
                    Review patient priority
                </span>

            </div>


            <div class="staff-feature">

                <i class="fa-solid fa-heart-pulse"></i>

                <span>
                    Record vital signs
                </span>

            </div>


            <div class="staff-feature">

                <i class="fa-solid fa-list-ol"></i>

                <span>
                    Manage the priority queue
                </span>

            </div>


        </div>


        <p class="system-name">

            Live Symptom Patient Priority Queue System

        </p>


    </div>

</div>



<!-- =========================
     RIGHT SIDE
========================== -->

<div class="login-section">


    <div class="login-header">

        <h2>

            Staff Login

        </h2>


        <p>

            Sign in to manage patient care
            and monitor the priority queue.

        </p>

    </div>


    <?php if ($error != "") { ?>

        <div class="error">

            <i class="fa-solid fa-circle-exclamation"></i>

            <span>

                <?php echo htmlspecialchars($error); ?>

            </span>

        </div>

    <?php } ?>


    <div class="staff-notice">

        <i class="fa-solid fa-shield-halved"></i>

        This portal is restricted to authorized
        healthcare staff.

    </div>


    <form
        method="POST"
        onsubmit="return staffLogin();"
    >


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
                    value="<?php echo htmlspecialchars($email); ?>"
                    placeholder="Enter your staff email"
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
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >


                <button
                    type="button"
                    class="password-toggle"
                    onclick="togglePassword()"
                >

                    <i
                        class="fa-solid fa-eye"
                        id="eyeIcon"
                    ></i>

                </button>

            </div>

        </div>


        <!-- LOGIN BUTTON -->

        <button
            type="submit"
            class="login-button"
            id="loginButton"
        >

            <i class="fa-solid fa-right-to-bracket"></i>

            Sign In

        </button>


    </form>


    <!-- HOME -->

    <div class="home-link">

        <a href="../index.php">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Home

        </a>

    </div>


    <!-- SECURITY -->

    <div class="security-note">

        <i class="fa-solid fa-shield-halved"></i>

        Authorized staff access only

    </div>


</div>
```

</div>

<script>


/* =========================
   SHOW / HIDE PASSWORD
========================= */

function togglePassword() {

    const password =
        document.getElementById("password");

    const icon =
        document.getElementById("eyeIcon");


    if (password.type === "password") {

        password.type = "text";

        icon.classList.remove("fa-eye");

        icon.classList.add("fa-eye-slash");

    }

    else {

        password.type = "password";

        icon.classList.remove("fa-eye-slash");

        icon.classList.add("fa-eye");

    }

}


/* =========================
   LOGIN BUTTON
========================= */

function staffLogin() {

    const button =
        document.getElementById("loginButton");


    button.innerHTML =
        '<i class="fa-solid fa-spinner fa-spin"></i> Signing In...';


    button.disabled = true;


    return true;

}

</script>

</body>

</html>
