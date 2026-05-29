# Architecture Decision Records (ADRs)

Folio decisions live in this folder. Numbered ADRs are **append-only** once accepted; supersede via a new ADR — do not rewrite accepted ADRs.

## Filename

`NNNN-title-slug.md` — e.g. `0001-readable-id-complements-share-token.md`

## When to add one

Only when all three are true:

1. **Hard to reverse** — meaningful cost to change later
2. **Surprising without context** — a future reader will wonder why
3. **Real trade-off** — genuine alternatives existed

Otherwise update glossary or notes only.

## Template (minimal)

Most ADRs are a short paragraph. Expand only when it helps.

```markdown
# {Short title}

{1–3 sentences: context, decision, and why.}
```

## Template (with status)

Use when a decision may be revisited:

```markdown
---
status: proposed | accepted | superseded | deprecated
date: YYYY-MM-DD
supersedes: ""
superseded_by: ""
---

# ADR NNNN: {Title}

{Body, or optional Context / Decision / Consequences sections.}
```

## Numbering

Scan this folder for the highest `NNNN` prefix and increment by one.

Full authoring guide: [`.cursor/skills/grill-with-docs/ADR-FORMAT.md`](../../.cursor/skills/grill-with-docs/ADR-FORMAT.md).

## Index

| ADR | Title | Status |
| --- | --- | --- |
| [0001](0001-schedule-on-document.md) | Schedule on Document, not Share | accepted |
| [0002](0002-readable-id-complements-share-token.md) | Readable ID complements Share token | accepted |
| [0003](0003-search-prefix-title-and-readable-id.md) | Search prefix on Title and Readable ID | accepted |
| [0004](0004-readable-id-from-title-slug.md) | Readable ID from Title slug | accepted |
| [0005](0005-migration-runner-with-ledger.md) | Migration runner with schema_migrations ledger | accepted |
| [0006](0006-seed-assigns-readable-id-via-slug-helper.md) | Seed uses slug helper for Readable ID | accepted |
| [0007](0007-schedule-on-create-and-share-page.md) | Schedule on create + share page | accepted |
| [0008](0008-audit-actions-for-schedule.md) | Audit: schedule action, no search audit | accepted |
| [0009](0009-not-yet-available-generic-chicago-time.md) | Generic not-yet message; Chicago time compare | accepted |
