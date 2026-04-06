<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $to = "mayaninternationalwoodworks@gmail.com";
    $subject = "New Contact Message - Mayan International Wood Work";

    $body = "You received a new message from your website:\n\n";
    $body .= "Name: $name\n";
    $body .= "Email: $email\n\n";
    $body .= "Message:\n$message";

    $headers = "From: $email";

    $mailSent = mail($to, $subject, $body, $headers);

} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="padding:50px; text-align:center;">

    <?php if ($mailSent): ?>
        <h2>✅ Thank You! Your message has been sent successfully.</h2>
    <?php else: ?>
        <h2>❌ Sorry! Something went wrong. Please try again.</h2>
    <?php endif; ?>

    <br>
    <a href="index.php" class="btn">⬅ Back to Home</a>

</div>

</body>
</html>