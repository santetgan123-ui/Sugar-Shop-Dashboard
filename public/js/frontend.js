// [FUNCTION: formatRupiah] Format angka ke format ribuan Indonesia.
function formatRupiah(value) {
    return new Intl.NumberFormat('id-ID').format(Number(value || 0));
}

// [FUNCTION: calculateShipping] Hitung ongkir berdasarkan total berat dan tarif kota.
function calculateShipping(weightTotal, baseCost, costPerKg) {
    const weightKg = weightTotal / 1000;

    if (weightKg <= 1) {
        return Number(baseCost);
    }

    return Number(baseCost) + (Math.ceil(weightKg - 1) * Number(costPerKg));
}

// [FUNCTION: startFlashSaleCountdown] Countdown realtime untuk flash sale homepage.
function startFlashSaleCountdown(endTime) {
    const countdownEl = document.getElementById('flash-sale-countdown');
    if (!countdownEl) return;

    const end = new Date(endTime).getTime();

    const interval = setInterval(() => {
        const now = new Date().getTime();
        const distance = end - now;

        if (distance < 0) {
            clearInterval(interval);
            countdownEl.innerHTML = 'BERAKHIR';
            return;
        }

        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        countdownEl.innerHTML = `${hours}j ${minutes}m ${seconds}d`;
    }, 1000);
}

// [FUNCTION: addToCart] AJAX tambah produk ke session cart.
function addToCart(productId, size, color, quantity) {
    $.ajax({
        url: '/cart/add',
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            product_id: productId,
            size: size,
            color: color,
            quantity: quantity
        },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    showConfirmButton: false,
                    timer: 1500
                });

                $('#cart-count').text(response.cart_count);
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Terjadi kesalahan!'
            });
        }
    });
}

// [FUNCTION: updateCartQty] AJAX update quantity cart.
function updateCartQty(cartId, quantity, rowId = null) {
    $.ajax({
        url: '/cart/update',
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            cart_id: cartId,
            quantity: quantity
        },
        success: function(response) {
            if (response.success) {
                if (rowId) {
                    $(`#subtotal-${rowId}`).text('Rp ' + response.subtotal);
                }
                $('#cart-total').text('Rp ' + response.cart_total);
                window.cartSubtotal = Number(String(response.cart_total).replace(/\./g, ''));
                calculateCartShipping();
            }
        }
    });
}

// [FUNCTION: changeCartQty] Tombol plus/minus quantity cart.
function changeCartQty(cartId, rowId, delta) {
    const input = document.getElementById(`qty-${rowId}`);
    const nextQty = Math.max(1, Number(input.value || 1) + delta);
    input.value = nextQty;
    updateCartQty(cartId, nextQty, rowId);
}

// [FUNCTION: removeFromCart] Konfirmasi SweetAlert dan hapus item cart.
function removeFromCart(cartId) {
    Swal.fire({
        title: 'Hapus produk?',
        text: 'Produk akan dihapus dari keranjang',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/cart/remove',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    cart_id: cartId
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    }
                }
            });
        }
    });
}

// [FUNCTION: changeMainImage] Ganti image utama di halaman detail produk.
function changeMainImage(src) {
    const image = document.getElementById('mainProductImage');
    if (image) {
        image.src = src;
        image.classList.remove('d-none');
    }
}

// [FUNCTION: handleProductAddToCart] Validasi varian sebelum add to cart.
function handleProductAddToCart(productId) {
    const selectedSize = document.querySelector('.size-option.selected');
    const selectedColor = document.querySelector('.color-option.selected');
    const quantity = Number(document.getElementById('quantityInput').value || 1);

    if (window.productHasSizes && !selectedSize) {
        Swal.fire('Pilih ukuran', 'Silakan pilih ukuran terlebih dahulu.', 'warning');
        return;
    }

    if (window.productHasColors && !selectedColor) {
        Swal.fire('Pilih warna', 'Silakan pilih warna terlebih dahulu.', 'warning');
        return;
    }

    addToCart(
        productId,
        selectedSize ? selectedSize.dataset.size : '',
        selectedColor ? selectedColor.dataset.color : '',
        quantity
    );
}

// [FUNCTION: calculateCartShipping] Estimasi ongkir di halaman cart.
function calculateCartShipping() {
    const select = document.getElementById('shippingRateSelect');
    if (!select) return;

    const option = select.options[select.selectedIndex];
    const shippingCost = option && option.value ? calculateShipping(window.cartWeightTotal, option.dataset.base, option.dataset.perKg) : 0;
    const grandTotal = Number(window.cartSubtotal || 0) + shippingCost;

    document.getElementById('shipping-cost').textContent = 'Rp ' + formatRupiah(shippingCost);
    document.getElementById('cart-grand-total').textContent = 'Rp ' + formatRupiah(grandTotal);
}

// [FUNCTION: calculateCheckoutShipping] Estimasi ongkir di halaman checkout.
function calculateCheckoutShipping() {
    const select = document.getElementById('checkoutShippingSelect');
    if (!select) return;

    const option = select.options[select.selectedIndex];
    const shippingCost = option && option.value ? calculateShipping(window.checkoutWeightTotal, option.dataset.base, option.dataset.perKg) : 0;
    const grandTotal = Number(window.checkoutSubtotal || 0) + shippingCost;

    document.getElementById('checkout-shipping-cost').textContent = 'Rp ' + formatRupiah(shippingCost);
    document.getElementById('checkout-grand-total').textContent = 'Rp ' + formatRupiah(grandTotal);
}

// [FUNCTION: initIndieSugarParallax] Efek parallax 3D ringan untuk hero gula indie.
function initIndieSugarParallax() {
    const scene = document.querySelector('[data-parallax-scene]');
    if (!scene) return;

    const layers = scene.querySelectorAll('[data-depth]');

    function moveLayers(xRatio, yRatio) {
        layers.forEach((layer) => {
            const depth = Number(layer.dataset.depth || 0);
            const x = xRatio * depth * 56;
            const y = yRatio * depth * 42;
            const rotate = xRatio * depth * 8;
            layer.style.transform = `translate3d(${x}px, ${y}px, 0) rotate(${rotate}deg)`;
        });
    }

    scene.addEventListener('mousemove', (event) => {
        const rect = scene.getBoundingClientRect();
        const xRatio = ((event.clientX - rect.left) / rect.width) - 0.5;
        const yRatio = ((event.clientY - rect.top) / rect.height) - 0.5;
        moveLayers(xRatio, yRatio);
    });

    scene.addEventListener('mouseleave', () => moveLayers(0, 0));
}

// [EVENT: variant-selector] Delegasi klik untuk size dan color option.
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('size-option')) {
        document.querySelectorAll('.size-option').forEach((el) => el.classList.remove('selected'));
        event.target.classList.add('selected');
    }

    if (event.target.classList.contains('color-option')) {
        document.querySelectorAll('.color-option').forEach((el) => el.classList.remove('selected'));
        event.target.classList.add('selected');
        const label = document.getElementById('selectedColorLabel');
        if (label) {
            label.textContent = event.target.dataset.color;
        }
    }
});
