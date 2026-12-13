{hook id="twitter.page.tpl:head"}

<div id="twitterLoad" style="display:;">
	<table width="100%">
	<tr>
		<td align="center"><br /><img src="{$tpldir}images/load_32.gif" border="0" alt="" /><br /><br /></td>
	</tr>
	</table>
</div>
<div id="twitterContent" style="display:none;"></div>

{hook id="twitter.page.tpl:foot"}

{literal}
<script language="javascript">
<!--
	function treply(u)
	{
		EBID('twitter_text').value = '@'+u;
		updateMaxChars(EBID('twitter_text'), 140);
	}
	function tretweet(u, r)
	{
		var b = confirm('{/literal}{lng p="twitter_confirmretweet"}{literal}');
		if(b) {
			EBID('twitter_text').value = 'RT @'+u;
			EBID('replyto').value = r;
			EBID('twitterform').submit();
		}
	}
	function _initTwitterForm(e)
	{
		if(e.readyState == 4)
		{
			EBID('twitterContent').innerHTML = e.responseText;
			EBID('twitterContent').style.display = '';
			EBID('twitterLoad').style.display = 'none';
		}
	}
	function _initTwitterSidebar(e)
	{
		if(e.readyState == 4)
		{
			EBID('twitterSidebar').innerHTML = e.responseText;
			EBID('twitterSidebar').style.display = '';
			EBID('twitterSidebarLoad').style.display = 'none';
		}
	}
	function loadTwitterForm(strdo)
	{
		EBID('twitterContent').style.display = 'none';
		EBID('twitterLoad').style.display = '';

		var url = "start.php?action=twitterpage&do=" + strdo;
		MakeXMLRequest(url + '&sid=' + currentSID, _initTwitterForm);
	}
	function loadTwitterSidebar(strdo)
	{
		EBID('twitterSidebar').style.display = 'none';
		EBID('twitterSidebarLoad').style.display = '';

		var url = "start.php?action=twitterpage&do=sidebar&do2=" + strdo;
		MakeXMLRequest(url + '&sid=' + currentSID, _initTwitterSidebar);
	}
	function initTwitterForm()
	{
		var url = 'start.php?action=twitterpage&sid=' + currentSID;
		{/literal}{if $pagedo}url = url + '&do={$pagedo}';{/if}{literal}
		{/literal}{if $perpage}url = url + '&perPage={$perpage}';{/if}{literal}
		MakeXMLRequest(url, _initTwitterForm);
	}
	function initTwitterSidebar()
	{
		MakeXMLRequest('start.php?action=twitterpage&do=sidebar&sid=' + currentSID, _initTwitterSidebar);
	}

	function updateMaxChars(field){var length=field.value.length;var maxChars=parseInt(EBID("maxChars").innerHTML);if(length>maxChars){field.value=field.value.substring(0,maxChars)}length=field.value.length;EBID("charCount").innerHTML=length;var pbWidth=parseInt(EBID("pb_charCountBar").style.width);var newValueWidth=Math.ceil(pbWidth/maxChars*length);if(newValueWidth>pbWidth-2){newValueWidth=pbWidth-2}EBID("pb_charCountBar_value").style.width=((newValueWidth==0)?1:newValueWidth)+"px"}

	registerLoadAction(initTwitterForm);
	registerLoadAction(initTwitterSidebar);
//-->
</script>
<style type="text/css">
<!--
.twitter_avatar{border-radius:32.5px 32.5px 32.5px 32.5px;}
-->
</style>
{/literal}