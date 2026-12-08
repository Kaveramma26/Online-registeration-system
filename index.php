
<?php
// ------------------------------------
// ONLINE APPLICATION FORM
// Server-side processing using PHP
// ------------------------------------

$errors = [];

$data = [
    "name" => "",
    "email" => "",
    "phone" => "",
    "dob" => "",
    "gender" => "",
    "course" => "",
    "notes" => ""
];

$submitted = false;

function clean($value) {
    return trim($value ?? "");
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$courses = ["BCA", "BBA", "B.Com", "Engineering"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    foreach ($data as $key => $value) {
        $data[$key] = clean($_POST[$key] ?? "");
    }

    // Server-side validation
    if ($data["name"] === "") {
        $errors[] = "Please enter your full name.";
    }

    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (!preg_match('/^[0-9]{10}$/', $data["phone"])) {
        $errors[] = "Phone number must contain exactly 10 digits.";
    }

    if ($data["course"] === "" ||
        !in_array($data["course"], $courses, true)) {
        $errors[] = "Please select a valid course.";
    }

    if (strlen($data["notes"]) > 200) {
        $errors[] = "Additional notes cannot exceed 200 characters.";
    }

    // Successful submission
    if (empty($errors)) {

        $submitted = true;

        // Save the application outside the public website folder
        $entry = date("Y-m-d H:i:s") . " | " .
                 implode(" | ", array_values($data)) . PHP_EOL;

        @file_put_contents(
            sys_get_temp_dir() . DIRECTORY_SEPARATOR . "applications.txt",
            $entry,
            FILE_APPEND | LOCK_EX
        );
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration | ApplyNow</title>

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script defer src="script.js"></script>
</head>

<body>

<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="brand">
            Apply<span>Now.</span>
        </a>

        <div class="header-note">
            Student Registration Portal
        </div>
    </div>
</header>

<main class="main-container">

    <section class="intro-section">
        <span class="eyebrow">YOUR NEXT CHAPTER STARTS HERE</span>

        <h1>Online Application <span>Form</span></h1>

        <p>
            Take the first step towards your future.
            Complete the application form with your details.
        </p>
    </section>

    <?php if (!empty($errors)): ?>
        <div class="alert error" role="alert">
            <strong>Please check the following:</strong>

            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>


    <?php if ($submitted): ?>

        <section class="success-card" id="result">

            <div class="success-icon">✓</div>

            <span class="eyebrow">APPLICATION RECEIVED</span>

            <h2>Thank you, <?= e($data["name"]) ?>!</h2>

            <p class="success-message">
                Your application has been submitted successfully.
                Please review the details below.
            </p>

            <div class="result-card">

                <h3>Submitted Details</h3>

                <div class="details-list">

                    <div class="detail-row">
                        <span>Full Name</span>
                        <strong><?= e($data["name"]) ?></strong>
                    </div>

                    <div class="detail-row">
                        <span>Email Address</span>
                        <strong><?= e($data["email"]) ?></strong>
                    </div>

                    <div class="detail-row">
                        <span>Phone Number</span>
                        <strong><?= e($data["phone"]) ?></strong>
                    </div>

                    <div class="detail-row">
                        <span>Date of Birth</span>
                        <strong><?= e($data["dob"] ?: "-") ?></strong>
                    </div>

                    <div class="detail-row">
                        <span>Gender</span>
                        <strong><?= e($data["gender"] ?: "-") ?></strong>
                    </div>

                    <div class="detail-row">
                        <span>Selected Course</span>
                        <strong><?= e($data["course"]) ?></strong>
                    </div>

                    <div class="detail-row">
                        <span>Additional Notes</span>
                        <strong><?= e($data["notes"] ?: "-") ?></strong>
                    </div>

                </div>

            </div>

            <div class="result-actions">
                <button type="button" class="btn primary-btn" id="printBtn">
                    Print Application
                </button>

                <a href="index.php" class="btn secondary-btn">
                    New Application
                </a>
            </div>

        </section>

    <?php else: ?>

        <section class="form-card">

            <div class="form-heading">
                <div>
                    <span class="eyebrow">APPLICATION DETAILS</span>
                    <h2>Personal Information</h2>
                </div>

                <span class="required-note">* Required fields</span>
            </div>

            <form method="POST" id="appForm" novalidate>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label for="name">Full Name <span>*</span></label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your full name"
                            value="<?= e($data["name"]) ?>"
                            required
                        >

                        <small class="err" data-for="name"></small>
                    </div>


                    <div class="form-group">
                        <label for="email">Email Address <span>*</span></label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="example@email.com"
                            value="<?= e($data["email"]) ?>"
                            required
                        >

                        <small class="err" data-for="email"></small>
                    </div>


                    <div class="form-group">
                        <label for="phone">Phone Number <span>*</span></label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            maxlength="10"
                            placeholder="10-digit mobile number"
                            value="<?= e($data["phone"]) ?>"
                            required
                        >

                        <small class="err" data-for="phone"></small>
                    </div>


                    <div class="form-group">
                        <label for="dob">Date of Birth</label>

                        <input
                            type="date"
                            id="dob"
                            name="dob"
                            value="<?= e($data["dob"]) ?>"
                        >
                    </div>


                    <div class="form-group">
                        <label for="course">Select Course <span>*</span></label>

                        <select id="course" name="course" required>
                            <option value="">Choose your course</option>

                            <?php foreach ($courses as $course): ?>
                                <option
                                    value="<?= e($course) ?>"
                                    <?= $data["course"] === $course ? "selected" : "" ?>
                                >
                                    <?= e($course) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>

                        <small class="err" data-for="course"></small>
                    </div>


                    <div class="form-group full-width">
                        <label>Gender</label>

                        <div class="gender-options">

                            <?php foreach (["Female", "Male", "Other"] as $gender): ?>

                                <label class="gender-option">
                                    <input
                                        type="radio"
                                        name="gender"
                                        value="<?= e($gender) ?>"
                                        <?= $data["gender"] === $gender ? "checked" : "" ?>
                                    >
                                    <span><?= e($gender) ?></span>
                                </label>

                            <?php endforeach; ?>

                        </div>
                    </div>


                    <div class="form-group full-width">
                        <div class="notes-heading">
                            <label for="notes">Additional Notes</label>
                            <small id="count">0/200</small>
                        </div>

                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            maxlength="200"
                            placeholder="Write any additional information here..."
                        ><?= e($data["notes"]) ?></textarea>
                    </div>

                </div>

                <div class="form-footer">

                    <p>
                        Please review your information before submitting.
                    </p>

                    <button type="submit" class="btn primary-btn">
                        Submit Application
                        <span>→</span>
                    </button>

                </div>

            </form>

        </section>

    <?php endif; ?>

</main>

<footer class="site-footer">
    <p>ApplyNow – Online Student Registration</p>
    <span>Designed for a smoother application experience.</span>
</footer>

</body>
</html>
