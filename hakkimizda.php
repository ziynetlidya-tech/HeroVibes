<?php
$page_title = "Hakkımızda & Kurumsal Vizyon | HeroVibes";
$active_page = "about";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section-padding">
    <div class="section-header">
        <span class="section-badge">KURUMSAL MANİFESTO</span>
        <h1 class="section-title">Erişilebilir Bir Dünya İçin Yola Çıktık</h1>
        <p class="section-subtitle">
            HeroVibes; teknolojiyi, tasarımı ve toplumsal empatiyi bir araya getirerek engelli bireylerin bağımsızlığını güçlendiren sosyal bir e-ticaret ekosistemidir.
        </p>
    </div>

    <!-- Hikaye ve Vizyon Grid -->
    <div class="about-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:40px; align-items:center; margin-bottom:60px;">
        <div>
            <h2 style="font-size:1.8rem; font-weight:800; color:#0A192F; margin-bottom:16px;">
                Hayatı Bağımsız Yaşamak Bir Ayrıcalık Değil, Temel Bir Haktır
            </h2>
            <p style="font-size:1rem; color:#475569; line-height:1.7; margin-bottom:16px;">
                HeroVibes, görme, işitme, ortopedik veya yaşa bağlı hareket kısıtlılığı yaşayan bireylerin günlük yaşamlarını başkalarına ihtiyaç duymadan sürdürebilmelerini sağlamak amacıyla kuruldu.
            </p>
            <p style="font-size:1rem; color:#475569; line-height:1.7; margin-bottom:20px;">
                Bizim için e-ticaret sadece ürün satmak değil; kullanıcıların web sitesine girdiği andan kargosunu açtığı ana kadar <strong>kesintisiz, engelsiz ve onurlu bir kullanıcı deneyimi</strong> yaşamasını sağlamaktır. Bu nedenle sitemizdeki her bileşen WCAG 2.1 AA erişilebilirlik standartlarına, ürün kataloğumuz ise klinik ergoterapi protokollerine tam uyumludur.
            </p>
            <div style="display:flex; gap:20px;">
                <div style="border-left:3px solid var(--accent); padding-left:14px;">
                    <div style="font-size:1.5rem; font-weight:900; color:var(--primary);">%100</div>
                    <div style="font-size:0.85rem; color:#64748B;">Ergoterapi Onayı</div>
                </div>
                <div style="border-left:3px solid var(--accent); padding-left:14px;">
                    <div style="font-size:1.5rem; font-weight:900; color:var(--primary);">WCAG 2.1 AA</div>
                    <div style="font-size:0.85rem; color:#64748B;">Erişilebilir Web</div>
                </div>
                <div style="border-left:3px solid var(--accent); padding-left:14px;">
                    <div style="font-size:1.5rem; font-weight:900; color:var(--primary);">0 Engel</div>
                    <div style="font-size:0.85rem; color:#64748B;">Sosyal Misyon</div>
                </div>
            </div>
        </div>
        <div>
            <img src="assets/images/hero-banner.jpg" alt="HeroVibes Kurumsal Vizyon" style="width:100%; border-radius:16px; box-shadow:var(--shadow-md); border:2px solid #E2E8F0;">
        </div>
    </div>

    <!-- Kurucular Alanı -->
    <div style="background:#FFFFFF; border-radius:16px; border:1px solid #E2E8F0; padding:40px; margin-bottom:60px;">
        <h2 style="text-align:center; font-size:1.6rem; color:#0A192F; margin-bottom:30px;">
            Girişim Liderleri & Kurucular
        </h2>
        <div class="founders-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:30px; max-width:850px; margin:0 auto;">
            <div style="background:#F8FAFC; border-radius:12px; padding:24px; text-align:center; border:1px solid #E2E8F0;">
                <div style="width:70px; height:70px; border-radius:50%; background:var(--primary); color:#FFFFFF; display:flex; align-items:center; justify-content:center; font-size:1.8rem; margin:0 auto 14px;">
                    EA
                </div>
                <h3 style="font-size:1.2rem; color:#0A192F; margin-bottom:4px;">Emirhan Arslan</h3>
                <div style="color:var(--accent-hover); font-weight:700; font-size:0.88rem; margin-bottom:12px;">Kurucu Ortak &amp; Teknoloji Lideri</div>
                <p style="font-size:0.88rem; color:#64748B; line-height:1.6;">
                    Yazılım mimarisi, bulut altyapısı, yapay zeka entegrasyonu ve WCAG 2.1 AA standartlarında dijital erişilebilirlik sistemlerinin geliştirilmesine liderlik etmektedir.
                </p>
            </div>

            <div style="background:#F8FAFC; border-radius:12px; padding:24px; text-align:center; border:1px solid #E2E8F0;">
                <div style="width:70px; height:70px; border-radius:50%; background:var(--accent); color:var(--primary); display:flex; align-items:center; justify-content:center; font-size:1.8rem; margin:0 auto 14px;">
                    ZL
                </div>
                <h3 style="font-size:1.2rem; color:#0A192F; margin-bottom:4px;">Ziynet Lidya Akbal</h3>
                <div style="color:var(--accent-hover); font-weight:700; font-size:0.88rem; margin-bottom:12px;">Kurucu Ortak &amp; Sosyal İnovasyon Lideri</div>
                <p style="font-size:0.88rem; color:#64748B; line-height:1.6;">
                    Askıda ürün dayanışma ağı, ergoterapi danışma kurulu süreçleri, evrensel tasarım felsefesi ve kullanıcı deneyimi stratejilerini koordine etmektedir.
                </p>
            </div>
        </div>
    </div>

    <!-- Ziynet Lidya Akbal Sosyal İnovasyon Felsefesi -->
    <div style="background:linear-gradient(135deg, #0A192F 0%, #172A45 100%); color:#FFFFFF; border-radius:16px; padding:40px; text-align:center;">
        <span style="color:var(--accent); font-size:0.9rem; font-weight:800; letter-spacing:1px;">SOSYAL İNOVASYON FELSEFESİ</span>
        <blockquote style="font-size:1.35rem; font-weight:700; max-width:800px; margin:16px auto; line-height:1.6;">
            "Tasarım sadece estetik bir tercih değil, bir adalet meselesidir. Bir ürün herkes tarafından rahatça kullanılabiliyorsa o zaman gerçek bir inovasyondur."
        </blockquote>
        <div style="font-weight:800; color:var(--accent); font-size:1.05rem;">
            Ziynet Lidya Akbal
        </div>
        <div style="color:#CBD5E1; font-size:0.88rem;">
            HeroVibes Sosyal Girişimcilik Manifestosu
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
