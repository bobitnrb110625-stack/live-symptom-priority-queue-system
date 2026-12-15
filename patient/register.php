
<?php
session_start();

require_once "../includes/db.php";

$message = "";
$message_type = "";

$full_name = "";
$email = "";
$age = "";
$gender = "";
$phone_number = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $age = trim($_POST["age"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $phone_number = trim($_POST["phone_number"] ?? "");

    if (
        $full_name === "" || $email === "" ||
        $password === "" || $confirm_password === "" ||
        $age === "" || $gender === "" || $phone_number === ""
    ) {
        $message = "Please fill in all fields.";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "error";

    } elseif (!ctype_digit($age) || (int)$age < 1 || (int)$age > 120) {
        $message = "Please enter a valid age between 1 and 120.";
        $message_type = "error";

    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $message = "Please select a valid gender.";
        $message_type = "error";

    } elseif (strlen($password) < 8) {
        $message = "Your password must contain at least 8 characters.";
        $message_type = "error";

    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $message_type = "error";

    } else {

        // Check whether the email is already registered.
        $check_sql = "SELECT user_id FROM users WHERE email = ? LIMIT 1";
        $check_stmt = mysqli_prepare($conn, $check_sql);

        if (!$check_stmt) {
            $message = "Unable to process registration. Please try again.";
            $message_type = "error";

        } else {

            mysqli_stmt_bind_param($check_stmt, "s", $email);
            mysqli_stmt_execute($check_stmt);
            $check_result = mysqli_stmt_get_result($check_stmt);
            $existing_user = mysqli_fetch_assoc($check_result);
            mysqli_stmt_close($check_stmt);

            if ($existing_user) {

                $message = "This email address is already registered.";
                $message_type = "error";

            } else {

                // Securely hash the password.
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Start a transaction so both records are saved together.
                mysqli_begin_transaction($conn);

                try {

                    // Create the patient account.
                    $user_sql = "INSERT INTO users
                                 (full_name, email, password, role)
                                 VALUES (?, ?, ?, 'patient')";

                    $user_stmt = mysqli_prepare($conn, $user_sql);

                    if (!$user_stmt) {
                        throw new Exception("Could not prepare user registration.");
                    }

                    mysqli_stmt_bind_param(
                        $user_stmt,
                        "sss",
                        $full_name,
                        $email,
                        $hashed_password
                    );

                    if (!mysqli_stmt_execute($user_stmt)) {
                        throw new Exception("Could not create patient account.");
                    }

                    $user_id = mysqli_insert_id($conn);
                    mysqli_stmt_close($user_stmt);

                    // Save the patient's additional details.
                    $details_sql = "INSERT INTO patient_details
                                    (user_id, age, gender, phone_number)
                                    VALUES (?, ?, ?, ?)";

                    $details_stmt = mysqli_prepare($conn, $details_sql);

                    if (!$details_stmt) {
                        throw new Exception("Could not prepare patient details.");
                    }

                    $age_value = (int)$age;

                    mysqli_stmt_bind_param(
                        $details_stmt,
                        "iiss",
                        $user_id,
                        $age_value,
                        $gender,
                        $phone_number
                    );

                    if (!mysqli_stmt_execute($details_stmt)) {
                        throw new Exception("Could not save patient details.");
                    }

                    mysqli_stmt_close($details_stmt);

                    mysqli_commit($conn);

                    $message = "Registration successful! You can now log in.";
                    $message_type = "success";

                    // Clear the form after successful registration.
                    $full_name = "";
                    $email = "";
                    $age = "";
                    $gender = "";
                    $phone_number = "";

                } catch (Exception $e) {

                    mysqli_rollback($conn);

                    error_log("Patient registration error: " . $e->getMessage());

                    $message = "Registration could not be completed. Please try again.";
                    $message_type = "error";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Registration | Live Symptom Queue</title>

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
            min-height: 100vh;
            padding: 35px 20px;
            background: linear-gradient(135deg, #eef5fb, #f7f9fc);
            color: #263238;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-container {
            width: 100%;
            max-width: 850px;
            background: white;
            display: flex;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(31, 78, 121, 0.14);
        }

        .info-section {
            width: 35%;
            padding: 45px 30px;
            background: linear-gradient(145deg, #173c61, #1f4e79, #286090);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .info-section i {
            font-size: 50px;
            margin-bottom: 25px;
        }

        .info-section h1 {
            font-size: 25px;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .info-section p {
            color: #e4edf5;
            line-height: 1.7;
            font-size: 14px;
        }

        .form-section {
            width: 65%;
            padding: 40px;
        }

        h2 {
            color: #1f4e79;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .description {
            color: #718096;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 17px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
            color: #34495e;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce4ec;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus {
            border-color: #286090;
            box-shadow: 0 0 0 3px rgba(40, 96, 144, 0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 42px;
        }

        .password-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #718096;
            cursor: pointer;
        }

        .register-button {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            border: none;
            border-radius: 8px;
            background: #1f4e79;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .register-button:hover {
            background: #173c61;
        }

        .message {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 7px;
            font-size: 14px;
            line-height: 1.5;
        }

        .error {
            background: #fdeaea;
            color: #b42318;
        }

        .success {
            background: #e8f7ed;
            color: #18733c;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #718096;
        }

        a {
            color: #1f4e79;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 700px) {
            .register-container {
                flex-direction: column;
            }

            .info-section, .form-section {
                width: 100%;
            }

            .info-section {
                padding: 30px;
            }

            .form-section {
                padding: 30px 22px;
            }
        }

        @media (max-width: 450px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="info-section">

        <i class="fa-solid fa-hospital-user"></i>

        <h1>Create Your Patient Account</h1>

        <p>
            Register to report your symptoms, monitor your queue
            position and receive updates through the Live Symptom
            Patient Priority Queue System.
        </p>

    </div>

    <div class="form-section">

        <h2>Patient Registration</h2>

        <p class="description">
            Fill in your details to create an account.
        </p>

        <?php if ($message !== "") { ?>
            <div class="message <?php echo htmlspecialchars($message_type); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" action="register.php">

            <div class="form-grid">

                <div class="form-group full-width">
                    <label for="full_name">Full Name</label>
                    <input type="text"
                           name="full_name"
                           id="full_name"
                           maxlength="100"
                           placeholder="Enter your full name"
                           value="<?php echo htmlspecialchars($full_name); ?>"
                           required>
                </div>

                <div class="form-group full-width">
                    <label for="email">Email Address</label>
                    <input type="email"
                           name="email"
                           id="email"
                           maxlength="100"
                           placeholder="Enter your email address"
                           value="<?php echo htmlspecialchars($email); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="age">Age</label>
                    <input type="number"
                           name="age"
                           id="age"
                           min="1"
                           max="120"
                           placeholder="Enter your age"
                           value="<?php echo htmlspecialchars($age); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select name="gender" id="gender" required>
                        <option value="">Select gender</option>
                        <option value="Male" <?php echo $gender === "Male" ? "selected" : ""; ?>>Male</option>
                        <option value="Female" <?php echo $gender === "Female" ? "selected" : ""; ?>>Female</option>
                        <option value="Other" <?php echo $gender === "Other" ? "selected" : ""; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="phone_number">Phone Number</label>
                    <input type="tel"
                           name="phone_number"
                           id="phone_number"
                           maxlength="20"
                           placeholder="Enter your phone number"
                           value="<?php echo htmlspecialchars($phone_number); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password"
                               name="password"
                               id="password"
                               minlength="8"
                               placeholder="At least 8 characters"
                               required>
                        <i class="fa-solid fa-eye password-toggle"
                           onclick="togglePassword('password', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="password-wrapper">
                        <input type="password"
                               name="confirm_password"
                               id="confirm_password"
                               minlength="8"
                               placeholder="Confirm your password"
                               required>
                        <i class="fa-solid fa-eye password-toggle"
                           onclick="togglePassword('confirm_password', this)"></i>
                    </div>
                </div>

            </div>

            <button type="submit" class="register-button">
                <i class="fa-solid fa-user-plus"></i>
                Create Account
            </button>

        </form>

        <div class="login-link">
            Already have an account?
            <a href="login.php">Login here</a>
        </div>

    </div>

</div>

<script>
function togglePassword(fieldId, icon) {
    const field = document.getElementById(fieldId);

    if (field.type === "password") {
        field.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        field.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

</body>
</html>
