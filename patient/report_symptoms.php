<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "patient") {

    header("Location: login.php");
    exit();

}

include "../includes/db.php";


/* GET LOGGED-IN USER */

$user_id = $_SESSION["user_id"];


/* GET PATIENT INFORMATION */

$patient_sql = "SELECT * FROM patients WHERE user_id = '$user_id'";

$patient_result = mysqli_query($conn, $patient_sql);


if (!$patient_result || mysqli_num_rows($patient_result) == 0) {

    die("Patient details not found. Please complete your patient registration first.");

}


$patient = mysqli_fetch_assoc($patient_result);

$patient_id = $patient["patient_id"];


/* MESSAGES */

$success = false;
$error = "";


/* SUBMIT SYMPTOMS */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["symptom_name"]) && isset($_POST["severity"])) {

        $symptoms = $_POST["symptom_name"];
        $severities = $_POST["severity"];


        if (count($symptoms) > 0) {

            $all_saved = true;


            for ($i = 0; $i < count($symptoms); $i++) {

                $symptom_name = trim($symptoms[$i]);
                $severity = $severities[$i];


                if ($symptom_name == "" || $severity == "") {

                    continue;

                }


                $sql = "INSERT INTO symptoms
                        (patient_id, symptom_name, severity)
                        VALUES
                        ('$patient_id', '$symptom_name', '$severity')";


                if (!mysqli_query($conn, $sql)) {

                    $all_saved = false;

                }

            }


            if ($all_saved) {

                $success = true;

            } else {

                $error = "Some symptoms could not be saved. Please try again.";

            }

        } else {

            $error = "Please enter at least one symptom.";

        }

    } else {

        $error = "Please enter at least one symptom.";

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

```
<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Report Symptoms | Live Symptom Queue</title>


<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

    * {

        margin: 0;

        padding: 0;

        box-sizing: border-box;

    }


    body {

        font-family: Arial, sans-serif;

        background:
            linear-gradient(
                135deg,
                #eef5fb,
                #f7f9fc
            );

        min-height: 100vh;

        color: #263238;

        padding: 30px 20px;

    }


    /* MAIN CONTAINER */

    .page-container {

        width: 100%;

        max-width: 1050px;

        margin: auto;

    }


    /* TOP NAVIGATION */

    .topbar {

        background:
            linear-gradient(
                135deg,
                #173c61,
                #1f4e79,
                #286090
            );

        color: white;

        border-radius: 18px;

        padding: 18px 25px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        margin-bottom: 25px;

        box-shadow:
            0 10px 30px rgba(31,78,121,0.15);

    }


    .brand {

        display: flex;

        align-items: center;

        gap: 12px;

    }


    .brand-icon {

        width: 42px;

        height: 42px;

        border-radius: 12px;

        background: rgba(255,255,255,0.14);

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 19px;

    }


    .brand h3 {

        font-size: 16px;

    }


    .brand p {

        font-size: 11px;

        color: rgba(255,255,255,0.7);

        margin-top: 3px;

    }


    .top-links {

        display: flex;

        gap: 10px;

    }


    .top-links a {

        color: white;

        text-decoration: none;

        font-size: 13px;

        padding: 9px 13px;

        border-radius: 8px;

        background: rgba(255,255,255,0.1);

    }


    .top-links a:hover {

        background: rgba(255,255,255,0.2);

    }


    /* MAIN GRID */

    .content-grid {

        display: grid;

        grid-template-columns: 1fr 320px;

        gap: 25px;

        align-items: start;

    }


    /* FORM CARD */

    .form-card {

        background: white;

        border-radius: 18px;

        padding: 35px;

        box-shadow:
            0 10px 30px rgba(31,78,121,0.09);

    }


    .page-heading {

        display: flex;

        align-items: center;

        gap: 15px;

        margin-bottom: 10px;

    }


    .heading-icon {

        width: 52px;

        height: 52px;

        border-radius: 14px;

        background: #e8f3ff;

        color: #1976d2;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 23px;

    }


    .page-heading h1 {

        color: #1f4e79;

        font-size: 27px;

    }


    .heading-subtitle {

        color: #7b8794;

        font-size: 14px;

        line-height: 1.6;

        margin-bottom: 25px;

    }


    /* PATIENT ID */

    .patient-info {

        background:
            linear-gradient(
                135deg,
                #f3f8fd,
                #f8fbfe
            );

        border: 1px solid #e1ebf4;

        border-radius: 12px;

        padding: 15px 18px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        margin-bottom: 25px;

    }


    .patient-info-left {

        display: flex;

        align-items: center;

        gap: 12px;

    }


    .patient-info-icon {

        width: 38px;

        height: 38px;

        background: #1976d2;

        color: white;

        border-radius: 10px;

        display: flex;

        align-items: center;

        justify-content: center;

    }


    .patient-info small {

        color: #7b8794;

        display: block;

        font-size: 11px;

        margin-bottom: 3px;

    }


    .patient-info strong {

        color: #1f4e79;

        font-size: 15px;

    }


    .patient-id {

        color: #1976d2;

        font-weight: bold;

    }


    /* MESSAGES */

    .message {

        padding: 14px 16px;

        border-radius: 10px;

        margin-bottom: 20px;

        display: flex;

        align-items: center;

        gap: 10px;

        font-size: 14px;

        font-weight: bold;

    }


    .success-message {

        background: #eaf8ef;

        color: #20743b;

        border: 1px solid #c9ecd5;

    }


    .error-message {

        background: #fff0f0;

        color: #b30000;

        border: 1px solid #ffd0d0;

    }


    /* SECTION TITLE */

    .section-title {

        display: flex;

        justify-content: space-between;

        align-items: center;

        margin-bottom: 15px;

    }


    .section-title h2 {

        color: #37474f;

        font-size: 18px;

    }


    .symptom-count {

        background: #e8f3ff;

        color: #1976d2;

        padding: 6px 10px;

        border-radius: 20px;

        font-size: 12px;

        font-weight: bold;

    }


    /* SYMPTOM CARD */

    .symptom {

        background: #f9fbfd;

        border: 1px solid #e1e7ed;

        border-radius: 13px;

        padding: 20px;

        margin-bottom: 15px;

        position: relative;

        animation: fadeIn 0.3s ease;

    }


    @keyframes fadeIn {

        from {

            opacity: 0;

            transform: translateY(8px);

        }

        to {

            opacity: 1;

            transform: translateY(0);

        }

    }


    .symptom-number {

        position: absolute;

        top: 15px;

        right: 15px;

        background: #e8f3ff;

        color: #1976d2;

        width: 28px;

        height: 28px;

        border-radius: 50%;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 12px;

        font-weight: bold;

    }


    .form-group {

        margin-bottom: 18px;

    }


    .form-group:last-child {

        margin-bottom: 0;

    }


    .form-group label {

        display: block;

        color: #37474f;

        font-weight: bold;

        font-size: 13px;

        margin-bottom: 8px;

    }


    .input-wrapper {

        position: relative;

    }


    .input-wrapper i {

        position: absolute;

        left: 14px;

        top: 50%;

        transform: translateY(-50%);

        color: #8a9aaa;

    }


    .form-group input,
    .form-group select {

        width: 100%;

        padding: 13px 42px;

        border: 1px solid #d5dfe7;

        border-radius: 9px;

        font-size: 14px;

        outline: none;

        background: white;

        transition: 0.3s;

    }


    .form-group select {

        padding-left: 14px;

    }


    .form-group input:focus,
    .form-group select:focus {

        border-color: #1976d2;

        box-shadow:
            0 0 0 4px rgba(25,118,210,0.07);

    }


    /* REMOVE BUTTON */

    .remove-button {

        position: absolute;

        top: 15px;

        right: 52px;

        border: none;

        background: #fff0f0;

        color: #c62828;

        width: 28px;

        height: 28px;

        border-radius: 7px;

        cursor: pointer;

        display: none;

    }


    .remove-button:hover {

        background: #ffe0e0;

    }


    /* ADD BUTTON */

    .add-button {

        width: 100%;

        padding: 13px;

        border: 2px dashed #9fc5e8;

        border-radius: 9px;

        background: #f8fbff;

        color: #1976d2;

        font-size: 14px;

        font-weight: bold;

        cursor: pointer;

        margin: 5px 0 15px;

        transition: 0.3s;

    }


    .add-button:hover {

        background: #eef6ff;

        border-color: #1976d2;

    }


    /* SUBMIT BUTTON */

    .submit-button {

        width: 100%;

        padding: 15px;

        border: none;

        border-radius: 9px;

        background:
            linear-gradient(
                135deg,
                #1976d2,
                #1f4e79
            );

        color: white;

        font-size: 16px;

        font-weight: bold;

        cursor: pointer;

        box-shadow:
            0 8px 18px rgba(25,118,210,0.2);

        transition: 0.3s;

    }


    .submit-button:hover {

        transform: translateY(-2px);

        box-shadow:
            0 12px 25px rgba(25,118,210,0.3);

    }


    /* SIDE CARDS */

    .side-card {

        background: white;

        border-radius: 16px;

        padding: 24px;

        margin-bottom: 18px;

        box-shadow:
            0 8px 25px rgba(31,78,121,0.08);

    }


    .side-card h3 {

        color: #1f4e79;

        font-size: 17px;

        margin-bottom: 15px;

    }


    .side-item {

        display: flex;

        align-items: flex-start;

        gap: 12px;

        margin-bottom: 15px;

    }


    .side-item:last-child {

        margin-bottom: 0;

    }


    .side-item-icon {

        width: 34px;

        height: 34px;

        min-width: 34px;

        border-radius: 9px;

        background: #eaf4ff;

        color: #1976d2;

        display: flex;

        align-items: center;

        justify-content: center;

    }


    .side-item strong {

        display: block;

        color: #37474f;

        font-size: 13px;

        margin-bottom: 3px;

    }


    .side-item span {

        color: #7b8794;

        font-size: 12px;

        line-height: 1.5;

    }


    /* SEVERITY GUIDE */

    .severity {

        display: flex;

        align-items: center;

        justify-content: space-between;

        padding: 9px 0;

        border-bottom: 1px solid #edf0f2;

    }


    .severity:last-child {

        border-bottom: none;

    }


    .severity-name {

        color: #56636d;

        font-size: 13px;

    }


    .severity-number {

        width: 26px;

        height: 26px;

        border-radius: 50%;

        display: flex;

        align-items: center;

        justify-content: center;

        background: #f0f3f6;

        color: #52606b;

        font-size: 12px;

        font-weight: bold;

    }


    /* CALCULATE */

    .calculate-button {

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 9px;

        width: 100%;

        padding: 14px;

        margin-top: 15px;

        border: 2px solid #1976d2;

        border-radius: 9px;

        background: white;

        color: #1976d2;

        font-size: 14px;

        font-weight: bold;

        text-decoration: none;

        transition: 0.3s;

    }


    .calculate-button:hover {

        background: #eef6ff;

    }


    /* BOTTOM LINKS */

    .bottom-links {

        display: flex;

        justify-content: center;

        gap: 20px;

        margin-top: 20px;

    }


    .bottom-links a {

        color: #68757f;

        text-decoration: none;

        font-size: 13px;

    }


    .bottom-links a:hover {

        color: #1976d2;

    }


    /* RESPONSIVE */

    @media (max-width: 850px) {

        .content-grid {

            grid-template-columns: 1fr;

        }

        .side-column {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 18px;

        }

        .side-card {

            margin-bottom: 0;

        }

    }


    @media (max-width: 650px) {

        body {

            padding: 15px;

        }

        .topbar {

            padding: 15px;

        }

        .top-links a {

            padding: 8px;

        }

        .top-links span {

            display: none;

        }

        .form-card {

            padding: 25px 20px;

        }

        .side-column {

            grid-template-columns: 1fr;

        }

        .page-heading h1 {

            font-size: 23px;

        }

        .patient-info {

            align-items: flex-start;

            gap: 10px;

        }

    }

</style>
```

</head>

<body>

<div class="page-container">

```
<!-- TOP BAR -->

<div class="topbar">

    <div class="brand">

        <div class="brand-icon">

            <i class="fa-solid fa-heart-pulse"></i>

        </div>

        <div>

            <h3>
                Live Symptom Queue
            </h3>

            <p>
                Patient Portal
            </p>

        </div>

    </div>


    <div class="top-links">

        <a href="dashboard.php">

            <i class="fa-solid fa-house"></i>

            <span>Dashboard</span>

        </a>

        <a href="logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </div>

</div>


<div class="content-grid">


    <!-- MAIN FORM -->

    <div class="form-card">


        <div class="page-heading">

            <div class="heading-icon">

                <i class="fa-solid fa-notes-medical"></i>

            </div>

            <div>

                <h1>
                    Report Your Symptoms
                </h1>

            </div>

        </div>


        <p class="heading-subtitle">

            Tell us how you are feeling. Your symptoms will
            help the system calculate your urgency level
            and determine your position in the patient queue.

        </p>


        <!-- PATIENT INFORMATION -->

        <div class="patient-info">

            <div class="patient-info-left">

                <div class="patient-info-icon">

                    <i class="fa-solid fa-user"></i>

                </div>

                <div>

                    <small>
                        Registered Patient
                    </small>

                    <strong>
                        <?php echo htmlspecialchars($_SESSION["full_name"] ?? "Patient"); ?>
                    </strong>

                </div>

            </div>


            <div class="patient-id">

                ID #<?php echo $patient_id; ?>

            </div>

        </div>


        <!-- MESSAGES -->

        <?php if ($success) { ?>

            <div class="message success-message">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    All symptoms were saved successfully.
                </span>

            </div>

        <?php } ?>


        <?php if ($error != "") { ?>

            <div class="message error-message">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    <?php echo htmlspecialchars($error); ?>
                </span>

            </div>

        <?php } ?>


        <!-- SYMPTOM SECTION -->

        <div class="section-title">

            <h2>
                Your Symptoms
            </h2>

            <span
                class="symptom-count"
                id="symptomCount"
            >
                1 Symptom
            </span>

        </div>


        <form
            method="POST"
            id="symptomForm"
            onsubmit="submitSymptoms()"
        >


            <!-- SYMPTOMS -->

            <div id="symptoms">


                <div class="symptom">


                    <div class="symptom-number">
                        1
                    </div>


                    <button
                        type="button"
                        class="remove-button"
                        onclick="removeSymptom(this)"
                    >

                        <i class="fa-solid fa-xmark"></i>

                    </button>


                    <div class="form-group">

                        <label>
                            Symptom
                        </label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-stethoscope"></i>

                            <input
                                type="text"
                                name="symptom_name[]"
                                placeholder="e.g. Headache, chest pain, fever"
                                required
                            >

                        </div>

                    </div>


                    <div class="form-group">

                        <label>
                            Severity
                        </label>

                        <select
                            name="severity[]"
                            required
                        >

                            <option value="">
                                Select symptom severity
                            </option>

                            <option value="1">
                                1 - Mild
                            </option>

                            <option value="2">
                                2 - Moderate
                            </option>

                            <option value="3">
                                3 - Severe
                            </option>

                            <option value="4">
                                4 - Very Severe
                            </option>

                            <option value="5">
                                5 - Critical
                            </option>

                        </select>

                    </div>


                </div>


            </div>


            <!-- ADD SYMPTOM -->

            <button
                type="button"
                class="add-button"
                onclick="addSymptom()"
            >

                <i class="fa-solid fa-plus"></i>

                Add Another Symptom

            </button>


            <!-- SUBMIT -->

            <button
                type="submit"
                class="submit-button"
                id="submitButton"
            >

                <i class="fa-solid fa-floppy-disk"></i>

                Save Symptoms

            </button>


        </form>


        <!-- CALCULATE SCORE -->

        <a
            href="calculate_score.php"
            class="calculate-button"
        >

            <i class="fa-solid fa-chart-line"></i>

            Calculate Urgency Score

        </a>


        <!-- BOTTOM LINKS -->

        <div class="bottom-links">

            <a href="dashboard.php">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Dashboard

            </a>

            <a href="logout.php">

                <i class="fa-solid fa-right-from-bracket"></i>

                Logout

            </a>

        </div>


    </div>


    <!-- SIDE COLUMN -->

    <div class="side-column">


        <!-- HOW IT WORKS -->

        <div class="side-card">

            <h3>

                <i class="fa-solid fa-circle-info"></i>

                How It Works

            </h3>


            <div class="side-item">

                <div class="side-item-icon">

                    <i class="fa-solid fa-pen"></i>

                </div>

                <div>

                    <strong>
                        1. Report
                    </strong>

                    <span>
                        Enter the symptoms you are experiencing.
                    </span>

                </div>

            </div>


            <div class="side-item">

                <div class="side-item-icon">

                    <i class="fa-solid fa-chart-simple"></i>

                </div>

                <div>

                    <strong>
                        2. Calculate
                    </strong>

                    <span>
                        The system calculates your urgency score.
                    </span>

                </div>

            </div>


            <div class="side-item">

                <div class="side-item-icon">

                    <i class="fa-solid fa-list-ol"></i>

                </div>

                <div>

                    <strong>
                        3. Prioritize
                    </strong>

                    <span>
                        Your priority is determined based on severity.
                    </span>

                </div>

            </div>


            <div class="side-item">

                <div class="side-item-icon">

                    <i class="fa-solid fa-user-doctor"></i>

                </div>

                <div>

                    <strong>
                        4. Verification
                    </strong>

                    <span>
                        A nurse or doctor verifies your symptoms.
                    </span>

                </div>

            </div>

        </div>


        <!-- SEVERITY GUIDE -->

        <div class="side-card">

            <h3>

                <i class="fa-solid fa-gauge-high"></i>

                Severity Guide

            </h3>


            <div class="severity">

                <span class="severity-name">
                    Mild
                </span>

                <span class="severity-number">
                    1
                </span>

            </div>


            <div class="severity">

                <span class="severity-name">
                    Moderate
                </span>

                <span class="severity-number">
                    2
                </span>

            </div>


            <div class="severity">

                <span class="severity-name">
                    Severe
                </span>

                <span class="severity-number">
                    3
                </span>

            </div>


            <div class="severity">

                <span class="severity-name">
                    Very Severe
                </span>

                <span class="severity-number">
                    4
                </span>

            </div>


            <div class="severity">

                <span class="severity-name">
                    Critical
                </span>

                <span class="severity-number">
                    5
                </span>

            </div>

        </div>


        <!-- IMPORTANT -->

        <div class="side-card">

            <h3>

                <i class="fa-solid fa-shield-heart"></i>

                Important

            </h3>

            <p style="
                color:#7b8794;
                font-size:13px;
                line-height:1.7;
            ">

                Please provide accurate information about
                your symptoms. Your reported symptoms will
                be reviewed and verified by healthcare staff.

            </p>

        </div>


    </div>


</div>
```

</div>

<script>


/* ADD SYMPTOM */

function addSymptom() {

    const symptoms =
        document.getElementById("symptoms");


    const newSymptom =
        document.createElement("div");


    newSymptom.className = "symptom";


    newSymptom.innerHTML = `

        <div class="symptom-number"></div>

        <button
            type="button"
            class="remove-button"
            onclick="removeSymptom(this)"
        >

            <i class="fa-solid fa-xmark"></i>

        </button>


        <div class="form-group">

            <label>
                Symptom
            </label>

            <div class="input-wrapper">

                <i class="fa-solid fa-stethoscope"></i>

                <input
                    type="text"
                    name="symptom_name[]"
                    placeholder="Enter another symptom"
                    required
                >

            </div>

        </div>


        <div class="form-group">

            <label>
                Severity
            </label>

            <select
                name="severity[]"
                required
            >

                <option value="">
                    Select symptom severity
                </option>

                <option value="1">
                    1 - Mild
                </option>

                <option value="2">
                    2 - Moderate
                </option>

                <option value="3">
                    3 - Severe
                </option>

                <option value="4">
                    4 - Very Severe
                </option>

                <option value="5">
                    5 - Critical
                </option>

            </select>

        </div>

    `;


    symptoms.appendChild(newSymptom);


    updateSymptoms();

}


/* REMOVE SYMPTOM */

function removeSymptom(button) {

    const symptom =
        button.parentElement;


    const allSymptoms =
        document.querySelectorAll(".symptom");


    if (allSymptoms.length <= 1) {

        alert("At least one symptom is required.");

        return;

    }


    symptom.remove();


    updateSymptoms();

}


/* UPDATE NUMBERS */

function updateSymptoms() {

    const allSymptoms =
        document.querySelectorAll(".symptom");


    allSymptoms.forEach(function(symptom, index) {

        const number =
            symptom.querySelector(".symptom-number");

        number.textContent =
            index + 1;


        const removeButton =
            symptom.querySelector(".remove-button");


        if (allSymptoms.length > 1) {

            removeButton.style.display = "flex";

            removeButton.style.alignItems = "center";

            removeButton.style.justifyContent = "center";

        } else {

            removeButton.style.display = "none";

        }

    });


    const count =
        document.getElementById("symptomCount");


    if (allSymptoms.length === 1) {

        count.textContent = "1 Symptom";

    } else {

        count.textContent =
            allSymptoms.length + " Symptoms";

    }

}


/* SUBMIT BUTTON */

function submitSymptoms() {

    const button =
        document.getElementById("submitButton");


    button.innerHTML =
        '<i class="fa-solid fa-spinner fa-spin"></i> Saving Symptoms...';


    button.disabled = true;

}


</script>

</body>

</html>
