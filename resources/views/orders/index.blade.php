@extends('layouts.app')

@section('title', 'Histórico de vendas | Padaria')

@section('content')
    <div class="mx-auto w-full max-w-6xl px-5 pt-20 pb-10 sm:px-8 lg:pt-12">
        <header class="mb-7 flex flex-col gap-4 border-b border-[#e8ddce] pb-6 sm:flex-row sm:items-end sm:justify-between">
            <h1 class="font-serif text-3xl font-medium tracking-tight text-[#443326] sm:text-4xl">Histórico de vendas</h1>
            <a class="button button--solid self-start sm:self-auto" href="{{ route('pos.index') }}">Abrir PDV</a>
        </header>

        <section class="overflow-hidden rounded-[1.6rem] border border-[#e8ddce] bg-[#fffdf9] shadow-sm" aria-labelledby="sales-list-title">
            <header class="flex flex-wrap items-center justify-between gap-2 border-b border-[#e8ddce] px-5 py-5 sm:px-7">
                <h2 id="sales-list-title" class="font-serif text-xl text-[#443326]">Vendas registradas</h2>
                @isset($orders)
                    <p class="rounded-full bg-[#f3e9dc] px-3 py-1 text-xs font-semibold text-[#6d5039]">{{ $orders->count() }} {{ $orders->count() === 1 ? 'venda' : 'vendas' }}</p>
                @endisset
            </header>

            @isset($orders)
                <div class="divide-y divide-[#eee5d9]">
                    @forelse ($orders->sortByDesc('id') as $order)
                        <details class="group">
                            <summary class="grid cursor-pointer list-none grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-3 px-5 py-4 text-sm hover:bg-[#faf5ed] focus-visible:outline-2 focus-visible:outline-offset-[-3px] focus-visible:outline-[#98633e] sm:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)_auto_auto] sm:px-7 [&::-webkit-details-marker]:hidden">
                                <span class="min-w-0">
                                    <span class="block font-semibold text-[#443326]">Venda #{{ $order->id }}</span>
                                    <span class="mt-1 block text-xs text-[#786858]">
                                        {{ $order->items->count() }} {{ $order->items->count() === 1 ? 'item' : 'itens' }}
                                    </span>
                                </span>
                                <span class="text-right font-semibold tabular-nums whitespace-nowrap text-[#443326] sm:order-1">
                                    R$ {{ number_format((float) $order->total, 2, ',', '.') }}
                                </span>
                                <span class="text-xs text-[#786858] sm:text-sm">
                                    @if ($order->created_at)
                                        <time datetime="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->format('d/m/Y · H:i') }}</time>
                                    @endif
                                </span>
                                <span class="flex items-center gap-2 justify-self-end rounded-full bg-[#f3e9dc] px-3 py-2 text-xs font-semibold whitespace-nowrap text-[#6d5039] sm:order-2">
                                    <span class="group-open:hidden">Ver detalhes</span>
                                    <span class="hidden group-open:inline">Ocultar detalhes</span>
                                    <svg viewBox="0 0 16 16" fill="none" class="size-3.5 group-open:rotate-180" aria-hidden="true"><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                            </summary>

                            <div class="border-t border-[#eee5d9] bg-[#faf6ef] px-5 py-5 sm:px-7">
                                <h3 class="mb-3 font-serif text-lg text-[#443326]">Itens da venda #{{ $order->id }}</h3>
                                <ul class="divide-y divide-[#eee5d9]" aria-label="Itens da venda #{{ $order->id }}">
                                    @forelse ($order->items as $item)
                                        <li class="grid grid-cols-2 gap-x-4 gap-y-2 py-3 text-sm sm:grid-cols-[minmax(0,1fr)_auto_auto] sm:items-center sm:gap-x-7">
                                            <p class="col-span-2 min-w-0 font-semibold break-words text-[#443326] sm:col-span-1">{{ $item->product?->name ?? 'Produto #' . $item->product_id }}</p>
                                            <p class="text-xs text-[#786858]">Qtd. <span class="font-semibold tabular-nums text-[#443326]">{{ rtrim(rtrim(number_format((float) $item->product_quantity, 3, ',', '.'), '0'), ',') }}</span></p>
                                            <p class="text-right text-xs text-[#786858] sm:text-left">Preço unitário <span class="font-semibold tabular-nums whitespace-nowrap text-[#443326]">R$ {{ number_format((float) $item->unit_price, 2, ',', '.') }}</span></p>
                                        </li>
                                    @empty
                                        <li class="py-3 text-sm text-[#786858]">Esta venda não tem itens registrados.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </details>
                    @empty
                        <div class="px-5 py-12 text-center sm:px-7">
                            <p class="font-serif text-lg text-[#443326]">Nenhuma venda registrada</p>
                            <p class="mt-1 text-sm text-[#786858]">As vendas concluídas no PDV aparecem aqui.</p>
                        </div>
                    @endforelse
                </div>
            @else
                <p class="px-5 py-12 text-center text-sm text-[#786858] sm:px-7">O histórico de vendas está indisponível nesta página.</p>
            @endisset
        </section>
    </div>
@endsection
