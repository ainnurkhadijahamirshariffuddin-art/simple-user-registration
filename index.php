<?php
require_once "classes/User.php";
require_once "classes/Validator.php";

$errors = [];
$user   = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";

    // Validate
    $errors = Validator::validate($name, $email);

    // If no errors, create user object
    if (empty($errors)) {
        $user = new User($name, $email);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration (OOP PHP)</title>
</head>
<body>
    <h2>Simple User Registration</h2>

    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name"><br><br>

        <label>Email:</label><br>
        <input type="text" name="email"><br><br>

        <button type="submit">Register</button>
    </form>

    <?php if (!empty($errors)): ?>
        <h3>Errors:</h3>
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?php echo $err; ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($user): ?>
        <h3>User Created Successfully!</h3>
        <p><strong>Name:</strong> <?php echo $user->getName(); ?></p>
        <p><strong>Email:</strong> <?php echo $user->getEmail(); ?></p>
    <?php endif; ?>
</body>
</html>