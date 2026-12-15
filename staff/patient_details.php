<?php

include "../includes/db.php";

// Get patient ID from URL
$patient_id = isset($_GET["patient_id"]) ? intval($_GET["patient_id"]) : 0;

// Get patient information
$sql = "SELECT
            patients.patient_id,
            patients.age,
            patients.gender,
            patients.contact,
            users.full_name,
            users.email
        FROM patients
        JOIN users
            ON patients.user_id = users.user_id
        WHERE patients.patient_id = '$patient_id'
        LIMIT 1";

$result = mysqli_query($conn, $sql);
$patient = mysqli_fetch_assoc($result);

// If patient does not exist
if (!$patient) {
    die("Patient not found.");
}

// Get latest vitals
$vital_sql = "SELECT
                  temperature,
                  blood_pressure,
                  heart_rate,
                  oxygen_level,
                  recorded_at
              FROM vitals
              WHERE patient_id = '$patient_id'
              ORDER BY recorded_at DESC
              LIMIT 1";

$vital_result = mysqli_query($conn, $vital_sql);
$vitals = mysqli_fetch_assoc($vital_result);

// Get current queue information
$queue_sql = "SELECT
                  urgency_score,
                  priority_level,
                  status,
                  queue_time
              FROM queue
              WHERE patient_id = '$patient_id'
              ORDER BY queue_time DESC
              LIMIT 1";

$queue_result = mysqli_query($conn, $queue_sql);
$queue = mysqli_fetch_assoc($queue_result);

// Get symptoms
$symptom_sql = "SELECT
                    symptoms.symptom_id,
                    symptoms.symptom_name,
                    symptoms.severity,
                    symptoms.urgency_score,
                    MAX(symptom_verification.verified) AS verified
                FROM symptoms
                LEFT JOIN symptom_verification
                    ON symptoms.symptom_id = symptom_verification.symptom_id
                WHERE symptoms.patient_id = '$patient_id'
                GROUP BY
                    symptoms.symptom_id,
                    symptoms.symptom_name,
                    symptoms.severity,
                    symptoms.urgency_score
                ORDER BY symptoms.symptom_id DESC";

$symptom_result = mysqli_query($conn, $symptom_sql);

// Priority class
$priority_class = "";

if ($queue) {
    if ($queue["priority_level"] == "Critical") {
        $priority_class = "critical";
    } elseif ($queue["priority_level"] == "High") {
        $priority_class = "high";
    } elseif ($queue["priority_level"] == "Medium") {
        $priority_class = "medium";
    } else {
        $priority_class = "low";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Details | Staff Portal</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f8fc;
            color: #263238;
        }

        /* =========================
           HEADER
        ========================== */

        .header {
            background: linear-gradient(
                135deg,
                #173c61,
                #1f4e79,
                #1976d2
            );

            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;

            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-icon {
            width: 55px;
            height: 55px;
            border-radius: 15px;

            background: rgba(255,255,255,0.15);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 25px;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 4px;
        }

        .header p {
            font-size: 13px;
            opacity: 0.85;
        }

        .staff-badge {
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 10px 16px;
            border-radius: 30px;

            font-size: 13px;
        }

        /* =========================
           CONTAINER
        ========================== */

        .container {
            max-width: 1250px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* =========================
           PAGE TITLE
        ========================== */

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        .page-heading h2 {
            color: #173c61;
            font-size: 25px;
        }

        .page-heading p {
            color: #718096;
            margin-top: 5px;
            font-size: 14px;
        }

        .patient-id {
            background: #eaf4ff;
            color: #1976d2;
            padding: 10px 15px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 13px;
        }

        /* =========================
           CARDS
        ========================== */

        .section {
            background: white;
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 22px;

            box-shadow: 0 5px 20px rgba(31,78,121,0.08);

            border: 1px solid #e4edf5;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;

            margin-bottom: 22px;
            padding-bottom: 15px;

            border-bottom: 1px solid #e5edf3;
        }

        .section-icon {
            width: 42px;
            height: 42px;

            background: #eaf4ff;
            color: #1976d2;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .section-header h2 {
            color: #173c61;
            font-size: 19px;
        }

        .section-header p {
            color: #8492a0;
            font-size: 12px;
            margin-top: 3px;
        }

        /* =========================
           PATIENT INFORMATION
        ========================== */

        .patient-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .info-box {
            background: #f8fbfe;
            border: 1px solid #e3edf5;
            border-radius: 14px;
            padding: 18px;

            transition: 0.2s;
        }

        .info-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(31,78,121,0.08);
        }

        .info-label {
            color: #8492a0;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;

            margin-bottom: 7px;
        }

        .info-value {
            color: #173c61;
            font-size: 16px;
            font-weight: 700;

            word-break: break-word;
        }

        .info-icon {
            color: #1976d2;
            margin-right: 6px;
        }

        /* =========================
           QUEUE STATUS
        ========================== */

        .queue-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .queue-card {
            background: #f8fbfe;
            border: 1px solid #e3edf5;
            border-radius: 14px;
            padding: 18px;
            text-align: center;
        }

        .queue-card i {
            color: #1976d2;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .queue-card h4 {
            color: #718096;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .queue-card strong {
            font-size: 21px;
            color: #173c61;
        }

        .priority {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
        }

        .priority.critical {
            background: #ffe5e5;
            color: #c62828;
        }

        .priority.high {
            background: #fff0df;
            color: #e65100;
        }

        .priority.medium {
            background: #fff8d9;
            color: #8a6d00;
        }

        .priority.low {
            background: #e3f7e8;
            color: #267326;
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
        }

        .status.waiting {
            background: #eaf4ff;
            color: #1976d2;
        }

        .status.treated {
            background: #e3f7e8;
            color: #267326;
        }

        /* =========================
           SYMPTOMS TABLE
        ========================== */

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th {
            background: #173c61;
            color: white;
            padding: 14px;
            text-align: left;
            font-size: 13px;
        }

        th:first-child {
            border-radius: 10px 0 0 0;
        }

        th:last-child {
            border-radius: 0 10px 0 0;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf1f4;
            color: #465563;
            font-size: 14px;
        }

        tr:hover td {
            background: #f7fbff;
        }

        .severity {
            display: inline-block;
            background: #eaf4ff;
            color: #1976d2;

            padding: 6px 12px;
            border-radius: 20px;

            font-weight: bold;
        }

        .verified {
            color: #267326;
            font-weight: bold;
        }

        .verified i {
            margin-right: 5px;
        }

        .not-verified {
            color: #c62828;
            font-weight: bold;
        }

        .not-verified i {
            margin-right: 5px;
        }

        .empty-message {
            padding: 30px;
            text-align: center;
            color: #8492a0;
        }

        /* =========================
           VITAL SIGNS
        ========================== */

        .vitals {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .vital-box {
            position: relative;

            background: linear-gradient(
                145deg,
                #f8fbfe,
                #eef6fc
            );

            border: 1px solid #dceaf4;
            border-radius: 15px;

            padding: 22px 15px;
            text-align: center;
        }

        .vital-icon {
            width: 42px;
            height: 42px;

            margin: 0 auto 10px;

            border-radius: 12px;

            background: #e0f0ff;
            color: #1976d2;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .vital-box h3 {
            color: #718096;
            font-size: 12px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .vital-value {
            color: #173c61;
            font-size: 23px;
            font-weight: 800;
        }

        .recorded {
            margin-top: 18px;
            padding: 12px;

            background: #f7fafc;
            border-radius: 10px;

            text-align: center;

            color: #718096;
            font-size: 13px;
        }

        .recorded strong {
            color: #173c61;
        }

        .no-vitals {
            background: #fff8e1;
            border: 1px solid #f4e0a0;

            color: #8a6d1d;

            padding: 18px;
            border-radius: 12px;

            text-align: center;
        }

        .no-vitals i {
            margin-right: 7px;
        }

        /* =========================
           ACTIONS
        ========================== */

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .button {
            text-decoration: none;

            padding: 12px 18px;

            border-radius: 10px;

            font-weight: 600;
            font-size: 14px;

            display: inline-flex;
            align-items: center;
            gap: 8px;

            transition: 0.2s;
        }

        .primary-button {
            background: #1976d2;
            color: white;
        }

        .primary-button:hover {
            background: #125ca8;
            transform: translateY(-2px);
        }

        .secondary-button {
            background: #eaf4ff;
            color: #1976d2;
        }

        .secondary-button:hover {
            background: #d9ecff;
            transform: translateY(-2px);
        }

        .back-button {
            background: #edf1f4;
            color: #465563;
        }

        .back-button:hover {
            background: #dfe5e9;
        }

        /* =========================
           FOOTER
        ========================== */

        footer {
            text-align: center;
            padding: 25px;
            color: #8492a0;
            font-size: 13px;
        }

        footer strong {
            color: #1f4e79;
        }

        /* =========================
           RESPONSIVE
        ========================== */

        @media (max-width: 900px) {

            .patient-info {
                grid-template-columns: repeat(2, 1fr);
            }

            .vitals {
                grid-template-columns: repeat(2, 1fr);
            }

            .queue-summary {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 700px) {

            .header {
                padding: 18px 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .patient-info {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .button {
                justify-content: center;
            }

        }

        @media (max-width: 450px) {

            .container {
                padding: 0 12px;
            }

            .section {
                padding: 18px;
            }

            .vitals {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 21px;
            }

        }

    </style>

</head>

<body>


<!-- HEADER -->

<header class="header">

    <div class="header-left">

        <div class="header-icon">
            <i class="fa-solid fa-user-injured"></i>
        </div>

        <div>
            <h1>Patient Details</h1>
            <p>Live Symptom Patient Priority Queue System</p>
        </div>

    </div>

    <div class="staff-badge">
        <i class="fa-solid fa-user-nurse"></i>
        Staff Portal
    </div>

</header>


<div class="container">


    <!-- PAGE HEADING -->

    <div class="page-heading">

        <div>

            <h2>
                <i class="fa-solid fa-file-medical"></i>
                Patient Medical Overview
            </h2>

            <p>
                Review patient information, symptoms, priority and vital signs.
            </p>

        </div>

        <div class="patient-id">
            Patient ID #<?php echo $patient["patient_id"]; ?>
        </div>

    </div>


    <!-- PATIENT INFORMATION -->

    <div class="section">

        <div class="section-header">

            <div class="section-icon">
                <i class="fa-solid fa-user"></i>
            </div>

            <div>
                <h2>Patient Information</h2>
                <p>Basic patient registration details</p>
            </div>

        </div>


        <div class="patient-info">


            <div class="info-box">

                <div class="info-label">
                    <i class="fa-solid fa-user info-icon"></i>
                    Full Name
                </div>

                <div class="info-value">
                    <?php echo htmlspecialchars($patient["full_name"]); ?>
                </div>

            </div>


            <div class="info-box">

                <div class="info-label">
                    <i class="fa-solid fa-envelope info-icon"></i>
                    Email
                </div>

                <div class="info-value">
                    <?php echo htmlspecialchars($patient["email"]); ?>
                </div>

            </div>


            <div class="info-box">

                <div class="info-label">
                    <i class="fa-solid fa-cake-candles info-icon"></i>
                    Age
                </div>

                <div class="info-value">
                    <?php echo htmlspecialchars($patient["age"]); ?> years
                </div>

            </div>


            <div class="info-box">

                <div class="info-label">
                    <i class="fa-solid fa-venus-mars info-icon"></i>
                    Gender
                </div>

                <div class="info-value">
                    <?php echo htmlspecialchars($patient["gender"]); ?>
                </div>

            </div>


            <div class="info-box">

                <div class="info-label">
                    <i class="fa-solid fa-phone info-icon"></i>
                    Contact
                </div>

                <div class="info-value">
                    <?php echo htmlspecialchars($patient["contact"]); ?>
                </div>

            </div>


        </div>

    </div>


    <!-- QUEUE INFORMATION -->

    <div class="section">

        <div class="section-header">

            <div class="section-icon">
                <i class="fa-solid fa-list-ol"></i>
            </div>

            <div>
                <h2>Queue Status</h2>
                <p>Current patient priority information</p>
            </div>

        </div>


        <?php if ($queue) { ?>

            <div class="queue-summary">


                <div class="queue-card">

                    <i class="fa-solid fa-gauge-high"></i>

                    <h4>Urgency Score</h4>

                    <strong>
                        <?php echo $queue["urgency_score"]; ?>
                    </strong>

                </div>


                <div class="queue-card">

                    <i class="fa-solid fa-triangle-exclamation"></i>

                    <h4>Priority</h4>

                    <span class="priority <?php echo $priority_class; ?>">

                        <?php echo htmlspecialchars($queue["priority_level"]); ?>

                    </span>

                </div>


                <div class="queue-card">

                    <i class="fa-solid fa-heart-pulse"></i>

                    <h4>Status</h4>

                    <span class="status <?php echo strtolower($queue["status"]); ?>">

                        <?php echo ucfirst(htmlspecialchars($queue["status"])); ?>

                    </span>

                </div>


            </div>

        <?php } else { ?>

            <div class="no-vitals">

                <i class="fa-solid fa-circle-info"></i>

                This patient has not been added to the priority queue yet.

            </div>

        <?php } ?>


    </div>


    <!-- SYMPTOMS -->

    <div class="section">

        <div class="section-header">

            <div class="section-icon">
                <i class="fa-solid fa-notes-medical"></i>
            </div>

            <div>
                <h2>Reported Symptoms</h2>
                <p>Symptoms submitted by the patient</p>
            </div>

        </div>


        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>Symptom</th>

                        <th>Severity</th>

                        <th>Urgency Score</th>

                        <th>Verification Status</th>

                    </tr>

                </thead>


                <tbody>

                <?php

                if ($symptom_result && mysqli_num_rows($symptom_result) > 0) {

                    while ($symptom = mysqli_fetch_assoc($symptom_result)) {

                ?>

                    <tr>

                        <td>
                            <strong>
                                <?php echo htmlspecialchars($symptom["symptom_name"]); ?>
                            </strong>
                        </td>


                        <td>

                            <span class="severity">

                                <?php echo htmlspecialchars($symptom["severity"]); ?>/5

                            </span>

                        </td>


                        <td>

                            <?php
                            echo $symptom["urgency_score"] !== null
                                ? htmlspecialchars($symptom["urgency_score"])
                                : "—";
                            ?>

                        </td>


                        <td>

                            <?php

                            if ($symptom["verified"] == 1) {

                                echo '
                                <span class="verified">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Verified
                                </span>';

                            } else {

                                echo '
                                <span class="not-verified">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                    Not Verified
                                </span>';

                            }

                            ?>

                        </td>

                    </tr>

                <?php

                    }

                } else {

                ?>

                    <tr>

                        <td colspan="4" class="empty-message">

                            <i class="fa-solid fa-notes-medical"></i>

                            No symptoms have been reported yet.

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- VITAL SIGNS -->

    <div class="section">

        <div class="section-header">

            <div class="section-icon">
                <i class="fa-solid fa-heart-pulse"></i>
            </div>

            <div>
                <h2>Latest Vital Signs</h2>
                <p>Most recent recorded patient measurements</p>
            </div>

        </div>


        <?php if ($vitals) { ?>

            <div class="vitals">


                <div class="vital-box">

                    <div class="vital-icon">
                        <i class="fa-solid fa-temperature-half"></i>
                    </div>

                    <h3>Temperature</h3>

                    <div class="vital-value">

                        <?php echo htmlspecialchars($vitals["temperature"]); ?>

                        °C

                    </div>

                </div>


                <div class="vital-box">

                    <div class="vital-icon">
                        <i class="fa-solid fa-heart"></i>
                    </div>

                    <h3>Blood Pressure</h3>

                    <div class="vital-value">

                        <?php echo htmlspecialchars($vitals["blood_pressure"]); ?>

                    </div>

                </div>


                <div class="vital-box">

                    <div class="vital-icon">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>

                    <h3>Heart Rate</h3>

                    <div class="vital-value">

                        <?php echo htmlspecialchars($vitals["heart_rate"]); ?>

                        <small>bpm</small>

                    </div>

                </div>


                <div class="vital-box">

                    <div class="vital-icon">
                        <i class="fa-solid fa-lungs"></i>
                    </div>

                    <h3>Oxygen Level</h3>

                    <div class="vital-value">

                        <?php echo htmlspecialchars($vitals["oxygen_level"]); ?>%

                    </div>

                </div>


            </div>


            <div class="recorded">

                <i class="fa-regular fa-clock"></i>

                Recorded at:

                <strong>
                    <?php echo htmlspecialchars($vitals["recorded_at"]); ?>
                </strong>

            </div>


        <?php } else { ?>

            <div class="no-vitals">

                <i class="fa-solid fa-triangle-exclamation"></i>

                No vital signs have been recorded for this patient yet.

            </div>

        <?php } ?>


    </div>


    <!-- STAFF ACTIONS -->

    <div class="section">

        <div class="section-header">

            <div class="section-icon">
                <i class="fa-solid fa-user-nurse"></i>
            </div>

            <div>
                <h2>Staff Actions</h2>
                <p>Manage patient assessment and verification</p>
            </div>

        </div>


        <div class="actions">


            <a
                href="record_vitals.php?patient_id=<?php echo $patient_id; ?>"
                class="button primary-button"
            >

                <i class="fa-solid fa-heart-pulse"></i>

                Record Vital Signs

            </a>


            <a
                href="verify_symptoms.php?patient_id=<?php echo $patient_id; ?>"
                class="button secondary-button"
            >

                <i class="fa-solid fa-circle-check"></i>

                Verify Symptoms

            </a>


            <a
                href="dashboard.php"
                class="button back-button"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Back to Dashboard

            </a>


        </div>

    </div>


</div>


<footer>

    <strong>Live Symptom Patient Priority Queue System</strong>

    <br>

    Staff Patient Management Portal

</footer>


</body>

</html>