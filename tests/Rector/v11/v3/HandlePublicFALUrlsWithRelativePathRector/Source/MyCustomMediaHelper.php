<?php

declare(strict_types=1);

namespace Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source;

use TYPO3\CMS\Core\Resource\File;
use TYPO3\CMS\Core\Resource\OnlineMedia\Helpers\OnlineMediaHelperInterface;

final class MyCustomMediaHelper implements OnlineMediaHelperInterface
{
    public function getPublicUrl(File $file, $relativeToCurrentScript = false)
    {
        return 'foo';
    }
}
