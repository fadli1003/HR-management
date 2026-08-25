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
<<<<<<< HEAD
        <flux:input label="Nama Perusahaan" wire:model="perusahaan.nama" :invalid="$errors->has('perusahaan.nama')" type="text" />
        <flux:input label="Email Perusahaan" wire:model="perusahaan.email" :invalid="$errors->has('perusahaan.email')" type="email" />
        <flux:input label="Website Perusahaan" wire:model="perusahaan.website" :invalid="$errors->has('perusahaan.website')" type="url" />
        <div class="flex gap-5">
            <flux:input id="logo" label="Logo Perusahaan" wire:model.live="logo" type="file" :invalid="$errors->has('logo')" accept='image/jpg, image/png, image/jpeg' />
            <img src="" alt="logo preview" class="size-16 rounded border" id="logoPreview">
        </div>
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>

<script>
    document.getElementById('logo').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('logoPreview');

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
            };

            reader.readAsDataURL(file);
        }
    });
</script>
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
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
