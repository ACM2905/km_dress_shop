<?php
include 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);

    // Check if email exists
    $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check_email->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        $sql = "INSERT INTO users (name, email, password, phone, address) VALUES ('$name', '$email', '$password', '$phone', '$address')";
        if ($conn->query($sql)) {
            $success = "Registration successful! Please login.";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<section class="auth-page" style="padding: 4rem 5%; max-width: 500px; margin: 0 auto;">
    <div style="background: #fff; padding: 3rem; border-radius: 15px; box-shadow: var(--card-shadow); text-align: center;">
        <h1 style="margin-bottom: 1.5rem;">Create Account</h1>
        <p style="color: var(--light-text); margin-bottom: 2rem;">Join KM Dress Shop for a better shopping experience.</p>

        <?php if ($error): ?>
            <div style="padding: 1rem; background: #f83c3133; color: #f83c31; border-radius: 5px; margin-bottom: 1rem; font-size: 0.9rem;"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div style="padding: 1rem; background: #27ae6033; color: #27ae60; border-radius: 5px; margin-bottom: 1rem; font-size: 0.9rem;"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST" style="text-align: left;">
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem;">Full Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 0.8rem; border: 1px solid #eee; border-radius: 5px; background: #fafafa;">
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 0.8rem; border: 1px solid #eee; border-radius: 5px; background: #fafafa;">
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border: 1px solid #eee; border-radius: 5px; background: #fafafa;">
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem;">Phone</label>
                <input type="text" name="phone" style="width: 100%; padding: 0.8rem; border: 1px solid #eee; border-radius: 5px; background: #fafafa;">
            </div>
            <div class="form-group" style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem;">Address</label>
                <textarea name="address" style="width: 100%; padding: 0.8rem; border: 1px solid #eee; border-radius: 5px; background: #fafafa; height: 100px; resize: none;"></textarea>
            </div>

            <button type="submit" name="register" class="btn btn-primary" style="width: 100%; height: 50px;">Sign Up</button>
        </form>

        <p style="margin-top: 2rem; font-size: 0.9rem; color: var(--light-text);">Already have an account? <a href="login.php" style="color: var(--primary-color); font-weight: 600;">Login Here</a></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
