@extends('layouts.app')

@section('title', 'Ponto de venda | Padaria')

@section('content')
    @php
        $oldItems = old('products', []);
        $items = is_array($oldItems) ? array_filter($oldItems, 'is_array') : [];
        $failed = session('failed');
    @endphp

    <div class="mx-auto w-full max-w-6xl px-5 pt-20 pb-10 sm:px-8 lg:pt-12">
        <header class="mb-7 flex flex-col gap-4 border-b border-[#e8ddce] pb-6 sm:flex-row sm:items-end sm:justify-between">
            <h1 class="font-serif text-3xl font-medium tracking-tight text-[#443326] sm:text-4xl">Ponto de venda</h1>
            <a class="button button--outline self-start sm:self-auto" href="{{ route('orders.index') }}">Histórico de vendas</a>
        </header>

        @if ($failed || $errors->any())
            <div class="mb-5 rounded-2xl border border-[#ead1c5] bg-[#fcf2ed] px-5 py-4 text-sm text-[#864c36]" role="alert">
                @if ($failed)
                    <p>{{ $failed === "total doesn't match" ? 'O total enviado não confere com os preços cadastrados. Confira o carrinho e o total atualizado antes de tentar novamente.' : $failed }}</p>
                @else
                    <p class="font-semibold">Confira os dados da venda antes de tentar novamente.</p>
                    @error('products')
                        <p class="mt-1">{{ $message === "this product is inactive or doesnt have enough stock" ? 'Há um produto inativo ou sem estoque suficiente.' : $message }}</p>
                    @enderror
                @endif
            </div>
        @endif

        <form method="POST" action="{{ route('pos.store') }}" class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.65fr)_minmax(19rem,1fr)] xl:gap-6" data-pos-form data-pos-catalog-url="{{ route('products.index') }}" data-pos-retry="{{ $failed && empty($items) ? 'true' : 'false' }}" data-pos-operator="{{ auth()->id() }}">
            @csrf
            <input type="hidden" name="total" value="" data-pos-total>

            <div class="grid min-w-0 gap-5">
                <section class="overflow-hidden rounded-[1.6rem] border border-[#e8ddce] bg-[#fffdf9] shadow-sm" aria-labelledby="pos-catalog-title">
                    <div class="border-b border-[#e8ddce] px-5 py-5 sm:px-7">
                        <h2 id="pos-catalog-title" class="font-serif text-xl text-[#443326]">Produtos</h2>
                        <div class="form-field mt-3">
                            <label class="form-label" for="pos-search">Buscar por nome ou ID</label>
                            <input class="form-input" id="pos-search" type="search" placeholder="Ex.: pão francês ou 12" autocomplete="off" aria-controls="pos-results" data-pos-search>
                        </div>
                    </div>

                    <div class="px-5 py-3 sm:px-7">
                        <p class="text-sm text-[#786858]" role="status" tabindex="-1" data-pos-catalog-status></p>
                        <button class="button button--outline button--small mt-3" type="button" data-pos-catalog-retry hidden>Recarregar produtos</button>
                        <noscript><p class="text-sm text-[#786858]">Ative o JavaScript para buscar produtos e finalizar a venda.</p></noscript>
                    </div>

                    <ul id="pos-results" class="max-h-72 divide-y divide-[#eee5d9] overflow-y-auto" aria-label="Produtos encontrados" data-pos-results></ul>
                    <template data-pos-result-template>
                        <li>
                            <button type="button" class="grid w-full grid-cols-[minmax(0,1fr)_auto] items-center gap-3 px-5 py-3 text-left text-sm text-[#443326] hover:bg-[#faf5ed] focus-visible:outline-offset-[-3px] disabled:cursor-not-allowed disabled:bg-[#faf6ef] sm:px-7" data-pos-result>
                                <span class="min-w-0">
                                    <span class="block font-semibold wrap-break-word" data-pos-result-name></span>
                                    <span class="mt-1 block text-xs text-[#786858]" data-pos-result-meta></span>
                                </span>
                                <span class="text-right">
                                    <span class="block font-semibold tabular-nums whitespace-nowrap" data-pos-result-price></span>
                                    <span class="mt-1 block text-xs font-medium text-[#6d5039]" data-pos-result-action></span>
                                </span>
                            </button>
                        </li>
                    </template>
                </section>

                <section class="overflow-hidden rounded-[1.6rem] border border-[#e8ddce] bg-[#fffdf9] shadow-sm" aria-labelledby="pos-items-title">
                    <header class="border-b border-[#e8ddce] px-5 py-5 sm:px-7">
                        <h2 id="pos-items-title" class="font-serif text-xl text-[#443326]">Itens da venda</h2>
                    </header>

                    <p class="px-5 py-6 text-sm text-[#786858] sm:px-7" data-pos-empty @if ($items) hidden @endif>Selecione um produto para começar a venda.</p>

                    <div class="divide-y divide-[#eee5d9]" data-pos-items>
                        @foreach ($items as $index => $item)
                            @include('orders.pos-item', ['lineIndex' => $index, 'item' => $item])
                        @endforeach
                    </div>

                    <template data-pos-item-template>
                        @include('orders.pos-item', ['lineIndex' => '__INDEX__', 'item' => []])
                    </template>
                    <p class="sr-only" role="status" data-pos-status></p>
                </section>
            </div>

            <section class="overflow-hidden rounded-[1.6rem] border border-[#e8ddce] bg-[#fffdf9] shadow-sm xl:sticky xl:top-6" aria-labelledby="pos-checkout-title">
                <header class="border-b border-[#e8ddce] px-5 py-5 sm:px-6">
                    <h2 id="pos-checkout-title" class="font-serif text-xl text-[#443326]">Fechamento</h2>
                </header>

                <div class="bg-[#faf6ef] px-5 py-5 sm:px-6">
                    <dl class="flex items-baseline justify-between gap-3">
                        <dt class="text-sm font-semibold text-[#6d5039]">Total da venda</dt>
                        <dd><output class="font-serif text-2xl tabular-nums whitespace-nowrap text-[#443326]" aria-label="Total da venda" data-pos-total-display>R$ 0,00</output></dd>
                    </dl>
                    @error('total')
                        <p class="form-error mt-2">{{ $message }}</p>
                    @enderror
                    <button class="button button--solid mt-5 w-full disabled:cursor-not-allowed disabled:transform-none disabled:opacity-60" type="submit" disabled>Finalizar venda</button>
                </div>
            </section>
        </form>
    </div>
@endsection
