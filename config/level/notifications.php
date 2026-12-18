<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Ssch\TYPO3Rector\Notifications\Christmas2026;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(Christmas2026::class);
};
