<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig
        ->ruleWithConfiguration(RenameClassRector::class, [
            'TYPO3\CMS\Backend\Backend\ToolbarItems\ShortcutToolbarItem' => 'TYPO3\CMS\Backend\Backend\ToolbarItems\BookmarkToolbarItem',
            'TYPO3\CMS\Backend\Controller\ShortcutController' => 'TYPO3\CMS\Backend\Controller\BookmarkController',
            'TYPO3\CMS\Core\Service\FlexFormService' => 'TYPO3\CMS\Core\Configuration\FlexForm\FlexFormTools',
            'TYPO3\CMS\Install\Attribute\UpgradeWizard' => 'TYPO3\CMS\Core\Attribute\UpgradeWizard',
            'TYPO3\CMS\Install\Command\LanguagePackCommand' => 'TYPO3\CMS\Core\Command\UpdateLanguagePackCommand',
            'TYPO3\CMS\Install\Service\Event\ModifyLanguagePackRemoteBaseUrlEvent' => 'TYPO3\CMS\Core\Localization\Event\ModifyLanguagePackRemoteBaseUrlEvent',
            'TYPO3\CMS\Install\Service\Event\ModifyLanguagePacksEvent' => 'TYPO3\CMS\Core\Localization\Event\ModifyLanguagePacksEvent',
            'TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate' => 'TYPO3\CMS\Core\Upgrades\AbstractListTypeToCTypeUpdate',
            'TYPO3\CMS\Install\Updates\ChattyInterface' => 'TYPO3\CMS\Core\Upgrades\ChattyInterface',
            'TYPO3\CMS\Install\Updates\ConfirmableInterface' => 'TYPO3\CMS\Core\Upgrades\ConfirmableInterface',
            'TYPO3\CMS\Install\Updates\DatabaseUpdatedPrerequisite' => 'TYPO3\CMS\Core\Upgrades\DatabaseUpdatedPrerequisite',
            'TYPO3\CMS\Install\Updates\ReferenceIndexUpdatedPrerequisite' => 'TYPO3\CMS\Core\Upgrades\ReferenceIndexUpdatedPrerequisite',
            'TYPO3\CMS\Install\Updates\RepeatableInterface' => 'TYPO3\CMS\Core\Upgrades\RepeatableInterface',
            'TYPO3\CMS\Install\Updates\UpgradeWizardInterface' => 'TYPO3\CMS\Core\Upgrades\UpgradeWizardInterface',
            'TYPO3\CMS\Setup\Event\AddJavaScriptModulesEvent' => 'TYPO3\CMS\Backend\Event\AddUserSettingsJavaScriptModulesEvent',
            'TYPO3\CMS\Setup\Form\Element\AvatarElement' => 'TYPO3\CMS\Backend\Form\Element\AvatarElement',
            'TYPO3\CMS\Setup\UserFunctions\UserSettingsItemsProcFunc' => 'TYPO3\CMS\Backend\UserFunctions\UserSettingsItemsProcFunc',
        ]);
};
