<?php
defined('MOODLE_INTERNAL') || die();

function theme_fcgmoove_get_main_scss_content($theme) {
    global $CFG;

    $scss = '';
    if (function_exists('theme_moove_get_main_scss_content')) {
        $scss .= theme_moove_get_main_scss_content($theme);
    } else if (function_exists('theme_boost_get_main_scss_content')) {
        $scss .= theme_boost_get_main_scss_content($theme);
    }

    $scss .= "\n" . file_get_contents($CFG->dirroot . '/theme/fcgmoove/scss/fcg.scss');
    return $scss;
}

