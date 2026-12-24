
<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$movies = mysqli_query(
    $conn,
    "SELECT * FROM movie ORDER BY movie_id DESC"
);

if (!$movies) {
    die("Movie query failed: " . mysqli_error($conn));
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

    <title>Ticket Management System</title>

    <style>

        .logo {
            color: rgb(23, 1, 1);
            font-size: 28px;
            font-weight: 700;
        }

        .login {
            background: white;
            color: #4B1FA7;
            padding: 10px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .card {
            width: 260px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
            padding: 15px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-7px);
        }

        .card img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card h3 {
            text-align: center;
            padding: 10px;
            margin: 0;
            font-size: 20px;
        }

        .card p {
            text-align: center;
            color: #555;
            font-size: 14px;
        }

        nav {
            text-align: right;
        }

        .ticket {
            background-color: rgb(239, 244, 242);
            min-height: 100vh;
        }

        body {
            background: #f4f4f4;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .title {
            text-align: center;
        }

        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .home {
            background-color: rgb(232, 215, 102);
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logn {
            padding: 10px;
        }

        .movies {
            padding: 30px;
        }

        .movie-info {
            padding: 5px;
        }

        .book-button {
            display: block;
            width: 100%;
            background: #9780d7;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            text-align: center;
            box-sizing: border-box;
            font-size: 14px;
        }

        .book-button:hover {
            background: #765fc2;
        }

    </style>

</head>

<body>

<div class="ticket">

    <div class="home">

        <div class="logo">
            🎟 Ticket Management System
        </div>

        <nav>

            <div class="logn">

                &nbsp;&nbsp;

                <a href="login.php" class="login">
                    Login
                </a>

            </div>

        </nav>

    </div>

    <h2 class="title">
        Book Movie Tickets
    </h2>

    <section class="movies">

        <h2>
            Now Movies
        </h2>

        <div class="cards">

            <?php

            if (mysqli_num_rows($movies) > 0) {

                while ($row = mysqli_fetch_assoc($movies)) {

            ?>

                <div class="card">

                    <a href="login.php">

                        <?php

                        if (!empty($row['poster'])) {

                        ?>

                            <img
                                src="movie/<?php echo htmlspecialchars($row['poster']); ?>"
                                alt="<?php echo htmlspecialchars($row['title']); ?>"
                            >

                        <?php

                        } else {

                        ?>

                            <img
                                src="movie/default.jpg"
                                alt="No movie poster"
                            >

                        <?php

                        }

                        ?>

                    </a>

                    <h3>

                        <?php

                        echo htmlspecialchars(
                            $row['title']
                        );

                        ?>

                    </h3>

                    <div class="movie-info">

                        <p>

                            Language:

                            <?php

                            echo htmlspecialchars(
                                $row['language']
                            );

                            ?>

                        </p>

                    </div>

                    <a
                        href="booking.php"
                        class="book-button"
                    >
                        Book Ticket
                    </a>

                </div>

            <?php

                }

            } else {

            ?>

                <p>
                    No movies available.
                </p>

            <?php

            }

            ?>

        </div>

    </section>

</div>

</body>

</html>
