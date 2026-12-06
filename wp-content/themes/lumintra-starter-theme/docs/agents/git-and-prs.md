# Git and pull requests

Read this document when  you need to perform git operations.

## Branches and commits

- Use Conventional Commits.
- Branch from `main` with :
    - `feat/<name>`
    - `fix/<name>`
    - `refactor/<name>`
    - `docs/<name>`
    - `test/<name>`
    - `chore/<name>`
- Do not prefix branches with `codex/` or `claude/`.

## Multi-agent roles

Each agent edits only its assigned files on a separate git worktree and asks the user before crossing into another agent's scope. Use an assigned worktree when provided; otherwise use a separate worktree and preserve unrelated changes. Announce structural or configuration changes to the other agents.

All agents follow the task-specific guides linked from the root `AGENTS.md`.

## Preparing Pull Requests

### Before Preparing the PR

1. Confirm the work belongs on the current branch.
2. Fetch the latest remote changes and update the local `main`. Rebase the feature branch onto the latest `main`.
   - Do not merge `main` into the feature branch just to synchronize it.
3. Resolve rebase conflicts without changing the intended behavior.
4. Review the commit history and clean obvious WIP, temporary, or meaningless commits when appropriate.
5. If history is rewritten and the branch was already pushed:
   - Use `--force-with-lease`.
   - Never use plain `--force`.
6. Run the active issue's affected PHPUnit groups, named component or integration tests, and named Jest files, plus tests added through caller and behavior tracing. Run the applicable static checks. Record the exact focused commands in the PR validation section. Do not run broad unit or combined QA commands unless the user or active issue explicitly requests full regression.
**For doc changes, do not run validation.**
8. Review the complete final diff against `main` before preparing the PR.

Then prepare a high-quality PR title and description based on the **actual final diff and implementation**, not merely the original development plan.

---
### High Quality PR

#### PR Title

Use this format: `type(optional-scope): clear outcome`

Examples:

- `feat(reservations): add manual date blocking`
- `fix(pricing): prevent included guests from being charged`
- `refactor(sync): isolate external synchronization`

The title should describe the meaningful outcome of the PR clearly and concisely.

---

#### PR Description

The PR description must contain the following sections.

#### Problem

Explain the user, business, or technical problem being solved. Describe the **problem**, not the implementation.

- Link the issue.

#### Changes

Summarize the meaningful changes actually introduced by the PR.

Focus on:

- Behavior changes
- Architectural changes
- Important implementation decisions

Do not produce a file-by-file changelog unless necessary.

#### Acceptance Criteria

List the observable outcomes that must be true for the change to be considered complete.

Acceptance criteria should describe **behavior**, not implementation tasks.

Prefer:

`Included guests are not charged.`

Instead of:

`Create PricingService.`

Mark criteria as completed only when the final implementation actually satisfies them.

Example:

- [x] Included guests are not charged.
- [x] Additional guests use the configured pricing rules.
- [x] Reservation and checkout totals remain consistent.

#### Validation

Document the checks that were actually performed.

Examples:

- [x] Automated tests pass
- [x] Lint passes
- [x] Static analysis passes
- [x] Build passes
- [x] Manual verification completed

Only include validation that applies to the project.

Never claim that a validation step passed unless it was actually run.

#### Risks / Notes

Call out anything reviewers should pay particular attention to, including:

- Architectural changes
- Data migrations
- Backwards compatibility
- Lifecycle changes
- External integrations
- Performance implications
- Known limitations
- Intentional deviations from the original plan

If there are no meaningful risks or notes, state:

`None.`

---

## Final Principle

The PR should explain what was **actually built and verified**.

The implementation plan represents **intent**.

The PR represents the **final result**.