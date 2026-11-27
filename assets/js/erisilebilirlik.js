/**
 * HeroVibes - WCAG 2.1 AA Erişilebilirlik ve Sesli Ekran Okuyucu Motoru
 * - Yüksek Kontrast (Sarı/Siyah)
 * - Yazı Boyutu Ayarlama (A+ / A-)
 * - Türkçe Sesli Ekran Okuyucu (Web Speech API)
 * - Klavye Odaklanma Desteği
 */

document.addEventListener('DOMContentLoaded', function () {
    initAccessibilityState();
    initScreenReader();
});

// 1. Durumların Yerel Hafızadan Yüklenmesi
function initAccessibilityState() {
    // Yüksek Kontrast Kontrolü
    if (localStorage.getItem('herovibes_contrast') === 'high') {
        document.body.classList.add('high-contrast');
        const btn = document.getElementById('btn-high-contrast');
        if (btn) btn.classList.add('active');
    }

    // Font Boyutu Kontrolü
    const savedFontSize = localStorage.getItem('herovibes_fontsize');
    if (savedFontSize) {
        document.documentElement.className = savedFontSize;
    }

    // Disleksi Dostu Font Kontrolü
    if (localStorage.getItem('herovibes_dyslexic') === 'true') {
        document.body.classList.add('dyslexic-font');
        const btn = document.getElementById('btn-dyslexic');
        if (btn) btn.classList.add('active');
    }
}

// 2. Yüksek Kontrast Aç/Kapat
function toggleHighContrast() {
    const isHigh = document.body.classList.toggle('high-contrast');
    const btn = document.getElementById('btn-high-contrast');
    
    if (isHigh) {
        localStorage.setItem('herovibes_contrast', 'high');
        if (btn) btn.classList.add('active');
        speakSystemNotification("Yüksek kontrast modu açıldı.");
    } else {
        localStorage.setItem('herovibes_contrast', 'normal');
        if (btn) btn.classList.remove('active');
        speakSystemNotification("Normal renk moduna geçildi.");
    }
}

// 3. Yazı Boyutu Değiştirme
const fontLevels = ['', 'font-md', 'font-lg', 'font-xl'];
let currentFontIndex = 0;

function changeFontSize(direction) {
    const html = document.documentElement;
    
    // Mevcut seviyeyi bul
    fontLevels.forEach((cls, idx) => {
        if (cls && html.classList.contains(cls)) {
            currentFontIndex = idx;
        }
    });

    if (direction === 'increase' && currentFontIndex < fontLevels.length - 1) {
        currentFontIndex++;
    } else if (direction === 'decrease' && currentFontIndex > 0) {
        currentFontIndex--;
    } else if (direction === 'reset') {
        currentFontIndex = 0;
    }

    // Sınıfları temizle ve yenisini uygula
    fontLevels.forEach(cls => { if (cls) html.classList.remove(cls); });
    
    const newClass = fontLevels[currentFontIndex];
    if (newClass) {
        html.classList.add(newClass);
    }
    localStorage.setItem('herovibes_fontsize', newClass);

    speakSystemNotification("Yazı boyutu güncellendi.");
}

// 4. Disleksi Dostu Font Aç/Kapat
function toggleDyslexicFont() {
    const isDyslexic = document.body.classList.toggle('dyslexic-font');
    const btn = document.getElementById('btn-dyslexic');
    if (isDyslexic) {
        localStorage.setItem('herovibes_dyslexic', 'true');
        if (btn) btn.classList.add('active');
        speakSystemNotification("Disleksi dostu yazı tipi açıldı.");
    } else {
        localStorage.setItem('herovibes_dyslexic', 'false');
        if (btn) btn.classList.remove('active');
        speakSystemNotification("Standart yazı tipine dönüldü.");
    }
}

// 5. TÜRKÇE SESLİ EKRAN OKUYUCU (WEB SPEECH API)
let isScreenReaderActive = false;
let synth = window.speechSynthesis;
let activeUtterance = null;
let currentHighlightedElement = null;

function initScreenReader() {
    if (!('speechSynthesis' in window)) {
        const srBtn = document.getElementById('btn-screen-reader');
        if (srBtn) srBtn.style.display = 'none';
        return;
    }

    // Kayıtlı durum
    if (localStorage.getItem('herovibes_screen_reader') === 'active') {
        isScreenReaderActive = true;
        const btn = document.getElementById('btn-screen-reader');
        if (btn) {
            btn.classList.add('active');
            btn.innerHTML = '🔊 Sesli Okuma: Açık';
        }
    }

    // Sayfa içerisindeki elemanlara okuma dinleyicileri ata
    attachVoiceListeners();

    // Escape tuşuna basıldığında okumayı sustur
    window.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            stopSpeaking();
        }
    });
}

function toggleScreenReader() {
    isScreenReaderActive = !isScreenReaderActive;
    const btn = document.getElementById('btn-screen-reader');
    
    if (isScreenReaderActive) {
        localStorage.setItem('herovibes_screen_reader', 'active');
        if (btn) {
            btn.classList.add('active');
            btn.innerHTML = '🔊 Sesli Okuma: Açık';
        }
        speakSystemNotification("Sesli ekran okuyucu açıldı. Fareyle üzerine geldiğiniz veya tıkladığınız metinler sesli okunacaktır. Durdurmak için klavyeden Escape tuşuna basabilirsiniz.");
    } else {
        localStorage.setItem('herovibes_screen_reader', 'inactive');
        stopSpeaking();
        if (btn) {
            btn.classList.remove('active');
            btn.innerHTML = '🔈 Sesli Okuma: Kapalı';
        }
        speakSystemNotification("Sesli ekran okuyucu kapatıldı.");
    }
}

function attachVoiceListeners() {
    // Okunabilir elemanlar: başlıklar, paragraflar, linkler, butonlar ve özel sesli metinler
    const readables = document.querySelectorAll('[data-sesli], h1, h2, h3, h4, p, .btn, .nav-link, .trust-item');
    
    readables.forEach(el => {
        el.addEventListener('focus', function () {
            if (isScreenReaderActive) readElementText(el);
        });

        el.addEventListener('mouseenter', function () {
            if (isScreenReaderActive) readElementText(el);
        });
    });
}

function readElementText(element) {
    if (!isScreenReaderActive) return;

    let textToRead = element.getAttribute('data-sesli');
    if (!textToRead) {
        textToRead = element.innerText || element.textContent;
    }

    textToRead = textToRead.trim();
    if (!textToRead || textToRead.length < 2) return;

    // Vurgu efekti ekle
    if (currentHighlightedElement) {
        currentHighlightedElement.classList.remove('speaking-highlight');
    }
    currentHighlightedElement = element;
    element.classList.add('speaking-highlight');

    speakText(textToRead, function () {
        if (currentHighlightedElement === element) {
            element.classList.remove('speaking-highlight');
        }
    });
}

function speakText(text, onEndCallback) {
    if (!('speechSynthesis' in window)) return;
    
    synth.cancel(); // Önceki okumayı durdur

    activeUtterance = new SpeechSynthesisUtterance(text);
    activeUtterance.lang = 'tr-TR';
    activeUtterance.rate = 1.0;
    activeUtterance.pitch = 1.0;

    // Türkçe ses motorunu bulmaya çalış
    const voices = synth.getVoices();
    const trVoice = voices.find(v => v.lang.includes('tr') || v.lang.includes('TR'));
    if (trVoice) {
        activeUtterance.voice = trVoice;
    }

    activeUtterance.onend = function () {
        if (onEndCallback) onEndCallback();
    };

    activeUtterance.onerror = function () {
        if (onEndCallback) onEndCallback();
    };

    synth.speak(activeUtterance);
}

function speakSystemNotification(message) {
    speakText(message, function () {
        if (currentHighlightedElement) {
            currentHighlightedElement.classList.remove('speaking-highlight');
        }
    });
}

function stopSpeaking() {
    if ('speechSynthesis' in window) {
        synth.cancel();
    }
    if (currentHighlightedElement) {
        currentHighlightedElement.classList.remove('speaking-highlight');
    }
}
