@section('page-title', 'Tambah Departement')
<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Departement</flux:heading>
        <flux:subheading class="mb-6" size=lg>Tambah Departement Baru</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit.prevent="save" class="my-6 w-full space-y-6">
<<<<<<< HEAD
        <flux:input label="Nama Departement" wire:model.live="departement.nama" :invalid="$errors->has('departement.nama')" type="text" />
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
=======
        <flux:input label="Nama Departement"
          wire:model="departement.nama"
          :invalid="$errors->has('departement.nama')"
          type="text"
        />
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
