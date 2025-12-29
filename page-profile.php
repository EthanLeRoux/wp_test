<?php
/* Template Name: Frontend Profile */
get_header();

// Redirect non-logged-in users to login page
if ( !is_user_logged_in() ) {
    wp_redirect( home_url('/login') ); // adjust if your login page slug is different
    exit;
}

// Get current user
$current_user = wp_get_current_user();
$update_message = '';

if ( isset($_POST['update_profile']) ) {
    // Sanitize inputs
    $display_name = sanitize_text_field($_POST['display_name']);
    $email        = sanitize_email($_POST['email']);
    $password     = $_POST['password'];

    $userdata = [
        'ID'           => $current_user->ID,
        'display_name' => $display_name,
        'user_email'   => $email,
    ];

    $user_id = wp_update_user($userdata);

    if ( !is_wp_error($user_id) && !empty($password) ) {
        wp_set_password($password, $current_user->ID);
    }

    if ( !is_wp_error($user_id) ) {
        $update_message = 'Profile updated successfully!';
        // Refresh current user info after password change
        wp_set_current_user($current_user->ID);
    } else {
        $update_message = $user_id->get_error_message();
    }
}
?>

<div class="profile-container container">
    <h2>Your Profile</h2>

    <?php if($update_message) echo "<p style='color:green;'>$update_message</p>"; ?>

    <form method="post">
        <label>Display Name</label><br>
        <input type="text" name="display_name" value="<?php echo esc_attr($current_user->display_name); ?>" required><br>

        <label>Email</label><br>
        <input type="email" name="email" value="<?php echo esc_attr($current_user->user_email); ?>" required><br>

        <label>New Password (leave blank to keep current)</label><br>
        <input type="password" name="password"><br>

        <button type="submit" name="update_profile">Update Profile</button>
    </form>

    <p><a href="<?php echo wp_logout_url( home_url() ); ?>">Log Out</a></p>
</div>

<?php get_footer(); ?>
