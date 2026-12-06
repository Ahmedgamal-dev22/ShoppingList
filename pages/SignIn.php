<?php

require_once '../vendor/autoload.php';

$auth = new \App\Authenticate();
$auth->signIn();

$auth->redirectIfAuth();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/index.css">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel='stylesheet'
          href='https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap'>
    <title>Sign In — ShopList</title>
</head>

<body class="signup-page">

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/ShoppingList/pages/Layout/Navbar.php' ?>

<main class="sl-auth-wrapper">
    <div class="sl-auth-shell">
        <aside class="sl-auth-aside">
            <div>
                <span class="sl-auth-pill">
                    <ion-icon name="sparkles-outline"></ion-icon>
                    Smart Daily Groceries
                </span>
                <h2>Never forget an item at the market again.</h2>
                <p>Keep your daily shopping list organized, check off items in the aisle, and update quantities in seconds.</p>
            </div>
            <ul class="sl-auth-perks">
                <li>
                    <ion-icon name="checkmark-circle-outline"></ion-icon>
                    <span>Private personal list for every shopper</span>
                </li>
                <li>
                    <ion-icon name="bag-check-outline"></ion-icon>
                    <span>One-tap bought status while shopping</span>
                </li>
                <li>
                    <ion-icon name="create-outline"></ion-icon>
                    <span>Quickly rename or remove items anytime</span>
                </li>
            </ul>
        </aside>

        <section class="sl-auth-form-pane">
            <div class="sl-auth-header">
                <h1>Welcome back</h1>
                <p>Sign in to open today's shopping list.</p>
            </div>

            <form method="post" class="signup-form">
                <div class="sl-field">
                    <label for="emailID">Email Address</label>
                    <div class="sl-input-box">
                        <ion-icon name="mail-outline"></ion-icon>
                        <input autocomplete="off" id="emailID" type="email" required name="email" placeholder="ahmed@gmail.com"/>
                    </div>
                </div>

                <div class="sl-field">
                    <label for="passwordID">Password</label>
                    <div class="sl-input-box">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                        <input class="pas" id="passwordID" required type="password" name="password" placeholder="Enter your password"/>
                        <button type="button" class="sl-toggle-pass" data-sl-pass-toggle="passwordID" aria-label="Toggle password visibility">
                            <ion-icon name="eye-outline"></ion-icon>
                        </button>
                    </div>
                </div>

                <button type="submit" name="signInBtn" class="sl-btn-primary">
                    <ion-icon name="cart-outline"></ion-icon>
                    <span>Sign In to My List</span>
                </button>

                <div class="sl-auth-footer">
                    <span>New to ShopList?</span>
                    <a href="SignUp.php">Create an account</a>
                </div>
            </form>
        </section>
    </div>
</main>

<script src="../assets/js/app.js"></script>
</body>
</html>
