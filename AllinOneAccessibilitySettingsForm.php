<?php

/** * @file plugins/generic/allinoneaccessibility/AllinOneAccessibilitySettingsForm.php
 * * Copyright (c) 2025 skynettechnologies.development
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 * * * @class AllinOneAccessibilitySettingsForm
 * * * @ingroup plugins_generic_allinoneaccessibility
 * * * @brief Quick Web Accessibility Implementation with All In One Accessibility! plugin settings
 */

namespace APP\plugins\generic\allinoneaccessibility;

use APP\template\TemplateManager;
use PKP\form\Form;

class AllinOneAccessibilitySettingsForm extends Form
{
    /** @var int */ public $_journalId;
    /** @var object */ public $_plugin;
    /** * Constructor * * @param AllinOneAccessibilityPlugin $plugin * @param int $journalId */

    public function __construct($plugin, $journalId)
    {
        $this->_journalId = $journalId;
        $this->_plugin = $plugin;
        parent::__construct($plugin->getTemplateResource('settingsForm.tpl'));
        $this->addCheck(new \PKP\form\validation\FormValidator($this, 'allinoneaccessibilitySiteId', 'required', 'plugins.generic.allinoneaccessibility.manager.settings.allinoneaccessibilitySiteIdRequired'));
        $this->addCheck(new \PKP\form\validation\FormValidatorPost($this));
        $this->addCheck(new \PKP\form\validation\FormValidatorCSRF($this));
    }

    /** * Initialize form data. */
    public function initData()
    {
        $this->_data = ['allinoneaccessibilitySiteId' => $this->_plugin->getSetting($this->_journalId, 'allinoneaccessibilitySiteId'),];

    }

    /** * Assign form data to user-submitted data. */
    public function readInputData()
    {
        $this->readUserVars(['allinoneaccessibilitySiteId']);
    }

    /** * @copydoc Form::fetch() * * @param null|mixed $template */
    public function fetch($request, $template = null, $display = false)
    {
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign('pluginName', $this->_plugin->getName());
        return parent::fetch($request, $template, $display);
    }

    /** * @copydoc Form::execute() */
    public function execute(...$functionArgs)
    {
        $this->_plugin->updateSetting($this->_journalId, 'allinoneaccessibilitySiteId', trim($this->getData('allinoneaccessibilitySiteId'), "\"\';"), 'string');
        parent::execute(...$functionArgs);
    }
}

if (!PKP_STRICT_MODE) {
    class_alias('\APP\plugins\generic\allinoneaccessibility\AllinOneAccessibilitySettingsForm', '\AllinOneAccessibilitySettingsForm');
}
