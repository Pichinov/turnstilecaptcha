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
 * \file       core/modules/security/captcha/modCaptchaCfturnstile.class.php
 * \ingroup    turnstilecaptcha
 * \brief      Captcha "Cloudflare Turnstile" offered in Setup > Security > Captcha
 */

require_once DOL_DOCUMENT_ROOT.'/core/modules/security/captcha/modules_captcha.php';
require_once DOL_DOCUMENT_ROOT.'/core/modules/security/captcha/modCaptchaStandard.class.php';
dol_include_once('/turnstilecaptcha/lib/turnstilecaptcha.lib.php');

/**
 * Cloudflare Turnstile. While the keys are not tested, or in emergency mode, it behaves as the standard captcha.
 */
class modCaptchaCfturnstile extends ModeleCaptcha
{
	/**
	 * @var string ID (value of MAIN_SECURITY_ENABLECAPTCHA_HANDLER)
	 */
	public $id = 'cfturnstile';

	/**
	 * @var string
	 */
	public $picto = 'fa-shield-alt';

	/**
	 * @var int
	 */
	public $position = 40;

	/**
	 * Constructor
	 *
	 * @param	DoliDB		$db		Database handler
	 * @param	Conf		$conf	Configuration
	 * @param	Translate	$langs	Languages
	 * @param	?User		$user	User
	 */
	public function __construct($db, $conf, $langs, $user)
	{
		$this->db = $db;
		$this->conf = $conf;
		$this->langs = $langs;
		$this->user = $user;
	}

	/**
	 * Standard captcha of Dolibarr
	 *
	 * @return	modCaptchaStandard
	 */
	private function standard()
	{
		return new modCaptchaStandard($this->db, $this->conf, $this->langs, $this->user);
	}

	/**
	 * Description
	 *
	 * @return	string
	 */
	public function getDescription()
	{
		global $langs;

		$langs->load('turnstilecaptcha@turnstilecaptcha');
		$out = $langs->trans('TurnstileCaptchaHandler');
		if (!turnstilecaptchaReady()) {
			$out .= '<br><span class="warning">'.$langs->trans('TurnstileCaptchaHandlerNotReady').'</span>';
		}
		return $out.' <a href="'.dol_buildpath('/turnstilecaptcha/admin/setup.php', 1).'">'.$langs->trans('Setup').'</a>';
	}

	/**
	 * Title of the field in the public forms
	 *
	 * @return	string
	 */
	public function getFieldInputTitle()
	{
		return 'SecurityCode';
	}

	/**
	 * Example
	 *
	 * @return	string
	 */
	public function getExample()
	{
		return '<span class="opacitymedium">Cloudflare Turnstile</span>';
	}

	/**
	 * HTML to add in the form
	 *
	 * @param	string	$php_self	URL of the page
	 * @return	string
	 */
	public function getCaptchaCodeForForm($php_self = '')
	{
		if (!turnstilecaptchaReady()) {
			return $this->standard()->getCaptchaCodeForForm($php_self);
		}
		return '<!-- Captcha Turnstile --><div class="trinputlogin"><div class="tagtd tdinputlogin none valignmiddle center">'.turnstilecaptchaWidget().'</div></div>'."\n";
	}

	/**
	 * Check the form sent
	 *
	 * @return	int		0 if KO, 1 if OK
	 */
	public function validateCodeAfterLoginSubmit()
	{
		if (!turnstilecaptchaReady()) {
			return $this->standard()->validateCodeAfterLoginSubmit();
		}
		// Sign-in page replaced by a theme with the standard captcha (the public pages define NOLOGIN)
		if (!defined('NOLOGIN') && GETPOST('actionlogin', 'aZ09') == 'login' && turnstilecaptchaClassicTemplate('login')) {
			return $this->standard()->validateCodeAfterLoginSubmit();
		}
		return turnstilecaptchaVerify() ? 1 : 0;
	}
}
