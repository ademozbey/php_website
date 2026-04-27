<?php
session_start();

if(!isset($_SESSION['giris'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ÖDEV - Tam Sayfa Şablon</title>
  <style>
    :root{
      --border: #d6dbe6;
      --text: #0f1724;
      --muted: #6b7280;
      --accent: #2563eb;
      --accent-2: #1e40af;
      --bg: #fbfdff;
      --card: #f8fafc;
      --radius: 10px;
    }

    /* Reset */
    *, *::before, *::after { box-sizing: border-box; }
    html, body { height: 100%; }
    body { margin: 0; font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; color: var(--text); background: #ffffff; -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale; line-height:1.45; }

    /* Layout containers */
    .container { max-width: 1100px; margin: 0 auto; padding: 20px; }
    header.topbar { background: linear-gradient(180deg,#fff,#f7fbff); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 40; }
    .topbar-inner { display:flex; align-items:center; justify-content:space-between; gap:16px; max-width:1100px; margin:0 auto; padding:12px 20px; }

    /* Brand / Nav */
    .brand { display:flex; align-items:center; gap:10px; font-weight:700; color:var(--text); text-decoration:none; }
    .brand .logo { width:36px; height:36px; background:linear-gradient(135deg,var(--accent),var(--accent-2)); border-radius:8px; display:inline-block; }
    nav { display:flex; align-items:center; gap:18px; }
    nav ul { display:flex; gap:16px; list-style:none; padding:0; margin:0; align-items:center; }
    nav a { color:var(--text); text-decoration:none; font-weight:500; }
    .cta { background:var(--accent); color:#fff; padding:8px 12px; border-radius:8px; text-decoration:none; }

    /* Mobile nav toggle */
    .mobile-toggle { display:none; background:transparent; border:0; font-size:20px; }

    /* Hero */
    .hero { display:grid; grid-template-columns: 1fr 420px; gap:28px; align-items:center; padding:36px 0; }
    .hero h1 { margin:0 0 12px 0; font-size:32px; }
    .hero p.lead { margin:0 0 18px 0; color:var(--muted); }

    /* Card */
    .card { background:var(--card); border:1px solid var(--border); padding:18px; border-radius:var(--radius); }

    /* Form */
    input[type="text"], input[type="email"], input[type="tel"], textarea, select {
      border: 1px solid var(--border);
      background: var(--bg);
      color: var(--text);
      outline: none;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 14px;
      width:100%;
    }
    textarea { min-height:110px; resize:vertical; }
    .form-row { display:grid; grid-template-columns: 1fr 1fr; gap:10px; }
    .helper { color:var(--muted); font-size:13px; margin-top:8px; }

    /* Features */
    .features { display:grid; grid-template-columns: repeat(3,1fr); gap:16px; margin-top:20px; }
    .feature { background:#fff; border:1px solid var(--border); padding:16px; border-radius:10px; text-align:center; }
    .feature h4 { margin:8px 0 6px 0; }
    .feature p { margin:0; color:var(--muted); font-size:14px; }

    /* Grid helper */
    .grid { display:grid; grid-template-columns: 1fr 1fr; gap:16px; }

    /* Footer */
    footer { margin-top:40px; padding:28px 0 40px; border-top:1px solid var(--border); color:var(--muted); background:linear-gradient(180deg,#fff,#f3f7ff); }
    .footer-grid { display:grid; grid-template-columns: 1.2fr 0.8fr; gap:16px; max-width:1100px; margin:0 auto; padding:0 20px; }
    .links { display:flex; gap:12px; flex-wrap:wrap; }
    .tag-cloud { display:flex; gap:10px; flex-wrap:wrap; }
    .tag1 { font-size:12px; padding:6px 8px; border:1px dashed var(--border); border-radius:999px; background:#fff; color:var(--text); }

    /* Small utilities */
    .muted { color:var(--muted); font-size:13px; }
    .small { font-size:13px; color:var(--muted); }

    /* Responsive */
    @media (max-width: 900px) {
      .hero { grid-template-columns: 1fr; }
      .grid { grid-template-columns: 1fr; }
      .features { grid-template-columns: repeat(2,1fr); }
      .footer-grid { grid-template-columns: 1fr; padding:0 16px; }
    }
    @media (max-width: 620px) {
      .features { grid-template-columns: 1fr; }
      nav ul { display:none; }
      .mobile-toggle { display:inline-block; }
      .hero { padding:18px 0; }
      .form-row { grid-template-columns: 1fr; }
    }

    /* Small animations */
    .fade-in { animation: fadeIn .45s ease both; }
    @keyframes fadeIn { from { opacity:0; transform: translateY(6px); } to { opacity:1; transform:none; } }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="#">
        <span class="logo" aria-hidden="true"></span>
      </a>

      <nav aria-label="Ana navigasyon">
        <button class="mobile-toggle" id="mobileToggle" aria-expanded="false" aria-controls="mobileMenu">☰</button>
        <ul id="mainNav">
          <li><a href="#anasayfa">Ana Sayfa</a></li>
          <li><a href="#ozellikler">Özellikler</a></li>
          <li><a href="#iletisim">İletişim</a></li>
          <li><a href="login.php" class="small">Giriş</a></li>
          <li><a href="panel.php" class="cta">Panel</a></li>
          <li><a href="login.php">Giriş Yap</a></li>
          <a href="logout.php">Çıkış Yap</a>
        </ul>
      </nav>
    </div>

    <!-- Mobil menü (gizli) -->
    <div id="mobileMenu" style="display:none; padding:10px 20px; border-top:1px solid var(--border); background:#fff;">
      <a href="#anasayfa" style="display:block; padding:8px 0;">Ana Sayfa</a>
      <a href="#ozellikler" style="display:block; padding:8px 0;">Özellikler</a>
      <a href="#iletisim" style="display:block; padding:8px 0;">İletişim</a>
      <a href="login.php" style="display:block; padding:8px 0;">Giriş</a>
      <a href="panel.php" style="display:block; padding:8px 0; font-weight:600;">Panel</a>
    </div>
  </header>

  <main class="container">
    <section id="anasayfa" class="hero fade-in">
      <div>
        <h1>Modern ve Cevaplı Web Arayüzü</h1>
        <p class="lead">Bu şablon; form, kartlar, özellikler ve duyarlı düzen için hazır. Hızlıca özelleştirip projene entegre edebilirsin.</p>

        <div class="features" aria-hidden="false">
          <div class="feature">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="display:block;margin:0 auto 8px auto;">
              <circle cx="12" cy="12" r="10" stroke="#c7d2fe" stroke-width="2"></circle>
            </svg>
            <h4>Hafif Tasarım</h4>
            <p>Minimal, okunaklı ve performans odaklı stiller.</p>
          </div>
          <div class="feature">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="display:block;margin:0 auto 8px auto;">
              <rect x="3" y="3" width="18" height="18" stroke="#c7d2fe" stroke-width="2" rx="3"></rect>
            </svg>
            <h4>Kolay Özelleştirme</h4>
            <p>Değişkenler ve sınıflar ile hızlı tema değişimi.</p>
          </div>
          <div class="feature">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="display:block;margin:0 auto 8px auto;">
              <path d="M3 12h18" stroke="#c7d2fe" stroke-width="2"></path>
            </svg>
            <h4>Responsive</h4>
            <p>Mobil ve masaüstü için hazır medya sorguları.</p>
          </div>
        </div>
      </div>

      <aside>
        <div class="card">
          <h3 style="margin:0 0 8px 0;">Hızlı İletişim</h3>
          <p class="small" style="margin:0 0 12px 0;">Formu doldur, sana geri dönüş yapalım.</p>

          <form id="contactForm" novalidate>
            <div class="form-row">
              <input id="name" type="text" placeholder="Ad Soyad" required>
              <input id="email" type="email" placeholder="E-posta" required>
            </div>

            <div style="margin-top:10px;">
              <textarea id="message" placeholder="Mesajınız" required></textarea>
            </div>

            <div style="margin-top:12px; display:flex; gap:8px; align-items:center;">
              <button type="submit">Gönder</button>
              <a href="logout.php" class="small" style="color:var(--muted); text-decoration:underline;">Çıkış</a>
            </div>

            <p id="formHelper" class="helper" style="margin-top:10px;">Tüm alanlar zorunludur.</p>
          </form>
        </div>
      </aside>
    </section>

    <section id="ozellikler" style="margin-top:28px;">
      <h2>Detaylı Bölümler</h2>
      <div class="grid" style="margin-top:12px;">
        <div class="card">
          <h3 style="margin-top:0;">Blog Örneği</h3>
          <p class="small">Kısa bir blog kartı örneği. Başlık, özet ve bağlantı içerir.</p>
          <p style="margin-top:12px;"><a href="#" class="cta" style="display:inline-block;padding:8px 10px;">Oku</a></p>
        </div>
        <div class="card">
          <h3 style="margin-top:0;">Kullanıcı Paneli</h3>
          <p class="small">Panel sayfasına yönlendirme ve örnek içerik.</p>
          <p style="margin-top:12px;"><a href="panel.php" class="cta" style="background:#10b981;">Panele Git</a></p>
        </div>
      </div>
    </section>

    <section id="iletisim" style="margin-top:28px;">
      <h2>İletişim Bilgileri</h2>
      <div style="display:flex; gap:16px; flex-wrap:wrap; margin-top:12px;">
        <div class="card" style="flex:1; min-width:240px;">
          <h4 style="margin:0 0 8px 0;">Adres</h4>
          <p class="small" style="margin:0;">Yeşilyurt, Malatya, Türkiye</p>
        </div>
        <div class="card" style="flex:1; min-width:240px;">
          <h4 style="margin:0 0 8px 0;">E-posta</h4>
          <p class="small" style="margin:0;">iletisim@ornek.com</p>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="footer-grid">
      <div>
        <h3 style="margin:0 0 8px 0; color:var(--text)">Hakkımızda</h3>
        <p style="margin:0 0 12px 0; color:var(--muted)">Bu proje eğitim amaçlı hazırlanmıştır. Tasarım ve kod örnekleri kolayca özelleştirilebilir.</p>
        <div class="links">
          <a href="#">Gizlilik</a>
          <a href="#">Kullanım Koşulları</a>
          <a href="#">Yardım</a>
        </div>
        <p class="small" style="margin-top:12px;">© <span id="year"></span> ÖDEV. Tüm hakları saklıdır.</p>
      </div>

      <div>
        <h4 style="margin:0 0 8px 0; color:var(--text)">Etiketler</h4>
        <div class="tag-cloud">
          <span class="tag1">HTML</span>
          <span class="tag1">CSS</span>
          <span class="tag1">JS</span>
          <span class="tag1">Responsive</span>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // Mobil menü toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    mobileToggle.addEventListener('click', () => {
      const open = mobileMenu.style.display === 'block';
      mobileMenu.style.display = open ? 'none' : 'block';
      mobileToggle.setAttribute('aria-expanded', String(!open));
    });

    // Form doğrulama ve basit gönderim simülasyonu
    const form = document.getElementById('contactForm');
    const helper = document.getElementById('formHelper');
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const message = document.getElementById('message').value.trim();

      if (!name || !email || !message) {
        helper.textContent = 'Lütfen tüm alanları doldurun.';
        helper.style.color = 'crimson';
        return;
      }

      // Basit e-posta format kontrolü
      const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRe.test(email)) {
        helper.textContent = 'Geçerli bir e-posta girin.';
        helper.style.color = 'crimson';
        return;
      }

      // Başarılı gönderim simülasyonu
      helper.textContent = 'Mesajınız gönderildi. Teşekkürler!';
      helper.style.color = 'green';
      form.reset();
    });

    // Footer yılını güncelle
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>