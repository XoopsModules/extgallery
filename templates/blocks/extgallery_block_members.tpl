<ul class="eg-members">
    <{foreach item=member from=$block.members}>
        <li><a href="<{$xoops_url}>/modules/extgallery/public-useralbum.php?id=<{$member.uid}>"><{$member.uname}></a> <small>(<{$member.photos}>)</small></li>
    <{/foreach}>
</ul>
