<?php

/**
 * @package     Joomla.Site
 * @subpackage  Templates.ruhepol
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

/** @var \Joomla\CMS\Document\HtmlDocument $this */

require __DIR__ . '/includes/setup.php';

$input     = $app->getInput();
$option    = $input->getCmd('option', '');
$view      = $input->getCmd('view', '');
$layout    = $input->getCmd('layout', '');
$task      = $input->getCmd('task', '');
$itemid    = $input->getCmd('Itemid', '');
$menu      = $app->getMenu()->getActive();
$pageclass = $menu !== null ? $menu->getParams()->get('pageclass_sfx', '') : '';
$isHome    = $menu !== null && (int) $menu->home === 1;

// Hero: überall, nur Startseite oder aus
$heroMode = (string) $params->get('heroShow', 'all');
$showHero = $this->countModules('hero', true) || $heroMode === 'all' || ($heroMode === 'home' && $isHome);

$heroImage = (string) $params->get('heroImage', '');
$heroStyle = '';

if ($heroImage !== '') {
    $heroUrl   = Uri::root(false) . preg_replace('/#.*$/', '', $heroImage);
    $heroStyle = ' style="--rp-hero-img:url(\'' . htmlspecialchars($heroUrl, ENT_QUOTES, 'UTF-8') . '\')"';
}

$heroTitle    = trim((string) $params->get('heroTitle', ''));
$heroTitle    = $heroTitle !== '' ? nl2br(htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'), false) : $sitename;
$heroSubtitle = htmlspecialchars((string) $params->get('heroSubtitle', ''), ENT_QUOTES, 'UTF-8');
$heroOverlay  = in_array($params->get('heroOverlay', 'light'), ['none', 'light', 'medium'], true) ? $params->get('heroOverlay', 'light') : 'light';

$hasSidebar = $this->countModules('sidebar-right', true);
$footerCols = 0;

foreach (['footer-1', 'footer-2', 'footer-3'] as $pos) {
    $footerCols += $this->countModules($pos, true) ? 1 : 0;
}

$hasFooter4 = $this->countModules('footer-4', true) || $footerLogo !== '';
$footerCols += $hasFooter4 ? 1 : 0;

$copyright = trim((string) $params->get('copyright', ''));
$copyright = $copyright !== ''
    ? htmlspecialchars(str_replace('{year}', date('Y'), $copyright), ENT_QUOTES, 'UTF-8')
    : Text::sprintf('TPL_RUHEPOL_COPYRIGHT_DEFAULT', date('Y'), $sitename);

$bodyClass = 'site ' . $option
    . ' view-' . $view
    . ($layout ? ' layout-' . $layout : ' no-layout')
    . ($task ? ' task-' . $task : ' no-task')
    . ($itemid ? ' itemid-' . $itemid : '')
    . ($isHome ? ' is-home' : '')
    . ($hasSidebar ? ' has-sidebar' : '')
    . ($params->get('imageShadow', 1) ? ' rp-shadows' : '')
    . (in_array($params->get('hidePageTitle', 'none'), ['home', 'all'], true) ? ' rp-hide-title-' . $params->get('hidePageTitle') : '')
    . ($pageclass ? ' ' . htmlspecialchars($pageclass, ENT_QUOTES, 'UTF-8') : '')
    . ($this->direction === 'rtl' ? ' rtl' : '');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="<?php echo $bodyClass; ?>">
    <a class="rp-skip" href="#rp-main"><?php echo Text::_('TPL_RUHEPOL_SKIP_TO_CONTENT'); ?></a>

    <header class="rp-header<?php echo $params->get('stickyHeader') ? ' is-sticky' : ''; ?>">
        <div class="rp-top">
            <a class="rp-brand" href="<?php echo $this->baseurl; ?>/"><?php echo $logo; ?></a>
            <?php if ($this->countModules('menu', true)) : ?>
                <button class="rp-burger" type="button" aria-expanded="false" aria-controls="rp-nav" aria-label="<?php echo Text::_('TPL_RUHEPOL_MENU_TOGGLE'); ?>">
                    <span></span><span></span><span></span>
                </button>
                <nav class="rp-nav" id="rp-nav" aria-label="<?php echo Text::_('TPL_RUHEPOL_MAIN_NAV'); ?>">
                    <jdoc:include type="modules" name="menu" style="none" />
                </nav>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($showHero) : ?>
        <div class="rp-hero rp-overlay-<?php echo $heroOverlay; ?><?php echo $heroImage !== '' ? ' has-image' : ''; ?><?php echo $heroImage !== '' && $params->get('heroFixed', 1) ? ' is-fixed' : ''; ?>"<?php echo $heroStyle; ?>>
            <?php if ($this->countModules('hero', true)) : ?>
                <jdoc:include type="modules" name="hero" style="none" />
            <?php else : ?>
                <div class="rp-hero-inner">
                    <p class="rp-hero-title"><?php echo $heroTitle; ?></p>
                    <?php if ($heroSubtitle !== '') : ?>
                        <p class="rp-hero-sub"><?php echo $heroSubtitle; ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($this->countModules('top-a', true)) : ?>
        <div class="rp-wrap rp-band">
            <jdoc:include type="modules" name="top-a" style="html5" />
        </div>
    <?php endif; ?>

    <div class="rp-wrap rp-body">
        <div class="rp-content">
            <jdoc:include type="modules" name="breadcrumbs" style="none" />
            <jdoc:include type="modules" name="main-top" style="html5" />
            <jdoc:include type="message" />
            <main id="rp-main">
                <jdoc:include type="component" />
            </main>
            <jdoc:include type="modules" name="main-bottom" style="html5" />
        </div>
        <?php if ($hasSidebar) : ?>
            <aside class="rp-sidebar">
                <jdoc:include type="modules" name="sidebar-right" style="html5" />
            </aside>
        <?php endif; ?>
    </div>

    <?php if ($this->countModules('bottom-a', true)) : ?>
        <div class="rp-wrap rp-band">
            <jdoc:include type="modules" name="bottom-a" style="html5" />
        </div>
    <?php endif; ?>

    <footer class="rp-footer">
        <?php if ($footerCols > 0) : ?>
            <div class="rp-footer-cols" style="--rp-cols:<?php echo $footerCols; ?>">
                <?php foreach (['footer-1', 'footer-2', 'footer-3'] as $pos) : ?>
                    <?php if ($this->countModules($pos, true)) : ?>
                        <div class="rp-footer-col">
                            <jdoc:include type="modules" name="<?php echo $pos; ?>" style="html5" />
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($hasFooter4) : ?>
                    <div class="rp-footer-col">
                        <?php if ($this->countModules('footer-4', true)) : ?>
                            <jdoc:include type="modules" name="footer-4" style="html5" />
                        <?php else : ?>
                            <?php echo $footerLogo; ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($this->countModules('footer-legal', true)) : ?>
            <div class="rp-footer-legal">
                <jdoc:include type="modules" name="footer-legal" style="none" />
            </div>
        <?php endif; ?>
        <div class="rp-copy">&copy; <?php echo $copyright; ?></div>
    </footer>

    <jdoc:include type="modules" name="debug" style="none" />
</body>
</html>
