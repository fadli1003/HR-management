@section('page-title', 'Tambah Jabatan')
<div>
    @if($errors->any())
        @foreach ($errors->all() as $error)
            <span class="text-red-500 text-sm">{{ $errors }}</span>
        @endforeach
    @endif
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Jabatan</flux:heading>
        <flux:subheading class="mb-6" size=lg>Tambah Jabatan Baru</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit.prevent="save" class="my-6 w-full space-y-6">
<<<<<<< HEAD
        <flux:select label="Departement" wire:model.live="jabatan.departement_id" :invalid="$errors->has('jabatan.departement_id')">
=======
        <flux:select label="Departement"
          wire:model.live="jabatan.departement_id"
          :invalid="$errors->has('jabatan.departement_id')">
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
            <option selected>Pilih Departement</option>
                @foreach ($departement as $d)
                    <option value="{{ $d->id }}">{{ $d->nama }}</option>
                @endforeach
        </flux:select>
<<<<<<< HEAD
        <flux:input label="Nama Jabatan" wire:model.live="jabatan.jabatan" :invalid="$errors->has('jabatan.jabatan')" type="text" />
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
=======
        <flux:input label="Nama Jabatan"
          wire:model="jabatan.jabatan"
          :invalid="$errors->has('jabatan.jabatan')"
          type="text"
        />
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
