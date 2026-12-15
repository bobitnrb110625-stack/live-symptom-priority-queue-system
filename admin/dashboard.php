<?php

session_start();

include "../includes/db.php";

/* ==========================================
   ADMIN ACCESS PROTECTION
========================================== */

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {

    header("Location: login.php");
    exit();

}


/* ==========================================
   ADMIN NAME
========================================== */

$admin_name = $_SESSION["full_name"] ?? "Administrator";


/* ==========================================
   TOTAL PATIENTS
========================================== */

$total_patients_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM patients"
);

$total_patients = mysqli_fetch_assoc(
    $total_patients_query
)["total"];


/* ==========================================
   WAITING PATIENTS
========================================== */

$waiting_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM queue
     WHERE status = 'waiting'"
);

$waiting = mysqli_fetch_assoc(
    $waiting_query
)["total"];


/* ==========================================
   CRITICAL PATIENTS
========================================== */

$critical_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM queue
     WHERE priority_level = 'Critical'
     AND status = 'waiting'"
);

$critical = mysqli_fetch_assoc(
    $critical_query
)["total"];


/* ==========================================
   TREATED PATIENTS
========================================== */

$treated_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM queue
     WHERE status = 'treated'"
);

$treated = mysqli_fetch_assoc(
    $treated_query
)["total"];


/* ==========================================
   TOTAL USERS
========================================== */

$total_users_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users"
);

$total_users = mysqli_fetch_assoc(
    $total_users_query
)["total"];


/* ==========================================
   TOTAL SYMPTOMS
========================================== */

$symptoms_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM symptoms"
);

$total_symptoms = mysqli_fetch_assoc(
    $symptoms_query
)["total"];

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Dashboard | Live Symptom Queue</title>


    <!-- FONT AWESOME -->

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

            background: #f5f4f8;

            color: #333;

            min-height: 100vh;
        }


        /* ==========================================
           HEADER
        ========================================== */

        .header {

            background:
                linear-gradient(
                    135deg,
                    #382653,
                    #4b3869,
                    #6a1b9a
                );

            color: white;

            padding: 18px 5%;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            box-shadow:
                0 5px 20px rgba(75,56,105,0.20);

            position: sticky;

            top: 0;

            z-index: 1000;
        }


        .brand {

            display: flex;

            align-items: center;

            gap: 13px;
        }


        .brand-icon {

            width: 46px;

            height: 46px;

            border-radius: 13px;

            background:
                rgba(255,255,255,0.13);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 20px;

            border:
                1px solid rgba(255,255,255,0.15);
        }


        .brand-text h1 {

            font-size: 18px;

            margin-bottom: 3px;
        }


        .brand-text p {

            font-size: 11px;

            color: rgba(255,255,255,0.75);
        }


        .admin-profile {

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .admin-avatar {

            width: 38px;

            height: 38px;

            border-radius: 50%;

            background: rgba(255,255,255,0.15);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 15px;
        }


        .admin-info {

            text-align: right;
        }


        .admin-info strong {

            display: block;

            font-size: 13px;
        }


        .admin-info span {

            font-size: 10px;

            color:
                rgba(255,255,255,0.70);
        }


        /* ==========================================
           MAIN
        ========================================== */

        .container {

            max-width: 1250px;

            width: 92%;

            margin: 35px auto 50px;
        }


        /* ==========================================
           WELCOME
        ========================================== */

        .welcome-card {

            background:
                linear-gradient(
                    135deg,
                    #ffffff,
                    #faf7fc
                );

            border:

                1px solid #eee5f3;

            border-radius: 20px;

            padding: 30px;

            margin-bottom: 25px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            box-shadow:
                0 8px 25px rgba(75,56,105,0.07);
        }


        .welcome-text h2 {

            color: #382653;

            font-size: 26px;

            margin-bottom: 8px;
        }


        .welcome-text p {

            color: #777;

            font-size: 14px;

            line-height: 1.6;
        }


        .welcome-icon {

            width: 70px;

            height: 70px;

            border-radius: 18px;

            background: #f1e7f7;

            color: #6a1b9a;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 30px;
        }


        /* ==========================================
           LIVE INDICATOR
        ========================================== */

        .live-status {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            margin-top: 13px;

            padding: 6px 11px;

            border-radius: 20px;

            background: #edf9f1;

            color: #218544;

            font-size: 11px;

            font-weight: bold;
        }


        .live-dot {

            width: 7px;

            height: 7px;

            border-radius: 50%;

            background: #25a55b;

            animation: pulse 1.5s infinite;
        }


        @keyframes pulse {

            0% {
                box-shadow: 0 0 0 0 rgba(37,165,91,0.5);
            }

            70% {
                box-shadow: 0 0 0 7px rgba(37,165,91,0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(37,165,91,0);
            }

        }


        /* ==========================================
           STATISTICS
        ========================================== */

        .section-title {

            color: #382653;

            font-size: 18px;

            margin-bottom: 15px;
        }


        .stats {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 17px;

            margin-bottom: 30px;
        }


        .stat-card {

            background: white;

            border-radius: 17px;

            padding: 22px;

            border: 1px solid #eee;

            box-shadow:
                0 7px 20px rgba(0,0,0,0.05);

            position: relative;

            overflow: hidden;

            transition: 0.25s;
        }


        .stat-card:hover {

            transform:
                translateY(-4px);

            box-shadow:
                0 12px 28px rgba(75,56,105,0.11);
        }


        .stat-top {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 17px;
        }


        .stat-icon {

            width: 45px;

            height: 45px;

            border-radius: 13px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 18px;
        }


        .stat-number {

            font-size: 28px;

            font-weight: bold;

            color: #382653;

            margin-bottom: 5px;
        }


        .stat-title {

            color: #85858a;

            font-size: 12px;
        }


        /* STAT COLORS */

        .patients .stat-icon {

            background: #eee8f5;

            color: #6a1b9a;
        }


        .waiting .stat-icon {

            background: #e8f1fb;

            color: #1565c0;
        }


        .critical .stat-icon {

            background: #fdeaea;

            color: #c62828;
        }


        .treated .stat-icon {

            background: #e8f7ed;

            color: #2e7d32;
        }


        .critical .stat-number {

            color: #c62828;
        }


        .waiting .stat-number {

            color: #1565c0;
        }


        .treated .stat-number {

            color: #2e7d32;
        }


        /* ==========================================
           SECONDARY STATISTICS
        ========================================== */

        .secondary-stats {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 17px;

            margin-bottom: 30px;
        }


        .secondary-card {

            background: white;

            border: 1px solid #eee;

            border-radius: 17px;

            padding: 20px 22px;

            display: flex;

            align-items: center;

            gap: 15px;

            box-shadow:
                0 6px 18px rgba(0,0,0,0.04);
        }


        .secondary-icon {

            width: 45px;

            height: 45px;

            border-radius: 12px;

            background: #f1e8f7;

            color: #6a1b9a;

            display: flex;

            align-items: center;

            justify-content: center;
        }


        .secondary-card strong {

            display: block;

            color: #382653;

            font-size: 21px;

            margin-bottom: 3px;
        }


        .secondary-card span {

            font-size: 12px;

            color: #85858a;
        }


        /* ==========================================
           SERVICES
        ========================================== */

        .services-card {

            background: white;

            border-radius: 20px;

            padding: 30px;

            border: 1px solid #eee;

            box-shadow:
                0 8px 25px rgba(0,0,0,0.05);
        }


        .services-header {

            margin-bottom: 22px;
        }


        .services-header h2 {

            color: #382653;

            font-size: 20px;

            margin-bottom: 5px;
        }


        .services-header p {

            color: #85858a;

            font-size: 13px;
        }


        .services {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 13px;
        }


        .service-link {

            text-decoration: none;

            color: #382653;

            background: #faf8fc;

            border: 1px solid #eee5f3;

            border-radius: 13px;

            padding: 17px 14px;

            display: flex;

            align-items: center;

            gap: 12px;

            font-size: 13px;

            font-weight: bold;

            transition: 0.25s;
        }


        .service-link i {

            width: 36px;

            height: 36px;

            border-radius: 10px;

            background: #f0e7f6;

            color: #6a1b9a;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 14px;
        }


        .service-link:hover {

            background: #f5edf9;

            border-color: #d9c2e5;

            transform:
                translateY(-3px);
        }


        /* LOGOUT */

        .logout-button {

            color: #b42318;

            background: #fff7f7;

            border-color: #f2d6d6;
        }


        .logout-button i {

            color: #b42318;

            background: #fdeaea;
        }


        .logout-button:hover {

            background: #fff0f0;

            border-color: #edbcbc;
        }


        /* ==========================================
           QUICK ACTION AREA
        ========================================== */

        .quick-note {

            margin-top: 20px;

            padding: 15px;

            background: #faf7fc;

            border: 1px solid #eee5f3;

            border-radius: 12px;

            color: #777;

            font-size: 12px;

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .quick-note i {

            color: #6a1b9a;

            font-size: 15px;
        }


        /* ==========================================
           FOOTER
        ========================================== */

        .footer {

            text-align: center;

            margin-top: 35px;

            color: #92929a;

            font-size: 11px;

            line-height: 1.7;
        }


        /* ==========================================
           RESPONSIVE
        ========================================== */

        @media (max-width: 1000px) {

            .stats {

                grid-template-columns:
                    repeat(2, 1fr);
            }


            .services {

                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 700px) {

            .header {

                padding: 15px 4%;
            }


            .admin-info {

                display: none;
            }


            .container {

                width: 94%;

                margin-top: 25px;
            }


            .welcome-card {

                padding: 23px;

                align-items: flex-start;
            }


            .welcome-text h2 {

                font-size: 22px;
            }


            .welcome-icon {

                width: 55px;

                height: 55px;

                font-size: 23px;
            }


            .secondary-stats {

                grid-template-columns: 1fr;
            }

        }


        @media (max-width: 520px) {

            .stats {

                grid-template-columns: 1fr;
            }


            .services {

                grid-template-columns: 1fr;
            }


            .welcome-card {

                flex-direction: column;
            }


            .welcome-icon {

                display: none;
            }


            .brand-text h1 {

                font-size: 15px;
            }


            .brand-text p {

                display: none;
            }

        }

    </style>

</head>


<body>


<!-- ==========================================
     HEADER
========================================== -->

<header class="header">


    <div class="brand">

        <div class="brand-icon">

            <i class="fa-solid fa-user-shield"></i>

        </div>


        <div class="brand-text">

            <h1>Live Symptom Queue</h1>

            <p>Administration Portal</p>

        </div>

    </div>


    <div class="admin-profile">

        <div class="admin-info">

            <strong>
                <?php echo htmlspecialchars($admin_name); ?>
            </strong>

            <span>System Administrator</span>

        </div>


        <div class="admin-avatar">

            <i class="fa-solid fa-user-shield"></i>

        </div>

    </div>


</header>



<!-- ==========================================
     MAIN
========================================== -->

<main class="container">


    <!-- WELCOME -->

    <section class="welcome-card">


        <div class="welcome-text">

            <h2>

                Welcome, <?php echo htmlspecialchars($admin_name); ?>

            </h2>


            <p>

                Monitor and manage the hospital patient
                priority queue system from your administration
                dashboard.

            </p>


            <div class="live-status">

                <span class="live-dot"></span>

                System Monitoring Active

            </div>

        </div>


        <div class="welcome-icon">

            <i class="fa-solid fa-chart-line"></i>

        </div>


    </section>



    <!-- ==========================================
         MAIN STATISTICS
    ========================================== -->

    <h3 class="section-title">

        System Overview

    </h3>


    <section class="stats">


        <!-- TOTAL PATIENTS -->

        <div class="stat-card patients">

            <div class="stat-top">

                <div class="stat-icon">

                    <i class="fa-solid fa-hospital-user"></i>

                </div>

            </div>


            <div class="stat-number">

                <?php echo $total_patients; ?>

            </div>


            <div class="stat-title">

                Total Patients

            </div>

        </div>



        <!-- WAITING -->

        <div class="stat-card waiting">

            <div class="stat-top">

                <div class="stat-icon">

                    <i class="fa-solid fa-hourglass-half"></i>

                </div>

            </div>


            <div class="stat-number">

                <?php echo $waiting; ?>

            </div>


            <div class="stat-title">

                Patients Waiting

            </div>

        </div>



        <!-- CRITICAL -->

        <div class="stat-card critical">

            <div class="stat-top">

                <div class="stat-icon">

                    <i class="fa-solid fa-triangle-exclamation"></i>

                </div>

            </div>


            <div class="stat-number">

                <?php echo $critical; ?>

            </div>


            <div class="stat-title">

                Critical Patients

            </div>

        </div>



        <!-- TREATED -->

        <div class="stat-card treated">

            <div class="stat-top">

                <div class="stat-icon">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

            </div>


            <div class="stat-number">

                <?php echo $treated; ?>

            </div>


            <div class="stat-title">

                Treated Patients

            </div>

        </div>


    </section>



    <!-- ==========================================
         SECONDARY STATISTICS
    ========================================== -->

    <section class="secondary-stats">


        <div class="secondary-card">

            <div class="secondary-icon">

                <i class="fa-solid fa-users"></i>

            </div>


            <div>

                <strong>

                    <?php echo $total_users; ?>

                </strong>

                <span>

                    Registered System Users

                </span>

            </div>

        </div>



        <div class="secondary-card">

            <div class="secondary-icon">

                <i class="fa-solid fa-notes-medical"></i>

            </div>


            <div>

                <strong>

                    <?php echo $total_symptoms; ?>

                </strong>

                <span>

                    Symptoms Reported

                </span>

            </div>

        </div>


    </section>



    <!-- ==========================================
         ADMIN SERVICES
    ========================================== -->

    <section class="services-card">


        <div class="services-header">

            <h2>

                Administration Services

            </h2>


            <p>

                Select an option below to manage
                and monitor the system.

            </p>

        </div>



        <div class="services">


            <!-- USERS -->

            <a
                class="service-link"
                href="users.php"
            >

                <i class="fa-solid fa-users-gear"></i>

                <span>

                    Manage Users

                </span>

            </a>



            <!-- PATIENTS -->

            <a
                class="service-link"
                href="patients.php"
            >

                <i class="fa-solid fa-hospital-user"></i>

                <span>

                    View Patients

                </span>

            </a>



            <!-- QUEUE -->

            <a
                class="service-link"
                href="queue.php"
            >

                <i class="fa-solid fa-list-ol"></i>

                <span>

                    View Queue

                </span>

            </a>



            <!-- REPORTS -->

            <a
                class="service-link"
                href="reports.php"
            >

                <i class="fa-solid fa-chart-pie"></i>

                <span>

                    View Reports

                </span>

            </a>



            <!-- LOGOUT -->

            <a
                class="service-link logout-button"
                href="logout.php"
            >

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>

                    Logout

                </span>

            </a>


        </div>



        <div class="quick-note">

            <i class="fa-solid fa-circle-info"></i>

            <span>

                Use the administration services above to
                monitor patients, manage users, review the
                queue and generate system reports.

            </span>

        </div>


    </section>



    <!-- FOOTER -->

    <footer class="footer">

        Live-Symptom Patient Priority Queue System

        <br>

        Administration Portal

    </footer>


</main>


</body>

</html>