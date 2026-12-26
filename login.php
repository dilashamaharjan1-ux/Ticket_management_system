
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$message = "";

$movie_id = isset($_GET['movie_id']) ? (int)$_GET['movie_id'] : 0;

if (isset($_POST['login'])) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $movie_id = isset($_POST['movie_id']) ? (int)$_POST['movie_id'] : 0;

    if (empty($email) || empty($password)) {

        $message = "Please enter email and password.";

    } else {

        if ($email === "admin@gmail.com" && $password === "123456") {

            session_regenerate_id(true);

            $_SESSION['admin'] = true;
            $_SESSION['admin_email'] = $email;
            $_SESSION['logged_in'] = true;

            header("Location: admit.php");
            exit();

        }

        $stmt = mysqli_prepare(
            $conn,
            "SELECT fullname, email, password FROM users WHERE email = ?"
        );

        if (!$stmt) {
            die("Database query failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);

            if ($password === $user['password']) {

                session_regenerate_id(true);

                $_SESSION['logged_in'] = true;
                $_SESSION['admin'] = false;

                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['username'] = $user['email'];

                if ($movie_id > 0) {

                    header("Location: booking.php?movie_id=" . $movie_id);

                } else {

                    header("Location: landing.php");

                }

                exit();

            } else {

                $message = "Incorrect password.";

            }

        } else {

            $message = "You are not registered. Please register first.";

        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ticket Booking Login</title>

<style>

* {
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #d9e4ff, #f5d9e4);
    display: flex;
    justify-content: center;
    align-items: center;
}

.alll {
    width: 850px;
    min-height: 520px;
    display: flex;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.20);
}

.photo {
    width: 50%;
    overflow: hidden;
}

.photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.all {
    width: 50%;
    padding: 50px 45px;
    background: white;
}

h1 {
    text-align: center;
    font-size: 32px;
    color: #590e2a;
}

.welcome {
    text-align: center;
    color: #777;
    font-size: 14px;
    margin-bottom: 25px;
}

.message {
    color: red;
    text-align: center;
    margin-bottom: 15px;
}

.input {
    margin-bottom: 18px;
}

.input label {
    display: block;
    margin-bottom: 7px;
}

.input input {
    width: 100%;
    height: 45px;
    padding: 12px 15px;
    border: 1px solid #d0d0d0;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
}

.input input:focus {
    border-color: #7552c8;
}

.inputpass {
    display: flex;
    justify-content: flex-end;
    padding: 10px 0;
}

.inputpass a,
.register {
    color: #590e2a;
    text-decoration: none;
}

.register {
    display: inline-block;
    margin-top: 5px;
}

.submit {
    width: 100%;
    height: 45px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(90deg, #7d79ed, #590e2a);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 15px;
}

.submit:hover {
    opacity: 0.9;
}

@media(max-width: 700px) {

    .alll {
        width: 90%;
    }

    .photo {
        display: none;
    }

    .all {
        width: 100%;
        padding: 35px 25px;
    }

}

</style>

</head>

<body>

<div class="alll">

    <div class="photo">

        <img src="download.jpg" alt="Ticket Booking">

    </div>

    <div class="all">

        <h1>Ticket Booking</h1>

        <p class="welcome">
            Welcome back! Login to continue.
        </p>

        <?php if (!empty($message)) { ?>

            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST" action="">

            <input type="hidden" name="movie_id"
                   value="<?php echo $movie_id; ?>">

            <div class="input">

                <label>Email</label>

                <input type="email"
                       name="email"
                       required>

            </div>

            <div class="input">

                <label>Password</label>

                <input type="password"
                       name="password"
                       required>

            </div>

            <div class="inputpass">

                <a href="#">Forgot Password?</a>

            </div>

            <a href="register.php" class="register">
                Register
            </a>

            <button class="submit" type="submit" name="login">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>
