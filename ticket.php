
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (empty($_SESSION['email']) && !empty($_SESSION['username'])) {
    $_SESSION['email'] = $_SESSION['username'];
}

if (empty($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['booking_id'])) {
    header("Location: booking.php");
    exit();
}

$email = $_SESSION['email'];
$booking_id = (int)$_SESSION['booking_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM booking WHERE booking_id = ? AND email = ?"
);

mysqli_stmt_bind_param($stmt, "is", $booking_id, $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    die("Booking details not found.");
}

$fullname = $_SESSION['fullname'] ?? "Customer";
$ticket_price = (float)($booking['tickets'] * $booking['price']);
$drink_total = (float)($_SESSION['booking_drink_total'] ?? 0);
$popcorn_total = (float)($_SESSION['booking_popcorn_total'] ?? 0);
$grand_total = (float)$booking['total_price'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Movie Ticket</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #eeeeee;
    padding: 30px 15px;
}

.ticket {
    max-width: 650px;
    margin: 30px auto;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.header {
    background: #6a0dad;
    color: white;
    text-align: center;
    padding: 25px;
}

.header h1 {
    margin-bottom: 8px;
}

.header p {
    font-size: 14px;
}

.details {
    padding: 25px;
}

.details h2 {
    color: #6a0dad;
    margin-bottom: 20px;
    text-align: center;
}

.row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px dashed #ccc;
    gap: 15px;
}

.row span:first-child {
    color: #555;
}

.row span:last-child {
    font-weight: bold;
    text-align: right;
}

.total {
    background: #f3e8ff;
    padding: 16px;
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
    font-size: 20px;
    font-weight: bold;
    color: #6a0dad;
}

.footer {
    text-align: center;
    padding: 20px;
    color: #777;
    border-top: 1px dashed #ccc;
}

.buttons {
    text-align: center;
    padding: 0 20px 25px;
}

button, .home {
    padding: 12px 22px;
    border: none;
    border-radius: 6px;
    background: #6a0dad;
    color: white;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    margin: 5px;
    display: inline-block;
}

button:hover, .home:hover {
    background: #4b087d;
}

@media print {
    body {
        background: white;
        padding: 0;
    }

    .ticket {
        box-shadow: none;
        margin: 0 auto;
    }

    .buttons {
        display: none;
    }
}
</style>
</head>

<body>

<div class="ticket">

    <div class="header">
        <h1>MOVIE TICKET</h1>
        <p>Booking Successful!</p>
    </div>

    <div class="details">

        <h2>Booking Details</h2>

        <div class="row">
            <span>Booking ID</span>
            <span><?php echo htmlspecialchars($booking['booking_id']); ?></span>
        </div>

        <div class="row">
            <span>Customer Name</span>
            <span><?php echo htmlspecialchars($fullname); ?></span>
        </div>

        <div class="row">
            <span>Email</span>
            <span><?php echo htmlspecialchars($email); ?></span>
        </div>

        <div class="row">
            <span>Booking Date</span>
            <span><?php echo htmlspecialchars($booking['booking_date']); ?></span>
        </div>

        <div class="row">
            <span>Show Time</span>
            <span><?php echo htmlspecialchars($booking['show_time']); ?></span>
        </div>

        <div class="row">
            <span>Number of Tickets</span>
            <span><?php echo (int)$booking['tickets']; ?></span>
        </div>

        <div class="row">
            <span>Seat Type</span>
            <span><?php echo htmlspecialchars($booking['seat_type']); ?></span>
        </div>

        <div class="row">
            <span>Ticket Price</span>
            <span>Rs. <?php echo number_format($ticket_price, 2); ?></span>
        </div>

        <div class="row">
            <span>Popcorn Total</span>
            <span>Rs. <?php echo number_format($popcorn_total, 2); ?></span>
        </div>

        <div class="row">
            <span>Drink Total</span>
            <span>Rs. <?php echo number_format($drink_total, 2); ?></span>
        </div>

        <div class="total">
            <span>Grand Total</span>
            <span>Rs. <?php echo number_format($grand_total, 2); ?></span>
        </div>

    </div>

    <div class="footer">
        <p>Thank you for booking with us!</p>
        <p>Please keep this ticket for your movie.</p>
    </div>

    <div class="buttons">
        <button onclick="window.print()">Print Ticket</button>
        <a href="landing.php" class="home">Back to Home</a>
    </div>

</div>

</body>
</html>
