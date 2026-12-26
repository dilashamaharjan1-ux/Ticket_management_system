
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . htmlspecialchars(mysqli_connect_error()));
}

$popcorn_total = (float)($_SESSION['popcorn_total'] ?? 0);
$drink_total = (float)($_SESSION['drink_total'] ?? 0);
$grand_menu_total = $popcorn_total + $drink_total;

$food_count = 0;
$drink_count = 0;

$food_count_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM menu WHERE category = 'Popcorn'"
);

if ($food_count_result) {
    $food_count_row = mysqli_fetch_assoc($food_count_result);
    $food_count = (int)($food_count_row['total'] ?? 0);
}

$drink_count_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM menu WHERE category = 'Drink'"
);

if ($drink_count_result) {
    $drink_count_row = mysqli_fetch_assoc($drink_count_result);
    $drink_count = (int)($drink_count_row['total'] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Food & Drink Menu</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f4f4;
    color: #222;
}

header {
    background: #171717;
    color: white;
    padding: 20px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

header h1 {
    color: #87ceeb;
    font-size: 25px;
}

.container {
    width: min(1100px, 92%);
    margin: 35px auto;
}

.intro {
    text-align: center;
    margin-bottom: 28px;
}

.intro h2 {
    font-size: 30px;
    margin-bottom: 10px;
}

.intro p {
    color: #666;
    line-height: 1.5;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px;
}

.menu-card {
    background: white;
    border-radius: 12px;
    padding: 28px;
    box-shadow: 0 3px 12px rgba(0,0,0,.09);
    text-align: center;
    border-top: 5px solid #6a0dad;
}

.menu-card.drinks {
    border-top-color: #87ceeb;
}

.menu-icon {
    font-size: 55px;
    margin-bottom: 14px;
}

.menu-card h3 {
    font-size: 23px;
    margin-bottom: 10px;
}

.menu-card p {
    color: #666;
    margin-bottom: 18px;
}

.count {
    font-weight: bold;
    color: #555;
    margin-bottom: 18px;
}

.action {
    display: inline-block;
    padding: 12px 22px;
    background: #6a0dad;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

.drinks .action {
    background: #2186a8;
}

.action:hover {
    opacity: .85;
}

.summary {
    background: white;
    margin-top: 28px;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
}

.summary h3 {
    margin-bottom: 16px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.summary-row.total {
    border-bottom: 0;
    font-size: 20px;
    font-weight: bold;
    color: #6a0dad;
    padding-top: 17px;
}

.bottom-actions {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 22px;
}

.secondary {
    display: inline-block;
    padding: 12px 20px;
    background: #555;
    color: white;
    text-decoration: none;
    border-radius: 6px;
}

.continue {
    display: inline-block;
    padding: 12px 20px;
    background: #6a0dad;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

@media (max-width: 650px) {
    .menu-grid {
        grid-template-columns: 1fr;
    }

    header {
        justify-content: center;
        text-align: center;
    }

    .bottom-actions {
        flex-direction: column;
    }

    .bottom-actions a {
        text-align: center;
    }
}
</style>
</head>

<body>

<header>
    <h1>Movie Ticket Food & Drinks</h1>
</header>

<main class="container">

    <section class="intro">
        <h2>Choose Your Snacks</h2>
        <p>Select popcorn and drinks to enjoy with your movie. Your selected totals will be shown below.</p>
    </section>

    <section class="menu-grid">

        <div class="menu-card">
            <div class="menu-icon">🍿</div>
            <h3>Popcorn & Food</h3>
            <p>Choose your favourite popcorn and snacks.</p>
            <div class="count">
                <?php echo $food_count; ?> items available
            </div>
            <a class="action" href="popcorn.php">View Food Menu</a>
        </div>

        <div class="menu-card drinks">
            <div class="menu-icon">🥤</div>
            <h3>Drinks</h3>
            <p>Choose a drink to enjoy with your movie.</p>
            <div class="count">
                <?php echo $drink_count; ?> items available
            </div>
            <a class="action" href="drink.php">View Drinks Menu</a>
        </div>

    </section>

    <section class="summary">

        <h3>Your Order Summary</h3>

        <div class="summary-row">
            <span>Popcorn / Food Total</span>
            <strong>Rs. <?php echo number_format($popcorn_total, 2); ?></strong>
        </div>

        <div class="summary-row">
            <span>Drinks Total</span>
            <strong>Rs. <?php echo number_format($drink_total, 2); ?></strong>
        </div>

        <div class="summary-row total">
            <span>Menu Grand Total</span>
            <span>Rs. <?php echo number_format($grand_menu_total, 2); ?></span>
        </div>

        <div class="bottom-actions">
            <a class="secondary" href="landing.php">Back to Home</a>
            <a class="continue" href="booking.php">Continue to Booking</a>
        </div>

    </section>

</main>

</body>
</html>
