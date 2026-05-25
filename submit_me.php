<?php
include 'dba.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 // Get form data
 $name = trim($_POST['name']);
 $email = trim($_POST['email']);
 $phone = trim($_POST['phone']);
 $message = trim($_POST['message']);
 // Validate the form data
 $errors = [];
 if (empty($name)) {
 $errors[] = "Name is required.";
 }
 if (empty($email) || !filter_var($email,
FILTER_VALIDATE_EMAIL)) {
 $errors[] = "Valid email is required.";
 }
 if (empty($phone)) {
 $errors[] = "Phone is required.";
 }
 if (empty($message)) {
 $errors[] = "Message is required.";
 }
 // If no errors, insert into the database
 if (empty($errors)) {
 try {
 $pdo = new
PDO("mysql:host=localhost;dbname=security", "root", "");
 // Prepare SQL query to insert form data

 $stmt = $pdo->prepare("INSERT INTO
contact_form (name, email, phone, message) VALUES (?,
?, ?, ?)");
 $stmt->execute([$name, $email, $phone,
$message]);
 echo "Thank you for contacting us! We will
get back to you shortly.";
 } catch (PDOException $e) {
 echo "Error: " . $e->getMessage();
 }
 } else {
 // Display errors
 echo "<ul>";
 foreach ($errors as $error) {
 echo "<li>" . $error . "</li>";
 }
 echo "</ul>";
 }
}
?>
