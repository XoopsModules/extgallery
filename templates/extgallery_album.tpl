<div class="eg">
    <{include file='db:extgallery_head.tpl'}>
    <{if $text}><div class="eg-text"><{$text}></div><{/if}>
    <{if $photos}>
        <div class="eg-bar">
            <span><{$total}> <{$smarty.const._MD_EXTGALLERY_PHOTOS}></span>
            <button type="button" class="btn btn-outline-secondary eg-btn" data-eg-play hidden><{$smarty.const._MD_EXTGALLERY_SLIDESHOW}></button>
            <form method="get" class="eg-sort">
                <input type="hidden" name="id" value="<{$ownerId}>">
                <label><{$smarty.const._MD_EXTGALLERY_SORT}>
                    <select name="sort" class="form-select form-control">
                        <{if $subscribe}><option value="position"<{if $sort == 'position'}> selected<{/if}>><{$smarty.const._MD_EXTGALLERY_BY_POSITION}></option><{/if}>
                        <option value="newest"<{if $sort == 'newest'}> selected<{/if}>><{$smarty.const._MD_EXTGALLERY_BY_NEWEST}></option>
                        <option value="oldest"<{if $sort == 'oldest'}> selected<{/if}>><{$smarty.const._MD_EXTGALLERY_BY_OLDEST}></option>
                        <option value="title"<{if $sort == 'title'}> selected<{/if}>><{$smarty.const._MD_EXTGALLERY_BY_TITLE}></option>
                        <{if $eg.views}><option value="views"<{if $sort == 'views'}> selected<{/if}>><{$smarty.const._MD_EXTGALLERY_BY_VIEWS}></option><{/if}>
                        <{if $eg.rating}><option value="rating"<{if $sort == 'rating'}> selected<{/if}>><{$smarty.const._MD_EXTGALLERY_BY_RATING}></option><{/if}>
                    </select>
                </label>
                <noscript><button type="submit" class="btn btn-outline-secondary"><{$smarty.const._GO}></button></noscript>
            </form>
        </div>
        <{include file='db:extgallery_grid.tpl'}>
        <{if $pages}><div class="eg-pages"><{$pages}></div><{/if}>
    <{else}>
        <p class="eg-empty"><{$smarty.const._MD_EXTGALLERY_NO_PHOTOS}></p>
    <{/if}>
    <{if $eg.rss}><p class="eg-rss"><a href="<{$eg.rss}>"><{$smarty.const._MD_EXTGALLERY_ALBUMRSS}></a></p><{/if}>
</div>
<{if $subscribe}><{include file='db:system_notification_select.tpl'}><{/if}>
