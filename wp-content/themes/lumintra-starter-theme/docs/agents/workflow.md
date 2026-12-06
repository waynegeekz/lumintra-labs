# Development workflow

Every feature and bug fix clears these gates in order.

1. **Scope.** Work from a GitHub issue or an explicit request. Clarify unclear scope before editing.
2. **Branch.** One branch (or worktree) per task, per [Git and pull requests](git-and-prs.md).
3. **Test selection.** Read [Testing and QA](testing-and-qa.md) and choose the checks the change needs.
4. **Implement.** Smallest change that works.
5. **PR gate.** Run `composer qa` and the affected Playwright specs; fix failures before opening the PR.
6. **Database sync.** When the change edits `patterns/`, `templates/`, or `parts/`, ask the user before opening the PR: "Do you want the database updated so existing pages and templates follow the new files?" Do not update the database without a yes.

## Why the database needs syncing

Theme files do not update existing content on their own:

- A pattern is copied into a page's content when it is inserted. Editing the pattern file leaves pages that already use it unchanged.
- A template or part that was ever saved in the Site Editor lives in the database and overrides the theme file. Editing the file has no visible effect until that saved copy is reset.

If the user says yes, update the affected pages and reset the affected templates and parts, then check the result in the browser.
