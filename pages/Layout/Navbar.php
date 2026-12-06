<nav class="sl-navbar">
    <div class="sl-navbar-inner">
        <a class="sl-brand" href="index.php">
            <span class="sl-brand-badge">
                <ion-icon name="cart-outline"></ion-icon>
            </span>
            <span>Shop<span class="sl-brand-accent">List</span></span>
        </a>

        <button class="sl-nav-toggler" type="button" data-sl-nav-toggle aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <ion-icon name="menu-outline"></ion-icon>
        </button>

        <div class="sl-nav-menu" id="navbarNav">
            <ul class="sl-nav-list">
                <?php if ( (new \App\Authenticate())->checkAuth() ): ?>
                    <li class="nav-item">
                        <a class="sl-nav-link" href="ItemView.php">
                            <ion-icon name="basket-outline"></ion-icon>
                            <span>Today's Items</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="sl-nav-link sl-nav-link-cta" href="ItemCreate.php">
                            <ion-icon name="add-circle-outline"></ion-icon>
                            <span>Add Item</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="sl-nav-link sl-nav-link-logout" href="index.php?logOut=1">
                            <ion-icon name="log-out-outline"></ion-icon>
                            <span>Logout</span>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="sl-nav-link" href="SignIn.php">
                            <ion-icon name="log-in-outline"></ion-icon>
                            <span>Sign In</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="sl-nav-link sl-nav-link-cta" href="SignUp.php">
                            <ion-icon name="person-add-outline"></ion-icon>
                            <span>Sign Up</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
