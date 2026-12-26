
<?php
session_start();

if (!isset($_SESSION['booking_id'])) {
    header("Location: booking.php");
    exit();
}

$booking_id = $_SESSION['booking_id'];

$fullname = $_SESSION['booking_name'] ?? "Customer";
$email = $_SESSION['booking_email'] ?? "";

$movie_name = $_SESSION['booking_movie'] ?? "Movie";

$date = $_SESSION['booking_date'] ?? "";
$show_time = $_SESSION['booking_time'] ?? "";
$tickets = $_SESSION['booking_tickets'] ?? 0;
$seat_type = $_SESSION['booking_seat'] ?? "";

$ticket_total = (float)($_SESSION['booking_ticket_total'] ?? 0);
$drink_total = (float)($_SESSION['booking_drink_total'] ?? 0);
$popcorn_total = (float)($_SESSION['booking_popcorn_total'] ?? 0);
$grand_total = (float)($_SESSION['booking_total'] ?? 0);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Booking Successful</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #171323, #29213d, #111);
    font-family: Arial, sans-serif;
    padding: 20px;
}

.success-box {
    width: 100%;
    max-width: 480px;
    background: white;
    border-radius: 18px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
}

.check {
    width: 75px;
    height: 75px;
    background: #e3f9e8;
    color: #20a44a;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 45px;
    margin: 0 auto 20px;
}

h1 {
    color: #20a44a;
    font-size: 27px;
    margin-bottom: 10px;
}

.subtitle {
    color: #777;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 25px;
}

.details {
    background: #f5f2fb;
    padding: 20px;
    border-radius: 12px;
    text-align: left;
}

.details h3 {
    color: #271c3d;
    margin-bottom: 15px;
    text-align: center;
}

.row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 0;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
    color: #555;
}

.row strong {
    color: #222;
    text-align: right;
    overflow-wrap: anywhere;
}

.total {
    background: #271c3d;
    color: white;
    padding: 17px;
    margin-top: 15px;
    border-radius: 9px;
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: 18px;
    font-weight: bold;
}

.buttons {
    margin-top: 22px;
    display: grid;
    gap: 12px;
}

.button {
    display: block;
    padding: 14px;
    background: #7552c8;
    color: white;
    text-decoration: none;
    border-radius: 9px;
    font-weight: bold;
    transition: 0.3s;
}

.button:hover {
    background: #52349e;
}

.home {
    background: #222;
}

.home:hover {
    background: #444;
}

.footer {
    margin-top: 20px;
    color: #999;
    font-size: 12px;
}

@media(max-width: 480px) {

    .success-box {
        padding: 20px;
    }

    h1 {
        font-size: 23px;
    }

    .row {
        font-size: 13px;
    }

    .total {
        font-size: 16px;
    }

}

</style>

</head>

<body>

<div class="success-box">

    <div class="check">✓</div>

    <h1>Booking Successful!</h1>

    <p class="subtitle">
        Congratulations! Your movie ticket has been booked successfully.
        Thank you for choosing our booking system.
    </p>

    <div class="details">

        <h3>Booking Details</h3>

        <div class="row">
            <span>Booking ID</span>
            <strong>
                #<?php echo htmlspecialchars((string)$booking_id); ?>
            </strong>
        </div>

        <div class="row">
            <span>Customer Name</span>
            <strong>
                <?php echo htmlspecialchars($fullname); ?>
            </strong>
        </div>

        <div class="row">
            <span>Email</span>
            <strong>
                <?php echo htmlspecialchars($email); ?>
            </strong>
        </div>

        <div class="row">
            <span>Movie Name</span>
            <strong>
                <?php echo htmlspecialchars($movie_name); ?>
            </strong>
        </div>

        <div class="row">
            <span>Booking Date</span>
            <strong>
                <?php echo htmlspecialchars($date); ?>
            </strong>
        </div>

        <div class="row">
            <span>Show Time</span>
            <strong>
                <?php echo htmlspecialchars($show_time); ?>
            </strong>
        </div>

        <div class="row">
            <span>Number of Tickets</span>
            <strong>
                <?php echo htmlspecialchars((string)$tickets); ?>
            </strong>
        </div>

        <div class="row">
            <span>Seat Type</span>
            <strong>
                <?php echo htmlspecialchars($seat_type); ?>
            </strong>
        </div>

        <div class="row">
            <span>Ticket Total</span>
            <strong>
                Rs. <?php echo number_format($ticket_total, 2); ?>
            </strong>
        </div>

        <div class="row">
            <span>Drinks Total</span>
            <strong>
                Rs. <?php echo number_format($drink_total, 2); ?>
            </strong>
        </div>

        <div class="row">
            <span>Popcorn Total</span>
            <strong>
                Rs. <?php echo number_format($popcorn_total, 2); ?>
            </strong>
        </div>

        <div class="total">
            <span>Grand Total</span>
            <span>
                Rs. <?php echo number_format($grand_total, 2); ?>
            </span>
        </div>

    </div>

    <div class="buttons">

        <a href="landing.php" class="button home">
            Back to Home
        </a>

        <a href="booking.php" class="button">
            Book Another Ticket
        </a>

    </div>

    <div class="footer">
        Thank you for choosing our Movie Ticket Booking System!
    </div>

</div>

</body>

</html>
