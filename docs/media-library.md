# Media library

`media_assets` records tenant ownership, uploader, storage path, MIME type, size, checksum, dimensions, alternative text, and processing state. Production uploads must validate file content, reject executable/unsafe SVG files, generate private storage paths, and prevent deletion of referenced assets.

