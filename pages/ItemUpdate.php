<?php
require_once('../vendor/autoload.php');


$auth = new \App\Authenticate();

$auth->redirectIfNotAuth();

$itemId = $_GET['itemId'];


$item = new \App\ShoppingItem();

$itemRecord = $item->getItemById($itemId);

$item->update($itemId);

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
    <title>Update Item — ShopList</title>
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
            <ion-icon name="create-outline"></ion-icon>
        </div>
        <h1 class="sl-form-title">Update Item</h1>
        <p class="sl-form-sub">Edit the item name or quantity note and save your changes.</p>

        <form method="post">
            <div class="sl-field">
                <label for="AddData">Item Name</label>
                <div class="sl-input-box">
                    <ion-icon name="pricetag-outline"></ion-icon>
                    <input value="<?php echo $itemRecord['item_name'] ?? "N/A" ?>" autocomplete="off" required id="AddData" type="text" name="itemInput"
                           placeholder="Enter Item Here">
                </div>
            </div>

            <div class="sl-form-actions">
                <button type="submit" name="updateItemBtn" class="sl-btn-primary">
                    <ion-icon name="save-outline"></ion-icon>
                    <span>Save Changes</span>
                </button>
                <a href="ItemView.php" class="sl-btn-ghost">
                    <ion-icon name="arrow-back-outline"></ion-icon>
                    <span>Cancel</span>
                </a>
            </div>
        </form>
    </section>
</main>

<script src="../assets/js/app.js"></script>
</body>
</html>
