<?php

$db = new SQLite3('bloodbank.db');

$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$blood_group = $_POST['blood_group'];
$phone = $_POST['phone'];
$address = $_POST['address'];

$query = "INSERT INTO donors (name, age, gender, blood_group, phone, address)
VALUES ('$name', '$age', '$gender', '$blood_group', '$phone', '$address')";

$db->exec($query);

echo "<h2>Donor Registered Successfully!</h2>";

?>