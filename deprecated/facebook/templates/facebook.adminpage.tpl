<fieldset>
	<legend>{lng p="facebook_name"}</legend>
	<table>
		<tr>
			<td width="48"><img src="../plugins/templates/images/facebook_logo_48.png" width="48" height="48" border="0" alt="" /></td>
			<td width="10">&nbsp;</td>
			<td><b>{lng p="facebook_name"}</b><br />{lng p="facebook_text"}</td>
		</tr>
	</table>
</fieldset>

{if !$facebooksdk}
<fieldset>
	<legend>Error</legend>
	<table>
		<tr>
			<td><b>Facebook SDK wurde nicht hochgeladen. Bitte Installationsanleitung prüfen.</td>
		</tr>
	</table>
</fieldset>
{/if}

<fieldset>
	<legend>{lng p="facebook_name"}</legend>

	<form action="plugin.page.php?plugin=facebookplugin&action=page1&do=save&sid={$sid}" method="post" onsubmit="editor.submit();spin(this);">

		<table width="100%">
		<tr>
			<td class="td1" width="300">API key:</td>
			<td class="td2"><input type="text" value="{$key}" name="key" style="width: 85%;"/></td>
		</tr>
		<tr>
			<td class="td1" width="300">APP Secret Code:</td>
			<td class="td2"><input type="text" value="{$secret}" name="secret" style="width: 85%;"/></td>
		</tr>
		<tr>
			<td class="td1" width="300">Register App:</td>
			<td class="td2"><a href="http://www.facebook.com/developers/" target="_blank">http://www.facebook.com/developers/</a></td>
		</tr>
		<tr>
			<td class="td1" width="300">{lng p="default"} {lng p="facebook"} {lng p="count"}:</td>
			<td class="td2"><select name="perpage" id="perpage">{section start=1 step=1 loop=21 name=num}<option value="{$smarty.section.num.index}"{if $perpage==$smarty.section.num.index} selected="selected"{/if}>{$smarty.section.num.index}</option>{/section}</select></td>
		</tr>
		</table>
		<p align="right">
			<input class="button" type="submit" value=" {lng p="save"} "/>
		</p>	
	</form>
</fieldset>

<fieldset>
	<legend>{lng p="facebook_name"}-{lng p="facebook_fanpage"}</legend>

	<form action="plugin.page.php?plugin=facebookplugin&action=page1&do=usersave&sid={$sid}" method="post" onsubmit="editor.submit();spin(this);">

		<table width="100%">
		<tr>
			<td class="td1" width="300">{lng p="user"}:</td>
			<td class="td2"><input type="text" value="{$user}" name="user" style="width: 85%;"/></td>
		</tr>
		<tr>
			<td class="td1" width="300">{lng p="facebook_likes"}:</td>
			<td class="td2"><input type="text" value="{$fans}" name="fans" style="width: 85%;" disabled="disabled"/></td>
		</tr>
		</table>
		<p align="right">
			<input class="button" type="submit" value=" {lng p="save"} "/>
		</p>	
	</form>
</fieldset>