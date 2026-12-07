
<?php

defined('MOODLE_INTERNAL') || die();

/**
 * Main SCSS content.
 */
function theme_erp_get_main_scss_content($theme) {
    global $CFG;

    // Load Boost parent configuration.
    $boosttheme = theme_config::load('boost');

    // Load the selected Boost preset.
    $scss = theme_boost_get_main_scss_content($boosttheme);

    // Load ERP custom stylesheet.
    $erpscss = $CFG->dirroot . '/theme/erp/scss/erp.scss';

    if (!is_readable($erpscss)) {
        debugging(
            'ERP SCSS file is missing or unreadable: ' . $erpscss,
            DEBUG_DEVELOPER
        );
        return $scss;
    }

    $customscss = file_get_contents($erpscss);

    if ($customscss === false) {
        debugging('Could not read ERP SCSS file.', DEBUG_DEVELOPER);
        return $scss;
    }

    return $scss . "\n\n/* ERP Custom SCSS */\n" . $customscss;
}

/**
 * Preserve Boost pre-SCSS.
 */
function theme_erp_get_pre_scss($theme) {

    $boosttheme = theme_config::load('boost');

    return theme_boost_get_pre_scss($boosttheme);
}

/**
 * Preserve Boost extra SCSS.
 */
function theme_erp_get_extra_scss($theme) {

    $boosttheme = theme_config::load('boost');

    return theme_boost_get_extra_scss($boosttheme);
}