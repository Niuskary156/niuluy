<?php
// Database connection
$servername = "sql104.infinityfree.com";
$username   = "if0_40469232";   // replace with your DB username
$password   = "XM0xMRYffTmlppX";   // replace with your DB password
$dbname     = "if0_40469232_guestbook";      // database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Confirmation message placeholder
$confirmation = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $message = $_POST['message'];

    // Insert into database
    $sql = "INSERT INTO guestbook_entries (name, message)
            VALUES ('$name', '$message')";
    if ($conn->query($sql) === TRUE) {
        $confirmation = "✅ Your entry was posted successfully!";
    } else {
        $confirmation = "❌ Error posting entry: " . $conn->error;
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Guestbook</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Guestbook</h1>

<?php if ($confirmation): ?>
  <p class="confirmation"><?= $confirmation ?></p>
<?php endif; ?>

<!-- Entry Form -->
<section id="form">
  <h2>Leave a Message</h2>
  <form method="post">
    Name: <input type="text" name="name" required><br>
    Message:<br>
    <textarea name="message" required></textarea><br>
    <input type="submit" value="Post Message">
  </form>
</section>

<!-- Entries Display -->
<section id="entries">
  <h2>Messages</h2>
  <?php
  $result = $conn->query("SELECT * FROM guestbook_entries ORDER BY submitted_at DESC");
  while($row = $result->fetch_assoc()):
  ?>
    <div class="entry">
      <p><strong><?= htmlspecialchars($row['name']) ?></strong> wrote:</p>
      <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
      <small>Posted on <?= $row['submitted_at'] ?></small>
      <hr>
    </div>
  <?php endwhile; ?>
</section>

<footer>
  <p>Created by Niuskary Salazar</p>
</footer>
</body>
</html>
