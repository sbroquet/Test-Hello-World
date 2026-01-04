<?php
/**
 * Plugin Name: Hello World Dashboard
 * Plugin URI: https://example.com/hello-world
 * Description: Affiche un message "Hello World !" dans le Dashboard de l'administration WordPress.
 * Version: 1.0.0
 * Author: Stéphane Broquet
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: hello-world-dashboard
 */

// Empêcher l'accès direct au fichier
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Ajoute un widget "Hello World" au Dashboard WordPress
 */
function hello_world_add_dashboard_widget() {
    wp_add_dashboard_widget(
        'hello_world_widget',
        'Hello World',
        'hello_world_widget_content'
    );
}
add_action('wp_dashboard_setup', 'hello_world_add_dashboard_widget');

/**
 * Contenu du widget Hello World
 */
function hello_world_widget_content() {
    echo '<p style="font-size: 24px; text-align: center; color: #2271b1; font-weight: bold;">Hello World !</p>';
}
