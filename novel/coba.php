<?php
if (isset($_POST['view'])) {
    header("content-type: application/pdf");
    readfile("Darenimo.pdf");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View File PDF with PHP</title>
    <style type="text/css">
        button:hover {
            background: lightskyblue;
            color: white;
        }
    </style>
</head>
<body>
<center>
    <form action="" method="post">
        <button name="view">View File PDF</button>
    </form>
</center>
</body>
</html>
