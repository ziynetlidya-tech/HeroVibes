/**
 * HeroAI - Sesli ve Yapay Zeka Destekli Alışveriş Danışmanı
 * - Web Speech API ile Türkçe Ses Algılama (Mikrofon)
 * - SpeechSynthesis ile Türkçe Sesli Yanıt (TTS)
 * - 60 Ürünlük Katalog Üzerinde Anlık Semantik Öneri
 */

let isAIVoiceEnabled = true;
let recognition = null;
let isListening = false;

// Web Speech API Başlat
if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
    const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
    recognition = new SpeechRec();
    recognition.lang = 'tr-TR';
    recognition.continuous = false;
    recognition.interimResults = false;

    recognition.onresult = function (event) {
        const text = event.results[0][0].transcript;
        const input = document.getElementById('ai-user-input');
        if (input) {
            input.value = text;
            sendAIMessage();
        }
        stopListeningUI();
    };

    recognition.onerror = function () {
        stopListeningUI();
        showToast('Ses algılanamadı, lütfen tekrar deneyin veya yazarak sorunuz.', 'info');
    };

    recognition.onend = function () {
        stopListeningUI();
    };
}

function toggleHeroAI() {
    const box = document.getElementById('hero-ai-chatbox');
    if (!box) return;
    const isHidden = box.style.display === 'none' || box.style.display === '';
    box.style.display = isHidden ? 'flex' : 'none';
    if (isHidden) {
        document.getElementById('ai-user-input')?.focus();
    }
}

function toggleAiModal(show = true) {
    const box = document.getElementById('hero-ai-chatbox');
    if (!box) return;
    box.style.display = show ? 'flex' : 'none';
    if (show) {
        document.getElementById('ai-user-input')?.focus();
    }
}

function toggleAIVoice() {
    isAIVoiceEnabled = !isAIVoiceEnabled;
    const btn = document.getElementById('btn-ai-voice-toggle');
    if (btn) {
        btn.innerText = isAIVoiceEnabled ? '🔊' : '🔇';
        btn.title = isAIVoiceEnabled ? 'Sesli Yanıt Açık' : 'Sesli Yanıt Kapalı';
    }
    showToast(isAIVoiceEnabled ? 'HeroAI sesli yanıtı açıldı.' : 'HeroAI sessiz moda alındı.', 'info');
}

function toggleSpeechRecognition() {
    if (!recognition) {
        alert('Tarayıcınız sesli mikrofon girişini desteklemiyor. Lütfen sorunuzu yazarak iletiniz.');
        return;
    }

    if (isListening) {
        recognition.stop();
        stopListeningUI();
    } else {
        try {
            recognition.start();
            isListening = true;
            const ind = document.getElementById('ai-listening-indicator');
            const micBtn = document.getElementById('btn-mic');
            if (ind) ind.style.display = 'block';
            if (micBtn) micBtn.classList.add('mic-active');
        } catch (e) {
            stopListeningUI();
        }
    }
}

function stopListeningUI() {
    isListening = false;
    const ind = document.getElementById('ai-listening-indicator');
    const micBtn = document.getElementById('btn-mic');
    if (ind) ind.style.display = 'none';
    if (micBtn) micBtn.classList.remove('mic-active');
}

function sendQuickQuestion(questionText) {
    const input = document.getElementById('ai-user-input');
    if (input) input.value = questionText;
    sendAIMessage();
}

function sendAIMessage() {
    const input = document.getElementById('ai-user-input');
    if (!input) return;
    const text = input.value.trim();
    if (!text) return;

    input.value = '';
    const container = document.getElementById('ai-messages-container');
    if (!container) return;

    // 1. Kullanıcı Mesajını Ekle
    const userMsg = document.createElement('div');
    userMsg.className = 'ai-msg ai-msg-user';
    userMsg.innerText = text;
    container.appendChild(userMsg);

    // 2. Yükleniyor Göstergesi
    const loadingMsg = document.createElement('div');
    loadingMsg.className = 'ai-msg ai-msg-bot ai-loading';
    loadingMsg.innerText = 'HeroAI düşünüyor ve en uygun ürünleri inceliyor...';
    container.appendChild(loadingMsg);
    container.scrollTop = container.scrollHeight;

    // 3. Backend API Çağrısı
    fetch('api/ai_asistan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ soru: text })
    })
    .then(res => res.json())
    .then(data => {
        loadingMsg.remove();
        if (data.success) {
            // Bot Yanıtı
            const botMsg = document.createElement('div');
            botMsg.className = 'ai-msg ai-msg-bot';
            botMsg.innerHTML = data.cevap;
            container.appendChild(botMsg);

            // Önerilen Ürünler Varsa Ekle
            if (data.urunler && data.urunler.length > 0) {
                const prodBox = document.createElement('div');
                prodBox.className = 'ai-product-suggestions';
                data.urunler.forEach(u => {
                    const card = document.createElement('div');
                    card.className = 'ai-prod-card';
                    card.innerHTML = `
                        <img src="${u.resim}" alt="${u.baslik}" onerror="this.src='assets/images/hero-banner.jpg'">
                        <div class="ai-prod-info">
                            <span class="ai-prod-cat">${u.kategori}</span>
                            <h5>${u.baslik}</h5>
                            <strong class="ai-prod-price">${u.fiyat}</strong>
                            <div class="ai-prod-btns">
                                <a href="urun-detay.php?slug=${u.slug}" class="ai-btn-view">İncele</a>
                                <button type="button" onclick="addToCart(${u.id}, '${u.baslik.replace(/'/g, "\\'")}', ${u.raw_fiyat}, '${u.resim}')" class="ai-btn-cart">+ Sepete Ekle</button>
                            </div>
                        </div>
                    `;
                    prodBox.appendChild(card);
                });
                container.appendChild(prodBox);
            }

            container.scrollTop = container.scrollHeight;

            // Sesli Okuma
            if (isAIVoiceEnabled && 'speechSynthesis' in window) {
                // HTML taglerini temizleyip oku
                const plainText = data.cevap.replace(/<[^>]*>?/gm, '');
                const utter = new SpeechSynthesisUtterance(plainText);
                utter.lang = 'tr-TR';
                utter.rate = 1.0;
                window.speechSynthesis.speak(utter);
            }
        } else {
            loadingMsg.innerText = 'Üzgünüm, şu anda yanıt oluşturulamadı.';
        }
    })
    .catch(() => {
        loadingMsg.innerText = 'Bağlantı sırasında bir sorun oluştu.';
    });
}
