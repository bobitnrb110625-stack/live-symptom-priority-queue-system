<?php

include "../includes/db.php";

$patient_id = isset($_GET["patient_id"])
    ? intval($_GET["patient_id"])
    : (isset($_POST["patient_id"]) ? intval($_POST["patient_id"]) : 0);

$message = "";
$message_type = "";


// Get patient information
$patient = null;

if ($patient_id > 0) {

    $patient_sql = "SELECT
                        patients.patient_id,
                        users.full_name
                    FROM patients
                    JOIN users
                        ON patients.user_id = users.user_id
                    WHERE patients.patient_id = '$patient_id'
                    LIMIT 1";

    $patient_result = mysqli_query($conn, $patient_sql);

    if ($patient_result) {
        $patient = mysqli_fetch_assoc($patient_result);
    }
}


// Save vital signs
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_id = intval($_POST["patient_id"]);
    $temperature = trim($_POST["temperature"]);
    $blood_pressure = trim($_POST["blood_pressure"]);
    $heart_rate = intval($_POST["heart_rate"]);
    $oxygen_level = intval($_POST["oxygen_level"]);


    // Basic validation
    if ($patient_id <= 0) {

        $message = "Please provide a valid patient ID.";
        $message_type = "error";

    } elseif ($temperature === "" || $blood_pressure === "" ||
              $heart_rate === 0 || $oxygen_level === 0) {

        $message = "Please fill in all vital sign fields.";
        $message_type = "error";

    } elseif ($heart_rate < 20 || $heart_rate > 250) {

        $message = "Please enter a valid heart rate.";
        $message_type = "error";

    } elseif ($oxygen_level < 50 || $oxygen_level > 100) {

        $message = "Please enter a valid oxygen level between 50% and 100%.";
        $message_type = "error";

    } else {

        // Confirm patient exists
        $check_patient = mysqli_query(
            $conn,
            "SELECT patient_id FROM patients
             WHERE patient_id = '$patient_id'
             LIMIT 1"
        );


        if (!$check_patient || mysqli_num_rows($check_patient) == 0) {

            $message = "Patient not found.";
            $message_type = "error";

        } else {

            $sql = "INSERT INTO vitals
                    (
                        patient_id,
                        temperature,
                        blood_pressure,
                        heart_rate,
                        oxygen_level
                    )
                    VALUES
                    (
                        '$patient_id',
                        '$temperature',
                        '$blood_pressure',
                        '$heart_rate',
                        '$oxygen_level'
                    )";


            if (mysqli_query($conn, $sql)) {

                $message = "Vital signs recorded successfully!";
                $message_type = "success";

            } else {

                $message = "Error saving vital signs: " . mysqli_error($conn);
                $message_type = "error";

            }

        }

    }

}


// Get latest recorded vitals
$latest_vitals = null;

if ($patient_id > 0) {

    $latest_sql = "SELECT
                       temperature,
                       blood_pressure,
                       heart_rate,
                       oxygen_level,
                       recorded_at
                   FROM vitals
                   WHERE patient_id = '$patient_id'
                   ORDER BY recorded_at DESC
                   LIMIT 1";

    $latest_result = mysqli_query($conn, $latest_sql);

    if ($latest_result) {
        $latest_vitals = mysqli_fetch_assoc($latest_result);
    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Record Vital Signs | Staff Portal</title>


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
           MAIN CONTAINER
        ========================== */

        .container {

            max-width: 1100px;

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

            gap: 20px;

            margin-bottom: 25px;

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
           MAIN GRID
        ========================== */

        .content-grid {

            display: grid;

            grid-template-columns: 1.5fr 1fr;

            gap: 22px;

            align-items: start;

        }


        /* =========================
           CARDS
        ========================== */

        .card {

            background: white;

            border-radius: 18px;

            padding: 25px;

            border:
                1px solid #e4edf5;

            box-shadow:
                0 5px 20px rgba(31,78,121,0.08);

        }


        .card-header {

            display: flex;

            align-items: center;

            gap: 12px;

            padding-bottom: 15px;

            margin-bottom: 22px;

            border-bottom:
                1px solid #e5edf3;

        }


        .card-icon {

            width: 42px;

            height: 42px;

            border-radius: 12px;

            background: #eaf4ff;

            color: #1976d2;

            display: flex;

            align-items: center;

            justify-content: center;

        }


        .card-header h2 {

            color: #173c61;

            font-size: 19px;

        }


        .card-header p {

            color: #8492a0;

            font-size: 12px;

            margin-top: 3px;

        }


        /* =========================
           PATIENT DISPLAY
        ========================== */

        .patient-display {

            background:
                linear-gradient(
                    135deg,
                    #eef7ff,
                    #f8fbfe
                );

            border:
                1px solid #dceaf4;

            border-radius: 14px;

            padding: 17px;

            margin-bottom: 22px;

            display: flex;

            align-items: center;

            gap: 14px;

        }


        .patient-avatar {

            width: 48px;

            height: 48px;

            border-radius: 50%;

            background: #1976d2;

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 19px;

            font-weight: bold;

        }


        .patient-display small {

            color: #718096;

            display: block;

            margin-bottom: 3px;

        }


        .patient-display strong {

            color: #173c61;

            font-size: 16px;

        }


        /* =========================
           FORM
        ========================== */

        .form-group {

            margin-bottom: 20px;

        }


        label {

            display: flex;

            align-items: center;

            gap: 7px;

            font-weight: 600;

            color: #40505d;

            margin-bottom: 8px;

            font-size: 14px;

        }


        label i {

            color: #1976d2;

        }


        input {

            width: 100%;

            padding: 13px 14px;

            border:
                1px solid #ccd8e2;

            border-radius: 10px;

            font-size: 15px;

            color: #263238;

            background: #fbfdff;

            transition: 0.2s;

        }


        input:focus {

            outline: none;

            border-color: #1976d2;

            background: white;

            box-shadow:
                0 0 0 3px rgba(25,118,210,0.10);

        }


        .hint {

            font-size: 12px;

            color: #8492a0;

            margin-top: 6px;

        }


        /* =========================
           VITAL INPUT GRID
        ========================== */

        .vital-input-grid {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 18px;

        }


        /* =========================
           SAVE BUTTON
        ========================== */

        .save-button {

            width: 100%;

            border: none;

            background:
                linear-gradient(
                    135deg,
                    #1976d2,
                    #1f4e79
                );

            color: white;

            padding: 14px;

            border-radius: 10px;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;

            margin-top: 5px;

            transition: 0.2s;

        }


        .save-button:hover {

            transform: translateY(-2px);

            box-shadow:
                0 7px 18px rgba(25,118,210,0.25);

        }


        .save-button i {

            margin-right: 7px;

        }


        /* =========================
           MESSAGES
        ========================== */

        .message {

            padding: 14px 16px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-size: 14px;

            font-weight: 600;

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
           LATEST VITALS
        ========================== */

        .latest-grid {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 12px;

        }


        .latest-box {

            background: #f8fbfe;

            border:
                1px solid #e1ebf3;

            border-radius: 12px;

            padding: 15px;

            text-align: center;

        }


        .latest-box i {

            color: #1976d2;

            font-size: 18px;

            margin-bottom: 7px;

        }


        .latest-box small {

            display: block;

            color: #8492a0;

            font-size: 11px;

            text-transform: uppercase;

            margin-bottom: 5px;

        }


        .latest-box strong {

            color: #173c61;

            font-size: 17px;

        }


        .recorded {

            text-align: center;

            background: #f5f8fa;

            border-radius: 9px;

            padding: 10px;

            margin-top: 14px;

            color: #718096;

            font-size: 12px;

        }


        /* =========================
           INFORMATION BOX
        ========================== */

        .info-box {

            background: #eef7ff;

            border-left:
                4px solid #1976d2;

            border-radius: 10px;

            padding: 16px;

            margin-top: 20px;

        }


        .info-box h3 {

            color: #173c61;

            font-size: 14px;

            margin-bottom: 7px;

        }


        .info-box p {

            color: #607080;

            font-size: 12px;

            line-height: 1.6;

        }


        /* =========================
           ACTION BUTTONS
        ========================== */

        .actions {

            margin-top: 22px;

            display: flex;

            flex-direction: column;

            gap: 10px;

        }


        .button {

            text-decoration: none;

            padding: 12px 16px;

            border-radius: 10px;

            font-weight: 600;

            font-size: 13px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            transition: 0.2s;

        }


        .verify-button {

            background: #eaf4ff;

            color: #1976d2;

        }


        .verify-button:hover {

            background: #d9ecff;

        }


        .details-button {

            background: #edf5fb;

            color: #1f4e79;

        }


        .details-button:hover {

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

        @media (max-width: 850px) {

            .content-grid {

                grid-template-columns: 1fr;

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


            .vital-input-grid {

                grid-template-columns: 1fr;

            }

        }


        @media (max-width: 450px) {

            .container {

                padding: 0 12px;

            }


            .card {

                padding: 18px;

            }


            .latest-grid {

                grid-template-columns: 1fr;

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

            <i class="fa-solid fa-heart-pulse"></i>

        </div>


        <div>

            <h1>Record Vital Signs</h1>

            <p>
                Live Symptom Patient Priority Queue System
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

                <i class="fa-solid fa-stethoscope"></i>

                Patient Vital Assessment

            </h2>


            <p>

                Record the patient's latest vital signs for clinical verification.

            </p>

        </div>


        <?php if ($patient_id > 0) { ?>

            <div class="patient-badge">

                <i class="fa-solid fa-id-card"></i>

                Patient #<?php echo $patient_id; ?>

            </div>

        <?php } ?>

    </div>



    <div class="content-grid">


        <!-- RECORD VITALS -->

        <div class="card">


            <div class="card-header">

                <div class="card-icon">

                    <i class="fa-solid fa-heart-pulse"></i>

                </div>


                <div>

                    <h2>Enter Vital Signs</h2>

                    <p>
                        Record accurate measurements
                    </p>

                </div>

            </div>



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



            <?php if ($patient) { ?>

                <div class="patient-display">

                    <div class="patient-avatar">

                        <?php

                        echo strtoupper(
                            substr($patient["full_name"], 0, 1)
                        );

                        ?>

                    </div>


                    <div>

                        <small>Recording vitals for</small>

                        <strong>

                            <?php
                            echo htmlspecialchars(
                                $patient["full_name"]
                            );
                            ?>

                        </strong>

                    </div>

                </div>

            <?php } ?>



            <form method="POST">


                <input
                    type="hidden"
                    name="patient_id"
                    value="<?php echo $patient_id; ?>"
                >



                <div class="vital-input-grid">


                    <!-- TEMPERATURE -->

                    <div class="form-group">

                        <label>

                            <i class="fa-solid fa-temperature-half"></i>

                            Temperature (°C)

                        </label>


                        <input
                            type="number"
                            step="0.1"
                            name="temperature"
                            placeholder="e.g. 36.5"
                            required
                        >


                        <div class="hint">

                            Enter body temperature.

                        </div>

                    </div>



                    <!-- BLOOD PRESSURE -->

                    <div class="form-group">

                        <label>

                            <i class="fa-solid fa-heart"></i>

                            Blood Pressure

                        </label>


                        <input
                            type="text"
                            name="blood_pressure"
                            placeholder="e.g. 120/80"
                            required
                        >


                        <div class="hint">

                            Enter systolic/diastolic reading.

                        </div>

                    </div>



                    <!-- HEART RATE -->

                    <div class="form-group">

                        <label>

                            <i class="fa-solid fa-heart-pulse"></i>

                            Heart Rate (bpm)

                        </label>


                        <input
                            type="number"
                            name="heart_rate"
                            min="20"
                            max="250"
                            placeholder="e.g. 75"
                            required
                        >


                        <div class="hint">

                            Beats per minute.

                        </div>

                    </div>



                    <!-- OXYGEN -->

                    <div class="form-group">

                        <label>

                            <i class="fa-solid fa-lungs"></i>

                            Oxygen Level (%)

                        </label>


                        <input
                            type="number"
                            name="oxygen_level"
                            min="50"
                            max="100"
                            placeholder="e.g. 98"
                            required
                        >


                        <div class="hint">

                            Oxygen saturation level.

                        </div>

                    </div>


                </div>



                <button
                    type="submit"
                    class="save-button"
                >

                    <i class="fa-solid fa-floppy-disk"></i>

                    Save Vital Signs

                </button>


            </form>


        </div>



        <!-- RIGHT SIDE -->

        <div>


            <!-- LATEST VITALS -->

            <div class="card">


                <div class="card-header">

                    <div class="card-icon">

                        <i class="fa-solid fa-chart-line"></i>

                    </div>


                    <div>

                        <h2>Latest Reading</h2>

                        <p>
                            Most recent vital signs
                        </p>

                    </div>

                </div>



                <?php if ($latest_vitals) { ?>

                    <div class="latest-grid">


                        <div class="latest-box">

                            <i class="fa-solid fa-temperature-half"></i>

                            <small>Temperature</small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $latest_vitals["temperature"]
                                );
                                ?>

                                °C

                            </strong>

                        </div>



                        <div class="latest-box">

                            <i class="fa-solid fa-heart"></i>

                            <small>Blood Pressure</small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $latest_vitals["blood_pressure"]
                                );
                                ?>

                            </strong>

                        </div>



                        <div class="latest-box">

                            <i class="fa-solid fa-heart-pulse"></i>

                            <small>Heart Rate</small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $latest_vitals["heart_rate"]
                                );
                                ?>

                                bpm

                            </strong>

                        </div>



                        <div class="latest-box">

                            <i class="fa-solid fa-lungs"></i>

                            <small>Oxygen</small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $latest_vitals["oxygen_level"]
                                );
                                ?>%

                            </strong>

                        </div>


                    </div>


                    <div class="recorded">

                        <i class="fa-regular fa-clock"></i>

                        Last recorded:

                        <?php
                        echo htmlspecialchars(
                            $latest_vitals["recorded_at"]
                        );
                        ?>

                    </div>


                <?php } else { ?>

                    <div class="info-box">

                        <h3>

                            <i class="fa-solid fa-circle-info"></i>

                            No Previous Reading

                        </h3>


                        <p>

                            No vital signs have been recorded
                            for this patient yet. Enter the
                            patient's current measurements above.

                        </p>

                    </div>

                <?php } ?>


            </div>



            <!-- INFORMATION -->

            <div class="card" style="margin-top: 22px;">


                <div class="card-header">

                    <div class="card-icon">

                        <i class="fa-solid fa-shield-heart"></i>

                    </div>


                    <div>

                        <h2>Clinical Note</h2>

                        <p>
                            Important information
                        </p>

                    </div>

                </div>


                <div class="info-box" style="margin-top: 0;">

                    <h3>

                        <i class="fa-solid fa-user-doctor"></i>

                        Staff Verification

                    </h3>


                    <p>

                        Vital signs should be measured accurately
                        and recorded by authorized healthcare staff.
                        These readings support patient assessment
                        and priority verification.

                    </p>

                </div>


                <!-- ACTIONS -->

                <div class="actions">


                    <a
                        href="verify_symptoms.php?patient_id=<?php echo $patient_id; ?>"
                        class="button verify-button"
                    >

                        <i class="fa-solid fa-circle-check"></i>

                        Verify Symptoms

                    </a>


                    <a
                        href="patient_details.php?patient_id=<?php echo $patient_id; ?>"
                        class="button details-button"
                    >

                        <i class="fa-solid fa-user-injured"></i>

                        Patient Details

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