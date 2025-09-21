<?php
/*
Plugin Name: Simple Login Customizer
Description: Customize WordPress login page with custom logo and colors with live preview
Version: 1.1
Author: Kehinde Egunjobi
*/

// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

// Add menu item to WordPress admin
function slc_add_admin_menu() {
    $page = add_menu_page(
        'Login Customizer',
        'Login Customizer',
        'manage_options',
        'login-customizer',
        'slc_options_page',
        'dashicons-admin-appearance'
    );
    add_action('admin_print_styles-' . $page, 'slc_admin_styles');
}
add_action('admin_menu', 'slc_add_admin_menu');

// Add admin styles
function slc_admin_styles() {
    wp_enqueue_style('slc-admin-styles', plugins_url('css/admin.css', __FILE__));
    wp_enqueue_script('slc-preview', plugins_url('js/preview.js', __FILE__), array('jquery'), '1.0', true);
}

// Register plugin settings
function slc_settings_init() {
    register_setting('login_customizer', 'slc_settings', [
        'type' => 'array',
        'sanitize_callback' => 'slc_sanitize_settings'
    ]);
}
add_action('admin_init', 'slc_settings_init');

// Sanitize and handle file upload
function slc_sanitize_settings($input) {
    $output = get_option('slc_settings', array());
    
    if (!empty($_FILES['slc_logo']['name'])) {
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        
        $attachment_id = media_handle_upload('slc_logo', 0);
        
        if (!is_wp_error($attachment_id)) {
            $image_url = wp_get_attachment_url($attachment_id);
            $output['logo'] = $image_url;
        }
    } else {
        $output['logo'] = isset($output['logo']) ? $output['logo'] : '';
    }
    
    $output['background_color'] = sanitize_hex_color($input['background_color']) ?? '#f1f1f1';
    $output['button_color'] = sanitize_hex_color($input['button_color']) ?? '#2271b1';
    $output['text_color'] = sanitize_hex_color($input['text_color']) ?? '#3c434a';
    
    return $output;
}

// Create the options page HTML
function slc_options_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $settings = get_option('slc_settings', array(
        'logo' => '',
        'background_color' => '#f1f1f1',
        'button_color' => '#2271b1',
        'text_color' => '#3c434a'
    ));
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <div class="slc-container">
            <div class="slc-options">
                <form method="post" action="options.php" enctype="multipart/form-data">
                    <?php
                    settings_fields('login_customizer');
                    do_settings_sections('login_customizer');
                    ?>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">Upload Logo</th>
                            <td>
                                <input type="file" name="slc_logo" accept="image/*" id="slc-logo-input" />
                                <input type="hidden" id="current-logo" value="<?php echo esc_attr($settings['logo']); ?>" />
                                <?php
                                if (!empty($settings['logo'])) {
                                    echo '<br><img src="' . esc_url($settings['logo']) . '" style="max-width: 200px; margin-top: 10px;">';
                                }
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Background Color</th>
                            <td>
                                <input type="color" name="slc_settings[background_color]" value="<?php echo esc_attr($settings['background_color']); ?>" class="slc-color-picker" data-target="background" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Button Color</th>
                            <td>
                                <input type="color" name="slc_settings[button_color]" value="<?php echo esc_attr($settings['button_color']); ?>" class="slc-color-picker" data-target="button" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Text Color</th>
                            <td>
                                <input type="color" name="slc_settings[text_color]" value="<?php echo esc_attr($settings['text_color']); ?>" class="slc-color-picker" data-target="text" />
                            </td>
                        </tr>
                    </table>
                    
                    <?php submit_button(); ?>
                </form>
            </div>
            
            <div class="slc-preview">
                <h2>Live Preview</h2>
                <div class="login-preview">
                    <div id="login">
                        <h1><a href="#"></a></h1>
                        <form class="preview-form">
                            <p>
                                <label for="user_login">Username or Email Address</label>
                                <input type="text" class="input" value="username" readonly />
                            </p>
                            <p>
                                <label for="user_pass">Password</label>
                                <input type="password" class="input" value="password" readonly />
                            </p>
                            <p class="submit">
                                <input type="submit" value="Log In" class="button button-primary button-large" />
                            </p>
                        </form>
                        <p class="preview-text"><a href="#">Lost your password?</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// Add the required CSS file
function slc_create_css_file() {
    $css_content = '
    .slc-container {
        display: flex;
        gap: 30px;
        margin-top: 20px;
    }
    
    .slc-options {
        flex: 1;
    }
    
    .slc-preview {
        flex: 1;
        background: #f1f1f1;
        padding: 20px;
        border-radius: 5px;
    }
    
    .login-preview {
        max-width: 320px;
        margin: 0 auto;
    }
    
    .login-preview h1 {
        text-align: center;
    }
    
    .login-preview h1 a {
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center center;
        display: block;
        width: 320px;
        height: 120px;
        margin: 0 auto;
    }
    
    .login-preview form {
        background: #fff;
        padding: 20px;
        border-radius: 5px;
    }
    
    .login-preview label {
        display: block;
        margin-bottom: 5px;
    }
    
    .login-preview .input {
        width: 100%;
        padding: 8px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
    }
    
    .login-preview .button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 3px;
        cursor: pointer;
    }
    
    .preview-text {
        text-align: center;
        margin-top: 15px;
    }
    ';
    
    // Create css directory if it doesn't exist
    $css_dir = plugin_dir_path(__FILE__) . 'css';
    if (!file_exists($css_dir)) {
        mkdir($css_dir, 0755, true);
    }
    
    // Write CSS file
    file_put_contents($css_dir . '/admin.css', $css_content);
}
register_activation_hook(__FILE__, 'slc_create_css_file');

// Add the required JavaScript file
function slc_create_js_file() {
    $js_content = '
    jQuery(document).ready(function($) {
        // Handle color picker changes
        $(".slc-color-picker").on("input", function() {
            var target = $(this).data("target");
            var value = $(this).val();
            
            switch(target) {
                case "background":
                    $(".slc-preview").css("background-color", value);
                    break;
                case "button":
                    $(".login-preview .button").css("background-color", value);
                    break;
                case "text":
                    $(".login-preview label, .login-preview .preview-text").css("color", value);
                    break;
            }
        });
        
        // Handle logo upload preview
        $("#slc-logo-input").on("change", function() {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $(".login-preview h1 a").css({
                        "background-image": "url(" + e.target.result + ")"
                    });
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Set initial logo if it exists
        var currentLogo = $("#current-logo").val();
        if (currentLogo) {
            $(".login-preview h1 a").css({
                "background-image": "url(" + currentLogo + ")"
            });
        }
    });
    ';
    
    // Create js directory if it doesn't exist
    $js_dir = plugin_dir_path(__FILE__) . 'js';
    if (!file_exists($js_dir)) {
        mkdir($js_dir, 0755, true);
    }
    
    // Write JavaScript file
    file_put_contents($js_dir . '/preview.js', $js_content);
}
register_activation_hook(__FILE__, 'slc_create_js_file');

// The rest of the login page customization code remains the same
function slc_custom_login_style() {
    $settings = get_option('slc_settings', array(
        'logo' => '',
        'background_color' => '#f1f1f1',
        'button_color' => '#2271b1',
        'text_color' => '#3c434a'
    ));
    ?>
    <style type="text/css">
        body.login {
            background-color: <?php echo esc_attr($settings['background_color']); ?>;
        }
        
        <?php if (!empty($settings['logo'])) : ?>
        .login h1 a {
            background-image: url(<?php echo esc_url($settings['logo']); ?>) !important;
            background-size: contain !important;
            width: 320px !important;
            height: 120px !important;
            margin-bottom: 20px !important;
        }
        <?php endif; ?>
        
        .wp-core-ui .button-primary {
            background-color: <?php echo esc_attr($settings['button_color']); ?> !important;
            border-color: <?php echo esc_attr($settings['button_color']); ?> !important;
        }
        
        .login label {
            color: <?php echo esc_attr($settings['text_color']); ?>;
        }
        
        .login #login_error, .login .message, .login .success {
            border-left-color: <?php echo esc_attr($settings['button_color']); ?>;
        }
    </style>
    <?php
}
add_action('login_enqueue_scripts', 'slc_custom_login_style');

// Change the login logo URL to point to your site
function slc_login_logo_url() {
    return home_url();
}
add_filter('login_headerurl', 'slc_login_logo_url');

// Change the login logo title
function slc_login_logo_url_title() {
    return get_bloginfo('name');
}
add_filter('login_headertext', 'slc_login_logo_url_title');