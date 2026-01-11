@section('page-title', 'Dashboard')
<div>
    {{-- The Master doesn't talk, he acts. --}}
    <div class="relative w-full mb-6">
        <flux:heading size='xl'>
            Dashboard
        </flux:heading>
        <flux:subheading size='lg' class="mb-6">
            Selamat datang {{ auth()->user()->name }}
        </flux:subheading>
        <flux:separator />
    </div>
</div>
