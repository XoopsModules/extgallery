<?php declare(strict_types=1);

/**
 * ExtGallery XOOPS_VERSION
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright   {@link https://xoops.org/ XOOPS Project}
 * @license     GNU GPL 2 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
 * @author      Zoullou (https://www.zoullou.net)
 */

use XoopsModules\Extgallery;

require_once __DIR__ . '/preloads/autoloader.php';

$moduleDirName = basename(__DIR__);

// ------------------- Information ------------------- /
$modversion = [
    'version'             => '2.0.0',
    'module_status'       => 'Alpha 1',
    'release_date'        => '2026/12/27', // YYYY/mm/dd
    'name'                => _MI_EXTGALLERY_NAME,
    'description'         => _MI_EXTGALLERY_DESC,
    'author'              => 'Zoullou, contributors: Voltan, Mamba, Goffy',
    'author_website_url'  => 'https://xoops.com',
    'author_website_name' => 'XOOPS',
    'credits'             => 'XOOPS Development Team',
    'license'             => 'GPL 2.0 or later',
    'license_url'         => 'www.gnu.org/licenses/gpl-2.0.html/',
    'help'                => 'page=help',
    'release_info'        => 'release_info',
    'release'             => '2016-08-28',
    'release_file'        => XOOPS_URL . "/modules/{$moduleDirName}/docs/release_info file",
    'manual'              => 'link to manual file',
    'manual_file'         => XOOPS_URL . "/modules/{$moduleDirName}/docs/install.txt",
    'min_php'             => '8.2',
    'min_xoops'           => '2.8.0-Alpha1',
    'min_admin'           => '1.2',
    'min_db'              => ['mysql' => '5.5'],
    'image'               => 'assets/images/logoModule.png', // Path and name of the module’s logo
    'official'            => 1, //1 indicates supported by XOOPS Dev Team, 0 means 3rd party supported
    'dirname'             => $moduleDirName,
    'modicons16'          => 'assets/images/icons/16',
    'modicons32'          => 'assets/images/icons',
    //About
    'demo_site_url'       => 'https://xoops.org',
    'demo_site_name'      => 'XOOPS Demo Site',
    'support_url'         => 'https://xoops.org/modules/newbb',
    'support_name'        => 'Support Forum',
    'module_website_url'  => 'www.xoops.org',
    'module_website_name' => 'XOOPS Project',
    // Admin things
    'hasAdmin'            => 1,
    'system_menu'         => 1,
    'adminindex'          => 'admin/index.php',
    'adminmenu'           => 'admin/menu.php',
    // Main Menu
    'hasMain'             => 1,
    // Install/Update
    'onInstall'           => 'include/oninstall.php',
    //'onUninstall'         => "include/onuninstall.php",
    'onUpdate'            => 'include/onupdate.php',
    // Search
    'hasSearch'           => 1,
    // Comments
    'hasComments'         => 1,
    // Notification
    'hasNotification'     => 1,
];

// Menu
$modversion['hasMain'] = 1;
if (isset($GLOBALS['xoopsModule']) && is_object($GLOBALS['xoopsModule']) && 'extgallery' === $GLOBALS['xoopsModule']->getVar('dirname')) {
    if (null !== $GLOBALS['xoopsUser'] && is_object($GLOBALS['xoopsUser'])) {
        $modversion['sub'][0]['name'] = _MI_EXTGALLERY_USERALBUM;
        $modversion['sub'][0]['url']  = 'public-useralbum.php?id=' . $GLOBALS['xoopsUser']->uid();

        //        if (isset($GLOBALS['xoopsUser']) && '' !== $GLOBALS['xoopsUser']) {
        //        require_once XOOPS_ROOT_PATH . "/modules/$moduleDirName/class/publicPerm.php";
        $permHandler = Extgallery\PublicPermHandler::getInstance();
        if (count($permHandler->getAuthorizedPublicCat($GLOBALS['xoopsUser'], 'public_upload')) > 0) {
            $modversion['sub'][1]['name'] = _MI_EXTGALLERY_PUBLIC_UPLOAD;
            $modversion['sub'][1]['url']  = 'public-upload.php';
        }
    }
    //    }
}

// ------------------- Mysql ------------------- //
$modversion['sqlfile']['mysql'] = 'sql/mysql.sql';

// Tables created by sql file (without prefix!)
$modversion['tables'] = [
    $moduleDirName . '_' . 'publiccat',
    $moduleDirName . '_' . 'publicphoto',
    $moduleDirName . '_' . 'quota',
    $moduleDirName . '_' . 'publicrating',
    $moduleDirName . '_' . 'publicecard',
];

// ------------------- Help files ------------------- //
$modversion['helpsection'] = [
    ['name' => _MI_EXTGALLERY_OVERVIEW, 'link' => 'page=help'],
    ['name' => _MI_EXTGALLERY_HELP1, 'link' => 'page=help1'],
    ['name' => _MI_EXTGALLERY_HELP_DISCLAIMER, 'link' => 'page=disclaimer'],
    ['name' => _MI_EXTGALLERY_LICENSE, 'link' => 'page=license'],
    ['name' => _MI_EXTGALLERY_SUPPORT, 'link' => 'page=support'],
];

// Comments
$modversion['hasComments']                    = 1;
$modversion['comments']['itemName']           = 'photoId';
$modversion['comments']['pageName']           = 'public-photo.php';
$modversion['comments']['callbackFile']       = 'include/comment_function.php';
$modversion['comments']['callback']['update'] = $moduleDirName . 'ComUpdate';

// Search
$modversion['hasSearch']      = 1;
$modversion['search']['file'] = 'include/search.inc.php';
$modversion['search']['func'] = $moduleDirName . 'Search';

// Config items
$modversion['config'][] = [
    'name'        => 'break1',
    'title'       => '_MI_EXTGALLERY_PREFERENCE_BREAK_GENERAL',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'odd',
];

$modversion['config'][] = [
    'name'        => 'display_set_order',
    'title'       => '_MI_EXTGALLERY_DISP_SET_ORDER',
    'description' => '_MI_EXTGALLERY_DISP_SET_ORDER_DESC',
    'formtype'    => 'select',
    'valuetype'   => 'text',
    'options'     => [_MI_EXTGALLERY_DESC => 'DESC', _MI_EXTGALLERY_ASC => 'ASC'],
    'default'     => 'DESC',
];

$modversion['config'][] = [
    'name'        => 'photos_per_page',
    'title'       => '_MI_EXTGALLERY_PER_PAGE',
    'description' => '_MI_EXTGALLERY_PER_PAGE_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 30,
];

$modversion['config'][] = [
    'name'        => 'usetag',
    'title'       => '_MI_EXTGALLERY_TAG',
    'description' => '_MI_EXTGALLERY_TAG_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 0,
];

$modversion['config'][] = [
    'name'        => 'enable_rating',
    'title'       => '_MI_EXTGALLERY_ENABLE_RATING',
    'description' => '_MI_EXTGALLERY_ENABLE_RATING_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'allow_html',
    'title'       => '_MI_EXTGALLERY_ALLOW_HTML',
    'description' => '_MI_EXTGALLERY_ALLOW_HTML_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 0,
];

$modversion['config'][] = [
    'name'        => 'display_extra_field',
    'title'       => '_MI_EXTGALLERY_DISPLAY_EXTRA',
    'description' => '_MI_EXTGALLERY_DISPLAY_EXTRA_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 0,
];

$modversion['config'][] = [
    'name'        => 'break2',
    'title'       => '_MI_EXTGALLERY_PREFERENCE_BREAK_PHOTO',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'odd',
];

$modversion['config'][] = [
    'name'        => 'max_photosize',
    'title'       => '_MI_EXTGALLERY_MAX_SIZE',
    'description' => '_MI_EXTGALLERY_MAX_SIZE_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'text',
    'default'     => '10485760',
];

$modversion['config'][] = [
    'name'        => 'save_large',
    'title'       => '_MI_EXTGALLERY_SAVE_L',
    'description' => '_MI_EXTGALLERY_SAVE_L_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'save_original',
    'title'       => '_MI_EXTGALLERY_SAVE_ORIG',
    'description' => '_MI_EXTGALLERY_SAVE_ORIG_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 0,
];

$modversion['config'][] = [
    'name'        => 'medium_width',
    'title'       => '_MI_EXTGALLERY_M_WIDTH',
    'description' => '_MI_EXTGALLERY_M_WIDTH_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 1200,
];

$modversion['config'][] = [
    'name'        => 'medium_heigth',
    'title'       => '_MI_EXTGALLERY_M_HEIGTH',
    'description' => '_MI_EXTGALLERY_M_HEIGTH_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 900,
];

$modversion['config'][] = [
    'name'        => 'medium_quality',
    'title'       => '_MI_EXTGALLERY_M_QUALITY',
    'description' => '_MI_EXTGALLERY_M_QUALITY_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 85,
];

$modversion['config'][] = [
    'name'        => 'thumb_width',
    'title'       => '_MI_EXTGALLERY_T_WIDTH',
    'description' => '_MI_EXTGALLERY_T_WIDTH_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 480,
];

$modversion['config'][] = [
    'name'        => 'thumb_heigth',
    'title'       => '_MI_EXTGALLERY_T_HEIGTH',
    'description' => '_MI_EXTGALLERY_T_HEIGTH_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 480,
];

$modversion['config'][] = [
    'name'        => 'thumb_quality',
    'title'       => '_MI_EXTGALLERY_T_QUALITY',
    'description' => '_MI_EXTGALLERY_T_QUALITY_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 80,
];

$modversion['config'][] = [
    'name'        => 'enable_medium_watermark',
    'title'       => '_MI_EXTGALLERY_M_WATERMARK',
    'description' => '_MI_EXTGALLERY_M_WATERMARK_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 0,
];

$modversion['config'][] = [
    'name'        => 'enable_large_watermark',
    'title'       => '_MI_EXTGALLERY_L_WATERMARK',
    'description' => '_MI_EXTGALLERY_L_WATERMARK_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 0,
];

$modversion['config'][] = [
    'name'        => 'watermark_type',
    'title'       => '_MI_EXTGALLERY_W_TYPE',
    'description' => '',
    'formtype'    => 'select',
    'valuetype'   => 'int',
    'options'     => [_MI_EXTGALLERY_W_TYPE_TEXT => 1, _MI_EXTGALLERY_W_TYPE_USER => 0],
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'watermark_text',
    'title'       => '_MI_EXTGALLERY_W_TEXT',
    'description' => '',
    'formtype'    => 'textbox',
    'valuetype'   => 'text',
    'default'     => $GLOBALS['xoopsConfig']['sitename'] ?? 'XOOPS',
];

$modversion['config'][] = [
    'name'        => 'watermark_font',
    'title'       => '_MI_EXTGALLERY_W_FONT',
    'description' => '_MI_EXTGALLERY_W_FONT_DESC',
    'formtype'    => 'select',
    'valuetype'   => 'text',
    'options'     => (static function (): array {
        $fonts = array_map('basename', glob(__DIR__ . '/assets/fonts/*.ttf') ?: []);

        return array_combine($fonts, $fonts);
    })(),
    'default'     => 'AllStarResort.ttf',
];

$modversion['config'][] = [
    'name'        => 'watermark_fontsize',
    'title'       => '_MI_EXTGALLERY_W_SIZE',
    'description' => '',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 14,
];

$modversion['config'][] = [
    'name'        => 'watermark_color',
    'title'       => '_MI_EXTGALLERY_W_COLOR',
    'description' => '',
    'formtype'    => 'color',
    'valuetype'   => 'text',
    'default'     => '#FFFFFF',
];

$modversion['config'][] = [
    'name'        => 'watermark_position',
    'title'       => '_MI_EXTGALLERY_W_PLACE',
    'description' => '',
    'formtype'    => 'select',
    'valuetype'   => 'text',
    'options'     => [
        _MI_EXTGALLERY_W_TL => 'tl',
        _MI_EXTGALLERY_W_TC => 'tc',
        _MI_EXTGALLERY_W_TR => 'tr',
        _MI_EXTGALLERY_W_LC => 'lc',
        _MI_EXTGALLERY_W_CC => 'cc',
        _MI_EXTGALLERY_W_RC => 'rc',
        _MI_EXTGALLERY_W_BL => 'bl',
        _MI_EXTGALLERY_W_BC => 'bc',
        _MI_EXTGALLERY_W_BR => 'br',
    ],
    'default'     => 'br',
];

$modversion['config'][] = [
    'name'        => 'watermark_padding',
    'title'       => '_MI_EXTGALLERY_W_PADDING',
    'description' => '',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 12,
];

$modversion['config'][] = [
    'name'        => 'break3',
    'title'       => '_MI_EXTGALLERY_PREFERENCE_BREAK_INFO',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'odd',
];

$modversion['config'][] = [
    'name'        => 'disp_ph_title',
    'title'       => '_MI_EXTGALLERY_DISP_PH_TITLE',
    'description' => '_MI_EXTGALLERY_DISP_PH_TITLE_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'enable_photo_hits',
    'title'       => '_MI_EXTGALLERY_ENABLE_PHOTO_HITS',
    'description' => '_MI_EXTGALLERY_ENABLE_PHOTO_HITS_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'enable_show_comments',
    'title'       => '_MI_EXTGALLERY_ENABLE_SHOW_COMMENTS',
    'description' => '_MI_EXTGALLERY_ENABLE_SHOW_COMMENTS_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'enable_submitter_lnk',
    'title'       => '_MI_EXTGALLERY_ENABLE_SUBMITTER_LNK',
    'description' => '_MI_EXTGALLERY_ENABLE_SUBMITTER_LNK_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'enable_resolution',
    'title'       => '_MI_EXTGALLERY_ENABLE_RESOLUTION',
    'description' => '_MI_EXTGALLERY_ENABLE_RESOLUTION_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'enable_date',
    'title'       => '_MI_EXTGALLERY_ENABLE_DATE',
    'description' => '_MI_EXTGALLERY_ENABLE_DATE_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'enable_download',
    'title'       => '_MI_EXTGALLERY_ENABLE_DOWNLOAD',
    'description' => '_MI_EXTGALLERY_ENABLE_DOWNLOAD_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'break4',
    'title'       => '_MI_EXTGALLERY_PREFERENCE_BREAK_RSS',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'odd',
];

$modversion['config'][] = [
    'name'        => 'show_rss',
    'title'       => '_MI_EXTGALLERY_SHOW_RSS',
    'description' => '_MI_EXTGALLERY_SHOW_RSS_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

$modversion['config'][] = [
    'name'        => 'perpage_rss',
    'title'       => '_MI_EXTGALLERY_PERPAGE_RSS',
    'description' => '_MI_EXTGALLERY_PERPAGE_RSS_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 10,
];

$modversion['config'][] = [
    'name'        => 'timecache_rss',
    'title'       => '_MI_EXTGALLERY_TIMECACHE_RSS',
    'description' => '_MI_EXTGALLERY_TIMECACHE_RSS_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 60,
];

$modversion['config'][] = [
    'name'        => 'logo_rss',
    'title'       => '_MI_EXTGALLERY_LOGO_RSS',
    'description' => '',
    'formtype'    => 'textbox',
    'valuetype'   => 'text',
    'default'     => '/assets/images/logo.png',
];

$modversion['config'][] = [
    'name'        => 'break5',
    'title'       => '_MI_EXTGALLERY_PREFERENCE_BREAK_COMNOTI',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'odd',
];

/**
 * Make Sample button visible?
 */
$modversion['config'][] = [
    'name'        => 'displaySampleButton',
    'title'       => '_MI_EXTGALLERY_SHOW_SAMPLE_BUTTON',
    'description' => '_MI_EXTGALLERY_SHOW_SAMPLE_BUTTON_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];

/**
 * Show Developer Tools?
 */
$modversion['config'][] = [
    'name'        => 'displayDeveloperTools',
    'title'       => '_MI_EXTGALLERY_SHOW_DEV_TOOLS',
    'description' => '_MI_EXTGALLERY_SHOW_DEV_TOOLS_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 0,
];

// ------------------- Templates ------------------- //
$modversion['templates'] = [
    ['file' => 'extgallery_head.tpl', 'description' => ''],
    ['file' => 'extgallery_grid.tpl', 'description' => ''],
    ['file' => 'extgallery_albums.tpl', 'description' => ''],
    ['file' => 'extgallery_album.tpl', 'description' => ''],
    ['file' => 'extgallery_photo.tpl', 'description' => ''],
    ['file' => 'extgallery_upload.tpl', 'description' => ''],
    ['file' => 'extgallery_public-rss.tpl', 'description' => ''],
];

// Blocs

$modversion['blocks'][] = [
    'file'        => 'extgallery_blocks.php',
    'name'        => _MI_EXTGALLERY_B_PHOTO,
    'description' => '',
    'show_func'   => 'extgalleryPhotoShow',
    'options'     => '8|LastPhoto|1|0',
    'edit_func'   => 'extgalleryBlockEdit',
    'template'    => 'extgallery_block_photos.tpl',
];

$modversion['blocks'][] = [
    'file'        => 'extgallery_blocks.php',
    'name'        => _MI_EXTGALLERY_B_SUB,
    'description' => '',
    'show_func'   => 'extgalleryTopSubmitterShow',
    'options'     => '5|0',
    'edit_func'   => 'extgalleryTopSubmitterEdit',
    'template'    => 'extgallery_block_members.tpl',
];

$modversion['blocks'][] = [
    'file'        => 'extgallery_blocks.php',
    'name'        => _MI_EXTGALLERY_B_AJAX,
    'description' => '',
    'show_func'   => 'extgalleryAjax',
    'options'     => '12|LastPhoto|1|0',
    'edit_func'   => 'extgalleryAjaxEdit',
    'template'    => 'extgallery_block_strip.tpl',
];

$modversion['blocks'][] = [
    'file'        => 'extgallery_block_tag.php',
    'name'        => _MI_EXTGALLERY_B_TOP_TAG,
    'description' => 'Show top tags',
    'show_func'   => 'extgallery_tag_block_top_show',
    'edit_func'   => 'extgallery_tag_block_top_edit',
    'options'     => '50|30|c',
    'template'    => 'extgallery_tag_block_top.tpl',
];

$modversion['blocks'][] = [
    'file'        => 'extgallery_block_tag.php',
    'name'        => _MI_EXTGALLERY_B_TAG_CLOUD,
    'description' => 'Show tag cloud',
    'show_func'   => 'extgallery_tag_block_cloud_show',
    'edit_func'   => 'extgallery_tag_block_cloud_edit',
    'options'     => '100|0|150|80',
    'template'    => 'extgallery_tag_block_cloud.tpl',
];

$modversion['blocks'][] = [
    'file'        => 'extgallery_blocks.php',
    'name'        => _MI_EXTGALLERY_B_LIST,
    'description' => 'List of photos',
    'show_func'   => 'extgalleryList',
    'edit_func'   => 'extgalleryListEdit',
    'options'     => '10|1|1|1|RandomPhoto|0',
    'template'    => 'extgallery_block_list.tpl',
];

// Notifications
$modversion['hasNotification'] = 1;
//$modversion['notification']['lookup_file'] = 'include/notification.inc.php';
//$modversion['notification']['lookup_func'] = 'extgalleryNotifyIteminfo';

$modversion['notification']['category'][] = [
    'name'           => 'global',
    'title'          => _MI_EXTGALLERY_GLOBAL_NOTIFY,
    'description'    => _MI_EXTGALLERY_GLOBAL_NOTIFYDSC,
    'subscribe_from' => '*',
    'item_name'      => '',
];

$modversion['notification']['category'][] = [
    'name'           => 'album',
    'title'          => _MI_EXTGALLERY_ALBUM_NOTIFY,
    'description'    => _MI_EXTGALLERY_ALBUM_NOTIFYDSC,
    'subscribe_from' => 'public-album.php',
    'item_name'      => 'id',
];

$modversion['notification']['category'][] = [
    'name'           => 'event',
    'title'          => _MI_EXTGALLERY_PHOTO_NOTIFY,
    'description'    => _MI_EXTGALLERY_PHOTO_NOTIFYDSC,
    'subscribe_from' => 'public-photo.php',
    'item_name'      => 'photoId',
    'allow_bookmark' => 1,
];

$modversion['notification']['event'][1] = [
    'name'          => 'new_photo',
    'category'      => 'global',
    'title'         => _MI_EXTGALLERY_NEW_PHOTO_NOTIFY,
    'caption'       => _MI_EXTGALLERY_NEW_PHOTO_NOTIFYCAP,
    'description'   => _MI_EXTGALLERY_NEW_PHOTO_NOTIFYDSC,
    'mail_template' => 'global_new_photo',
    'mail_subject'  => _MI_EXTGALLERY_NEW_PHOTO_NOTIFYSBJ,
];

$modversion['notification']['event'][2] = [
    'name'          => 'new_photo_pending',
    'category'      => 'global',
    'title'         => _MI_EXTGALLERY_NEW_PHOTO_PENDING_NOTIFY,
    'caption'       => _MI_EXTGALLERY_NEW_PHOTO_PENDING_NOTIFYCAP,
    'description'   => _MI_EXTGALLERY_NEW_PHOTO_PENDING_NOTIFYDSC,
    'mail_template' => 'global_new_photo_pending',
    'mail_subject'  => _MI_EXTGALLERY_NEW_PHOTO_PENDING_NOTIFYSBJ,
    'admin_only'    => 1,
];

$modversion['notification']['event'][3] = [
    'name'          => 'new_photo_album',
    'category'      => 'album',
    'title'         => _MI_EXTGALLERY_NEW_PHOTO_ALBUM_NOTIFY,
    'caption'       => _MI_EXTGALLERY_NEW_PHOTO_ALBUM_NOTIFYCAP,
    'description'   => _MI_EXTGALLERY_NEW_PHOTO_ALBUM_NOTIFYDSC,
    'mail_template' => 'album_new_photo',
    'mail_subject'  => _MI_EXTGALLERY_NEW_PHOTO_ALBUM_NOTIFYSBJ,
];

// Preferences of the shared administration: look, keyboard shortcuts, order of the tabs
if (class_exists(\Xoops\ModuleTools\Admin\Workspace::class)) {
    \Xoops\ModuleTools\Admin\Workspace::register($modversion, 'admin/workspace-tools.php');
}
