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

<fieldset>
	<legend>{lng p="facebook_name"}</legend>
	<table class="list">
		<tr>
			<th width="10%">{lng p="id"} 1</th>
			<th width="10%">{lng p="id"} 2</th>
			<th width="80%">{lng p="username"}</th>
		</tr>
	</table>

	{foreach from=$users item=user}
	{cycle name=class values="td1,td2" assign=class}
	<table class="list">
		<tr class="{$class}">
			<td width="10%"><center>{$user.id}</center></td>
			<td width="10%"><center>{$user.tid}</center></td>
			<td width="80%"><a href="users.php?do=edit&id={$user.id}&sid={$sid}">{$user.email}</a></td>
		</tr>
	</table>
	{/foreach}
</fieldset>