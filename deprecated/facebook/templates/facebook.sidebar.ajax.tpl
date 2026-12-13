{if $facebook_status == 0}
	<div class="sidebarHeading"> &nbsp; {lng p="prefs"}</div>
	<div class="contentMenuIcons">
			&nbsp;<a href="prefs.php?action=facebookplugin_prefs&sid={$sid}"><img src="{$tpldir}/images/li/ico_common.png" width="16" height="16" border="0" alt="" align="absmiddle" /> {lng p="prefs"}</a>
		</div><br/>
{else}
	<div class="sidebarHeading"> &nbsp; {lng p="facebook_user"}</div>
	<div class="contentMenuIcons">
		<table border="0" width="100%">
		<tr>
			<td width="60"><a onmouseup="loadFacebookForm('pinnwand');" href="javascript:void(0);"><img class="facebook_avatar" src="https://graph.facebook.com/{$facebook_me.uid}/picture" width="48" height="48" border="0" alt="" /></a></td>
			<td><a onmouseup="loadFacebookForm('pinnwand');" href="javascript:void(0);"><b>{text value=$facebook_me.name cut=50}</b></a></td>
		</tr>
		</table>
	</div>
	<div class="sidebarHeading"> &nbsp; {lng p="misc"}</div>
	<div class="contentMenuIcons">
		&nbsp;<a title="{lng p="facebook_news"}" onmouseup="loadFacebookForm('');" href="javascript:void(0);"><img src="./plugins/templates/images/facebook_logo_16.png" width="16" height="16" border="0" alt="" align="absmiddle" /> {lng p="facebook_news"}</a><br />
		&nbsp;<a title="{lng p="facebook_wall"}" onmouseup="loadFacebookForm('pinnwand');" href="javascript:void(0);"><img src="./plugins/templates/images/facebook_logo_16.png" width="16" height="16" border="0" alt="" align="absmiddle" /> {lng p="facebook_wall"}</a><br />
		&nbsp;<a title="{lng p="facebook_friends"}" onmouseup="loadFacebookSidebar('friends');" href="javascript:void(0);" ><img src="./plugins/templates/images/facebook_logo_16.png" width="16" height="16" border="0" alt="" align="absmiddle" /> {lng p="facebook_friends"}</a>
	</div>

	{if $friends}
	<br/>
	<div class="sidebarHeading"> &nbsp; {lng p="facebook_friends"}</div>
	<div class="contentMenuIcons">
		<center>
		<table border="0">
		{$friends_data}
		</table>
		</center>
	</div>
	{/if}
	
	{if count($accountList) > 1}
	<br/>
	<div class="sidebarHeading"> &nbsp; {lng p="facebook_otheruser"}</div>
	<div class="contentMenuIcons">
		<table border="0" width="100%">
		{foreach from=$accountList key=accountID item=account}
			{if $facebook_me.id != $account.id}
			<tr>
			<td width="44"><a tilte="{text value=$account.name cut=50}" href="start.php?action=facebook&do=change&facebookid={$account.id}&sid={$sid}"><img src="https://graph.facebook.com/{$account.uid}/picture" width="48" height="48" border="0" alt="" /></a></td>
			<td><a tilte="{text value=$account.name cut=50}" href="start.php?action=twitter&do=change&twitterid={$account.id}&sid={$sid}"><b>{text value=$account.name cut=50}</b></a></td>
			</tr>
			{/if}
		{/foreach}
		</table>
	</div>
	{/if}
{/if}