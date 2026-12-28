# XOOPS 4 bridge status: extgallery

This module is **XOOPS 4 runtime-compatible, Level 1 (WRAP-ready)**. It is not yet architecture-native.
The generated handlers are opt-in: existing handlers remain the default until forms, permissions, uploads,
notifications, and other side effects have their own executable parity corpus.

## Generated single-identity bridges

- `extgallery_publiccat` — key `cat_id`.
- `extgallery_publicecard` — key `ecard_id`.
- `extgallery_publicphoto` — key `photo_id`.
- `extgallery_publicrating` — key `rating_id`.
- `extgallery_quota` — key `quota_id`.

## Explicitly deferred tables

None.

Run `tests/run-bridge-smoke.php` with `XOOPS4_ROOT` pointing to the XOOPS 4 `htdocs` directory.
