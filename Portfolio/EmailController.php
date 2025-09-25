<?php
class EmailController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn; // Save connection to the class property
    }

    public function handleFormSubmission($formData) {
        $name = trim($formData['name']);
        $email = trim($formData['email']);
        $message = trim($formData['message']);

        if (empty($name) || empty($email) || empty($message)) {
            return "All fields are required.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Please enter a valid email address.";
        }

        if (strlen($message) > 150) {
            return "Message cannot exceed 150 characters.";
        }

        // Now you can safely use $this->conn
        $name = $this->conn->real_escape_string($name);
        $email = $this->conn->real_escape_string($email);
        $message = $this->conn->real_escape_string($message);

        $sql = "INSERT INTO email (subject, recipient_email, messages, sent_at, created_at) 
                VALUES ('Contact Form Message', '$email', '$message', NOW(), NOW())";

        if ($this->conn->query($sql) === TRUE) {
            return "Your message has been successfully sent!";
        } else {
            return "Error! Please try again.";
        }
    }
}
?>
