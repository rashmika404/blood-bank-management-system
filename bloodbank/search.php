<!DOCTYPE html>
<html>
<head>
    <title>Search Donors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><div class="navbar">

<a href="index.php">HOME</a>

<a href="register.php">REGISTER</a>

<a href="search.php">SEARCH</a>

<a href="view.php">VIEW DONORS</a>

<a href="about.php">ABOUT</a>

<a href="contact.php">CONTACT</a>

</div>
    
<h1>Search Blood Donors</h1>

<form method="post">

    Select Blood Group:<br><br>

    <select name="blood_group">
        <option>A+</option>
        <option>A-</option>
        <option>B+</option>
        <option>B-</option>
        <option>AB+</option>
        <option>AB-</option>
        <option>O+</option>
        <option>O-</option>
    </select>

    <br><br>

    <input type="submit" value="Search">

</form>

<?php

if(isset($_POST['blood_group']))
{
    $db = new SQLite3('bloodbank.db');

    $blood_group = $_POST['blood_group'];

    $result = $db->query("SELECT * FROM donors WHERE blood_group='$blood_group'");

    echo "<h2>Available Donors</h2>";

    while($row = $result->fetchArray())
    {
        echo "Name: " . $row['name'] . "<br>";
        echo "Age: " . $row['age'] . "<br>";
        echo "Gender: " . $row['gender'] . "<br>";
        echo "Phone: " . $row['phone'] . "<br>";
        echo "Address: " . $row['address'] . "<br>";

        echo "<hr>";
    }
}

?>

</body>
</html>