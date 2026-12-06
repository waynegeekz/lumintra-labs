# Security

Apply these rules to every privileged path.

- **Capabilities:** Check every privileged action. Prefer granular custom capabilities.
- **Nonces:** Verify a nonce before every state-changing, cookie-authenticated request. Authenticate external REST requests and webhooks with tokens or signatures instead.
- **Input and output:** Sanitize input with the appropriate WordPress function or custom validator. Escape output with `esc_html`, `esc_attr`, or `wp_kses` as appropriate.
- **Database:** Use `$wpdb->prepare` for parameterized queries, avoid dynamic table names, and add migrations for custom table changes.
- **Files:** Validate MIME type and size, then use the WordPress Filesystem API.
- **Settings:** Use `register_setting` with a `sanitize_callback`.
- **Secrets:** Store secrets in environment variables or WordPress constants, never in the repository.

Bypass validation only with explicit justification.
