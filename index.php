<?php
require_once 'config/db.php';
$pageTitle = "Home";
$basePath = "";

include 'includes/header.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Cormorant+Garamond:wght@600;700&display=swap');

.h-hero {
    background: linear-gradient(135deg, #1c1b1a 0%, #3a3530 100%);
    padding: 56px 28px 72px;
}
.h-hero-top { text-align:center; margin-bottom: 40px; }
.h-hero-top .eyebrow {
    color: #c1943c;
    letter-spacing: .35em;
    text-transform: uppercase;
    font-size: 12px;
    margin-bottom: 14px;
    font-weight: 600;
}
.h-hero-top h1 {
    font-family: 'Playfair Display', serif;
    font-weight: 900;
    font-style: italic;
    font-size: 42px;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.2;
    background: linear-gradient(90deg, #f2ede3 0%, #e8c785 50%, #c1943c 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.h-hero-cards { max-width: 1180px; margin: 0 auto; display:grid; grid-template-columns: 1fr 1fr; gap: 24px; }
.h-hero-card {
    background: #fbf9f5;
    border-radius: 24px;
    padding: 36px;
    position: relative;
    overflow: hidden;
    min-height: 260px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.h-hero-card .tag {
    display: inline-block;
    background: rgba(163,69,47,0.12);
    color: #a3452f;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .04em;
    padding: 6px 14px;
    border-radius: 20px;
    margin-bottom: 12px;
    width: fit-content;
}
.h-hero-card h3 {
    font-family: 'Playfair Display', serif;
    font-weight: 900;
    font-size: 30px;
    color: #1c1b1a;
    margin-bottom: 6px;
    max-width: 60%;
}
.h-hero-card .sub { color: #6b6560; font-size: 14px; margin-bottom: 20px; max-width: 60%; }
.h-hero-card .explore-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #1c1b1a;
    color: #f2ede3;
    padding: 12px 22px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 13px;
    letter-spacing: .04em;
    width: fit-content;
}
.h-hero-card .card-img {
    position: absolute;
    right: -10px;
    bottom: -10px;
    width: 190px;
    height: 190px;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: -12px 12px 30px rgba(0,0,0,0.15);
    transform: rotate(4deg);
}
.h-hero-card.card-2 .card-img { transform: rotate(-4deg); }
.h-hero-card:active {
    animation: cardJump 0.4s ease;
}
@keyframes cardJump {
    0%   { transform: scale(1) translateY(0); }
    30%  { transform: scale(0.95) translateY(4px); }
    60%  { transform: scale(1.05) translateY(-10px); }
    100% { transform: scale(1) translateY(0); }
}

@media (max-width: 760px) {
    .h-hero-cards { grid-template-columns: 1fr; }
    .h-hero-card h3, .h-hero-card .sub { max-width: 55%; }
    .h-hero-card .card-img { width: 130px; height: 130px; }
}
</style>

<section class="h-hero">
    <div class="h-hero-top">
        <div class="eyebrow">New Season Arrivals</div>
        <h1>Wardrobe staples, tailored for the way you actually live.</h1>
    </div>
    <div class="h-hero-cards">
        <div class="h-hero-card card-1">
            <div>
                <span class="tag">UPTO 40% OFF</span>
                <h3>Men's Collection</h3>
                <p class="sub">Shirts, blazers &amp; everyday essentials</p>
            </div>
            <a href="shop.php?category=Men" class="explore-btn">Explore →</a>
            <img src="images/shirt1.jpg" class="card-img" alt="Men's collection">
        </div>
        <div class="h-hero-card card-2">
            <div>
                <span class="tag">UPTO 40% OFF</span>
                <h3>Women's Collection</h3>
                <p class="sub">Dresses, wraps &amp; tailored fits</p>
            </div>
            <a href="shop.php?category=Women" class="explore-btn">Explore →</a>
            <img src="images/dress1.jpg" class="card-img" alt="Women's collection">
        </div>
        <div class="h-hero-card card-1">
            <div>
                <span class="tag">UPTO 30% OFF</span>
                <h3>Kids Collection</h3>
                <p class="sub">Playful, comfortable everyday wear</p>
            </div>
            <a href="shop.php?category=Kids" class="explore-btn">Explore →</a>
            <img src="images/tee1.jpg" class="card-img" alt="Kids collection">
        </div>
        <div class="h-hero-card card-2">
            <div>
                <span class="tag">UPTO 30% OFF</span>
                <h3>Accessories</h3>
                <p class="sub">Scarves, bags &amp; finishing touches</p>
            </div>
            <a href="shop.php?category=Accessories" class="explore-btn">Explore →</a>
            <img src="images/scarf1.jpg" class="card-img" alt="Accessories collection">
        </div>
    </div>
</section>

<style>
.h-placeholder-removed { display:none; }

.h-wrap { max-width: 1180px; margin: 0 auto; padding: 0 28px; }

.h-cats { padding: 64px 0 20px; }
.h-cats h2 {
    text-align:center;
    font-family:'Playfair Display', serif;
    font-weight: 700;
    font-style: italic;
    font-size:38px;
    margin-bottom: 8px;
    color: #1c1b1a;
}
.h-cats .h-subtitle { text-align:center; color:#8a8378; font-size:14px; letter-spacing:.15em; text-transform:uppercase; margin-bottom: 36px; }
.h-cat-grid { display:grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
.h-cat-card { border-radius: 16px; padding: 32px 16px; text-align:center; color:#fff; font-weight:700; letter-spacing:.06em; text-transform: uppercase; font-size: 14px; transition: transform .15s ease; }
.h-cat-card:hover { transform: translateY(-6px) scale(1.02); }
.h-cat-card .emoji { font-size: 38px; display:block; margin-bottom: 12px; }
.h-cat-1 { background: linear-gradient(135deg,#c1943c,#a97b2b); }
.h-cat-2 { background: linear-gradient(135deg,#6f7a5e,#566148); }
.h-cat-3 { background: linear-gradient(135deg,#a3452f,#832f1d); }
.h-cat-4 { background: linear-gradient(135deg,#3a3530,#1c1b1a); }

.h-features { padding: 64px 0; }
.h-feature-grid { display:grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.h-feature-card { background:#fff; border:1px solid #ddd5c5; border-radius:16px; padding:30px 22px; box-shadow: 0 4px 16px rgba(0,0,0,0.04); }
.h-feature-card .icon-circle { width:52px; height:52px; border-radius:50%; background:#f2ede3; display:flex; align-items:center; justify-content:center; margin-bottom:16px; }
.h-feature-card h4 { font-family:'Playfair Display', serif; font-weight:700; font-size:21px; margin-bottom:8px; }
.h-feature-card p { color:#6b6560; font-size:14px; margin:0; }

.h-about { background:#f2ede3; padding: 72px 0; }
.h-about-grid { display:grid; grid-template-columns: 300px 1fr; gap: 48px; align-items:center; }
.h-about-box {
    aspect-ratio: 1;
    background: #f2ede3;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 12px 40px rgba(28,27,26,0.15), inset 0 0 0 2px #c1943c;
    position: relative;
}
.h-about-box::before {
    content: '';
    position: absolute;
    inset: 18px;
    border-radius: 50%;
    border: 1px solid #ddd5c5;
}
.h-about-box span {
    font-family: 'Playfair Display', serif;
    font-size: 60px;
    color: #1c1b1a;
    font-weight: 900;
    font-style: italic;
    letter-spacing: -0.02em;
}
.h-about-copy .eyebrow { color:#c1943c; letter-spacing:.3em; text-transform:uppercase; font-size:13px; margin-bottom:12px; font-weight: 600; }
.h-about-copy h2 { font-family:'Playfair Display', serif; font-weight: 700; font-style: italic; font-size:36px; margin-bottom:18px; color:#1c1b1a; }
.h-about-copy p { line-height:1.85; color:#4a453f; margin-bottom:16px; font-size: 15px; }
.h-btn-outline { display:inline-block; border:1.5px solid #1c1b1a; color:#1c1b1a; padding:13px 28px; border-radius:30px; font-size:13px; letter-spacing:.08em; text-transform:uppercase; font-weight:600; margin-top:6px; }
.h-btn-outline:hover { background:#1c1b1a; color:#f2ede3; }

.h-cta { background:#1c1b1a; color:#f2ede3; text-align:center; padding:72px 28px; }
.h-cta h2 {
    font-family:'Playfair Display', serif;
    font-weight: 900;
    font-style: italic;
    font-size:40px;
    margin-bottom:14px;
    background: linear-gradient(90deg, #f2ede3 0%, #e8c785 50%, #c1943c 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.h-cta p { color:#cfc9bd; margin-bottom:28px; font-size: 15px; }

@media (max-width: 760px) {
    .h-cat-grid { grid-template-columns: repeat(2, 1fr); }
    .h-feature-grid { grid-template-columns: 1fr; }
    .h-about-grid { grid-template-columns: 1fr; }
    .h-about-box { max-width: 220px; margin: 0 auto; }
    .h-hero h1 { font-size: 36px; }
    .h-cats h2, .h-cta h2 { font-size: 28px; }
}
</style>

<section class="h-features">
    <div class="h-wrap h-feature-grid">
        <div class="h-feature-card">
            <div class="icon-circle">
                <svg width="26" height="26" viewBox="0 0 32 32" fill="none"><circle cx="16" cy="16" r="15" stroke="#c1943c" stroke-width="1.5"/><path d="M10 16l4 4 8-8" stroke="#c1943c" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <h4>Natural Fabrics</h4>
            <p>Linen, cotton &amp; cashmere blends chosen for comfort and durability.</p>
        </div>
        <div class="h-feature-card">
            <div class="icon-circle">
                <svg width="26" height="26" viewBox="0 0 32 32" fill="none"><rect x="4" y="9" width="24" height="16" rx="2" stroke="#c1943c" stroke-width="1.5"/><path d="M4 14h24" stroke="#c1943c" stroke-width="1.5"/></svg>
            </div>
            <h4>Cash on Delivery</h4>
            <p>Pay when your order arrives — no advance payment needed.</p>
        </div>
        <div class="h-feature-card">
            <div class="icon-circle">
                <svg width="26" height="26" viewBox="0 0 32 32" fill="none"><path d="M16 4l3.5 7.5L28 13l-6 6 1.5 9L16 24l-7.5 4L10 19l-6-6 8.5-1.5L16 4z" stroke="#c1943c" stroke-width="1.5" stroke-linejoin="round"/></svg>
            </div>
            <h4>Considered Design</h4>
            <p>Every piece chosen with care — no fast fashion shortcuts.</p>
        </div>
    </div>
</section>

<section class="h-cta">
    <h2>Ready to explore?</h2>
    <p>Browse our full range of men's, women's, kids' and accessory pieces.</p>
    <a href="shop.php" class="btn-main">Shop All Products</a>
</section>
<style><style>
.h-reviews { padding: 64px 0; background: #f2ede3; overflow: hidden; }
.h-reviews h2 { text-align:center; font-family:'Playfair Display', serif; font-style:italic; font-size:34px; margin-bottom:36px; color:#1c1b1a; }
.h-review-track-wrap { max-width: 700px; margin: 0 auto; overflow: hidden; }
.h-review-track { display: flex; transition: transform 0.6s ease-in-out; }
.h-review-slide { min-width: 100%; box-sizing: border-box; padding: 0 4px; }
.h-review-card { background:#fff; border-radius:14px; padding:22px 24px; box-shadow:0 2px 10px rgba(0,0,0,0.05); min-height: 120px; }
.h-review-card .stars { color:#c1943c; font-size:14px; margin-bottom:6px; }
.h-review-card .rname { font-weight:700; color:#1c1b1a; font-size:14px; }
.h-review-card p { color:#4a453f; font-size:14px; margin:6px 0 0; line-height:1.6; }
.h-review-dots { display:flex; justify-content:center; gap:8px; margin-top:20px; }
.h-review-dots span { width:8px; height:8px; border-radius:50%; background:#ddd5c5; cursor:pointer; transition: background .2s; }
.h-review-dots span.active { background:#1c1b1a; }
</style>

<section class="h-reviews" id="reviews">
    <div class="h-wrap">
        <h2>What Our Customers Say</h2>
        <div class="h-review-track-wrap">
            <div class="h-review-track" id="reviewTrack">
                <?php
                $reviews = $conn->query("SELECT name, rating, message FROM feedback ORDER BY created_at DESC LIMIT 10");
                $reviewCount = 0;
                if ($reviews && $reviews->num_rows > 0):
                    while ($r = $reviews->fetch_assoc()):
                        $reviewCount++;
                ?>
                <div class="h-review-slide">
                    <div class="h-review-card">
                        <div class="stars"><?php echo str_repeat("⭐", $r['rating']); ?></div>
                        <div class="rname"><?php echo htmlspecialchars($r['name']); ?></div>
                        <p><?php echo htmlspecialchars($r['message']); ?></p>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div class="h-review-slide">
                    <div class="h-review-card">
                        <p style="text-align:center;color:#8a8378;">No reviews yet. Be the first to share your experience!</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($reviewCount > 1): ?>
        <div class="h-review-dots" id="reviewDots"></div>
        <?php endif; ?>
    </div>
</section>

<script>
(function() {
    const track = document.getElementById('reviewTrack');
    const dotsWrap = document.getElementById('reviewDots');
    if (!track) return;
    const slides = track.children;
    const total = slides.length;
    if (total <= 1) return;

    let index = 0;

    for (let i = 0; i < total; i++) {
        const dot = document.createElement('span');
        if (i === 0) dot.classList.add('active');
        dot.addEventListener('click', () => { index = i; update(); });
        dotsWrap.appendChild(dot);
    }

    function update() {
        track.style.transform = `translateX(-${index * 100}%)`;
        [...dotsWrap.children].forEach((d, i) => d.classList.toggle('active', i === index));
    }

    setInterval(() => {
        index = (index + 1) % total;
        update();
    }, 3000);
})();
</script>
<?php include 'includes/footer.php'; ?>


