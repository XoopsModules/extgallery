<fieldset>
    <legend style="font-weight:bold; color:#990000;"><{$smarty.const._AM_EXTGALLERY_EXTENSION_INFO}></legend>
    <{if !empty($extensioninstalled)}>
        <div class="marg5 bold green big"><{$smarty.const._AM_EXTGALLERY_EXTENSION_OK}></div>
    <{else}>
        <div class="marg5 bold red maxi"><{$smarty.const._AM_EXTGALLERY_EXTENSION_NOT_INSTALLED}></div>
    <{/if}>
    <div class="marg10"><{$smarty.const._AM_EXTGALLERY_EXTENSION_NOTICE}></div>
</fieldset>

<fieldset>
    <legend style="font-weight:bold; color:#990000;"><{$smarty.const._AM_EXTGALLERY_EXTENSION_HOWTO}></legend>
    <div class="marg10 bold"><{$smarty.const._AM_EXTGALLERY_EXTENSION_HOWTO}></div>
    <div class="marg10"><{$smarty.const._AM_EXTGALLERY_EXTENSION_HOWTODESC}></div>
</fieldset>
