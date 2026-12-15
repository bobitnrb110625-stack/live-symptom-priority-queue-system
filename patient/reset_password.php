<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);

session_start();

include "../includes/db.php";


/* =========================
   CHECK PASSWORD RESET SESSION
   ========================= */

if (
    !isset($_SESSION["reset_user_id"]) ||
    !isset($_SESSION["reset_email"])
) {
    header("Location: forgot_password.php");
    exit();
}


$user_id = $_SESSION["reset_user_id"];

$message = "";
$message_type = "";


/* =========================
   PROCESS NEW PASSWORD
   ========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];


    /* CHECK PASSWORD */

    if (empty($password) || empty($confirm_password)) {

        $message = "Please fill in both password fields.";
        $message_type = "error";

    } elseif (strlen($password) < 6) {

        $message = "Password must contain at least 6 characters.";
        $message_type = "error";

    } elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "error";

    } else {

        /* =========================
           HASH NEW PASSWORD
           ========================= */

        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        /* =========================
           UPDATE PASSWORD
           ========================= */

        $sql = "UPDATE users
                SET password = '$hashed_password'
                WHERE user_id = '$user_id'";


        if (mysqli_query($conn, $sql)) {

            /* Remove reset session */

            unset($_SESSION["reset_user_id"]);
            unset($_SESSION["reset_email"]);


            /*
             * Show success message
             * before returning to login.
             */

            $message = "Password successfully changed. You can now log in.";
            $message_type = "success";

        } else {

            $message = "Unable to reset password: " . mysqli_error($conn);
            $message_type = "error";
        }
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Reset Password - Live Symptom Queue</title>


<!-- FONT AWESOME -->

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>


<style>

* {

    box-sizing: border-box;

    margin: 0;

    padding: 0;

}


body {

    font-family: Arial, sans-serif;

    min-height: 100vh;

    display: flex;

    justify-content: center;

    align-items: center;

    background:
        linear-gradient(
            135deg,
            #eef5fb,
            #f7f9fc
        );

    color: #263238;

}


.container {

    width: 100%;

    max-width: 450px;

    padding: 20px;

}


.card {

    background: white;

    padding: 35px;

    border-radius: 16px;

    box-shadow:
        0 10px 30px
        rgba(23,60,97,0.12);

    border: 1px solid #e3edf5;

}


.logo {

    text-align: center;

    margin-bottom: 25px;

}


.logo i {

    font-size: 45px;

    color: #1976d2;

    margin-bottom: 12px;

}


.logo h1 {

    color: #173c61;

    font-size: 23px;

    margin-bottom: 8px;

}


.logo p {

    color: #777;

    font-size: 13px;

    line-height: 1.5;

}


.email-box {

    background: #eef5fb;

    border: 1px solid #dceaf4;

    border-radius: 9px;

    padding: 12px;

    margin-bottom: 20px;

    text-align: center;

    color: #1f4e79;

    font-size: 13px;

}


.form-group {

    margin-bottom: 20px;

}


.form-group label {

    display: block;

    font-size: 13px;

    font-weight: bold;

    color: #173c61;

    margin-bottom: 8px;

}


.input-box {

    position: relative;

}


.input-box i {

    position: absolute;

    left: 14px;

    top: 50%;

    transform: translateY(-50%);

    color: #1976d2;

}


.input-box input {

    width: 100%;

    padding: 13px 14px 13px 42px;

    border: 1px solid #d5e2ec;

    border-radius: 9px;

    outline: none;

    font-size: 14px;

    transition: 0.3s;

}


.input-box input:focus {

    border-color: #1976d2;

    box-shadow:
        0 0 0 3px
        rgba(25,118,210,0.10);

}


button {

    width: 100%;

    padding: 14px;

    border: none;

    border-radius: 9px;

    background: #1976d2;

    color: white;

    font-size: 15px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;

}


button:hover {

    background: #155fa8;

    transform: translateY(-1px);

}


.message {

    padding: 12px;

    border-radius: 8px;

    margin-bottom: 18px;

    font-size: 13px;

    text-align: center;

}


.message.error {

    background: #ffebee;

    color: #c62828;

    border: 1px solid #ffcdd2;

}


.message.success {

    background: #e8f5e9;

    color: #2e7d32;

    border: 1px solid #c8e6c9;

}


.login-link {

    text-align: center;

    margin-top: 20px;

    font-size: 13px;

}


.login-link a {

    color: #1976d2;

    text-decoration: none;

    font-weight: bold;

}


.login-link a:hover {

    text-decoration: underline;

}


</style>

</head>


<body>


<div class="container">


    <div class="card">


        <div class="logo">

            <i class="fa-solid fa-lock-open"></i>

            <h1>Reset Password</h1>

            <p>
                Create a new password for your account.
            </p>

        </div>


        <?php if (!empty($message)): ?>

            <div class="message <?php echo $message_type; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <?php if ($message_type != "success"): ?>


            <div class="email-box">

                <i class="fa-solid fa-envelope"></i>

                <?php

                echo htmlspecialchars(
                    $_SESSION["reset_email"]
                );

                ?>

            </div>


            <form method="POST">


                <!-- NEW PASSWORD -->

                <div class="form-group">

                    <label for="password">

                        New Password

                    </label>


                    <div class="input-box">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter new password"
                            minlength="6"
                            required
                        >

                    </div>

                </div>


                <!-- CONFIRM PASSWORD -->

                <div class="form-group">

                    <label for="confirm_password">

                        Confirm New Password

                    </label>


                    <div class="input-box">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Confirm new password"
                            minlength="6"
                            required
                        >

                    </div>

                </div>


                <button type="submit">

                    <i class="fa-solid fa-key"></i>

                    Reset Password

                </button>


            </form>


        <?php endif; ?>


        <?php if ($message_type == "success"): ?>

            <div class="login-link">

                <a href="login.php">

                    <i class="fa-solid fa-right-to-bracket"></i>

                    Go to Login

                </a>

            </div>

        <?php else: ?>

            <div class="login-link">

                <a href="login.php">

                    <i class="fa-solid fa-arrow-left"></i>

                    Back to Login

                </a>

            </div>

        <?php endif; ?>


    </div>


</div>


</body>

</html>