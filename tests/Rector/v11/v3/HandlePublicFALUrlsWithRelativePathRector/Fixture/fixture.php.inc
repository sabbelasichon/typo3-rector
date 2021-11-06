<?php

namespace Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Fixture;

use Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source\MyCustomMediaHelper;
use Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source\TestFile;
use Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source\TestFolder;
use Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source\TestResourceStorage;
use TYPO3\CMS\Core\Resource\Event\GeneratePublicUrlForResourceEvent;
use TYPO3\CMS\Core\Utility\GeneralUtility;

$file = GeneralUtility::makeInstance(TestFile::class);
$foo = $file->getPublicUrl(true);
$fooWithoutArgument = $file->getPublicUrl();

$helper = GeneralUtility::makeInstance(MyCustomMediaHelper::class);
$bar = $helper->getPublicUrl($file, true);
$barWithoutArgument = $helper->getPublicUrl($file);

$folder = GeneralUtility::makeInstance(TestFolder::class);
$baz = $folder->getPublicUrl(true);
$bazWithoutArgument = $folder->getPublicUrl();

$storage = GeneralUtility::makeInstance(TestResourceStorage::class);
$qux = $storage->getPublicUrl($file, true);
$quxWithoutArgument = $storage->getPublicUrl($file);

$event = GeneralUtility::makeInstance(GeneratePublicUrlForResourceEvent::class);
$relative = $event->isRelativeToCurrentScript();

?>
-----
<?php

namespace Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Fixture;

use Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source\MyCustomMediaHelper;
use Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source\TestFile;
use Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source\TestFolder;
use Ssch\TYPO3Rector\Tests\Rector\v11\v3\HandlePublicFALUrlsWithRelativePathRector\Source\TestResourceStorage;
use TYPO3\CMS\Core\Resource\Event\GeneratePublicUrlForResourceEvent;
use TYPO3\CMS\Core\Utility\GeneralUtility;

$file = GeneralUtility::makeInstance(TestFile::class);
$foo = $file->getPublicUrl();
$fooWithoutArgument = $file->getPublicUrl();

$helper = GeneralUtility::makeInstance(MyCustomMediaHelper::class);
$bar = $helper->getPublicUrl($file);
$barWithoutArgument = $helper->getPublicUrl($file);

$folder = GeneralUtility::makeInstance(TestFolder::class);
$baz = $folder->getPublicUrl();
$bazWithoutArgument = $folder->getPublicUrl();

$storage = GeneralUtility::makeInstance(TestResourceStorage::class);
$qux = $storage->getPublicUrl($file);
$quxWithoutArgument = $storage->getPublicUrl($file);

$event = GeneralUtility::makeInstance(GeneratePublicUrlForResourceEvent::class);
$relative = false;

?>
