</main>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>📱 SmartPhoneHub</h4>
                <p>Hệ thống tư vấn và bán điện thoại thông minh - giúp bạn chọn được chiếc điện thoại phù hợp nhất với nhu cầu và ngân sách.</p>
            </div>
            <div>
                <h4>Danh mục</h4>
                <ul>
                    <li><a href="<?= BASE_URL ?>views/products/list.php?category_id=1">Apple</a></li>
                    <li><a href="<?= BASE_URL ?>views/products/list.php?category_id=2">Samsung</a></li>
                    <li><a href="<?= BASE_URL ?>views/products/list.php?category_id=3">Xiaomi</a></li>
                </ul>
            </div>
            <div>
                <h4>Hỗ trợ</h4>
                <ul>
                    <li><a href="<?= BASE_URL ?>views/consult/index.php">Tư vấn chọn máy</a></li>
                    <li><a href="<?= BASE_URL ?>views/compare/index.php">So sánh sản phẩm</a></li>
                    <li><a href="<?= BASE_URL ?>views/orders/history.php">Tra cứu đơn hàng</a></li>
                </ul>
            </div>
            <div>
                <h4>Liên hệ</h4>
                <ul>
                    <li><p>📍 123 Đường ABC, Hà Nội</p></li>
                    <li><p>📞 0123 456 789</p></li>
                    <li><p>✉️ support@smartphonehub.com</p></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?= date('Y') ?> SmartPhone Hub. Đồ án môn Thiết kế và Xây dựng Ứng dụng Web.
        </div>
    </div>
</footer>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
