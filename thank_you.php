<?php
$type = $_GET['type'] ?? 'donation';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Thank You</title>
  <link rel="stylesheet" href="thank_you.css">
</head>

<body>

<div class="overlay">
  <div class="container">
    
    <h1>
      Thank you for your 
      <?php echo htmlspecialchars($type); ?> donation 💙
    </h1>

    <p>
      Your support actually matters. Even if the world is a mess.
    </p>

    <a href="index.php" class="btn">
      Back to Home
    </a>

  </div>
</div>

</body>
</html>