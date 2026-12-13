<div id="contentHeader">
	<div class="left">
		<img width="16" height="16" border="0" align="absmiddle" alt="" src="./plugins/templates/images/facebook_logo_16.png"> Facebook - {$whereiam}
	</div>
</div>

<div class="scrollContainer"><div class="pad">
<center>
<div style="width:75%;">

{if $facebook_status == 0}
	<br/><center>
	<table border="0">
	<tr>
		<td width="60"><img src="./plugins/templates/images/facebook_logo_48.png" width="48" height="48" border="0" alt="" /></td>
		<td><a href="prefs.php?action=facebookplugin_prefs&sid={$sid}">{lng p="facebook_no_auth"}</a></td>
	</tr>
	</table>
	</center>
{else}
	{if !$facebook_thread}
	<form action="start.php?action=facebook&do=facebook_update&sid={$sid}" method="post" onsubmit="">
	<table border="0" cellspacing="1" style="border-collapse: collapse" width="100%" id="wdtable3">
	<tr>
		<td><h2><label for="facebook_text">{lng p="facebook_whathappens"}</label></h2></td>
	</tr>
	<tr>
		<td><center><textarea name="facebook_text" id="facebook_text" style="width: 99%;"></textarea></center></td>
	</tr>
	</table>
	<table border="0" cellspacing="1" style="border-collapse: collapse" width="100%" id="wdtable4">
	<tr>
		<td>
			<input type="submit" onclick="return EBID('facebook_text').value.length > 0" value=" {lng p="update"} " style="width: 150px;" />
		</td>
	</tr>
	</table>
	</form>
	{/if}

	<div style="border-bottom-style:solid; border-bottom-color:#DDDDDD; border-bottom-width:1px; font-size:6px;"><br /></div>
	<table border="0" width="100%" >
			{foreach from=$facebook_data key=dataID item=data}
			<tr>
				<td width="58" style="border-bottom:1px solid #DDDDDD;vertical-align:top;">
					<a title="{$data.from.name}" onmouseup="loadFacebookForm('friend&id={$data.from.id}');" href="javascript:void(0);">
					<img src="https://graph.facebook.com/{$data.from.id}/picture" class="facebook_avatar" width="56" height="56" border="0"/></a></td>
				<td style="border-bottom-style: solid; border-bottom-color: #DDDDDD; border-bottom-width: 1px">
				<div>
					<b><a title="{$data.from.name}" onmouseup="loadFacebookForm('friend&id={$data.from.id}');" href="javascript:void(0);">{$data.from.name}</a>{if !empty($data.to.data.0.name)} zu <a title="{$data.to.data.0.name}" onmouseup="loadFacebookForm('friend&id={$data.to.id}');" href="javascript:void(0);">{$data.to.data.0.name}</a>{/if}</b>

					{if $data.type == "status"}<b>:</b><br/>{$data.message}<br/>
					{elseif $data.type == "link"}<b>:</b><br/>{$data.message}<br/><table><tr><td><a target="_blank" href="deref.php?{$data.link}"><img src="{$data.picture}" width="42" height="42" border="0"/></a></td><td>{$data.name}<br/><small>{$data.caption}<br/>{$data.description}</small></td></tr></table>
					{elseif $data.type == "photo"}{if $data.phototype == "new"}hat ein neues Foto hinzugefügt.{elseif $data.phototype == "marked"}wurde auf einem Bild markiert.{else}<b>:</b>{/if}<br/>{$data.message}<br/><table><tr><td><img src="{$data.picture}" border="0" style="max-height:96px;max-width:96px;"/></td><td>{$data.name}<br/><small>{$data.caption}<br/>{$data.description}</small></td></tr></table>
					{elseif $data.type == "video"}<b>:</b><br/>{$data.message}<br/><table><tr><td><a title="{$data.name}" href="javascript:void(0);" onmouseup="openOverlay('{$data.source}', '{$data.name}', 800, 600, false);" onclick="return false;"><img src="{$data.picture}" border="0" style="max-height:96px;max-width:96px;"/></a></td><td><a href="deref.php?{$data.link}">{$data.name}</a><br/><small><a href="deref.php?{$data.link}"><b>:</b>{$data.caption}</a><br/>{$data.description}</small></td></tr></table>
					{else}<b>:</b>{$data.message}<br/>{/if}
				</div>

					{if !empty($data.likes)}
					<br/>
					{assign var='flikesc' value=$data.likes.data|@count}
					<div style="float:left;font-size:11px;">
					{if $flikesc == 1}
						<a title="{$data.likes.data[0].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[0].id}');" href="javascript:void(0);">{$data.likes.data[0].name}</a> gefällt das.
					{elseif $flikesc == 2}
						<a title="{$data.likes.data[0].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[0].id}');" href="javascript:void(0);">{$data.likes.data[0].name}</a> und <a title="{$data.likes.data[1].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[1].id}');" href="javascript:void(0);">{$data.likes.data[1].name}</a> gefällt das.
					{elseif $flikesc == 3}
						<a title="{$data.likes.data[0].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[0].id}');" href="javascript:void(0);">{$data.likes.data[0].name}</a>, <a title="{$data.likes.data[1].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[1].id}');" href="javascript:void(0);">{$data.likes.data[1].name}</a> und <a title="{$data.likes.data[2].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[2].id}');" href="javascript:void(0);">{$data.likes.data[2].name}</a> gefällt das.
					{elseif $flikesc == 4}
						<a title="{$data.likes.data[0].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[0].id}');" href="javascript:void(0);">{$data.likes.data[0].name}</a>, <a title="{$data.likes.data[1].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[1].id}');" href="javascript:void(0);">{$data.likes.data[1].name}</a>, <a title="{$data.likes.data[2].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[2].id}');" href="javascript:void(0);">{$data.likes.data[2].name}</a> und <a title="{$data.likes.data[3].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[3].id}');" href="javascript:void(0);">{$data.likes.data[3].name}</a> gefällt das.
					{elseif $flikesc == 5}
						<a title="{$data.likes.data[0].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[0].id}');" href="javascript:void(0);">{$data.likes.data[0].name}</a>, <a title="{$data.likes.data[1].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[1].id}');" href="javascript:void(0);">{$data.likes.data[1].name}</a>, <a title="{$data.likes.data[2].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[2].id}');" href="javascript:void(0);">{$data.likes.data[2].name}</a>, <a title="{$data.likes.data[3].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[3].id}');" href="javascript:void(0);">{$data.likes.data[3].name}</a> und <a title="{$data.likes.data[4].name}" onmouseup="loadFacebookForm('friend&id={$data.likes.data[4].id}');" href="javascript:void(0);">{$data.likes.data[4].name}</a> gefällt das.
					{else}
						{$data.likes.data|@count} Personen gefällt das.
					{/if}
					</div>
					{/if}
					<div style="float:right;color:#999999;font-size:0.8em">{lng p="facebook_ago"} {$data.created_time}</div>
					<br/>
					{if !$facebook_thread}
					{assign var='fcommentsc' value=$data.comments.data|@count}
					<div style="background-color:#F3F3F3;font-size:11px;border-top:1px solid #DDDDDD;border-right:1px solid #DDDDDD;border-left:1px solid #DDDDDD;padding-bottom:6px;padding-top:6px;">
						<a title="Kommentieren" onmousedown="loadFacebookForm('thread&id={$data.id}');" href="javascript:void(0);">{if $fcommentsc == 0}Kommentieren{else}Alle Kommentare anzeigen und kommentieren{/if}</a>
					</div>
					{/if}

					{if !empty($data.comments.data)}
					<div style="background-color:#F3F3F3;border-right:1px solid #DDDDDD;border-left:1px solid #DDDDDD;">
					{foreach from=$data.comments.data item=comment}
						<div style="border-top:1px solid #DDDDDD;font-size:11px;">
							<a title="{$comment.from.name}" onmouseup="loadFacebookForm('friend&id={$comment.from.id}');" href="javascript:void(0);"><img src="https://graph.facebook.com/{$comment.from.id}/picture?type=square" width="36" height="36" border="0" style="float:left;margin-right:4px;"/><b>{$comment.from.name}</a>:</b><br/>{$comment.message}<br/>
							<div style="float:right; color: #999999; font-size:0.8em">{lng p="facebook_ago"} {$comment.created_time}</div>
						</div><br>
					{/foreach}
					</div>
					{/if}
				</td>	
			</tr>
			{/foreach}
		
		{if !$facebook_thread}
		<tr>
			<td colspan="2" style="background-color:#F3F3F3;border:1px solid #DDDDDD;font-size:11px;padding-bottom:4px;padding-top:4px;">
				<center><h1><a title="&Auml;ltere Beitr&auml;ge anzeigen" href="javascript:void(0);" onmouseup="loadFacebookForm('{$do}&perPage={$perPage}');">&Auml;ltere Beitr&auml;ge anzeigen</a></h1></center>
			</td>
		</tr>
		{else}
		<tr>
			<td></td>
			<td>
				<form action="start.php?action=facebook&do=facebook_thread_update&sid={$sid}" method="post" onsubmit="">
				<input type="hidden" name="facebook_id_post" value="{$facebook_id_post}">
				<table border="0" cellspacing="1" style="border-collapse: collapse" width="100%" id="wdtable3">
				<tr>
					<td><center><textarea name="facebook_threadtext" id="facebook_threadtext" style="width: 100%;"></textarea></center></td>
				</tr>
				</table>
				<table border="0" cellspacing="1" style="border-collapse: collapse" width="100%" id="wdtable4">
				<tr>
					<td>
						<input type="submit" value=" {lng p="sendmail3"} " style="width: 150px;" />
					</td>
				</tr>
				</table>
				</form>
			</td>
		</tr>
		{/if}
		</table>
{/if}

</div>
</center>
	</div>
</div>