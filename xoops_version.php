<?php

$modversion['name']        = _MI_VOLUNTEERS_NAME;
$modversion['description'] = _MI_VOLUNTEERS_DESC;
$modversion['version']     = '1.0.0';
$modversion['author']      = 'XOOPS Project';
$modversion['license']     = 'GPL-2.0-or-later';
$modversion['dirname']     = 'volunteers';
$modversion['image']       = 'assets/images/logoModule.png';
$modversion['min_php']     = '8.4';
$modversion['min_xoops']   = '4.0.0';

$modversion['hasAdmin']   = 1;
$modversion['adminindex'] = 'admin/index.php';
$modversion['adminmenu']  = 'admin/menu.php';
$modversion['help']       = 'page=help';

$modversion['sqlfile']['mysql'] = 'sql/mysql.sql';
$modversion['tables']           = ['volunteers_points'];

$modversion['templates'] = [
    ['file' => 'volunteers_admin.tpl', 'description' => '', 'type' => 'admin'],
];
