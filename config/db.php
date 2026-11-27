<?php
/**
 * HeroVibes E-Ticaret Platformu - Veritabanı ve Yardımcı Fonksiyonlar
 * 60 İnovatif Ergoterapi Ürünü, Tamamen Benzersiz Görseller
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'ogrenci_db');
define('DB_USER', 'root'); // Yerel MySQL kullanıcı adınızı yazın
define('DB_PASS', ''); // Yerel MySQL şifrenizi yazın
define('DB_CHARSET', 'utf8mb4');

function get_db_connection() {
    static $pdo = null;
    if ($pdo !== null) return $pdo;
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        return null;
    }
}

function get_varsayilan_urunler() {
    return [
        [
            'id' => 1,
            'baslik' => "Titreşimli ve Sesli İkazlı Akıllı Baston",
            'slug' => "akilli-baston",
            'kategori' => "Görme Desteği",
            'fiyat' => 1450.00,
            'eski_fiyat' => 1750.00,
            'stok' => 35,
            'resim' => "assets/images/akilli-baston.jpg",
            'ozet' => "Ultrasonik sensörleri sayesinde 2 metreye kadar olan engelleri algılar, kulpundaki titreşim motoru ve isteğe bağlı sesli ikaz ile kullanıcıyı güvenle yönlendirir.",
            'aciklama' => "HeroVibes Akıllı Baston, görme engelli bireylerin kent yaşamında bağımsız hareket kabiliyetini maksimize etmek için geliştirilmiştir. Zemin ve baş hizasındaki engelleri anlık tespit eden çift ultrasonik sensör, ergonomik kaydırmaz kulp içine yerleştirilmiş haptik titreşim motoru ile sessiz ve sezgisel geri bildirim sağlar. Gece görüşü için entegre LED güvenlik aydınlatması ve acil durum fonksiyonu mevcuttur. Hafif titanyum alaşımı gövdesiyle sadece 280 gramdır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Titreşimli ve Sesli İkazlı Akıllı Baston. Fiyatı bin dört yüz elli Türk lirası. İki metre mesafedeki engelleri titreşimle uyarır.",
            'ozellikler' => ["Ultrasonik Çift Engel Sensörü (2m menzil)", "Haptik Titreşimli Ergonomik Tutma Kulpu", "Gece Güvenlik LED Reflektörü", "Suya Dayanıklı IPX4 Titanyum Alaşım Gövde", "48 Saat Kesintisiz Şarj Ömrü (Type-C)"],
            'kutu_icerigi' => "Akıllı Baston ana gövde, Type-C şarj kablosu, Braille kabartmalı Türkçe kullanım kılavuzu, bilek askı kordonu ve ergoterapi onay sertifikası."
        ],
        [
            'id' => 2,
            'baslik' => "Braille Alfabeli ve Sesli Hatırlatıcılı Akıllı İlaç Kutusu",
            'slug' => "akilli-ilac-kutusu",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 650.00,
            'eski_fiyat' => 790.00,
            'stok' => 50,
            'resim' => "assets/images/akilli-ilac-kutusu.jpg",
            'ozet' => "7 günlük 28 bağımsız bölmeli, kapaklarında kabartma Braille alfabeli, zamanı geldiğinde sesli konuşarak ve LED yakarak doğru ilacı hatırlatan akıllı kutu.",
            'aciklama' => "Düzenli ilaç kullanımını zahmetsiz ve hatasız hale getiren Akıllı İlaç Kutusu; haftanın her günü ve günün 4 farklı vakti için özel kilitli bölmelere sahiptir. Her kapağın üzerinde hem yüksek kontrastlı latin harfleri hem de standart Braille alfabesi kabartması bulunur. Alarm vakti geldiğinde tatlı bir melodi ve Türkçe sesli uyarı verir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Braille alfabeli ve sesli hatırlatıcılı akıllı ilaç kutusu. Fiyatı altı yüz elli Türk lirası. İlaç saatinizi sesli olarak hatırlatır.",
            'ozellikler' => ["28 Bağımsız Güvenlik Kilitli Bölme", "Her Kapakta Standart Braille Alfabesi Kabartması", "Türkçe Sesli Hatırlatıcı ve Melodili Uyarı", "Görsel Rehberlik Sağlayan Odak LED Işıkları", "BPA İçermeyen Medikal Sınıf Hijyenik Polimer"],
            'kutu_icerigi' => "Akıllı İlaç Kutusu, 2 adet şarj edilebilir pil (dahili), Braille kullanım rehberi, ilaç çizelge kartı."
        ],
        [
            'id' => 3,
            'baslik' => "Braille Kabartmalı ve Türkçe Konuşan Akıllı Tansiyon Aleti",
            'slug' => "sesli-tansiyon-aleti",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 520.00,
            'eski_fiyat' => 640.00,
            'stok' => 55,
            'resim' => "assets/images/sesli-tansiyon-aleti.jpg",
            'ozet' => "Türkçe sesli okuma özelliğine sahip, tuşlarında Braille alfabesi bulunan, görme engelli ve yaşlı bireylerin tek başına tansiyon ölçmesini sağlayan cihaz.",
            'aciklama' => "Görme kısıtı yaşayan veya küçük yazıları okumakta zorlanan bireyler için özel olarak geliştirilen bu tansiyon aleti; büyük, yüksek kontrastlı ekrana ve Türkçe ses motoruna sahiptir. Ölçüm bittiğinde büyük tansiyon, küçük tansiyon ve nabız değerlerini net bir şekilde seslendirir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Braille kabartmalı ve Türkçe konuşan akıllı tansiyon aleti. Fiyatı beş yüz yirmi Türk lirası. Ölçümleri seslendirir ve Braille tuşlara sahiptir.",
            'ozellikler' => ["Net ve Anlaşılır Türkçe Sesli Raporlama", "Braille Kabartmalı Dokunsal Tuş Takımı", "Yüksek Kontrastlı Geniş Arkadan Aydınlatmalı Ekran", "180 Ölçüm Hafızası", "Düzensiz Kalp Ritmi Algılama"],
            'kutu_icerigi' => "1 adet sesli tansiyon aleti, geniş manşon, piller, saklama çantası, Braille kullanım kılavuzu."
        ],
        [
            'id' => 4,
            'baslik' => "Ultrasonik Engel Algılayıcı Akıllı Gözlük Aparatı",
            'slug' => "engel-algilayici-gozluk",
            'kategori' => "Görme Desteği",
            'fiyat' => 1850.00,
            'eski_fiyat' => 2200.00,
            'stok' => 20,
            'resim' => "assets/images/engel-algilayici-gozluk.jpg",
            'ozet' => "Her gözlük çerçevesine takılabilen, baş ve göğüs hizasındaki dal ve tabela gibi üst engelleri kulaklıktan haptik sesle bildiren akıllı sensör.",
            'aciklama' => "Geleneksel bastonların zemin seviyesini tararken gözden kaçırdığı baş hizasındaki engelleri (ağaç dalları, sokak tabelaları, tente demirleri) tespit eder. Sadece 24 gram ağırlığındaki modül, manyetik klipsiyle mevcut tüm numaralı veya güneş gözlüklerine saniyeler içinde takılır. Kemik iletimli ses sinyaliyle çevre seslerini kapatmadan yön uyarısı verir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Ultrasonik engel algılayıcı akıllı gözlük aparatı. Fiyatı bin sekiz yüz elli Türk lirası. Baş hizasındaki engelleri kulaktan uyarır.",
            'ozellikler' => ["3 Boyutlu Üst Bölge Ultrasonik Tarama (1.8m)", "Kemik İletimli Haptik Ses Geri Bildirimi", "Tüm Gözlük Çerçevelerine Uyumlu Manyetik Klips", "Ultra Hafif 24g Gövde", "Type-C Hızlı Şarj (24 Saat Kullanım)"],
            'kutu_icerigi' => "Akıllı gözlük sensörü, manyetik tutucu aparat, kemik iletimli mini kulaklık, şarj kablosu."
        ],
        [
            'id' => 5,
            'baslik' => "Sıvı Seviye Belirleyici Sesli ve Titreşimli Bardak Sensörü",
            'slug' => "sesli-sivi-seviye-sensoru",
            'kategori' => "Görme Desteği",
            'fiyat' => 185.00,
            'eski_fiyat' => 230.00,
            'stok' => 80,
            'resim' => "assets/images/sesli-sivi-seviye-sensoru.jpg",
            'ozet' => "Bardağa çay, su veya çorba doldururken sıvının taşmasını engelleyen, kenara asılan sesli ve çift aşamalı titreşimli sensör.",
            'aciklama' => "Görme engelli bireylerin sıcak ve soğuk içecekleri başkasına ihtiyaç duymadan, taşma ve yanma riski olmadan bardağa doldurmasını sağlar. Bardak ağzına asılan kompakt paslanmaz problar sıvıya temas ettiğinde ilk önce kesik kesik uyarır, bardak dolmak üzereyken sürekli titreşime geçer. Gıda sınıfı paslanmaz çelik problara sahiptir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Sıvı seviye belirleyici bardak sensörü. Fiyatı yüz seksen beş Türk lirası. Sıcak ve soğuk içecek doldururken taşmayı önler.",
            'ozellikler' => ["Çift Kademeli Sesli ve Titreşimli Taşma İkazı", "Sıcak Sıvılara Dayanıklı Gıda Sınıfı Problar", "Tüm Fincan, Kupa ve Bardaklara Uygun Askı Kancası", "Kolay Değiştirilebilir CR2032 Pil"],
            'kutu_icerigi' => "1 adet sıvı seviye sensörü, dahili pil, koruma kabı, kullanım rehberi."
        ],
        [
            'id' => 6,
            'baslik' => "Konuşan Türkçe Dijital Kol Saati",
            'slug' => "konusan-turkce-saat",
            'kategori' => "Görme Desteği",
            'fiyat' => 290.00,
            'eski_fiyat' => 360.00,
            'stok' => 65,
            'resim' => "assets/images/konusan-turkce-saat.jpg",
            'ozet' => "Tek tuşa basıldığında saati ve tarihi tane tane Türkçe seslendiren, alarmı ve saat başı bildirimi bulunan yüksek kontrastlı dijital saat.",
            'aciklama' => "Görme kısıtlılığı ve yaşa bağlı görme kaybı olan kullanıcılar için tasarlanan bu saat, ön yüzündeki geniş sarı tuşa tek dokunuşla geçerli saati ve günü yüksek sesle Türkçe anons eder. Büyük rakamlı LCD ekranı az görenler için maksimum kontrast sağlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Konuşan Türkçe dijital kol saati. Fiyatı iki yüz doksan Türk lirası. Saati ve dakikayı net Türkçe seslendirir.",
            'ozellikler' => ["Berrak ve Tane Tane Türkçe Seslendirme", "Büyük Sarı Dokunsal Konuşma Tuşu", "Saat Başı Otomatik Sesli Bildirim Özelliği", "Ayarlanabilir Ses Seviyesi (Yüksek/Orta)"],
            'kutu_icerigi' => "Konuşan dijital saat, medikal silikon kordon, yedek pil, kullanım kılavuzu."
        ],
        [
            'id' => 7,
            'baslik' => "Braille Kabartma Şerit Etiketleme Cihazı",
            'slug' => "braille-serit-etiketleyici",
            'kategori' => "Görme Desteği",
            'fiyat' => 440.00,
            'eski_fiyat' => 540.00,
            'stok' => 40,
            'resim' => "assets/images/braille-serit-etiketleyici.jpg",
            'ozet' => "Baharatlık, ilaç kutusu, giysi ve dosya gibi ev eşyalarını etiketlemek için yapışkanlı plastik şeritlere Braille alfabesi basan pratik el aleti.",
            'aciklama' => "Görme engellilerin ev içi düzenini ve bağımsızlığını en üst seviyeye taşıyan etiketleme aleti. Üzerindeki kadran harf harf çevrilerek standart Braille kabartması kendinden yapışkanlı 9mm ve 12mm plastik bantlara kabartılır. Elektrik veya pil gerektirmez, tamamen mekanik ve ömürlüktür.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Braille şerit etiketleyici el cihazı. Fiyatı dört yüz kırk Türk lirası. İlaç ve ev eşyalarını Braille etiketlemeyi sağlar.",
            'ozellikler' => ["Standart 6 Nokta Braille Kabartma Matrisi", "Pil veya Şarj Gerektirmeyen Mekanik Sistem", "Dahili Şerit Kesici Bıçak", "9mm ve 12mm Yapışkanlı Bant Desteği"],
            'kutu_icerigi' => "Braille etiketleme el cihazı, 2 rulo kabartma bandı, alfabe şablonu."
        ],
        [
            'id' => 8,
            'baslik' => "Yüksek Kontrastlı LED Aydınlatmalı Elektronik Büyüteç",
            'slug' => "led-dijital-buyutec",
            'kategori' => "Görme Desteği",
            'fiyat' => 780.00,
            'eski_fiyat' => 950.00,
            'stok' => 35,
            'resim' => "assets/images/led-dijital-buyutec.jpg",
            'ozet' => "Sarı/Siyah ve Beyaz/Siyah gibi 7 farklı renk modu, 2x-32x büyütme oranı ve dondurma fonksiyonu olan taşınabilir dijital cep büyüteci.",
            'aciklama' => "Sarı nokta hastalığı (makula dejenerasyonu), glokom veya katarakt nedeniyle kitap ve gazete okumakta zorlanan bireyler için tasarlanmıştır. 4.3 inç HD ekranı üzerinde metinleri 32 kata kadar büyütür; ters kontrast moduyla gözü yormadan okuma sağlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "LED aydınlatmalı elektronik cep büyüteci. Fiyatı yedi yüz seksen Türk lirası. 32 kata kadar net büyütme ve yüksek kontrast sunar.",
            'ozellikler' => ["4.3 inç Yüksek Çözünürlüklü Yansıma Önleyici Ekran", "2x ile 32x Arası Sürekli Dijital Yakınlaştırma", "7 Farklı Yüksek Kontrastlı Renk Modu", "Görüntü Dondurma ve Saklama Hafızası"],
            'kutu_icerigi' => "Dijital büyüteç, koruma kılıfı, şarj adaptörü, temizleme bezi."
        ],
        [
            'id' => 9,
            'baslik' => "Sesli Renk ve Işık Tonu Tanıma Cihazı",
            'slug' => "sesli-renk-tanima-cihazi",
            'kategori' => "Görme Desteği",
            'fiyat' => 920.00,
            'eski_fiyat' => 1150.00,
            'stok' => 25,
            'resim' => "assets/images/sesli-renk-tanima-cihazi.jpg",
            'ozet' => "Kıyafetlerin ve eşyaların üzerine dokundurulduğunda rengini ve odadaki ışık seviyesini Türkçe seslendiren cep tipi optik dedektör.",
            'aciklama' => "Görme engellilerin tek başına giysi kombini yapmasını, eşyalarını ayırt etmesini ve odada ışığın açık kalıp kalmadığını kontrol etmesini sağlar. 150'den fazla renk tonunu algılar ve 'Açık Mavi', 'Koyu Gri', 'Bordo' gibi ayrıntılı olarak Türkçe söyler.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Sesli renk ve ışık tanıma cihazı. Fiyatı dokuz yüz yirmi Türk lirası. Kıyafet renklerini ve ışık seviyesini seslendirir.",
            'ozellikler' => ["150+ Renk Tonunu Anlık Algılama", "Oda Işığı ve Aydınlık Seviyesi Ölçümü", "Yüksek Kaliteli Türkçe Sesli Çıkış", "Kompakt Cep Boyutu ve Kulaklık Girişi"],
            'kutu_icerigi' => "Renk tanıma cihazı, stereo kulaklık, taşıma ipi, şarj kablosu."
        ],
        [
            'id' => 10,
            'baslik' => "Dokunsal Braille İşaretli Ahşap Zeka ve Satranç Seti",
            'slug' => "dokunsal-braille-satranc",
            'kategori' => "Görme Desteği",
            'fiyat' => 380.00,
            'eski_fiyat' => 480.00,
            'stok' => 45,
            'resim' => "assets/images/dokunsal-braille-satranc.jpg",
            'ozet' => "Siyah karelerin kabartmalı, beyaz karelerin pürüzsüz olduğu, taşların dokunarak tanındığı delikli kilitli ahşap satranç seti.",
            'aciklama' => "Görme engelli ve gören bireylerin birlikte eşit şartlarda satranç oynamasını sağlar. Karelerin merkezindeki kilit yuvaları sayesinde taşlar dokunurken devrilmez. Siyah taşların üzerinde belirgin pirinç kabartma noktalar yer alır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Dokunsal Braille ahşap satranç seti. Fiyatı üç yüz seksen Türk lirası. Taşlar dokunarak devrilmeden oynanır.",
            'ozellikler' => ["Kareleri Dokunsal Olarak Ayrıştırılmış Ahşap Tahta", "Devrilmeyi Önleyen Kilitli Delikli Yuvalar", "Siyah ve Beyaz Taşları Ayıran Dokusal İşaretler", "Masif Doğal Ahşap İşçilik"],
            'kutu_icerigi' => "Kilit yuvalı ahşap satranç tahtası, 32 adet dokunsal taş, Braille kurallar föyü."
        ],
        [
            'id' => 11,
            'baslik' => "Flaşörlü ve Titreşimli Akıllı Kapı Zili & Alarm Kiti",
            'slug' => "isitme-alarm-kiti",
            'kategori' => "İşitme Desteği",
            'fiyat' => 890.00,
            'eski_fiyat' => 1100.00,
            'stok' => 30,
            'resim' => "assets/images/isitme-alarm-kiti.jpg",
            'ozet' => "İşitme engelli bireyler için 360 derece LED flaşörlü baz istasyonu ve bileğe güçlü titreşim gönderen şık akıllı bileklikten oluşan kapı ve alarm kiti.",
            'aciklama' => "HeroVibes Akıllı Alarm Kiti, işitme engelli kullanıcıların evlerinde hiçbir zil veya acil durum uyarısını kaçırmamasını sağlar. Zil çalındığında ana istasyon 360 derece flaşör yakarken, kullanıcının kolundaki titreşimli bilekliğe anında güçlü haptik sinyal gönderir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Flaşörlü ve titreşimli akıllı kapı zili ve alarm kiti. Fiyatı sekiz yüz doksan Türk lirası. Işıklı ve titreşimli anlık uyarı sunar.",
            'ozellikler' => ["360 Derece Parlak LED Strobe Flaşör", "Kablosuz Haptik Titreşimli Akıllı Bileklik", "150 Metre Güçlü Çekim Menzili", "IP65 Suya Dayanıklı Dış Kapı Butonu", "Duman ve Yangın Alarmlarıyla Eşleşebilir"],
            'kutu_icerigi' => "1 adet LED baz istasyonu, 1 adet titreşimli akıllı bileklik, 1 adet dış zil butonu, montaj kiti."
        ],
        [
            'id' => 12,
            'baslik' => "Yastık Altı Titreşimli ve Flaşörlü Dijital Çalar Saat",
            'slug' => "titresimli-yatak-saati",
            'kategori' => "İşitme Desteği",
            'fiyat' => 460.00,
            'eski_fiyat' => 580.00,
            'stok' => 50,
            'resim' => "assets/images/titresimli-yatak-saati.jpg",
            'ozet' => "Yastık veya yatak altına konan güçlü titreşim motorlu diski ve flaşörlü ekranıyla ağır işitenleri ve sağırları güvenle uyandıran saat.",
            'aciklama' => "Sesli alarmları duyamayan bireyler için derin uykudan bile sarsıntıyla uyandıran özel vibrasyon pedine sahiptir. Kablolu titreşim pedi yastığın altına yerleştirilir, alarm saatinde tüm yatağa hafif ama uyandırıcı bir titreşim yayar. İsteğe bağlı olarak eşlik eden parlak beyaz flaşör LED mevcuttur.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Yastık altı titreşimli dijital çalar saat. Fiyatı dört yüz altmış Türk lirası. Yatağa titreşim vererek güvenle uyandırır.",
            'ozellikler' => ["Yastık Altı Güçlü Haptik Titreşim Pedi", "Aşırı Parlak Beyaz Flaşör Işık Desteği", "Büyük Rakamlı Arkadan Aydınlatmalı LED Ekran", "Elektrik Kesintisine Karşı Pil Yedeklemesi"],
            'kutu_icerigi' => "Dijital ana saat ünitesi, titreşim pedi, adaptör, kullanım kılavuzu."
        ],
        [
            'id' => 13,
            'baslik' => "Işıklı ve Haptik Titreşimli Bebek Ağlama Takip Cihazı",
            'slug' => "bebek-aglama-sensoru",
            'kategori' => "İşitme Desteği",
            'fiyat' => 720.00,
            'eski_fiyat' => 890.00,
            'stok' => 35,
            'resim' => "assets/images/bebek-aglama-sensoru.jpg",
            'ozet' => "İşitme engelli ebeveynler için bebek odasındaki ağlama ve sesleri algılayıp ebeveyn ünitesine renkli ışık ve titreşimle ileten akıllı telsiz.",
            'aciklama' => "İşitme engelli annelerin ve babaların bebeklerini uyurken veya odadayken anlık takip etmesini sağlar. Akıllı ses frekansı filtresi odadaki normal sesleri eler, sadece bebek ağlamasını algıladığında ebeveynin yanındaki taşınabilir alıcıya titreşim ve pembe/mavi görsel ikaz gönderir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Işıklı ve titreşimli bebek ağlama takip cihazı. Fiyatı yedi yüz yirmi Türk lirası. Bebek ağladığında titreşim ve flaşörle uyarır.",
            'ozellikler' => ["Yapay Zeka Destekli Bebek Ağlama Filtresi", "Titreşimli ve Renkli LED'li Ebeveyn Taşınabilir Alıcısı", "300 Metre Güvenli Kablosuz Menzil", "Şarj Edilebilir Lityum Batarya"],
            'kutu_icerigi' => "Bebek odası mikrofon ünitesi, ebeveyn titreşim alıcısı, şarj kabloları."
        ],
        [
            'id' => 14,
            'baslik' => "Kemik İletimli (Bone Conduction) Kablosuz Bluetooth Kulaklık",
            'slug' => "kemik-iletimli-kulaklik",
            'kategori' => "İşitme Desteği",
            'fiyat' => 1150.00,
            'eski_fiyat' => 1400.00,
            'stok' => 40,
            'resim' => "assets/images/kemik-iletimli-kulaklik.jpg",
            'ozet' => "Kulak kanalını kapatmadan elmacık kemikleri üzerinden iç kulağa ses ileten, iletim tipi işitme kaybı olanlar ve açık kulak konforu arayanlar için kulaklık.",
            'aciklama' => "Dış ve orta kulaktaki hasarları baypas ederek doğrudan kokleaya (iç kulak) ses titreşimleri gönderir. Kulak içine girmediği için işitme cihazı kullanan bireyler tarafından cihazla aynı anda takılabilir; açık kulak yapısı sayesinde sokakta yürürken dış sesler duyulmaya devam eder.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Kemik iletimli kablosuz Bluetooth kulaklık. Fiyatı bin yüz elli Türk lirası. Kulak içine girmeden kemik üzerinden ses iletir.",
            'ozellikler' => ["Elmacık Kemiği Titreşimiyle Doğrudan İç Kulak İletimi", "Açık Kulak Ergonomik Tasarım", "IP67 Suya ve Tere Dayanıklı Titanyum Çerçeve", "8 Saat Kesintisiz Müzik ve Telefon Görüşmesi"],
            'kutu_icerigi' => "Kemik iletimli kulaklık, manyetik şarj kablosu, gürültü önleyici kulak tıkaçları, kılıf."
        ],
        [
            'id' => 15,
            'baslik' => "Yüksek Parlaklıkta Strobe LED Görsel Duman ve Yangın Alarmı",
            'slug' => "gorsel-duman-yangin-dedektoru",
            'kategori' => "İşitme Desteği",
            'fiyat' => 580.00,
            'eski_fiyat' => 720.00,
            'stok' => 45,
            'resim' => "assets/images/gorsel-duman-yangin-dedektoru.jpg",
            'ozet' => "Duman veya yangın tehlikesinde 110 desibel sirenle birlikte tüm odayı aydınlatan 177 kandela yoğun flaşör ışığı çakan ev güvenlik dedektörü.",
            'aciklama' => "İşitme engelli bireylerin ev güvenliğinde hayati önem taşıyan bir yaşam koruma cihazıdır. Yoğun duman algılandığında sıradan alarmların aksine gözü uykudan dahi kamaştıracak güçte strobe flaş patlamaları yaparak tahliyeyi sağlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Görsel duman ve yangın dedektörü. Fiyatı beş yüz seksen Türk lirası. Yangın anında yoğun flaşör ışıkla odayı uyarır.",
            'ozellikler' => ["177 Candela Yüksek Parlaklıkta Strobe LED Flaşör", "Optik Duman Algılama Sensörü", "10 Yıl Ömürlü Dahili Lityum Pil", "Test ve Sessize Alma Büyük Butonu"],
            'kutu_icerigi' => "Görsel duman dedektörü, tavan montaj plakası, vidalar, test sertifikası."
        ],
        [
            'id' => 16,
            'baslik' => "Sabit ve Akıllı Telefon Çağrı Flaşörü",
            'slug' => "telefon-cagri-flasoru",
            'kategori' => "İşitme Desteği",
            'fiyat' => 240.00,
            'eski_fiyat' => 310.00,
            'stok' => 60,
            'resim' => "assets/images/telefon-cagri-flasoru.jpg",
            'ozet' => "Telefon çaldığında yanıp sönen parlak döner flaşör ışığı ve isteğe bağlı titreşim pediyle çağrı kaçırmayı engelleyen ikaz cihazı.",
            'aciklama' => "Gelen aramaları duymayan yaşlılar ve işitme engelliler için telefon hattına veya akıllı telefona Bluetooth ile bağlanır. Telefon zili çaldığında oda tavanına vuran parlak beyaz ışık halkaları yayar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Telefon çağrı flaşörü. Fiyatı iki yüz kırk Türk lirası. Telefon çaldığında güçlü ışıkla uyarır.",
            'ozellikler' => ["Ultra Parlak LED Flaşör Çakar Sistemi", "Hem Sabit Telefon Hem Bluetooth Akıllı Telefon Desteği", "Pil Gerektirmeyen Hat Beslemesi"],
            'kutu_icerigi' => "Telefon flaşör ünitesi, telefon bağlantı kablosu, kılavuz."
        ],
        [
            'id' => 17,
            'baslik' => "Gürültü Filtreli Kompakt Dijital Ses Yükseltici",
            'slug' => "kisisel-ses-yukseltici",
            'kategori' => "İşitme Desteği",
            'fiyat' => 850.00,
            'eski_fiyat' => 1050.00,
            'stok' => 30,
            'resim' => "assets/images/kisisel-ses-yukseltici.jpg",
            'ozet' => "Sohbetlerde ve TV izlerken insan seslerini netleştirip arka plan gürültülerini filtreleyen hafif şarjlı ses yükseltici.",
            'aciklama' => "Hafif ve orta derece işitme kaybı yaşayanların kalabalık ortamlarda konuşmaları kaçırmaması için tasarlanmıştır. Yönlü mikrofonu karşıdaki konuşmacının sesini berraklaştırır, ortamdaki çatal-bıçak ve motor uğultusunu bastırır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Kompakt dijital ses yükseltici. Fiyatı sekiz yüz elli Türk lirası. İnsan seslerini netleştirir, gürültüyü filtreler.",
            'ozellikler' => ["Dijital Çift Mikrofonlu Yönsel Ses Yakalama", "Arka Plan Uğultusu ve Çınlama Önleme", "Şarj Edilebilir 20 Saatlik Batarya", "Farklı Kulak Boylarına Uygun 6 Çift Yumuşak Uç"],
            'kutu_icerigi' => "Ses yükseltici cihaz, şarj kutusu, kordon klipsi, 6 adet silikon uç."
        ],
        [
            'id' => 18,
            'baslik' => "Portatif Titreşimli Kapı Tıklama Algılayıcı",
            'slug' => "kapi-tiklama-sensoru",
            'kategori' => "İşitme Desteği",
            'fiyat' => 310.00,
            'eski_fiyat' => 390.00,
            'stok' => 50,
            'resim' => "assets/images/kapi-tiklama-sensoru.jpg",
            'ozet' => "Otel, yurt veya oda kapısına vantuzla yapıştırılan, biri kapıyı vurduğunda cepteki alıcıya titreşim gönderen seyahat tipi dedektör.",
            'aciklama' => "İşitme engelli bireylerin otel odalarında veya misafirlikte kapı çalınmasını kaçırmamasını sağlar. Kapının iç yüzeyine saniyeler içinde vantuzla takılır, vurma titreşimini algılayıp cebe konan küçük alıcıyı titretir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Portatif kapı tıklama algılayıcı. Fiyatı üç yüz on Türk lirası. Kapı çalındığında cepteki cihazı titretir.",
            'ozellikler' => ["Kapı Yüzeyi Titreşim Hassasiyet Ayarı", "Cepte Taşınan Kompakt Titreşim Alıcısı", "Seyahat Tipi Hafif ve Kablosuz Tasarım"],
            'kutu_icerigi' => "Kapı sensörü ünitesi, cep titreşim modülü, taşıma çantası."
        ],
        [
            'id' => 19,
            'baslik' => "Tek El Kullanımına Uygun Ergonomik Mutfak Seti",
            'slug' => "ergonomik-mutfak-seti",
            'kategori' => "Ortopedik Destek",
            'fiyat' => 480.00,
            'eski_fiyat' => 590.00,
            'stok' => 42,
            'resim' => "assets/images/ergonomik-mutfak-seti.jpg",
            'ozet' => "Kaydırmaz vakumlu tabana sahip çok işlevli hazırlama tahtası, paslanmaz tutucu kıskaçlar ve tek elle sebze/meyve soymayı sağlayan adaptif modüller.",
            'aciklama' => "Hemiparezi, inme sonrası iyileşme süreci veya tek kol amputasyonu yaşayan bireylerin mutfakta kimseye ihtiyaç duymadan güvenle yemek hazırlayabilmesi için tasarlanmıştır. Güçlü silikon vakum tabanı mutfak tezgahına yapışır ve milimetre oynamaz. Paslanmaz çelik tutucu çiviler ve ayarlanabilir köşe kıskaçları sayesinde gıdalar sabitlenir; tek elle zahmetsizce doğranır veya soyulur.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Tek el kullanımına uygun ergonomik mutfak seti. Fiyatı dört yüz seksen Türk lirası. Vakumlu tabanıyla tek elle güvenli yemek hazırlamayı sağlar.",
            'ozellikler' => ["Güçlü Silikon Vakumlu Tezgah Tabanı", "Paslanmaz Çelik Gıda Sabitleme Çivileri", "Entegre Tek El Sebze Soyma Aparatı", "Bulaşık Makinesinde Yıkanabilir Antibakteriyel Yüzey", "Ergoterapi ve Fizik Tedavi Uzmanları Onaylı"],
            'kutu_icerigi' => "Vakumlu ana kesme/hazırlama platformu, 2 adet paslanmaz sabitleme kıskacı, temizleme fırçası, kullanım rehberi."
        ],
        [
            'id' => 20,
            'baslik' => "Kolay Tutuşlu ve Kaydırmaz Tabanlı Çatal-Kaşık Seti",
            'slug' => "catal-kasik-seti",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 220.00,
            'eski_fiyat' => 280.00,
            'stok' => 75,
            'resim' => "assets/images/catal-kasik-seti.jpg",
            'ozet' => "Eklem romatizması, Parkinson el titremesi ve kavrama güçlüğü olan bireyler için ağırlık dengeli, kalın yivli silikon saplı adaptif çatal-kaşık seti.",
            'aciklama' => "Parkinson kaynaklı el titremelerini ve artrit ağrılarını absorbe etmek üzere özel olarak ağırlaştırılmış bu adaptif çatal-kaşık seti, yemek yemeyi yeniden bağımsız ve keyifli bir deneyime dönüştürür. Kalınlaştırılmış medikal yivli silikon gövdesi avuç içine tam oturur.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Kolay tutuşlu ve kaydırmaz tabanlı çatal kaşık seti. Fiyatı iki yüz yirmi Türk lirası. El titremesi ve kavrama güçlüğü olanlar için özel ergonomik gövdelidir.",
            'ozellikler' => ["Ağırlık Dengeli Titreme Absorbe Eden Gövde", "Kalınlaştırılmış Kaydırmaz Medikal Silikon Sap", "Gıda Sınıfı 304 Paslanmaz Çelik Başlıklar", "Lateks ve Ftalat İçermez", "Otoklav ve Bulaşık Makinesi Uyumlu"],
            'kutu_icerigi' => "1 adet adaptif kaşık, 1 adet adaptif çatal, hijyenik taşıma kılıfı."
        ],
        [
            'id' => 21,
            'baslik' => "Parkinson ve El Titremesini Dengeleyen Aktif Haptik Kaşık",
            'slug' => "parkinson-titreme-kasigi",
            'kategori' => "Ortopedik Destek",
            'fiyat' => 1680.00,
            'eski_fiyat' => 1990.00,
            'stok' => 18,
            'resim' => "assets/images/parkinson-titreme-kasigi.jpg",
            'ozet' => "İçindeki mikro jiroskop ve motorlar sayesinde el titrediğinde başlığı ters yönde hareket ettirerek çorba ve yemeklerin dökülmesini %85 engelleyen kaşık.",
            'aciklama' => "Esansiyel tremor ve Parkinson hastalarında yemek sırasında yaşanan dökülme ve utanç duygusunu ortadan kaldıran yüksek teknoloji bir ergoterapi ürünüdür. Dahili sensörleri elin titreme yönünü saniyede 500 kez ölçer ve kaşık ucunu havada sabit tutar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Parkinson ve titreme dengeleyici akıllı kaşık. Fiyatı bin altı yüz seksen Türk lirası. El titremesini dengeleyerek yemeğin dökülmesini önler.",
            'ozellikler' => ["Mikro Jiroskopik Aktif Titreme Dengeleme Motoru", "Yiyecek Dökülmesini %85'e Varan Oranda Engelleme", "Değiştirilebilir Çatal ve Kaşık Başlıkları", "Manyetik Şarj İstasyonu ve 3 Gün Pil Ömrü"],
            'kutu_icerigi' => "Aktif jiroskopik sap, 1 adet derin kaşık başlığı, 1 adet çatal başlığı, şarj istasyonu."
        ],
        [
            'id' => 22,
            'baslik' => "Tek Elle Düğme İlikleme ve Fermuar Çekme Destek Çubuğu",
            'slug' => "fermuar-ve-dugme-aparati",
            'kategori' => "Ortopedik Destek",
            'fiyat' => 140.00,
            'eski_fiyat' => 180.00,
            'stok' => 90,
            'resim' => "assets/images/fermuar-ve-dugme-aparati.jpg",
            'ozet' => "Parmaklarını bükemeyen, felçli veya tek kolunu kullanan bireyler için gömlek düğmelerini ve pantolon fermuarlarını tek elle kapatan tel aparat.",
            'aciklama' => "Giyinme bağımsızlığını geri kazandıran pratik bir yardımcıdır. Tel halka ilikten geçirilip düğmeyi yakalar ve geri çekerek kumaşın içinden tek hamlede geçirir. Arka ucundaki çengel ise dar fermuarları kavramaya yarar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Tek elle düğme ilikleme ve fermuar aparatı. Fiyatı yüz kırk Türk lirası. Gömlek düğmelerini tek elle kolayca kapatır.",
            'ozellikler' => ["Çelik Tel Düğme Yakalama Mekanizması", "Genişletilmiş Kaydırmaz Ahşap/Silikon Gövde", "Kıyafet Kumaşlarına Zarar Vermeyen Yuvarlatılmış Uçlar"],
            'kutu_icerigi' => "1 adet ergonomik düğme ilikleyici ve fermuar aparatı."
        ],
        [
            'id' => 23,
            'baslik' => "Eğilmeden Çorap Giydirme ve Ayakkabı Çekecek Seti",
            'slug' => "corap-giydirme-aparati",
            'kategori' => "Ortopedik Destek",
            'fiyat' => 190.00,
            'eski_fiyat' => 240.00,
            'stok' => 70,
            'resim' => "assets/images/corap-giydirme-aparati.jpg",
            'ozet' => "Bel fıtığı, kalça protezi olanlar ve eğilme kısıtlılığı yaşayanlar için çorabı ayak parmaklarına dokunmadan giydiren esnek kavisli aparat.",
            'aciklama' => "Belini 90 dereceden fazla bükmesi yasak olan ameliyat sonrası hastalar ve yaşlılar için idealdir. Çorap plastik kalıba geçirilir, ayak kalıbın içine sokulduktan sonra uzun iplerinden çekilerek çorap bacağa kusursuz oturur.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Çorap giydirme ve çekecek aparatı. Fiyatı yüz doksan Türk lirası. Eğilmeden tek başına çorap giymeyi sağlar.",
            'ozellikler' => ["Esnek Ayak Kavisli Yumuşak Polimer Gövde", "Ayarlanabilir Uzun Çekme İpleri", "Çorabın Kaymasını Önleyen Arka Sürtünme Pedi"],
            'kutu_icerigi' => "1 adet çorap giydirme aparatı, 1 adet 60 cm uzun metal çekecek."
        ],
        [
            'id' => 24,
            'baslik' => "Tekerlekli Sandalye İçin Basınç Azaltıcı Jel Minder",
            'slug' => "basinc-azaltici-jel-minder",
            'kategori' => "Ortopedik Destek",
            'fiyat' => 420.00,
            'eski_fiyat' => 520.00,
            'stok' => 40,
            'resim' => "assets/images/basinc-azaltici-jel-minder.jpg",
            'ozet' => "Uzun süreli oturmada bası yarası (dekübit) oluşumunu engelleyen, ağırlığı homojen dağıtan petek dokulu medikal jel oturma minderi.",
            'aciklama' => "Tekerlekli sandalye kullanıcıları ve felçli bireylerin kuyruk sokumu üzerindeki basıncı sıfıra indirir. Nefes alan petekli silikon jel yapısı terlemeyi önler, kan dolaşımını rahatlatır. Çıkarılabilir yıkanabilir fermuarlı kılıfa sahiptir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Basınç azaltıcı medikal jel minder. Fiyatı dört yüz yirmi Türk lirası. Bası yaralarını önler ve oturma konforu sağlar.",
            'ozellikler' => ["Petek Dokulu Ağırlık Dağıtıcı Medikal Jel", "Kuyruk Sokumu Boşluklu Ergonomik Form", "Hava Alan Terletmeyen 3D File Kılıf", "Kaydırmaz Alt Zemin Kaplaması"],
            'kutu_icerigi' => "Medikal jel minder, fermuarlı yıkanabilir koruma kılıfı."
        ],
        [
            'id' => 25,
            'baslik' => "Eklem ve Artrit Ağrıları İçin Açık Parmaklı Kompresyon Eldiveni",
            'slug' => "ergonomik-kompresyon-eldiveni",
            'kategori' => "Ortopedik Destek",
            'fiyat' => 160.00,
            'eski_fiyat' => 210.00,
            'stok' => 85,
            'resim' => "assets/images/ergonomik-kompresyon-eldiveni.jpg",
            'ozet' => "Ellerdeki kan dolaşımını artıran, şişlik ve eklem sertliğini hafifleten, dokunmatik ekran kullanımına uygun açık parmaklı medikal eldiven.",
            'aciklama' => "Romatoid artrit ve karpal tünel sendromu olanların parmak eklemlerine hafif ve sürekli kompresyon uygulayarak ağrıyı dindirir. Açık parmak tasarımı telefon kullanırken, yazı yazarken veya yemek yaparken hareket serbestliği sunar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Açık parmaklı kompresyon eldiveni. Fiyatı yüz altmış Türk lirası. El eklem ağrılarını ve şişliği azaltır.",
            'ozellikler' => ["Hafif Terapötik Kompresyon Basıncı", "Nefes Alan Pamuk ve Spandeks Karışımı Kumaş", "Telefon ve Dokunmatik Ekran Uyumlu Açık Parmak Uçları"],
            'kutu_icerigi' => "1 çift (sağ ve sol) kompresyon eldiveni, beden tablosu."
        ],
        [
            'id' => 26,
            'baslik' => "Ergonomik Eğimli ve Jel Dolgulu Klavye-Bilek Destek Pedi",
            'slug' => "egimli-klavye-kol-destegi",
            'kategori' => "Ortopedik Destek",
            'fiyat' => 210.00,
            'eski_fiyat' => 270.00,
            'stok' => 60,
            'resim' => "assets/images/egimli-klavye-kol-destegi.jpg",
            'ozet' => "Karpal tünel sendromunu ve bilek zorlanmasını engelleyen, hafızalı jel dolgulu ve masa kenarına kilitlenen ergonomik bilek pedi.",
            'aciklama' => "Bilgisayar başında uzun süre çalışan veya eklem kısıtı olan bireylerin bilek açısını doğal nötr pozisyonda tutar. Bilek kemiklerine binen ağırlığı yumuşatır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Ergonomik eğimli jel klavye destek pedi. Fiyatı iki yüz on Türk lirası. Bilek zorlanmasını ve karpal tüneli önler.",
            'ozellikler' => ["Medikal Sınıf Hafızalı Jel İç Dolgu", "Kaymayı Engelleyen Poliüretan Alt Yüzey", "Leke Tutmayan ve Kolay Silinen İpeksi Kumaş"],
            'kutu_icerigi' => "1 adet klavye bilek pedi, 1 adet mouse bilek desteği."
        ],
        [
            'id' => 27,
            'baslik' => "Döner Başlıklı Manyetik Uzanma ve Yerden Alma Maşası",
            'slug' => "teleskopik-uzanma-masasi",
            'kategori' => "Ortopedik Destek",
            'fiyat' => 175.00,
            'eski_fiyat' => 230.00,
            'stok' => 75,
            'resim' => "assets/images/teleskopik-uzanma-masasi.jpg",
            'ozet' => "Yere eğilmeden veya yüksek raflara uzanmadan anahtar, kumanda, bardak gibi eşyaları tek parmak tetiğiyle kavrayan 80 cm hafif maşa.",
            'aciklama' => "Tekerlekli sandalye kullananlar ve bel kısıtlılığı olanlar için ekstra bir kol görevi görür. Uç kısmındaki güçlü mıknatıs yere düşen iğne, anahtar ve madeni paraları anında çeker. Kıskaç uçları kaydırmaz silikon kaplıdır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Döner başlıklı uzanma ve alma maşası. Fiyatı yüz yetmiş beş Türk lirası. Eğilmeden yerdeki ve yüksekteki eşyaları tutar.",
            'ozellikler' => ["360 Derece Dönebilen Kıskaç Başlığı", "Küçük Metal Eşyalar İçin Dahili Güçlü Mıknatıs", "Hafif ve Paslanmaz Alüminyum Gövde (220g)", "Ergonomik Tabanca Tipi Tetik Mekanizması"],
            'kutu_icerigi' => "1 adet 80 cm uzanma maşası, asma halkası."
        ],
        [
            'id' => 28,
            'baslik' => "360 Derece Dönen Otomobil ve Koltuk Transfer Destek Diski",
            'slug' => "doner-transfer-minderi",
            'kategori' => "Ortopedik Destek",
            'fiyat' => 290.00,
            'eski_fiyat' => 370.00,
            'stok' => 45,
            'resim' => "assets/images/doner-transfer-minderi.jpg",
            'ozet' => "Otomobile binerken veya sandalyeden kalkarken kalça ve omurgayı zorlamadan vücudun zahmetsizce 360 derece dönmesini sağlayan döner disk.",
            'aciklama' => "Kalça ameliyatı geçirmiş hastalar, inme sonrası transfer güçlüğü yaşayanlar ve yaşlıların otomobil koltuğuna oturup bacaklarını içeri almasını inanılmaz derecede kolaylaştırır. Bilyeli rulmanlı merkezi sürtünmeyi sıfıra indirir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Döner koltuk transfer minderi. Fiyatı iki yüz doksan Türk lirası. Arabaya binerken dönmeyi kolaylaştırır.",
            'ozellikler' => ["360 Derece Akıcı Rulmanlı Dönüş Mekanizması", "135 kg'a Kadar Ağırlık Taşıma Kapasitesi", "Kaydırmaz Alt Taban ve Yumuşak Dolgulu Üst Zemin"],
            'kutu_icerigi' => "1 adet döner transfer minderi, taşıma çantası."
        ],
        [
            'id' => 29,
            'baslik' => "Ergonomik Tırtıl Kavanoz ve Şişe Açacağı",
            'slug' => "tirtil-acacak",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 195.00,
            'eski_fiyat' => 240.00,
            'stok' => 60,
            'resim' => "assets/images/tirtil-acacak.jpg",
            'ozet' => "Çocuklar, eklem romatizması ve el güçsüzlüğü yaşayanlar için kavanoz ve şişeleri zahmetsizce açan neşeli tırtıl formunda kaydırmaz silikon açacak.",
            'aciklama' => "HeroVibes Ergonomik Tırtıl Açacak, eklem ağrısı veya kas zayıflığı nedeniyle kavanoz kapağı açmakta zorlanan bireylerin günlük mutfak bağımsızlığını sağlar. Esnek ve kalın medikal silikon gövdesi, 2 cm ile 8.5 cm arasındaki tüm şişe ve kavanoz kapaklarına kilitlenir. Tırtılın boğumlu gövdesi gereken tork kuvvetini %60 azaltır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Ergonomik tırtıl kavanoz ve şişe açacağı. Fiyatı yüz doksan beş Türk lirası. Kuvvet gerektirmeden kapakları açmayı sağlar.",
            'ozellikler' => ["2 cm ile 8.5 cm Arası Evrensel Kapak Uyumu", "Gereken Gücü %60 Azaltan Tork Tasarımı", "BPA İçermeyen Gıda Sınıfı Hijyenik Silikon", "Bulaşık Makinesinde Yıkanabilir", "Çocuk ve Yaşlı Dostu Neşeli Tasarım"],
            'kutu_icerigi' => "1 adet ergonomik tırtıl açacak, ergoterapi kullanım kılavuzu."
        ],
        [
            'id' => 30,
            'baslik' => "Güçlendirilmiş Silikon Vakum Tabanlı Derin Yemek Tabağı",
            'slug' => "vakumlu-kaydirmaz-tabak",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 135.00,
            'eski_fiyat' => 170.00,
            'stok' => 80,
            'resim' => "assets/images/vakumlu-kaydirmaz-tabak.jpg",
            'ozet' => "Masaya güçlü vakumla kilitlenen, tek elle kaşıkla yemek yerken tabaktan yiyeceklerin taşmasını önleyen yüksek kenarlı kavisli tabak.",
            'aciklama' => "Tek elini kullanan bireylerin ve koordinasyon güçlüğü çeken çocukların tabağı tutmaya gerek kalmadan rahatça yemek yemesini sağlar. Tabağın bir tarafı yükseltilmiş olup yiyeceklerin kaşığa kolayca dolmasını sağlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Vakumlu kaydırmaz yemek tabağı. Fiyatı yüz otuz beş Türk lirası. Masaya yapışır, tek elle yemek yemeyi kolaylaştırır.",
            'ozellikler' => ["Masadan Ayrılmayan Güçlü Vakum Tabanı", "Kaşıklamayı Kolaylaştıran Yükseltilmiş Kavisli Kenar", "Mikrodalga ve Bulaşık Makinesi Güvenli"],
            'kutu_icerigi' => "1 adet vakum tabanlı kavisli tabak, vakum çıkarma kulakçığı."
        ],
        [
            'id' => 31,
            'baslik' => "Çift Kulplu ve Dökülme Önleyici Açılı İçecek Kupası",
            'slug' => "cift-kulplu-ergonomik-kupa",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 120.00,
            'eski_fiyat' => 160.00,
            'stok' => 90,
            'resim' => "assets/images/cift-kulplu-ergonomik-kupa.jpg",
            'ozet' => "İki elle kolayca kavranan geniş kulplu, başı geriye atmadan içmeyi sağlayan burun oyuntulu dökülmez kapaklı kupa.",
            'aciklama' => "Boyun fıtığı olanlar veya başını arkaya eğmekte zorlanan yaşlılar için burnu içine alacak şekilde özel kesilmiş açılı ağızlığa sahiptir. Çift kulp zayıf ellerin kupayı iki elle güvenle taşımasını sağlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Çift kulplu ergonomik içecek kupası. Fiyatı yüz yirmi Türk lirası. Başı geriye atmadan rahat içmeyi sağlar.",
            'ozellikler' => ["Geniş Parmak Aralıklı Çift Ergonomik Kulp", "Başı Eğmeyi Gerektirmeyen Burun Kesimli Kapak", "Dökülme Önleyici Valfli Ağızlık"],
            'kutu_icerigi' => "1 adet çift kulplu kupa, 1 adet damlatmaz kapak, 1 adet standart kapak."
        ],
        [
            'id' => 32,
            'baslik' => "L Tipi Açılı Ergonomik Saplı Paslanmaz Çelik Mutfak Bıçağı",
            'slug' => "acili-mutfak-bicagi",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 240.00,
            'eski_fiyat' => 300.00,
            'stok' => 50,
            'resim' => "assets/images/acili-mutfak-bicagi.jpg",
            'ozet' => "Bileği bükmeden yukarıdan aşağıya dik kuvvet uygulayarak ekmek ve sebzeleri zahmetsizce kesmeyi sağlayan dikey saplı bıçak.",
            'aciklama' => "Artritli bileklerde bıçakla kesme işlemi şiddetli ağrı yaratır. Bu ergonomik bıçak, sapı 90 derece dikey konumlandırarak tüm kesme kuvvetini koldan doğrudan aşağıya yönlendirir. Bilek düz kalır, ağrı oluşmaz.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "L tipi açılı ergonomik mutfak bıçağı. Fiyatı iki yüz kırk Türk lirası. Bileği bükmeden dik kuvvetle kesmeyi sağlar.",
            'ozellikler' => ["90 Derece Dik Ergonomik Sap Mimarisi", "Bilek Eklem Yükünü Sıfırlayan Tasarım", "Yüksek Kaliteli Paslanmaz Şef Bıçağı Çeliği"],
            'kutu_icerigi' => "1 adet dikey açılı şef bıçağı, koruyucu plastik kılıf."
        ],
        [
            'id' => 33,
            'baslik' => "Tezgaha Sabitlenen Vakumlu Meyve ve Sebze Soyma Aparatı",
            'slug' => "tek-el-soyucu-aparati",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 180.00,
            'eski_fiyat' => 230.00,
            'stok' => 55,
            'resim' => "assets/images/tek-el-soyucu-aparati.jpg",
            'ozet' => "Tezgaha vakumla yapışan, elinde tutmaya gerek kalmadan patates veya elmayı tek elle üzerinden geçirerek soyan pratik aparat.",
            'aciklama' => "Tek kolunu kullanan bireylerin patates, havuç, elma gibi sebze ve meyveleri bıçak tutmadan güvenle soymasını sağlar. Paslanmaz çift yönlü bıçağı her açıda kusursuz soyar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Tezgaha sabitlenen vakumlu sebze soyucu. Fiyatı yüz seksen Türk lirası. Tek elle sebze soymayı mümkün kılar.",
            'ozellikler' => ["Endüstriyel Güçte Vakumlu Tezgah Kilidi", "Çift Yönlü Paslanmaz Döner Soyma Bıçağı", "Kolay Sökülüp Temizlenen Modüler Başlık"],
            'kutu_icerigi' => "Vakumlu soyucu gövde, 2 adet yedek soyma bıçağı."
        ],
        [
            'id' => 34,
            'baslik' => "Sıvı ve Toz Taşmasını Engelleyen Geniş Ağızlı Silikon Huni Seti",
            'slug' => "dokulmez-silikon-huni-seti",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 95.00,
            'eski_fiyat' => 130.00,
            'stok' => 100,
            'resim' => "assets/images/dokulmez-silikon-huni-seti.jpg",
            'ozet' => "Şişe ve kavanozlara sıvı veya bakliyat aktarırken el titremesinden kaynaklı dökülmeleri önleyen katlanabilir geniş silikon huni seti.",
            'aciklama' => "El titremesi olan bireylerin mutfakta sıvı veya şeker dökerken etrafı kirletmesini engeller. Esnek ağzı şişe boğazına sıkıca oturur ve devrilmez.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Dökülme engelleyici silikon huni seti. Fiyatı doksan beş Türk lirası. Sıvı aktarırken taşmayı ve dökülmeyi önler.",
            'ozellikler' => ["Geniş Güvenlikli Dökme Havzası", "Yer Kaplamayan Katlanabilir Akordiyon Yapı", "Gıda Sınıfı Kokusuz Silikon"],
            'kutu_icerigi' => "3 farklı boyutta silikon huni, asma kancası."
        ],
        [
            'id' => 35,
            'baslik' => "Kesilebilir Yüksek Tutunmalı Çok Amaçlı Kaydırmaz Rulo Mat",
            'slug' => "kaydirmaz-dycem-rulo-mat",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 160.00,
            'eski_fiyat' => 210.00,
            'stok' => 70,
            'resim' => "assets/images/kaydirmaz-dycem-rulo-mat.jpg",
            'ozet' => "Masa, tepsi ve tezgah üzerine serildiğinde tabakların, bardakların ve eşyaların kaymasını tamamen durduran yüksek sürtünmeli medikal mat.",
            'aciklama' => "Ergoterapi kliniklerinin vazgeçilmez ürünüdür. Üzerine konan en ufak bir fincan dahi eğim verilse bile kaymaz. İstenilen ölçüde makasla kesilip tepsi içine veya masa örtüsü altına serilebilir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Çok amaçlı kaydırmaz rulo mat. Fiyatı yüz altmış Türk lirası. Tabak ve bardakların kaymasını tamamen durdurur.",
            'ozellikler' => ["Olağanüstü Yüksek Sürtünme Katsayısı", "Yapışkan veya Tutkal Bırakmayan Doğal Malzeme", "Suyla Yıkanıp Tekrar Tekrar Kullanılabilir"],
            'kutu_icerigi' => "1 rulo (40x100 cm) kaydırmaz medikal mat."
        ],
        [
            'id' => 36,
            'baslik' => "Tek Tuşla Kendi Kendine Dönen Otomatik Konserve Açacağı",
            'slug' => "otomatik-elektrikli-konserve-acici",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 310.00,
            'eski_fiyat' => 390.00,
            'stok' => 45,
            'resim' => "assets/images/otomatik-elektrikli-konserve-acici.jpg",
            'ozet' => "Konserve kutusunun üzerine bırakılıp tek düğmesine basıldığında 360 derece kendi dönerek keskin kenar bırakmadan kapağı açan robotik açıcı.",
            'aciklama' => "Eklem romatizması, felç veya zayıf el kuvvetine sahip kişilerin hiçbir bilek gücü harcamadan büyük konserveleri dahi açmasını sağlar. Kapağı pürüzsüz keser, el kesilmesini önler.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Otomatik elektrikli konserve açacağı. Fiyatı üç yüz on Türk lirası. Tek tuşla konserveleri kendi kendine açar.",
            'ozellikler' => ["Tek Dokunuşla Otomatik 360 Derece Kesim", "Keskin Olmayan Pürüzsüz Kapak Kenarı Bırakma", "Dahili Manyetik Kapak Tutucu", "Pilli Kablosuz Taşınabilir Tasarım"],
            'kutu_icerigi' => "Otomatik konserve açacağı, 2 adet pil, kullanım rehberi."
        ],
        [
            'id' => 37,
            'baslik' => "Kör Dilimleme ve Güvenli Parmak Koruma Kalkanı",
            'slug' => "parmak-koruyucu-dilimleyici",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 85.00,
            'eski_fiyat' => 115.00,
            'stok' => 110,
            'resim' => "assets/images/parmak-koruyucu-dilimleyici.jpg",
            'ozet' => "Az gören bireylerin ve el koordinasyon kısıtlılığı yaşayanların bıçakla sebze doğrarken parmaklarını kesmesini engelleyen paslanmaz çelik zırh.",
            'aciklama' => "Bıçak kullanan parmakların üzerine yüzük gibi takılan paslanmaz çelik koruma levhası, bıçağın kayması durumunda parmakları tamamen korur. Sebzenin üzerinde serbestçe kayar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Parmak koruyucu dilimleme kalkanı. Fiyatı seksen beş Türk lirası. Sebze doğrarken parmak kesilmelerini önler.",
            'ozellikler' => ["Her Parmağa Ayarlanabilen Esnek Yüzük Halkası", "Bıçak Darbelerine Dayanıklı Paslanmaz Çelik Kalkan", "Hafif ve Pürüzsüz Parlatılmış Yüzey"],
            'kutu_icerigi' => "1 adet paslanmaz çelik parmak koruma kalkanı."
        ],
        [
            'id' => 38,
            'baslik' => "Açılı Silikon Pipetli ve Kolay Açılır Termal Paslanmaz Şişe",
            'slug' => "esnek-pipetli-termal-suluk",
            'kategori' => "Günlük Yaşam",
            'fiyat' => 260.00,
            'eski_fiyat' => 330.00,
            'stok' => 65,
            'resim' => "assets/images/esnek-pipetli-termal-suluk.jpg",
            'ozet' => "Tek parmakla basıldığında otomatik fırlayan yumuşak silikon pipetli, çift katmanlı 12 saat sıcak/soğuk tutan tutma kulplu termos.",
            'aciklama' => "Yatakta yatan hastalar ve başını kaldırmakta zorlanan kişiler için açılı pipeti sayesinde şişeyi yukarı kaldırmadan içmeyi sağlar. Kapağı sızdırmazdır ve tek elle bas-aç düğmesiyle açılır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Esnek silikon pipetli termal suluk. Fiyatı iki yüz altmış Türk lirası. Şişeyi kaldırmadan rahatça su içmeyi sağlar.",
            'ozellikler' => ["304 Gıda Sınıfı Çift Duvar Vakumlu Paslanmaz Çelik", "Tek Tuşla Otomatik Açılan Hijyenik Kapak", "12 Saat Sıcak / 24 Saat Soğuk İzolasyonu"],
            'kutu_icerigi' => "500 ml paslanmaz termos suluk, yedek silikon pipet."
        ],
        [
            'id' => 39,
            'baslik' => "Kelebekli ve Kaydırmaz Emniyet Tutunma Barı",
            'slug' => "tutunma-bari",
            'kategori' => "Ev & Güvenlik",
            'fiyat' => 340.00,
            'eski_fiyat' => 420.00,
            'stok' => 45,
            'resim' => "assets/images/tutunma-bari.jpg",
            'ozet' => "Banyo ve koridorlarda düşmeleri önleyen, hastane soğukluğunu silen kelebek kabartmalı silikon kaplamalı dayanıklı emniyet tutunma barı.",
            'aciklama' => "Islak zeminlerde ve ayağa kalkma anlarında tam denge sağlayan HeroVibes Tutunma Barı, ev ortamındaki medikal kasveti kırmak için tasarlandı. Gövdesindeki kabartma kelebek dokusu ıslak elle tutulduğunda kaymayı tamamen engeller. 150 kg taşıma kapasitesine sahip paslanmaz çelik iç gövdeye sahiptir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Kelebekli ve kaydırmaz emniyet tutunma barı. Fiyatı üç yüz kırk Türk lirası. Banyo ve yaşam alanlarında düşmeyi önler.",
            'ozellikler' => ["150 kg Statik Taşıma Kapasitesi", "Kaydırmaz Dokulu Kelebek Silikon Kaplama", "Delme Gerektirmeyen Çift Güçlü Vakum ve Vida Seçeneği", "Paslanmaz Çelik 304 İç Destek Mili", "Antibakteriyel ve Su Tutmayan Yüzey"],
            'kutu_icerigi' => "1 adet tutunma barı, çift vakum başlığı, paslanmaz vida seti, montaj kılavuzu."
        ],
        [
            'id' => 40,
            'baslik' => "Yüzlerce Güçlü Vantuzlu Antibakteriyel Küvet ve Duş Paspası",
            'slug' => "kaydirmaz-banyo-matı",
            'kategori' => "Ev & Güvenlik",
            'fiyat' => 170.00,
            'eski_fiyat' => 220.00,
            'stok' => 80,
            'resim' => "assets/images/kaydirmaz-banyo-matı.jpg",
            'ozet' => "Duş teknesi ve fayanslara güçlü vakumla yapışan, üzerinde masaj yapan tahliye delikli kaydırmaz medikal banyo paspası.",
            'aciklama' => "Ev kazalarının %70'inin gerçekleştiği banyolarda ıslak sabunlu zeminlerde kayıp düşmeleri engeller. Üzerindeki yüzlerce tahliye deliği suyun birikmesini engeller, küf ve bakteri tutmaz.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Kaydırmaz banyo ve duş paspası. Fiyatı yüz yetmiş Türk lirası. Islak banyoda kaymayı ve düşmeyi önler.",
            'ozellikler' => ["200+ Güçlü Zemin Vantuz Kilidi", "Hızlı Su Tahliye Delikli Doku", "Antibakteriyel ve Küf Tutmayan Medikal PVC"],
            'kutu_icerigi' => "1 adet 100x40 cm banyo paspası."
        ],
        [
            'id' => 41,
            'baslik' => "Kaydırmaz Ayaklı ve Tahliye Delikli Alüminyum Banyo Sandalyesi",
            'slug' => "yukseklik-ayarli-dus-taburesi",
            'kategori' => "Ev & Güvenlik",
            'fiyat' => 540.00,
            'eski_fiyat' => 680.00,
            'stok' => 30,
            'resim' => "assets/images/yukseklik-ayarli-dus-taburesi.jpg",
            'ozet' => "Ayakta durmakta zorlanan yaşlılar ve engelliler için yüksekliği ayarlanabilir, paslanmaz hafif alüminyum ve ergonomik duş sandalyesi.",
            'aciklama' => "Yorulmadan oturarak güvenle duş almayı sağlar. Geniş oturma tablası anatomik kıvrımlıdır ve su tahliye delikleri mevcuttur. Dört ayağındaki kaydırmaz kauçuk pabuçlar ıslak seramikte sıfır kayma sağlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Yüksekliği ayarlı banyo duş sandalyesi. Fiyatı beş yüz kırk Türk lirası. Oturarak güvenle duş almayı sağlar.",
            'ozellikler' => ["6 Kademeli Yükseklik Ayarlama Mekanizması", "136 kg Taşıma Kapasiteli Paslanmaz Eloksallı Alüminyum", "Kaydırmaz Vakumlu Kauçuk Ayak Pabuçları"],
            'kutu_icerigi' => "Duş taburesi parçaları, alet gerektirmeyen montaj vidaları, kılavuz."
        ],
        [
            'id' => 42,
            'baslik' => "Yuvarlak Kapı Kollarını Kolay Bastırma Koluna Çeviren Adaptör",
            'slug' => "kapi-kolu-cevirme-adaptoru",
            'kategori' => "Ev & Güvenlik",
            'fiyat' => 115.00,
            'eski_fiyat' => 150.00,
            'stok' => 95,
            'resim' => "assets/images/kapi-kolu-cevirme-adaptoru.jpg",
            'ozet' => "Çevirmesi güç yuvarlak kapı kollarının üzerine takılarak dirsekle veya hafif dokunuşla açılmasını sağlayan esnek silikon manivela.",
            'aciklama' => "Ellerini yumruk yapamayan veya kavrama gücü kalmayan eklem hastalarının kapıları dirsekleriyle veya tek parmakla aşağı bastırarak açmasını sağlar. Kapıyı değiştirmeden uygulanır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Kapı kolu adaptörü. Fiyatı yüz on beş Türk lirası. Yuvarlak kapı kollarını kolay basılır hale getirir.",
            'ozellikler' => ["Alet Gerektirmeyen Esnek Geçmeli Tasarım", "Dirsekle Açmayı Sağlayan Uzatılmış Manivela", "Antibakteriyel ve Çatlamayan Silikon"],
            'kutu_icerigi' => "2 adet kapı kolu adaptörü."
        ],
        [
            'id' => 43,
            'baslik' => "Şarj Edilebilir Manyetik Hareket Sensörlü Koridor ve Merdiven LED'i",
            'slug' => "hareket-sensorlu-gece-led",
            'kategori' => "Ev & Güvenlik",
            'fiyat' => 145.00,
            'eski_fiyat' => 190.00,
            'stok' => 85,
            'resim' => "assets/images/hareket-sensorlu-gece-led.jpg",
            'ozet' => "Gece tuvalete kalkarken veya koridorda yürürken insan hareketini 3 metre önceden algılayıp gözü yormayan sıcak ışık yakan manyetik lamba.",
            'aciklama' => "Karanlıkta anahtar aramayı ve düşmeleri engeller. Arkasındaki 3M manyetik şerit sayesinde duvara, yatak kenarına veya dolap içine delme yapmadan yapıştırılır. Şarjı 2 ay gider.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Hareket sensörlü gece LED aydınlatması. Fiyatı yüz kırk beş Türk lirası. Gece kalktığınızda otomatik ışık yakar.",
            'ozellikler' => ["120 Derece Geniş Açılı Kızılötesi Hareket Sensörü", "Gözü Yormayan 3000K Sıcak Gün Işığı", "Manyetik Taban ile Sökülüp El Feneri Olarak Kullanım"],
            'kutu_icerigi' => "Manyetik sensörlü LED lamba, şarj kablosu, yapışkanlı metal plaka."
        ],
        [
            'id' => 44,
            'baslik' => "Hafif Alüminyum Taşınabilir 5 cm Eşik ve Basamak Rampası",
            'slug' => "katlanabilir-esik-rampasi",
            'kategori' => "Ev & Güvenlik",
            'fiyat' => 680.00,
            'eski_fiyat' => 850.00,
            'stok' => 25,
            'resim' => "assets/images/katlanabilir-esik-rampasi.jpg",
            'ozet' => "Balkon, banyo veya oda kapısı eşiklerini tekerlekli sandalye ve yürüteçler için sıfır engel haline getiren yivli alüminyum rampa.",
            'aciklama' => "Ev içindeki birkaç santimetrelik kapı eşikleri tekerlekli sandalyeler için aşılması imkansız engellere dönüşebilir. Bu rampa 250 kg yük taşır ve eşik yüksekliğine göre ayarlanır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Taşınabilir alüminyum eşik rampası. Fiyatı altı yüz seksen Türk lirası. Kapı eşiklerini tekerlekli sandalye için düzler.",
            'ozellikler' => ["250 kg Ağır Yük Taşıma Kapasitesi", "Kaymayı Önleyen Tırtıklı Eloksallı Alüminyum Yüzey", "Hafif ve Taşınabilir Entegre Kulp"],
            'kutu_icerigi' => "1 adet 70x20 cm alüminyum eşik rampası."
        ],
        [
            'id' => 45,
            'baslik' => "Çift Destek Kolçaklı ve Güvenlik Kilitli Klozet Yükseltici",
            'slug' => "tuvalet-yukseltici-kolcakli",
            'kategori' => "Ev & Güvenlik",
            'fiyat' => 490.00,
            'eski_fiyat' => 620.00,
            'stok' => 35,
            'resim' => "assets/images/tuvalet-yukseltici-kolcakli.jpg",
            'ozet' => "Dizlerini bükmekte zorlanan yaşlılar ve kalça ameliyatı olanlar için klozeti 12 cm yükselten, yanlarında kalkma kolları bulunan adaptör.",
            'aciklama' => "Klozet seviyesini yükselterek diz ve kalça eklemlerine binen yükü %50 azaltır. Yanlarındaki yumuşak sünger kaplı alüminyum kolçaklar oturup kalkarken tam destek sunar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Kolçaklı klozet yükseltici. Fiyatı dört yüz doksan Türk lirası. Tuvalete oturup kalkmayı kolaylaştırır.",
            'ozellikler' => ["12 cm Ergonomik Yükseklik Artışı", "Sünger Kaplamalı Çıkarılabilir Destek Kolçakları", "Ön Güvenlik Sıkıştırma Vidasıyla Sıfır Oynama"],
            'kutu_icerigi' => "Klozet yükseltici gövde, 2 adet destek kolçağı, kilit vidası."
        ],
        [
            'id' => 46,
            'baslik' => "Kablosuz Boyuna Asılabilir ve Duvara Sabitlenir Acil Yardım Butonu",
            'slug' => "acil-cagri-sos-butonu",
            'kategori' => "Ev & Güvenlik",
            'fiyat' => 320.00,
            'eski_fiyat' => 410.00,
            'stok' => 65,
            'resim' => "assets/images/acil-cagri-sos-butonu.jpg",
            'ozet' => "Düşme veya acil durumda basıldığında diğer odadaki sesli/ışıklı ana üniteyi anında tetikleyen su geçirmez SOS yardım butonu.",
            'aciklama' => "Yalnız yaşayan yaşlılar veya hareket kısıtlılığı olanlar için banyoda veya yatakta hayat kurtarır. Buton kolye gibi boyna asılabilir veya duşa su geçirmez şekilde yapıştırılabilir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Acil durum SOS yardım butonu. Fiyatı üç yüz yirmi Türk lirası. Acil durumlarda basılarak anında yardım çağırır.",
            'ozellikler' => ["IP67 Su Geçirmez Banyo ve Duş Uyumlu Buton", "100 Metre Açık Alan Kablosuz RF Sinyali", "Yüksek Sesli ve Işıklı Taşınabilir Alıcı"],
            'kutu_icerigi' => "1 adet SOS boyun butonu, 1 adet priz tipi sesli alıcı ünitesi."
        ],
        [
            'id' => 47,
            'baslik' => "Türkçe Sesli Konuşan Dijital Kan Şekeri (Glukoz) Takip Kiti",
            'slug' => "sesli-seker-olcum-cihazi",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 480.00,
            'eski_fiyat' => 610.00,
            'stok' => 40,
            'resim' => "assets/images/sesli-seker-olcum-cihazi.jpg",
            'ozet' => "Görme engelliler ve yaşlılar için kan şekeri sonucunu net bir Türkçe sesle okuyan, şerit kılavuzlu akıllı glukometre kiti.",
            'aciklama' => "Diyabet hastası görme engelli bireylerin başkasına ihtiyaç duymadan kan şekerini güvenle ölçmesini sağlar. Test şeridinin takılacağı yuva dokunsal olarak hissedilir. 5 saniyede ölçüm tamamlanır ve sonuç seslendirilir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Sesli konuşan kan şekeri ölçüm kiti. Fiyatı dört yüz seksen Türk lirası. Şeker ölçüm sonucunu Türkçe olarak okur.",
            'ozellikler' => ["5 Saniyede Hızlı Ölçüm ve Türkçe Seslendirme", "Dokunsal Braille Çentikli Test Şeridi Girişi", "500 Ölçüm Hafızası ve Günlük Ortalama Raporu"],
            'kutu_icerigi' => "Sesli glukometre, 50 adet test şeridi, delme kalemi, 50 adet lanset, taşıma çantası."
        ],
        [
            'id' => 48,
            'baslik' => "İlaç Bölücü, Ezici ve Saklama Bölmeli 3'ü 1 Arada Medikal Kutu",
            'slug' => "ergonomik-hap-kesici-ezici",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 95.00,
            'eski_fiyat' => 130.00,
            'stok' => 120,
            'resim' => "assets/images/ergonomik-hap-kesici-ezici.jpg",
            'ozet' => "Büyük hapları kolayca ortadan ikiye bölen paslanmaz bıçaklı, toz haline getiren vidalı ezicili kompakt cep kutusu.",
            'aciklama' => "Yutma güçlüğü çeken hastalar veya yarım doz ilaç kullanması gerekenler için tasarlanmıştır. Kesici kapağı kapatıldığında hapı tam ortasından parçalamadan böler.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "3'ü 1 arada hap kesici ve ezici kutu. Fiyatı doksan beş Türk lirası. Büyük hapları güvenle böler ve ezer.",
            'ozellikler' => ["Paslanmaz Çelik Gizli Güvenlikli Kesici Bıçak", "Vidalı Güçlü Seramik Hap Ezme Haznesi", "Günlük Taşınabilir İlaç Saklama Bölmesi"],
            'kutu_icerigi' => "1 adet çok işlevli medikal hap hazırlama kutusu."
        ],
        [
            'id' => 49,
            'baslik' => "Geniş Platformlu ve Türkçe Sesli Dijital Vücut Ağırlık Baskülü",
            'slug' => "konusan-vucut-baskulu",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 390.00,
            'eski_fiyat' => 490.00,
            'stok' => 50,
            'resim' => "assets/images/konusan-vucut-baskulu.jpg",
            'ozet' => "Üzerine çıkıldığında açılan ve tartım bittiğinde kiloyu tane tane Türkçe anons eden temperli cam dijital terazi.",
            'aciklama' => "Görme kısıtı olanların eğilip ekrana bakma zorunluluğunu ortadan kaldırır. 180 kg kapasiteli geniş cam platformu ayakların dengeli basmasını sağlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Türkçe konuşan dijital vücut baskülü. Fiyatı üç yüz doksan Türk lirası. Kilonuzu sesli olarak anons eder.",
            'ozellikler' => ["Net ve Yüksek Sesli Türkçe Kilo Anonsu", "Geniş 30x30 cm Güvenli Temperli Cam Taban", "0.05 kg Yüksek Hassasiyetli Sensörler"],
            'kutu_icerigi' => "Konuşan dijital baskül, piller, kullanım kılavuzu."
        ],
        [
            'id' => 50,
            'baslik' => "Titreşimli ve Sesli 8 Zamanlı İlaç Hatırlatıcı Bileklik Kordonu",
            'slug' => "ilac-saatli-akilli-kordon",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 275.00,
            'eski_fiyat' => 350.00,
            'stok' => 60,
            'resim' => "assets/images/ilac-saatli-akilli-kordon.jpg",
            'ozet' => "Günde 8 farklı zamana ayarlanabilen, vakti geldiğinde bileğe güçlü titreşim veren şık silikon medikal hatırlatıcı saat.",
            'aciklama' => "Alzheimer, unutkanlık veya yoğun tempoda ilaç saatini kaçıranlar için telefon taşıma zorunluluğu olmadan doğrudan bilekten titreşimle ikaz eder.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Titreşimli ilaç hatırlatıcı bileklik. Fiyatı iki yüz yetmiş beş Türk lirası. İlaç saati geldiğinde bileğinizi titretir.",
            'ozellikler' => ["Günde 8 Bağımsız Alarm Zamanı Tanımlama", "Sessiz Haptik Titreşim veya Sesli Alarm Seçeneği", "Su Geçirmez Medikal Silikon Kordon"],
            'kutu_icerigi' => "Akıllı hatırlatıcı bileklik, şarj kablosu, ayar rehberi."
        ],
        [
            'id' => 51,
            'baslik' => "1 Saniyede Türkçe Sesli Ölçüm Yapan Dijital Kızılötesi Ateşölçer",
            'slug' => "sesli-temassiz-atesolcer",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 360.00,
            'eski_fiyat' => 450.00,
            'stok' => 55,
            'resim' => "assets/images/sesli-temassiz-atesolcer.jpg",
            'ozet' => "Alna 3 cm mesafeden tutulup tetiğe basıldığında vücut sıcaklığını ölçüp Türkçe seslendiren temassız medikal termometre.",
            'aciklama' => "Görme engelli ebeveynlerin ve bireylerin vücut ve oda sıcaklığını tek başına kolayca ölçmesini sağlar. Yüksek ateşte renkli ekran uyarısı ve alarm sesi verir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Sesli temassiz dijital ateşölçer. Fiyatı üç yüz altmış Türk lirası. Ateş değerini 1 saniyede Türkçe seslendirir.",
            'ozellikler' => ["1 Saniyede Temassız Hassas Ölçüm", "Türkçe Sesli Sıcaklık Bildirimi", "Yüksek Ateşte Kırmızı Arka Işık Uyarısı", "Vücut ve Nesne Sıcaklığı Çift Modu"],
            'kutu_icerigi' => "Sesli ateşölçer tabancası, piller, saklama kılıfı."
        ],
        [
            'id' => 52,
            'baslik' => "Tek Tuşla Oksijen Seviyesi ve Nabız Ölçen Geniş OLED Oksimetre",
            'slug' => "tek-el-parmak-oksimetresi",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 230.00,
            'eski_fiyat' => 290.00,
            'stok' => 75,
            'resim' => "assets/images/tek-el-parmak-oksimetresi.jpg",
            'ozet' => "Parmağa takıldığında kan oksijen doymuşluğunu (%SpO2) ve nabzı 4 yöne dönebilen yüksek kontrastlı ekranda gösteren cihaz.",
            'aciklama' => "Solunum ve kalp hastalarının evde takibini kolaylaştırır. Yaylı yumuşak silikon yuvası parmağı acıtmaz, düşük oksijende bip sesiyle uyarır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Geniş OLED parmak tipi nabız oksimetresi. Fiyatı iki yüz otuz Türk lirası. Oksijen seviyesini ve nabzı net gösterir.",
            'ozellikler' => ["Yüksek Kontrastlı Çift Renkli OLED Ekran", "4 Yöne Otomatik Dönen Ekran Arayüzü", "Düşük Oksijen ve Yüksek Nabız Sesli Uyarısı"],
            'kutu_icerigi' => "Parmak oksimetresi, boyun askı ipi, piller, kılıf."
        ],
        [
            'id' => 53,
            'baslik' => "Dijital Sıcaklık Göstergeli Taşınabilir İnsülin Soğutucu Çanta",
            'slug' => "insülin-sogutucu-termal-canta",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 410.00,
            'eski_fiyat' => 520.00,
            'stok' => 40,
            'resim' => "assets/images/insülin-sogutucu-termal-canta.jpg",
            'ozet' => "Dış yüzeyindeki dijital termometreyle iç sıcaklığı gösteren, 2-8 derece soğuk zinciri 24 saat koruyan medikal seyahat çantası.",
            'aciklama' => "Diyabet hastalarının seyahatlerde veya günlük hayatta insülin kalemlerini bozulma riski olmadan güvenle yanında taşımasını sağlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Dijital göstergeli insülin soğutucu çanta. Fiyatı dört yüz on Türk lirası. İnsülinleri 24 saat güvenli soğuklukta tutar.",
            'ozellikler' => ["24 Saat Kesintisiz 2-8°C Soğuk Zincir Koruması", "Anlık İç Sıcaklığı Gösteren LCD Ekran", "Özel Dondurucu Jel Buz Kalıpları Dahil"],
            'kutu_icerigi' => "Medikal termal çanta, 2 adet biyomedikal jel kalıbı, omuz askısı."
        ],
        [
            'id' => 54,
            'baslik' => "Yüksek Kontrastlı 7 Günlük Taşınabilir Bölmeli İlaç Cüzdanı",
            'slug' => "haftalik-deri-ilac-cuzdani",
            'kategori' => "Sağlık & Yaşam",
            'fiyat' => 185.00,
            'eski_fiyat' => 240.00,
            'stok' => 90,
            'resim' => "assets/images/haftalik-deri-ilac-cuzdani.jpg",
            'ozet' => "Her gün için ayrı renkte çıkarılabilir 7 kutucuğu olan, kapaklarında Braille ve büyük harfler bulunan şık deri kılıflı ilaç kiti.",
            'aciklama' => "Haftalık ilaçları gün gün yanında taşımak isteyenler için tasarlanmıştır. Çantada dökülmeyi önleyen çıtçıtlı deri kılıfa sahiptir.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 1,
            'sesli_rehber_metni' => "Haftalık bölmeli deri ilaç cüzdanı. Fiyatı yüz seksen beş Türk lirası. 7 günlük ilaçları kolayca yanınızda taşımanızı sağlar.",
            'ozellikler' => ["7 Ayrı Renkli Çıkarılabilir Günlük Kutu", "Sabah-Öğle-Akşam-Gece 4 Bölmeli Tasarım", "Braille Kabartmalı ve Büyük Latin Harfli Kapaklar"],
            'kutu_icerigi' => "Şık deri fermuarlı kılıf, 7 adet renkli ilaç kutusu."
        ],
        [
            'id' => 55,
            'baslik' => "Disleksi ve Odaklanma Güçlüğü İçin Renkli Pencereli Okuma Şeritleri",
            'slug' => "disleksi-okuma-cetveli",
            'kategori' => "Çocuk & Duyusal",
            'fiyat' => 75.00,
            'eski_fiyat' => 105.00,
            'stok' => 150,
            'resim' => "assets/images/disleksi-okuma-cetveli.jpg",
            'ozet' => "Disleksi ve dikkat dağınıklığı olan bireylerde satır kaymasını önleyen, şeffaf renkli okuma penceresi bulunan 8'li cetvel seti.",
            'aciklama' => "Kitap ve ders notu okurken satırların birbirine karışmasını engeller. Renkli şeffaf şerit kontrastı artırarak kelimelerin görsel stresini azaltır, okuma hızını ikiye katlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Disleksi okuma şeritleri seti. Fiyatı yetmiş beş Türk lirası. Satır kaymasını önler ve okumayı kolaylaştırır.",
            'ozellikler' => ["8 Farklı Terapötik Renk Filtresi (Sarı, Mavi, Yeşil vb.)", "Satır Takip Çizgili Odak Penceresi", "Çizilmeye Dayanıklı Esnek Mat Polimer"],
            'kutu_icerigi' => "8 adet renkli disleksi takip cetveli, koruma zarfı."
        ],
        [
            'id' => 56,
            'baslik' => "Çocuklar ve El Titremesi Olanlar İçin Ergonomik Kalem Desteği",
            'slug' => "ergonomik-kalem-tutacagi-seti",
            'kategori' => "Çocuk & Duyusal",
            'fiyat' => 65.00,
            'eski_fiyat' => 90.00,
            'stok' => 200,
            'resim' => "assets/images/ergonomik-kalem-tutacagi-seti.jpg",
            'ozet' => "Kalemin doğru tutulmasını sağlayan, parmak yorgunluğunu ve eklem kasılmasını önleyen yumuşak silikon ergonomik adaptör seti.",
            'aciklama' => "Disgrafi (yazma güçlüğü), serebral palsi veya zayıf kavrama becerisine sahip çocukların ve yetişkinlerin kalemi parmaklarını zorlamadan tutmasını sağlar.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Ergonomik kalem tutaç seti. Fiyatı altmış beş Türk lirası. Kalemi doğru ve ağrısız tutmayı sağlar.",
            'ozellikler' => ["Parmak Yuvalı 3 Aşamalı Anatomik Tasarım", "Ultra Yumuşak Cilt Dostu Medikal Silikon", "Hem Sağ Hem Sol El Uyumlu"],
            'kutu_icerigi' => "4 adet farklı kademede ergonomik kalem tutacağı."
        ],
        [
            'id' => 57,
            'baslik' => "Otizm ve DEHB Odaklanma Desteği Sağlayan Ağırlıklı Omuz Pedi",
            'slug' => "duyusal-agirlikli-omuz-pedi",
            'kategori' => "Çocuk & Duyusal",
            'fiyat' => 380.00,
            'eski_fiyat' => 480.00,
            'stok' => 40,
            'resim' => "assets/images/duyusal-agirlikli-omuz-pedi.jpg",
            'ozet' => "Derin doku basıncı uygulayarak kaygıyı azaltan, ders başında sakinleşme ve odaklanma sağlayan 1.5 kg ağırlıklı medikal omuz yastığı.",
            'aciklama' => "Otizm spektrumundaki bireyler ve dikkat eksikliği yaşayan çocuklar için duyusal bütünleme terapisinde kullanılır. Omuzlara binen dengeli ağırlık sinir sistemini yatıştırır.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Duyusal ağırlıklı omuz pedi. Fiyatı üç yüz seksen Türk lirası. Odaklanmayı artırır ve sakinleşme sağlar.",
            'ozellikler' => ["1.5 kg Homojen Dağıtılmış Kokusuz Cam Boncuk Dolgu", "Yumuşacık Duyusal Dokulu Minky Kadife Kumaş", "Bulaşmaz ve Hipoalerjenik Yıkanabilir Kılıf"],
            'kutu_icerigi' => "1 adet ağırlıklı duyusal omuz pedi, taşıma çantası."
        ],
        [
            'id' => 58,
            'baslik' => "Az Kuvvet Gerektiren Yaylı ve Çift Halkalı Adaptif Güvenlik Makası",
            'slug' => "yayli-kendinden-acilan-makas",
            'kategori' => "Çocuk & Duyusal",
            'fiyat' => 110.00,
            'eski_fiyat' => 150.00,
            'stok' => 85,
            'resim' => "assets/images/yayli-kendinden-acilan-makas.jpg",
            'ozet' => "Kesme hareketi yapıldıktan sonra içindeki yay sayesinde kendi kendine açılan, parmak kasları zayıf bireyler için adaptif makas.",
            'aciklama' => "El kasları zayıf çocukların ve eklem hastalarının makası tekrar açmak için güç sarf etmesini engeller. Yuvarlatılmış küt uçları kesik kazalarını önler.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Yaylı adaptif güvenlik makası. Fiyatı yüz on Türk lirası. Kesimden sonra kendi kendine açılarak kuvvet tasarrufu sağlar.",
            'ozellikler' => ["Otomatik Açılmayı Sağlayan Entegre Çelik Yay", "Yuvarlatılmış Güvenli Çelik Bıçak Uçları", "Hem Sağ Hem Sol El İle Rahat Kullanım"],
            'kutu_icerigi' => "1 adet yaylı adaptif makas, bıçak koruma başlığı."
        ],
        [
            'id' => 59,
            'baslik' => "Günlük İhtiyaçlar ve Duygular İçin Dokunsal Piktogram Kart Seti",
            'slug' => "dokunsal-iletisim-kartlari",
            'kategori' => "Çocuk & Duyusal",
            'fiyat' => 210.00,
            'eski_fiyat' => 270.00,
            'stok' => 60,
            'resim' => "assets/images/dokunsal-iletisim-kartlari.jpg",
            'ozet' => "Konuşma kısıtlılığı olan ve otizmli bireylerin isteklerini, acil ihtiyaçlarını ve duygularını göstermesini sağlayan 120 kartlık görsel set.",
            'aciklama' => "Su içme, tuvalet, ağrı, yemek, dinlenme gibi temel ihtiyaçları sembolize eden yüksek kontrastlı piktogram kartları içerir. Yırtılmaz ve silinebilir laminasyonludur.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Dokunsal piktogram iletişim kart seti. Fiyatı iki yüz on Türk lirası. Konuşma güçlüğü çekenlerin kolay iletişim kurmasını sağlar.",
            'ozellikler' => ["120 Adet Yüksek Kontrastlı Manyetik İletişim Kartı", "Yırtılmaz Su Geçirmez Kalın Plastik Laminasyon", "Halka Askılı ve Masa Üstü İletişim Tablası"],
            'kutu_icerigi' => "120 adet iletişim kartı, metal asma halkası, iletişim panosu."
        ],
        [
            'id' => 60,
            'baslik' => "Boyun Eğrilmesini Önleyen Açısı Ayarlanabilir Ahşap Okuma Sehpası",
            'slug' => "ergonomik-acili-calisma-sehpalari",
            'kategori' => "Çocuk & Duyusal",
            'fiyat' => 325.00,
            'eski_fiyat' => 420.00,
            'stok' => 50,
            'resim' => "assets/images/ergonomik-acili-calisma-sehpalari.jpg",
            'ozet' => "Kitap ve tabletleri göz hizasına getiren, kambur duruşu engelleyen 5 kademe açılı doğal bambu ergonomik sehpa.",
            'aciklama' => "Omurga eğriliği (skolyoz), boyun fıtığı olanlar ve az görenlerin kitaba aşırı eğilmeden dik oturarak okumasını sağlar. Sayfa tutucu yaylı mandalları sayfaların kapanmasını engeller.",
            'ergoterapi_onay' => 1,
            'braille_destegi' => 0,
            'sesli_rehber_metni' => "Açısı ayarlanabilir ergonomik okuma sehpası. Fiyatı üç yüz yirmi beş Türk lirası. Kitap ve tableti dik tutarak boyun ağrısını önler.",
            'ozellikler' => ["5 Kademeli Eğim Açısı Ayar Yuvası", "Sayfaları Açık Tutan Çift Yaylı Metal Kıskaç", "Doğal Çevre Dostu Pürüzsüz Bambu Malzeme"],
            'kutu_icerigi' => "1 adet katlanabilir bambu okuma sehpası."
        ],
    ];
}

function get_tum_urunler($kategori = null) {
    $db = get_db_connection();
    if ($db) {
        try {
            if ($kategori) {
                $stmt = $db->prepare("SELECT * FROM urunler WHERE kategori = :kategori ORDER BY id ASC");
                $stmt->execute(['kategori' => $kategori]);
            } else {
                $stmt = $db->query("SELECT * FROM urunler ORDER BY id ASC");
            }
            $urunler = $stmt->fetchAll();
            if (!empty($urunler)) {
                foreach ($urunler as &$u) {
                    if (is_string($u['ozellikler'])) {
                        $u['ozellikler'] = json_decode($u['ozellikler'], true);
                    }
                }
                return $urunler;
            }
        } catch (Exception $e) {}
    }

    $urunler = get_varsayilan_urunler();
    if ($kategori) {
        return array_values(array_filter($urunler, function($u) use ($kategori) {
            return $u['kategori'] === $kategori;
        }));
    }
    return $urunler;
}

function get_urun_by_slug($slug) {
    $db = get_db_connection();
    if ($db) {
        try {
            $stmt = $db->prepare("SELECT * FROM urunler WHERE slug = :slug LIMIT 1");
            $stmt->execute(['slug' => $slug]);
            $urun = $stmt->fetch();
            if ($urun) {
                if (is_string($urun['ozellikler'])) {
                    $urun['ozellikler'] = json_decode($urun['ozellikler'], true);
                }
                return $urun;
            }
        } catch (Exception $e) {}
    }

    foreach (get_varsayilan_urunler() as $u) {
        if ($u['slug'] === $slug) {
            return $u;
        }
    }
    return null;
}

function get_askida_istatistikleri() {
    $base_tutar = 14850.00;
    $base_bagisci = 64;

    $db = get_db_connection();
    if ($db) {
        try {
            $stmt = $db->query("SELECT COUNT(*) as toplam_bagisci, COALESCE(SUM(tutar), 0) as toplam_tutar FROM askida_bagislar");
            $res = $stmt->fetch();
            if ($res) {
                return [
                    'toplam_tutar' => $base_tutar + (float)$res['toplam_tutar'],
                    'toplam_bagisci' => $base_bagisci + (int)$res['toplam_bagisci']
                ];
            }
        } catch (Exception $e) {}
    }

    return [
        'toplam_tutar' => $base_tutar,
        'toplam_bagisci' => $base_bagisci
    ];
}
?>
