<div class="eg">
    <{include file='db:extgallery_head.tpl'}>
    <div class="eg-stage">
        <a href="<{$photo.large}>" data-eg-zoom><img src="<{$photo.medium}>" alt="<{$photo.title}>"></a>
    </div>
    <nav class="eg-way">
        <{if $previousId}><a rel="prev" href="public-photo.php?photoId=<{$previousId}>"><{$smarty.const._MD_EXTGALLERY_PREVIEW}></a><{else}><span></span><{/if}>
        <span><{$place}> / <{$total}></span>
        <{if $nextId}><a rel="next" href="public-photo.php?photoId=<{$nextId}>"><{$smarty.const._MD_EXTGALLERY_NEXT}></a><{else}><span></span><{/if}>
    </nav>
    <{if $photo.desc}><div class="eg-text"><{$photo.desc}></div><{/if}>
    <{if $eg.extra && $photo.extra}><div class="eg-text"><{$photo.extra}></div><{/if}>
    <{if $tagbar}><div class="eg-text"><{include file='db:tag_bar.tpl'}></div><{/if}>

    <dl class="eg-facts">
        <{if $eg.user && $photo.uid}><div><dt><{$smarty.const._MD_EXTGALLERY_SUBMITTER}></dt><dd><a href="public-useralbum.php?id=<{$photo.uid}>"><{$photo.user}></a></dd></div><{/if}>
        <{if $eg.date}><div><dt><{$smarty.const._MD_EXTGALLERY_ADDED}></dt><dd><{$photo.date}></dd></div><{/if}>
        <{if $eg.views}><div><dt><{$smarty.const._MD_EXTGALLERY_HITS}></dt><dd><{$photo.views}></dd></div><{/if}>
        <{if $eg.size}><div><dt><{$smarty.const._MD_EXTGALLERY_RESOLUTION}></dt><dd><{$photo.width}> × <{$photo.height}></dd></div><{/if}>
        <{if $eg.rating}><div><dt><{$smarty.const._MD_EXTGALLERY_SCORE}></dt><dd><{if $photo.votes}>★ <{$photo.rating}> / 5 (<{$photo.votes}>)<{else}>–<{/if}></dd></div><{/if}>
    </dl>

    <div class="eg-bar">
        <{if $mayRate}>
            <form class="eg-stars" method="post" action="public-rating.php?id=<{$photo.id}>">
                <{$rateToken}>
                <span><{$smarty.const._MD_EXTGALLERY_VOTE_FOR_THIS_PHOTO}></span>
                <{section name=star start=1 loop=6}><button type="submit" name="rate" value="<{$smarty.section.star.index}>" aria-label="<{$smarty.section.star.index}> / 5">★</button><{/section}>
            </form>
        <{/if}>
        <{if $mayLoad}><a class="btn btn-outline-secondary eg-btn" href="public-download.php?id=<{$photo.id}>"><{$smarty.const._MD_EXTGALLERY_LOAD}></a><{/if}>
        <button type="button" class="btn btn-outline-secondary eg-btn" data-eg-copy data-done="<{$smarty.const._MD_EXTGALLERY_COPIED}>" hidden><{$smarty.const._MD_EXTGALLERY_COPY}></button>
        <{if $photo.edit}>
            <a class="btn btn-outline-secondary eg-btn" href="public-modify.php?op=edit&amp;id=<{$photo.id}>"><{$smarty.const._EDIT}></a>
            <a class="btn btn-outline-danger eg-btn" href="public-modify.php?op=delete&amp;id=<{$photo.id}>"><{$smarty.const._DELETE}></a>
        <{/if}>
        <{foreach item=link from=$links}><a class="btn btn-outline-secondary eg-btn" href="<{$link.link}><{$photo.id}>"><{$link.name}></a><{/foreach}>
    </div>

    <div class="eg-comments">
        <{$commentsnav|default:''}>
        <{$lang_notice|default:''}>
        <{if $comment_mode|default:'' == "flat"}>
            <{include file="db:system_comments_flat.tpl"}>
        <{elseif $comment_mode|default:'' == "thread"}>
            <{include file="db:system_comments_thread.tpl"}>
        <{elseif $comment_mode|default:'' == "nest"}>
            <{include file="db:system_comments_nest.tpl"}>
        <{/if}>
    </div>
</div>
<{include file='db:system_notification_select.tpl'}>
