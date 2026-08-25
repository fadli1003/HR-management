@section('page-title', 'Kontrak')
<div>
    <div class="relative w-full mb-5">
        <flux:heading size='xl'>Karyawan</flux:heading>
        <flux:subheading size='lg' class="mb-6">Daftar Karyawan di {{ getPerusahaan()->nama }}
        </flux:subheading>
        <flux:separator />
    </div>

    <x-tambahan.table>
        <x-slot:thead>
            <tr>
                <th class="rounded-tl-md">Id</th>
                <th class="max-w-fit">Detail Karyawan</th>
                <th>Detail Kontrak</th>
                <th>Harga</th>
                <th class="rounded-tr-md">Actions</th>
            </tr>
        </x-slot:thead>
        <x-slot:tbody>
            @foreach ($kontrak as $key => $kontraks)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td class="flex flex-col text-left">
                        <span>Nama: {{ $kontraks->karyawan->nama }}</span>
                        <span>Jabatan: {{ $kontraks->karyawan->jabatan->jabatan }}</span>
                        <span>Email: {{ $kontraks->karyawan->email }}</span>
                        <span>No Hp: {{ $kontraks->karyawan->no_hp }}</span>
                        <span>Alamat: {{ $kontraks->karyawan->alamat }}</span>
                    </td>
                    <td class="max-w-fit">
                        <div class="flex flex-col text-left">
                            <span>Awal: {{ $kontraks->awal_kontrak }}</span>
                            <span>Selesai: {{ $kontraks->selesai_kontrak }}</span>
                            <span>Tipe Harga: {{ $kontraks->tipe_harga }}</span>
                        </div>
                    </td>
                    <td>
                        <span>Rp. {{ number_format($kontraks->harga, 0, ',', '.') }}</span>
                    </td>
                    <td>
                        <div>
                            <flux:button icon="pencil" :href="route('kontrak.edit', $kontraks->id)" />
<<<<<<< HEAD
                            <flux:button variant="danger" class="cursor-pointer" icon="trash"
                                wire:click="delete({{ $kontraks->id }})" />
=======
                            <flux:button
                              variant="danger"
                              class="cursor-pointer"
                              icon="trash"
                              wire:click="delete({{ $kontraks->id }})"
                            />
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot:tbody>
        <x-slot:t_links>
            {{ $kontrak->links() }}
        </x-slot:t_links>
    </x-tambahan.table>
</div>
