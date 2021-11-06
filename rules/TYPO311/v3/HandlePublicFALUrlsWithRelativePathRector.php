<?php

declare(strict_types=1);

namespace Ssch\TYPO3Rector\TYPO311\v3;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * @changelog https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/11.3/Deprecation-94193-PublicUrlWithRelativePathsInFALAPI.html
 * @see \Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\HandlePublicFALUrlsWithRelativePathRectorTest
 */
final class HandlePublicFALUrlsWithRelativePathRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * @var string
     */
    private const FILE_INTERFACE = 'TYPO3\CMS\Core\Resource\FileInterface';

    /**
     * @var string
     */
    private const FOLDER_INTERFACE = 'TYPO3\CMS\Core\Resource\FolderInterface';

    /**
     * @var string
     */
    private const ONLINE_MEDIA_HELPER_INTERFACE = 'TYPO3\CMS\Core\Resource\OnlineMedia\Helpers\OnlineMediaHelperInterface';

    /**
     * @var string
     */
    private const RESOURCE_STORAGE = 'TYPO3\CMS\Core\Resource\ResourceStorage';

    /**
     * @var string
     */
    private const GENERATE_PUBLIC_URL_EVENT = 'TYPO3\CMS\Core\Resource\Event\GeneratePublicUrlForResourceEvent';

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [MethodCall::class];
    }

    /**
     * @param Node\Expr\MethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node->isFirstClassCallable()) {
            return null;
        }

        if ($this->isName($node->name, 'isRelativeToCurrentScript')) {
            return $this->refactorIsRelativeToCurrentScript($node);
        }

        if (! $this->isName($node->name, 'getPublicUrl')) {
            return null;
        }

        return $this->refactorGetPublicUrl($node);
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Migrate public FAL urls with relative paths', [new CodeSample(
            <<<'CODE_SAMPLE'
$foo = $file->getPublicUrl(true);
CODE_SAMPLE
            ,
            <<<'CODE_SAMPLE'
$foo = $file->getPublicUrl();
CODE_SAMPLE
        )]);
    }

    private function refactorGetPublicUrl(MethodCall $methodCall): ?MethodCall
    {
        if ($this->isObjectType($methodCall->var, new ObjectType(self::FILE_INTERFACE))
            || $this->isObjectType($methodCall->var, new ObjectType(self::FOLDER_INTERFACE))
        ) {
            if ($methodCall->args === []) {
                return null;
            }

            $methodCall->args = [];

            return $methodCall;
        }

        if ($this->isObjectType($methodCall->var, new ObjectType(self::ONLINE_MEDIA_HELPER_INTERFACE))
            || $this->isObjectType($methodCall->var, new ObjectType(self::RESOURCE_STORAGE))
        ) {
            if (! isset($methodCall->args[1])) {
                return null;
            }

            unset($methodCall->args[1]);

            return $methodCall;
        }

        return null;
    }

    private function refactorIsRelativeToCurrentScript(MethodCall $methodCall): ?Node
    {
        if (! $this->isObjectType($methodCall->var, new ObjectType(self::GENERATE_PUBLIC_URL_EVENT))) {
            return null;
        }

        return $this->nodeFactory->createFalse();
    }
}
