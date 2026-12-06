<?php
require_once('../vendor/autoload.php');


$auth = new \App\Authenticate();

$auth->redirectIfNotAuth();

$item = new \App\ShoppingItem();

$item->create();

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/index.css?v=<?php echo time() ?>">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel='stylesheet'
          href='https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap'>
    <title>Add New Item — ShopList</title>
    <style>
        input,
        textarea {
            unicode-bidi: plaintext;
        }
    </style>

</head>
<body>

<?php require($_SERVER['DOCUMENT_ROOT'] . '/ShoppingList/pages/Layout/Navbar.php') ?>

<main class="sl-main-narrow">
    <section class="sl-form-card">
        <div class="sl-form-badge">
            <ion-icon name="bag-add-outline"></ion-icon>
        </div>
        <h1 class="sl-form-title">Add New Item</h1>
        <p class="sl-form-sub">Type an item below or pick a quick staple to add it to today's shopping list.</p>

        <form method="post">
            <div class="sl-field">
                <label for="AddData">Item Name</label>
                <div class="sl-input-box">
                    <ion-icon name="pricetag-outline"></ion-icon>
                    <input autocomplete="off" required id="AddData" type="text" name="itemInput"
                           placeholder="e.g. Fresh Milk, Eggs, Coffee Beans">
                </div>
            </div>

            <div class="sl-quick-chips">
                <span class="sl-quick-chips-label">Quick Picks</span>
                <div class="sl-chip-group">
                    <button type="button" class="sl-chip" data-sl-chip="Fresh Milk">🥛 Fresh Milk</button>
                    <button type="button" class="sl-chip" data-sl-chip="Whole Wheat Bread">🍞 Bread</button>
                    <button type="button" class="sl-chip" data-sl-chip="Eggs">🥚 Eggs</button>
                    <button type="button" class="sl-chip" data-sl-chip="Apples">🍎 Apples</button>
                    <button type="button" class="sl-chip" data-sl-chip="Coffee">☕ Coffee</button>
                    <button type="button" class="sl-chip" data-sl-chip="Cheese">🧀 Cheese</button>
                </div>
            </div>

            <div class="sl-form-actions">
                <button type="submit" name="addNewItemBtn" class="sl-btn-primary">
                    <ion-icon name="add-circle-outline"></ion-icon>
                    <span>Add to Shopping List</span>
                </button>
                <a href="ItemView.php" class="sl-btn-ghost">
                    <ion-icon name="arrow-back-outline"></ion-icon>
                    <span>Back</span>
                </a>
            </div>
        </form>
    </section>
</main>

<script src="../assets/js/app.js"></script>
</body>
</html>
