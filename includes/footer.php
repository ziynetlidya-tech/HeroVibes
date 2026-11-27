    </main>

    <!-- 3. KURUMSAL ALTLIK (FOOTER) -->
    <footer class="site-footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <!-- 1. Kolon: Marka Manifestosu -->
                <div class="footer-col footer-about">
                    <h4 data-sesli="HeroVibes Engelsiz Yaşam">HERO<span>VIBES</span></h4>
                    <p data-sesli="HeroVibes, engelli ve hareket kısıtlılığı yaşayan bireylerin bağımsızlığını destekleyen ergoterapi onaylı akıllı ürünler ve dayanışma çözümleri sunar.">
                        HeroVibes; görme, işitme, ortopedik ve günlük yaşam kısıtlılığı yaşayan bireylerin bağımsız, özgür ve güvenli bir hayat sürmesini hedefleyen sosyal e-ticaret platformudur.
                    </p>
                    <div class="contact-badge-item">
                        <span>📍</span>
                        <span>Ankara, Türkiye</span>
                    </div>
                    <div class="contact-badge-item">
                        <span>✉️</span>
                        <span><a href="mailto:e.hanars21@gmail.com" style="color:var(--accent); text-decoration:none;">e.hanars21@gmail.com</a></span>
                    </div>
                </div>

                <!-- 2. Kolon: Hızlı Menü -->
                <div class="footer-col">
                    <h4 data-sesli="Hızlı Bağlantılar">HIZLI MENÜ</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">Ana Sayfa</a></li>
                        <li><a href="urunler.php">Tüm İnovatif Ürünler (60)</a></li>
                        <li><a href="ergoterapi-testi.php">🩺 Ergoterapi İhtiyaç Testi</a></li>
                        <li><a href="askida-urun.php">🤝 Askıda Ürün Havuzu</a></li>
                        <li><a href="sosyal-etki.php">🌱 Şeffaf Sosyal Etki Panosu</a></li>
                        <li><a href="blog.php">📖 Bağımsız Yaşam Blogu</a></li>
                        <li><a href="canli-destek-odasi.php">🤟 Görüntülü İşaret Dili Odası</a></li>
                    </ul>
                </div>

                <!-- 3. Kolon: Güven & Standartlar -->
                <div class="footer-col">
                    <h4 data-sesli="Erişilebilirlik ve Kalite Standartlarımız">STANDARTLAR</h4>
                    <ul class="footer-links">
                        <li><a href="#!"><span style="color:var(--accent);">✓</span> WCAG 2.1 AA Uyumluluk</a></li>
                        <li><a href="#!"><span style="color:var(--accent);">✓</span> Ergoterapi Danışma Onayı</a></li>
                        <li><a href="#!"><span style="color:var(--accent);">✓</span> Braille Kabartmalı Ambalaj</a></li>
                        <li><a href="#!"><span style="color:var(--accent);">✓</span> Kolay Açılır Kutu Tasarımı</a></li>
                        <li><a href="#!"><span style="color:var(--accent);">✓</span> Şeffaf Bağış Takip Havuzu</a></li>
                    </ul>
                </div>

                <!-- 4. Kolon: Müşteri Deneyimi & Canlı Destek -->
                <div class="footer-col">
                    <h4 data-sesli="Erişilebilir Müşteri Hizmetleri">ERİŞİLEBİLİR DESTEK</h4>
                    <p style="font-size:0.88rem; color:#94A3B8; margin-bottom:14px;">
                        Görüntülü işaret dili desteği veya tüm sorularınız için doğrudan bize e-posta ile ulaşabilirsiniz.
                    </p>
                    <a href="mailto:e.hanars21@gmail.com" class="btn btn-accent" style="width:100%; font-size:0.88rem; padding:10px 14px; margin-bottom:10px;">
                        ✉️ e.hanars21@gmail.com
                    </a>
                    <a href="iletisim.php#isaret-dili" class="a11y-btn" style="width:100%; justify-content:center; background:rgba(255,255,255,0.1); border-color:var(--accent);">
                        🤟 İşaret Dili Randevusu Al
                    </a>
                </div>
            </div>

            <!-- Alt Güvenlik ve Telif Bandı -->
            <div class="footer-bottom">
                <div class="trust-badges-row">
                    <div class="trust-pill">🔒 256-Bit SSL Güvenli Altyapı</div>
                    <div class="trust-pill">🛡️ 3D Secure Ödeme</div>
                    <div class="trust-pill">♿ %100 Web Erişilebilirliği</div>
                    <div class="trust-pill">📦 Braille Fatura &amp; Hızlı Kargo</div>
                </div>
                <div style="color:#94A3B8;">
                    &copy; <?= date('Y') ?> <strong>HeroVibes Engelsiz Yaşam Teknolojileri</strong>. Tüm hakları saklıdır.
                </div>
            </div>
        </div>
    </footer>

    <!-- 4. HEROAI SESLİ DANIŞMAN MODÜLÜ -->
    <?php require_once __DIR__ . '/hero_ai.php'; ?>

    <!-- Erişilebilirlik, Sepet ve AI Scriptleri -->
    <script src="assets/js/erisilebilirlik.js"></script>
    <script src="assets/js/sepet.js"></script>
    <script src="assets/js/hero_ai.js"></script>
</body>
</html>
