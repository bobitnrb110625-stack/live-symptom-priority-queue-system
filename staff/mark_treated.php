<?php

session_start();
include "../includes/db.php";

/* -----------------------------------
   STAFF ACCESS PROTECTION
----------------------------------- */
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "nurse") {
    header("Location: login.php");
    exit();
}

/* -----------------------------------
   GET PATIENT ID
----------------------------------- */
$patient_id = isset($_GET["patient_id"])
    ? intval($_GET["patient_id"])
    : 0;

$message = "";
$message_type = "error";
$patient_name = "Patient";

/* -----------------------------------
   CHECK PATIENT
----------------------------------- */
if ($patient_id > 0) {

    $patient_sql = "SELECT users.full_name
                    FROM patients
                    JOIN users
                    ON patients.user_id = users.user_id
                    WHERE patients.patient_id = '$patient_id'
                    LIMIT 1";

    $patient_result = mysqli_query($conn, $patient_sql);

    if ($patient_result && mysqli_num_rows($patient_result) == 1) {

        $patient = mysqli_fetch_assoc($patient_result);
        $patient_name = $patient["full_name"];

        /* -----------------------------------
           MARK WAITING RECORD AS TREATED
        ----------------------------------- */

        $sql = "UPDATE queue
                SET status = 'treated'
                WHERE patient_id = '$patient_id'
                AND status = 'waiting'";

        if (mysqli_query($conn, $sql)) {

            if (mysqli_affected_rows($conn) > 0) {

                $message = "Patient has been successfully marked as treated.";
                $message_type = "success";

            } else {

                $message = "This patient has no waiting queue record.";
                $message_type = "warning";
            }

        } else {

            $message = "Unable to update patient status: " . mysqli_error($conn);
            $message_type = "error";
        }

    } else {

        $message = "Patient could not be found.";
        $message_type = "error";
    }

} else {

    $message = "Invalid patient ID.";
    $message_type = "error";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Treatment Status</title>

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
            background: #f4f8fc;
            min-height: 100vh;
            color: #173c61;
        }

        /* -----------------------------------
           HEADER
        ----------------------------------- */

        .header {
            background: linear-gradient(
                135deg,
                #173c61,
                #1f4e79,
                #1976d2
            );

            color: white;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;

            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: rgba(255,255,255,0.15);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 21px;
        }

        .brand h2 {
            font-size: 19px;
            margin-bottom: 3px;
        }

        .brand span {
            font-size: 12px;
            opacity: 0.8;
        }

        .staff-badge {
            display: flex;
            align-items: center;
            gap: 8px;

            background: rgba(255,255,255,0.12);
            padding: 9px 15px;
            border-radius: 25px;

            font-size: 13px;
        }

        /* -----------------------------------
           MAIN
        ----------------------------------- */

        .container {
            width: 92%;
            max-width: 850px;
            margin: 55px auto;
        }

        .status-card {
            background: white;
            border-radius: 22px;
            padding: 45px 40px;

            text-align: center;

            box-shadow: 0 12px 35px rgba(31,78,121,0.10);
            border: 1px solid #e2ebf2;
        }

        /* -----------------------------------
           STATUS ICON
        ----------------------------------- */

        .status-icon {
            width: 95px;
            height: 95px;

            margin: 0 auto 25px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 40px;
        }

        .success-icon {
            background: #e8f8ef;
            color: #159447;
        }

        .warning-icon {
            background: #fff6df;
            color: #d99000;
        }

        .error-icon {
            background: #fdeaea;
            color: #d93025;
        }

        /* -----------------------------------
           TEXT
        ----------------------------------- */

        .status-card h1 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #173c61;
        }

        .patient-name {
            color: #1976d2;
            font-weight: bold;
        }

        .message {
            max-width: 600px;
            margin: 0 auto 30px;

            color: #64748b;
            font-size: 15px;
            line-height: 1.7;
        }

        /* -----------------------------------
           SUCCESS DETAILS
        ----------------------------------- */

        .success-box {
            background: #f0faf4;
            border: 1px solid #ccebd8;

            padding: 18px;
            border-radius: 14px;

            margin: 25px auto;

            max-width: 600px;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;

            color: #176b3a;
            font-size: 14px;
        }

        .success-box i {
            font-size: 20px;
        }

        /* -----------------------------------
           BUTTONS
        ----------------------------------- */

        .actions {
            display: flex;
            justify-content: center;
            gap: 12px;

            flex-wrap: wrap;

            margin-top: 30px;
        }

        .btn {
            text-decoration: none;
            border: none;

            padding: 13px 22px;

            border-radius: 10px;

            font-size: 14px;
            font-weight: bold;

            display: inline-flex;
            align-items: center;
            gap: 9px;

            cursor: pointer;

            transition: 0.25s;
        }

        .btn-primary {
            background: #1976d2;
            color: white;
        }

        .btn-primary:hover {
            background: #155fa8;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #eef5fb;
            color: #1f4e79;
        }

        .btn-secondary:hover {
            background: #dcecf9;
            transform: translateY(-2px);
        }

        /* -----------------------------------
           INFORMATION
        ----------------------------------- */

        .info-section {
            margin-top: 35px;

            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .info-card {
            background: white;
            border: 1px solid #e2ebf2;
            border-radius: 14px;
            padding: 20px 15px;

            text-align: center;
        }

        .info-card i {
            color: #1976d2;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .info-card h3 {
            font-size: 13px;
            margin-bottom: 5px;
            color: #173c61;
        }

        .info-card p {
            font-size: 12px;
            color: #718096;
        }

        /* -----------------------------------
           FOOTER
        ----------------------------------- */

        .footer {
            text-align: center;
            color: #8a9aad;
            font-size: 12px;

            margin-top: 40px;
            padding-bottom: 25px;
        }

        /* -----------------------------------
           MOBILE
        ----------------------------------- */

        @media (max-width: 700px) {

            .header {
                padding: 15px 5%;
            }

            .brand h2 {
                font-size: 16px;
            }

            .staff-badge {
                display: none;
            }

            .container {
                width: 94%;
                margin: 30px auto;
            }

            .status-card {
                padding: 35px 20px;
            }

            .status-card h1 {
                font-size: 23px;
            }

            .info-section {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

    </style>

</head>

<body>

<!-- HEADER -->

<header class="header">

    <div class="brand">

        <div class="brand-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>

        <div>
            <h2>Live Symptom Queue</h2>
            <span>Staff Treatment Management</span>
        </div>

    </div>

    <div class="staff-badge">

        <i class="fa-solid fa-user-nurse"></i>

        Staff Portal

    </div>

</header>


<!-- MAIN -->

<main class="container">

    <div class="status-card">

        <?php if ($message_type == "success"): ?>

            <div class="status-icon success-icon">
                <i class="fa-solid fa-check"></i>
            </div>

            <h1>Patient Treated</h1>

            <p class="message">

                <span class="patient-name">
                    <?php echo htmlspecialchars($patient_name); ?>
                </span>

                has been successfully marked as treated.

            </p>

            <div class="success-box">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    The patient's queue status has been updated from
                    <strong>Waiting</strong> to
                    <strong>Treated</strong>.
                </span>

            </div>

        <?php elseif ($message_type == "warning"): ?>

            <div class="status-icon warning-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <h1>No Waiting Record</h1>

            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php else: ?>

            <div class="status-icon error-icon">
                <i class="fa-solid fa-xmark"></i>
            </div>

            <h1>Unable to Update</h1>

            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php endif; ?>


        <!-- ACTION BUTTONS -->

        <div class="actions">

            <a href="dashboard.php" class="btn btn-primary">

                <i class="fa-solid fa-chart-line"></i>

                Back to Dashboard

            </a>


            <?php if ($patient_id > 0): ?>

                <a
                    href="patient_details.php?patient_id=<?php echo $patient_id; ?>"
                    class="btn btn-secondary"
                >

                    <i class="fa-solid fa-user"></i>

                    Patient Details

                </a>

            <?php endif; ?>

        </div>

    </div>


    <!-- INFORMATION CARDS -->

    <div class="info-section">

        <div class="info-card">

            <i class="fa-solid fa-list-check"></i>

            <h3>Queue Updated</h3>

            <p>
                Patient status is now treated.
            </p>

        </div>


        <div class="info-card">

            <i class="fa-solid fa-user-doctor"></i>

            <h3>Staff Action</h3>

            <p>
                Treatment has been recorded.
            </p>

        </div>


        <div class="info-card">

            <i class="fa-solid fa-clock-rotate-left"></i>

            <h3>History Preserved</h3>

            <p>
                Queue history remains available.
            </p>

        </div>

    </div>


    <div class="footer">

        Live-Symptom Patient Priority Queue System
        <br>
        Staff Treatment Management

    </div>

</main>

</body>

</html>