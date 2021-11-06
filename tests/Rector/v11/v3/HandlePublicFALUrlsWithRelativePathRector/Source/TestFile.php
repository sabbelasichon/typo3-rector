<?php

declare(strict_types=1);

namespace Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source;

use TYPO3\CMS\Core\Resource\FileInterface;
use TYPO3\CMS\Core\Resource\FolderInterface;
use TYPO3\CMS\Core\Resource\ResourceStorage;

final class TestFile implements FileInterface
{
    public function getPublicUrl($relativeToCurrentScript = false)
    {
        return 'foo';
    }

    public function hasProperty(string $key): bool
    {
    }

    public function getProperty(string $key): mixed
    {
    }

    public function getSize()
    {
    }

    public function getSha1()
    {
    }

    public function getNameWithoutExtension()
    {
    }

    public function getExtension()
    {
    }

    public function getMimeType()
    {
    }

    public function getModificationTime()
    {
    }

    public function getCreationTime()
    {
    }

    public function getContents()
    {
    }

    public function delete()
    {
    }

    public function rename($newName, $conflictMode)
    {
    }

    public function isIndexed()
    {
    }

    public function getForLocalProcessing($writable = true)
    {
    }

    public function toArray()
    {
    }

    public function setContents($contents)
    {
    }

    public function getIdentifier(): string
    {
    }

    public function getName(): string
    {
    }

    public function getStorage(): ResourceStorage
    {
    }

    public function getHashedIdentifier(): string
    {
    }

    public function getParentFolder(): FolderInterface
    {
    }
}
