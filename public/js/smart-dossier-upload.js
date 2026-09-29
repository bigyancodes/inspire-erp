window.prepareSmartDossierUpload = async function (files) {
    const formData = new FormData();
    let pageCount = 0;
    let masterCount = 0;

    for (const file of files) {
        if (!/\.pdf$/i.test(file.name)) {
            formData.append('files[]', file);
            pageCount++;
            continue;
        }

        if (!window.PDFLib) {
            throw new Error('PDF splitter could not load. Please refresh the page and try again.');
        }

        let sourcePdf;
        try {
            sourcePdf = await PDFLib.PDFDocument.load(await file.arrayBuffer());
        } catch (error) {
            throw new Error(`Could not open ${file.name}. Please use a readable, unprotected PDF.`);
        }

        const sourcePageCount = sourcePdf.getPageCount();
        if (pageCount + sourcePageCount > 15) {
            throw new Error('Please scan at most 15 pages at a time.');
        }

        if (sourcePageCount <= 1) {
            formData.append('files[]', file);
            pageCount++;
            continue;
        }

        const masterIndex = masterCount++;
        formData.append('master_files[]', file);
        const baseName = file.name.replace(/\.pdf$/i, '');

        for (let pageIndex = 0; pageIndex < sourcePageCount; pageIndex++) {
            const pagePdf = await PDFLib.PDFDocument.create();
            const [page] = await pagePdf.copyPages(sourcePdf, [pageIndex]);
            pagePdf.addPage(page);
            const pageBytes = await pagePdf.save();
            const pageFile = new File([pageBytes], `${baseName} (Page ${pageIndex + 1}).pdf`, { type: 'application/pdf' });
            formData.append('files[]', pageFile);
            formData.append(`page_sources[${pageCount}][master_index]`, String(masterIndex));
            formData.append(`page_sources[${pageCount}][page_number]`, String(pageIndex + 1));
            pageCount++;
        }
    }

    if (pageCount === 0 || pageCount + masterCount > 20) {
        throw new Error('Please scan fewer files or pages at a time.');
    }

    return formData;
};
