<?PHP

include 'db.php';
$current_page = basename($_SERVER["REQUEST_METHOD"]);
session_Start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <title>RAYAH</title>
</head>
<body>

<header class="container">
    <div class="logo">
            <a href="index.php"><img class="img" src="../assets/img/img2.png" alt="logo"></a>
    </div>
    <nav class="nav-center">
    <ul class="nav-links">
        <li><a href="index.php" <?php if($current_page === 'index.php') echo 'class="active"'; ?>>Home</a></li>
        <li><a href="about.php" <?php if($current_page === 'about.php') echo 'class="active"'; ?>>About</a></li>
        <li><a href="shop.php" <?php if($current_page === 'shop.php') echo 'class="active"'; ?>>Shop</a></li>

        </ul>
    </nav>
    <div class="nav-right">
        <input type="text" placeholder="Search.." class="search-bar">
        <a href="cart.php" <?php if($current_page === 'cart.php') echo 'class="active"'; ?>><span class="glyphicon glyphicon-shopping-cart"></span></a>
    </div>
</header>

</body>
</html>