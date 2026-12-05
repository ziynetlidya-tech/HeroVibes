<?php
if (!isset($page_title)) {
    $page_title = 'HeroVibes | Engelsiz Yaşam E-Ticaret Platformu';
}
if (!isset($active_page)) {
    $active_page = 'home';
}
require_once __DIR__ . '/../config/db.php';

$header_urun_sayisi = 60;
if (function_exists('get_tum_urunler')) {
    $say = count(get_tum_urunler());
    if ($say > 0) {
        $header_urun_sayisi = $say;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="HeroVibes: Görme, işitme, ortopedik ve günlük yaşamı kolaylaştıran ergoterapi onaylı akıllı ürünler ve Askıda Ürün dayanışma modeli.">

    <!-- Ana ve Erişilebilirlik Stilleri -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/erisilebilirlik.css">

    <!-- Üst Menü, Büyük Logo ve Kayma Önleyici Hizalama Düzeltmeleri -->
    <style>
        .navbar .nav-container {
            max-width: 1320px !important;
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 24px !important;
            min-height: 92px !important;
            padding-top: 8px !important;
            padding-bottom: 8px !important;
        }
        .brand-logo {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            flex-shrink: 0 !important;
            text-decoration: none !important;
            margin-right: 6px !important;
        }
        .brand-logo-wrap {
            width: 155px !important;
            height: 82px !important;
            min-width: 155px !important;
            border-radius: 10px !important;
            overflow: hidden !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0 !important;
            background: #FFFFFF;
        }
        .brand-logo-wrap img {
            width: 155px !important;
            height: 155px !important;
            max-width: none !important;
            max-height: none !important;
            object-fit: contain !important;
            transform: scale(1.08) !important;
            display: block !important;
        }
        .brand-text {
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            line-height: 1.15 !important;
            flex-shrink: 0 !important;
        }
        .brand-name {
            font-size: 1.45rem !important;
            font-weight: 900 !important;
            letter-spacing: 0.4px !important;
            white-space: nowrap !important;
        }
        .brand-tagline {
            font-size: 0.65rem !important;
            letter-spacing: 0.45px !important;
            text-transform: uppercase !important;
            white-space: nowrap !important;
            margin-top: 2px !important;
        }
        .nav-menu {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 14px !important;
            flex-wrap: nowrap !important;
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .nav-menu li {
            flex-shrink: 0 !important;
        }
        .nav-link {
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
            white-space: nowrap !important;
            font-size: 0.88rem !important;
            padding: 6px 2px !important;
            line-height: 1.25 !important;
        }
        .nav-actions {
            flex-shrink: 0 !important;
            margin-left: 8px !important;
        }
        .cart-btn {
            white-space: nowrap !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }
        @media (max-width: 1240px) {
            .nav-menu {
                gap: 10px !important;
            }
            .nav-link {
                font-size: 0.82rem !important;
            }
            .brand-logo-wrap {
                width: 120px !important;
                height: 64px !important;
                min-width: 120px !important;
            }
            .brand-name {
                font-size: 1.25rem !important;
            }
        }
        @media (max-width: 1060px) {
            .nav-menu {
                display: none !important;
            }
            .mobile-nav-strip {
                display: flex !important;
            }
        }
    </style>
</head>
<body>

    <!-- 1. WCAG 2.1 AA ERİŞİLEBİLİRLİK VE YARDIMCI ARAÇ ÇUBUĞU -->
    <header class="a11y-toolbar" role="region" aria-label="Erişilebilirlik Araçları">
        <div class="container a11y-container">
            <div class="a11y-group">
                <span style="font-weight:700; color:var(--accent);">♿ ERİŞİLEBİLİRLİK:</span>
                <button type="button" id="btn-high-contrast" class="a11y-btn" onclick="toggleHighContrast()" aria-label="Yüksek Kontrast Modunu Aç veya Kapat">
                    👁️ Yüksek Kontrast
                </button>
                <button type="button" class="a11y-btn" onclick="changeFontSize('increase')" aria-label="Yazı Boyutunu Büyüt">
                    A+ Büyüt
                </button>
                <button type="button" class="a11y-btn" onclick="changeFontSize('decrease')" aria-label="Yazı Boyutunu Küçült">
                    A- Küçült
                </button>
                <button type="button" id="btn-dyslexic" class="a11y-btn" onclick="toggleDyslexicFont()" aria-label="Disleksi Dostu Yazı Tipini Aç veya Kapat">
                    📖 Disleksi Fontu
                </button>
                <button type="button" id="btn-screen-reader" class="a11y-btn" onclick="toggleScreenReader()" aria-label="Türkçe Sesli Ekran Okuyucuyu Aç veya Kapat">
                    🔊 Sesli Okuma: Kapalı
                </button>
            </div>
            <div class="a11y-group">
                <a href="iletisim.php#isaret-dili" class="a11y-btn" style="background:rgba(0,196,204,0.25); border-color:var(--accent);" aria-label="İşaret Diliyle Canlı Destek Randevusu Al">
                    🤟 İşaret Dili Canlı Destek
                </a>
            </div>
        </div>
    </header>

    <!-- 2. KURUMSAL NAVBAR -->
    <nav class="navbar" role="navigation" aria-label="Ana Menü">
        <div class="container nav-container">
            <!-- Marka Logosu -->
            <a href="index.php" class="brand-logo" aria-label="HeroVibes Ana Sayfa">
                <span class="brand-logo-wrap"><img src="assets/images/herovibes-logo.png" alt="HeroVibes Logo" onerror="this.parentElement.style.display='none'"></span>
                <div class="brand-text">
                    <span class="brand-name">HERO<span>VIBES</span></span>
                    <span class="brand-tagline">Engelsiz Yaşam Teknolojileri</span>
                </div>
            </a>

            <!-- Navigasyon Menüsü -->
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link <?= $active_page === 'home' ? 'active' : '' ?>">Ana Sayfa</a></li>
                <li><a href="urunler.php" class="nav-link <?= $active_page === 'products' ? 'active' : '' ?>">Ürünlerimiz (<?= (int)$header_urun_sayisi ?>)</a></li>
                <li><a href="ergoterapi-testi.php" class="nav-link <?= $active_page === 'test' ? 'active' : '' ?>">🩺 İhtiyaç Testi</a></li>
                <li><a href="askida-urun.php" class="nav-link <?= $active_page === 'askida' ? 'active' : '' ?>">Askıda Ürün</a></li>
                <li><a href="sosyal-etki.php" class="nav-link <?= $active_page === 'sosyal_etki' ? 'active' : '' ?>">🌱 Sosyal Etki</a></li>
                <li><a href="blog.php" class="nav-link <?= $active_page === 'blog' ? 'active' : '' ?>">Blog &amp; Rehber</a></li>
                <li><a href="hakkimizda.php" class="nav-link <?= $active_page === 'about' ? 'active' : '' ?>">Kurumsal</a></li>
                <li><a href="iletisim.php" class="nav-link <?= $active_page === 'contact' ? 'active' : '' ?>">İletişim</a></li>
            </ul>

            <!-- Canlı Sepet Butonu -->
            <div class="nav-actions">
                <a href="sepet.php" class="cart-btn" aria-label="Alışveriş Sepetim">
                    🛒 <span>Sepetim</span>
                    <span id="cart-count-badge" class="cart-badge" style="display:none;">0</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- 3. MOBİL HIZLI MENÜ ŞERİDİ -->
    <div class="mobile-nav-strip" style="display:none;" role="navigation" aria-label="Mobil Menü">
        <a href="index.php" class="mobile-nav-link <?= $active_page === 'home' ? 'active' : '' ?>">🏠 Ana Sayfa</a>
        <a href="urunler.php" class="mobile-nav-link <?= $active_page === 'products' ? 'active' : '' ?>">🛍️ Ürünler</a>
        <a href="ergoterapi-testi.php" class="mobile-nav-link <?= $active_page === 'test' ? 'active' : '' ?>">🩺 İhtiyaç Testi</a>
        <a href="askida-urun.php" class="mobile-nav-link <?= $active_page === 'askida' ? 'active' : '' ?>">🤝 Askıda Ürün</a>
        <a href="sosyal-etki.php" class="mobile-nav-link <?= $active_page === 'sosyal_etki' ? 'active' : '' ?>">🌱 Sosyal Etki</a>
        <a href="blog.php" class="mobile-nav-link <?= $active_page === 'blog' ? 'active' : '' ?>">📖 Blog</a>
        <a href="canli-destek-odasi.php" class="mobile-nav-link <?= $active_page === 'oda' ? 'active' : '' ?>">🤟 Görüntülü Oda</a>
        <a href="hakkimizda.php" class="mobile-nav-link <?= $active_page === 'about' ? 'active' : '' ?>">🏢 Kurumsal</a>
        <a href="iletisim.php" class="mobile-nav-link <?= $active_page === 'contact' ? 'active' : '' ?>">✉️ İletişim</a>
    </div>
    <main>