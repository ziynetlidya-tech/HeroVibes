<?php
$page_title = "Klinik Ergoterapi İhtiyaç Testi | HeroVibes";
$active_page = "test";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section-padding">
    <div class="section-header">
        <span class="section-badge">KLİNİK ERGOTERAPİ SİHİRBAZI</span>
        <h1 class="section-title">Hangi Engelsiz Yaşam Ürünü Size Uygun?</h1>
        <p class="section-subtitle">
            Uzm. Ergoterapist Ziynet Lidya Akbal rehberliğinde geliştirilen 4 adımlı klinik ihtiyaç testi; yaşadığınız kısıtlılıkları ve ev içi ergonomi ihtiyaçlarınızı analiz ederek size en uygun kişisel bağımsız yaşam reçetesini belirler.
        </p>
    </div>

    <!-- Sihirbaz Ana Kutusu -->
    <div style="max-width:880px; margin:0 auto; background:#FFFFFF; border-radius:24px; border:1px solid #E2E8F0; padding:40px; box-shadow:var(--shadow-md);" id="wizard-container-box">
        
        <!-- 4 Adımlı İlerleme Çubuğu -->
        <div style="display:flex; justify-content:space-between; margin-bottom:32px; position:relative; gap:8px;" id="wizard-progress-bar">
            <div style="flex:1; text-align:center;">
                <div id="step-dot-1" class="wizard-dot active">1</div>
                <div class="wizard-dot-label">1. Destek Alanı</div>
            </div>
            <div style="flex:1; text-align:center;">
                <div id="step-dot-2" class="wizard-dot">2</div>
                <div class="wizard-dot-label">2. Günlük Zorluk</div>
            </div>
            <div style="flex:1; text-align:center;">
                <div id="step-dot-3" class="wizard-dot">3</div>
                <div class="wizard-dot-label">3. İhtiyaç Şiddeti</div>
            </div>
            <div style="flex:1; text-align:center;">
                <div id="step-dot-4" class="wizard-dot">4</div>
                <div class="wizard-dot-label">4. Kullanıcı Profili</div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 1. ADIM: TEMEL DESTEK ALANI (6 KAPSAMLI ALAN) -->
        <!-- ============================================================== -->
        <div id="wizard-step-1" class="wizard-step-pane">
            <h3 style="font-size:1.35rem; font-weight:800; color:#0A192F; margin-bottom:8px; text-align:center;">
                1. Temel Destek İhtiyacınız Hangi Yaşam Alanında?
            </h3>
            <p style="font-size:0.9rem; color:#64748B; text-align:center; margin-bottom:24px;">
                Lütfen sizin veya yakınınızın en çok desteğe ihtiyaç duyduğu öncelikli alanı seçiniz.
            </p>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:16px;">
                <button type="button" onclick="selectStep1('gorme')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">👁️</span>
                    <div>
                        <strong>Görme Desteği</strong>
                        <p>Az gören, sarı nokta, glokom, katarakt veya tam görme engeli</p>
                    </div>
                </button>
                <button type="button" onclick="selectStep1('isitme')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">🦻</span>
                    <div>
                        <strong>İşitme &amp; Çevresel İkaz</strong>
                        <p>İşitme kısıtı, çınlama, kapı zili, bebek ağlaması veya yangın alarmı</p>
                    </div>
                </button>
                <button type="button" onclick="selectStep1('titreme')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">🥣</span>
                    <div>
                        <strong>El Titremesi &amp; Motor Beceriler</strong>
                        <p>Parkinson, esansiyel tremor, yemek dökülmesi, tek el (felç/inme)</p>
                    </div>
                </button>
                <button type="button" onclick="selectStep1('artrit')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">🖐️</span>
                    <div>
                        <strong>Artrit &amp; Kavrama Güçlüğü</strong>
                        <p>Parmak eklem kireçlenmesi, romatizma, kavanoz açamama, karpal tünel</p>
                    </div>
                </button>
                <button type="button" onclick="selectStep1('denge')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">👵</span>
                    <div>
                        <strong>Denge &amp; Banyo Güvenliği</strong>
                        <p>İleri yaşta düşme riski, ıslak zemin, duşta oturamama, klozet kalkışı</p>
                    </div>
                </button>
                <button type="button" onclick="selectStep1('saglik')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">💊</span>
                    <div>
                        <strong>İlaç, Hafıza &amp; Nöroçeşitlilik</strong>
                        <p>Alzheimer, ilaç saati unutkanlığı, tansiyon takibi veya disleksi/DEHB</p>
                    </div>
                </button>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 2. ADIM: SPESİFİK GÜNLÜK YAŞAM ZORLUĞU (DİNAMİK) -->
        <!-- ============================================================== -->
        <div id="wizard-step-2" class="wizard-step-pane" style="display:none;">
            <h3 style="font-size:1.35rem; font-weight:800; color:#0A192F; margin-bottom:8px; text-align:center;">
                2. Günlük Rutinlerde En Çok Hangi Durum Zorluk Çıkarıyor?
            </h3>
            <p style="font-size:0.9rem; color:#64748B; text-align:center; margin-bottom:24px;">
                Seçtiğiniz alana göre en belirgin günlük yaşam kısıtlılığını işaretleyiniz.
            </p>

            <div id="step-2-options-container" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:16px;">
                <!-- Dinamik Javascript Tarafından Doldurulur -->
            </div>

            <div style="margin-top:28px; display:flex; justify-content:flex-start;">
                <button type="button" onclick="goToStep(1)" class="btn btn-outline-light" style="color:#0A192F; background:#F1F5F9; border-color:#CBD5E1; padding:10px 20px;">
                    ← 1. Adıma Dön
                </button>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 3. ADIM: İHTİYAÇ ŞİDDETİ VE YAŞAM ORTAMI -->
        <!-- ============================================================== -->
        <div id="wizard-step-3" class="wizard-step-pane" style="display:none;">
            <h3 style="font-size:1.35rem; font-weight:800; color:#0A192F; margin-bottom:8px; text-align:center;">
                3. Bu Zorluk Yaşamınızı Ne Derece Etkiliyor?
            </h3>
            <p style="font-size:0.9rem; color:#64748B; text-align:center; margin-bottom:24px;">
                Doğru ergoterapi çözümünü belirleyebilmemiz için durumun şiddetini seçiniz.
            </p>

            <div style="display:grid; grid-template-columns:1fr; gap:14px; max-width:650px; margin:0 auto;">
                <button type="button" onclick="selectStep3('hafif')" class="wizard-option-btn">
                    <span style="font-size:1.8rem;">🟢</span>
                    <div>
                        <strong>Hafif Seviye (Önleyici Destek)</strong>
                        <p>Kendi başıma yapabiliyorum ancak bazen zorlanıyorum, önlem amaçlı ergonomik çözüm arıyorum.</p>
                    </div>
                </button>
                <button type="button" onclick="selectStep3('orta')" class="wizard-option-btn">
                    <span style="font-size:1.8rem;">🟡</span>
                    <div>
                        <strong>Orta Seviye (Belirgin Zorluk)</strong>
                        <p>Günlük yaşam aktivitelerimde sık sık güçlük çekiyorum, ağrı veya yorgunluk oluşuyor.</p>
                    </div>
                </button>
                <button type="button" onclick="selectStep3('ileri')" class="wizard-option-btn">
                    <span style="font-size:1.8rem;">🔴</span>
                    <div>
                        <strong>İleri Seviye (Tam Bağımsızlık İhtiyacı)</strong>
                        <p>Çoğu zaman bir başkasının yardımına ihtiyaç duyuyorum, bağımsızlığımı geri kazanmak istiyorum.</p>
                    </div>
                </button>
            </div>

            <div style="margin-top:28px; display:flex; justify-content:flex-start;">
                <button type="button" onclick="goToStep(2)" class="btn btn-outline-light" style="color:#0A192F; background:#F1F5F9; border-color:#CBD5E1; padding:10px 20px;">
                    ← Önceki Adım
                </button>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 4. ADIM: HEDEF KULLANICI PROFİLİ -->
        <!-- ============================================================== -->
        <div id="wizard-step-4" class="wizard-step-pane" style="display:none;">
            <h3 style="font-size:1.35rem; font-weight:800; color:#0A192F; margin-bottom:8px; text-align:center;">
                4. Bu Çözüm Paketi Kimin İçin Temin Ediliyor?
            </h3>
            <p style="font-size:0.9rem; color:#64748B; text-align:center; margin-bottom:24px;">
                Reçete dilini ve önerilen ambalaj/kılavuz desteğini buna göre kişiselleştireceğiz.
            </p>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:16px;">
                <button type="button" onclick="finalizeWizard('bireysel')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">🧑</span>
                    <div>
                        <strong>Kendi Kullanımım İçin</strong>
                        <p>Kendi bağımsızlığımı güçlendirmek ve evde özgürce yaşamak istiyorum</p>
                    </div>
                </button>
                <button type="button" onclick="finalizeWizard('yasli')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">👵</span>
                    <div>
                        <strong>Aile Büyüğüm (Anne / Baba)</strong>
                        <p>Evde tek başına yaşayan veya bakım gören yaşlı bir büyüğüm için</p>
                    </div>
                </button>
                <button type="button" onclick="finalizeWizard('cocuk')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">🎒</span>
                    <div>
                        <strong>Öğrenci &amp; Çocuk İçin</strong>
                        <p>Eğitim, okul ve akademik odaklanma desteği için</p>
                    </div>
                </button>
                <button type="button" onclick="finalizeWizard('bagis')" class="wizard-option-btn">
                    <span style="font-size:2.2rem;">🤝</span>
                    <div>
                        <strong>Askıda Ürün / İhtiyaç Sahibi</strong>
                        <p>Sosyal dayanışma havuzu üzerinden ihtiyaç sahibi bir kardeşe hediye etmek istiyorum</p>
                    </div>
                </button>
            </div>

            <div style="margin-top:28px; display:flex; justify-content:flex-start;">
                <button type="button" onclick="goToStep(3)" class="btn btn-outline-light" style="color:#0A192F; background:#F1F5F9; border-color:#CBD5E1; padding:10px 20px;">
                    ← Önceki Adım
                </button>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 5. DETAYLI SONUÇ RAPORU (KLİNİK REÇETE VE TAVSİYELER) -->
        <!-- ============================================================== -->
        <div id="wizard-result" style="display:none;">
            <!-- Rapor Üst Başlık -->
            <div style="text-align:center; margin-bottom:28px;">
                <div style="width:70px; height:70px; border-radius:50%; background:#E0F9FA; border:2px solid #00C4CC; color:#0A192F; font-size:2.2rem; display:inline-flex; align-items:center; justify-content:center; margin-bottom:12px;">
                    🩺
                </div>
                <h2 style="font-size:1.8rem; font-weight:900; color:#0A192F; margin-bottom:6px;">
                    Kişisel Ergoterapi Değerlendirme Raporunuz Hazırlandı!
                </h2>
                <div style="font-size:0.9rem; color:#64748B;">
                    Rapor Kodu: <strong id="report-code" style="color:var(--accent-hover);">HV-TEST-942</strong> &bull; Tarih: <?= date('d.m.Y') ?>
                </div>
            </div>

            <!-- Uzman Ergoterapist Klinik Notu -->
            <div style="background:#F8FAFC; border:2px solid #00C4CC; border-radius:16px; padding:24px; margin-bottom:28px;">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                    <span style="font-size:1.5rem;">👩‍⚕️</span>
                    <div>
                        <strong style="color:#0A192F; font-size:1.05rem;">Uzm. Ergoterapist Ziynet Lidya Akbal'ın Klinik Analizi</strong>
                        <span style="display:block; font-size:0.8rem; color:#64748B;">HeroVibes Klinik Danışma Kurulu Başkanı</span>
                    </div>
                </div>
                <p id="result-doc-analysis" style="font-size:0.95rem; color:#1E293B; line-height:1.7; margin:0;">
                    <!-- Dinamik Analiz Metni -->
                </p>
            </div>

            <!-- Ev İçi Yaşam ve Ergonomi Tavsiyeleri -->
            <div style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:16px; padding:24px; margin-bottom:32px;">
                <h4 style="color:#1E40AF; font-size:1.1rem; font-weight:800; margin:0 0 12px; display:flex; align-items:center; gap:8px;">
                    <span>💡</span> Yaşam Alanınız İçin Altın Ergoterapi Tavsiyeleri:
                </h4>
                <ul id="result-tips-list" style="margin:0 0 0 20px; padding:0; line-height:1.7; font-size:0.92rem; color:#1E3A8A;">
                    <!-- Dinamik Tavsiyeler -->
                </ul>
            </div>

            <!-- Önerilen Kişisel Bağımsız Yaşam Paketi -->
            <div style="margin-bottom:32px;">
                <div style="display:flex; justify-content:space-between; align-items:baseline; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
                    <h3 style="font-size:1.25rem; font-weight:800; color:#0A192F; margin:0;">
                        📦 Size Özel Önerilen Ergoterapi Çözüm Paketi
                    </h3>
                    <div style="font-size:0.95rem; color:#64748B;">
                        Toplam Paket Değeri: <strong id="package-total-price" style="color:var(--accent-hover); font-size:1.3rem;">0,00 TL</strong>
                    </div>
                </div>

                <div id="result-products-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:20px;">
                    <!-- Dinamik Ürün Kartları -->
                </div>
            </div>

            <!-- Eylemler ve Özellikler Buton Barı -->
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:16px; padding:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <button type="button" onclick="addAllRecommendedToCart()" class="btn btn-accent" style="padding:12px 24px; font-size:1rem; font-weight:700;">
                        🛒 Tüm Paketi Sepete Ekle
                    </button>
                    <button type="button" onclick="askHeroAIAboutReport()" class="btn btn-outline-light" style="padding:12px 20px; font-size:0.92rem; color:#0A192F; border:2px solid #00C4CC; background:#FFFFFF;">
                        🤖 Bu Raporu HeroAI'a Sor
                    </button>
                </div>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <button type="button" onclick="window.print()" class="btn btn-outline-light" style="padding:10px 16px; font-size:0.88rem; color:#475569; background:#FFFFFF; border:1px solid #CBD5E1;">
                        🖨️ Raporu Yazdır / PDF
                    </button>
                    <button type="button" onclick="resetWizard()" class="btn btn-outline-light" style="padding:10px 16px; font-size:0.88rem; color:#475569; background:#FFFFFF; border:1px solid #CBD5E1;">
                        🔄 Testi Baştan Başlat
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
.wizard-dot {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #E2E8F0;
    color: #64748B;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 6px;
    transition: var(--transition);
    font-size: 0.95rem;
}
.wizard-dot.active {
    background: #00C4CC;
    color: #0A192F;
    box-shadow: 0 0 0 4px rgba(0, 196, 204, 0.25);
}
.wizard-dot-label {
    font-size: 0.82rem;
    font-weight: 700;
    color: #64748B;
}
@media print {
    body * {
        visibility: hidden;
    }
    #wizard-result, #wizard-result * {
        visibility: visible;
    }
    #wizard-result {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        display: block !important;
    }
}
</style>

<script>
let currentStep = 1;
let selectedArea = '';
let selectedDifficulty = '';
let selectedSeverity = '';
let selectedProfile = '';
let recommendedProducts = [];

// 2. Adım Seçenek Veritabanı (6 Kategori x 3-4 Senaryo)
const step2Database = {
    'gorme': [
        {
            key: 'sokak_baston',
            icon: '🦯',
            title: 'Sokakta Yürürken Baş ve Göğüs Hizası Engeller',
            desc: 'Yürürken ağaç dalları, sokak tabelaları ve çukurları algılayamama korkusu'
        },
        {
            key: 'mutfak_sivi',
            icon: '☕',
            title: 'Sıvı Doldururken Taşma ve Yanma Tehlikesi',
            desc: 'Sıcak çay veya su koyarken bardağı taşırıp yanma tehlikesi yaşama'
        },
        {
            key: 'okuma_buyutec',
            icon: '🔍',
            title: 'İlaç Prospektüsü ve Kitap Okuma Güçlüğü',
            desc: 'Az gören veya sarı nokta nedeniyle küçük yazıları ve faturaları okuyamama'
        },
        {
            key: 'renk_tanima',
            icon: '🎨',
            title: 'Renkleri ve Işık Tonlarını Ayırt Edememe',
            desc: 'Kıyafet kombini yaparken veya odadaki ışığın açık kaldığını anlamada güçlük'
        }
    ],
    'isitme': [
        {
            key: 'kapi_alarm',
            icon: '🔔',
            title: 'Kapı Zili ve Yangın / Duman Alarmını Duyamama',
            desc: 'Evde tek başınayken misafir geldiğinde veya acil durumda sesi fark edememe'
        },
        {
            key: 'yastik_uyku',
            icon: '⏰',
            title: 'Sabahları Alarm Sesine Uyanamama',
            desc: 'İşitme cihazı gece çıkarıldığında standart sesli alarmların işe yaramaması'
        },
        {
            key: 'kemik_iletisim',
            icon: '🎧',
            title: 'Kulak Kanalını Kapatmadan Güvenli İletişim',
            desc: 'Müzik veya telefon dinlerken sokaktaki korna seslerini kaybetmeme ihtiyacı'
        },
        {
            key: 'bebek_takip',
            icon: '👶',
            title: 'Bebek Ağlamasını veya Diğer Oda Seslerini Algılama',
            desc: 'Titreşimli ve ışıklı haptik alıcılarla bebeği veya bakıma muhtaç kişiyi izleme'
        }
    ],
    'titreme': [
        {
            key: 'kasik_dokulme',
            icon: '🥣',
            title: 'Yemek Yerken Çorba ve Sulu Gıdaların Dökülmesi',
            desc: 'Parkinson veya el titremesi nedeniyle bir başkasının yardımına ihtiyaç duyma'
        },
        {
            key: 'tek_el_mutfak',
            icon: '🔪',
            title: 'İnme / Felç Sonrası Tek Elle Mutfak Hazırlığı',
            desc: 'Tek elle sebze soyma, ekmek dilimleme ve yemek yapmada tezgaha sabitleme ihtiyacı'
        },
        {
            key: 'dugme_ilikleme',
            icon: '👔',
            title: 'Gömlek Düğmesi İlikleme ve Fermuar Çekme',
            desc: 'Parmak titremesi veya ince motor güçsüzlüğü yüzünden tek başına giyinememe'
        },
        {
            key: 'corap_ayakkabi',
            icon: '🧦',
            title: 'Eğilmeden Çorap ve Ayakkabı Giyme',
            desc: 'Denge bozulmadan ve kalça/bel omurgasına yük bindirmeden giyinme'
        }
    ],
    'artrit': [
        {
            key: 'kavanoz_kapak',
            icon: '🥫',
            title: 'Kavanoz ve Şişe Kapaklarını Çevirememe',
            desc: 'Parmak eklemlerinde güçsüzlük ve kireçlenme ağrısı nedeniyle kapak açamama'
        },
        {
            key: 'parmak_tutukluk',
            icon: '🧤',
            title: 'Sabah Tutukluğu ve Parmak Eklem Şişlikleri',
            desc: 'Romatoid artrit nedeniyle gün içinde el ve parmaklarda sızı ve ödem hissi'
        },
        {
            key: 'l_bicak',
            icon: '🥩',
            title: 'Bileği Bükmeden Dik Açıyla Ekmek/Sebze Kesme',
            desc: 'Standart bıçakların bilek eklemine baskı yapması sonucu kesim yapamama'
        },
        {
            key: 'karpal_bilek',
            icon: '💻',
            title: 'Bilgisayar Başında Bilek Uyuşması ve Tendinit',
            desc: 'Klavye ve fare kullanımında median sinir sıkışması ve parmak karıncalanması'
        }
    ],
    'denge': [
        {
            key: 'banyo_kayma',
            icon: '🚿',
            title: 'Banyoda ve Duşta Kayıp Düşme Tehlikesi',
            desc: 'Fayans zemin üzerinde ayakta dururken baş dönmesi ve kayma korkusu'
        },
        {
            key: 'klozet_kalkis',
            icon: '🚽',
            title: 'Klozetten Kalkarken Dizlerde Şiddetli Güçsüzlük',
            desc: 'Diz kireçlenmesi veya kalça protezi nedeniyle oturup kalkmada zorlanma'
        },
        {
            key: 'koridor_isik',
            icon: '💡',
            title: 'Gece Tuvalete Giderken Eşik ve Basamaklara Takılma',
            desc: 'Karanlıkta elektrik düğmesini aramadan otomatik aydınlatma ihtiyacı'
        },
        {
            key: 'uzanma_masa',
            icon: '🗄️',
            title: 'Yere Eğilmeden veya Raflara Uzanmadan Eşya Alma',
            desc: 'Yere dökülen eşyaları veya yüksekteki nesneleri 360 derece maşayla alma'
        }
    ],
    'saglik': [
        {
            key: 'ilac_unutma',
            icon: '⏰',
            title: 'İlaç Saatlerini Karıştırma veya Çift Doz Tehlikesi',
            desc: 'Alzheimer veya yaşlılıkta doğru ilacı doğru saatte sesli uyarıyla alma ihtiyacı'
        },
        {
            key: 'tansiyon_seker_sesli',
            icon: '🩺',
            title: 'Tansiyon ve Kan Şekerini Tek Başına Ölçememe',
            desc: 'Küçük ekranlı medikal cihazları okuyamayıp Türkçe sesli söylenmesini isteme'
        },
        {
            key: 'disleksi_odak',
            icon: '📖',
            title: 'Disleksi, Satır Kayması ve Dikkat Dağınıklığı',
            desc: 'Kitap okurken satırları kaybetme, odaklanamama ve el yazısında çabuk yorulma'
        },
        {
            key: 'ilac_bolme_ezme',
            icon: '💊',
            title: 'Büyük Hapları Bölme ve Toz Haline Getirme',
            desc: 'Yutma güçlüğü çeken hastalar için hapı elle kırmadan güvenle ezme'
        }
    ]
};

function selectStep1(area) {
    selectedArea = area;
    const container = document.getElementById('step-2-options-container');
    const options = step2Database[area] || [];

    let html = '';
    options.forEach(opt => {
        html += `
            <button type="button" onclick="selectStep2('${opt.key}')" class="wizard-option-btn">
                <span style="font-size:2.2rem;">${opt.icon}</span>
                <div>
                    <strong>${opt.title}</strong>
                    <p>${opt.desc}</p>
                </div>
            </button>
        `;
    });

    container.innerHTML = html;
    goToStep(2);
}

function selectStep2(difficulty) {
    selectedDifficulty = difficulty;
    goToStep(3);
}

function selectStep3(severity) {
    selectedSeverity = severity;
    goToStep(4);
}

function goToStep(step) {
    currentStep = step;
    for (let i = 1; i <= 4; i++) {
        const pane = document.getElementById('wizard-step-' + i);
        if (pane) pane.style.display = i === step ? 'block' : 'none';
        
        const dot = document.getElementById('step-dot-' + i);
        if (dot) {
            if (i <= step) dot.classList.add('active');
            else dot.classList.remove('active');
        }
    }
    const resBox = document.getElementById('wizard-result');
    if (resBox) resBox.style.display = 'none';

    window.scrollTo({ top: document.getElementById('wizard-container-box').offsetTop - 60, behavior: 'smooth' });
}

function finalizeWizard(profile) {
    selectedProfile = profile;
    document.getElementById('wizard-step-4').style.display = 'none';
    const resultBox = document.getElementById('wizard-result');
    resultBox.style.display = 'block';

    const randCode = 'HV-TEST-' + Math.floor(100 + Math.random() * 900);
    document.getElementById('report-code').innerText = randCode;

    // Ergoterapi Reçete ve Ürün Eşleştirme Motoru
    let analysis = '';
    let tips = [];
    let prods = [];

    if (selectedArea === 'titreme' || selectedDifficulty.includes('kasik')) {
        analysis = "Yapılan ergoterapi analizi doğrultusunda; el titremesi (tremor) ve Parkinson gibi nörolojik durumlarda en kritik hedef, dökülme kaygısını ortadan kaldırarak beslenme bağımsızlığını yeniden inşa etmektir. Jiroskopik mikro-dengeleme motoru ve ağırlıklı kaydırmaz mutfak gereçleri titreme genliğini %85 sönümler.";
        tips = [
            "Yemek yerken ön kolunuzu geniş bir masaya dayayarak gövdenizden mekanik destek alın.",
            "Hafif plastik eşyalar yerine silikon vakum tabanlı ağır seramik tabaklar tercih edin.",
            "Giyinirken küçük düğmeler yerine manyetik çıtçıtlar veya tek elle çalışan ilikleme çubukları kullanın.",
            "Yürüme anında donmaları (freezing) aşmak için koridor zeminine kontrast renkli yön bantları yapıştırın."
        ];
        prods = [
            { id: 21, title: 'Parkinson ve El Titremesini Dengeleyen Aktif Haptik Kaşık', price: 1680.00, img: 'assets/images/catal-kasik-seti.jpg', cat: 'Ortopedik Destek' },
            { id: 20, title: 'Kolay Tutuşlu ve Kaydırmaz Tabanlı Çatal-Kaşık Seti', price: 220.00, img: 'assets/images/catal-kasik-seti.jpg', cat: 'Günlük Yaşam' },
            { id: 30, title: 'Güçlendirilmiş Silikon Vakum Tabanlı Derin Yemek Tabağı', price: 135.00, img: 'assets/images/ergonomik-mutfak-seti.jpg', cat: 'Günlük Yaşam' },
            { id: 31, title: 'Çift Kulplu ve Dökülme Önleyici Açılı İçecek Kupası', price: 120.00, img: 'assets/images/hero-banner.jpg', cat: 'Günlük Yaşam' }
        ];
    } else if (selectedArea === 'artrit' || selectedDifficulty.includes('kavanoz') || selectedDifficulty.includes('parmak')) {
        analysis = "Eklem kireçlenmesi (osteoartrit) ve romatizmada parmak uçlarıyla aşırı güç uygulamak eklem deformasyonunu hızlandırır. Ergoterapide 'Eklem Koruma İlkeleri' geçerlidir: Kaldıraç kuvvetinden faydalanan tırtıl açacaklar ve dik açılı L tipi bıçaklar parmak eklemlerine binen yükü 4 kat azaltır.";
        tips = [
            "Kavanoz veya şişe açarken parmak uçlarını değil, avuç içi ve kaldıraçlı tırtıl açacakları kullanın.",
            "Bileğinizi bükmeden kesim yapan dik açılı L saplı bıçaklar tercih edin.",
            "Açık parmaklı kompresyon eldivenleri kan dolaşımını hızlandırıp eklem ısısını koruyarak şişliği dindirir.",
            "Mutfak tezgahında kaydırmaz silikon mat kullanarak tek elle bile tabak/kavanoz sabitleyin."
        ];
        prods = [
            { id: 25, title: 'Eklem ve Artrit Ağrıları İçin Açık Parmaklı Kompresyon Eldiveni', price: 160.00, img: 'assets/images/tirtil-acacak.jpg', cat: 'Ortopedik Destek' },
            { id: 29, title: 'Ergonomik Tırtıl Kavanoz ve Şişe Açacağı', price: 195.00, img: 'assets/images/tirtil-acacak.jpg', cat: 'Günlük Yaşam' },
            { id: 32, title: 'L Tipi Açılı Ergonomik Saplı Paslanmaz Çelik Mutfak Bıçağı', price: 240.00, img: 'assets/images/ergonomik-mutfak-seti.jpg', cat: 'Günlük Yaşam' },
            { id: 35, title: 'Kesilebilir Yüksek Tutunmalı Çok Amaçlı Kaydırmaz Rulo Mat', price: 95.00, img: 'assets/images/hero-banner.jpg', cat: 'Günlük Yaşam' }
        ];
    } else if (selectedArea === 'gorme') {
        analysis = "Görme kısıtlılığında temel ergoterapi ilkesi; eksik olan görsel algıyı işitsel ve dokunsal (Braille & haptik titreşim) uyarıcılarla ikame etmektir. 2 metre ultrasonik akıllı baston ve sesli sıvı sensörü kentte ve evde %100 güvenlik sağlar.";
        tips = [
            "Sıcak çay ve su doldururken bardağın kenarına sıvı seviye sensörü takarak taşma yanıklarını önleyin.",
            "Ultrasonik akıllı baston sadece yerdeki çukurları değil, göğüs ve baş hizasındaki tabelaları da haber verir.",
            "İlaç kutularınızı ve tansiyon ölçüm aletlerinizi Türkçe sesli konuşan cihazlardan seçin.",
            "Mutfakta açık renkli tabaklar altına koyu renk Amerikan servis sererek kontrast sınırları güçlendirin."
        ];
        prods = [
            { id: 1, title: 'Titreşimli ve Sesli İkazlı Akıllı Baston', price: 1450.00, img: 'assets/images/akilli-baston.jpg', cat: 'Görme Desteği' },
            { id: 5, title: 'Sıvı Seviye Belirleyici Sesli ve Titreşimli Bardak Sensörü', price: 185.00, img: 'assets/images/ergonomik-mutfak-seti.jpg', cat: 'Görme Desteği' },
            { id: 2, title: 'Braille Alfabeli ve Sesli Hatırlatıcılı Akıllı İlaç Kutusu', price: 650.00, img: 'assets/images/akilli-ilac-kutusu.jpg', cat: 'Sağlık & Yaşam' },
            { id: 8, title: 'Yüksek Kontrastlı LED Aydınlatmalı Elektronik Büyüteç', price: 780.00, img: 'assets/images/hero-banner.jpg', cat: 'Görme Desteği' }
        ];
    } else if (selectedArea === 'isitme') {
        analysis = "İşitme kısıtlılığında ev içi güvenlik; ses yerine stroboskopik LED parlak flaşörler ve vücuda temas eden haptik titreşimle sağlanır. Kemik iletimi teknolojisi ise kulak zarını bypass ederek sesleri berrak iletir.";
        tips = [
            "Evin her odasına ses yerine parlak LED flaşör ve titreşim yayan çoklu kapı zilleri kurun.",
            "Uyanmak için kulak zarına yük bindiren yüksek sesler yerine yastık altı titreşimli alarmlar kullanın.",
            "Sokakta yürürken korna ve çevre seslerinden kopmamak için Kemik İletimli Kulaklıkları tercih edin.",
            "Bebek ağlaması veya yangın güvenliğinde mutlaka haptik uyarıcı sensörler kullanın."
        ];
        prods = [
            { id: 11, title: 'Flaşörlü ve Titreşimli Akıllı Kapı Zili & Alarm Kiti', price: 890.00, img: 'assets/images/isitme-alarm-kiti.jpg', cat: 'İşitme Desteği' },
            { id: 12, title: 'Yastık Altı Titreşimli ve Flaşörlü Dijital Çalar Saat', price: 460.00, img: 'assets/images/isitme-alarm-kiti.jpg', cat: 'İşitme Desteği' },
            { id: 14, title: 'Kemik İletimli (Bone Conduction) Kablosuz Bluetooth Kulaklık', price: 1150.00, img: 'assets/images/kemik-iletimli-kulaklik.jpg', cat: 'İşitme Desteği' },
            { id: 15, title: 'Yüksek Parlaklıkta Strobe LED Görsel Duman ve Yangın Alarmı', price: 580.00, img: 'assets/images/hero-banner.jpg', cat: 'İşitme Desteği' }
        ];
    } else if (selectedArea === 'denge') {
        analysis = "İleri yaşta ev içi düşmelerin %70'i banyoda gerçekleşir. Islak zemin vantuz paspasları, banyo sandalyesi ve çift kolçaklı klozet yükselticiler kalça kırığı ve kaza riskini neredeyse sıfıra indirir.";
        tips = [
            "Duş alırken ayakta durmak yerine kaydırmaz ayaklı banyo sandalyesinde oturarak yıkanın.",
            "Klozet kenarına kolçaklı klozet yükseltici takarak diz eklemlerine binen yükü %60 azaltın.",
            "Banyo ve küvet zeminine yüzlerce vantuzlu antibakteriyel paspas yerleştirin.",
            "Gece yataktan kalkıldığında otomatik yanan şarjlı manyetik sensörlü koridor LED'leri kullanın."
        ];
        prods = [
            { id: 39, title: 'Kelebekli ve Kaydırmaz Emniyet Tutunma Barı', price: 340.00, img: 'assets/images/tutunma-bari.jpg', cat: 'Ev & Güvenlik' },
            { id: 40, title: 'Yüzlerce Güçlü Vantuzlu Antibakteriyel Küvet ve Duş Paspası', price: 175.00, img: 'assets/images/tutunma-bari.jpg', cat: 'Ev & Güvenlik' },
            { id: 41, title: 'Kaydırmaz Ayaklı ve Tahliye Delikli Alüminyum Banyo Sandalyesi', price: 620.00, img: 'assets/images/hero-banner.jpg', cat: 'Ev & Güvenlik' },
            { id: 45, title: 'Çift Destek Kolçaklı ve Güvenlik Kilitli Klozet Yükseltici', price: 540.00, img: 'assets/images/hero-banner.jpg', cat: 'Ev & Güvenlik' }
        ];
    } else {
        analysis = "Düzenli ilaç takibi ve vital bulguların izlenmesi bağımsız yaşamın en temel direğidir. Türkçe sesli konuşan medikal aletler ve Braille kabartmalı kilitli ilaç kutuları yanlış doz alma veya unutma riskini tamamen sonlandırır.";
        tips = [
            "İlaç saatlerinde Türkçe sesli hatırlatma yapan ve bölmesi yanan akıllı ilaç kutusu kullanın.",
            "Tansiyon ve kan şekerini ekrana bakmadan sesli okuyan akıllı medikal cihazlarla takip edin.",
            "Hapları elle kırmak yerine paslanmaz çelik bıçaklı ve ezme hazneli medikal kutulardan yararlanın.",
            "Disleksi ve dikkat dağınıklığında satır atlamayı önleyen renkli pencereli okuma şeritleri kullanın."
        ];
        prods = [
            { id: 2, title: 'Braille Alfabeli ve Sesli Hatırlatıcılı Akıllı İlaç Kutusu', price: 650.00, img: 'assets/images/akilli-ilac-kutusu.jpg', cat: 'Sağlık & Yaşam' },
            { id: 3, title: 'Braille Kabartmalı ve Türkçe Konuşan Akıllı Tansiyon Aleti', price: 520.00, img: 'assets/images/sesli-tansiyon-aleti.jpg', cat: 'Sağlık & Yaşam' },
            { id: 48, title: "İlaç Bölücü, Ezici ve Saklama Bölmeli 3'ü 1 Arada Medikal Kutu", price: 95.00, img: 'assets/images/hero-banner.jpg', cat: 'Sağlık & Yaşam' },
            { id: 55, title: 'Disleksi ve Odaklanma Güçlüğü İçin Renkli Pencereli Okuma Şeritleri', price: 140.00, img: 'assets/images/hero-banner.jpg', cat: 'Çocuk & Duyusal' }
        ];
    }

    // Bilgileri DOM'a yaz
    document.getElementById('result-doc-analysis').innerText = analysis;

    let tipsHtml = '';
    tips.forEach(t => { tipsHtml += `<li style="margin-bottom:6px;">${t}</li>`; });
    document.getElementById('result-tips-list').innerHTML = tipsHtml;

    recommendedProducts = prods;
    let total = 0;
    let prodsHtml = '';

    prods.forEach(p => {
        total += p.price;
        prodsHtml += `
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:18px; text-align:center; display:flex; flex-direction:column; justify-content:space-between; box-shadow:var(--shadow-sm);">
                <div>
                    <span style="font-size:0.75rem; background:#E0F9FA; color:#0A192F; font-weight:800; padding:2px 8px; border-radius:4px; display:inline-block; margin-bottom:8px;">✓ Ergoterapi Onaylı</span>
                    <img src="${p.img}" alt="${p.title}" style="width:100%; height:130px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
                    <span style="font-size:0.75rem; color:#64748B; display:block; margin-bottom:4px;">${p.cat}</span>
                    <h5 style="font-size:0.95rem; font-weight:800; color:#0A192F; margin:0 0 8px; min-height:42px; line-height:1.4;">${p.title}</h5>
                </div>
                <div>
                    <strong style="color:var(--primary); font-size:1.15rem; display:block; margin:6px 0 10px;">${p.price.toFixed(2)} TL</strong>
                    <button type="button" onclick="addToCart(${p.id}, '${p.title.replace(/'/g, "\\'")}', ${p.price}, '${p.img}')" class="btn btn-accent" style="width:100%; font-size:0.85rem; padding:8px 12px; justify-content:center;">
                        + Sepete Ekle
                    </button>
                </div>
            </div>
        `;
    });

    document.getElementById('result-products-grid').innerHTML = prodsHtml;
    document.getElementById('package-total-price').innerText = total.toFixed(2) + ' TL';

    window.scrollTo({ top: document.getElementById('wizard-container-box').offsetTop - 40, behavior: 'smooth' });
}

function addAllRecommendedToCart() {
    if (!recommendedProducts || recommendedProducts.length === 0) return;
    recommendedProducts.forEach(p => {
        addToCart(p.id, p.title, p.price, p.img);
    });
    showToast('Önerilen tüm paket ürünleri (' + recommendedProducts.length + ' ürün) başarıyla sepetinize eklendi!', 'success');
}

function askHeroAIAboutReport() {
    toggleHeroAI();
    const input = document.getElementById('ai-user-input');
    if (input) {
        input.value = "Ergoterapi testini çözdüm (" + selectedArea + "). Raporumdaki tavsiyeler ve ürünler hakkında bana daha detaylı bilgi verir misin?";
        sendAIMessage();
    }
}

function resetWizard() {
    selectedArea = '';
    selectedDifficulty = '';
    selectedSeverity = '';
    selectedProfile = '';
    recommendedProducts = [];
    goToStep(1);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
