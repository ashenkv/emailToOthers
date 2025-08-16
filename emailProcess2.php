<?php

$name = $_POST["n"];
$email = $_POST["e"];
$subject = $_POST["s"];
$message = $_POST["m"];

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

    $mail = new PHPMailer;
    $mail->IsSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'ashenlalantha71@gmail.com';
    $mail->Password = 'cubpektzejosluss';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;
    $mail->setFrom('ashenlalantha71@gmail.com', 'Users Request');
    $mail->addReplyTo('ashenlalantha71@gmail.com', 'Users Request');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'test';
    $bodyContent = '<h1 style="color:blue">Users Request</h1>
    <p> User Name :'.$name.'</p>
    <p> User email :'.$email.'</p>
    <p> User subject :'.$subject.'</p>
    <p> User message :'.$message.'</p>';
    $mail->Body = $bodyContent;

    if (!$mail->send()) {
        echo 'Somthings wrong';
    } else {
        echo 'Success';
    }

    // if (!$mail->send()) {
    //     echo 'Mailer Error: ' . $mail->ErrorInfo;
    // } else {
    //     echo 'Success';
    // }

?>
