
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

$drink_total = (float)($_SESSION['drink_total'] ?? 0);
$popcorn_total = (float)($_SESSION['popcorn_total'] ?? 0);

$total_price = 0;
$grand_total = $drink_total + $popcorn_total;

$today = date('Y-m-d');
$max_date = date('Y-m-d', strtotime('+3 days'));

// Get available movies
$movies = mysqli_query(
    $conn,
    "SELECT movie_id, title FROM movie ORDER BY movie_id DESC"
);

if (!$movies) {
    die("Movie query failed: " . mysqli_error($conn));
}

// Booking process
if (isset($_POST['book'])) {

    $movie_id = (int)($_POST['movie_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $show_time = $_POST['show_time'] ?? '';
    $tickets = (int)($_POST['tickets'] ?? 0);
    $seat_type = $_POST['seat_type'] ?? '';

    $valid_times = ["10:00 AM", "1:00 PM", "4:00 PM", "7:00 PM"];

    if (empty($date) || $date < $today || $date > $max_date) {

        $message = "Please select a date within the next 3 days.";

    } elseif (!in_array($show_time, $valid_times, true)) {

        $message = "Please select a valid show time.";

    } elseif ($tickets < 1 || $tickets > 5) {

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

            // Check selected movie
            $movie_check = mysqli_prepare(
                $conn,
                "SELECT movie_id, title FROM movie WHERE movie_id = ?"
            );

            mysqli_stmt_bind_param($movie_check, "i", $movie_id);
            mysqli_stmt_execute($movie_check);

            $movie_result = mysqli_stmt_get_result($movie_check);
            $selected_movie = mysqli_fetch_assoc($movie_result);

            mysqli_stmt_close($movie_check);

            if (!$selected_movie) {

                $message = "Please select a valid movie.";

            } else {

                // Get logged-in user ID
                $user_query = mysqli_prepare(
                    $conn,
                    "SELECT user_id FROM users WHERE email = ?"
                );

                mysqli_stmt_bind_param($user_query, "s", $email);
                mysqli_stmt_execute($user_query);

                $user_result = mysqli_stmt_get_result($user_query);
                $user = mysqli_fetch_assoc($user_result);

                mysqli_stmt_close($user_query);

                if (!$user) {

                    $message = "User not found. Please login again.";

                } else {

                    $user_id = (int)$user['user_id'];

                    $total_price = $tickets * $price;
                    $grand_total = $total_price + $drink_total + $popcorn_total;

                    // Insert booking
                    $stmt = mysqli_prepare(
                        $conn,
                        "INSERT INTO booking
                        (user_id, movie_id, email, booking_date, show_time,
                         tickets, seat_type, price, total_price)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    );

                    if (!$stmt) {

                        $message = "Database error: " . mysqli_error($conn);

                    } else {

                        mysqli_stmt_bind_param(
                            $stmt,
                            "iisssisdd",
                            $user_id,
                            $movie_id,
                            $email,
                            $date,
                            $show_time,
                            $tickets,
                            $seat_type,
                            $price,
                            $grand_total
                        );

                        if (mysqli_stmt_execute($stmt)) {

                            $_SESSION['booking_id'] = mysqli_insert_id($conn);
                            $_SESSION['booking_name'] = $fullname;
                            $_SESSION['booking_email'] = $email;
                            $_SESSION['booking_movie'] = $selected_movie['title'];
                            $_SESSION['booking_total'] = $grand_total;
                            $_SESSION['booking_ticket_total'] = $total_price;
                            $_SESSION['booking_drink_total'] = $drink_total;
                            $_SESSION['booking_popcorn_total'] = $popcorn_total;
                            $_SESSION['booking_date'] = $date;
                            $_SESSION['booking_time'] = $show_time;
                            $_SESSION['booking_tickets'] = $tickets;
                            $_SESSION['booking_seat'] = $seat_type;

                            mysqli_stmt_close($stmt);
                            mysqli_close($conn);

                            header("Location: booking_successful.php");
                            exit();

                        } else {

                            $message = "Booking Failed: " . mysqli_stmt_error($stmt);

                        }

                        mysqli_stmt_close($stmt);
                    }
                }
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
    padding: 30px 15px;
}

.all {
    width: 100%;
    max-width: 460px;
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
}

.booking {
    padding: 30px;
}

.heading {
    text-align: center;
    margin-bottom: 25px;
}

.heading h2 {
    font-size: 28px;
    color: #271c3d;
    margin-bottom: 8px;
}

.heading p {
    color: #888;
    font-size: 14px;
}

.button {
    display: block;
    width: 100%;
    padding: 14px;
    background: #7552c8;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    transition: 0.3s;
}

.button:hover {
    background: #52349e;
    transform: translateY(-2px);
}

.menu-btn {
    margin-bottom: 22px;
    background: #222;
}

.menu-btn:hover {
    background: #444;
}

form {
    display: grid;
    gap: 18px;
}

.form-group label {
    display: block;
    font-size: 15px;
    font-weight: bold;
    color: #333;
    margin-bottom: 8px;
}

input[type="date"],
select {
    width: 100%;
    padding: 14px;
    border: 1px solid #ddd;
    border-radius: 9px;
    background: #fafafa;
    font-size: 15px;
    outline: none;
    color: #333;
    transition: 0.3s;
}

input[type="date"]:focus,
select:focus {
    border-color: #7552c8;
    box-shadow: 0 0 5px rgba(117,82,200,0.3);
}

.book-btn {
    margin-top: 5px;
}

.message {
    background: #ffe5e5;
    color: #c62828;
    padding: 13px;
    text-align: center;
    border-radius: 8px;
    margin-top: 18px;
    font-size: 14px;
}

.total-section {
    margin-top: 25px;
    padding: 18px;
    background: #f5f2fb;
    border-radius: 12px;
}

.total-section h3 {
    color: #271c3d;
    font-size: 18px;
    margin-bottom: 15px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    color: #444;
    border-bottom: 1px solid #ddd;
    font-size: 15px;
}

.grand-total {
    display: flex;
    justify-content: space-between;
    background: #271c3d;
    color: white;
    padding: 17px;
    margin-top: 15px;
    border-radius: 9px;
    font-size: 18px;
    font-weight: bold;
}

.footer {
    text-align: center;
    color: #999;
    font-size: 12px;
    padding: 15px;
}

@media(max-width: 480px) {

    .booking {
        padding: 22px;
    }

    .heading h2 {
        font-size: 24px;
    }

}

</style>

</head>

<body>

<div class="all">

    <div class="booking">

        <div class="heading">
            <h2>Movie Ticket Booking</h2>
            <p>Book your favourite movie tickets</p>
        </div>

        <a href="menu.php" class="button menu-btn">
            Menu
        </a>

        <form method="POST">

            <div class="form-group">

                <label>Select Movie</label>

                <select name="movie_id" required>

                    <option value="">Select Movie</option>

                    <?php
                    mysqli_data_seek($movies, 0);

                    while ($movie = mysqli_fetch_assoc($movies)) {
                    ?>

                        <option value="<?php echo $movie['movie_id']; ?>"
                            <?php
                            if (isset($_POST['movie_id']) &&
                                $_POST['movie_id'] == $movie['movie_id']) {
                                echo "selected";
                            }
                            ?>>
                            <?php echo htmlspecialchars($movie['title']); ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="form-group">

                <label>Date</label>

                <input type="date"
                       name="date"
                       min="<?php echo $today; ?>"
                       max="<?php echo $max_date; ?>"
                       value="<?php echo htmlspecialchars($_POST['date'] ?? ''); ?>"
                       required>

            </div>

            <div class="form-group">

                <label>Show Time</label>

                <select name="show_time" required>

                    <option value="">Select Show Time</option>
                    <option value="10:00 AM">10:00 AM</option>
                    <option value="1:00 PM">1:00 PM</option>
                    <option value="4:00 PM">4:00 PM</option>
                    <option value="7:00 PM">7:00 PM</option>

                </select>

            </div>

            <div class="form-group">

                <label>Number of Tickets</label>

                <select name="tickets" required>

                    <option value="1">1 Ticket</option>
                    <option value="2">2 Tickets</option>
                    <option value="3">3 Tickets</option>
                    <option value="4">4 Tickets</option>
                    <option value="5">5 Tickets</option>

                </select>

            </div>

            <div class="form-group">

                <label>Seat Type</label>

                <select name="seat_type" required>

                    <option value="">Select Seat Type</option>
                    <option value="Silver">Silver - Rs. 250</option>
                    <option value="Gold">Gold - Rs. 350</option>
                    <option value="VIP">VIP - Rs. 500</option>

                </select>

            </div>

            <button type="submit" name="book" class="button book-btn">
                Book Ticket
            </button>

        </form>

        <?php if ($message != "") { ?>

            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <div class="total-section">

            <h3>Booking Summary</h3>

            <div class="total-row">
                <span>Drinks Total</span>
                <strong>
                    Rs. <?php echo number_format($drink_total, 2); ?>
                </strong>
            </div>

            <div class="total-row">
                <span>Popcorn Total</span>
                <strong>
                    Rs. <?php echo number_format($popcorn_total, 2); ?>
                </strong>
            </div>

            <div class="total-row">
                <span>Ticket Total</span>
                <strong>
                    Rs. <?php echo number_format($total_price, 2); ?>
                </strong>
            </div>

            <div class="grand-total">
                <span>Grand Total</span>
                <span>
                    Rs. <?php echo number_format($grand_total, 2); ?>
                </span>
            </div>

        </div>

    </div>

    <div class="footer">
        Thank you for choosing our movie booking system.
    </div>

</div>

</body>
</html>
