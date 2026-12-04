ALTER TABLE packages
    ADD COLUMN is_featured BOOLEAN NOT NULL DEFAULT FALSE AFTER is_active,
    ADD KEY idx_packages_is_featured (is_featured);
