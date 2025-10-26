<header class="navbar">
    <div class="logo-image">
        <img src="logo.png" alt="Logo">
    </div>
        <div class="logo">MyShop</div>
    <nav class="menu">
        <ul>
            <li><a href="#">Trang chủ</a></li>
            <li><a href="#">Sản phẩm</a></li>
            <li><a href="#">Giới thiệu</a></li>
        </ul>
    </nav>
    <form action="/search" method="GET" class="search-form">
        <input type="text" name="query" placeholder="Tìm kiếm sản phẩm..." required>
        <button type="submit">🔍</button>
    </form>
    <div class="cart-info">
        <a href="/cart" class="cart-icon">🛒 Giỏ hàng</a>
    </div>
    <div class="account-info">
        <a href="/account" class="account-icon">👤 Tài khoản</a>
    </div>
</header>
