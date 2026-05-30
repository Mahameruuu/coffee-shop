const formatCurrency = (value) => `Rp ${Number(value || 0).toLocaleString('id-ID')}`;

document.addEventListener('DOMContentLoaded', () => {
    if (window.coffeeCharts) {
        const dailyCtx = document.getElementById('dailyChart');
        const monthlyCtx = document.getElementById('monthlyChart');

        if (dailyCtx) {
            new Chart(dailyCtx, {
                type: 'line',
                data: {
                    labels: window.coffeeCharts.daily.labels,
                    datasets: [{
                        label: 'Penjualan',
                        data: window.coffeeCharts.daily.data,
                        borderColor: '#6f4e37',
                        backgroundColor: 'rgba(111, 78, 55, 0.18)',
                        tension: 0.35,
                        fill: true
                    }]
                }
            });
        }

        if (monthlyCtx) {
            new Chart(monthlyCtx, {
                type: 'bar',
                data: {
                    labels: window.coffeeCharts.monthly.labels,
                    datasets: [{
                        label: 'Penjualan',
                        data: window.coffeeCharts.monthly.data,
                        backgroundColor: '#c08b5c'
                    }]
                }
            });
        }
    }

    if (!window.posPage) {
        return;
    }

    const cart = [];
    const cartBody = document.getElementById('cartTableBody');
    const cartInputs = document.getElementById('cartInputs');
    const voucherInput = document.getElementById('voucherInput');
    const cashInput = document.getElementById('cashInput');
    const kasirSelect = document.getElementById('kasirSelect');
    const memberSelect = document.getElementById('memberSelect');
    const formKasir = document.getElementById('formKasir');
    const formMember = document.getElementById('formMember');

    const syncHiddenSelections = () => {
        formKasir.value = kasirSelect.value;
        formMember.value = memberSelect.value;
    };

    const renderCart = () => {
        cartBody.innerHTML = '';
        cartInputs.innerHTML = '';

        if (!cart.length) {
            cartBody.innerHTML = '<tr class="empty-row"><td colspan="5" class="text-center text-muted">Belum ada item.</td></tr>';
        }

        let grandSubtotal = 0;
        cart.forEach((item, index) => {
            const subtotal = (item.qty * item.price) - item.discount;
            grandSubtotal += subtotal;

            cartBody.insertAdjacentHTML('beforeend', `
                <tr>
                    <td>${item.name}</td>
                    <td>${item.qty}</td>
                    <td>${formatCurrency(item.discount)}</td>
                    <td>${formatCurrency(subtotal)}</td>
                    <td><button type="button" class="btn btn-sm btn-outline-danger remove-item" data-index="${index}">Hapus</button></td>
                </tr>
            `);

            cartInputs.insertAdjacentHTML('beforeend', `
                <input type="hidden" name="items[${index}][id_menu]" value="${item.id}">
                <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
                <input type="hidden" name="items[${index}][diskon]" value="${item.discount}">
            `);
        });

        const voucher = Number(voucherInput.value || 0);
        const ppn = grandSubtotal * 0.11;
        const total = Math.max(0, grandSubtotal + ppn - voucher);
        const cash = Number(cashInput.value || 0);
        const change = cash - total;
        const points = Math.floor(total / 10000);

        document.getElementById('grandSubtotal').textContent = formatCurrency(grandSubtotal);
        document.getElementById('ppnAmount').textContent = formatCurrency(ppn);
        document.getElementById('totalAmount').textContent = formatCurrency(total);
        document.getElementById('pointAmount').textContent = points.toLocaleString('id-ID');
        document.getElementById('changeAmount').textContent = formatCurrency(change);

        document.querySelectorAll('.remove-item').forEach((button) => {
            button.addEventListener('click', () => {
                cart.splice(Number(button.dataset.index), 1);
                renderCart();
            });
        });
    };

    document.querySelectorAll('.add-to-cart').forEach((button) => {
        button.addEventListener('click', () => {
            const menu = JSON.parse(button.dataset.menu);
            const qtyInput = document.querySelector(`.menu-qty[data-menu-id="${menu.id}"]`);
            const discountInput = document.querySelector(`.menu-discount[data-menu-id="${menu.id}"]`);
            const qty = Number(qtyInput.value || 1);
            const discount = Number(discountInput.value || 0);

            cart.push({
                id: menu.id,
                name: menu.name,
                price: Number(menu.price),
                qty,
                discount
            });

            renderCart();
        });
    });

    [voucherInput, cashInput].forEach((input) => input.addEventListener('input', renderCart));
    [kasirSelect, memberSelect].forEach((input) => input.addEventListener('change', syncHiddenSelections));
    syncHiddenSelections();
});
