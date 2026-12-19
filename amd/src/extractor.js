// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Extracts the text of a PDF or DOCX file in the browser and puts it in the generator form.
 *
 * The file never leaves the teacher's device: only the extracted text is submitted.
 * PDF.js and Mammoth are loaded on demand from cdnjs.
 *
 * @module     mod_doc2interact/extractor
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getString} from 'core/str';

const PDFJS_URL = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
const PDFJS_WORKER_URL = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
const MAMMOTH_URL = 'https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js';

const SELECTORS = {
    fileInput: '#doc2interact-docfile',
    status: '[data-region="doc2interact-status"]',
    textArea: '#id_documenttext',
    submitButton: '#id_submitbutton',
};

/**
 * Loads an external library through RequireJS (both libraries are UMD builds).
 *
 * @param {string} url Library URL
 * @returns {Promise<Object>} The library module
 */
const loadLibrary = (url) => new Promise((resolve, reject) => {
    window.require([url], resolve, reject);
});

/**
 * Extracts the text of a PDF file.
 *
 * @param {File} file The PDF file
 * @returns {Promise<string>} The extracted text
 */
const extractPdf = async(file) => {
    const pdfjsLib = await loadLibrary(PDFJS_URL);
    pdfjsLib.GlobalWorkerOptions.workerSrc = PDFJS_WORKER_URL;

    const pdf = await pdfjsLib.getDocument({data: await file.arrayBuffer()}).promise;
    const pages = [];
    for (let i = 1; i <= pdf.numPages; i++) {
        const page = await pdf.getPage(i);
        const content = await page.getTextContent();
        pages.push(content.items.map((item) => item.str).join(' '));
    }
    return pages.join('\n');
};

/**
 * Extracts the text of a DOCX file.
 *
 * @param {File} file The DOCX file
 * @returns {Promise<string>} The extracted text
 */
const extractDocx = async(file) => {
    const mammoth = await loadLibrary(MAMMOTH_URL);
    const result = await mammoth.extractRawText({arrayBuffer: await file.arrayBuffer()});
    return result.value;
};

/**
 * Handles the selection of a file.
 *
 * @param {Event} e The change event
 */
const handleFileChange = async(e) => {
    const file = e.target.files[0];
    const status = document.querySelector(SELECTORS.status);
    const textArea = document.querySelector(SELECTORS.textArea);
    if (!file || !textArea) {
        return;
    }

    const extension = file.name.split('.').pop().toLowerCase();
    status.textContent = await getString('extracting', 'mod_doc2interact');

    try {
        let text = '';
        if (extension === 'pdf') {
            text = await extractPdf(file);
        } else if (extension === 'docx') {
            text = await extractDocx(file);
        } else {
            status.textContent = await getString('error_filetype', 'mod_doc2interact');
            return;
        }
        textArea.value = text.trim();
        status.textContent = await getString('extracted', 'mod_doc2interact');
    } catch (error) {
        textArea.value = '';
        status.textContent = await getString('error_extract', 'mod_doc2interact', error.message);
    }
};

/**
 * Disables the submit button while the content is being generated.
 *
 * Runs after the form validation, so the button stays enabled if the form is not sent.
 *
 * @param {Event} e The submit event
 */
const handleSubmit = (e) => {
    setTimeout(async() => {
        const button = document.querySelector(SELECTORS.submitButton);
        if (e.defaultPrevented || !button) {
            return;
        }
        button.disabled = true;
        button.value = await getString('generating', 'mod_doc2interact');
    }, 0);
};

/**
 * Initialises the module.
 */
export const init = () => {
    const fileInput = document.querySelector(SELECTORS.fileInput);
    if (!fileInput) {
        return;
    }
    fileInput.addEventListener('change', handleFileChange);
    fileInput.closest('form').addEventListener('submit', handleSubmit);
};
