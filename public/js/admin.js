// [ADMIN_SCRIPT: datatable-init] Inisialisasi DataTables dengan bahasa Indonesia.
$(document).ready(function() {
    $('.datatable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });
});

let selectedColors = [];

// [ADMIN_FUNCTION: openColorPickerModal] Buka modal pemilih warna produk.
function openColorPickerModal() {
    $('#colorPickerModal').modal('show');
}

// [ADMIN_FUNCTION: addColor] Simpan warna dari modal ke hidden JSON input.
function addColor() {
    const name = $('#colorName').val();
    const hex = $('#colorHex').val();

    if (!name) {
        alert('Nama warna harus diisi');
        return;
    }

    selectedColors.push({ name, hex });
    renderColorList();

    $('#colorPickerModal').modal('hide');
    $('#colorName').val('');
    $('#colorHex').val('#FF0000');
    $('#colorPreview').css('background-color', '#FF0000');
}

// [ADMIN_FUNCTION: removeColor] Hapus warna berdasarkan index array.
function removeColor(index) {
    selectedColors.splice(index, 1);
    renderColorList();
}

// [ADMIN_FUNCTION: renderColorList] Render list warna produk di form admin.
function renderColorList() {
    const container = $('#colorList');
    container.html('');

    selectedColors.forEach((color, index) => {
        const item = `
            <div class="d-flex align-items-center mb-2 p-2 border rounded">
                <div style="width:30px;height:30px;background:${color.hex};border:1px solid #ddd;border-radius:4px;margin-right:10px;"></div>
                <span class="flex-grow-1">${color.name}</span>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeColor(${index})">Hapus</button>
            </div>
        `;
        container.append(item);
    });

    $('#colorsInput').val(JSON.stringify(selectedColors));
}

// [ADMIN_EVENT: color-preview] Preview warna realtime dari HTML color picker.
$(document).on('input', '#colorHex', function() {
    $('#colorPreview').css('background-color', $(this).val());
});

// [ADMIN_FUNCTION: confirmDelete] Konfirmasi SweetAlert sebelum submit form delete.
function confirmDelete(form) {
    Swal.fire({
        title: 'Hapus data?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}

// [ADMIN_FUNCTION: slugify] Generate slug sederhana dari input nama.
function slugify(value) {
    return value.toString().toLowerCase().trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
}

// [ADMIN_EVENT: auto-slug] Isi slug otomatis saat slug masih kosong.
$(document).on('input', '#nameInput', function() {
    const slugInput = $('#slugInput');
    if (!slugInput.val()) {
        slugInput.val(slugify($(this).val()));
    }
});

// [ADMIN_EVENT: image-preview] Preview gambar sebelum upload.
$(document).on('change', '.image-preview-input', function() {
    const previewSelector = $(this).data('preview');
    const preview = $(previewSelector);
    preview.html('');

    Array.from(this.files || []).forEach((file) => {
        const reader = new FileReader();
        reader.onload = (event) => {
            preview.append(`<img src="${event.target.result}" alt="Preview">`);
        };
        reader.readAsDataURL(file);
    });
});

// [ADMIN_FUNCTION: initBannerSortable] Drag-drop reorder banner promo.
function initBannerSortable(url) {
    const element = document.getElementById('bannerSortable');
    if (!element) return;

    new Sortable(element, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function() {
            const orders = Array.from(element.querySelectorAll('.banner-row')).map((row, index) => ({
                id: row.dataset.id,
                sort_order: index + 1
            }));

            $.ajax({
                url,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    orders
                }
            });
        }
    });
}
