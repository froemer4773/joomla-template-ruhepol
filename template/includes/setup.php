<?php

/**
 * @package     Joomla.Site
 * @subpackage  Templates.ruhepol
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 *
 * Gemeinsame Vorbereitung für index.php, error.php, offline.php und component.php.
 * Wird mit require innerhalb des Template-Kontexts geladen ($this ist das Dokument).
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;

/** @var \Joomla\CMS\Document\HtmlDocument $this */

$app      = Factory::getApplication();
$wa       = $this->getWebAssetManager();
$params   = $this->params;
$sitename = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');

// Farben aus den Template-Einstellungen, nur gültige Hex-Werte übernehmen
$ruhepolColor = static function ($value, string $fallback): string {
    $value = trim((string) $value);

    return preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value) ? $value : $fallback;
};

$cssVars = [
    '--rp-bg'      => $ruhepolColor($params->get('colorBg'), '#D9D9D9'),
    '--rp-ink'     => $ruhepolColor($params->get('colorText'), '#000000'),
    '--rp-primary' => $ruhepolColor($params->get('colorPrimary'), '#274E13'),
    '--rp-accent'  => $ruhepolColor($params->get('colorAccent'), '#D5A6BD'),
    '--rp-footer'  => $ruhepolColor($params->get('colorFooter'), '#434343'),
    '--rp-logo-h'  => max(32, min(240, (int) $params->get('logoHeight', 96))) . 'px',
    '--rp-hero-h'  => max(200, min(900, (int) $params->get('heroHeight', 540))) . 'px',
];

$inline = ':root{';
foreach ($cssVars as $name => $value) {
    $inline .= $name . ':' . $value . ';';
}
$inline .= '}';

$wa->useStyle('template.active.language')
    ->useStyle('template.user')
    ->useScript('template.active')
    ->useScript('template.user')
    ->addInlineStyle($inline);

// Icons der Joomla-Kernausgaben (z. B. Kontakt, Suche) verzögert laden
$wa->useStyle('fontawesome');
$wa->getAsset('style', 'fontawesome')->setAttribute('rel', 'lazy-stylesheet');

// Favicon: SVG aus dem Template
$this->addHeadLink(HTMLHelper::_('image', 'favicon.svg', '', [], true, 1), 'icon', 'rel', ['type' => 'image/svg+xml']);

// Logo: eigene Datei, sonst Schriftzug, sonst mitgeliefertes Lotus-Logo
$logoFile = (string) $params->get('logoFile', '');

if ($logoFile !== '') {
    $logo = HTMLHelper::_('image', Uri::root(false) . htmlspecialchars($logoFile, ENT_QUOTES), $sitename, ['class' => 'rp-logo', 'loading' => 'eager', 'decoding' => 'async'], false, 0);
} elseif ($params->get('siteTitle')) {
    $logo = '<span class="rp-logo-text">' . htmlspecialchars($params->get('siteTitle'), ENT_COMPAT, 'UTF-8') . '</span>';
} else {
    $logo = HTMLHelper::_('image', 'logo.svg', $sitename, ['class' => 'rp-logo', 'loading' => 'eager', 'decoding' => 'async'], true, 0);
}

// Footer-Logo
$footerLogo = '';
$footerMode = (string) $params->get('footerLogo', 'same');

if ($footerMode === 'own' && $params->get('footerLogoFile')) {
    $footerLogo = HTMLHelper::_('image', Uri::root(false) . htmlspecialchars($params->get('footerLogoFile'), ENT_QUOTES), $sitename, ['class' => 'rp-footer-logo', 'loading' => 'lazy', 'decoding' => 'async'], false, 0);
} elseif ($footerMode === 'same') {
    $footerLogo = $logoFile !== ''
        ? HTMLHelper::_('image', Uri::root(false) . htmlspecialchars($logoFile, ENT_QUOTES), $sitename, ['class' => 'rp-footer-logo', 'loading' => 'lazy', 'decoding' => 'async'], false, 0)
        : HTMLHelper::_('image', 'logo-light.svg', $sitename, ['class' => 'rp-footer-logo', 'loading' => 'lazy', 'decoding' => 'async'], true, 0);
}

$this->setMetaData('viewport', 'width=device-width, initial-scale=1');
