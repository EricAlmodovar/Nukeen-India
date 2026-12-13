<x-public-layout :restaurant="$restaurant">
    <div class="max-w-xl mx-auto px-6 py-16 text-center">
        <p class="text-xs uppercase tracking-widest text-amber-700">Reservation confirmed</p>
        <h1 class="text-4xl mt-2" style="font-family: 'Fraunces', serif;">See you soon, {{ $reservation->name }}!</h1>

        <div class="mt-10 p-8 bg-stone-900 text-stone-100 rounded-2xl">
            <p class="text-xs uppercase tracking-widest text-stone-400">Your locator</p>
            <p class="text-4xl font-mono tracking-[0.3em] mt-2 text-amber-400">{{ $reservation->locator }}</p>
        </div>

        <dl class="mt-8 text-left divide-y divide-stone-200 border-y border-stone-200">
            <div class="py-3 flex justify-between">
                <dt class="text-stone-500">Date</dt>
                <dd>{{ $reservation->date->format('l, j F Y') }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-stone-500">Time</dt>
                <dd>{{ $reservation->starts_at->format('H:i') }} – {{ $reservation->ends_at->format('H:i') }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-stone-500">Guests</dt>
                <dd>{{ $reservation->guests }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-stone-500">Table</dt>
                <dd>{{ $reservation->table->name }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-stone-500">Contact</dt>
                <dd>{{ $reservation->email }}</dd>
            </div>
        </dl>

        <p class="text-sm text-stone-500 mt-6">Keep your locator — you'll need it if you contact us about this booking.
        </p>
    </div>
</x-public-layout>