<?php
/*
 * Plugin openid_plugin
 */
// link automatisch anzeigen
define("PLUGIN_OPENID_LINK", true);
class openid_plugin extends BMPlugin 
{
	/*
	 * Eigenschaften des Plugins
	 */
	function __construct()
	{
		$this->name					= 'OpenID-Integration';
		$this->version				= '1.1.0';
		$this->designedfor			= '7.3.0';
		$this->type					= BMPLUGIN_DEFAULT;

		$this->author				= 'dotaachen';
		$this->mail					= 'b1g@dotaachen.net';
		$this->web 					= 'http://b1g.dotaachen.net';

		$this->update_url			= 'http://my.b1gmail.com/update_service/';
		$this->website				= 'http://my.b1gmail.com/details/119/';

		$this->admin_pages			= false;
	}

	/*
	 *  Sprach variablen
	 */
	function OnReadLang(&$lang_user, &$lang_client, &$lang_custom, &$lang_admin, $lang)
	{
		$lang_user['openid']						= 'OpenID';
		$lang_user['openid_prefs']					= $lang_user['openid'];

		$lang_user['openid_ident']					= "OpenID-Identit&auml;t";
		$lang_user['openid_text']					= 'F&uuml;r die Anmeldung mit OpenID wird eine OpenID-Identit&auml;t ben&ouml;tigt. Eine solche Identit&auml;t wird durch einen OpenID-Provider bereitgestellt. Auf Grund der dezentralen Architektur von OpenID gibt es viele verschiedene OpenID-Provider.<br/>Wir empfehlen: <a href="http://www.myopenid.com/" target="_blank">myOpenID</a>';
		$lang_user['prefs_d_openid_prefs']			= 'Melden Sie sich an ohne Nutzername oder Passwort eingeben zu m&uuml;ssen. Tragen Sie dazu einfach ihre OpenID-Identit&auml;t in Form einer URL ein.';
		$lang_user['openid_badlogin']				= "Die angegebene OpenID-Identit&auml;t stimmt nicht mit dem in unseren Unterlagen hinterlegten OpenID-Identit&auml;ten &uuml;berein. Bitte versuchen Sie es erneut.";
	}

	/*
	 * installation routine
	 */
	function Install()
	{
		PutLog('Plugin "'. $this->name .' - '. $this->version .'" wurde erfolgreich installiert.', PRIO_PLUGIN, __FILE__, __LINE__);
		return(true);
	}

	/*
	 * uninstallation routine
	 */
	function Uninstall()
	{
		PutLog('Plugin "'. $this->name .' - '. $this->version .'" wurde erfolgreich deinstalliert.', PRIO_PLUGIN, __FILE__, __LINE__);
		return(true);
    }

	function getUserPages($loggedin)
	{
		global $lang_user;

		if($loggedin)
			return(array());

		if(PLUGIN_OPENID_LINK)
		{
			return(array(
				'OpenID' => array(
					'text'	=> $lang_user['openid'],
					'link'	=> 'index.php?action=openid'
				)
			));
		} else {
			return(array());
		}
	}

	/*
	 * Prefs anzeigen
	 */
	function UserPrefsPageHandler($action)
	{
		global $tpl, $thisUser;

		if($action=="openid_prefs")
		{
			if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'save')
			{
				$url = $_REQUEST['openid_url'];
				if(substr($url, strlen($url)-1, strlen($url)+1) == "/")
				{
					$url = substr($url, 0, strlen($url)-1);
				}
				if(!$this->contains_prefix($url)) {
					$url = "http://".$url;
				}
				$thisUser->SetPref('openid_url', $url);
				header('Location: prefs.php?sid=' . session_id());
			} else {
				$tpl->assign('openid_url', $thisUser->GetPref('openid_url'));
				$tpl->assign('pageContent', $this->_templatePath('openid.prefs.tpl'));
				$tpl->display('li/index.tpl');
			}
			return(true);
		} else {
			return(false);
		}
	}

	/*
	*  Anzeigen der Seiten
	*/
	function FileHandler($file, $action)
	{
		global $tpl, $db, $bm_prefs, $prefsItems, $prefsImages, $prefsIcons, $lang_user;

		if($file == "prefs.php")
		{
			$prefsItems['openid_prefs'] = true;
			$prefsImages['openid_prefs'] = './plugins/templates/images/openid.logo.png';
			$prefsIcons['openid_prefs'] = './plugins/templates/images/openid.logo16.png';
		}

		if($file=='index.php' && $action=='openid')
		{
			$openid = new SimpleOpenID;
			if($_POST['openid_action'] == "login")
			{
				if($_POST['openid_url'] != "") {
					$openid->SetIdentity($_POST['openid_url']);
					$openid->SetTrustRoot($this->getselfurl());
					$openid->SetRequiredFields(array('email','fullname'));
					$openid->SetOptionalFields(array('country','language','timezone'));
					if($openid->GetOpenIDServer())
					{
						$openid->SetApprovedURL($this->getselfurl().'index.php?action=openid');
						$openid->Redirect();
						exit();
					} else {
						$this->_badlogin();
					}
				} else {
					$this->_badlogin();
				}
			} else if($_GET['openid_mode'] == 'id_res') {
				$openid->SetIdentity($_GET['openid_identity']);
				$openid_validation_result = $openid->ValidateWithServer();
				if($openid_validation_result == true) 
				{
					$url = $openid->GetIdentity();
					if(substr($url, strlen($url)-1, strlen($url)+1) == "/")
					{
						$url = substr($url, 0, strlen($url)-1);
					}
					if(!$this->contains_prefix($url)) {
						$url = "http://".$url;
					}

					$res = $db->Query('SELECT userid FROM {pre}userprefs WHERE `key`=? AND `value`=?', 
						"openid_url",
						$url);

					if($res->RowCount() == 0)
					{
						$res->Free();
						$this->_badlogin();
					}
					$openid_userid = $res->FetchArray();
					$res->Free();

					$res = $db->Query('SELECT email, passwort FROM {pre}users Where id=? Limit 1', 
						(int) $openid_userid['userid']);
					$openid_user = $res->FetchArray();
					$res->Free();

					$userID = $openid_userid['userid'];
					$email 	= $openid_user['email'];

					list($result, $param) = BMUser::Login($openid_user['email'], $openid_user['passwort'], true, true, "", true);
					// login ok?
					if($result == USER_OK)
					{
						// stats
						Add2Stat('login');
						PutLog('OpenID Login OK as <'.$email.'> ID ('.$userID.')', PRIO_PLUGIN, __FILE__, __LINE__);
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
				} else if($openid->IsError() == true) {
					$error = $openid->GetError();
					DisplayError(__LINE__, "Unauthorized", "You are not authrized to view or change this dataset or page. Possible reasons are too few permissions or an expired session.", $error['code'].$error['description'], __FILE__, __LINE__);
					exit();
				} else {
					DisplayError(__LINE__, "Unauthorized", "You are not authrized to view or change this dataset or page. Possible reasons are too few permissions or an expired session.", "INVALID AUTHORIZATION", __FILE__, __LINE__);
					exit();
				}
			} else if($_GET['openid_mode'] == 'cancel') {
				header("Location: ".$bm_prefs['selfurl']);
				exit();
			} else {
				$tpl->assign('pageTitle', $lang_user['openid']." ".$lang_user['login']);
				$tpl->assign('languageList', GetAvailableLanguages());
				$tpl->assign('page', $this->_templatePath('openid.login.tpl'));
				$tpl->display('nli/index.tpl');
				exit();
			}
		}
	}

	function _badlogin()
	{
		global $tpl, $lang_user;
		$tpl->assign('pageTitle', $lang_user['openid']." ".$lang_user['login']);
		$tpl->assign('languageList', GetAvailableLanguages());
		$tpl->assign('msg', $lang_user['openid_badlogin']);
		$tpl->assign('page', 'nli/loginresult.tpl');
		$tpl->display('nli/index.tpl');
		exit();
	}

	function contains_prefix($string)
	{
		if(strpos($string,"https://")!==false) {
			return true;
		}
		if(strpos($string,"http://")!==false) {
			return true;
		}
		return false;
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
}
/*
 * register plugin
 */
$plugins->registerPlugin('openid_plugin');

class SimpleOpenID {
	var $openid_url_identity;
	var $URLs = array();
	var $error = array();
	var $fields = array(
		'required'	 => array(),
		'optional'	 => array(),
	);
	
	function SimpleOpenID(){
		if (!function_exists('curl_exec')) {
			die('Error: Class SimpleOpenID requires curl extension to work');
		}
	}
	function SetOpenIDServer($a){
		$this->URLs['openid_server'] = $a;
	}
	function SetTrustRoot($a){
		$this->URLs['trust_root'] = $a;
	}
	function SetCancelURL($a){
		$this->URLs['cancel'] = $a;
	}
	function SetApprovedURL($a){
		$this->URLs['approved'] = $a;
	}
	function SetRequiredFields($a){
		if (is_array($a)){
			$this->fields['required'] = $a;
		}else{
			$this->fields['required'][] = $a;
		}
	}
	function SetOptionalFields($a){
		if (is_array($a)){
			$this->fields['optional'] = $a;
		}else{
			$this->fields['optional'][] = $a;
		}
	}
	function SetIdentity($a){ 	// Set Identity URL
 			if ((stripos($a, 'http://') === false)
 			   && (stripos($a, 'https://') === false)){
		 		$a = 'http://'.$a;
		 	}
/*
			$u = parse_url(trim($a));
			if (!isset($u['path'])){
				$u['path'] = '/';
			}else if(substr($u['path'],-1,1) == '/'){
				$u['path'] = substr($u['path'], 0, strlen($u['path'])-1);
			}
			if (isset($u['query'])){ // If there is a query string, then use identity as is
				$identity = $a;
			}else{
				$identity = $u['scheme'] . '://' . $u['host'] . $u['path'];
			}
//*/
			$this->openid_url_identity = $a;
	}
	function GetIdentity(){ 	// Get Identity
		return $this->openid_url_identity;
	}
	function GetError(){
		$e = $this->error;
		return array('code'=>$e[0],'description'=>$e[1]);
	}
	function ErrorStore($code, $desc = null){
		$errs['OPENID_NOSERVERSFOUND'] = 'Cannot find OpenID Server TAG on Identity page.';
		if ($desc == null){
			$desc = $errs[$code];
		}
	   	$this->error = array($code,$desc);
	}
	function IsError(){
		if (count($this->error) > 0){
			return true;
		}else{
			return false;
		}
	}
	function splitResponse($response) {
		$r = array();
		$response = explode("\n", $response);
		foreach($response as $line) {
			$line = trim($line);
			if ($line != "") {
				list($key, $value) = explode(":", $line, 2);
				$r[trim($key)] = trim($value);
			}
		}
	 	return $r;
	}
	function OpenID_Standarize($openid_identity = null){
		if ($openid_identity === null)
			$openid_identity = $this->openid_url_identity;

		$u = parse_url(strtolower(trim($openid_identity)));
		
		if (!isset($u['path']) || ($u['path'] == '/')) {
			$u['path'] = '';
		}
		if(substr($u['path'],-1,1) == '/'){
			$u['path'] = substr($u['path'], 0, strlen($u['path'])-1);
		}
		if (isset($u['query'])){ // If there is a query string, then use identity as is
			return $u['host'] . $u['path'] . '?' . $u['query'];
		}else{
			return $u['host'] . $u['path'];
		}
	}
	function array2url($arr){ // converts associated array to URL Query String
		if (!is_array($arr)){
			return false;
		}
		$query = '';
		foreach($arr as $key => $value){
			$query .= $key . "=" . $value . "&";
		}
		return $query;
	}
	function FSOCK_Request($url, $method="GET", $params = ""){
		$fp = fsockopen("ssl://www.myopenid.com", 443, $errno, $errstr, 3); // Connection timeout is 3 seconds
		if (!$fp) {
			$this->ErrorStore('OPENID_SOCKETERROR', $errstr);
		   	return false;
		} else {
			$request = $method . " /server HTTP/1.0\r\n";
			$request .= "User-Agent: Simple OpenID PHP Class (http://www.phpclasses.org/simple_openid)\r\n";
			$request .= "Connection: close\r\n\r\n";
		   	fwrite($fp, $request);
		   	stream_set_timeout($fp, 4); // Connection response timeout is 4 seconds
		   	$res = fread($fp, 2000);
		   	$info = stream_get_meta_data($fp);
		   	fclose($fp);
		
		   	if ($info['timed_out']) {
		       $this->ErrorStore('OPENID_SOCKETTIMEOUT');
		   	} else {
		      	return $res;
		   	}
		}
	}
	function CURL_Request($url, $method="GET", $params = "") { // Remember, SSL MUST BE SUPPORTED
		if (is_array($params)) $params = $this->array2url($params);
		$curl = curl_init($url . ($method == "GET" && $params != "" ? "?" . $params : ""));
		curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($curl, CURLOPT_HTTPGET, ($method == "GET"));
		curl_setopt($curl, CURLOPT_POST, ($method == "POST"));
		if ($method == "POST") curl_setopt($curl, CURLOPT_POSTFIELDS, $params);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		$response = curl_exec($curl);

		if (curl_errno($curl) == 0){
			$response;
		}else{
			$this->ErrorStore('OPENID_CURL', curl_error($curl));
		}
		return $response;
	}
	function HTML2OpenIDServer($content) {
		$get = array();
		
		// Get details of their OpenID server and (optional) delegate
		preg_match_all('/<link[^>]*rel=[\'"]openid.server[\'"][^>]*href=[\'"]([^\'"]+)[\'"][^>]*\/?>/i', $content, $matches1);
		preg_match_all('/<link[^>]*href=\'"([^\'"]+)[\'"][^>]*rel=[\'"]openid.server[\'"][^>]*\/?>/i', $content, $matches2);
		$servers = array_merge($matches1[1], $matches2[1]);
		
		preg_match_all('/<link[^>]*rel=[\'"]openid.delegate[\'"][^>]*href=[\'"]([^\'"]+)[\'"][^>]*\/?>/i', $content, $matches1);
		
		preg_match_all('/<link[^>]*href=[\'"]([^\'"]+)[\'"][^>]*rel=[\'"]openid.delegate[\'"][^>]*\/?>/i', $content, $matches2);
		
		$delegates = array_merge($matches1[1], $matches2[1]);
		
		$ret = array($servers, $delegates);
		return $ret;
	}
	function GetOpenIDServer(){
		$response = $this->CURL_Request($this->openid_url_identity);
		list($servers, $delegates) = $this->HTML2OpenIDServer($response);
		if (count($servers) == 0){
			$this->ErrorStore('OPENID_NOSERVERSFOUND');
			return false;
		}
		if (isset($delegates[0])
		  && ($delegates[0] != "")){
			$this->SetIdentity($delegates[0]);
		}
		$this->SetOpenIDServer($servers[0]);
		return $servers[0];
	}
	function GetRedirectURL(){
		$params = array();
		$params['openid.return_to'] = urlencode($this->URLs['approved']);
		$params['openid.mode'] = 'checkid_setup';
		$params['openid.identity'] = urlencode($this->openid_url_identity);
		$params['openid.trust_root'] = urlencode($this->URLs['trust_root']);
		
		if (isset($this->fields['required'])
		  && (count($this->fields['required']) > 0)) {
			$params['openid.sreg.required'] = implode(',',$this->fields['required']);
		}
		if (isset($this->fields['optional'])
		  && (count($this->fields['optional']) > 0)) {
			$params['openid.sreg.optional'] = implode(',',$this->fields['optional']);
		}
		return $this->URLs['openid_server'] . "?". $this->array2url($params);
	}
	function Redirect(){
		$redirect_to = $this->GetRedirectURL();
		if (headers_sent()){ // Use JavaScript to redirect if content has been previously sent (not recommended, but safe)
			echo '<script language="JavaScript" type="text/javascript">window.location=\'';
			echo $redirect_to;
			echo '\';</script>';
		}else{	// Default Header Redirect
			header('Location: ' . $redirect_to);
		}
	}
	function ValidateWithServer(){
		$params = array(
			'openid.assoc_handle' => urlencode($_GET['openid_assoc_handle']),
			'openid.signed' => urlencode($_GET['openid_signed']),
			'openid.sig' => urlencode($_GET['openid_sig'])
		);
		// Send only required parameters to confirm validity
		$arr_signed = explode(",",str_replace('sreg.','sreg_',$_GET['openid_signed']));
		for ($i=0; $i<count($arr_signed); $i++){
			$s = str_replace('sreg_','sreg.', $arr_signed[$i]);
			$c = $_GET['openid_' . $arr_signed[$i]];
			// if ($c != ""){
				$params['openid.' . $s] = urlencode($c);
			// }
		}
		$params['openid.mode'] = "check_authentication";

		$openid_server = $this->GetOpenIDServer();
		if ($openid_server == false){
			return false;
		}
		$response = $this->CURL_Request($openid_server,'POST',$params);
		$data = $this->splitResponse($response);

		if ($data['is_valid'] == "true") {
			return true;
		}else{
			return false;
		}
	}
}
?>
