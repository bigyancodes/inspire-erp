const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

class FormDataMock {
    constructor() { this.entries = []; }
    append(key, value) { this.entries.push([key, value]); }
    getAll(key) { return this.entries.filter(([entryKey]) => entryKey === key).map(([, value]) => value); }
}

class FileMock {
    constructor(parts, name, options = {}) {
        this.parts = parts;
        this.name = name;
        this.type = options.type;
    }
    async arrayBuffer() { return new Uint8Array([2]).buffer; }
}

const context = {
    window: {},
    FormData: FormDataMock,
    File: FileMock,
    PDFLib: {
        PDFDocument: {
            async load() { return { getPageCount: () => 2 }; },
            async create() {
                return {
                    async copyPages(_source, indexes) { return indexes; },
                    addPage() {},
                    async save() { return new Uint8Array([1]); },
                };
            },
        },
    },
};
context.window.PDFLib = context.PDFLib;
vm.runInNewContext(fs.readFileSync('public/js/smart-dossier-upload.js', 'utf8'), context);

(async () => {
    const pdfA = new FileMock([], 'same.pdf');
    const pdfB = new FileMock([], 'same.pdf');
    const photo = new FileMock([], 'portrait.jpg');
    const upload = await context.window.prepareSmartDossierUpload([pdfA, photo, pdfB]);

    assert.equal(upload.getAll('files[]').length, 5);
    assert.equal(upload.getAll('master_files[]').length, 2);
    assert.equal(upload.getAll('page_sources[0][master_index]')[0], '0');
    assert.equal(upload.getAll('page_sources[1][page_number]')[0], '2');
    assert.equal(upload.getAll('page_sources[3][master_index]')[0], '1');
    assert.equal(upload.getAll('page_sources[4][page_number]')[0], '2');
    assert.equal(upload.getAll('files[]')[2], photo);

    global.self = global;
    vm.runInThisContext(fs.readFileSync('public/vendor/pdf-lib/pdf-lib.min.js', 'utf8'));
    const PDFLib = global.PDFLib;
    global.window = { PDFLib };
    global.PDFLib = PDFLib;
    vm.runInThisContext(fs.readFileSync('public/js/smart-dossier-upload.js', 'utf8'));
    const originalBytes = fs.readFileSync('tests/Fixtures/two_page_dossier.pdf');
    const realUpload = await global.window.prepareSmartDossierUpload([
        new File([originalBytes], 'mixed.pdf', { type: 'application/pdf' }),
    ]);
    assert.equal(realUpload.getAll('files[]').length, 2);
    assert.equal(realUpload.getAll('master_files[]').length, 1);
    for (const page of realUpload.getAll('files[]')) {
        assert.equal((await PDFLib.PDFDocument.load(await page.arrayBuffer())).getPageCount(), 1);
    }
    assert.equal((await PDFLib.PDFDocument.load(await realUpload.getAll('master_files[]')[0].arrayBuffer())).getPageCount(), 2);
})().catch(error => { console.error(error); process.exitCode = 1; });
