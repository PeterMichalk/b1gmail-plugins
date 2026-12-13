<fieldset>
	<legend>{lng p="eigenestartseiten_own"} {lng p="start"}</legend>
	
	<table>
		<tr>
			<td width="48"><img src="../plugins/templates/images/eigenestartseiten_logo.png" width="48" height="48" border="0" alt="" /></td>
			<td width="10">&nbsp;</td>
			<td><b>{lng p="eigenestartseiten_name"}</b><br>{lng p="eigenestartseiten_text"}</td>
		</tr>
	</table>
</fieldset>

<fieldset>
	<legend>{lng p="eigenestartseiten_own"} {lng p="start"}</legend>

	<table class="list">
		<tr>
			<th width="20">&nbsp;</th>
			<th width="30">{lng p="value"}</th>
			<th width="300">{lng p="title"}</th>
			<th width="80">{lng p="language"}</th>
			<th width="120">{lng p="type"}</th>
			<th width="80">&nbsp;</th>
		</tr>

		{foreach from=$eigenestartseiten item=eigenestartseite}
		{cycle name=class values="td1,td2" assign=class}
			<tr class="{$class}">
				<td><center><img src="./templates/images/ok.png" border="0" alt="{lng p="ok"}" width="16" height="16" /></center></td>
				<td align="center"><center>{$eigenestartseite.id}</center></td>
				<td align="center">{$eigenestartseite.title}</td>
				<td align="center">{$eigenestartseite.lang}</td>
				<td><center>{if $eigenestartseite.typ==0}{lng p="nli"}{/if}
					{if $eigenestartseite.typ==1}{lng p="li"}{/if}</td>
				<td><center>
					<a href="plugin.page.php?plugin=eigenestartseiten&action=page2&id={$eigenestartseite.id}&sid={$sid}"><img src="./templates/images/edit.png" border="0" alt="{lng p="edit"}" width="16" height="16" /></a>
					<a href="plugin.page.php?plugin=eigenestartseiten&action=page1&do=delete&id={$eigenestartseite.id}&sid={$sid}" onclick="return confirm('{lng p="realdel"}');"><img src="./templates/images/delete.png" border="0" alt="{lng p="delete"}" width="16" height="16" /></a>
				</center></td>
			</tr>
		{/foreach}
		
	</table>
</fieldset>