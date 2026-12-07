
<?php
defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {

    $settings = new theme_boost_admin_settingspage_tabs(
        'themesettingerp',
        'College ERP Theme Settings'
    );

    $page = new admin_settingpage(
        'theme_erp_general',
        'General Settings'
    );

    $setting = new admin_setting_configtext(
        'theme_erp/collegename',
        get_string('collegename', 'theme_erp'),
        'Name displayed in the ERP theme header.',
        'College ERP',
        PARAM_TEXT
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $setting = new admin_setting_configtext(
        'theme_erp/erpurl',
        get_string('erpurl', 'theme_erp'),
        'Full URL of your existing College ERP portal.',
        '',
        PARAM_URL
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $setting = new admin_setting_configstoredfile(
        'theme_erp/logo',
        get_string('logo', 'theme_erp'),
        'Upload your College ERP logo.',
        'logo',
        0,
        [
            'maxfiles' => 1,
            'accepted_types' => ['.png', '.jpg', '.jpeg', '.svg'],
        ]
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $settings->add($page);
}