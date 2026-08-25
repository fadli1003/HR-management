@section('page-title', 'Perbarui Perusahaan')
<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Perusahaan</flux:heading>
        <flux:subheading class="mb-6" size=lg>Tambah Perusahaan Baru</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit="save" class="my-6 w-full space-y-6">
<<<<<<< HEAD
        <flux:input label="Nama Perusahaan" wire:model.live="perusahaan.nama" :invalid="$errors->has('perusahaan.nama')" type="text" />
        <flux:input label="Email Perusahaan" wire:model.live="perusahaan.email" :invalid="$errors->has('perusahaan.email')" type="email" />
        <flux:input label="Website Perusahaan" wire:model.live="perusahaan.website" :invalid="$errors->has('perusahaan.website')" type="url" />
        <label>Logo perusahaan</label>
        <div class="mt-1 flex gap-5 items-center">
            <img src="{{ $perusahaan->logo ? $perusahaan->logo_url : asset('img/logo_default.png') }}" alt="logo preview" class="size-16 rounded border" id="logoPreview">
            <label for="logo">
                <span class="border py-1.5 px-3 text-sm rounded text-gray-800 bg-neutral-300 hover:bg-neutral-200 duration-200 cursor-pointer">Update Logo</span>
                {{-- <flux:input id="logo" wire:model.live="logo" type="file" hidden :invalid="$errors->has('logo')" accept='image/jpg, image/png, image/jpeg' /> --}}
                <input id="logo" type="file" hidden accept='image/jpg, image/png, image/jpeg'"/>
            </label>
        </div>
        <flux:button variant="primary" class="cursor-pointer" type="submit">Simpan</flux:button>
=======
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
        <flux:input label="Website Perusahaan"
          wire:model="perusahaan.website" 
          :invalid="$errors->has('perusahaan.website')"
          type="url"
        />
        <flux:input label="Logo Perusahaan"
          wire:model="logo"
          :invalid="$errors->has('logo')"
          type="file"
        />
        <flux:button variant="filled" type="submit">Simpan</flux:button>
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    </form>
</div>
