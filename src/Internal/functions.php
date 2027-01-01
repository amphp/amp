<?php declare(strict_types=1);

namespace Amp\Internal;

/**
 * Formats a stacktrace obtained via `debug_backtrace()`.
 *
 * @param list<array{
 *     args?:list<mixed>,
 *     class?: class-string,
 *     file?: string,
 *     function: string,
 *     line?: int,
 *     object?: object,
 *     type?: string,
 * }> $trace Output of `debug_backtrace()`.
 *
 * @return string Formatted stacktrace.
 *
 * @codeCoverageIgnore
 * @internal
 */
function formatStacktrace(array $trace): string
{
    $output = "";
    foreach ($trace as $i => $e) {
        if ($output !== "") {
            $output .= "\n";
        }
        $output .= "#{$i} ";

        if (isset($e["file"], $e['line'])) {
            $output .= "{$e['file']}:{$e['line']} ";
        }

        if (isset($e["class"], $e["type"])) {
            $output .= $e["class"] . $e["type"];
        }

        $output .= $e["function"] . "()";
    }

    return $output;
}

/**
 * @return bool True if the environment variable AMP_DEBUG is set to a value other than "0", "false", or "off" or
 *      if the constant AMP_DEBUG is defined and set to a truthy value.
 * @internal
 */
function isDebugEnabled(): bool
{
    /** @psalm-suppress RiskyTruthyFalsyComparison */
    return match (\getenv("AMP_DEBUG") ?: "0") {
        "0", "false", "off" => false,
        default => true,
    } || (\defined("AMP_DEBUG") && \AMP_DEBUG);
}
