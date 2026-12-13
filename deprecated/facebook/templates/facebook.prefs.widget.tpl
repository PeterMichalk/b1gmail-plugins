<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>{lng p="prefs"}</title>
    
	<!-- meta -->
	<meta http-equiv="content-type" content="text/html; charset={$charset}" />
	
	<!-- links -->
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon" />
	<link href="{$tpldir}style/dialog.css" rel="stylesheet" type="text/css" />
	
	<!-- client scripts -->
	<script src="clientlang.php?sid={$sid}" type="text/javascript" language="javascript"></script>
	<script src="clientlib/overlay.js" type="text/javascript" language="javascript"></script>
	<script src="{$tpldir}js/common.js" type="text/javascript" language="javascript"></script>
	<script src="{$tpldir}js/loggedin.js" type="text/javascript" language="javascript"></script>
	<script src="{$tpldir}js/dialog.js" type="text/javascript" language="javascript"></script>
	<!--[if lt IE 7]>
	<script defer type="text/javascript" src="clientlib/pngfix.js"></script>
	<![endif]-->
</head>

<body>
		{if $BadConnect}
			<table border="0" width="100%">
				<tr>
					<td>{lng p="facebook_error"}</td>
				</tr>
			</table>
		{/if}
		<form action="{$widgetPrefsURL}" method="post">
			<input type="hidden" name="save" value="true" />

			{if $accountList}
				<fieldset>	
				<legend>{lng p="prefs"}</legend>
				<center>
				<select name="facebookid" id="facebookid">
				{foreach from=$accountList key=accountID item=account}
					<option value="{$accountID}"{if $accountID==$now} selected="selected"{/if}>{$account.name}</option>
				{/foreach}
				</select>
				</center>
				</fieldset>
			{else}
				<table border="0" width="100%">
				<tr>
					<td>{lng p="facebook_no_auth2"}</td>
				</tr>
				</table>
			{/if}
	
			<p align="right">
				<input type="button" onclick="parent.hideOverlay()" value="{lng p="cancel"}" />
				<input type="submit" value="{lng p="ok"}" />
			</p>
		</form>
	
</body>

</html>
