<?php
require_once 'config/db.php';
$basePath = "";
$pageTitle = "Order Confirmed";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$feedbackDone = isset($_GET['feedback']) && $_GET['feedback'] === '1';

include 'includes/header.php';
?>

<style>
.success-hero {
    position: relative;
    overflow: hidden;
    padding: 60px 28px 50px;
    text-align: center;
    background:
        radial-gradient(circle at 15% 20%, rgba(193,148,60,0.25) 0%, transparent 45%),
        radial-gradient(circle at 85% 80%, rgba(163,69,47,0.2) 0%, transparent 45%),
        linear-gradient(135deg, #1c1b1a 0%, #3a3530 50%, #1c1b1a 100%);
}
.success-hero .check-badge {
    width: 72px; height: 72px;
    border-radius: 50%;
    background: linear-gradient(135deg, #c1943c, #a97b2b);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 22px;
    box-shadow: 0 10px 30px rgba(193,148,60,0.4);
    position: relative; z-index: 2;
}
.success-hero h1 {
    font-family: 'Playfair Display', serif;
    font-weight: 900;
    font-style: italic;
    font-size: 34px;
    margin-bottom: 14px;
    position: relative; z-index: 2;
    background: linear-gradient(90deg, #f2ede3 0%, #e8c785 50%, #c1943c 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.success-hero .order-ref {
    display: inline-block;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(193,148,60,0.4);
    color: #e8c785;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .04em;
    margin-bottom: 14px;
    position: relative; z-index: 2;
}
.success-hero p.note { color: #cfc9bd; font-size: 15px; position: relative; z-index: 2; }

.success-body { background: #f9f7f2; padding: 50px 20px 70px; }
.of-wrap { max-width: 600px; margin: 0 auto; }

.of-feedback {
    background:#fff;
    border-radius:20px;
    padding:34px;
    box-shadow:0 12px 40px rgba(0,0,0,0.06);
    border: 1px solid #eee6d8;
}
.of-feedback h3 {
    font-family:'Playfair Display', serif;
    font-weight: 700;
    font-style: italic;
    font-size:24px;
    margin-bottom: 6px;
    color:#1c1b1a;
}
.of-feedback .of-sub { color:#8a8378; font-size:14px; margin-bottom:22px; }
.of-feedback input, .of-feedback textarea, .of-feedback select {
    width:100%;
    padding:13px 16px;
    border:1.5px solid #ddd5c5;
    border-radius:12px;
    margin-bottom:16px;
    font-size:14px;
    font-family:inherit;
    box-sizing:border-box;
    background: #fbf9f5;
    transition: border-color .15s ease, background .15s ease;
}
.of-feedback input:focus, .of-feedback textarea:focus, .of-feedback select:focus {
    outline: none;
    border-color: #c1943c;
    background: #fff;
}
.of-feedback button {
    background: linear-gradient(90deg, #c1943c, #a97b2b);
    color: #1c1b1a;
    border: none;
    padding: 15px 30px;
    border-radius: 30px;
    font-weight: 900;
    font-size: 13px;
    letter-spacing: .06em;
    text-transform: uppercase;
    cursor: pointer;
    box-shadow: 0 8px 22px rgba(193,148,60,0.35);
    transition: transform .15s ease;
}
.of-feedback button:hover { transform: translateY(-2px); }

.of-thankyou {
    background: linear-gradient(135deg, #1c1b1a, #3a3530);
    border-radius: 20px;
    padding: 34px;
    text-align: center;
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
}
.of-thankyou p {
    font-weight:700;
    color:#e8c785;
    font-size:17px;
    margin: 0;
}

.of-continue { text-align:center; margin-top:30px; }
.of-continue a {
    display:inline-block;
    background: #1c1b1a;
    color: #f2ede3;
    padding: 14px 36px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 13px;
    letter-spacing: .06em;
    text-transform: uppercase;
    text-decoration: none;
    transition: transform .15s ease;
}
.of-continue a:hover { transform: translateY(-2px); }
</style>

<div class="success-hero">
    <div class="check-badge">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none"><path d="M4 12.5l5 5L20 7" stroke="#1c1b1a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </div>
    <h1>Thank you! Your order has been placed.</h1>
    <div class="order-ref">Order Reference: #LT<?php echo str_pad($orderId, 5, '0', STR_PAD_LEFT); ?></div>
    <p class="note">We'll deliver your pieces soon. Pay by cash on delivery.</p>
</div>

<div class="success-body">
    <div class="of-wrap">
        <?php if ($feedbackDone): ?>
            <div class="of-thankyou">
    <p>🙏 Thanks so much for your feedback! We really appreciate it. 🎉</p>
</div>
            
        <?php else: ?>
            <div class="of-feedback">
                <h3>How was your shopping experience?</h3>
                <p class="of-sub">Your feedback helps us improve — takes just a minute.</p>
                <form method="POST" action="submit_feedback.php">
                    <input type="hidden" name="order_id" value="<?php echo $orderId; ?>">
                    <input type="text" name="name" placeholder="Your Name" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" required>
                    <select name="rating" required>
                        <option value="">Rate your experience</option>
                        <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                        <option value="4">⭐⭐⭐⭐ Good</option>
                        <option value="3">⭐⭐⭐ Okay</option>
                        <option value="2">⭐⭐ Poor</option>
                        <option value="1">⭐ Bad</option>
                    </select>
                    <textarea name="message" rows="3" placeholder="Tell us about your experience..." required></textarea>
                    <button type="submit">Submit Feedback</button>
                </form>
            </div>
        <?php endif; ?>

        <div class="of-continue">
            <a href="index.php">Continue Shopping</a>
        </div>
    </div>
</div>

<script>
(function() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const notes = [523.25, 659.25, 783.99];
        notes.forEach((freq, i) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = freq;
            osc.type = 'sine';
            const startTime = ctx.currentTime + (i * 0.15);
            gain.gain.setValueAtTime(0, startTime);
            gain.gain.linearRampToValueAtTime(0.3, startTime + 0.05);
            gain.gain.exponentialRampToValueAtTime(0.001, startTime + 0.6);
            osc.start(startTime);
            osc.stop(startTime + 0.6);
        });
    } catch (e) {
        console.log('Audio not supported');
    }
})();
</script>

<?php include 'includes/footer.php'; ?>