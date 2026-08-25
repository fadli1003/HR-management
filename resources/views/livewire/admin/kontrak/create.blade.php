@section('page-title', 'Buat Kontrak')
<div>
<<<<<<< HEAD
    @if($errors->any())
=======
    @if ($errors->any())
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
        <div>{{ $errors }}</div>
    @endif
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" class="mb-6">Kontrak</flux:heading>
        <flux:subheading class="mb-6" size=lg>Buat Kontrak Baru</flux:subheading>
        <flux:separator />
    </div>
    <form wire:submit="save" class="my-6 w-full space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<<<<<<< HEAD
            <flux:select label="Departement" wire:model.live="departement_id" :invalid="$errors->has('departement_id')">
                <option selected>Pilih Departement</option>
                    @foreach ($departement as $d)
                        <option value="{{ $d->id }}">{{ $d->nama }}</option>
                    @endforeach
            </flux:select>
            <flux:select label="Jabatan" wire:model.live="kontrak.jabatan_id" :invalid="$errors->has('kontrak.jabatan_id')">
                <option selected>Pilih jabatan</option>
                    @foreach ($jabatan as $j)
                        <option value="{{ $j->id }}">{{ $j->jabatan }}</option>
                    @endforeach
            </flux:select>
            <flux:select label="Karyawan" wire:model="kontrak.karyawan_id" :invalid="$errors->has('kontrak.karyawan_id')" class="bg-background">
                <option selected>Pilih karyawan</option>
                @if($this->departement_id)
                    <optgroup label="Karyawan di Departement ini" class="bg-accent-foreground">
                        @foreach ($k_by_d as $k)
                            <option value="{{ $k->id }}">{{$k->nama}}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Karyawan departement lain" class="bg-accent-content text-accent-foreground">
                        @foreach ($karyawan->diff($k_by_d) as $k)
                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                        @endforeach
                    </optgroup>
                @else
                    @foreach ($karyawan as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }} </option>
                    @endforeach
                @endif
            </flux:select>
            <flux:input label="Mulai kontrak" wire:model.live="kontrak.awal_kontrak" :invalid="$errors->has('kontrak.awal_kontrak')" type="date" />
            <flux:input label="Selesai kontrak" wire:model.live="kontrak.selesai_kontrak" :invalid="$errors->has('kontrak.selesai_kontrak')" type="date" />
            <flux:select label="Tipe Harga untuk kontrak" wire:model="kontrak.tipe_harga" :invalid="$errors->has('kontrak.tipe_harga')">
                <option selected>Pilih tipe kontrak</option>
                <option value="perbulan">Perbulan</option>
                <option value="pertahun">Pertahun</option>
            </flux:select>
            <flux:input label="Harga kontrak" wire:model.live="kontrak.harga" :invalid="$errors->has('kontrak.harga')" type="number" />
=======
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
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
        </div>
        <flux:button variant="filled" type="submit">Simpan</flux:button>
    </form>
</div>
