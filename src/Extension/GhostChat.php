<?php

/**
 * GhostChat plugin for Joomla
 *
 * @copyright  (C) 2026 The Chat Widget LLC
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace GhostChat\Plugin\System\GhostChat\Extension;

use GhostChat\Plugin\System\GhostChat\SiteId;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\EventInterface;
use Joomla\Event\SubscriberInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Adds the GhostChat chat to the pages of a Joomla site: one script tag for
 * https://api.ghostchat.dev/widget.js with the site's Site ID.
 *
 * Joomla sends nothing to GhostChat, and the plugin stores nothing but its
 * setting. The administrator, modal windows and non-HTML responses never
 * load the chat.
 */
final class GhostChat extends CMSPlugin implements SubscriberInterface
{
    /** Kept equal to the manifest's version by build.sh. */
    public const VERSION = '0.1.0';

    /** The asset's name in the Web Asset Manager: always the same one, so one tag per page. */
    private const ASSET_NAME = 'plg_system_ghostchat.widget';

    /**
     * @return  array<string, string>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterDispatch' => 'onAfterDispatch',
        ];
    }

    /**
     * Queues the script tag on site pages once the component has run.
     *
     * The generic event type on purpose: Joomla 4 has no AfterDispatchEvent, and a type it
     * can't satisfy would stop every page there, the administrator included.
     *
     * @param   EventInterface  $event  The event.
     *
     * @return  void
     */
    public function onAfterDispatch(EventInterface $event): void
    {
        $app = Factory::getApplication();

        if (!$app->isClient('site')) {
            return;
        }

        $document = $app->getDocument();

        if ($document === null || $document->getType() !== 'html') {
            return;
        }

        // Modal windows and print views would get a second chat inside the page's own.
        if (\in_array($app->getInput()->get('tmpl', '', 'cmd'), ['component', 'raw'], true)) {
            return;
        }

        $attributes = SiteId::attributes(SiteId::fromInput($this->params->get('siteid', '')), self::VERSION);

        if ($attributes === null) {
            return;
        }

        // An empty version keeps Joomla from adding "?<media version>" to the address.
        $document->getWebAssetManager()->registerAndUseScript(self::ASSET_NAME, SiteId::SCRIPT_URL, ['version' => ''], $attributes);
    }
}
