<?php

/**
 * GhostChat plugin for Joomla
 *
 * @copyright  (C) 2026 The Chat Widget LLC
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace GhostChat\Plugin\System\GhostChat;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * The Site ID and the one script tag, as plain functions with no Joomla
 * dependency, so they can be tested with PHP alone.
 *
 * The Site ID is public (every page with the chat carries it) and grants
 * no access to a GhostChat account.
 */
final class SiteId
{
    /** The only address this plugin ever prints. */
    public const SCRIPT_URL = 'https://api.ghostchat.dev/widget.js';

    /** Pins the API origin, so the widget still works if an optimiser copies widget.js to the site's own domain. */
    public const API_ORIGIN = 'https://api.ghostchat.dev';

    /** Room for a pasted installation code; a Site ID itself is 24 to 28 characters. */
    public const MAX_INPUT = 2000;

    /** "cl" plus 22 to 26 letters or digits, the rule the WordPress, Craft and Matomo plugins use. */
    private const PATTERN = '/\Acl[a-z0-9]{22,26}\z/i';

    /**
     * Whether the value is a Site ID.
     *
     * @param   mixed  $value  Anything.
     *
     * @return  boolean
     */
    public static function valid($value): bool
    {
        return \is_string($value) && preg_match(self::PATTERN, $value) === 1;
    }

    /**
     * Takes the bare Site ID or the whole installation code
     * (<script ... data-site="cl..."></script>) and returns the Site ID.
     * Null when neither is found, or when the code names more than one
     * Site ID.
     *
     * @param   mixed  $value  What was typed or pasted.
     *
     * @return  string|null
     */
    public static function fromInput($value): ?string
    {
        if (!\is_string($value)) {
            return null;
        }

        $value = trim(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($value === '' || \strlen($value) > self::MAX_INPUT) {
            return null;
        }

        if (self::valid($value)) {
            return $value;
        }

        // A Site ID only mentioned in an HTML comment is not the code.
        $value = preg_replace('/<!--.*?-->/s', '', $value) ?? '';

        preg_match_all('/(?<![A-Za-z0-9_:-])data-site\s*=\s*["\']?\s*(cl[a-z0-9]{22,26})(?![a-z0-9])/i', $value, $matches);
        $found = array_values(array_unique($matches[1]));

        return \count($found) === 1 ? $found[0] : null;
    }

    /**
     * The attributes of the script tag: the same tag the GhostChat
     * dashboard hands out, plus data-api and data-source as the WordPress
     * plugin prints them. Null when nothing may be printed.
     *
     * @param   string|null  $siteId         The Site ID, or null for none.
     * @param   string       $pluginVersion  This plugin's version.
     *
     * @return  array<string, string|boolean>|null
     */
    public static function attributes(?string $siteId, string $pluginVersion): ?array
    {
        if (!self::valid($siteId)) {
            return null;
        }

        return [
            'data-site'        => $siteId,
            // Passive: nothing reads it. A fetch of the page's HTML can tell
            // this plugin from a hand-pasted snippet.
            'data-source'      => 'joomla-' . preg_replace('/[^0-9A-Za-z.+-]/', '', $pluginVersion),
            'data-api'         => self::API_ORIGIN,
            // Keeps minify/combine tools from folding the tag into a bundle
            // and losing data-site.
            'data-no-optimize' => '1',
            'defer'            => true,
        ];
    }
}
