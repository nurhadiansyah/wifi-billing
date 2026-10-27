/**
 * iForte Berita Acara - Interactive Frontend Engine
 */

document.addEventListener('DOMContentLoaded', () => {
    // Canvas & Signature Pads
    const canvasPelanggan = document.getElementById('canvas-pelanggan');
    const canvasIforte = document.getElementById('canvas-iforte');
    const inputTtdPelanggan = document.getElementById('input-ttd-pelanggan');
    const inputTtdIforte = document.getElementById('input-ttd-iforte');

    let padPelanggan = initSignaturePad(canvasPelanggan, inputTtdPelanggan, 'pv-sig-img-pelanggan');
    let padIforte = initSignaturePad(canvasIforte, inputTtdIforte, 'pv-sig-img-iforte');

    // Date Auto-Fill from Date Picker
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
            const d = new Date(e.target.value);
            if (!isNaN(d.getTime())) {
                const dayName = indonesianDays[d.getDay()];
                const dateNum = String(d.getDate()).padStart(2, '0');
                const monthName = indonesianMonths[d.getMonth()];
                const yearNum = String(d.getFullYear());

                if (inputHari) inputHari.value = dayName;
                if (inputTanggal) inputTanggal.value = dateNum;
                if (inputBulan) inputBulan.value = monthName;
                if (inputTahun) inputTahun.value = yearNum;

                updatePreview();
            }
        });
    }

    // Live Preview Synchronization
    const form = document.getElementById('form-berita-acara');
    if (form) {
        form.addEventListener('input', updatePreview);
        form.addEventListener('change', updatePreview);
    }

    // Job types change listener
    const chkInstallation = document.getElementById('chk_installation');
    const chkMaintenance = document.getElementById('chk_maintenance');
    const chkTechnicalVisit = document.getElementById('chk_technical_visit');

    function updatePreview() {
        // Date
        setText('pv-hari', inputHari.value || '....................');
        setText('pv-tanggal', inputTanggal.value || '..........');
        setText('pv-bulan', inputBulan.value || '..........');
        setText('pv-tahun', inputTahun.value || '........');

        // Checkboxes
        setBoxCheck('pv-chk-installation', chkInstallation && chkInstallation.checked);
        setBoxCheck('pv-chk-maintenance', chkMaintenance && chkMaintenance.checked);
        setBoxCheck('pv-chk-technical_visit', chkTechnicalVisit && chkTechnicalVisit.checked);

        // Pelanggan
        setText('pv-pelanggan-instansi', getVal('pelanggan_instansi'));
        setText('pv-pelanggan-diwakili', getVal('pelanggan_diwakili'));
        setText('pv-pelanggan-nama', getVal('pelanggan_nama'));
        setText('pv-pelanggan-jabatan', getVal('pelanggan_jabatan'));
        setText('pv-sig-nama-pelanggan', getVal('pelanggan_nama'));
        setText('pv-sig-jabatan-pelanggan', getVal('pelanggan_jabatan'));

        // Address Lines
        const alamat = getVal('pelanggan_alamat');
        const lines = alamat.split('\n').filter(l => l.trim() !== '');
        setText('pv-pelanggan-alamat-1', lines[0] || '');
        setText('pv-pelanggan-alamat-2', lines[1] || '');

        // iForte
        setText('pv-iforte-nama', getVal('iforte_nama'));
        setText('pv-iforte-jabatan', getVal('iforte_jabatan'));
        setText('pv-sig-nama-iforte', getVal('iforte_nama'));
        setText('pv-sig-jabatan-iforte', getVal('iforte_jabatan'));

        // Keterangan statement lines (5 lines)
        const ket = getVal('keterangan');
        const ketLines = ket.split('\n').filter(l => l.trim() !== '');
        for (let i = 0; i < 5; i++) {
            const el = document.getElementById(`pv-keterangan-${i}`);
            if (el) {
                el.textContent = ketLines[i] || '';
            }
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

    // Snippets insertion
    document.querySelectorAll('.snippet-pill').forEach(pill => {
        pill.addEventListener('click', () => {
            const textToAppend = pill.getAttribute('data-text');
            const textarea = document.getElementById('keterangan');
            if (textarea && textToAppend) {
                if (textarea.value.trim() === '') {
                    textarea.value = textToAppend;
                } else {
                    textarea.value += '\n' + textToAppend;
                }
                updatePreview();
                textarea.focus();
            }
        });
    });

    // Auto-fill Demo Data
    const btnDemo = document.getElementById('btn-demo-fill');
    if (btnDemo) {
        btnDemo.addEventListener('click', () => {
            if (chkInstallation) chkInstallation.checked = true;
            if (chkMaintenance) chkMaintenance.checked = false;
            if (chkTechnicalVisit) chkTechnicalVisit.checked = false;

            document.getElementById('pelanggan_instansi').value = 'PT. BANK CENTRAL ASIA TBK';
            document.getElementById('pelanggan_diwakili').value = 'Bpk. Hendra Gunawan';
            document.getElementById('pelanggan_nama').value = 'Hendra Gunawan';
            document.getElementById('pelanggan_jabatan').value = 'Head of IT Infrastructure & Network';
            document.getElementById('pelanggan_alamat').value = 'Menara BCA Lt. 28, Jl. M.H. Thamrin No. 1\nJakarta Pusat, DKI Jakarta 10310';

            document.getElementById('iforte_nama').value = 'Rian Pratama, S.T.';
            document.getElementById('iforte_jabatan').value = 'Field Project Engineer iForte';

            document.getElementById('keterangan').value =
                'Aktivasi link Metro-E Dedicated 500 Mbps CID: IF-BCA-2026-9081\n' +
                'Pemasangan & konfigurasi Router Cisco ISR 4331 + SFP 10G di Rack Room 3B\n' +
                'Hasil pengetesan latency 1.8ms ke Core iForte, Packet Loss 0%, Jitter 0.2ms\n' +
                'Uji coba throughput stabil 500 Mbps download & 500 Mbps upload (1:1)\n' +
                'Koneksi telah diserahterimakan dan berjalan normal operasional.';

            // Draw a realistic sample digital signature
            drawSampleSignature(padPelanggan, 'Pelanggan');
            drawSampleSignature(padIforte, 'iForte');

            updatePreview();

            // Notify user
            showNotification('✨ Contoh data berhasil diisi otomatis!');
        });
    }

    // Reset Form
    const btnReset = document.getElementById('btn-reset-form');
    if (btnReset) {
        btnReset.addEventListener('click', () => {
            if (confirm('Apakah Anda yakin ingin mengosongkan seluruh form?')) {
                form.reset();
                if (padPelanggan) padPelanggan.clear();
                if (padIforte) padIforte.clear();
                updatePreview();
            }
        });
    }

    // Preview in Modal
    const btnModalPreview = document.getElementById('btn-live-preview');
    const modalPreview = document.getElementById('modal-pdf-preview');
    const modalClose = document.getElementById('modal-close-btn');
    const modalIframe = document.getElementById('modal-pdf-iframe');

    if (btnModalPreview && form) {
        btnModalPreview.addEventListener('click', (e) => {
            e.preventDefault();
            // Set action type to preview
            document.getElementById('action_type').value = 'preview';
            
            // We can post via a temporary target to the iframe
            const originalTarget = form.target;
            form.target = 'modal-pdf-iframe';
            modalPreview.classList.add('active');
            form.submit();
            form.target = originalTarget;
            document.getElementById('action_type').value = 'download';
        });
    }

    if (modalClose && modalPreview) {
        modalClose.addEventListener('click', () => {
            modalPreview.classList.remove('active');
            if (modalIframe) modalIframe.src = 'about:blank';
        });
    }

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

    // Initial update
    updatePreview();
});

/**
 * Signature Pad Initializer with Canvas
 */
function initSignaturePad(canvas, hiddenInput, previewImgId) {
    if (!canvas) return null;

    const ctx = canvas.getContext('2d');
    let isDrawing = false;
    let points = [];
    const hint = canvas.parentElement.querySelector('.canvas-hint');

    // Scale canvas for high-DPI displays
    function resizeCanvas() {
        const rect = canvas.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;
        canvas.width = rect.width * dpr;
        canvas.height = rect.height * dpr;
        ctx.scale(dpr, dpr);
        ctx.lineWidth = 2.2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = '#0f172a';
    }

    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return {
            x: clientX - rect.left,
            y: clientY - rect.top
        };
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
            const midPoint = {
                x: (p1.x + p2.x) / 2,
                y: (p1.y + p2.y) / 2
            };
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
        // Export transparent PNG / JPEG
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

    // Events
    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    window.addEventListener('mouseup', stopDrawing);

    canvas.addEventListener('touchstart', startDrawing, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    window.addEventListener('touchend', stopDrawing);

    // Clear button
    const clearBtn = canvas.parentElement.parentElement.querySelector('.btn-clear-sig');
    if (clearBtn) {
        clearBtn.addEventListener('click', (e) => {
            e.preventDefault();
            clear();
        });
    }

    return {
        canvas,
        ctx,
        clear,
        saveData,
        resizeCanvas
    };
}

/**
 * Draw realistic stylized signature for Demo
 */
function drawSampleSignature(pad, label) {
    if (!pad) return;
    const canvas = pad.canvas;
    const ctx = pad.ctx;
    const hint = canvas.parentElement.querySelector('.canvas-hint');
    if (hint) hint.classList.add('hidden');

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.lineWidth = 2.2;
    ctx.strokeStyle = '#1e3a8a';

    const rect = canvas.getBoundingClientRect();
    const w = rect.width;
    const h = rect.height;

    ctx.beginPath();
    // Swirl
    const startX = w * 0.15;
    const startY = h * 0.65;
    ctx.moveTo(startX, startY);
    ctx.bezierCurveTo(startX + 20, startY - 40, startX + 40, startY + 20, startX + 70, startY - 25);
    ctx.bezierCurveTo(startX + 90, startY - 40, startX + 110, startY + 10, startX + 140, startY - 10);
    ctx.bezierCurveTo(startX + 160, startY - 20, startX + 180, startY + 20, startX + 210, startY - 5);

    // Underline flourish
    ctx.moveTo(startX + 10, startY + 20);
    ctx.bezierCurveTo(startX + 80, startY + 25, startX + 160, startY + 15, startX + 220, startY + 22);

    ctx.stroke();
    pad.saveData();
}

/**
 * Toast Notification
 */
function showNotification(msg) {
    let toast = document.getElementById('app-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'app-toast';
        toast.style.cssText = `
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #1e293b;
            color: #f8fafc;
            border: 1px solid #3b82f6;
            padding: 12px 20px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            font-size: 0.9rem;
            font-weight: 600;
            z-index: 9999;
            transition: all 0.3s ease;
            transform: translateY(20px);
            opacity: 0;
            pointer-events: none;
        `;
        document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.style.transform = 'translateY(0)';
    toast.style.opacity = '1';

    setTimeout(() => {
        toast.style.transform = 'translateY(20px)';
        toast.style.opacity = '0';
    }, 3000);
}
