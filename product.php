<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Product Catalog</title>
</head>
<body>
    <!-- Header/Navigation start -->
    <header>
        <div class="container">
            <nav class="main-nav">
                <a href="index.php" class="nav-logo">Northstar <span>Goods</span></a>
                <ul class="nav-menu">
                    <li class="nav-menu-li"><a href="index.php" class="nav-link">Home</a></li>
                    <li class="nav-menu-li"><a href="#catalog" class="nav-link active">Catalog</a></li>
                </ul>
                <button class="mobile-menu-button" type="button">
                    <span class="menu-line"></span>
                    <span class="menu-line"></span>
                    <span class="menu-line"></span>
                </button>
            </nav>
        </div>
    </header>
    <!-- Header/Navigation end -->
    <!-- Mobile Menu start -->
    <div class="mobile-menu-fixed">
        <div class="mobile-menu-container">
            <div class="mobile-menu-header">
                <a href="index.php" class="mobile-menu-logo">
                    Northstar <span>Goods</span>
                </a>
                <button class="close-menu-button" type="button">&times;</button>
            </div>
            <ul class="mobile-menu">
                <li class="mobile-menu-li">
                    <a href="index.php" class="mobile-menu-link">Home</a> 
                </li>
                <li class="mobile-menu-li">
                    <a href="#catalog" class="mobile-menu-link active-mobile">Catalog</a> 
                </li>
            </ul>
            <p class="mobile-menu-text">Welcome to our mobile menu!</p>
        </div>
    </div>
    <!-- Mobile Menu end -->
     
    <main>
        <!--Product Detail start-->
        <section class="product-detail">
            <div class="container">
                <a href="index.php#catalog" class="back-link">Back to all products</a>
                <div class="product-detail-grid-container">
                    <div class="product-detail-img-container">
                        <img src="images/canvas-desk-organizer.webp" alt="organizer" class="product-detail-img">
                    </div>
                    <div class="product-detail-text-container">
                        <p class="product-category">Workspace</p>
                        <h1 class="product-detail-heading">Canvas Desk work station</h1>
                        <div class="product-detail-meta-container">
                            <p class="product-detail-price">$28.00</p>
                            <p class="stock-status in-stock">In stock</p>
                        </div>
                        <p class="product-detail-description">Keep the home clean and tidy</p>
                        <div class="detail-divder"></div>
                        <div class="product-features-container">
                            <h2 class="product-features-heading">Product Details</h2>
                            <ul class="product-features-menu">
                                <li class="product-feature">
                                    all about cool things, It's how it's
                                </li>
                                <li class="product-feature">
                                    all about cool things, It's how it's
                                </li>
                                <li class="product-feature">
                                    all about cool things, It's how it's
                                </li>
                                <li class="product-feature">
                                    all about cool things, It's how it's
                                </li>
                            </ul>
                        </div>
                        <a href="index.php#catalog" class="primary-link detail-primary-link">
                            Continue browsing <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!--Product Detail end-->
    </main>
    <!--footer start-->
    <footer>
        <div class="container footer-container">
            <div class="footer-brand-container">
                <a href="index.php" class="footer-logo">
                    Northstar <span>Goods</span>
                </a>
                <p class="footer-p">Thoughtful essentials</p>
            </div>
            <p class="copyright">&copy; Northstar Goods</p>
        </div>
    </footer>
    <!--footer end-->
    <script src="script.js"></script>
</body>
</html>