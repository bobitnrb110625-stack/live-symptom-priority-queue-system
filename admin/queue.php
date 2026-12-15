<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit();
}

include "../includes/db.php";


/* =========================
   GET QUEUE INFORMATION
========================= */

$sql = "SELECT
            queue.queue_id,
            queue.patient_id,
            users.full_name,
            queue.urgency_score,
            queue.priority_level,
            queue.status,
            queue.queue_time
        FROM queue
        JOIN patients
            ON queue.patient_id = patients.patient_id
        JOIN users
            ON patients.user_id = users.user_id
        ORDER BY
            CASE
                WHEN queue.status = 'waiting' THEN 1
                ELSE 2
            END,
            CASE queue.priority_level
                WHEN 'Critical' THEN 1
                WHEN 'High' THEN 2
                WHEN 'Medium' THEN 3
                WHEN 'Low' THEN 4
                ELSE 5
            END,
            queue.urgency_score DESC,
            queue.queue_time ASC";

$result = mysqli_query($conn, $sql);


/* =========================
   QUEUE STATISTICS
========================= */

$total_queue_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM queue"
);

$total_queue = mysqli_fetch_assoc($total_queue_query)["total"];


$waiting_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM queue WHERE status = 'waiting'"
);

$waiting = mysqli_fetch_assoc($waiting_query)["total"];


$critical_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM queue
     WHERE status = 'waiting'
     AND priority_level = 'Critical'"
);

$critical = mysqli_fetch_assoc($critical_query)["total"];


$treated_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM queue
     WHERE status = 'treated'"
);

$treated = mysqli_fetch_assoc($treated_query)["total"];

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
   content="width=device-width, initial-scale=1.0">

<title>Patient Queue | Admin</title>

<!-- FONT AWESOME -->

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

* {
    box-sizing: border-box;
}


body {
    margin: 0;

    font-family: Arial, Helvetica, sans-serif;

    background: #f5f4f8;

    color: #333;
}


/* =========================
   HEADER
========================= */

.header {

    background: linear-gradient(
        135deg,
        #382653,
        #4b3869
    );

    color: white;

    padding: 28px 40px;

    box-shadow:
        0 5px 20px rgba(56, 38, 83, 0.18);
}


.header-content {

    max-width: 1250px;

    margin: auto;

    display: flex;

    justify-content: space-between;

    align-items: center;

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
        1px solid rgba(255,255,255,0.2);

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
        1px solid rgba(255,255,255,0.18);

    padding: 9px 15px;

    border-radius: 25px;

    font-size: 13px;

    white-space: nowrap;
}


.admin-badge i {

    margin-right: 6px;
}


/* =========================
   MAIN
========================= */

.container {

    max-width: 1250px;

    margin: 35px auto;

    padding: 0 20px;
}


/* =========================
   STATISTICS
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

    border-radius: 16px;

    padding: 21px;

    display: flex;

    align-items: center;

    gap: 14px;

    border:
        1px solid #eeeaf3;

    box-shadow:
        0 6px 20px rgba(0,0,0,0.05);

    transition: 0.25s;
}


.stat-card:hover {

    transform:
        translateY(-3px);

    box-shadow:
        0 10px 25px rgba(0,0,0,0.08);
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


.stat-icon.purple {

    background: #f0eaf6;

    color: #6a1b9a;
}


.stat-icon.blue {

    background: #e8f2ff;

    color: #2768b3;
}


.stat-icon.red {

    background: #ffebee;

    color: #c62828;
}


.stat-icon.green {

    background: #e8f5e9;

    color: #2e7d32;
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
   MAIN CARD
========================= */

.card {

    background: white;

    border-radius: 18px;

    padding: 28px;

    border:
        1px solid #eeeaf3;

    box-shadow:
        0 7px 25px rgba(0,0,0,0.06);
}


/* =========================
   CARD HEADER
========================= */

.card-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 20px;

    margin-bottom: 24px;
}


.card-title {

    display: flex;

    align-items: center;

    gap: 13px;
}


.card-title-icon {

    width: 45px;
    height: 45px;

    border-radius: 12px;

    background: #f0eaf6;

    color: #6a1b9a;

    display: flex;

    align-items: center;

    justify-content: center;
}


.card-title h2 {

    margin: 0;

    color: #382653;

    font-size: 21px;
}


.card-title p {

    margin: 4px 0 0;

    color: #888;

    font-size: 13px;
}


/* LIVE INDICATOR */

.live-indicator {

    display: flex;

    align-items: center;

    gap: 8px;

    background: #f0faf2;

    color: #2e7d32;

    border:
        1px solid #d8eedb;

    padding: 8px 13px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;
}


.live-dot {

    width: 8px;
    height: 8px;

    background: #35a853;

    border-radius: 50%;

    animation:
        pulse 1.5s infinite;
}


@keyframes pulse {

    0% {
        opacity: 1;
    }

    50% {
        opacity: 0.35;
    }

    100% {
        opacity: 1;
    }
}


/* =========================
   TABLE
========================= */

.table-container {

    overflow-x: auto;

    border:
        1px solid #eeeaf3;

    border-radius: 13px;
}


table {

    width: 100%;

    border-collapse: collapse;

    min-width: 950px;
}


thead th {

    background: #4b3869;

    color: white;

    padding: 15px;

    text-align: left;

    font-size: 13px;

    font-weight: 600;

    white-space: nowrap;
}


tbody td {

    padding: 15px;

    border-bottom:
        1px solid #eee;

    font-size: 14px;

    color: #444;
}


tbody tr {

    transition: 0.2s;
}


tbody tr:hover {

    background: #faf8fc;
}


tbody tr:last-child td {

    border-bottom: none;
}


/* =========================
   QUEUE ID
========================= */

.queue-id {

    color: #777;

    font-weight: bold;
}


/* =========================
   PATIENT ID
========================= */

.patient-id {

    color: #6a1b9a;

    font-weight: bold;
}


/* =========================
   PATIENT NAME
========================= */

.patient-name {

    display: flex;

    align-items: center;

    gap: 10px;

    font-weight: 600;

    color: #382653;
}


.patient-avatar {

    width: 36px;
    height: 36px;

    border-radius: 50%;

    background: #f0eaf6;

    color: #6a1b9a;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 13px;

    font-weight: bold;

    flex-shrink: 0;
}


/* =========================
   URGENCY SCORE
========================= */

.score {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 42px;

    padding: 6px 9px;

    border-radius: 8px;

    background: #f5f3f8;

    color: #4b3869;

    font-weight: bold;

    font-size: 13px;
}


/* =========================
   PRIORITY
========================= */

.priority {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 7px 12px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;
}


.critical {

    background: #ffebee;

    color: #c62828;
}


.high {

    background: #fff3e0;

    color: #ef6c00;
}


.medium {

    background: #fffde7;

    color: #827717;
}


.low {

    background: #e8f5e9;

    color: #2e7d32;
}


/* =========================
   STATUS
========================= */

.status {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 7px 12px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;
}


.waiting {

    background: #e3f2fd;

    color: #1565c0;
}


.treated {

    background: #e8f5e9;

    color: #2e7d32;
}


/* =========================
   QUEUE TIME
========================= */

.queue-time {

    color: #666;

    font-size: 13px;

    white-space: nowrap;
}


.queue-time i {

    color: #8a789d;

    margin-right: 6px;
}


/* =========================
   EMPTY QUEUE
========================= */

.no-queue {

    text-align: center;

    padding: 60px 20px !important;

    color: #777;
}


.empty-icon {

    width: 68px;
    height: 68px;

    margin:
        0 auto 15px;

    border-radius: 50%;

    background: #f0eaf6;

    color: #6a1b9a;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 26px;
}


.no-queue strong {

    display: block;

    color: #555;

    font-size: 16px;

    margin-bottom: 6px;
}


/* =========================
   FOOTER
========================= */

.card-footer {

    margin-top: 25px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 15px;
}


.queue-info {

    color: #888;

    font-size: 13px;
}


.queue-info i {

    color: #6a1b9a;

    margin-right: 5px;
}


/* =========================
   BACK BUTTON
========================= */

.back-button {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 11px 20px;

    background: #4b3869;

    color: white;

    text-decoration: none;

    border-radius: 10px;

    font-size: 13px;

    font-weight: 600;

    transition: 0.25s;
}


.back-button:hover {

    background: #38294f;

    transform:
        translateY(-2px);

    box-shadow:
        0 5px 12px
        rgba(56,38,83,0.2);
}


/* =========================
   MOBILE
========================= */

@media (max-width: 900px) {

    .stats {

        grid-template-columns:
            repeat(2, 1fr);
    }

}


@media (max-width: 700px) {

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


    .stats {

        grid-template-columns: 1fr;
    }


    .card {

        padding: 20px;
    }


    .card-header {

        align-items: flex-start;

        flex-direction: column;
    }


    .card-footer {

        align-items: flex-start;

        flex-direction: column;
    }


    .back-button {

        width: 100%;

        justify-content: center;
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

            <i class="fa-solid fa-list-check"></i>

        </div>


        <div>

            <h1>Patient Queue</h1>

            <p>
                Monitor and manage the live patient priority queue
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
     MAIN CONTENT
========================= -->

<div class="container">

```
<!-- =========================
     STATISTICS
========================= -->

<div class="stats">


    <!-- TOTAL -->

    <div class="stat-card">

        <div class="stat-icon purple">

            <i class="fa-solid fa-layer-group"></i>

        </div>


        <div class="stat-info">

            <h3>
                <?php echo $total_queue; ?>
            </h3>

            <p>Total Queue Records</p>

        </div>

    </div>


    <!-- WAITING -->

    <div class="stat-card">

        <div class="stat-icon blue">

            <i class="fa-solid fa-clock"></i>

        </div>


        <div class="stat-info">

            <h3>
                <?php echo $waiting; ?>
            </h3>

            <p>Currently Waiting</p>

        </div>

    </div>


    <!-- CRITICAL -->

    <div class="stat-card">

        <div class="stat-icon red">

            <i class="fa-solid fa-triangle-exclamation"></i>

        </div>


        <div class="stat-info">

            <h3>
                <?php echo $critical; ?>
            </h3>

            <p>Critical Patients</p>

        </div>

    </div>


    <!-- TREATED -->

    <div class="stat-card">

        <div class="stat-icon green">

            <i class="fa-solid fa-circle-check"></i>

        </div>


        <div class="stat-info">

            <h3>
                <?php echo $treated; ?>
            </h3>

            <p>Treated Patients</p>

        </div>

    </div>

</div>



<!-- =========================
     QUEUE CARD
========================= -->

<div class="card">


    <div class="card-header">


        <div class="card-title">

            <div class="card-title-icon">

                <i class="fa-solid fa-users"></i>

            </div>


            <div>

                <h2>Live Queue Monitoring</h2>

                <p>
                    Patients are arranged according to urgency and priority
                </p>

            </div>

        </div>


        <div class="live-indicator">

            <span class="live-dot"></span>

            Live Monitoring

        </div>

    </div>



    <!-- =========================
         TABLE
    ========================= -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Queue ID</th>

                    <th>Patient ID</th>

                    <th>Patient</th>

                    <th>Urgency Score</th>

                    <th>Priority</th>

                    <th>Status</th>

                    <th>Queue Time</th>

                </tr>

            </thead>


            <tbody>


            <?php

            $queue_count = $result
                ? mysqli_num_rows($result)
                : 0;


            if ($queue_count > 0) {


                while ($queue = mysqli_fetch_assoc($result)) {


                    $priority_class =
                        strtolower(
                            $queue["priority_level"]
                        );


                    $status_class =
                        strtolower(
                            $queue["status"]
                        );


                    $full_name =
                        htmlspecialchars(
                            $queue["full_name"]
                        );


                    $initial =
                        strtoupper(
                            substr(
                                $queue["full_name"],
                                0,
                                1
                            )
                        );

            ?>


                <tr>


                    <!-- QUEUE ID -->

                    <td class="queue-id">

                        #<?php
                        echo htmlspecialchars(
                            $queue["queue_id"]
                        );
                        ?>

                    </td>


                    <!-- PATIENT ID -->

                    <td class="patient-id">

                        #<?php
                        echo htmlspecialchars(
                            $queue["patient_id"]
                        );
                        ?>

                    </td>


                    <!-- PATIENT -->

                    <td>

                        <div class="patient-name">

                            <div class="patient-avatar">

                                <?php
                                echo $initial;
                                ?>

                            </div>

                            <?php
                            echo $full_name;
                            ?>

                        </div>

                    </td>


                    <!-- URGENCY SCORE -->

                    <td>

                        <span class="score">

                            <?php
                            echo htmlspecialchars(
                                $queue["urgency_score"]
                            );
                            ?>

                        </span>

                    </td>


                    <!-- PRIORITY -->

                    <td>

                        <span
                            class="priority
                            <?php
                            echo $priority_class;
                            ?>"
                        >

                            <?php

                            if (
                                $queue["priority_level"]
                                == "Critical"
                            ) {

                                echo '<i class="fa-solid fa-triangle-exclamation"></i>';

                            } elseif (
                                $queue["priority_level"]
                                == "High"
                            ) {

                                echo '<i class="fa-solid fa-arrow-up"></i>';

                            } elseif (
                                $queue["priority_level"]
                                == "Medium"
                            ) {

                                echo '<i class="fa-solid fa-minus"></i>';

                            } else {

                                echo '<i class="fa-solid fa-arrow-down"></i>';

                            }

                            ?>

                            <?php
                            echo htmlspecialchars(
                                $queue["priority_level"]
                            );
                            ?>

                        </span>

                    </td>


                    <!-- STATUS -->

                    <td>

                        <span
                            class="status
                            <?php
                            echo $status_class;
                            ?>"
                        >

                            <?php

                            if (
                                $queue["status"]
                                == "waiting"
                            ) {

                                echo '<i class="fa-solid fa-clock"></i>';

                            } else {

                                echo '<i class="fa-solid fa-check"></i>';

                            }

                            ?>

                            <?php
                            echo ucfirst(
                                htmlspecialchars(
                                    $queue["status"]
                                )
                            );
                            ?>

                        </span>

                    </td>


                    <!-- QUEUE TIME -->

                    <td class="queue-time">

                        <i class="fa-regular fa-clock"></i>

                        <?php
                        echo htmlspecialchars(
                            $queue["queue_time"]
                        );
                        ?>

                    </td>


                </tr>


            <?php

                }

            } else {

            ?>


                <tr>

                    <td
                        colspan="7"
                        class="no-queue"
                    >

                        <div class="empty-icon">

                            <i class="fa-solid fa-users-slash"></i>

                        </div>


                        <strong>
                            Queue Is Empty
                        </strong>


                        No patients are currently in the priority queue.

                    </td>

                </tr>


            <?php

            }

            ?>


            </tbody>

        </table>

    </div>



    <!-- =========================
         FOOTER
    ========================= -->

    <div class="card-footer">


        <div class="queue-info">

            <i class="fa-solid fa-circle-info"></i>

            Patients with higher urgency are displayed first.

        </div>


        <a
            href="dashboard.php"
            class="back-button"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Dashboard

        </a>

    </div>


</div>
```

</div>

</body>

</html>
