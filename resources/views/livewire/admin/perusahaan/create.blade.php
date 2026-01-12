@section('page-title', 'Buat Perusahaan')
<div>
    @if($errors->any())
        @foreach ($errors->all() as $error)
            <span class="text-red-500 text-sm">{{ $errors }}</span>
        @endforeach
    @endif
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Perusahaan</flux:heading>
        <flux:subheading class="mb-6" size=lg>Tambah Perusahaan Baru</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit.prevent="save" class="my-6 w-full space-y-6">
        <flux:input label="Nama Perusahaan"
          wire:model="perusahaan.nama"
          :invalid="$errors->has('perusahaan.nama')"
          type="text"
        />
        <flux:input label="Email Perusahaan"
          wire:model="perusahaan.email"
          :invalid="$errors->has('perusahaan.email')"
          type="email"
        />
        <flux:input
          label="Website Perusahaan"
          wire:model="perusahaan.website"
          :invalid="$errors->has('perusahaan.website')"
          type="url"
        />
        <flux:input
          label="Logo Perusahaan"
          wire:model="logo"
          type="file"
          :invalid="$errors->has('logo')"
        />
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
