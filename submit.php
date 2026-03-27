<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $newData = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone
    ];

    $file = 'data.json';

    if (file_exists($file)) {
        $currentData = json_decode(file_get_contents($file), true);
    } else {
        $currentData = [];
    }

    $currentData[] = $newData;

    file_put_contents($file, json_encode($currentData, JSON_PRETTY_PRINT));

    echo "<h2>Data Saved Successfully!</h2>";
    echo "<a href='index.html'>Go Back</a>";
}
?>
