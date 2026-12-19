# Changelog

## 1.3.0 (2026-12-19)

Changes requested in the plugin directory review (CONTRIB-10594):

- Added the Privacy API declaration of the data sent to the Doc2Interact service.
- Added backup and restore support.
- Added the course_module_instance_list_viewed event, an index.php page and a content_generated event.
- Activities are now created with the core create_module() API instead of direct database writes.
- Generated HTML is stored in each page activity's own file area, so students can open it even when the generator activity is hidden.
- Submitted text is cleaned with PARAM_TEXT instead of PARAM_RAW, and HTML from the service is cleaned before it is stored.
- Moved the logic out of view.php into autoloaded classes (api_client, resource_builder, generate_form).
- Replaced the inline HTML and JavaScript with a Moodle form, Mustache templates and an AMD module.
- Uses Moodle's curl class and draft file areas instead of curl_init() and temporary files.
- All strings are now in the English language pack; translations are managed in AMOS.
- Added the addinstance capability, GPL headers, PHPDoc blocks and the Moodle coding style.
- Added a GitHub Actions workflow with moodle-plugin-ci.
- The repository was renamed to moodle-mod_doc2interact.
