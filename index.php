<?php
require 'functions.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!-- products table -->
    <?= returnProducts($products['name']); ?>
   

<!-- order summary table -->

<?php include 'components/footer.php'?>
</body>
</html>