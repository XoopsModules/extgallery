<link rel="stylesheet" href="<{$css}>">
<script src="<{$js}>" defer></script>
<div class="eg eg-admin">
    <form method="get" action="photo.php" class="eg-bar">
        <label><{$smarty.const._AM_EXTGALLERY_G_CHOOSE_ALBUM}>
            <select name="cat_id">
                <{foreach item=album from=$albums}><option value="<{$album.id}>"<{if $album.id == $albumId}> selected<{/if}><{if $album.group}> disabled<{/if}>><{$album.name}> (<{$album.photos}>)</option><{/foreach}>
            </select>
        </label>
        <button type="submit"><{$smarty.const._AM_EXTGALLERY_G_SHOW}></button>
        <a href="photo.php?show=waiting"><{$smarty.const._AM_EXTGALLERY_G_WAITING}> (<{$number}>)</a>
        <{if $albumId}><a href="../public-upload.php?id=<{$albumId}>"><{$smarty.const._MD_EXTGALLERY_ADD_PHOTOS}></a><{/if}>
    </form>

    <{if $photos}>
        <form method="post" action="<{$action}>">
            <{$token}>
            <div class="eg-bar">
                <label><input type="checkbox" data-eg-all> <{$smarty.const._AM_EXTGALLERY_G_SELECT_ALL}></label>
                <span><{$smarty.const._AM_EXTGALLERY_G_WITH_SELECTED}></span>
                <{if $waiting}><button type="submit" name="op" value="approve"><{$smarty.const._AM_EXTGALLERY_G_APPROVE}></button><{/if}>
                <label><{$smarty.const._AM_EXTGALLERY_G_MOVE_TO}>
                    <select name="target">
                        <{foreach item=album from=$albums}><option value="<{$album.id}>"<{if $album.group}> disabled<{/if}>><{$album.name}></option><{/foreach}>
                    </select>
                </label>
                <button type="submit" name="op" value="move"><{$smarty.const._AM_EXTGALLERY_G_MOVE}></button>
                <button type="submit" name="op" value="delete"><{$smarty.const._DELETE}></button>
            </div>
            <{if !$waiting}><p><{$smarty.const._AM_EXTGALLERY_G_ORDER_HELP}></p><{/if}>
            <ul class="eg-cards<{if !$waiting}> eg-order<{/if}>">
                <{foreach item=photo from=$photos}>
                    <li class="eg-card">
                        <{if !$waiting}><input type="hidden" name="order[]" value="<{$photo.id}>"><{/if}>
                        <img src="<{$photo.thumb}>" alt="" loading="lazy" draggable="false">
                        <label><input type="checkbox" name="photo[]" value="<{$photo.id}>"> <span><{$photo.title|default:$photo.id}></span></label>
                        <{if $photo.waiting && !$waiting}><small><{$smarty.const._AM_EXTGALLERY_G_WAITING}></small><{/if}>
                        <span class="eg-card-tools">
                            <{if !$waiting}><button type="button" data-step="-1" aria-label="<{$smarty.const._MD_EXTGALLERY_PREVIEW}>" hidden>‹</button><button type="button" data-step="1" aria-label="<{$smarty.const._MD_EXTGALLERY_NEXT}>" hidden>›</button><{/if}>
                            <a href="../public-modify.php?op=edit&amp;id=<{$photo.id}>"><{$smarty.const._EDIT}></a>
                            <small><{$photo.user}>, <{$photo.date}></small>
                        </span>
                    </li>
                <{/foreach}>
            </ul>
            <{if !$waiting}>
                <button type="submit" name="op" value="order" data-eg-save><{$smarty.const._AM_EXTGALLERY_G_SAVE_ORDER}></button>
                <button type="submit" name="op" value="thumbs"><{$smarty.const._AM_EXTGALLERY_G_THUMBS}></button>
            <{/if}>
        </form>
    <{elseif $waiting}>
        <p class="eg-empty"><{$smarty.const._AM_EXTGALLERY_G_NONE_WAITING}></p>
    <{elseif $albumId}>
        <p class="eg-empty"><{$smarty.const._AM_EXTGALLERY_G_NONE}></p>
    <{/if}>

    <{if $import}>
        <form method="post" action="<{$action}>">
            <{$token}>
            <h2><{$smarty.const._AM_EXTGALLERY_G_IMPORT}></h2>
            <p><{$import}></p>
            <button type="submit" name="op" value="import"><{$smarty.const._AM_EXTGALLERY_G_IMPORT_NOW}></button>
        </form>
    <{/if}>
</div>
