<?php

/**
 * @package     Joomla.Site
 * @subpackage  Templates.ruhepol
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 *
 * Installationsskript: setzt Ruhepol als Standard-Template und legt auf einer
 * frischen Joomla-Installation (noch keine Beiträge) einen Startaufbau an:
 * Beispielseiten, Hauptmenü, Footer-Module, Impressum und Datenschutz.
 * Auf Seiten mit bestehenden Inhalten wird nichts angelegt oder geändert.
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Table\Menu as MenuTable;
use Joomla\CMS\Table\MenuType as MenuTypeTable;
use Joomla\CMS\Table\Module as ModuleTable;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

return new class () implements InstallerScriptInterface {
    private DatabaseInterface $db;

    private array $log = [];

    public function install(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function update(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function uninstall(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function preflight(string $type, InstallerAdapter $adapter): bool
    {
        if ($type !== 'uninstall' && version_compare(JVERSION, '5.0.0', '<')) {
            Factory::getApplication()->enqueueMessage('Ruhepol benötigt Joomla 5 oder 6.', 'error');

            return false;
        }

        return true;
    }

    public function postflight(string $type, InstallerAdapter $adapter): bool
    {
        if ($type !== 'install') {
            return true;
        }

        $app      = Factory::getApplication();
        $this->db = Factory::getContainer()->get(DatabaseInterface::class);

        try {
            $this->makeDefaultStyle();

            if ($this->countArticles() > 0) {
                $app->enqueueMessage(
                    'Ruhepol ist installiert und als Standard-Template gesetzt. Weil auf dieser Seite schon Beiträge existieren, wurde kein Startaufbau angelegt.',
                    'info'
                );

                return true;
            }

            $this->buildStarter();
            $app->enqueueMessage(
                'Ruhepol ist installiert. Angelegt wurden: ' . implode(', ', $this->log)
                . '. Bitte Impressum und Datenschutz mit eigenen Texten füllen und unter System → Site-Template-Stile → Ruhepol Logo und Hero-Bild wählen.',
                'success'
            );
        } catch (\Throwable $e) {
            // Das Template selbst ist installiert, nur der Startaufbau ist unvollständig.
            $app->enqueueMessage(
                'Ruhepol ist installiert, der Startaufbau konnte aber nicht vollständig angelegt werden: ' . $e->getMessage()
                . (empty($this->log) ? '' : ' Bereits angelegt: ' . implode(', ', $this->log) . '.'),
                'warning'
            );
        }

        return true;
    }

    /* ---------- Template-Stil ---------- */

    private function makeDefaultStyle(): void
    {
        $db    = $this->db;
        $query = $db->createQuery()
            ->select($db->quoteName(['id', 'params']))
            ->from($db->quoteName('#__template_styles'))
            ->where($db->quoteName('template') . ' = ' . $db->quote('ruhepol'))
            ->where($db->quoteName('client_id') . ' = 0')
            ->order($db->quoteName('id') . ' ASC');
        $style = $db->setQuery($query, 0, 1)->loadObject();

        if (!$style) {
            return;
        }

        $params = json_decode((string) $style->params, true) ?: [];
        if (empty($params['heroTitle'])) {
            $params['heroTitle'] = "Studio Name\nYoga & Bewegung";
        }

        if (empty($params['heroSubtitle'])) {
            $params['heroSubtitle'] = 'Hier steht euer Leitsatz';
        }

        $db->setQuery(
            $db->createQuery()
                ->update($db->quoteName('#__template_styles'))
                ->set($db->quoteName('home') . ' = ' . $db->quote('0'))
                ->where($db->quoteName('client_id') . ' = 0')
                ->where($db->quoteName('home') . ' = ' . $db->quote('1'))
        )->execute();

        $id     = (int) $style->id;
        $json   = json_encode($params);
        $db->setQuery(
            $db->createQuery()
                ->update($db->quoteName('#__template_styles'))
                ->set($db->quoteName('home') . ' = ' . $db->quote('1'))
                ->set($db->quoteName('params') . ' = :params')
                ->where($db->quoteName('id') . ' = :id')
                ->bind(':params', $json)
                ->bind(':id', $id, ParameterType::INTEGER)
        )->execute();
    }

    private function countArticles(): int
    {
        $db = $this->db;

        return (int) $db->setQuery(
            $db->createQuery()->select('COUNT(*)')->from($db->quoteName('#__content'))
        )->loadResult();
    }

    /* ---------- Startaufbau ---------- */

    private function buildStarter(): void
    {
        $catId = $this->uncategorisedId();

        $ids = [];
        foreach ($this->articles() as $key => $article) {
            $ids[$key] = $this->createArticle($article['title'], $key, $article['text'], $catId);
        }
        $this->log[] = \count($ids) . ' Beispielseiten';

        // Button auf der Startseite auf die Angebote-Seite zeigen lassen
        $db       = $this->db;
        $wid      = $ids['willkommen'];
        $from     = 'view=article&amp;id=0"';
        $to       = 'view=article&amp;id=' . $ids['angebote'] . '"';
        $db->setQuery(
            $db->createQuery()
                ->update($db->quoteName('#__content'))
                ->set($db->quoteName('introtext') . ' = REPLACE(' . $db->quoteName('introtext') . ', :from, :to)')
                ->where($db->quoteName('id') . ' = :id')
                ->bind(':from', $from)
                ->bind(':to', $to)
                ->bind(':id', $wid, ParameterType::INTEGER)
        )->execute();

        // Hauptmenü: vorhandenes Hauptmenü der frischen Installation nutzen
        $mainMenu = $this->existingMenutype('mainmenu') ? 'mainmenu' : $this->createMenuType('ruhepol-main', 'Hauptmenü');
        $this->setHomeItem($mainMenu, $ids['willkommen']);
        foreach (['angebote' => 'Angebote', 'termine' => 'Termine', 'ueber-uns' => 'Über uns', 'kontakt' => 'Kontakt'] as $alias => $title) {
            $this->createArticleItem($mainMenu, $title, $alias, $ids[$alias]);
        }
        $this->log[] = 'Hauptmenü';

        $legal = $this->createMenuType('ruhepol-legal', 'Rechtliches');
        $this->createArticleItem($legal, 'Impressum', 'impressum', $ids['impressum']);
        $this->createArticleItem($legal, 'Datenschutz', 'datenschutz', $ids['datenschutz']);

        $social = $this->createMenuType('ruhepol-social', 'Soziale Medien');
        $this->createUrlItem($social, 'Facebook', 'facebook', 'https://www.facebook.com/');
        $this->createUrlItem($social, 'Instagram', 'instagram', 'https://www.instagram.com/');
        $this->log[] = 'Menüs „Rechtliches“ und „Soziale Medien“';

        // Module der frischen Installation in der Seitenleiste ausblenden (Hauptmenü, Login)
        $this->unpublishSidebarModules();

        $this->createModule('Hauptmenü', 'menu', 'mod_menu', 0, $this->menuParams($mainMenu));
        $this->createModule('Direktlinks', 'footer-1', 'mod_menu', 1, $this->menuParams($mainMenu));
        $this->createModule('Kontaktiere uns', 'footer-2', 'mod_custom', 1, ['prepare_content' => 0, 'layout' => '_:default'], $this->contactHtml());
        $this->createModule('Soziale Medien', 'footer-3', 'mod_menu', 1, $this->menuParams($social));
        $this->createModule('Rechtliches', 'footer-legal', 'mod_menu', 0, $this->menuParams($legal));
        $this->log[] = '5 Module (Menü, Footer)';
    }

    private function uncategorisedId(): int
    {
        $db = $this->db;
        $id = (int) $db->setQuery(
            $db->createQuery()
                ->select($db->quoteName('id'))
                ->from($db->quoteName('#__categories'))
                ->where($db->quoteName('extension') . ' = ' . $db->quote('com_content'))
                ->where($db->quoteName('published') . ' = 1')
                ->order($db->quoteName('lft') . ' ASC'),
            0,
            1
        )->loadResult();

        if (!$id) {
            throw new \RuntimeException('Keine Beitragskategorie gefunden.');
        }

        return $id;
    }

    private function createArticle(string $title, string $alias, string $html, int $catId): int
    {
        $model = Factory::getApplication()->bootComponent('com_content')->getMVCFactory()
            ->createModel('Article', 'Administrator', ['ignore_request' => true]);

        $data = [
            'id'          => 0,
            'title'       => $title,
            'alias'       => $alias,
            'articletext' => $html,
            'catid'       => $catId,
            'state'       => 1,
            'language'    => '*',
            'access'      => 1,
            'featured'    => 0,
            'attribs'     => [
                'show_title'           => '1',
                'show_author'          => '0',
                'show_category'        => '0',
                'show_parent_category' => '0',
                'show_create_date'     => '0',
                'show_modify_date'     => '0',
                'show_publish_date'    => '0',
                'show_hits'            => '0',
                'show_item_navigation' => '0',
                'show_print_icon'      => '0',
                'show_email_icon'      => '0',
                'show_tags'            => '0',
                'show_vote'            => '0',
            ],
            'metadata'    => ['robots' => '', 'author' => '', 'rights' => ''],
            'images'      => [],
            'urls'        => [],
            'metadesc'    => '',
            'metakey'     => '',
        ];

        if (!$model->save($data)) {
            throw new \RuntimeException('Beitrag „' . $title . '“: ' . $model->getError());
        }

        return (int) $model->getState('article.id');
    }

    private function existingMenutype(string $menutype): bool
    {
        $db = $this->db;

        return (bool) $db->setQuery(
            $db->createQuery()
                ->select('COUNT(*)')
                ->from($db->quoteName('#__menu_types'))
                ->where($db->quoteName('menutype') . ' = :mt')
                ->where($db->quoteName('client_id') . ' = 0')
                ->bind(':mt', $menutype)
        )->loadResult();
    }

    private function createMenuType(string $menutype, string $title): string
    {
        if ($this->existingMenutype($menutype)) {
            return $menutype;
        }

        $table = new MenuTypeTable($this->db);
        $ok    = $table->bind(['menutype' => $menutype, 'title' => $title, 'description' => 'Angelegt vom Template Ruhepol', 'client_id' => 0])
            && $table->check() && $table->store();

        if (!$ok) {
            throw new \RuntimeException('Menü „' . $title . '“: ' . $table->getError());
        }

        return $table->menutype;
    }

    private function contentComponentId(): int
    {
        $db = $this->db;

        return (int) $db->setQuery(
            $db->createQuery()
                ->select($db->quoteName('extension_id'))
                ->from($db->quoteName('#__extensions'))
                ->where($db->quoteName('element') . ' = ' . $db->quote('com_content'))
                ->where($db->quoteName('type') . ' = ' . $db->quote('component'))
        )->loadResult();
    }

    private function setHomeItem(string $menutype, int $articleId): void
    {
        $db   = $this->db;
        $link = 'index.php?option=com_content&view=article&id=' . $articleId;

        $homeId = (int) $db->setQuery(
            $db->createQuery()
                ->select($db->quoteName('id'))
                ->from($db->quoteName('#__menu'))
                ->where($db->quoteName('client_id') . ' = 0')
                ->where($db->quoteName('home') . ' = 1')
                ->where($db->quoteName('language') . ' = ' . $db->quote('*'))
                ->where($db->quoteName('menutype') . ' = :mt')
                ->bind(':mt', $menutype),
            0,
            1
        )->loadResult();

        if ($homeId) {
            $table = new MenuTable($db);
            $table->load($homeId);
            $table->title        = 'Start';
            $table->link         = $link;
            $table->component_id = $this->contentComponentId();
            $table->params       = '{"show_page_heading":"0"}';

            if (!$table->check() || !$table->store()) {
                throw new \RuntimeException('Startseite: ' . $table->getError());
            }

            return;
        }

        $this->createArticleItem($menutype, 'Start', 'start', $articleId, true);
    }

    private function createArticleItem(string $menutype, string $title, string $alias, int $articleId, bool $home = false): void
    {
        $this->createItem([
            'menutype'     => $menutype,
            'title'        => $title,
            'alias'        => $alias,
            'link'         => 'index.php?option=com_content&view=article&id=' . $articleId,
            'type'         => 'component',
            'component_id' => $this->contentComponentId(),
            'home'         => $home ? 1 : 0,
            'params'       => '{"show_page_heading":"0"}',
        ]);
    }

    private function createUrlItem(string $menutype, string $title, string $alias, string $url): void
    {
        $this->createItem([
            'menutype'     => $menutype,
            'title'        => $title,
            'alias'        => $alias,
            'link'         => $url,
            'type'         => 'url',
            'component_id' => 0,
            'browserNav'   => 1,
            'params'       => '{"menu_show":1}',
        ]);
    }

    private function createItem(array $data): void
    {
        $table = new MenuTable($this->db);
        $table->setLocation(1, 'last-child');

        $data += [
            'published'         => 1,
            'parent_id'         => 1,
            'level'             => 1,
            'access'            => 1,
            'language'          => '*',
            'client_id'         => 0,
            'browserNav'        => 0,
            'template_style_id' => 0,
            'img'               => ' ',
            'note'              => '',
        ];

        if (!$table->bind($data) || !$table->check() || !$table->store()) {
            throw new \RuntimeException('Menüeintrag „' . $data['title'] . '“: ' . $table->getError());
        }

        $table->rebuildPath($table->id);
    }

    private function unpublishSidebarModules(): void
    {
        $db = $this->db;
        $db->setQuery(
            $db->createQuery()
                ->update($db->quoteName('#__modules'))
                ->set($db->quoteName('published') . ' = 0')
                ->where($db->quoteName('client_id') . ' = 0')
                ->where($db->quoteName('position') . ' = ' . $db->quote('sidebar-right'))
                ->whereIn($db->quoteName('module'), ['mod_menu', 'mod_login'], ParameterType::STRING)
        )->execute();
    }

    private function menuParams(string $menutype): array
    {
        return [
            'menutype'        => $menutype,
            'base'            => '',
            'startLevel'      => 1,
            'endLevel'        => 0,
            'showAllChildren' => 1,
            'layout'          => '_:default',
            'cache'           => 1,
            'cache_time'      => 900,
            'cachemode'       => 'itemid',
            'module_tag'      => 'div',
            'header_tag'      => 'h3',
            'style'           => '0',
        ];
    }

    private function createModule(string $title, string $position, string $module, int $showTitle, array $params, string $content = ''): void
    {
        $table = new ModuleTable($this->db);
        $data  = [
            'title'     => $title,
            'note'      => 'Ruhepol',
            'content'   => $content,
            'position'  => $position,
            'published' => 1,
            'module'    => $module,
            'access'    => 1,
            'showtitle' => $showTitle,
            'params'    => $params,
            'client_id' => 0,
            'language'  => '*',
        ];

        if (!$table->bind($data) || !$table->check() || !$table->store()) {
            throw new \RuntimeException('Modul „' . $title . '“: ' . $table->getError());
        }

        // Auf allen Seiten anzeigen
        $moduleId = (int) $table->id;
        $menuId   = 0;
        $this->db->setQuery(
            $this->db->createQuery()
                ->insert($this->db->quoteName('#__modules_menu'))
                ->columns($this->db->quoteName(['moduleid', 'menuid']))
                ->values(':mid, :menuid')
                ->bind(':mid', $moduleId, ParameterType::INTEGER)
                ->bind(':menuid', $menuId, ParameterType::INTEGER)
        )->execute();
    }

    /* ---------- Platzhalter-Inhalte ---------- */

    private function contactHtml(): string
    {
        return '<p>Telefon: 01234 567890</p>'
            . '<p><a href="https://wa.me/491234567890">WhatsApp</a></p>'
            . '<p>E-Mail:<br><a href="mailto:info@example.com">info@example.com</a></p>';
    }

    private function articles(): array
    {
        $hint = '<p><em>Platzhaltertext: bitte durch eigene Inhalte ersetzen.</em></p>';

        return [
            'willkommen' => [
                'title' => 'Willkommen',
                'text'  => '<div class="rp-cols"><div>'
                    . '<h2>Ankommen und durchatmen</h2>'
                    . '<p>Hier stellt sich das Studio in wenigen Absätzen vor: wer ihr seid, was euch wichtig ist und für wen euer Angebot gedacht ist.</p>'
                    . '<p>Betonungen setzt ihr <strong>fett</strong> statt farbig, so bleibt das Schriftbild ruhig.</p>'
                    . '<p>Ein zweiter Absatz kann erzählen, wie eine Stunde abläuft, welche Räume es gibt oder was Neue mitbringen sollten.</p>'
                    . '<p><a class="btn btn-primary" href="index.php?option=com_content&amp;view=article&amp;id=0">Zu den Angeboten</a></p>'
                    . '</div><div><p>Hier ein Foto im Hochformat einfügen (Bild-Button im Editor).</p></div></div>' . $hint,
            ],
            'angebote' => [
                'title' => 'Angebote',
                'text'  => '<h2>Was euch bei uns erwartet</h2><p>Beschreibung des Angebots: Inhalt, Dauer, für wen es passt und was man mitbringen sollte.</p>'
                    . '<h2>Kurse</h2><p>Ein weiterer Abschnitt mit eigener Überschrift.</p>'
                    . '<h2>Workshops</h2><p>Einmalige Termine mit eigenem Thema, zum Beispiel am Wochenende.</p>' . $hint,
            ],
            'termine' => [
                'title' => 'Termine',
                'text'  => '<h2>Räumlichkeiten und Termine</h2><p>Studio, Musterstraße 1, 12345 Musterstadt</p><hr>'
                    . '<p>Hier stehen eure Termine oder ein eingebundenes Buchungs-Modul.</p>' . $hint,
            ],
            'ueber-uns' => [
                'title' => 'Über uns',
                'text'  => '<h2>Über mich</h2><p>Platz für die persönliche Geschichte: Ausbildung, Weg zum Yoga oder zur Physiotherapie, was dich antreibt.</p>'
                    . '<h3>Ausbildungen</h3><p>Liste der Qualifikationen.</p>' . $hint,
            ],
            'kontakt' => [
                'title' => 'Kontakt',
                'text'  => '<h2>So erreichst du uns</h2><p>Studio Name<br>Musterstraße 1<br>12345 Musterstadt</p>'
                    . '<p>Telefon: 01234 567890<br>E-Mail: info@example.com</p>' . $hint,
            ],
            'impressum' => [
                'title' => 'Impressum',
                'text'  => '<p><strong>Bitte hier das eigene Impressum einfügen.</strong> Ein Impressum ist für geschäftliche Websites in Deutschland Pflicht.</p>',
            ],
            'datenschutz' => [
                'title' => 'Datenschutz',
                'text'  => '<p><strong>Bitte hier die eigene Datenschutzerklärung einfügen.</strong></p><p>Hinweis für die Erklärung: Das Template Ruhepol lädt keine Schriften oder Skripte von fremden Servern.</p>',
            ],
        ];
    }
};
