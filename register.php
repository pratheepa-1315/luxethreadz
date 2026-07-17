<?php
require_once 'config/db.php';
$basePath = "";
$pageTitle = "Register";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name === '' || $email === '' || $password === '') {
        $error = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "An account with this email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')");
            $stmt->bind_param("sss", $name, $email, $hash);
            $stmt->execute();

            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['user_name'] = $name;
            header("Location: index.php");
            exit;
        }
    }
}

include 'includes/header.php';
?>

<style>
.auth-hero {
    position: relative;
    padding: 70px 20px;
    overflow: hidden;
    min-height: 82vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background:
        radial-gradient(circle at 15% 20%, rgba(193,148,60,0.25) 0%, transparent 40%),
        radial-gradient(circle at 85% 80%, rgba(163,69,47,0.2) 0%, transparent 40%),
        linear-gradient(135deg, #1c1b1a 0%, #3a3530 50%, #1c1b1a 100%);
}
.auth-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        repeating-linear-gradient(45deg, rgba(193,148,60,0.04) 0, rgba(193,148,60,0.04) 1px, transparent 1px, transparent 40px),
        repeating-linear-gradient(-45deg, rgba(193,148,60,0.04) 0, rgba(193,148,60,0.04) 1px, transparent 1px, transparent 40px);
    z-index: 0;
}
.auth-hero .glow-1 {
    position: absolute;
    top: -80px; left: -80px;
    width: 280px; height: 280px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(193,148,60,0.3), transparent 70%);
    z-index: 0;
}
.auth-hero .glow-2 {
    position: absolute;
    bottom: -100px; right: -60px;
    width: 320px; height: 320px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(163,69,47,0.25), transparent 70%);
    z-index: 0;
}

.form-page {
    max-width: 400px;
    width: 100%;
    margin: 0 auto;
    position: relative;
    z-index: 2;
    background: rgba(255,255,255,0.98);
    border-radius: 24px;
    padding: 48px 40px;
    box-shadow: 0 25px 70px rgba(0,0,0,0.45);
    border: 1px solid rgba(193,148,60,0.3);
}
.form-page .brand-mark {
    text-align: center;
    font-size: 36px;
    margin-bottom: 10px;
}
.form-page h1 {
    font-family:'Playfair Display', serif;
    font-weight: 900;
    font-style: italic;
    font-size: 34px;
    margin-bottom: 6px;
    color: #1c1b1a;
    text-align: center;
}
.form-page .sub { color:#8a8378; font-size:14px; margin-bottom: 30px; text-align: center; }

.form-page .field { margin-bottom: 20px; }
.form-page .field label {
    display:block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #8a8378;
    margin-bottom: 8px;
}
.form-page .field input {
    width: 100%;
    box-sizing: border-box;
    padding: 14px 16px;
    border: 1.5px solid #ddd5c5;
    border-radius: 12px;
    font-size: 15px;
    font-family: inherit;
    background: #fbf9f5;
    transition: border-color .15s ease, background .15s ease;
}
.form-page .field input:focus {
    outline: none;
    border-color: #c1943c;
    background: #fff;
}

.form-page .btn {
    display: block;
    width: 100%;
    background: linear-gradient(90deg, #c1943c, #a97b2b);
    color: #1c1b1a;
    border: none;
    padding: 16px;
    border-radius: 30px;
    font-weight: 900;
    font-size: 14px;
    letter-spacing: .08em;
    text-transform: uppercase;
    cursor: pointer;
    transition: transform .15s ease;
    box-shadow: 0 8px 24px rgba(193,148,60,0.35);
    margin-top: 8px;
}
.form-page .btn:hover { transform: translateY(-2px); }

.form-page .alert {
    background: #fdecea;
    color: #a3452f;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
}

.form-footnote { text-align: center; font-size: 14px; color: #4a453f; margin-top: 24px; }
.form-footnote a { color: #a3452f; font-weight: 600; }
</style>

<div class="auth-hero">
    <div class="glow-1"></div>
    <div class="glow-2"></div>

    <div class="form-page">
        <div class="brand-mark">👗</div>
        <h1>Create Account</h1>
        <p class="sub">Join Luxe Threads for a faster checkout.</p>

        <?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <form method="POST">
            <div class="field">
                <label>Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
            </div>
            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
            <div class="field">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Create Account</button>
        </form>
        <div class="form-footnote">Already have an account? <a href="login.php">Login</a></div>
        <div class="form-footnote" style="margin-top:10px;"><a href="index.php">← Back to Home</a></div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>