<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form ke data lo
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Client ka email address yahan likho
    $to = "kunalsinghal_ribco@yahoo.com";
    $subject = "New Contact Form Message: " . $subject;

    // Email content
    $body = "
    You have received a new message from your website contact form:

    Name: $name
    Email: $email
    Subject: $subject
    Message:
    $message
    ";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Email send karo
    if (mail($to, $subject, $body, $headers)) {
        echo "<script>
            alert('Thank you, your message has been sent successfully!');
            window.location.href = 'contact.php';
        </script>";
    } else {
        echo "<script>
            alert('Sorry, something went wrong. Please try again later.');
            window.location.href = 'contact.php';
        </script>";
    }
} else {
    header("Location: contact.php");
    exit;
}
?>
