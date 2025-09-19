
<div id="navBar">
    <nav class="navbar">
        <div class="items">
            <div class="nav-item">
                <a href="index.php" class="nav-link highlight">Home</a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">Shop</a>
                <div class="dropdown-menu">
                    <a href="#">Men's Clothing</a>
                    <a href="#">Clothing</a>
                    <a href="#">Electronics</a>
                    <a href="#">HouseHold</a>
                    <a href="#">Interior</a>
                    <a href="#">Accessories</a>
                    <a href="#">Appliances</a>
                    <a href="#">Health & Beauty</a>
                    <a href="#">Computing</a>
                    <a href="#">Baby Products</a>
                    <a href="#">Others</a>
                </div>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">Products</a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">Contact</a>
            </div>
        </div>
        <i id="hamburger" class='bx  bx-menu hamburger' onclick="toggleHamburgerMenu()"></i>

        <div class="searchBar">
            <form action="controllers/search_results_contr.php" method="get">
                <input type="text" name="query" placeholder="Search for products, categories...">
                <button type="submit"><i class='bx bx-search'></i></button>
            </form>
        </div>
    </nav>
</div>
