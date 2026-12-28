<{if $eg.path}>
    <nav class="eg-path" aria-label="<{$smarty.const._MD_EXTGALLERY_PATH}>">
        <{foreach item=step from=$eg.path}><a href="<{$step.url}>"><{$step.name}></a><{/foreach}>
    </nav>
<{/if}>
<header class="eg-head">
    <h1><{$eg.title}></h1>
    <div class="eg-tools">
        <{if $eg.upload}><a class="btn btn-primary eg-btn" href="<{$eg.upload}>"><{$smarty.const._MD_EXTGALLERY_ADD_PHOTOS}></a><{/if}>
        <{if $eg.mine}><a class="btn btn-outline-secondary eg-btn" href="<{$eg.mine}>"><{$smarty.const._MD_EXTGALLERY_MY_PHOTOS}></a><{/if}>
        <{if $eg.admin}><a class="btn btn-outline-secondary eg-btn" href="<{$eg.admin}>"><{$smarty.const._MD_EXTGALLERY_MANAGE}></a><{/if}>
    </div>
</header>
