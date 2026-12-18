<?php

/**
 * Ruhepol für Helix Ultimate: Installationsskript
 *
 * Übernimmt beim Installieren oder Aktualisieren die Module aus den Ruhepol-Positionen
 * in die passenden Helix-Positionen, indem es sie KOPIERT. Die Originale in den
 * Ruhepol-Positionen bleiben unverändert, so dass Ruhepol jederzeit wieder als
 * Standard gesetzt werden kann.
 *
 * Es wird nur kopiert, wenn in keiner der Helix-Zielpositionen schon ein Modul liegt.
 * Ein zweiter Lauf (z. B. bei einem Update) legt also nichts doppelt an.
 *
 * @license GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Table\Module as ModuleTable;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

return new class () implements InstallerScriptInterface {
    /** Ruhepol-Position => Helix-Position */
    private const MAP = [
        'footer-1'      => 'bottom1',
        'footer-2'      => 'bottom2',
        'footer-3'      => 'bottom3',
        'footer-4'      => 'bottom4',
        'footer-legal'  => 'footer2',
        'sidebar-right' => 'right',
        'main-top'      => 'content-top',
        'main-bottom'   => 'content-bottom',
        'breadcrumbs'   => 'breadcrumb',
    ];

    private const NOTE = 'Kopie für Helix (Ruhepol-Migration)';

    private DatabaseInterface $db;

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
        return true;
    }

    public function postflight(string $type, InstallerAdapter $adapter): bool
    {
        if (!in_array($type, ['install', 'update', 'discover_install'], true)) {
            return true;
        }

        $app      = Factory::getApplication();
        $this->db = Factory::getContainer()->get(DatabaseInterface::class);

        try {
            if ($this->countModules(array_values(self::MAP)) > 0) {
                $app->enqueueMessage(
                    'Ruhepol für Helix: In den Helix-Positionen liegen schon Module. Es wurde nichts kopiert.',
                    'info'
                );

                return true;
            }

            $copied = 0;

            foreach (self::MAP as $from => $to) {
                foreach ($this->moduleIds($from) as $id) {
                    $copied += $this->copyModule($id, $to) ? 1 : 0;
                }
            }

            $logo = $this->footerLogoModule() ? ' und ein Footer-Logo-Modul angelegt' : '';

            if ($copied === 0 && $logo === '') {
                $app->enqueueMessage('Ruhepol für Helix: Keine Ruhepol-Module zum Kopieren gefunden.', 'info');

                return true;
            }

            $app->enqueueMessage(
                sprintf(
                    'Ruhepol für Helix: %d Module in die Helix-Positionen kopiert%s. Die Originale für Ruhepol bleiben unverändert.',
                    $copied,
                    $logo
                ),
                'message'
            );
        } catch (\Throwable $e) {
            // Die Migration ist ein Zusatz; die Installation selbst soll nicht scheitern.
            $app->enqueueMessage('Ruhepol für Helix: Module konnten nicht kopiert werden: ' . $e->getMessage(), 'warning');
        }

        return true;
    }

    private function countModules(array $positions): int
    {
        $query = $this->db->getQuery(true)
            ->select('COUNT(*)')
            ->from($this->db->quoteName('#__modules'))
            ->where($this->db->quoteName('client_id') . ' = 0')
            ->where($this->db->quoteName('published') . ' IN (0, 1)')
            ->whereIn($this->db->quoteName('position'), $positions, ParameterType::STRING);

        return (int) $this->db->setQuery($query)->loadResult();
    }

    /** @return int[] */
    private function moduleIds(string $position): array
    {
        $query = $this->db->getQuery(true)
            ->select($this->db->quoteName('id'))
            ->from($this->db->quoteName('#__modules'))
            ->where($this->db->quoteName('client_id') . ' = 0')
            ->where($this->db->quoteName('published') . ' IN (0, 1)')
            ->where($this->db->quoteName('position') . ' = :pos')
            ->bind(':pos', $position)
            ->order($this->db->quoteName('ordering') . ' ASC');

        return array_map('intval', $this->db->setQuery($query)->loadColumn() ?: []);
    }

    private function copyModule(int $id, string $position): bool
    {
        $source = new ModuleTable($this->db);

        if (!$source->load($id)) {
            return false;
        }

        $data = $source->getProperties();
        unset($data['id'], $data['asset_id'], $data['checked_out'], $data['checked_out_time']);
        $data['position'] = $position;
        $data['note']     = self::NOTE;

        $copy = new ModuleTable($this->db);

        if (!$copy->bind($data) || !$copy->check() || !$copy->store()) {
            return false;
        }

        $this->copyMenuAssignment($id, (int) $copy->id);

        return true;
    }

    private function copyMenuAssignment(int $from, int $to): void
    {
        $query = $this->db->getQuery(true)
            ->select($this->db->quoteName('menuid'))
            ->from($this->db->quoteName('#__modules_menu'))
            ->where($this->db->quoteName('moduleid') . ' = :id')
            ->bind(':id', $from, ParameterType::INTEGER);

        foreach ($this->db->setQuery($query)->loadColumn() ?: [] as $menuId) {
            $row = (object) ['moduleid' => $to, 'menuid' => (int) $menuId];
            $this->db->insertObject('#__modules_menu', $row);
        }
    }

    /**
     * Ruhepol zeigt das Footer-Logo aus den Template-Einstellungen in der vierten
     * Footer-Spalte, wenn dort kein Modul liegt. Helix kennt das nicht, deshalb wird
     * dafür ein Modul „Eigener Inhalt“ in bottom4 angelegt (Logo 150 px breit).
     */
    private function footerLogoModule(): bool
    {
        if ($this->countModules(['footer-4', 'bottom4']) > 0) {
            return false;
        }

        $query = $this->db->getQuery(true)
            ->select($this->db->quoteName('params'))
            ->from($this->db->quoteName('#__template_styles'))
            ->where($this->db->quoteName('client_id') . ' = 0')
            ->where($this->db->quoteName('template') . ' = ' . $this->db->quote('ruhepol'))
            ->order($this->db->quoteName('home') . ' DESC, ' . $this->db->quoteName('id') . ' ASC');

        $params = json_decode((string) $this->db->setQuery($query, 0, 1)->loadResult(), true) ?: [];
        $mode   = $params['footerLogo'] ?? 'same';

        if ($mode === 'none') {
            return false;
        }

        $image = (string) ($mode === 'own' ? ($params['footerLogoFile'] ?? '') : ($params['logoFile'] ?? ''));
        $image = preg_replace('/#.*$/', '', $image);

        if ($image === '' || !preg_match('/^[A-Za-z0-9_\-\/\.]+$/', $image)) {
            return false;
        }

        $module = new ModuleTable($this->db);
        $data   = [
            'title'     => 'Footer-Logo',
            'note'      => self::NOTE,
            'content'   => '<p><img src="' . htmlspecialchars($image, ENT_QUOTES, 'UTF-8') . '" alt="" width="150"></p>',
            'position'  => 'bottom4',
            'module'    => 'mod_custom',
            'published' => 1,
            'access'    => 1,
            'showtitle' => 0,
            'params'    => '{"prepare_content":"0","layout":"_:default","moduleclass_sfx":"","cache":"1","cache_time":"900","cachemode":"static","module_tag":"div","bootstrap_size":"0","header_tag":"h3","header_class":"","style":"0"}',
            'client_id' => 0,
            'language'  => '*',
        ];

        if (!$module->bind($data) || !$module->check() || !$module->store()) {
            return false;
        }

        $row = (object) ['moduleid' => (int) $module->id, 'menuid' => 0];
        $this->db->insertObject('#__modules_menu', $row);

        return true;
    }
};
