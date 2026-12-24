
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$message = "";

// Get user details
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}

// Update profile
if (isset($_POST['update'])) {

    $fullname = trim($_POST['fullname']);
    $new_email = trim($_POST['email']);

    if ($fullname == "" || $new_email == "") {
        $message = "Please fill all fields.";
    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE users SET fullname = ?, email = ? WHERE email = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "sss",
            $fullname,
            $new_email,
            $email
        );

        if (mysqli_stmt_execute($update)) {

            $_SESSION['fullname'] = $fullname;
            $_SESSION['email'] = $new_email;

            // Reset menu totals after profile update
            $_SESSION['popcorn_total'] = 0;
            $_SESSION['drink_total'] = 0;

            $email = $new_email;
            $message = "Profile updated successfully!";

            $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);

        } else {
            $message = "Unable to update profile. Please check your email.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Profile</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #eeeeee;
    color: #222;
}

.navbar {
    background: #171717;
    color: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar h2 {
    color: #ff9800;
}

.navbar a {
    color: white;
    text-decoration: none;
}

.container {
    max-width: 1000px;
    margin: 45px auto;
    padding: 20px;
}

.profile-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.profile-top {
    background: #171717;
    color: white;
    padding: 35px;
    text-align: center;
}

.profile-image {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: #ff9800;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 45px;
    font-weight: bold;
    margin: auto auto 15px;
    border: 4px solid white;
}

.profile-top h2 {
    color: #ff9800;
    margin-bottom: 8px;
}

.profile-content {
    padding: 35px;
}

.profile-content h3 {
    margin-bottom: 25px;
    color: #171717;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

.form-group input:focus {
    outline: none;
    border-color: #ff9800;
}

.buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 25px;
}

button, .btn {
    padding: 12px 22px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
    text-align: center;
}

.update {
    background: #ff9800;
    color: white;
}

.history {
    background: #171717;
    color: white;
}

.home {
    background: #555;
    color: white;
}

.message {
    padding: 12px;
    background: #e8f5e9;
    color: #2e7d32;
    margin-bottom: 20px;
    border-radius: 6px;
}

@media(max-width:600px) {
    .profile-content {
        padding: 20px;
    }

    .buttons {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<div class="navbar">
    <h2>Movie Ticket</h2>
    <a href="landing.php">Home</a>
</div>

<div class="container">

    <div class="profile-card">

        <div class="profile-top">

            <div class="profile-image">
                <?php echo strtoupper(substr($user['fullname'], 0, 1)); ?>
            </div>

            <h2>MY PROFILE</h2>

            <p>Welcome, <?php echo htmlspecialchars($user['fullname']); ?></p>

        </div>

        <div class="profile-content">

            <h3>Personal Information</h3>

            <?php if ($message != "") { ?>
                <div class="message">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname"
                    value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email"
                    value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="buttons">
                    <button type="submit" name="update" class="update">
                        Update Profile
                    </button>

                    <a href="booking_history.php" class="btn history">
                        Booking History
                    </a>

                    <a href="landing.php" class="btn home">
                        Back to Home
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>