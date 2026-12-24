
<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_GET['popcorn_id'])) {

    $popcorn_id = (int)$_GET['popcorn_id'];

    $popcorn_query = mysqli_query(
        $conn,
        "SELECT price FROM menu
         WHERE menu_id = $popcorn_id
         AND category = 'Popcorn'"
    );

    if ($popcorn_query && mysqli_num_rows($popcorn_query) > 0) {

        $popcorn = mysqli_fetch_assoc($popcorn_query);

        $_SESSION['popcorn_total'] =
            ($_SESSION['popcorn_total'] ?? 0) + (float)$popcorn['price'];
    }

    header("Location: popcorn.php");
    exit();
}

$popcorn = mysqli_query(
    $conn,
    "SELECT * FROM menu
     WHERE category = 'Popcorn'
     ORDER BY menu_id DESC"
);

$popcorn_total = $_SESSION['popcorn_total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Popcorn</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f7f9fc;
    color: #333333;
}

.header {
    background: #ffffff;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 3px solid #b9e6f5;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.header h1 {
    font-size: 28px;
    color: #6a0dad;
}

.back {
    background: #d9b8f3;
    color: #4b147a;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

.back:hover {
    background: #b9e6f5;
    color: #333333;
}

.container {
    padding: 30px;
}

.container > h2 {
    margin-bottom: 25px;
    font-size: 25px;
    color: #444444;
}

.cards {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
}

.card {
    width: 280px;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: 0.3s;
    border-top: 4px solid #d9b8f3;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 18px rgba(106,13,173,0.15);
}

.card img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    display: block;
}

.card-content {
    padding: 18px;
    text-align: center;
}

.card-content h3 {
    font-size: 20px;
    margin-bottom: 10px;
    color: #444444;
}

.price {
    font-size: 18px;
    font-weight: bold;
    color: #7b3fb5;
}

.order-button {
    display: block;
    margin-top: 15px;
    padding: 10px;
    background: #b9e6f5;
    color: #333333;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

.order-button:hover {
    background: #d9b8f3;
    color: #4b147a;
}

.total-box {
    margin-top: 35px;
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    border-top: 5px solid #6a0dad;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.total-box h2 {
    margin-bottom: 10px;
    color: #6a0dad;
}

.total-price {
    font-size: 28px;
    font-weight: bold;
    color: #333333;
}

.no-food {
    width: 100%;
    background: #ffffff;
    padding: 40px;
    text-align: center;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    border-top: 5px solid #b9e6f5;
}

.no-food h2 {
    color: #555555;
    margin-bottom: 10px;
}

.no-food p {
    color: #888888;
}

</style>

</head>

<body>

<div class="header">

    <h1>🍿 Popcorn</h1>

    <a href="Menu.php" class="back">
        Back to Menu
    </a>

</div>

<div class="container">

    <h2>Available Popcorn</h2>

    <div class="cards">

        <?php if ($popcorn && mysqli_num_rows($popcorn) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($popcorn)) { ?>

                <div class="card">

                    <?php if (!empty($row['image'])) { ?>

                        <img
                            src="food/<?php echo htmlspecialchars($row['image']); ?>"
                            alt="<?php echo htmlspecialchars($row['item_name']); ?>"
                        >

                    <?php } ?>

                    <div class="card-content">

                        <h3>
                            <?php echo htmlspecialchars($row['item_name']); ?>
                        </h3>

                        <div class="price">
                            Rs. <?php echo htmlspecialchars($row['price']); ?>
                        </div>

                        <a
                            href="popcorn.php?popcorn_id=<?php echo (int)$row['menu_id']; ?>"
                            class="order-button"
                        >
                            Order
                        </a>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="no-food">

                <h2>No Popcorn Available</h2>

                <p>
                    Add popcorn from the Admin Dashboard.
                </p>

            </div>

        <?php } ?>

    </div>

    <div class="total-box">

        <h2>Total Popcorn</h2>

        <div class="total-price">
            Rs. <?php echo number_format($popcorn_total, 2); ?>
        </div>

    </div>

</div>

</body>
</html>
