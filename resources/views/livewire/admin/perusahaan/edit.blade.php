@section('page-title', 'Perbarui Perusahaan')
<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Perusahaan</flux:heading>
        <flux:subheading class="mb-6" size=lg>Tambah Perusahaan Baru</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit="save" class="my-6 w-full space-y-6">
        <flux:input label="Nama Perusahaan" wire:model.live="perusahaan.nama" :invalid="$errors->has('perusahaan.nama')" type="text" />
        <flux:input label="Email Perusahaan" wire:model.live="perusahaan.email" :invalid="$errors->has('perusahaan.email')" type="email" />
        <flux:input label="Website Perusahaan" wire:model.live="perusahaan.website" :invalid="$errors->has('perusahaan.website')" type="url" />
        <flux:input label="Logo Perusahaan" wire:model.live="logo" :invalid="$errors->has('logo')" type="file" />
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>