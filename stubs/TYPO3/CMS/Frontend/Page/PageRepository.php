<?php

namespace TYPO3\CMS\Frontend\Page;

use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;

if (class_exists('TYPO3\CMS\Frontend\Page\PageRepository')) {
    return;
}

/**
 * This class is moved to EXT:core since https://review.typo3.org/c/Packages/TYPO3.CMS/+/61166 (TYPO3 10.0)
 * @see \TYPO3\CMS\Core\Domain\Repository\PageRepository
 */
class PageRepository
{
    /**
     * @var int
     */
    public $versioningWorkspaceId = 0;

    /**
     * @return void
     */
    public function enableFields($table, $show_hidden = -1, $ignore_array = [], $noVersionPreview = false)
    {
    }

    /**
     * @return string
     */
    public function init($show_hidden)
    {
        return 'foo';
    }

    /**
     * @param int $itera
     * @param bool $disableGroupCheck
     * @return mixed[]
     */
    public function getPageShortcut($SC, $mode, $thisUid, $itera, array $pageLog, $disableGroupCheck)
    {
        $itera = (int) $itera;
        $disableGroupCheck = (bool) $disableGroupCheck;
        return [];
    }

    /**
     * @return mixed[]
     */
    public function getFirstWebPage($uid)
    {
        return [];
    }

    /**
     * @return mixed[]
     */
    public function getMenu($pageId, $fields = '*', $sortField = 'sorting', $additionalWhereClause = '', $checkShortcuts = true)
    {
        return [];
    }

    /**
     * @return mixed[]
     */
    public function getRootLine($uid, $MP = '', $ignoreMPerrors = null)
    {
        return [];
    }

    /**
     * @return void
     */
    public static function storeHash($hash, $data, $ident, $lifetime = 0)
    {
    }

    /**
     * @return void
     */
    public static function getHash($hash)
    {
        GeneralUtility::makeInstance('TYPO3\CMS\Core\Cache\CacheManager')->getCache('cache_hash')->get($hash) !== null ? GeneralUtility::makeInstance('TYPO3\CMS\Core\Cache\CacheManager')->getCache('cache_hash')->get($hash) : null;
    }

    /**
     * @return void
     */
    public function getRecordOverlay($table, $row, $sys_language_content, $OLmode = '')
    {
    }

    /**
     * @return void
     */
    public function getLanguageOverlay(string $table, array $row)
    {
    }
}
