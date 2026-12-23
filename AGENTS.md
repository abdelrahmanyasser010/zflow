# ZFlow Solutions — Agent Instructions

## Repository and branch
- Repository: `zflow-solutions/zflow`
- Authorized working branch: `hossam-changes`
- Do not push to `main` or force-push.
- Preserve existing local changes, untracked files, and history. Inspect `git status`, `git branch --show-current`, and `git remote -v` before editing.
- Fetch and synchronize safely; avoid destructive commands such as `git reset --hard` and `git clean -fd`.

## GitHub authentication (never store credentials here)
- Use the existing GitHub CLI (`gh`) authentication and Git credential helper on this machine.
- Check access with `gh auth status` and `gh repo view zflow-solutions/zflow`.
- If HTTPS Git authentication is not configured, use `gh auth setup-git` (requires a prior `gh auth login` performed by the human owner).
- Do not prompt for, expose, echo, record, commit, or transmit personal access tokens, SSH private keys, cookies, or secrets.
- Never put credentials in `AGENTS.md`, `.env.example`, repository files, scripts, logs, shell history, or chat messages.
- If `gh auth status` reports no authorization, ask the human owner to complete `gh auth login --web --git-protocol https` in their WSL terminal. Do not generate or handle a new token yourself.
- Credentials are machine/user-specific; a model running in a different environment does not inherit this WSL authentication.

## Delivery workflow
1. Read the project architecture and relevant business documentation before making product changes.
2. Inspect the actual Laravel / Vue / Inertia implementation; keep tasks narrowly scoped.
3. Run relevant tests and `npm run build`; be honest about visual checks not performed.
4. Review diffs and stage only task-related files.
5. Commit with a focused, descriptive message, then push only to `origin/hossam-changes` when instructed by the human owner.
6. Report changes, validation, commit hash, and push status.

## Business context
ZFlow Solutions serves Egypt and Gulf markets through Zoho/ERP consulting and customization, software engineering, and IT services. The website should support qualified lead generation and useful educational content.
- Do not invent customer stories, performance statistics, certifications, partnerships, or product capabilities.
- Distinguish pending consultation requests from confirmed appointments.
- Keep English/Arabic and light/dark mode support.
