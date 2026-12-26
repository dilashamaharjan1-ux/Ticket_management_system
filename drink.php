
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_GET['drink_id'])) {

    $drink_id = (int)$_GET['drink_id'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT price FROM menu WHERE menu_id = ? AND category = 'Drink'"
    );

    mysqli_stmt_bind_param($stmt, "i", $drink_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($drink = mysqli_fetch_assoc($result)) {

        $_SESSION['drink_total'] =
            ($_SESSION['drink_total'] ?? 0) + (float)$drink['price'];
    }

    mysqli_stmt_close($stmt);

    header("Location: drink.php");
    exit();
}

$drinks = mysqli_query(
    $conn,
    "SELECT * FROM menu
     WHERE category = 'Drink'
     ORDER BY menu_id DESC"
);

$drink_total = $_SESSION['drink_total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Drinks Menu</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f3f7;
    color: #222;
}

/* HEADER */

.header {
    background: #171323;
    color: white;
    padding: 22px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.header h1 {
    font-size: 28px;
    letter-spacing: 1px;
}

.back-button {
    background: #7552c8;
    color: white;
    padding: 12px 23px;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

.back-button:hover {
    background: #52349e;
    transform: translateY(-2px);
}

/* CONTAINER */

.container {
    max-width: 1250px;
    margin: auto;
    padding: 40px 25px;
}

.container > h2 {
    font-size: 27px;
    color: #211936;
    margin-bottom: 30px;
}

/* CARDS */

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 28px;
}

.card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: 0.3s;
    border-bottom: 4px solid #7552c8;
}

.card:hover {
    transform: translateY(-7px);
    box-shadow: 0 10px 25px rgba(117,82,200,0.2);
}

.card img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    display: block;
}

.card-content {
    padding: 22px;
    text-align: center;
}

.card-content h3 {
    font-size: 21px;
    margin-bottom: 12px;
    color: #211936;
}

.price {
    font-size: 19px;
    font-weight: bold;
    color: #7552c8;
}

/* ORDER BUTTON */

.order-button {
    display: block;
    margin-top: 18px;
    padding: 13px;
    background: #211936;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

.order-button:hover {
    background: #7552c8;
}

/* TOTAL */

.total-box {
    margin-top: 45px;
    background: white;
    padding: 30px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    border-top: 5px solid #7552c8;
}

.total-box h2 {
    margin-bottom: 15px;
    color: #211936;
}

.total-price {
    font-size: 32px;
    font-weight: bold;
    color: #7552c8;
}

/* EMPTY */

.no-drink {
    grid-column: 1 / -1;
    background: white;
    padding: 50px;
    text-align: center;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.no-drink h2 {
    color: #211936;
    margin-bottom: 12px;
}

.no-drink p {
    color: #777;
}

/* RESPONSIVE */

@media(max-width: 600px) {

    .header {
        padding: 18px;
        flex-direction: column;
        gap: 15px;
    }

    .header h1 {
        font-size: 24px;
    }

    .container {
        padding: 25px 15px;
    }

    .total-box {
        padding: 22px;
    }

}

</style>

</head>

<body>

<div class="header">

    <h1>🥤 Drinks Menu</h1>

    <a href="menu.php" class="back-button">
        Back to Menu
    </a>

</div>

<div class="container">

    <h2>Choose Your Favourite Drinks</h2>

    <div class="cards">

        <?php if ($drinks && mysqli_num_rows($drinks) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($drinks)) { ?>

                <div class="card">

                    <?php if (!empty($row['image'])) { ?>

                        <img
                            src="drink/<?php echo htmlspecialchars($row['image']); ?>"
                            alt="<?php echo htmlspecialchars($row['item_name']); ?>"
                        >

                    <?php } else { ?>

                        <div style="height:240px; display:flex; align-items:center; justify-content:center; background:#eee; font-size:60px;">
                            🥤
                        </div>

                    <?php } ?>

                    <div class="card-content">

                        <h3>
                            <?php echo htmlspecialchars($row['item_name']); ?>
                        </h3>

                        <div class="price">
                            Rs. <?php echo number_format($row['price'], 2); ?>
                        </div>

                        <a
                            href="drink.php?drink_id=<?php echo (int)$row['menu_id']; ?>"
                            class="order-button"
                        >
                            Order Now
                        </a>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="no-drink">

                <h2>No Drinks Available</h2>

                <p>Add drinks from the Admin Dashboard.</p>

            </div>

        <?php } ?>

    </div>

    <div class="total-box">

        <h2>Your Drinks Total</h2>

        <div class="total-price">
            Rs. <?php echo number_format($drink_total, 2); ?>
        </div>

    </div>

</div>

</body>
</html>
