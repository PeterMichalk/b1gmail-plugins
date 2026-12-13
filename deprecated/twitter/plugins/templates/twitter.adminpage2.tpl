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


<form action="plugin.page.php?plugin=Twitter&action=page2&sid={$sid}" method="post" onsubmit="spin(this)" name="f1">
<input type="hidden" name="sortBy" id="sortBy" value="{$sortBy}" />
<input type="hidden" name="sortOrder" id="sortOrder" value="{$sortOrder}" />
<fieldset>
	<legend>{lng p="twitter_name"}</legend>
	<table class="list">
		<tr>
			<th width="10%"><a href="javascript:updateSort('user.id');">{lng p="id"} 1 {if $sortBy=='user.id'}<img src="{$tpldir}images/sort_{$sortOrder}.png" border="0" alt="" width="7" height="6" align="absmiddle" />{/if}</a></th>
			<th width="10%"><a href="javascript:updateSort('twitter.id');">{lng p="id"} 2 {if $sortBy=='twitter.id'}<img src="{$tpldir}images/sort_{$sortOrder}.png" border="0" alt="" width="7" height="6" align="absmiddle" />{/if}</a></th>
			<th width="80%"><a href="javascript:updateSort('user.email');">{lng p="username"} {if $sortBy=='user.email'}<img src="{$tpldir}images/sort_{$sortOrder}.png" border="0" alt="" width="7" height="6" align="absmiddle" />{/if}</a></th>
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
</form>