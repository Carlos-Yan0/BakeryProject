@extends('layouts.app')

@section('title', 'Usuários | Padaria')

@section('content')
    @php
        $roles = ['cashier' => 'Caixa', 'manager' => 'Gerente', 'stock_clerk' => 'Estoquista'];
        $oldName = old('name');
        $oldEmail = old('email');
    @endphp

    <div class="mx-auto w-full max-w-6xl px-5 pt-20 pb-10 sm:px-8 lg:pt-12" data-users-page data-users-has-errors="{{ $errors->any() ? 'true' : 'false' }}" data-users-operator="{{ auth()->id() }}">
        <header class="mb-7 flex flex-col gap-4 border-b border-[#e8ddce] pb-6 sm:flex-row sm:items-end sm:justify-between">
            <h1 class="font-serif text-3xl font-medium tracking-tight text-[#443326] sm:text-4xl">Usuários</h1>
            <a class="button button--solid self-start sm:self-auto" href="{{ route('register') }}">Criar usuário</a>
        </header>

        @if ($errors->any())
            <div class="mb-5 rounded-2xl border border-[#ead1c5] bg-[#fcf2ed] px-5 py-4 text-sm text-[#864c36]" role="alert">
                <p class="font-semibold">Não foi possível salvar as alterações.</p>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="overflow-hidden rounded-[1.6rem] border border-[#e8ddce] bg-[#fffdf9] shadow-sm" aria-labelledby="users-list-title">
            <header class="flex flex-wrap items-center justify-between gap-2 border-b border-[#e8ddce] px-5 py-5 sm:px-7">
                <h2 id="users-list-title" class="font-serif text-xl text-[#443326]">Usuários cadastrados</h2>
                @isset($users)
                    <p class="rounded-full bg-[#f3e9dc] px-3 py-1 text-xs font-semibold text-[#6d5039]">{{ $users->count() }} {{ $users->count() === 1 ? 'usuário' : 'usuários' }}</p>
                @endisset
            </header>

            @isset($users)
                <ul class="divide-y divide-[#eee5d9]">
                    @forelse ($users->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE) as $listedUser)
                        <li class="grid grid-cols-1 items-center gap-3 px-5 py-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:gap-x-5 sm:px-7 lg:grid-cols-[minmax(0,1fr)_minmax(7rem,auto)_auto]">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold wrap-break-word text-[#443326]">{{ $listedUser->name }}</p>
                                <p class="mt-1 text-sm wrap-break-word text-[#786858]">{{ $listedUser->email }}</p>
                            </div>
                            <div class="flex flex-wrap gap-2 justify-self-start lg:justify-self-end">
                                <span class="rounded-full bg-[#f3e9dc] px-3 py-1 text-xs font-semibold text-[#6d5039]">
                                    <span class="sr-only">Função: </span>{{ $roles[$listedUser->role] ?? ($listedUser->role ?: 'Sem função') }}
                                </span>
                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-semibold',
                                    'bg-[#e7eee2] text-[#375637]' => $listedUser->active,
                                    'bg-[#faebe5] text-[#864c36]' => !$listedUser->active,
                                ])>
                                    <span class="sr-only">Status: </span>{{ $listedUser->active ? 'Ativo' : 'Inativo' }}
                                </span>
                            </div>
                            <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-1 lg:justify-end">
                                <button type="button" class="button button--outline button--small" aria-haspopup="dialog" aria-controls="user-edit-dialog" aria-label="Editar {{ $listedUser->name }}"
                                    data-users-edit data-user-id="{{ $listedUser->id }}" data-user-name="{{ $listedUser->name }}" data-user-email="{{ $listedUser->email }}" data-user-role="{{ $listedUser->role }}"
                                    data-user-action="{{ route('user.update', ['id' => $listedUser->id]) }}">Editar</button>
                                @can('default_user_always_activated', $listedUser)
                                    <button type="button" @class([
                                        'button button--outline button--small',
                                        'border-[#e6c5b9] text-[#963f32] hover:bg-[#fbefea]' => $listedUser->active,
                                    ]) aria-haspopup="dialog" aria-controls="user-status-dialog" aria-label="{{ $listedUser->active ? 'Desativar' : 'Ativar' }} {{ $listedUser->name }}"
                                        data-users-status data-user-name="{{ $listedUser->name }}" data-user-active="{{ $listedUser->active ? 'true' : 'false' }}" data-user-action="{{ route('user.state', ['id' => $listedUser->id]) }}">
                                        {{ $listedUser->active ? 'Desativar' : 'Ativar' }}
                                    </button>
                                @else
                                    <p class="self-center text-sm font-medium text-[#864c36]">Esta conta não pode ser desativada.</p>
                                @endcan
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-12 text-center text-sm text-[#786858]">Nenhum usuário cadastrado.</li>
                    @endforelse
                </ul>
            @else
                <p class="px-5 py-12 text-center text-sm text-[#786858]">Não foi possível carregar a lista de usuários.</p>
            @endisset
        </section>

        <dialog id="user-edit-dialog" class="app-dialog" aria-labelledby="user-edit-title">
            <div class="flex max-h-[90dvh] flex-col">
                <header class="border-b border-[#e8ddce] px-5 py-5 sm:px-7">
                    <h2 id="user-edit-title" class="font-serif text-2xl text-[#443326]">Editar usuário</h2>
                    <p class="mt-1 text-sm text-[#786858]" data-users-edit-name></p>
                </header>

                <form method="POST" class="min-h-0 overflow-y-auto px-5 py-5 sm:px-7" data-users-edit-form>
                    @csrf
                    @method('PUT')

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="form-field">
                            <label class="form-label" for="user-edit-name">Nome</label>
                            <input class="form-input" id="user-edit-name" name="name" type="text" value="{{ is_string($oldName) ? $oldName : '' }}" required minlength="3" maxlength="100" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="user-edit-name-error" @enderror>
                            @error('name')
                                <p id="user-edit-name-error" class="form-error" data-users-field-error>{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-field">
                            <label class="form-label" for="user-edit-email">E-mail</label>
                            <input class="form-input" id="user-edit-email" name="email" type="email" value="{{ is_string($oldEmail) ? $oldEmail : '' }}" required maxlength="100" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="user-edit-email-error" @enderror>
                            @error('email')
                                <p id="user-edit-email-error" class="form-error" data-users-field-error>{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-field">
                            <label class="form-label" for="user-edit-role">Função</label>
                            <select class="form-input" id="user-edit-role" name="role" required @error('role') aria-invalid="true" aria-describedby="user-edit-role-error" @enderror>
                                <option value="">Selecione uma função</option>
                                @foreach ($roles as $role => $label)
                                    <option value="{{ $role }}" @selected(old('role') === $role)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('role')
                                <p id="user-edit-role-error" class="form-error" data-users-field-error>{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-field">
                            <label class="form-label" for="user-edit-password">Nova senha</label>
                            <input class="form-input" id="user-edit-password" name="password" type="password" required minlength="6" maxlength="100" autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="user-edit-password-error" @enderror>
                            <p class="text-xs text-[#786858]">Use entre 6 e 100 caracteres.</p>
                            @error('password')
                                <p id="user-edit-password-error" class="form-error" data-users-field-error>{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-2 border-t border-[#e8ddce] pt-5 sm:flex-row sm:justify-end">
                        <button type="button" class="button button--outline" data-close-dialog>Cancelar</button>
                        <button type="submit" class="button button--solid" disabled>Salvar alterações</button>
                    </div>
                </form>
            </div>
        </dialog>

        <dialog id="user-status-dialog" class="app-dialog app-dialog--compact" aria-labelledby="user-status-title" aria-describedby="user-status-description">
            <div class="p-5 sm:p-7">
                <h2 id="user-status-title" class="font-serif text-2xl text-[#443326]">Alterar status do usuário?</h2>
                <p id="user-status-description" class="mt-2 text-sm leading-6 text-[#786858]"></p>

                <form method="POST" class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end" data-users-status-form>
                    @csrf
                    <button type="button" class="button button--outline" data-close-dialog autofocus>Cancelar</button>
                    <button type="submit" class="button button--solid disabled:opacity-60" disabled>Confirmar</button>
                </form>
            </div>
        </dialog>
    </div>
@endsection
