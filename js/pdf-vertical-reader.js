/**
 * Render all PDF pages vertically one by one inside a container using local PDF.js.
 */
window.renderVerticalPdfReader = async function (readerEl, options) {
  if (!readerEl || readerEl.dataset.rendered === "1" || readerEl.dataset.rendering === "1") {
    return;
  }

  const opts = options || {};
  const pdfUrl = readerEl.getAttribute("data-pdf-url");
  if (!pdfUrl) return;

  readerEl.dataset.rendering = "1";

  try {
    if (typeof pdfjsLib === "undefined") {
      throw new Error("PDF.js library not loaded");
    }

    pdfjsLib.GlobalWorkerOptions.workerSrc = opts.workerSrc || "js/pdfjs/pdf.worker.min.js";
    const pdf = await pdfjsLib.getDocument(pdfUrl).promise;
    readerEl.innerHTML = "";

    const availableWidth = readerEl.clientWidth > 40 ? readerEl.clientWidth - 28 : 680;
    const maxPageWidth = Math.min(opts.maxPageWidth || 700, Math.max(280, availableWidth));
    const dpr = Math.min(window.devicePixelRatio || 1, 2);

    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
      const page = await pdf.getPage(pageNum);
      const baseViewport = page.getViewport({ scale: 1 });
      const cssScale = maxPageWidth / baseViewport.width;
      const renderViewport = page.getViewport({ scale: cssScale * dpr });

      const pageCard = document.createElement("div");
      pageCard.style.cssText =
        "width: 100%; max-width: " + maxPageWidth + "px; background: #ffffff; border-radius: 10px; " +
        "box-shadow: 0 8px 24px rgba(15, 23, 42, 0.14); overflow: hidden; border: 1px solid #cbd5e1;";

      const pageHeader = document.createElement("div");
      pageHeader.style.cssText =
        "padding: 6px 14px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; " +
        "justify-content: space-between; align-items: center; font-size: 0.78rem; color: #475569; font-weight: 600;";
      pageHeader.textContent = "Page " + pageNum + " of " + pdf.numPages;

      const canvas = document.createElement("canvas");
      canvas.width = Math.floor(renderViewport.width);
      canvas.height = Math.floor(renderViewport.height);
      canvas.style.cssText = "width: 100%; height: auto; display: block;";

      pageCard.appendChild(pageHeader);
      pageCard.appendChild(canvas);
      readerEl.appendChild(pageCard);

      const ctx = canvas.getContext("2d");
      await page.render({ canvasContext: ctx, viewport: renderViewport }).promise;
    }

    readerEl.dataset.rendered = "1";
  } catch (err) {
    readerEl.style.padding = "0";
    readerEl.innerHTML =
      '<iframe src="' + pdfUrl + '#view=FitH&navpanes=0&pagemode=none" ' +
      'style="width: 100%; height: ' + (opts.fallbackHeight || "76vh") + '; border: none; display: block;"></iframe>';
    readerEl.dataset.rendered = "1";
  } finally {
    readerEl.dataset.rendering = "0";
  }
};
