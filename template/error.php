<?php

/**
 * @package     Joomla.Site
 * @subpackage  Templates.ruhepol
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Joomla\CMS\Document\ErrorDocument $this */

require __DIR__ . '/includes/setup.php';

$errorCode = (int) $this->error->getCode();
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="site error-page<?php echo $this->direction === 'rtl' ? ' rtl' : ''; ?>">
    <header class="rp-header">
        <div class="rp-top">
            <a class="rp-brand" href="<?php echo $this->baseurl; ?>/"><?php echo $logo; ?></a>
            <?php if ($this->countModules('menu')) : ?>
                <button class="rp-burger" type="button" aria-expanded="false" aria-controls="rp-nav" aria-label="<?php echo Text::_('TPL_RUHEPOL_MENU_TOGGLE'); ?>">
                    <span></span><span></span><span></span>
                </button>
                <nav class="rp-nav" id="rp-nav" aria-label="<?php echo Text::_('TPL_RUHEPOL_MAIN_NAV'); ?>">
                    <jdoc:include type="modules" name="menu" style="none" />
                </nav>
            <?php endif; ?>
        </div>
    </header>

    <div class="rp-wrap rp-body">
        <div class="rp-content">
            <main id="rp-main">
                <?php if ($this->countModules('error-' . $errorCode)) : ?>
                    <jdoc:include type="message" />
                    <jdoc:include type="modules" name="error-<?php echo $errorCode; ?>" style="none" />
                <?php else : ?>
                    <div class="page-header"><h1><?php echo $errorCode === 404 ? Text::_('JERROR_LAYOUT_PAGE_NOT_FOUND') : Text::_('JERROR_AN_ERROR_HAS_OCCURRED'); ?></h1></div>
                    <jdoc:include type="message" />
                    <div class="rp-error">
                        <p><?php echo Text::_('JERROR_LAYOUT_NOT_ABLE_TO_VISIT'); ?></p>
                        <ul>
                            <li><?php echo Text::_('JERROR_LAYOUT_AN_OUT_OF_DATE_BOOKMARK_FAVOURITE'); ?></li>
                            <li><?php echo Text::_('JERROR_LAYOUT_MISTYPED_ADDRESS'); ?></li>
                            <li><?php echo Text::_('JERROR_LAYOUT_SEARCH_ENGINE_OUT_OF_DATE_LISTING'); ?></li>
                            <li><?php echo Text::_('JERROR_LAYOUT_YOU_HAVE_NO_ACCESS_TO_THIS_PAGE'); ?></li>
                        </ul>
                        <p><a href="<?php echo $this->baseurl; ?>/" class="btn btn-primary"><?php echo Text::_('JERROR_LAYOUT_HOME_PAGE'); ?></a></p>
                        <p class="rp-error-code"><?php echo $errorCode; ?> &middot; <?php echo htmlspecialchars($this->error->getMessage(), ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($this->debug) : ?>
                    <div class="rp-debug"><?php echo $this->renderBacktrace(); ?></div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <footer class="rp-footer">
        <?php if ($this->countModules('footer-legal')) : ?>
            <div class="rp-footer-legal">
                <jdoc:include type="modules" name="footer-legal" style="none" />
            </div>
        <?php endif; ?>
        <div class="rp-copy">&copy; <?php echo date('Y') . ' ' . $sitename; ?></div>
    </footer>
    <jdoc:include type="modules" name="debug" style="none" />
</body>
</html>
