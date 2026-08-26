<?php

/**
 * Plugin Name: Fluid Font Forge
 * Description: Advanced fluid typography calculator with CSS clamp() generation for responsive font scaling.
 * Version: 5.4.0
 * Author: Jim R (JimRForge)
 * Author URI: https://jimrforge.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: fluid-font-forge
 * Requires at least: 5.0
 * Tested up to: 6.9
 * Requires PHP: 8.2
 *
 * Copyright (c) 2020-2025 Jim R (JimRForge)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 
 * Fluid Font Forge - Main Plugin Bootstrap File
 *
 * Advanced fluid typography calculator that generates CSS clamp() values for responsive
 * font scaling. This plugin provides developers with a professional toolkit for creating
 * responsive typography systems that scale smoothly across different viewport sizes.
 *
 * Key Features:
 * - CSS clamp() generation with mathematical precision
 * - Multiple output formats (CSS classes, variables, Tailwind, HTML tags)
 * - Type scale integration with modular scaling ratios
 * - Real-time preview with interactive adjustments
 * - Autosave functionality with local data persistence
 * - Professional admin interface with tabbed organization
 * - Export capabilities for various CSS frameworks
 *
 * Technical Implementation:
 * - Factory pattern for default data management
 * - Modular class architecture for extensibility
 * - WordPress options API for settings persistence
 * - Progressive enhancement with JavaScript interactions
 * - Responsive admin interface with mobile optimization
 *
 * Typography Features:
 * - Fluid font scaling between viewport breakpoints
 * - Type scale ratios (minor second, major third, perfect fourth, etc.)
 * - Base font size calculations with rem/px conversion
 * - Minimum and maximum font size constraints
 * - Viewport-based scaling with customizable breakpoints
 *
 * Output Formats:
 * - CSS Custom Properties (CSS Variables)
 * - Utility Classes with clamp() values
 * - Tailwind CSS compatible sizing
 * - HTML tag-based typography system
 * - Copy-to-clipboard functionality for all formats
 *
 * Performance Considerations:
 * - Efficient options storage with minimal database impact
 * - Client-side calculations for real-time responsiveness
 * - Optimized asset loading only in admin context
 * - Cache-aware implementation with version management
 *
 * Security Features:
 * - Capability checks for admin access
 * - Nonce verification for form submissions
 * - Input sanitization and validation
 * - WordPress security standards compliance 
 */

/* ==========================================================================
   CORE PLUGIN CONSTANTS
   ========================================================================== */

define('FLUID_FONT_FORGE_VERSION', '5.4.0');
define('FLUID_FONT_FORGE_PATH', plugin_dir_path(__FILE__));
define('FLUID_FONT_FORGE_URL', plugin_dir_url(__FILE__));

/* ==========================================================================
   VERSION MANAGEMENT AND COMPATIBILITY CONSTANTS
   ========================================================================== */

define('FLUID_FONT_FORGE_DB_VERSION', '1.0');
define('FLUID_FONT_FORGE_MIN_WP_VERSION', '5.0');
define('FLUID_FONT_FORGE_MIN_PHP_VERSION', '7.4');

/* ==========================================================================
   WORDPRESS OPTIONS STORAGE CONSTANTS
   ========================================================================== */

define('FLUID_FONT_FORGE_OPTION_SETTINGS', 'fluid_font_forge_settings');
define('FLUID_FONT_FORGE_OPTION_CLASS_SIZES', 'fluid_font_forge_class_sizes');
define('FLUID_FONT_FORGE_OPTION_VARIABLE_SIZES', 'fluid_font_forge_variable_sizes');
define('FLUID_FONT_FORGE_OPTION_TAG_SIZES', 'fluid_font_forge_tag_sizes');
define('FLUID_FONT_FORGE_OPTION_TAILWIND_SIZES', 'fluid_font_forge_tailwind_sizes');

/* ==========================================================================
   PLUGIN LIFECYCLE MANAGEMENT
   ========================================================================== */

/**
 * Plugin Activation Handler
 *
 * Initializes plugin with default settings and performs necessary setup
 * procedures when plugin is first activated. Ensures clean installation
 * with sensible defaults for immediate usability.
 *
 * Default Settings Include:
 * - Viewport sizes (375px to 1620px)
 * - Base font sizes (16px to 20px)
 * - Type scale ratios (1.125 to 1.333)
 * - Autosave functionality enabled
 * - Default unit type (pixels)
 *
 * @return void
 */
function fluid_font_forge_activate()
{
    // Set default settings if they don't exist
    if (!get_option(FLUID_FONT_FORGE_OPTION_SETTINGS)) {
        $default_settings = array(
            'minRootSize' => 12,
            'maxRootSize' => 20,
            'minViewport' => 375,
            'maxViewport' => 1620,
            'unitType' => 'px',
            'activeTab' => 'class',
            'minScale' => 1.125,
            'maxScale' => 1.333,
            'autosaveEnabled' => false
        );
        add_option(FLUID_FONT_FORGE_OPTION_SETTINGS, $default_settings);
    }

    // Set version number for tracking
    add_option('fluid_font_forge_version', FLUID_FONT_FORGE_VERSION);

    // Clear any cached data
    wp_cache_flush();
}

/**
 * Plugin deactivation handler. Clears the object cache; preserves all
 * user settings/data so reactivation picks up where it left off.
 *
 * @return void
 */
function fluid_font_forge_deactivate()
{
    wp_cache_flush();
}

/**
 * Compares the stored version against FLUID_FONT_FORGE_VERSION and runs
 * the upgrade routine when the plugin has been updated.
 *
 * @return void
 */
function fluid_font_forge_check_version()
{
    $current_version = get_option('fluid_font_forge_version', '0');

    if (version_compare($current_version, FLUID_FONT_FORGE_VERSION, '<')) {
        // Run upgrade routine
        fluid_font_forge_upgrade($current_version);

        // Update version number
        update_option('fluid_font_forge_version', FLUID_FONT_FORGE_VERSION);
    }
}

/**
 * Runs version-specific migration steps. No breaking changes yet — just
 * clears the cache so a fresh version reads settings cleanly.
 *
 * @param string $old_version Previous plugin version.
 * @return void
 */
function fluid_font_forge_upgrade($old_version)
{
    wp_cache_flush();
}

/* ==========================================================================
   WORDPRESS INTEGRATION AND HOOK REGISTRATION
   ========================================================================== */

register_activation_hook(__FILE__, 'fluid_font_forge_activate');
register_deactivation_hook(__FILE__, 'fluid_font_forge_deactivate');
add_action('plugins_loaded', 'fluid_font_forge_check_version');

/* ==========================================================================
   CLASS LOADING AND DEPENDENCY MANAGEMENT
   ========================================================================== */

require_once FLUID_FONT_FORGE_PATH . 'includes/class-default-data-factory.php';
require_once FLUID_FONT_FORGE_PATH . 'includes/fff-import-export-init.php';
require_once FLUID_FONT_FORGE_PATH . 'includes/class-fluid-font-forge.php';

/* ==========================================================================
   PLUGIN INITIALIZATION
   ========================================================================== */

// Admin-only: no public-facing functionality exists.
if (is_admin()) {
    global $fluid_font_forge;
    $fluid_font_forge = new \JimRForge\FluidFontForge\FluidFontForge();
}

if (!defined('FLUID_FONT_FORGE_LOADED')) {
    define('FLUID_FONT_FORGE_LOADED', true);
}

/* ==========================================================================
   END OF PLUGIN BOOTSTRAP
   ========================================================================== */