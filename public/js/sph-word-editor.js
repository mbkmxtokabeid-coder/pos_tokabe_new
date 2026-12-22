/**
 * SPH Word-Like Rich Text Editor (100% Local, Zero CDN Dependency)
 * Mendukung Bold, Italic, Underline, Strikethrough, Heading, Font Size,
 * Warna Teks, Highlight/Warna Sel, Rata Kiri/Tengah/Kanan/Justify,
 * Bullet/Numbered List, Indent/Outdent, Sisipkan Tabel, & Edit Baris/Kolom Tabel.
 */
(function (global) {
    'use strict';

    const OFFER_TABLE_TEMPLATE =
        '<table style="width: 100%; border-collapse: collapse;">' +
            '<thead>' +
                '<tr>' +
                    '<th style="width: 22%; text-align: center;">Uraian Pekerjaan</th>' +
                    '<th style="width: 40%; text-align: center;">Spesifikasi</th>' +
                    '<th style="width: 16%; text-align: center;">Qty/<br>Min Order</th>' +
                    '<th style="width: 22%; text-align: center;">Harga Satuan</th>' +
                '</tr>' +
            '</thead>' +
            '<tbody>' +
                '<tr>' +
                    '<td>Kalender Dinding</td>' +
                    '<td>- Ukuran 60 x 40 cm<br>- Bahan Tik 260 gsm<br>- 13 lembar<br>- Finishing ring<br>- Lamit doff</td>' +
                    '<td style="text-align: center;">500</td>' +
                    '<td style="text-align: center;">Rp 75.600</td>' +
                '</tr>' +
            '</tbody>' +
        '</table><p><br></p>';

    function buildTableHtml(rows, cols) {
        let html = '<table style="width: 100%; border-collapse: collapse;"><thead><tr>';
        for (let c = 0; c < cols; c++) {
            html += '<th style="text-align: center;">Kolom ' + (c + 1) + '</th>';
        }
        html += '</tr></thead><tbody>';
        for (let r = 1; r < rows; r++) {
            html += '<tr>';
            for (let c = 0; c < cols; c++) {
                html += '<td>&nbsp;</td>';
            }
            html += '</tr>';
        }
        html += '</tbody></table><p><br></p>';
        return html;
    }

    function escapePlainToHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return '<p>' + div.innerHTML.replace(/\r?\n/g, '<br>') + '</p>';
    }

    function initSphWordEditor(textarea, options) {
        if (!textarea) return null;
        options = options || {};

        const wrapper = document.createElement('div');
        wrapper.className = 'sph-word-editor' + (options.compact ? ' sph-word-editor--compact' : '');

        // ===== TOOLBAR =====
        const toolbar = document.createElement('div');
        toolbar.className = 'sph-word-toolbar';
        toolbar.innerHTML =
            '<div class="sph-word-group">' +
                '<select class="sph-word-select" data-cmd="formatBlock" title="Gaya Paragraf / Heading">' +
                    '<option value="P">Normal</option>' +
                    '<option value="H2">Judul Besar</option>' +
                    '<option value="H3">Sub Judul</option>' +
                    '<option value="H4">Judul Kecil</option>' +
                '</select>' +
                '<select class="sph-word-select" data-cmd="fontSizePx" title="Ukuran Huruf">' +
                    '<option value="">Ukuran</option>' +
                    '<option value="10px">10 pt</option>' +
                    '<option value="11px">11 pt</option>' +
                    '<option value="12px">12 pt</option>' +
                    '<option value="14px">14 pt</option>' +
                    '<option value="16px">16 pt</option>' +
                    '<option value="18px">18 pt</option>' +
                    '<option value="20px">20 pt</option>' +
                '</select>' +
            '</div>' +

            '<div class="sph-word-group">' +
                '<button type="button" class="sph-word-btn" data-cmd="bold" title="Tebal (Ctrl+B)"><strong>B</strong></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="italic" title="Miring (Ctrl+I)"><em>I</em></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="underline" title="Garis Bawah (Ctrl+U)"><u>U</u></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="strikeThrough" title="Coret"><s>S</s></button>' +
                '<span class="sph-word-color-wrap" title="Warna Teks">' +
                    '<button type="button" class="sph-word-btn" tabindex="-1"><span style="border-bottom: 2.5px solid #EF4444; padding: 0 2px;">A</span></button>' +
                    '<input type="color" class="sph-word-color-input" data-cmd="foreColor" value="#111827" title="Pilih Warna Teks">' +
                '</span>' +
            '</div>' +

            '<div class="sph-word-group">' +
                '<button type="button" class="sph-word-btn" data-cmd="justifyLeft" title="Rata Kiri"><i class="ri-align-left"></i></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="justifyCenter" title="Rata Tengah"><i class="ri-align-center"></i></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="justifyRight" title="Rata Kanan"><i class="ri-align-right"></i></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="justifyFull" title="Rata Kanan-Kiri (Justify)"><i class="ri-align-justify"></i></button>' +
            '</div>' +

            '<div class="sph-word-group">' +
                '<button type="button" class="sph-word-btn" data-cmd="insertUnorderedList" title="Daftar Poin (Bullet)"><i class="ri-list-unordered"></i></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="insertOrderedList" title="Daftar Bernomor"><i class="ri-list-ordered"></i></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="outdent" title="Kurangi Indentasi"><i class="ri-indent-decrease"></i></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="indent" title="Tambah Indentasi"><i class="ri-indent-increase"></i></button>' +
            '</div>' +

            '<div class="sph-word-group">' +
                '<div class="sph-word-popover-wrap">' +
                    '<button type="button" class="sph-word-btn sph-word-btn--accent" data-action="toggle-table-grid" title="Sisipkan Tabel Bebas">' +
                        '<i class="ri-table-2"></i> Tabel' +
                    '</button>' +
                    '<div class="sph-word-grid-popover" data-role="table-grid-popover">' +
                        '<div class="sph-word-grid-title" data-role="table-grid-label">Pilih ukuran tabel</div>' +
                        '<div class="sph-word-grid" data-role="table-grid"></div>' +
                    '</div>' +
                '</div>' +
                '<button type="button" class="sph-word-btn sph-word-btn--accent" data-action="insert-offer-table" title="Sisipkan Template Tabel Penawaran 4 Kolom">' +
                    '<i class="ri-layout-grid-line"></i> Template Penawaran' +
                '</button>' +
            '</div>' +

            '<div class="sph-word-group">' +
                '<button type="button" class="sph-word-btn" data-cmd="undo" title="Undo (Ctrl+Z)"><i class="ri-arrow-go-back-line"></i></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="redo" title="Redo (Ctrl+Y)"><i class="ri-arrow-go-forward-line"></i></button>' +
                '<button type="button" class="sph-word-btn" data-cmd="removeFormat" title="Hapus Format Teks"><i class="ri-format-clear"></i></button>' +
            '</div>';

        // ===== CONTEXTUAL TABLE BAR =====
        const tablebar = document.createElement('div');
        tablebar.className = 'sph-word-tablebar';
        tablebar.innerHTML =
            '<span class="sph-word-tablebar-label"><i class="ri-table-line me-1"></i>Alat Tabel:</span>' +
            '<button type="button" class="sph-word-tbtn" data-tbl="addRowBelow">+ Baris Bawah</button>' +
            '<button type="button" class="sph-word-tbtn" data-tbl="addRowAbove">+ Baris Atas</button>' +
            '<button type="button" class="sph-word-tbtn" data-tbl="addColRight">+ Kolom Kanan</button>' +
            '<button type="button" class="sph-word-tbtn" data-tbl="addColLeft">+ Kolom Kiri</button>' +
            '<button type="button" class="sph-word-tbtn" data-tbl="toggleHeader">Header / Sel Biasa</button>' +
            '<span class="sph-word-color-wrap" title="Warna Latar Sel / Header">' +
                '<button type="button" class="sph-word-tbtn" tabindex="-1"><i class="ri-paint-fill"></i> Warna Sel</button>' +
                '<input type="color" class="sph-word-color-input" data-tbl="cellBg" value="#FFFFFF">' +
            '</span>' +
            '<button type="button" class="sph-word-tbtn" data-tbl="clearCellBg">Polos (Putih)</button>' +
            '<button type="button" class="sph-word-tbtn sph-word-tbtn--danger" data-tbl="delRow">Hapus Baris</button>' +
            '<button type="button" class="sph-word-tbtn sph-word-tbtn--danger" data-tbl="delCol">Hapus Kolom</button>' +
            '<button type="button" class="sph-word-tbtn sph-word-tbtn--danger" data-tbl="delTable">Hapus Tabel</button>';

        // ===== PAPER EDITABLE AREA =====
        const stage = document.createElement('div');
        stage.className = 'sph-word-paper-stage';

        const editable = document.createElement('div');
        editable.className = 'sph-word-editable';
        editable.contentEditable = 'true';
        editable.setAttribute('spellcheck', 'false');

        const initialRaw = (textarea.value || '').trim();
        if (initialRaw) {
            editable.innerHTML = /<[a-z][\s\S]*>/i.test(initialRaw)
                ? initialRaw
                : escapePlainToHtml(initialRaw);
        } else {
            editable.innerHTML = '<p><br></p>';
        }

        stage.appendChild(editable);
        wrapper.appendChild(toolbar);
        wrapper.appendChild(tablebar);
        wrapper.appendChild(stage);

        textarea.style.display = 'none';
        textarea.parentNode.insertBefore(wrapper, textarea.nextSibling);

        // ===== STATE =====
        let activeCell = null;
        let savedRange = null;

        function syncToTextarea() {
            const clone = editable.cloneNode(true);
            clone.querySelectorAll('.sph-cell-active').forEach(function (el) {
                el.classList.remove('sph-cell-active');
                if (el.getAttribute('class') === '') el.removeAttribute('class');
            });
            textarea.value = clone.innerHTML.trim();
            if (typeof options.onChange === 'function') {
                options.onChange(textarea.value);
            }
        }

        function saveSelection() {
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0) {
                const r = sel.getRangeAt(0);
                if (editable.contains(r.commonAncestorContainer)) {
                    savedRange = r.cloneRange();
                }
            }
        }

        function restoreSelection() {
            editable.focus();
            if (savedRange) {
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(savedRange);
            }
        }

        function updateActiveCell() {
            const sel = window.getSelection();
            let found = null;
            if (sel && sel.rangeCount > 0) {
                let node = sel.anchorNode;
                if (node && node.nodeType === 3) node = node.parentNode;
                if (node && editable.contains(node) && typeof node.closest === 'function') {
                    found = node.closest('td, th');
                }
            }
            if (activeCell && activeCell !== found) {
                activeCell.classList.remove('sph-cell-active');
            }
            activeCell = found;
            if (activeCell) {
                activeCell.classList.add('sph-cell-active');
                tablebar.classList.add('is-open');
            } else {
                tablebar.classList.remove('is-open');
            }
        }

        function updateToolbarStates() {
            ['bold', 'italic', 'underline', 'strikeThrough', 'justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull', 'insertUnorderedList', 'insertOrderedList'].forEach(function (cmd) {
                const btn = toolbar.querySelector('[data-cmd="' + cmd + '"]');
                if (!btn) return;
                try {
                    btn.classList.toggle('is-active', document.queryCommandState(cmd));
                } catch (e) {}
            });
        }

        // Build 6x6 Table Picker Grid
        const gridWrap = toolbar.querySelector('[data-role="table-grid"]');
        const gridLabel = toolbar.querySelector('[data-role="table-grid-label"]');
        const gridPopover = toolbar.querySelector('[data-role="table-grid-popover"]');

        for (let r = 1; r <= 6; r++) {
            for (let c = 1; c <= 6; c++) {
                const cell = document.createElement('div');
                cell.className = 'sph-word-grid-cell';
                cell.dataset.r = String(r);
                cell.dataset.c = String(c);
                cell.addEventListener('mouseenter', function () {
                    const hr = parseInt(cell.dataset.r, 10);
                    const hc = parseInt(cell.dataset.c, 10);
                    gridLabel.textContent = hr + ' Baris × ' + hc + ' Kolom';
                    gridWrap.querySelectorAll('.sph-word-grid-cell').forEach(function (g) {
                        const gr = parseInt(g.dataset.r, 10);
                        const gc = parseInt(g.dataset.c, 10);
                        g.classList.toggle('is-hover', gr <= hr && gc <= hc);
                    });
                });
                cell.addEventListener('mousedown', function (ev) {
                    ev.preventDefault();
                    const hr = parseInt(cell.dataset.r, 10);
                    const hc = parseInt(cell.dataset.c, 10);
                    gridPopover.classList.remove('is-open');
                    restoreSelection();
                    document.execCommand('insertHTML', false, buildTableHtml(hr, hc));
                    syncToTextarea();
                    updateActiveCell();
                });
                gridWrap.appendChild(cell);
            }
        }

        // Toolbar button clicks
        toolbar.addEventListener('mousedown', function (e) {
            const btn = e.target.closest('button');
            if (!btn) return;
            if (btn.closest('.sph-word-color-wrap')) return;
            e.preventDefault(); // Pertahankan seleksi teks di dalam editor

            const action = btn.getAttribute('data-action');
            if (action === 'toggle-table-grid') {
                saveSelection();
                gridPopover.classList.toggle('is-open');
                return;
            }
            if (action === 'insert-offer-table') {
                gridPopover.classList.remove('is-open');
                restoreSelection();
                document.execCommand('insertHTML', false, OFFER_TABLE_TEMPLATE);
                syncToTextarea();
                updateActiveCell();
                return;
            }

            const cmd = btn.getAttribute('data-cmd');
            if (!cmd) return;
            gridPopover.classList.remove('is-open');
            editable.focus();
            document.execCommand(cmd, false, null);
            syncToTextarea();
            updateToolbarStates();
        });

        // Select dropdowns (Heading & Font Size)
        toolbar.addEventListener('change', function (e) {
            const sel = e.target.closest('select');
            if (sel) {
                const cmd = sel.getAttribute('data-cmd');
                const val = sel.value;
                restoreSelection();
                if (cmd === 'formatBlock' && val) {
                    document.execCommand('formatBlock', false, '<' + val + '>');
                } else if (cmd === 'fontSizePx' && val) {
                    document.execCommand('fontSize', false, '7');
                    editable.querySelectorAll('font[size="7"]').forEach(function (f) {
                        const span = document.createElement('span');
                        span.style.fontSize = val;
                        span.innerHTML = f.innerHTML;
                        f.parentNode.replaceChild(span, f);
                    });
                    sel.value = '';
                }
                syncToTextarea();
                return;
            }

            const colorInput = e.target.closest('input[type="color"][data-cmd="foreColor"]');
            if (colorInput) {
                restoreSelection();
                document.execCommand('foreColor', false, colorInput.value);
                syncToTextarea();
            }
        });

        // Contextual Table Bar actions
        tablebar.addEventListener('mousedown', function (e) {
            const btn = e.target.closest('button[data-tbl]');
            if (!btn) return;
            e.preventDefault();
            if (!activeCell) return;

            const action = btn.getAttribute('data-tbl');
            const tr = activeCell.closest('tr');
            const table = activeCell.closest('table');
            if (!tr || !table) return;

            const colIdx = activeCell.cellIndex;

            if (action === 'addRowBelow' || action === 'addRowAbove') {
                const newTr = document.createElement('tr');
                const colCount = tr.cells.length;
                for (let i = 0; i < colCount; i++) {
                    const td = document.createElement('td');
                    td.innerHTML = '&nbsp;';
                    newTr.appendChild(td);
                }
                const targetParent = tr.parentNode;
                if (action === 'addRowBelow') {
                    if (targetParent.tagName === 'THEAD') {
                        const tbody = table.querySelector('tbody') || table.appendChild(document.createElement('tbody'));
                        tbody.insertBefore(newTr, tbody.firstChild);
                    } else {
                        targetParent.insertBefore(newTr, tr.nextSibling);
                    }
                } else {
                    targetParent.insertBefore(newTr, tr);
                }
            } else if (action === 'addColRight' || action === 'addColLeft') {
                Array.from(table.rows).forEach(function (row) {
                    const isHead = row.parentNode.tagName === 'THEAD' || (row.cells[0] && row.cells[0].tagName === 'TH');
                    const cell = document.createElement(isHead ? 'th' : 'td');
                    cell.innerHTML = isHead ? 'Kolom' : '&nbsp;';
                    if (isHead) cell.style.textAlign = 'center';
                    const insertPos = action === 'addColRight' ? colIdx + 1 : colIdx;
                    if (insertPos >= row.cells.length) {
                        row.appendChild(cell);
                    } else {
                        row.insertBefore(cell, row.cells[insertPos]);
                    }
                });
            } else if (action === 'toggleHeader') {
                const newTag = activeCell.tagName === 'TH' ? 'td' : 'th';
                const replacement = document.createElement(newTag);
                replacement.innerHTML = activeCell.innerHTML;
                replacement.setAttribute('style', activeCell.getAttribute('style') || '');
                activeCell.parentNode.replaceChild(replacement, activeCell);
                activeCell = replacement;
            } else if (action === 'clearCellBg') {
                activeCell.style.backgroundColor = '';
            } else if (action === 'delRow') {
                if (table.rows.length <= 1) {
                    table.remove();
                    activeCell = null;
                } else {
                    tr.remove();
                    activeCell = null;
                }
            } else if (action === 'delCol') {
                if (tr.cells.length <= 1) {
                    table.remove();
                    activeCell = null;
                } else {
                    Array.from(table.rows).forEach(function (row) {
                        if (row.cells[colIdx]) row.deleteCell(colIdx);
                    });
                    activeCell = null;
                }
            } else if (action === 'delTable') {
                table.remove();
                activeCell = null;
            }

            updateActiveCell();
            syncToTextarea();
        });

        tablebar.addEventListener('input', function (e) {
            const bgInput = e.target.closest('input[type="color"][data-tbl="cellBg"]');
            if (bgInput && activeCell) {
                activeCell.style.backgroundColor = bgInput.value;
                syncToTextarea();
            }
        });

        // Editor events
        editable.addEventListener('input', function () {
            syncToTextarea();
        });
        editable.addEventListener('keyup', function () {
            saveSelection();
            updateActiveCell();
            updateToolbarStates();
        });
        editable.addEventListener('mouseup', function () {
            saveSelection();
            updateActiveCell();
            updateToolbarStates();
        });
        editable.addEventListener('blur', function () {
            saveSelection();
            syncToTextarea();
        });

        // Close popover on outside click
        document.addEventListener('click', function (e) {
            if (!wrapper.contains(e.target)) {
                gridPopover.classList.remove('is-open');
            }
        });

        // Ensure form submit always gets latest HTML
        if (textarea.form) {
            textarea.form.addEventListener('submit', syncToTextarea);
        }

        syncToTextarea();

        return {
            getData: function () {
                syncToTextarea();
                return textarea.value;
            },
            setData: function (html) {
                editable.innerHTML = /<[a-z][\s\S]*>/i.test(html || '')
                    ? html
                    : escapePlainToHtml(html || '');
                syncToTextarea();
            },
            sync: syncToTextarea
        };
    }

    global.SphWordEditor = {
        init: initSphWordEditor,
        OFFER_TABLE_TEMPLATE: OFFER_TABLE_TEMPLATE
    };
})(window);
