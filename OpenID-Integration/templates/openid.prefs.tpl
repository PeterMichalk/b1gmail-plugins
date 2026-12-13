<div id="contentHeader">
	<div class="left">
		<img width="16" height="16" border="0" align="absmiddle" alt="" src="./plugins/templates/images/openid.logo16.png"> {lng p="openid_prefs"}
	</div>
</div>

<div class="scrollContainer"><div class="pad">

<form name="f1" method="post" action="prefs.php?action=openid_prefs&amp;do=save&amp;sid={$sid}">
	<table class="listTable">
		<tr>
			<th class="listTableHead" colspan="2">{lng p="openid_prefs"}</th>
		</tr>
		<tr>
			<td class="listTableLeftDesc"><img width="16" height="16" border="0" alt="" src="./plugins/templates/images/openid.logo16.png"></td>
			<td class="listTableRightDesc">{lng p="openid_prefs"}</td>
		</tr>		
		<tr>
			<td class="listTableLeft"><label for="openid_url">{lng p="openid_ident"}:</label></td>
			<td class="listTableRight">
				<input type="text" name="openid_url" id="openid_url" value="{text value=$openid_url allowEmpty=true}" size="50" />
			</td>
		</tr>
		<tr>
			<td class="listTableLeft">&nbsp;</td>
			<td class="listTableRight">
				<input type="submit" value="{lng p="ok"}" />
				<input type="reset" value="{lng p="reset"}" />
			</td>
		</tr>
	</table>
</form>

</div></div>