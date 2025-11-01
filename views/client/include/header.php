<?php
session_start();
?>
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
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="../../public/adminuser.php?controller=acc&action=profile" class="account-icon">👤 Tài khoản</a>
        <?php else: ?>
            <a href="../../public/adminuser.php?controller=acc&action=login" class="account-icon">👤 Đăng nhập</a>
        <?php endif; ?>
    </div>
</header>