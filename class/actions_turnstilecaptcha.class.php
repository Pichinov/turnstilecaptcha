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
 * \file       class/actions_turnstilecaptcha.class.php
 * \ingroup    turnstilecaptcha
 * \brief      Hooks of the module Turnstile Captcha
 */

/**
 * Hooks of the module Turnstile Captcha
 */
class ActionsTurnstilecaptcha
{
	/**
	 * @var DoliDB Database handler
	 */
	public $db;

	/**
	 * @var string Error
	 */
	public $error = '';

	/**
	 * @var string[] Errors
	 */
	public $errors = array();

	/**
	 * @var string[] Warnings (set by the hook manager of Dolibarr 23+: declared, else PHP 8.2+ warns)
	 */
	public $warnings = array();

	/**
	 * @var array<mixed> Results
	 */
	public $results = array();

	/**
	 * @var string HTML
	 */
	public $resprints = '';

	/**
	 * Constructor
	 *
	 * @param	DoliDB	$db		Database handler
	 */
	public function __construct($db)
	{
		$this->db = $db;
	}

	/**
	 * Pages where Dolibarr shows the captcha chosen in its setup but always checks the code of the standard one, so nobody
	 * could pass with another captcha:
	 * - forgotten password (user/passwordforgotten.php), all versions;
	 * - public ticket creation (public/ticket/create_ticket.php) before Dolibarr 23.
	 * The answer of Cloudflare is given to this check: a one-time random code when it is valid, no code at all when it is not.
	 *
	 * @param	array<string,mixed>	$parameters		Parameters (context)
	 * @param	?CommonObject		$object			Object (unused)
	 * @param	?string				$action			Action
	 * @param	HookManager			$hookmanager	Hook manager
	 * @return	int									0 (the page does its action)
	 */
	public function doActions($parameters, &$object, &$action, $hookmanager)
	{
		$contexts = explode(':', (string) ($parameters['context'] ?? ''));
		if (in_array('passwordforgottenpage', $contexts, true) && $action == 'buildnewpassword') {
			dol_include_once('/turnstilecaptcha/lib/turnstilecaptcha.lib.php');
			if (turnstilecaptchaClassicTemplate('passwordforgotten')) {
				return 0;
			}
		} elseif (in_array('publicnewticketcard', $contexts, true) && $action == 'create_ticket' && GETPOST('save', 'alpha')
			&& (int) DOL_VERSION < 23 && getDolGlobalString('MAIN_SECURITY_ENABLECAPTCHA_TICKET')) {
			dol_include_once('/turnstilecaptcha/lib/turnstilecaptcha.lib.php');
		} else {
			return 0;
		}
		if (!turnstilecaptchaSelected() || !turnstilecaptchaReady()) {
			return 0;
		}
		unset($_SESSION['dol_antispam_value'], $_GET['code'], $_POST['code']);
		if (turnstilecaptchaVerify()) {
			$code = bin2hex(random_bytes(16));
			$_SESSION['dol_antispam_value'] = $code;
			$_POST['code'] = $code;
		}
		return 0;
	}
}
