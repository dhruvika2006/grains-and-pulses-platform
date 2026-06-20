print_r($_POST);
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/SMTP.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['contact_name']?? null;
    $email = $_POST['contact_email']?? null;
    $message = $_POST['contact_message'] ?? null;
    if (!$email) {
        die("Error: Email address is missing!");
    }
    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';  // Gmail SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'dhruvikaswagh@gmail.com';  // Apna Gmail ID likho
        $mail->Password = 'egag fcxm kghc ozpf';  // Gmail ke "App Password" ka use karo
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email Details
        $mail->setFrom('dhruvikaswagh@gmail.com', 'Web based Platform for selling grains and pulses');
        
        if (!empty($email)) {  // ✅ Yeh sahi tarika hai
            $mail->addAddress($email, $name);
            $mail->Subject = "Thank You for Contacting Us!";
            $mail->Body = "Dear $name,\n\nThank you for reaching out to us. We have received your message:\n\n\"$message\"\n\nWe will get back to you shortly.\n\nBest Regards,\nYour Team";

            // Send Email
            if ($mail->send()) {
                echo "Email sent successfully!";
                header("Location: thank_you.html");
                exit();
            } else {
                echo "Error: Email could not be sent.";
            }
        } else {
            echo "Error: Email address is missing!";
        }

    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
