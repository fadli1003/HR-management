@section('page-title', 'Perbarui Departement')
<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Departement</flux:heading>
        <flux:subheading class="mb-6" size=lg>Perbarui Departement</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit="save" class="my-6 w-full space-y-6">
        <flux:input label="Nama Departement"
          wire:model="departement.nama"
          :invalid="$errors->has('departement.nama')"
          type="text"
        />
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
