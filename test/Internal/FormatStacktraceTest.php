<?php declare(strict_types=1);

namespace Amp\Internal;

use Amp\TestCase;

class FormatStacktraceTest extends TestCase
{
    public function testEmptyTrace(): void
    {
        self::assertSame('', formatStacktrace([]));
    }

    public function testFramesWithAndWithoutLocation(): void
    {
        $trace = [
            ['file' => 'app.php', 'line' => 12, 'class' => 'App', 'type' => '->', 'function' => 'run'],
            ['class' => 'Handler', 'type' => '::', 'function' => 'call'],
            ['function' => 'main'],
        ];

        self::assertSame("#0 app.php:12 App->run()\n#1 Handler::call()\n#2 main()", formatStacktrace($trace));
    }
}
