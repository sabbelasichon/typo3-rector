<?php

declare(strict_types=1);

use PHP_CodeSniffer\Standards\Generic\Sniffs\CodeAnalysis\AssignmentInConditionSniff;
use PhpCsFixer\Fixer\ArrayNotation\ArraySyntaxFixer;
use PhpCsFixer\Fixer\ControlStructure\YodaStyleFixer;
use PhpCsFixer\Fixer\Import\NoUnusedImportsFixer;
use PhpCsFixer\Fixer\Operator\OperatorLinebreakFixer;
use PhpCsFixer\Fixer\Phpdoc\GeneralPhpdocAnnotationRemoveFixer;
use PhpCsFixer\Fixer\Phpdoc\NoSuperfluousPhpdocTagsFixer;
use PhpCsFixer\Fixer\Strict\DeclareStrictTypesFixer;
use Symplify\CodingStandard\Fixer\ArrayNotation\ArrayOpenerAndCloserNewlineFixer;
use Symplify\CodingStandard\Fixer\ArrayNotation\StandaloneLineInMultilineArrayFixer;
use Symplify\CodingStandard\Fixer\LineLength\LineLengthFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
        __DIR__ . '/rules',
        __DIR__ . '/ecs.php',
        __DIR__ . '/rector.php',
        __DIR__ . '/bin',
        __DIR__ . '/config',
        __DIR__ . '/utils',
    ])
    ->withSkip([
        // on php 8.1, it adds space on &$variable
        __DIR__ . '/utils/generator/templates/rules',
        __DIR__ . '/tests/Rector/v12/v0/MigrateBackendModuleRegistrationRector/Assertions',
        __DIR__ . '/tests/Rector/v14/v0/MigrateIpAnonymizationTaskRector/Assertions',
        __DIR__ . '/tests/Rector/v14/v0/MigrateTableGarbageCollectionTaskConfigurationViaGlobalsRector/Assertions',
        AssignmentInConditionSniff::class,
        DeclareStrictTypesFixer::class => ['*/Fixture/*', '*/Assertions/*'],
        LineLengthFixer::class => [
            __DIR__ . '/config/v13/strict-types.php',
            __DIR__ . '/config/v14/strict-types.php',
            __DIR__ . '/config/v14/typo3-140.php',
            __DIR__ . '/rules/TYPO312/v0/MigrateBackendModuleRegistrationRector.php',
        ],
        GeneralPhpdocAnnotationRemoveFixer::class => [__DIR__ . '/rules/TYPO311/v4/RegisterIconToIconFileRector.php'],
    ])
    ->withPreparedSets(psr12: true, common: true, cleanCode: true)
    ->withConfiguredRule(GeneralPhpdocAnnotationRemoveFixer::class, [
        'annotations' => ['throws', 'author', 'package', 'group'],
    ])
    ->withConfiguredRule(NoSuperfluousPhpdocTagsFixer::class, [
        'allow_mixed' => true,
    ])
    ->withConfiguredRule(LineLengthFixer::class, [
        'line_length' => 120,
    ])
    ->withRules([
        NoUnusedImportsFixer::class,
        ArraySyntaxFixer::class,
        StandaloneLineInMultilineArrayFixer::class,
        ArrayOpenerAndCloserNewlineFixer::class,
        DeclareStrictTypesFixer::class,
        YodaStyleFixer::class,
        OperatorLinebreakFixer::class,
    ]);
