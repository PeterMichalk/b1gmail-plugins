{if $twitter_status == 0}
	<div class="sidebarHeading"> &nbsp; {lng p="prefs"}</div>
	<div class="contentMenuIcons">
		&nbsp;<a href="prefs.php?action=twitter_prefs&sid={$sid}"><img src="{$tpldir}/images/li/ico_common.png" width="16" height="16" border="0" alt="" align="absmiddle" /> {lng p="prefs"}</a>
	</div><br/>
{else}
	<div class="sidebarHeading"> &nbsp; {lng p="twitter_user"}</div>
	<div class="contentMenuIcons">
		<table border="0" width="100%">
		<tr>
			<td width="60"><a onmouseup="loadTwitterForm('friend&id={$twitter_me.s_name}');" href="javascript:void(0);" title="{text value=$twitter_me.name cut=50}"><img src="{$twitter_me.image}" width="56" height="56" border="0"  class="twitter_avatar" alt=""/></a></td>
			<td><a onmouseup="loadTwitterForm('friend&id={$twitter_me.s_name}');" href="javascript:void(0);" title="{text value=$twitter_me.name cut=50}"><b>{text value=$twitter_me.name cut=50}</b></a></td>
		</tr>
		</table>
		<center>
		<table border="0" width="90%">
		<tr>
			<td width="30%" style="border-right:1px solid rgba(0, 0, 0, 0.1);"><a onmouseup="loadTwitterForm('friend&id={$twitter_me.s_name}');" href="javascript:void(0);" title="Tweets"><center><span>{$twitter_me.tweets}<br/>Tweets</span></center></a></td>
			<td width="30%" style="border-right:1px solid rgba(0, 0, 0, 0.1);"><a onmouseup="loadTwitterSidebar('friends');" href="javascript:void(0);" title="Following"><center><span>{$twitter_me.following}<br/>Following</span></center></a></td>
			<td width="30%"><center><a onmouseup="loadTwitterSidebar('followers');" href="javascript:void(0);" title="Followers"><span>{$twitter_me.followers}<br/>Followers</span></center></a></td>
		</tr>
		</table>
		</center>
	</div>
	<div class="sidebarHeading"> &nbsp; {lng p="misc"}</div>
	<div class="contentMenuIcons">
		&nbsp;<a onmouseup="loadTwitterForm('');" href="javascript:void(0);" title="{lng p="twitter_timeline"}"><img src="./plugins/templates/images/twitter_logo_16.png" width="16" height="16" border="0" alt="" align="absmiddle" /> {lng p="twitter_timeline"}</a><br />
		&nbsp;<a onmouseup="loadTwitterForm('mentions');" href="javascript:void(0);" title="@{lng p="twitter_mentions"}"><img src="./plugins/templates/images/twitter_logo_16.png" width="16" height="16" border="0" alt="" align="absmiddle" /> @{lng p="twitter_mentions"}</a><br />
		&nbsp;<a onmouseup="loadTwitterForm('tweet2me');" href="javascript:void(0);" title="{lng p="twitter_retweetothers"}"><img src="./plugins/templates/images/twitter_logo_16.png" width="16" height="16" border="0" alt="" align="absmiddle" /> {lng p="twitter_retweetothers"}</a><br />
		&nbsp;<a onmouseup="loadTwitterForm('tweetofme');" href="javascript:void(0);" title="{lng p="twitter_retweetme"}"><img src="./plugins/templates/images/twitter_logo_16.png" width="16" height="16" border="0" alt="" align="absmiddle" /> {lng p="twitter_retweetme"}</a>
	</div>

	{if $followers}
	<br/>
	<div class="sidebarHeading"> &nbsp; {if $friends}Following{else}Followers{/if}</div>
	<div class="contentMenuIcons">
		<center>
		<table border="0">
		{$followers_data}
		</table>
		</center>
	</div>
	{/if}

	{if count($accountList) > 1}
	<br/>
	<div class="sidebarHeading"> &nbsp; {lng p="twitter_otheruser"}</div>
	<div class="contentMenuIcons">
		<table border="0" width="100%">
		{foreach from=$accountList key=accountID item=account}
			{if $twitter_me.id != $account.id}
			<tr>
			<td width="44"><a href="start.php?action=twitter&do=change&twitterid={$account.id}&sid={$sid}" title="{text value=$account.name cut=50}"><img src="{$account.image}" width="32" height="32" border="0" alt="" /></a></td>
			<td><a href="start.php?action=twitter&do=change&twitterid={$account.id}&sid={$sid}" title="{text value=$account.name cut=50}"><b>{text value=$account.name cut=50}</b></a></td>
			</tr>
			{/if}
		{/foreach}
		</table>
	</div>
	{/if}
{/if}