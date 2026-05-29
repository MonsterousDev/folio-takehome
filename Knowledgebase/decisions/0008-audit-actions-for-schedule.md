# Audit actions for schedule and search

Schedule changes use audit action `schedule` on entity `document`, including when clearing Scheduled publish time. Document create keeps action `create`; include `publish_at` in create details only when set at creation time (no separate schedule row on the same request). Document search is not audited. Share create stays `create` on entity `share`.
