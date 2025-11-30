<?php
$errors = [];
$fullname = $username = $email = $age = "";
$password_strength = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    if (empty($fullname)) {
        $errors['fullname'] = "Full name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]{3,}$/", $fullname)) {
        $errors['fullname'] = "Only letters & spaces, minimum 3 chars.";
    }

    $username = trim($_POST["username"]);
    if (!preg_match("/^[a-zA-Z0-9_]{5,15}$/", $username)) {
        $errors['username'] = "Invalid username format.";
    }

    $email = trim($_POST["email"]);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }
    $password = $_POST["password"];
    $confirm  = $_POST["confirm"];

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $errors['password'] = "Password must be 8+ chars, include uppercase, lowercase & digit.";
    }

    if ($password != $confirm) {
        $errors['confirm'] = "Passwords do not match.";
    }

    if (preg_match("/(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{10,}/", $password)) {
        $password_strength = "Strong";
    } elseif (preg_match("/(?=.*[a-z])(?=.*[A-Z]).{8,}/", $password)) {
        $password_strength = "Medium";
    } else {
        $password_strength = "Weak";
    }
    $age = $_POST["age"];
    if ($age < 18 || $age > 100) {
        $errors['age'] = "Age must be between 18 and 100.";
    }

    if (empty($errors)) {
        echo "<h2>Registration Successful!</h2>";
        echo "Full Name: $fullname<br>";
        echo "Username: $username<br>";
        echo "Email: $email<br>";
        echo "Age: $age<br>";
        echo "Password Strength: $password_strength<br>";
        exit;
    }
}
?>
<h2>Secure Registration Form</h2>
<form method="POST">
Full Name:
<input type="text" name="fullname" value="<?= htmlspecialchars($fullname) ?>">
<span style="color:red"><?= $errors['fullname'] ?? '' ?></span>
<br><br>

Username:
<input type="text" name="username" value="<?= htmlspecialchars($username) ?>">
<span style="color:red"><?= $errors['username'] ?? '' ?></span>
<br><br>

Email:
<input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
<span style="color:red"><?= $errors['email'] ?? '' ?></span>
<br><br>

Password:
<input type="password" name="password">
<span style="color:red"><?= $errors['password'] ?? '' ?></span>
<br><br>

Confirm Password:
<input type="password" name="confirm">
<span style="color:red"><?= $errors['confirm'] ?? '' ?></span>
<br><br>

Age:
<input type="number" name="age" value="<?= htmlspecialchars($age) ?>">
<span style="color:red"><?= $errors['age'] ?? '' ?></span>
<br><br>
<button type="submit">Register</button>
</form>