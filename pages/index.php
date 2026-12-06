<?php

require_once '../vendor/autoload.php';

$auth = new \App\Authenticate();

$auth->redirectIfNotAuth();

$auth->logOut();

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/index.css?v=<?php echo time(); ?>">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel='stylesheet'
          href='https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap'>
    <title>Home — ShopList</title>
</head>
<body>
<?php require_once($_SERVER['DOCUMENT_ROOT'] . '\ShoppingList\pages\Layout\navbar.php'); ?>

<main class="sl-main">
    <section class="sl-hero-card">
        <div>
            <span class="sl-hero-eyebrow">
                <ion-icon name="cart-outline"></ion-icon>
                Your Shopping Hub
            </span>
            <h1 class="sl-hero-title"><?php echo "Welcome Back, " . $_SESSION['username'] ?></h1>
            <p class="sl-hero-subtitle">
                Ready for today's grocery run? Review your items, check off what you picked up, or add something new to your basket.
            </p>
        </div>
        <div class="sl-hero-actions">
            <a href="ItemView.php" class="sl-btn-light">
                <ion-icon name="basket-outline"></ion-icon>
                <span>Today's List</span>
            </a>
            <a href="ItemCreate.php" class="sl-btn-outline-light">
                <ion-icon name="add-circle-outline"></ion-icon>
                <span>Add New Item</span>
            </a>
        </div>
    </section>

    <section class="sl-quick-grid">
        <a href="ItemView.php" class="sl-quick-card">
            <span class="sl-quick-icon green">
                <ion-icon name="receipt-outline"></ion-icon>
            </span>
            <h3>View Today's Items</h3>
            <p>See everything on your shopping list for today, sorted with pending items first.</p>
        </a>

        <a href="ItemCreate.php" class="sl-quick-card">
            <span class="sl-quick-icon amber">
                <ion-icon name="bag-add-outline"></ion-icon>
            </span>
            <h3>Add a New Item</h3>
            <p>Quickly jot down groceries, household essentials, or anything else you need.</p>
        </a>

        <a href="index.php?logOut=1" class="sl-quick-card">
            <span class="sl-quick-icon warm">
                <ion-icon name="log-out-outline"></ion-icon>
            </span>
            <h3>Sign Out</h3>
            <p>Finished shopping? Safely log out of your account until your next trip.</p>
        </a>
    </section>
</main>

<script src="../assets/js/app.js"></script>
</body>
</html>
