<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "patient") {
    header("Location: login.php");
    exit();
}

include "../includes/db.php";

$user_id = $_SESSION["user_id"];


/* =========================
   GET PATIENT INFORMATION
========================= */

$sql_patient = "SELECT patient_id
                FROM patients
                WHERE user_id = '$user_id'";

$result_patient = mysqli_query($conn, $sql_patient);

if (!$result_patient || mysqli_num_rows($result_patient) == 0) {
    die("Patient details not found. Please complete your patient details first.");
}

$patient = mysqli_fetch_assoc($result_patient);

$patient_id = $patient["patient_id"];


/* =========================
   DEFAULT VALUES
========================= */

$already_waiting = false;
$success = false;
$error = "";

$total_score = 0;
$priority = "";
$priority_class = "";
$priority_icon = "";


/* =========================
   CHECK EXISTING QUEUE ENTRY
========================= */

$check_sql = "SELECT queue_id
              FROM queue
              WHERE patient_id = '$patient_id'
              AND status = 'waiting'
              LIMIT 1";

$check_result = mysqli_query($conn, $check_sql);


if (!$check_result) {

    $error = mysqli_error($conn);

} elseif (mysqli_num_rows($check_result) > 0) {

    $already_waiting = true;

} else {


    /* =========================
       GET PATIENT SYMPTOMS
    ========================= */

    $sql = "SELECT severity
            FROM symptoms
            WHERE patient_id = '$patient_id'";

    $result = mysqli_query($conn, $sql);


    if (!$result) {

        $error = mysqli_error($conn);

    } else {


        /* =========================
           CALCULATE URGENCY SCORE
        ========================= */

        while ($row = mysqli_fetch_assoc($result)) {

            $total_score += (int)$row["severity"];

        }


        /* =========================
           DETERMINE PRIORITY
        ========================= */

        if ($total_score >= 10) {

            $priority = "Critical";
            $priority_class = "critical";
            $priority_icon = "🚨";

        } elseif ($total_score >= 7) {

            $priority = "High";
            $priority_class = "high";
            $priority_icon = "⚠️";

        } elseif ($total_score >= 4) {

            $priority = "Medium";
            $priority_class = "medium";
            $priority_icon = "🟠";

        } else {

            $priority = "Low";
            $priority_class = "low";
            $priority_icon = "🟢";

        }


        /* =========================
           DOUBLE CHECK
        ========================= */

        $double_check_sql = "SELECT queue_id
                             FROM queue
                             WHERE patient_id = '$patient_id'
                             AND status = 'waiting'
                             LIMIT 1";

        $double_check_result = mysqli_query($conn, $double_check_sql);


        if (!$double_check_result) {

            $error = mysqli_error($conn);

        } elseif (mysqli_num_rows($double_check_result) > 0) {

            $already_waiting = true;

        } else {


            /* =========================
               ADD TO QUEUE
            ========================= */

            $queue_sql = "INSERT INTO queue
                          (patient_id, urgency_score, priority_level, status)
                          VALUES
                          ('$patient_id', '$total_score', '$priority', 'waiting')";


            if (mysqli_query($conn, $queue_sql)) {

                $success = true;

            } else {

                $error = mysqli_error($conn);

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

<title>Queue Status | Live Symptom Queue</title>


<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}


body {

    font-family: Arial, sans-serif;

    background: #f4f6f8;

    color: #263238;

    min-height: 100vh;

}


/* =========================
   TOP BAR
========================= */

.topbar {

    background: #1f4e79;

    color: white;

    padding: 18px 40px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow: 0 3px 12px rgba(0,0,0,0.12);

}


.brand {

    display: flex;

    align-items: center;

    gap: 12px;

}


.brand-icon {

    font-size: 27px;

}


.brand h2 {

    font-size: 21px;

}


.brand span {

    display: block;

    font-size: 12px;

    opacity: 0.8;

    margin-top: 3px;

}


.nav-links {

    display: flex;

    gap: 20px;

}


.nav-links a {

    color: white;

    text-decoration: none;

    font-size: 14px;

    font-weight: bold;

}


.nav-links a:hover {

    opacity: 0.8;

}


/* =========================
   MAIN CONTAINER
========================= */

.container {

    width: 92%;

    max-width: 900px;

    margin: 40px auto;

}


/* =========================
   PAGE HEADER
========================= */

.page-header {

    text-align: center;

    margin-bottom: 25px;

}


.page-header-icon {

    width: 75px;

    height: 75px;

    margin: 0 auto 15px;

    border-radius: 50%;

    background: linear-gradient(
        135deg,
        #1f4e79,
        #00a8e8
    );

    color: white;

    display: flex;

    justify-content: center;

    align-items: center;

    font-size: 30px;

}


.page-header h1 {

    color: #1f4e79;

    font-size: 30px;

    margin-bottom: 8px;

}


.page-header p {

    color: #777;

    font-size: 14px;

}


/* =========================
   MAIN CARD
========================= */

.card {

    background: white;

    border-radius: 18px;

    padding: 38px;

    box-shadow: 0 5px 20px rgba(0,0,0,0.08);

}


/* =========================
   SUCCESS / WAITING HEADER
========================= */

.status-header {

    text-align: center;

    margin-bottom: 30px;

}


.status-icon {

    width: 85px;

    height: 85px;

    border-radius: 50%;

    margin: 0 auto 18px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 36px;

}


.success-icon {

    background: #dcfce7;

    color: #15803d;

}


.waiting-icon {

    background: #eaf3fb;

    color: #1f4e79;

}


.error-icon {

    background: #fee2e2;

    color: #b91c1c;

}


.status-header h2 {

    color: #1f4e79;

    margin-bottom: 10px;

    font-size: 25px;

}


.status-header p {

    color: #666;

    line-height: 1.6;

}


/* =========================
   RESULT GRID
========================= */

.results {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 20px;

    margin-bottom: 25px;

}


.result-box {

    background: #f8fafc;

    border: 1px solid #e2e8f0;

    border-radius: 13px;

    padding: 25px;

    text-align: center;

}


.result-box h3 {

    color: #777;

    font-size: 13px;

    margin-bottom: 12px;

    letter-spacing: 0.5px;

}


.score {

    font-size: 42px;

    font-weight: bold;

    color: #1f4e79;

}


.priority-badge {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 11px 22px;

    border-radius: 30px;

    font-size: 20px;

    font-weight: bold;

}


.critical {

    color: #b91c1c;

    background: #fee2e2;

}


.high {

    color: #c2410c;

    background: #ffedd5;

}


.medium {

    color: #b45309;

    background: #fef3c7;

}


.low {

    color: #15803d;

    background: #dcfce7;

}


/* =========================
   INFORMATION BOX
========================= */

.notice {

    background: #eef6ff;

    border-left: 5px solid #1f4e79;

    padding: 20px;

    border-radius: 9px;

    margin-bottom: 25px;

    line-height: 1.6;

}


.notice h3 {

    color: #1f4e79;

    font-size: 16px;

    margin-bottom: 7px;

}


.notice p {

    color: #555;

    font-size: 14px;

}


/* =========================
   ALREADY WAITING
========================= */

.waiting-box {

    background: #f8fafc;

    border: 1px solid #dbe5ee;

    border-radius: 12px;

    padding: 20px;

    text-align: center;

    margin-bottom: 25px;

}


.waiting-box i {

    color: #1f4e79;

    font-size: 22px;

    margin-bottom: 8px;

}


.waiting-box strong {

    color: #1f4e79;

}


/* =========================
   ERROR
========================= */

.error-box {

    background: #fff1f2;

    border: 1px solid #fecdd3;

    color: #b91c1c;

    padding: 18px;

    border-radius: 10px;

    margin-bottom: 25px;

    line-height: 1.5;

}


/* =========================
   BUTTONS
========================= */

.buttons {

    display: flex;

    gap: 15px;

    margin-top: 25px;

}


.button {

    flex: 1;

    padding: 14px 20px;

    border-radius: 9px;

    text-align: center;

    text-decoration: none;

    font-weight: bold;

    transition: 0.2s;

}


.dashboard-button {

    background: #1f4e79;

    color: white;

}


.dashboard-button:hover {

    background: #163a5c;

    transform: translateY(-1px);

}


.logout-button {

    border: 1px solid #1f4e79;

    background: white;

    color: #1f4e79;

}


.logout-button:hover {

    background: #eef6ff;

}


.back-button {

    border: 1px solid #1f4e79;

    color: #1f4e79;

    background: white;

}


.back-button:hover {

    background: #eef6ff;

}


/* =========================
   QUEUE FLOW
========================= */

.queue-flow {

    margin-top: 30px;

    padding-top: 25px;

    border-top: 1px solid #e5e7eb;

}


.queue-flow h3 {

    text-align: center;

    color: #1f4e79;

    margin-bottom: 20px;

    font-size: 16px;

}


.flow {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 8px;

}


.flow-item {

    flex: 1;

    text-align: center;

}


.flow-icon {

    width: 42px;

    height: 42px;

    margin: auto;

    border-radius: 50%;

    background: #eaf3fb;

    color: #1f4e79;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 8px;

}


.flow-item span {

    display: block;

    font-size: 11px;

    color: #666;

}


.arrow {

    color: #aab4bd;

}


/* =========================
   FOOTER
========================= */

.footer-note {

    text-align: center;

    margin-top: 22px;

    color: #888;

    font-size: 12px;

}


/* =========================
   RESPONSIVE
========================= */

@media (max-width: 700px) {

    .topbar {

        padding: 15px 20px;

    }

    .brand h2 {

        font-size: 17px;

    }

    .nav-links {

        gap: 10px;

    }

    .nav-links a {

        font-size: 12px;

    }

    .container {

        width: 94%;

        margin: 25px auto;

    }

    .card {

        padding: 23px;

    }

    .results {

        grid-template-columns: 1fr;

    }

    .buttons {

        flex-direction: column;

    }

    .flow {

        flex-direction: column;

    }

    .arrow {

        transform: rotate(90deg);

    }

}

</style>

</head>


<body>


<!-- =========================
     TOP BAR
========================= -->

<div class="topbar">

    <div class="brand">

        <div class="brand-icon">

            <i class="fa-solid fa-heart-pulse"></i>

        </div>

        <div>

            <h2>Live Symptom Queue</h2>

            <span>Patient Portal</span>

        </div>

    </div>


    <div class="nav-links">

        <a href="dashboard.php">

            <i class="fa-solid fa-house"></i>

            Dashboard

        </a>


        <a href="logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </div>

</div>



<!-- =========================
     MAIN
========================= -->

<div class="container">


    <!-- Page Header -->

    <div class="page-header">

        <div class="page-header-icon">

            <i class="fa-solid fa-list-check"></i>

        </div>

        <h1>Patient Queue Status</h1>

        <p>
            Your symptoms have been assessed and your queue status is shown below.
        </p>

    </div>



    <!-- CARD -->

    <div class="card">


        <?php if ($already_waiting) { ?>


            <!-- =========================
                 ALREADY WAITING
            ========================= -->

            <div class="status-header">

                <div class="status-icon waiting-icon">

                    <i class="fa-solid fa-hourglass-half"></i>

                </div>

                <h2>Already in the Queue</h2>

                <p>

                    You are already registered in the waiting queue.

                    Please remain available while healthcare staff
                    review your symptoms and attend to you.

                </p>

            </div>


            <div class="waiting-box">

                <i class="fa-solid fa-circle-check"></i>

                <p>

                    Your current queue status is:

                    <strong>WAITING</strong>

                </p>

            </div>


            <div class="notice">

                <h3>

                    <i class="fa-solid fa-circle-info"></i>

                    Why can't I add myself again?

                </h3>

                <p>

                    The system prevents duplicate queue entries.
                    This ensures that one patient does not appear
                    multiple times in the waiting queue.

                </p>

            </div>


            <div class="buttons">

                <a href="dashboard.php"
                   class="button dashboard-button">

                    <i class="fa-solid fa-gauge"></i>

                    Go to Dashboard

                </a>


                <a href="logout.php"
                   class="button logout-button">

                    <i class="fa-solid fa-right-from-bracket"></i>

                    Logout

                </a>

            </div>


        <?php } elseif ($success) { ?>


            <!-- =========================
                 SUCCESS
            ========================= -->

            <div class="status-header">

                <div class="status-icon success-icon">

                    <i class="fa-solid fa-check"></i>

                </div>

                <h2>Successfully Added to Queue</h2>

                <p>

                    Your symptoms have been assessed and you have
                    successfully joined the patient queue.

                </p>

            </div>


            <!-- Results -->

            <div class="results">


                <div class="result-box">

                    <h3>URGENCY SCORE</h3>

                    <div class="score">

                        <?php echo $total_score; ?>

                    </div>

                </div>


                <div class="result-box">

                    <h3>PRIORITY LEVEL</h3>

                    <span class="priority-badge <?php echo $priority_class; ?>">

                        <?php echo $priority_icon; ?>

                        <?php echo $priority; ?>

                    </span>

                </div>


            </div>


            <!-- Notice -->

            <div class="notice">

                <h3>

                    <i class="fa-solid fa-clock"></i>

                    What happens next?

                </h3>

                <p>

                    Your position in the queue is determined by
                    your priority level and urgency score.

                    Healthcare staff will review your symptoms,
                    verify the information and record vital signs
                    before treatment.

                </p>

            </div>


            <!-- Queue Flow -->

            <div class="queue-flow">

                <h3>Your Queue Process</h3>


                <div class="flow">


                    <div class="flow-item">

                        <div class="flow-icon">

                            <i class="fa-solid fa-user-plus"></i>

                        </div>

                        <span>Registered</span>

                    </div>


                    <div class="arrow">

                        <i class="fa-solid fa-chevron-right"></i>

                    </div>


                    <div class="flow-item">

                        <div class="flow-icon">

                            <i class="fa-solid fa-list-check"></i>

                        </div>

                        <span>In Queue</span>

                    </div>


                    <div class="arrow">

                        <i class="fa-solid fa-chevron-right"></i>

                    </div>


                    <div class="flow-item">

                        <div class="flow-icon">

                            <i class="fa-solid fa-user-doctor"></i>

                        </div>

                        <span>Verification</span>

                    </div>


                    <div class="arrow">

                        <i class="fa-solid fa-chevron-right"></i>

                    </div>


                    <div class="flow-item">

                        <div class="flow-icon">

                            <i class="fa-solid fa-hospital"></i>

                        </div>

                        <span>Treatment</span>

                    </div>


                </div>

            </div>


            <!-- Buttons -->

            <div class="buttons">

                <a href="dashboard.php"
                   class="button dashboard-button">

                    <i class="fa-solid fa-gauge"></i>

                    Go to Dashboard

                </a>


                <a href="logout.php"
                   class="button logout-button">

                    <i class="fa-solid fa-right-from-bracket"></i>

                    Logout

                </a>

            </div>


        <?php } else { ?>


            <!-- =========================
                 ERROR
            ========================= -->

            <div class="status-header">

                <div class="status-icon error-icon">

                    <i class="fa-solid fa-xmark"></i>

                </div>

                <h2>Unable to Add to Queue</h2>

                <p>

                    Something prevented your queue registration
                    from being completed.

                </p>

            </div>


            <div class="error-box">

                <strong>

                    <i class="fa-solid fa-triangle-exclamation"></i>

                    Error:

                </strong>

                <br>

                <?php echo htmlspecialchars($error); ?>

            </div>


            <div class="buttons">

                <a href="dashboard.php"
                   class="button dashboard-button">

                    <i class="fa-solid fa-arrow-left"></i>

                    Back to Dashboard

                </a>

            </div>


        <?php } ?>


    </div>


    <div class="footer-note">

        Live Symptom Priority Queue System • Patient Queue Management

    </div>


</div>


</body>

</html>