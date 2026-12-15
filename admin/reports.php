<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit();
}

include "../includes/db.php";


/* =========================================================
   SYSTEM STATISTICS
   ========================================================= */


/* TOTAL USERS */

$sql_users = "SELECT COUNT(*) AS total FROM users";
$result_users = mysqli_query($conn, $sql_users);

$total_users = $result_users
    ? mysqli_fetch_assoc($result_users)["total"]
    : 0;


/* TOTAL PATIENTS */

$sql_patients = "SELECT COUNT(*) AS total FROM patients";
$result_patients = mysqli_query($conn, $sql_patients);

$total_patients = $result_patients
    ? mysqli_fetch_assoc($result_patients)["total"]
    : 0;


/* PATIENTS WAITING */

$sql_waiting = "SELECT COUNT(*) AS total
                FROM queue
                WHERE status = 'waiting'";

$result_waiting = mysqli_query($conn, $sql_waiting);

$total_waiting = $result_waiting
    ? mysqli_fetch_assoc($result_waiting)["total"]
    : 0;


/* CRITICAL */

$sql_critical = "SELECT COUNT(*) AS total
                 FROM queue
                 WHERE priority_level = 'Critical'
                 AND status = 'waiting'";

$result_critical = mysqli_query($conn, $sql_critical);

$total_critical = $result_critical
    ? mysqli_fetch_assoc($result_critical)["total"]
    : 0;


/* HIGH */

$sql_high = "SELECT COUNT(*) AS total
             FROM queue
             WHERE priority_level = 'High'
             AND status = 'waiting'";

$result_high = mysqli_query($conn, $sql_high);

$total_high = $result_high
    ? mysqli_fetch_assoc($result_high)["total"]
    : 0;


/* MEDIUM */

$sql_medium = "SELECT COUNT(*) AS total
               FROM queue
               WHERE priority_level = 'Medium'
               AND status = 'waiting'";

$result_medium = mysqli_query($conn, $sql_medium);

$total_medium = $result_medium
    ? mysqli_fetch_assoc($result_medium)["total"]
    : 0;


/* LOW */

$sql_low = "SELECT COUNT(*) AS total
            FROM queue
            WHERE priority_level = 'Low'
            AND status = 'waiting'";

$result_low = mysqli_query($conn, $sql_low);

$total_low = $result_low
    ? mysqli_fetch_assoc($result_low)["total"]
    : 0;


/* TREATED */

$sql_treated = "SELECT COUNT(*) AS total
                FROM queue
                WHERE status = 'treated'";

$result_treated = mysqli_query($conn, $sql_treated);

$total_treated = $result_treated
    ? mysqli_fetch_assoc($result_treated)["total"]
    : 0;


/* TOTAL SYMPTOMS */

$sql_symptoms = "SELECT COUNT(*) AS total
                 FROM symptoms";

$result_symptoms = mysqli_query($conn, $sql_symptoms);

$total_symptoms = $result_symptoms
    ? mysqli_fetch_assoc($result_symptoms)["total"]
    : 0;


/* TOTAL QUEUE RECORDS */

$sql_queue = "SELECT COUNT(*) AS total
              FROM queue";

$result_queue = mysqli_query($conn, $sql_queue);

$total_queue = $result_queue
    ? mysqli_fetch_assoc($result_queue)["total"]
    : 0;


/* STAFF COUNT */

$sql_staff = "SELECT COUNT(*) AS total
              FROM users
              WHERE role = 'nurse'";

$result_staff = mysqli_query($conn, $sql_staff);

$total_staff = $result_staff
    ? mysqli_fetch_assoc($result_staff)["total"]
    : 0;


/* ADMIN COUNT */

$sql_admin = "SELECT COUNT(*) AS total
              FROM users
              WHERE role = 'admin'";

$result_admin = mysqli_query($conn, $sql_admin);

$total_admin = $result_admin
    ? mysqli_fetch_assoc($result_admin)["total"]
    : 0;


/* PRIORITY TOTAL */

$priority_total =
    $total_critical +
    $total_high +
    $total_medium +
    $total_low;


/* WAITING PERCENTAGE */

$waiting_percentage = $total_queue > 0
    ? round(($total_waiting / $total_queue) * 100)
    : 0;


/* TREATED PERCENTAGE */

$treated_percentage = $total_queue > 0
    ? round(($total_treated / $total_queue) * 100)
    : 0;

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
   content="width=device-width, initial-scale=1.0">

<title>System Reports | Admin</title>

<!-- CHART.JS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- FONT AWESOME -->

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

* {
    box-sizing: border-box;
}


body {

    margin: 0;

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    background: #f5f4f8;

    color: #333;
}


/* =========================
   HEADER
========================= */

.header {

    background:
        linear-gradient(
            135deg,
            #382653,
            #4b3869
        );

    color: white;

    padding: 28px 40px;

    box-shadow:
        0 5px 20px
        rgba(56,38,83,0.18);
}


.header-content {

    max-width: 1250px;

    margin: auto;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;
}


.header-left {

    display: flex;

    align-items: center;

    gap: 16px;
}


.header-icon {

    width: 58px;
    height: 58px;

    background:
        rgba(255,255,255,0.14);

    border:
        1px solid
        rgba(255,255,255,0.2);

    border-radius: 16px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 25px;
}


.header h1 {

    margin: 0;

    font-size: 27px;
}


.header p {

    margin: 6px 0 0;

    color: #ddd6e8;

    font-size: 14px;
}


.admin-badge {

    background:
        rgba(255,255,255,0.12);

    border:
        1px solid
        rgba(255,255,255,0.18);

    padding: 9px 15px;

    border-radius: 25px;

    font-size: 13px;
}


.admin-badge i {

    margin-right: 6px;
}


/* =========================
   CONTAINER
========================= */

.container {

    max-width: 1250px;

    margin: 35px auto;

    padding: 0 20px;
}


/* =========================
   INTRO
========================= */

.intro-card {

    background: white;

    border-radius: 18px;

    padding: 25px 28px;

    margin-bottom: 25px;

    border:
        1px solid #eeeaf3;

    box-shadow:
        0 7px 22px
        rgba(0,0,0,0.05);

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;
}


.intro-left {

    display: flex;

    align-items: center;

    gap: 15px;
}


.intro-icon {

    width: 50px;
    height: 50px;

    border-radius: 14px;

    background: #f0eaf6;

    color: #6a1b9a;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 21px;
}


.intro-card h2 {

    margin: 0;

    color: #382653;

    font-size: 21px;
}


.intro-card p {

    margin: 5px 0 0;

    color: #888;

    font-size: 13px;
}


.system-status {

    display: flex;

    align-items: center;

    gap: 8px;

    background: #f0faf2;

    color: #2e7d32;

    border:
        1px solid #d8eedb;

    padding: 9px 14px;

    border-radius: 22px;

    font-size: 12px;

    font-weight: bold;

    white-space: nowrap;
}


.status-dot {

    width: 8px;
    height: 8px;

    background: #35a853;

    border-radius: 50%;

    animation: pulse 1.5s infinite;
}


@keyframes pulse {

    0% {
        opacity: 1;
    }

    50% {
        opacity: .35;
    }

    100% {
        opacity: 1;
    }

}


/* =========================
   MAIN STATS
========================= */

.stats {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 18px;

    margin-bottom: 25px;
}


.stat-card {

    background: white;

    padding: 22px;

    border-radius: 16px;

    border:
        1px solid #eeeaf3;

    box-shadow:
        0 6px 20px
        rgba(0,0,0,0.05);

    display: flex;

    align-items: center;

    gap: 14px;

    transition: .25s;
}


.stat-card:hover {

    transform:
        translateY(-3px);

    box-shadow:
        0 10px 25px
        rgba(0,0,0,0.08);
}


.stat-icon {

    width: 50px;
    height: 50px;

    border-radius: 14px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 20px;

    flex-shrink: 0;
}


.purple-icon {

    background: #f0eaf6;

    color: #6a1b9a;
}


.blue-icon {

    background: #e8f2ff;

    color: #2768b3;
}


.green-icon {

    background: #e8f5e9;

    color: #2e7d32;
}


.orange-icon {

    background: #fff3e0;

    color: #ef6c00;
}


.stat-info h3 {

    margin: 0;

    color: #382653;

    font-size: 23px;
}


.stat-info p {

    margin: 4px 0 0;

    color: #888;

    font-size: 12px;
}


/* =========================
   PRIORITY SECTION
========================= */

.section-title {

    display: flex;

    align-items: center;

    gap: 10px;

    margin:
        30px 0 17px;

    color: #382653;
}


.section-title i {

    color: #6a1b9a;
}


.section-title h2 {

    margin: 0;

    font-size: 20px;
}


/* =========================
   PRIORITY CARDS
========================= */

.priority-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 18px;
}


.priority-card {

    background: white;

    padding: 20px;

    border-radius: 15px;

    border:
        1px solid #eeeaf3;

    box-shadow:
        0 5px 17px
        rgba(0,0,0,0.05);

    position: relative;

    overflow: hidden;
}


.priority-card::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    width: 5px;

    height: 100%;
}


.priority-card.critical::before {

    background: #c62828;
}


.priority-card.high::before {

    background: #ef6c00;
}


.priority-card.medium::before {

    background: #d0a800;
}


.priority-card.low::before {

    background: #2e7d32;
}


.priority-top {

    display: flex;

    justify-content: space-between;

    align-items: center;
}


.priority-name {

    font-size: 13px;

    font-weight: bold;

    color: #777;
}


.priority-icon {

    width: 38px;
    height: 38px;

    border-radius: 10px;

    display: flex;

    align-items: center;

    justify-content: center;
}


.critical .priority-icon {

    background: #ffebee;

    color: #c62828;
}


.high .priority-icon {

    background: #fff3e0;

    color: #ef6c00;
}


.medium .priority-icon {

    background: #fffde7;

    color: #8a6d1d;
}


.low .priority-icon {

    background: #e8f5e9;

    color: #2e7d32;
}


.priority-number {

    margin-top: 15px;

    font-size: 30px;

    font-weight: bold;

    color: #382653;
}


.priority-description {

    margin-top: 4px;

    color: #999;

    font-size: 12px;
}


/* =========================
   CHARTS
========================= */

.charts-section {

    margin-top: 30px;
}


.charts {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 22px;
}


.chart-card {

    background: white;

    border-radius: 18px;

    padding: 25px;

    border:
        1px solid #eeeaf3;

    box-shadow:
        0 7px 22px
        rgba(0,0,0,0.05);
}


.chart-header {

    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 18px;
}


.chart-icon {

    width: 42px;
    height: 42px;

    background: #f0eaf6;

    color: #6a1b9a;

    border-radius: 11px;

    display: flex;

    align-items: center;

    justify-content: center;
}


.chart-header h3 {

    margin: 0;

    color: #382653;

    font-size: 17px;
}


.chart-header p {

    margin: 4px 0 0;

    color: #999;

    font-size: 12px;
}


.chart-container {

    height: 330px;

    position: relative;

    display: flex;

    align-items: center;

    justify-content: center;
}


/* =========================
   OVERVIEW
========================= */

.overview-card {

    margin-top: 22px;

    background: white;

    border-radius: 18px;

    padding: 25px;

    border:
        1px solid #eeeaf3;

    box-shadow:
        0 7px 22px
        rgba(0,0,0,0.05);
}


.overview-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 18px;
}


.overview-item {

    padding: 18px;

    background: #faf9fb;

    border-radius: 13px;
}


.overview-item-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 10px;
}


.overview-item h4 {

    margin: 0;

    color: #555;

    font-size: 13px;
}


.overview-item strong {

    color: #382653;

    font-size: 20px;
}


.progress {

    height: 8px;

    background: #eae7ee;

    border-radius: 10px;

    overflow: hidden;
}


.progress-bar {

    height: 100%;

    border-radius: 10px;
}


.waiting-bar {

    background: #2768b3;
}


.treated-bar {

    background: #2e7d32;
}


.priority-bar {

    background: #6a1b9a;
}


/* =========================
   ADDITIONAL STATS
========================= */

.additional-card {

    margin-top: 22px;

    background: white;

    border-radius: 18px;

    padding: 25px;

    border:
        1px solid #eeeaf3;

    box-shadow:
        0 7px 22px
        rgba(0,0,0,0.05);
}


.additional-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 15px;
}


.additional-item {

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 15px;

    background: #faf9fb;

    border-radius: 12px;
}


.additional-icon {

    width: 40px;
    height: 40px;

    background: #f0eaf6;

    color: #6a1b9a;

    border-radius: 10px;

    display: flex;

    align-items: center;

    justify-content: center;
}


.additional-item strong {

    display: block;

    color: #382653;

    font-size: 18px;
}


.additional-item span {

    color: #888;

    font-size: 11px;
}


/* =========================
   BACK BUTTON
========================= */

.actions {

    text-align: center;

    margin:
        30px 0;
}


.back-button {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    background: #4b3869;

    color: white;

    text-decoration: none;

    padding: 11px 21px;

    border-radius: 10px;

    font-size: 13px;

    font-weight: 600;

    transition: .25s;
}


.back-button:hover {

    background: #38294f;

    transform:
        translateY(-2px);

    box-shadow:
        0 5px 12px
        rgba(56,38,83,.2);
}


/* =========================
   MOBILE
========================= */

@media (max-width: 950px) {

    .stats {

        grid-template-columns:
            repeat(2, 1fr);
    }


    .priority-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }


    .additional-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }

}


@media (max-width: 750px) {

    .header {

        padding: 22px 20px;
    }


    .header-content {

        align-items: flex-start;
    }


    .header h1 {

        font-size: 21px;
    }


    .header-icon {

        width: 48px;
        height: 48px;
    }


    .admin-badge {

        display: none;
    }


    .container {

        margin: 20px auto;

        padding: 0 15px;
    }


    .intro-card {

        align-items: flex-start;

        flex-direction: column;
    }


    .stats {

        grid-template-columns: 1fr;
    }


    .priority-grid {

        grid-template-columns: 1fr;
    }


    .charts {

        grid-template-columns: 1fr;
    }


    .additional-grid {

        grid-template-columns: 1fr;
    }

}


@media (max-width: 500px) {

    .chart-container {

        height: 280px;
    }

}

</style>

</head>

<body>

<!-- =========================
     HEADER
========================= -->

<header class="header">

```
<div class="header-content">

    <div class="header-left">

        <div class="header-icon">

            <i class="fa-solid fa-chart-pie"></i>

        </div>


        <div>

            <h1>System Reports</h1>

            <p>
                Live-Symptom Patient Priority Queue Analytics
            </p>

        </div>

    </div>


    <div class="admin-badge">

        <i class="fa-solid fa-shield-halved"></i>

        Administrator

    </div>

</div>
```

</header>

<!-- =========================
     MAIN
========================= -->

<div class="container">

```
<!-- INTRO -->

<div class="intro-card">

    <div class="intro-left">

        <div class="intro-icon">

            <i class="fa-solid fa-chart-line"></i>

        </div>


        <div>

            <h2>System Statistics</h2>

            <p>
                Overview of users, patients, queue activity,
                priorities and treatment progress.
            </p>

        </div>

    </div>


    <div class="system-status">

        <span class="status-dot"></span>

        System Monitoring Active

    </div>

</div>



<!-- =========================
     MAIN STATISTICS
========================= -->

<div class="stats">


    <!-- USERS -->

    <div class="stat-card">

        <div class="stat-icon purple-icon">

            <i class="fa-solid fa-users"></i>

        </div>


        <div class="stat-info">

            <h3>
                <?php echo $total_users; ?>
            </h3>

            <p>Total Users</p>

        </div>

    </div>


    <!-- PATIENTS -->

    <div class="stat-card">

        <div class="stat-icon blue-icon">

            <i class="fa-solid fa-hospital-user"></i>

        </div>


        <div class="stat-info">

            <h3>
                <?php echo $total_patients; ?>
            </h3>

            <p>Total Patients</p>

        </div>

    </div>


    <!-- QUEUE -->

    <div class="stat-card">

        <div class="stat-icon orange-icon">

            <i class="fa-solid fa-list-check"></i>

        </div>


        <div class="stat-info">

            <h3>
                <?php echo $total_queue; ?>
            </h3>

            <p>Total Queue Records</p>

        </div>

    </div>


    <!-- SYMPTOMS -->

    <div class="stat-card">

        <div class="stat-icon green-icon">

            <i class="fa-solid fa-stethoscope"></i>

        </div>


        <div class="stat-info">

            <h3>
                <?php echo $total_symptoms; ?>
            </h3>

            <p>Symptoms Reported</p>

        </div>

    </div>

</div>



<!-- =========================
     PRIORITY
========================= -->

<div class="section-title">

    <i class="fa-solid fa-layer-group"></i>

    <h2>Current Priority Distribution</h2>

</div>


<div class="priority-grid">


    <!-- CRITICAL -->

    <div class="priority-card critical">

        <div class="priority-top">

            <span class="priority-name">
                CRITICAL
            </span>

            <div class="priority-icon">

                <i class="fa-solid fa-triangle-exclamation"></i>

            </div>

        </div>


        <div class="priority-number">

            <?php echo $total_critical; ?>

        </div>


        <div class="priority-description">

            Immediate attention required

        </div>

    </div>



    <!-- HIGH -->

    <div class="priority-card high">

        <div class="priority-top">

            <span class="priority-name">
                HIGH
            </span>

            <div class="priority-icon">

                <i class="fa-solid fa-arrow-up"></i>

            </div>

        </div>


        <div class="priority-number">

            <?php echo $total_high; ?>

        </div>


        <div class="priority-description">

            High urgency patients

        </div>

    </div>



    <!-- MEDIUM -->

    <div class="priority-card medium">

        <div class="priority-top">

            <span class="priority-name">
                MEDIUM
            </span>

            <div class="priority-icon">

                <i class="fa-solid fa-minus"></i>

            </div>

        </div>


        <div class="priority-number">

            <?php echo $total_medium; ?>

        </div>


        <div class="priority-description">

            Moderate urgency patients

        </div>

    </div>



    <!-- LOW -->

    <div class="priority-card low">

        <div class="priority-top">

            <span class="priority-name">
                LOW
            </span>

            <div class="priority-icon">

                <i class="fa-solid fa-arrow-down"></i>

            </div>

        </div>


        <div class="priority-number">

            <?php echo $total_low; ?>

        </div>


        <div class="priority-description">

            Lower urgency patients

        </div>

    </div>

</div>



<!-- =========================
     CHARTS
========================= -->

<div class="section-title">

    <i class="fa-solid fa-chart-pie"></i>

    <h2>Visual Analytics</h2>

</div>


<div class="charts">


    <!-- PRIORITY CHART -->

    <div class="chart-card">

        <div class="chart-header">

            <div class="chart-icon">

                <i class="fa-solid fa-chart-pie"></i>

            </div>


            <div>

                <h3>
                    Patient Priority Distribution
                </h3>

                <p>
                    Current waiting patients by priority
                </p>

            </div>

        </div>


        <div class="chart-container">

            <canvas id="priorityChart"></canvas>

        </div>

    </div>



    <!-- STATUS CHART -->

    <div class="chart-card">

        <div class="chart-header">

            <div class="chart-icon">

                <i class="fa-solid fa-chart-doughnut"></i>

            </div>


            <div>

                <h3>
                    Waiting vs Treated
                </h3>

                <p>
                    Queue treatment progress
                </p>

            </div>

        </div>


        <div class="chart-container">

            <canvas id="statusChart"></canvas>

        </div>

    </div>

</div>



<!-- =========================
     PROGRESS OVERVIEW
========================= -->

<div class="overview-card">

    <div class="section-title"
         style="margin-top:0;">

        <i class="fa-solid fa-chart-column"></i>

        <h2>Queue Progress Overview</h2>

    </div>


    <div class="overview-grid">


        <!-- WAITING -->

        <div class="overview-item">

            <div class="overview-item-header">

                <h4>Waiting Patients</h4>

                <strong>
                    <?php echo $waiting_percentage; ?>%
                </strong>

            </div>


            <div class="progress">

                <div
                    class="progress-bar waiting-bar"
                    style="
                        width:
                        <?php
                        echo $waiting_percentage;
                        ?>%;
                    "
                ></div>

            </div>

        </div>



        <!-- TREATED -->

        <div class="overview-item">

            <div class="overview-item-header">

                <h4>Treated Patients</h4>

                <strong>
                    <?php echo $treated_percentage; ?>%
                </strong>

            </div>


            <div class="progress">

                <div
                    class="progress-bar treated-bar"
                    style="
                        width:
                        <?php
                        echo $treated_percentage;
                        ?>%;
                    "
                ></div>

            </div>

        </div>



        <!-- PRIORITY -->

        <div class="overview-item">

            <div class="overview-item-header">

                <h4>Active Priority Cases</h4>

                <strong>
                    <?php echo $priority_total; ?>
                </strong>

            </div>


            <div class="progress">

                <div
                    class="progress-bar priority-bar"
                    style="
                        width:
                        <?php
                        echo $total_waiting > 0
                        ? min(
                            100,
                            round(
                                ($priority_total /
                                $total_waiting) * 100
                            )
                        )
                        : 0;
                        ?>%;
                    "
                ></div>

            </div>

        </div>

    </div>

</div>



<!-- =========================
     ADDITIONAL STATISTICS
========================= -->

<div class="additional-card">

    <div class="section-title"
         style="margin-top:0;">

        <i class="fa-solid fa-database"></i>

        <h2>System Overview</h2>

    </div>


    <div class="additional-grid">


        <!-- STAFF -->

        <div class="additional-item">

            <div class="additional-icon">

                <i class="fa-solid fa-user-nurse"></i>

            </div>


            <div>

                <strong>
                    <?php echo $total_staff; ?>
                </strong>

                <span>
                    Staff / Nurses
                </span>

            </div>

        </div>



        <!-- ADMINS -->

        <div class="additional-item">

            <div class="additional-icon">

                <i class="fa-solid fa-user-shield"></i>

            </div>


            <div>

                <strong>
                    <?php echo $total_admin; ?>
                </strong>

                <span>
                    Administrators
                </span>

            </div>

        </div>



        <!-- TREATED -->

        <div class="additional-item">

            <div class="additional-icon">

                <i class="fa-solid fa-circle-check"></i>

            </div>


            <div>

                <strong>
                    <?php echo $total_treated; ?>
                </strong>

                <span>
                    Treated Patients
                </span>

            </div>

        </div>



        <!-- WAITING -->

        <div class="additional-item">

            <div class="additional-icon">

                <i class="fa-solid fa-clock"></i>

            </div>


            <div>

                <strong>
                    <?php echo $total_waiting; ?>
                </strong>

                <span>
                    Patients Waiting
                </span>

            </div>

        </div>

    </div>

</div>



<!-- =========================
     BACK
========================= -->

<div class="actions">

    <a
        href="dashboard.php"
        class="back-button"
    >

        <i class="fa-solid fa-arrow-left"></i>

        Back to Dashboard

    </a>

</div>
```

</div>

<!-- =========================
     CHART.JS
========================= -->

<script>


/* =========================
   PRIORITY PIE CHART
========================= */

const priorityCanvas =
    document.getElementById("priorityChart");


new Chart(priorityCanvas, {

    type: "doughnut",

    data: {

        labels: [
            "Critical",
            "High",
            "Medium",
            "Low"
        ],

        datasets: [{

            data: [

                <?php
                echo $total_critical;
                ?>,

                <?php
                echo $total_high;
                ?>,

                <?php
                echo $total_medium;
                ?>,

                <?php
                echo $total_low;
                ?>

            ]

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        cutout: "58%",

        plugins: {

            legend: {

                position: "bottom",

                labels: {

                    padding: 18,

                    usePointStyle: true

                }

            }

        }

    }

});



/* =========================
   WAITING VS TREATED
========================= */

const statusCanvas =
    document.getElementById("statusChart");


new Chart(statusCanvas, {

    type: "doughnut",

    data: {

        labels: [
            "Waiting",
            "Treated"
        ],

        datasets: [{

            data: [

                <?php
                echo $total_waiting;
                ?>,

                <?php
                echo $total_treated;
                ?>

            ]

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        cutout: "58%",

        plugins: {

            legend: {

                position: "bottom",

                labels: {

                    padding: 18,

                    usePointStyle: true

                }

            }

        }

    }

});

</script>

</body>

</html>
