@extends('layouts.app')

@section('page_title', 'Kelola Pengguna')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm" style="color: var(--sa-text-muted);">
                Atur akun pemilik dan staf yang dapat mengakses sistem StokAlert.
            </p>
        </div>

        <a href="{{ route('users.create') }}" class="sa-btn-primary text-xs">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <x-table :headers="[
        ['label' => 'Nama'],
        ['label' => 'Email'],
        ['label' => 'Peran'],
        ['label' => 'Total Transaksi'],
        ['label' => 'Status Akun'],
        ['label' => 'Aksi', 'class' => 'text-right'],
    ]">
        @foreach($users as $user)
            <tr class="sa-table-row">
                <td class="px-5 py-3.5 font-semibold" style="color: var(--sa-text-primary);">
                    {{ $user->name }}
                    @if(auth()->id() === $user->id)
                        <span class="ml-1.5 rounded-full px-2 py-0.5 text-[11px] font-medium" style="background-color: var(--sa-bg-stone); color: var(--sa-text-muted);">Anda</span>
                    @endif
                </td>
                <td class="px-5 py-3.5 text-sm" style="color: var(--sa-text-body);">
                    {{ $user->email }}
                </td>
                <td class="px-5 py-3.5 whitespace-nowrap">
                    @if($user->isOwner())
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold" style="background-color: var(--sa-btn-dark-bg); color: var(--sa-btn-dark-text);">
                            Pemilik
                        </span>
                    @else
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold" style="background-color: var(--sa-bg-stone); color: var(--sa-text-heading);">
                            Staf
                        </span>
                    @endif
                </td>
                <td class="px-5 py-3.5 text-sm sa-tabular" style="color: var(--sa-text-muted);">
                    {{ number_format($user->transactions_count, 0, ',', '.') }} transaksi
                </td>
                <td class="px-5 py-3.5 whitespace-nowrap">
                    @if($user->is_active)
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" style="background-color: var(--sa-bg-stone); color: var(--sa-text-primary); box-shadow: inset 0 0 0 1px var(--sa-border-hairline);">
                            <span style="color: var(--sa-grass);"><x-icon name="check" class="w-3.5 h-3.5" /></span>
                            <span>Aktif</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" style="background-color: var(--sa-bg-stone); color: var(--sa-text-primary); box-shadow: inset 0 0 0 1px var(--sa-border-hairline);">
                            <span style="color: var(--sa-alert-red);"><x-icon name="close" class="w-3.5 h-3.5" /></span>
                            <span>Nonaktif</span>
                        </span>
                    @endif
                </td>
                <td class="px-5 py-3.5 whitespace-nowrap text-right">
                    @if(auth()->id() === $user->id)
                        <span class="text-xs" style="color: var(--sa-text-muted);">Sedang login</span>
                    @else
                        <form
                            method="POST"
                            action="{{ route('users.toggle', $user) }}"
                            data-confirm-title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                            data-confirm-message="{{ $user->is_active ? 'Akun '.$user->name.' tidak akan bisa login sampai diaktifkan kembali.' : 'Akun '.$user->name.' akan diaktifkan kembali.' }}"
                        >
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="{{ $user->is_active ? 'sa-btn-danger' : 'sa-btn-sand' }} px-3 py-1.5 text-xs">
                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </x-table>
@endsection
