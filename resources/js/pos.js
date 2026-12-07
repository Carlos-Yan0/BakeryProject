const posForm = document.querySelector('[data-pos-form]');

const minimumQuantity = 100n; // 0.100 in thousandths, as required by the server.
const wholeNumber = new Intl.NumberFormat('pt-BR');

function decimalUnits(value, places) {
    const parts = /^([0-9]*)(?:\.([0-9]+))?$/.exec(value);
    if (!parts || (!parts[1] && !parts[2]) || (parts[2]?.length ?? 0) > places) return null;

    return BigInt((parts[1] || '0') + (parts[2] ?? '').padEnd(places, '0'));
}

function fixedDecimal(units, places) {
    const digits = units.toString().padStart(places + 1, '0');
    return digits.slice(0, -places) + '.' + digits.slice(-places);
}

function currency(cents) {
    return 'R$ ' + wholeNumber.format(cents / 100n) + ',' + (cents % 100n).toString().padStart(2, '0');
}

function searchText(value) {
    return value.trim().normalize('NFD').replace(/\p{M}/gu, '').toLocaleLowerCase('pt-BR');
}

if (posForm) {
    const search = posForm.querySelector('[data-pos-search]');
    const results = posForm.querySelector('[data-pos-results]');
    const resultTemplate = posForm.querySelector('[data-pos-result-template]');
    const catalogStatus = posForm.querySelector('[data-pos-catalog-status]');
    const retryButton = posForm.querySelector('[data-pos-catalog-retry]');
    const items = posForm.querySelector('[data-pos-items]');
    const itemTemplate = posForm.querySelector('[data-pos-item-template]');
    const empty = posForm.querySelector('[data-pos-empty]');
    const cartStatus = posForm.querySelector('[data-pos-status]');
    const total = posForm.querySelector('[data-pos-total]');
    const totalDisplay = posForm.querySelector('[data-pos-total-display]');
    const submitButton = posForm.querySelector('[type="submit"]');
    const storageKey = 'bakery-pos-submission:' + posForm.dataset.posOperator;
    const rows = () => Array.from(items.querySelectorAll('[data-pos-item]'));
    const productId = (row) => row.querySelector('[data-pos-product]').value;

    let catalog = null;
    let submitting = false;
    let nextIndex = Math.max(-1, ...rows().map((row) => Number(row.dataset.posIndex)).filter(Number.isSafeInteger)) + 1;

    function productProblem(product) {
        if (!product) return 'Produto não encontrado no catálogo.';
        if (!product.active) return 'Produto inativo.';
        if (product.price === null || product.stock === null) return 'Preço ou estoque indisponível.';
        if (product.stock < minimumQuantity) return 'Estoque insuficiente.';
        return '';
    }

    function renderResults() {
        if (!catalog) return;

        const term = searchText(search.value).replace(/^#(?=\d)/, '');
        if (!term) {
            results.replaceChildren();
            catalogStatus.textContent = catalog.size ? 'Digite para buscar produtos.' : 'Nenhum produto cadastrado.';
            return;
        }

        const matches = [...catalog.values()].filter((product) => product.searchName.startsWith(term) || product.id.startsWith(term));
        const inCart = new Set(rows().map(productId));
        const fragment = document.createDocumentFragment();

        for (const product of matches) {
            const result = resultTemplate.content.cloneNode(true);
            const button = result.querySelector('[data-pos-result]');
            const problem = productProblem(product);

            button.dataset.posResult = product.id;
            button.disabled = Boolean(problem);
            result.querySelector('[data-pos-result-name]').textContent = product.name;
            result.querySelector('[data-pos-result-meta]').textContent = 'ID ' + product.id;
            result.querySelector('[data-pos-result-price]').textContent = product.price === null ? '—' : currency(product.price);
            result.querySelector('[data-pos-result-action]').textContent = problem || (inCart.has(product.id) ? 'No carrinho' : 'Adicionar');
            fragment.append(result);
        }

        results.replaceChildren(fragment);

        if (matches.length) {
            catalogStatus.textContent = matches.length === 1 ? '1 produto encontrado.' : matches.length + ' produtos encontrados.';
        } else {
            catalogStatus.textContent = 'Nenhum produto corresponde à busca.';
        }
    }

    function appendRow(id, value) {
        const fragment = itemTemplate.content.cloneNode(true);
        const row = fragment.querySelector('[data-pos-item]');
        const index = String(nextIndex++);

        row.dataset.posIndex = index;
        row.querySelectorAll('[id], [name], [for], [aria-describedby]').forEach((element) => {
            for (const attribute of ['id', 'name', 'for', 'aria-describedby']) {
                const original = element.getAttribute(attribute);
                if (original) element.setAttribute(attribute, original.replaceAll('__INDEX__', index));
            }
        });

        row.querySelector('[data-pos-product]').value = id;
        row.querySelector('[data-pos-quantity]').value = value;
        items.append(fragment);
        return row;
    }

    function refreshCart() {
        const currentRows = rows();
        empty.hidden = currentRows.length !== 0;

        let valid = Boolean(catalog) && currentRows.length > 0;
        let thousandthsOfCent = 0n;

        for (const row of currentRows) {
            const id = productId(row);
            const product = catalog?.get(id);
            const quantity = row.querySelector('[data-pos-quantity]');
            const meta = row.querySelector('[data-pos-item-meta]');
            const status = row.querySelector('[data-pos-item-status]');
            const remove = row.querySelector('[data-pos-remove]');
            const name = product?.name ?? 'Produto #' + id;

            row.querySelector('[data-pos-item-name]').textContent = name;
            row.querySelector('[data-pos-legend]').textContent = name;
            meta.hidden = product?.price == null;
            if (product?.price != null) meta.textContent = 'ID ' + id + ' · Preço unitário: ' + currency(product.price);
            remove.hidden = false;
            remove.setAttribute('aria-label', 'Remover ' + name);

            const units = decimalUnits(quantity.value, 3);
            let problem = catalog ? productProblem(product) : '';

            if (catalog && !problem) {
                quantity.max = fixedDecimal(product.stock, 3);
                if (units === null || units < minimumQuantity) problem = 'Informe uma quantidade a partir de 0,1, com até três casas decimais.';
                else if (units > product.stock) problem = 'A quantidade é maior que o estoque disponível.';
            } else {
                quantity.removeAttribute('max');
            }

            quantity.setCustomValidity(problem);
            if (problem || quantity.hasAttribute('data-pos-server-error')) quantity.setAttribute('aria-invalid', 'true');
            else quantity.removeAttribute('aria-invalid');
            status.textContent = problem;
            status.hidden = !problem;

            if (catalog && !problem) thousandthsOfCent += product.price * units;
            else valid = false;
        }

        // Match bccomp(..., 2) in OrderController: compare at two decimal places after summing.
        const cents = thousandthsOfCent / 1000n;
        total.value = valid ? fixedDecimal(cents, 2) : '';
        totalDisplay.value = valid ? currency(cents) : currentRows.length ? '—' : currency(0n);
        submitButton.disabled = submitting || !valid;
        return valid;
    }

    async function loadCatalog() {
        catalog = null;
        search.disabled = false;
        retryButton.hidden = true;
        results.replaceChildren();
        results.setAttribute('aria-busy', 'true');
        catalogStatus.textContent = 'Carregando produtos…';
        refreshCart();

        try {
            const response = await fetch(posForm.dataset.posCatalogUrl, { cache: 'no-store', credentials: 'same-origin' });
            if (response.status === 403) {
                search.disabled = true;
                catalogStatus.textContent = 'Seu perfil não tem acesso ao catálogo de produtos necessário para finalizar a venda.';
                return;
            }
            if (!response.ok) throw new Error('Catalog request failed');

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const data = page.querySelector('[data-pos-catalog]');
            if (!data) throw new Error('Catalog was not present');

            const products = Array.from(data.querySelectorAll('[data-pos-catalog-item]'), ({ dataset }) => ({
                id: dataset.productId,
                name: dataset.productName,
                searchName: searchText(dataset.productName),
                price: decimalUnits(dataset.productPrice, 2),
                stock: decimalUnits(dataset.productStock, 3),
                active: dataset.active === '1',
            }));

            products.sort((left, right) => left.name.localeCompare(right.name, 'pt-BR') || left.id.localeCompare(right.id, 'pt-BR', { numeric: true }));
            catalog = new Map(products.map((product) => [product.id, product]));
            renderResults();
            refreshCart();
        } catch {
            catalog = null;
            results.replaceChildren();
            catalogStatus.textContent = 'Não foi possível carregar o catálogo. Recarregue os produtos para continuar.';
            retryButton.hidden = false;
            refreshCart();
        } finally {
            results.removeAttribute('aria-busy');
        }
    }

    function restoreSubmission() {
        try {
            const saved = sessionStorage.getItem(storageKey);
            sessionStorage.removeItem(storageKey);
            if (!saved || posForm.dataset.posRetry !== 'true') return;

            const submission = JSON.parse(saved);
            if (!Array.isArray(submission?.items) || !submission.items.length) return;

            items.replaceChildren();
            submission.items.forEach((item) => appendRow(item?.id ?? '', item?.quantity ?? ''));
        } catch {
            // The cart remains usable when the browser blocks session storage.
        }
    }

    retryButton.addEventListener('click', async () => {
        await loadCatalog();
        if (document.activeElement !== document.body) return;
        const target = search.disabled ? catalogStatus : search;
        (retryButton.hidden ? target : retryButton).focus();
    });

    search.addEventListener('input', renderResults);
    search.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' && event.key !== 'ArrowDown') return;
        event.preventDefault();
        results.querySelector('[data-pos-result]:enabled')?.focus();
    });

    results.addEventListener('click', (event) => {
        const button = event.target.closest('[data-pos-result]');
        const product = catalog?.get(button?.dataset.posResult);
        if (!product || productProblem(product)) return;

        const existing = rows().find((row) => productId(row) === product.id);
        if (existing) {
            existing.querySelector('[data-pos-quantity]').focus();
            cartStatus.textContent = product.name + ' já está no carrinho.';
            return;
        }

        const quantity = product.stock < 1000n ? fixedDecimal(product.stock, 3) : '1';
        const row = appendRow(product.id, quantity);
        renderResults();
        refreshCart();
        row.querySelector('[data-pos-quantity]').focus();
        cartStatus.textContent = product.name + ' adicionado ao carrinho.';
    });

    items.addEventListener('input', (event) => {
        if (!event.target.matches('[data-pos-quantity]')) return;
        const field = event.target;
        const previousError = field.parentElement.querySelector('[data-pos-quantity-error]');
        if (previousError) {
            const descriptions = field.getAttribute('aria-describedby').split(' ').filter((id) => id !== previousError.id);
            field.setAttribute('aria-describedby', descriptions.join(' '));
            previousError.remove();
            field.removeAttribute('data-pos-server-error');
        }
        refreshCart();
    });

    items.addEventListener('click', (event) => {
        const button = event.target.closest('[data-pos-remove]');
        if (!button) return;

        const currentRows = rows();
        const row = button.closest('[data-pos-item]');
        const index = currentRows.indexOf(row);
        const name = row.querySelector('[data-pos-item-name]').textContent;
        const nextQuantity = (currentRows[index + 1] ?? currentRows[index - 1])?.querySelector('[data-pos-quantity]');

        row.remove();
        renderResults();
        refreshCart();
        (nextQuantity ?? (search.disabled ? catalogStatus : search)).focus();
        cartStatus.textContent = name + ' removido do carrinho.';
    });

    posForm.addEventListener('submit', (event) => {
        if (submitting || !refreshCart()) {
            event.preventDefault();
            return;
        }

        try {
            sessionStorage.setItem(storageKey, JSON.stringify({
                items: rows().map((row) => ({
                    id: productId(row),
                    quantity: row.querySelector('[data-pos-quantity]').value,
                })),
            }));
        } catch {
            // The server can still receive and validate the cart.
        }

        submitting = true;
        submitButton.disabled = true;
    });

    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        submitting = false;
        loadCatalog();
    });

    restoreSubmission();
    loadCatalog();
}
