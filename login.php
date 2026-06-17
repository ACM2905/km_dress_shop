<?php
include 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<section class="auth-page" style="padding: 4rem 5%; max-width: 500px; margin: 0 auto; min-height: 80vh; display: flex; align-items: center;">
    <div style="background: #fff; padding: 3rem; border-radius: 15px; box-shadow: var(--card-shadow); text-align: center; width: 100%;">
        <h1 style="margin-bottom: 1.5rem;">Welcome Back</h1>
        <p style="color: var(--light-text); margin-bottom: 2rem;">Please enter your details to login.</p>

        <?php if ($error): ?>
            <div style="padding: 1rem; background: #f83c3133; color: #f83c31; border-radius: 5px; margin-bottom: 1rem; font-size: 0.9rem;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" style="text-align: left;">
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 0.8rem; border: 1px solid #eee; border-radius: 5px; background: #fafafa;">
            </div>
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border: 1px solid #eee; border-radius: 5px; background: #fafafa;">
            </div>

            <button type="submit" name="login" class="btn btn-primary" style="width: 100%; height: 50px;">Login</button>
        </form>

        <p style="margin-top: 2rem; font-size: 0.9rem; color: var(--light-text);">Don't have an account? <a href="register.php" style="color: var(--primary-color); font-weight: 600;">Sign Up Here</a></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
