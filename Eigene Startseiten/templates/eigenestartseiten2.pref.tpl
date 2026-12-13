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
	<legend>{lng p="eigenestartseiten_own"} {lng p="start"} {if $id==false}{lng p="add"}{else}{lng p="change"}{/if}</legend>
	
	{if $id==true}
		<form action="plugin.page.php?plugin=eigenestartseiten&action=page2&do=update&sid={$sid}&id={$eigenestartseiten.id}" method="post" onsubmit="editor.submit();spin(this);">
	{/if}
	{if $id==false}
		<form action="plugin.page.php?plugin=eigenestartseiten&action=page2&do=save&sid={$sid}" method="post" onsubmit="editor.submit();spin(this);">
	{/if}

		<table width="100%">
		<tr>
			<td class="td1" width="300">{lng p="title"}:</td>
			<td class="td2"><input type="text" style="width:85%;" name="title" value="{$eigenestartseiten.title}" /></td>
		</tr>
		<tr>
			<td class="td1">{lng p="language"}:</td>
			<td class="td2"><select style="width: 180px;" name="lang">
				<option value=":all:"{if $eigenestartseiten.lang==':all:'} selected="selected"{/if}>{lng p="all"}</option>
				<optgroup label="{lng p="languages"}">
					{foreach from=$languages item=lang key=langID}
					<option value="{$langID}"{if $eigenestartseiten.lang==$langID} selected="selected"{/if}>{text value=$lang.title}</option>
					{/foreach}
				</optgroup>
				</select></td>
		</tr>
		<tr>
			<td class="td1">{lng p="type"}:</td>
			<td class="td2"><select style="width: 180px;" name="typ">
				<option value="0" {if $eigeneseite.typ==0} selected="selected"{/if}>{lng p="nli"}</option>
				<option value="1" {if $eigeneseite.typ==1} selected="selected"{/if}>{lng p="li"}</option>
				</select>
			</td>
		</tr>
		<tr>
			<td colspan="2" style="border: 1px solid #DDDDDD;background-color:#FFFFFF;">
				<textarea name="text" id="text" class="plainTextArea" style="width:100%;height:220px;">{$eigenestartseiten.seite}</textarea>
				<script language="javascript" src="../clientlib/wysiwyg.js"></script>
				<script language="javascript">
					<!--
					var editor = new htmlEditor('text', '{$usertpldir}/images/editor/');
					editor.init();
					registerLoadAction('editor.start()');
				//-->
				</script>
			</td>
		</tr>
		<tr>
			<td class="td1" width="300">{lng p="eigenestartseiten_smarty"}?</td>
			<td class="td2"><input name="smartyparsen" {if $eigenestartseiten.smarty==1}checked="checked"{/if} type="checkbox" /></td>
		</tr>
		</table>
		
		<p align="right">
			<input type="submit" value=" {lng p="save"} " class="button" />
		</p>	
	</form>
</fieldset>