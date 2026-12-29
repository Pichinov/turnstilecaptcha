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
 * \file       lib/turnstilecaptcha.lib.php
 * \ingroup    turnstilecaptcha
 * \brief      Cloudflare Turnstile: keys, widget, verification of the token
 *
 * Settings: TURNSTILECAPTCHA_SITEKEY (public), TURNSTILECAPTCHA_SECRET (encrypted), TURNSTILECAPTCHA_TESTED (print of the
 * keys that passed the test of the setup page), TURNSTILECAPTCHA_THEME, TURNSTILECAPTCHA_SIZE, TURNSTILECAPTCHA_SENDIP,
 * TURNSTILECAPTCHA_FAILCLOSED.
 *
 * Emergency: with "$turnstilecaptcha_rescue = 1;" in conf/conf.php, the standard captcha of Dolibarr comes back.
 */

if (!defined('TURNSTILECAPTCHA_VERIFY_URL')) {
	define('TURNSTILECAPTCHA_VERIFY_URL', 'https://challenges.cloudflare.com/turnstile/v0/siteverify');
}

/**
 * Secret key (decrypted)
 *
 * @return	string
 */
function turnstilecaptchaSecret()
{
	$secret = getDolGlobalString('TURNSTILECAPTCHA_SECRET');
	return $secret === '' ? '' : trim((string) dolDecrypt($secret));
}

/**
 * Both keys are set
 *
 * @return	bool
 */
function turnstilecaptchaHasKeys()
{
	return getDolGlobalString('TURNSTILECAPTCHA_SITEKEY') !== '' && turnstilecaptchaSecret() !== '';
}

/**
 * Print of the current keys, saved once they passed the test
 *
 * @return	string
 */
function turnstilecaptchaKeysPrint()
{
	return hash('sha256', getDolGlobalString('TURNSTILECAPTCHA_SITEKEY').'|'.turnstilecaptchaSecret());
}

/**
 * The current keys passed the test of the setup page
 *
 * @return	bool
 */
function turnstilecaptchaTested()
{
	return turnstilecaptchaHasKeys() && hash_equals(turnstilecaptchaKeysPrint(), getDolGlobalString('TURNSTILECAPTCHA_TESTED'));
}

/**
 * Keys published by Cloudflare for the developers: they always accept, or always refuse, so they protect nothing
 *
 * @return	bool
 */
function turnstilecaptchaIsDemoKey()
{
	return (bool) preg_match('/^[123]x0{10,}/', getDolGlobalString('TURNSTILECAPTCHA_SITEKEY'));
}

/**
 * Emergency switch of conf/conf.php
 *
 * @return	bool
 */
function turnstilecaptchaRescue()
{
	return !empty($GLOBALS['turnstilecaptcha_rescue']);
}

/**
 * Turnstile can be asked to the visitors. If not, the handler uses the standard captcha: the forms are never left without
 * protection and wrong keys cannot lock anybody out.
 *
 * @return	bool
 */
function turnstilecaptchaReady()
{
	return !turnstilecaptchaRescue() && turnstilecaptchaTested();
}

/**
 * Turnstile is the captcha chosen in Dolibarr (Setup > Security > Captcha)
 *
 * @return	bool
 */
function turnstilecaptchaSelected()
{
	return getDolGlobalString('MAIN_SECURITY_ENABLECAPTCHA_HANDLER') === 'cfturnstile';
}

/**
 * The page shown (sign-in, forgotten password) can be replaced by a theme or a module. When the replacing page only knows
 * the standard captcha, this one must be checked: asking Turnstile there would lock everybody out.
 *
 * @param	string	$name	Template: 'login' or 'passwordforgotten'
 * @return	bool			True if the page of a theme or a module forces the standard captcha
 */
function turnstilecaptchaClassicTemplate($name)
{
	global $conf;

	// Same search as Dolibarr
	$file = '';
	if (!empty($conf->modules_parts['tpl'])) {
		foreach (array_merge((array) $conf->modules_parts['tpl'], array('/core/tpl/')) as $dir) {
			$path = dol_buildpath($dir.$name.'.tpl.php');
			if (file_exists($path)) {
				$file = $path;
				break;
			}
		}
	} elseif (file_exists(DOL_DOCUMENT_ROOT.'/theme/'.$conf->theme.'/tpl/'.$name.'.tpl.php')) {
		$file = DOL_DOCUMENT_ROOT.'/theme/'.$conf->theme.'/tpl/'.$name.'.tpl.php';
	}
	if ($file === '') {
		return false;
	}
	$content = (string) file_get_contents($file);
	return strpos($content, 'antispamimage') !== false && strpos($content, 'getCaptchaCodeForForm') === false;
}

/**
 * HTML of the widget. The script of Cloudflare adds the hidden field cf-turnstile-response to the form.
 *
 * @return	string
 */
function turnstilecaptchaWidget()
{
	global $langs;

	$langs->load('turnstilecaptcha@turnstilecaptcha');
	$theme = getDolGlobalString('TURNSTILECAPTCHA_THEME', 'auto');
	$size = getDolGlobalString('TURNSTILECAPTCHA_SIZE', 'normal');
	$lang = strtolower(substr((string) $langs->defaultlang, 0, 2));

	$out = '<div class="cf-turnstile" data-sitekey="'.dolPrintHTMLForAttribute(getDolGlobalString('TURNSTILECAPTCHA_SITEKEY')).'"';
	$out .= ' data-theme="'.(in_array($theme, array('light', 'dark'), true) ? $theme : 'auto').'"';
	$out .= ' data-size="'.(in_array($size, array('compact', 'flexible'), true) ? $size : 'normal').'"';
	$out .= ' data-language="'.(preg_match('/^[a-z]{2}$/', $lang) ? $lang : 'auto').'"></div>';
	// Script blocked (ad blocker, company network): say it, else the visitor only sees a refusal after sending the form
	$out .= '<div class="turnstilecaptcha-error warning" style="display:none">'.$langs->trans('TurnstileCaptchaBlocked').'</div>';
	$out .= '<noscript><div class="warning">'.$langs->trans('TurnstileCaptchaNoScript').'</div></noscript>';
	$out .= '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer';
	$out .= ' onerror="document.querySelectorAll(\'.turnstilecaptcha-error\').forEach(function (e) { e.style.display = \'block\'; })"></script>';
	return $out;
}

/**
 * Ask Cloudflare whether a token is valid
 *
 * @param	string	$token	Token posted by the widget
 * @return	array{status:string,codes:string[]}		status: 'ok', 'refused' or 'unreachable'
 */
function turnstilecaptchaAsk($token)
{
	// A token is accepted only once by Cloudflare: same answer if it is checked twice by the same page
	static $answers = array();

	if ($token === '' || strlen($token) > 2048) {
		return array('status' => 'refused', 'codes' => array('missing-input-response'));
	}
	if (isset($answers[$token])) {
		return $answers[$token];
	}

	$params = array('secret' => turnstilecaptchaSecret(), 'response' => $token);
	if (getDolGlobalInt('TURNSTILECAPTCHA_SENDIP')) {
		$params['remoteip'] = getUserRemoteIP();
	}
	$content = '';
	$error = 'PHP curl library missing';
	if (function_exists('curl_init')) {
		// Not getURLContent(): in debug mode it writes the parameters, so the secret key, in the log
		$ch = curl_init(TURNSTILECAPTCHA_VERIFY_URL);
		$options = array(
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query($params),
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_CONNECTTIMEOUT => 4,
			CURLOPT_TIMEOUT => 8,
		);
		if (getDolGlobalInt('MAIN_PROXY_USE')) {
			$options[CURLOPT_PROXY] = getDolGlobalString('MAIN_PROXY_HOST').':'.getDolGlobalString('MAIN_PROXY_PORT');
			if (getDolGlobalString('MAIN_PROXY_USER')) {
				$options[CURLOPT_PROXYUSERPWD] = getDolGlobalString('MAIN_PROXY_USER').':'.getDolGlobalString('MAIN_PROXY_PASS');
			}
		}
		curl_setopt_array($ch, $options);
		$content = curl_exec($ch);
		$error = 'http '.curl_getinfo($ch, CURLINFO_HTTP_CODE).' '.curl_error($ch);
	}

	// Cloudflare answers in JSON even with an http error (wrong secret key: http 400)
	$data = (is_string($content) ? json_decode($content, true) : null);
	$codes = (is_array($data) && !empty($data['error-codes']) ? array_map('strval', (array) $data['error-codes']) : array());
	if (!is_array($data) || !isset($data['success']) || in_array('internal-error', $codes, true)) {
		dol_syslog('Turnstile: Cloudflare unreachable ('.trim($error).')', LOG_WARNING);
		$answers[$token] = array('status' => 'unreachable', 'codes' => $codes);
	} elseif ($data['success'] === true) {
		$answers[$token] = array('status' => 'ok', 'codes' => array());
	} else {
		dol_syslog('Turnstile: refused ('.implode(', ', $codes).')', LOG_NOTICE);
		$answers[$token] = array('status' => 'refused', 'codes' => $codes);
	}
	return $answers[$token];
}

/**
 * Check the form just sent
 *
 * @return	bool	True if accepted. Cloudflare unreachable: accepted, unless TURNSTILECAPTCHA_FAILCLOSED is on
 */
function turnstilecaptchaVerify()
{
	$answer = turnstilecaptchaAsk((string) GETPOST('cf-turnstile-response', 'alphanohtml'));
	if ($answer['status'] == 'unreachable') {
		return !getDolGlobalInt('TURNSTILECAPTCHA_FAILCLOSED');
	}
	return $answer['status'] == 'ok';
}

/**
 * Tabs of the setup of the module
 *
 * @return	array<int,array<int,string>>
 */
function turnstilecaptchaAdminPrepareHead()
{
	global $langs, $conf;

	$langs->loadLangs(array('turnstilecaptcha@turnstilecaptcha'));

	$h = 0;
	$head = array();

	$head[$h][0] = dol_buildpath('/turnstilecaptcha/admin/setup.php', 1);
	$head[$h][1] = $langs->trans('Settings');
	$head[$h][2] = 'settings';
	$h++;

	$head[$h][0] = dol_buildpath('/turnstilecaptcha/admin/about.php', 1);
	$head[$h][1] = $langs->trans('About');
	$head[$h][2] = 'about';
	$h++;

	complete_head_from_modules($conf, $langs, null, $head, $h, 'turnstilecaptcha@turnstilecaptcha');
	complete_head_from_modules($conf, $langs, null, $head, $h, 'turnstilecaptcha@turnstilecaptcha', 'remove');

	return $head;
}

/**
 * The token sent with an action of the setup page is the one of the session. Checked by the module itself: before
 * Dolibarr 24 the core does not check it for links (GET), so a link could switch the captcha off.
 *
 * @return	bool
 */
function turnstilecaptchaValidActionToken()
{
	$token = GETPOST('token', 'alpha');
	$expected = empty($_SESSION['token']) ? '' : (string) $_SESSION['token'];

	return ($token !== '' && $expected !== '' && hash_equals($expected, $token));
}

/**
 * The Content-Security-Policy forced in Dolibarr blocks the script or the frame of Cloudflare
 *
 * @return	bool
 */
function turnstilecaptchaBlockedByCsp()
{
	$csp = getDolGlobalString('MAIN_SECURITY_FORCECSP');
	if ($csp === '') {
		return false;
	}
	$directives = array();
	foreach (explode(';', strtolower($csp)) as $part) {
		$words = preg_split('/\s+/', trim($part), -1, PREG_SPLIT_NO_EMPTY);
		if ($words) {
			$name = rtrim((string) array_shift($words), ':');
			$directives[$name] = $words;
		}
	}
	// The first directive that exists applies
	foreach (array(array('script-src-elem', 'script-src', 'default-src'), array('frame-src', 'child-src', 'default-src')) as $names) {
		foreach ($names as $name) {
			if (isset($directives[$name])) {
				if (!preg_grep('#^(\*|https:|(https://)?(challenges|\*)\.cloudflare\.com(/.*)?)$#', $directives[$name])) {
					return true;
				}
				break;
			}
		}
	}
	return false;
}

/**
 * Forms of Dolibarr with a captcha in the running version: setting that enables it, module, and whether Dolibarr uses there
 * the captcha chosen in its setup (the others only know the standard captcha, whatever the choice)
 *
 * @return	array<int,array{label:string,const:string,module:string,supported:bool,template?:string}>
 */
function turnstilecaptchaForms()
{
	// since: first version of Dolibarr with a captcha on this form; handler: first version that uses there the chosen
	// captcha (0: never). The public ticket form before 23 is made to work by the hook of the module.
	$forms = array(
		array('label' => 'TurnstileCaptchaFormLogin', 'const' => 'MAIN_SECURITY_ENABLECAPTCHA', 'module' => '', 'since' => 21, 'handler' => 21, 'template' => 'login'),
		array('label' => 'TurnstileCaptchaFormPassword', 'const' => '', 'module' => '', 'since' => 21, 'handler' => 21, 'template' => 'passwordforgotten'),
		array('label' => 'TurnstileCaptchaFormTicket', 'const' => 'MAIN_SECURITY_ENABLECAPTCHA_TICKET', 'module' => 'ticket', 'since' => 21, 'handler' => 21),
		array('label' => 'TurnstileCaptchaFormMember', 'const' => 'MAIN_SECURITY_ENABLECAPTCHA_MEMBER', 'module' => 'member', 'since' => 22, 'handler' => 23),
		array('label' => 'TurnstileCaptchaFormDonation', 'const' => 'MAIN_SECURITY_ENABLECAPTCHA_DONATION', 'module' => 'don', 'since' => 22, 'handler' => 23),
		array('label' => 'TurnstileCaptchaFormRecruitment', 'const' => 'MAIN_SECURITY_ENABLECAPTCHA_RECRUITMENT', 'module' => 'recruitment', 'since' => 23, 'handler' => 23),
		array('label' => 'TurnstileCaptchaFormThirdparty', 'const' => 'MAIN_SECURITY_ENABLECAPTCHA_THIRDPARTY', 'module' => 'societe', 'since' => 22, 'handler' => 0),
		array('label' => 'TurnstileCaptchaFormWebportal', 'const' => 'MAIN_SECURITY_ENABLECAPTCHA_WEBPORTAL', 'module' => 'webportal', 'since' => 24, 'handler' => 0),
	);
	$version = (int) DOL_VERSION;
	$result = array();
	foreach ($forms as $f) {
		if ($version >= $f['since']) {
			$f['supported'] = ($f['handler'] > 0 && $version >= $f['handler']);
			unset($f['since'], $f['handler']);
			$result[] = $f;
		}
	}
	return $result;
}
