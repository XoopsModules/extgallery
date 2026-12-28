<div class="eg">
    <{include file='db:extgallery_head.tpl'}>
    <form class="eg-upload" method="post" action="public-upload.php" enctype="multipart/form-data"
          data-max="<{$maxBytes}>" data-large="<{$smarty.const._MD_EXTGALLERY_TOO_LARGE}>" data-type="<{$smarty.const._MD_EXTGALLERY_ERR_TYPE}>"
          data-failed="<{$smarty.const._MD_EXTGALLERY_ERR_SERVER}>" data-send="<{$smarty.const._MD_EXTGALLERY_SEND}>" data-remove="<{$smarty.const._MD_EXTGALLERY_REMOVE}>"
          data-title="<{$smarty.const._MD_EXTGALLERY_PHOTO_TITLE}>" data-done="<{$smarty.const._MD_EXTGALLERY_SEE_ALBUM}>">
        <{$token}>
        <label class="eg-field"><span><{$smarty.const._MD_EXTGALLERY_ALBUM}></span><{$albumSelect}></label>
        <label class="eg-drop">
            <strong><{$smarty.const._MD_EXTGALLERY_DROP}></strong>
            <span><{$maxText}></span>
            <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/gif,image/webp">
        </label>
        <ul class="eg-queue" aria-live="polite"></ul>
        <label class="eg-field"><span><{$smarty.const._MD_EXTGALLERY_TEXT_FOR_ALL}></span><textarea name="photo_desc" rows="3" class="form-control"></textarea></label>
        <{if $eg.extra}><label class="eg-field"><span><{$smarty.const._MD_EXTGALLERY_EXTRA_INFO}></span><textarea name="photo_extra" rows="3" class="form-control"></textarea></label><{/if}>
        <p><button type="submit" class="btn btn-primary eg-btn"><{$smarty.const._MD_EXTGALLERY_ADD_PHOTOS}></button> <a class="eg-finish" hidden href="public-album.php"></a></p>
    </form>
</div>
