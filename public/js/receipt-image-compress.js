/**
 * Kompresi foto nota di peramban agar memenuhi batas unggah (sinkron dengan Laravel max:2048 = 2 MB).
 * PDF tidak diproses di sini — hanya dicek ukurannya.
 */
(function (global) {
    var MAX_KB = 2048;
    var MAX_BYTES = MAX_KB * 1024;
    var MAX_LONG_EDGE_PX = 2200;
    var SKIP_RESIZE_IF_LONG_EDGE_LE = 2400;

    function loadImageFromFile(file) {
        return new Promise(function (resolve, reject) {
            var url = URL.createObjectURL(file);
            var img = new Image();
            img.onload = function () {
                URL.revokeObjectURL(url);
                resolve(img);
            };
            img.onerror = function () {
                URL.revokeObjectURL(url);
                reject(new Error('load'));
            };
            img.src = url;
        });
    }

    function canvasToJpegBlob(canvas, quality) {
        return new Promise(function (resolve) {
            canvas.toBlob(function (blob) {
                resolve(blob);
            }, 'image/jpeg', quality);
        });
    }

    async function compressImageFile(file, maxBytes) {
        maxBytes = maxBytes || MAX_BYTES;
        var img;
        try {
            img = await loadImageFromFile(file);
        } catch (e) {
            return {
                error: true,
                message: 'Gambar tidak bisa dibaca di peramban ini. Coba file JPG/PNG lain, atau unggah PDF.',
            };
        }
        var w = img.naturalWidth;
        var h = img.naturalHeight;
        if (!w || !h) {
            return { error: true, message: 'Ukuran gambar tidak valid.' };
        }
        var longest = Math.max(w, h);
        var isjpeg = file.type === 'image/jpeg' || file.type === 'image/jpg';

        if (file.size <= maxBytes && longest <= SKIP_RESIZE_IF_LONG_EDGE_LE && isjpeg) {
            return { file: file, compressed: false };
        }
        if (file.size <= maxBytes && longest <= SKIP_RESIZE_IF_LONG_EDGE_LE && (file.type === 'image/png' || file.type === 'image/webp')) {
            return { file: file, compressed: false };
        }

        var scale = longest > MAX_LONG_EDGE_PX ? MAX_LONG_EDGE_PX / longest : 1;
        w = Math.round(w * scale);
        h = Math.round(h * scale);

        var canvas = document.createElement('canvas');
        var ctx = canvas.getContext('2d');
        canvas.width = w;
        canvas.height = h;

        async function drawAndBlob(quality) {
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, w, h);
            ctx.drawImage(img, 0, 0, w, h);
            return canvasToJpegBlob(canvas, quality);
        }

        var quality = 0.88;
        var blob = await drawAndBlob(quality);
        var guard;

        guard = 0;
        while (blob && blob.size > maxBytes && quality > 0.45 && guard < 16) {
            quality -= 0.05;
            blob = await drawAndBlob(quality);
            guard++;
        }

        guard = 0;
        while (blob && blob.size > maxBytes && w > 480 && guard < 12) {
            w = Math.round(w * 0.85);
            h = Math.round(h * 0.85);
            canvas.width = w;
            canvas.height = h;
            quality = Math.min(0.9, quality + 0.03);
            blob = await drawAndBlob(quality);
            var inner = 0;
            while (blob && blob.size > maxBytes && quality > 0.45 && inner < 12) {
                quality -= 0.05;
                blob = await drawAndBlob(quality);
                inner++;
            }
            guard++;
        }

        if (!blob || blob.size > maxBytes) {
            return {
                error: true,
                message: 'Setelah dikompresi ukuran masih di atas ' + MAX_KB + ' KB. Coba foto dengan resolusi lebih rendah di kamera, atau kompres PDF di HP.',
            };
        }

        var base = (file.name || 'nota').replace(/\.[^.]+$/, '');
        var outFile = new File([blob], base + '.jpg', { type: 'image/jpeg', lastModified: Date.now() });
        return {
            file: outFile,
            compressed: file.size > blob.size + 2048 || scale < 0.999,
            originalSize: file.size,
            newSize: blob.size,
        };
    }

    function setInputFile(input, file) {
        var dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
    }

    async function prepare(file) {
        if (!file) {
            return { ok: false, message: 'Tidak ada file.' };
        }
        var lower = (file.name || '').toLowerCase();
        var isPdf = file.type === 'application/pdf' || lower.endsWith('.pdf');
        if (isPdf) {
            if (file.size > MAX_BYTES) {
                return {
                    ok: false,
                    message: 'PDF lebih dari ' + MAX_KB + ' KB. Perkecil PDF di perangkat (cetak ke PDF / kompres), lalu unggah lagi.',
                };
            }
            return { ok: true, file: file, compressed: false };
        }
        if (file.type.indexOf('image/') === 0) {
            var r = await compressImageFile(file, MAX_BYTES);
            if (r.error) {
                return { ok: false, message: r.message };
            }
            return {
                ok: true,
                file: r.file,
                compressed: !!r.compressed,
                originalSize: r.originalSize,
                newSize: r.newSize,
            };
        }
        return { ok: true, file: file, compressed: false };
    }

    global.SimkasReceiptImageCompress = {
        MAX_KB: MAX_KB,
        MAX_BYTES: MAX_BYTES,
        prepare: prepare,
        setInputFile: setInputFile,
    };
})(typeof window !== 'undefined' ? window : this);
