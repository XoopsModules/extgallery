<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

/** @generated Executable inventory for the module's XOOPS 4 bridge corpus. */
final class BridgeManifest
{
    /** @return list<array<string, mixed>> */
    public static function definitions(): array
    {
        return array (
  0 => 
  array (
    'table' => 'extgallery_publiccat',
    'entity' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPubliccatEntity',
    'schema' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPubliccatSchema',
    'repository' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPubliccatRepository',
    'handler' => 'XoopsModules\\Extgallery\\Modern\\BridgedExtgalleryPubliccatHandler',
    'rows' => 
    array (
      0 => 
      array (
        'cat_id' => 1,
        'cat_pid' => 2,
        'nleft' => 3,
        'nright' => 4,
        'nlevel' => 5,
        'cat_name' => 'sample-cat_name',
        'cat_desc' => NULL,
        'cat_date' => 8,
        'cat_isalbum' => 9,
        'cat_weight' => 10,
        'cat_nb_album' => 11,
        'cat_nb_photo' => 12,
        'cat_imgurl' => 'sample-cat_imgurl',
        'photo_id' => 14,
      ),
      1 => 
      array (
        'cat_id' => 1,
        'cat_pid' => 2,
        'nleft' => 3,
        'nright' => 4,
        'nlevel' => 5,
        'cat_name' => 'sample-cat_name',
        'cat_desc' => 'sample-cat_desc',
        'cat_date' => 8,
        'cat_isalbum' => 9,
        'cat_weight' => 10,
        'cat_nb_album' => 11,
        'cat_nb_photo' => 12,
        'cat_imgurl' => 'sample-cat_imgurl',
        'photo_id' => 14,
      ),
    ),
  ),
  1 => 
  array (
    'table' => 'extgallery_publicecard',
    'entity' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPublicecardEntity',
    'schema' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPublicecardSchema',
    'repository' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPublicecardRepository',
    'handler' => 'XoopsModules\\Extgallery\\Modern\\BridgedExtgalleryPublicecardHandler',
    'rows' => 
    array (
      0 => 
      array (
        'ecard_id' => 1,
        'ecard_cardid' => 'sample-ecard_cardid',
        'ecard_fromname' => 'sample-ecard_fromname',
        'ecard_fromemail' => 'sample-ecard_fromemail',
        'ecard_toname' => 'sample-ecard_toname',
        'ecard_toemail' => 'sample-ecard_toemail',
        'ecard_greetings' => 'sample-ecard_greetings',
        'ecard_desc' => NULL,
        'ecard_date' => 9,
        'ecard_ip' => 'sample-ecard_ip',
        'uid' => 11,
        'photo_id' => 12,
      ),
      1 => 
      array (
        'ecard_id' => 1,
        'ecard_cardid' => 'sample-ecard_cardid',
        'ecard_fromname' => 'sample-ecard_fromname',
        'ecard_fromemail' => 'sample-ecard_fromemail',
        'ecard_toname' => 'sample-ecard_toname',
        'ecard_toemail' => 'sample-ecard_toemail',
        'ecard_greetings' => 'sample-ecard_greetings',
        'ecard_desc' => 'sample-ecard_desc',
        'ecard_date' => 9,
        'ecard_ip' => 'sample-ecard_ip',
        'uid' => 11,
        'photo_id' => 12,
      ),
    ),
  ),
  2 => 
  array (
    'table' => 'extgallery_publicphoto',
    'entity' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPublicphotoEntity',
    'schema' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPublicphotoSchema',
    'repository' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPublicphotoRepository',
    'handler' => 'XoopsModules\\Extgallery\\Modern\\BridgedExtgalleryPublicphotoHandler',
    'rows' => 
    array (
      0 => 
      array (
        'photo_id' => 1,
        'photo_title' => 'sample-photo_title',
        'photo_desc' => NULL,
        'photo_serveur' => 'sample-photo_serveur',
        'photo_name' => 'sample-photo_name',
        'photo_orig_name' => 'sample-photo_orig_name',
        'photo_size' => 7.25,
        'photo_res_x' => 8,
        'photo_res_y' => 9,
        'photo_hits' => 10,
        'photo_comment' => 11,
        'photo_rating' => 12,
        'photo_nbrating' => 13,
        'photo_download' => 14,
        'photo_ecard' => 15,
        'photo_date' => 16,
        'photo_havelarge' => 17,
        'photo_approved' => 18,
        'photo_extra' => NULL,
        'photo_weight' => 20,
        'cat_id' => 21,
        'uid' => 22,
        'dohtml' => 23,
      ),
      1 => 
      array (
        'photo_id' => 1,
        'photo_title' => 'sample-photo_title',
        'photo_desc' => 'sample-photo_desc',
        'photo_serveur' => 'sample-photo_serveur',
        'photo_name' => 'sample-photo_name',
        'photo_orig_name' => 'sample-photo_orig_name',
        'photo_size' => 7.25,
        'photo_res_x' => 8,
        'photo_res_y' => 9,
        'photo_hits' => 10,
        'photo_comment' => 11,
        'photo_rating' => 12,
        'photo_nbrating' => 13,
        'photo_download' => 14,
        'photo_ecard' => 15,
        'photo_date' => 16,
        'photo_havelarge' => 17,
        'photo_approved' => 18,
        'photo_extra' => 'sample-photo_extra',
        'photo_weight' => 20,
        'cat_id' => 21,
        'uid' => 22,
        'dohtml' => 23,
      ),
    ),
  ),
  3 => 
  array (
    'table' => 'extgallery_publicrating',
    'entity' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPublicratingEntity',
    'schema' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPublicratingSchema',
    'repository' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryPublicratingRepository',
    'handler' => 'XoopsModules\\Extgallery\\Modern\\BridgedExtgalleryPublicratingHandler',
    'rows' => 
    array (
      0 => 
      array (
        'rating_id' => 1,
        'photo_id' => 2,
        'uid' => 3,
        'rating_rate' => 4,
      ),
      1 => 
      array (
        'rating_id' => 1,
        'photo_id' => 2,
        'uid' => 3,
        'rating_rate' => 4,
      ),
    ),
  ),
  4 => 
  array (
    'table' => 'extgallery_quota',
    'entity' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryQuotaEntity',
    'schema' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryQuotaSchema',
    'repository' => 'XoopsModules\\Extgallery\\Modern\\ExtgalleryQuotaRepository',
    'handler' => 'XoopsModules\\Extgallery\\Modern\\BridgedExtgalleryQuotaHandler',
    'rows' => 
    array (
      0 => 
      array (
        'quota_id' => 1,
        'groupid' => 2,
        'quota_name' => 'sample-quota_name',
        'quota_value' => 4,
      ),
      1 => 
      array (
        'quota_id' => 1,
        'groupid' => 2,
        'quota_name' => 'sample-quota_name',
        'quota_value' => 4,
      ),
    ),
  ),
);
    }
}
