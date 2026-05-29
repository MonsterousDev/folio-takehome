---
name: grill-with-docs
description: Grilling session that challenges plans against the Folio domain model, sharpens terminology, and updates project documentation in Knowledgebase/ inline as decisions crystallise. Use when stress-testing a plan, feature design, or implementation approach against documented language and decisions for this document-sharing app.
---

# Grill with docs (Folio)

Interview me relentlessly about every aspect of this plan until we reach a shared understanding. Walk down each branch of the design tree, resolving dependencies between decisions one-by-one. For each question, provide your recommended answer.

Ask the questions one at a time, waiting for feedback on each question before continuing.

If a question can be answered by exploring the codebase, explore the codebase instead.

## Project documentation layout

All domain documentation lives under **`Knowledgebase/`** at the repo root (not repo-root `CONTEXT.md` or top-level `docs/adr/`).

### Single context (default for this repo)

```
/
├── Knowledgebase/
│   ├── CONTEXT.md
│   └── adr/
│       ├── 0001-example-decision.md
│       └── 0002-another-decision.md
├── schema.sql
├── lib/bootstrap.php
└── public/
```

### Multiple contexts (only if needed later)

If `Knowledgebase/CONTEXT-MAP.md` exists, the map points to where each context lives:

```
/
├── Knowledgebase/
│   ├── CONTEXT-MAP.md
│   ├── adr/                          ← system-wide decisions
│   └── ordering/
│       ├── CONTEXT.md
│       └── adr/                      ← context-specific decisions
└── src/
```

Create files lazily — only when you have something to write. If no `Knowledgebase/CONTEXT.md` exists, create it when the first term is resolved. If no `Knowledgebase/adr/` exists, create it when the first ADR is needed.

## Codebase awareness

When exploring, prioritize Folio-specific surfaces:

| Area | Where to look |
|------|----------------|
| Data model | `schema.sql`, migration files you add |
| Shared helpers | `lib/bootstrap.php` (DB, audit logging) |
| Staff flows | `public/admin.php`, `public/index.php` |
| Recipient flows | `public/share.php`, `public/view.php` |
| Tests | `tests/test.php` |
| Product intent | `README.md` (features, intentional ambiguity) |

During exploration, also read existing `Knowledgebase/` files before challenging the plan.

## During the session

### Challenge against the glossary

When the user uses a term that conflicts with the existing language in `Knowledgebase/CONTEXT.md`, call it out immediately. "Your glossary defines 'cancellation' as X, but you seem to mean Y — which is it?"

### Sharpen fuzzy language

When the user uses vague or overloaded terms, propose a precise canonical term. "You're saying 'account' — do you mean the Customer or the User? Those are different things."

Folio often overloads: **document** vs **share link** vs **token** vs **readable ID**; **staff** vs **recipient**; **published** vs **visible** vs **scheduled**.

### Discuss concrete scenarios

When domain relationships are being discussed, stress-test them with specific scenarios. Invent scenarios that probe edge cases (e.g. share link hit before publish time, ID collision, search matching wrong document) and force precise boundaries between concepts.

### Cross-reference with code

When the user states how something works, check whether the code agrees. If you find a contradiction, surface it: "Your code cancels entire Orders, but you just said partial cancellation is possible — which is right?"

### Update CONTEXT.md inline

When a term is resolved, update `Knowledgebase/CONTEXT.md` right there. Don't batch these up — capture them as they happen. Use the format in [CONTEXT-FORMAT.md](CONTEXT-FORMAT.md).

`Knowledgebase/CONTEXT.md` should be totally devoid of implementation details. Do not treat it as a spec, a scratch pad, or a repository for implementation decisions. It is a glossary and nothing else.

### Offer ADRs sparingly

Only offer to create an ADR when all three are true:

1. **Hard to reverse** — the cost of changing your mind later is meaningful
2. **Surprising without context** — a future reader will wonder "why did they do it this way?"
3. **The result of a real trade-off** — there were genuine alternatives and you picked one for specific reasons

If any of the three is missing, skip the ADR. Write ADRs under `Knowledgebase/adr/` using [ADR-FORMAT.md](ADR-FORMAT.md).

## Additional resources

- Glossary format: [CONTEXT-FORMAT.md](CONTEXT-FORMAT.md)
- ADR format: [ADR-FORMAT.md](ADR-FORMAT.md)
