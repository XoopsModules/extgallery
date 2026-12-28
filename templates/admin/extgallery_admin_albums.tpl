<link rel="stylesheet" href="<{$css}>">
<div class="eg eg-admin">
    <{if $albums}>
        <table class="outer">
            <thead><tr><th><{$smarty.const._AM_EXTGALLERY_G_ALBUMS}></th><th><{$smarty.const._AM_EXTGALLERY_G_PHOTOS}></th><th><{$smarty.const._AM_EXTGALLERY_G_POSITION}></th><th><{$smarty.const._AM_EXTGALLERY_G_ACTIONS}></th></tr></thead>
            <tbody>
                <{foreach item=album from=$albums}>
                    <tr class="<{cycle values='odd,even'}>">
                        <td style="padding-left:<{$album.level*1.5+0.5}>rem"><a href="photo.php?cat_id=<{$album.id}>"><{$album.name}></a></td>
                        <td><{$album.photos}></td>
                        <td><{$album.position}></td>
                        <td><a href="public-category.php?op=edit&amp;cat_id=<{$album.id}>"><{$smarty.const._EDIT}></a> &nbsp; <a href="public-category.php?op=delete&amp;cat_id=<{$album.id}>"><{$smarty.const._DELETE}></a></td>
                    </tr>
                <{/foreach}>
            </tbody>
        </table>
    <{/if}>
    <{$form}>
</div>
