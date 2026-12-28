<?php declare(strict_types=1);

define('_AM_EXTGALLERY_DESC', 'Description');

// Permissions
define('_AM_EXTGALLERY_PERM_ADMINS', '%s: these groups administer the module, so they have every right in every album, whatever is set below.');
define('_AM_EXTGALLERY_PERM_SELECT', 'Album');
define('_AM_EXTGALLERY_PERM_ALL', 'All albums');
define('_AM_EXTGALLERY_PERM_ALBUMS', 'Albums');
define('_AM_EXTGALLERY_PERM_ALL_DESC', 'Pick a right, then tick which groups have it in each album. Voting and downloading work only where a group may also view the album.');
define('_AM_EXTGALLERY_PERM_ONE_DESC', 'All rights in this album. Voting and downloading work only for groups that may also view it. Guests cannot upload.');
define('_AM_EXTGALLERY_PERM_NEW', 'Preset for new albums');
define('_AM_EXTGALLERY_PERM_NEW_DESC', 'A new album starts with these rights. Albums that exist already do not change.');
define('_AM_EXTGALLERY_PERM_NO_ALBUM', 'There is no album yet. Create the first one under Albums.');
define('_AM_EXTGALLERY_PERM_VIEW', 'View');
define('_AM_EXTGALLERY_PERM_VIEW_DESC', 'See the photos of the album.');
define('_AM_EXTGALLERY_PERM_LISTED', 'Listed');
define('_AM_EXTGALLERY_PERM_LISTED_DESC', 'The album appears in the gallery and has its own page. Without this right its pictures can still be used in the content of the site.');
define('_AM_EXTGALLERY_PERM_RATE', 'Vote');
define('_AM_EXTGALLERY_PERM_RATE_DESC', 'Vote for photos. Everybody who may view the album sees the result.');
define('_AM_EXTGALLERY_PERM_DOWNLOAD', 'Download');
define('_AM_EXTGALLERY_PERM_DOWNLOAD_DESC', 'Download the large picture.');
define('_AM_EXTGALLERY_PERM_ORIGINAL', 'Original file');
define('_AM_EXTGALLERY_PERM_ORIGINAL_DESC', 'Download the original without watermark, when originals are kept (see the preferences). Needs the right to download too.');
define('_AM_EXTGALLERY_PERM_UPLOAD', 'Upload');
define('_AM_EXTGALLERY_PERM_UPLOAD_DESC', 'Add photos to the album. The album must also be listed for the group.');
define('_AM_EXTGALLERY_PERM_AUTOAPPROVE', 'Auto-approve');
define('_AM_EXTGALLERY_PERM_AUTOAPPROVE_DESC', 'New photos appear at once and do not wait for an administrator.');

// text in admin footer
define('_EXTGALLERY_ADMIN_', ' ');

// Add File size define (cesagonchu)
define('_AM_EXTGALLERY_UPLOAD_MAX_FILESIZE', 'Maximum file size to upload: ');
define('_AM_EXTGALLERY_POST_MAX_SIZE', 'Maximum size to send: ');

// Used by the code, but defined nowhere before 2026-12-26. TODO: check the wording
defined('_AM_BLOCKTAG1') || define('_AM_BLOCKTAG1', '%s will print %s');
defined('_AM_NOTSELNG') || define('_AM_NOTSELNG', "'%s' is not selected");
defined('_AM_VISIBLEIN') || define('_AM_VISIBLEIN', 'Visible In');
