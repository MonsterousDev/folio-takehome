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
| _(none yet)_ | | |
