<?php
$page_title = "Ergoterapi & Bağımsız Yaşam Rehberi | HeroVibes";
$active_page = "blog";
require_once __DIR__ . '/includes/header.php';

$db = get_db_connection();
$yazilar = [];
$kategoriler = [];

if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM blog_yazilari ORDER BY tarih DESC, id DESC");
        $yazilar = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($yazilar as $y) {
            if (!in_array($y['kategori'], $kategoriler, true)) {
                $kategoriler[] = $y['kategori'];
            }
        }
    } catch (Exception $e) {}
}

$one_cikan = !empty($yazilar) ? $yazilar[0] : null;
$diger_yazilar = !empty($yazilar) ? array_slice($yazilar, 1) : [];
?>

<div class="container section-padding">
    <!-- Başlık ve Giriş -->
    <div class="section-header">
        <span class="section-badge">BİLİMSEL VE KLİNİK ERGOTERAPİ KAYNAĞI</span>
        <h1 class="section-title">Bağımsız Yaşam &amp; Teknoloji Rehberi</h1>
        <p class="section-subtitle">
            Uzm. Ergoterapist Ziynet Lidya Akbal ve Teknoloji Ekibimizin hazırladığı klinik ergoterapi rehberleri, ev içi güvenlik önlemleri, ergonomik püf noktaları ve yardımcı teknoloji incelemeleri.
        </p>
    </div>

    <!-- 1. ARAMA VE KATEGORİ FİLTRELEME ÇUBUĞU -->
    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:20px; margin-bottom:36px; box-shadow:var(--shadow-sm);">
        <div style="display:flex; gap:16px; align-items:center; flex-wrap:wrap; margin-bottom:16px;">
            <div style="flex:1; min-width:260px; position:relative;">
                <span aria-hidden="true" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); font-size:1.1rem; color:#64748B;">🔍</span>
                <label for="blog-search-input" style="position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0);">Makalelerde ara</label>
                <input type="text" id="blog-search-input" onkeyup="filterBlogArticles()" placeholder="Makalelerde ara... (Örn: Parkinson, banyo düşmeleri, artrit, disleksi)" style="width:100%; padding:12px 16px 12px 42px; border:2px solid #E2E8F0; border-radius:10px; font-size:0.95rem; font-weight:600; color:#0A192F; background:#F8FAFC;">
            </div>
            <div style="font-size:0.85rem; color:#64748B; font-weight:700;">
                Toplam <strong><?= count($yazilar) ?></strong> Klinik Rehber Yayında
            </div>
        </div>

        <!-- Kategori Butonları -->
        <div class="blog-category-filter-strip" style="display:flex; gap:8px; flex-wrap:wrap;">
            <button type="button" onclick="setBlogCategory('all', this)" class="blog-cat-btn active">
                Tüm Rehberler (<?= count($yazilar) ?>)
            </button>
            <?php foreach ($kategoriler as $kat): ?>
                <?php $js_kat = htmlspecialchars(json_encode($kat, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>
                <button type="button" onclick="setBlogCategory(<?= $js_kat ?>, this)" class="blog-cat-btn">
                    <?= htmlspecialchars($kat, ENT_QUOTES, 'UTF-8') ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 2. ÖNE ÇIKAN MAKALE (FEATURED HERO CARD) -->
    <?php if ($one_cikan): ?>
        <section id="featured-article-card" class="blog-item" data-category="<?= htmlspecialchars($one_cikan['kategori'], ENT_QUOTES, 'UTF-8') ?>" style="margin-bottom:40px;">
            <div style="background:#FFFFFF; border:2px solid #00C4CC; border-radius:20px; overflow:hidden; display:grid; grid-template-columns:1.2fr 1fr; gap:0; box-shadow:var(--shadow-md);" class="featured-blog-grid">
                <div style="position:relative; min-height:280px; background:#F8FAFC; overflow:hidden;">
                    <img src="<?= htmlspecialchars($one_cikan['resim'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($one_cikan['baslik'], ENT_QUOTES, 'UTF-8') ?>" onerror="this.src='assets/images/hero-banner.jpg'" style="width:100%; height:100%; object-fit:cover;">
                    <span style="position:absolute; top:16px; left:16px; background:#00C4CC; color:#0A192F; font-size:0.8rem; font-weight:800; padding:6px 12px; border-radius:6px; letter-spacing:0.5px;">
                        ★ ÖNE ÇIKAN EDİTORYAL
                    </span>
                </div>
                <div style="padding:36px; display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.85rem; color:#64748B; margin-bottom:12px;">
                            <span style="background:#E0F9FA; color:#0A192F; font-weight:800; padding:3px 10px; border-radius:4px;">
                                <?= htmlspecialchars($one_cikan['kategori'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <span>⏱️ <?= (int)$one_cikan['okunma_suresi'] ?> dk okuma</span>
                        </div>
                        <h2 style="font-size:1.45rem; font-weight:900; color:#0A192F; line-height:1.4; margin-bottom:14px;">
                            <a href="blog-detay.php?slug=<?= urlencode($one_cikan['slug']) ?>" style="color:#0A192F; text-decoration:none;">
                                <?= htmlspecialchars($one_cikan['baslik'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h2>
                        <p style="font-size:0.95rem; color:#475569; line-height:1.7; margin-bottom:20px;">
                            <?= htmlspecialchars($one_cikan['ozet'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                    <div>
                        <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px; font-size:0.88rem; color:#64748B;">
                            <span style="font-size:1.3rem;">🩺</span>
                            <span><strong><?= htmlspecialchars($one_cikan['yazar'], ENT_QUOTES, 'UTF-8') ?></strong> &bull; <?= date('d.m.Y', strtotime($one_cikan['tarih'])) ?></span>
                        </div>
                        <a href="blog-detay.php?slug=<?= urlencode($one_cikan['slug']) ?>" class="btn btn-accent" style="padding:12px 24px; font-size:0.95rem;">
                            📖 Klinik Rehberi Oku &amp; Sesli Dinle →
                        </a>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- 3. TÜM DİĞER MAKALELER (GRID) -->
    <div id="blog-grid-container" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:28px; margin-bottom:50px;">
        <?php foreach ($diger_yazilar as $y): ?>
            <article class="blog-item" data-category="<?= htmlspecialchars($y['kategori'], ENT_QUOTES, 'UTF-8') ?>" style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; overflow:hidden; box-shadow:var(--shadow-sm); display:flex; flex-direction:column; transition:var(--transition);">
                <div style="height:190px; overflow:hidden; position:relative; background:#F8FAFC;">
                    <img src="<?= htmlspecialchars($y['resim'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($y['baslik'], ENT_QUOTES, 'UTF-8') ?>" onerror="this.src='assets/images/hero-banner.jpg'" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s ease;">
                    <span style="position:absolute; top:14px; left:14px; background:var(--primary); color:#FFFFFF; font-size:0.75rem; font-weight:700; padding:4px 10px; border-radius:6px;">
                        <?= htmlspecialchars($y['kategori'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <span style="position:absolute; bottom:14px; right:14px; background:rgba(10,25,47,0.75); color:#FFFFFF; font-size:0.75rem; font-weight:700; padding:3px 8px; border-radius:4px;">
                        ⏱️ <?= (int)$y['okunma_suresi'] ?> dk
                    </span>
                </div>
                <div style="padding:22px; flex:1; display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <div style="display:flex; justify-content:space-between; font-size:0.8rem; color:#64748B; margin-bottom:10px;">
                            <span>✍️ <?= htmlspecialchars($y['yazar'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span>📅 <?= date('d.m.Y', strtotime($y['tarih'])) ?></span>
                        </div>
                        <h3 class="blog-title" style="font-size:1.15rem; font-weight:800; color:#0A192F; margin-bottom:10px; line-height:1.4;">
                            <a href="blog-detay.php?slug=<?= urlencode($y['slug']) ?>" style="color:#0A192F; text-decoration:none;">
                                <?= htmlspecialchars($y['baslik'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h3>
                        <p class="blog-desc" style="font-size:0.88rem; color:#475569; line-height:1.6; margin-bottom:16px;">
                            <?= htmlspecialchars($y['ozet'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                    <div>
                        <a href="blog-detay.php?slug=<?= urlencode($y['slug']) ?>" class="btn btn-outline-light" style="width:100%; justify-content:center; border:2px solid #CBD5E1; color:var(--primary); font-weight:700; padding:10px; font-size:0.9rem;">
                            📖 Makaleyi Oku →
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Arama Bulunamadı Uyarısı -->
    <div id="no-articles-found" style="display:none; text-align:center; padding:40px; background:#F8FAFC; border-radius:16px; border:1px dashed #CBD5E1; margin-bottom:40px;">
        <span style="font-size:2.5rem;">🔍</span>
        <h4 style="color:#0A192F; font-size:1.2rem; margin:10px 0 6px;">Aradığınız Kriterlere Uygun Makale Bulunamadı</h4>
        <p style="color:#64748B; font-size:0.9rem; margin-bottom:16px;">Farklı bir anahtar kelime deneyebilir veya tüm kategorileri listeleyebilirsiniz.</p>
        <button type="button" onclick="setBlogCategory('all', document.querySelector('.blog-cat-btn'))" class="btn btn-accent" style="padding:10px 20px;">
            Tüm Makaleleri Göster
        </button>
    </div>

    <!-- 4. ERGOTERAPİ BÜLTENİ VE HIZLI DANIŞMA ÇAĞRISI -->
    <div style="background:linear-gradient(135deg, #0A192F 0%, #172A45 100%); color:#FFFFFF; border-radius:20px; padding:36px; border:2px solid rgba(0,196,204,0.3); display:grid; grid-template-columns:1.3fr 1fr; gap:24px; align-items:center;" class="blog-banner-grid">
        <div>
            <span style="background:rgba(0,196,204,0.3); color:#00FFFF; padding:4px 10px; border-radius:4px; font-size:0.75rem; font-weight:800; letter-spacing:1px;">
                KLİNİK DANIŞMANLIK &amp; YAYINLAR
            </span>
            <h3 style="font-size:1.4rem; font-weight:800; margin:10px 0 8px;">
                Kişisel Bir Durumu Ergoterapistimize Danışmak İster Misiniz?
            </h3>
            <p style="font-size:0.9rem; color:#CBD5E1; line-height:1.6; margin:0;">
                HeroAI yapay zeka danışmanımızla hemen yazışabilir, 4 adımlı ihtiyaç testini çözebilir veya uzmanımızla işaret dili/görüntülü randevu alabilirsiniz.
            </p>
        </div>
        <div style="display:flex; flex-direction:column; gap:12px; justify-content:center;">
            <a href="ergoterapi-testi.php" class="btn btn-accent" style="justify-content:center; padding:12px 20px;">
                🩺 İhtiyaç Testini Başlat
            </a>
            <button type="button" onclick="openHeroAIFromBlog()" class="btn btn-outline-light" style="justify-content:center; padding:12px 20px; color:#FFFFFF; border-color:rgba(255,255,255,0.3);">
                🤖 HeroAI Asistanına Soru Sor
            </button>
        </div>
    </div>
</div>

<style>
.blog-cat-btn {
    background: #F1F5F9;
    border: 1px solid #CBD5E1;
    color: #334155;
    font-size: 0.85rem;
    font-weight: 700;
    padding: 8px 14px;
    border-radius: 999px;
    cursor: pointer;
    transition: var(--transition);
}
.blog-cat-btn:hover {
    background: #E0F9FA;
    border-color: #00C4CC;
    color: #0A192F;
}
.blog-cat-btn.active {
    background: #00C4CC;
    border-color: #00C4CC;
    color: #0A192F;
}
@media (max-width: 900px) {
    .featured-blog-grid {
        grid-template-columns: 1fr !important;
    }
    .blog-banner-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
let currentBlogCategory = 'all';

function setBlogCategory(cat, btn) {
    currentBlogCategory = cat;
    document.querySelectorAll('.blog-cat-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    filterBlogArticles();
}

function filterBlogArticles() {
    const q = document.getElementById('blog-search-input').value.toLowerCase().trim();
    const items = document.querySelectorAll('.blog-item');
    let visibleCount = 0;

    items.forEach(item => {
        const itemCat = item.getAttribute('data-category');
        const text = item.innerText.toLowerCase();

        const matchCategory = (currentBlogCategory === 'all' || itemCat === currentBlogCategory);
        const matchSearch = (!q || text.includes(q));

        if (matchCategory && matchSearch) {
            item.style.display = item.id === 'featured-article-card' ? 'block' : 'flex';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    const noResult = document.getElementById('no-articles-found');
    if (noResult) {
        noResult.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

function openHeroAIFromBlog() {
    if (typeof toggleHeroAI === 'function') {
        toggleHeroAI();
    } else if (typeof toggleAiModal === 'function') {
        toggleAiModal(true);
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>