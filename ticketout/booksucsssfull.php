<?php

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_GET['id'])) {
    header("Location: booking.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM bookings WHERE id = '$id'";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Ticket not found.");
}

$booking = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Movie Ticket</title>

    <style>

        body {
            font-family: Arial;
            background: #eee;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .ticket {
            width: 350px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px gray;
        }

        h1 {
            text-align: center;
            color: #6c4cc4;
        }

        h2 {
            text-align: center;
        }

        .details {
            margin-top: 20px;
        }

        .details p {
            font-size: 17px;
            border-bottom: 1px solid #ddd;
            padding: 8px;
        }

        .total {
            background: #4b1f1f;
            color: white;
            text-align: center;
            padding: 12px;
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: #9780d7;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

    </style>

</head>

<body>

<div class="ticket">

    <h1>MOVIE TICKET</h1>

    <h2>Movie Ticket</h2>

    <div class="details">

        <p>
            <b>Booking ID:</b>
            #<?php echo $booking['id']; ?>
        </p>

        <p>
            <b>Date:</b>
            <?php echo $booking['booking_date']; ?>
        </p>

        <p>
            <b>Show Time:</b>
            <?php echo $booking['show_time']; ?>
        </p>

        <p>
            <b>Tickets:</b>
            <?php echo $booking['tickets']; ?>
        </p>

        <p>
            <b>Seat Type:</b>
            <?php echo $booking['seat_type']; ?>
        </p>

        <p>
            <b>Price:</b>
            Rs. <?php echo $booking['price']; ?>
        </p>

    </div>

    <div class="total">

        Total:
        Rs. <?php echo $booking['total_price']; ?>

    </div>

    <button >
        Print Ticket
    </button>

</div>

</body>

</html>