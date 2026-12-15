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

$sql_patient = "SELECT patient_id, age, gender
                FROM patients
                WHERE user_id = '$user_id'";

$result_patient = mysqli_query($conn, $sql_patient);

if (!$result_patient || mysqli_num_rows($result_patient) == 0) {
    die("Patient details not found. Please complete your patient details first.");
}

$patient = mysqli_fetch_assoc($result_patient);

$patient_id = $patient["patient_id"];


/* =========================
   GET SYMPTOMS
========================= */

$sql = "SELECT symptom_name, severity
        FROM symptoms
        WHERE patient_id = '$patient_id'";

$result = mysqli_query($conn, $sql);

$total_score = 0;
$symptom_count = 0;

while ($row = mysqli_fetch_assoc($result)) {

    $total_score += (int)$row["severity"];
    $symptom_count++;

}


/* =========================
   DETERMINE PRIORITY
========================= */

if ($total_score >= 10) {

    $priority = "Critical";
    $priority_class = "critical";
    $priority_icon = "🚨";
    $priority_message = "Immediate medical attention may be required.";

} elseif ($total_score >= 7) {

    $priority = "High";
    $priority_class = "high";
    $priority_icon = "⚠️";
    $priority_message = "Your symptoms may require prompt medical attention.";

} elseif ($total_score >= 4) {

    $priority = "Medium";
    $priority_class = "medium";
    $priority_icon = "🟠";
    $priority_message = "Your symptoms require assessment by healthcare staff.";

} else {

    $priority = "Low";
    $priority_class = "low";
    $priority_icon = "🟢";
    $priority_message = "Your symptoms have been recorded for routine assessment.";

}


/* =========================
   SCORE PROGRESS
========================= */

$max_score = max($symptom_count * 5, 10);

$score_percentage = ($total_score / $max_score) * 100;

if ($score_percentage > 100) {
    $score_percentage = 100;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Urgency Assessment | Live Symptom Queue</title>


<!-- Font Awesome -->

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
   TOP NAVIGATION
========================= */

.topbar {

    background: #1f4e79;

    color: white;

    padding: 18px 40px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow: 0 3px 10px rgba(0,0,0,0.12);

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

    margin: 0;

}


.brand span {

    display: block;

    font-size: 12px;

    opacity: 0.8;

    margin-top: 3px;

}


.nav-links {

    display: flex;

    align-items: center;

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

    max-width: 1100px;

    margin: 35px auto;

}


/* =========================
   PAGE HEADER
========================= */

.page-header {

    margin-bottom: 25px;

}


.page-header h1 {

    color: #1f4e79;

    font-size: 30px;

    margin-bottom: 8px;

}


.page-header p {

    color: #6b7280;

    font-size: 15px;

}


/* =========================
   PATIENT INFO
========================= */

.patient-info {

    background: white;

    border-radius: 14px;

    padding: 18px 22px;

    margin-bottom: 25px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow: 0 4px 15px rgba(0,0,0,0.07);

}


.patient-details {

    display: flex;

    align-items: center;

    gap: 14px;

}


.patient-icon {

    width: 50px;

    height: 50px;

    border-radius: 50%;

    background: #eaf3fb;

    color: #1f4e79;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 21px;

}


.patient-details h3 {

    margin-bottom: 4px;

    color: #333;

}


.patient-details p {

    color: #777;

    font-size: 13px;

}


/* =========================
   ASSESSMENT CARD
========================= */

.assessment-card {

    background: white;

    border-radius: 18px;

    padding: 35px;

    box-shadow: 0 5px 20px rgba(0,0,0,0.08);

}


/* =========================
   ASSESSMENT HEADER
========================= */

.assessment-header {

    text-align: center;

    margin-bottom: 35px;

}


.assessment-icon {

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


.assessment-header h2 {

    color: #1f4e79;

    margin-bottom: 8px;

}


.assessment-header p {

    color: #777;

    font-size: 14px;

}


/* =========================
   RESULT GRID
========================= */

.result-grid {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 20px;

    margin-bottom: 25px;

}


.result-box {

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    padding: 28px;

    text-align: center;

    background: #fafcfe;

}


.result-box h3 {

    font-size: 13px;

    color: #777;

    letter-spacing: 0.5px;

    margin-bottom: 15px;

}


.score {

    font-size: 58px;

    font-weight: bold;

    color: #1f4e79;

}


.score-label {

    color: #777;

    font-size: 13px;

    margin-top: 5px;

}


/* =========================
   PRIORITY
========================= */

.priority-badge {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 12px 24px;

    border-radius: 30px;

    font-size: 21px;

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
   SCORE PROGRESS
========================= */

.progress-section {

    margin: 25px 0;

}


.progress-header {

    display: flex;

    justify-content: space-between;

    margin-bottom: 8px;

    font-size: 13px;

    color: #666;

}


.progress-bar {

    height: 10px;

    background: #e5e7eb;

    border-radius: 20px;

    overflow: hidden;

}


.progress-fill {

    height: 100%;

    width: <?php echo $score_percentage; ?>%;

    background: linear-gradient(
        90deg,
        #1f4e79,
        #00a8e8
    );

    border-radius: 20px;

}


/* =========================
   SUMMARY
========================= */

.summary-grid {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 18px;

    margin: 25px 0;

}


.summary-item {

    background: #f7f9fb;

    border-radius: 10px;

    padding: 18px;

}


.summary-item i {

    color: #1f4e79;

    margin-right: 8px;

}


.summary-item span {

    color: #777;

    font-size: 13px;

}


.summary-item strong {

    display: block;

    margin-top: 6px;

    color: #333;

}


/* =========================
   NOTICE
========================= */

.notice {

    background: #eef6ff;

    border-left: 5px solid #1f4e79;

    padding: 20px;

    border-radius: 8px;

    margin: 25px 0;

    line-height: 1.6;

}


.notice h3 {

    color: #1f4e79;

    margin-bottom: 7px;

    font-size: 16px;

}


.notice p {

    color: #555;

    font-size: 14px;

}


/* =========================
   ACTION BUTTONS
========================= */

.actions {

    display: flex;

    gap: 15px;

    margin-top: 30px;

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


.queue-button {

    background: #1f4e79;

    color: white;

}


.queue-button:hover {

    background: #163a5c;

    transform: translateY(-1px);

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
   FOOTER NOTE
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

    .assessment-card {

        padding: 22px;

    }

    .result-grid,

    .summary-grid {

        grid-template-columns: 1fr;

    }

    .patient-info {

        align-items: flex-start;

        gap: 15px;

        flex-direction: column;

    }

    .actions {

        flex-direction: column;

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
            <i class="fa-solid fa-house"></i> Dashboard
        </a>

        <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>

    </div>

</div>



<!-- =========================
     MAIN
========================= -->

<div class="container">


    <!-- Page Header -->

    <div class="page-header">

        <h1>Urgency Assessment</h1>

        <p>
            Review the urgency level calculated from your reported symptoms.
        </p>

    </div>



    <!-- Patient Information -->

    <div class="patient-info">

        <div class="patient-details">

            <div class="patient-icon">

                <i class="fa-solid fa-user"></i>

            </div>

            <div>

                <h3>
                    <?php echo htmlspecialchars($_SESSION["full_name"] ?? "Patient"); ?>
                </h3>

                <p>
                    Patient ID: #<?php echo $patient_id; ?>
                </p>

            </div>

        </div>


        <div>

            <strong>
                <?php echo $symptom_count; ?>
            </strong>

            <span style="color:#777;font-size:13px;">
                symptom<?php echo ($symptom_count == 1) ? "" : "s"; ?> assessed
            </span>

        </div>

    </div>



    <!-- Assessment Card -->

    <div class="assessment-card">


        <!-- Header -->

        <div class="assessment-header">

            <div class="assessment-icon">

                <i class="fa-solid fa-clipboard-check"></i>

            </div>

            <h2>Assessment Results</h2>

            <p>
                Your symptoms have been evaluated according to their reported severity.
            </p>

        </div>



        <!-- Results -->

        <div class="result-grid">


            <!-- Score -->

            <div class="result-box">

                <h3>TOTAL URGENCY SCORE</h3>

                <div class="score">

                    <?php echo $total_score; ?>

                </div>

                <div class="score-label">
                    Overall symptom severity
                </div>

            </div>



            <!-- Priority -->

            <div class="result-box">

                <h3>PRIORITY LEVEL</h3>

                <div>

                    <span class="priority-badge <?php echo $priority_class; ?>">

                        <span>
                            <?php echo $priority_icon; ?>
                        </span>

                        <?php echo $priority; ?>

                    </span>

                </div>

            </div>


        </div>



        <!-- Score Progress -->

        <div class="progress-section">

            <div class="progress-header">

                <span>Urgency level</span>

                <strong>
                    <?php echo $total_score; ?> points
                </strong>

            </div>

            <div class="progress-bar">

                <div class="progress-fill"></div>

            </div>

        </div>



        <!-- Summary -->

        <div class="summary-grid">


            <div class="summary-item">

                <span>
                    <i class="fa-solid fa-list"></i>
                    Symptoms assessed
                </span>

                <strong>
                    <?php echo $symptom_count; ?>
                </strong>

            </div>


            <div class="summary-item">

                <span>
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Assessment status
                </span>

                <strong>
                    <?php echo $priority; ?> Priority
                </strong>

            </div>


        </div>



        <!-- Priority Explanation -->

        <div class="notice">

            <h3>

                <i class="fa-solid fa-circle-info"></i>

                What does this mean?

            </h3>

            <p>

                <?php echo $priority_message; ?>

                Your urgency score is calculated from the severity
                of the symptoms you reported. The priority level
                helps healthcare staff organize the patient queue.

            </p>

        </div>



        <!-- Important Information -->

        <div class="notice">

            <h3>

                <i class="fa-solid fa-user-doctor"></i>

                Important

            </h3>

            <p>

                This score is an initial assessment only. Healthcare
                staff will review and verify your symptoms and may
                record your vital signs before making treatment
                decisions.

            </p>

        </div>



        <!-- Buttons -->

        <div class="actions">

            <a href="add_to_queue.php"
               class="button queue-button">

                <i class="fa-solid fa-list-check"></i>

                Add to Queue

            </a>


            <a href="dashboard.php"
               class="button back-button">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Dashboard

            </a>

        </div>


    </div>


    <div class="footer-note">

        Live Symptom Priority Queue System • Patient Assessment

    </div>


</div>


</body>

</html>