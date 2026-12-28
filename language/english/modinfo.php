<?php declare(strict_types=1);

define('_MI_EXTGALLERY_NAME', 'eXtGallery');
define('_MI_EXTGALLERY_DESC', 'eXtGallery is a powerful web gallery module for XOOPS');

// Main menu
define('_MI_EXTGALLERY_USERALBUM', 'My album');
define('_MI_EXTGALLERY_PUBLIC_UPLOAD', 'Public Upload');

// Main administration menu
define('_MI_EXTGALLERY_INDEX', 'Home');
define('_MI_EXTGALLERY_PUBLIC_CAT', 'Category &amp; Albums');
define('_MI_EXTGALLERY_PHOTO', 'Photos');
define('_MI_EXTGALLERY_PERMISSIONS', 'Permissions');
define('_MI_EXTGALLERY_ABOUT', 'About');

// Module options
define('_MI_EXTGALLERY_DISP_SET_ORDER', 'Display Photo order type');
define('_MI_EXTGALLERY_DISP_SET_ORDER_DESC', 'Select the display order type for photo, desc or asc , based on submit photo upload time');
define('_MI_EXTGALLERY_ASC', 'Asc');
define('_MI_EXTGALLERY_SAVE_L', 'Save large photo');
define('_MI_EXTGALLERY_SAVE_L_DESC', 'If you save large photos - bigger than medium  - the download link will point to them on the photo page');
define('_MI_EXTGALLERY_M_WIDTH', 'Width for medium photo');
define('_MI_EXTGALLERY_M_WIDTH_DESC', 'Photo will be resized to set this value as the maximum Width - in pixels');
define('_MI_EXTGALLERY_M_HEIGTH', 'Height for medium photo');
define('_MI_EXTGALLERY_M_HEIGTH_DESC', 'Photo will be resized to set this value as the maximum Height - in pixels');
define('_MI_EXTGALLERY_T_WIDTH', 'Width for photo thumbnail');
define('_MI_EXTGALLERY_T_WIDTH_DESC', 'Maximum width for photo thumbnails');
define('_MI_EXTGALLERY_T_HEIGTH', 'Height for photo thumbnail');
define('_MI_EXTGALLERY_T_HEIGTH_DESC', 'Maximum height for photo thumbnails');
define('_MI_EXTGALLERY_M_WATERMARK', 'Enable watermarks for medium photos');
define('_MI_EXTGALLERY_M_WATERMARK_DESC', "Choose whether on not to enable the watermark feature for new medium photos.");
define('_MI_EXTGALLERY_L_WATERMARK', 'Enable watermarks for large photos');
define('_MI_EXTGALLERY_L_WATERMARK_DESC', "Choose whether on not to enable the watermark feature for new large photos.");
define('_MI_EXTGALLERY_DISPLAY_EXTRA', 'Display an extra field');
define('_MI_EXTGALLERY_DISPLAY_EXTRA_DESC', 'Choose whether on not to add more information on submit form. For example, you could use this feature to add a PayPal button to each photo.');
define('_MI_EXTGALLERY_ALLOW_HTML', 'Allow HTML in extra field');
define('_MI_EXTGALLERY_ALLOW_HTML_DESC', 'Allow or Disallow HTML code in description and extra field.');
define('_MI_EXTGALLERY_SAVE_ORIG', 'Save original photo');
define('_MI_EXTGALLERY_SAVE_ORIG_DESC', "The original version can be downloaded but is dependant on group permission for \"Download original permissions\"</b>.<br>If a user doesn't have permission to download the original, then the \"large\" photo will be downloaded instead.");
define('_MI_EXTGALLERY_ENABLE_RATING', 'Enable photo rating');
define('_MI_EXTGALLERY_ENABLE_RATING_DESC', 'Choose whether on not to globally enable or disable the photo ratings feature.');
define('_MI_EXTGALLERY_DISP_PH_TITLE', 'Photo title');
define('_MI_EXTGALLERY_DISP_PH_TITLE_DESC', 'Choose whether on not to display the title of the photograph inside the album.');
define('_MI_EXTGALLERY_M_QUALITY', 'Medium photo quality');
define('_MI_EXTGALLERY_M_QUALITY_DESC', 'Quality for medium photo from 0 (bad) to 100 (good)');
define('_MI_EXTGALLERY_T_QUALITY', 'Thumb photo quality');
define('_MI_EXTGALLERY_T_QUALITY_DESC', 'Quality for thumb photo from 0 (bad) to 100 (good)');

// Bloc Name
define('_MI_EXTGALLERY_B_PHOTO', 'Photo View');
define('_MI_EXTGALLERY_B_SUB', 'Top Submitter');
define('_MI_EXTGALLERY_B_AJAX', 'Slideshow photo View');
define('_MI_EXTGALLERY_B_TOP_TAG', 'eXtGallery Top Tags');
define('_MI_EXTGALLERY_B_TAG_CLOUD', 'eXtGallery Top Cloud');
define('_MI_EXTGALLERY_B_LIST', 'List of photos');

// Notifications
define('_MI_EXTGALLERY_GLOBAL_NOTIFY', 'Global notification');
define('_MI_EXTGALLERY_GLOBAL_NOTIFYDSC', 'GLOBAL_NOTIFYDSC');
define('_MI_EXTGALLERY_ALBUM_NOTIFY', 'Album notification');
define('_MI_EXTGALLERY_ALBUM_NOTIFYDSC', '_MI_EXTGALLERY_CAT_NOTIFYDSC');
define('_MI_EXTGALLERY_PHOTO_NOTIFY', 'Photo notification');
define('_MI_EXTGALLERY_PHOTO_NOTIFYDSC', '_MI_EXTGALLERY_PHOTO_NOTIFYDSC');
define('_MI_EXTGALLERY_NEW_PHOTO_NOTIFY', 'New photo');
define('_MI_EXTGALLERY_NEW_PHOTO_NOTIFYCAP', 'Notify me when a new photo is added');
define('_MI_EXTGALLERY_NEW_PHOTO_NOTIFYDSC', 'NEW_PHOTO_NOTIFYDSC');
define('_MI_EXTGALLERY_NEW_PHOTO_NOTIFYSBJ', 'New photo submitted');
define('_MI_EXTGALLERY_NEW_PHOTO_PENDING_NOTIFY', 'Notify me when a new photo is pending');
define('_MI_EXTGALLERY_NEW_PHOTO_PENDING_NOTIFYCAP', 'Notify me when a new photo is pending');
define('_MI_EXTGALLERY_NEW_PHOTO_PENDING_NOTIFYDSC', '_MI_EXTGALLERY_NEW_PHOTO_PENDING_NOTIFYDSC');
define('_MI_EXTGALLERY_NEW_PHOTO_PENDING_NOTIFYSBJ', 'New pending photo');
define('_MI_EXTGALLERY_NEW_PHOTO_ALBUM_NOTIFY', 'Notify me when a new photo is added in this album');
define('_MI_EXTGALLERY_NEW_PHOTO_ALBUM_NOTIFYCAP', 'Notify me when a new photo is added in this album');
define('_MI_EXTGALLERY_NEW_PHOTO_ALBUM_NOTIFYDSC', '_MI_EXTGALLERY_NEW_PHOTO_ALBUM_NOTIFYDSC');
define('_MI_EXTGALLERY_NEW_PHOTO_ALBUM_NOTIFYSBJ', 'New photo submitted');

// DNPROSSI ADDED in ver 1.09
define('_MI_EXTGALLERY_ENABLE_PHOTO_HITS', 'Photo Hits View');
define('_MI_EXTGALLERY_ENABLE_PHOTO_HITS_DESC', 'Enables/disables Photo Hits View when <b>Photo Info View</b> is enabled');
define('_MI_EXTGALLERY_ENABLE_SUBMITTER_LNK', 'Submitter View');
define('_MI_EXTGALLERY_ENABLE_SUBMITTER_LNK_DESC', 'Enables/disables Submitter View when <b>Photo Info View</b> is enabled');
define('_MI_EXTGALLERY_ENABLE_RESOLUTION', 'Resolution View');
define('_MI_EXTGALLERY_ENABLE_RESOLUTION_DESC', 'Enables/disables Resolution View when <b>Photo Info View</b> is enabled');
define('_MI_EXTGALLERY_ENABLE_DATE', 'Date View');
define('_MI_EXTGALLERY_ENABLE_DATE_DESC', 'Enables/disables Date View when <b>Photo Info View</b> is enabled');
define('_MI_EXTGALLERY_ENABLE_DOWNLOAD', 'Download View');
define('_MI_EXTGALLERY_ENABLE_DOWNLOAD_DESC', 'Enables/disables Download and Download Count View when <b>Photo Info View</b> is enabled');
define('_MI_EXTGALLERY_ENABLE_SHOW_COMMENTS', 'Comments View');
define('_MI_EXTGALLERY_ENABLE_SHOW_COMMENTS_DESC', 'Enables/disables Comments Count View when <b>Photo Info View</b> is enabled');

define('_MI_EXTGALLERY_TAG', 'Use TAG module to generate tags');
define('_MI_EXTGALLERY_TAG_DESC', 'You have to install TAG module in order to use this option');
define('_MI_EXTGALLERY_SHOW_RSS', 'Show RSS icon');
define('_MI_EXTGALLERY_SHOW_RSS_DESC', 'Shows-hides RSS icon in module');
define('_MI_EXTGALLERY_PERPAGE_RSS', 'RSS number of photos');
define('_MI_EXTGALLERY_PERPAGE_RSS_DSC', 'Select number of new photos in RSS page');
define('_MI_EXTGALLERY_TIMECACHE_RSS', 'RSS cache time');
define('_MI_EXTGALLERY_TIMECACHE_RSS_DSC', 'Cache time for RSS pages in minutes');
define('_MI_EXTGALLERY_LOGO_RSS', 'Site logo for RSS pages');
define('_MI_EXTGALLERY_MAX_SIZE', 'Max photo size');
define('_MI_EXTGALLERY_MAX_SIZE_DESC', 'Select max upload photo size for all upload sides');

define('_MI_EXTGALLERY_PREFERENCE_BREAK_GENERAL', 'General');
define('_MI_EXTGALLERY_PREFERENCE_BREAK_PHOTO', 'Photo');
define('_MI_EXTGALLERY_PREFERENCE_BREAK_INFO', 'Information');
define('_MI_EXTGALLERY_PREFERENCE_BREAK_RSS', 'RSS');
define('_MI_EXTGALLERY_PREFERENCE_BREAK_COMNOTI', 'Comments and notifications');

//Help
define('_MI_EXTGALLERY_DIRNAME', basename(dirname(__DIR__, 2)));
define('_MI_EXTGALLERY_HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
define('_MI_EXTGALLERY_BACK_2_ADMIN', 'Back to Administration of ');
define('_MI_EXTGALLERY_OVERVIEW', 'Overview');

//help multipage
define('_MI_EXTGALLERY_HELP1', 'Albums and photos');
define('_MI_EXTGALLERY_HELP_DISCLAIMER', 'Disclaimer');
define('_MI_EXTGALLERY_LICENSE', 'License');
define('_MI_EXTGALLERY_SUPPORT', 'Support');

define('_MI_EXTGALLERY_SHOW_SAMPLE_BUTTON', 'Show Sample Button?');
define('_MI_EXTGALLERY_SHOW_SAMPLE_BUTTON_DESC', 'If yes, the "Add Sample Data" button will be visible to the Admin. It is Yes as a default for first installation.');

define('_MI_EXTGALLERY_ADMENU_MIGRATE', 'Migrate');
define('_MI_EXTGALLERY_SHOW_DEV_TOOLS', 'Show Development Tools Button?');
define('_MI_EXTGALLERY_SHOW_DEV_TOOLS_DESC', 'If yes, the "Migrate" Tab and other Development tools will be visible to the Admin.');

// 2.0
define('_MI_EXTGALLERY_PER_PAGE', 'Photos on a page');
define('_MI_EXTGALLERY_PER_PAGE_DESC', '');
define('_MI_EXTGALLERY_W_TYPE', 'Text of the watermark');
define('_MI_EXTGALLERY_W_TYPE_TEXT', 'The text below');
define('_MI_EXTGALLERY_W_TYPE_USER', 'Name of the member who adds the photo');
define('_MI_EXTGALLERY_W_TEXT', 'Watermark text');
define('_MI_EXTGALLERY_W_FONT', 'Font of the watermark');
define('_MI_EXTGALLERY_W_FONT_DESC', 'Put your own .ttf files into modules/extgallery/assets/fonts and update the module.');
define('_MI_EXTGALLERY_W_SIZE', 'Size of the watermark text');
define('_MI_EXTGALLERY_W_COLOR', 'Color of the watermark');
define('_MI_EXTGALLERY_W_PLACE', 'Place of the watermark');
define('_MI_EXTGALLERY_W_PADDING', 'Distance of the watermark from the edge (pixels)');
define('_MI_EXTGALLERY_W_TL', 'Top left');
define('_MI_EXTGALLERY_W_TC', 'Top center');
define('_MI_EXTGALLERY_W_TR', 'Top right');
define('_MI_EXTGALLERY_W_LC', 'Middle left');
define('_MI_EXTGALLERY_W_CC', 'Center');
define('_MI_EXTGALLERY_W_RC', 'Middle right');
define('_MI_EXTGALLERY_W_BL', 'Bottom left');
define('_MI_EXTGALLERY_W_BC', 'Bottom center');
define('_MI_EXTGALLERY_W_BR', 'Bottom right');
