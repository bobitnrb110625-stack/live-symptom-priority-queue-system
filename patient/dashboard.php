<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);

session_start();

include "../includes/db.php";


/* =========================
   CHECK PATIENT LOGIN
   ========================= */

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] != "patient"
) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];


/* =========================
   GET PATIENT INFORMATION
   ========================= */

$sql = "SELECT * FROM patients WHERE user_id = '$user_id'";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database error: " . mysqli_error($conn));
}


/* =========================
   CREATE PATIENT RECORD
   IF IT DOES NOT EXIST
   ========================= */

if (mysqli_num_rows($result) == 0) {

    $create_patient = "
        INSERT INTO patients
        (user_id, age, gender, contact, registration_date)
        VALUES
        ('$user_id', 0, 'Not Specified', '', NOW())
    ";

    if (!mysqli_query($conn, $create_patient)) {
        die("Unable to create patient profile: " . mysqli_error($conn));
    }

    /* Get the newly created patient */

    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        die("Patient profile could not be created.");
    }
}

$patient = mysqli_fetch_assoc($result);

$patient_id = $patient["patient_id"];


/* =========================
   GET QUEUE INFORMATION
   ========================= */

$queue_sql = "SELECT *
              FROM queue
              WHERE patient_id = '$patient_id'
              ORDER BY queue_time DESC
              LIMIT 1";

$queue_result = mysqli_query($conn, $queue_sql);

$queue = null;

if ($queue_result && mysqli_num_rows($queue_result) > 0) {
    $queue = mysqli_fetch_assoc($queue_result);
}


/* =========================
   GET SYMPTOM COUNT
   ========================= */

$symptom_sql = "SELECT COUNT(*) AS total
                FROM symptoms
                WHERE patient_id = '$patient_id'";

$symptom_result = mysqli_query($conn, $symptom_sql);

$symptom_count = 0;

if ($symptom_result) {

    $symptom_data = mysqli_fetch_assoc($symptom_result);

    $symptom_count = $symptom_data["total"];
}


/* =========================
   GET LATEST VITALS
   ========================= */

$vitals_sql = "SELECT *
               FROM vitals
               WHERE patient_id = '$patient_id'
               ORDER BY recorded_at DESC
               LIMIT 1";

$vitals_result = mysqli_query($conn, $vitals_sql);

$vitals = null;

if ($vitals_result && mysqli_num_rows($vitals_result) > 0) {
    $vitals = mysqli_fetch_assoc($vitals_result);
}


/* =========================
   PRIORITY CLASS
   ========================= */

$priority_class = "normal";

if ($queue) {

    if ($queue["priority_level"] == "Critical") {

        $priority_class = "critical";

    } elseif ($queue["priority_level"] == "High") {

        $priority_class = "high";

    } elseif ($queue["priority_level"] == "Medium") {

        $priority_class = "medium";

    } elseif ($queue["priority_level"] == "Low") {

        $priority_class = "low";
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Patient Dashboard</title>


<!-- FONT AWESOME -->

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>


<style>

/* =========================
   RESET
   ========================= */

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}


body {

    font-family: Arial, sans-serif;

    background:
        linear-gradient(
            135deg,
            #eef5fb,
            #f7f9fc
        );

    color: #263238;

}


/* =========================
   LAYOUT
   ========================= */

.dashboard {

    display: flex;

    min-height: 100vh;

}


/* =========================
   SIDEBAR
   ========================= */

.sidebar {

    width: 250px;

    background:
        linear-gradient(
            180deg,
            #173c61,
            #1f4e79
        );

    color: white;

    position: fixed;

    left: 0;

    top: 0;

    bottom: 0;

    padding: 25px 18px;

    box-shadow:
        4px 0 20px
        rgba(23, 60, 97, 0.15);

}


.logo {

    display: flex;

    align-items: center;

    gap: 10px;

    padding: 10px;

    margin-bottom: 35px;

    font-size: 19px;

    font-weight: bold;

}


.logo i {

    font-size: 28px;

    color: #5ee7df;

}


.sidebar-title {

    font-size: 11px;

    color: #b9d3e8;

    letter-spacing: 1.5px;

    padding: 0 12px;

    margin-bottom: 10px;

}


.sidebar a {

    display: flex;

    align-items: center;

    gap: 12px;

    text-decoration: none;

    color: #eaf3fa;

    padding: 13px 14px;

    margin-bottom: 6px;

    border-radius: 9px;

    font-size: 14px;

    transition: 0.3s;

}


.sidebar a:hover,
.sidebar a.active {

    background: rgba(255,255,255,0.15);

    color: white;

    transform: translateX(2px);

}


.sidebar a i {

    width: 20px;

    text-align: center;

}


.sidebar .logout {

    margin-top: 30px;

    background: rgba(255,255,255,0.08);

}


.sidebar .logout:hover {

    background: #d32f2f;

    transform: none;

}


/* =========================
   MAIN CONTENT
   ========================= */

.main-content {

    margin-left: 250px;

    width: calc(100% - 250px);

}


/* =========================
   TOP BAR
   ========================= */

.topbar {

    background: rgba(255,255,255,0.96);

    padding: 20px 35px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    border-bottom: 1px solid #dfeaf2;

    box-shadow:
        0 2px 12px
        rgba(23,60,97,0.04);

}


.topbar h1 {

    font-size: 23px;

    color: #173c61;

}


.topbar p {

    margin-top: 4px;

    color: #777;

    font-size: 13px;

}


.patient-profile {

    display: flex;

    align-items: center;

    gap: 10px;

}


.profile-icon {

    width: 42px;

    height: 42px;

    border-radius: 50%;

    background: #e8f1f8;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #1976d2;

}


.profile-name {

    font-weight: bold;

    font-size: 14px;

    color: #173c61;

}


/* =========================
   CONTENT
   ========================= */

.content {

    padding: 30px 35px;

    max-width: 1400px;

}


/* =========================
   WELCOME CARD
   ========================= */

.welcome-card {

    background:
        linear-gradient(
            135deg,
            #173c61,
            #1f4e79,
            #286090
        );

    color: white;

    border-radius: 16px;

    padding: 30px;

    margin-bottom: 25px;

    position: relative;

    overflow: hidden;

    box-shadow:
        0 8px 25px
        rgba(23,60,97,0.16);

}


.welcome-card::after {

    content: "";

    position: absolute;

    width: 220px;

    height: 220px;

    border:
        1px solid
        rgba(255,255,255,0.15);

    border-radius: 50%;

    right: -70px;

    top: -80px;

}


.welcome-card::before {

    content: "";

    position: absolute;

    width: 120px;

    height: 120px;

    border:
        1px solid
        rgba(255,255,255,0.10);

    border-radius: 50%;

    right: 70px;

    bottom: -80px;

}


.welcome-card h2 {

    font-size: 25px;

    margin-bottom: 8px;

    position: relative;

    z-index: 1;

}


.welcome-card p {

    color: #dceaf4;

    font-size: 14px;

    max-width: 650px;

    line-height: 1.6;

    position: relative;

    z-index: 1;

}


/* =========================
   STAT CARDS
   ========================= */

.stats-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 18px;

    margin-bottom: 25px;

}


.stat-card {

    background: white;

    border-radius: 15px;

    padding: 20px;

    display: flex;

    align-items: center;

    gap: 15px;

    box-shadow:
        0 5px 18px
        rgba(23,60,97,0.06);

    border: 1px solid #e7eef4;

    transition: 0.3s;

}


.stat-card:hover {

    transform: translateY(-3px);

    box-shadow:
        0 10px 25px
        rgba(23,60,97,0.10);

}


.stat-icon {

    width: 50px;

    height: 50px;

    border-radius: 12px;

    background: #e8f1f8;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #1976d2;

    font-size: 20px;

}


.stat-card h3 {

    font-size: 20px;

    color: #173c61;

}


.stat-card p {

    color: #777;

    font-size: 12px;

    margin-top: 3px;

}


/* =========================
   MAIN GRID
   ========================= */

.main-grid {

    display: grid;

    grid-template-columns:
        1.3fr 0.7fr;

    gap: 22px;

}


/* =========================
   CARD
   ========================= */

.card {

    background: white;

    border-radius: 15px;

    padding: 25px;

    margin-bottom: 22px;

    box-shadow:
        0 5px 18px
        rgba(23,60,97,0.06);

    border: 1px solid #e7eef4;

}


.card-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 20px;

}


.card-header h2 {

    color: #173c61;

    font-size: 19px;

}


.card-header i {

    color: #1976d2;

    margin-right: 5px;

}


/* =========================
   QUEUE CARD
   ========================= */

.queue-card {

    border-top: 4px solid #1976d2;

}


.queue-details {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 15px;

}


.queue-item {

    background: #f5f9fc;

    padding: 16px;

    border-radius: 10px;

    border: 1px solid #e5eef5;

}


.queue-item span {

    display: block;

    color: #888;

    font-size: 12px;

    margin-bottom: 6px;

}


.queue-item strong {

    font-size: 18px;

    color: #263238;

}


/* =========================
   PRIORITY
   ========================= */

.priority {

    display: inline-block;

    padding: 6px 13px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;

}


.priority.critical {

    background: #ffebee;

    color: #c62828;

}


.priority.high {

    background: #fff3e0;

    color: #ef6c00;

}


.priority.medium {

    background: #fffde7;

    color: #8d7a00;

}


.priority.low {

    background: #e8f5e9;

    color: #2e7d32;

}


.priority.normal {

    background: #e8f1f8;

    color: #1976d2;

}


/* =========================
   STATUS
   ========================= */

.status-badge {

    display: inline-block;

    padding: 6px 13px;

    border-radius: 20px;

    background: #e8f5e9;

    color: #2e7d32;

    font-size: 12px;

    font-weight: bold;

}


/* =========================
   PATIENT DETAILS
   ========================= */

.details-list {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 15px;

}


.detail {

    padding: 15px;

    background: #f5f9fc;

    border-radius: 10px;

    border: 1px solid #e5eef5;

}


.detail span {

    display: block;

    font-size: 12px;

    color: #888;

    margin-bottom: 5px;

}


.detail strong {

    color: #263238;

}


/* =========================
   VITALS
   ========================= */

.vitals-grid {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 12px;

}


.vital {

    padding: 14px;

    background: #f5f9fc;

    border-radius: 10px;

    border: 1px solid #e5eef5;

}


.vital i {

    color: #1976d2;

    margin-right: 5px;

}


.vital span {

    display: block;

    color: #888;

    font-size: 11px;

    margin-bottom: 5px;

}


.vital strong {

    font-size: 15px;

    color: #263238;

}


/* =========================
   SERVICES
   ========================= */

.service-grid {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 12px;

}


.service-link {

    display: flex;

    align-items: center;

    gap: 10px;

    padding: 14px;

    border-radius: 10px;

    text-decoration: none;

    background: #eef5fb;

    color: #1f4e79;

    font-size: 13px;

    font-weight: bold;

    transition: 0.3s;

    border: 1px solid #e0ebf3;

}


.service-link:hover {

    background: #1976d2;

    color: white;

    transform: translateY(-2px);

    border-color: #1976d2;

}


.service-link i {

    font-size: 17px;

}


/* =========================
   HOW IT WORKS
   ========================= */

.benefit {

    background: #f5f9fc;

    border-left: 3px solid #1976d2;

    padding: 13px 15px;

    border-radius: 8px;

    margin-bottom: 10px;

}


.benefit p {

    color: #777;

    font-size: 13px;

    line-height: 1.6;

}


.benefit strong {

    color: #173c61;

}


/* =========================
   NO QUEUE
   ========================= */

.no-queue {

    text-align: center;

    padding: 25px;

    color: #777;

}


.no-queue i {

    font-size: 35px;

    color: #9db5c7;

    margin-bottom: 10px;

}


.no-queue p {

    font-size: 14px;

    line-height: 1.6;

}


/* =========================
   FOOTER
   ========================= */

.footer {

    padding: 20px 35px;

    color: #888;

    font-size: 12px;

    border-top: 1px solid #dfe8ef;

}


/* =========================
   RESPONSIVE
   ========================= */

@media (max-width: 1100px) {

    .stats-grid {

        grid-template-columns:
            repeat(2, 1fr);

    }

    .main-grid {

        grid-template-columns: 1fr;

    }

}


@media (max-width: 750px) {

    .sidebar {

        width: 70px;

        padding: 20px 10px;

    }

    .logo span,
    .sidebar-title,
    .sidebar a span {

        display: none;

    }

    .logo {

        justify-content: center;

    }

    .sidebar a {

        justify-content: center;

    }

    .main-content {

        margin-left: 70px;

        width: calc(100% - 70px);

    }

    .topbar {

        padding: 15px 20px;

    }

    .content {

        padding: 20px;

    }

    .stats-grid {

        grid-template-columns: 1fr;

    }

}


@media (max-width: 550px) {

    .topbar {

        align-items: flex-start;

    }

    .patient-profile {

        display: none;

    }

    .queue-details,
    .details-list,
    .vitals-grid,
    .service-grid {

        grid-template-columns: 1fr;

    }

    .welcome-card {

        padding: 22px;

    }

    .welcome-card h2 {

        font-size: 21px;

    }

}

</style>

</head>


<body>


<div class="dashboard">


<!-- =========================
     SIDEBAR
     ========================= -->

<aside class="sidebar">


    <div class="logo">

        <i class="fa-solid fa-stethoscope"></i>

        <span>
            Live Symptom Queue
        </span>

    </div>


    <div class="sidebar-title">

        PATIENT MENU

    </div>


    <a href="dashboard.php" class="active">

        <i class="fa-solid fa-gauge"></i>

        <span>
            Dashboard
        </span>

    </a>


    <a href="register.php">

        <i class="fa-solid fa-user"></i>

        <span>
            Patient Details
        </span>

    </a>


    <a href="report_symptoms.php">

        <i class="fa-solid fa-stethoscope"></i>

        <span>
            Report Symptoms
        </span>

    </a>


    <a href="symptoms.php">

        <i class="fa-solid fa-list-check"></i>

        <span>
            My Queue
        </span>

    </a>


    <a href="logout.php" class="logout">

        <i class="fa-solid fa-right-from-bracket"></i>

        <span>
            Logout
        </span>

    </a>


</aside>



<!-- =========================
     MAIN CONTENT
     ========================= -->

<main class="main-content">


    <!-- TOP BAR -->

    <div class="topbar">

        <div>

            <h1>
                Patient Dashboard
            </h1>

            <p>
                Live Symptom Patient Priority Queue System
            </p>

        </div>


        <div class="patient-profile">

            <div class="profile-icon">

                <i class="fa-solid fa-user"></i>

            </div>


            <div class="profile-name">

                <?php

                echo htmlspecialchars(
                    $_SESSION["full_name"] ?? "Patient"
                );

                ?>

            </div>

        </div>

    </div>



    <!-- CONTENT -->

    <div class="content">


        <!-- =========================
             WELCOME
             ========================= -->

        <div class="welcome-card">

            <h2>

                Welcome,

                <?php

                echo htmlspecialchars(
                    $_SESSION["full_name"] ?? "Patient"
                );

                ?>!

            </h2>


            <p>

                From here you can manage your patient information,
                report symptoms, view your urgency score and monitor
                your position in the priority queue.

            </p>

        </div>



        <!-- =========================
             STATISTICS
             ========================= -->

        <div class="stats-grid">


            <!-- PATIENT ID -->

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-user"></i>

                </div>


                <div>

                    <h3>

                        <?php

                        echo htmlspecialchars(
                            $patient_id
                        );

                        ?>

                    </h3>


                    <p>
                        Patient ID
                    </p>

                </div>

            </div>



            <!-- SYMPTOMS -->

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-stethoscope"></i>

                </div>


                <div>

                    <h3>

                        <?php

                        echo htmlspecialchars(
                            $symptom_count
                        );

                        ?>

                    </h3>


                    <p>
                        Symptoms Reported
                    </p>

                </div>

            </div>



            <!-- PRIORITY -->

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-list-check"></i>

                </div>


                <div>

                    <h3>

                        <?php

                        if ($queue) {

                            echo htmlspecialchars(
                                $queue["priority_level"]
                            );

                        } else {

                            echo "None";

                        }

                        ?>

                    </h3>


                    <p>
                        Current Priority
                    </p>

                </div>

            </div>



            <!-- HEART RATE -->

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-heart-pulse"></i>

                </div>


                <div>

                    <h3>

                        <?php

                        if ($vitals) {

                            echo htmlspecialchars(
                                $vitals["heart_rate"]
                            );

                        } else {

                            echo "--";

                        }

                        ?>

                    </h3>


                    <p>
                        Heart Rate
                    </p>

                </div>

            </div>


        </div>



        <!-- =========================
             MAIN GRID
             ========================= -->

        <div class="main-grid">


            <!-- =========================
                 LEFT COLUMN
                 ========================= -->

            <div>


                <!-- QUEUE -->

                <div class="card queue-card">


                    <div class="card-header">

                        <h2>

                            <i class="fa-solid fa-list-check"></i>

                            My Queue Status

                        </h2>

                    </div>



                    <?php if ($queue): ?>


                    <div class="queue-details">


                        <!-- URGENCY -->

                        <div class="queue-item">

                            <span>
                                Urgency Score
                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $queue["urgency_score"]
                                );

                                ?>

                            </strong>

                        </div>



                        <!-- PRIORITY -->

                        <div class="queue-item">

                            <span>
                                Priority Level
                            </span>


                            <strong>

                                <span
                                    class="priority <?php echo $priority_class; ?>"
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $queue["priority_level"]
                                    );

                                    ?>

                                </span>

                            </strong>

                        </div>



                        <!-- STATUS -->

                        <div class="queue-item">

                            <span>
                                Queue Status
                            </span>


                            <strong>

                                <span class="status-badge">

                                    <?php

                                    echo htmlspecialchars(
                                        ucfirst($queue["status"])
                                    );

                                    ?>

                                </span>

                            </strong>

                        </div>



                        <!-- TIME -->

                        <div class="queue-item">

                            <span>
                                Queue Time
                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $queue["queue_time"]
                                );

                                ?>

                            </strong>

                        </div>


                    </div>


                    <?php else: ?>


                    <div class="no-queue">

                        <i class="fa-solid fa-list-check"></i>


                        <p>

                            You are currently not in the queue.

                        </p>


                        <p>

                            Report your symptoms to begin the
                            priority assessment process.

                        </p>

                    </div>


                    <?php endif; ?>


                </div>



                <!-- =========================
                     PATIENT DETAILS
                     ========================= -->

                <div class="card">


                    <div class="card-header">

                        <h2>

                            <i class="fa-solid fa-user"></i>

                            My Patient Details

                        </h2>

                    </div>


                    <div class="details-list">


                        <div class="detail">

                            <span>
                                Patient ID
                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $patient["patient_id"]
                                );

                                ?>

                            </strong>

                        </div>



                        <div class="detail">

                            <span>
                                Age
                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $patient["age"]
                                );

                                ?>

                            </strong>

                        </div>



                        <div class="detail">

                            <span>
                                Gender
                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $patient["gender"]
                                );

                                ?>

                            </strong>

                        </div>



                        <div class="detail">

                            <span>
                                Contact
                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $patient["contact"]
                                );

                                ?>

                            </strong>

                        </div>


                    </div>


                </div>



                <!-- =========================
                     VITALS
                     ========================= -->

                <div class="card">


                    <div class="card-header">

                        <h2>

                            <i class="fa-solid fa-heart-pulse"></i>

                            Latest Vital Signs

                        </h2>

                    </div>



                    <?php if ($vitals): ?>


                    <div class="vitals-grid">


                        <!-- TEMPERATURE -->

                        <div class="vital">

                            <span>

                                <i class="fa-solid fa-temperature-half"></i>

                                Temperature

                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $vitals["temperature"]
                                );

                                ?>

                                °C

                            </strong>

                        </div>



                        <!-- HEART RATE -->

                        <div class="vital">

                            <span>

                                <i class="fa-solid fa-heart-pulse"></i>

                                Heart Rate

                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $vitals["heart_rate"]
                                );

                                ?>

                                bpm

                            </strong>

                        </div>



                        <!-- BLOOD PRESSURE -->

                        <div class="vital">

                            <span>

                                <i class="fa-solid fa-gauge-high"></i>

                                Blood Pressure

                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $vitals["blood_pressure"]
                                );

                                ?>

                            </strong>

                        </div>



                        <!-- OXYGEN -->

                        <div class="vital">

                            <span>

                                <i class="fa-solid fa-lungs"></i>

                                Oxygen Level

                            </span>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $vitals["oxygen_level"]
                                );

                                ?>

                                %

                            </strong>

                        </div>


                    </div>


                    <?php else: ?>


                    <div class="no-queue">

                        <i class="fa-solid fa-heart-pulse"></i>


                        <p>

                            No vital signs have been recorded yet.

                        </p>

                    </div>


                    <?php endif; ?>


                </div>


            </div>



            <!-- =========================
                 RIGHT COLUMN
                 ========================= -->

            <div>


                <!-- =========================
                     QUICK SERVICES
                     ========================= -->

                <div class="card">


                    <div class="card-header">

                        <h2>

                            <i class="fa-solid fa-grid-2"></i>

                            Quick Services

                        </h2>

                    </div>


                    <div class="service-grid">


                        <a
                            href="register.php"
                            class="service-link"
                        >

                            <i class="fa-solid fa-user"></i>

                            Patient Details

                        </a>



                        <a
                            href="report_symptoms.php"
                            class="service-link"
                        >

                            <i class="fa-solid fa-stethoscope"></i>

                            Report Symptoms

                        </a>



                        <a
                            href="symptoms.php"
                            class="service-link"
                        >

                            <i class="fa-solid fa-list-check"></i>

                            My Queue

                        </a>



                        <a
                            href="logout.php"
                            class="service-link"
                        >

                            <i class="fa-solid fa-right-from-bracket"></i>

                            Logout

                        </a>


                    </div>

                </div>



                <!-- =========================
                     HOW IT WORKS
                     ========================= -->

                <div class="card">


                    <div class="card-header">

                        <h2>

                            <i class="fa-solid fa-circle-info"></i>

                            How It Works

                        </h2>

                    </div>



                    <div class="benefit">

                        <p>

                            <strong>
                                1. Report Symptoms
                            </strong>

                            <br>

                            Tell the system about the symptoms
                            you are experiencing.

                        </p>

                    </div>



                    <div class="benefit">

                        <p>

                            <strong>
                                2. Urgency Score
                            </strong>

                            <br>

                            The system calculates your urgency
                            based on the reported symptoms.

                        </p>

                    </div>



                    <div class="benefit">

                        <p>

                            <strong>
                                3. Staff Verification
                            </strong>

                            <br>

                            Healthcare staff verify your symptoms
                            and may record your vital signs.

                        </p>

                    </div>



                    <div class="benefit">

                        <p>

                            <strong>
                                4. Treatment
                            </strong>

                            <br>

                            Patients with higher urgency are
                            attended to first.

                        </p>

                    </div>


                </div>



                <!-- =========================
                     IMPORTANT
                     ========================= -->

                <div class="card">


                    <div class="card-header">

                        <h2>

                            <i class="fa-solid fa-shield-heart"></i>

                            Important

                        </h2>

                    </div>


                    <p
                        style="
                        color:#777;
                        font-size:13px;
                        line-height:1.7;
                        "
                    >

                        Your queue priority is based on the
                        information provided and verified by
                        healthcare staff. The system supports
                        healthcare workers but does not replace
                        professional medical judgment.

                    </p>


                </div>


            </div>


        </div>


    </div>



    <!-- =========================
         FOOTER
         ========================= -->

    <div class="footer">

        Live Symptom Patient Priority Queue System

        &nbsp; | &nbsp;

        Patient Portal

        &nbsp; | &nbsp;

        &copy; 2026

    </div>


</main>


</div>


</body>

</html>