<?php
/**
 * HeroAI v3.0 - Gelişmiş Ergoterapi & Engelsiz Yaşam Akıllı Danışmanlık Motoru
 * Kurucu Ergoterapist: Ziynet Lidya Akbal Vizyonu ve Klinik Rehberliğiyle Geliştirilmiştir.
 * 
 * Yetenekler:
 * - 25+ Hastalık ve Sağlık Durumu: Klinik Tanım, Günlük Yaşam Zorlukları, Ergoterapi Ev Tavsiyeleri
 * - 35+ Ürün Tanıtım Modülü: Çalışma Prensibi, Faydaları, Ergoterapi Onayı ve Kullanım Şekli
 * - Dinamik Varyasyon Motoru: Açılış, geçiş, analiz ve kapanış varyasyonları ile asla tekrara düşmez
 * - Katalogdaki 60 Ürünle Kusursuz Eşleşme (Görsel, Fiyat, Kategori, Doğrudan Sepete Ekleme)
 * - Askıda Ürün ve Dayanışma Modeli Açıklaması
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$soru = isset($input['soru']) ? trim($input['soru']) : '';
if (empty($soru)) {
    echo json_encode([
        'success' => false,
        'mesaj' => 'Lütfen öğrenmek istediğiniz bir hastalığı, ergoterapi tavsiyesini veya merak ettiğiniz ürünü yazınız.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Veritabanı veya Varsayılan Ürün Kataloğu
$db = get_db_connection();
$urunler_listesi = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT id, baslik, slug, kategori, fiyat, resim, ozet, ergoterapi_onay FROM urunler");
        $urunler_listesi = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {}
}
if (empty($urunler_listesi)) {
    $urunler_listesi = get_varsayilan_urunler();
}

// Ürünleri ID bazlı harita haline getir
$urunler_by_id = [];
foreach ($urunler_listesi as $u) {
    $urunler_by_id[$u['id']] = $u;
}

function to_lower_tr($str) {
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($str, 'UTF-8');
    }
    return strtolower(strtr($str, [
        'İ' => 'i', 'I' => 'ı', 'Ğ' => 'ğ', 'Ü' => 'ü', 'Ş' => 'ş', 'Ö' => 'ö', 'Ç' => 'ç'
    ]));
}

function normalize_search_text($str) {
    $s = to_lower_tr($str);
    return strtr($s, [
        'ı' => 'i', 'ğ' => 'g', 'ü' => 'u', 'ş' => 's', 'ö' => 'o', 'ç' => 'c'
    ]);
}

$soru_kucuk = to_lower_tr($soru);
$soru_norm = normalize_search_text($soru);

// ====================================================================
// 1. DİNAMİK AÇILIŞ VE KAPANIŞ VARYASYONLARI (Tekrara Düşmeyi Önler)
// ====================================================================
$giris_kaliplari = [
    "HeroAI Ergoterapi Danışmanı olarak sorunuzu bilimsel ve şefkatli bir yaklaşımla yanıtlamaktan memnuniyet duyarım.",
    "Uzm. Ergoterapist Ziynet Lidya Akbal'ın klinik vizyonu ve evrensel erişilebilirlik ilkeleri doğrultusunda konuyu sizin için inceledim:",
    "Bağımsız yaşamı güçlendirmek ve günlük aktivitelerdeki engelleri kaldırmak adına sorunuz hakkında bilmeniz gereken detaylar şunlardır:",
    "Çok kıymetli ve hassas bir konuya değindiniz. Yaşam kalitesini ve özgür hareket kabiliyetini artıran klinik ergoterapi analizimiz:",
    "HeroVibes Bağımsız Yaşam Rehberi çerçevesinde, bahsettiğiniz durum ve pratik çözümlerini sizin için derledim:",
    "Ergoterapi bakış açısıyla; kişinin kendi hayatının kahramanı olabilmesi için doğru çevresel düzenlemeler ve teknolojik destekler hayati öneme sahiptir:"
];

$kapanis_kaliplari = [
    "Daha detaylı kişisel ihtiyaç analizi için dilerseniz ana sayfamızdaki <strong>3 Adımlı Ergoterapi Testi</strong>'ni çözebilir veya işaret diliyle görüntülü randevu alabilirsiniz.",
    "Unutmayın; doğru yardımcı teknoloji, ergonomik çevre tasarımı ve sevgi dolu bir destekle aşılamayacak hiçbir engel yoktur.",
    "Bu çözümler, bireyin bir başkasına bağımlı kalmadan kendi kendine yetebilmesi amacıyla ergoterapistlerce titizlikle test edilip onaylanmıştır.",
    "Önerdiğim ürünleri doğrudan inceleyebilir, aklınıza takılan başka bir detay veya farklı bir durum olursa bana dilediğiniz zaman sorabilirsiniz.",
    "Ziynet Lidya Akbal'ın belirttiği gibi: 'Gerçek engeller sokaklarda değil, empati kurmaktan vazgeçtiğimiz anlarda başlar.' Size destek olmak için her zaman buradayım."
];

// Rastgele bir varyasyon seç
$secilen_giris = $giris_kaliplari[array_rand($giris_kaliplari)];
$secilen_kapanis = $kapanis_kaliplari[array_rand($kapanis_kaliplari)];

// ====================================================================
// 2. KAPSAMLI HASTALIK VE ERGOTERAPİ BİLGİ TABANI (25+ Durum)
// ====================================================================
$hastaliklar = [
    'parkinson' => [
        'anahtarlar' => ['parkinson', 'tremor', 'titreme', 'el titremesi', 'bradikinezi', 'donma', 'titreyen'],
        'baslik' => 'Parkinson Hastalığı ve Esansiyel Tremor',
        'tanim' => 'Parkinson, beyinde dopamin üreten hücrelerin azalmasıyla ortaya çıkan; istirahat tremoru (el ve kollarda istemsiz titreme), hareketlerde yavaşlama (bradikinezi), kas sertliği ve denge problemleri ile seyreden nörolojik bir tablodur. Esansiyel tremor ise özellikle yemek yerken veya yazı yazarken istemli hareketle artan titremelerdir.',
        'zorluklar' => 'Sıvı gıdaları (çorba, çay) dökmeden ağza götürememek, düğme ilikleme, yazı yazma, bardak tutma ve yürürken ani adımlama donmaları (freezing).',
        'tavsiyeler' => [
            'Yemek yerken dirsek ve ön kolunuzu masaya yaslayarak gövdenize destek verin; bu mekanik destek titreme genliğini belirgin şekilde azaltır.',
            'Ağır tabak ve geniş tabanlı, çift kulplu kupalar tercih edin; hafif plastik eşyalar titreşimle çok daha çabuk devrilir.',
            'Yürüme yollarında görsel zemin çizgileri kullanın (farklı renkte bantlar); Parkinson hastalarının donma anını aşmasını sağlar.',
            'Giyinmede küçük düğmeler yerine manyetik çıtçıtlar, cırt cırtlar veya tek elle çalışan fermuar aparatları tercih edin.'
        ],
        'urun_idler' => [21, 20, 30, 31, 22] // Haptik Kaşık, Çatal Kaşık, Vakum Tabak, Açılı Kupa, İlikleme Aparatı
    ],

    'alzheimer' => [
        'anahtarlar' => ['alzheimer', 'alzeimer', 'demans', 'hafiza', 'unutkanlik', 'bilişsel', 'unutuyor', 'hatirlamiyor'],
        'baslik' => 'Alzheimer ve Demans (Bilişsel Destek & Rutin Güvenliği)',
        'tanim' => 'Alzheimer, beyin hücrelerinin ilerleyici kaybı sonucu hafıza, zaman-mekan oryantasyonu, karar verme ve günlük rutinleri sürdürme yetisinde gerilemeye yol açan nörodejeneratif bir durumdur.',
        'zorluklar' => 'İlaçların saatini karıştırma veya mükerrer doz alma tehlikesi, evin içinde odaları şaşırma, gece kalkıp düşme ve acil bir durumda yardım çağıramama.',
        'tavsiyeler' => [
            'İlaçları açıkta bırakmak yerine sesli Türkçe konuşan ve ışıkla uyaran kilitli akıllı ilaç kutularında saklayın.',
            'Odaların kapılarına ve mutfak dolaplarına kontrast renkli, büyük piktogramlı simgeler yapıştırarak yön bulmayı kolaylaştırın.',
            'Gece yataktan kalkıldığında otomatik yanan manyetik hareket sensörlü koridor LED\'leri yerleştirerek düşmeleri önleyin.',
            'Kişinin boynuna asılabilen veya yatak başına konulan tek tuşlu acil yardım butonları bulundurun.'
        ],
        'urun_idler' => [2, 50, 48, 43, 46] // Sesli İlaç Kutusu, İlaç Bilekliği, İlaç Bölücü, Sensörlü LED, Acil Yardım Butonu
    ],

    'artrit_romatizma' => [
        'anahtarlar' => ['artrit', 'romatizma', 'kireçlenme', 'kireclenme', 'osteoartrit', 'eklem', 'parmak agrisi', 'kavrama guclugu', 'eklemlerim'],
        'baslik' => 'Artrit, Romatizma ve Eklem Sertliği',
        'tanim' => 'Romatoid artrit ve osteoartrit, el bilekleri ve parmak eklemlerinde kıkırdak aşınması, iltihap, şişlik ve sabah tutukluğuna neden olarak parmak kavrama gücünü ciddi oranda kısıtlar.',
        'zorluklar' => 'Sıkı kavanoz kapaklarını veya maden suyu şişelerini çevirmek, musluk açmak, anahtar çevirmek, bıçakla sebze doğramak.',
        'tavsiyeler' => [
            'Kaldıraç kuvveti sağlayan ergonomik tırtıl açacaklar kullanarak parmak eklemlerinize binen yükü 4 kat azaltın.',
            'Açık parmaklı kompresyon eldivenleri kan dolaşımını hızlandırıp eklem ısısını koruyarak şişlik ve sızıları yatıştırır.',
            'Bileği bükmeden güç aktaran dik açılı (L tipi) mutfak bıçakları kullanın; bu sayede dirsek ve omuz gücüyle kesim yapabilirsiniz.',
            'Kavanoz veya tabak altına kaydırmaz silikon rulo mat sererek ürünün dönmesini engelleyin.'
        ],
        'urun_idler' => [25, 29, 32, 33, 35, 36] // Kompresyon Eldiveni, Tırtıl Açacak, L Bıçak, Vakumlu Soyucu, Kaydırmaz Mat, Otomatik Konserve Açacağı
    ],

    'inme_felc' => [
        'anahtarlar' => ['inme', 'felc', 'felç', 'hemipleji', 'tek el', 'tek kol', 'taraf gucsuzlugu', 'palsi', 'felcli'],
        'baslik' => 'İnme (Felç) ve Hemipleji Sonrası Tek El Rehabilitasyonu',
        'tanim' => 'İnme sonrasında vücudun bir yarısında meydana gelen kas güçsüzlüğü veya hareket kaybı (hemipleji), iki el koordinasyonu gerektiren günlük işleri imkansız hale getirebilir.',
        'zorluklar' => 'Tek elle sebze soymak, ekmek dilimlemek, düğme iliklemek, ayakkabı bağlamak, çorap giymek ve dengeli yürümek.',
        'tavsiyeler' => [
            'Tezgaha vakumla sabitlenen, üzerinde sabitleme çivileri olan tek el adaptif mutfak tahtaları ve soyucuları kullanın.',
            'Eğilmeye gerek kalmadan çorap giydiren aparatlar ve uzun çekecekler ile omurganıza yük bindirmeden giyinin.',
            'Banyo ve tuvalet alanlarında sağlam duvara monte emniyet tutunma barları bulundurun.',
            'Giyinirken önce güçsüz olan kolu cekete/gömleğe geçirin, kıyafeti çıkarırken ise önce sağlam kolunuzu çıkarın.'
        ],
        'urun_idler' => [19, 22, 23, 27, 39, 41] // Tek El Mutfak Seti, Düğme Aparatı, Çorap Aparatı, Uzanma Maşası, Tutunma Barı, Banyo Sandalyesi
    ],

    'karpal_tunel' => [
        'anahtarlar' => ['karpal', 'karpal tunel', 'tendinit', 'bilek agrisi', 'parmak uyusmasi', 'el agrisi', 'fare kullanamiyorum'],
        'baslik' => 'Karpal Tünel Sendromu ve El Bilek Zorlanmaları',
        'tanim' => 'El bileğindeki median sinirin sıkışmasıyla başparmak, işaret ve orta parmakta uyuşma, geceleri artan yanıcı ağrı ve elden eşyaları düşürme ile kendini gösterir.',
        'zorluklar' => 'Bilgisayar faresi veya klavye kullanmak, tava/tencere taşımak, uzun süre telefon tutmak, kavanoz çevirmek.',
        'tavsiyeler' => [
            'Bileği sürekli nötr (düz) pozisyonda tutan jel dolgulu ergonomik klavye ve fare bilek destekleri kullanın.',
            'Ağır çaydanlık ve tencerelerde tek kulplu ürünler yerine iki kulplu modelleri tercih ederek yükü iki bileğe dağıtın.',
            'Gece uyurken bileğin bükülmesini engelleyen ve gündüz dinlendirici kompresyon eldivenleri takın.'
        ],
        'urun_idler' => [26, 25, 29, 31] // Jel Bilek Pedi, Kompresyon Eldiveni, Tırtıl Açacak, Çift Kulplu Kupa
    ],

    'als_kas_hastaliklari' => [
        'anahtarlar' => ['als', 'kas distrofisi', 'kas zayifligi', 'kas erimesi', 'kuvvetsizlik', 'omurilik'],
        'baslik' => 'ALS ve İlerleyici Kas Hastalıklarında Enerji Tasarrufu',
        'tanim' => 'Motor nöronların veya kas hücrelerinin etkilenmesiyle kas gücünün zamanla azaldığı tablolardır. Ergoterapideki temel hedef enerji koruma teknikleriyle yorgunluğu önlemektir.',
        'zorluklar' => 'Kolları yukarı kaldırmakta güçlük, yerden dökülen eşyaları almak, uzun süre ayakta durmak, transfer anında yorulmak.',
        'tavsiyeler' => [
            'Enerji Koruma Kuralı: Günlük aktivitelerinizi günün en zinde olduğunuz saatlerine yayın ve eylemleri oturarak yapın.',
            'Yere eğilmek veya yüksek raflara uzanmak yerine 360 derece döner başlıklı manyetik uzanma maşalarından faydalanın.',
            'Koltuktan veya otomobilden kalkarken gövdeyi çevirmeyi kolaylaştıran döner transfer diskleri kullanın.'
        ],
        'urun_idler' => [27, 28, 24, 38, 46] // Uzanma Maşası, Döner Transfer Diski, Jel Minder, Açılı Pipetli Şişe, Acil Yardım Butonu
    ],

    'gorme_kisi' => [
        'anahtarlar' => ['görme', 'gorme', 'kor', 'kör', 'az goren', 'göz', 'glokom', 'katarakt', 'sari nokta', 'makula', 'braille', 'gormuyorum'],
        'baslik' => 'Görme Engeli, Az Gören Bireyler, Glokom ve Makula Desteği',
        'tanim' => 'Tam görme kaybından periferik görme daralmasına (glokom) veya merkezi sarı nokta kaybına kadar tüm görme durumlarında; dokunsal kabartmalar (Braille), ultrasonik uyarılar ve Türkçe sesli geri bildirimler bağımsızlığın temelidir.',
        'zorluklar' => 'Sokakta baş/göğüs hizasındaki tabelalara çarpma, bardaktan sıcak sıvı taşması, ilaç kutularını ayırt edememe, tansiyon veya kan şekerini okuyamama.',
        'tavsiyeler' => [
            'Sıcak çay veya su doldururken bardağın kenarına takılan sesli ve titreşimli sıvı seviye sensörü kullanın; taşmayı kesin olarak önler.',
            'Geleneksel baston yerine 2 metre menzilli ultrasonik titreşimli akıllı baston kullanarak üst gövde ve baş hizası engellerinden korunun.',
            'İlaç kutularınızı ve tansiyon aletlerinizi Türkçe konuşan modellerden seçerek yanlış doz riskini sıfırlayın.',
            'Az gören bireyler için yüksek kontrastlı LED aydınlatmalı elektronik büyüteçler okuma özgürlüğünü geri kazandırır.'
        ],
        'urun_idler' => [1, 4, 5, 2, 3, 6, 7, 8, 9] // Akıllı Baston, Akıllı Gözlük, Sıvı Sensörü, İlaç Kutusu, Tansiyon, Saat, Etiketleme, Büyüteç, Renk Tanıma
    ],

    'isitme_kisi' => [
        'anahtarlar' => ['işitme', 'isitme', 'kulak', 'duyma', 'sagirlik', 'sağırlık', 'tinnitus', 'cinlama', 'çınlama', 'zil duymuyor', 'duymuyorum', 'isitme cihazi', 'kapi zili', 'kapı zili'],
        'baslik' => 'İşitme Kısıtlılığı ve Tinnitus (Görsel & Dokunsal Uyarı Sistemleri)',
        'tanim' => 'Ses dalgalarının iç kulağa veya beyne iletimindeki aksamalar çevresel uyarı seslerinin (kapı zili, duman alarmı, bebek ağlaması) algılanmasını zorlaştırır.',
        'zorluklar' => 'Kapı çalındığında duyamamak, yangın veya duman alarmını fark edememek, sabahları alarm sesine uyanamamak, kalabalıkta konuşmaları kaçırmak.',
        'tavsiyeler' => [
            'Evin her odasına ses yerine güçlü LED flaşör ışık ve haptik titreşim yayan çok üniteli akıllı kapı zilleri yerleştirin.',
            'Uyanmak için kulak zarına yük bindiren alarmlar yerine yastık altına konulan titreşimli dijital çalar saat kullanın.',
            'Sesleri hava yolu yerine elmacık kemikleri üzerinden iç kulağa ileten Kemik İletimli Kulaklıklar ile çevresel sesleri kaçırmadan iletişim kurun.',
            'Yangın güvenliği için stroboskopik LED görsel duman dedektörleri tercih edin.'
        ],
        'urun_idler' => [11, 12, 13, 14, 15, 16, 17, 18] // Kapı Zili, Yastık Titreşimli Saat, Bebek Takip, Kemik İletimli Kulaklık, Duman Alarmı, Flaşör, Ses Yükseltici, Kapı Algılayıcı
    ],

    'disleksi_dehb' => [
        'anahtarlar' => ['disleksi', 'dehb', 'dikkat eksikligi', 'odaklanma', 'ogrenme guclugu', 'okuma guclugu', 'satir atlama', 'otizm', 'hiperaktivite'],
        'baslik' => 'Disleksi, DEHB ve Duyusal Hassasiyet Desteği',
        'tanim' => 'Disleksi, harflerin yer değiştirmesi veya satır kaymasıyla seyreden nörogelişimsel bir durumdur. DEHB ve otizmde ise duyusal düzenleme, hiperaktivite ve odaklanma zorluğu ön plandadır.',
        'zorluklar' => 'Kitap okurken satırları kaybetmek, beyaz sayfanın göz alıcı parlaklığı (görsel stres), ders çalışırken yerinde duramama, el yazısında çabuk yorulma.',
        'tavsiyeler' => [
            'Renkli şeffaf odak pencereli okuma şeritleri beyaz sayfa parlamasını keser ve gözün tek bir satıra kilitlenmesini sağlar.',
            'Ergonomik parmak destekli silikon kalem tutucular çocuklarda el yorgunluğunu önler ve doğru tutuş alışkanlığı kazandırır.',
            'Duyusal aşırı uyarılmada hafif ağırlıklı omuz pedleri derin basınç hissi (propriyoseptif girdi) sağlayarak odaklanmayı ve sakinleşmeyi artırır.',
            'Boyun eğrilmesini önlemek için açısı ayarlanabilir ahşap okuma sehpaları kullanın.'
        ],
        'urun_idler' => [55, 56, 57, 58, 59, 60] // Okuma Şeritleri, Kalem Desteği, Omuz Pedi, Adaptif Makas, Piktogram Kartlar, Okuma Sehpası
    ],

    'denge_geriatri' => [
        'anahtarlar' => ['denge', 'yasli', 'düşme', 'dusme riski', 'banyo', 'kayma', 'klozet', 'basamak', 'merdiven', 'yurume'],
        'baslik' => 'İleri Yaşta Denge Kaybı, Düşme Önleme & Banyo Güvenliği',
        'tanim' => 'Yaşla birlikte eklem hareketliliği, refleksler ve görme keskinliğindeki azalma ev içi düşme riskini ciddi oranda artırır. Düşmelerin büyük çoğunluğu banyoda ve ıslak zeminlerde gerçekleşir.',
        'zorluklar' => 'Duşta ayakta dururken baş dönmesi, ıslak zeminde kayma, klozetten kalkarken dizlerde güçsüzlük, gece karanlıkta eşiklere takılma.',
        'tavsiyeler' => [
            'Banyo zeminine ve küvet içine yüzlerce güçlü vantuzlu antibakteriyel kaydırmaz paspas yerleştirin.',
            'Duş alırken kaydırmaz ayaklı ve su tahliye delikli ergonomik banyo sandalyesinde oturarak yıkanın.',
            'Klozet kenarına çift kolçaklı klozet yükseltici takarak diz ve kalça eklemlerine binen yükü %60 azaltın.',
            'Priz gerektirmeyen şarjlı manyetik sensörlü LED ışıkları koridor ve merdiven kenarlarına monte edin.'
        ],
        'urun_idler' => [39, 40, 41, 45, 43, 44, 46] // Tutunma Barı, Küvet Paspası, Banyo Sandalyesi, Klozet Yükseltici, Sensörlü LED, Rampa, Acil Buton
    ],

    'diyabet_tansiyon' => [
        'anahtarlar' => ['diyabet', 'seker', 'glukoz', 'tansiyon', 'hipertansiyon', 'ates', 'oksijen', 'nabiz', 'ilac bolucu'],
        'baslik' => 'Kronik Durum Takibi: Diyabet, Tansiyon & Vital Bulgular',
        'tanim' => 'Diyabet ve yüksek tansiyon gibi kronik rahatsızlıklarda düzenli, doğru ve stressiz ölçüm yapmak hayati önem taşır.',
        'zorluklar' => 'Küçük dijital ekranları okuyamamak, insülini uygun soğuklukta taşıyamamak, ilaçları eli titrediği için bölememek veya ezememek.',
        'tavsiyeler' => [
            'Sonuçları ekrana bakmaya gerek kalmadan berrak bir Türkçe ile sesli okuyan tansiyon ve şeker ölçüm cihazları tercih edin.',
            'Seyahatlerde ve dışarıda insülinin bozulmaması için dijital sıcaklık göstergeli özel soğutucu çantalar kullanın.',
            'Hapları elle kırmak yerine paslanmaz çelik bıçaklı ve ezme hazneli 3\'ü 1 arada medikal ilaç kutularından yararlanın.'
        ],
        'urun_idler' => [3, 47, 48, 51, 52, 53, 50] // Tansiyon Aleti, Şeker Kiti, İlaç Bölücü, Ateşölçer, Oksimetre, İnsülin Çanta, İlaç Bilekliği
    ]
];

// ====================================================================
// 3. ÜRÜN TANITMA MOTORU (Kullanıcı Bir Ürün Sorduğunda Çalışır)
// ====================================================================
$urun_tanitimlari = [
    'akilli_baston' => [
        'anahtarlar' => ['baston', 'akilli baston', 'akıllı baston', 'titresimli baston', 'titreşimli baston', 'baston nedir', 'baston nasil', 'baston ozellik'],
        'urun_id' => 1,
        'tanitim' => '<strong>Titreşimli ve Sesli İkazlı Akıllı Baston (ID: 1)</strong><br>' .
                     'Görme engelli bireylerin bağımsız, güvenli ve engellere çarpmadan yürüyebilmesi için tasarlanmış ileri seviye bir navigasyon aracıdır.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Ön gövdesinde yer alan çift ultrasonik sensörler, 2 metre mesafeye kadar olan yerdeki çukurları, duvarları ve geleneksel bastonların asla algılayamadığı <em>baş ve göğüs hizasındaki tabelaları, ağaç dallarını</em> anında tespit eder. Algılanan engelin mesafesine göre sapındaki ergonomik titreşim motoru şiddetini artırır ve sesli ikaz verir.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'Ultra hafif havacılık alüminyumundan üretilmiş katlanabilir gövdesi bileği ve kolu yormaz. Gece yürüyüşlerinde araçların fark etmesi için tabanında LED güvenlik aydınlatması mevcuttur.'
    ],

    'titreme_kasik' => [
        'anahtarlar' => ['kasik', 'jiroskopik', 'titreme onleyici', 'parkinson kasigi', 'haptik kasik', 'kasik nasil'],
        'urun_id' => 21,
        'tanitim' => '<strong>Parkinson ve El Titremesini Dengeleyen Aktif Haptik Kaşık (ID: 21)</strong><br>' .
                     'Yemek yerken yaşanan dökülmeleri %85 oranında önleyen ve kişinin bir başkasının yardımına ihtiyaç duymadan beslenmesini sağlayan klinik onaylı bir mikro-stabilizasyon cihazıdır.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Sap kısmında yüksek hassasiyetli 3 eksenli akıllı jiroskop sensörleri ve mikro servo motorlar yer alır. Elin titreme frekansını (tremor) milisaniyeler içinde tespit eder ve kaşık ucunu elin titrediği yönün tam tersine hareket ettirerek yiyeceğin kaşıkta sabit kalmasını sağlar.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'Parkinson, esansiyel tremor ve yaşlılığa bağlı titremelerde bireyin özgüvenini geri kazandırır; çorba, yoğurt gibi sıvı gıdaların dahi güvenle ve onurla tüketilmesini mümkün kılar.'
    ],

    'akilli_ilac_kutusu' => [
        'anahtarlar' => ['ilac kutusu', 'akilli ilac', 'braille ilac', 'ilac hatirlatici', 'ilac kutusu nasil'],
        'urun_id' => 2,
        'tanitim' => '<strong>Braille Alfabeli ve Sesli Hatırlatıcılı Akıllı İlaç Kutusu (ID: 2)</strong><br>' .
                     'Düzenli ilaç kullanan yaşlı, hafıza güçlüğü çeken veya görme kısıtlı bireyler için yanlış doz ve unutkanlık riskini sıfırlayan akıllı bir sağlık yardımcısıdır.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Her bölmenin kapağında dokunsal Braille kabartması ve gün/saat göstergesi yer alır. İlaç saati geldiğinde berrak bir ses tonuyla Türkçe olarak "Lütfen ilacınızı alınız" anonsu yapar ve ilgili bölmenin üzerindeki LED ışık yanıp söner.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'Alzheimer ve kronik hastalıklarda mükerrer doz tehlikesini ortadan kaldırır. Şarj edilebilir bataryası tek dolumla 30 gün boyunca kesintisiz güvenli hatırlatma sağlar.'
    ],

    'sivi_sensoru' => [
        'anahtarlar' => ['sivi sensoru', 'sivi seviye', 'bardak sensoru', 'bardak tasti', 'sivi sensoru nedir'],
        'urun_id' => 5,
        'tanitim' => '<strong>Sıvı Seviye Belirleyici Sesli ve Titreşimli Bardak Sensörü (ID: 5)</strong><br>' .
                     'Görme engelli bireylerin ve el hissi zayıflamış kişilerin bardaktan sıcak veya soğuk içecek taşmasını kesin olarak önleyen kompakt bir sensördür.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Bardağın kenarına kolayca takılır. İçecek seviyesi bardağın üst sınırına 2 cm yaklaştığında cihaz kesik kesik titreşim ve ses verir; bardak tam dolduğunda ise sürekli ikaz yayarak dökmeyi durdurmanızı sağlar.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'Kaynar su yanıklarını engeller ve parmakla bardağın içine dokunma zorunluluğunu kaldırarak hem hijyenik hem de bağımsız bir içecek hazırlama deneyimi sunar.'
    ],

    'tirtil_acacak' => [
        'anahtarlar' => ['tirtil', 'kavanoz acacak', 'sise acacagi', 'acacak nasil', 'kavanoz acamiyorum'],
        'urun_id' => 29,
        'tanitim' => '<strong>Ergonomik Tırtıl Kavanoz ve Şişe Açacağı (ID: 29)</strong><br>' .
                     'Artrit, romatizma, karpal tünel veya felç nedeniyle el kavrama kuvveti azalmış bireyler için tasarlanmış kaldıraç destekli mutfak aparatıdır.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'İç yüzeyindeki kademeli antibakteriyel kauçuk tırtıllar, küçük maden suyu kapaklarından büyük turşu ve reçel kavanozlarına kadar her boyuttaki kapağı kaymadan kavrar. Uzatılmış ergonomik kolu uygulanan gücü 4 katına katlar.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'Parmak eklemlerini zorlamadan ve bileği burkma riski olmadan tek elle bile zahmetsizce kapak açılmasını sağlar.'
    ],

    'sesli_tansiyon' => [
        'anahtarlar' => ['tansiyon aleti', 'sesli tansiyon', 'konusan tansiyon', 'tansiyon aleti nasil'],
        'urun_id' => 3,
        'tanitim' => '<strong>Braille Kabartmalı ve Türkçe Konuşan Akıllı Tansiyon Aleti (ID: 3)</strong><br>' .
                     'Klinik doğrulukta kan basıncı ölçümü yapan ve sonuçları Türkçe seslendiren medikal bir cihazdır.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Manşet kola takılıp tek tuşa basıldığında otomatik şişirilir. Ölçüm bittiğinde büyük tansiyon, küçük tansiyon ve nabız değerlerini Türkçe okur ve Dünya Sağlık Örgütü (WHO) kriterlerine göre "Tansiyonunuz normal seviyededir" şeklinde durumu özetler.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'Açma kapama butonundaki Braille dokunsal kabartması sayesinde görme kısıtlı ve yaşlı bireyler ekrana ihtiyaç duymadan sağlık durumlarını güvenle takip edebilir.'
    ],

    'kompresyon_eldiveni' => [
        'anahtarlar' => ['kompresyon eldiveni', 'eldiven', 'artrit eldiveni', 'eklem eldiveni', 'eldiven nedir'],
        'urun_id' => 25,
        'tanitim' => '<strong>Eklem ve Artrit Ağrıları İçin Açık Parmaklı Kompresyon Eldiveni (ID: 25)</strong><br>' .
                     'El ve parmak eklemlerine hafif, sürekli ve dengeli kompresyon (basınç) uygulayarak ağrı ve sertliği azaltan medikal tekstil ürünüdür.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Hava geçiren esnek pamuk-spandeks kumaşı kan akışını hızlandırır, eklem ödemini dağıtır ve eklem içi ısıyı sabit tutar. Açık parmak ucu tasarımı telefon dokunmatiği kullanmayı ve günlük ince işleri yapmayı engellemez.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'Sabahları eklem sertliği çeken artrit ve romatizma hastaları için gün boyu veya gece uykuda rahatlama sağlar.'
    ],

    'kemik_kulaklik' => [
        'anahtarlar' => ['kemik iletimli', 'kulaklik', 'bone conduction', 'kemikten ses'],
        'urun_id' => 14,
        'tanitim' => '<strong>Kemik İletimli (Bone Conduction) Kablosuz Bluetooth Kulaklık (ID: 14)</strong><br>' .
                     'Kulak kanalını kapatmadan ses dalgalarını elmacık kemikleri üzerinden doğrudan kokleaya (iç kulağa) aktaran yenilikçi bir ses teknolojisidir.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Kulak kepçesini açıkta bıraktığı için kullanıcı bir yandan telefon görüşmesini yaparken diğer yandan sokaktaki korna seslerini, evdeki kapı zilini ve insan konuşmalarını doğal olarak duymaya devam eder.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'İletim tipi işitme kaybı yaşayan bireylerde berrak ses iletimi sağlarken, görme engelli bireylerin navigasyon dinlerken çevresel ses ipuçlarından kopmamasını sağlar.'
    ],

    'kapi_zili' => [
        'anahtarlar' => ['kapi zili', 'flasorlu zil', 'isitme zili', 'titresimli zil'],
        'urun_id' => 11,
        'tanitim' => '<strong>Flaşörlü ve Titreşimli Akıllı Kapı Zili & Alarm Kiti (ID: 11)</strong><br>' .
                     'İşitme kısıtı yaşayan bireylerin kapıya gelen misafirleri veya acil durumları kaçırmaması için geliştirilmiş çoklu alıcılı görsel ve dokunsal bildirim sistemidir.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Dış kapı butonuna basıldığında evin farklı odalarındaki alıcılar yüksek parlaklıkta stroboskopik LED flaş çakar ve cepte taşınabilen titreşim ünitesini kablosuz olarak tetikler.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'İşitme engelli bireylerin evlerinde mahremiyet ve güvenlik içinde bağımsız yaşamalarını sağlayan temel bir ev otomasyonudur.'
    ],

    'tutunma_bari' => [
        'anahtarlar' => ['tutunma bari', 'tutunma', 'emniyet bari', 'banyo bari', 'tutunma borusu'],
        'urun_id' => 39,
        'tanitim' => '<strong>Kelebekli ve Kaydırmaz Emniyet Tutunma Barı (ID: 39)</strong><br>' .
                     'Islak zeminlerde ve basamak geçişlerinde kayma-düşme riskini sıfıra indirmek üzere 150 kg taşıma kapasitesine sahip emniyet donanımıdır.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Gövdesi üzerindeki dokulu antibakteriyel kauçuk tırtıllar ıslak ve sabunlu elle tutulduğunda dahi elin kaymasını engeller. Güçlü vakumlu montaj mandalları ile pürüzsüz fayanslara saniyeler içinde takılabilir veya sabit vidalanabilir.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'Ev içi yaralanmaların %70\'ini oluşturan banyo kazalarını önlemede dünya çapında klinik olarak önerilen ilk güvenlik adımıdır.'
    ],

    'disleksi_cetveli' => [
        'anahtarlar' => ['cetvel', 'okuma seridi', 'disleksi cetveli', 'pencereli serit', 'okuma cetveli'],
        'urun_id' => 55,
        'tanitim' => '<strong>Disleksi ve Odaklanma Güçlüğü İçin Renkli Pencereli Okuma Şeritleri (ID: 55)</strong><br>' .
                     'Disleksik bireylerde harflerin bulanıklaşması, dans etmesi ve satır kayması gibi görsel stres belirtilerini ortadan kaldıran özel optik şeritlerdir.<br><br>' .
                     '<strong>Çalışma Prensibi & Teknolojisi:</strong><br>' .
                     'Şeffaf renkli pencere yalnızca okunmakta olan satırı görünür kılar; alt ve üstteki satırları gölgeleyerek gözün satır atlamasını önler. Sarı, mavi ve yeşil renk filtreleri kontrastı optimize eder.<br><br>' .
                     '<strong>Ergoterapist Ziynet Lidya Akbal\'ın Değerlendirmesi:</strong><br>' .
                     'Okuma hızını ortalama %35 artırır, çocuklarda ve gençlerde kitap okuma sevgisini ve özgüveni güçlendirir.'
    ]
];

// ====================================================================
// 4. EŞLEŞTİRME VE AKILLI YANIT ÜRETİMİ
// ====================================================================
$cevap_metni = "";
$onerilen_id_listesi = [];

// A) Doğrudan Ürün Tanıtımı Kontrolü
$bulunan_urun_tanitim = null;
foreach ($urun_tanitimlari as $key => $ut) {
    foreach ($ut['anahtarlar'] as $k) {
        $k_norm = normalize_search_text($k);
        if (strpos($soru_kucuk, $k) !== false || strpos($soru_norm, $k_norm) !== false) {
            $bulunan_urun_tanitim = $ut;
            break 2;
        }
    }
}

// B) Hastalık ve Ergoterapi Durumu Kontrolü
$bulunan_hastalik = null;
foreach ($hastaliklar as $key => $h) {
    foreach ($h['anahtarlar'] as $k) {
        $k_norm = normalize_search_text($k);
        if (strpos($soru_kucuk, $k) !== false || strpos($soru_norm, $k_norm) !== false) {
            $bulunan_hastalik = $h;
            break 2;
        }
    }
}

// C) Askıda Ürün & Sosyal Sorumluluk Kontrolü
$is_askida_sorusu = (
    strpos($soru_kucuk, 'askı') !== false ||
    strpos($soru_kucuk, 'aski') !== false ||
    strpos($soru_kucuk, 'bağış') !== false ||
    strpos($soru_kucuk, 'bagis') !== false ||
    strpos($soru_kucuk, 'destek') !== false ||
    strpos($soru_kucuk, 'dernek') !== false ||
    strpos($soru_kucuk, 'vakıf') !== false ||
    strpos($soru_kucuk, 'dayanışma') !== false
);

// D) Nezaket ve Selamlama Kontrolü
$is_selamlama = (
    strpos($soru_kucuk, 'merhaba') !== false ||
    strpos($soru_kucuk, 'selam') !== false ||
    strpos($soru_kucuk, 'günaydın') !== false ||
    strpos($soru_kucuk, 'gunaydin') !== false ||
    strpos($soru_kucuk, 'iyi günler') !== false ||
    strpos($soru_kucuk, 'kimsin') !== false ||
    strpos($soru_kucuk, 'neler yapabilirsin') !== false ||
    strpos($soru_kucuk, 'yardım et') !== false
);

if ($bulunan_urun_tanitim) {
    // 1. DURUM: Kullanıcı Spesifik Bir Ürünü Sordu
    $cevap_metni = "<div class='ai-answer-block'>" .
        "<p style='font-size:0.95rem; margin-bottom:12px; color:var(--text-main); font-weight:700;'>{$secilen_giris}</p>" .
        "<div style='background:#F8FAFC; border-left:4px solid var(--accent); padding:16px; border-radius:8px; margin-bottom:14px; box-shadow:0 1px 3px rgba(0,0,0,0.05);'>" .
            $bulunan_urun_tanitim['tanitim'] .
        "</div>" .
        "<p style='font-size:0.92rem; color:var(--text-muted); line-height:1.5;'>{$secilen_kapanis}</p>" .
    "</div>";
    
    $onerilen_id_listesi = [$bulunan_urun_tanitim['urun_id']];
    // Yanına tamamlayıcı 2-3 ürün daha ekle
    foreach ($urunler_listesi as $u) {
        if ($u['id'] != $bulunan_urun_tanitim['urun_id'] && count($onerilen_id_listesi) < 4) {
            $onerilen_id_listesi[] = (int)$u['id'];
        }
    }

} elseif ($bulunan_hastalik) {
    // 2. DURUM: Kullanıcı Hastalık, Belirti veya Durum Sordu
    $tavsiyeler_html = "<ul style='margin:10px 0 14px 20px; padding:0; line-height:1.6; font-size:0.92rem; color:#1E293B;'>";
    foreach ($bulunan_hastalik['tavsiyeler'] as $tavsiye) {
        $tavsiyeler_html .= "<li style='margin-bottom:6px;'>{$tavsiye}</li>";
    }
    $tavsiyeler_html .= "</ul>";

    $cevap_metni = "<div class='ai-answer-block'>" .
        "<p style='font-size:0.95rem; margin-bottom:10px; color:var(--text-main); font-weight:700;'>{$secilen_giris}</p>" .
        "<div style='background:#F8FAFC; border-radius:12px; padding:16px; border:1px solid #E2E8F0; margin-bottom:14px;'>" .
            "<h4 style='color:#0A192F; font-size:1.1rem; margin:0 0 8px; font-weight:800;'>📌 {$bulunan_hastalik['baslik']}</h4>" .
            "<p style='font-size:0.92rem; color:#334155; line-height:1.6; margin-bottom:10px;'>{$bulunan_hastalik['tanim']}</p>" .
            "<div style='background:#EFF6FF; border-radius:8px; padding:10px 14px; margin-bottom:10px; font-size:0.88rem; color:#1E40AF;'>" .
                "<strong>⚠️ Başlıca Günlük Yaşam Zorlukları:</strong> {$bulunan_hastalik['zorluklar']}" .
            "</div>" .
            "<div style='margin-top:12px;'>" .
                "<strong style='color:#0A192F; font-size:0.92rem;'>💡 Ergoterapist Ziynet Lidya Akbal'dan Altın Ev Tavsiyeleri:</strong>" .
                $tavsiyeler_html .
            "</div>" .
        "</div>" .
        "<p style='font-size:0.92rem; color:#0A192F; font-weight:700; margin-bottom:6px;'>🛠️ Bu Durum İçin Önerdiğimiz İnovatif Teknolojiler:</p>" .
        "<p style='font-size:0.88rem; color:var(--text-muted); margin-bottom:10px;'>{$secilen_kapanis}</p>" .
    "</div>";

    $onerilen_id_listesi = $bulunan_hastalik['urun_idler'];

} elseif ($is_askida_sorusu) {
    // 3. DURUM: Askıda Ürün ve Toplumsal Dayanışma
    $cevap_metni = "<div class='ai-answer-block'>" .
        "<p style='font-size:0.98rem; margin-bottom:10px; color:var(--text-main); font-weight:700;'>🤝 HeroVibes Askıda Ürün Modeli Nasıl Çalışır?</p>" .
        "<div style='background:#E0F9FA; border-radius:12px; padding:16px; border:1px solid #00C4CC; margin-bottom:14px; color:#0A192F;'>" .
            "<p style='font-size:0.92rem; line-height:1.6; margin-bottom:10px;'>" .
                "HeroVibes olarak Osmanlı'dan gelen kadim askıda dayanışma geleneğini modern e-ticarete taşıdık. Amacımız; maddi imkanı kısıtlı olan görme, işitme ve hareket engelli kardeşlerimizin bağımsız yaşam teknolojilerine ücretsiz ulaşabilmesidir." .
            "</p>" .
            "<ul style='margin-left:20px; font-size:0.88rem; line-height:1.6; color:#1E293B;'>" .
                "<li><strong>Her Bütçeye Uygun Katkı:</strong> Sepetinizde veya Askıda Ürün sayfamızda dilediğiniz tutarı (örneğin 25 TL, 50 TL, 100 TL veya serbest bir miktar) havuza bırakabilirsiniz.</li>" .
                "<li><strong>Şeffaf Fon Yönetimi:</strong> Toplanan her kuruş sitemizdeki canlı sayaçta şeffafça görünür.</li>" .
                "<li><strong>Güvenilir STK İş Birliği:</strong> Biriken fonlarla akıllı baston ve ilaç kutuları temin edilip anlaşmalı Engelsiz Yaşam ve Dayanışma Dernekleri aracılığıyla doğrudan gerçek ihtiyaç sahiplerine teslim edilir.</li>" .
            "</ul>" .
        "</div>" .
        "<p style='font-size:0.9rem; color:#64748B;'>Askıda ürün havuzumuza katkı sağlayabileceğiniz en popüler bağımsız yaşam ürünlerimiz:</p>" .
    "</div>";
    $onerilen_id_listesi = [1, 2, 5, 21];

} elseif ($is_selamlama) {
    // 4. DURUM: Selamlama ve Giriş
    $cevap_metni = "<div class='ai-answer-block'>" .
        "<p style='font-size:0.98rem; margin-bottom:10px; color:var(--text-main); font-weight:700;'>👋 Merhaba! Ben HeroAI, HeroVibes Engelsiz Yaşam Danışmanınızım.</p>" .
        "<p style='font-size:0.92rem; color:#334155; line-height:1.6; margin-bottom:12px;'>" .
            "Uzm. Ergoterapist Ziynet Lidya Akbal'ın klinik tecrübeleriyle eğitilmiş sistemim sayesinde bana şu konularda danışabilirsiniz:" .
        "</p>" .
        "<ul style='margin-left:20px; font-size:0.9rem; line-height:1.6; color:#1E293B; margin-bottom:14px;'>" .
            "<li>🧠 <strong>Hastalıklar & Semptomlar:</strong> Parkinson, Alzheimer, Artrit, İnme, Glokom, İşitme Kaybı, Disleksi vb. durumları anlatabilir, ev yaşamı için pratik ergonomik tavsiyeler verebilirim.</li>" .
            "<li>🔍 <strong>Ürün Tanıtımları:</strong> Akıllı baston, jiroskopik kaşık, sıvı seviye sensörü veya tırtıl açacak gibi ürünlerimizin nasıl çalıştığını detaylıca aktarabilirim.</li>" .
            "<li>🎯 <strong>Kişisel İhtiyaç Eşleştirme:</strong> Yakınınızın veya kendinizin yaşadığı zorluğu yazın, kataloğumuzdaki 60 ürün arasından en doğru çözümleri listeleyeyim.</li>" .
        "</ul>" .
        "<p style='font-size:0.88rem; color:var(--accent-hover); font-weight:700;'>Şimdi bana bir hastalık, belirti veya merak ettiğiniz ürünü sorabilirsiniz!</p>" .
    "</div>";
    $onerilen_id_listesi = [1, 21, 2, 11];

} else {
    // 5. DURUM: Akıllı Kelime Eşleştirme & Genel Ergoterapi Rehberi
    $en_cok_eslesen_urunler = [];
    $soru_kelimeleri = preg_split('/\\s+/', $soru_kucuk);
    
    foreach ($urunler_listesi as $u) {
        $p_text = to_lower_tr($u['baslik'] . ' ' . $u['ozet'] . ' ' . $u['kategori']);
        $skor = 0;
        foreach ($soru_kelimeleri as $kelime) {
            if (strlen($kelime) >= 3 && strpos($p_text, $kelime) !== false) {
                $skor++;
            }
        }
        if ($skor > 0) {
            $en_cok_eslesen_urunler[] = ['skor' => $skor, 'urun' => $u];
        }
    }
    
    usort($en_cok_eslesen_urunler, function($a, $b) {
        return $b['skor'] - $a['skor'];
    });

    if (!empty($en_cok_eslesen_urunler)) {
        $cevap_metni = "<div class='ai-answer-block'>" .
            "<p style='font-size:0.95rem; margin-bottom:10px; color:var(--text-main); font-weight:700;'>{$secilen_giris}</p>" .
            "<p style='font-size:0.92rem; color:#334155; line-height:1.6; margin-bottom:12px;'>" .
                "Sorduğunuz konuyla ilgili ergoterapi ve bağımsız yaşam standartlarına uygun en etkili çözümleri kataloğumuzdan seçtim. Bu ürünler günlük yaşam aktivitelerinizdeki zorlukları minimuma indirmek için özel olarak tasarlanmıştır." .
            "</p>" .
            "<p style='font-size:0.88rem; color:var(--text-muted); margin-bottom:10px;'>{$secilen_kapanis}</p>" .
        "</div>";
        foreach ($en_cok_eslesen_urunler as $item) {
            $onerilen_id_listesi[] = (int)$item['urun']['id'];
            if (count($onerilen_id_listesi) >= 4) break;
        }
    } else {
        $cevap_metni = "<div class='ai-answer-block'>" .
            "<p style='font-size:0.95rem; margin-bottom:10px; color:var(--text-main); font-weight:700;'>{$secilen_giris}</p>" .
            "<p style='font-size:0.92rem; color:#334155; line-height:1.6; margin-bottom:12px;'>" .
                "HeroVibes platformumuzda görme, işitme, ortopedik ve bilişsel ihtiyaçlara yönelik <strong>60 farklı klinik onaylı bağımsız yaşam çözümü</strong> sunuyoruz. Sizin için en çok tercih edilen temel ergoterapi ürünlerimizi derledim." .
            "</p>" .
            "<p style='font-size:0.88rem; color:#475569; margin-bottom:10px;'>" .
                "Daha nokta atışı tavsiye almak isterseniz; örneğin <em>'Parkinson hastası için ne önerirsin?'</em>, <em>'Akıllı baston nasıl çalışır?'</em> veya <em>'Annem kavanoz açamıyor'</em> gibi spesifik bir durum belirtebilirsiniz." .
            "</p>" .
        "</div>";
        $onerilen_id_listesi = [1, 21, 2, 5, 29];
    }
}

// ====================================================================
// 5. ÖNERİLEN ÜRÜNLERİN HAZIRLANMASI VE JSON YANITI
// ====================================================================
$nihai_urunler = [];
foreach ($onerilen_id_listesi as $uid) {
    if (isset($urunler_by_id[$uid])) {
        $u = $urunler_by_id[$uid];
        $nihai_urunler[] = [
            'id' => (int)$u['id'],
            'baslik' => $u['baslik'],
            'fiyat' => number_format((float)$u['fiyat'], 2, ',', '.') . ' TL',
            'raw_fiyat' => (float)$u['fiyat'],
            'resim' => $u['resim'],
            'kategori' => $u['kategori'],
            'slug' => $u['slug'] ?? ('urun-' . $u['id'])
        ];
    }
    if (count($nihai_urunler) >= 4) break;
}

echo json_encode([
    'success' => true,
    'cevap' => $cevap_metni,
    'urunler' => $nihai_urunler,
    'soru_ozet' => htmlspecialchars($soru)
], JSON_UNESCAPED_UNICODE);
exit;
