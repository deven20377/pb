<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = htmlspecialchars($_POST['fullname']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $booking_date = htmlspecialchars($_POST['booking_date']);
    $message = htmlspecialchars($_POST['message']);

    // Website owner (optional — if you still want a copy)
    $adminEmail = "dishant.yashwante@armworldwide.com";
    $recipientEmail = "baithakstudio1@gmail.com";
    $recipientName = "Baithak Studio";
    $recipientEmailCc = "devendra.pulaveli@armworldwide.com";

    // Email subject and body for user
    $subject = "Thanks for reaching out, $fullname!";
    $body = "
        <h2>Hello $fullname,</h2>
        <p>Thanks for contacting us! We’ve received your message and will get back to you shortly.</p>
        <h3>Your Submission:</h3>
        <p><strong>Name:</strong> $fullname</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Date of Booking:</strong> $booking_date</p>
        <p><strong>Message:</strong><br>$message</p>
        <br>
        <p>Best regards,<br>The Team</p>    ";

        $bodyMessage = '<table cellpadding="10" cellspacing="0" border="1" style="width: 650px;"><tr><th colspan="2" style="text-align: center;">Hello '.$fullname.',</th></tr><tr><td colspan="2" style="text-align: center;">Thanks for contacting us! We’ve received your message and will get back to you shortly.</td></tr><tr><td style="width: 30%;"><strong>Name:</strong></td><td style="width: 70%;">'.$fullname.'</td></tr><tr><td><strong>Phone:</strong></td><td>'.$phone.'</td></tr><tr><td><strong>Email:</strong></td><td>'.$email.'</td></tr><tr><td><strong>Date of Booking:</strong></td><td>'.$booking_date.'</td></tr><tr><td><strong>Message:</strong></td><td>'.$message.'</td></tr><tr><td colspan="2" style="text-align: center;">Best regards, The Team</td></tr></table>';
    
        $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'parul.khetan@armworldwide.com'; // your email
        $mail->Password   = 'vsrqnzeujftvbhvp'; // your app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Sender info
        $mail->setFrom('parul.khetan@armworldwide.com', 'Website Team');

        // Send email to the person filling out the form
        //$mail->addAddress($recipientEmail, $recipientName);
        $mail->addAddress($email, $fullname);

        // (Optional) Send a copy to yourself
        // $mail->addBCC($adminEmail);
        //$mail->addCC($email);
        $mail->addBCC($recipientEmail);
        $mail->addBCC($recipientEmailCc);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyMessage;

        $mail->send();

        echo "<script>alert('Message sent successfully! Check your email for confirmation.'); window.history.back();</script>";

    } catch (Exception $e) {
        echo "<script>alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}'); window.history.back();</script>";
    }
}
?>
