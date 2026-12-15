<?php

session_start();

include "../includes/db.php";


// Get patient ID
$patient_id = isset($_GET["patient_id"])
    ? intval($_GET["patient_id"])
    : (isset($_POST["patient_id"]) ? intval($_POST["patient_id"]) : 0);


$message = "";
$message_type = "";


// Get logged-in staff ID
$staff_id = isset($_SESSION["user_id"])
    ? intval($_SESSION["user_id"])
    : 1;


// Get patient information
$patient = null;

if ($patient_id > 0) {

    $sql_patient = "SELECT
                        patients.patient_id,
                        users.full_name,
                        users.email
                    FROM patients
                    JOIN users
                        ON patients.user_id = users.user_id
                    WHERE patients.patient_id = '$patient_id'
                    LIMIT 1";

    $result_patient = mysqli_query($conn, $sql_patient);

    if ($result_patient) {
        $patient = mysqli_fetch_assoc($result_patient);
    }
}


// Verify a symptom
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $symptom_id = intval($_POST["symptom_id"]);
    $notes = trim($_POST["notes"]);


    if ($symptom_id <= 0 || $patient_id <= 0) {

        $message = "Invalid patient or symptom information.";
        $message_type = "error";

    } elseif ($notes == "") {

        $message = "Please enter verification notes.";
        $message_type = "error";

    } else {

        // Check if symptom exists for this patient
        $check_sql = "SELECT symptom_id
                      FROM symptoms
                      WHERE symptom_id = '$symptom_id'
                      AND patient_id = '$patient_id'
                      LIMIT 1";

        $check_result = mysqli_query($conn, $check_sql);


        if (!$check_result || mysqli_num_rows($check_result) == 0) {

            $message = "The selected symptom could not be found.";
            $message_type = "error";

        } else {

            // Check whether this symptom has already been verified
            $existing_sql = "SELECT symptom_id
                             FROM symptom_verification
                             WHERE symptom_id = '$symptom_id'
                             AND verified = 1
                             LIMIT 1";

            $existing_result = mysqli_query($conn, $existing_sql);


            if ($existing_result && mysqli_num_rows($existing_result) > 0) {

                $message = "This symptom has already been verified.";
                $message_type = "error";

            } else {

                $sql = "INSERT INTO symptom_verification
                        (
                            symptom_id,
                            staff_id,
                            verified,
                            notes
                        )
                        VALUES
                        (
                            '$symptom_id',
                            '$staff_id',
                            TRUE,
                            '$notes'
                        )";


                if (mysqli_query($conn, $sql)) {

                    $message = "Symptom verified successfully!";
                    $message_type = "success";

                } else {

                    $message = "Error saving verification: "
                             . mysqli_error($conn);

                    $message_type = "error";

                }

            }

        }

    }

}


// Get all patient symptoms
$symptoms = [];

if ($patient_id > 0) {

    $sql_symptoms = "SELECT
                        symptoms.symptom_id,
                        symptoms.symptom_name,
                        symptoms.severity,
                        MAX(symptom_verification.verified) AS verified,
                        MAX(symptom_verification.notes) AS verification_notes
                     FROM symptoms
                     LEFT JOIN symptom_verification
                        ON symptoms.symptom_id =
                           symptom_verification.symptom_id
                     WHERE symptoms.patient_id = '$patient_id'
                     GROUP BY
                        symptoms.symptom_id,
                        symptoms.symptom_name,
                        symptoms.severity
                     ORDER BY symptoms.symptom_id DESC";

    $result_symptoms = mysqli_query($conn, $sql_symptoms);


    if ($result_symptoms) {

        while ($row = mysqli_fetch_assoc($result_symptoms)) {

            $symptoms[] = $row;

        }

    }

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Verify Symptoms | Staff Portal</title>


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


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

            min-height: 100vh;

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

            padding: 20px 6%;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            box-shadow:
                0 4px 18px rgba(0,0,0,0.15);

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

            background:
                rgba(255,255,255,0.14);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 25px;

        }


        .header h1 {

            font-size: 24px;

            margin-bottom: 4px;

        }


        .header p {

            font-size: 13px;

            opacity: 0.85;

        }


        .staff-badge {

            background:
                rgba(255,255,255,0.14);

            border:
                1px solid rgba(255,255,255,0.2);

            padding: 10px 16px;

            border-radius: 30px;

            font-size: 13px;

        }


        /* =========================
           CONTAINER
        ========================== */

        .container {

            max-width: 1200px;

            margin: 30px auto;

            padding: 0 20px;

        }


        /* =========================
           PAGE HEADING
        ========================== */

        .page-heading {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            margin-bottom: 25px;

        }


        .page-heading h2 {

            color: #173c61;

            font-size: 25px;

        }


        .page-heading p {

            color: #718096;

            font-size: 14px;

            margin-top: 5px;

        }


        .patient-badge {

            background: #eaf4ff;

            color: #1976d2;

            padding: 10px 16px;

            border-radius: 30px;

            font-weight: bold;

            font-size: 13px;

            white-space: nowrap;

        }


        /* =========================
           PATIENT CARD
        ========================== */

        .patient-card {

            background: white;

            border:
                1px solid #e4edf5;

            border-radius: 18px;

            padding: 22px;

            margin-bottom: 22px;

            box-shadow:
                0 5px 20px rgba(31,78,121,0.08);

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

        }


        .patient-left {

            display: flex;

            align-items: center;

            gap: 15px;

        }


        .patient-avatar {

            width: 55px;

            height: 55px;

            border-radius: 50%;

            background: #1976d2;

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 20px;

            font-weight: bold;

        }


        .patient-info small {

            display: block;

            color: #8492a0;

            font-size: 12px;

            margin-bottom: 3px;

        }


        .patient-info strong {

            display: block;

            color: #173c61;

            font-size: 17px;

        }


        .patient-info span {

            color: #718096;

            font-size: 12px;

        }


        .patient-status {

            background: #eef7ff;

            color: #1976d2;

            padding: 9px 14px;

            border-radius: 25px;

            font-size: 12px;

            font-weight: bold;

        }


        /* =========================
           MESSAGE
        ========================== */

        .message {

            padding: 14px 18px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-weight: 600;

            font-size: 14px;

            display: flex;

            align-items: center;

            gap: 9px;

        }


        .success {

            background: #e5f7e9;

            color: #267326;

            border:
                1px solid #bce5c4;

        }


        .error {

            background: #ffecec;

            color: #b30000;

            border:
                1px solid #f1c2c2;

        }


        /* =========================
           MAIN CARD
        ========================== */

        .section {

            background: white;

            padding: 25px;

            border-radius: 18px;

            border:
                1px solid #e4edf5;

            box-shadow:
                0 5px 20px rgba(31,78,121,0.08);

        }


        .section-header {

            display: flex;

            align-items: center;

            gap: 12px;

            padding-bottom: 15px;

            margin-bottom: 20px;

            border-bottom:
                1px solid #e5edf3;

        }


        .section-icon {

            width: 42px;

            height: 42px;

            border-radius: 12px;

            background: #eaf4ff;

            color: #1976d2;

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
           TABLE
        ========================== */

        .table-container {

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 850px;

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

            padding: 16px 14px;

            border-bottom:
                1px solid #edf1f4;

            color: #465563;

            font-size: 14px;

            vertical-align: middle;

        }


        tr:hover td {

            background: #f7fbff;

        }


        .symptom-name {

            color: #173c61;

            font-weight: 700;

        }


        /* =========================
           SEVERITY
        ========================== */

        .severity {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            background: #eaf4ff;

            color: #1976d2;

            padding: 7px 12px;

            border-radius: 20px;

            font-weight: bold;

            font-size: 12px;

        }


        /* =========================
           VERIFICATION STATUS
        ========================== */

        .verified {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            background: #e5f7e9;

            color: #267326;

            padding: 7px 12px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

        }


        .not-verified {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            background: #fff4df;

            color: #b56b00;

            padding: 7px 12px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

        }


        /* =========================
           VERIFICATION FORM
        ========================== */

        .verify-form {

            display: flex;

            align-items: center;

            gap: 8px;

        }


        .verify-form input[type="text"] {

            width: 230px;

            padding: 10px 12px;

            border:
                1px solid #ccd8e2;

            border-radius: 9px;

            font-size: 13px;

            background: #fbfdff;

        }


        .verify-form input[type="text"]:focus {

            outline: none;

            border-color: #1976d2;

            background: white;

            box-shadow:
                0 0 0 3px rgba(25,118,210,0.10);

        }


        .verify-button {

            background:
                linear-gradient(
                    135deg,
                    #1976d2,
                    #1f4e79
                );

            color: white;

            border: none;

            padding: 10px 16px;

            border-radius: 9px;

            cursor: pointer;

            font-weight: bold;

            font-size: 13px;

            white-space: nowrap;

            transition: 0.2s;

        }


        .verify-button:hover {

            transform: translateY(-2px);

            box-shadow:
                0 5px 12px rgba(25,118,210,0.2);

        }


        /* =========================
           ALREADY VERIFIED
        ========================== */

        .verified-note {

            margin-top: 7px;

            font-size: 11px;

            color: #718096;

            max-width: 300px;

            line-height: 1.5;

        }


        /* =========================
           EMPTY STATE
        ========================== */

        .empty-state {

            text-align: center;

            padding: 45px 20px;

            color: #8492a0;

        }


        .empty-state-icon {

            width: 65px;

            height: 65px;

            border-radius: 50%;

            background: #eaf4ff;

            color: #1976d2;

            display: flex;

            align-items: center;

            justify-content: center;

            margin: 0 auto 15px;

            font-size: 25px;

        }


        .empty-state h3 {

            color: #173c61;

            margin-bottom: 7px;

        }


        .empty-state p {

            font-size: 13px;

        }


        /* =========================
           BOTTOM ACTIONS
        ========================== */

        .actions {

            margin-top: 22px;

            display: flex;

            gap: 10px;

            flex-wrap: wrap;

        }


        .button {

            text-decoration: none;

            padding: 12px 17px;

            border-radius: 10px;

            font-weight: 600;

            font-size: 13px;

            display: inline-flex;

            align-items: center;

            gap: 8px;

            transition: 0.2s;

        }


        .details-button {

            background: #eaf4ff;

            color: #1976d2;

        }


        .details-button:hover {

            background: #d9ecff;

        }


        .vitals-button {

            background: #edf5fb;

            color: #1f4e79;

        }


        .vitals-button:hover {

            background: #dceaf4;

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

        @media (max-width: 800px) {

            .patient-card {

                align-items: flex-start;

                flex-direction: column;

            }


            .patient-status {

                align-self: flex-start;

            }

        }


        @media (max-width: 650px) {

            .header {

                flex-direction: column;

                align-items: flex-start;

                padding: 18px 20px;

            }


            .page-heading {

                flex-direction: column;

                align-items: flex-start;

            }


            .verify-form {

                flex-direction: column;

                align-items: stretch;

            }


            .verify-form input[type="text"] {

                width: 100%;

            }


            .verify-button {

                width: 100%;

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


            .patient-card {

                padding: 18px;

            }


            .header h1 {

                font-size: 20px;

            }

        }

    </style>

</head>


<body>


<!-- HEADER -->

<header class="header">

    <div class="header-left">

        <div class="header-icon">

            <i class="fa-solid fa-user-doctor"></i>

        </div>


        <div>

            <h1>Verify Patient Symptoms</h1>

            <p>
                Confirm and record reported patient symptoms
            </p>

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

                <i class="fa-solid fa-circle-check"></i>

                Symptom Verification

            </h2>


            <p>

                Review each symptom and confirm the patient's report.

            </p>

        </div>


        <?php if ($patient_id > 0) { ?>

            <div class="patient-badge">

                <i class="fa-solid fa-id-card"></i>

                Patient #<?php echo $patient_id; ?>

            </div>

        <?php } ?>

    </div>



    <!-- PATIENT -->

    <?php if ($patient) { ?>

        <div class="patient-card">


            <div class="patient-left">

                <div class="patient-avatar">

                    <?php

                    echo strtoupper(
                        substr($patient["full_name"], 0, 1)
                    );

                    ?>

                </div>


                <div class="patient-info">

                    <small>Patient being assessed</small>

                    <strong>

                        <?php
                        echo htmlspecialchars(
                            $patient["full_name"]
                        );
                        ?>

                    </strong>


                    <span>

                        <i class="fa-solid fa-envelope"></i>

                        <?php
                        echo htmlspecialchars(
                            $patient["email"]
                        );
                        ?>

                    </span>

                </div>

            </div>


            <div class="patient-status">

                <i class="fa-solid fa-clipboard-check"></i>

                Assessment in Progress

            </div>


        </div>

    <?php } ?>



    <!-- MESSAGE -->

    <?php if ($message != "") { ?>

        <div class="message <?php echo $message_type; ?>">

            <?php if ($message_type == "success") { ?>

                <i class="fa-solid fa-circle-check"></i>

            <?php } else { ?>

                <i class="fa-solid fa-circle-exclamation"></i>

            <?php } ?>


            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php } ?>



    <!-- SYMPTOMS -->

    <div class="section">


        <div class="section-header">

            <div class="section-icon">

                <i class="fa-solid fa-notes-medical"></i>

            </div>


            <div>

                <h2>Reported Symptoms</h2>

                <p>

                    Review and verify symptoms submitted by the patient.

                </p>

            </div>

        </div>



        <?php if (count($symptoms) > 0) { ?>


            <div class="table-container">

                <table>


                    <thead>

                        <tr>

                            <th>Symptom</th>

                            <th>Severity</th>

                            <th>Verification Status</th>

                            <th>Verification Action</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php foreach ($symptoms as $row) { ?>


                        <tr>


                            <!-- SYMPTOM -->

                            <td>

                                <span class="symptom-name">

                                    <i class="fa-solid fa-notes-medical"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $row["symptom_name"]
                                    );
                                    ?>

                                </span>

                            </td>



                            <!-- SEVERITY -->

                            <td>

                                <span class="severity">

                                    <i class="fa-solid fa-gauge-high"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $row["severity"]
                                    );
                                    ?>/5

                                </span>

                            </td>



                            <!-- STATUS -->

                            <td>

                                <?php if ($row["verified"] == 1) { ?>


                                    <span class="verified">

                                        <i class="fa-solid fa-circle-check"></i>

                                        Verified

                                    </span>


                                <?php } else { ?>


                                    <span class="not-verified">

                                        <i class="fa-solid fa-clock"></i>

                                        Pending Verification

                                    </span>


                                <?php } ?>

                            </td>



                            <!-- ACTION -->

                            <td>


                                <?php if ($row["verified"] == 1) { ?>


                                    <div class="verified">

                                        <i class="fa-solid fa-check-double"></i>

                                        Already Verified

                                    </div>


                                    <?php if (!empty($row["verification_notes"])) { ?>

                                        <div class="verified-note">

                                            <strong>Notes:</strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $row["verification_notes"]
                                            );
                                            ?>

                                        </div>

                                    <?php } ?>


                                <?php } else { ?>


                                    <form
                                        method="POST"
                                        class="verify-form"
                                    >


                                        <input
                                            type="hidden"
                                            name="patient_id"
                                            value="<?php echo $patient_id; ?>"
                                        >


                                        <input
                                            type="hidden"
                                            name="symptom_id"
                                            value="<?php echo $row["symptom_id"]; ?>"
                                        >


                                        <input
                                            type="text"
                                            name="notes"
                                            placeholder="Verification notes..."
                                            required
                                        >


                                        <button
                                            type="submit"
                                            class="verify-button"
                                        >

                                            <i class="fa-solid fa-check"></i>

                                            Verify

                                        </button>


                                    </form>


                                <?php } ?>


                            </td>


                        </tr>


                    <?php } ?>


                    </tbody>

                </table>

            </div>


        <?php } else { ?>


            <div class="empty-state">

                <div class="empty-state-icon">

                    <i class="fa-solid fa-notes-medical"></i>

                </div>


                <h3>No Symptoms Found</h3>


                <p>

                    No symptoms have been recorded for this patient yet.

                </p>

            </div>


        <?php } ?>



        <!-- ACTIONS -->

        <div class="actions">


            <a
                class="button details-button"
                href="patient_details.php?patient_id=<?php echo $patient_id; ?>"
            >

                <i class="fa-solid fa-user-injured"></i>

                Patient Details

            </a>


            <a
                class="button vitals-button"
                href="record_vitals.php?patient_id=<?php echo $patient_id; ?>"
            >

                <i class="fa-solid fa-heart-pulse"></i>

                Record Vital Signs

            </a>


            <a
                class="button back-button"
                href="dashboard.php"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Back to Dashboard

            </a>


        </div>


    </div>


</div>



<footer>

    <strong>
        Live Symptom Patient Priority Queue System
    </strong>

    <br>

    Staff Patient Management Portal

</footer>


</body>

</html>