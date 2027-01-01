# Changelog — waffle-commons/async

All notable changes to this component are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and the project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).
Released in lockstep with the Waffle Commons umbrella tag.

## [Unreleased]

### Security
- S-B1-02 (MEDIUM, queue).
- S-B1-07 (LOW, queue).
- S-B1-08 (LOW, queue).
- S-A03-04 (LOW, async).
- Second audit, S-A03-01 (MEDIUM, skeleton).

### Fixed
- M-api-async-09: `DeferredTaskRunner::run()` no longer drops the remaining tasks when a task's `name()` throws (the task is labelled by its class), and tasks deferred during `run()` now run in follow-up rounds, bounded by the new `MAX_ROUNDS` constant, instead of being discarded silently.
- M-api-async-09: the deferral budget stays one per-request ceiling across drain rounds, so a request runs at most `$budget` deferred tasks in all.
- M-api-async-10: the `DeferredTaskRunner` docblock and the README no longer call the per-task Fiber an isolation boundary; failure containment comes from the try/catch, the Fiber only allows one cooperative suspension.

### Deprecated
- M-api-async-14: `InvalidBudgetException::budget()`; read the new `public readonly int $budget` property instead. The method carries the native `#[\Deprecated]` attribute and is removed in 1.0.0-RC1.

### Changed
- **Breaking:** requires PHP `^8.5.14` (was `^8.5`), the security release of December 2026.
- CI: TruffleHog v3.100.1 (pinned with its `version:` input), igor-php 0.11.0 (pinned for every step of the igor job), Composer 2.11.2 and the Codecov CLI v11.3.2, each a fixed release.
- Development dependencies: PHPUnit 12.5.45, psalm 6.21.4, igor-php `^0.11.0` and mago `^1.61`. `phpunit.xml` drops `cacheResult`, the PHPUnit 12.5 default.
- `composer igor` runs `scripts/igor-pinned.sh`: igor-php 0.11.0, the release pinned there, kept in `vendor/` after its first download.
- `composer mago` runs `scripts/mago-pinned.sh`: Mago 1.61.0, the release pinned there, checked against its SHA-256 before it runs, kept in `vendor/` after its first download.
- `igor.json`: `Psr\` is back among the safe namespaces, which igor's own defaults include.

## [0.1.0-beta7] — 2026-11

### Changed
- Lockstep version bump with the Beta-7 wave. No behavioural changes in this component since `0.1.0-beta6`. Development only: the toolchain moved to mago 1.59, psalm 6.20 and igor-php 0.10.1, and `phpunit.xml` now validates against the installed PHPUnit schema.

## [0.1.0-beta6] — 2026-09

**Theme: first full documentation pack.**

### Added
- README, LICENSE, CONTRIBUTING, SECURITY, CODE_OF_CONDUCT and CODEOWNERS. The component shipped in 0.1.0-beta5 without them; the README documents the real `DeferredTaskRunner` surface, the Fiber finish-request lifecycle and the worker-safety rules, verified against the source.

### Documentation
- The README now links into the central Diátaxis documentation tree (DOC-02).

## [0.1.0-beta5] — 2026-07-08

**Theme: Fiber-based finish-request deferred tasks (AXE 2 / RFC-015 · ASYNC-01).**

### Added
- `DeferredTaskRunner` — a cooperative, finish-request task runner implementing the contract
  `Async\TaskRunnerInterface`. Tasks deferred during a request via `defer()` accumulate in a
  request-scoped queue and run after the response is flushed (before the worker accepts its next
  request), lifting short post-response work — mail delivery, audit/API-log writes, webhook payloads —
  out of the user-perceived latency path.
- Each task runs inside its own native `Fiber` as an isolation boundary: a thrown failure (or a throwing
  destructor/`finally` on an abandoned, still-suspended task) is caught and logged without aborting the
  sibling tasks or crashing the finish-request flush.
- A bounded per-request deferral budget (`DEFAULT_BUDGET = 64`, configurable): exceeding it raises
  `Exception\DeferralBudgetExceededException`, surfacing the explicit recommendation to move heavy or
  long-running work to a real queue/broker. A budget below 1 is refused eagerly with
  `Exception\InvalidBudgetException`.

### Notes
- Depends only on `waffle-commons/contracts` (plus `psr/log`). The pending queue is the only
  request-scoped state, so the runner implements `Service\ResettableInterface` directly and the kernel
  empties it after every request (`wfl igor` 0 KO).
- Cooperative concurrency within a single thread — not background threads. This trades a little worker
  throughput for perceived latency; it is not a substitute for background processing.
