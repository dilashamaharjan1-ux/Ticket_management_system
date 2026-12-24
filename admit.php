```php
<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$message = "";

if (isset($_GET['delete_movie'])) {

    $movie_id = (int)$_GET['delete_movie'];

    $poster_query = mysqli_query(
        $conn,
        "SELECT poster FROM movie WHERE movie_id = $movie_id"
    );

    if ($poster_query && mysqli_num_rows($poster_query) > 0) {

        $poster_data = mysqli_fetch_assoc($poster_query);

        if (!empty($poster_data['poster'])) {

            $poster_path = "movie/" . $poster_data['poster'];

            if (file_exists($poster_path)) {
                unlink($poster_path);
            }
        }
    }

    mysqli_query(
        $conn,
        "DELETE FROM movie WHERE movie_id = $movie_id"
    );

    header("Location: admit.php");
    exit();
}


if (isset($_GET['delete_food'])) {

    $menu_id = (int)$_GET['delete_food'];

    $food_query = mysqli_query(
        $conn,
        "SELECT image FROM menu
         WHERE menu_id = $menu_id
         AND category = 'Popcorn'"
    );

    if ($food_query && mysqli_num_rows($food_query) > 0) {

        $food_data = mysqli_fetch_assoc($food_query);

        if (!empty($food_data['image'])) {

            $food_path = "food/" . $food_data['image'];

            if (file_exists($food_path)) {
                unlink($food_path);
            }
        }
    }

    mysqli_query(
        $conn,
        "DELETE FROM menu
         WHERE menu_id = $menu_id
         AND category = 'Popcorn'"
    );

    header("Location: admit.php");
    exit();
}


if (isset($_GET['delete_drink'])) {

    $menu_id = (int)$_GET['delete_drink'];

    $drink_query = mysqli_query(
        $conn,
        "SELECT image FROM menu
         WHERE menu_id = $menu_id
         AND category = 'Drink'"
    );

    if ($drink_query && mysqli_num_rows($drink_query) > 0) {

        $drink_data = mysqli_fetch_assoc($drink_query);

        if (!empty($drink_data['image'])) {

            $drink_path = "drink/" . $drink_data['image'];

            if (file_exists($drink_path)) {
                unlink($drink_path);
            }
        }
    }

    mysqli_query(
        $conn,
        "DELETE FROM menu
         WHERE menu_id = $menu_id
         AND category = 'Drink'"
    );

    header("Location: admit.php");
    exit();
}


if (isset($_GET['delete_booking'])) {

    $booking_id = (int)$_GET['delete_booking'];

    mysqli_query(
        $conn,
        "DELETE FROM booking
         WHERE booking_id = $booking_id"
    );

    header("Location: admit.php");
    exit();
}


if (isset($_GET['delete_user'])) {

    $user_id = (int)$_GET['delete_user'];

    mysqli_query(
        $conn,
        "DELETE FROM users
         WHERE id = $user_id"
    );

    header("Location: admit.php#users");
    exit();
}


if (isset($_POST['add_movie'])) {

    $title = trim($_POST['title']);
    $language = trim($_POST['language']);

    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {

        $poster_name = $_FILES['poster']['name'];
        $poster_tmp = $_FILES['poster']['tmp_name'];

        $extension = strtolower(
            pathinfo($poster_name, PATHINFO_EXTENSION)
        );

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowed)) {

            $new_poster_name =
                time() . "_" . basename($poster_name);

            if (!is_dir("movie")) {
                mkdir("movie", 0777, true);
            }

            move_uploaded_file(
                $poster_tmp,
                "movie/" . $new_poster_name
            );

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO movie
                (title, language, poster)
                VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $title,
                $language,
                $new_poster_name
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Movie added successfully.";
            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Invalid movie poster format.";
        }
    }
}


if (isset($_POST['add_food'])) {

    $item_name = trim($_POST['item_name']);
    $price = (int)$_POST['price'];

    if (
        isset($_FILES['food_image']) &&
        $_FILES['food_image']['error'] == 0
    ) {

        $image_name = $_FILES['food_image']['name'];
        $image_tmp = $_FILES['food_image']['tmp_name'];

        $extension = strtolower(
            pathinfo($image_name, PATHINFO_EXTENSION)
        );

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowed)) {

            $new_image_name =
                time() . "_" . basename($image_name);

            if (!is_dir("food")) {
                mkdir("food", 0777, true);
            }

            move_uploaded_file(
                $image_tmp,
                "food/" . $new_image_name
            );

            $category = "Popcorn";

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO menu
                (item_name, price, category, image)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "siss",
                $item_name,
                $price,
                $category,
                $new_image_name
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Food item added successfully.";
            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Invalid food image format.";
        }
    }
}


if (isset($_POST['add_drink'])) {

    $drink_name = trim($_POST['drink_name']);
    $drink_price = (int)$_POST['drink_price'];

    if (
        isset($_FILES['drink_image']) &&
        $_FILES['drink_image']['error'] == 0
    ) {

        $image_name = $_FILES['drink_image']['name'];
        $image_tmp = $_FILES['drink_image']['tmp_name'];

        $extension = strtolower(
            pathinfo($image_name, PATHINFO_EXTENSION)
        );

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowed)) {

            $new_image_name =
                time() . "_" . basename($image_name);

            if (!is_dir("drink")) {
                mkdir("drink", 0777, true);
            }

            move_uploaded_file(
                $image_tmp,
                "drink/" . $new_image_name
            );

            $category = "Drink";

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO menu
                (item_name, price, category, image)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "siss",
                $drink_name,
                $drink_price,
                $category,
                $new_image_name
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Drink added successfully.";
            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Invalid drink image format.";
        }
    }
}


$user_query = mysqli_query(
    $conn,
    "SELECT * FROM users"
);

$booking_query = mysqli_query(
    $conn,
    "SELECT * FROM booking
     ORDER BY booking_id DESC"
);

$movie_query = mysqli_query(
    $conn,
    "SELECT * FROM movie
     ORDER BY movie_id DESC"
);

$food_query = mysqli_query(
    $conn,
    "SELECT * FROM menu
     WHERE category = 'Popcorn'
     ORDER BY menu_id DESC"
);

$drink_query = mysqli_query(
    $conn,
    "SELECT * FROM menu
     WHERE category = 'Drink'
     ORDER BY menu_id DESC"
);


$user_count_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users"
);

$booking_count_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM booking"
);

$revenue_query = mysqli_query(
    $conn,
    "SELECT SUM(total_price) AS revenue FROM booking"
);


$user_count = 0;
$booking_count = 0;
$revenue = 0;


if ($user_count_query) {

    $user_count_data =
        mysqli_fetch_assoc($user_count_query);

    $user_count =
        $user_count_data['total'];
}


if ($booking_count_query) {

    $booking_count_data =
        mysqli_fetch_assoc($booking_count_query);

    $booking_count =
        $booking_count_data['total'];
}


if ($revenue_query) {

    $revenue_data =
        mysqli_fetch_assoc($revenue_query);

    $revenue =
        $revenue_data['revenue'] ?? 0;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Admin Dashboard</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #eeeeee;
    color: #222222;
}

.sidebar {
    width: 240px;
    height: 100vh;
    background: #171717;
    position: fixed;
    left: 0;
    top: 0;
    padding-top: 25px;
    overflow-y: auto;
}

.sidebar h2 {
    color: #87ceeb;
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: #ffffff;
    text-decoration: none;
    padding: 14px 20px;
    margin: 5px 10px;
    border-radius: 6px;
}

.sidebar a:hover {
    background: #6a0dad;
    color: #ffffff;
}

.main {
    margin-left: 240px;
    padding: 30px;
}

.topbar {
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    border-left: 5px solid #87ceeb;
}

.topbar h1 {
    font-size: 28px;
    color: #222222;
}

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
    border-top: 4px solid #6a0dad;
}

.card h3 {
    margin-bottom: 10px;
    color: #444444;
}

.card p {
    font-size: 25px;
    font-weight: bold;
    color: #6a0dad;
}

.section {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.section h2 {
    margin-bottom: 20px;
    color: #333333;
    padding-left: 10px;
}

.menu-form {
    max-width: 600px;
}

.menu-form label {
    display: block;
    margin-top: 15px;
    margin-bottom: 7px;
    font-weight: bold;
    color: #444444;
}

.menu-form input,
.menu-form select {
    width: 100%;
    padding: 12px;
    border: 1px solid #bbbbbb;
    border-radius: 6px;
    background: #f5f5f5;
    color: #222222;
}

.menu-form input:focus,
.menu-form select:focus {
    outline: none;
    border: 2px solid #87ceeb;
    background: #ffffff;
}

.add-button {
    margin-top: 20px;
    padding: 12px 25px;
    background: #6a0dad;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.add-button:hover {
    background: #87ceeb;
    color: #111111;
}

.success-message {
    background: #e8f4f8;
    color: #333333;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border-left: 5px solid #87ceeb;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

table th {
    background: #171717;
    color: #87ceeb;
    padding: 12px;
    text-align: left;
}

table td {
    padding: 12px;
    border-bottom: 1px solid #dddddd;
}

table tr:hover {
    background: #f1eafa;
}

.movie-poster,
.food-image {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 6px;
    border: 2px solid #87ceeb;
}

.delete-button {
    background: #555555;
    color: white;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
}

.delete-button:hover {
    background: #6a0dad;
}

.manage-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.manage-card {
    padding: 25px;
    border-radius: 10px;
    background: #f4f4f4;
    border: 1px solid #cccccc;
}

.manage-card h3 {
    margin-bottom: 10px;
    color: #333333;
}

.manage-card p {
    margin-bottom: 15px;
    color: #666666;
}

.manage-button {
    display: inline-block;
    padding: 10px 18px;
    text-decoration: none;
    color: white;
    border-radius: 6px;
    font-weight: bold;
}

.food-button {
    background: #6a0dad;
}

.drink-button {
    background: #87ceeb;
    color: #111111;
}

.manage-button:hover {
    background: #171717;
    color: #ffffff;
}

.logout {
    margin-top: 20px;
}

@media (max-width: 900px) {

    .cards {
        grid-template-columns: 1fr;
    }

    .manage-container {
        grid-template-columns: 1fr;
    }

    .sidebar {
        width: 200px;
    }

    .main {
        margin-left: 200px;
    }
}

@media (max-width: 600px) {

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    table {
        font-size: 12px;
    }

    table th,
    table td {
        padding: 8px;
    }
}

</style>

</head>

<body>

<div class="sidebar">

    <h2>ADMIN PANEL</h2>

    <a href="admit.php">Dashboard</a>

    <a href="#add-movie">Add Movie</a>

    <a href="#add-food">Add Food</a>

    <a href="#add-drink">Add Drink</a>

    <a href="#movies">Movies</a>

    <a href="#bookings">Bookings</a>

    <a href="#users">Users</a>

    <a href="popcorn.php">Food</a>

    <a href="drink.php">Drinks</a>

    <a href="logout.php" class="logout">Logout</a>

</div>


<div class="main">

    <div class="topbar">

        <h1>Ticket Booking Admin Dashboard</h1>

    </div>


    <?php if (!empty($message)) { ?>

        <div class="success-message">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php } ?>


    <div class="cards">

        <div class="card">

            <h3>Total Users</h3>

            <p><?php echo $user_count; ?></p>

        </div>

        <div class="card">

            <h3>Total Bookings</h3>

            <p><?php echo $booking_count; ?></p>

        </div>

        <div class="card">

            <h3>Total Revenue</h3>

            <p>
                Rs. <?php echo number_format($revenue, 2); ?>
            </p>

        </div>

    </div>


    <div class="section" id="add-movie">

        <h2>Add New Movie</h2>

        <form
            method="POST"
            enctype="multipart/form-data"
            class="menu-form"
        >

            <label>Movie Title</label>

            <input
                type="text"
                name="title"
                required
            >

            <label>Language</label>

            <input
                type="text"
                name="language"
                required
            >

            <label>Movie Poster</label>

            <input
                type="file"
                name="poster"
                accept="image/*"
                required
            >

            <button
                type="submit"
                name="add_movie"
                class="add-button"
            >
                Add Movie
            </button>

        </form>

    </div>


    <div class="section" id="add-food">

        <h2>Add Popcorn / Food</h2>

        <form
            method="POST"
            enctype="multipart/form-data"
            class="menu-form"
        >

            <label>Food Name</label>

            <input
                type="text"
                name="item_name"
                required
            >

            <label>Price</label>

            <input
                type="number"
                name="price"
                min="0"
                required
            >

            <label>Food Image</label>

            <input
                type="file"
                name="food_image"
                accept="image/*"
                required
            >

            <button
                type="submit"
                name="add_food"
                class="add-button"
            >
                Add Food
            </button>

        </form>

    </div>


    <div class="section" id="add-drink">

        <h2>Add Drink</h2>

        <form
            method="POST"
            enctype="multipart/form-data"
            class="menu-form"
        >

            <label>Drink Name</label>

            <input
                type="text"
                name="drink_name"
                required
            >

            <label>Drink Price</label>

            <input
                type="number"
                name="drink_price"
                min="0"
                required
            >

            <label>Drink Image</label>

            <input
                type="file"
                name="drink_image"
                accept="image/*"
                required
            >

            <button
                type="submit"
                name="add_drink"
                class="add-button"
            >
                Add Drink
            </button>

        </form>

    </div>


    <div class="section">

        <h2>Food & Drink Management</h2>

        <div class="manage-container">

            <div class="manage-card">

                <h3>Food / Popcorn</h3>

                <p>
                    Manage all popcorn and food items.
                </p>

                <a
                    href="popcorn.php"
                    class="manage-button food-button"
                >
                    Open Food
                </a>

            </div>

            <div class="manage-card">

                <h3>Drinks</h3>

                <p>
                    Manage all available drinks.
                </p>

                <a
                    href="drink.php"
                    class="manage-button drink-button"
                >
                    Open Drinks
                </a>

            </div>

        </div>

    </div>


    <div class="section">

        <h2>Added Food Items</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Action</th>

            </tr>

            <?php if ($food_query && mysqli_num_rows($food_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($food_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['menu_id']; ?>
                        </td>

                        <td>

                            <?php if (!empty($row['image'])) { ?>

                                <img
                                    src="food/<?php echo htmlspecialchars($row['image']); ?>"
                                    class="food-image"
                                >

                            <?php } ?>

                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['item_name']); ?>
                        </td>

                        <td>
                            Rs.
                            <?php echo number_format($row['price'], 2); ?>
                        </td>

                        <td>

                            <a
                                href="admit.php?delete_food=<?php echo $row['menu_id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Delete this food item?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="5">
                        No food items found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <div class="section">

        <h2>Added Drink Items</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Action</th>

            </tr>

            <?php if ($drink_query && mysqli_num_rows($drink_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($drink_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['menu_id']; ?>
                        </td>

                        <td>

                            <?php if (!empty($row['image'])) { ?>

                                <img
                                    src="drink/<?php echo htmlspecialchars($row['image']); ?>"
                                    class="food-image"
                                >

                            <?php } ?>

                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['item_name']); ?>
                        </td>

                        <td>
                            Rs.
                            <?php echo number_format($row['price'], 2); ?>
                        </td>

                        <td>

                            <a
                                href="admit.php?delete_drink=<?php echo $row['menu_id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Delete this drink?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="5">
                        No drink items found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <div class="section" id="movies">

        <h2>Movies</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Poster</th>
                <th>Title</th>
                <th>Language</th>
                <th>Action</th>

            </tr>

            <?php if ($movie_query && mysqli_num_rows($movie_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($movie_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['movie_id']; ?>
                        </td>

                        <td>

                            <?php if (!empty($row['poster'])) { ?>

                                <img
                                    src="movie/<?php echo htmlspecialchars($row['poster']); ?>"
                                    class="movie-poster"
                                >

                            <?php } ?>

                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['title']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['language']); ?>
                        </td>

                        <td>

                            <a
                                href="admit.php?delete_movie=<?php echo $row['movie_id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Delete this movie?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="5">
                        No movies found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <div class="section" id="users">

        <h2>Registered Users</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Action</th>

            </tr>

            <?php if ($user_query && mysqli_num_rows($user_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($user_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['id']; ?>
                        </td>

                        <td>

                            <?php

                            if (isset($row['username'])) {

                                echo htmlspecialchars(
                                    $row['username']
                                );

                            } elseif (isset($row['user_name'])) {

                                echo htmlspecialchars(
                                    $row['user_name']
                                );

                            } elseif (isset($row['name'])) {

                                echo htmlspecialchars(
                                    $row['name']
                                );

                            } elseif (isset($row['fullname'])) {

                                echo htmlspecialchars(
                                    $row['fullname']
                                );

                            } else {

                                echo "N/A";

                            }

                            ?>

                        </td>

                        <td>

                            <?php

                            if (isset($row['email'])) {

                                echo htmlspecialchars(
                                    $row['email']
                                );

                            } else {

                                echo "N/A";

                            }

                            ?>

                        </td>

                        <td>

                            <a
                                href="admit.php?delete_user=<?php echo $row['id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Are you sure you want to delete this user?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="4">
                        No registered users found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <div class="section" id="bookings">

        <h2>Booking Records</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Date</th>
                <th>Show Time</th>
                <th>Tickets</th>
                <th>Seat Type</th>
                <th>Price</th>
                <th>Total Price</th>
                <th>Action</th>

            </tr>

            <?php if ($booking_query && mysqli_num_rows($booking_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($booking_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['booking_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['booking_date']
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['show_time']
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['tickets']
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['seat_type']
                            ); ?>
                        </td>

                        <td>
                            Rs.
                            <?php echo number_format(
                                $row['price'],
                                2
                            ); ?>
                        </td>

                        <td>
                            Rs.
                            <?php echo number_format(
                                $row['total_price'],
                                2
                            ); ?>
                        </td>

                        <td>

                            <a
                                href="admit.php?delete_booking=<?php echo $row['booking_id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Delete this booking?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="8">
                        No booking records found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>

</html>
``````php
<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$message = "";

if (isset($_GET['delete_movie'])) {

    $movie_id = (int)$_GET['delete_movie'];

    $poster_query = mysqli_query(
        $conn,
        "SELECT poster FROM movie WHERE movie_id = $movie_id"
    );

    if ($poster_query && mysqli_num_rows($poster_query) > 0) {

        $poster_data = mysqli_fetch_assoc($poster_query);

        if (!empty($poster_data['poster'])) {

            $poster_path = "movie/" . $poster_data['poster'];

            if (file_exists($poster_path)) {
                unlink($poster_path);
            }
        }
    }

    mysqli_query(
        $conn,
        "DELETE FROM movie WHERE movie_id = $movie_id"
    );

    header("Location: admit.php");
    exit();
}


if (isset($_GET['delete_food'])) {

    $menu_id = (int)$_GET['delete_food'];

    $food_query = mysqli_query(
        $conn,
        "SELECT image FROM menu
         WHERE menu_id = $menu_id
         AND category = 'Popcorn'"
    );

    if ($food_query && mysqli_num_rows($food_query) > 0) {

        $food_data = mysqli_fetch_assoc($food_query);

        if (!empty($food_data['image'])) {

            $food_path = "food/" . $food_data['image'];

            if (file_exists($food_path)) {
                unlink($food_path);
            }
        }
    }

    mysqli_query(
        $conn,
        "DELETE FROM menu
         WHERE menu_id = $menu_id
         AND category = 'Popcorn'"
    );

    header("Location: admit.php");
    exit();
}


if (isset($_GET['delete_drink'])) {

    $menu_id = (int)$_GET['delete_drink'];

    $drink_query = mysqli_query(
        $conn,
        "SELECT image FROM menu
         WHERE menu_id = $menu_id
         AND category = 'Drink'"
    );

    if ($drink_query && mysqli_num_rows($drink_query) > 0) {

        $drink_data = mysqli_fetch_assoc($drink_query);

        if (!empty($drink_data['image'])) {

            $drink_path = "drink/" . $drink_data['image'];

            if (file_exists($drink_path)) {
                unlink($drink_path);
            }
        }
    }

    mysqli_query(
        $conn,
        "DELETE FROM menu
         WHERE menu_id = $menu_id
         AND category = 'Drink'"
    );

    header("Location: admit.php");
    exit();
}


if (isset($_GET['delete_booking'])) {

    $booking_id = (int)$_GET['delete_booking'];

    mysqli_query(
        $conn,
        "DELETE FROM booking
         WHERE booking_id = $booking_id"
    );

    header("Location: admit.php");
    exit();
}


if (isset($_GET['delete_user'])) {

    $user_id = (int)$_GET['delete_user'];

    mysqli_query(
        $conn,
        "DELETE FROM users
         WHERE id = $user_id"
    );

    header("Location: admit.php#users");
    exit();
}


if (isset($_POST['add_movie'])) {

    $title = trim($_POST['title']);
    $language = trim($_POST['language']);

    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {

        $poster_name = $_FILES['poster']['name'];
        $poster_tmp = $_FILES['poster']['tmp_name'];

        $extension = strtolower(
            pathinfo($poster_name, PATHINFO_EXTENSION)
        );

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowed)) {

            $new_poster_name =
                time() . "_" . basename($poster_name);

            if (!is_dir("movie")) {
                mkdir("movie", 0777, true);
            }

            move_uploaded_file(
                $poster_tmp,
                "movie/" . $new_poster_name
            );

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO movie
                (title, language, poster)
                VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $title,
                $language,
                $new_poster_name
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Movie added successfully.";
            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Invalid movie poster format.";
        }
    }
}


if (isset($_POST['add_food'])) {

    $item_name = trim($_POST['item_name']);
    $price = (int)$_POST['price'];

    if (
        isset($_FILES['food_image']) &&
        $_FILES['food_image']['error'] == 0
    ) {

        $image_name = $_FILES['food_image']['name'];
        $image_tmp = $_FILES['food_image']['tmp_name'];

        $extension = strtolower(
            pathinfo($image_name, PATHINFO_EXTENSION)
        );

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowed)) {

            $new_image_name =
                time() . "_" . basename($image_name);

            if (!is_dir("food")) {
                mkdir("food", 0777, true);
            }

            move_uploaded_file(
                $image_tmp,
                "food/" . $new_image_name
            );

            $category = "Popcorn";

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO menu
                (item_name, price, category, image)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "siss",
                $item_name,
                $price,
                $category,
                $new_image_name
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Food item added successfully.";
            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Invalid food image format.";
        }
    }
}


if (isset($_POST['add_drink'])) {

    $drink_name = trim($_POST['drink_name']);
    $drink_price = (int)$_POST['drink_price'];

    if (
        isset($_FILES['drink_image']) &&
        $_FILES['drink_image']['error'] == 0
    ) {

        $image_name = $_FILES['drink_image']['name'];
        $image_tmp = $_FILES['drink_image']['tmp_name'];

        $extension = strtolower(
            pathinfo($image_name, PATHINFO_EXTENSION)
        );

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowed)) {

            $new_image_name =
                time() . "_" . basename($image_name);

            if (!is_dir("drink")) {
                mkdir("drink", 0777, true);
            }

            move_uploaded_file(
                $image_tmp,
                "drink/" . $new_image_name
            );

            $category = "Drink";

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO menu
                (item_name, price, category, image)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "siss",
                $drink_name,
                $drink_price,
                $category,
                $new_image_name
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Drink added successfully.";
            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Invalid drink image format.";
        }
    }
}


$user_query = mysqli_query(
    $conn,
    "SELECT * FROM users"
);

$booking_query = mysqli_query(
    $conn,
    "SELECT * FROM booking
     ORDER BY booking_id DESC"
);

$movie_query = mysqli_query(
    $conn,
    "SELECT * FROM movie
     ORDER BY movie_id DESC"
);

$food_query = mysqli_query(
    $conn,
    "SELECT * FROM menu
     WHERE category = 'Popcorn'
     ORDER BY menu_id DESC"
);

$drink_query = mysqli_query(
    $conn,
    "SELECT * FROM menu
     WHERE category = 'Drink'
     ORDER BY menu_id DESC"
);


$user_count_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users"
);

$booking_count_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM booking"
);

$revenue_query = mysqli_query(
    $conn,
    "SELECT SUM(total_price) AS revenue FROM booking"
);


$user_count = 0;
$booking_count = 0;
$revenue = 0;


if ($user_count_query) {

    $user_count_data =
        mysqli_fetch_assoc($user_count_query);

    $user_count =
        $user_count_data['total'];
}


if ($booking_count_query) {

    $booking_count_data =
        mysqli_fetch_assoc($booking_count_query);

    $booking_count =
        $booking_count_data['total'];
}


if ($revenue_query) {

    $revenue_data =
        mysqli_fetch_assoc($revenue_query);

    $revenue =
        $revenue_data['revenue'] ?? 0;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Admin Dashboard</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #eeeeee;
    color: #222222;
}

.sidebar {
    width: 240px;
    height: 100vh;
    background: #171717;
    position: fixed;
    left: 0;
    top: 0;
    padding-top: 25px;
    overflow-y: auto;
}

.sidebar h2 {
    color: #87ceeb;
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: #ffffff;
    text-decoration: none;
    padding: 14px 20px;
    margin: 5px 10px;
    border-radius: 6px;
}

.sidebar a:hover {
    background: #6a0dad;
    color: #ffffff;
}

.main {
    margin-left: 240px;
    padding: 30px;
}

.topbar {
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    border-left: 5px solid #87ceeb;
}

.topbar h1 {
    font-size: 28px;
    color: #222222;
}

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
    border-top: 4px solid #6a0dad;
}

.card h3 {
    margin-bottom: 10px;
    color: #444444;
}

.card p {
    font-size: 25px;
    font-weight: bold;
    color: #6a0dad;
}

.section {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.section h2 {
    margin-bottom: 20px;
    color: #333333;
    padding-left: 10px;
}

.menu-form {
    max-width: 600px;
}

.menu-form label {
    display: block;
    margin-top: 15px;
    margin-bottom: 7px;
    font-weight: bold;
    color: #444444;
}

.menu-form input,
.menu-form select {
    width: 100%;
    padding: 12px;
    border: 1px solid #bbbbbb;
    border-radius: 6px;
    background: #f5f5f5;
    color: #222222;
}

.menu-form input:focus,
.menu-form select:focus {
    outline: none;
    border: 2px solid #87ceeb;
    background: #ffffff;
}

.add-button {
    margin-top: 20px;
    padding: 12px 25px;
    background: #6a0dad;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.add-button:hover {
    background: #87ceeb;
    color: #111111;
}

.success-message {
    background: #e8f4f8;
    color: #333333;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border-left: 5px solid #87ceeb;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

table th {
    background: #171717;
    color: #87ceeb;
    padding: 12px;
    text-align: left;
}

table td {
    padding: 12px;
    border-bottom: 1px solid #dddddd;
}

table tr:hover {
    background: #f1eafa;
}

.movie-poster,
.food-image {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 6px;
    border: 2px solid #87ceeb;
}

.delete-button {
    background: #555555;
    color: white;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
}

.delete-button:hover {
    background: #6a0dad;
}

.manage-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.manage-card {
    padding: 25px;
    border-radius: 10px;
    background: #f4f4f4;
    border: 1px solid #cccccc;
}

.manage-card h3 {
    margin-bottom: 10px;
    color: #333333;
}

.manage-card p {
    margin-bottom: 15px;
    color: #666666;
}

.manage-button {
    display: inline-block;
    padding: 10px 18px;
    text-decoration: none;
    color: white;
    border-radius: 6px;
    font-weight: bold;
}

.food-button {
    background: #6a0dad;
}

.drink-button {
    background: #87ceeb;
    color: #111111;
}

.manage-button:hover {
    background: #171717;
    color: #ffffff;
}

.logout {
    margin-top: 20px;
}

@media (max-width: 900px) {

    .cards {
        grid-template-columns: 1fr;
    }

    .manage-container {
        grid-template-columns: 1fr;
    }

    .sidebar {
        width: 200px;
    }

    .main {
        margin-left: 200px;
    }
}

@media (max-width: 600px) {

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    table {
        font-size: 12px;
    }

    table th,
    table td {
        padding: 8px;
    }
}

</style>

</head>

<body>

<div class="sidebar">

    <h2>ADMIN PANEL</h2>

    <a href="admit.php">Dashboard</a>

    <a href="#add-movie">Add Movie</a>

    <a href="#add-food">Add Food</a>

    <a href="#add-drink">Add Drink</a>

    <a href="#movies">Movies</a>

    <a href="#bookings">Bookings</a>

    <a href="#users">Users</a>

    <a href="popcorn.php">Food</a>

    <a href="drink.php">Drinks</a>

    <a href="logout.php" class="logout">Logout</a>

</div>


<div class="main">

    <div class="topbar">

        <h1>Ticket Booking Admin Dashboard</h1>

    </div>


    <?php if (!empty($message)) { ?>

        <div class="success-message">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php } ?>


    <div class="cards">

        <div class="card">

            <h3>Total Users</h3>

            <p><?php echo $user_count; ?></p>

        </div>

        <div class="card">

            <h3>Total Bookings</h3>

            <p><?php echo $booking_count; ?></p>

        </div>

        <div class="card">

            <h3>Total Revenue</h3>

            <p>
                Rs. <?php echo number_format($revenue, 2); ?>
            </p>

        </div>

    </div>


    <div class="section" id="add-movie">

        <h2>Add New Movie</h2>

        <form
            method="POST"
            enctype="multipart/form-data"
            class="menu-form"
        >

            <label>Movie Title</label>

            <input
                type="text"
                name="title"
                required
            >

            <label>Language</label>

            <input
                type="text"
                name="language"
                required
            >

            <label>Movie Poster</label>

            <input
                type="file"
                name="poster"
                accept="image/*"
                required
            >

            <button
                type="submit"
                name="add_movie"
                class="add-button"
            >
                Add Movie
            </button>

        </form>

    </div>


    <div class="section" id="add-food">

        <h2>Add Popcorn / Food</h2>

        <form
            method="POST"
            enctype="multipart/form-data"
            class="menu-form"
        >

            <label>Food Name</label>

            <input
                type="text"
                name="item_name"
                required
            >

            <label>Price</label>

            <input
                type="number"
                name="price"
                min="0"
                required
            >

            <label>Food Image</label>

            <input
                type="file"
                name="food_image"
                accept="image/*"
                required
            >

            <button
                type="submit"
                name="add_food"
                class="add-button"
            >
                Add Food
            </button>

        </form>

    </div>


    <div class="section" id="add-drink">

        <h2>Add Drink</h2>

        <form
            method="POST"
            enctype="multipart/form-data"
            class="menu-form"
        >

            <label>Drink Name</label>

            <input
                type="text"
                name="drink_name"
                required
            >

            <label>Drink Price</label>

            <input
                type="number"
                name="drink_price"
                min="0"
                required
            >

            <label>Drink Image</label>

            <input
                type="file"
                name="drink_image"
                accept="image/*"
                required
            >

            <button
                type="submit"
                name="add_drink"
                class="add-button"
            >
                Add Drink
            </button>

        </form>

    </div>


    <div class="section">

        <h2>Food & Drink Management</h2>

        <div class="manage-container">

            <div class="manage-card">

                <h3>Food / Popcorn</h3>

                <p>
                    Manage all popcorn and food items.
                </p>

                <a
                    href="popcorn.php"
                    class="manage-button food-button"
                >
                    Open Food
                </a>

            </div>

            <div class="manage-card">

                <h3>Drinks</h3>

                <p>
                    Manage all available drinks.
                </p>

                <a
                    href="drink.php"
                    class="manage-button drink-button"
                >
                    Open Drinks
                </a>

            </div>

        </div>

    </div>


    <div class="section">

        <h2>Added Food Items</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Action</th>

            </tr>

            <?php if ($food_query && mysqli_num_rows($food_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($food_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['menu_id']; ?>
                        </td>

                        <td>

                            <?php if (!empty($row['image'])) { ?>

                                <img
                                    src="food/<?php echo htmlspecialchars($row['image']); ?>"
                                    class="food-image"
                                >

                            <?php } ?>

                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['item_name']); ?>
                        </td>

                        <td>
                            Rs.
                            <?php echo number_format($row['price'], 2); ?>
                        </td>

                        <td>

                            <a
                                href="admit.php?delete_food=<?php echo $row['menu_id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Delete this food item?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="5">
                        No food items found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <div class="section">

        <h2>Added Drink Items</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Action</th>

            </tr>

            <?php if ($drink_query && mysqli_num_rows($drink_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($drink_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['menu_id']; ?>
                        </td>

                        <td>

                            <?php if (!empty($row['image'])) { ?>

                                <img
                                    src="drink/<?php echo htmlspecialchars($row['image']); ?>"
                                    class="food-image"
                                >

                            <?php } ?>

                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['item_name']); ?>
                        </td>

                        <td>
                            Rs.
                            <?php echo number_format($row['price'], 2); ?>
                        </td>

                        <td>

                            <a
                                href="admit.php?delete_drink=<?php echo $row['menu_id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Delete this drink?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="5">
                        No drink items found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <div class="section" id="movies">

        <h2>Movies</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Poster</th>
                <th>Title</th>
                <th>Language</th>
                <th>Action</th>

            </tr>

            <?php if ($movie_query && mysqli_num_rows($movie_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($movie_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['movie_id']; ?>
                        </td>

                        <td>

                            <?php if (!empty($row['poster'])) { ?>

                                <img
                                    src="movie/<?php echo htmlspecialchars($row['poster']); ?>"
                                    class="movie-poster"
                                >

                            <?php } ?>

                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['title']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['language']); ?>
                        </td>

                        <td>

                            <a
                                href="admit.php?delete_movie=<?php echo $row['movie_id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Delete this movie?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="5">
                        No movies found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <div class="section" id="users">

        <h2>Registered Users</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Action</th>

            </tr>

            <?php if ($user_query && mysqli_num_rows($user_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($user_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['id']; ?>
                        </td>

                        <td>

                            <?php

                            if (isset($row['username'])) {

                                echo htmlspecialchars(
                                    $row['username']
                                );

                            } elseif (isset($row['user_name'])) {

                                echo htmlspecialchars(
                                    $row['user_name']
                                );

                            } elseif (isset($row['name'])) {

                                echo htmlspecialchars(
                                    $row['name']
                                );

                            } elseif (isset($row['fullname'])) {

                                echo htmlspecialchars(
                                    $row['fullname']
                                );

                            } else {

                                echo "N/A";

                            }

                            ?>

                        </td>

                        <td>

                            <?php

                            if (isset($row['email'])) {

                                echo htmlspecialchars(
                                    $row['email']
                                );

                            } else {

                                echo "N/A";

                            }

                            ?>

                        </td>

                        <td>

                            <a
                                href="admit.php?delete_user=<?php echo $row['id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Are you sure you want to delete this user?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="4">
                        No registered users found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>


    <div class="section" id="bookings">

        <h2>Booking Records</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Date</th>
                <th>Show Time</th>
                <th>Tickets</th>
                <th>Seat Type</th>
                <th>Price</th>
                <th>Total Price</th>
                <th>Action</th>

            </tr>

            <?php if ($booking_query && mysqli_num_rows($booking_query) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($booking_query)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['booking_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['booking_date']
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['show_time']
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['tickets']
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['seat_type']
                            ); ?>
                        </td>

                        <td>
                            Rs.
                            <?php echo number_format(
                                $row['price'],
                                2
                            ); ?>
                        </td>

                        <td>
                            Rs.
                            <?php echo number_format(
                                $row['total_price'],
                                2
                            ); ?>
                        </td>

                        <td>

                            <a
                                href="admit.php?delete_booking=<?php echo $row['booking_id']; ?>"
                                class="delete-button"
                                onclick="return confirm('Delete this booking?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="8">
                        No booking records found.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>

</html>
```