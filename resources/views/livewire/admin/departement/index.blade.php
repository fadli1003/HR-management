@section('page-title', 'Departement')
<div>
<<<<<<< HEAD
    <div class="relative w-full mb-6">
        <flux:heading size='xl'>Departement</flux:heading>
        <flux:subheading size='lg' class="mb-6">Daftar Departement di {{ getPerusahaan()->nama }}</flux:subheading>
        <flux:separator />
    </div>

    <x-tambahan.table>
        <x-slot:thead>
            <tr>
                <th class="rounded-tl-md">Id</th>
                <th>Nama Departement</th>
                <th>Jumlah Jabatan</th>
                <th>Jumlah Karyawan</th>
                <th class=" rounded-tr-md">Actions</th>
            </tr>
        </x-slot:thead>
        <x-slot:tbody>
            @foreach ($departement as $d)
                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->nama }}</td>
                    <td>{{ $d->jabatan->count() }}</td>
                    <td>{{ $d->jabatan->flatMap->karyawan->count() }}</td>
                    <td>
                        <div>
                            <flux:button icon="pencil" :href="route('departement.edit', $d->id)" />
                            <flux:button variant="danger" class="cursor-pointer" icon="trash"
                                wire:click="delete({{ $d->id }})" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot:tbody>

        <x-slot:t_links>
            {{ $departement->links() }}
        </x-slot:t_links>
    </x-tambahan.table>
=======
  <div class="relative w-full mb-6">
    <flux:heading size='xl'>Departement</flux:heading>
    <flux:subheading size='lg' class="mb-6">
      Daftar Departement di {{ getPerusahaan()->nama }}
    </flux:subheading>
    <flux:separator />
  </div>

  <x-tambahan.table>
    <x-slot:thead>
      <tr>
          <th class="rounded-tl-md">Id</th>
          <th>Nama Departement</th>
          <th>Jumlah Jabatan</th>
          <th>Jumlah Karyawan</th>
          <th class=" rounded-tr-md">Actions</th>
      </tr>
    </x-slot:thead>
    <x-slot:tbody>
      @foreach ($departement as $d)
        <tr>
          <td>{{ $d->id }}</td>
          <td>{{ $d->nama }}</td>
          <td>{{ $d->jabatans->count() }}</td>
          <td>{{ $d->jabatans->flatMap->karyawans->count() }}</td>
          <td class="flex justify-center gap-3">
            <flux:button icon="pencil" :href="route('departement.edit', $d->id)" />
            <flux:button variant="danger"
              class="cursor-pointer"
              icon="trash"
              wire:click="delete({{ $d->id }})"
            />
          </td>
        </tr>
      @endforeach
    </x-slot:tbody>

    <x-slot:t_links>
      {{ $departement->links() }}
    </x-slot:t_links>
  </x-tambahan.table>
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
</div>
