<?php
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'reply' => 'Geçersiz istek yöntemi.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Veritabanı ve ürün kataloğu bağlantısı (varsa)
$db_file = __DIR__ . '/../config/db.php';
if (file_exists($db_file)) {
    require_once $db_file;
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
$message = trim($payload['message'] ?? ($_POST['message'] ?? ''));

if ($message === '') {
    echo json_encode([
        'success' => true,
        'type' => 'info',
        'reply' => 'Lütfen merak ettiğiniz ergoterapi konusunu, günlük yaşam zorluğunu veya ürün adını yazın. Size hemen yardımcı olayım.',
        'products' => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function tr_lower($str) {
    $map = ['İ' => 'i', 'I' => 'ı', 'Ğ' => 'ğ', 'Ü' => 'ü', 'Ş' => 'ş', 'Ö' => 'ö', 'Ç' => 'ç'];
    return mb_strtolower(strtr($str, $map), 'UTF-8');
}

function normalize_tr($str) {
    $s = tr_lower($str);
    return strtr($s, ['ğ' => 'g', 'ü' => 'u', 'ş' => 's', 'ı' => 'i', 'ö' => 'o', 'ç' => 'c']);
}

function format_tl($price) {
    return number_format((float)$price, 2, ',', '.') . ' TL';
}

function contains_any($haystack, array $needles) {
    foreach ($needles as $n) {
        if (strpos($haystack, $n) !== false) {
            return true;
        }
    }
    return false;
}

$norm = normalize_tr($message);

// =========================================================================
// 1. KRİTİK GÜVENLİK: ACİL TIBBİ DURUM VE İLAÇ / TEŞHİS TALEBİ KONTROLÜ
// =========================================================================
$emergency_keywords = [
    'gogsum', 'gogus agr', 'kalp kriz', 'nefes alamiyorum', 'nefes darl', 'boguluyorum',
    'bayil', 'bilinc kayb', 'siddetli kanama', 'felc gecir', 'inme gecir', 'intihar',
    'kendime zarar', 'zehirlen', 'havale', 'nobet gecir'
];

$medical_rx_keywords = [
    'hangi ilac', 'ilac icmeliyim', 'ilac oner', 'recete', 'doz artir', 'antibiyotik',
    'agri kesici ic', 'teshis koy', 'tani koy', 'tansiyon ilaci', 'seker ilaci', 'kan sulandirici'
];

if (contains_any($norm, $emergency_keywords)) {
    echo json_encode([
        'success' => true,
        'type' => 'emergency',
        'reply' => "⚠️ ACİL SAĞLIK UYARISI: Tarif ettiğiniz belirtiler acil tıbbi müdahale gerektirebilir. Lütfen vakit kaybetmeden **112 Acil Çağrı Merkezi**'ni arayın veya en yakın acil servise başvurun.\n\nHeroAI bir doktor değildir; tıbbi teşhis koyamaz veya ilaç öneremez. Sağlığınız her şeyden önemlidir.",
        'products' => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (contains_any($norm, $medical_rx_keywords)) {
    echo json_encode([
        'success' => true,
        'type' => 'medical_disclaimer',
        'reply' => "🩺 Tıbbi Bilgilendirme: HeroAI bir doktor veya eczacı değildir; ilaç önerisi, doz ayarlaması ya da tıbbi teşhis yapamaz. İlaç kullanımı veya ağrınız için lütfen hekiminize ya da eczacınıza danışın; şikayetiniz şiddetliyse **112**'yi arayın.\n\nİsterseniz ilaç saatlerinizi düzenli takip etmenize yardımcı olan Braille ve sesli hatırlatıcılı ilaç kutularımız hakkında bilgi verebilirim.",
        'products' => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// =========================================================================
// 2. KATALOĞU YÜKLE (DB'den veya yedek listeden)
// =========================================================================
$catalog = [];
if (function_exists('get_tum_urunler')) {
    $catalog = get_tum_urunler();
}
if (empty($catalog)) {
    $catalog = [
        ['id' => 1, 'slug' => 'akilli-baston', 'baslik' => 'Titreşimli ve Sesli İkazlı Akıllı Baston', 'kategori' => 'Görme Desteği', 'fiyat' => 1450.00, 'resim' => 'assets/images/akilli-baston.jpg', 'ozet' => '2 metreye kadar baş ve göğüs hizası engelleri ultrasonik sensörle algılayıp titreşim ve sesle uyarır.'],
        ['id' => 2, 'slug' => 'akilli-ilac-kutusu', 'baslik' => 'Braille Alfabeli ve Sesli Hatırlatıcılı Akıllı İlaç Kutusu', 'kategori' => 'Sağlık & Yaşam', 'fiyat' => 650.00, 'resim' => 'assets/images/akilli-ilac-kutusu.jpg', 'ozet' => 'Türkçe sesli alarm, ışıklı bölme ve Braille kabartma ile ilaç unutma ve çift doz riskini önler.'],
        ['id' => 3, 'slug' => 'sesli-tansiyon-aleti', 'baslik' => 'Braille Kabartmalı ve Türkçe Konuşan Akıllı Tansiyon Aleti', 'kategori' => 'Sağlık & Yaşam', 'fiyat' => 520.00, 'resim' => 'assets/images/sesli-tansiyon-aleti.jpg', 'ozet' => 'Ölçüm sonuçlarını yüksek ve net Türkçe sesle okuyan medikal tansiyon ölçüm cihazı.'],
        ['id' => 5, 'slug' => 'sivi-seviye-sensoru', 'baslik' => 'Sıvı Seviye Belirleyici Sesli ve Titreşimli Bardak Sensörü', 'kategori' => 'Görme Desteği', 'fiyat' => 185.00, 'resim' => 'assets/images/ergonomik-mutfak-seti.jpg', 'ozet' => 'Sıcak çay veya su doldururken taşmayı ve yanmayı önleyen sesli-titreşimli seviye sensörü.'],
        ['id' => 11, 'slug' => 'akilli-kapi-zili', 'baslik' => 'Flaşörlü ve Titreşimli Akıllı Kapı Zili & Alarm Kiti', 'kategori' => 'İşitme Desteği', 'fiyat' => 890.00, 'resim' => 'assets/images/isitme-alarm-kiti.jpg', 'ozet' => 'İşitme kısıtlılığı olan bireyler için parlak LED flaşörlü ve titreşimli ev içi ikaz sistemi.'],
        ['id' => 14, 'slug' => 'kemik-iletimli-kulaklik', 'baslik' => 'Kemik İletimli (Bone Conduction) Kablosuz Kulaklık', 'kategori' => 'İşitme Desteği', 'fiyat' => 1150.00, 'resim' => 'assets/images/kemik-iletimli-kulaklik.jpg', 'ozet' => 'Kulak kanalını kapatmadan elmacık kemiği üzerinden net ses iletimi sağlar.'],
        ['id' => 20, 'slug' => 'kaydirmaz-catal-kasik', 'baslik' => 'Kolay Tutuşlu ve Kaydırmaz Tabanlı Çatal-Kaşık Seti', 'kategori' => 'Günlük Yaşam', 'fiyat' => 220.00, 'resim' => 'assets/images/catal-kasik-seti.jpg', 'ozet' => 'Kalınlaştırılmış ergonomik sapıyla kavrama güçlüğü ve tremor durumlarında rahat kullanım sunar.'],
        ['id' => 21, 'slug' => 'parkinson-haptik-kasik', 'baslik' => 'Parkinson ve El Titremesini Dengeleyen Aktif Haptik Kaşık', 'kategori' => 'Ortopedik Destek', 'fiyat' => 1680.00, 'resim' => 'assets/images/catal-kasik-seti.jpg', 'ozet' => 'Jiroskopik dengeleme motoru ile el titremesini %85 oranında sönümleyerek yemek dökülmesini önler.'],
        ['id' => 25, 'slug' => 'artrit-kompresyon-eldiveni', 'baslik' => 'Eklem ve Artrit Ağrıları İçin Açık Parmaklı Kompresyon Eldiveni', 'kategori' => 'Ortopedik Destek', 'fiyat' => 160.00, 'resim' => 'assets/images/tirtil-acacak.jpg', 'ozet' => 'Sabah tutukluğu ve parmak şişliklerini hafifleten, gün boyu nefes alan destek eldiveni.'],
        ['id' => 29, 'slug' => 'tirtil-kavanoz-acacagi', 'baslik' => 'Ergonomik Tırtıl Kavanoz ve Şişe Açacağı', 'kategori' => 'Günlük Yaşam', 'fiyat' => 195.00, 'resim' => 'assets/images/tirtil-acacak.jpg', 'ozet' => 'Parmak eklemlerini zorlamadan kaldıraç kuvvetiyle kavanoz ve şişe kapağı açar.'],
        ['id' => 39, 'slug' => 'emniyet-tutunma-bari', 'baslik' => 'Kelebekli ve Kaydırmaz Emniyet Tutunma Barı', 'kategori' => 'Ev & Güvenlik', 'fiyat' => 340.00, 'resim' => 'assets/images/tutunma-bari.jpg', 'ozet' => 'Banyo ve ıslak zeminlerde düşme riskini azaltan yüksek tutunmalı emniyet tutunma barı.'],
        ['id' => 55, 'slug' => 'disleksi-okuma-seritleri', 'baslik' => 'Disleksi ve Odaklanma Güçlüğü İçin Renkli Pencereli Okuma Şeritleri', 'kategori' => 'Çocuk & Duyusal', 'fiyat' => 140.00, 'resim' => 'assets/images/hero-banner.jpg', 'ozet' => 'Satır kaymasını önleyerek okuma akıcılığını ve odaklanmayı destekler.']
    ];
}

// =========================================================================
// 3. SELAMLAŞMA
// =========================================================================
$greetings = ['merhaba', 'selam', 'gunaydin', 'iyi aksamlar', 'iyi gunler', 'naber', 'nasilsin', 'hello', 'hi'];
if (mb_strlen($norm, 'UTF-8') <= 25 && contains_any($norm, $greetings)) {
    echo json_encode([
        'success' => true,
        'type' => 'greeting',
        'reply' => "Merhaba! Ben **HeroAI**, HeroVibes Engelsiz Yaşam ve Ergoterapi Danışmanınızım.\n\nSize şu konularda yardımcı olabilirim:\n• **Günlük yaşam & ergoterapi tavsiyeleri** (Parkinson, tremor, artrit, görme/işitme desteği, banyo güvenliği, disleksi)\n• **Ürün özellikleri ve güncel fiyat bilgisi** (Örn: \"Akıllı baston fiyatı ne kadar?\")\n• **Askıda Ürün dayanışma modeli ve işaret dili randevusu**\n\nNasıl yardımcı olabilirim?",
        'products' => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// =========================================================================
// 4. KAPSAM DIŞI (OUT-OF-SCOPE) SORU FİLTRESİ
// =========================================================================
$off_topic_keywords = [
    'tarif', 'kek', 'makarna', 'corba tarif', 'pilav', 'yemek tarif', 'kurabiye', 'borek',
    'hava durum', 'mac sonucu', 'futbol', 'galatasaray', 'fenerbahce', 'besiktas',
    'dolar kac', 'euro kac', 'altin fiyat', 'borsa', 'kripto', 'bitcoin',
    'film oner', 'dizi oner', 'sarki', 'siir yaz', 'fikra', 'espri', 'burc',
    'siyaset', 'secim', 'kod yaz', 'python', 'matematik odev'
];

$domain_keywords = [
    'ergoterapi', 'herovibes', 'baston', 'ilac', 'parkinson', 'alzheimer', 'tremor', 'titreme',
    'artrit', 'romatizma', 'kireclenme', 'gorme', 'braille', 'isitme', 'flasor', 'kulaklik',
    'banyo', 'dus', 'klozet', 'tutunma', 'kaydirmaz', 'paspas', 'denge', 'dusme',
    'kasik', 'catal', 'tabak', 'kupa', 'kavanoz', 'acacak', 'bicak', 'tek el', 'felc', 'inme',
    'tansiyon', 'seker', 'disleksi', 'dehb', 'odak', 'askida', 'bagis', 'isaret dili',
    'randevu', 'kargo', 'garanti', 'iade', 'fiyat', 'urun', 'katalog', 'sepet', 'iletisim', 'destek', 'engelli', 'yasli', 'ergonomi', 'buyutec', 'sensor'
];

$is_in_domain = contains_any($norm, $domain_keywords);

if (contains_any($norm, $off_topic_keywords) && !$is_in_domain) {
    echo json_encode([
        'success' => true,
        'type' => 'out_of_scope',
        'reply' => "Bu konu uzmanlık alanımın dışında kalıyor. Ben yalnızca **HeroVibes Engelsiz Yaşam Platformu** kapsamındaki ergoterapi tavsiyeleri, yardımcı teknolojiler, ürün fiyatları, Askıda Ürün modeli ve erişilebilir destek hizmetleri hakkında yardımcı olabiliyorum.\n\nÖrneğin *\"Parkinson için hangi ürünleri önerirsiniz?\"*, *\"Akıllı baston ne kadar?\"* veya *\"Banyoda düşmeyi önlemek için ne yapabilirim?\"* diye sorabilirsiniz.",
        'products' => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// =========================================================================
// 5. DOĞRUDAN ÜRÜN VE FİYAT SORGUSU (Örn: "Akıllı baston fiyatı ne kadar?")
// =========================================================================
$is_price_query = contains_any($norm, ['fiyat', 'ne kadar', 'kac tl', 'kac lira', 'ucret', 'tutar']);
$matched_products = [];

// Kataloğu kullanıcı mesajındaki anlamlı kelimelerle skorla
$stop_words = ['icin', 'nedir', 'nasil', 'hangi', 'urun', 'urunler', 'oner', 'onerir', 'misin', 'misiniz', 'fiyat', 'fiyati', 'kadar', 'lira', 'var', 'mi', 'mu', 'bir', 've', 'ile', 'bana', 'hakkinda', 'bilgi', 'ver', 'istiyorum', 'ne'];
$words = array_values(array_filter(preg_split('/[^a-z0-9]+/', $norm), function ($w) use ($stop_words) {
    return strlen($w) >= 3 && !in_array($w, $stop_words, true);
}));

foreach ($catalog as $item) {
    $hay = normalize_tr(($item['baslik'] ?? '') . ' ' . ($item['kategori'] ?? '') . ' ' . ($item['ozet'] ?? ''));
    $score = 0;
    foreach ($words as $w) {
        if (strpos($hay, $w) !== false) {
            $score += (strpos(normalize_tr($item['baslik'] ?? ''), $w) !== false) ? 3 : 1;
        }
    }
    if ($score > 0) {
        $item['_score'] = $score;
        $matched_products[] = $item;
    }
}

usort($matched_products, function ($a, $b) {
    return $b['_score'] <=> $a['_score'];
});

if ($is_price_query && !empty($matched_products)) {
    $top = $matched_products[0];
    $reply = "**{$top['baslik']}** ürünümüzün güncel fiyatı **" . format_tl($top['fiyat']) . "**'dir.\n\n" .
             "📌 **Kısa Bilgi:** {$top['ozet']}\n" .
             "🛡️ Tüm ürünlerimiz ergoterapi onaylıdır, 2 yıl garantilidir ve Braille etiketli kolay açılır ambalajla gönderilir.";

    $cards = array_slice($matched_products, 0, 3);
    echo json_encode([
        'success' => true,
        'type' => 'price_answer',
        'reply' => $reply,
        'products' => array_map(function ($p) {
            return [
                'id' => (int)$p['id'],
                'slug' => $p['slug'] ?? '',
                'baslik' => $p['baslik'],
                'kategori' => $p['kategori'],
                'fiyat' => (float)$p['fiyat'],
                'fiyat_formatli' => format_tl($p['fiyat']),
                'resim' => $p['resim'] ?? 'assets/images/hero-banner.jpg'
            ];
        }, $cards)
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// =========================================================================
// 6. KLİNİK ERGOTERAPİ & PLATFORM KONULARI
// =========================================================================
$reply = '';
$recommended = [];

if (contains_any($norm, ['parkinson', 'tremor', 'titreme', 'dokulme', 'felc', 'inme', 'tek el'])) {
    $reply = "🩺 **El Titremesi, Parkinson & Motor Destek Önerileri:**\n• Yemek yerken ön kolunuzu masaya dayayarak mekanik stabilite sağlayın.\n• Jiroskopik dengelemeli aktif haptik kaşık ve ağır/kaydırmaz vakumlu tabaklar dökülmeyi büyük ölçüde azaltır.\n• İnce motor gerektiren giyinme rutinlerinde manyetik veya kolay tutuşlu yardımcılar tercih edin.";
    $recommended = array_values(array_filter($catalog, fn($p) => contains_any(normalize_tr($p['baslik'] . ' ' . $p['kategori']), ['parkinson', 'titreme', 'catal', 'kasik', 'tabak', 'kupa', 'ortopedik'])));
} elseif (contains_any($norm, ['artrit', 'romatizma', 'kireclenme', 'kavanoz', 'eklem', 'kavrama', 'karpal'])) {
    $reply = "🩺 **Artrit & Eklem Koruma İlkeleri:**\n• Parmak uçlarına doğrudan yük bindirmek yerine kaldıraç destekli tırtıl kavanoz açacakları ve L tipi açılı bıçaklar kullanın.\n• Sabah tutukluğu ve şişliklerde açık parmaklı kompresyon eldivenleri dolaşımı ve eklem ısısını destekler.";
    $recommended = array_values(array_filter($catalog, fn($p) => contains_any(normalize_tr($p['baslik'] . ' ' . $p['kategori']), ['artrit', 'tirtil', 'kavanoz', 'eldiven', 'bicak', 'kaydirmaz'])));
} elseif (contains_any($norm, ['gorme', 'baston', 'braille', 'az goren', 'sari nokta', 'katarakt', 'glokom', 'sivi', 'buyutec'])) {
    $reply = "🩺 **Görme Desteği & Bağımsız Hareket Tavsiyeleri:**\n• Dış mekanda baş ve göğüs hizasındaki engeller için ultrasonik titreşimli akıllı baston güvenliği artırır.\n• Mutfakta sıcak içecek doldururken sesli-titreşimli sıvı seviye sensörü taşma yanıklarını önler.\n• Ev içinde tabak ve zeminlerde yüksek kontrastlı renkler kullanın.";
    $recommended = array_values(array_filter($catalog, fn($p) => contains_any(normalize_tr($p['kategori'] . ' ' . $p['baslik']), ['gorme', 'baston', 'sivi', 'buyutec', 'braille'])));
} elseif (contains_any($norm, ['isitme', 'kapi zili', 'alarm', 'flasor', 'kemik iletim', 'isaret dili'])) {
    $reply = "🩺 **İşitme Desteği & Çevresel İkaz Çözümleri:**\n• Kapı zili, yangın alarmı ve sabah uyanma için ses yerine parlak LED flaşörlü ve yastık altı titreşimli sistemler kullanın.\n• Sokakta çevre seslerinden kopmadan iletişim için kemik iletimli kulaklıklar idealdir.\n• Ayrıca İletişim sayfamızdan **Türk İşaret Dili görüntülü destek randevusu** alabilirsiniz.";
    $recommended = array_values(array_filter($catalog, fn($p) => contains_any(normalize_tr($p['kategori'] . ' ' . $p['baslik']), ['isitme', 'flasor', 'kemik', 'alarm'])));
} elseif (contains_any($norm, ['banyo', 'dus', 'klozet', 'denge', 'dusme', 'yasli', 'tutunma', 'paspas'])) {
    $reply = "🩺 **Denge & Banyo Güvenliği Tavsiyeleri:**\n• Ev içi düşmelerin büyük bölümü ıslak banyo zeminlerinde yaşanır. Vantuzlu antibakteriyel paspas, emniyet tutunma barı ve duş sandalyesi riski ciddi ölçüde azaltır.\n• Gece koridor geçişleri için hareket sensörlü aydınlatma kullanmanız önerilir.";
    $recommended = array_values(array_filter($catalog, fn($p) => contains_any(normalize_tr($p['kategori'] . ' ' . $p['baslik']), ['guvenlik', 'tutunma', 'banyo', 'paspas', 'klozet'])));
} elseif (contains_any($norm, ['alzheimer', 'unutkanlik', 'ilac kutusu', 'tansiyon', 'disleksi', 'dehb', 'okuma'])) {
    $reply = "🩺 **İlaç Takibi, Sağlık & Odaklanma Desteği:**\n• İlaç saatlerini karıştırmamak için Türkçe sesli hatırlatmalı ve ışıklı bölmeli akıllı ilaç kutuları çift doz riskini önler.\n• Disleksi ve satır kayması yaşayan öğrenciler için renkli pencereli okuma şeritleri odaklanmayı kolaylaştırır.";
    $recommended = array_values(array_filter($catalog, fn($p) => contains_any(normalize_tr($p['kategori'] . ' ' . $p['baslik']), ['ilac', 'tansiyon', 'disleksi', 'saglik', 'cocuk'])));
} elseif (contains_any($norm, ['askida', 'bagis', 'dayanisma'])) {
    $reply = "🤝 **Askıda Ürün Dayanışma Modeli:**\nAskıda Ürün sayfamızdan dilediğiniz destek kategorisini (Görme, İşitme, Ortopedik, Banyo Güvenliği vb.) veya doğrudan bir cihazı seçerek tam ürün ya da pay katkısı bağışlayabilirsiniz. Toplanan destekler anlaşmalı STK'lar aracılığıyla ihtiyaç sahiplerine ücretsiz ulaştırılır.";
} elseif (contains_any($norm, ['iletisim', 'mail', 'eposta', 'ulas', 'destek', 'kargo', 'garanti'])) {
    $reply = "✉️ **HeroVibes İletişim & Destek:**\nSorularınız ve danışmanlık talepleriniz için doğrudan **aziynetlidya@gmail.com** veya **e.hanars21@gmail.com** adreslerinden bize ulaşabilir, ya da İletişim sayfamızdan işaret diliyle görüntülü randevu oluşturabilirsiniz. Tüm ürünlerimiz 2 yıl garantili ve kolay açılır Braille ambalajlıdır.";
} elseif (!empty($matched_products)) {
    $top = $matched_products[0];
    $reply = "Aradığınız konuyla eşleşen en uygun HeroVibes çözümlerini aşağıda listeledim. Örneğin **{$top['baslik']}** (" . format_tl($top['fiyat']) . ") hakkında daha detaylı bilgi veya fiyat karşılaştırması isterseniz sorabilirsiniz.";
    $recommended = $matched_products;
} else {
    // Kapsam dışı veya anlaşılamayan genel soru — alakasız ürün basma!
    echo json_encode([
        'success' => true,
        'type' => 'out_of_scope',
        'reply' => "Sorunuzu ergoterapi veya HeroVibes ürün kataloğuyla tam eşleştiremedim. Ben yalnızca **engelsiz yaşam, ergoterapi ev tavsiyeleri, ürün özellikleri/fiyatları ve Askıda Ürün modeli** hakkında yardımcı olabiliyorum.\n\nÖrnek sorular:\n• *\"Parkinson el titremesi için ne önerirsiniz?\"*\n• *\"Akıllı baston fiyatı ne kadar?\"*\n• *\"Banyoda düşmeyi önlemek için hangi ürünler var?\"*",
        'products' => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$cards = array_slice($recommended, 0, 4);
echo json_encode([
    'success' => true,
    'type' => 'answer',
    'reply' => $reply,
    'products' => array_map(function ($p) {
        return [
            'id' => (int)$p['id'],
            'slug' => $p['slug'] ?? '',
            'baslik' => $p['baslik'],
            'kategori' => $p['kategori'],
            'fiyat' => (float)$p['fiyat'],
            'fiyat_formatli' => format_tl($p['fiyat']),
            'resim' => $p['resim'] ?? 'assets/images/hero-banner.jpg'
        ];
    }, $cards)
], JSON_UNESCAPED_UNICODE);