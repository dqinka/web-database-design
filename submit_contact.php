<?php

require_once "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $order_number = trim($_POST["order-number"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    $order_number = ($order_number === "") ? NULL : $order_number;

    $sql = "INSERT INTO contact_messages
            (sender_name, sender_email, order_number, subject, message)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $name,
            $email,
            $order_number,
            $subject,
            $message
        );

        if (mysqli_stmt_execute($stmt)) {
           echo '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Message Submitted - StyleHub</title>
</head>
<body style="font-family: Arial; text-align: center; padding: 80px;">

    <h1>Thank You!</h1>

    <p>Your message has been submitted successfully.</p>

    <p>Our StyleHub team will get back to you soon.</p>

    <a href="contact.html">Return to Contact Page</a>

</body>
</html>';
        } else {
            echo "Sorry, your message could not be submitted.";
        }

        mysqli_stmt_close($stmt);

    } else {
        echo "Database error. Please try again.";
    }

    mysqli_close($conn);

} else {
    echo "Please submit the contact form.";
}

?>