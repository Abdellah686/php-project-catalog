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
        <!-- Product Catalog start -->
         <section id="products" class="products">
            <div class="container">
                <div class="section-heading-container">
                    <div>
                        <p class="eyebrow">The Collection</p>
                        <h1 class="section-heading">All Products</h1>
                    </div>
                    <p class="product-count">6 Products</p>
                </div>
                <!-- Product Cards start -->
                <div class="products-grid-container">
                    <!-- Product Card 1 -->
                    <div class="product-card">
                        <div class="product-img-container">
                            <img src="images/canvas-desk-organizer.webp" alt="" class="product-img">
                        </div>
                        <div class="product-text-container">
                            <p class="product-category">Workspace</p>
                            <h3 class="product-name">Canvas Desk Organizer</h3>
                            <p class="product-description">Keep your desk organized with our Canvas Desk Organizer. Perfect for storing pens, paper clips, and other small items.</p>
                            <div class="product-meta-container">
                                <p class="product-price">$29.99</p>
                                <p class="stock-status in-stock">In Stock</p>
                            </div>
                            <a href="product.php?id=1" class="product-link">View Details <span>&rarr;</span></a>
                        </div>
                    </div>
                    <!-- Product Card 2 -->
                    <div class="product-card">
                        <div class="product-img-container">
                            <img src="images/everyday-carry-bag.webp" alt="" class="product-img">
                        </div>
                        <div class="product-text-container">
                            <p class="product-category">Travel</p>
                            <h3 class="product-name">Canvas Desk Organizer</h3>
                            <p class="product-description">Keep your desk organized with our Canvas Desk Organizer. Perfect for storing pens, paper clips, and other small items.</p>
                            <div class="product-meta-container">
                                <p class="product-price">$29.99</p>
                                <p class="stock-status in-stock">In Stock</p>
                            </div>
                            <a href="product.php?id=1" class="product-link">View Details <span>&rarr;</span></a>
                        </div>
                    </div>
                    <!-- Product Card 3 -->
                    <div class="product-card">
                        <div class="product-img-container">
                            <img src="images/stoneware-mug.webp" alt="" class="product-img">
                        </div>
                        <div class="product-text-container">
                            <p class="product-category">Home</p>
                            <h3 class="product-name">Canvas Desk Organizer</h3>
                            <p class="product-description">Keep your desk organized with our Canvas Desk Organizer. Perfect for storing pens, paper clips, and other small items.</p>
                            <div class="product-meta-container">
                                <p class="product-price">$29.99</p>
                                <p class="stock-status sold-out">Sold out</p>
                            </div>
                            <a href="product.php?id=1" class="product-link">View Details <span>&rarr;</span></a>
                        </div>
                    </div>
                    <!-- Product Card 4 -->
                    <div class="product-card">
                        <div class="product-img-container">
                            <img src="images/minimal-task-lamp.webp" alt="" class="product-img">
                        </div>
                        <div class="product-text-container">
                            <p class="product-category">Workspace</p>
                            <h3 class="product-name">Canvas Desk Organizer</h3>
                            <p class="product-description">Keep your desk organized with our Canvas Desk Organizer. Perfect for storing pens, paper clips, and other small items.</p>
                            <div class="product-meta-container">
                                <p class="product-price">$29.99</p>
                                <p class="stock-status in-stock">In Stock</p>
                            </div>
                            <a href="product.php?id=1" class="product-link">View Details <span>&rarr;</span></a>
                        </div>
                    </div>
                    <!-- Product Card 5 -->
                    <div class="product-card">
                        <div class="product-img-container">
                            <img src="images/insulated-bottle.webp" alt="" class="product-img">
                        </div>
                        <div class="product-text-container">
                            <p class="product-category">Travel</p>
                            <h3 class="product-name">Canvas Desk Organizer</h3>
                            <p class="product-description">Keep your desk organized with our Canvas Desk Organizer. Perfect for storing pens, paper clips, and other small items.</p>
                            <div class="product-meta-container">
                                <p class="product-price">$29.99</p>
                                <p class="stock-status in-stock">In Stock</p>
                            </div>
                            <a href="product.php?id=1" class="product-link">View Details <span>&rarr;</span></a>
                        </div>
                    </div>
                    <!-- Product Card 6 -->
                    <div class="product-card">
                        <div class="product-img-container">
                            <img src="images/woven-throw.webp" alt="" class="product-img">
                        </div>
                        <div class="product-text-container">
                            <p class="product-category">Home</p>
                            <h3 class="product-name">Canvas Desk Organizer</h3>
                            <p class="product-description">Keep your desk organized with our Canvas Desk Organizer. Perfect for storing pens, paper clips, and other small items.</p>
                            <div class="product-meta-container">
                                <p class="product-price">$29.99</p>
                                <p class="stock-status in-stock">In Stock</p>
                            </div>
                            <a href="product.php?id=1" class="product-link">View Details <span>&rarr;</span></a>
                        </div>
                    </div>
                </div>
                <!-- Product Cards end -->
            </div>
         </section>
        <!-- Product Catalog end -->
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