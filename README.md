# Pastry Shop

## Deployment

### Upload limits

Product images can be up to 5 MB. PHP's default limits are often lower, so set these in `php.ini` on every environment, local ones included, then restart PHP:

```ini
upload_max_filesize=6M
post_max_size=8M
```

The web server must accept the same size. For nginx, whose default is 1 MB:

```nginx
client_max_body_size 8M;
```

If any of these is too low, the upload fails with a 413, or with "The image failed to upload."

`memory_limit` can stay at its default. `AttachImages` raises it to 512M while it processes an image, so the server needs that much memory free.

When the 5 MB limit changes, update these together:

- the `max:` rule in `StoreProductRequest` and `UpdateProductRequest`
- `maxImageSizeMb` in `resources/js/Helpers/ImageFormats.ts`
- the server settings above
