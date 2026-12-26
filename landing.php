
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

$is_logged_in = !empty($_SESSION['logged_in']);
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
    font-family: Arial, sans-serif;
}

body {
    background: #101010;
    color: white;
}

header {
    background: #171717;
    padding: 20px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.4);
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: #ffffff;
}

.logo span {
    color: #b38bff;
}

.login {
    background: #8b5cf6;
    color: white;
    padding: 12px 28px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.login:hover {
    background: #6d28d9;
}

.hero {
    min-height: 300px;
    background: linear-gradient(
        120deg,
        #24113f,
        #171717,
        #35145c
    );
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 50px 20px;
}

.hero h1 {
    font-size: 45px;
    margin-bottom: 15px;
}

.hero h1 span {
    color: #b38bff;
}

.hero p {
    color: #cccccc;
    font-size: 17px;
    line-height: 1.6;
}

.hero-button {
    margin-top: 25px;
    display: inline-block;
    background: #8b5cf6;
    color: white;
    text-decoration: none;
    padding: 13px 30px;
    border-radius: 7px;
    font-weight: bold;
    transition: 0.3s;
}

.hero-button:hover {
    background: #6d28d9;
    transform: translateY(-3px);
}

.movies {
    padding: 45px 6%;
}

.section-title {
    margin-bottom: 30px;
    text-align: center;
}

.section-title h2 {
    font-size: 32px;
    margin-bottom: 10px;
}

.section-title span {
    color: #b38bff;
}

.section-title p {
    color: #aaaaaa;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
    gap: 28px;
}

.card {
    background: #202020;
    border-radius: 13px;
    overflow: hidden;
    border: 1px solid #333;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(139,92,246,0.25);
    border-color: #8b5cf6;
}

.poster {
    width: 100%;
    height: 330px;
    object-fit: cover;
    display: block;
    background: #333;
}

.movie-info {
    padding: 18px;
}

.movie-info h3 {
    font-size: 21px;
    margin-bottom: 12px;
    text-align: center;
    color: white;
}

.movie-info p {
    color: #bbbbbb;
    font-size: 14px;
    margin-bottom: 17px;
    text-align: center;
}

.language {
    color: #b38bff;
    font-weight: bold;
}

.book-button {
    display: block;
    width: 100%;
    padding: 12px;
    background: #8b5cf6;
    color: white;
    text-decoration: none;
    text-align: center;
    border-radius: 7px;
    font-weight: bold;
    transition: 0.3s;
}

.book-button:hover {
    background: #6d28d9;
}

.no-movies {
    grid-column: 1 / -1;
    text-align: center;
    background: #202020;
    padding: 40px;
    border-radius: 10px;
    color: #bbbbbb;
}

footer {
    background: #171717;
    text-align: center;
    padding: 25px;
    color: #999999;
    margin-top: 40px;
    border-top: 1px solid #333;
}

footer span {
    color: #b38bff;
}

@media(max-width: 600px) {

    header {
        padding: 18px 4%;
    }

    .logo {
        font-size: 19px;
    }

    .login {
        padding: 10px 16px;
    }

    .hero h1 {
        font-size: 30px;
    }

    .hero p {
        font-size: 14px;
    }

    .movies {
        padding: 30px 5%;
    }

    .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .poster {
        height: 220px;
    }

    .movie-info {
        padding: 12px;
    }

    .movie-info h3 {
        font-size: 16px;
    }

    .movie-info p {
        font-size: 12px;
    }

    .book-button {
        font-size: 12px;
        padding: 10px 5px;
    }
}

@media(max-width: 350px) {
    .cards {
        grid-template-columns: 1fr;
    }

    .poster {
        height: 300px;
    }
}

</style>

</head>

<body>

<header>

    <div class="logo">
        🎟 <span>Movie</span> Ticket System
    </div>

    <nav>

        <?php if ($is_logged_in) { ?>

            <a href="profile.php" class="login">My Profile</a>

        <?php } else { ?>

            <a href="login.php" class="login">Login</a>

        <?php } ?>

    </nav>

</header>

<section class="hero">

    <h1>Welcome to <span>Cinema World</span></h1>

    <p>
        Enjoy your favourite movies with an easy and simple
        online ticket booking experience.
    </p>

    <a href="#movies" class="hero-button">
        Explore Movies
    </a>

</section>

<section class="movies" id="movies">

    <div class="section-title">

        <h2>Now <span>Showing</span></h2>

        <p>Choose your favourite movie and book your ticket.</p>

    </div>

    <div class="cards">

        <?php if (mysqli_num_rows($movies) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($movies)) { ?>

                <div class="card">

                    <?php if (!empty($row['poster'])) { ?>

                        <img
                            class="poster"
                            src="movie/<?php echo htmlspecialchars($row['poster']); ?>"
                            alt="<?php echo htmlspecialchars($row['title']); ?>"
                        >

                    <?php } else { ?>

                        <img
                            class="poster"
                            src="movie/default.jpg"
                            alt="No movie poster"
                        >

                    <?php } ?>

                    <div class="movie-info">

                        <h3>
                            <?php echo htmlspecialchars($row['title']); ?>
                        </h3>

                        <p>
                            Language:
                            <span class="language">
                                <?php echo htmlspecialchars($row['language']); ?>
                            </span>
                        </p>

                        <a
                            href="<?php echo $is_logged_in ? 'booking.php' : 'login.php'; ?>"
                            class="book-button"
                        >
                            Book Ticket
                        </a>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="no-movies">
                <h3>No Movies Available</h3>
                <p>Please check again later.</p>
            </div>

        <?php } ?>

    </div>

</section>



</body>
</html>
