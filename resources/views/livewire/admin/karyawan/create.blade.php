@section('page-title', 'Tambah Karyawan')
<div>
<<<<<<< HEAD
    @if($errors->any())
=======
    @if ($errors->any())
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
        @foreach ($errors->all() as $error)
            <span class="text-red-500 text-sm">{{ $errors }}</span>
        @endforeach
    @endif
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Karyawan</flux:heading>
        <flux:subheading class="mb-6" size=lg>Tambah Karyawan Baru</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit.prevent="save" class="my-6 w-full space-y-6">
<<<<<<< HEAD
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">            
            <flux:input label="Nama Karyawan" wire:model.live="karyawan.nama" :invalid="$errors->has('karyawan.nama')" type="text" />
            <flux:input label="Email Karyawan" wire:model.live="karyawan.email" :invalid="$errors->has('karyawan.email')" type="text" />
            <flux:select label="Departement" wire:model.live="departement_id" :invalid="$errors->has('departement_id')">
                <option selected>Pilih Departement</option>
                    @foreach ($departement as $d)
                        <option value="{{ $d->id }}">{{ $d->nama }}</option>
                    @endforeach
            </flux:select>
            <flux:select label="Jabatan" wire:model.live="karyawan.jabatan_id" :invalid="$errors->has('karyawan.jabatan_id')">
                <option selected>Pilih jabatan</option>
                    @foreach ($jabatan as $j)
                        <option value="{{ $j->id }}">{{ $j->jabatan }}</option>
                    @endforeach
            </flux:select>        
            <flux:input label="No Hp Karyawan" wire:model.live="karyawan.no_hp" :invalid="$errors->has('karyawan.no_hp')" type="text" />
            <flux:input label="Alamat Karyawan" wire:model.live="karyawan.alamat" :invalid="$errors->has('karyawan.alamat')" type="text" />
        </div>
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
=======
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <flux:input
              label="Nama Karyawan"
              wire:model="karyawan.nama"
              :invalid="$errors->has('karyawan.nama')"
              type="text"
            />

            <flux:input
              label="Email Karyawan"
              wire:model="karyawan.email"
              :invalid="$errors->has('karyawan.email')"
              type="text"
            />

            <flux:select
              label="Departement"
              wire:model.live="departement_id"
              :invalid="$errors->has('departement_id')"
            >
              <option selected>Pilih Departement</option>
              @foreach ($departement as $d)
                  <option value="{{ $d->id }}">{{ $d->nama }}</option>
              @endforeach
            </flux:select>

            <flux:select
              label="Jabatan"
              wire:model.live="karyawan.jabatan_id"
              :invalid="$errors->has('karyawan.jabatan_id')"
            >
                <option selected>Pilih jabatan</option>
                @foreach ($jabatan as $j)
                    <option value="{{ $j->id }}">{{ $j->jabatan }}</option>
                @endforeach
            </flux:select>

            <flux:input
              label="No Hp Karyawan"
              wire:model="karyawan.no_hp"
              :invalid="$errors->has('karyawan.no_hp')"
              type="text"
            />

            <flux:input
              label="Alamat Karyawan"
              wire:model="karyawan.alamat"
              :invalid="$errors->has('karyawan.alamat')"
              type="text"
            />
        </div>
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
