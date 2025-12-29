<?php
/* Template Name: Frontend Login/Register */
get_header();

// Redirect logged-in users away from login page
if ( is_user_logged_in() ) {
    wp_redirect( home_url() );
    exit;
}

// Handle form submission
$login_errors = [];
if ( isset($_POST['login_submit']) ) {
    $creds = [
        'user_login'    => $_POST['username'],
        'user_password' => $_POST['password'],
        'remember'      => isset($_POST['remember']),
    ];
    $user = wp_signon( $creds, false );
    if ( is_wp_error($user) ) {
        $login_errors[] = $user->get_error_message();
    } else {
        wp_redirect( home_url() );
        exit;
    }
}

$register_errors = [];
if ( isset($_POST['register_submit']) ) {
    $username = sanitize_user($_POST['reg_username']);
    $email    = sanitize_email($_POST['reg_email']);
    $password = $_POST['reg_password'];

    $user_id = wp_create_user( $username, $password, $email );
    if ( is_wp_error($user_id) ) {
        $register_errors[] = $user_id->get_error_message();
    } else {
        wp_new_user_notification( $user_id, null, 'user' );
        wp_redirect( home_url() );
        exit;
    }
}
?>

<div class="login-register-container container">
    <div class="login-form">
        <h2>Login</h2>
        <?php foreach ($login_errors as $err) echo "<p style='color:red;'>$err</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <label><input type="checkbox" name="remember"> Remember Me</label><br>
            <button type="submit" name="login_submit">Log In</button>
        </form>
        <a href="<?php echo wp_lostpassword_url(); ?>">Forgot Password?</a>
    </div>

    <div class="register-form">
        <h2>Register</h2>
        <?php foreach ($register_errors as $err) echo "<p style='color:red;'>$err</p>"; ?>
        <form method="post">
            <input type="text" name="reg_username" placeholder="Username" required><br>
            <input type="email" name="reg_email" placeholder="Email" required><br>
            <input type="password" name="reg_password" placeholder="Password" required><br>
            <button type="submit" name="register_submit">Register</button>
        </form>
    </div>
</div>

<?php get_footer(); ?>
