<?php
/*
 * Widget tvmovie
 */
class widgettvmovie extends BMPlugin
{
	/*
	* Eigenschaften des Plugins
	*/
	function widgettvmovie()
	{
		$this->name					= 'TV Movie';
		$this->version				= '1.0.5';
		$this->designedfor			= '7.2.0';
		$this->type					= BMPLUGIN_WIDGET;

		$this->author				= 'dotaachen';
		$this->mail					= 'b1g@dotaachen.net';
		$this->web 					= 'http://b1g.dotaachen.net';

		$this->update_url			= 'http://my.b1gmail.com/update_service/';
		$this->website				= 'http://my.b1gmail.com/details/132/';

		$this->admin_pages			= false;

		$this->widgetTitle			= 'TV Movie';
		$this->widgetTemplate		= 'widget.tvmovie.tpl';
		$this->widgetIcon			= 'widget.tvmovie.icon.png';

		$this->widgetPrefs 			= true;
		$this->widgetPrefsWidth		= 300;
		$this->widgetPrefsHeight	= 150;
	}
	
	
	/*
	*  Sprach variablen
	*/
	function OnReadLang(&$lang_user, &$lang_client, &$lang_custom, &$lang_admin, $lang)
	{
		if(strpos($lang, 'deutsch') !== false) {
			$lang_user['tvmovie_error']		= 'Leider konnten keine Daten von TV Movie empfangen werden.';
		} else {
			$lang_user['tvmovie_error']		= 'Error! No data received.';
		}
	}

	/*
	 * isWidgetSuitable
	 */
	function isWidgetSuitable($for)
	{
		return(true);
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

	/*
	 * Wigdet anzeigen
	 */
	function renderWidget()
	{
		global $tpl, $thisUser;

		if(!class_exists('BMHTTP'))
			include(B1GMAIL_DIR . 'serverlib/http.class.php');

		$news		= "";
		$tvmovie 	= $thisUser->getPref('tvmovie');
		
		$show		= $thisUser->getPref('tvmovie_number');
		if(!$show) {
			$show = 7;
		}
		
		$showdes	= true;
		if(!$tvmovie) {
			//Standard
			//$link	= "http://www.tvmovie.de/rss/tvjetzt.xml";
			//$link	= "http://www.tvmovie.de/rss/tv2200.xml";
			//$link	= "http://www.tvmovie.de/rss/tv2015.xml";
			$link	= "http://www.tvmovie.de/rss/tvtipps-spielfilm.xml";
		} else if($tvmovie == "tvjetzt") {
			$link	= "http://www.tvmovie.de/rss/tvjetzt.xml";
		} else if($tvmovie == "tv2200") {
			$link	= "http://www.tvmovie.de/rss/tv2200.xml";
		} else if($tvmovie == "tv2015") {
			$link	= "http://www.tvmovie.de/rss/tv2015.xml";
		} else if($tvmovie == "tvtipps") {
			$link	= "http://www.tvmovie.de/rss/tvtipps-spielfilm.xml";
		}

		$http		= _new('BMHTTP', array($link));
		$result		= $http->DownloadToString();
		$rss		= simplexml_load_string($result);
		if($rss == FALSE || $rss == "" || count($rss) != 1) {
			$tpl->assign('tvmovies_error',	true);		
			return(true);
		}

		for($z=0;$z<$show;$z++)
		{
			if(empty($rss->channel[0]->item[$z])) {
				break;
			}
			$advance					= $rss->channel[0]->item[$z]->enclosure;
			if(empty($advance['url']))
				$advance['url'] 		= "./plugins/templates/images/widget.tvmovie.nopic.png";

			$news[$z]["titel"]			= $this->_utf8($rss->channel[0]->item[$z]->title);
			$news[$z]["description"]	= $this->_utf8($rss->channel[0]->item[$z]->description);
			$news[$z]["pic"]			= $this->_utf8($advance['url']);
			$news[$z]["link"]			= $this->_utf8($rss->channel[0]->item[$z]->link);
			$news[$z]["id"]				= $z;
		}
		$tpl->assign('showdes',		$showdes);
		$tpl->assign('tvmovies',	$news);		
		return(true);
	}

	function renderWidgetPrefs()
	{
		global $tpl, $thisUser;

		if(!isset($_REQUEST['save'])){
			$tpl->assign('tvmovie',				$thisUser->getPref('tvmovie'));
			$tpl->assign('tvmovie_number',		$thisUser->getPref('tvmovie_number'));
			$tpl->display($this->_templatePath('widget.tvmovie.prefs.tpl'));
		} else {
			$thisUser->setPref('tvmovie',			$_REQUEST['tvmovie']);
			$thisUser->setPref('tvmovie_number',	$_REQUEST['tvmovie_number']);
			$this->_closeWidgetPrefs();
		}
	}

	function _utf8($text)
	{
		global $currentCharset;

		if(strtolower($currentCharset) != 'utf-8') {
			return utf8_decode($text);
		}
		return $text;
	}
}
$plugins->registerPlugin('widgettvmovie');
?>