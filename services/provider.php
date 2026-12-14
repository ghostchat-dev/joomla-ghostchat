<?php

/**
 * GhostChat plugin for Joomla
 *
 * @copyright  (C) 2026 The Chat Widget LLC
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

use GhostChat\Plugin\System\GhostChat\Extension\GhostChat;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;

return new class () implements ServiceProviderInterface {
    /**
     * Registers the plugin with Joomla's container.
     *
     * @param   Container  $container  The DI container.
     *
     * @return  void
     */
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $config = (array) PluginHelper::getPlugin('system', 'ghostchat');

                // Before Joomla 5.3 the plugin constructor takes the dispatcher first, and
                // passing the config alone there stops every page, the administrator included.
                // 5.3 and later take the config alone (the dispatcher argument is deprecated).
                if (version_compare(JVERSION, '5.3.0', '<')) {
                    $dispatcher = $container->get(DispatcherInterface::class);

                    return new GhostChat($dispatcher, $config);
                }

                return new GhostChat($config);
            }
        );
    }
};
