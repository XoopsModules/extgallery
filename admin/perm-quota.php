<?php declare(strict_types=1);

/*
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * The rights of the groups: all albums, or one album with all its rights
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Permissions\CapabilityDefinition;
use Xmf\Permissions\PermissionPage;
use Xmf\Permissions\PermissionSection;
use Xmf\Request;
use XoopsModules\Extgallery\PublicPermHandler;

require_once __DIR__ . '/admin_header.php';

$moduleId = (int)$helper->getModule()->getVar('mid');
$nodes    = [];
foreach ($helper->getHandler('PublicCategory')->getTree() as $album) {
    $nodes[(int)$album->getVar('cat_id')] = [(int)$album->getVar('cat_pid'), (string)$album->getVar('cat_name', 'n')];
}
[$albums, $depths] = PermissionSection::tree($nodes);
$chosen            = Request::getInt('album', 0, 'GET');
$chosen            = isset($albums[$chosen]) ? $chosen : 0;

$rights = [
    new CapabilityDefinition('public_access', _AM_EXTGALLERY_PERM_VIEW, _AM_EXTGALLERY_PERM_VIEW_DESC),
    new CapabilityDefinition('public_displayed', _AM_EXTGALLERY_PERM_LISTED, _AM_EXTGALLERY_PERM_LISTED_DESC),
    new CapabilityDefinition('public_rate', _AM_EXTGALLERY_PERM_RATE, _AM_EXTGALLERY_PERM_RATE_DESC),
    new CapabilityDefinition('public_download', _AM_EXTGALLERY_PERM_DOWNLOAD, _AM_EXTGALLERY_PERM_DOWNLOAD_DESC),
    new CapabilityDefinition('public_download_original', _AM_EXTGALLERY_PERM_ORIGINAL, _AM_EXTGALLERY_PERM_ORIGINAL_DESC),
    new CapabilityDefinition('public_upload', _AM_EXTGALLERY_PERM_UPLOAD, _AM_EXTGALLERY_PERM_UPLOAD_DESC),
    new CapabilityDefinition('public_autoapprove', _AM_EXTGALLERY_PERM_AUTOAPPROVE, _AM_EXTGALLERY_PERM_AUTOAPPROVE_DESC),
];
if ($chosen) {
    $sections = [new PermissionSection('album', $albums[$chosen], $rights, [$chosen => $albums[$chosen]], _AM_EXTGALLERY_PERM_ONE_DESC)];
} else {
    $preset = [];
    foreach ($rights as $right) {
        $preset[PublicPermHandler::RIGHTS[$right->name]] = $right->label;
    }
    $sections = [
        new PermissionSection('albums', _AM_EXTGALLERY_PERM_ALBUMS, $rights, $albums, _AM_EXTGALLERY_PERM_ALL_DESC, $depths),
        new PermissionSection('preset', _AM_EXTGALLERY_PERM_NEW, [new CapabilityDefinition('extgallery_public_mask', _AM_EXTGALLERY_PERM_NEW)], $preset, _AM_EXTGALLERY_PERM_NEW_DESC),
    ];
}
$page = new PermissionPage($moduleId, $sections, ['no_items' => _AM_EXTGALLERY_PERM_NO_ALBUM], action: 'perm-quota.php' . ($chosen ? '?album=' . $chosen : ''));
$page->handle();

// saving leads back to this page: now the pictures move to where the new rights want them
$helper->getHandler('PublicPhoto')->settleAll();

// other groups that administer the module; the webmasters are marked in the table itself
$admins = array_intersect_key(
    xoops_getHandler('member')->getGroupList(),
    array_flip(array_diff(PublicPermHandler::getInstance()->adminGroups($moduleId), [(int)XOOPS_GROUP_ADMIN]))
);
$escape = static fn(string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$moduleWorkspace->header();
$moduleWorkspace->navigation($adminObject, basename(__FILE__));
if ($admins) {
    echo '<p>' . $escape(sprintf(_AM_EXTGALLERY_PERM_ADMINS, html_entity_decode(implode(', ', $admins), ENT_QUOTES | ENT_HTML5, 'UTF-8'))) . '</p>';
}
if ($albums) {
    echo '<form method="get" action="perm-quota.php" style="margin-block-end:12px"><label>' . $escape(_AM_EXTGALLERY_PERM_SELECT)
         . ' <select name="album" onchange="this.form.submit()"><option value="0">' . $escape(_AM_EXTGALLERY_PERM_ALL) . '</option>';
    foreach ($albums as $id => $name) {
        echo '<option value="' . $id . '"' . ($id === $chosen ? ' selected' : '') . '>' . str_repeat('– ', $depths[$id]) . $escape($name) . '</option>';
    }
    echo '</select></label> <noscript><button type="submit">' . $escape(_GO) . '</button></noscript></form>';
}
if ($chosen) {
    // The table of one album starts with the groups as rows. The page remembers it when somebody swaps it.
    echo <<<HTML
        <script>
            try {
                const key = 'xmfwb:xmfwb-{$moduleId}';
                const layout = JSON.parse(localStorage.getItem(key) || '{}') || {};
                if (layout.album?.flipped === undefined) {
                    layout.album = {...layout.album, flipped: true};
                    localStorage.setItem(key, JSON.stringify(layout));
                }
            } catch { /* the browser keeps nothing: the rights are the rows then */ }
        </script>
        HTML;
}
echo $page->render();
require_once __DIR__ . '/admin_footer.php';
