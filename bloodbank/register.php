<!DOCTYPE html>
<html>
<head>
    <title>Register Donor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">

<a href="index.php">HOME</a>

<a href="register.php">REGISTER</a>

<a href="search.php">SEARCH</a>

<a href="view.php">VIEW DONORS</a>

<a href="about.php">ABOUT</a>

<a href="contact.php">CONTACT</a>

</div>
<h1>Register as Blood Donor</h1>

<form action="save.php" method="post">

    Name:<br>
    <input type="text" name="name" required>
    <br><br>

    Age:<br>
    <input type="number" name="age" required>
    <br><br>

    Gender:<br>
    <select name="gender">
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select>
    <br><br>

    Blood Group:<br>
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

    Phone Number:<br>
    <input type="text" name="phone" required>
    <br><br>

    Address:<br>
    <textarea name="address"></textarea>
    <br><br>

    <input type="submit" value="Register">

</form>

</body>
</html>