<?php
$aMenu = [
    [
        'parent_menu' => 'global_menu_settings',
        'sort'        => 100,
        'text'        => '{{DESCRIPTION}}',
        'title'       => '{{DESCRIPTION}}',
        'url'         => 'options.php?mid={{MODULE_ID}}&lang=' . LANGUAGE_ID,
        'icon'        => 'adm-menu-setup',
        'page_icon'   => 'adm-menu-setup',
        'items_id'    => '{{VENDOR_UPPER}}_{{NAME_UPPER}}_MENU',
        'items'       => [],
    ],
];
return $aMenu;
