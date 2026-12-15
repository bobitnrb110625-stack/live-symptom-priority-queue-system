<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);

session_start();

include "../includes/db.php";

$message = "";
$message_type = "";


/* =========================
   PROCESS FORM
   ========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);

    if (empty($email)) {

        $message = "Please enter your email address.";
        $message_type = "error";

    } else {

        /* Check if email exists */

        $sql = "SELECT user_id, full_name, email
                FROM users
                WHERE email = '$email'
                LIMIT 1";

        $result = mysqli_query($conn, $sql);

        if (!$result) {

            $message = "Database error: " . mysqli_error($conn);
            $message_type = "error";

        } elseif (mysqli_num_rows($result) == 0) {

            $message = "No account was found with that email address.";
            $message_type = "error";

        } else {

            $user = mysqli_fetch_assoc($result);

            /*
             * For this student project, we store the
             * verified user ID in the session and move
             * the user to the password reset page.
             */

            $_SESSION["reset_user_id"] = $user["user_id"];
            $_SESSION["reset_email"] = $user["email"];

            header("Location: reset_password.php");
            exit();
        }
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Forgot Password - Live Symptom Queue</title>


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


.back-login {

    text-align: center;

    margin-top: 20px;

    font-size: 13px;
}


.back-login a {

    color: #1976d2;

    text-decoration: none;

    font-weight: bold;
}


.back-login a:hover {

    text-decoration: underline;
}


</style>

</head>


<body>


<div class="container">


    <div class="card">


        <div class="logo">

            <i class="fa-solid fa-lock"></i>

            <h1>Forgot Password?</h1>

            <p>
                Enter your registered email address
                to reset your password.
            </p>

        </div>


        <?php if (!empty($message)): ?>

            <div class="message <?php echo $message_type; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <form method="POST">


            <div class="form-group">

                <label for="email">
                    Email Address
                </label>


                <div class="input-box">

                    <i class="fa-solid fa-envelope"></i>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >

                </div>

            </div>


            <button type="submit">

                <i class="fa-solid fa-key"></i>

                Continue

            </button>


        </form>


        <div class="back-login">

            <a href="login.php">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Login

            </a>

        </div>


    </div>


</div>


</body>

</html>