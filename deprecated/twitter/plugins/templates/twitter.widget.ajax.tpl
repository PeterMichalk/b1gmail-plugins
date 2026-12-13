{if $twitter_status == 0}
	<table border="0" width="100%">
	<tr>
		<td width="60"><img src="./plugins/templates/images/twitter_logo_48.png" width="48" height="48" border="0" alt="" /></td>
		<td><a href="prefs.php?action=twitter_prefs&sid={$sid}">{lng p="twitter_no_auth"}</a></td>
	</tr>
	</table>
{else}
	<table border="0" width="100%">
	<tr>
		<td width="60"><a onmouseup="loadTwitterForm('friend&id={$twitter_me.s_name}');" href="javascript:void(0);" title="{$twitter_me.name}"><img src="{$twitter_me.image}" width="56" height="56" class="twitter_avatar" border="0" alt="" /></a></td>
		<td><a onmouseup="loadTwitterForm('friend&id={$twitter_me.s_name}');" href="javascript:void(0);" title="{$twitter_me.name}"><b>{$twitter_me.name}</b></a></td>
		<td align="right"><div style="font-size:10px;">
				<a onmouseup="loadTwitterForm('');" href="javascript:void(0);" title="Timeline">{lng p="twitter_timeline"}</a><br />
				<a onmouseup="loadTwitterForm('mentions');" href="javascript:void(0);" title="@Mentions">@{lng p="twitter_mentions"}</a><br />
				<a onmouseup="loadTwitterForm('tweetofme');" href="javascript:void(0);" title="Retweets by me">{lng p="twitter_retweetme"}</a><br />
				<a onmouseup="loadTwitterForm('tweet2me');" href="javascript:void(0);" title="Retweets by others">{lng p="twitter_retweetothers"}</a>
				</div>
			</td>
		</tr>
		</table>
		<form action="{if $postbackurl}start.php?action=twitterstatus&sid={$sid}{elseif $organizer}organizer.php?do=twitter_update&sid={$sid}{else}start.php?do=twitter_update&sid={$sid}{/if}" method="post" onsubmit="">
		<table border="0" cellspacing="1" style="border-collapse: collapse" width="100%" id="wdtable3">
		<tr>
			<td><center><div style="width:90%;text-align:left;"><h2><label for="twitter_text">{lng p="twitter_whathappens"}</label></h2></div></center></td>
		</tr>
		<tr>
			<td><center><textarea name="twitter_text" id="twitter_text" style="width: 90%;" onkeyup="updateMaxChars(this)"></textarea></center></td>
		</tr>
		</table>
		<center>
		<table border="0" width="90%">
		<tr>
			<td>
				<div style="float:right">{progressBar value=0 max=140 width=100 name="charCountBar"}</div>
				<div style="float:right">&nbsp;</div> <div style="float:right">  <span id="charCount">0</span> / <span id="maxChars">140</span> </div></div>
			</td>
			<td><div style="float:right"><input type="submit" onclick="return EBID('twitter_text').value.length > 0" value=" {lng p="update"} " /></div></td>
		</tr>
		</table>
		</center>
		</form>
		
		<h1>{$whereiam}:</h1>
		<div style="border-bottom-style:solid; border-bottom-color:#DDDDDD; border-bottom-width:1px; font-size:0;"><br/></div>
		<table border="0" width="100%" >
				{$twitter_data}
		</table>
{/if}