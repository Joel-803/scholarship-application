<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card confirmation">
        <p class="eyebrow">Hunter Devs / Scholarships</p>
        <div class="success-icon" aria-hidden="true">&#10003;</div>
        <h1>Form Submitted Successfully!</h1>
        <?php
            // Extract data from the form array.
            $firstName = $_POST["fName"];
            $lastName = $_POST["lName"];
            $email = $_POST["user_email"];

            // Escape user input before displaying it as HTML.
            $firstName = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');
            $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

            // Display the submitted information (no email is sent by this demo).
            echo "<p class='intro'>Thank you, $firstName. Your submitted email address is:</p>";
            echo "<p class='email-display'>$email</p>";
        ?>
        <a class="button" href="scholarship.html">Back to Form</a>
    </main>
</body>
</html>
