const { PDFDocument, PDFName, PDFDict } = PDFLib;

// Detecta si el documento contiene una firma digital
function tieneFirmaDigital(pdfDoc) {
  for (const [, obj] of pdfDoc.context.enumerateIndirectObjects()) {
    if (obj instanceof PDFDict) {
      const type = obj.get(PDFName.of('Type'));
      const ft = obj.get(PDFName.of('FT'));
      if (
        type === PDFName.of('Sig') ||
        ft === PDFName.of('Sig') ||
        obj.has(PDFName.of('ByteRange'))
      ) {
        return true;
      }
    }
  }
  return false;
}

// Lee los metadatos originales sin modificar fechas ni programas
async function leerMetadatosSeguros(arrayBuffer) {
  const pdfDoc = await PDFDocument.load(arrayBuffer, { updateMetadata: false });

  return {
    title: pdfDoc.getTitle() || '',
    author: pdfDoc.getAuthor() || '',
    subject: pdfDoc.getSubject() || '',
    keywords: pdfDoc.getKeywords() || '',
    creator: pdfDoc.getCreator() || '',
    producer: pdfDoc.getProducer() || '',
    creationDate: pdfDoc.getCreationDate() || null,
    modificationDate: pdfDoc.getModificationDate() || null,
    tieneFirma: tieneFirmaDigital(pdfDoc)
  };
}

// Crea un PDF nuevo desde cero (sin historial incremental ni XMP oculto)
async function guardarPdfLimpio(arrayBuffer, datos) {
  const originalPdf = await PDFDocument.load(arrayBuffer, { updateMetadata: false });

  // Documento nuevo: evita guardar cambios al final del archivo anterior
  const nuevoPdf = await PDFDocument.create({ updateMetadata: false });
  const paginas = await nuevoPdf.copyPages(originalPdf, originalPdf.getPageIndices());
  paginas.forEach((pagina) => nuevoPdf.addPage(pagina));

  // Elimina metadatos XMP ocultos del documento y de las páginas
  nuevoPdf.catalog.delete(PDFName.of('Metadata'));
  nuevoPdf.getPages().forEach((pagina) => {
    pagina.node.delete(PDFName.of('Metadata'));
  });

  // Aplica los datos principales
  nuevoPdf.setTitle(datos.title || '');
  nuevoPdf.setAuthor(datos.author || '');
  nuevoPdf.setSubject(datos.subject || '');

  const listaKeywords = (datos.keywords || '')
    .split(',')
    .map((k) => k.trim())
    .filter(Boolean);
  nuevoPdf.setKeywords(listaKeywords);

  // Mantiene Creator y Producer elegidos (evita que salga "pdf-lib")
  if (datos.creator) nuevoPdf.setCreator(datos.creator);
  if (datos.producer) nuevoPdf.setProducer(datos.producer);

  // Mantiene las fechas exactas indicadas
  if (datos.creationDate) {
    nuevoPdf.setCreationDate(new Date(datos.creationDate));
  }
  if (datos.modificationDate) {
    nuevoPdf.setModificationDate(new Date(datos.modificationDate));
  }

  return await nuevoPdf.save();
}