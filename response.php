<?php
if (isset($_GET['name'])) {
    $name = htmlspecialchars($_GET['name']);
    echo "Hello, " . $name . "! Your request was received successfully.";
} else {
    echo "No name provided.";
}
?>
