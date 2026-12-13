{hook id="twitter.widget.tpl:head"}

<div class="innerWidget">
	<div id="twitterLoad" style="display:;">
		<table width="100%">
		<tr>
			<td align="center"><br /><img src="{$tpldir}images/load_32.gif" border="0" alt="" /><br /><br /></td>
		</tr>
		</table>
	</div>
	<div id="twitterContent" style="display:none;"></div>
</div>

{hook id="twitter.widget.tpl:foot"}

{literal}
<script language="javascript">
<!--
	function _initTwitterForm(e)
	{
		if(e.readyState == 4)
		{
			EBID('twitterContent').innerHTML = e.responseText;
			EBID('twitterContent').style.display = '';
			EBID('twitterLoad').style.display = 'none';
		}
	}

	function loadTwitterForm(strdo)
	{
		EBID('twitterContent').style.display = 'none';
		EBID('twitterLoad').style.display = '';

		var url = "start.php?action=twitterwidget&do=" + strdo;
		{/literal}{if $twitter_isorganizer}url = url + '&organizer={$twitter_isorganizer}';{/if}{literal}
		MakeXMLRequest(url + '&sid=' + currentSID, _initTwitterForm);
	}

	function initTwitterForm()
	{
		var url = "start.php?action=twitterwidget";
		{/literal}{if $twitter_isorganizer}url = url + '&organizer={$twitter_isorganizer}';{/if}{literal}
		MakeXMLRequest(url + '&sid=' + currentSID, _initTwitterForm);
	}
	
	function updateMaxChars(field){var length=field.value.length;var maxChars=parseInt(EBID("maxChars").innerHTML);if(length>maxChars){field.value=field.value.substring(0,maxChars)}length=field.value.length;EBID("charCount").innerHTML=length;var pbWidth=parseInt(EBID("pb_charCountBar").style.width);var newValueWidth=Math.ceil(pbWidth/maxChars*length);if(newValueWidth>pbWidth-2){newValueWidth=pbWidth-2}EBID("pb_charCountBar_value").style.width=((newValueWidth==0)?1:newValueWidth)+"px"}

	registerLoadAction(initTwitterForm);
//-->
</script>
<style type="text/css">
<!--
.twitter_avatar{border-radius:32.5px 32.5px 32.5px 32.5px;}
-->
</style>
{/literal}