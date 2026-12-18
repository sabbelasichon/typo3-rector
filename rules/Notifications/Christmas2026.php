<?php

declare(strict_types=1);

namespace Ssch\TYPO3Rector\Notifications;

use PhpParser\Node;
use Rector\Rector\AbstractRector;
use Ssch\TYPO3Rector\Contract\NoChangelogRequiredInterface;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

final class Christmas2026 extends AbstractRector implements NoChangelogRequiredInterface
{
    public function __construct()
    {
        $message = <<<EOF
╭───────────────────────────────────────────────────────────────────────╮
│                                                                       │
│   Hi, I'm Simon, maintainer of TYPO3 Rector.                          │
│                                                                       │
│   As the year comes to an end, I'd like to take a moment              │
│   to say THANK YOU to everyone who has been using TYPO3 Rector!       │
│                                                                       │
│   TYPO3 Rector was installed more than 4 Million times this year!     │
│                                                                       │
│   Maintaining an open-source project like TYPO3 Rector                │
│   takes a lot of time, effort, and dedication.                        │
│                                                                       │
│   I'm especially grateful to everyone who contributed                 │
│   to the project this year. New contributors bring fresh ideas,       │
│   improvements, and valuable perspectives to the project.             │
│   At the same time, every contribution needs to be carefully          │
│   reviewed, tested, and integrated. Code reviews are a significant    │
│   part of my work, but they're essential to ensuring that             │
│   TYPO3 Rector remains stable, reliable, and something                │
│   you can confidently use in your projects.                           │
│                                                                       │
│   With AI increasingly changing the landscape of automated            │
│   code migrations, the future of tools like TYPO3 Rector              │
│   is also evolving. To be honest, I'm not entirely sure what that     │
│   future will look like. But I still believe in the value of a        │
│   dedicated, reliable migration tool for the TYPO3 community.         │
│                                                                       │
│   My goal is to keep the project alive, actively maintained, and      │
│   continuously improving so that it can continue to make              │
│   TYPO3 upgrades easier for everyone.                                 │
│                                                                       │
│   If TYPO3 Rector has saved you time, made your migrations easier,    │
│   or helped you in your daily work, I'd be very grateful if you       │
│   considered supporting the project with a donation.                  │
│                                                                       │
│   Every contribution, no matter how big or small, helps me            │
│   dedicate time to development, maintenance, and future               │
│   improvements.                                                       │
│                                                                       │
│   You can support me here:                                            │
│                                                                       │
│   - PayPal: https://paypal.me/simonschaufi                            │
│   - GitHub Sponsors: https://github.com/sponsors/simonschaufi         │
│                                                                       │
│   If you'd like to support me on a regular basis,                     │
│   a bank transfer is the most efficient option,                       │
│   as it avoids additional transaction fees.                           │
│   Just get in touch with me to receive my bank details:               │
│                                                                       │
│   - Slack: https://typo3.slack.com/team/U043QRVUK                     │
│   - Website: https://www.simonschaufelberger.de/de/kontakt.html       │
│                                                                       │
│   Thank you for being part of the TYPO3 Rector community              │
│   and for helping keep open-source software alive.                    │
│   Your support really means a lot!                                    │
│                                                                       │
│   Merry Christmas to you and your family!                             │
│                                                                       │
│   Simon Schaufelberger                                                │
│                                                                       │
│   ─────────────────────────────────────────────────────────────────   │
│                                                                       │
│   You can remove this message by adding this line to the skip array   │
│   in your rector.php configuration:                                   │
│                                                                       │
│   ->withSkip([                                                        │
│       \Ssch\TYPO3Rector\Notifications\Christmas2026::class,           │
│   ])                                                                  │
│                                                                       │
╰───────────────────────────────────────────────────────────────────────╯
EOF;

        fwrite(\STDOUT, $message . \PHP_EOL);
        exit(1);
    }

    public function getNodeTypes(): array
    {
        return [];
    }

    public function refactor(Node $node): ?Node
    {
        return null;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Christmas 2026 notification', []);
    }
}
