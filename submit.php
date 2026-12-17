<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h2>Registration Successful!</h2>";

    foreach ($_POST as $key => $value) {
        if (is_string($value)) {
            echo "<p><strong>" .
            htmlspecialchars(ucfirst($key)) .
            ":</strong> " .
            htmlspecialchars($value) .
            "</p>";
        }
    }
} else {
    echo "<h2>Please submit the form.</h2>";
}
?>

<a href="index.html">Back to Registration</a>

</div>
</body>
</html>