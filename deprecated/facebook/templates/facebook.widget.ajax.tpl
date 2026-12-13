{if $facebook_status == 0}
	<table border="0" width="100%">
	<tr>
		<td width="60"><img src="./plugins/templates/images/facebook_logo_48.png" width="48" height="48" border="0" alt="" /></td>
		<td><a href="prefs.php?action=facebookplugin_prefs&sid={$sid}">{lng p="facebook_no_auth"}</a></td>
	</tr>
	</table>
{else}
	<table border="0" width="100%">
	<tr>
		<td width="60"><a title="{$facebook_me.name}" onmousedown="loadFacebookForm('');" href="javascript:void(0);"><img class="facebook_avatar" src="https://graph.facebook.com/{$facebook_me.uid}/picture" title="" width="48" height="48" border="0" alt="" /></a></td>
		<td><b><a title="{$facebook_me.name}" onmousedown="loadFacebookForm('');" href="javascript:void(0);">{$facebook_me.name}</a></b></td>
		<td align="right"><div style="font-size:10px;">
				<br/>
				<a title="{lng p="facebook_news"}" onmousedown="loadFacebookForm('');" href="javascript:void(0);">{lng p="facebook_news"}</a><br />
				<a title="{lng p="facebook_wall"}" onmousedown="loadFacebookForm('pinnwand');" href="javascript:void(0);">{lng p="facebook_wall"}</a><br />
				<br/>
				</div>
			</td>
		</tr>
		</table>
		<form action="{if $postbackurl}start.php?action=facebookstatus{elseif $organizer}organizer.php?do=facebook_update&sid={$sid}{else}start.php?do=facebook_update&sid={$sid}{/if}" method="post" onsubmit="">
		<table border="0" cellspacing="1" style="border-collapse: collapse" width="100%" id="wdtable3">
		<tr>
			<td><center><div style="width: 90%; text-align: left;"><h2><label for="facebook_text">{lng p="facebook_whathappens"}</label></h2></div></center></td>
		</tr>
		<tr>
			<td><center><textarea name="facebook_text" id="facebook_text" style="width: 90%;"></textarea></center></td>
		</tr>
		</table>
		<center>
		<table border="0" width="90%">
		<tr>
			<td><div style="float:right"><input type="submit" onclick="return EBID('facebook_text').value.length > 0" value=" {lng p="update"} " /></div></td>
		</tr>
		</table>
		</center>
		</form>

		<h1>{$whereiam}:</h1>
		<div style="border-bottom-style:solid; border-bottom-color:#DDDDDD; border-bottom-width:1px; font-size:0px;"><br /></div>
		<table border="0" width="100%" >
			{foreach from=$facebook_data key=dataID item=data}
			<tr>
				<td width="58" style="border-bottom:1px solid #DDDDDD;vertical-align:top;">
					<a title="{$data.from.name}" onmouseup="loadFacebookForm('friend&id={$data.from.id}');" href="javascript:void(0);">
					<img src="https://graph.facebook.com/{$data.from.id}/picture" class="facebook_avatar" width="56" height="56" border="0"/></a></td>
				<td style="border-bottom-style: solid; border-bottom-color: #DDDDDD; border-bottom-width: 1px">
				<div>
					<b><a title="{$data.from.name}" onmouseup="loadFacebookForm('friend&id={$data.from.id}');" href="javascript:void(0);">{$data.from.name}</a>{if !empty($data.to.data.0.name)} zu <a onmouseup="loadFacebookForm('friend&id={$data.to.id}');" href="javascript:void(0);">{$data.to.data.0.name}</a>{/if}:</b>
					{if $data.type == "status"}{$data.message}
					{elseif $data.type == "link"}{$data.message}<br/><table><tr><td><a target="_blank" href="deref.php?{$data.link}"><img src="{$data.picture}" width="42" height="42" border="0"/></a></td><td>{$data.name}</td></tr></table>
					{elseif $data.type == "photo"}{$data.message}<br/><div><a target="_blank" href="deref.php?{$data.link}"><img src="{$data.picture}" width="56" height="56" border="0"/></a></div>
					{elseif $data.type == "video"}{$data.message}<br/><table><tr><td><a target="_blank" href="deref.php?{$data.link}"><img src="{$data.picture}" width="42" height="42" border="0"/></a></td><td>{$data.name}</td></tr></table>
					{else}{$data.message}{/if}
				</div>
				<br/>
					{if !empty($data.likes)}
						<div style="float:left;color:#999999;font-size:11px;">
							{assign var='flikesc' value=$data.likes.data|@count}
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
				
					{assign var='fcommentsc' value=$data.comments.data|@count}
					<div style="background-color:#F3F3F3;font-size:11px;border-top:1px solid #DDDDDD;border-right:1px solid #DDDDDD;border-left:1px solid #DDDDDD;padding-bottom:6px;padding-top:6px;">
						<a title="Kommentieren" href="start.php?action=facebook&thread={$data.id}&sid={$sid}">{if $fcommentsc == 0}Kommentieren{else}Alle Kommentare anzeigen und kommentieren{/if}</a>
					</div>
				</td>	
			</tr>
			{/foreach}
			
			<tr>
				<td colspan="2" style="background-color:#F3F3F3;border:1px solid #DDDDDD;font-size:11px;padding-bottom:2px;padding-top:2px;">
					<center><h1><a title="&Auml;ltere Beitr&auml;ge anzeigen" href="start.php?action=facebook&do={$do}&perPage=40&sid={$sid}">&Auml;ltere Beitr&auml;ge anzeigen</a></h1></center>
				</td>
			</tr>
		</table>
{/if}