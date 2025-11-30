<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST">
Full Name: <input type="text" name="fullname"><br><br>

Gender:
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Other"> Other
<br><br>

Hobbies:<br>
<input type="checkbox" name="hobbies[]" value="Reading"> Reading<br>
<input type="checkbox" name="hobbies[]" value="Sports"> Sports<br>
<input type="checkbox" name="hobbies[]" value="Music"> Music<br>
<input type="checkbox" name="hobbies[]" value="Traveling"> Traveling<br><br>

Country:
<select name="country">
    <option value="Nepal">Nepal</option>
    <option value="India">India</option>
    <option value="USA">USA</option>
    <option value="UK">UK</option>
</select>
<br><br>
Subjects (CTRL + Click to select multiple):<br>
<select name="subjects[]" multiple size="5">
    <option value="PHP">PHP</option>
    <option value="Java">Java</option>
    <option value="Database">Database</option>
    <option value="Networking">Networking</option>
    <option value="AI">AI</option>
</select>
<br><br>
<button type="submit">Register</button>
</form>
<hr>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fullname = $_POST['fullname'];
    $gender   = $_POST['gender'];
    $hobbies  = $_POST['hobbies'] ?? [];
    $country  = $_POST['country'];
    $subjects = $_POST['subjects'] ?? [];
    echo "<h3>Student Registration Details</h3>";
    echo "Full Name: $fullname<br>";
    echo "Gender: $gender<br>";
    echo "Hobbies: " . implode(", ", $hobbies) . "<br>";
    echo "Country: $country<br>";
    echo "Subjects: " . implode(", ", $subjects) . "<br>";
}
?>
</body>
</html>