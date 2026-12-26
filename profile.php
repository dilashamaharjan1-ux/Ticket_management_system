
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['email']) ||
    empty($_SESSION['email'])
) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$message = "";

if (isset($_POST['update'])) {

    $fullname = trim($_POST['fullname']);

    if ($fullname == "") {

        $message = "Name cannot be empty.";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE users SET fullname = ? WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "ss", $fullname, $email);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['fullname'] = $fullname;
            $message = "Profile updated successfully!";
        } else {
            $message = "Unable to update profile.";
        }

        mysqli_stmt_close($stmt);
    }
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT fullname, email FROM users WHERE email = ?"
);

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$user) {
    die("User not found.");
}

$_SESSION['fullname'] = $user['fullname'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM booking WHERE email = ? ORDER BY booking_date DESC"
);

if (!$stmt) {
    die("Booking query failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$bookings = mysqli_stmt_get_result($stmt);
$total_bookings = mysqli_num_rows($bookings);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f1f1;
    padding: 30px 15px;
    color: #222;
}

.container {
    max-width: 1000px;
    margin: auto;
}

.header {
    background: #211936;
    color: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
}

.header h1 {
    margin-bottom: 8px;
}

.header p {
    color: #ccc;
}

.profile-card,
.booking-card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #ddd;
    margin-bottom: 25px;
}

.profile-top {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.avatar {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    background: #7552c8;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 35px;
    font-weight: bold;
}

.profile-top h2 {
    color: #211936;
    margin-bottom: 8px;
}

.profile-top p {
    color: #777;
}

.info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}

.info-box {
    background: #f5f2fb;
    padding: 18px;
    border-radius: 8px;
}

.info-box label {
    color: #777;
    font-size: 13px;
}

.info-box p {
    font-weight: bold;
    margin-top: 8px;
    word-break: break-word;
}

form label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 7px;
    margin-bottom: 15px;
    font-size: 15px;
}

button {
    background: #7552c8;
    color: white;
    border: none;
    padding: 13px 25px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 15px;
}

button:hover {
    background: #52349e;
}

.booking-card h2 {
    margin-bottom: 20px;
    color: #211936;
}

.booking-count {
    background: #7552c8;
    color: white;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: inline-block;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    background: #211936;
    color: white;
    padding: 14px;
    text-align: left;
}

td {
    padding: 14px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f5f2fb;
}

.price {
    color: #7552c8;
    font-weight: bold;
}

.message {
    padding: 12px;
    background: #e2f5e5;
    color: green;
    border-radius: 7px;
    margin-bottom: 18px;
}

.actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.link-btn {
    text-decoration: none;
    color: white;
    background: #211936;
    padding: 13px 25px;
    border-radius: 7px;
}

.logout {
    background: #d93636;
}

.link-btn:hover {
    opacity: 0.8;
}

.empty {
    text-align: center;
    color: #777;
    padding: 25px;
}

@media(max-width: 600px) {

    .info {
        grid-template-columns: 1fr;
    }

    .profile-top {
        flex-direction: column;
        align-items: flex-start;
    }

    .profile-card,
    .booking-card {
        padding: 20px;
    }

}

</style>

</head>

<body>

<div class="container">

    <div class="header">
        <h1>My Profile</h1>
        <p>Welcome, <?php echo htmlspecialchars($user['fullname']); ?>!</p>
    </div>

    <div class="profile-card">

        <div class="profile-top">

            <div class="avatar">
                <?php echo strtoupper(substr($user['fullname'], 0, 1)); ?>
            </div>

            <div>
                <h2><?php echo htmlspecialchars($user['fullname']); ?></h2>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
            </div>

        </div>

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <div class="info">

            <div class="info-box">
                <label>Full Name</label>
                <p><?php echo htmlspecialchars($user['fullname']); ?></p>
            </div>

            <div class="info-box">
                <label>Email Address</label>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
            </div>

        </div>

        <h3>Edit Profile</h3>

        <br>

        <form method="POST">

            <label>Full Name</label>

            <input
                type="text"
                name="fullname"
                value="<?php echo htmlspecialchars($user['fullname']); ?>"
                required
            >

            <button type="submit" name="update">
                Update Profile
            </button>

        </form>

    </div>

    <div class="booking-card">

        <h2>My Booking History</h2>

        <div class="booking-count">
            Total Bookings: <?php echo $total_bookings; ?>
        </div>

        <div class="table-wrapper">

            <table>

                <tr>
                    <th>Date</th>
                    <th>Show Time</th>
                    <th>Tickets</th>
                    <th>Seat Type</th>
                    <th>Total Price</th>
                </tr>

                <?php if ($total_bookings > 0) { ?>

                    <?php while ($booking = mysqli_fetch_assoc($bookings)) { ?>

                        <tr>

                            <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>

                            <td><?php echo htmlspecialchars($booking['show_time']); ?></td>

                            <td><?php echo htmlspecialchars($booking['tickets']); ?></td>

                            <td><?php echo htmlspecialchars($booking['seat_type']); ?></td>

                            <td class="price">
                                Rs. <?php echo number_format($booking['total_price'], 2); ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="5" class="empty">
                            You have not booked any tickets yet.
                        </td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

    <div class="actions">

        <a href="landing.php" class="link-btn">Home</a>

        <a href="menu.php" class="link-btn">Menu</a>

        <a href="logout.php" class="link-btn logout">Logout</a>

    </div>

</div>

</body>
</html>
