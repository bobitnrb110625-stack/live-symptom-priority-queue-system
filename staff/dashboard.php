<?php

session_start();

include "../includes/db.php";


/* =========================
   STAFF ACCESS PROTECTION
========================= */

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "nurse") {

    header("Location: login.php");

    exit();

}


/* =========================
   STAFF NAME
========================= */

$staff_name = $_SESSION["full_name"] ?? "Staff Member";


/* =========================
   COUNT TOTAL PATIENTS
========================= */

$total_patients_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM patients"
);

$total_patients = mysqli_fetch_assoc(
    $total_patients_query
)["total"];


/* =========================
   COUNT WAITING PATIENTS
========================= */

$waiting_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM queue
     WHERE status = 'waiting'"
);

$waiting = mysqli_fetch_assoc(
    $waiting_query
)["total"];


/* =========================
   COUNT CRITICAL PATIENTS
========================= */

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


/* =========================
   COUNT TREATED PATIENTS
========================= */

$treated_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM queue
     WHERE status = 'treated'"
);

$treated = mysqli_fetch_assoc(
    $treated_query
)["total"];


/* =========================
   GET PATIENT SYMPTOMS
========================= */

function getSymptoms($conn, $patient_id)

{

    $sql = "SELECT symptom_name
            FROM symptoms
            WHERE patient_id = '$patient_id'";

    $result = mysqli_query($conn, $sql);

    $symptoms = [];

    if ($result) {

        while ($row = mysqli_fetch_assoc($result)) {

            $symptoms[] = $row["symptom_name"];

        }

    }

    if (empty($symptoms)) {

        return "No symptoms reported";

    }

    return implode(", ", $symptoms);

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
   content="width=device-width, initial-scale=1.0">

<title>Staff Dashboard | Live Symptom Queue</title>

<!-- FONT AWESOME -->

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* =========================
   RESET
========================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


/* =========================
   BODY
========================= */

body {

    font-family: Arial, Helvetica, sans-serif;

    background: #f4f8fc;

    color: #263238;

    min-height: 100vh;

}


/* =========================
   HEADER
========================= */

.header {

    background:
        linear-gradient(
            135deg,
            #173c61,
            #1f4e79,
            #1976d2
        );

    color: white;

    padding: 22px 40px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    box-shadow:
        0 4px 18px rgba(31,78,121,0.18);

}


/* BRAND */

.header-left {

    display: flex;

    align-items: center;

    gap: 15px;

}


.logo-icon {

    width: 52px;

    height: 52px;

    border-radius: 14px;

    background:
        rgba(255,255,255,0.13);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 25px;

}


.header-text h1 {

    font-size: 24px;

    margin-bottom: 5px;

}


.header-text p {

    font-size: 13px;

    color:
        rgba(255,255,255,0.78);

}


/* HEADER RIGHT */

.header-right {

    display: flex;

    align-items: center;

    gap: 18px;

}


.staff-welcome {

    text-align: right;

}


.staff-welcome small {

    display: block;

    color:
        rgba(255,255,255,0.7);

    font-size: 11px;

    margin-bottom: 3px;

}


.staff-welcome strong {

    font-size: 14px;

}


.logout {

    text-decoration: none;

    background:
        rgba(255,255,255,0.12);

    color: white;

    border:
        1px solid rgba(255,255,255,0.2);

    padding: 10px 15px;

    border-radius: 8px;

    font-size: 13px;

    transition: 0.3s;

}


.logout:hover {

    background: white;

    color: #1f4e79;

}


/* =========================
   MAIN CONTAINER
========================= */

.container {

    max-width: 1250px;

    margin: 0 auto;

    padding: 35px 25px 50px;

}


/* =========================
   WELCOME BANNER
========================= */

.welcome-banner {

    background: white;

    border-radius: 16px;

    padding: 25px 28px;

    margin-bottom: 25px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    border:
        1px solid #e2ebf2;

    box-shadow:
        0 5px 18px rgba(31,78,121,0.07);

}


.welcome-banner h2 {

    color: #173c61;

    font-size: 24px;

    margin-bottom: 7px;

}


.welcome-banner p {

    color: #71808f;

    font-size: 14px;

}


.live-status {

    display: flex;

    align-items: center;

    gap: 8px;

    background: #eaf5ff;

    color: #1976d2;

    padding: 10px 15px;

    border-radius: 30px;

    font-size: 12px;

    font-weight: bold;

}


.live-dot {

    width: 9px;

    height: 9px;

    background: #2196f3;

    border-radius: 50%;

    animation: pulse 1.5s infinite;

}


@keyframes pulse {

    0% {

        box-shadow:
            0 0 0 0 rgba(33,150,243,0.5);

    }

    70% {

        box-shadow:
            0 0 0 8px rgba(33,150,243,0);

    }

    100% {

        box-shadow:
            0 0 0 0 rgba(33,150,243,0);

    }

}


/* =========================
   STAT CARDS
========================= */

.cards {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 18px;

    margin-bottom: 28px;

}


.card {

    background: white;

    border-radius: 15px;

    padding: 22px;

    border:
        1px solid #e2ebf2;

    box-shadow:
        0 5px 18px rgba(31,78,121,0.06);

    display: flex;

    align-items: center;

    gap: 16px;

    transition: 0.3s;

}


.card:hover {

    transform:
        translateY(-3px);

    box-shadow:
        0 10px 25px rgba(31,78,121,0.10);

}


.card-icon {

    width: 52px;

    height: 52px;

    border-radius: 13px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 21px;

}


.card-blue .card-icon {

    background: #eaf4ff;

    color: #1976d2;

}


.card-orange .card-icon {

    background: #fff3e5;

    color: #ef8c00;

}


.card-red .card-icon {

    background: #fff0f0;

    color: #d32f2f;

}


.card-green .card-icon {

    background: #edf8f1;

    color: #2e8b57;

}


.card-info h3 {

    font-size: 12px;

    color: #788692;

    margin-bottom: 6px;

    font-weight: 600;

}


.card-info p {

    font-size: 27px;

    font-weight: bold;

    color: #173c61;

}


/* =========================
   QUEUE SECTION
========================= */

.section {

    background: white;

    border-radius: 16px;

    padding: 25px;

    border:
        1px solid #e2ebf2;

    box-shadow:
        0 5px 18px rgba(31,78,121,0.06);

}


.section-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 22px;

}


.section-title {

    display: flex;

    align-items: center;

    gap: 12px;

}


.section-title-icon {

    width: 42px;

    height: 42px;

    border-radius: 11px;

    background: #eaf4ff;

    color: #1976d2;

    display: flex;

    align-items: center;

    justify-content: center;

}


.section-title h2 {

    color: #173c61;

    font-size: 20px;

}


.section-title p {

    color: #8996a2;

    font-size: 12px;

    margin-top: 3px;

}


.refresh-info {

    color: #8a98a5;

    font-size: 11px;

}


/* =========================
   TABLE
========================= */

.table-container {

    overflow-x: auto;

}


table {

    width: 100%;

    border-collapse: collapse;

    min-width: 850px;

}


thead th {

    background: #f4f8fc;

    color: #52616f;

    padding: 14px 12px;

    font-size: 12px;

    font-weight: 700;

    text-align: left;

    border-bottom:
        1px solid #e0e7ed;

}


tbody td {

    padding: 15px 12px;

    border-bottom:
        1px solid #edf1f4;

    font-size: 13px;

    vertical-align: middle;

}


tbody tr {

    transition: 0.2s;

}


tbody tr:hover {

    background: #f8fbfe;

}


/* PATIENT NAME */

.patient-name {

    display: flex;

    align-items: center;

    gap: 10px;

    font-weight: bold;

    color: #29485f;

}


.patient-avatar {

    width: 35px;

    height: 35px;

    border-radius: 50%;

    background: #eaf4ff;

    color: #1976d2;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 13px;

}


/* SYMPTOMS */

.symptoms {

    max-width: 230px;

    color: #64727e;

    line-height: 1.5;

}


/* SCORE */

.score {

    font-size: 16px;

    font-weight: bold;

    color: #173c61;

}


/* =========================
   PRIORITY BADGES
========================= */

.priority-badge {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: bold;

}


.priority-badge.critical {

    background: #ffe8e8;

    color: #c62828;

}


.priority-badge.high {

    background: #fff0dc;

    color: #d47700;

}


.priority-badge.medium {

    background: #fff8d8;

    color: #927000;

}


.priority-badge.low {

    background: #e7f7eb;

    color: #2d7a3d;

}


/* =========================
   STATUS BADGES
========================= */

.status-badge {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: bold;

    text-transform: capitalize;

}


.status-waiting {

    background: #eaf4ff;

    color: #1976d2;

}


.status-treated {

    background: #e8f6ec;

    color: #2e7d32;

}


/* =========================
   ACTION BUTTONS
========================= */

.actions {

    display: flex;

    flex-direction: column;

    gap: 7px;

    min-width: 120px;

}


.action-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    text-decoration: none;

    border: none;

    padding: 8px 11px;

    border-radius: 7px;

    font-size: 11px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.2s;

}


.view-btn {

    background: #eaf4ff;

    color: #1976d2;

}


.view-btn:hover {

    background: #1976d2;

    color: white;

}


.treat-btn {

    background: #eaf7ed;

    color: #2e7d32;

}


.treat-btn:hover {

    background: #2e7d32;

    color: white;

}


/* =========================
   EMPTY QUEUE
========================= */

.empty-queue {

    text-align: center;

    padding: 55px 20px;

}


.empty-icon {

    width: 70px;

    height: 70px;

    border-radius: 50%;

    background: #eaf4ff;

    color: #1976d2;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 18px;

    font-size: 28px;

}


.empty-queue h3 {

    color: #3f5261;

    margin-bottom: 7px;

}


.empty-queue p {

    color: #8a98a5;

    font-size: 13px;

}


/* =========================
   FOOTER
========================= */

.footer {

    text-align: center;

    color: #95a0aa;

    font-size: 11px;

    margin-top: 25px;

}


/* =========================
   RESPONSIVE
========================= */

@media (max-width: 1000px) {

    .cards {

        grid-template-columns:
            repeat(2, 1fr);

    }

}


@media (max-width: 700px) {

    .header {

        padding: 18px 20px;

        flex-direction: column;

        align-items: flex-start;

        gap: 15px;

    }

    .header-right {

        width: 100%;

        justify-content: space-between;

    }

    .staff-welcome {

        text-align: left;

    }

    .welcome-banner {

        flex-direction: column;

        align-items: flex-start;

        gap: 18px;

    }

    .cards {

        grid-template-columns: 1fr;

    }

    .container {

        padding:
            25px 15px 40px;

    }

    .section {

        padding: 18px;

    }

}


@media (max-width: 450px) {

    .header-text h1 {

        font-size: 20px;

    }

    .logo-icon {

        width: 45px;

        height: 45px;

    }

    .welcome-banner h2 {

        font-size: 20px;

    }

}

</style>

</head>

<body>

<!-- =========================
     HEADER
========================= -->

<div class="header">

```
<div class="header-left">

    <div class="logo-icon">

        <i class="fa-solid fa-heart-pulse"></i>

    </div>

    <div class="header-text">

        <h1>Staff Dashboard</h1>

        <p>Live Symptom Patient Priority Queue System</p>

    </div>

</div>


<div class="header-right">

    <div class="staff-welcome">

        <small>Logged in as</small>

        <strong>
            <?php echo htmlspecialchars($staff_name); ?>
        </strong>

    </div>


    <a href="logout.php" class="logout">

        <i class="fa-solid fa-right-from-bracket"></i>

        Logout

    </a>

</div>
```

</div>

<!-- =========================
     MAIN
========================= -->

<div class="container">

```
<!-- =========================
     WELCOME
========================== -->

<div class="welcome-banner">

    <div>

        <h2>

            Welcome,
            <?php echo htmlspecialchars($staff_name); ?> 👋

        </h2>

        <p>

            Monitor patients, review urgency and manage
            the live priority queue.

        </p>

    </div>


    <div class="live-status">

        <span class="live-dot"></span>

        LIVE QUEUE

    </div>

</div>


<!-- =========================
     STATISTICS
========================== -->

<div class="cards">


    <!-- TOTAL -->

    <div class="card card-blue">

        <div class="card-icon">

            <i class="fa-solid fa-users"></i>

        </div>

        <div class="card-info">

            <h3>Total Patients</h3>

            <p>
                <?php echo $total_patients; ?>
            </p>

        </div>

    </div>


    <!-- WAITING -->

    <div class="card card-orange">

        <div class="card-icon">

            <i class="fa-solid fa-clock"></i>

        </div>

        <div class="card-info">

            <h3>Waiting Patients</h3>

            <p>
                <?php echo $waiting; ?>
            </p>

        </div>

    </div>


    <!-- CRITICAL -->

    <div class="card card-red">

        <div class="card-icon">

            <i class="fa-solid fa-triangle-exclamation"></i>

        </div>

        <div class="card-info">

            <h3>Critical Patients</h3>

            <p>
                <?php echo $critical; ?>
            </p>

        </div>

    </div>


    <!-- TREATED -->

    <div class="card card-green">

        <div class="card-icon">

            <i class="fa-solid fa-circle-check"></i>

        </div>

        <div class="card-info">

            <h3>Treated Patients</h3>

            <p>
                <?php echo $treated; ?>
            </p>

        </div>

    </div>


</div>


<!-- =========================
     LIVE QUEUE
========================== -->

<div class="section">


    <div class="section-header">

        <div class="section-title">

            <div class="section-title-icon">

                <i class="fa-solid fa-list-check"></i>

            </div>

            <div>

                <h2>Live Patient Queue</h2>

                <p>
                    Patients are automatically arranged
                    according to urgency.
                </p>

            </div>

        </div>


        <div class="refresh-info">

            <i class="fa-solid fa-rotate"></i>

            Auto-refresh every 5 seconds

        </div>

    </div>


    <div class="table-container">


    <?php

    $sql = "SELECT
                queue.patient_id,
                queue.urgency_score,
                queue.priority_level,
                queue.status,
                users.full_name

            FROM queue

            JOIN patients
                ON queue.patient_id = patients.patient_id

            JOIN users
                ON patients.user_id = users.user_id

            ORDER BY

            CASE queue.status

                WHEN 'waiting' THEN 1

                WHEN 'treated' THEN 2

                ELSE 3

            END,

            CASE queue.priority_level

                WHEN 'Critical' THEN 1

                WHEN 'High' THEN 2

                WHEN 'Medium' THEN 3

                WHEN 'Low' THEN 4

                ELSE 5

            END,

            queue.urgency_score DESC";


    $result = mysqli_query($conn, $sql);


    if ($result && mysqli_num_rows($result) > 0) {

    ?>

    <table>

        <thead>

            <tr>

                <th>Patient</th>

                <th>Symptoms</th>

                <th>Urgency Score</th>

                <th>Priority</th>

                <th>Status</th>

                <th>Action</th>

            </tr>

        </thead>


        <tbody>


        <?php

        while ($row = mysqli_fetch_assoc($result)) {

            $priority_class =
                strtolower($row["priority_level"]);

            $status_class =
                strtolower($row["status"]);

            $full_name =
                htmlspecialchars($row["full_name"]);

            $first_letter =
                strtoupper(
                    substr($row["full_name"], 0, 1)
                );

        ?>


        <tr>


            <!-- PATIENT -->

            <td>

                <div class="patient-name">

                    <div class="patient-avatar">

                        <?php echo $first_letter; ?>

                    </div>

                    <span>

                        <?php echo $full_name; ?>

                    </span>

                </div>

            </td>


            <!-- SYMPTOMS -->

            <td>

                <div class="symptoms">

                    <?php

                    echo htmlspecialchars(
                        getSymptoms(
                            $conn,
                            $row["patient_id"]
                        )
                    );

                    ?>

                </div>

            </td>


            <!-- SCORE -->

            <td>

                <span class="score">

                    <?php
                    echo $row["urgency_score"];
                    ?>

                </span>

            </td>


            <!-- PRIORITY -->

            <td>

                <span class="priority-badge
                    <?php echo $priority_class; ?>">

                    <?php

                    if ($row["priority_level"] == "Critical") {

                        echo '<i class="fa-solid fa-triangle-exclamation"></i>';

                    } elseif ($row["priority_level"] == "High") {

                        echo '<i class="fa-solid fa-arrow-up"></i>';

                    } elseif ($row["priority_level"] == "Medium") {

                        echo '<i class="fa-solid fa-minus"></i>';

                    } else {

                        echo '<i class="fa-solid fa-arrow-down"></i>';

                    }

                    ?>

                    <?php
                    echo htmlspecialchars(
                        $row["priority_level"]
                    );
                    ?>

                </span>

            </td>


            <!-- STATUS -->

            <td>

                <span class="status-badge
                    status-<?php echo $status_class; ?>">

                    <?php

                    if ($row["status"] == "waiting") {

                        echo '<i class="fa-solid fa-clock"></i>';

                    } elseif ($row["status"] == "treated") {

                        echo '<i class="fa-solid fa-check"></i>';

                    }

                    ?>

                    <?php
                    echo htmlspecialchars(
                        $row["status"]
                    );
                    ?>

                </span>

            </td>


            <!-- ACTIONS -->

            <td>

                <div class="actions">


                    <a
                        href="patient_details.php?patient_id=<?php echo $row["patient_id"]; ?>"
                        class="action-btn view-btn"
                    >

                        <i class="fa-solid fa-eye"></i>

                        View Details

                    </a>


                    <?php if ($row["status"] == "waiting") { ?>


                        <a
                            href="mark_treated.php?patient_id=<?php echo $row["patient_id"]; ?>"
                            class="action-btn treat-btn"
                            onclick="return confirm('Are you sure you want to mark this patient as treated?');"
                        >

                            <i class="fa-solid fa-check"></i>

                            Mark Treated

                        </a>


                    <?php } ?>


                </div>

            </td>


        </tr>


        <?php

        }

        ?>


        </tbody>

    </table>


    <?php

    } else {

    ?>


        <!-- EMPTY QUEUE -->

        <div class="empty-queue">

            <div class="empty-icon">

                <i class="fa-solid fa-clipboard-check"></i>

            </div>

            <h3>
                No Patients in the Queue
            </h3>

            <p>
                There are currently no patients
                waiting or recorded in the queue.
            </p>

        </div>


    <?php

    }

    ?>


    </div>

</div>


<!-- FOOTER -->

<div class="footer">

    Live Symptom Patient Priority Queue System
    &nbsp;•&nbsp;
    Staff Dashboard

</div>
```

</div>

<!-- =========================
     AUTO REFRESH
========================= -->

<script>

    setTimeout(function() {

        location.reload();

    }, 5000);

</script>

</body>

</html>
