# Readable ID generated from Title slug

On **Create (document)**, the system assigns a **Readable ID** by slugifying the Title (lowercase, alphanumeric segments separated by hyphens). If that slug is already taken, append `-2`, `-3`, and so on until unique. Staff do not type the ID at create time. If slugify yields nothing usable, fall back to a short generated id (e.g. `doc-{numeric}`).
