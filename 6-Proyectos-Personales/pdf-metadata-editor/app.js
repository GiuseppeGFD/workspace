let archivoBytes = null;
let nombreOriginal = 'documento.pdf';

const pdfInput = document.getElementById('pdfInput');
const nombreArchivo = document.getElementById('nombreArchivo');
const avisoFirma = document.getElementById('avisoFirma');
const metaForm = document.getElementById('metaForm');
const btnIgualarFechas = document.getElementById('btnIgualarFechas');
const estado = document.getElementById('estado');

function formatearFechaInput(fecha) {
  if (!fecha || Number.isNaN(new Date(fecha).getTime())) return '';
  const d = new Date(fecha);
  const offset = d.getTimezoneOffset() * 60000;
  return new Date(d.getTime() - offset).toISOString().slice(0, 16);
}

pdfInput.addEventListener('change', async (e) => {
  const file = e.target.files[0];
  if (!file) return;

  try {
    estado.textContent = '';
    nombreOriginal = file.name;
    nombreArchivo.textContent = `Archivo cargado: ${file.name}`;

    archivoBytes = await file.arrayBuffer();
    const meta = await leerMetadatosSeguros(archivoBytes);

    document.getElementById('title').value = meta.title;
    document.getElementById('author').value = meta.author;
    document.getElementById('subject').value = meta.subject;
    document.getElementById('keywords').value = meta.keywords;
    document.getElementById('creator').value = meta.creator;
    document.getElementById('producer').value = meta.producer;
    document.getElementById('creationDate').value = formatearFechaInput(meta.creationDate);
    document.getElementById('modificationDate').value = formatearFechaInput(meta.modificationDate);

    avisoFirma.hidden = !meta.tieneFirma;
    metaForm.hidden = false;
  } catch (error) {
    estado.style.color = '#f87171';
    estado.textContent = 'No se pudo leer el PDF (puede estar protegido con contraseña).';
  }
});

btnIgualarFechas.addEventListener('click', () => {
  const creacion = document.getElementById('creationDate').value;
  if (creacion) {
    document.getElementById('modificationDate').value = creacion;
  }
});

metaForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  if (!archivoBytes) return;

  try {
    const datos = {
      title: document.getElementById('title').value,
      author: document.getElementById('author').value,
      subject: document.getElementById('subject').value,
      keywords: document.getElementById('keywords').value,
      creator: document.getElementById('creator').value,
      producer: document.getElementById('producer').value,
      creationDate: document.getElementById('creationDate').value,
      modificationDate: document.getElementById('modificationDate').value
    };

    const pdfLimpio = await guardarPdfLimpio(archivoBytes, datos);
    const blob = new Blob([pdfLimpio], { type: 'application/pdf' });
    const url = URL.createObjectURL(blob);

    const enlace = document.createElement('a');
    enlace.href = url;
    enlace.download = nombreOriginal;
    enlace.click();
    URL.revokeObjectURL(url);

    estado.style.color = '#4ade80';
    estado.textContent = 'PDF guardado sin rastros ni metadatos ocultos.';
  } catch (error) {
    estado.style.color = '#f87171';
    estado.textContent = 'Error al generar el PDF limpio.';
  }
});