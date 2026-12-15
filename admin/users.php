<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {

    header("Location: login.php");
    exit();

}

include "../includes/db.php";


/* ==========================================
   GET ALL USERS
========================================== */

$sql = "SELECT
            user_id,
            full_name,
            email,
            role
        FROM users
        ORDER BY user_id DESC";

$result = mysqli_query($conn, $sql);


/* ==========================================
   COUNT USERS BY ROLE
========================================== */

$total_users_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users"
);

$total_users = mysqli_fetch_assoc(
    $total_users_query
)["total"];


$patient_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM users
     WHERE role = 'patient'"
);

$total_patients = mysqli_fetch_assoc(
    $patient_query
)["total"];


$nurse_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM users
     WHERE role = 'nurse'"
);

$total_nurses = mysqli_fetch_assoc(
    $nurse_query
)["total"];


$admin_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM users
     WHERE role = 'admin'"
);

$total_admins = mysqli_fetch_assoc(
    $admin_query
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

    <title>Manage Users | Admin</title>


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

            width: 45px;

            height: 45px;

            border-radius: 13px;

            background:
                rgba(255,255,255,0.13);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 19px;
        }


        .brand h1 {

            font-size: 18px;

            margin-bottom: 3px;
        }


        .brand p {

            font-size: 11px;

            color: rgba(255,255,255,0.72);
        }


        .admin-badge {

            display: flex;

            align-items: center;

            gap: 8px;

            background:
                rgba(255,255,255,0.12);

            border:
                1px solid rgba(255,255,255,0.12);

            padding: 8px 13px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: bold;
        }


        /* ==========================================
           MAIN
        ========================================== */

        .container {

            max-width: 1200px;

            width: 92%;

            margin: 35px auto 50px;
        }


        /* ==========================================
           PAGE INTRO
        ========================================== */

        .page-intro {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            margin-bottom: 25px;
        }


        .intro-text h2 {

            color: #382653;

            font-size: 26px;

            margin-bottom: 7px;
        }


        .intro-text p {

            color: #777;

            font-size: 13px;

            line-height: 1.6;
        }


        .dashboard-button {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            text-decoration: none;

            background: #4b3869;

            color: white;

            padding: 11px 17px;

            border-radius: 10px;

            font-size: 13px;

            font-weight: bold;

            transition: 0.25s;
        }


        .dashboard-button:hover {

            background: #382653;

            transform: translateY(-2px);
        }


        /* ==========================================
           SUMMARY CARDS
        ========================================== */

        .summary {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 15px;

            margin-bottom: 25px;
        }


        .summary-card {

            background: white;

            border: 1px solid #eee;

            border-radius: 15px;

            padding: 19px;

            display: flex;

            align-items: center;

            gap: 13px;

            box-shadow:
                0 6px 18px rgba(0,0,0,0.04);

            transition: 0.25s;
        }


        .summary-card:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 10px 25px rgba(75,56,105,0.09);
        }


        .summary-icon {

            width: 43px;

            height: 43px;

            min-width: 43px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 16px;
        }


        .summary-total .summary-icon {

            background: #f0e7f6;

            color: #6a1b9a;
        }


        .summary-patient .summary-icon {

            background: #e8f1fb;

            color: #1565c0;
        }


        .summary-nurse .summary-icon {

            background: #e8f7ed;

            color: #2e7d32;
        }


        .summary-admin .summary-icon {

            background: #fdeaea;

            color: #c62828;
        }


        .summary-card strong {

            display: block;

            color: #382653;

            font-size: 21px;

            margin-bottom: 3px;
        }


        .summary-card span {

            color: #85858a;

            font-size: 11px;
        }


        /* ==========================================
           MAIN CARD
        ========================================== */

        .card {

            background: white;

            border-radius: 20px;

            border: 1px solid #eee;

            box-shadow:
                0 8px 25px rgba(0,0,0,0.05);

            overflow: hidden;
        }


        /* ==========================================
           CARD HEADER
        ========================================== */

        .card-header {

            padding: 25px 28px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;

            border-bottom: 1px solid #eee;

            background:
                linear-gradient(
                    135deg,
                    #ffffff,
                    #fbf9fc
                );
        }


        .card-title {

            display: flex;

            align-items: center;

            gap: 12px;
        }


        .card-title-icon {

            width: 42px;

            height: 42px;

            border-radius: 11px;

            background: #f0e7f6;

            color: #6a1b9a;

            display: flex;

            align-items: center;

            justify-content: center;
        }


        .card-title h2 {

            color: #382653;

            font-size: 18px;

            margin-bottom: 3px;
        }


        .card-title p {

            color: #888;

            font-size: 11px;
        }


        .user-count {

            background: #f0e7f6;

            color: #6a1b9a;

            padding: 8px 13px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: bold;

            white-space: nowrap;
        }


        /* ==========================================
           TABLE
        ========================================== */

        .table-container {

            overflow-x: auto;
        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 700px;
        }


        th {

            background: #4b3869;

            color: white;

            padding: 14px 18px;

            text-align: left;

            font-size: 11px;

            text-transform: uppercase;

            letter-spacing: 0.5px;
        }


        td {

            padding: 16px 18px;

            border-bottom:
                1px solid #eee;

            font-size: 13px;

            color: #444;

            vertical-align: middle;
        }


        tbody tr {

            transition: 0.2s;
        }


        tbody tr:hover {

            background: #fbf9fd;
        }


        tbody tr:last-child td {

            border-bottom: none;
        }


        /* ==========================================
           USER ID
        ========================================== */

        .user-id {

            color: #6a1b9a;

            font-weight: bold;

            font-size: 12px;
        }


        /* ==========================================
           USER PROFILE
        ========================================== */

        .user-profile {

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .user-avatar {

            width: 35px;

            height: 35px;

            min-width: 35px;

            border-radius: 50%;

            background:
                linear-gradient(
                    135deg,
                    #6a1b9a,
                    #4b3869
                );

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 13px;

            font-weight: bold;
        }


        .user-name {

            font-weight: bold;

            color: #382653;
        }


        /* ==========================================
           EMAIL
        ========================================== */

        .email {

            color: #666;

            font-size: 12px;
        }


        .email i {

            color: #9a7cad;

            margin-right: 6px;
        }


        /* ==========================================
           ROLE BADGES
        ========================================== */

        .role {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 6px 11px;

            border-radius: 20px;

            font-size: 10px;

            font-weight: bold;
        }


        .patient {

            background: #e8f1fb;

            color: #1565c0;
        }


        .nurse {

            background: #e8f7ed;

            color: #2e7d32;
        }


        .admin {

            background: #f0e7f6;

            color: #6a1b9a;
        }


        .unknown {

            background: #f1f1f1;

            color: #666;
        }


        /* ==========================================
           EMPTY STATE
        ========================================== */

        .no-users {

            text-align: center;

            padding: 60px 20px;

            color: #888;
        }


        .no-users-icon {

            width: 65px;

            height: 65px;

            margin: 0 auto 15px;

            border-radius: 50%;

            background: #f3eef7;

            color: #6a1b9a;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 25px;
        }


        .no-users h3 {

            color: #382653;

            font-size: 16px;

            margin-bottom: 6px;
        }


        .no-users p {

            font-size: 12px;
        }


        /* ==========================================
           FOOTER ACTION
        ========================================== */

        .footer-action {

            padding: 20px 28px;

            border-top: 1px solid #eee;

            background: #fcfbfd;
        }


        .back-button {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding: 10px 17px;

            background: #4b3869;

            color: white;

            text-decoration: none;

            border-radius: 9px;

            font-size: 12px;

            font-weight: bold;

            transition: 0.25s;
        }


        .back-button:hover {

            background: #382653;

            transform: translateY(-2px);
        }


        /* ==========================================
           MOBILE
        ========================================== */

        @media (max-width: 950px) {

            .summary {

                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 700px) {

            .header {

                padding: 15px 4%;
            }


            .brand h1 {

                font-size: 15px;
            }


            .brand p {

                display: none;
            }


            .admin-badge {

                display: none;
            }


            .container {

                width: 94%;

                margin-top: 25px;
            }


            .page-intro {

                flex-direction: column;

                align-items: flex-start;
            }


            .dashboard-button {

                width: 100%;

                justify-content: center;
            }


            .card-header {

                padding: 20px;

                flex-direction: column;

                align-items: flex-start;
            }


            .footer-action {

                padding: 18px 20px;
            }


            .back-button {

                width: 100%;

                justify-content: center;
            }

        }


        @media (max-width: 520px) {

            .summary {

                grid-template-columns: 1fr;
            }


            .intro-text h2 {

                font-size: 22px;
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

            <i class="fa-solid fa-users-gear"></i>

        </div>


        <div>

            <h1>Live Symptom Queue</h1>

            <p>Administration Portal</p>

        </div>

    </div>


    <div class="admin-badge">

        <i class="fa-solid fa-user-shield"></i>

        ADMINISTRATOR

    </div>


</header>



<!-- ==========================================
     MAIN
========================================== -->

<main class="container">


    <!-- PAGE INTRO -->

    <div class="page-intro">


        <div class="intro-text">

            <h2>Manage Users</h2>

            <p>

                View and monitor all users registered
                in the patient priority queue system.

            </p>

        </div>


        <a
            href="dashboard.php"
            class="dashboard-button"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Dashboard

        </a>


    </div>



    <!-- ==========================================
         USER SUMMARY
    ========================================== -->

    <section class="summary">


        <!-- TOTAL -->

        <div class="summary-card summary-total">

            <div class="summary-icon">

                <i class="fa-solid fa-users"></i>

            </div>


            <div>

                <strong>
                    <?php echo $total_users; ?>
                </strong>

                <span>Total Users</span>

            </div>

        </div>



        <!-- PATIENTS -->

        <div class="summary-card summary-patient">

            <div class="summary-icon">

                <i class="fa-solid fa-hospital-user"></i>

            </div>


            <div>

                <strong>
                    <?php echo $total_patients; ?>
                </strong>

                <span>Patients</span>

            </div>

        </div>



        <!-- NURSES -->

        <div class="summary-card summary-nurse">

            <div class="summary-icon">

                <i class="fa-solid fa-user-nurse"></i>

            </div>


            <div>

                <strong>
                    <?php echo $total_nurses; ?>
                </strong>

                <span>Staff / Nurses</span>

            </div>

        </div>



        <!-- ADMINS -->

        <div class="summary-card summary-admin">

            <div class="summary-icon">

                <i class="fa-solid fa-user-shield"></i>

            </div>


            <div>

                <strong>
                    <?php echo $total_admins; ?>
                </strong>

                <span>Administrators</span>

            </div>

        </div>


    </section>



    <!-- ==========================================
         USER TABLE
    ========================================== -->

    <section class="card">


        <div class="card-header">


            <div class="card-title">


                <div class="card-title-icon">

                    <i class="fa-solid fa-list"></i>

                </div>


                <div>

                    <h2>User List</h2>

                    <p>
                        All registered system accounts
                    </p>

                </div>


            </div>


            <div class="user-count">

                <?php echo $total_users; ?>

                Registered Users

            </div>


        </div>



        <!-- TABLE -->

        <div class="table-container">

            <table>


                <thead>

                    <tr>

                        <th>User ID</th>

                        <th>Full Name</th>

                        <th>Email Address</th>

                        <th>Role</th>

                    </tr>

                </thead>


                <tbody>


                <?php

                if ($total_users > 0) {

                    while ($user = mysqli_fetch_assoc($result)) {

                        $role = strtolower(
                            $user["role"]
                        );


                        /* Role icon */

                        if ($role == "patient") {

                            $role_icon =
                                "fa-hospital-user";

                            $role_class =
                                "patient";

                        } elseif ($role == "nurse") {

                            $role_icon =
                                "fa-user-nurse";

                            $role_class =
                                "nurse";

                        } elseif ($role == "admin") {

                            $role_icon =
                                "fa-user-shield";

                            $role_class =
                                "admin";

                        } else {

                            $role_icon =
                                "fa-user";

                            $role_class =
                                "unknown";

                        }


                        /* First letter */

                        $first_letter =
                            strtoupper(
                                substr(
                                    $user["full_name"],
                                    0,
                                    1
                                )
                            );

                ?>

                    <tr>


                        <!-- USER ID -->

                        <td>

                            <span class="user-id">

                                #<?php
                                echo $user["user_id"];
                                ?>

                            </span>

                        </td>



                        <!-- NAME -->

                        <td>

                            <div class="user-profile">


                                <div class="user-avatar">

                                    <?php
                                    echo htmlspecialchars(
                                        $first_letter
                                    );
                                    ?>

                                </div>


                                <span class="user-name">

                                    <?php

                                    echo htmlspecialchars(
                                        $user["full_name"]
                                    );

                                    ?>

                                </span>


                            </div>

                        </td>



                        <!-- EMAIL -->

                        <td>

                            <span class="email">

                                <i class="fa-solid fa-envelope"></i>

                                <?php

                                echo htmlspecialchars(
                                    $user["email"]
                                );

                                ?>

                            </span>

                        </td>



                        <!-- ROLE -->

                        <td>

                            <span
                                class="role
                                <?php
                                echo $role_class;
                                ?>"
                            >

                                <i
                                    class="fa-solid
                                    <?php
                                    echo $role_icon;
                                    ?>"
                                ></i>


                                <?php

                                echo ucfirst(
                                    htmlspecialchars(
                                        $user["role"]
                                    )
                                );

                                ?>

                            </span>

                        </td>


                    </tr>


                <?php

                    }

                } else {

                ?>

                    <tr>

                        <td
                            colspan="4"
                            class="no-users"
                        >

                            <div class="no-users-icon">

                                <i class="fa-solid fa-users-slash"></i>

                            </div>


                            <h3>

                                No Users Found

                            </h3>


                            <p>

                                No users have been registered
                                in the system yet.

                            </p>

                        </td>

                    </tr>

                <?php

                }

                ?>


                </tbody>


            </table>

        </div>



        <!-- FOOTER -->

        <div class="footer-action">


            <a
                href="dashboard.php"
                class="back-button"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Back to Dashboard

            </a>


        </div>


    </section>



</main>


</body>

</html>