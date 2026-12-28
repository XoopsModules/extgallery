<form method="post" action="<{$back}>">
    <{$token}>
    <p><strong><{$question}></strong></p>
    <p><{foreach item=photo from=$photos}><img src="<{$photo.thumb}>" alt="<{$photo.title}>" style="height:6rem;width:auto;margin:.15rem"><input type="hidden" name="photo[]" value="<{$photo.id}>"><{/foreach}></p>
    <input type="hidden" name="sure" value="1">
    <button type="submit" name="op" value="delete"><{$smarty.const._DELETE}></button>
    <a href="<{$back}>"><{$smarty.const._CANCEL}></a>
</form>
