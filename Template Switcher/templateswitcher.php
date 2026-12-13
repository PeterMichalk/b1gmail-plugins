<?php
/*
 * Plugin templateswitcher
 */
class templateswitcher extends BMPlugin 
{
	/*
	 * Eigenschaften des Plugins
	 */
	function __construct()
	{
		$this->name					= 'Template Switcher';
		$this->version				= '1.0.3';
		$this->designedfor			= '7.3.0';
		$this->type					= BMPLUGIN_DEFAULT;

		$this->author				= 'dotaachen';
		$this->mail					= 'b1g@dotaachen.net';
		$this->web 					= 'http://b1g.dotaachen.net';	

		$this->update_url			= 'http://my.b1gmail.com/update_service/';
		$this->website				= 'http://my.b1gmail.com/details/164/';

		$this->admin_pages			= false;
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
	 *  FileHandler for setcookie
	 */
	function FileHandler($file, $action)
	{
		
		if($file=='index.php' && $_REQUEST['action'] == 'switchtemplate' && isset($_REQUEST['templateswitch']))
		{
			setcookie('bm_template', $_REQUEST['templateswitch'], time()+TIME_ONE_YEAR);
			header('Location: index.php');
			exit();
		}
		
		if($file=='start.php' && $_REQUEST['action'] == 'switchtemplate' && isset($_REQUEST['templateswitch']))
		{
			setcookie('bm_template', $_REQUEST['templateswitch'], time()+TIME_ONE_YEAR);
			header('Location: start.php?sid='.session_id());
			exit();
		}
	}

	/*
	 *  AfterInit
	 */
	function AfterInit()
	{
		global $tpl;
		if(!ADMIN_MODE)
		{
			$this->_switchtemplate();
			$tpl->assign('templateswitch',	$this->_getTemplates());
		}
	}

	function _switchtemplate()
	{
		global $bm_prefs, $tpl;

		if(isset($_SESSION['bm_sessiontemplate']))
		{
			$template_new	= $_SESSION['bm_sessiontemplate'];
			$template_old	= $bm_prefs['template'];
			$templateFolder = B1GMAIL_DIR . 'templates/' . $template_new . '/';

			if(!file_exists($templateFolder))
			{
				$bm_prefs['template'] = $template_old;
			}
			else if(!file_exists($templateFolder . 'cache/'))
			{
				$bm_prefs['template'] = $template_old;
			}
			else if(!is_writeable($templateFolder . 'cache/'))
			{
				$bm_prefs['template'] = $template_old;
			} else {
				$bm_prefs['template'] = $template_new;
			}
			$tpl = _new('Template');
		} else if(isset($_COOKIE['bm_template'])) {
			$template_new	= $_COOKIE['bm_template'];
			$template_old	= $bm_prefs['template'];
			$templateFolder = B1GMAIL_DIR . 'templates/' . $template_new . '/';

			if(!file_exists($templateFolder))
			{
				$bm_prefs['template'] = $template_old;
			}
			else if(!file_exists($templateFolder . 'cache/'))
			{
				$bm_prefs['template'] = $template_old;
			}
			else if(!is_writeable($templateFolder . 'cache/'))
			{
				$bm_prefs['template'] = $template_old;
			} else {
				$bm_prefs['template'] = $template_new;
			}
			$tpl = _new('Template');
		}
	}

	function _getTemplates()
	{
		global $bm_prefs;
		$templates = GetAvailableTemplates();

		$return			= '';
		foreach ($templates as $key => $value)
		{
			if($bm_prefs['template'] == $key)
			{
				$return = $return . '<option selected="selected" value="'.$key.'">'.$value['title'].'</option>';
			} else {
    			$return = $return . '<option value="'.$key.'">'.$value['title'].'</option>';
			}
		}
		return $return;
	}
}
/*
 * register plugin
 */
$plugins->registerPlugin('templateswitcher');
?>
