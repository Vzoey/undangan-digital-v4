<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
<title>Marco & Yeji - Wedding Invitation</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
:root {
  --soft-blush: #fdf2f0;
  --dusty-rose: #d4a5a5;
  --deep-rose: #b5838d;
  --charcoal: #3e3c3d;
  --gold-leaf: #c9ab73;
  --white: #ffffff;
  --shadow-sm: 0 15px 40px rgba(0,0,0,0.05);
  --shadow-md: 0 20px 45px rgba(0,0,0,0.08);
}
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
html {
  scroll-behavior: smooth;
}
body {
  font-family: 'Poppins', sans-serif;
  background: var(--soft-blush);
  color: var(--charcoal);
  overflow-x: hidden;
}
/* Custom Scrollbar */
::-webkit-scrollbar {
  width: 6px;
}
::-webkit-scrollbar-track {
  background: #f5e1df;
}
::-webkit-scrollbar-thumb {
  background: var(--dusty-rose);
  border-radius: 10px;
}
/* COVER SECTION - SPLASH JAPANESE MODERN */
.cover {
  position: fixed;
  inset: 0;
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 1.2s cubic-bezier(0.23, 1, 0.32, 1);
  overflow: hidden;
}
.cover::before {
  content: '';
  position: absolute;
  inset: 0;
  background: rgba(30, 20, 25, 0.45);
  z-index: 1;
  backdrop-filter: blur(2px);
}
.cover-bg {
  position: absolute;
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(0.85) contrast(1.05);
}
.cover-card {
  position: relative;
  z-index: 2;
  background: rgba(255, 250, 245, 0.96);
  backdrop-filter: blur(0px);
  width: 88%;
  max-width: 500px;
  padding: 2.5rem 2rem;
  border-radius: 64px 32px 64px 32px;
  text-align: center;
  box-shadow: 0 30px 50px rgba(0,0,0,0.2);
  border: 1px solid rgba(255,255,240,0.6);
}
.cover-card small {
  font-size: 0.75rem;
  letter-spacing: 4px;
  text-transform: uppercase;
  color: var(--deep-rose);
  font-weight: 500;
}
.cover-card h1 {
  font-family: 'Playfair Display', serif;
  font-size: 3.8rem;
  margin: 0.75rem 0;
  line-height: 1.2;
  color: #3e2c2a;
}
.cover-card h1 span {
  font-size: 2rem;
  font-weight: 400;
  color: var(--gold-leaf);
}
.cover-card p {
  color: #7a6a68;
  font-size: 0.9rem;
  margin: 1rem 0;
}
.guest-tag {
  background: var(--soft-blush);
  padding: 1rem;
  border-radius: 40px;
  margin: 1.8rem 0;
  border: 1px solid #eedfdc;
}
.guest-tag small {
  color: #b68b82;
}
.guest-tag h2 {
  font-size: 1.4rem;
  font-weight: 600;
  font-family: 'Poppins', sans-serif;
  margin-top: 6px;
  color: #5b3c37;
}
.open-btn {
  background: linear-gradient(135deg, #c99b8f, #b27a6e);
  border: none;
  width: 100%;
  padding: 1rem;
  border-radius: 50px;
  color: white;
  font-weight: 700;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s;
  box-shadow: 0 6px 14px rgba(0,0,0,0.1);
}
.open-btn:hover {
  transform: translateY(-3px);
  background: linear-gradient(135deg, #d4a394, #bf887b);
}
/* MAIN CONTENT */
.main-content {
  opacity: 0;
  transition: opacity 1s ease;
}
body.opened {
  overflow: auto;
}
body.opened .cover {
  transform: translateY(-100%);
  visibility: hidden;
}
body.opened .main-content {
  opacity: 1;
}
/* HERO SECTION with Japanese pattern */
.hero {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
  padding: 120px 24px 80px;
  position: relative;
  background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23d4a5a5" opacity="0.08"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>');
  background-repeat: repeat;
  background-size: 40px;
}
.hero h2 {
  font-size: 0.9rem;
  letter-spacing: 6px;
  color: var(--deep-rose);
  font-weight: 500;
  margin-bottom: 1rem;
}
.hero h1 {
  font-family: 'Playfair Display', serif;
  font-size: 5rem;
  line-height: 1.1;
  margin-bottom: 1rem;
}
.hero h1 span {
  color: var(--gold-leaf);
  font-weight: 400;
}
.hero .quote {
  max-width: 550px;
  font-style: italic;
  color: #7e6864;
  border-top: 1px solid #eedad5;
  border-bottom: 1px solid #eedad5;
  padding: 1rem 0;
  margin: 1.5rem 0;
}
/* Countdown modern */
.countdown-modern {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
  justify-content: center;
  margin-top: 2rem;
}
.time-unit {
  background: white;
  width: 95px;
  padding: 1rem 0;
  border-radius: 80px;
  box-shadow: var(--shadow-sm);
  backdrop-filter: blur(4px);
  background: rgba(255,255,245,0.9);
}
.time-unit span {
  font-size: 2.2rem;
  font-weight: 800;
  color: var(--dusty-rose);
  display: block;
  font-family: 'Playfair Display', serif;
}
.time-unit small {
  font-size: 0.7rem;
  font-weight: 500;
  text-transform: uppercase;
}
/* Section umum */
.section {
  padding: 90px 6%;
}
.section-title {
  text-align: center;
  margin-bottom: 60px;
}
.section-title small {
  letter-spacing: 5px;
  color: var(--deep-rose);
  font-size: 0.75rem;
  font-weight: 500;
}
.section-title h2 {
  font-family: 'Playfair Display', serif;
  font-size: 3.5rem;
  margin-top: 10px;
  color: #4a3532;
}
/* Couple Cards - lebih elegan */
.couple-wrap {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 40px;
}
.couple-card {
  background: white;
  border-radius: 48px;
  overflow: hidden;
  box-shadow: var(--shadow-md);
  transition: transform 0.3s;
}
.couple-card:hover {
  transform: translateY(-8px);
}
.couple-img {
  width: 100%;
  height: 480px;
  object-fit: cover;
  filter: grayscale(10%);
}
.couple-info {
  padding: 2rem;
  text-align: center;
}
.couple-info h3 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
}
.couple-info p {
  color: #b48a7f;
  margin-top: 5px;
}
.ig-icon {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #f7efec;
  padding: 6px 18px;
  border-radius: 40px;
  margin-top: 15px;
  font-size: 0.8rem;
  color: #926b60;
}
/* Gallery grid masonry style */
.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 24px;
}
.gallery-grid img {
  width: 100%;
  height: 330px;
  object-fit: cover;
  border-radius: 36px;
  box-shadow: 0 12px 22px rgba(0,0,0,0.08);
  transition: all 0.4s;
}
.gallery-grid img:hover {
  transform: scale(1.02);
}
/* Event cards */
.event-container {
  background: white;
  border-radius: 64px;
  padding: 3rem;
  box-shadow: var(--shadow-sm);
}
.event-split {
  display: flex;
  gap: 30px;
  flex-wrap: wrap;
}
.event-block {
  flex: 1;
  background: #fef8f6;
  padding: 2rem;
  border-radius: 40px;
  text-align: center;
}
.event-block i {
  font-size: 2rem;
  color: var(--gold-leaf);
  margin-bottom: 10px;
}
.event-block h3 {
  font-size: 1.8rem;
  font-family: 'Playfair Display', serif;
  margin: 8px 0;
}
.event-block p {
  color: #7f6a65;
  line-height: 1.6;
}
.map-frame {
  margin-top: 35px;
  border-radius: 40px;
  overflow: hidden;
  height: 300px;
}
.map-frame iframe {
  width: 100%;
  height: 100%;
}
.map-btn {
  display: inline-block;
  margin-top: 30px;
  background: var(--dusty-rose);
  padding: 12px 32px;
  border-radius: 50px;
  color: white;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
}
.map-btn:hover {
  background: #b27a6e;
}
/* Gift card gaya jepang */
.gift-card {
  background: linear-gradient(125deg, #ffffff, #fff3f0);
  padding: 3rem;
  border-radius: 64px;
  text-align: center;
  box-shadow: var(--shadow-md);
  border: 1px solid #eedad5;
}
.gift-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 3rem;
  margin: 15px 0;
}
.rekening-box {
  background: #f5e7e3;
  display: inline-block;
  padding: 12px 28px;
  border-radius: 60px;
  font-size: 1.4rem;
  font-weight: 700;
  letter-spacing: 2px;
  margin: 20px 0;
  color: #6f4a40;
}
.copy-btn {
  background: var(--deep-rose);
  border: none;
  padding: 12px 32px;
  border-radius: 50px;
  color: white;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
}
/* Form wishes */
.wish-form {
  background: white;
  border-radius: 56px;
  padding: 2rem;
  box-shadow: var(--shadow-sm);
}
.input-field {
  width: 100%;
  padding: 16px 20px;
  margin: 12px 0;
  border: 1px solid #f0dbd6;
  border-radius: 50px;
  background: #fffbfa;
  font-family: 'Poppins', sans-serif;
}
textarea.input-field {
  border-radius: 32px;
  resize: vertical;
}
.send-btn {
  background: var(--dusty-rose);
  border: none;
  width: 100%;
  padding: 14px;
  border-radius: 50px;
  color: white;
  font-weight: bold;
  cursor: pointer;
  font-size: 1rem;
}
.comment-list {
  margin-top: 35px;
}
.comment-item {
  background: white;
  border-radius: 35px;
  padding: 1.6rem;
  margin-bottom: 20px;
  border-left: 8px solid var(--gold-leaf);
  box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}
.comment-item strong {
  font-size: 1.1rem;
  color: #573e39;
  display: block;
  margin-bottom: 8px;
}
.comment-item p {
  color: #7d6260;
  line-height: 1.5;
}
/* Footer */
.footer {
  padding: 50px 20px;
  text-align: center;
  border-top: 1px solid #eed1cb;
  color: #aa877e;
  font-size: 0.8rem;
}
/* Music button */
.music-player {
  position: fixed;
  bottom: 25px;
  right: 25px;
  width: 55px;
  height: 55px;
  background: #cfa298;
  border-radius: 50%;
  display: none;
  align-items: center;
  justify-content: center;
  color: white;
  cursor: pointer;
  z-index: 999;
  box-shadow: 0 8px 18px rgba(0,0,0,0.2);
  backdrop-filter: blur(4px);
}
body.opened .music-player {
  display: flex;
}
/* Responsive */
@media (max-width: 850px) {
  .hero h1 {
    font-size: 3.5rem;
  }
  .section-title h2 {
    font-size: 2.8rem;
  }
  .couple-wrap {
    grid-template-columns: 1fr;
    gap: 40px;
  }
  .couple-img {
    height: 380px;
  }
  .event-split {
    flex-direction: column;
  }
  .gift-card h3 {
    font-size: 2.2rem;
  }
  .rekening-box {
    font-size: 1rem;
    padding: 8px 20px;
  }
  .time-unit {
    width: 75px;
  }
}
</style>
</head>
<body>

<?php
// Dynamic variables (preserve original logic)
$nama_tamu = isset($_GET['to']) ? htmlspecialchars($_GET['to']) : 'Tamu Undangan';
$pria   = "Marco";
$wanita = "Yeji";
$ig_pria   = "marco_wed";
$ig_wanita = "yezyizhere";
$tanggal_wedding = "2026-05-12";
$akad_mulai      = "09:45:00";
$jam_akad    = "09.45 - 11.00 WIB";
$jam_resepsi = "11.00 - Selesai";
$nama_gedung      = "Gedung Serbaguna";
$alamat_lengkap   = "Jl. Sarjadi, Bandung";
$google_maps_link = "https://maps.app.goo.gl/vTmFe14rHsLwu74z8";
$embed_url        = "https://maps.google.com/maps?q=Bandung+Jl.+Sarjadi&t=&z=15&ie=UTF8&iwloc=&output=embed";
$musik_url = "assets/akumemilihmu.mp3";
$file_penyimpanan = "assets/ucapan.txt";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kirim_ucapan'])) {
    $nama   = htmlspecialchars($_POST['nama']);
    $ucapan = htmlspecialchars($_POST['ucapan']);
    $waktu  = date("d-m-Y H:i");
    if (!empty($nama) && !empty($ucapan)) {
        $data_baru = "<strong>".$nama."</strong>|".$ucapan."|".$waktu."\n";
        file_put_contents($file_penyimpanan, $data_baru, FILE_APPEND);
        header("Location: ".$_SERVER['PHP_SELF']."?to=".urlencode($nama_tamu)."#wish");
        exit;
    }
}
?>

<audio id="bgmAudio" loop>
    <source src="<?= $musik_url ?>" type="audio/mpeg">
</audio>
<div class="music-player" onclick="toggleMusic()">
    <i class="fas fa-music"></i>
</div>

<!-- COVER SECTION dengan ilustrasi seperti foto (seremonial jepang modern) -->
<section class="cover">
    <img class="cover-bg" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80" alt="wedding background">
    <div class="cover-card">
        <small>WEDDING INVITATION</small>
        <h1><?= $pria ?> <span>&</span> <?= $wanita ?></h1>
        <p>“あなたと一緒に、すべてが特別になる”<br>Bersamamu, segalanya terasa istimewa</p>
        <div class="guest-tag">
            <small>Kepada Yth.</small>
            <h2><?= $nama_tamu ?></h2>
        </div>
        <button class="open-btn" onclick="openInvitation()">
            <i class="fas fa-envelope-open-text"></i> Buka Undangan
        </button>
    </div>
</section>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- Hero + countdown -->
    <section class="hero">
        <h2>12 MEI 2026</h2>
        <h1><?= $pria ?><br><span>✧</span><br><?= $wanita ?></h1>
        <div class="quote">
            “Cinta bukan tentang menemukan seseorang untuk hidup bersama, tetapi menemukan seseorang yang tanpanya kita tak bisa hidup.”
        </div>
        <div class="countdown-modern">
            <div class="time-unit"><span id="days">00</span><small>Hari</small></div>
            <div class="time-unit"><span id="hours">00</span><small>Jam</small></div>
            <div class="time-unit"><span id="minutes">00</span><small>Menit</small></div>
            <div class="time-unit"><span id="seconds">00</span><small>Detik</small></div>
        </div>
    </section>

    <!-- About Couple -->
    <section class="section">
        <div class="section-title">
            <small>TENTANG KAMI</small>
            <h2>The Couple</h2>
        </div>
        <div class="couple-wrap">
            <div class="couple-card">
                <img class="couple-img" src="assets/pria.jpg" alt="groom">
                <div class="couple-info">
                    <h3><?= $pria ?></h3>
                    <p>Putra dari Bapak Fulan & Ibu Fulanah</p>
                    <?php if($ig_pria): ?>
                    <div class="ig-icon"><i class="fab fa-instagram"></i> @<?= $ig_pria ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="couple-card">
                <img class="couple-img" src="assets/wanita.jpg" alt="bride">
                <div class="couple-info">
                    <h3><?= $wanita ?></h3>
                    <p>Putri dari Bapak Fulan & Ibu Fulanah</p>
                    <?php if($ig_wanita): ?>
                    <div class="ig-icon"><i class="fab fa-instagram"></i> @<?= $ig_wanita ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery / 思い出の瞬間 -->
    <section class="section">
        <div class="section-title">
            <small>GALLERY</small>
            <h2>思い出の瞬間</h2>
        </div>
        <div class="gallery-grid">
            <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=900&q=80" alt="couple pic">
            <img src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=900&q=80" alt="wedding">
            <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=900&q=80" alt="flower">
            <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=80" alt="ring">
        </div>
    </section>

    <!-- Event Details (Akad & Resepsi) -->
    <section class="section">
        <div class="section-title">
            <small>WEDDING EVENT</small>
            <h2>Rangkaian Acara</h2>
        </div>
        <div class="event-container">
            <div class="event-split">
                <div class="event-block">
                    <i class="fas fa-ring"></i>
                    <h3>Akad Nikah</h3>
                    <p><?= $jam_akad ?></p>
                    <p><?= $nama_gedung ?><br><?= $alamat_lengkap ?></p>
                </div>
                <div class="event-block">
                    <i class="fas fa-champagne-glasses"></i>
                    <h3>Resepsi</h3>
                    <p><?= $jam_resepsi ?></p>
                    <p><?= $nama_gedung ?><br><?= $alamat_lengkap ?></p>
                </div>
            </div>
            <div class="map-frame">
                <iframe frameborder="0" src="<?= $embed_url ?>" allowfullscreen></iframe>
            </div>
            <div style="text-align: center;">
                <a href="<?= $google_maps_link ?>" target="_blank" class="map-btn"><i class="fas fa-map-marker-alt"></i> Buka di Google Maps</a>
            </div>
        </div>
    </section>

    <!-- Gift Section with Rekening -->
    <section class="section">
        <div class="gift-card">
            <small>WEDDING GIFT</small>
            <h3>ご祝儀</h3>
            <p>Kehadiran dan doa restu Anda merupakan hadiah terindah. Namun jika ingin memberikan tanda kasih:</p>
            <div class="rekening-box" id="rekeningText">BCA 1234 5678 9010</div>
            <p style="font-size: 0.8rem;">a.n Marco</p>
            <button class="copy-btn" onclick="copyRekening()"><i class="fas fa-copy"></i> Salin Nomor Rekening</button>
        </div>
    </section>

    <!-- Ucapan & Doa -->
    <section class="section" id="wish">
        <div class="section-title">
            <small>Ucapan & Doa</small>
            <h2>お祝いのメッセージ</h2>
        </div>
        <div class="wish-form">
            <form method="POST">
                <input type="text" name="nama" class="input-field" placeholder="Nama Anda" required>
                <textarea name="ucapan" rows="4" class="input-field" placeholder="Tulis ucapan & doa..." required></textarea>
                <button type="submit" name="kirim_ucapan" class="send-btn"><i class="fas fa-paper-plane"></i> Kirim Ucapan</button>
            </form>
        </div>
        <div class="comment-list">
            <?php
            if(file_exists($file_penyimpanan)){
                $semua_ucapan = file($file_penyimpanan);
                $semua_ucapan = array_reverse($semua_ucapan);
                foreach($semua_ucapan as $baris){
                    $data = explode("|", $baris);
                    if(count($data) >= 2){
                        echo '<div class="comment-item">
                                <strong><i class="fas fa-heart" style="color:#d4a5a5;"></i> '.$data[0].'</strong>
                                <p>“'.$data[1].'”</p>
                              </div>';
                    }
                }
            } else {
                echo '<div class="comment-item"><strong>Sakura Putri</strong><p>Selamat menempuh hidup baru! Semoga menjadi keluarga sakinah 🌸</p></div>
                      <div class="comment-item"><strong>Hana Yuki</strong><p>Happy wedding Marco & Yeji! Bahagia selalu 💖</p></div>';
            }
            ?>
        </div>
    </section>

    <footer class="footer">
        <p>© 2026 <?= $pria ?> & <?= $wanita ?> — ありがとうございます</p>
        <p style="margin-top: 8px;">Terima kasih atas doa restunya</p>
    </footer>
</div>

<script>
    const audioPlayer = document.getElementById("bgmAudio");
    function openInvitation() {
        document.body.classList.add("opened");
        audioPlayer.play().catch(e=>console.log("Autoplay blocked"));
    }
    function toggleMusic() {
        if(audioPlayer.paused) {
            audioPlayer.play();
        } else {
            audioPlayer.pause();
        }
    }
    function copyRekening() {
        const rekeningText = document.getElementById("rekeningText").innerText;
        navigator.clipboard.writeText(rekeningText).then(() => {
            alert("Nomor rekening berhasil disalin: " + rekeningText);
        }).catch(() => alert("Gagal menyalin"));
    }
    // Countdown logic
    const targetDate = new Date("<?= $tanggal_wedding . ' ' . $akad_mulai ?>").getTime();
    const countdownInterval = setInterval(() => {
        const now = new Date().getTime();
        const distance = targetDate - now;
        if(distance < 0) {
            clearInterval(countdownInterval);
            document.getElementById("days").innerHTML = "00";
            document.getElementById("hours").innerHTML = "00";
            document.getElementById("minutes").innerHTML = "00";
            document.getElementById("seconds").innerHTML = "00";
            return;
        }
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        document.getElementById("days").innerHTML = String(days).padStart(2,'0');
        document.getElementById("hours").innerHTML = String(hours).padStart(2,'0');
        document.getElementById("minutes").innerHTML = String(minutes).padStart(2,'0');
        document.getElementById("seconds").innerHTML = String(seconds).padStart(2,'0');
    }, 1000);
</script>
</body>
</html>