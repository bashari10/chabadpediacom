# chabadpedia.com backup

- `site/` – MediaWiki 1.43.15 code, extensions, skins (synced 2026-12-27; no `images/`, `cache/`, `sitemap/`). In `LocalSettings.php` the passwords and keys are replaced with `REDACTED-see-server`: fill them in before restoring.
- `db/` – gzip MariaDB dump, split into 90MB parts. `objectcache` and `searchindex` are structure-only.
- Images are kept on the server as `~/backups/chabadpedia-images-<date>.tar` (too big for GitHub).

## Restore DB
```
cat db/chabadpedia.sql.gz.part* > chabadpedia.sql.gz
sha256sum -c db/chabadpedia.sql.gz.sha256
gunzip -c chabadpedia.sql.gz | mariadb -u chabadpedia -p chabadpedia
php site/maintenance/run.php rebuildtextindex   # rebuild search index
```
