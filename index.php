<?php
  $appTitle = "Laboratory 2: PHP Prototype";
  $studentName = "Your Name Here"; 
  $courseSection = "BSIT - [Your Section]";
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $appTitle; ?></title>
</head>
<body>
    <h1><?php echo $appTitle; ?></h1>
    <hr>
    <p><strong>Name:</strong> <?php echo $studentName; ?></p>
    <p><strong>Course & Section:</strong> <?php echo $courseSection; ?></p>
</body>
</html>