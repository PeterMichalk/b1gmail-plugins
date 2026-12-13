<div id="contentHeader">
	<div class="left">
		<img width="16" height="16" border="0" align="absmiddle" alt="" src="./plugins/templates/images/twitter_logo_16.png"> {lng p="twitter_prefs"}
	</div>
</div>

<div class="scrollContainer withBottomBar"><div class="pad">
<table class="listTable">
<tr>
	<th class="listTableHead">{lng p="userpicture"}</th>
	<th class="listTableHead">{lng p="username"}</th>
	<th class="listTableHead">{lng p="name"}</th>
	<th class="listTableHead">{lng p="count"}</th>
	<th class="listTableHead" width="55">&nbsp;</th>
</tr>

{if $accountList}
	<tbody class="listTBody">
	{foreach from=$accountList key=accountID item=account}
	{cycle values="listTableTD,listTableTD2" assign="class"}
	<tr>
		<td class="{$class}"><center><img src="{$account.image}" width="42" height="42" class="twitter_avatar"></center></td>
		<td class="{$class}"><center>{text value=$account.s_name cut=50}</center></td>
		<td class="{$class}"><center>{text value=$account.name cut=50}</center></td>
		<td class="{$class}"><center>
		<form method="post" action="prefs.php?action=twitter_prefs&do=page&id={$accountID}&sid={$sid}">
		<select name="perpage" id="perpage">{section start=1 step=1 loop=21 name=num}<option value="{$smarty.section.num.index}"{if $account.perpage==$smarty.section.num.index} selected="selected"{/if}>{$smarty.section.num.index}</option>{/section}
		</select>
		<input type="submit" value="{lng p="ok"}" /></form></center></td>
		<td class="{$class}" nowrap="nowrap"><center>
			<a onclick="return confirm('{lng p="realdel"}');" href="prefs.php?action=twitter_prefs&do=delete&id={$accountID}&sid={$sid}"><img src="{$tpldir}images/li/ico_delete.png" width="16" height="16" border="0" alt="{lng p="delete"}" align="absmiddle" /></a></center>
		</td>
	</tr>
	{/foreach}
	</tbody>
{/if}
</table>
	</div>
</div>

<div id="contentFooter">
	<div class="right">
		<button onclick="document.location.href='prefs.php?action=twitter_prefs&do=login&sid={$sid}';" type="button">
			<img width="16" height="16" border="0" align="absmiddle" alt="" src="./templates/modern/images/li/ico_add.png">
			{lng p="add"}
		</button>
	</div>
</div>

{literal}
<style type="text/css">
<!--
.twitter_avatar{border-radius:32.5px 32.5px 32.5px 32.5px;}
-->
</style>
{/literal}