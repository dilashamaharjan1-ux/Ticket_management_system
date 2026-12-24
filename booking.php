
<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

$fullname = $_SESSION['fullname'] ?? "Customer";

$message = "";

$total_price = 0;

$drink_total = $_SESSION['drink_total'] ?? 0;
$popcorn_total = $_SESSION['popcorn_total'] ?? 0;

$grand_total = 0;

$today = date('Y-m-d');
$max_date = date('Y-m-d', strtotime('+3 days'));

if (isset($_POST['book'])) {

    $date = $_POST['date'];
    $show_time = $_POST['show_time'];
    $tickets = (int)$_POST['tickets'];
    $seat_type = $_POST['seat_type'];

    if ($date < $today || $date > $max_date) {

        $message = "Please select a date within the next 3 days.";

    } elseif ($tickets <= 0 || $tickets > 5) {

        $message = "Please select between 1 and 5 tickets.";

    } else {

        if ($seat_type == "Silver") {

            $price = 250;

        } elseif ($seat_type == "Gold") {

            $price = 350;

        } elseif ($seat_type == "VIP") {

            $price = 500;

        } else {

            $price = 0;
        }

        if ($price == 0) {

            $message = "Please select a valid seat type.";

        } else {

            $total_price = $tickets * $price;

            $grand_total = $total_price + $drink_total + $popcorn_total;

            $sql = "INSERT INTO booking
                    (email, booking_date, show_time, tickets, seat_type, price, total_price)
                    VALUES
                    ('$email', '$date', '$show_time', '$tickets', '$seat_type', '$price', '$grand_total')";

            if (mysqli_query($conn, $sql)) {

                $_SESSION['booking_id'] = mysqli_insert_id($conn);
                $_SESSION['booking_total'] = $grand_total;
                $_SESSION['booking_date'] = $date;
                $_SESSION['booking_time'] = $show_time;
                $_SESSION['booking_tickets'] = $tickets;
                $_SESSION['booking_seat'] = $seat_type;

                header("Location: booking_successful.php");
                exit();

            } else {

                $message = "Booking Failed: " . mysqli_error($conn);
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Movie Ticket Booking</title>

    <style>

        body {
            justify-content: center;
            align-items: center;
            display: flex;
            min-height: 100vh;
            background: #f5f5f5;
            margin: 0;
        }

        .all {
            width: 400px;
            background: white;
            box-shadow: 0 3px 10px gray;
        }

        .booking {
            background: #d2ecee;
            color: rgb(124, 25, 61);
            padding: 20px 45px;
            display: grid;
            gap: 15px;
            font-size: 20px;
        }

        h2 {
            text-align: center;
        }

        input[type="date"],
        select {
            width: 100%;
            padding: 15px;
            font-size: 17px;
            border: 1px solid #f26e6e;
            border-radius: 8px;
            box-sizing: border-box;
            margin-top: 5px;
        }

        .button {
            background: #9780d7;
            color: white;
            padding: 15px 45px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
            margin-top: 5px;
        }

        .button:hover {
            background: #765fc2;
        }

        .message {
            background: #d4edda;
            color: green;
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            margin-top: 10px;
        }

        .total {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            color: #222;
            font-size: 20px;
            font-weight: bold;
            margin-top: 10px;
        }

        .grand-total {
            background: #4b1f1f;
            color: white;
            padding: 18px;
            border-radius: 8px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin-top: 10px;
        }

    </style>

</head>

<body>

<div class="all">

    <div class="booking">

        <h2>Book Movie Tickets</h2>

        <a href="menu.php">

            <button type="button" class="button">
                Menu
            </button>

        </a>

        <form method="POST">

            <div>

                <label>Date</label>

                <input
                    type="date"
                    name="date"
                    min="<?php echo $today; ?>"
                    max="<?php echo $max_date; ?>"
                    required>

            </div>

            <div>

                <label>Show Time</label>

                <select name="show_time" required>

                    <option value="">
                        Select Time
                    </option>

                    <option value="10:00 AM">
                        10:00 AM
                    </option>

                    <option value="1:00 PM">
                        1:00 PM
                    </option>

                    <option value="4:00 PM">
                        4:00 PM
                    </option>

                    <option value="7:00 PM">
                        7:00 PM
                    </option>

                </select>

            </div>

            <div>

                <label>Tickets</label>

                <select name="tickets" required>

                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>

                </select>

            </div>

            <div>

                <label>Seat Type</label>

                <select name="seat_type" required>

                    <option value="">
                        Select Seat
                    </option>

                    <option value="Silver">
                        Silver - Rs. 250
                    </option>

                    <option value="Gold">
                        Gold - Rs. 350
                    </option>

                    <option value="VIP">
                        VIP - Rs. 500
                    </option>

                </select>

            </div>

            <button
                type="submit"
                name="book"
                class="button">

                Book Ticket

            </button>

        </form>

        <?php if ($total_price > 0) { ?>

            <div class="total">

                Ticket Total:
                Rs. <?php echo $total_price; ?>

            </div>

            <div class="total">

                Drinks Total:
                Rs. <?php echo $drink_total; ?>

            </div>

            <div class="total">

                Popcorn Total:
                Rs. <?php echo $popcorn_total; ?>

            </div>

            <div class="grand-total">

                Grand Total:
                Rs. <?php echo $grand_total; ?>

            </div>

        <?php } ?>

        <?php if ($message != "") { ?>

            <div class="message">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>

    </div>

</div>

</body>

</html>
