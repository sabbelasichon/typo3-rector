<?php

declare(strict_types=1);

namespace Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source;

use TYPO3\CMS\Core\Resource\ResourceStorage;

final class TestResourceStorage extends ResourceStorage
{
    public function getPublicUrl($resourceObject, $relativeToCurrentScript = false)
    {
        return 'foo';
    }
}
