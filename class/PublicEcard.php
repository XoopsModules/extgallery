<?php

namespace XoopsModules\Extgallery;

/**
 * ExtGallery Class Manager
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

/**
 * Class Extgallery\PublicEcard
 */
class PublicEcard extends \XoopsObject
{
    private $ecard_id;
    private $ecard_cardid;
    private $ecard_fromname;
    private $ecard_fromemail;
    private $ecard_toname;
    private $ecard_toemail;
    private $ecard_greetings;
    private $ecard_desc;
    private $ecard_date;
    private $ecard_ip;
    private $uid;
    private $photo_id;
    public  $externalKey = [];

    /**
     * Extgallery\PublicEcard constructor.
     */
    public function __construct()
    {
        parent::__construct();
        $this->initVar('ecard_id', \XOBJ_DTYPE_TXTBOX, null, false);
        $this->initVar('ecard_cardid', \XOBJ_DTYPE_TXTBOX, null, false);
        $this->initVar('ecard_fromname', \XOBJ_DTYPE_TXTBOX, 0, false);
        $this->initVar('ecard_fromemail', \XOBJ_DTYPE_EMAIL, '', false, 255);
        $this->initVar('ecard_toname', \XOBJ_DTYPE_TXTBOX, '', false, 255);
        $this->initVar('ecard_toemail', \XOBJ_DTYPE_EMAIL, '', false, 255);
        $this->initVar('ecard_greetings', \XOBJ_DTYPE_TXTBOX, 0, false);
        $this->initVar('ecard_desc', \XOBJ_DTYPE_TXTAREA, 0, false);
        $this->initVar('ecard_date', \XOBJ_DTYPE_INT, 0, false);
        $this->initVar('ecard_ip', \XOBJ_DTYPE_TXTBOX, 0, true);
        $this->initVar('uid', \XOBJ_DTYPE_INT, 0, false);
        $this->initVar('photo_id', \XOBJ_DTYPE_INT, 0, false);

        $this->externalKey['photo_id'] = [
            'className'      => 'PublicPhoto',
            'getMethodeName' => 'getPhoto',
            'keyName'        => 'photo',
            'core'           => false,
        ];
        $this->externalKey['uid']      = [
            'className'      => 'User',
            'getMethodeName' => 'get',
            'keyName'        => 'user',
            'core'           => true,
        ];
    }

    /**
     * @param $key
     *
     * @return mixed
     */
    public function getExternalKey($key)
    {
        return $this->externalKey[$key];
    }
}
