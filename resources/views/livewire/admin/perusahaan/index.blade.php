@section('page-title', 'Perusahaan')
<div>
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
