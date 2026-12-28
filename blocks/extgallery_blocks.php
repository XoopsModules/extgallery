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
 * The blocks of the gallery
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use XoopsModules\Extgallery\{GalleryView, Helper};

require_once \dirname(__DIR__) . '/preloads/autoloader.php';

const EXTGALLERY_BLOCK_KINDS = [
    'LastPhoto'     => '_MB_EXTGALLERY_TYPE_OP2',
    'RandomPhoto'   => '_MB_EXTGALLERY_TYPE_OP1',
    'TopViewPhoto'  => '_MB_EXTGALLERY_TYPE_OP3',
    'TopRatedPhoto' => '_MB_EXTGALLERY_TYPE_OP4',
];

/**
 * The settings of a photo block. Blocks of version 1 keep about 30 values for scripts that are gone;
 * the number, the kind, the title and the albums are taken over.
 *
 * @return array{limit: int, kind: string, title: int, albums: int[]}
 */
function extgalleryBlockSettings(array $options): array
{
    $options = array_values($options);
    [$kind, $title, $albums] = match (true) {
        isset(EXTGALLERY_BLOCK_KINDS[$options[3] ?? '']) || 'TopEcardPhoto' === ($options[3] ?? '') => [$options[3], $options[2] ?? 1, array_slice($options, 26)],
        count($options) >= 31                                                                       => [$options[1], 1, array_slice($options, 30)],
        default                                                                                     => [$options[1] ?? '', $options[2] ?? 1, array_slice($options, 3)],
    };
    $albums = array_map('intval', $albums);

    return [
        'limit'  => max(1, min(100, (int)($options[0] ?? 8))),
        'kind'   => isset(EXTGALLERY_BLOCK_KINDS[$kind]) ? $kind : 'LastPhoto',
        'title'  => (int)$title,
        'albums' => in_array(0, $albums, true) ? [] : $albums,
    ];
}

/**
 * @param int[] $albums
 */
function extgalleryBlockPhotos(string $kind, int $limit, array $albums): array
{
    $photos = Helper::getInstance()->getHandler('PublicPhoto');

    return $photos->{'get' . $kind}(['limit' => $limit, 'cat' => $albums]);
}

/**
 * Photos as a grid
 */
function extgalleryPhotoShow($options): array
{
    $settings = extgalleryBlockSettings((array)$options);
    $photos   = extgalleryBlockPhotos($settings['kind'], $settings['limit'], $settings['albums']);
    if (!$photos) {
        return [];
    }
    $helper = Helper::getInstance();
    $helper->loadLanguage('main');
    $helper->loadLanguage('gallery');
    GalleryView::assets($GLOBALS['xoTheme'] ?? null);

    return [
        'eg'     => ['titles' => (bool)$settings['title'], 'views' => false, 'comments' => false, 'rating' => false],
        'photos' => (new GalleryView($helper))->photos($photos),
    ];
}

/**
 * Photos in one row to scroll
 */
function extgalleryAjax($options): array
{
    return extgalleryPhotoShow($options);
}

/**
 * The members with the most photos in the albums the visitor may see
 */
function extgalleryTopSubmitterShow($options): array
{
    $albums = array_filter(array_map('intval', array_slice((array)$options, 1)));
    $where  = new \CriteriaCompo(Helper::getInstance()->getHandler('PublicCategory')->getCatRestrictCriteria());
    $where->add(new \Criteria('photo_approved', 1));
    $where->add(new \Criteria('uid', 0, '>'));
    if ($albums) {
        $where->add(new \Criteria('cat_id', $albums, 'IN'));
    }
    $db      = $GLOBALS['xoopsDB'];
    $result  = $db->query('SELECT uid, COUNT(*) AS photos FROM ' . $db->prefix('extgallery_publicphoto') . ' ' . $where->renderWhere() . ' GROUP BY uid ORDER BY photos DESC', max(1, (int)($options[0] ?? 5)), 0);
    $members = [];
    while ($db->isResultSet($result) && ($row = $db->fetchArray($result))) {
        $members[] = ['uid' => (int)$row['uid'], 'uname' => \XoopsUser::getUnameFromId((int)$row['uid']), 'photos' => (int)$row['photos']];
    }

    return $members ? ['members' => $members] : [];
}

/**
 * Titles of photos as a list
 */
function extgalleryList($options): array
{
    $options = array_values((array)$options);
    $kind    = isset(EXTGALLERY_BLOCK_KINDS[$options[4] ?? '']) ? $options[4] : 'LastPhoto';
    $albums  = array_map('intval', array_slice($options, 5));
    $photos  = extgalleryBlockPhotos($kind, max(1, (int)($options[0] ?? 10)), in_array(0, $albums, true) ? [] : $albums);
    $rows    = [];
    foreach ($photos as $photo) {
        $rows[] = [
            'photo_id'     => (int)$photo->getVar('photo_id'),
            'photo_title'  => $photo->getVar('photo_title') ?: '#' . $photo->getVar('photo_id'),
            'photo_hits'   => (int)$photo->getVar('photo_hits'),
            'photo_rating' => (int)$photo->getVar('photo_rating'),
            'photo_date'   => formatTimestamp((int)$photo->getVar('photo_date'), 's'),
        ];
    }

    return $rows ? ['photos' => $rows, 'date' => (int)($options[1] ?? 0), 'hits' => (int)($options[2] ?? 0), 'rate' => (int)($options[3] ?? 0)] : [];
}

function extgalleryBlockAlbums(array $selected): string
{
    return Helper::getInstance()->getHandler('PublicCategory')->getBlockSelect($selected ?: [0]);
}

function extgalleryBlockKind(string $selected): string
{
    $select = new \XoopsFormSelect(_MB_EXTGALLERY_SHOW_TYPE, 'options[]', $selected);
    foreach (EXTGALLERY_BLOCK_KINDS as $kind => $label) {
        $select->addOption($kind, constant($label));
    }

    return '<p><label>' . _MB_EXTGALLERY_SHOW_TYPE . ' ' . $select->render() . '</label></p>';
}

function extgalleryBlockNumber(string $label, $value): string
{
    return '<p><label>' . $label . ' <input type="number" name="options[]" min="1" max="100" value="' . (int)$value . '"></label></p>';
}

function extgalleryBlockYesNo(string $label, $value): string
{
    return '<p><label>' . $label . ' <select name="options[]"><option value="1">' . _YES . '</option><option value="0"' . ($value ? '' : ' selected') . '>' . _NO . '</option></select></label></p>';
}

function extgalleryBlockEdit($options): string
{
    $settings = extgalleryBlockSettings((array)$options);

    return extgalleryBlockNumber(_MB_EXTGALLERY_PHOTO_NUMBER, $settings['limit'])
           . extgalleryBlockKind($settings['kind'])
           . extgalleryBlockYesNo(_MB_EXTGALLERY_DISPLAY_TITLE, $settings['title'])
           . extgalleryBlockAlbums($settings['albums']);
}

function extgalleryAjaxEdit($options): string
{
    return extgalleryBlockEdit($options);
}

function extgalleryTopSubmitterEdit($options): string
{
    return extgalleryBlockNumber(_MB_EXTGALLERY_USER_NUMBER, $options[0] ?? 5) . extgalleryBlockAlbums(array_slice((array)$options, 1));
}

function extgalleryListEdit($options): string
{
    $options = array_values((array)$options);

    return extgalleryBlockNumber(_MB_EXTGALLERY_PHOTO_NUMBER, $options[0] ?? 10)
           . extgalleryBlockYesNo(_MB_EXTGALLERY_DISPLAY_DATE, $options[1] ?? 0)
           . extgalleryBlockYesNo(_MB_EXTGALLERY_DISPLAY_HITS, $options[2] ?? 0)
           . extgalleryBlockYesNo(_MB_EXTGALLERY_DISPLAY_RATE, $options[3] ?? 0)
           . extgalleryBlockKind((string)($options[4] ?? 'LastPhoto'))
           . extgalleryBlockAlbums(array_slice($options, 5));
}
