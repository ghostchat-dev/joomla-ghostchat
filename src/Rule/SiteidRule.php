<?php

/**
 * GhostChat plugin for Joomla
 *
 * @copyright  (C) 2026 The Chat Widget LLC
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace GhostChat\Plugin\System\GhostChat\Rule;

use GhostChat\Plugin\System\GhostChat\SiteId;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormRule;
use Joomla\Registry\Registry;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * An empty field turns the chat off. Anything else must be a Site ID by the
 * time it gets here: SiteidFilter has already taken it out of a pasted code.
 */
final class SiteidRule extends FormRule
{
    /**
     * @param   \SimpleXMLElement  $element  The field's XML.
     * @param   mixed              $value    The filtered value.
     * @param   string|null        $group    The field's group.
     * @param   Registry|null      $input    All the submitted data.
     * @param   Form|null          $form     The form.
     *
     * @return  boolean
     */
    public function test(\SimpleXMLElement $element, $value, $group = null, ?Registry $input = null, ?Form $form = null)
    {
        if ($value === null || $value === '') {
            return true;
        }

        return SiteId::valid($value);
    }
}
