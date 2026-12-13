<?php 
/*
 * Plugin and Widget Facebook
 */
 // link automatisch anzeigen
define("PLUGIN_FACEBOOK_LINK_LI", 	true);
define("PLUGIN_FACEBOOK_LINK_NLI", 	true);
define("PLUGIN_FACEBOOK_TAB",	 	'facebook');
//define("PLUGIN_FACEBOOK_TAB",	 	'socialmedia');
class facebookplugin extends BMPlugin 
{
	private $_handle	= false;

	/*
	* Eigenschaften des Plugins
	*/
	function facebookplugin()
	{
		$this->name					= 'Facebook-Integration';
		$this->version				= '1.1.0';
		$this->designedfor			= '7.3.0';
		$this->type					= BMPLUGIN_WIDGET;

		$this->author				= 'dotaachen';
		$this->mail					= 'b1g@dotaachen.net';
		$this->web 					= 'http://b1g.dotaachen.net';		

		$this->update_url			= 'http://my.b1gmail.com/update_service/';
		$this->website				= 'http://my.b1gmail.com/details/131/';

		$this->admin_pages			= true;
		$this->admin_page_title		= 'Facebook-Integration';
		$this->admin_page_icon		= "facebook_logo_12.png";

		$this->widgetTitle			= 'Facebook';
		$this->widgetTemplate		= 'facebook.widget.tpl';
		$this->widgetIcon			= 'facebook_logo_12.png';

		$this->widgetPrefs 			= true;
		$this->widgetPrefsWidth		= 300;
		$this->widgetPrefsHeight	= 100;

		$this->RegisterGroupOption('facebookplugin', FIELD_CHECKBOX, 'Facebook?');
	}

	/*
	* Link und Tabs im Adminbereich 
	*/
	function AdminHandler()
	{
		global $tpl, $lang_admin;

		// Plugin aufruf ohne Action
		if(!isset($_REQUEST['action']))
			$_REQUEST['action'] = 'page1';

		// Tabs im Adminbereich
		$tabs = array(
			0 => array(
				'title'		=> $lang_admin['common'],
				'link'		=> $this->_adminLink() . '&action=page1&',
				'active'	=> $_REQUEST['action'] == 'page1',
				'icon'		=> '../plugins/templates/images/facebook_logo_32.png'
			),
			1 => array(
				'title'		=> $lang_admin['users'],
				'link'		=> $this->_adminLink() . '&action=page2&',
				'active'	=> $_REQUEST['action'] == 'page2',
				'icon'		=> './templates/images/ico_users.png'
			),
		);
		$tpl->assign('tabs', $tabs);

		// Plugin aufruf mit Action 
		if($_REQUEST['action'] == 'page1') {
			$tpl->assign('page', $this->_templatePath('facebook.adminpage.tpl'));
			$this->_Page1();
		} else if($_REQUEST['action'] == 'page2') {
			$tpl->assign('page', $this->_templatePath('facebook.adminpage2.tpl'));
			$this->_Page2();
		}
	}

	/*
	*  Sprach variablen
	*/
	function OnReadLang(&$lang_user, &$lang_client, &$lang_custom, &$lang_admin, $lang)
	{
		$lang_admin['facebook_name']						= "Facebook-Integration";
		$lang_admin['facebook_text']						= "Sie benutzen Facebook und wollten es auch schon immer im Blick haben, wenn Sie ihre E-Mails abrufen?";
		$lang_admin['default']								= $lang_user['default'];

		$lang_user['facebook']	= $lang_admin['facebook']	= "Facebook";
		$lang_user['facebookplugin_prefs']					= 'Facebook';

		$lang_user['facebook_user']							= $lang_admin['user'];
		if(strpos($lang, 'deutsch') !== false) {
			$lang_user['prefs_d_facebookplugin_prefs']		= 'Facebook ist ein soziales Netzwerk. Wenn Sie einen Account besitzen, k&ouml;nnen Sie diesen hier eintragen.';
			$lang_user['facebook_badlogin']					= "Die angegebene Facebook-Identit&auml;t stimmt nicht mit dem in unseren Unterlagen hinterlegten Facebook-Identit&auml;ten &uuml;berein. Bitte versuchen Sie es erneut.";
			$lang_user['facebook_no_auth']					= 'Um diesen Service nutzen zu k&ouml;nnen m&uuml;ssen Sie hier klicken und Ihre Facebook Daten eintragen.';
			$lang_user['facebook_no_auth2']					= 'Um diesen Service nutzen zu k&ouml;nnen m&uuml;ssen Sie Ihre Facebook Daten eintragen.';
			$lang_user['facebook_otheruser']				= 'Benutzer wechseln?';
			$lang_user['facebook_ago']						= 'vor ungef&auml;hr';
			$lang_user['facebook_friends']					= 'Freunde';
			$lang_user['facebook_wall']						= 'Pinnwand';
			$lang_user['facebook_news']						= 'Neuigkeiten';
			$lang_user['facebook_whathappens']				= 'Was machst du gerade?';
			$lang_user['facebook_link']						= 'Link';
			$lang_admin['facebook_fanpage']					= 'Fanpage';
			$lang_admin['facebook_likes']					= 'Likes';
		} else {
			$lang_user['prefs_d_facebookplugin_prefs']		= 'Facebook is a social network. If you have an account, you may add it here.';
			$lang_user['facebook_badlogin']					= "Die angegebene Facebook-Identit&auml;t stimmt nicht mit dem in unseren Unterlagen hinterlegten Facebook-Identit&auml;ten &uuml;berein. Bitte versuchen Sie es erneut.";
			$lang_user['facebook_no_auth']					= 'To use this service you must click here and enter your Facebook data.';
			$lang_user['facebook_no_auth2']					= 'To use this service you must enter your Facebook data.';
			$lang_user['facebook_otheruser']				= 'change User?';
			$lang_user['facebook_ago']						= 'ago';
			$lang_user['facebook_friends']					= 'Friends';
			$lang_user['facebook_wall']						= 'Wall';
			$lang_user['facebook_news']						= 'News';
			$lang_user['facebook_whathappens']				= 'Was machst du gerade?';
			$lang_user['facebook_link']						= 'Link';
			$lang_admin['facebook_fanpage']					= 'Fanpage';
			$lang_admin['facebook_likes']					= 'Likes';
		}
	}

	/*
	 * installation routine
	 */	
	function Install()
	{
		global $db;
		$db->Query('CREATE TABLE IF NOT EXISTS `{pre}mod_facebook` (
			`id` int(11) NOT NULL auto_increment,
			`userid` int(1) NOT NULL,
			`uid` varchar(255) NOT NULL,
			`session` text NOT NULL,
			`perpage` int(2) NOT NULL,
			PRIMARY KEY (`id`)) ENGINE=MyISAM AUTO_INCREMENT=1 ;');

		if(!$this->_getPref("perpage"))
			$this->_setPref("perpage", 	20);

		PutLog('Plugin "'. $this->name .' - '. $this->version .'" wurde erfolgreich installiert.', PRIO_PLUGIN, __FILE__, __LINE__);
		return(true);
	}

	/*
	 * uninstallation routine
	 */
	function Uninstall()
	{
		global $db;
		$db->Query('DROP TABLE {pre}mod_facebook');
		PutLog('Plugin "'. $this->name .' - '. $this->version .'" wurde erfolgreich deinstalliert.', PRIO_PLUGIN, __FILE__, __LINE__);
		return(true);
	}

	function _Page1()
	{
		global $tpl, $db;

		// save
		if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'save')
		{
			$this->_setPref("appid", 			$_REQUEST['key']);
			$this->_setPref("secret",			$_REQUEST['secret']);
			$this->_setPref("perpage",			$_REQUEST['perpage']);
		}

		if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'usersave')
		{
			$tmp;
	
			if($_REQUEST['user'] != '')
			{
				$tmp 				= array();
				$tmp['lastfetch']	= 0;
				$tmp['fans']		= 0;
				$tmp['name']		= $_REQUEST['user'];
			} else {
				$tmp 				= false;
			}	

			$this->_setPref("fanpage", 				serialize($tmp));
			$this->setFanPage();
		}

		$facebook	 = $this->getFanPage();
		if($facebook == false)
		{
			$tpl->assign('user', 		'');
			$tpl->assign('fans', 		0);
		} else {
			$tpl->assign('user', 		$facebook['name']);
			$tpl->assign('fans', 		$facebook['fans']);
		}

		$tpl->assign('key', 		$this->_getPref("appid"));
		$tpl->assign('secret',		$this->_getPref("secret"));
		$tpl->assign('perpage',		$this->_getPref("perpage"));
		$tpl->assign('facebooksdk', class_exists('Facebook'));
	}

	function _Page2()
	{
		global $tpl, $db;

		$users = array();
		$res	 = $db->Query('SELECT facebook.id AS tid, user.* FROM {pre}mod_facebook AS facebook INNER JOIN {pre}users AS user On user.id = facebook.userid Order by user.id');
		while($row = $res->FetchArray())
		{
			$users[] 		= $row;
		}
		$res->Free();

		$tpl->assign('users',	$users);
	}
	
	
	function getUserPages($loggedin)
	{
		global $lang_user, $groupRow, $db, $thisUser;

		if($loggedin && PLUGIN_FACEBOOK_LINK_LI){
			if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
				return(array());
				
			$res = $db->Query('SELECT id FROM {pre}mod_facebook WHERE userid=?',
				$thisUser->_id);
			if($res->RowCount() == 0){
				$res->Free();
				return(array());
			}
			$res->Free();

			return(array('facebook' => array(
				'text'		=> $lang_user['facebook'],
				'link'		=> 'start.php?action=facebook&sid=',
				'iconDir'	=> './plugins/templates/images/',
				'icon'		=> 'facebook_logo_16', 
				'order'     => 550
			)));
		}else if(!$loggedin && PLUGIN_FACEBOOK_LINK_NLI){
			return(array('facebook' => array(
				'text'		=> $lang_user['facebook'],
				'link'		=> 'index.php?action=facebook'
			)));
		}else{
			return(array());
		}
	}

	/*
	 * isWidgetSuitable
	 */
	function isWidgetSuitable($for)
	{
		global $groupRow;

		if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
			return(false);

		return(true);
	}

	/*
	 * getNewMenu
	 */
	function getNewMenu()
	{
		global $lang_user, $groupRow;
		if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
			return array();
	
		$newMenu[] = array(
			'icon'		=> '../../../../plugins/templates/images/facebook_logo_16',
			'link'		=> 'start.php?action=facebook&sid=',
			'text'		=> $lang_user['facebook'],
			'order'		=> 930
		);

		return($newMenu);
	}

	/*
	 * Prefs anzeigen
	 */
	function UserPrefsPageHandler($action)
	{
		global $tpl, $thisUser, $bm_prefs, $db, $groupRow;

		if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
			return(false);

		if($action == "facebookplugin_prefs")
		{
			$this->_Connect();

			if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'login')
			{
				$this->_handle->setState();
				$user 	= $this->_handle->getUser();

				if(!$user) {
					$loginUrl = $this->_handle->getLoginUrl(array('scope' => 'read_stream,publish_stream,status_update,offline_access,email'));
					header("Location: ".$loginUrl);
					exit();
				} else {
					$me 	= $this->_handle->getMe();

					$res 	= $db->Query('SELECT id FROM {pre}mod_facebook WHERE uid=?',
						$me['id']);

					if($res->RowCount() == 0)
					{
		
						$res->Free();
						$res = $db->Query('INSERT INTO {pre}mod_facebook(userid, uid, session, perpage) VALUES(?,?,?,?)', 
							(int) $thisUser->_id,
							$me['id'],
							$this->_handle->getAccessToken(),
							(int) $this->_getPref("perpage"));
						$thisUser->setPref('facebookid', $db->InsertId());

					} else {
						$db->Query('UPDATE {pre}mod_facebook SET session=? WHERE uid=? AND userid=?',
							$this->_handle->getAccessToken(),
							(int) $me['id'],
							(int) $thisUser->_id);
					}
					$res->Free();
				}
			} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'delete') {
				$db->Query('Delete FROM {pre}mod_facebook Where id=? AND userid=?', 
					(int) $_REQUEST['id'],
					(int) $thisUser->_id);
				if($thisUser->getPref('facebookid') == $_REQUEST['id'])
				{
					$thisUser->setPref('facebookid', -1);
				}
			} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'page') {
				$db->Query('UPDATE {pre}mod_facebook SET perpage=? WHERE id=? AND userid=?',
					(int) $_REQUEST['perpage'],
					(int) $_REQUEST['id'],
					(int) $thisUser->_id);
			}
			$tpl->assign('accountList', $this->_GetAccounts());
			$tpl->assign('pageContent', $this->_templatePath('facebook.prefs.plugin.tpl'));
			$tpl->display('li/index.tpl');
			return(true);
		} else {
			return(false);
		}
	}

	/*
	 * Filehandler - start und prefs
	 */
	function FileHandler($file, $action)
	{
		global $prefsItems, $prefsImages, $prefsIcons, $tpl, $lang_user, $bm_prefs, $db, $thisUser, $groupRow;

		// wenn prefs.php dann plugin eintragen
		if($file == "prefs.php")
		{
			if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
				return;
	
			$prefsItems['facebookplugin_prefs']	= true;
			$prefsImages['facebookplugin_prefs']	= './plugins/templates/images/facebook_logo_48.png';
			$prefsIcons['facebookplugin_prefs']	= './plugins/templates/images/facebook_logo_16.png';
		}
		if($file == "index.php" && $action == "facebook")
		{
			if(!isset($_REQUEST['do'])) {
				$tpl->assign('pageTitle', $lang_user['facebook']." ".$lang_user['login']);
				$tpl->assign('languageList', GetAvailableLanguages());
				$tpl->assign('page', $this->_templatePath('facebook.login.tpl'));
				$tpl->display('nli/index.tpl');
				exit();
			} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == "flogin") {
				$this->_Connect();
				$this->_handle->setState();

				$user 	= $this->_handle->getUser();

				if(!$user) {
					$loginUrl = $this->_handle->getLoginUrl();
					header("Location: ".$loginUrl);
					exit();
				} else {
					//$me 	= $this->_handle->getMe();

					$res 	= $db->Query('SELECT userid FROM {pre}mod_facebook WHERE `uid`=?', 
						$user);

					if($res->RowCount() == 0)
					{
						$res->Free();
						$this->_BadLogin();
					}
					$facebook_userid = $res->FetchArray();
					$res->Free();

					$res = $db->Query('SELECT email, passwort FROM {pre}users Where id=? Limit 1', 
						(int) $facebook_userid['userid']);
					$facebook_user = $res->FetchArray();
					$res->Free();
					
					$userID = $facebook_userid['userid'];
					$email 	= $facebook_user['email'];

					list($result, $param) = BMUser::Login($facebook_user['email'], $facebook_user['passwort'], true, true, "", true);
					// login ok?
					if($result == USER_OK)
					{
						// stats
						Add2Stat('login');
						PutLog('Facebook Login OK as <'.$email.'> ID ('.$userID.')', PRIO_PLUGIN, __FILE__, __LINE__);
						// delete cookies
						setcookie('bm_savedUser', 		'', 			time() - TIME_ONE_HOUR);
						setcookie('bm_savedPassword', 	'', 			time() - TIME_ONE_HOUR);
						setcookie('bm_savedLanguage', 	'', 			time() - TIME_ONE_HOUR);
						setcookie('bm_savedSSL', 		'', 			time() - TIME_ONE_HOUR);
						// register language
						$_SESSION['bm_sessionLanguage'] = $bm_prefs['language'];
	
						header('Location: start.php?sid=' . $param);
						exit();
					} else {
						// sms validation input?
						if($result == USER_LOCKED && $requiresValidation)
						{
							$tpl->assign('email',		$email);
							$tpl->assign('password',	strlen($password) == 32 ? $password : md5($password));
							$tpl->assign('savelogin',	isset($_POST['savelogin']));
							$tpl->assign('language',	$language);
							$tpl->assign('page',		'nli/login.smsvalidation.tpl');
						} else {
							// tell user what happened
							switch($result)
							{
							case USER_BAD_PASSWORD:
								$tpl->assign('msg',	sprintf($lang_user['badlogin'], $param));
								break;
							case USER_DOES_NOT_EXIST:
								$tpl->assign('msg', $lang_user['baduser']);
								break;
							case USER_LOCKED:
								$tpl->assign('msg', $lang_user['userlocked']);
								break;
							case USER_LOGIN_BLOCK:
								$tpl->assign('msg', sprintf($lang_user['loginblocked'], FormatDate($param)));
								break;
							}
							$tpl->assign('page',	'nli/loginresult.tpl');
						}
						$tpl->assign('languageList', GetAvailableLanguages());
						$tpl->display('nli/index.tpl');
						exit();
					}
				}
			}
		}
		if($file == "start.php" && $action == "facebook")
		{
			if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
				return;

			if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'change') {
				$thisUser->setPref('facebookid', $_REQUEST['facebookid']);
			} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'facebook_update') {
				if(strlen($_REQUEST['facebook_text']) > 0) {
					$fid 	= $thisUser->getPref('facebookid');
					$this->_Connect();
					$this->_GetAccount($fid);
					$this->_SendMsg($_REQUEST['facebook_text']);
				}
			} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'facebook_thread_update') {
				if(strlen($_REQUEST['facebook_threadtext']) > 0) {
					$fid 	= $thisUser->getPref('facebookid');
					$this->_Connect();
					$this->_GetAccount($fid);
					$this->_SendThreadMsg($_REQUEST['facebook_id_post'], $_REQUEST['facebook_threadtext']);
				}
			}

			if(isset($_REQUEST['do'])){
				if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'pinnwand'){
					$pagedo 		= "pinnwand";
				} else {
					$pagedo 		= false;
				}
			} else {
				$pagedo 		= false;
			}
			
			if(isset($_REQUEST['thread'])){
					$thread 		= $_REQUEST['thread'];
			} else {
				$thread 		= false;
			}

			$perPage	= isset($_REQUEST['perPage']) ? (int)$_REQUEST['perPage'] : false;

			$tpl->assign('thread', 			$thread);
			$tpl->assign('pagedo', 			$pagedo);
			$tpl->assign('perpage', 		$perPage);
			$tpl->assign('pageTitle', 		$lang_user['facebook']);
			$tpl->assign('activeTab', 		PLUGIN_FACEBOOK_TAB);
			$tpl->assign('pageToolbarFile',	'');
			$tpl->assign('pageMenuFile', 	$this->_templatePath('facebook.sidebar.tpl'));
			$tpl->assign('pageContent', 	$this->_templatePath('facebook.page.tpl'));
			$tpl->display('li/index.tpl');
		}
		
		if($file == "start.php" && $action == "facebookpage")
		{
			if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
				return;

			$c = $this->_Connect();
			$account 	= $this->_GetAccount($thisUser->getPref('facebookid'));

			if(!$account){
				$tpl->assign('facebook_status', 0);
				if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'sidebar') {
					$tpl->display($this->_templatePath('facebook.sidebar.ajax.tpl'));
					exit();
				}
			}else{
				$perPage	= max(1, isset($_REQUEST['perPage']) ? (int)$_REQUEST['perPage'] : 20);
				$dopage		= "";

				if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'pinnwand'){
					$status		= $this->_handle->api("/me/feed?limit=".$perPage);
					$whereiam	= $lang_user['facebook_wall'];
					$dopage		= "pinnwand";
					$tpl->assign('facebook_data', $this->convArray($status['data']));
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'friend') {
					$status 	= $this->_handle->api("/".$_REQUEST['id']."/feed?limit=".$perPage);
					$user 		= $this->_handle->api("/".$_REQUEST['id']);
					$dopage		= "friend&id=".$_REQUEST['id'];
					$whereiam	= $user['name'];
					$tpl->assign('facebook_data', $this->convArray($status['data']));
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'thread') {
					$status 	= $this->_handle->api("/".$_REQUEST['id']);
					$whereiam	= $status['from']['name'];
					if($status['name']!= "") {
						 $whereiam = $whereiam . " - " . $status['name'];
					}
					$statusarr	= array();
					$statusarr[0]= $status;
					$tpl->assign('facebook_data', 		$this->convArray($statusarr));
					$tpl->assign('facebook_thread', 	true);
					$tpl->assign('facebook_id_post', 	$_REQUEST['id']);
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'sidebar') {
					$tpl->assign('facebook_status', 1);
					$tpl->assign('facebook_me', $account);
					if(isset($_REQUEST['do2']) && $_REQUEST['do2'] == 'friends') {
						$tpl->assign('friends', 		true);
						$friends_data = $this->_handle->api("/me/friends");
						$tpl->assign('friends_data',	$this->_UserRow($friends_data['data']));
					}
					$tpl->assign('accountList', $this->_GetAccounts());
					$tpl->display($this->_templatePath('facebook.sidebar.ajax.tpl'));
					exit();
				} else {
					$status 	= $this->_handle->api("/me/home?limit=".$perPage);
					$whereiam	= $lang_user['facebook_news'];
					$tpl->assign('facebook_data', $this->convArray($status['data']));
				}

				$tpl->assign('do', 				$dopage);
				$tpl->assign('perPage', 		$perPage+20);
				$tpl->assign('facebook_status',	1);
				$tpl->assign('facebook_me', 	$account);
				$tpl->assign('whereiam', 		$whereiam);
			}
			$tpl->display($this->_templatePath('facebook.page.ajax.tpl'));
		}

		if($file == "start.php" && $action == "facebookwidget")
		{
			if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
				return;

			$c = $this->_Connect();
			$account 	= $this->_GetAccount($thisUser->getPref('facebookid'));
			if(!$account){
				$tpl->assign('facebook_status', 0);
			}else{
				if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'pinnwand'){
					$status = $this->_handle->api("/me/feed?limit=".$account['perpage']);
					$whereiam	= $lang_user['facebook_wall'];
					$tpl->assign('facebook_data', $this->convArray($status['data']));
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'friend') {
					$status = $this->_handle->api("/".$_REQUEST['id']."/feed?limit=".$account['perpage']);
					$user 		= $this->_handle->api("/".$_REQUEST['id']);
					$whereiam	= $user['name'];
					$tpl->assign('facebook_data', $this->convArray($status['data']));
				} else {
					$status = $this->_handle->api("/me/home?limit=".$account['perpage']);
					$whereiam	= $lang_user['facebook_news'];
					$tpl->assign('facebook_data', $this->convArray($status['data']));
				}
				$tpl->assign('facebook_status', 1);
				$tpl->assign('facebook_me', 	$account);
			}
			$tpl->assign('do', 					$_REQUEST['do']);
			$tpl->assign('postbackurl', 		isset($_REQUEST['socialmedia']));
			$tpl->assign('organizer', 			isset($_REQUEST['organizer']));
			$tpl->assign('whereiam', 			$whereiam);
			$tpl->display($this->_templatePath('facebook.widget.ajax.tpl'));
		}

		if($file == "start.php" && $action == "facebookstatus")
		{
			if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
				return;

			if(strlen($_REQUEST['facebook_text']) > 0) {
				$fid 	= $thisUser->getPref('facebookid');
				$this->_Connect();
				$this->_GetAccount($fid);
				$this->_SendMsg($_REQUEST['facebook_text']);
				$url	= "start.php?action=socialmedia&sid=".session_id();
				header('Location: ' . $url); 
			}
		}
	}

	/*
	 * Wigdet anzeigen
	 */
	function renderWidget()
	{
		global $tpl, $db, $groupRow, $thisUser;

		if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
			return;

		$this_page = basename($_SERVER['REQUEST_URI']);
		if(strpos($this_page, "?") !== false)
			$this_page = reset(explode("?", $this_page));
		$facebook_isorganizer		= ($this_page=="organizer.php");
		$tpl->assign('facebook_isorganizer', 		$facebook_isorganizer);

		if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'facebook_update') {
			if(strlen($_REQUEST['facebook_text']) > 0) {
				$fid 	= $thisUser->getPref('facebookid');
				$this->_Connect();
				$this->_GetAccount($fid);
				$this->_SendMsg($_REQUEST['facebook_text']);
			}
		}
		return(true);
	}

	function renderWidgetPrefs()
	{
		global $tpl, $thisUser, $groupRow;

		if(!$this->GetGroupOptionValue('facebookplugin', $groupRow['id']))
			return;

		if(!isset($_REQUEST['save']))
		{
			$c = $this->_Connect();
			if($c) {
				$tpl->assign('accountList', $this->_GetAccounts());
				$tpl->assign('now', 		$thisUser->getPref('facebookid'));
				$tpl->display($this->_templatePath('facebook.prefs.widget.tpl'));
			} else {
				$tpl->assign('BadConnect', true);
			}
		}else{
			$thisUser->setPref('facebookid', $_REQUEST['facebookid']);
			$this->_closeWidgetPrefs();
		}
	}
	
	/*
	 * AfterInit
	 */
	function AfterInit()
	{
		global $tpl, $facebook_fanpage;

		$facebook_fanpage 					= $this->getFanPage();
		$tpl->assign('facebook_fanpage', 	$facebook_fanpage);

	}

	/*
	 * OnCron
	 */
	function OnCron()
	{
		$this->setFanPage();
	}
	

	function _Connect()
	{
		$appid			= $this->_getPref("appid");
		$secret			= $this->_getPref("secret");

		$this->_handle 	= new FacebookHandler(array('appId'  => $appid, 'secret' => $secret, 'fileUpload' => false, 'trustForwarded' => true));

		return true;
	}

	/*function _SetSession($fid = false)
	{
		try {
			if($fid) {
				$acc 		= $this->_GetAccount($fid);
				$session	= unserialize($acc['session']);
				$this->_handle->setSession($session, false);
			}
			$this->_session	= $this->_handle->getSession();
			return true;
		} catch (Exception $e) {
			return false;
		}
	}

	function _SetSessionS($session)
	{
		try {
			$session2		= unserialize($session);
			$this->_handle->setSession($session2, false);
			$this->_session	= $this->_handle->getSession();

			return true;
		} catch (Exception $e) {
			return false;
		}
	}*/

	function _BadLogin()
	{
		global $tpl, $lang_user;
		$tpl->assign('pageTitle', 		$lang_user['facebook']." ".$lang_user['login']);
		$tpl->assign('languageList', 	GetAvailableLanguages());
		$tpl->assign('msg', 			$lang_user['facebook_badlogin']);
		$tpl->assign('page', 			'nli/loginresult.tpl');
		$tpl->display('nli/index.tpl');
		exit();
	}

	function _BadConnectLI()
	{
		global $tpl, $lang_user;
		$tpl->assign('msg', 			$lang_user['facebook_badlogin']);
		$tpl->assign('page', 			'nli/loginresult.tpl');
		$tpl->display('li/index.tpl');
		exit();
	}

	function _BadConnectNLI()
	{
		global $tpl, $lang_user;
		$tpl->assign('msg', 			$lang_user['facebook_badlogin']);
		$tpl->assign('page', 			'nli/loginresult.tpl');
		$tpl->display('nli/index.tpl');
		exit();
	}

	function _GetAccounts()
	{
		global $db, $thisUser;

		$accounts = array();
		$res = $db->Query('SELECT id, uid, session, perpage FROM {pre}mod_facebook WHERE userid=?',
			$thisUser->_id);
		if($res->RowCount() == 0){
			$res->Free();
			return false;
		}

		while($row = $res->FetchArray(MYSQL_ASSOC)){
			$this->_handle->setAccessToken($row['session']);
			$me 		= $this->_handle->getMeRow($row);
			$accounts[$row['id']] = $me;
		}
		$res->Free();
		return($accounts);
	}

	function _GetAccount($tid)
	{
		global $db, $thisUser;

		if(!$tid || $tid == -1){
			if(!$this->_GetAccounts()){
				return false;
			} else {
				$res = $db->Query('SELECT id FROM {pre}mod_facebook WHERE userid=? Limit 1',
					$thisUser->_id);
				$row = $res->FetchArray(MYSQL_ASSOC);
				$res->Free();

				$thisUser->setPref('facebookid', $row['id']);
				$tid = $row['id'];
			}
		}

		$accounts = array();
		$res = $db->Query('SELECT id, uid, session, perpage FROM {pre}mod_facebook WHERE userid=? AND id=? Limit 1',
			$thisUser->_id,
			$tid);

		if($res->RowCount() == 0){
			$res->Free();
			return false;
		}else{
			$row	= $res->FetchArray(MYSQL_ASSOC);
			$res->Free();
			$this->_handle->setAccessToken($row['session']);
			$me		= $this->_handle->getMeRow($row);
			return($me);
		}
	}

	function _SendMsg($msg)
	{
		$msg = $this->_utf8encode($msg);
		$this->_handle->sendMessage($msg);

	}
	
	function _SendThreadMsg($id_post, $msg)
	{
		$msg = $this->_utf8encode($msg);
		$this->_handle->sendThreadMessage($id_post, $msg);
	}

	function replace_uri($str)
	{
		global $lang_user;
		$pattern = '#(^|[^\"=]{1})(http://|https://|ftp://|mailto:|news:)([^\s<>]+)([\s\n<>]|$)#sm';
		return preg_replace($pattern,"\\1<a href=\"deref.php?\\2\\3\" target=\"_blank\" title=\"".$lang_user['facebook_link']."\"><u>\\2\\3</u></a>\\4",$str);
	}

	function _utf8($text)
	{
		global $currentCharset;

		if(strtolower($currentCharset) != 'utf-8'){
			return utf8_decode($text);
		}

		return $text;
	}

	function _utf8encode($text)
	{
		global $currentCharset;

		if(strtolower($currentCharset) != 'utf-8') {
			return utf8_encode($text);
		}
		return $text;
	}

	function _UserRow($response, $m = 105)
	{
		global $lang_user;
		$ret = "<tr>";
		$i = 0;

		foreach($response AS $value){
			if($m <= $i){
				break;
			}
			if(!($i % 5) && $i != 0)
				$ret .= "</tr><tr>";
			
			$id 		= $value['id'];
			$user_link	= '<a title="'.$value['name'].'" onmouseup="loadFacebookForm(\'friend&id='.$id.'\');" href="javascript:void(0);">';
			$ret .= "<td>".$user_link."<img src=\"https://graph.facebook.com/".$id."/picture\" width=\"24\" height=\"24\" border=\"0\"/></a></td>";
			$i++;
		}
		$ret .= "</tr>";
		return $this->_utf8($ret);
	}

	function convArray($array)
	{
		for($i=0; $i<count($array); $i++) {
			$array[$i]['created_time']		= $this->human_time_diff($this->convTime($array[$i]['created_time']));
			$message						= $this->_utf8($array[$i]['message']);
			$array[$i]['message'] 			= wordwrap($this->replace_uri($message), 100, ' ', true);
			$array[$i]['name'] 				= wordwrap($this->_utf8($array[$i]['name']), 100, ' ', true);
			$array[$i]['from']['name']  	= $this->_utf8($array[$i]['from']['name']);
			if($array[$i]['type'] == "photo") {
				$array[$i]['phototype']		= "new";
				if(!is_array($array[$i]['actions'])) {
					$array[$i]['phototype']		= "marked";
				}
			}

			for($j=0; $j<count($array[$i]['comments']['data']); $j++) {
				$array[$i]['comments']['data'][$j]['created_time']		= $this->human_time_diff($this->convTime($array[$i]['comments']['data'][$j]['created_time']));
				$comment												= $this->_utf8($array[$i]['comments']['data'][$j]['message']);
				$array[$i]['comments']['data'][$j]['message'] 			= wordwrap($this->replace_uri($comment), 100, ' ', true);
			}
		}
		return $array;
	}

	function convTime($text)
	{
		return strtotime($text);
	}

	function human_time_diff($from, $to = '')
	{
		global $lang_user;

		if(empty($to))
			$to = time();

		$diff = (int) abs($to - $from);

		if ($diff <= 3600) {
			$mins = round($diff / 60);
			if ($mins <= 1) {
				$mins = 1;
			}
			$since = $mins." ".$lang_user['minutes'];
		} else if (($diff <= 86400) && ($diff > 3600)) {
			$hours = round($diff / 3600);
			if ($hours <= 1) {
				$hours = 1;
			}
			$since = $hours." ".$lang_user['hours'];
		} elseif ($diff >= 86400) {
			$days = round($diff / 86400);
			if ($days <= 1) {
				$days = 1;
			}
			$since = $days." ".$lang_user['days'];
		}
		return $since;
	}

	function getFanPage()
	{
		$tmp = $this->_getPref("fanpage");
		return unserialize($tmp);
	}

	function setFanPage()
	{
		$tmp = $this->getFanPage();
		if($tmp != false)
		{
			if($tmp['lastfetch'] <= time() - 60*60)
			{
				if(!class_exists('BMHTTP'))
					include(B1GMAIL_DIR . 'serverlib/http.class.php');

				$link 				= "http://api.facebook.com/restserver.php?method=facebook.fql.query&query=SELECT%20fan_count%20FROM%20page%20WHERE%20page_id=".$tmp['name']."";
				$http				= _new('BMHTTP', array($link));

				$xml 				= new SimpleXMLElement($http->DownloadToString());
				$count				= $xml->page->fan_count;
				$array 				= (array) $count;

				$tmp['lastfetch']	= time();
				$tmp['fans']		= $array[0];

				$this->_setPref("fanpage", 	serialize($tmp));
			}
		}
	}
}

include_once(B1GMAIL_REL . 'serverlib/3rdparty/facebook-sdk/facebook.php');
if(class_exists('Facebook'))
{
class FacebookHandler extends Facebook
{
	public static $CURL_OPTS = array(
	    CURLOPT_CONNECTTIMEOUT => 10,
	    CURLOPT_RETURNTRANSFER => true,
	    CURLOPT_TIMEOUT        => 60,
	    CURLOPT_SSL_VERIFYPEER => false,
	    CURLOPT_USERAGENT      => 'facebook-php-3.2',
	);
	
	public function getMe()
	{
		try {
			return $this->api('/me');
		} catch (FacebookApiException $e) {
			return null;
		}
		return null;
	}
	
	public function getMeRow($row)
	{
		$me 			= $this->getMe();
		
		return array(
				'id'			=> $row['id'],
				'uid'			=> $me['id'],
				'name'			=> $me['name'],
				'perpage'		=> $row['perpage']
			);

	}
	
	public function setState()
	{
		if(isset($_REQUEST['state']))
         	$this->state = $_REQUEST['state'];
	}

	public function sendMessage($msg)
	{
		$uid			= $this->getUser();
		$api_call 		= array('method' => 'users.hasAppPermission', 'uid' => $uid, 'ext_perm' => 'publish_actions');
		$can_post 		= $this->api($api_call);
		$can_post		= true;

    	if($can_post){
    		$attachment = array('message' => $msg);
        	$this->api('/me/feed', 'post', $attachment);
			return true;
		} else {
			return false;
		}
	}
	
	public function sendThreadMessage($id_post, $msg)
	{
		$uid			= $this->getUser();
		$api_call 		= array('method' => 'users.hasAppPermission', 'uid' => $uid, 'ext_perm' => 'publish_actions');
		$can_post 		= $this->api($api_call);
		$can_post		= true;

    	if($can_post){
    		$attachment = array('message' => $msg);
        	$this->api('/'.$id_post.'/comments', 'post', $attachment);
			return true;
		} else {
			return false;
		}
	}
}
}
/*
 * register widgets
 */
$plugins->registerPlugin('facebookplugin');
?>