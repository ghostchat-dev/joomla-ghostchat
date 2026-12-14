<?php

/**
 * GhostChat plugin for Joomla
 *
 * @copyright  (C) 2026 The Chat Widget LLC
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace GhostChat\Plugin\System\GhostChat\Filter;

use GhostChat\Plugin\System\GhostChat\SiteId;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormFilterInterface;
use Joomla\Registry\Registry;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Keeps only the Site ID of a pasted installation code. Input that holds no
 * Site ID is passed on as typed, so SiteidRule can refuse it with a message.
 */
final class SiteidFilter implements FormFilterInterface
{
    /**
     * @param   \SimpleXMLElement  $element  The field's XML.
     * @param   mixed              $value    What was typed or pasted.
     * @param   string|null        $group    The field's group.
     * @param   Registry|null      $input    All the submitted data.
     * @param   Form|null          $form     The form.
     *
     * @return  string
     */
    public function filter(\SimpleXMLElement $element, $value, $group = null, ?Registry $input = null, ?Form $form = null)
    {
        if (!\is_string($value)) {
            return '';
        }

        $value = trim($value);

        if ($value === '') {
            return '';
        }

        return SiteId::fromInput($value) ?? $value;
    }
}
