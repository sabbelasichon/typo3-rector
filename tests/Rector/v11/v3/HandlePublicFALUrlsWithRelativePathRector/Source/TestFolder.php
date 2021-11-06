<?php

declare(strict_types=1);

namespace Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source;

use TYPO3\CMS\Core\Resource\Folder;

final class TestFolder extends Folder
{
    public function getPublicUrl($relativeToCurrentScript = false)
    {
        return 'foo';
    }

    public function getSubfolders()
    {
    }

    public function getSubfolder($name)
    {
    }

    public function hasFolder($name)
    {
    }

    public function hasFile($name)
    {
    }

    public function getFile(string $fileName)
    {
    }

    public function rename($newName)
    {
    }

    public function delete()
    {
    }

    public function getModificationTime()
    {
    }

    public function getCreationTime()
    {
    }
}
