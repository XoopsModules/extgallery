<div class="eg">
    <{include file='db:extgallery_head.tpl'}>
    <{if $text}><div class="eg-text"><{$text}></div><{/if}>
    <{if $albums}>
        <div class="eg-albums">
            <{foreach item=album from=$albums}>
                <a class="eg-album" href="<{$album.url}>">
                    <span class="eg-cover"><{if $album.cover}><img src="<{$album.cover}>" alt="" loading="lazy" decoding="async"><{/if}></span>
                    <strong><{$album.name}></strong>
                    <small><{if $album.group}><{$album.albums}> <{$smarty.const._MD_EXTGALLERY_ALBUMS}>, <{/if}><{$album.photos}> <{$smarty.const._MD_EXTGALLERY_PHOTOS}></small>
                    <{if $album.text}><span class="eg-about"><{$album.text}></span><{/if}>
                </a>
            <{/foreach}>
        </div>
    <{else}>
        <p class="eg-empty"><{$smarty.const._MD_EXTGALLERY_NO_ALBUMS}></p>
    <{/if}>
    <{if $photos}>
        <h2><{$smarty.const._MD_EXTGALLERY_NEWEST}></h2>
        <{include file='db:extgallery_grid.tpl'}>
    <{/if}>
    <{if $eg.rss}><p class="eg-rss"><a href="<{$eg.rss}>"><{$smarty.const._MD_EXTGALLERY_RSS}></a></p><{/if}>
</div>
<{include file='db:system_notification_select.tpl'}>
