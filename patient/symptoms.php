
<?php
session_start();

/* =========================
   CHECK PATIENT LOGIN
========================= */

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "patient"
) {
    header("Location: login.php");
    exit();
}

include "../includes/db.php";

$user_id = (int) $_SESSION["user_id"];

$error = "";
$patient_id = 0;
$queue = null;
$has_queue = false;

$total_score = 0;
$priority = "";
$priority_class = "";
$priority_icon = "";

$queue_position = null;
$queue_message = "";


/* =========================
   GET PATIENT INFORMATION
========================= */

$stmt = mysqli_prepare(
    $conn,
    "SELECT patient_id FROM patients WHERE user_id = ? LIMIT 1"
);

if (!$stmt) {
    die("Database error: " . htmlspecialchars(mysqli_error($conn)));
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result_patient = mysqli_stmt_get_result($stmt);
$patient = mysqli_fetch_assoc($result_patient);

mysqli_stmt_close($stmt);

if (!$patient) {
    die("Patient details not found. Please complete your patient registration.");
}

$patient_id = (int) $patient["patient_id"];


/* =========================
   GET LATEST QUEUE ENTRY
========================= */

$stmt = mysqli_prepare(
    $conn,
    "SELECT queue_id, urgency_score, priority_level, status
     FROM queue
     WHERE patient_id = ?
     ORDER BY queue_id DESC
     LIMIT 1"
);

if (!$stmt) {
    die("Database error: " . htmlspecialchars(mysqli_error($conn)));
}

mysqli_stmt_bind_param($stmt, "i", $patient_id);
mysqli_stmt_execute($stmt);

$result_queue = mysqli_stmt_get_result($stmt);
$queue = mysqli_fetch_assoc($result_queue);

mysqli_stmt_close($stmt);


/* =========================
   CHECK EXISTING QUEUE
========================= */

if ($queue) {

    // Existing waiting, treated or other queue record.
    // Do not automatically create another entry.

    $has_queue = true;

    $total_score = (int) $queue["urgency_score"];
    $priority = $queue["priority_level"];

    if ($queue["status"] === "waiting") {

        $queue_message = "You are currently registered in the waiting queue.";

    } elseif ($queue["status"] === "treated") {

        $queue_message = "You have already received treatment. Your queue status is treated.";

    } else {

        $queue_message = "Your current queue status is " . $queue["status"] . ".";
    }

} else {

    /* =========================
       GET PATIENT SYMPTOMS
    ========================= */

    $stmt = mysqli_prepare(
        $conn,
        "SELECT severity FROM symptoms WHERE patient_id = ?"
    );

    if (!$stmt) {

        $error = mysqli_error($conn);

    } else {

        mysqli_stmt_bind_param($stmt, "i", $patient_id);
        mysqli_stmt_execute($stmt);

        $symptom_result = mysqli_stmt_get_result($stmt);

        $symptom_count = mysqli_num_rows($symptom_result);

        while ($row = mysqli_fetch_assoc($symptom_result)) {
            $total_score += (int) $row["severity"];
        }

        mysqli_stmt_close($stmt);


        if ($symptom_count === 0) {

            $error = "You have not reported any symptoms yet. Please report your symptoms first.";

        } else {

            /* =========================
               DETERMINE PRIORITY
            ========================= */

            if ($total_score >= 10) {

                $priority = "Critical";

            } elseif ($total_score >= 7) {

                $priority = "High";

            } elseif ($total_score >= 4) {

                $priority = "Medium";

            } else {

                $priority = "Low";
            }


            /* =========================
               ADD PATIENT TO QUEUE
            ========================= */

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO queue
                (patient_id, urgency_score, priority_level, status)
                VALUES (?, ?, ?, 'waiting')"
            );

            if (!$stmt) {

                $error = mysqli_error($conn);

            } else {

                mysqli_stmt_bind_param(
                    $stmt,
                    "iis",
                    $patient_id,
                    $total_score,
                    $priority
                );

                if (mysqli_stmt_execute($stmt)) {

                    $new_queue_id = mysqli_insert_id($conn);

                    $queue = [
                        "queue_id" => $new_queue_id,
                        "urgency_score" => $total_score,
                        "priority_level" => $priority,
                        "status" => "waiting"
                    ];

                    $has_queue = true;

                    $queue_message = "You have successfully joined the waiting queue.";

                } else {

                    $error = mysqli_error($conn);
                }

                mysqli_stmt_close($stmt);
            }
        }
    }
}


/* =========================
   SET PRIORITY DISPLAY
========================= */

if ($has_queue) {

    $total_score = (int) $queue["urgency_score"];
    $priority = $queue["priority_level"];

    switch (strtolower($priority)) {

        case "critical":
            $priority_class = "critical";
            $priority_icon = "🚨";
            break;

        case "high":
            $priority_class = "high";
            $priority_icon = "⚠️";
            break;

        case "medium":
            $priority_class = "medium";
            $priority_icon = "🟠";
            break;

        default:
            $priority_class = "low";
            $priority_icon = "🟢";
            break;
    }
}


/* =========================
   CALCULATE QUEUE POSITION
========================= */

if (
    $has_queue &&
    strtolower($queue["status"]) === "waiting"
) {

    $current_queue_id = (int) $queue["queue_id"];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT COUNT(*) AS position
         FROM queue
         WHERE status = 'waiting'
         AND queue_id <= ?"
    );

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $current_queue_id
        );

        mysqli_stmt_execute($stmt);

        $position_result = mysqli_stmt_get_result($stmt);
        $position_data = mysqli_fetch_assoc($position_result);

        $queue_position = (int) $position_data["position"];

        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Queue | Live Symptom Queue</title>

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

/* TOP BAR */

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

/* MAIN */

.container {
    width: 92%;
    max-width: 900px;
    margin: 40px auto;
}

.page-header {
    text-align: center;
    margin-bottom: 25px;
}

.page-header-icon {
    width: 75px;
    height: 75px;
    margin: 0 auto 15px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1f4e79, #00a8e8);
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

/* CARD */

.card {
    background: white;
    border-radius: 18px;
    padding: 38px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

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

.treated-icon {
    background: #dcfce7;
    color: #15803d;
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

/* RESULTS */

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

/* QUEUE POSITION */

.position-box {
    background: #eef6ff;
    border: 1px solid #c9e1f7;
    border-radius: 13px;
    padding: 25px;
    text-align: center;
    margin-bottom: 25px;
}

.position-box h3 {
    color: #1f4e79;
    font-size: 14px;
    margin-bottom: 10px;
}

.position-number {
    color: #1f4e79;
    font-size: 42px;
    font-weight: bold;
}

.position-box p {
    color: #666;
    font-size: 13px;
    margin-top: 5px;
}

/* NOTICE */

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

/* STATUS BOX */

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

.treated-box {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    margin-bottom: 25px;
}

.treated-box i {
    color: #15803d;
    font-size: 25px;
    margin-bottom: 8px;
}

.treated-box strong {
    color: #15803d;
}

/* ERROR */

.error-box {
    background: #fff1f2;
    border: 1px solid #fecdd3;
    color: #b91c1c;
    padding: 18px;
    border-radius: 10px;
    margin-bottom: 25px;
    line-height: 1.5;
}

/* BUTTONS */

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

.report-button {
    border: 1px solid #1f4e79;
    background: white;
    color: #1f4e79;
}

.report-button:hover {
    background: #eef6ff;
}

.logout-button {
    background: white;
    border: 1px solid #ddd;
    color: #555;
}

/* FOOTER */

.footer-note {
    text-align: center;
    margin-top: 22px;
    color: #888;
    font-size: 12px;
}

/* RESPONSIVE */

@media (max-width: 700px) {

    .topbar {
        padding: 15px 20px;
        flex-direction: column;
        gap: 15px;
    }

    .brand h2 {
        font-size: 17px;
    }

    .nav-links {
        gap: 12px;
        flex-wrap: wrap;
        justify-content: center;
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
}

</style>

</head>

<body>

<!-- TOP BAR -->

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

        <a href="report_symptoms.php">
            <i class="fa-solid fa-notes-medical"></i>
            Report Symptoms
        </a>

        <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>

    </div>

</div>


<!-- MAIN CONTENT -->

<div class="container">

    <div class="page-header">

        <div class="page-header-icon">
            <i class="fa-solid fa-list-check"></i>
        </div>

        <h1>Patient Queue Status</h1>

        <p>
            View your current queue registration and priority.
        </p>

    </div>


    <div class="card">

        <?php if ($error !== ""): ?>

            <!-- ERROR -->

            <div class="status-header">

                <div class="status-icon error-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <h2>Queue Information</h2>

                <p>We could not complete your queue request.</p>

            </div>

            <div class="error-box">
                <?php echo htmlspecialchars($error); ?>
            </div>

            <div class="buttons">

                <a href="report_symptoms.php"
                   class="button dashboard-button">
                    <i class="fa-solid fa-notes-medical"></i>
                    Report Symptoms
                </a>

                <a href="dashboard.php"
                   class="button report-button">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>

            </div>


        <?php elseif ($has_queue): ?>

            <!-- WAITING STATUS -->

            <?php if (strtolower($queue["status"]) === "waiting"): ?>

                <div class="status-header">

                    <div class="status-icon waiting-icon">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>

                    <h2>You Are in the Queue</h2>

                    <p>
                        <?php echo htmlspecialchars($queue_message); ?>
                    </p>

                </div>


            <!-- TREATED STATUS -->

            <?php elseif (strtolower($queue["status"]) === "treated"): ?>

                <div class="status-header">

                    <div class="status-icon treated-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <h2>You Have Been Treated</h2>

                    <p>
                        <?php echo htmlspecialchars($queue_message); ?>
                    </p>

                </div>


            <!-- OTHER STATUS -->

            <?php else: ?>

                <div class="status-header">

                    <div class="status-icon waiting-icon">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>

                    <h2>Your Queue Status</h2>

                    <p>
                        <?php echo htmlspecialchars($queue_message); ?>
                    </p>

                </div>

            <?php endif; ?>


            <!-- URGENCY SCORE AND PRIORITY -->

            <div class="results">

                <div class="result-box">

                    <h3>URGENCY SCORE</h3>

                    <div class="score">
                        <?php echo $total_score; ?>
                    </div>

                </div>

                <div class="result-box">

                    <h3>PRIORITY LEVEL</h3>

                    <span class="priority-badge <?php echo htmlspecialchars($priority_class); ?>">

                        <?php echo $priority_icon; ?>

                        <?php echo htmlspecialchars($priority); ?>

                    </span>

                </div>

            </div>


            <!-- WAITING PATIENT DETAILS -->

            <?php if (strtolower($queue["status"]) === "waiting"): ?>

                <div class="position-box">

                    <h3>
                        <i class="fa-solid fa-users"></i>
                        YOUR QUEUE POSITION
                    </h3>

                    <div class="position-number">
                        <?php
                        echo $queue_position !== null
                            ? $queue_position
                            : "N/A";
                        ?>
                    </div>

                    <p>
                        Position among patients currently waiting.
                    </p>

                </div>

                <div class="waiting-box">

                    <i class="fa-solid fa-circle-check"></i>

                    <p>
                        Your queue status:
                        <strong>WAITING</strong>
                    </p>

                </div>


            <!-- TREATED PATIENT DETAILS -->

            <?php elseif (strtolower($queue["status"]) === "treated"): ?>

                <div class="treated-box">

                    <i class="fa-solid fa-check-circle"></i>

                    <p>
                        Your queue status:
                        <strong>TREATED</strong>
                    </p>

                    <p style="margin-top: 8px; color: #555;">
                        You have been attended to by healthcare staff.
                    </p>

                </div>

            <?php endif; ?>


            <!-- INFORMATION -->

            <div class="notice">

                <h3>
                    <i class="fa-solid fa-circle-info"></i>
                    Important Information
                </h3>

                <p>
                    Your priority is calculated using the symptom
                    severity scores recorded in the system.
                    Healthcare staff should assess your condition
                    and make clinical decisions independently.
                </p>

            </div>


            <!-- BUTTONS -->

            <div class="buttons">

                <a href="dashboard.php"
                   class="button dashboard-button">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>

                <a href="report_symptoms.php"
                   class="button report-button">
                    <i class="fa-solid fa-notes-medical"></i>
                    Report Symptoms
                </a>

            </div>


        <?php else: ?>

            <!-- NO QUEUE RECORD -->

            <div class="status-header">

                <div class="status-icon error-icon">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>

                <h2>No Queue Record</h2>

                <p>
                    You do not currently have a queue registration.
                </p>

            </div>

            <div class="buttons">

                <a href="report_symptoms.php"
                   class="button dashboard-button">
                    <i class="fa-solid fa-notes-medical"></i>
                    Report Symptoms
                </a>

                <a href="dashboard.php"
                   class="button report-button">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>

            </div>

        <?php endif; ?>

    </div>


    <div class="footer-note">
        Live Symptom Priority Queue System • Patient Portal
    </div>

</div>

</body>
</html>
