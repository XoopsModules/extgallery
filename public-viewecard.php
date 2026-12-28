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
 * The address in e-cards that were sent by older versions
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

require_once __DIR__ . '/header.php';
http_response_code(410);
require_once XOOPS_ROOT_PATH . '/header.php';
echo '<p>' . _MD_EXTGALLERY_NO_ECARDS . ' <a href="index.php">' . htmlspecialchars($xoopsModule->getVar('name'), ENT_QUOTES) . '</a></p>';
require_once XOOPS_ROOT_PATH . '/footer.php';
