<div id="contentHeader">
	<div class="left">
		<img width="16" height="16" border="0" align="absmiddle" alt="" src="./plugins/templates/images/twitter_logo_16.png"> Twitter - {$whereiam}
	</div>
</div>

<div class="scrollContainer"><div class="pad">
<center>
<div style="width:75%;">

{if $twitter_status == 0}
	<br/><center>
	<table border="0">
	<tr>
		<td width="60"><img src="./plugins/templates/images/twitter_logo_48.png" width="48" height="48" border="0" alt="" /></td>
		<td><a href="prefs.php?action=twitter_prefs&sid={$sid}">{lng p="twitter_no_auth"}</a></td>
	</tr>
	</table>
	</center>
{else}
	<form id="twitterform" action="start.php?action=twitter&sid={$sid}&do=twitter_update" method="post" onsubmit="">
	<input type="hidden" name="replyto" id="replyto"/>
	<table border="0" cellspacing="1" style="border-collapse: collapse" width="100%" id="wdtable3">
	<tr>
		<td><h2><label for="twitter_text">{lng p="twitter_whathappens"}</label></h2></td>
	</tr>
	<tr>
		<td><center><textarea name="twitter_text" id="twitter_text" style="width: 99%;" onkeyup="updateMaxChars(this)"></textarea></center></td>
	</tr>
	</table>
	<table border="0" cellspacing="1" style="border-collapse: collapse" width="100%" id="wdtable4">
	<tr>
		<td>
			<input type="submit" onclick="return EBID('twitter_text').value.length > 0" value=" {lng p="update"} " style="width: 150px;" />
			<div style="float:right">{progressBar value=0 max=140 width=100 name="charCountBar"}</div>
			<div style="float:right">&nbsp;</div> <div style="float:right"> <span id="charCount">0</span> / <span id="maxChars">140</span> </div>
		</td>
	</tr>
	</table>
	</form>

	<div style="border-bottom-style:solid; border-bottom-color:#DDDDDD; border-bottom-width:1px; font-size:6px;"><br /></div>
	<table border="0" width="100%" >
	{$twitter_data}
	</table>
{/if}
</div>
</center>
	</div>
</div>