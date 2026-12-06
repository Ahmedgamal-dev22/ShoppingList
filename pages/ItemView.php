<?php

require_once('../vendor/autoload.php');

$authObj = new \App\Authenticate();

$authObj->redirectIfNotAuth();

$item = new \App\ShoppingItem();

$item->updateItemStatus();

$item->delete();

$allItems = $item->viewTodaysItems();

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
    <title>Today's Shopping List — ShopList</title>
</head>
<body>
<?php require($_SERVER['DOCUMENT_ROOT'] . '/ShoppingList/pages/Layout/Navbar.php') ?>

<div class="sl-alert-host">
    <?php
    \App\Alert::printSessionMessage("itemCreated","success");

    \App\Alert::printSessionMessage("itemUpdateStatus","success");

    \App\Alert::printSessionMessage("itemDelete","danger");
    ?>
</div>

<main class="sl-main">
    <header class="sl-list-header">
        <div class="sl-list-title-wrap">
            <span class="sl-list-icon">
                <ion-icon name="basket-outline"></ion-icon>
            </span>
            <div>
                <h1 class="sl-list-title">Today's Shopping List</h1>
                <span class="sl-date-pill">
                    <ion-icon name="calendar-outline"></ion-icon>
                    <span><?php echo date("Y-m-d"); ?></span>
                </span>
            </div>
        </div>

        <a href="ItemCreate.php" class="sl-btn-add">
            <ion-icon name="add-circle-outline"></ion-icon>
            <span>Add Item</span>
        </a>
    </header>

    <section class="sl-table-card">
        <table class="sl-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Status</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody data-sl-list-body>
                <?php foreach ($allItems as $item): ?>
                    <tr data-sl-item-row>
                        <?php if ($item['is_bought'] == 1): ?>
                            <td>
                                <div class="sl-item-cell">
                                    <span class="sl-item-dot bought">
                                        <ion-icon name="checkmark-outline"></ion-icon>
                                    </span>
                                    <del><?php echo $item['item_name'] ?></del>
                                </div>
                            </td>
                        <?php else: ?>
                            <td>
                                <div class="sl-item-cell">
                                    <span class="sl-item-dot pending">
                                        <ion-icon name="ellipse-outline"></ion-icon>
                                    </span>
                                    <span><?php echo $item['item_name'] ?></span>
                                </div>
                            </td>
                        <?php endif; ?>

                        <?php if ($item['is_bought'] == 1): ?>
                            <td>
                                <a href="?itemStatus=0&itemId=<?php echo $item['id']?>">
                                    <button type="button" class="sl-action-btn sl-btn-undo">
                                        <ion-icon name="arrow-undo-outline"></ion-icon>
                                        <span>Undo</span>
                                    </button>
                                </a>
                            </td>
                        <?php else: ?>
                            <td>
                                <a href="?itemStatus=1&itemId=<?php echo $item['id']?>">
                                    <button type="button" class="sl-action-btn sl-btn-buy">
                                        <ion-icon name="bag-check-outline"></ion-icon>
                                        <span>Mark As Bought</span>
                                    </button>
                                </a>
                            </td>
                        <?php endif; ?>

                        <td>
                            <a href="ItemUpdate.php?itemId=<?php echo $item['id']?>">
                                <button type="button" class="sl-action-btn sl-btn-edit">
                                    <ion-icon name="create-outline"></ion-icon>
                                    <span>Update</span>
                                </button>
                            </a>
                        </td>
                        <td>
                            <a href="?itemToDelete=<?php echo $item['id']?>">
                                <button type="button" class="sl-action-btn sl-btn-delete">
                                    <ion-icon name="trash-outline"></ion-icon>
                                    <span>Delete</span>
                                </button>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="sl-empty-hint" data-sl-empty-hint>
            <ion-icon name="cart-outline"></ion-icon>
            <p class="mb-2 fw-semibold">Your basket is empty for today</p>
            <a href="ItemCreate.php" class="sl-btn-add">
                <ion-icon name="add-circle-outline"></ion-icon>
                <span>Add Your First Item</span>
            </a>
        </div>
    </section>
</main>

<script src="../assets/js/app.js"></script>
</body>
</html>
