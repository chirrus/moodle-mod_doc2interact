# Doc2Interact for Moodle (mod_doc2interact)

![Moodle Plugin CI](https://github.com/chirrus/moodle-mod_doc2interact/actions/workflows/moodle-ci.yml/badge.svg)

Turn a PDF or DOCX document into a complete set of interactive learning resources inside your Moodle course, powered by AI.

## What it does

Doc2Interact is an activity module for teachers. The teacher selects a document and, in a few seconds, the plugin adds these activities to the same course section:

| Resource | Moodle activity |
|---|---|
| Interactive content page | Page |
| Self-assessment | Page |
| Discussion prompt | Forum (single simple discussion) |
| Task with file or online text submission | Assignment |
| Question bank (multiple choice and true/false) | File (GIFT format, ready to import) |
| Interactive activity (question set, crossword or single choice set) | H5P activity |

All activities are created with the standard Moodle course module API, so they behave, back up and restore like any other activity.

## How it works

1. A teacher adds a **Doc2Interact** activity to the course. It is hidden from students by default.
2. The teacher opens it and selects a PDF or DOCX file.
3. The text is extracted **in the teacher's browser**. The file is never uploaded to the Moodle server.
4. The plugin sends the text to the Doc2Interact service, which generates the content with AI.
5. The activities are created in the same course section.

## Requirements

- Moodle 4.1 to 4.5
- Outgoing HTTPS access from the Moodle server to the Doc2Interact service
- The teacher's browser loads PDF.js and Mammoth from cdnjs.cloudflare.com to read the document

## Installation

1. Download the ZIP of the latest release.
2. Go to *Site administration > Plugins > Install plugins* and upload the ZIP.
3. Follow the installation steps.
4. Go to *Site administration > Plugins > Activity modules > Doc2Interact* and review the settings.

## Configuration

| Setting | Description | Default |
|---|---|---|
| Service URL | Doc2Interact service endpoint | `https://doc2interact.com` |
| Access key | Institutional access key | Free demo key with limited credits |

Institutions can request their own access key at [doc2interact.com](https://doc2interact.com).

## Capabilities

| Capability | Default roles | Purpose |
|---|---|---|
| `mod/doc2interact:addinstance` | Editing teacher, Manager | Add the activity to a course |
| `mod/doc2interact:generate` | Editing teacher, Manager | Generate content from a document |
| `mod/doc2interact:view` | Student, Teacher, Editing teacher, Manager | Open the activity (students only see an information message) |

## Privacy

- The document file never leaves the teacher's device: only the extracted text is sent.
- The service receives the document text, the title, the optional instructions and the institutional access key. No user identifiers are sent.
- The plugin does not store personal data. This is declared through the Moodle Privacy API.

## External services and libraries

- [Doc2Interact service](https://doc2interact.com): AI content generation.
- [PDF.js 3.11](https://mozilla.github.io/pdf.js/) and [Mammoth 1.6](https://github.com/mwilliamson/mammoth.js): text extraction in the browser, loaded from cdnjs on demand.

## Development

JavaScript sources are in `amd/src` and are compiled with Moodle's Grunt (`npx grunt amd --root=mod/doc2interact`). The CI workflow runs the Moodle code checker, PHPDoc checker, Mustache lint, Grunt, savepoint checks and validation.

## Author

Sergio Alejandro Pilar · [doc2interact.com](https://doc2interact.com) · doc2interact@gmail.com

## License

GNU GPL v3 or later. See [LICENSE](LICENSE).
