document.addEventListener('DOMContentLoaded', () => {
    // Mobile menu drawer
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    document.querySelectorAll('[data-mobile-menu-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            mobileMenu?.classList.toggle('hidden');
        });
    });
    document.querySelectorAll('[data-mobile-menu-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            mobileMenu?.classList.add('hidden');
        });
    });

    // Mobile search toggle
    const mobileSearch = document.querySelector('[data-mobile-search]');
    document.querySelectorAll('[data-mobile-search-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            mobileSearch?.classList.toggle('hidden');
        });
    });

    // Account dropdown
    const dropdownToggle = document.querySelector('[data-dropdown-toggle]');
    const dropdownMenu = document.querySelector('[data-dropdown-menu]');
    if (dropdownToggle && dropdownMenu) {
        dropdownToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            dropdownMenu.classList.toggle('hidden');
        });
        document.addEventListener('click', (event) => {
            if (!dropdownMenu.contains(event.target) && !dropdownToggle.contains(event.target)) {
                dropdownMenu.classList.add('hidden');
            }
        });
    }

    // Mobile filter drawer on catalogue
    const filterDrawer = document.querySelector('[data-filter-drawer]');
    document.querySelectorAll('[data-filter-drawer-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            filterDrawer?.classList.toggle('hidden');
        });
    });

    // Dismissible flash alerts
    document.querySelectorAll('[data-flash-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('[data-flash-banner]')?.remove();
        });
    });

    // Product detail gallery & variant selector
    const detailRoot = document.querySelector('[data-product-detail]');
    if (detailRoot) {
        let mainImg = detailRoot.querySelector('[data-main-image]');
        const imageFrame = detailRoot.querySelector('[data-image-frame]');
        const imagePlaceholder = detailRoot.querySelector('[data-photo-placeholder]');
        const placeholderLabel = detailRoot.querySelector('[data-photo-placeholder-label]');
        const thumbs = detailRoot.querySelectorAll('[data-gallery-thumb]');
        const swatches = detailRoot.querySelectorAll('[data-variant-swatch]');
        const variantInput = detailRoot.querySelector('[data-variant-input]');
        const variantLabel = detailRoot.querySelector('[data-variant-label]');
        const variantSku = detailRoot.querySelector('[data-variant-sku]');
        const variantPrice = detailRoot.querySelector('[data-variant-price]');
        const variantStock = detailRoot.querySelector('[data-variant-stock]');
        const qtyInput = detailRoot.querySelector('[data-qty-input]');
        const addBtn = detailRoot.querySelector('[data-add-to-bag]');

        const setMainImage = (src, alt) => {
            if (!src) return;

            const sourcePath = new URL(src, window.location.origin).pathname.toLowerCase();
            const isPlaceholder = sourcePath.endsWith('.svg');

            if (isPlaceholder) {
                mainImg?.remove();
                mainImg = null;
                imagePlaceholder?.classList.remove('hidden');
                if (placeholderLabel && alt) placeholderLabel.textContent = alt;
                if (imagePlaceholder && alt) {
                    imagePlaceholder.setAttribute('aria-label', `Genuine product photo coming soon: ${alt}`);
                }
            } else {
                if (!mainImg && imageFrame) {
                    mainImg = document.createElement('img');
                    mainImg.dataset.mainImage = '';
                    mainImg.className = 'w-full h-full object-cover';
                    imageFrame.appendChild(mainImg);
                }
                if (!mainImg) return;

                mainImg.src = src;
                if (alt) mainImg.alt = alt;
                mainImg.classList.remove('hidden');
                imagePlaceholder?.classList.add('hidden');
            }

            thumbs.forEach((thumb) => {
                const isActive = thumb.dataset.imageSrc === src;
                thumb.classList.toggle('ring-2', isActive);
                thumb.classList.toggle('ring-crimson', isActive);
                thumb.classList.toggle('border-linen', !isActive);
            });
        };

        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                setMainImage(thumb.dataset.imageSrc, thumb.dataset.imageAlt);
            });
        });

        swatches.forEach((swatch) => {
            swatch.addEventListener('click', () => {
                swatches.forEach((s) => {
                    s.classList.remove('ring-2', 'ring-crimson', 'ring-offset-2');
                });
                swatch.classList.add('ring-2', 'ring-crimson', 'ring-offset-2');

                if (variantInput) variantInput.value = swatch.dataset.variantId || '';
                if (variantLabel) variantLabel.textContent = swatch.dataset.variantLabel || '';
                if (variantSku) variantSku.textContent = swatch.dataset.variantSku || '';
                if (variantPrice) variantPrice.textContent = swatch.dataset.variantPrice || '';

                const stock = parseInt(swatch.dataset.variantStock || '0', 10);
                if (variantStock) {
                    if (stock > 0) {
                        variantStock.textContent = `In Stock (${stock} available)`;
                        variantStock.className = 'inline-flex items-center gap-1.5 rounded-full bg-peacock/10 px-3 py-1 text-xs font-medium text-peacock';
                    } else {
                        variantStock.textContent = 'Out of Stock';
                        variantStock.className = 'inline-flex items-center gap-1.5 rounded-full bg-crimson/10 px-3 py-1 text-xs font-medium text-crimson';
                    }
                }

                if (qtyInput) {
                    qtyInput.max = Math.max(1, stock);
                    if (parseInt(qtyInput.value || '1', 10) > Math.max(1, stock)) {
                        qtyInput.value = Math.max(1, stock);
                    }
                }

                if (addBtn) {
                    addBtn.disabled = stock <= 0;
                    addBtn.textContent = stock > 0 ? 'Add to Shopping Bag' : 'Currently Out of Stock';
                }

                if (swatch.dataset.variantImage) {
                    setMainImage(swatch.dataset.variantImage, swatch.dataset.variantLabel);
                }
            });
        });
    }

    // Quantity steppers
    document.querySelectorAll('[data-qty-wrapper]').forEach((wrapper) => {
        const input = wrapper.querySelector('[data-qty-input]');
        const minus = wrapper.querySelector('[data-qty-minus]');
        const plus = wrapper.querySelector('[data-qty-plus]');
        if (!input) return;

        minus?.addEventListener('click', () => {
            const min = parseInt(input.min || '1', 10);
            const current = parseInt(input.value || '1', 10);
            if (current > min) input.value = String(current - 1);
        });

        plus?.addEventListener('click', () => {
            const max = parseInt(input.max || '50', 10);
            const current = parseInt(input.value || '1', 10);
            if (current < max) input.value = String(current + 1);
        });
    });

    // Checkout saved address autofill
    document.querySelectorAll('[data-saved-address]').forEach((radio) => {
        radio.addEventListener('change', () => {
            if (!radio.checked) return;
            const fields = {
                shipping_name: radio.dataset.name || '',
                shipping_phone: radio.dataset.phone || '',
                shipping_address_line_1: radio.dataset.line1 || '',
                shipping_address_line_2: radio.dataset.line2 || '',
                shipping_city: radio.dataset.city || '',
                shipping_state: radio.dataset.state || '',
                shipping_postal_code: radio.dataset.postal || '',
                shipping_country: radio.dataset.country || 'India',
            };
            Object.entries(fields).forEach(([id, value]) => {
                const el = document.getElementById(id);
                if (el) el.value = radio.dataset.clear ? (id === 'shipping_country' ? 'India' : '') : value;
            });
        });
    });
});
