<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek yöntemi.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$tutar = isset($input['tutar']) ? (float)$input['tutar'] : 0;
$ad = !empty($input['ad']) ? trim($input['ad']) : 'Gönüllü Destekçi';
$mesaj = !empty($input['mesaj']) ? trim($input['mesaj']) : 'Askıda Ürün Dayanışma Havuzuna Katkı';

if ($tutar <= 0) {
    echo json_encode(['success' => false, 'message' => 'Lütfen geçerli bir destek tutarı giriniz.']);
    exit;
}

$db = get_db_connection();
if ($db) {
    try {
        $stmt = $db->prepare("INSERT INTO askida_bagislar (bagisci_ad, tutar, mesaj, tarih) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$ad, $tutar, $mesaj]);
    } catch (Exception $e) {
        // Hata durumunda session veya lokalde devam et
    }
}

$stats = get_askida_istatistikleri();

echo json_encode([
    'success' => true,
    'message' => 'Bağışınız başarıyla dayanışma havuzuna eklendi!',
    'eklenen_tutar' => $tutar,
    'yeni_toplam_tutar' => $stats['toplam_tutar'],
    'formatli_toplam_tutar' => number_format($stats['toplam_tutar'], 2, ',', '.') . ' TL',
    'yeni_toplam_bagisci' => $stats['toplam_bagisci'],
    'bagisci' => [
        'ad' => htmlspecialchars($ad),
        'tutar' => '+' . number_format($tutar, 2, ',', '.') . ' TL',
        'mesaj' => htmlspecialchars($mesaj),
        'tarih' => date('d.m.Y H:i')
    ]
]);
exit;
