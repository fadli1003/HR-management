@section('page-title', 'Buat Kontrak')
<div>
    @if ($errors->any())
        <div>{{ $errors }}</div>
    @endif
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Kontrak</flux:heading>
        <flux:subheading class="mb-6" size=lg>Buat Kontrak Baru</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit="save" class="my-6 w-full space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
              wire:model="kontrak.jabatan_id"
              :invalid="$errors->has('kontrak.jabatan_id')"
            >
              <option selected>Pilih jabatan</option>
              @foreach ($jabatan as $j)
                  <option value="{{ $j->id }}">{{ $j->jabatan }}</option>
              @endforeach
            </flux:select>

            <flux:select
              label="Karyawan"
              wire:model="kontrak.karyawan_id"
              :invalid="$errors->has('kontrak.karyawan_id')"
            >
              <option selected>Pilih karyawan</option>
              @foreach ($karyawan as $k)
                  <option value="{{ $k->id }}">{{ $k->nama }}</option>
              @endforeach
            </flux:select>

            <flux:input
              label="Mulai kontrak"
              wire:model.live="kontrak.awal_kontrak"
              :invalid="$errors->has('kontrak.awal_kontrak')"
              type="date"
            />
            <flux:input
              label="Selesai kontrak"
              wire:model.live="kontrak.selesai_kontrak"
              :invalid="$errors->has('kontrak.selesai_kontrak')"
              type="date"
            />
            <flux:select
              label="Tipe Harga untuk kontrak"
              wire:model="kontrak.tipe_harga"
              :invalid="$errors->has('kontrak.tipe_harga')"
            >
              <option selected>Pilih tipe kontrak</option>
              <option value="perbulan">Perbulan</option>
              <option value="pertahun">Pertahun</option>
            </flux:select>
            <flux:input
              label="Harga kontrak"
              wire:model.live="kontrak.harga"
              :invalid="$errors->has('kontrak.harga')"
              type="number"
            />
        </div>
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
