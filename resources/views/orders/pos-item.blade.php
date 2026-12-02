@php
    $idPath = 'products.' . $lineIndex . '.id';
    $quantityPath = 'products.' . $lineIndex . '.quantity';
    $productId = $item['id'] ?? '';
    $quantity = $item['quantity'] ?? '';
@endphp

<fieldset class="min-w-0 px-5 py-4 sm:px-7" data-pos-item data-pos-index="{{ $lineIndex }}">
    <legend class="sr-only" data-pos-legend>Produto selecionado</legend>
    <input type="hidden" name="products[{{ $lineIndex }}][id]" value="{{ is_scalar($productId) ? $productId : '' }}" data-pos-product>

    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-semibold wrap-break-word text-[#443326]" data-pos-item-name>Produto{{ is_scalar($productId) && $productId !== '' ? ' #' . $productId : '' }}</p>
            <p class="mt-1 text-xs text-[#786858]" data-pos-item-meta hidden></p>
            @error($idPath)
                <p class="form-error mt-1">{{ $message }}</p>
            @enderror
        </div>
        <button class="button button--outline button--small shrink-0" type="button" data-pos-remove hidden>Remover</button>
    </div>

    <div class="mt-3 max-w-44">
        <div class="form-field">
            <label class="form-label" for="pos-quantity-{{ $lineIndex }}">Quantidade</label>
            <input class="form-input" id="pos-quantity-{{ $lineIndex }}" name="products[{{ $lineIndex }}][quantity]" type="number" inputmode="decimal" min="0.1" step="0.001" required value="{{ is_scalar($quantity) ? $quantity : '' }}" data-pos-quantity aria-describedby="pos-item-status-{{ $lineIndex }}{{ $errors->has($quantityPath) ? ' pos-quantity-error-' . $lineIndex : '' }}" @error($quantityPath) aria-invalid="true" data-pos-server-error @enderror>
            @error($quantityPath)
                <p class="form-error" id="pos-quantity-error-{{ $lineIndex }}" data-pos-quantity-error>{{ $message }}</p>
            @enderror
        </div>
    </div>
    <p class="form-error mt-2" id="pos-item-status-{{ $lineIndex }}" data-pos-item-status hidden></p>
</fieldset>
