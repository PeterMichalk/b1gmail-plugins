<fieldset>
	<legend>{lng p="twitter_name"}</legend>
	<table>
		<tr>
			<td width="48"><img src="../plugins/templates/images/twitter_logo_48.png" width="48" height="48" border="0" alt="" /></td>
			<td width="10">&nbsp;</td>
			<td><b>{lng p="twitter_name"}</b><br />{lng p="twitter_text"}</td>
		</tr>
	</table>
</fieldset>

<fieldset>
	<legend>{lng p="twitter_name"}</legend>

	<form action="plugin.page.php?plugin=Twitter&action=page1&do=save&sid={$sid}" method="post" onsubmit="editor.submit();spin(this);">

		<table width="100%">
		<tr>
			<td class="td1" width="300">Consumer key:</td>
			<td class="td2"><input type="text" value="{$key}" name="key" style="width: 85%;"/></td>
		</tr>
		<tr>
			<td class="td1" width="300">Consumer secret:</td>
			<td class="td2"><input type="text" value="{$secret}" name="secret" style="width: 85%;"/></td>
		</tr>
		<tr>
			<td class="td1" width="300">Register Twitter App:</td>
			<td class="td2"><a href="http://dev.twitter.com/" target="_blank">http://dev.twitter.com/</a></td>
		</tr>
		<tr>
			<td class="td1" width="300">{lng p="default"} {lng p="twitter"} {lng p="count"}:</td>
			<td class="td2"><select name="perpage" id="perpage">{section start=1 step=1 loop=21 name=num}<option value="{$smarty.section.num.index}"{if $perpage==$smarty.section.num.index} selected="selected"{/if}>{$smarty.section.num.index}</option>{/section}</select></td>
		</tr>
		</table>
		<p align="right">
			<input class="button" type="submit" value=" {lng p="save"} "/>
		</p>	
	</form>
</fieldset>

<fieldset>
	<legend>{lng p="twitter"}-{lng p="twitter_fanpage"}</legend>

	<form action="plugin.page.php?plugin=Twitter&action=page1&do=usersave&sid={$sid}" method="post" onsubmit="editor.submit();spin(this);">

		<table width="100%">
		<tr>
			<td class="td1" width="300">{lng p="user"}:</td>
			<td class="td2"><input type="text" value="{$user}" name="user" style="width: 85%;"/></td>
		</tr>
		<tr>
			<td class="td1" width="300">{lng p="twitter_follower"}:</td>
			<td class="td2"><input type="text" value="{$fans}" name="fans" style="width: 85%;" disabled="disabled"/></td>
		</tr>
		</table>
		<p align="right">
			<input class="button" type="submit" value=" {lng p="save"} "/>
		</p>	
	</form>
</fieldset>