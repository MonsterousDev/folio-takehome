# ADR Format

Decision records live in **`Knowledgebase/decisions/`** and use sequential numbering: `0001-slug.md`, `0002-slug.md`, etc.

Create the first file lazily — only when a decision qualifies.

## Template

```md
# {Short title of the decision}

{1-3 sentences: what's the context, what did we decide, and why.}
```

That's it. An ADR can be a single paragraph. The value is in recording *that* a decision was made and *why* — not in filling out sections.

## Optional sections

Only include these when they add genuine value. Most ADRs won't need them.

- **Status** frontmatter (`proposed | accepted | deprecated | superseded by ADR-NNNN`) — useful when decisions are revisited
- **Considered Options** — only when the rejected alternatives are worth remembering
- **Consequences** — only when non-obvious downstream effects need to be called out

## Numbering

Scan `Knowledgebase/decisions/` for the highest existing number and increment by one.

## When to offer an ADR

All three of these must be true:

1. **Hard to reverse** — the cost of changing your mind later is meaningful
2. **Surprising without context** — a future reader will look at the code and wonder "why on earth did they do it this way?"
3. **The result of a real trade-off** — there were genuine alternatives and you picked one for specific reasons

If a decision is easy to reverse, skip it — you'll just reverse it. If it's not surprising, nobody will wonder why. If there was no real alternative, there's nothing to record beyond "we did the obvious thing."

### What qualifies

- **Architectural shape.** Monolith vs split services; how admin vs recipient surfaces relate.
- **Integration patterns.** How share links, readable IDs, and tokens interact.
- **Technology choices that carry lock-in.** Database, auth, deployment. Not every library — just ones that would take meaningful effort to swap.
- **Boundary and scope decisions.** What staff can do vs what recipients see; explicit no-s.
- **Deliberate deviations from the obvious path.** Anything a reasonable reader would assume the opposite of.
- **Constraints not visible in the code.** Compliance, partner contracts, README requirements (migrations, audit_log).
- **Rejected alternatives when the rejection is non-obvious.** e.g. readable ID replaces vs complements share tokens.
