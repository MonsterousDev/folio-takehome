# Readable ID complements Share token

Each Document gets a short **Readable ID** for Staff (admin lists, search, verbal reference). Recipient access still uses **Share links** with opaque **Share tokens** only; we do not expose readable IDs as the sole secret in recipient URLs. Readable IDs improve discoverability and support; tokens preserve unguessability and fit the existing `view.php?token=` flow.
