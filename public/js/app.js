/**
 * Berita Acara Digital Interactive Workbench Script
 * Handles live A4 paper sync, canvas signature pads, accessible modal preview,
 * placeholder test fill (honestly marked), and zoom controls.
 */

document.addEventListener('DOMContentLoaded', () => {
    const canvasPelanggan = document.getElementById('canvas-pelanggan');
    const canvasIforte = document.getElementById('canvas-iforte');
    const inputTtdPelanggan = document.getElementById('input-ttd-pelanggan');
    const inputTtdIforte = document.getElementById('input-ttd-iforte');

    const padPelanggan = initSignaturePad(canvasPelanggan, inputTtdPelanggan, 'pv-sig-img-pelanggan');
    const padIforte = initSignaturePad(canvasIforte, inputTtdIforte, 'pv-sig-img-iforte');

    const datePicker = document.getElementById('date_picker');
    const inputHari = document.getElementById('hari');
    const inputTanggal = document.getElementById('tanggal');
    const inputBulan = document.getElementById('bulan');
    const inputTahun = document.getElementById('tahun');

    const indonesianDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const indonesianMonths = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    if (datePicker) {
        datePicker.addEventListener('change', (e) => {
            if (!e.target.value) return;
            const d = new Date(e.target.value + 'T00:00:00');
            if (!isNaN(d.getTime())) {
                if (inputHari) inputHari.value = indonesianDays[d.getDay()];
                if (inputTanggal) inputTanggal.value = String(d.getDate()).padStart(2, '0');
                if (inputBulan) inputBulan.value = indonesianMonths[d.getMonth()];
                if (inputTahun) inputTahun.value = String(d.getFullYear());
                updatePreview();
            }
        });
    }

    const form = document.getElementById('form-berita-acara');
    if (form) {
        form.addEventListener('input', updatePreview);
        form.addEventListener('change', updatePreview);
    }

    const chkInstallation = document.getElementById('chk_installation');
    const chkMaintenance = document.getElementById('chk_maintenance');
    const chkTechnicalVisit = document.getElementById('chk_technical_visit');

    function updatePreview() {
        setText('pv-hari', (inputHari && inputHari.value) || '....................');
        setText('pv-tanggal', (inputTanggal && inputTanggal.value) || '..........');
        setText('pv-bulan', (inputBulan && inputBulan.value) || '..........');
        setText('pv-tahun', (inputTahun && inputTahun.value) || '........');

        setBoxCheck('pv-chk-installation', chkInstallation && chkInstallation.checked);
        setBoxCheck('pv-chk-maintenance', chkMaintenance && chkMaintenance.checked);
        setBoxCheck('pv-chk-technical_visit', chkTechnicalVisit && chkTechnicalVisit.checked);

        setText('pv-pelanggan-instansi', getVal('pelanggan_instansi'));
        setText('pv-pelanggan-diwakili', getVal('pelanggan_diwakili'));
        setText('pv-pelanggan-nama', getVal('pelanggan_nama'));
        setText('pv-pelanggan-jabatan', getVal('pelanggan_jabatan'));
        setText('pv-sig-nama-pelanggan', getVal('pelanggan_nama'));
        setText('pv-sig-jabatan-pelanggan', getVal('pelanggan_jabatan'));

        const alamat = getVal('pelanggan_alamat');
        const lines = alamat.split('\n').filter((l) => l.trim() !== '');
        setText('pv-pelanggan-alamat-1', lines[0] || '');
        setText('pv-pelanggan-alamat-2', lines[1] || '');

        setText('pv-iforte-nama', getVal('iforte_nama'));
        setText('pv-iforte-jabatan', getVal('iforte_jabatan'));
        setText('pv-sig-nama-iforte', getVal('iforte_nama'));
        setText('pv-sig-jabatan-iforte', getVal('iforte_jabatan'));

        const ket = getVal('keterangan');
        const ketLines = ket.split('\n').filter((l) => l.trim() !== '');
        for (let i = 0; i < 5; i++) {
            const el = document.getElementById(`pv-keterangan-${i}`);
            if (el) el.textContent = ketLines[i] || '';
        }
    }

    function getVal(id) {
        const el = document.getElementById(id);
        return el ? el.value.trim() : '';
    }

    function setText(id, val) {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    }

    function setBoxCheck(id, isChecked) {
        const el = document.getElementById(id);
        if (el) el.innerHTML = isChecked ? '&#10003;' : '&nbsp;';
    }

    // Native button snippet insertion
    document.querySelectorAll('.snippet-pill').forEach((pill) => {
        pill.addEventListener('click', () => {
            const textToAppend = pill.getAttribute('data-text');
            const textarea = document.getElementById('keterangan');
            if (textarea && textToAppend) {
                textarea.value = textarea.value.trim() === ''
                    ? textToAppend
                    : textarea.value + '\n' + textToAppend;
                updatePreview();
                textarea.focus();
            }
        });
    });

    // Explicitly labeled placeholder fill for layout testing (R-38: no fabricated company/person names)
    const btnDemo = document.getElementById('btn-demo-fill');
    if (btnDemo) {
        btnDemo.addEventListener('click', () => {
            if (chkInstallation) chkInstallation.checked = true;
            if (chkMaintenance) chkMaintenance.checked = false;
            if (chkTechnicalVisit) chkTechnicalVisit.checked = false;

            document.getElementById('pelanggan_instansi').value = '[NAMA PERUSAHAAN PELANGGAN]';
            document.getElementById('pelanggan_diwakili').value = '[NAMA PERWAKILAN PELANGGAN]';
            document.getElementById('pelanggan_nama').value = '[NAMA LENGKAP PIC]';
            document.getElementById('pelanggan_jabatan').value = '[JABATAN PIC PELANGGAN]';
            document.getElementById('pelanggan_alamat').value = '[ALAMAT GEDUNG / JALAN BARIS 1]\n[KOTA DAN KODE POS BARIS 2]';

            document.getElementById('iforte_nama').value = '[NAMA PETUGAS IFORTE]';
            document.getElementById('iforte_jabatan').value = '[JABATAN PETUGAS]';

            document.getElementById('keterangan').value =
                '[URAIAN 1: NOMOR CID DAN KAPASITAS LAYANAN]\n' +
                '[URAIAN 2: PERANGKAT YANG DIPASANG ATAU DIPERIKSA]\n' +
                '[URAIAN 3: HASIL PENGUKURAN REDAMAN / LATENCY]\n' +
                '[URAIAN 4: STATUS SERAH TERIMA OPERASIONAL]';

            updatePreview();
            showNotification('Template placeholder uji dimuat. Ganti dengan data asli sebelum mengunduh PDF.');
        });
    }

    // Reset form cleanly
    const btnReset = document.getElementById('btn-reset-form');
    if (btnReset) {
        btnReset.addEventListener('click', () => {
            if (confirm('Kosongkan seluruh isian formulir saat ini?')) {
                form.reset();
                if (padPelanggan) padPelanggan.clear();
                if (padIforte) padIforte.clear();
                updatePreview();
                showNotification('Formulir telah dikosongkan.');
            }
        });
    }

    // Accessible PDF Preview Modal (Escape to close + focus return)
    const btnModalPreview = document.getElementById('btn-live-preview');
    const modalPreview = document.getElementById('modal-pdf-preview');
    const modalClose = document.getElementById('modal-close-btn');
    const modalIframe = document.getElementById('modal-pdf-iframe');

    function closePreviewModal() {
        if (!modalPreview || !modalPreview.classList.contains('active')) return;
        modalPreview.classList.remove('active');
        modalPreview.setAttribute('aria-hidden', 'true');
        if (modalIframe) modalIframe.src = 'about:blank';
        if (btnModalPreview) btnModalPreview.focus();
    }

    if (btnModalPreview && form && modalPreview) {
        btnModalPreview.addEventListener('click', (e) => {
            e.preventDefault();
            document.getElementById('action_type').value = 'preview';
            const originalTarget = form.target;
            form.target = 'modal-pdf-iframe';
            modalPreview.classList.add('active');
            modalPreview.setAttribute('aria-hidden', 'false');
            if (modalClose) modalClose.focus();
            form.submit();
            form.target = originalTarget;
            document.getElementById('action_type').value = 'download';
        });

        modalPreview.addEventListener('click', (e) => {
            if (e.target === modalPreview) closePreviewModal();
        });
    }

    if (modalClose) {
        modalClose.addEventListener('click', closePreviewModal);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePreviewModal();
    });

    // Zoom controls for A4 preview
    let currentZoom = 1;
    const a4Paper = document.getElementById('a4-paper-element');
    const btnZoomIn = document.getElementById('btn-zoom-in');
    const btnZoomOut = document.getElementById('btn-zoom-out');
    const btnZoomReset = document.getElementById('btn-zoom-reset');

    if (btnZoomIn && a4Paper) {
        btnZoomIn.addEventListener('click', () => {
            currentZoom = Math.min(currentZoom + 0.1, 1.4);
            applyZoom();
        });
    }
    if (btnZoomOut && a4Paper) {
        btnZoomOut.addEventListener('click', () => {
            currentZoom = Math.max(currentZoom - 0.1, 0.7);
            applyZoom();
        });
    }
    if (btnZoomReset && a4Paper) {
        btnZoomReset.addEventListener('click', () => {
            currentZoom = 1;
            applyZoom();
        });
    }

    function applyZoom() {
        if (a4Paper) {
            a4Paper.style.transform = `scale(${currentZoom})`;
            const label = document.getElementById('zoom-level-label');
            if (label) label.textContent = `${Math.round(currentZoom * 100)}%`;
        }
    }

    updatePreview();
});

function initSignaturePad(canvas, hiddenInput, previewImgId) {
    if (!canvas) return null;

    const ctx = canvas.getContext('2d');
    let isDrawing = false;
    let points = [];
    const hint = canvas.parentElement.querySelector('.canvas-hint');

    function resizeCanvas() {
        const rect = canvas.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;
        canvas.width = Math.max(1, rect.width * dpr);
        canvas.height = Math.max(1, rect.height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.lineWidth = 2.2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = '#0A1D3D';
    }

    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return { x: clientX - rect.left, y: clientY - rect.top };
    }

    function startDrawing(e) {
        isDrawing = true;
        points = [];
        const pos = getPos(e);
        points.push(pos);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
        if (hint) hint.classList.add('hidden');
        if (e.type === 'touchstart') e.preventDefault();
    }

    function draw(e) {
        if (!isDrawing) return;
        const pos = getPos(e);
        points.push(pos);
        if (points.length >= 3) {
            const p1 = points[points.length - 2];
            const p2 = points[points.length - 1];
            const midPoint = { x: (p1.x + p2.x) / 2, y: (p1.y + p2.y) / 2 };
            ctx.quadraticCurveTo(p1.x, p1.y, midPoint.x, midPoint.y);
            ctx.stroke();
        }
        if (e.type === 'touchmove') e.preventDefault();
    }

    function stopDrawing() {
        if (!isDrawing) return;
        isDrawing = false;
        saveData();
    }

    function saveData() {
        const dataUrl = canvas.toDataURL('image/png');
        if (hiddenInput) hiddenInput.value = dataUrl;
        const pvImg = document.getElementById(previewImgId);
        if (pvImg) {
            pvImg.src = dataUrl;
            pvImg.style.display = 'block';
        }
    }

    function clear() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        points = [];
        if (hiddenInput) hiddenInput.value = '';
        if (hint) hint.classList.remove('hidden');
        const pvImg = document.getElementById(previewImgId);
        if (pvImg) {
            pvImg.src = '';
            pvImg.style.display = 'none';
        }
    }

    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    window.addEventListener('mouseup', stopDrawing);

    canvas.addEventListener('touchstart', startDrawing, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    window.addEventListener('touchend', stopDrawing);

    const clearBtn = canvas.parentElement.parentElement.querySelector('.btn-clear-sig');
    if (clearBtn) {
        clearBtn.addEventListener('click', (e) => {
            e.preventDefault();
            clear();
        });
    }

    return { canvas, ctx, clear, saveData, resizeCanvas };
}

function showNotification(msg) {
    const host = document.getElementById('ba-live-status');
    if (!host) return;
    host.innerHTML = '';
    const toast = document.createElement('div');
    toast.style.cssText = [
        'background: #0A1D3D',
        'color: #FFFFFF',
        'border: 1.5px solid #38BDF8',
        'padding: 12px 18px',
        'border-radius: 8px',
        'font-size: 0.88rem',
        'font-weight: 600',
        'max-width: 360px'
    ].join(';');
    toast.textContent = msg;
    host.appendChild(toast);

    setTimeout(() => {
        if (host.contains(toast)) host.removeChild(toast);
    }, 3500);
}
