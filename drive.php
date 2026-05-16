<?php
$drive = $_GET['drive'] ?? 'education';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AbotKamay Mission</title>
  <link rel="stylesheet" href="drives.css">
</head>

<body>

<div class="header">
  <div class="site-name">AbotKamay.com</div>
</div>

<!-- HERO -->
<div class="hero hero-<?php echo $drive; ?>">
  <h1>
    <?php
      if ($drive == "education") {
        echo "IMPROVE CHILDREN’S EDUCATION";
      } elseif ($drive == "feed") {
        echo "FEED THE HUNGRY";
      } elseif ($drive == "disaster") {
        echo "DISASTER RESPONSE";
      }
    ?>
  </h1>
</div>

<!-- TEXT -->
<div class="mission-text">
  <p>
    <?php
      if ($drive == "education") {
        echo "Every child deserves education but lacks resources...";
      } elseif ($drive == "feed") {
        echo "Help provide meals for families in need...";
      } elseif ($drive == "disaster") {
        echo "Support victims of natural disasters...";
      }
    ?>
  </p>
</div>

<!-- BUTTON -->
<div class="actions">
  <a href="donation.php?drive=<?php echo $drive; ?>" class="donate-now">
    Continue to Donation
  </a>
</div>

</body>
</html>