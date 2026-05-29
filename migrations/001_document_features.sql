ALTER TABLE documents ADD COLUMN readable_id TEXT NOT NULL;
ALTER TABLE documents ADD COLUMN publish_at TEXT NULL;
CREATE UNIQUE INDEX idx_documents_readable_id ON documents(readable_id);
