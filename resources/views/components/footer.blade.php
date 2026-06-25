<footer class="footer-section" id="contact">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-widget">
                    <h4 class="footer-logo"><i class="bi bi-shop"></i> Sweet Store</h4>
                    <p class="text-muted mt-3">أشهر متجر حلويات في مصر. نقدم أجوأ وألذ الحلويات الشرقية والغربية بأعلى جودة وأفضل سعر.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-whatsapp"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="footer-widget">
                    <h5>روابط سريعة</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('products.index') }}">المنتجات</a></li>
                        <li><a href="{{ route('home') }}#about">عن المتجر</a></li>
                        <li><a href="#">الشروط والأحكام</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h5>معلومات الاتصال</h5>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt-fill"></i> القاهرة، مصر</li>
                        <li><i class="bi bi-telephone-fill"></i> +20 100 000 0000</li>
                        <li><i class="bi bi-envelope-fill"></i> info@sweetstore.com</li>
                        <li><i class="bi bi-clock-fill"></i> يومياً 9 ص - 11 م</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h5>طرق الدفع</h5>
                    <div class="payment-methods">
                        <span class="payment-badge">فيزا</span>
                        <span class="payment-badge">ماستركارد</span>
                        <span class="payment-badge">انستاباي</span>
                        <span class="payment-badge">فودافون كاش</span>
                        <span class="payment-badge">فوري</span>
                        <span class="payment-badge">الدفع عند الاستلام</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; {{ date('Y') }} Sweet Store. جميع الحقوق محفوظة</p>
                </div>
            </div>
        </div>
    </div>
</footer>
