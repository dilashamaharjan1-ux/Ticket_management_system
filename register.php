
<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$message = "";

if (isset($_POST['register'])) {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password != $confirm_password) {

        $message = "Passwords do not match.";

    } else {

        $check = mysqli_query(
            $conn,
            "SELECT * FROM users
             WHERE email='$email'"
        );

        if (mysqli_num_rows($check) > 0) {

            $message = "Email already exists.";

        } else {

            $sql = "INSERT INTO users
                    (fullname, email, password)
                    VALUES
                    ('$fullname', '$email', '$password')";

            if (mysqli_query($conn, $sql)) {

                header("Location: login.php");
                exit();

            } else {

                $message = "Registration Failed: " . mysqli_error($conn);
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Register</title>

    <style>

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f2f2f2;
            font-family: Arial, sans-serif;
        }

        .register {
            width: 400px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px gray;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 7px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .button {
            width: 100%;
            padding: 13px;
            margin-top: 20px;
            border: none;
            border-radius: 7px;
            background: #9780d7;
            color: white;
            font-size: 17px;
            cursor: pointer;
        }

        .button:hover {
            background: #765fc2;
        }

        .message {
            margin-top: 15px;
            padding: 12px;
            text-align: center;
            background: #d4edda;
            color: green;
            border-radius: 7px;
        }

        .login {
            text-align: center;
            margin-top: 18px;
        }

        .login a {
            color: #4B1FA7;
            text-decoration: none;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="register">

    <h2>Create Account</h2>

    <form method="POST">

        <label>Full Name</label>

        <input
            type="text"
            name="fullname"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <label>Confirm Password</label>

        <input
            type="password"
            name="confirm_password"
            required
        >

        <button
            type="submit"
            name="register"
            class="button"
        >
            Register
        </button>

    </form>

    <?php if ($message != "") { ?>

        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <div class="login">

        Already have an account?

        <a href="login.php">
            Login
        </a>

    </div>

</div>

</body>

</html>
