<<<<<<< HEAD
=======
{{-- <div>
    The best athlete wants his opponent at his best.
</div> --}}
{{-- <div>
    A good traveler has no fixed plans and is not intent upon arriving.
</div> --}}
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
@section('page-title', 'Perbarui Kontrak')
<div>
    @if($errors->any())
        <div>{{ $errors }}</div>
    @endif
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Kontrak</flux:heading>
        <flux:subheading class="mb-6" size=lg>Edit Kontrak Karyawan: {{ $nama }}</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit="save" class="my-6 w-full space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<<<<<<< HEAD
            <flux:select label="Karyawan" wire:model="kontrak.karyawan_id" :invalid="$errors->has('kontrak.karyawan_id')">
                @foreach ($karyawan as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                @endforeach
            </flux:select>
            <flux:select label="Departement" wire:model="departement_id" :invalid="$errors->has('departement_id')">
                @foreach ($departement as $d)
                    <option value="{{ $d->id }}">{{ $d->nama }}</option>
                @endforeach
            </flux:select>
            <flux:select label="Jabatan" wire:model="kontrak.jabatan_id" :invalid="$errors->has('kontrak.jabatan_id')">
                @foreach ($jabatan as $j)
                    <option value="{{ $j->id }}">{{ $j->jabatan }}</option>
                @endforeach
            </flux:select>
            <flux:input label="Awal Kontrak" wire:model.live="kontrak.awal_kontrak" :invalid="$errors->has('kontrak.awal_kontrak')" type="date" />
            <flux:input label="Selesai kontrak" wire:model.live="kontrak.selesai_kontrak" :invalid="$errors->has('kontrak.selesai_kontrak')" type="date" />
            <flux:input label="Tipe Harga kontrak" wire:model.live="kontrak.tipe_harga" :invalid="$errors->has('kontrak.tipe_harga')" type="text" />
            <flux:input label="Harga kontrak" wire:model.live="kontrak.harga" :invalid="$errors->has('kontrak.harga')" type="number" />
=======
            <flux:select
              label="Karyawan"
              wire:model="kontrak.karyawan_id"
              :invalid="$errors->has('kontrak.karyawan_id')"
            >
              @foreach ($karyawan as $k)
                  <option value="{{ $k->id }}">{{ $k->nama }}</option>
              @endforeach
            </flux:select>
            <flux:select
              label="Departement"
              wire:model="departement_id"
              :invalid="$errors->has('departement_id')"
            >
              @foreach ($departement as $d)
                  <option value="{{ $d->id }}">{{ $d->nama }}</option>
              @endforeach
            </flux:select>
            <flux:select
              label="Jabatan"
              wire:model="kontrak.jabatan_id"
              :invalid="$errors->has('kontrak.jabatan_id')"
            >
              @foreach ($jabatan as $j)
                  <option value="{{ $j->id }}">{{ $j->jabatan }}</option>
              @endforeach
            </flux:select>
            <flux:input
              label="Awal Kontrak"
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
            <flux:input
              label="Tipe Harga kontrak"
              wire:model.live="kontrak.tipe_harga"
              :invalid="$errors->has('kontrak.tipe_harga')"
              type="text"
            />
            <flux:input
              label="Harga kontrak"
              wire:model.live="kontrak.harga"
              :invalid="$errors->has('kontrak.harga')"
              type="number"
            />
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
        </div>
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
