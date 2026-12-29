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
 * \file       admin/setup.php
 * \ingroup    turnstilecaptcha
 * \brief      Setup of the module Turnstile Captcha
 */

$res = 0;
if (!$res && file_exists(__DIR__.'/../../main.inc.php')) {
	$res = @include __DIR__.'/../../main.inc.php';
}
if (!$res && file_exists(__DIR__.'/../../../main.inc.php')) {
	$res = @include __DIR__.'/../../../main.inc.php';
}
if (!$res) {
	die('Include of main fails');
}

/**
 * @var Conf $conf
 * @var DoliDB $db
 * @var Translate $langs
 * @var User $user
 */

require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
dol_include_once('/turnstilecaptcha/lib/turnstilecaptcha.lib.php');

$langs->loadLangs(array('admin', 'turnstilecaptcha@turnstilecaptcha'));

if (!$user->admin) {
	accessforbidden();
}

$action = GETPOST('action', 'aZ09');
$self = $_SERVER['PHP_SELF'];

// Every action needs the token of the session; the ones that save something must be posted
if ($action !== '' && (!turnstilecaptchaValidActionToken()
	|| (in_array($action, array('save', 'test', 'select', 'unselect'), true) && $_SERVER['REQUEST_METHOD'] !== 'POST'))) {
	setEventMessages($langs->trans('TurnstileCaptchaBadToken'), null, 'errors');
	header('Location: '.$self);
	exit;
}


/*
 * Actions
 */

if ($action == 'save') {
	$sitekey = (string) preg_replace('/[^A-Za-z0-9_-]/', '', GETPOST('sitekey', 'alphanohtml'));
	$secret = trim(GETPOST('secret', 'password'));
	$ok = dolibarr_set_const($db, 'TURNSTILECAPTCHA_SITEKEY', $sitekey, 'chaine', 0, '', $conf->entity) > 0;
	if ($secret !== '') {	// Empty field: the saved key is kept
		$ok = $ok && dolibarr_set_const($db, 'TURNSTILECAPTCHA_SECRET', dolEncrypt($secret), 'chaine', 0, '', $conf->entity) > 0;
	}
	$theme = GETPOST('theme', 'aZ09');
	$size = GETPOST('size', 'aZ09');
	$ok = $ok && dolibarr_set_const($db, 'TURNSTILECAPTCHA_THEME', (in_array($theme, array('light', 'dark'), true) ? $theme : 'auto'), 'chaine', 0, '', $conf->entity) > 0;
	$ok = $ok && dolibarr_set_const($db, 'TURNSTILECAPTCHA_SIZE', (in_array($size, array('compact', 'flexible'), true) ? $size : 'normal'), 'chaine', 0, '', $conf->entity) > 0;
	$ok = $ok && dolibarr_set_const($db, 'TURNSTILECAPTCHA_SENDIP', (string) (GETPOSTINT('sendip') ? 1 : 0), 'chaine', 0, '', $conf->entity) > 0;
	$ok = $ok && dolibarr_set_const($db, 'TURNSTILECAPTCHA_FAILCLOSED', (string) (GETPOSTINT('failclosed') ? 1 : 0), 'chaine', 0, '', $conf->entity) > 0;
	setEventMessages($langs->trans($ok ? 'SetupSaved' : 'Error'), null, $ok ? 'mesgs' : 'errors');
	header('Location: '.$self);
	exit;
}

// Real check, in the browser and with Cloudflare: both keys and the domain name are right
if ($action == 'test') {
	$answer = turnstilecaptchaAsk((string) GETPOST('cf-turnstile-response', 'alphanohtml'));
	if ($answer['status'] == 'ok') {
		dolibarr_set_const($db, 'TURNSTILECAPTCHA_TESTED', turnstilecaptchaKeysPrint(), 'chaine', 0, '', $conf->entity);
		setEventMessages($langs->trans('TurnstileCaptchaTestOk'), null, 'mesgs');
	} else {
		$label = 'TurnstileCaptchaTestRefused';
		if ($answer['status'] == 'unreachable') {
			$label = 'TurnstileCaptchaTestUnreachable';
		} elseif (array_intersect($answer['codes'], array('invalid-input-secret', 'missing-input-secret'))) {
			$label = 'TurnstileCaptchaTestSecret';
		} elseif (in_array('missing-input-response', $answer['codes'], true)) {
			$label = 'TurnstileCaptchaTestNoToken';
		} elseif (in_array('timeout-or-duplicate', $answer['codes'], true)) {
			$label = 'TurnstileCaptchaTestExpired';
		}
		setEventMessages($langs->trans($label).($answer['codes'] ? ' ('.dol_escape_htmltag(implode(', ', $answer['codes'])).')' : ''), null, 'errors');
	}
	header('Location: '.$self);
	exit;
}

if ($action == 'select') {
	if (turnstilecaptchaReady()) {
		dolibarr_set_const($db, 'MAIN_SECURITY_ENABLECAPTCHA_HANDLER', 'cfturnstile', 'chaine', 0, '', $conf->entity);
		setEventMessages($langs->trans('TurnstileCaptchaSelected'), null, 'mesgs');
	} else {
		setEventMessages($langs->trans('TurnstileCaptchaTestFirst'), null, 'errors');
	}
	header('Location: '.$self);
	exit;
}

if ($action == 'unselect') {
	dolibarr_set_const($db, 'MAIN_SECURITY_ENABLECAPTCHA_HANDLER', 'standard', 'chaine', 0, '', $conf->entity);
	setEventMessages($langs->trans('TurnstileCaptchaUnselected'), null, 'mesgs');
	header('Location: '.$self);
	exit;
}

// Captcha on or off, form by form: same settings as Setup > Security > Captcha
if ($action == 'form_on' || $action == 'form_off') {
	$const = GETPOST('form', 'aZ09');
	if ($const !== '' && in_array($const, array_column(turnstilecaptchaForms(), 'const'), true)) {
		$result = dolibarr_set_const($db, $const, ($action == 'form_on' ? '1' : '0'), 'chaine', 0, '', $conf->entity);
		if ($result <= 0) {
			setEventMessages($db->lasterror(), null, 'errors');
		}
	}
	header('Location: '.$self.(GETPOSTINT('page_y') ? '?page_y='.GETPOSTINT('page_y') : ''));
	exit;
}


/*
 * View
 */

$form = new Form($db);
$haskeys = turnstilecaptchaHasKeys();
$ready = turnstilecaptchaReady();
$selected = turnstilecaptchaSelected();

dol_include_once('/turnstilecaptcha/core/modules/modTurnstileCaptcha.class.php');
$descriptor = new modTurnstileCaptcha($db);
$title = $descriptor->getName();	// Every tab of the module shows its name

llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-turnstilecaptcha page-admin_setup');
print load_fiche_titre($title, '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans('BackToModuleList').'</a>', 'title_setup');
print dol_get_fiche_head(turnstilecaptchaAdminPrepareHead(), 'settings', $title, -1, 'fa-key');

if (turnstilecaptchaRescue()) {
	print info_admin($langs->trans('TurnstileCaptchaRescueOn'), 0, 0, '1', 'warning');
}
if (turnstilecaptchaBlockedByCsp()) {
	print info_admin($langs->trans('TurnstileCaptchaCsp'), 0, 0, '1', 'warning');
}
if ($haskeys && turnstilecaptchaIsDemoKey()) {
	print info_admin($langs->trans('TurnstileCaptchaDemoKey'), 0, 0, '1', 'warning');
}
if ($selected && !$ready) {
	print info_admin($langs->trans('TurnstileCaptchaSelectedNotReady'), 0, 0, '1', 'warning');
}

// 1. Keys and options
print '<form method="POST" action="'.dolPrintHTMLForAttribute($self).'">';
print '<input type="hidden" name="token" value="'.newToken().'"><input type="hidden" name="action" value="save">';
print '<div class="div-table-responsive-no-min"><table class="noborder centpercent">';
print '<tr class="liste_titre"><td class="titlefieldmiddle">'.$langs->trans('TurnstileCaptchaStep1').'</td><td></td></tr>';
print '<tr class="oddeven"><td colspan="2"><span class="opacitymedium">'.$langs->trans('TurnstileCaptchaKeysHelp').'</span> <a href="https://dash.cloudflare.com/?to=/:account/turnstile" target="_blank" rel="noopener noreferrer">dash.cloudflare.com</a></td></tr>';
print '<tr class="oddeven"><td><label for="sitekey">'.$langs->trans('TurnstileCaptchaSiteKey').'</label></td>';
print '<td><input type="text" id="sitekey" name="sitekey" class="minwidth400" spellcheck="false" value="'.dolPrintHTMLForAttribute(getDolGlobalString('TURNSTILECAPTCHA_SITEKEY')).'"></td></tr>';
print '<tr class="oddeven"><td><label for="secret">'.$langs->trans('TurnstileCaptchaSecretKey').'</label></td>';
print '<td><input type="password" id="secret" name="secret" class="minwidth400" autocomplete="new-password" placeholder="'.dolPrintHTMLForAttribute(turnstilecaptchaSecret() !== '' ? $langs->transnoentities('TurnstileCaptchaSecretSaved') : '').'"></td></tr>';
print '<tr class="oddeven"><td><label for="theme">'.$langs->trans('TurnstileCaptchaTheme').'</label></td><td>';
print $form->selectarray('theme', array('auto' => $langs->trans('TurnstileCaptchaThemeAuto'), 'light' => $langs->trans('TurnstileCaptchaThemeLight'), 'dark' => $langs->trans('TurnstileCaptchaThemeDark')), getDolGlobalString('TURNSTILECAPTCHA_THEME', 'auto'));
print '</td></tr>';
print '<tr class="oddeven"><td><label for="size">'.$langs->trans('TurnstileCaptchaSize').'</label></td><td>';
print $form->selectarray('size', array('normal' => $langs->trans('TurnstileCaptchaSizeNormal'), 'flexible' => $langs->trans('TurnstileCaptchaSizeFlexible'), 'compact' => $langs->trans('TurnstileCaptchaSizeCompact')), getDolGlobalString('TURNSTILECAPTCHA_SIZE', 'normal'));
print '</td></tr>';
print '<tr class="oddeven"><td>'.$form->textwithpicto('<label for="sendip">'.$langs->trans('TurnstileCaptchaSendIp').'</label>', $langs->trans('TurnstileCaptchaSendIpHelp')).'</td><td>'.$form->selectyesno('sendip', getDolGlobalInt('TURNSTILECAPTCHA_SENDIP'), 1).'</td></tr>';
print '<tr class="oddeven"><td>'.$form->textwithpicto('<label for="failclosed">'.$langs->trans('TurnstileCaptchaFailClosed').'</label>', $langs->trans('TurnstileCaptchaFailClosedHelp')).'</td><td>'.$form->selectyesno('failclosed', getDolGlobalInt('TURNSTILECAPTCHA_FAILCLOSED'), 1).'</td></tr>';
print '</table></div>';
print $form->buttonsSaveCancel('Save', '');
print '</form>';

// 2. Test
print '<div class="div-table-responsive-no-min"><table class="noborder centpercent">';
print '<tr class="liste_titre"><td class="titlefieldmiddle">'.$langs->trans('TurnstileCaptchaStep2').'</td><td></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans('Status').'</td><td>';
if (!$haskeys) {
	print '<span class="opacitymedium">'.$langs->trans('TurnstileCaptchaKeysMissing').'</span>';
} else {
	print dolGetStatus($langs->trans(turnstilecaptchaTested() ? 'TurnstileCaptchaTested' : 'TurnstileCaptchaNotTested'), '', '', (turnstilecaptchaTested() ? 'status4' : 'status1'), 5);
}
print '</td></tr>';
if ($haskeys) {
	print '<tr class="oddeven"><td>'.$langs->trans('TurnstileCaptchaTestHelp').'</td><td>';
	print '<form method="POST" action="'.dolPrintHTMLForAttribute($self).'" id="turnstilecaptcha-test">';
	print '<input type="hidden" name="token" value="'.newToken().'"><input type="hidden" name="action" value="test">';
	print turnstilecaptchaWidget();
	print '<input type="submit" class="button smallpaddingimp" value="'.dolPrintHTMLForAttribute($langs->transnoentities('TurnstileCaptchaTestButton')).'">';
	print '</form></td></tr>';
}
print '</table></div><br>';

// 3. Use in Dolibarr
print '<div class="div-table-responsive-no-min"><table class="noborder centpercent">';
print '<tr class="liste_titre"><td class="titlefieldmiddle">'.$langs->trans('TurnstileCaptchaStep3').'</td><td>'.$langs->trans('TurnstileCaptchaCaptchaUsed').'</td><td class="center width100">'.$langs->trans('TurnstileCaptchaProtected').'</td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans('TurnstileCaptchaChoice').'</td><td colspan="2">';
print '<form method="POST" action="'.dolPrintHTMLForAttribute($self).'" class="inline-block"><input type="hidden" name="token" value="'.newToken().'">';
if ($selected) {
	print dolGetStatus($langs->trans('TurnstileCaptchaOn'), '', '', ($ready ? 'status4' : 'status1'), 5);
	print ' <input type="hidden" name="action" value="unselect"><input type="submit" class="button smallpaddingimp" value="'.dolPrintHTMLForAttribute($langs->transnoentities('TurnstileCaptchaUnselectButton')).'">';
} else {
	print dolGetStatus($langs->trans('TurnstileCaptchaOff'), '', '', 'status5', 5);
	print ' <input type="hidden" name="action" value="select"><input type="submit" class="button smallpaddingimp"'.($ready ? '' : ' disabled').' value="'.dolPrintHTMLForAttribute($langs->transnoentities('TurnstileCaptchaSelectButton')).'">';
}
print '</form></td></tr>';
foreach (turnstilecaptchaForms() as $f) {
	if ($f['module'] !== '' && !isModEnabled($f['module'])) {
		continue;
	}
	$on = ($f['const'] === '' || getDolGlobalString($f['const']));
	$replaced = (!empty($f['template']) && turnstilecaptchaClassicTemplate($f['template']));
	print '<tr class="oddeven"><td>'.$langs->trans($f['label']).'</td><td>';
	if (!$on) {
		print '<span class="opacitymedium">'.$langs->trans('TurnstileCaptchaFormNone').'</span>';
	} elseif ($f['supported'] && !$replaced && $selected && $ready) {
		print img_picto('', 'tick', 'class="pictofixedwidth"').'Turnstile';
	} else {
		print $langs->trans('TurnstileCaptchaFormStandard');
	}
	if ($replaced) {
		print ' '.$form->textwithpicto('', $langs->trans('TurnstileCaptchaFormReplaced'));
	}
	if (!$f['supported']) {
		print ' '.$form->textwithpicto('', $langs->trans('TurnstileCaptchaFormUnsupported'));
	}
	print '</td><td class="center">';
	if ($f['const'] === '') {
		print $form->textwithpicto($langs->trans('TurnstileCaptchaAlways'), $langs->trans('TurnstileCaptchaAlwaysHelp'));
	} else {
		// The name of the form is read with the state, not only "Enabled"
		print '<a class="reposition" href="'.dol_escape_htmltag($self.'?action='.($on ? 'form_off' : 'form_on').'&form='.$f['const'].'&token='.newToken()).'" aria-label="'.dolPrintHTMLForAttribute($langs->transnoentities($f['label']).' : '.$langs->transnoentities($on ? 'Enabled' : 'Disabled')).'">';
		print img_picto($langs->trans($on ? 'Enabled' : 'Disabled'), $on ? 'switch_on' : 'switch_off').'</a>';
	}
	print '</td></tr>';
}
print '</table></div>';
print '<br>'.info_admin($langs->trans('TurnstileCaptchaRescueHelp').'<br>$turnstilecaptcha_rescue = 1;');

print dol_get_fiche_end();

llxFooter();
$db->close();
