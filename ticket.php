
<?php
session_start();

// Get booking details from session
$fullname = $_SESSION['fullname'] ?? 'Customer';
$movie = $_SESSION['movie_title'] ?? 'Movie Name';
$date = $_SESSION['date'] ?? '';
$show_time = $_SESSION['show_time'] ?? '';
$seat_type = $_SESSION['seat_type'] ?? '';
$tickets = $_SESSION['tickets'] ?? 0;

$ticket_total = $_SESSION['total_price'] ?? 0;
$popcorn_total = $_SESSION['popcorn_total'] ?? 0;
$drink_total = $_SESSION['drink_total'] ?? 0;

$grand_total = $ticket_total + $popcorn_total + $drink_total;

$ticket_id = $_SESSION['ticket_id'] ?? 'TKT' . date('YmdHis');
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

.container {
    max-width: 650px;
    margin: auto;
}

.ticket {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.header {
    background: #171717;
    color: white;
    text-align: center;
    padding: 25px;
}

.header h1 {
    color: #ff9800;
    margin-bottom: 8px;
}

.header p {
    font-size: 13px;
    letter-spacing: 2px;
}

.movie {
    background: #ff9800;
    color: white;
    text-align: center;
    padding: 25px;
}

.movie h2 {
    font-size: 27px;
    margin-bottom: 8px;
}

.details {
    padding: 25px;
}

.details h3 {
    margin-bottom: 15px;
    color: #171717;
}

.row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px dashed #cccccc;
    gap: 15px;
}

.row span:first-child {
    color: #666;
}

.row span:last-child {
    font-weight: bold;
    text-align: right;
}

.total {
    background: #171717;
    color: white;
    padding: 20px;
}

.total .row {
    border-color: #555;
}

.total .row:last-child {
    font-size: 20px;
    color: #ff9800;
}

.ticket-id {
    text-align: center;
    padding: 20px;
    border-top: 2px dashed #aaa;
}

.ticket-id h3 {
    color: #ff9800;
    margin-bottom: 8px;
}

.ticket-id p {
    color: #666;
    font-size: 13px;
}

.buttons {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-top: 25px;
}

button, a {
    border: none;
    padding: 12px 22px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
}

.print {
    background: #ff9800;
    color: white;
}

.home {
    background: #171717;
    color: white;
}

@media print {
    body {
        background: white;
        padding: 0;
    }

    .container {
        max-width: 100%;
    }

    .ticket {
        box-shadow: none;
        border: 1px solid #ddd;
    }

    .buttons {
        display: none;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="ticket">

        <div class="header">
            <h1>MOVIE TICKET</h1>
            <p>ONLINE CINEMA BOOKING</p>
        </div>

        <div class="movie">
            <h2><?php echo htmlspecialchars($movie); ?></h2>
            <p>ADMIT ONE</p>
        </div>

        <div class="details">

            <h3>Booking Details</h3>

            <div class="row">
                <span>Customer Name</span>
                <span><?php echo htmlspecialchars($fullname); ?></span>
            </div>

            <div class="row">
                <span>Ticket ID</span>
                <span><?php echo htmlspecialchars($ticket_id); ?></span>
            </div>

            <div class="row">
                <span>Movie Name</span>
                <span><?php echo htmlspecialchars($movie); ?></span>
            </div>

            <div class="row">
                <span>Movie Date</span>
                <span><?php echo htmlspecialchars($date); ?></span>
            </div>

            <div class="row">
                <span>Show Time</span>
                <span><?php echo htmlspecialchars($show_time); ?></span>
            </div>

            <div class="row">
                <span>Seat Type</span>
                <span><?php echo htmlspecialchars($seat_type); ?></span>
            </div>

            <div class="row">
                <span>Number of Tickets</span>
                <span><?php echo htmlspecialchars((string)$tickets); ?></span>
            </div>

        </div>

        <div class="total">

            <div class="row">
                <span>Ticket Total</span>
                <span>Rs. <?php echo number_format($ticket_total, 2); ?></span>
            </div>

            <div class="row">
                <span>Popcorn Total</span>
                <span>Rs. <?php echo number_format($popcorn_total, 2); ?></span>
            </div>

            <div class="row">
                <span>Drink Total</span>
                <span>Rs. <?php echo number_format($drink_total, 2); ?></span>
            </div>

            <div class="row">
                <span>Grand Total</span>
                <span>Rs. <?php echo number_format($grand_total, 2); ?></span>
            </div>

        </div>

        <div class="ticket-id">
            <h3>THANK YOU!</h3>
            <p>Please show this ticket at the cinema entrance.</p>
        </div>

    </div>

    <div class="buttons">
        <button class="print" onclick="window.print()">Print Ticket</button>
        <a href="landing.php" class="home">Back to Home</a>
    </div>

</div>

</body>
</html>
