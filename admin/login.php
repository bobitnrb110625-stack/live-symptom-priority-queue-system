<?php

session_start();

include "../includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email == "" || $password == "") {

        $error = "Please enter your email and password.";

    } else {

        $sql = "SELECT * FROM users
                WHERE email = '$email'
                AND password = '$password'
                AND role = 'admin'
                LIMIT 1";

        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) == 1) {

            $admin = mysqli_fetch_assoc($result);

            $_SESSION["user_id"] = $admin["user_id"];
            $_SESSION["role"] = $admin["role"];
            $_SESSION["full_name"] = $admin["full_name"];

            header("Location: /php_project/admin/dashboard.php");
            exit();

        } else {

            $error = "Invalid admin email or password.";

        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Live Symptom Queue</title>

    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {

            font-family: Arial, Helvetica, sans-serif;

            min-height: 100vh;

            background:
                radial-gradient(
                    circle at top left,
                    rgba(106, 27, 154, 0.10),
                    transparent 35%
                ),
                #f5f4f8;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 25px;

            color: #333;
        }


        /* =================================
           MAIN LOGIN WRAPPER
        ================================= */

        .login-wrapper {

            width: 950px;

            max-width: 100%;

            min-height: 570px;

            background: #ffffff;

            border-radius: 24px;

            overflow: hidden;

            display: flex;

            box-shadow:
                0 20px 55px rgba(75, 56, 105, 0.15);

            border: 1px solid #eee;
        }


        /* =================================
           LEFT WELCOME SECTION
        ================================= */

        .welcome-section {

            width: 45%;

            position: relative;

            overflow: hidden;

            padding: 55px 45px;

            color: white;

            background:
                linear-gradient(
                    145deg,
                    #382653,
                    #4b3869,
                    #6a1b9a
                );

            display: flex;

            flex-direction: column;

            justify-content: center;
        }


        /* Decorative circles */

        .welcome-section::before {

            content: "";

            position: absolute;

            width: 220px;

            height: 220px;

            border-radius: 50%;

            background: rgba(255,255,255,0.06);

            top: -80px;

            right: -70px;
        }


        .welcome-section::after {

            content: "";

            position: absolute;

            width: 180px;

            height: 180px;

            border-radius: 50%;

            background: rgba(255,255,255,0.05);

            bottom: -80px;

            left: -70px;
        }


        .welcome-content {

            position: relative;

            z-index: 2;
        }


        /* =================================
           ADMIN ICON
        ================================= */

        .admin-icon {

            width: 72px;

            height: 72px;

            border-radius: 20px;

            background: rgba(255,255,255,0.14);

            border: 1px solid rgba(255,255,255,0.18);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 30px;

            margin-bottom: 28px;

            box-shadow:
                0 10px 25px rgba(0,0,0,0.12);
        }


        .admin-label {

            font-size: 12px;

            font-weight: bold;

            letter-spacing: 1.5px;

            color: #d9b9ed;

            margin-bottom: 12px;
        }


        .welcome-section h1 {

            font-size: 35px;

            line-height: 1.2;

            margin-bottom: 18px;
        }


        .welcome-section p {

            font-size: 15px;

            line-height: 1.75;

            color: rgba(255,255,255,0.88);

            max-width: 350px;
        }


        /* =================================
           SYSTEM FEATURES
        ================================= */

        .admin-features {

            margin-top: 32px;

            display: flex;

            flex-direction: column;

            gap: 13px;
        }


        .admin-feature {

            display: flex;

            align-items: center;

            gap: 12px;

            font-size: 13px;

            color: rgba(255,255,255,0.9);
        }


        .admin-feature i {

            width: 30px;

            height: 30px;

            border-radius: 9px;

            background: rgba(255,255,255,0.12);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 13px;
        }


        /* =================================
           SYSTEM NAME
        ================================= */

        .system-name {

            margin-top: 35px;

            padding-top: 20px;

            border-top: 1px solid rgba(255,255,255,0.15);

            font-size: 11px !important;

            color: rgba(255,255,255,0.65) !important;

            text-transform: uppercase;

            letter-spacing: 0.8px;
        }


        /* =================================
           RIGHT LOGIN SECTION
        ================================= */

        .login-section {

            width: 55%;

            padding: 55px 55px;

            display: flex;

            flex-direction: column;

            justify-content: center;
        }


        .login-header {

            margin-bottom: 28px;
        }


        .login-badge {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            background: #f5edf9;

            color: #6a1b9a;

            padding: 7px 12px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: bold;

            margin-bottom: 14px;
        }


        .login-badge i {

            font-size: 10px;
        }


        .login-section h2 {

            font-size: 29px;

            color: #352544;

            margin-bottom: 8px;
        }


        .subtitle {

            color: #7b7b82;

            font-size: 14px;

            line-height: 1.6;
        }


        /* =================================
           ERROR MESSAGE
        ================================= */

        .error {

            display: flex;

            align-items: center;

            gap: 10px;

            background: #fff0f0;

            color: #b42318;

            border: 1px solid #ffd1d1;

            padding: 12px 14px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-size: 13px;
        }


        .error i {

            font-size: 15px;
        }


        /* =================================
           FORM
        ================================= */

        .form-group {

            margin-bottom: 19px;
        }


        .form-group label {

            display: block;

            color: #45404b;

            font-size: 13px;

            font-weight: bold;

            margin-bottom: 8px;
        }


        .input-wrapper {

            position: relative;
        }


        .input-wrapper > i {

            position: absolute;

            left: 15px;

            top: 50%;

            transform: translateY(-50%);

            color: #8c72a1;

            font-size: 14px;
        }


        .form-group input {

            width: 100%;

            height: 49px;

            padding: 0 45px;

            border: 1px solid #dedbe2;

            border-radius: 10px;

            font-size: 14px;

            color: #333;

            background: #fcfbfd;

            outline: none;

            transition: 0.25s;
        }


        .form-group input::placeholder {

            color: #aaa;
        }


        .form-group input:focus {

            background: #ffffff;

            border-color: #6a1b9a;

            box-shadow:
                0 0 0 4px rgba(106,27,154,0.08);
        }


        /* =================================
           PASSWORD SHOW/HIDE
        ================================= */

        .password-toggle {

            position: absolute;

            right: 14px;

            top: 50%;

            transform: translateY(-50%);

            border: none;

            background: transparent;

            color: #999;

            cursor: pointer;

            font-size: 14px;
        }


        .password-toggle:hover {

            color: #6a1b9a;
        }


        /* =================================
           LOGIN BUTTON
        ================================= */

        .login-button {

            width: 100%;

            height: 50px;

            border: none;

            border-radius: 10px;

            background:
                linear-gradient(
                    135deg,
                    #6a1b9a,
                    #4b3869
                );

            color: white;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            box-shadow:
                0 8px 18px rgba(106,27,154,0.20);

            transition: 0.25s;
        }


        .login-button:hover {

            transform: translateY(-2px);

            box-shadow:
                0 12px 25px rgba(106,27,154,0.25);
        }


        .login-button:active {

            transform: translateY(0);
        }


        /* =================================
           SECURITY NOTICE
        ================================= */

        .security-notice {

            margin-top: 22px;

            padding: 13px 14px;

            background: #faf7fc;

            border: 1px solid #eee4f3;

            border-radius: 10px;

            display: flex;

            align-items: flex-start;

            gap: 10px;

            color: #777;

            font-size: 11px;

            line-height: 1.5;
        }


        .security-notice i {

            color: #6a1b9a;

            margin-top: 2px;
        }


        /* =================================
           BACK HOME
        ================================= */

        .back-home {

            text-align: center;

            margin-top: 23px;
        }


        .back-home a {

            text-decoration: none;

            color: #6a1b9a;

            font-size: 13px;

            font-weight: bold;

            transition: 0.2s;
        }


        .back-home a:hover {

            color: #4b3869;
        }


        .back-home i {

            margin-right: 5px;
        }


        /* =================================
           MOBILE
        ================================= */

        @media (max-width: 750px) {

            body {

                padding: 15px;
            }


            .login-wrapper {

                flex-direction: column;

                min-height: auto;

                border-radius: 18px;
            }


            .welcome-section,

            .login-section {

                width: 100%;
            }


            .welcome-section {

                padding: 40px 30px;

                text-align: center;
            }


            .welcome-section p {

                margin-left: auto;

                margin-right: auto;
            }


            .admin-icon {

                margin-left: auto;

                margin-right: auto;
            }


            .admin-features {

                align-items: center;
            }


            .system-name {

                margin-top: 25px;
            }


            .login-section {

                padding: 40px 30px;
            }
        }


        @media (max-width: 450px) {

            .welcome-section {

                padding: 35px 22px;
            }


            .login-section {

                padding: 35px 22px;
            }


            .welcome-section h1 {

                font-size: 29px;
            }


            .login-section h2 {

                font-size: 25px;
            }
        }

    </style>

</head>


<body>


<div class="login-wrapper">


    <!-- =================================
         LEFT SIDE
    ================================= -->

    <section class="welcome-section">

        <div class="welcome-content">

            <div class="admin-icon">

                <i class="fa-solid fa-user-shield"></i>

            </div>


            <div class="admin-label">

                ADMINISTRATION PORTAL

            </div>


            <h1>

                Welcome Back

            </h1>


            <p>

                Access the administration panel of the
                Live Symptom Patient Priority Queue System
                and manage hospital operations efficiently.

            </p>


            <div class="admin-features">

                <div class="admin-feature">

                    <i class="fa-solid fa-users"></i>

                    <span>Manage system users</span>

                </div>


                <div class="admin-feature">

                    <i class="fa-solid fa-hospital-user"></i>

                    <span>Monitor registered patients</span>

                </div>


                <div class="admin-feature">

                    <i class="fa-solid fa-chart-line"></i>

                    <span>View system reports</span>

                </div>

            </div>


            <p class="system-name">

                Live-Symptom Patient Priority Queue System

            </p>

        </div>

    </section>



    <!-- =================================
         RIGHT SIDE
    ================================= -->

    <section class="login-section">


        <div class="login-header">

            <div class="login-badge">

                <i class="fa-solid fa-lock"></i>

                SECURE ACCESS

            </div>


            <h2>

                Admin Login

            </h2>


            <p class="subtitle">

                Sign in to manage the system

                and monitor hospital activities.

            </p>

        </div>



        <!-- ERROR -->

        <?php if ($error != "") { ?>

            <div class="error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>

                    <?php echo htmlspecialchars($error); ?>

                </span>

            </div>

        <?php } ?>



        <!-- LOGIN FORM -->

        <form method="POST">


            <!-- EMAIL -->

            <div class="form-group">

                <label>

                    Email Address

                </label>


                <div class="input-wrapper">

                    <i class="fa-solid fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your admin email"
                        autocomplete="email"
                        required
                    >

                </div>

            </div>



            <!-- PASSWORD -->

            <div class="form-group">

                <label>

                    Password

                </label>


                <div class="input-wrapper">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >


                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                        aria-label="Show password"
                    >

                        <i
                            class="fa-solid fa-eye"
                            id="passwordIcon"
                        ></i>

                    </button>

                </div>

            </div>



            <!-- LOGIN BUTTON -->

            <button
                type="submit"
                class="login-button"
            >

                <i class="fa-solid fa-right-to-bracket"></i>

                Sign In to Admin Panel

            </button>


        </form>



        <!-- SECURITY -->

        <div class="security-notice">

            <i class="fa-solid fa-shield-halved"></i>

            <span>

                This area is restricted to authorized
                administrators. Please keep your login
                details secure.

            </span>

        </div>



        <!-- HOME -->

        <div class="back-home">

            <a href="../index.php">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Home

            </a>

        </div>


    </section>


</div>



<!-- =================================
     PASSWORD SCRIPT
================================= -->

<script>

function togglePassword() {

    const password =
        document.getElementById("password");

    const icon =
        document.getElementById("passwordIcon");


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

</script>


</body>

</html>