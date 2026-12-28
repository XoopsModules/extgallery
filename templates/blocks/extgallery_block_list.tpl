<ul class="eg-list">
    <{foreach item=photo from=$block.photos}>
        <li>
            <a href="<{$xoops_url}>/modules/extgallery/public-photo.php?photoId=<{$photo.photo_id}>"><{$photo.photo_title}></a>
            <{if $block.hits}><small>(<{$photo.photo_hits}>)</small><{/if}>
            <{if $block.date}><small><{$photo.photo_date}></small><{/if}>
            <{if $block.rate && $photo.photo_rating}><small>★ <{$photo.photo_rating}></small><{/if}>
        </li>
    <{/foreach}>
</ul>
