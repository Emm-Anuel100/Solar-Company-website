<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

header('Content-Type: application/json'); // get JSON response back

$response = ['status' => 'error', 'message' => 'Something went wrong!'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['name'])) {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $mobile = htmlspecialchars($_POST['mobile']);
    $service = htmlspecialchars($_POST['service']);
    $note = htmlspecialchars($_POST['note']);

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'chinweokwuemmanuel2004@gmail.com';
        $mail->Password   = 'euicwawyodogwdop'; // app password
        $mail->SMTPSecure = 'ssl';
        $mail->Port       =  465;

        // Sender & recipient
        $mail->setFrom($email, $name);
        $mail->addAddress('emmanuelodel75@gmail.com');

        // Email content
        $mail->isHTML(true);
        $mail->Subject = $name;
        $mail->Body    = "<h3>Message from: $name </h3> 
                          <p><h4>Email: $email</h3></p> 
                          <p><h4>Phone: $mobile</h3></p> 
                          <p><h4>Service: $service</h3></p> 
                          <p><h4>Note: $note</h4></p>";

        $mail->send();

        $response = ['status' => 'success', 'message' => 'Message sent!'];

    } catch (Exception $e) {
        $response = ['status' => 'error', 'message' => 'Message could not be sent. Error: ' . $mail->ErrorInfo];
    }
}

echo json_encode($response);
exit;
