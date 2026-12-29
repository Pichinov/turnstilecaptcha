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
 * \file    lib/turnstilecaptchaabout.lib.php
 * \ingroup turnstilecaptcha
 * \brief   Branded "About" page, embedded in the product (autonomous).
 *
 * Copy of the About page of the Pichisoft skeleton for a FREE module: publisher
 * banner, module identity and "where to go next" tiles, without licence status
 * (no guard, no Licence tab) and with the contact page of the site as support.
 * The changelog is NOT duplicated here: it lives on the product page.
 */

/**
 * Base URL of the Pichisoft website, without trailing slash.
 *
 * @return string Website URL
 */
function turnstilecaptchaAboutSiteUrl()
{
	return rtrim(getDolGlobalString('PICHISOFT_SITE_URL', 'https://pichisoft.com'), '/');
}

/**
 * Language segment and localized slug of the product on the website. The site (Polylang)
 * serves French pages under /fr/ with a translated slug, so a French Dolibarr must link to
 * the French product and documentation pages rather than the English ones.
 *
 * @param string $module Module technical name
 * @return array{prefix:string,slug:string} URL prefix ('' or '/fr') and localized slug
 */
function turnstilecaptchaAboutLocalized($module)
{
	global $langs;
	$key = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $module));
	$isfr = (is_object($langs) && stripos((string) $langs->defaultlang, 'fr') === 0);
	if ($isfr) {
		// Same slug as the English product page, unless PICHISOFT_<MODULE>_SLUG_FR says otherwise
		return array('prefix' => '/fr', 'slug' => getDolGlobalString('PICHISOFT_'.$key.'_SLUG_FR', turnstilecaptchaAboutProductSlug($module)));
	}
	return array('prefix' => '', 'slug' => turnstilecaptchaAboutProductSlug($module));
}

/**
 * Website of the publisher behind the Pichisoft brand.
 *
 * @return string Website URL
 */
function turnstilecaptchaAboutPublisherUrl()
{
	return rtrim(getDolGlobalString('PICHISOFT_PUBLISHER_URL', 'https://www.pichinov.com'), '/');
}

/**
 * Product page slug of the module (defaults to the technical name).
 *
 * @param string $module Module technical name
 * @return string        Slug
 */
function turnstilecaptchaAboutProductSlug($module)
{
	$const = 'PICHISOFT_'.strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $module)).'_SLUG';
	$slug = getDolGlobalString($const);
	return $slug !== '' ? $slug : $module;
}

/**
 * URL of the product page of the module.
 *
 * @param string $module Module technical name
 * @param string $anchor Optional anchor
 * @return string        Absolute URL
 */
function turnstilecaptchaAboutProductUrl($module, $anchor = '')
{
	$loc = turnstilecaptchaAboutLocalized($module);
	$url = turnstilecaptchaAboutSiteUrl().$loc['prefix'].'/modules/'.rawurlencode($loc['slug']).'/';
	return $anchor === '' ? $url : $url.'#'.$anchor;
}

/**
 * URL of the changelog (a Blocksy product-tab post; anchor built from its id,
 * hence configurable). The French tab is its own post, so the French product page needs
 * its own anchor. See PICHISOFT_CHANGELOG_ANCHOR and PICHISOFT_CHANGELOG_ANCHOR_FR.
 *
 * @param string $module Module technical name
 * @return string        Absolute URL
 */
function turnstilecaptchaAboutChangelogUrl($module)
{
	$loc = turnstilecaptchaAboutLocalized($module);
	if ($loc['prefix'] === '/fr') {
		$anchor = getDolGlobalString('PICHISOFT_CHANGELOG_ANCHOR_FR', 'tab-1755');
	} else {
		$anchor = getDolGlobalString('PICHISOFT_CHANGELOG_ANCHOR', 'tab-1100');
	}
	return turnstilecaptchaAboutProductUrl($module, $anchor);
}

/**
 * Documentation URL, localized: /documentation/<slug>/ (or /fr/documentation/<fr-slug>/ on a
 * French Dolibarr). Overridable with PICHISOFT_<MODULE>_DOC_URL.
 *
 * @param string $module Module technical name
 * @return string        Absolute URL
 */
function turnstilecaptchaAboutDocUrl($module)
{
	$const = 'PICHISOFT_'.strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $module)).'_DOC_URL';
	$url = getDolGlobalString($const);
	if ($url !== '') {
		return $url;
	}
	$loc = turnstilecaptchaAboutLocalized($module);
	return turnstilecaptchaAboutSiteUrl().$loc['prefix'].'/documentation/'.rawurlencode($loc['slug']).'/';
}

/**
 * Print the branded About page. Call between dol_get_fiche_head() and
 * dol_get_fiche_end() so the module keeps its own tabs.
 *
 * @param DoliDB          $db         Database handler
 * @param string          $module     Module technical name (ex: 'turnstilecaptcha')
 * @param DolibarrModules $descriptor Module descriptor (name, version, description)
 * @return void
 */
function turnstilecaptchaPrintAbout($db, $module, $descriptor)
{
	global $langs;

	$langs->loadLangs(array('turnstilecaptcha@turnstilecaptcha'));

	// Marketing display name + translated short description come from the module's own
	// getName()/getDesc() (lang keys Module<id>Name / Module<id>Desc), not the raw technical
	// name and the English descriptor strings — so the About page follows the Dolibarr language.
	$modulelabel = $descriptor->getName();
	if ($modulelabel === '') {
		$modulelabel = $module;
	}
	$moduleversion = empty($descriptor->version) ? '' : (string) $descriptor->version;
	$moduledesc = $descriptor->getDesc();

	print turnstilecaptchaAboutStyle();

	print '<div class="psft-about">';

	// --- Publisher banner ---
	print '<div class="psft-hero">';
	// The brand carries the company behind it: Pichisoft is the product line, Pichinov
	// the publisher. Naming both here is what customers check before buying.
	print '<div class="psft-hero-mark">Pichisoft <span class="psft-hero-parent">(Pichinov)</span></div>';
	print '<div class="psft-hero-tag">'.$langs->trans('PichisoftTagline').'</div>';
	print '<p class="psft-hero-pitch">'.$langs->trans('PichisoftPitch').'</p>';
	print '<div class="psft-hero-badges">';
	print '<span class="psft-badge">'.$langs->trans('PichisoftBadgePartner').'</span>';
	print '<span class="psft-badge">'.$langs->trans('PichisoftBadgeOwnTools').'</span>';
	print '<span class="psft-badge">'.$langs->trans('PichisoftBadgeSupport').'</span>';
	print '</div>';
	print '<div class="psft-hero-links">';
	print '<a href="'.dol_escape_htmltag(turnstilecaptchaAboutSiteUrl()).'" target="_blank" rel="noopener">'.$langs->trans('PichisoftAboutSiteLink').' &rarr;</a>';
	print '<a href="'.dol_escape_htmltag(turnstilecaptchaAboutPublisherUrl()).'" target="_blank" rel="noopener">'.$langs->trans('PichisoftAboutPublisherLink').' &rarr;</a>';
	print '</div>';
	print '</div>';

	// --- Module identity (free module: no licence status) ---
	print '<div class="psft-grid">';

	print '<div class="psft-card">';
	print '<div class="psft-card-title">'.$langs->trans('PichisoftAboutModule').'</div>';
	print '<div class="psft-module-name">'.dol_escape_htmltag($modulelabel).'</div>';
	if ($moduledesc !== '') {
		print '<p class="psft-module-desc">'.dol_escape_htmltag($moduledesc).'</p>';
	}
	print '<table class="psft-facts">';
	if ($moduleversion !== '') {
		print '<tr><th>'.$langs->trans('Version').'</th><td>'.dol_escape_htmltag($moduleversion).'</td></tr>';
	}
	// The publisher of the module is the brand, Pichisoft — Pichinov is the company
	// that owns it. Each name links to its own site.
	print '<tr><th>'.$langs->trans('Publisher').'</th><td>';
	print '<a href="'.dol_escape_htmltag(turnstilecaptchaAboutSiteUrl()).'" target="_blank" rel="noopener">Pichisoft</a>';
	print ' (<a href="'.dol_escape_htmltag(turnstilecaptchaAboutPublisherUrl()).'" target="_blank" rel="noopener">Pichinov</a>)';
	print '</td></tr>';
	print '<tr><th>'.$langs->trans('PichisoftAboutLicenseTerms').'</th><td>'.$langs->trans('TurnstileCaptchaAboutTermsValue').'</td></tr>';
	print '</table>';
	print '</div>';

	print '</div>'; // grid

	// --- Where to go next ---
	print '<div class="psft-links">';
	print '<a class="psft-tile" href="'.dol_escape_htmltag(turnstilecaptchaAboutProductUrl($module)).'" target="_blank" rel="noopener">';
	print '<span class="psft-tile-title">'.$langs->trans('PichisoftAboutProductPage').'</span>';
	print '<span class="psft-tile-desc">'.$langs->trans('TurnstileCaptchaAboutProductPageDesc').'</span></a>';

	print '<a class="psft-tile" href="'.dol_escape_htmltag(turnstilecaptchaAboutChangelogUrl($module)).'" target="_blank" rel="noopener">';
	print '<span class="psft-tile-title">'.$langs->trans('PichisoftAboutChangelog').'</span>';
	print '<span class="psft-tile-desc">'.$langs->trans('PichisoftAboutChangelogDesc').'</span></a>';

	print '<a class="psft-tile" href="'.dol_escape_htmltag(turnstilecaptchaAboutDocUrl($module)).'" target="_blank" rel="noopener">';
	print '<span class="psft-tile-title">'.$langs->trans('PichisoftAboutDocumentation').'</span>';
	print '<span class="psft-tile-desc">'.$langs->trans('PichisoftAboutDocumentationDesc').'</span></a>';

	// Free module: no Licence Manager behind it, so support is the contact page of the site
	print '<a class="psft-tile" href="'.dol_escape_htmltag(turnstilecaptchaAboutSiteUrl().turnstilecaptchaAboutLocalized($module)['prefix'].'/contact/').'" target="_blank" rel="noopener">';
	print '<span class="psft-tile-title">'.$langs->trans('PichisoftAboutSupportTile').'</span>';
	print '<span class="psft-tile-desc">'.$langs->trans('TurnstileCaptchaAboutSupportTileDesc').'</span></a>';
	print '</div>';

	// --- Support (email + website contact; the in-ERP form is not embedded) ---
	$supportemail = getDolGlobalString('PICHISOFT_SUPPORT_EMAIL', 'support@pichinov.com');
	print '<div class="psft-support">';
	print '<span class="psft-support-title">'.$langs->trans('PichisoftAboutSupport').'</span> ';
	print $langs->trans('PichisoftAboutSupportText');
	print ' <a href="mailto:'.dol_escape_htmltag($supportemail).'">'.dol_escape_htmltag($supportemail).'</a>';
	print ' &middot; <a href="'.dol_escape_htmltag(turnstilecaptchaAboutSiteUrl().turnstilecaptchaAboutLocalized($module)['prefix'].'/contact/').'" target="_blank" rel="noopener">'.$langs->trans('PichisoftAboutContact').'</a>';
	print '</div>';

	print '</div>'; // about
}

/**
 * Scoped stylesheet (prefixed .psft-, built on Dolibarr CSS variables so it
 * follows the active theme, dark included).
 *
 * @return string HTML style block
 */
function turnstilecaptchaAboutStyle()
{
	return '<style>
.psft-about{max-width:1000px;margin:8px 0 4px;font-size:0.95em;}
.psft-hero{border:1px solid var(--colorborder,#e0e0e0);border-radius:10px;padding:22px 24px;margin-bottom:16px;
	background:linear-gradient(135deg,rgba(0,0,0,0.02),transparent);}
.psft-hero-mark{font-size:1.7em;font-weight:700;letter-spacing:-0.02em;line-height:1.1;}
.psft-hero-parent{font-weight:400;opacity:0.6;}
.psft-hero-tag{font-style:italic;opacity:0.75;margin-top:2px;}
.psft-hero-links{display:flex;flex-wrap:wrap;gap:6px 18px;margin-top:12px;font-size:0.9em;}
.psft-hero-pitch{margin:12px 0 14px;max-width:62ch;line-height:1.55;}
.psft-hero-badges{display:flex;flex-wrap:wrap;gap:8px;}
.psft-badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:0.82em;
	border:1px solid var(--colorborder,#e0e0e0);opacity:0.9;white-space:nowrap;}
.psft-grid{display:flex;flex-wrap:wrap;gap:14px;margin-bottom:16px;}
.psft-card{flex:1 1 300px;border:1px solid var(--colorborder,#e0e0e0);border-radius:10px;padding:18px 20px;}
.psft-card-title{text-transform:uppercase;letter-spacing:0.08em;font-size:0.78em;font-weight:700;opacity:0.6;margin-bottom:10px;}
.psft-module-name{font-size:1.25em;font-weight:700;line-height:1.2;}
.psft-module-desc{margin:8px 0 12px;opacity:0.85;line-height:1.5;}
.psft-facts{width:100%;border-collapse:collapse;}
.psft-facts th{text-align:left;font-weight:500;opacity:0.65;padding:4px 12px 4px 0;vertical-align:top;white-space:nowrap;}
.psft-facts td{padding:4px 0;}
.psft-status{display:inline-block;padding:4px 12px;border-radius:6px;font-weight:600;font-size:0.9em;}
.psft-status-ok{background:rgba(47,125,91,0.12);color:#2f7d5b;}
.psft-status-off{background:rgba(180,83,9,0.12);color:#b45309;}
.psft-status-detail{margin:10px 0 6px;}
.psft-status-note{margin:0 0 6px;opacity:0.75;}
.psft-link{display:inline-block;margin-top:6px;font-weight:600;text-decoration:none;}
.psft-links{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:16px;}
.psft-tile{flex:1 1 220px;display:block;border:1px solid var(--colorborder,#e0e0e0);border-radius:10px;
	padding:14px 16px;text-decoration:none;transition:border-color .15s ease;}
.psft-tile:hover{border-color:var(--colortexttitle,#888);}
.psft-tile-title{display:block;font-weight:700;margin-bottom:3px;}
.psft-tile-desc{display:block;font-size:0.88em;opacity:0.7;line-height:1.4;}
.psft-support{border-top:1px solid var(--colorborder,#e0e0e0);padding-top:12px;opacity:0.9;}
.psft-support-title{font-weight:700;}
@media (max-width:700px){.psft-grid,.psft-links{flex-direction:column;}}
</style>';
}
