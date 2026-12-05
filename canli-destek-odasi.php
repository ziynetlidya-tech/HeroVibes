<?php
$page_title = "İşaret Dili Canlı Destek Odası | HeroVibes";
$active_page = "oda";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section-padding">
    <div class="section-header">
        <span class="section-badge">GÖRÜNTÜLÜ VE ERİŞİLEBİLİR GÖRÜŞME ODASI</span>
        <h1 class="section-title">İşaret Diliyle Canlı Destek Odası</h1>
        <p class="section-subtitle">
            İşitme engelli kullanıcılarımız için tarayıcı üzerinden kamera ve metin destekli işaret dili görüşme bekleme odası. Birebir canlı tercüman bağlantısı için randevu saatinde odaya katılabilirsiniz.
        </p>
    </div>

    <!-- Bekleme / Ön İzleme Bilgilendirme Bandı -->
    <div style="background:#EFF6FF; border:1px solid #BFDBFE; color:#1E3A8A; border-radius:12px; padding:14px 20px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div style="font-size:0.9rem;">
            <strong>ℹ️ Oda Durumu:</strong> Şu an kamera/mikrofon testi ve hızlı yazılı ön görüşme modundasınız. Canlı tercüman bağlantısı için randevu almanız gerekir.
        </div>
        <a href="iletisim.php#isaret-dili" class="btn btn-accent" style="padding:8px 16px; font-size:0.85rem;">
            📅 Canlı Tercüman Randevusu Al
        </a>
    </div>

    <!-- Görüşme Odası Ana Kutusu -->
    <div style="background:#0A192F; border-radius:20px; overflow:hidden; box-shadow:var(--shadow-lg); border:2px solid #00C4CC; margin-bottom:40px;">

        <!-- Üst Bilgi Barı -->
        <div style="background:#172A45; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; border-bottom:1px solid rgba(255,255,255,0.1);">
            <div style="display:flex; align-items:center; gap:10px;">
                <span style="font-size:1.6rem;">🤟</span>
                <div>
                    <h3 style="font-size:1.05rem; color:#FFFFFF; margin:0; font-weight:800;">HeroVibes İşaret Dili Destek Odası #HV-774</h3>
                    <span style="font-size:0.8rem; color:#FBBF24; font-weight:700;">● Ön Görüşme &amp; Kamera Test Modu</span>
                </div>
            </div>
            <div style="display:flex; align-items:center; gap:14px;">
                <div style="background:rgba(255,255,255,0.1); padding:6px 14px; border-radius:8px; color:#00C4CC; font-weight:700; font-size:0.9rem;">
                    ⏱️ Oturum Süresi: <span id="call-timer">30:00</span>
                </div>
                <button type="button" onclick="endCall()" class="btn btn-danger" style="padding:6px 16px; font-size:0.85rem;">
                    ✕ Odadan Ayrıl
                </button>
            </div>
        </div>

        <!-- Video Alanı -->
        <div class="video-room-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:16px; padding:20px; background:#0B132B;">

            <!-- Sol: İşaret Dili Tercümanı Ekranı -->
            <div style="background:#1E293B; border-radius:14px; overflow:hidden; position:relative; min-height:360px; display:flex; flex-direction:column; justify-content:center; align-items:center; border:2px solid #00C4CC;">
                <div id="translator-screen" style="text-align:center; padding:30px;">
                    <div style="width:110px; height:110px; border-radius:50%; background:#00C4CC; color:#0A192F; font-size:3rem; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; border:4px solid #FFFFFF;">
                        🤟
                    </div>
                    <h4 style="color:#FFFFFF; font-size:1.15rem; margin-bottom:4px;">Türk İşaret Dili (TİD) Destek Ekibi</h4>
                    <span style="color:#94A3B8; font-size:0.85rem;">Randevu saatinde görüntülü yayın bu ekranda başlar</span>
                    <div style="margin-top:16px; background:rgba(0,196,204,0.2); color:#00C4CC; padding:8px 14px; border-radius:6px; font-size:0.85rem; display:inline-block;">
                        👋 Sorunuzu aşağıdan yazabilir veya kameranızı test edebilirsiniz.
                    </div>
                </div>

                <div style="position:absolute; bottom:12px; left:12px; background:rgba(10,25,47,0.85); color:#FFFFFF; padding:4px 10px; border-radius:6px; font-size:0.8rem; font-weight:700;">
                    Tercüman Bekleme Ekranı
                </div>
            </div>

            <!-- Sağ: Kullanıcının Kendi Kamerası -->
            <div style="background:#1E293B; border-radius:14px; overflow:hidden; position:relative; min-height:360px; display:flex; flex-direction:column; justify-content:center; align-items:center; border:1px solid rgba(255,255,255,0.15);">
                <video id="user-webcam" autoplay playsinline muted style="width:100%; height:100%; object-fit:cover; display:none;"></video>

                <div id="camera-placeholder" style="text-align:center; padding:30px;">
                    <div style="font-size:3rem; margin-bottom:12px;">📷</div>
                    <h4 style="color:#FFFFFF; font-size:1.05rem; margin-bottom:8px;">Kameranız Kapalı</h4>
                    <p style="color:#94A3B8; font-size:0.85rem; max-width:280px; margin:0 auto 16px;">
                        İşaret diliyle görüşme öncesi kameranızı ve ışığınızı test etmek için aşağıdaki butona tıklayınız.
                    </p>
                    <button type="button" onclick="startWebcam()" class="btn btn-accent" style="padding:10px 20px; font-size:0.9rem;">
                        📹 Kamerayı Başlat
                    </button>
                </div>

                <div style="position:absolute; bottom:12px; left:12px; background:rgba(10,25,47,0.85); color:#FFFFFF; padding:4px 10px; border-radius:6px; font-size:0.8rem; font-weight:700;">
                    Sizin Kameranız (Kullanıcı)
                </div>
            </div>

        </div>

        <!-- Hızlı Mesaj Seçenekleri (Erişilebilir Tek Tık) -->
        <div style="background:#0F1E38; padding:10px 24px; display:flex; gap:8px; flex-wrap:wrap; align-items:center; border-top:1px solid rgba(255,255,255,0.08);">
            <span style="font-size:0.8rem; color:#94A3B8; font-weight:700;">Hızlı Mesajlar:</span>
            <button type="button" onclick="sendQuickMessage('Ürün kullanımı hakkında işaret diliyle bilgi almak istiyorum.')" class="a11y-btn" style="padding:6px 12px; font-size:0.8rem;">Ürün Bilgisi</button>
            <button type="button" onclick="sendQuickMessage('Siparişim ve kargo durumu hakkında destek istiyorum.')" class="a11y-btn" style="padding:6px 12px; font-size:0.8rem;">Sipariş / Kargo</button>
            <button type="button" onclick="sendQuickMessage('Askıda Ürün bağışı veya başvurusu hakkında bilgi almak istiyorum.')" class="a11y-btn" style="padding:6px 12px; font-size:0.8rem;">Askıda Ürün</button>
        </div>

        <!-- Alt Kontrol ve Sohbet Barı -->
        <div style="background:#172A45; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="button" id="btn-toggle-cam" onclick="toggleWebcam()" class="a11y-btn" style="padding:10px 16px; font-size:0.9rem;">
                    📹 Kamera: Kapalı
                </button>
                <button type="button" id="btn-toggle-mic" onclick="toggleMic()" class="a11y-btn" style="padding:10px 16px; font-size:0.9rem;">
                    🎤 Mikrofon: Kapalı
                </button>
            </div>

            <!-- Hızlı Yazışma Girişi -->
            <div style="display:flex; gap:8px; flex:1; max-width:480px;">
                <label for="room-text-input" style="position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0);">Destek ekibine yazılı mesaj iletin</label>
                <input type="text" id="room-text-input" placeholder="Destek ekibine yazılı mesaj iletin..." style="flex:1; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.9rem;" onkeydown="if(event.key==='Enter') sendRoomMessage();">
                <button type="button" onclick="sendRoomMessage()" class="btn btn-accent" style="padding:10px 18px;">
                    Gönder
                </button>
            </div>
        </div>

        <!-- Gelen / Giden Canlı Mesaj Kutusu -->
        <div id="room-chat-log" role="log" aria-live="polite" style="background:#0A192F; padding:14px 24px; border-top:1px solid rgba(255,255,255,0.08); font-size:0.88rem; color:#E2E8F0; max-height:150px; overflow-y:auto;">
            <div style="color:#00C4CC; margin-bottom:4px;">
                <strong>[Sistem]:</strong> Odaya bağlandınız. Kameranızı test edebilir veya yazılı sorunuzu iletebilirsiniz. Canlı tercüman görüşmesi için randevu oluşturmayı unutmayın.
            </div>
        </div>

    </div>
</div>

<script>
let localStream = null;
let isCamActive = false;
let isMicActive = false;

function startWebcam() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        logRoomMessage('Tarayıcınız kamera/mikrofon erişimini desteklemiyor.', 'system');
        return;
    }

    navigator.mediaDevices.getUserMedia({ video: true, audio: true })
        .then(stream => {
            localStream = stream;
            const videoEl = document.getElementById('user-webcam');
            const placeholder = document.getElementById('camera-placeholder');
            const btnCam = document.getElementById('btn-toggle-cam');
            const btnMic = document.getElementById('btn-toggle-mic');

            videoEl.srcObject = stream;
            videoEl.style.display = 'block';
            placeholder.style.display = 'none';
            isCamActive = true;
            isMicActive = true;

            btnCam.textContent = '📹 Kamera: Açık';
            btnCam.style.background = '#10B981';
            btnMic.textContent = '🎤 Mikrofon: Açık';
            btnMic.style.background = '#10B981';

            logRoomMessage('Kameranız ve mikrofonunuz aktif edildi.', 'system');
        })
        .catch(err => {
            logRoomMessage('Kamera açılamadı: ' + err.message, 'system');
        });
}

function toggleWebcam() {
    if (!localStream) {
        startWebcam();
        return;
    }
    const videoTrack = localStream.getVideoTracks()[0];
    if (videoTrack) {
        videoTrack.enabled = !videoTrack.enabled;
        isCamActive = videoTrack.enabled;
        const btnCam = document.getElementById('btn-toggle-cam');
        btnCam.textContent = isCamActive ? '📹 Kamera: Açık' : '📹 Kamera: Kapalı';
        btnCam.style.background = isCamActive ? '#10B981' : 'rgba(255,255,255,0.12)';
        document.getElementById('user-webcam').style.display = isCamActive ? 'block' : 'none';
        document.getElementById('camera-placeholder').style.display = isCamActive ? 'none' : 'block';
    }
}

function toggleMic() {
    if (!localStream) {
        startWebcam();
        return;
    }
    const audioTrack = localStream.getAudioTracks()[0];
    if (audioTrack) {
        audioTrack.enabled = !audioTrack.enabled;
        isMicActive = audioTrack.enabled;
        const btnMic = document.getElementById('btn-toggle-mic');
        btnMic.textContent = isMicActive ? '🎤 Mikrofon: Açık' : '🎤 Mikrofon: Kapalı';
        btnMic.style.background = isMicActive ? '#10B981' : '#EF4444';
    }
}

function sendQuickMessage(presetText) {
    const input = document.getElementById('room-text-input');
    if (input) {
        input.value = presetText;
        sendRoomMessage();
    }
}

function sendRoomMessage() {
    const input = document.getElementById('room-text-input');
    if (!input) return;
    const text = input.value.trim();
    if (!text) return;

    input.value = '';
    logRoomMessage('Siz: ' + text, 'user');

    setTimeout(() => {
        logRoomMessage('HeroVibes Destek: "' + text + '" konulu mesajınız not alındı. Birebir görüntülü işaret dili tercüman bağlantısı için lütfen İletişim sayfasından randevu saati seçiniz veya e.hanars21@gmail.com / aziynetlidya@gmail.com üzerinden bize ulaşınız.', 'translator');
    }, 800);
}

function logRoomMessage(text, sender) {
    const log = document.getElementById('room-chat-log');
    if (!log) return;
    const msg = document.createElement('div');
    msg.style.marginBottom = '6px';

    if (sender === 'user') {
        msg.style.color = '#FFFFFF';
        const strong = document.createElement('strong');
        strong.textContent = '👤 ' + text;
        msg.appendChild(strong);
    } else if (sender === 'translator') {
        msg.style.color = '#00C4CC';
        const strong = document.createElement('strong');
        strong.textContent = '🤟 ' + text;
        msg.appendChild(strong);
    } else {
        msg.style.color = '#94A3B8';
        const em = document.createElement('em');
        em.textContent = text;
        msg.appendChild(em);
    }
    log.appendChild(msg);
    log.scrollTop = log.scrollHeight;
}

function endCall() {
    if (confirm('Görüşme odasından ayrılmak istediğinize emin misiniz?')) {
        if (localStream) {
            localStream.getTracks().forEach(track => track.stop());
        }
        window.location.href = 'iletisim.php';
    }
}

let timeLeft = 30 * 60;
setInterval(() => {
    if (timeLeft > 0) {
        timeLeft--;
        const m = Math.floor(timeLeft / 60);
        const s = timeLeft % 60;
        const timerEl = document.getElementById('call-timer');
        if (timerEl) {
            timerEl.textContent = `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
        }
    }
}, 1000);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>