<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Async\Fixture;

use Waffle\Commons\Contracts\Async\DeferredTaskInterface;
use Waffle\Commons\Contracts\Async\TaskRunnerInterface;

/**
 * A deferred task that defers itself again every time it runs, to prove that
 * {@see \Waffle\Commons\Async\DeferredTaskRunner::run()} bounds its follow-up
 * rounds instead of looping forever.
 */
final class ReDeferringTask implements DeferredTaskInterface
{
    public private(set) int $runs = 0;

    public function __construct(
        private readonly TaskRunnerInterface $runner,
    ) {}

    #[\Override]
    public function run(): void
    {
        ++$this->runs;
        $this->runner->defer($this);
    }

    #[\Override]
    public function name(): string
    {
        return 'again';
    }
}
