<?php

namespace TYPO3\CMS\Core\Resource\Event;

if (class_exists('TYPO3\CMS\Core\Resource\Event\GeneratePublicUrlForResourceEvent')) {
    return;
}

class GeneratePublicUrlForResourceEvent
{
    public function isRelativeToCurrentScript(): bool
    {
        return true;
    }
}
