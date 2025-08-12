<?php
if (isset($_GET['name'])) {
    $name = htmlspecialchars($_GET['name']);
    echo "Hello, " . $name . "! This is your XHR response.";
} else {
    echo "No name provided.";
}
?>
