@section('page-title', 'Jabatan')
<div>
    <div class="relative w-full mb-6">
        <flux:heading size='xl'>Jabatan</flux:heading>
        <flux:subheading size='lg' class="mb-6">
            Daftar Jabatan untuk Departement di {{ getPerusahaan()->nama }}
        </flux:subheading>
        <flux:separator />
    </div>

    <x-tambahan.table>
        <x-slot:thead>
            <tr>
                <th class="rounded-tl-md">no</th>
                <th>Jabatan</th>
                <th>Nama Departement</th>
                <th>Jumlah Karyawan</th>
                <th class="rounded-tr-md">Actions</th>
            </tr>
        </x-slot:thead>
        <x-slot:tbody>
            @foreach ($jabatan as $key => $j)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $j->jabatan }}</td>
                    <td>{{ $j->departement->nama }}</td>
<<<<<<< HEAD
                    <td>{{ $j->karyawan->count() }}</td>
                    <td>
                        <div>
                            <flux:button icon="pencil" :href="route('jabatan.edit', $j->id)" />
                            <flux:button variant="danger" class="cursor-pointer" icon="trash"
                                wire:click="delete({{ $j->id }})" onclick="confirm('yakin ingin menghapus data ini?')" />
=======
                    <td>{{ $j->karyawans->count() }}</td>
                    <td>
                        <div>
                            <flux:button icon="pencil" :href="route('jabatan.edit', $j->id)" />
                            <flux:button variant="danger"
                              class="cursor-pointer"
                              icon="trash"
                              wire:click="delete({{ $j->id }})"
                              onclick="confirm('yakin ingin menghapus data ini?')"
                            />
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot:tbody>
        <x-slot:t_links>
            {{ $jabatan->links() }}
        </x-slot:t_links>
    </x-tambahan.table>
</div>
