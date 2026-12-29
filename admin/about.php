<?php
/* Copyright (C) 2026 Pichinov <contact@pichinov.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file    admin/about.php
 * \ingroup turnstilecaptcha
 * \brief   About page of module TurnstileCaptcha
 */

// Load Dolibarr environment
$res = 0;
if (!$res && file_exists("../../main.inc.php")) {
	$res = include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) {
	$res = include "../../../main.inc.php";
}
if (!$res) {
	die("Include of main fails");
}

require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
dol_include_once('/turnstilecaptcha/lib/turnstilecaptcha.lib.php');
dol_include_once('/turnstilecaptcha/lib/turnstilecaptchaabout.lib.php');
dol_include_once('/turnstilecaptcha/core/modules/modTurnstileCaptcha.class.php');

// Translations
$langs->loadLangs(array('admin', 'turnstilecaptcha@turnstilecaptcha'));

// Access control
if (!$user->admin) {
	accessforbidden();
}


/*
 * View
 */

$descriptor = new modTurnstileCaptcha($db);

// Every tab of a module shows the module's own name, never a per-page heading
$title = $descriptor->getName();
llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-turnstilecaptcha page-admin_about');

$linkback = '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans("BackToModuleList").'</a>';
print load_fiche_titre($title, $linkback, 'title_setup');

$head = turnstilecaptchaAdminPrepareHead();
print dol_get_fiche_head($head, 'about', $title, -1, 'fa-key');

// Branded About page, embedded in the product (autonomous — no pichisoft base).
turnstilecaptchaPrintAbout($db, 'turnstilecaptcha', $descriptor);

print dol_get_fiche_end();

llxFooter();
$db->close();
