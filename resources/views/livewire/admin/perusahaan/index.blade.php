@section('page-title', 'Perusahaan')
<div>
<<<<<<< HEAD
    <div class="relative w-full mb-6">
        <flux:heading size='xl'>
            <div class="flex justify-between">
                Perusahaan
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <span class="text-red-500 text-sm">{{ $errors }}</span>
                    @endforeach
                @endif
            </div>
        </flux:heading>
        <flux:subheading size='lg' class="mb-6">
            Daftar Perusahaan
        </flux:subheading>
        <flux:separator />
    </div>
=======
  <div class="relative w-full mb-6">
    <flux:heading size='xl'>
      <div class="flex justify-between">
        Perusahaan
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <span class="text-red-500 text-sm">{{ $errors }}</span>
            @endforeach
        @endif
      </div>
    </flux:heading>
    <flux:subheading size='lg' class="mb-6"> Daftar Perusahaan </flux:subheading>
    <flux:separator />
  </div>
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7

    <x-tambahan.table>
        <x-slot:thead>
            <tr>
                <th class="rounded-tl-md">Id</th>
                <th>Nama Perusahaan</th>
                <th>Jumlah Karyawan</th>
                <th class="rounded-tr-md">Actions</th>
            </tr>
        </x-slot:thead>
        <x-slot:tbody class="text-center">
            @foreach ($perusahaan as $key => $p)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
<<<<<<< HEAD
                        <div class="item-center flex gap-3 h-full">
                            <img src="{{ $p->logo_url }}" alt="logo" class="size-5">
                            <span class="font-bold text-[15px] capitalize">{{ $p->nama }}</span>
                        </div>
                    </td>
                    <td>{{ $p->departement->flatMap->jabatan->flatMap->karyawan->count() }}</td>
                    <td>
                        <div>
                            <flux:button icon="pencil" :href="route('perusahaan.edit', $p->id)" />
                            <flux:button variant="danger" class="cursor-pointer" icon="trash"
                                wire:click="delete({{ $p->id }})" />
                        </div>
=======
                        <img src="{{ $p->logo_url }}" alt="logo" class="size-4">{{ $p->nama }}
                    </td>
                    <td>{{ $p->departements->flatMap->jabatans->flatMap->karyawans->count() }}</td>
                    <td class="flex gap-3 justify-center">
                      <flux:button icon="pencil" :href="route('perusahaan.edit', $p->id)" />
                      <flux:button
                        variant="danger"
                        class="cursor-pointer"
                        icon="trash"
                        wire:click="delete({{ $p->id }})"
                      />
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
                    </td>
                </tr>
            @endforeach
        </x-slot:tbody>
        </table>
        <x-slot:t_links>
            {{ $perusahaan->links() }}
        </x-slot:t_links>
    </x-tambahan.table>
</div>
