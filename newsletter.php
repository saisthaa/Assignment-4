<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = "smtp.mailtrap.io";
            $mail->SMTPAuth = true;
            $mail->Username = "YOUR_MAILTRAP_USERNAME";
            $mail->Password = "YOUR_MAILTRAP_PASSWORD";
            $mail->Port = 587;

            $mail->setFrom("no-reply@example.com", "Newsletter");
            $mail->addAddress($email);

            $mail->Subject = "Subscription Confirmation";
            $mail->Body = "You have successfully subscribed to our newsletter!";

            $mail->send();
            $success = "Confirmation email sent successfully!";
        }
        catch (Exception $e) {
            $error = "Mailer Error: " . $mail->ErrorInfo;
        }
    }
}
?>

<h2>Newsletter Subscription</h2>

<form method="POST">
Email: <input type="email" name="email">
<button type="submit">Subscribe</button>
</form>

<?php
if ($success) echo "<p style='color:green'>$success</p>";
if ($error) echo "<p style='color:red'>$error</p>";
?>