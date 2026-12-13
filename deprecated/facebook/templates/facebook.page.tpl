{hook id="facebook.page.tpl:head"}

<div id="facebookLoad" style="display:;">
	<table width="100%">
	<tr>
		<td align="center"><br /><img src="{$tpldir}images/load_32.gif" border="0" alt="" /><br /><br /></td>
	</tr>
	</table>
</div>
<div id="facebookContent" style="display:none;"></div>

{hook id="facebook.page.tpl:foot"}

<script language="javascript">
<!--
{literal}
	function _initFacebookForm(e)
	{
		if(e.readyState == 4)
		{
			EBID('facebookContent').innerHTML = e.responseText;
			EBID('facebookContent').style.display = '';
			EBID('facebookLoad').style.display = 'none';
		}
	}
	
	function _initFacebookSidebar(e)
	{
		if(e.readyState == 4)
		{
			EBID('facebookSidebar').innerHTML = e.responseText;
			EBID('facebookSidebar').style.display = '';
			EBID('facebookSidebarLoad').style.display = 'none';
		}
	}

	function loadFacebookForm(strdo)
	{
		EBID('facebookContent').style.display = 'none';
		EBID('facebookLoad').style.display = '';

		var url = "start.php?action=facebookpage&do=" + strdo;
		MakeXMLRequest(url + '&sid=' + currentSID, _initFacebookForm);
	}

	function loadFacebookSidebar(strdo)
	{
		EBID('facebookSidebar').style.display = 'none';
		EBID('facebookSidebarLoad').style.display = '';

		var url = "start.php?action=facebookpage&do=sidebar&do2=" + strdo;
		MakeXMLRequest(url + '&sid=' + currentSID, _initFacebookSidebar);
	}

	function initFacebookForm()
	{
		var url = 'start.php?action=facebookpage&sid=' + currentSID;
		{/literal}{if $pagedo}url = url + '&do={$pagedo}';{/if}{literal}
		{/literal}{if $thread}url = url + '&do=thread&id={$thread}';{/if}{literal}
		{/literal}{if $perpage}url = url + '&perPage={$perpage}';{/if}{literal}
		MakeXMLRequest(url, _initFacebookForm);
	}
	
	function initFacebookSidebar()
	{
		MakeXMLRequest('start.php?action=facebookpage&do=sidebar&sid=' + currentSID, _initFacebookSidebar);
	}

	registerLoadAction(initFacebookForm);
	registerLoadAction(initFacebookSidebar);
//-->
</script>
<style type="text/css">
<!--
.facebook_avatar{border-radius:32.5px 32.5px 32.5px 32.5px;}
-->
</style>
{/literal}