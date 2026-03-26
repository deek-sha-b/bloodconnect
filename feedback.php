<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
form {
  max-width: 400px;
  margin: auto;
  padding: 20px;
  border: 1px solid #ccc;
}
input, textarea {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
}
button {
  padding: 10px 15px;
  background: #007BFF;
  color: white;
  border: none;
}</style>
</head>

<body>
<?php
// submit_feedback.php
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "your_database";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get input and sanitize
$name = htmlspecialchars($_POST['name']);
$feedback = htmlspecialchars($_POST['feedback']);

// Insert into DB
$sql = "INSERT INTO feedback (name, feedback) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $name, $feedback);

if ($stmt->execute()) {
  echo "Thank you for your feedback!";
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
<form id="feedbackForm" method="POST" action="submit_feedback.php">
  <label for="name">Name:</label><br>
  <input type="text" id="name" name="name" required><br><br>

  <label for="feedback">Your Feedback:</label><br>
  <textarea id="feedback" name="feedback" required></textarea><br><br>

  <button type="submit">Submit Feedback</button>
</form>
</body>
</html>