# Laravel Omni Roadmap

This roadmap is designed for the package in its current state as of March 22, 2026:

- Working today: `Dashboard`, `Routes`, and `Make > Model`
- Scaffolded but not implemented yet: `Logs`, `Queue`, `Cache`, and `Config`
- Platform target: PHP `8.3+` and Laravel `12.x`
- Release posture: pre-`1.0`, with a bias toward shipping small, stable milestones

## Product Direction

Laravel Omni should become a safe, developer-focused operations dashboard for Laravel applications:

- Fast to install
- Safe to expose behind strict app-level authorization
- Useful for day-to-day diagnostics without replacing Telescope, Horizon, or bespoke admin panels
- Focused on inspection and low-risk workflow helpers before deeper write actions

## Release Strategy

Use a six-week minor release cadence until `1.0`:

- Patch releases: as needed for bugs, regressions, and framework compatibility fixes
- Minor releases: every 6 weeks for new features
- Major release: when the core modules are implemented, documented, and tested well enough to promise a stable public API/config surface

Recommended versioning path:

- `v0.1.x`: foundation and hardening
- `v0.2.x` to `v0.4.x`: new module delivery
- `v1.0.0`: stable first public milestone

## Milestones

### Milestone 1: Foundation and Packaging
Target release: `v0.1.0` on April 15, 2026

Goal: make the existing package feel reliable, documented, and ready for wider early adoption.

Tasks:

- Audit the current `Dashboard`, `Routes`, and `Make > Model` flows for edge cases and error handling
- Add feature tests for the `Make > Model` UI and command execution paths
- Add tests for feature-flag route registration across all modules
- Add tests for custom `omni.path`, `omni.middleware`, and `omni.enabled`
- Improve route/action authorization messaging for denied access or disabled modules
- Tighten README installation and access-control guidance for non-local environments
- Publish a changelog and adopt a consistent release template
- Add GitHub issue templates for bug reports and feature requests
- Expand CI to run static analysis and formatting checks in addition to tests

Exit criteria:

- Current implemented modules are covered by reliable feature and unit tests
- Installation and access-control docs are clear enough for first-time users
- CI validates tests, analysis, and formatting on every PR

### Milestone 2: Logs and Cache Module
Target release: `v0.2.0` on May 27, 2026

Goal: ship the first two placeholder modules with a read-mostly, low-risk scope.

Tasks for `Logs`:

- Define supported log sources for the first release, starting with the default Laravel log channel/files
- Build a log viewer with tail, search, level filters, and basic pagination or chunked loading
- Add safe guards for large files and missing log files
- Add redaction rules or extension points for sensitive values
- Add tests for empty logs, missing files, and large-file handling

Tasks for `Cache`:

- Show cache driver, cache store metadata, and cache health summary
- Add safe actions for `cache:clear`, `config:clear`, `event:clear`, and `view:clear`
- Surface command output and failure states clearly in the UI
- Add confirmation UX for destructive clear actions
- Add tests for success, failure, and unauthorized action cases

Exit criteria:

- `Logs` is useful in real local/dev workflows
- `Cache` actions are explicit, guarded, and well-tested
- Both modules can be disabled cleanly via feature flags

### Milestone 3: Queue and Config Module
Target release: `v0.3.0` on July 8, 2026

Goal: round out the placeholder navigation with practical operational visibility.

Tasks for `Queue`:

- Show active queue driver and queue connection configuration summary
- Display failed job counts and recent failed jobs when available
- Add safe actions for `queue:restart` and failed-job retry/flush only if they can be guarded clearly
- Document scope boundaries versus Laravel Horizon
- Add tests for apps with and without failed-jobs tables

Tasks for `Config`:

- Build a searchable config browser
- Provide environment and config-source labeling where possible
- Add optional masking for sensitive keys such as passwords, tokens, and secrets
- Prevent editing in the first release; keep the module read-only
- Add tests for masking, searching, and nested config rendering

Exit criteria:

- Every top-level navigation section has a functional implementation
- Sensitive values are masked by default where applicable
- Operational actions remain intentionally limited and auditable in behavior

### Milestone 4: UX, Safety, and Extensibility
Target release: `v0.4.0` on August 19, 2026

Goal: improve the package experience now that all core modules exist.

Tasks:

- Standardize page layouts, empty states, error states, and action feedback across modules
- Add a package-wide notification/flash pattern for command actions
- Improve mobile responsiveness and table ergonomics
- Add extension points for custom cards, panels, or module links
- Review authorization boundaries for every action endpoint
- Add config options for hiding sensitive sections in shared environments
- Add screenshot assets and usage examples for each module
- Add architecture notes for contributors

Exit criteria:

- The UI feels consistent across modules
- Riskier actions are clearly guarded and documented
- Contributors have a clear path for extending the package

### Milestone 5: Stable 1.0 Release
Target release: `v1.0.0` on October 7, 2026

Goal: declare Laravel Omni stable for broader production use behind explicit authorization.

Tasks:

- Review public configuration keys and route names for `1.0` stability
- Remove or rename any awkward APIs before the stability promise
- Complete upgrade notes from all `0.x` releases
- Add a compatibility matrix for supported Laravel and PHP versions
- Close critical gaps in tests, docs, and failure-state handling
- Run a final pass on accessibility, copy, and onboarding
- Tag `v1.0.0` with a polished release announcement and screenshots

Exit criteria:

- Core features are implemented and documented
- Public package surface is stable enough to support semver expectations
- Release notes explain where Omni fits relative to existing Laravel tooling

## Task Backlog

These are good cross-cutting tasks to pull into milestones when capacity allows:

- Add `make:` generators beyond models if they fit the product direction
- Support route export/download from the routes explorer
- Add environment badges and app health indicators on the dashboard
- Add lightweight metrics such as route count deltas or failed-job trends
- Add dark/light theme support only if it can be done without increasing maintenance burden
- Add localization readiness for UI copy
- Add package-level browser tests if the UI grows more interactive

## Release Calendar

Recommended first release calendar:

| Version | Focus | Target date |
| --- | --- | --- |
| `v0.1.0` | Foundation and packaging | April 15, 2026 |
| `v0.2.0` | Logs and Cache | May 27, 2026 |
| `v0.3.0` | Queue and Config | July 8, 2026 |
| `v0.4.0` | UX, safety, extensibility | August 19, 2026 |
| `v1.0.0` | Stable release | October 7, 2026 |

Suggested operating rhythm inside each six-week cycle:

- Week 1: scope lock and issue breakdown
- Weeks 2-4: implementation and tests
- Week 5: polish, docs, and contributor feedback
- Week 6: release candidate, bug fixes, and tagged release

## How To Use This Roadmap

- Convert milestone tasks into GitHub issues and group them by milestone
- Keep one active milestone at a time
- Treat anything involving write actions or sensitive data as opt-in and high-review
- Revisit the roadmap after every tagged release and adjust dates based on actual velocity
