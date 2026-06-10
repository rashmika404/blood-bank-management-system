<!DOCTYPE html>
<html>
<head>
    <title>View All Donors</title>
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
   
<h1>All Registered Donors</h1>

<table border="1" align="center" cellpadding="10">

<tr>
    <th>Name</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Blood Group</th>
    <th>Phone</th>
    <th>Address</th>
</tr>

<?php

$db = new SQLite3('bloodbank.db');

$result = $db->query("SELECT * FROM donors");

while($row = $result->fetchArray())
{
    echo "<tr>";

    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['age']."</td>";
    echo "<td>".$row['gender']."</td>";
    echo "<td>".$row['blood_group']."</td>";
    echo "<td>".$row['phone']."</td>";
    echo "<td>".$row['address']."</td>";

    echo "</tr>";
}

?>

</table>

<br><br>

<a href="index.php">
    <button>Home</button>
</a>

</body>
</html>