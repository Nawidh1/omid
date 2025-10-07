<?php
$page_title = 'Galerij';
$current_page = 'gallery';
require_once 'includes/header.php';

// Simple gallery array; add your own images to /images and list them here
$images = array_fill(0, 8, 'images/hero.jpg');
// Inspiratie captions (worden herhaald indien minder dan images)
$captions = [
    'Skin fade • Strak en modern',
    'Classic cut • Tijdloos & net',
    'Crop • Textuur & volume',
    'Pompadour • Volumineus',
    'Low fade • Subtiel',
    'Mid fade • Clean lines',
    'Buzz cut • Fris & kort',
    'Quiff • Natural lift',
];
?>

<style>
    /* Inspiration cards */
    .inspo-card { position: relative; overflow: hidden; border-radius: 14px; padding: 8px; background: linear-gradient(180deg,#f1f5f9,#ffffff); border: 1px solid rgba(15,23,42,.08); box-shadow: 0 10px 24px rgba(2,6,23,.06); }
    .inspo-img { width:100%; height:auto; display:block; border-radius: 10px; border:1px solid rgba(15,23,42,.06); box-shadow:0 12px 28px rgba(2,6,23,.10); transition: transform .35s ease, filter .35s ease; }
    .inspo-overlay { position:absolute; inset:8px; display:flex; align-items:flex-end; justify-content:center; background: linear-gradient(180deg, rgba(2,6,23,0) 35%, rgba(2,6,23,.75) 100%); opacity:0; padding:16px; border-radius: 10px; transition: opacity .3s ease; pointer-events: none; }
    .inspo-caption { color:#fff; font-weight:600; letter-spacing:.3px; font-size:.9rem; text-transform:none; text-shadow:0 1px 2px rgba(0,0,0,.35); background: rgba(15,23,42,.45); border:1px solid rgba(255,255,255,.18); padding:6px 12px; border-radius:999px; backdrop-filter: blur(6px); }
    .inspo-card:hover .inspo-img { transform: scale(1.02); filter: saturate(1.06); }
    .inspo-card:hover .inspo-overlay { opacity:1; pointer-events:auto; }
    .inspo-card:hover .inspo-caption { background: rgba(15,23,42,.6); }
</style>

<div class="container py-4">
    <!-- Page header -->
    <div class="styled-header text-center py-5 mb-5">
        <div class="header-icon mb-3">
            <i class="fas fa-images"></i>
        </div>
        <h1 class="styled-title mb-3">Galerij</h1>
        <p class="styled-subtitle mb-4">Laat je inspireren door recente herenkapsels</p>
        <div class="header-ornament">
            <div class="ornament-line"></div>
            <div class="ornament-diamond"></div>
            <div class="ornament-line"></div>
        </div>
    </div>

    <div class="row g-3" id="gallery-grid">
        <?php foreach ($images as $i => $src): $label = $captions[$i % count($captions)]; ?>
            <div class="col-12 col-md-6 col-lg-6">
                <div class="inspo-card">
                    <img src="<?php echo htmlspecialchars($src); ?>" class="inspo-img" alt="<?php echo htmlspecialchars($label); ?>">
                    <div class="inspo-overlay">
                        <div class="inspo-caption small"><?php echo htmlspecialchars($label); ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
/* Lightbox (popup) styles) */
.lightbox { position: fixed; inset: 0; background: rgba(0,0,0,.82); display: none; align-items: center; justify-content: center; z-index: 1060; }
.lightbox.open { display: flex; animation: lbFadeIn .18s ease-out; }
.lightbox-image { max-width: 92vw; max-height: 86vh; border-radius: 10px; box-shadow: 0 22px 60px rgba(0,0,0,.55); }
.lightbox-close { position: absolute; top: 14px; right: 14px; background: rgba(15,23,42,.55); color: #fff; border: 1px solid rgba(255,255,255,.25); border-radius: 999px; width: 38px; height: 38px; display: grid; place-items: center; font-size: 22px; line-height: 1; cursor: pointer; }
.lightbox-close:hover { background: rgba(15,23,42,.75); }
@keyframes lbFadeIn { from { opacity: 0 } to { opacity: 1 } }
/* Pointer cue on images */
.inspo-img { cursor: zoom-in; }
</style>

<!-- Lightbox markup -->
<div id="lightbox" class="lightbox" aria-hidden="true" role="dialog" aria-label="Foto weergave">
  <button class="lightbox-close" aria-label="Sluiten">&times;</button>
  <img class="lightbox-image" alt="">
</div>

<script>
// Enable lightbox on gallery images
(function(){
  const lightbox = document.getElementById('lightbox');
  const imgEl = lightbox.querySelector('.lightbox-image');
  const closeBtn = lightbox.querySelector('.lightbox-close');
  const images = document.querySelectorAll('.inspo-img');

  function open(src, alt){
    imgEl.src = src; imgEl.alt = alt || '';
    lightbox.classList.add('open');
    lightbox.setAttribute('aria-hidden','false');
    document.body.style.overflow = 'hidden';
    setTimeout(()=> closeBtn.focus(), 0);
  }
  function close(){
    lightbox.classList.remove('open');
    lightbox.setAttribute('aria-hidden','true');
    document.body.style.overflow = '';
    imgEl.src = '';
  }

  images.forEach(img => {
    img.addEventListener('click', () => open(img.src, img.alt));
    img.addEventListener('keydown', (e) => {
      if((e.key === 'Enter' || e.key === ' ') && document.activeElement === img){
        e.preventDefault(); open(img.src, img.alt);
      }
    });
    img.tabIndex = 0;
    img.setAttribute('role','button');
    img.setAttribute('aria-label','Open afbeelding');
  });

  closeBtn.addEventListener('click', close);
  lightbox.addEventListener('click', (e) => { if(e.target === lightbox) close(); });
  window.addEventListener('keydown', (e) => { if(e.key === 'Escape' && lightbox.classList.contains('open')) close(); });
})();
</script>

<?php require_once 'includes/footer.php'; ?>


