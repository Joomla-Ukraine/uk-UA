<?php

defined('_JEXEC') or die;

use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Table\Module;
use Joomla\Database\DatabaseAwareInterface;
use Joomla\Database\DatabaseAwareTrait;

return new class implements InstallerScriptInterface, DatabaseAwareInterface {
    use DatabaseAwareTrait;

    public function install(InstallerAdapter $adapter): bool
    {
        $db = $this->getDatabase();
        $module = new Module($db);

        // Joomla has already created an unpublished instance of the module.
        if (!$module->load(['module' => 'mod_joomla_ukraine', 'client_id' => 1])) {
            return false;
        }

        $id = (int) $module->id;
        $adapter->getParent()->pushStep(['type' => 'module', 'id' => $id]);
        $adapter->getParent()->pushStep(['type' => 'menu', 'id' => $id]);

        $module->position = 'cpanel-help';
        $module->published = 1;
        $module->ordering = $module->getNextOrder(
            $db->quoteName('client_id') . ' = 1 AND ' . $db->quoteName('position') . ' = ' . $db->quote($module->position)
        );

        $db->transactionStart();

        try {
            if (!$module->store()) {
                $db->transactionRollback();

                return false;
            }

            // Match the menu assignment used by the core Help Dashboard module.
            $assignment = (object) ['moduleid' => $id, 'menuid' => 0];
            $db->insertObject('#__modules_menu', $assignment);
            $db->transactionCommit();
        } catch (\Throwable $exception) {
            $db->transactionRollback();

            throw new \RuntimeException('Could not publish the Joomla! Ukraine Help module.', 0, $exception);
        }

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
        return true;
    }
};
