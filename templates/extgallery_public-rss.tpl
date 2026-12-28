<?xml version="1.0" encoding="<{$channel_charset}>"?>
<rss version="2.0">
    <channel>
        <title><{$channel_title}></title>
        <link><{$channel_link}></link>
        <description><{$channel_desc}></description>
        <lastBuildDate><{$channel_lastbuild}></lastBuildDate>
        <docs>https://backend.userland.com/rss/</docs>
        <generator><{$channel_generator}></generator>
        <category><{$channel_category}></category>
        <managingEditor><{$channel_editor}></managingEditor>
        <webMaster><{$channel_webmaster}></webMaster>
        <language><{$channel_language}></language>
        <{if $image_url|default:'' != ''}>
            <image>
                <title><{$channel_title}></title>
                <url><{$image_url}></url>
                <link><{$channel_link}></link>
                <width><{$image_width}></width>
                <height><{$image_height}></height>
            </image>
        <{/if}>
        <{section name=photo loop=$photos}>
            <item>
                <title><{$photos[photo].photo_title}></title>
                <link><{$xoops_url}>/modules/extgallery/public-photo.php?photoId=<{$photos[photo].photo_id}></link>
                <guid isPermaLink="true"><{$xoops_url}>/modules/extgallery/public-photo.php?photoId=<{$photos[photo].photo_id}></guid>
                <pubDate><{$photos[photo].photo_date|date_format:"%a, %d %b %Y %H:%M:%S"}> +0000</pubDate>
                <description><![CDATA[<p><img src="<{$photos[photo].picture}>" alt=""></p><{$photos[photo].photo_desc|replace:"]]>":""}>]]></description>
            </item>
        <{/section}>
    </channel>
</rss>
