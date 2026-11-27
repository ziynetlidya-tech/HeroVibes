<!-- HEROAI: SESLİ VE YAZILI AKILLI ALIŞVERİŞ ASİSTANI BİLEŞENİ -->
<div id="hero-ai-widget">
    <!-- Asistan Açma Butonu -->
    <button type="button" id="hero-ai-toggle-btn" onclick="toggleHeroAI()" aria-label="HeroAI Sesli Asistanı Aç" title="HeroAI Sesli Danışman">
        <span class="ai-icon">🤖</span>
        <span class="ai-label">HeroAI Danışman</span>
        <span class="ai-pulse"></span>
    </button>

    <!-- Asistan Sohbet Paneli -->
    <div id="hero-ai-chatbox" style="display:none;" role="dialog" aria-labelledby="hero-ai-title">
        <div class="ai-header">
            <div style="display:flex; align-items:center; gap:8px;">
                <span style="font-size:1.4rem;">🤖</span>
                <div>
                    <h4 id="hero-ai-title" style="margin:0; font-size:1rem; font-weight:800; color:#FFFFFF;">HeroAI Sesli Asistan</h4>
                    <span style="font-size:0.75rem; color:#00C4CC;">Klinik Ergoterapi Rehberi</span>
                </div>
            </div>
            <div style="display:flex; align-items:center; gap:6px;">
                <button type="button" id="btn-ai-voice-toggle" onclick="toggleAIVoice()" title="Sesli Yanıtı Aç/Kapat" class="ai-tool-btn">
                    🔊
                </button>
                <button type="button" onclick="toggleHeroAI()" class="ai-close-btn" aria-label="Kapat">✕</button>
            </div>
        </div>

        <div id="ai-messages-container" class="ai-messages">
            <div class="ai-msg ai-msg-bot">
                👋 Merhaba! Ben <strong>HeroAI Danışmanınız</strong>. Parkinson, Alzheimer, felç, artrit gibi durumlar hakkında bilgi alabilir, ev ergonomisi tavsiyeleri isteyebilir veya merak ettiğiniz bir ürünün nasıl çalıştığını sorabilirsiniz.
            </div>
            <div class="ai-quick-tags">
                <button type="button" onclick="sendQuickQuestion('Parkinson hastası için ne önerirsin?')">🧠 Parkinson &amp; Yaşam</button>
                <button type="button" onclick="sendQuickQuestion('Akıllı baston nedir ve nasıl çalışır?')">🦯 Akıllı Baston Tanıtımı</button>
                <button type="button" onclick="sendQuickQuestion('Jiroskopik kaşık nasıl çalışır?')">🥄 Jiroskopik Kaşık Testi</button>
                <button type="button" onclick="sendQuickQuestion('Alzheimer hastaları için tavsiyeler nelerdir?')">💊 Alzheimer &amp; İlaç Takibi</button>
                <button type="button" onclick="sendQuickQuestion('Annemin ellerinde romatizma ve artrit var ne yapabiliriz?')">🖐️ Artrit &amp; Romatizma</button>
                <button type="button" onclick="sendQuickQuestion('İşitme kısıtı olanlar için evde hangi alarmlar kullanılır?')">👂 İşitme Kısıtı Çözümleri</button>
                <button type="button" onclick="sendQuickQuestion('Disleksi ve dikkat dağınıklığında ne önerirsiniz?')">📖 Disleksi &amp; Okuma Şeridi</button>
                <button type="button" onclick="sendQuickQuestion('Askıda ürün bağışı nasıl çalışıyor?')">🤝 Askıda Dayanışma Modeli</button>
            </div>
        </div>

        <!-- Giriş Alanı (Sesli Mikrofon + Metin) -->
        <div class="ai-input-bar">
            <button type="button" id="btn-mic" onclick="toggleSpeechRecognition()" title="Sesle Konuş (Mikrofon)" class="ai-mic-btn">
                🎤
            </button>
            <input type="text" id="ai-user-input" placeholder="Sorunuzu sorun veya mikrofonu kullanın..." onkeydown="if(event.key==='Enter') sendAIMessage();">
            <button type="button" onclick="sendAIMessage()" class="ai-send-btn" title="Gönder">
                ➤
            </button>
        </div>
        <div id="ai-listening-indicator" style="display:none;" class="ai-listening-bar">
            🔴 Dinleniyor... Lütfen konuşun
        </div>
    </div>
</div>
