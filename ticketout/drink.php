<?php
session_start();

$total = 0;

$prices = [
    "coke" => 180,
    "sprite" => 180,
    "pepsi" => 180,
    "thumsup" => 180,
    "dietcoke" => 180,
    "fanta" => 180,
    "mountaindew" => 180,
    "mirinda" => 180
];

$quantities = [];

$total = $_SESSION['drink_total'] ?? 0;

if (isset($_POST['confirm'])) {

    $total = 0;

    foreach ($prices as $drink => $price) {

        $qty = isset($_POST[$drink]) ? (int)$_POST[$drink] : 0;

        $quantities[$drink] = $qty;

        $total += $price * $qty;
    }

    $_SESSION['drink_total'] = $total;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Drinks Menu</title>

    <style>

        body {
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #4b1f1f;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
        }

        .all {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
        }

        .drink {
            width: 220px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px gray;
            text-align: center;
            overflow: hidden;
        }

        .drink:hover {
            transform: translateY(-5px);
        }

        .drink img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .drink h3 {
            margin: 12px;
            font-size: 20px;
        }

        .price {
            color: #4b1f1f;
            font-size: 18px;
            font-weight: bold;
        }

        .quantity {
            margin: 12px;
        }

        .quantity select {
            width: 70px;
            padding: 7px;
            text-align: center;
            border: 1px solid #aaa;
            border-radius: 5px;
        }

        button {
            background: #4b1f1f;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 7px;
            cursor: pointer;
            margin-bottom: 15px;
        }

        button:hover {
            background: #7a3838;
        }

        .cart {
            background: white;
            margin: 30px auto;
            padding: 20px;
            max-width: 500px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 4px 10px gray;
        }

        .cart h2 {
            color: #4b1f1f;
        }

        .total {
            font-size: 22px;
            font-weight: bold;
            margin: 15px;
        }

        .back {
            background: #777;
        }

    </style>

</head>

<body>

<div class="header">
    <h1>Drinks Menu</h1>
</div>


<form method="POST">

<div class="all">

  
    <div class="drink">

        <img src="coca.jpg" alt="Coke">

        <h3>Coke</h3>

        <div class="price">
            Rs. 180
        </div>

        <div class="quantity">

            Quantity:

            <select name="coke">

                <option value="0">0</option>

                <?php for($i=1; $i<=10; $i++) { ?>

                    <option value="<?php echo $i; ?>"
                    <?php
                    if(isset($quantities['coke']) &&
                       $quantities['coke'] == $i)
                       echo "selected";
                    ?>>
                        <?php echo $i; ?>
                    </option>

                <?php } ?>

            </select>

        </div>

    </div>



    <div class="drink">

        <img src="sprite.jpg" alt="Sprite">

        <h3>Sprite</h3>

        <div class="price">
            Rs. 180
        </div>

        <div class="quantity">

            Quantity:

            <select name="sprite">

                <option value="0">0</option>

                <?php for($i=1; $i<=10; $i++) { ?>

                    <option value="<?php echo $i; ?>"
                    <?php
                    if(isset($quantities['sprite']) &&
                       $quantities['sprite'] == $i)
                       echo "selected";
                    ?>>
                        <?php echo $i; ?>
                    </option>

                <?php } ?>

            </select>

        </div>

    </div>


  
    <div class="drink">

        <img src="pepsi.jpg" alt="Pepsi">

        <h3>Pepsi</h3>

        <div class="price">
            Rs. 180
        </div>

        <div class="quantity">

            Quantity:

            <select name="pepsi">

                <option value="0">0</option>

                <?php for($i=1; $i<=10; $i++) { ?>

                    <option value="<?php echo $i; ?>"
                    <?php
                    if(isset($quantities['pepsi']) &&
                       $quantities['pepsi'] == $i)
                       echo "selected";
                    ?>>
                        <?php echo $i; ?>
                    </option>

                <?php } ?>

            </select>

        </div>

    </div>


   
    <div class="drink">

        <img src="thums up.jpg" alt="Thums Up">

        <h3>Thums Up</h3>

        <div class="price">
            Rs. 180
        </div>

        <div class="quantity">

            Quantity:

            <select name="thumsup">

                <option value="0">0</option>

                <?php for($i=1; $i<=10; $i++) { ?>

                    <option value="<?php echo $i; ?>"
                    <?php
                    if(isset($quantities['thumsup']) &&
                       $quantities['thumsup'] == $i)
                       echo "selected";
                    ?>>
                        <?php echo $i; ?>
                    </option>

                <?php } ?>

            </select>

        </div>

    </div>


   
    <div class="drink">

        <img src="dite coke.jpg" alt="Diet Coke">

        <h3>Diet Coke</h3>

        <div class="price">
            Rs. 180
        </div>

        <div class="quantity">

            Quantity:

            <select name="dietcoke">

                <option value="0">0</option>

                <?php for($i=1; $i<=10; $i++) { ?>

                    <option value="<?php echo $i; ?>"
                    <?php
                    if(isset($quantities['dietcoke']) &&
                       $quantities['dietcoke'] == $i)
                       echo "selected";
                    ?>>
                        <?php echo $i; ?>
                    </option>

                <?php } ?>

            </select>

        </div>

    </div>


    
    <div class="drink">

        <img src="fanta.jpg" alt="Fanta">

        <h3>Fanta</h3>

        <div class="price">
            Rs. 180
        </div>

        <div class="quantity">

            Quantity:

            <select name="fanta">

                <option value="0">0</option>

                <?php for($i=1; $i<=10; $i++) { ?>

                    <option value="<?php echo $i; ?>"
                    <?php
                    if(isset($quantities['fanta']) &&
                       $quantities['fanta'] == $i)
                       echo "selected";
                    ?>>
                        <?php echo $i; ?>
                    </option>

                <?php } ?>

            </select>

        </div>

    </div>


   
    <div class="drink">

        <img src="md.jpg" alt="Mountain Dew">

        <h3>Mountain Dew</h3>

        <div class="price">
            Rs. 180
        </div>

        <div class="quantity">

            Quantity:

            <select name="mountaindew">

                <option value="0">0</option>

                <?php for($i=1; $i<=10; $i++) { ?>

                    <option value="<?php echo $i; ?>"
                    <?php
                    if(isset($quantities['mountaindew']) &&
                       $quantities['mountaindew'] == $i)
                       echo "selected";
                    ?>>
                        <?php echo $i; ?>
                    </option>

                <?php } ?>

            </select>

        </div>

    </div>


    
    <div class="drink">

        <img src="mirinda.jpg" alt="Mirinda">

        <h3>Mirinda</h3>

        <div class="price">
            Rs. 180
        </div>

        <div class="quantity">

            Quantity:

            <select name="mirinda">

                <option value="0">0</option>

                <?php for($i=1; $i<=10; $i++) { ?>

                    <option value="<?php echo $i; ?>"
                    <?php
                    if(isset($quantities['mirinda']) &&
                       $quantities['mirinda'] == $i)
                       echo "selected";
                    ?>>
                        <?php echo $i; ?>
                    </option>

                <?php } ?>

            </select>

        </div>

    </div>

</div>


<div class="cart">

    <h2>Your Order</h2>

    <div class="total">

        Drinks Total:
        Rs. <?php echo $total; ?>

    </div>

    <button type="submit" name="confirm">
        Confirm Order
    </button>

    <br>

    <a href="booking.php">

        <button type="button" class="back">
            Back to Booking
        </button>

    </a>

</div>

</form>

</body>
</html>