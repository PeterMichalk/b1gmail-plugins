<?php 
/*
 * Plugin and Widget Twitter
 */
 // link automatisch anzeigen
define("PLUGIN_TWITTER_LINK_LI", 	true);
define("PLUGIN_TWITTER_LINK_NLI", 	true);
define("PLUGIN_TWITTER_TAB",	 	'Twitter');
class Twitter extends BMPlugin 
{
	private $_handle = false;
	/*
	* Eigenschaften des Plugins
	*/
	function Twitter()
	{
		$this->name					= 'Twitter-Integration';
		$this->version				= '2.6.3';
		$this->designedfor			= '7.3.0';
		$this->type					= BMPLUGIN_WIDGET;

		$this->author				= 'dotaachen';
		$this->mail					= 'b1g@dotaachen.net';
		$this->web 					= 'http://b1g.dotaachen.net';		

		$this->update_url			= 'http://my.b1gmail.com/update_service/';
		$this->website				= 'http://my.b1gmail.com/details/82/';

		$this->admin_pages			= true;
		$this->admin_page_title		= 'Twitter-Integration';
		$this->admin_page_icon		= "twitter_logo_12.png";

		$this->widgetTitle			= 'Twitter';
		$this->widgetTemplate		= 'twitter.widget.tpl';
		$this->widgetIcon			= 'twitter_logo_12.png';

		$this->widgetPrefs 			= true;
		$this->widgetPrefsWidth		= 300;
		$this->widgetPrefsHeight	= 100;

		$this->RegisterGroupOption('twitterplugin', FIELD_CHECKBOX, 'Twitter?');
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
				'icon'		=> '../plugins/templates/images/twitter_logo_32.png'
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
			$tpl->assign('page', $this->_templatePath('twitter.adminpage.tpl'));
			$this->_Page1();
		} else if($_REQUEST['action'] == 'page2') {
			$tpl->assign('page', $this->_templatePath('twitter.adminpage2.tpl'));
			$this->_Page2();
		}
	}

	/*
	*  Sprach variablen
	*/
	function OnReadLang(&$lang_user, &$lang_client, &$lang_custom, &$lang_admin, $lang)
	{
		$lang_admin['twitter_name']						= "Twitter-Integration";
		$lang_admin['twitter_text']						= "Sie benutzen Twitter und wollten es auch schon immer im Blick haben, wenn Sie ihre E-Mails abrufen?";
		$lang_admin['twitter']							= "Twitter";

		$lang_user['twitter']							= "Twitter";
		$lang_user['twitter_prefs']						= 'Twitter';
		$lang_user['twitter_user']						= $lang_admin['user'];
		$lang_admin['default']							= $lang_user['default'];

		$lang_admin['twitter_follower']					= "Follower";
		$lang_admin['twitter_fanpage']					= "Fanpage";
		

		if(strpos($lang, 'deutsch') !== false) {
			$lang_user['twitter_change']					= '&auml;ndern';
			$lang_user['prefs_d_twitter_prefs']				= 'Twitter ist ein soziales Netzwerk und ein meist &ouml;ffentlich einsehbares Tagebuch im Internet. Wenn Sie einen Account besitzen, k&ouml;nnen Sie diesen hier eintragen.';
			$lang_user['twitter_badlogin']					= "Die angegebene Twitter-Identit&auml;t stimmt nicht mit dem in unseren Unterlagen hinterlegten Twitter-Identit&auml;ten &uuml;berein. Bitte versuchen Sie es erneut.";
			$lang_user['twitter_no_auth']					= 'Um diesen Service nutzen zu k&ouml;nnen m&uuml;ssen Sie hier klicken und Ihre Twitter Daten eintragen.';
			$lang_user['twitter_no_auth2']					= 'Um diesen Service nutzen zu k&ouml;nnen m&uuml;ssen Sie Ihre Twitter Daten eintragen.';
			$lang_user['twitter_otheruser']					= 'Benutzer wechseln?';
			$lang_user['twitter_ago']						= 'vor ungef&auml;hr';
			$lang_user['twitter_whathappens']				= "Was gibt's Neues?";
			$lang_user['twitter_via']						= '&uuml;ber';
			$lang_user['twitter_timeline']					= 'Timeline';
			$lang_user['twitter_mentions']					= 'Erw&auml;hnungen';
			$lang_user['twitter_retweetothers']				= 'Retweet von Anderen';
			$lang_user['twitter_retweetme']					= 'Retweet von Dir';
			$lang_user['twitter_publictimeline']			= '&ouml;ffentliche Timeline';
			$lang_user['twitter_link']						= 'Link';
			$lang_user['twitter_confirmretweet']			= 'Wollen Sie sich den Tweet wirklich retweeten?';
		} else {
			$lang_user['twitter_change']					= 'change';
			$lang_user['prefs_d_twitter_prefs']				= 'Twitter is a social network and mostly a public web diary. If you have an account, you may add it here.';
			$lang_user['twitter_badlogin']					= "The specified Twitter identity does not match the stored in our records. Please try again.";
			$lang_user['twitter_no_auth']					= 'To use this service you must click here and enter your Twitter data.';
			$lang_user['twitter_no_auth2']					= 'To use this service you must enter your Twitter data.';
			$lang_user['twitter_otheruser']					= 'change User?';
			$lang_user['twitter_ago']						= 'ago';
			$lang_user['twitter_whathappens']				= "Whats happening?";
			$lang_user['twitter_via']						= 'via';
			$lang_user['twitter_timeline']					= 'Timeline';
			$lang_user['twitter_mentions']					= 'Mentions';
			$lang_user['twitter_retweetothers']				= 'Retweet by others';
			$lang_user['twitter_retweetme']					= 'Retweet by me';
			$lang_user['twitter_publictimeline']			= 'Public Timeline';
			$lang_user['twitter_link']						= 'Link';
			$lang_user['twitter_confirmretweet']			= 'Wollen Sie sich den Tweet wirklich retweeten?';

		}
	}

	/*
	 * installation routine
	 */	
	function Install()
	{
		global $db;
		$db->Query('CREATE TABLE IF NOT EXISTS `{pre}mod_twitter` (
			`id` int(11) NOT NULL auto_increment,
			`userid` int(1) NOT NULL,
			`token` varchar(255) NOT NULL,
			`token_secret` varchar(255) NOT NULL,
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
		$db->Query('DROP TABLE {pre}mod_twitter');
		PutLog('Plugin "'. $this->name .' - '. $this->version .'" wurde erfolgreich deinstalliert.', PRIO_PLUGIN, __FILE__, __LINE__);
		return(true);
	}

	function getUserPages($loggedin)
	{
		global $lang_user, $groupRow, $db, $thisUser;

		if($loggedin && PLUGIN_TWITTER_LINK_LI){
			if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
				return(array());

			$res = $db->Query('SELECT id, token, token_secret, perpage FROM {pre}mod_twitter WHERE userid=?',
				$thisUser->_id);
			if($res->RowCount() == 0){
				$res->Free();
				//return(array());
			}
			$res->Free();

			return(array('Twitter' => array(
				'icon'				=> 'twitter_logo_16', 
				'modernIcon'		=> 'twitter_logo_16_modern',
				'modernIconActive'	=> 'twitter_logo_16_modern_active',
				'text'				=> $lang_user['twitter'],
				'link'				=> 'start.php?action=twitter&sid=',
				'iconDir'			=> './plugins/templates/images/',
				'order'     		=> 525
			)));
		}else if(!$loggedin && PLUGIN_TWITTER_LINK_NLI){
			return(array('Twitter' => array(
				'text'		=> $lang_user['twitter'],
				'link'		=> 'index.php?action=twitter'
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

		if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
			return(false);

		return(true);
	}

	function _Page1()
	{
		global $tpl;

		if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'save')
		{
			$this->_setPref("CONSUMER_KEY", 			$_REQUEST['key']);
			$this->_setPref("CONSUMER_SECRET",		$_REQUEST['secret']);
			$this->_setPref("perpage",				$_REQUEST['perpage']);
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

		$twitter	 = $this->getFanPage();
		if($twitter == false)
		{
			$tpl->assign('user', 		'');
			$tpl->assign('fans', 		0);
		} else {
			$tpl->assign('user', 		$twitter['name']);
			$tpl->assign('fans', 		$twitter['fans']);
		}

		$tpl->assign('key', 			$this->_getPref("CONSUMER_KEY"));
		$tpl->assign('secret',			$this->_getPref("CONSUMER_SECRET"));
		$tpl->assign('perpage',			$this->_getPref("perpage"));
	}
	
	function _Page2()
	{
		global $tpl, $db;

		$sortBy 			= isset($_REQUEST['sortBy']) ? $_REQUEST['sortBy'] : 'user.id';
		$sortOrder 			= isset($_REQUEST['sortOrder']) ? strtolower($_REQUEST['sortOrder']) : 'asc';

		$users 				= array();
		$res	 			= $db->Query('SELECT twitter.id AS tid, user.* FROM {pre}mod_twitter AS twitter INNER JOIN {pre}users AS user On user.id = twitter.userid Order by ' . $sortBy . ' ' . $sortOrder);
		while($row = $res->FetchArray())
		{
			$users[] 		= $row;
		}
		$res->Free();

		$tpl->assign('sortBy', 			$sortBy);
		$tpl->assign('sortOrder', 		$sortOrder);

		$tpl->assign('users',			$users);
	}

	/*
	 * Prefs anzeigen
	 */
	function UserPrefsPageHandler($action)
	{
		global $tpl, $thisUser, $bm_prefs, $db, $groupRow;

		if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
			return(false);

		if($action=="twitter_prefs")
		{
			if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'login'){
				$this->_Connect();
				$this->_Redirect($this->getselfurl().'prefs.php?action=twitter_prefs&do=callback&sid='.session_id());
			}else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'callback'){
				$this->_Connect($_SESSION['oauth_token'], $_SESSION['oauth_token_secret']);
				$token = $this->_GetToken();

				if(is_array($token)) {
					$res = $db->Query('SELECT id FROM {pre}mod_twitter WHERE token=?',
						$token['oauth_token']);
	
					if($res->RowCount() == 0)
					{
						$res->Free();
						$res = $db->Query('INSERT INTO {pre}mod_twitter(userid, token, token_secret, perpage) VALUES(?,?,?,?)', 
							(int) $thisUser->_id,
							$token['oauth_token'],
							$token['oauth_token_secret'],
							(int) $this->_getPref("perpage"));
						$thisUser->setPref('twitterid', $db->InsertId());
					}
					$res->Free();
				}
			}else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'delete'){
				$db->Query('Delete FROM {pre}mod_twitter Where id=? AND userid=?', 
					(int) $_REQUEST['id'],
					(int) $thisUser->_id);
				if($thisUser->getPref('twitterid') == $_REQUEST['id'])
				{
					$thisUser->setPref('twitterid', -1);
				}
			}else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'page'){
				$db->Query('UPDATE {pre}mod_twitter SET perpage=? WHERE id=? AND userid=?',
					(int) $_REQUEST['perpage'],
					(int) $_REQUEST['id'],
					(int) $thisUser->_id);
			}
			$tpl->assign('accountList', $this->_GetTwitterAccounts());
			$tpl->assign('pageContent', $this->_templatePath('twitter.prefs.plugin.tpl'));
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
			if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
				return;
			
			$prefsItems['twitter_prefs']	= true;
			$prefsImages['twitter_prefs']	= './plugins/templates/images/twitter_logo_48.png';
			$prefsIcons['twitter_prefs']	= './plugins/templates/images/twitter_logo_16.png';
		}

		// wenn start und twitter
		if($file == "index.php" && $action == "twitter")
		{
			if(!isset($_REQUEST['do'])){
				$tpl->assign('pageTitle', 		$lang_user['twitter']." ".$lang_user['login']);
				$tpl->assign('languageList', 	GetAvailableLanguages());
				$tpl->assign('page', 			$this->_templatePath('twitter.login.tpl'));
				$tpl->display('nli/index.tpl');
				exit();
			} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == "tlogin"){
				$this->_SessionReady();
				$this->_Connect();
				$this->_Redirect($this->getselfurl().'index.php?action=twitter&do=callback&sid='.session_id());
			} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == "callback"){
				$this->_SessionReady();
				$this->_Connect($_SESSION['oauth_token'], $_SESSION['oauth_token_secret']);
				$token = $this->_GetToken();

				if(!is_array($token)) {
					header('Location: index.php');
					exit();
				}

				$res = $db->Query('SELECT userid FROM {pre}mod_twitter WHERE `token`=?', 
					$token['oauth_token']);

				if($res->RowCount() == 0)
				{
					$res->Free();
					$this->_BadLogin();
				}
				$twitter_userid = $res->FetchArray();
				$res->Free();
				
				$res = $db->Query('SELECT email, passwort FROM {pre}users Where id=? Limit 1', 
					(int) $twitter_userid['userid']);
				$twitter_user = $res->FetchArray();
				$res->Free();
				$userID 	= $twitter_userid['userid'];
				$email 	= $twitter_user['email'];

				list($result, $param) = BMUser::Login($twitter_user['email'], $twitter_user['passwort'], true, true, "", true);
				// login ok?
				if($result == USER_OK)
				{
					// stats
					Add2Stat('login');
					PutLog('Twitter Login OK as <'.$email.'> ID ('.$userID.')', PRIO_PLUGIN, __FILE__, __LINE__);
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
		if($file == "start.php" && $action == "twitter")
		{
			if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
				return;

			if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'change') {
				$thisUser->setPref('twitterid', $_REQUEST['twitterid']);
			} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'twitter_update'){
				if(strlen($_REQUEST['twitter_text']) > 0) {
					$msg = $this->_utf8encode($_REQUEST['twitter_text']);
					$this->_GetTwitterAccount($thisUser->getPref('twitterid'));

					if(isset($_REQUEST['replyto']) && !empty($_REQUEST['replyto'])) {
						$this->_handle->post('statuses/retweet/'.$_REQUEST['replyto']);
						$_REQUEST['do'] = 'tweetofme';
					} else {
						$this->_handle->post('statuses/update', array('status' => $msg));
					}
					
				}
			}
			if(isset($_REQUEST['do'])){
				if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'mentions'){
					$pagedo 		= "mentions";
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'tweet2me'){
					$pagedo 		= "tweet2me";
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'tweetofme'){
					$pagedo 		= "tweetofme";
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'timeline') {
					$pagedo 		= "timeline";
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'friend') {
					$pagedo 		= "friend&id=".$_REQUEST['id'];
				} else if($_REQUEST['do'] == 'public') {
					$pagedo 		= "public";
				} else {
					$pagedo 		= false;
				}
			} else {
				$pagedo 		= false;
			}
			$perPage	= isset($_REQUEST['perPage']) ? (int)$_REQUEST['perPage'] : false;
			
			$tpl->assign('pagedo', 			$pagedo);
			$tpl->assign('perpage', 		$perPage);
			$tpl->assign('pageTitle', 		$lang_user['twitter']);
			$tpl->assign('activeTab', 		PLUGIN_TWITTER_TAB);
			$tpl->assign('pageToolbarFile',	'');
			$tpl->assign('pageMenuFile', 	$this->_templatePath('twitter.sidebar.tpl'));
			$tpl->assign('pageContent', 	$this->_templatePath('twitter.page.tpl'));
			$tpl->display('li/index.tpl');
		}
		
		if($file == "start.php" && $action == "twitterpage")
		{
			if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
				return;

			$account = $this->_GetTwitterAccount($thisUser->getPref('twitterid'));
			if(!$account){
				$tpl->assign('whereiam', "");
				$tpl->assign('twitter_status', 0);
				if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'sidebar') {
					$tpl->display($this->_templatePath('twitter.sidebar.ajax.tpl'));
					exit();
				}
			}else{
				$perPage	= max(1, isset($_REQUEST['perPage']) ? (int)$_REQUEST['perPage'] : 20);

				if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'mentions'){
					$method 	= 'statuses/mentions';
					$whereiam 	= "@".$lang_user['twitter_mentions'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'tweet2me'){
					$method 	= 'statuses/retweeted_to_me';
					$whereiam 	= $lang_user['twitter_retweetothers'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'tweetofme'){
					$method 	= 'statuses/retweeted_by_me';
					$whereiam 	= $lang_user['twitter_retweetme'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'timeline') {
					$method 	= 'statuses/home_timeline';
					$whereiam 	= $lang_user['twitter_timeline'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'public') {
					$method		= 'statuses/public_timeline';
					$whereiam	= $lang_user['twitter_publictimeline'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'friend') {
					$_REQUEST['do']		= "friend&id=".$_REQUEST['id'];
					$method		= 'statuses/user_timeline/'.$_REQUEST['id'];
					$whereiam	= "?";
					$friends	= true;
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'sidebar') {
					$tpl->assign('twitter_status', 	1);
					$tpl->assign('twitter_me', 		$account);

					if(isset($_REQUEST['do2']) && $_REQUEST['do2'] == 'followers') {
						$tpl->assign('followers', 		true);
						$tpl->assign('followers_data', 	$this->_UserRow($this->_handle->get('statuses/followers')));
					} else if(isset($_REQUEST['do2']) && $_REQUEST['do2'] == 'friends') {
						$tpl->assign('followers', 		true);
						$tpl->assign('followers_data', 	$this->_UserRow($this->_handle->get('statuses/friends')));
					}
					$tpl->assign('accountList', 	$this->_GetTwitterAccounts());
					$tpl->display($this->_templatePath('twitter.sidebar.ajax.tpl'));
					exit();
				} else {
					$method = 'statuses/home_timeline';
					$whereiam = $lang_user['twitter_timeline'];
				}
				
				if(isset($_REQUEST['perPage'])) {
					$api = $this->_handle->get($method, array('count' => $perPage));
				} else {
					$api = $this->_handle->get($method);
				}
				$tpl->assign('twitter_data',	$this->_PageRow($api, $perPage, $friends, $whereiam));
				$tpl->assign('whereiam', 		$whereiam);
				$tpl->assign('twitter_status', 	1);
				$tpl->assign('twitter_me', 		$account);
			}
			$tpl->display($this->_templatePath('twitter.page.ajax.tpl'));
		}
		
		if($file == "start.php" && $action == "twitterwidget")
		{
			if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
			return;

			$account = $this->_GetTwitterAccount($thisUser->getPref('twitterid'));
			if(!$account){
				$tpl->assign('twitter_status', 0);
			}else{
				if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'mentions'){
					$method = 'statuses/mentions';
					$whereiam 	= "@".$lang_user['twitter_mentions'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'tweet2me'){
					$method = 'statuses/retweeted_to_me';
					$whereiam 	= $lang_user['twitter_retweetothers'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'tweetofme'){
					$method = 'statuses/retweeted_by_me';
					$whereiam 	= $lang_user['twitter_retweetme'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'timeline') {
					$method = 'statuses/friends_timeline';
					$whereiam 	= $lang_user['twitter_timeline'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'public') {
					$method = 'statuses/public_timeline';
					$whereiam	= $lang_user['twitter_publictimeline'];
				} else if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'friend') {
					$_REQUEST['do']		= "friend&id=".$_REQUEST['id'];
					$method = 'statuses/user_timeline/'.$_REQUEST['id'];
					$whereiam	= "?";
					$friends	= true;
				} else {
					$method = 'statuses/home_timeline';
					$whereiam = $lang_user['twitter_timeline'];
				}
				$tpl->assign('twitter_data', 	$this->_WidgetRow($this->_handle->get($method), $account['perpage'], $friends, $whereiam));
				$tpl->assign('whereiam', 		$whereiam);
				$tpl->assign('twitter_status', 	1);
				$tpl->assign('twitter_me', 		$account);
			}
			$tpl->assign('postbackurl', 		isset($_REQUEST['socialmedia']));
			$tpl->assign('organizer', 			isset($_REQUEST['organizer']));
			$tpl->display($this->_templatePath('twitter.widget.ajax.tpl'));
		}

		if($file == "start.php" && $action == "twitterstatus")
		{
			if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
				return;

			if(strlen($_REQUEST['twitter_text']) > 0) {
				$msg = $this->_utf8encode($_REQUEST['twitter_text']);
				$this->_GetTwitterAccount($thisUser->getPref('twitterid'));
				$this->_handle->post('statuses/update', array('status' => $msg));
				$url = "start.php?action=socialmedia&sid=".session_id();
				header('Location: ' . $url); 
			}
		}

		if($file == "start.php" && $action == "twitterstatus_soc")
		{
			if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
				return;

			if(strlen($_REQUEST['twitter_text']) > 0) {
				$msg = $this->_utf8encode($_REQUEST['twitter_text']);
				$this->_GetTwitterAccount($thisUser->getPref('twitterid'));
				$this->_handle->post('statuses/update', array('status' => $msg));
			}
		}
	}

	/*
	 * Wigdet anzeigen
	 */
	function renderWidget()
	{
		global $tpl, $groupRow, $thisUser;

		if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
			return;

		$this_page = basename($_SERVER['REQUEST_URI']);
		if(strpos($this_page, "?") !== false)
			$this_page = reset(explode("?", $this_page));
		$twitter_isorganizer		= ($this_page=="organizer.php");
		$tpl->assign('twitter_isorganizer', 		$twitter_isorganizer);

		if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'twitter_update'){
			if(strlen($_REQUEST['twitter_text']) > 0) {
				$msg = $this->_utf8encode($_REQUEST['twitter_text']);
				$this->_GetTwitterAccount($thisUser->getPref('twitterid'));
				$this->_handle->post('statuses/update', array('status' => $msg));
			}
		}

		return(true);
	}

	function renderWidgetPrefs()
	{
		global $tpl, $thisUser, $groupRow;

		if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
			return;

		if(!isset($_REQUEST['save']))
		{
			$tpl->assign('accountList', 	$this->_GetTwitterAccounts());
			$tpl->assign('now', 			$thisUser->getPref('twitterid'));
			$tpl->display($this->_templatePath('twitter.prefs.widget.tpl'));
		}else{
			$thisUser->setPref('twitterid', $_REQUEST['twitterid']);
			$this->_closeWidgetPrefs();
		}
	}

	/*
	 * getNewMenu
	 */
	function getNewMenu()
	{
		global $lang_user, $groupRow;
		if(!$this->GetGroupOptionValue('twitterplugin', $groupRow['id']))
			return;
	
		$newMenu[] = array(
			'icon'		=> '../../../../plugins/templates/images/twitter_logo_16',
			'link'		=> 'start.php?action=twitter&sid=',
			'text'		=> $lang_user['twitter'],
			'order'		=> 930
		);

		return($newMenu);
	}

	/*
	 * AfterInit
	 */
	function AfterInit()
	{
		global $tpl, $twitter_fanpage;

		$twitter_fanpage 					= $this->getFanPage();
		$tpl->assign('twitter_fanpage', 	$twitter_fanpage);

	}

	/*
	 * OnCron
	 */
	function OnCron()
	{
		$this->setFanPage();
	}

	function _Connect($key3 = false, $key4 = false, $key = false, $secret = false)
	{
		// https://github.com/abraham/twitteroauth
		if(!class_exists('TwitterOAuth'))
			require_once('./serverlib/3rdparty/twitteroauth/twitteroauth.php');

		if(!$key)
			$key 			= $this->_getPref("CONSUMER_KEY");

		if(!$secret)
			$secret 		= $this->_getPref("CONSUMER_SECRET");

		if(!$key3 && !$key4)
			$this->_handle 	= new TwitterOAuth($key, $secret);

		$this->_handle 		= new TwitterOAuth($key, $secret, $key3, $key4);
	}

	function _Redirect($callback)
	{
		$request_token 					= $this->_handle->getRequestToken($callback);
		$_SESSION['oauth_token'] 		= $token = $request_token['oauth_token'];
		$_SESSION['oauth_token_secret']	= $request_token['oauth_token_secret'];

		if(200 == $this->_handle->http_code){
			$url 						= $this->_handle->getAuthorizeURL($token);
			header('Location: ' . $url); 
		}else{
			DisplayError(__LINE__, "Unauthorized", "You are not authrized to view or change this dataset or page. Possible reasons are too few permissions or an expired session.", "Diese Seite existiert nicht oder nicht mehr. Bitte &uuml;berpr&uuml;fen Sie die Adresse.", __FILE__, __LINE__);
			exit();
		}
	}

	function _GetToken()
	{
		$access_token 	= $this->_handle->getAccessToken($_REQUEST['oauth_verifier']);
		unset($_SESSION['oauth_token']);
		unset($_SESSION['oauth_token_secret']);

		if(200 == $this->_handle->http_code){
			return $access_token;
		}else{
			return false;
		}
	}

	function _SessionReady()
	{
		if(!isset($_SESSION['bm_ready'])){
			session_name('sid');
			session_start();
			$_SESSION['bm_ready'] = TRUE;
		}
	}

	function _BadLogin()
	{
		global $tpl, $lang_user;
		$tpl->assign('pageTitle', 		$lang_user['twitter']." ".$lang_user['login']);
		$tpl->assign('languageList', 	GetAvailableLanguages());
		$tpl->assign('msg', 			$lang_user['twitter_badlogin']);
		$tpl->assign('page', 			'nli/loginresult.tpl');
		$tpl->display('nli/index.tpl');
		exit();
	}

	function _GetTwitterAccounts()
	{
		global $db, $thisUser;
		
		$key 		= $this->_getPref("CONSUMER_KEY");
		$secret 	= $this->_getPref("CONSUMER_SECRET");
		$accounts 	= array();

		$res = $db->Query('SELECT id, token, token_secret, perpage FROM {pre}mod_twitter WHERE userid=?',
			$thisUser->_id);
		if($res->RowCount() == 0){
			$res->Free();
			return false;
		}

		while($row = $res->FetchArray(MYSQL_ASSOC)){
			$this->_Connect($row['token'], $row['token_secret'], $key, $secret);
			$content = $this->_handle->get('account/verify_credentials');
			
			if(isset($content->error)) {
				$accounts[$row['id']] = array(
					'id'			=> $row['id'],
					's_name'		=> $content->error,
					'name'			=> $content->error,
					'image'			=> "./plugins/templates/images/twitter_logo_48.png",
					'perpage'		=> $row['perpage']
				);
			} else {
				$accounts[$row['id']] = array(
					'id'			=> $row['id'],
					's_name'		=> $content->screen_name,
					'name'			=> $content->name,
					'image'			=> $content->profile_image_url,
					'perpage'		=> $row['perpage']
				);
			}
		}
		$res->Free();
		return($accounts);
	}

	function _GetTwitterAccount($tid)
	{
		global $db, $thisUser;

		if(!$tid || $tid == -1){
			if(!$this->_GetTwitterAccounts()){
				return false;
			} else {
				$res = $db->Query('SELECT id FROM {pre}mod_twitter WHERE userid=? Limit 1',
					$thisUser->_id);
				$row = $res->FetchArray(MYSQL_ASSOC);
				$res->Free();

				$thisUser->setPref('twitterid', $row['id']);
				$tid = $row['id'];
			}
		}

		$accounts = array();
		$res = $db->Query('SELECT id, token, token_secret, perpage FROM {pre}mod_twitter WHERE userid=? AND id=? Limit 1',
			$thisUser->_id,
			$tid);

		if($res->RowCount() == 0){
			$res->Free();
			return false;
		}else{
			$row = $res->FetchArray(MYSQL_ASSOC);
			$res->Free();

			$this->_Connect($row['token'], $row['token_secret']);
			$content = $this->_handle->get('account/verify_credentials');

			if(isset($content->error)) {
				$row['s_name']		= $content->error;
				$row['name']		= $content->error;
				$row['image']		= "./plugins/templates/images/twitter_logo_48.png";
			} else {
				$row['s_name']		= $content->screen_name;
				$row['name']		= $content->name;
				$row['image']		= $content->profile_image_url;
				$row['tweets']		= $content->statuses_count;
				$row['following']	= $content->friends_count;
				$row['followers']	= $content->followers_count;
				$row['listed']		= $content->listed_count;
			}
			return($row);
		}
	}

	function _WidgetRow($response, $m = 20, $friends = false, &$whereiam)
	{
		global $lang_user;
		$ret;
		$i = 0;

		if(isset($response->error)) {
			return '<br/><center><table border="0"><tr><td width="60"><img src="./plugins/templates/images/twitter_logo_48.png" width="48" height="48" border="0" alt="" /></td><td><a href="prefs.php?action=twitter_prefs&sid={$sid}">'.$response->error.'</a></td></tr></table></center>';
		}
		
		foreach($response AS $value){
			if($m <= $i){
				break;
			}

			if($friends){
				$whereiam = $this->_utf8($user->name);
			}

			$retweet = false;
			$retweet_user = $retweet_link = "";
			if($value->retweeted_status != null) {
				$retweet = true;
				$retweet_user = $value->user;
				$retweet_link	= '<a onmouseup="loadTwitterForm(\'friend&id='.$retweet_user->screen_name.'\');" href="javascript:void(0);" title="retweeted by '.$retweet_user->name.'"><img width="16" height="16" border="0" align="absmiddle" src="./plugins/templates/images/twitter_retweet.png" alt="retweeted"/> by '.$retweet_user->name.'</a>';
				$value = $value->retweeted_status;
			}

			$user 		= $value->user;
			$user_link	= '<a onmouseup="loadTwitterForm(\'friend&id='.$user->screen_name.'\');" href="javascript:void(0);" title="'.$user->name.'">';
			$time 		= $this->convTime($value->created_at);
			$text_tmp	= $this->replace_users($this->replace_tags($this->replace_uri($value->text)));
			$text 		= wordwrap($text_tmp, 100, ' ', true);
			$source 	= str_replace('href', 'target="_blank" href', $value->source);

			$ret .= "<tr><td width=\"50\" style=\"border-bottom:1px solid #DDDDDD;vertical-align:top;\">";
			$ret .= $user_link."<img src=\"".$user->profile_image_url."\" width=\"48\" height=\"48\" border=\"0\" class=\"twitter_avatar\"/></a></td>";
			$ret .= "<td style=\"border-bottom:1px solid #DDDDDD;\">";
			
			if($retweet) {
				$ret .= "<div style=\"min-height:33px;\">";
			} else {
				$ret .= "<div style=\"min-height:36px;\">";
			}

			$ret .= $user_link."<b>".$user->name.":</b></a> ".$text;
			$ret .= "</div>";

			if($retweet) {
				$ret .= "<div style=\"float:left;color:#666666;font-size:0.8em\">".$retweet_link."</div>";
			}

			$ret .= "<div style=\"float:right;color:#999999;font-size:0.8em\">".$lang_user['twitter_ago']." ".$this->human_time_diff($time);
			$ret .= " ".$lang_user['twitter_via']." ".$source."</div></td></tr>\n";
			$i++;
		}
		
		if($m <= $i+2) {
			$ret.= "<tr><td colspan=\"2\"><center><h1><a title=\"&Auml;ltere Tweets anzeigen\" href=\"start.php?action=twitter&do=".$_REQUEST['do']."&perPage=40&sid=".session_id()."\">&Auml;ltere Tweets anzeigen</a></h1></center></td></tr>";
		}
		
		return $this->_utf8($ret);
	}

	function _PageRow($response, $m = 20, $friends = false, &$whereiam)
	{
		global $lang_user;
		$ret;
		$i = 0;

		if(isset($response->error)) {
			return '<br/><center><table border="0"><tr><td width="60"><img src="./plugins/templates/images/twitter_logo_48.png" width="48" height="48" border="0" alt="" /></td><td><a href="prefs.php?action=twitter_prefs&sid={$sid}">'.$response->error.'</a></td></tr></table></center>';
		}

		foreach($response AS $value){
			if($m <= $i){
				break;
			}
			if($friends){
				$whereiam = $this->_utf8($user->name);
			}

			$retweet = false;
			$retweet_user = $retweet_link = "";
			if($value->retweeted_status != null) {
				$retweet = true;
				$retweet_user = $value->user;
				$retweet_link	= '<a onmouseup="loadTwitterForm(\'friend&id='.$retweet_user->screen_name.'\');" href="javascript:void(0);" title="retweeted by '.$retweet_user->name.'"><img width="16" height="16" border="0" align="absmiddle" src="./plugins/templates/images/twitter_retweet.png" alt="retweeted"/> by '.$retweet_user->name.'</a>';
				$value = $value->retweeted_status;
			}

			$user 		= $value->user;
			$user_link	= '<a onmouseup="loadTwitterForm(\'friend&id='.$user->screen_name.'\');" href="javascript:void(0);" title="'.$user->name.'">';
			$time 		= $this->convTime($value->created_at);
			$text_tmp	= $this->replace_users($this->replace_tags($this->replace_uri($value->text)));
			$text 		= wordwrap($text_tmp, 100, ' ', true);
			$source 	= str_replace('href', 'target="_blank" href', $value->source);

			$ret .= "<tr><td width=\"56\" style=\"border-bottom:1px solid #DDDDDD;vertical-align:top;\">";
			$ret .= $user_link."<img src=\"".$user->profile_image_url."\" width=\"56\" height=\"56\" border=\"0\" class=\"twitter_avatar\"/></a></td>";
			$ret .= "<td style=\"border-bottom:1px solid #DDDDDD;\"><table width=\"100%\"><tr><td>";

			if($retweet) {
				$ret .= "<div style=\"min-height:33px;\">";
			} else {
				$ret .= "<div style=\"min-height:36px;\">";
			}

			$ret .= $user_link."<b>".$user->name.":</a></b> ".$text;
			$ret .= "</div></td><td width=\"18\"><a onmouseup=\"treply('".$user->screen_name."');\" href=\"javascript:void(0);\" title=\"Reply...\"><img width=\"16\" height=\"16\" border=\"0\" src=\"./plugins/templates/images/twitter_reply.png\" alt=\"\"/></a><br/>";
			$ret .= "<a onmouseup=\"tretweet('".$user->screen_name."', '".$value->id_str."');\" href=\"javascript:void(0);\" title=\"Retweet...\"><img width=\"16\" height=\"16\" border=\"0\" src=\"./plugins/templates/images/twitter_retweet.png\" alt=\"\"/></a></td></tr></table>";

			if($retweet) {
				$ret .= "<div style=\"float:left;color:#666666;font-size:0.8em\">".$retweet_link."</div>";
			}

			$ret .= "<div style=\"float:right;color:#999999;font-size:0.8em\">".$lang_user['twitter_ago']." ".$this->human_time_diff($time);
			$ret .= " ".$lang_user['twitter_via']." ".$source."</div></td></tr>\n";
			$i++;
		}
		$perPage = $m +20;
		if($m <= $i+2) {
			$ret.= "<tr><td colspan=\"2\"><br/><center><h1><a title=\"&Auml;ltere Tweets anzeigen\" href=\"javascript:void(0);\" onmouseup=\"loadTwitterForm('".$_REQUEST['do']."&perPage=".$perPage."');\">&Auml;ltere Tweets anzeigen</a></h1></center></td></tr>";
		}
		return $this->_utf8($ret);
	}

	function _UserRow($response, $m = 42)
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
			
			$image 		= $value->profile_image_url;
			$user_link	= '<a onmouseup="loadTwitterForm(\'friend&id='.$value->screen_name.'\');" href="javascript:void(0);"  title="'.$value->name.'">';

			$ret .= "<td>".$user_link."<img src=\"".$image."\" width=\"24\" height=\"24\" border=\"0\"/></a></td>";
			$i++;
		}
		$ret .= "</tr>";
		return $this->_utf8($ret);
	}

	function replace_uri($str)
	{
		global $lang_user;
		$pattern = '#(^|[^\"=]{1})(http://|https://|ftp://|mailto:|news:)([^\s<>]+)([\s\n<>]|$)#sm';
		return preg_replace($pattern,"\\1<a href=\"deref.php?\\2\\3\" target=\"_blank\" title=\"".$lang_user['twitter_link']."\"><u>\\2\\3</u></a>\\4",$str);
	}

	function replace_tags($str)
	{
		$pattern = '/(^|\s)#(\w+)/';
		return preg_replace($pattern, '\1<a target="_blank" href="deref.php?http://search.twitter.com/search?q=%23\2" title="\2">#\2</a>', $str);
	}

	function replace_users($str)
	{
		$pattern = '/(^|\s)@(\w+)/';
		return preg_replace($pattern, '\1<a onmouseup="loadTwitterForm(\'friend&id=\2\');" href="javascript:void(0);" title="\2">@\2</a>', $str);
	}

	function _utf8($text)
	{
		global $currentCharset;

		if(strtolower($currentCharset) != 'utf-8') {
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

	function getselfurl()
	{
		global $bm_prefs;
		
		if(isset($_SERVER['HTTPS'])) {
			return $bm_prefs['ssl_url'];
		} else {
			return $bm_prefs['selfurl'];
		}
	}

	function getFanPage()
	{
		$tmp = $this->_getPref("fanpage");
		return unserialize($tmp);
	}

	function setFanPage()
	{
		if(!function_exists('json_decode'))
			return false;

		$tmp = $this->getFanPage();
		if($tmp != false)
		{
			if($tmp['lastfetch'] <= time() - 60*60)
			{
				if(!class_exists('BMHTTP'))
					include(B1GMAIL_DIR . 'serverlib/http.class.php');

				$link 				= "http://api.twitter.com/1/users/show.json?screen_name=".$tmp['name'];
				$http				= _new('BMHTTP', array($link));
				$result				= $http->DownloadToString();

				$twitter 			=  @json_decode($http->DownloadToString());

				$tmp['lastfetch']	= time();
				$tmp['fans']		= number_format($twitter->followers_count);

				$this->_setPref("fanpage", 	serialize($tmp));
			}
		}
	}
}
/*
 * register widgets
 */
$plugins->registerPlugin('Twitter');
?>