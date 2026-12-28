<div class="eg-grid" data-close="<{$smarty.const._MD_EXTGALLERY_CLOSE}>" data-previous="<{$smarty.const._MD_EXTGALLERY_PREVIEW}>" data-next="<{$smarty.const._MD_EXTGALLERY_NEXT}>" data-play="<{$smarty.const._MD_EXTGALLERY_PLAY}>" data-pause="<{$smarty.const._MD_EXTGALLERY_PAUSE}>" data-details="<{$smarty.const._MD_EXTGALLERY_DETAILS}>">
    <{foreach item=photo from=$photos}>
        <figure class="eg-photo" style="--ratio:<{$photo.ratio}>">
            <a href="<{$photo.url}>" data-large="<{$photo.large}>" data-title="<{$photo.title}>" data-text="<{$photo.text}>">
                <img src="<{$photo.thumb}>" alt="<{$photo.title}>" width="<{$photo.width}>" height="<{$photo.height}>" loading="lazy" decoding="async">
            </a>
            <{if $eg.titles && $photo.title}>
                <figcaption>
                    <span><{$photo.title}></span>
                    <small>
                        <{if $eg.views && $photo.views}><span><{$smarty.const._MD_EXTGALLERY_VIEWS}> <{$photo.views}></span><{/if}>
                        <{if $eg.comments && $photo.comments}><span><{$smarty.const._MD_EXTGALLERY_COMMENTS}>: <{$photo.comments}></span><{/if}>
                        <{if $eg.rating && $photo.votes}><span>★ <{$photo.rating}></span><{/if}>
                    </small>
                </figcaption>
            <{/if}>
        </figure>
    <{/foreach}>
</div>
