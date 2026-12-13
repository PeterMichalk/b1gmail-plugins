{hook id="facebook.widget.tpl:head"}

<div class="innerWidget">
	{if $BadConnect}
		<table border="0" width="100%">
		<tr>
			<td width="60"><img src="./plugins/templates/images/facebook_logo_48.png" width="48" height="48" border="0" alt="" /></td>
			<td><a href="prefs.php?action=facebookplugin_prefs&sid={$sid}">{lng p="facebook_error"}</a></td>
		</tr>
		</table>
	{else}
		<div id="facebookLoad" style="display:;">
			<table width="100%">
			<tr>
				<td align="center"><br /><img src="{$tpldir}images/load_32.gif" border="0" alt="" /><br /><br /></td>
			</tr>
			</table>
		</div>
		<div id="facebookContent" style="display:none;"></div>
	{/if}
</div>

{hook id="facebook.widget.tpl:foot"}

{if !$BadConnect}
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

	function loadFacebookForm(strdo)
	{
		EBID('facebookContent').style.display = 'none';
		EBID('facebookLoad').style.display = '';

		var url = "start.php?action=facebookwidget&do=" + strdo;
		{/literal}{if $facebook_isorganizer}url = url + '&organizer={$facebook_isorganizer}';{/if}{literal}
		MakeXMLRequest(url + '&sid=' + currentSID, _initFacebookForm);
	}

	function initFacebookForm()
	{
		var url = "start.php?action=facebookwidget";
		{/literal}{if $facebook_isorganizer}url = url + '&organizer={$facebook_isorganizer}';{/if}{literal}
		MakeXMLRequest(url + '&sid=' + currentSID, _initFacebookForm);
	}

	registerLoadAction(initFacebookForm);
//-->
</script>
<style type="text/css">
<!--
.facebook_avatar{border-radius:32.5px 32.5px 32.5px 32.5px;}
-->
</style>
{/literal}
{/if}