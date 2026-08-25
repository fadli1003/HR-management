@section('page-title', 'Karyawan')
<div>
    <div class="relative w-full mb-6">
        <flux:heading size='xl'>Karyawan</flux:heading>
        <flux:subheading size='lg' class="mb-6">Daftar Karyawan
            {{-- {{ json_decode(getPerusahaan()->departement->flatMap->jabatan) }}  --}}
            di {{ getPerusahaan()->nama }}
        </flux:subheading>
        <flux:separator />
    </div>
    <x-tambahan.table>
        <x-slot:thead>
            <tr>
<<<<<<< HEAD
=======
                <th>no</th>
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
                <th class="rounded-tl-md">Id</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Nama Departement</th>
                <th class="rounded-tr-md">Actions</th>
            </tr>
        </x-slot:thead>
        <x-slot:tbody>
            @foreach ($karyawan as $key => $k)
                <tr>
<<<<<<< HEAD
=======
                    <td>{{$key + 1}}</td>
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
                    <td>{{ $k->id }}</td>
                    <td>{{ $k->nama }}</td>
                    <td>{{ $k->jabatan->jabatan }}</td>
                    <td>{{ $k->jabatan->departement->nama }}</td>
                    <td>
                        <div>
                            <flux:button icon="pencil" :href="route('karyawan.edit', $k->id)" />
<<<<<<< HEAD
                            <flux:button variant="danger" class="cursor-pointer" icon="trash"
                                wire:click="delete({{ $k->id }})" />
=======
                            <flux:button
                              variant="danger"
                              class="cursor-pointer"
                              icon="trash"
                              wire:click="delete({{ $k->id }})"
                            />
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot:tbody>
        <x-slot:t_links>{{ $karyawan->links() }}</x-slot:t_links>
    </x-tambahan.table>

<<<<<<< HEAD
        
=======

>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
</div>
