<?php
/* Copyright (C) 2026 Pichinov <contact@pichinov.com>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file       core/modules/modTurnstileCaptcha.class.php
 * \ingroup    turnstilecaptcha
 * \brief      Description and activation of the module Turnstile Captcha
 */

include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

/**
 * Description and activation class of the module Turnstile Captcha
 */
class modTurnstileCaptcha extends DolibarrModules
{
	/**
	 * Constructor
	 *
	 * @param	DoliDB	$db		Database handler
	 */
	public function __construct($db)
	{
		$this->db = $db;

		// Temporary id (> 500000) of the Pichisoft id table: 194119 belongs to another module
		$this->numero = 500195;
		$this->rights_class = 'turnstilecaptcha';
		$this->family = 'pichisoft';
		$this->familyinfo = array('pichisoft' => array('position' => '001', 'label' => 'Pichisoft (Pichinov)'));
		$this->module_position = '90';
		$this->name = preg_replace('/^mod/i', '', get_class($this));
		$this->description = 'TurnstileCaptchaDescription';
		$this->descriptionlong = 'TurnstileCaptchaDescriptionLong';
		$this->editor_name = 'Pichisoft';
		$this->editor_url = 'https://pichisoft.com';
		$this->version = '1.1.0';
		$this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
		$this->picto = 'pichisoft@turnstilecaptcha';	// Pichisoft lion: img/object_pichisoft.png (Dolibarr <= 24) and img/pichisoft.png (25+)

		$this->module_parts = array(
			'captcha' => 1,								// core/modules/security/captcha/
			'hooks' => array('passwordforgottenpage', 'publicnewticketcard'),	// see class/actions_turnstilecaptcha.class.php
		);

		$this->dirs = array();
		$this->config_page_url = array('setup.php@turnstilecaptcha');
		$this->hidden = false;
		$this->depends = array();
		$this->requiredby = array();
		$this->conflictwith = array();
		$this->langfiles = array('turnstilecaptcha@turnstilecaptcha');
		$this->phpmin = array(7, 4);
		$this->need_dolibarr_version = array(21, 0);	// Captcha handlers exist in the core since Dolibarr 21
		$this->const = array();
		$this->tabs = array();
		$this->dictionaries = array();
		$this->boxes = array();
		$this->cronjobs = array();
		$this->rights = array();
		$this->menu = array();
	}

	/**
	 * Function called when the module is enabled
	 *
	 * @param	string	$options	Options
	 * @return	int					1 if OK, 0 if KO
	 */
	public function init($options = '')
	{
		return $this->_init(array(), $options);
	}

	/**
	 * Function called when the module is disabled. Dolibarr must get its own captcha back: a handler that does not exist
	 * any more would refuse every sign-in.
	 *
	 * @param	string	$options	Options
	 * @return	int					1 if OK, 0 if KO
	 */
	public function remove($options = '')
	{
		global $conf;

		// The entity where the module is disabled, and the value shared by all entities (0): left on, it would point to a
		// handler that this entity does not load any more. Other entities: their own setting is not touched.
		$sql = array("UPDATE ".MAIN_DB_PREFIX."const SET value = 'standard' WHERE name = 'MAIN_SECURITY_ENABLECAPTCHA_HANDLER' AND value = 'cfturnstile' AND entity IN (0, ".((int) $conf->entity)."))");
		return $this->_remove($sql, $options);
	}
}
