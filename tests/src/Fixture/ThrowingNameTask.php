<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Async\Fixture;

use Closure;
use RuntimeException;
use Waffle\Commons\Contracts\Async\DeferredTaskInterface;

/**
 * A deferred task whose {@see self::name()} throws, to prove that a misbehaving
 * label cannot make {@see \Waffle\Commons\Async\DeferredTaskRunner} drop the
 * tasks queued after it.
 */
final class ThrowingNameTask implements DeferredTaskInterface
{
    public const string MESSAGE = 'name() blew up';

    /**
     * @param Closure(): void $onRun
     */
    public function __construct(
        private readonly Closure $onRun,
    ) {}

    #[\Override]
    public function run(): void
    {
        ($this->onRun)();
    }

    #[\Override]
    public function name(): string
    {
        throw new RuntimeException(self::MESSAGE);
    }
}
