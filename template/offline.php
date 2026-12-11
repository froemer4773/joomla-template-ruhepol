<?php

/**
 * @package     Joomla.Site
 * @subpackage  Templates.ruhepol
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\AuthenticationHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

/** @var \Joomla\CMS\Document\HtmlDocument $this */

require __DIR__ . '/includes/setup.php';

$wa->useStyle('template.offline');
$extraButtons = AuthenticationHelper::getLoginButtons('form-login');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="site offline-page">
    <div class="rp-offline">
        <div class="rp-offline-card">
            <div class="rp-brand"><?php echo $logo; ?></div>
            <?php if ($app->get('offline_image')) : ?>
                <?php echo HTMLHelper::_('image', $app->get('offline_image'), $sitename, ['class' => 'rp-offline-img'], false, 0); ?>
            <?php endif; ?>
            <?php if ($app->get('display_offline_message', 1) == 1 && str_replace(' ', '', $app->get('offline_message')) != '') : ?>
                <p class="rp-offline-msg"><?php echo $app->get('offline_message'); ?></p>
            <?php elseif ($app->get('display_offline_message', 1) == 2) : ?>
                <p class="rp-offline-msg"><?php echo Text::_('JOFFLINE_MESSAGE'); ?></p>
            <?php endif; ?>
            <jdoc:include type="message" />
            <form action="<?php echo Route::_('index.php', true); ?>" method="post" id="form-login">
                <fieldset>
                    <label for="username"><?php echo Text::_('JGLOBAL_USERNAME'); ?></label>
                    <input name="username" class="form-control" id="username" type="text" autocomplete="username">
                    <label for="password"><?php echo Text::_('JGLOBAL_PASSWORD'); ?></label>
                    <input name="password" class="form-control" id="password" type="password" autocomplete="current-password">
                    <?php foreach ($extraButtons as $button) :
                        $dataAttributeKeys = array_filter(array_keys($button), static function ($key) {
                            return substr($key, 0, 5) === 'data-';
                        });
                        ?>
                        <button type="button" class="btn btn-secondary <?php echo $button['class'] ?? ''; ?>"
                            <?php foreach ($dataAttributeKeys as $key) : ?>
                                <?php echo $key; ?>="<?php echo $button[$key]; ?>"
                            <?php endforeach; ?>
                            <?php if (!empty($button['onclick'])) : ?>
                                onclick="<?php echo $button['onclick']; ?>"
                            <?php endif; ?>
                            title="<?php echo Text::_($button['label']); ?>" id="<?php echo $button['id']; ?>">
                            <?php if (!empty($button['icon'])) : ?>
                                <span class="<?php echo $button['icon']; ?>"></span>
                            <?php elseif (!empty($button['image'])) : ?>
                                <?php echo $button['image']; ?>
                            <?php elseif (!empty($button['svg'])) : ?>
                                <?php echo $button['svg']; ?>
                            <?php endif; ?>
                            <?php echo Text::_($button['label']); ?>
                        </button>
                    <?php endforeach; ?>
                    <button type="submit" name="Submit" class="btn btn-primary"><?php echo Text::_('JLOGIN'); ?></button>
                    <input type="hidden" name="option" value="com_users">
                    <input type="hidden" name="task" value="user.login">
                    <input type="hidden" name="return" value="<?php echo base64_encode(Uri::base()); ?>">
                    <?php echo HTMLHelper::_('form.token'); ?>
                </fieldset>
            </form>
        </div>
    </div>
</body>
</html>
