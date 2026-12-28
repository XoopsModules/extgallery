<?php

use XoopsModules\Extgallery;

/**
 * @param $items
 *
 * @return bool
 */
function extgallery_tag_iteminfo(&$items)
{
    if (empty($items) || !is_array($items)) {
        return false;
    }

    $items_id = [];
    foreach (array_keys($items) as $cat_id) {
        foreach (array_keys($items[$cat_id]) as $item_id) {
            $items_id[] = (int)$item_id;
        }
    }

    /** @var Extgallery\PublicPhotoHandler $itemHandler */
    $itemHandler = Extgallery\Helper::getInstance()->getHandler('PublicPhoto');
    $items_obj   = $itemHandler->getObjects(new \Criteria('photo_id', '(' . implode(',', array_map('intval', $items_id)) . ')', 'IN'), true);

    foreach (array_keys($items) as $cat_id) {
        foreach (array_keys($items[$cat_id]) as $item_id) {
            if (isset($items_obj[$item_id])) {
                $item_obj                 = &$items_obj[$item_id];
                $items[$cat_id][$item_id] = [
                    'title'   => $item_obj->getVar('photo_title'),
                    'uid'     => $item_obj->getVar('uid'),
                    'link'    => "public-photo.php?photoId={$item_id}#photoNav",
                    'time'    => $item_obj->getVar('photo_date'),
                    'tags'    => '',
                    'content' => '',
                ];
            }
        }
    }
    unset($items_obj);

    return true;
}

/**
 * @param $mid
 */
function extgallery_tag_synchronization($mid): void
{
    $db         = $GLOBALS['xoopsDB'];
    $linkTable  = $db->prefix('tag_link');
    $photoTable = $db->prefix('extgallery_publicphoto');
    $moduleId   = (int) $mid;

    $sql = "DELETE FROM {$linkTable}"
           . " WHERE tag_modid = {$moduleId}"
           . " AND tag_itemid NOT IN (SELECT photo_id FROM {$photoTable} WHERE photo_approved > 0)";
    $db->queryF($sql);
}
