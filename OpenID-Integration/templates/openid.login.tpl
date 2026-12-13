<table class="nliTable">
	<tr>
		<td class="nliIconTD"><img src="./plugins/templates/images/openid.logo32.png" border="0" alt="" /></td>
		<td class="nliTD">
			<h3>{lng p="openid"} {lng p="login"}</h3>
			{lng p="openid_text"}<br/><br/>

			<form action="index.php?action=openid" method="post" id="loginForm">
			<input type="hidden" name="openid_action" value="login"/>
			<table>
				<tr>
					<td class="formCaption"><label for="openid_url">{lng p="openid"}:</label></td>
					<td class="formField"><input type="text" name="openid_url" id="openid_url" size="45"/></td>
				</tr>
				<tr>
					<td class="formCaption">&nbsp;</td>
					<td class="formField"><center><input type="submit" value=" &nbsp; {lng p="login"} &nbsp; "/></center></td>
				</tr>
			</table>
			</form>
			<br />
		</td>
	</tr>
</table>