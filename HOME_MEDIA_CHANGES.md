# Home media tabs and administration changes

## Follow-up fix: preserve Blog, Videos and News separately

Each type inside a Content Group now retains its own Home Tab selection, title, subtitle and rows. Switching types restores that type's saved values. Saving submits all three panels, and the backend also preserves an omitted inactive type. Adding another News row no longer deletes Blog or Video rows. The existing frontend tab assignment and card markup are unchanged; no CSS was changed for this fix.

The additive migration below has been applied locally and preserves existing sections and items. Home rows already deleted by earlier saves cannot be recreated from the remaining records automatically; existing posts can be selected again.

| File and line | Follow-up change |
| --- | --- |
| [app/Http/Controllers/Admin/HomeMediaController.php:42](D:/wamp64/www/kpu/app/Http/Controllers/Admin/HomeMediaController.php:42) | Saves each type independently and protects omitted inactive types from deletion. |
| [app/Models/HomeMediaSection.php:9](D:/wamp64/www/kpu/app/Models/HomeMediaSection.php:9) | Keeps the shared editor group identity. |
| [database/migrations/2026_11_02_000200_preserve_home_media_content_types.php:1](D:/wamp64/www/kpu/database/migrations/2026_11_02_000200_preserve_home_media_content_types.php:1) | Adds an editor group ID to existing sections without replacing their content. |
| [resources/views/admin/home/media-editor.blade.php:3](D:/wamp64/www/kpu/resources/views/admin/home/media-editor.blade.php:3) | Restores all saved types inside their original Content Group. |
| [resources/views/admin/home/media-section-row.blade.php:3](D:/wamp64/www/kpu/resources/views/admin/home/media-section-row.blade.php:3) | Keeps independent hidden metadata and row sets in the existing form layout. |
| [resources/views/admin/home/media-item-row.blade.php:1](D:/wamp64/www/kpu/resources/views/admin/home/media-item-row.blade.php:1) | Submits each row under its own content type. |
| [public/js/home-media-admin.js:14](D:/wamp64/www/kpu/public/js/home-media-admin.js:14) | Remembers per-type values while switching and submits inactive rows. |
| [tests/Feature/HomeMediaTest.php:160](D:/wamp64/www/kpu/tests/Feature/HomeMediaTest.php:160) | Regression coverage for successive saves, uploads, independent tab filtering, omitted types and explicit removal. |

Verification for this fix: **19 tests passed, 217 assertions**, plus browser checks of type switching and the actual FormData submitted with hidden Blog, Video and News rows. The browser preview used temporary records that were not saved to the database.

## Initial implementation

Use **CMS → Home → home 6 – Tabs** to add tab names and save them. Then use **home 7 – Blog** to add content groups: select a saved tab, enter a title and subtitle, choose Blog, Videos or News, and add rows. Save the form to apply additions and removals. Multiple groups may use the same tab. Empty tabs and sections are hidden on the frontend.

Videos upload actual MP4, WEBM or MOV files, up to 100 MB per file within the server's request limits. News images accept JPG, PNG or WEBP up to 2 MB. Removing a tab also removes its associated content groups. Removing an image clears its content reference without deleting potentially shared files from disk.

Existing CSS files were not edited. New styling lives in the three CSS files listed below. Backend changes are limited to loading/saving the requested media content and blog image removal. No sample records were added to the database.

The new migration has already been applied to the local database. For another installation, apply `database/migrations/2026_11_02_000100_create_home_media_tabs.php`.

| File and starting line | Change |
| --- | --- |
| [routes/web.php:107](D:/wamp64/www/kpu/routes/web.php:107) | Registers the two home media save routes. |
| [app/Http/Controllers/Admin/HomeMediaController.php:1](D:/wamp64/www/kpu/app/Http/Controllers/Admin/HomeMediaController.php:1) | New scoped validation and persistence for tabs, content groups, images and videos. |
| [app/Http/Controllers/Admin/HomeController.php:40](D:/wamp64/www/kpu/app/Http/Controllers/Admin/HomeController.php:40) | Loads saved media tabs, groups and blog choices into the home editor. |
| [app/Http/Controllers/frondend/HomeController.php:30](D:/wamp64/www/kpu/app/Http/Controllers/frondend/HomeController.php:30) | Loads tab content and filters empty groups and missing blog references. |
| [app/Models/HomeMediaTab.php:1](D:/wamp64/www/kpu/app/Models/HomeMediaTab.php:1) | New home tab model and ordered content relation. |
| [app/Models/HomeMediaSection.php:1](D:/wamp64/www/kpu/app/Models/HomeMediaSection.php:1) | New content group model and ordered item relation. |
| [app/Models/HomeMediaItem.php:1](D:/wamp64/www/kpu/app/Models/HomeMediaItem.php:1) | New Blog, Videos and News item model. |
| [database/migrations/2026_11_02_000100_create_home_media_tabs.php:1](D:/wamp64/www/kpu/database/migrations/2026_11_02_000100_create_home_media_tabs.php:1) | Creates three new media tables without updating existing content. |
| [resources/views/admin/home/create.blade.php:124](D:/wamp64/www/kpu/resources/views/admin/home/create.blade.php:124) | Adds home 6 – Tabs and home 7 – Blog navigation and editor include. |
| [resources/views/admin/home/media-editor.blade.php:1](D:/wamp64/www/kpu/resources/views/admin/home/media-editor.blade.php:1) | New tab and content group forms. |
| [resources/views/admin/home/media-tab-row.blade.php:1](D:/wamp64/www/kpu/resources/views/admin/home/media-tab-row.blade.php:1) | Repeatable tab name row. |
| [resources/views/admin/home/media-section-row.blade.php:1](D:/wamp64/www/kpu/resources/views/admin/home/media-section-row.blade.php:1) | Tab selection, title, subtitle and content-type panels. |
| [resources/views/admin/home/media-item-row.blade.php:1](D:/wamp64/www/kpu/resources/views/admin/home/media-item-row.blade.php:1) | Blog choices, video file upload and News image/link rows. |
| [public/css/home-media-admin.css:1](D:/wamp64/www/kpu/public/css/home-media-admin.css:1) | New scoped styling for the home media forms. |
| [public/js/home-media-admin.js:1](D:/wamp64/www/kpu/public/js/home-media-admin.js:1) | Adds/removes groups and rows, switches types and handles upload previews/removal. |
| [resources/views/frondend/home.blade.php:458](D:/wamp64/www/kpu/resources/views/frondend/home.blade.php:458) | Replaces only the old blog block with the dynamic media include. |
| [resources/views/frondend/home-media.blade.php:1](D:/wamp64/www/kpu/resources/views/frondend/home-media.blade.php:1) | Dynamic tab IDs, headings and existing-style Blog, Videos and News cards. |
| [public/assets/css/home-media.css:1](D:/wamp64/www/kpu/public/assets/css/home-media.css:1) | New scoped frontend tab and video styles. |
| [public/assets/js/home-media.js:1](D:/wamp64/www/kpu/public/assets/js/home-media.js:1) | Frontend tab switching, keyboard navigation and pausing hidden videos. |
| [app/Http/Controllers/Admin/BlogController.php:165](D:/wamp64/www/kpu/app/Http/Controllers/Admin/BlogController.php:165) | Optional featured images and explicit featured/article/section image removal. |
| [resources/views/admin/blog/partials/post-editor.blade.php:50](D:/wamp64/www/kpu/resources/views/admin/blog/partials/post-editor.blade.php:50) | Adds removal controls for featured and article images. |
| [resources/views/admin/blog/partials/section-row.blade.php:30](D:/wamp64/www/kpu/resources/views/admin/blog/partials/section-row.blade.php:30) | Adds removal controls for content section images. |
| [resources/views/admin/blog/partials/image-upload.blade.php:15](D:/wamp64/www/kpu/resources/views/admin/blog/partials/image-upload.blade.php:15) | Adds opt-in image removal button and hidden save flag. |
| [resources/views/admin/blog/index.blade.php:19](D:/wamp64/www/kpu/resources/views/admin/blog/index.blade.php:19) | Omits the thumbnail when the featured image was removed. |
| [resources/views/frondend/blog/show.blade.php:31](D:/wamp64/www/kpu/resources/views/frondend/blog/show.blade.php:31) | Honors explicit article image removal while retaining the existing fallback for untouched posts. |
| [resources/views/layouts/admin.blade.php:64](D:/wamp64/www/kpu/resources/views/layouts/admin.blade.php:64) | Loads the separate admin stylesheet/script and adds the style scope. |
| [public/css/admin-design.css:1](D:/wamp64/www/kpu/public/css/admin-design.css:1) | New admin forms, headers and table styling; preserves the existing blog and CMS builder themes. |
| [public/js/admin-design.js:1](D:/wamp64/www/kpu/public/js/admin-design.js:1) | Two-second success messages and blog image removal previews. |
| [resources/views/admin/pages/edit.blade.php:6](D:/wamp64/www/kpu/resources/views/admin/pages/edit.blade.php:6) | Corrects the edit form heading to Pages. |
| [tests/Feature/HomeMediaTest.php:1](D:/wamp64/www/kpu/tests/Feature/HomeMediaTest.php:1) | Tests scoped saving, validation, uploads, row removal, dynamic rendering and optional blog images. |

## Verification

- Targeted tests: **17 passed, 182 assertions** (BlogPagesTest and HomeMediaTest).
- Full suite: **85 passed; 2 existing QualityPageTest errors**. Those tests run a pre-existing MySQL-only `ALTER TABLE ... MODIFY` migration under SQLite, at `database/migrations/2026_08_10_133000_change_sub_title_to_text_in_spaciality_features_table.php:13`.
- All Blade templates compiled; new JavaScript files passed syntax checks. The actual local home page and admin editor rendered successfully.
- Browser checks passed for all eight home/SEO links, section switching, type panel visibility and disabled fields, adding/removing video rows, frontend tab filtering, CMS create form theme, two-second messages and blog image removal previews.
- Full visual fidelity could not be confirmed because external admin CSS and font CDNs were unavailable to the preview browser. The existing external asset configuration was retained.

Preview helpers and screenshots are under `storage/framework/testing/home-media-*`. Original edited files were backed up under `storage/framework/testing/home-tabs-backup` before implementation (the blog list thumbnail guard is documented above).

