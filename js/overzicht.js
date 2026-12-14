document.addEventListener('DOMContentLoaded', function () {
    const configElement = document.getElementById('booking-config');
    const summaryButton = document.querySelector('.summary-button');
    const checkoutForm = document.getElementById('checkout-form');
    const overviewError = document.getElementById('overviewError');
    const feedback = document.getElementById('extraFeedback');
    const paymentConfig = JSON.parse(configElement.textContent);
    const reservation = paymentConfig.reservation;
    const maxGuests = Number(paymentConfig.max_guests);
    const formatCurrency = amount => new Intl.NumberFormat('nl-NL', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
    const elements = {
        summaryTicket: document.querySelector('.summary-ticket strong'),
        summaryDate: document.querySelector('.summary-date'),
        ticketLabel: document.getElementById('ticketLabel'),
        ticketSubtotal: document.getElementById('ticketSubtotal'),
        extrasSubtotal: document.getElementById('extrasSubtotal'),
        subtotal: document.getElementById('subtotaal'),
        serviceCosts: document.getElementById('servicekosten'),
        total: document.getElementById('totaalPrijs')
    };
    const products = Array.from(document.querySelectorAll('.vouchers-list-item'));
    const productByCode = new Map(products.map(product => [product.dataset.productId, product]));
    let selectedExtras = {};

    if (reservation) {
        const previousReservationId = sessionStorage.getItem('reservationId');
        if (previousReservationId && previousReservationId !== String(reservation.id)) {
            sessionStorage.removeItem('reservationExtras');
        }
        sessionStorage.setItem('reservationId', String(reservation.id));

        const date = new Date(`${reservation.date}T12:00:00`);
        const formattedDate = new Intl.DateTimeFormat('nl-NL', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(date);
        elements.summaryTicket.textContent = `${reservation.guestCount} × ticket`;
        elements.summaryDate.textContent = `${reservation.session} · ${formattedDate} · Tafel ${reservation.tableNumber}`;
        elements.ticketLabel.textContent = `Tickets (${reservation.guestCount} × ${formatCurrency(reservation.unitPrice)})`;
        checkoutForm.elements.namedItem('reservationId').value = String(reservation.id);
        checkoutForm.elements.namedItem('token').value = reservation.token;
    } else {
        sessionStorage.removeItem('reservationExtras');
    }

    const storedExtras = sessionStorage.getItem('reservationExtras');
    if (storedExtras) {
        try {
            const parsedExtras = JSON.parse(storedExtras);
            if (parsedExtras && typeof parsedExtras === 'object' && !Array.isArray(parsedExtras)) {
                selectedExtras = parsedExtras;
            }
        } catch (error) {
            console.error('De opgeslagen extra’s konden niet worden gelezen.', error);
            feedback.textContent = 'De eerder gekozen extra’s konden niet worden hersteld.';
        }
    }

    Object.keys(selectedExtras).forEach(productCode => {
        const quantity = Number(selectedExtras[productCode]);
        const product = productByCode.get(productCode);
        const maxQuantity = product ? Number(product.dataset.maxQuantity) : 0;
        if (!product || !Number.isInteger(quantity) || quantity < 1 || quantity > maxQuantity) {
            delete selectedExtras[productCode];
        } else {
            selectedExtras[productCode] = quantity;
        }
    });

    function saveExtras() {
        if (reservation) {
            sessionStorage.setItem('reservationExtras', JSON.stringify(selectedExtras));
        }
    }

    function updateSummary() {
        const guestCount = reservation ? reservation.guestCount : 0;
        const unitPrice = reservation ? reservation.unitPrice : 0;
        const ticketSubtotal = guestCount * unitPrice;
        let extrasSubtotal = 0;
        let serviceCosts = 0;

        products.forEach(product => {
            const productCode = product.dataset.productId;
            const quantity = Number(selectedExtras[productCode]) || 0;
            const price = Number(product.dataset.price);
            const serviceFee = Number(product.dataset.serviceFee);
            extrasSubtotal += quantity * price;
            serviceCosts += quantity * serviceFee;
            const hiddenInput = checkoutForm.querySelector(`input[name="extras[${productCode}]"]`);
            if (hiddenInput) {
                hiddenInput.value = String(quantity);
            }
        });

        const subtotal = ticketSubtotal + extrasSubtotal;
        const total = subtotal + serviceCosts;
        elements.ticketSubtotal.textContent = formatCurrency(ticketSubtotal);
        elements.extrasSubtotal.textContent = formatCurrency(extrasSubtotal);
        elements.subtotal.textContent = formatCurrency(subtotal);
        elements.serviceCosts.textContent = formatCurrency(serviceCosts);
        elements.total.textContent = formatCurrency(total);
        saveExtras();
    }

    products.forEach(product => {
        const productCode = product.dataset.productId;
        const maxQuantity = Number(product.dataset.maxQuantity);
        const controls = product.querySelector('.button-container');
        const count = controls.querySelector('.guest-count');
        const decrease = controls.querySelector('.button-decrease');
        const increase = controls.querySelector('.button-increase');
        const addButton = product.querySelector('.add-button');
        const storedQuantity = Number(selectedExtras[productCode]);
        let quantity = Number.isInteger(storedQuantity) && storedQuantity > 0
            ? Math.min(storedQuantity, maxQuantity)
            : 1;
        count.textContent = String(quantity);

        function updateControls() {
            count.textContent = String(quantity);
            decrease.disabled = !reservation || quantity <= 1;
            increase.disabled = !reservation || quantity >= maxQuantity;
        }

        function updateAddButton() {
            const isAdded = Number(selectedExtras[productCode]) > 0;
            addButton.textContent = isAdded ? 'Verwijderen' : 'Toevoegen';
            addButton.setAttribute('aria-pressed', String(isAdded));
            addButton.disabled = !reservation;
            product.classList.toggle('is-added', isAdded);
        }

        function setQuantity(nextQuantity) {
            quantity = Math.min(maxQuantity, Math.max(1, nextQuantity));
            updateControls();
            if (selectedExtras[productCode]) {
                selectedExtras[productCode] = quantity;
                updateSummary();
            }
        }

        decrease.addEventListener('click', () => setQuantity(quantity - 1));
        increase.addEventListener('click', () => setQuantity(quantity + 1));
        addButton.addEventListener('click', function () {
            if (selectedExtras[productCode]) {
                delete selectedExtras[productCode];
                feedback.textContent = `${product.querySelector('h3').textContent} verwijderd uit je prijsopgave.`;
            } else {
                selectedExtras[productCode] = quantity;
                feedback.textContent = `${quantity} × ${product.querySelector('h3').textContent} toegevoegd aan je prijsopgave.`;
            }
            updateAddButton();
            updateSummary();
        });

        updateControls();
        updateAddButton();
    });

    updateSummary();

    summaryButton.addEventListener('click', function () {
        if (!reservation) {
            overviewError.textContent = 'Er is geen geldige tijdelijke reservering. Ga terug en kies opnieuw een datum en sessie.';
            return;
        }
        checkoutForm.submit();
    });
});
