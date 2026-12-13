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

<form action="plugin.page.php?plugin=eigenestartseiten&action=page3&do=save&sid={$sid}" method="post" onsubmit="spin(this)">

	<fieldset>
		<legend>{lng p="prefs"}</legend>

		<table>
			<tr>
				<td class="td1" width="300">Eingeloggt</td>
				<td class="td2"><input name="change_li" {if $eigenestartseiten.eigenestartseiten_li==1}checked="checked"{/if} type="checkbox" /></td>
			</tr>
			<tr>
				<td class="td1" width="300">Nicht Eingeloggt</td>
				<td class="td2"><input name="change_nli" {if $eigenestartseiten.eigenestartseiten_nli==1}checked="checked"{/if} type="checkbox" /></td>
			</tr>
			<tr>
				<td class="td1" width="150">{lng p="icon"}:</td>
				<td class="td2"><select name="icon">
					{foreach from=$array_icon item=icon}
						<option value="{$icon.small_name}"{if $eigenestartseiten.eigenestartseiten_icon==$icon.small_name} selected="selected"{/if}>{text value=$icon.full_name}</option>
					{/foreach}
					</select>
				</td>
			</tr>
			<tr>
				<td class="td1" width="150">{lng p="icon_modern"}:</td>
				<td class="td2"><select name="icon_modern">
					{foreach from=$array_icon item=icon}
						<option value="{$icon.small_name}"{if $eigenestartseiten.eigenestartseiten_icon_modern==$icon.small_name} selected="selected"{/if}>{text value=$icon.full_name}</option>
					{/foreach}
					</select>
				</td>
			</tr>
			<tr>
				<td class="td1" width="150">{lng p="icon_modern_active"}:</td>
				<td class="td2"><select name="icon_modern_active">
					{foreach from=$array_icon item=icon}
						<option value="{$icon.small_name}"{if $eigenestartseiten.eigenestartseiten_icon_modern_active==$icon.small_name} selected="selected"{/if}>{text value=$icon.full_name}</option>
					{/foreach}
					</select>
				</td>
			</tr>
		</table>

		<p align="right">
			<input type="submit" value=" {lng p="save"} " class="button" />
		</p>
	</fieldset>
</form>