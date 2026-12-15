<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit();
}

include "../includes/db.php";

/* GET REGISTERED PATIENTS */

$sql = "SELECT
            patients.patient_id,
            users.full_name,
            users.email,
            patients.age,
            patients.gender,
            patients.contact
        FROM patients
        JOIN users ON patients.user_id = users.user_id
        ORDER BY patients.patient_id DESC";

$result = mysqli_query($conn, $sql);

$patient_count = $result ? mysqli_num_rows($result) : 0;

/* TOTAL PATIENT USERS */

$registered_users_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users WHERE role = 'patient'"
);

$registered_users = mysqli_fetch_assoc($registered_users_query)["total"];

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registered Patients | Admin</title>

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
    background: linear-gradient(135deg, #382653, #4b3869);
    color: white;
    padding: 28px 40px;
    box-shadow: 0 5px 20px rgba(56, 38, 83, 0.18);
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

    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.2);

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

/* ADMIN BADGE */

.admin-badge {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.18);

    padding: 9px 14px;
    border-radius: 25px;

    font-size: 13px;
    white-space: nowrap;
}

.admin-badge i {
    margin-right: 6px;
}

/* =========================
   MAIN CONTAINER
========================= */

.container {
    max-width: 1250px;
    margin: 35px auto;
    padding: 0 20px;
}

/* =========================
   TOP STATISTICS
========================= */

.stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 22px;

    display: flex;
    align-items: center;
    gap: 16px;

    box-shadow: 0 6px 20px rgba(0,0,0,0.06);

    border: 1px solid #eeeaf3;

    transition: 0.25s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.09);
}

.stat-icon {
    width: 52px;
    height: 52px;

    border-radius: 14px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 21px;
}

.stat-icon.purple {
    background: #f0eaf6;
    color: #6a1b9a;
}

.stat-icon.blue {
    background: #eaf2ff;
    color: #315fa8;
}

.stat-info h3 {
    margin: 0;
    font-size: 24px;
    color: #382653;
}

.stat-info p {
    margin: 4px 0 0;
    font-size: 13px;
    color: #777;
}

/* =========================
   MAIN CARD
========================= */

.card {
    background: white;
    border-radius: 18px;
    padding: 28px;

    box-shadow: 0 7px 25px rgba(0,0,0,0.06);

    border: 1px solid #eeeaf3;
}

/* CARD HEADER */

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-bottom: 25px;

    gap: 20px;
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

/* PATIENT COUNT */

.patient-count {
    background: #f0eaf6;
    color: #6a1b9a;

    padding: 9px 15px;

    border-radius: 25px;

    font-size: 13px;
    font-weight: bold;

    white-space: nowrap;
}

/* =========================
   TABLE
========================= */

.table-container {
    overflow-x: auto;
    border: 1px solid #eeeaf3;
    border-radius: 13px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

thead th {
    background: #4b3869;
    color: white;

    padding: 15px 16px;

    text-align: left;

    font-size: 13px;
    font-weight: 600;

    white-space: nowrap;
}

thead th:first-child {
    border-top-left-radius: 12px;
}

thead th:last-child {
    border-top-right-radius: 12px;
}

tbody td {
    padding: 15px 16px;

    border-bottom: 1px solid #eee;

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

    font-weight: bold;
    font-size: 13px;

    flex-shrink: 0;
}

/* =========================
   EMAIL
========================= */

.email {
    color: #666;
}

.email i {
    color: #8a789d;
    margin-right: 6px;
}

/* =========================
   AGE
========================= */

.age-badge {
    background: #f6f4f8;

    padding: 6px 10px;

    border-radius: 8px;

    font-size: 12px;

    color: #555;
}

/* =========================
   GENDER
========================= */

.gender {
    display: inline-flex;
    align-items: center;
    gap: 5px;

    background: #f0eaf6;

    color: #6a1b9a;

    padding: 6px 11px;

    border-radius: 20px;

    font-size: 12px;
    font-weight: 600;
}

/* =========================
   CONTACT
========================= */

.contact {
    color: #555;
}

.contact i {
    color: #6a1b9a;
    margin-right: 6px;
}

/* =========================
   EMPTY STATE
========================= */

.no-patients {
    text-align: center;
    padding: 55px 20px !important;
    color: #777;
}

.empty-icon {
    width: 65px;
    height: 65px;

    margin: 0 auto 15px;

    border-radius: 50%;

    background: #f0eaf6;
    color: #6a1b9a;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 25px;
}

.no-patients strong {
    display: block;
    color: #555;
    font-size: 16px;
    margin-bottom: 6px;
}

/* =========================
   FOOTER ACTIONS
========================= */

.card-footer {
    margin-top: 25px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    gap: 15px;
}

.info-text {
    color: #888;
    font-size: 13px;
}

.info-text i {
    color: #6a1b9a;
    margin-right: 5px;
}

/* BACK BUTTON */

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
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(56,38,83,0.2);
}

/* =========================
   MOBILE
========================= */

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

    .patient-count {
        align-self: flex-start;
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
            <i class="fa-solid fa-users"></i>
        </div>

        <div>

            <h1>Registered Patients</h1>

            <p>
                View patients registered in the Live-Symptom Priority Queue System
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
<!-- STATISTICS -->

<div class="stats">

    <div class="stat-card">

        <div class="stat-icon purple">
            <i class="fa-solid fa-hospital-user"></i>
        </div>

        <div class="stat-info">

            <h3>
                <?php echo $patient_count; ?>
            </h3>

            <p>Registered Patients</p>

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon blue">
            <i class="fa-solid fa-user-check"></i>
        </div>

        <div class="stat-info">

            <h3>
                <?php echo $registered_users; ?>
            </h3>

            <p>Patient Accounts</p>

        </div>

    </div>

</div>


<!-- PATIENT CARD -->

<div class="card">

    <div class="card-header">

        <div class="card-title">

            <div class="card-title-icon">

                <i class="fa-solid fa-hospital-user"></i>

            </div>

            <div>

                <h2>Patient Directory</h2>

                <p>
                    Patient information currently stored in the system
                </p>

            </div>

        </div>


        <div class="patient-count">

            <i class="fa-solid fa-users"></i>

            <?php echo $patient_count; ?> Patients

        </div>

    </div>


    <!-- TABLE -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Patient ID</th>

                    <th>Patient</th>

                    <th>Email</th>

                    <th>Age</th>

                    <th>Gender</th>

                    <th>Contact</th>

                </tr>

            </thead>


            <tbody>

            <?php

            if ($patient_count > 0) {

                while ($patient = mysqli_fetch_assoc($result)) {

                    $full_name = htmlspecialchars($patient["full_name"]);

                    $email = htmlspecialchars($patient["email"]);

                    $age = htmlspecialchars($patient["age"]);

                    $gender = htmlspecialchars($patient["gender"]);

                    $contact = htmlspecialchars($patient["contact"]);

                    $patient_id = htmlspecialchars($patient["patient_id"]);

                    $initial = strtoupper(substr($patient["full_name"], 0, 1));

            ?>

                <tr>

                    <!-- PATIENT ID -->

                    <td class="patient-id">

                        #<?php echo $patient_id; ?>

                    </td>


                    <!-- NAME -->

                    <td>

                        <div class="patient-name">

                            <div class="patient-avatar">

                                <?php echo $initial; ?>

                            </div>

                            <?php echo $full_name; ?>

                        </div>

                    </td>


                    <!-- EMAIL -->

                    <td class="email">

                        <i class="fa-solid fa-envelope"></i>

                        <?php echo $email; ?>

                    </td>


                    <!-- AGE -->

                    <td>

                        <span class="age-badge">

                            <?php echo $age; ?> years

                        </span>

                    </td>


                    <!-- GENDER -->

                    <td>

                        <span class="gender">

                            <i class="fa-solid fa-user"></i>

                            <?php echo $gender; ?>

                        </span>

                    </td>


                    <!-- CONTACT -->

                    <td class="contact">

                        <i class="fa-solid fa-phone"></i>

                        <?php echo $contact; ?>

                    </td>

                </tr>

            <?php

                }

            } else {

            ?>

                <tr>

                    <td colspan="6" class="no-patients">

                        <div class="empty-icon">

                            <i class="fa-solid fa-user-slash"></i>

                        </div>

                        <strong>No Registered Patients</strong>

                        No patients have been registered in the system yet.

                    </td>

                </tr>

            <?php

            }

            ?>

            </tbody>

        </table>

    </div>


    <!-- FOOTER -->

    <div class="card-footer">

        <div class="info-text">

            <i class="fa-solid fa-circle-info"></i>

            Patient information is displayed from the system database.

        </div>


        <a href="dashboard.php" class="back-button">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Dashboard

        </a>

    </div>

</div>
```

</div>

</body>

</html>
