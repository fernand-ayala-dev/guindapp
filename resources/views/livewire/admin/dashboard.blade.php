<div class="space-y-10">
<a
    href="{{ route('admin.clubs.users.create', $club) }}"
    class="bg-yellow-50 hover:bg-red-700 hover:text-amber-50 text-red-950 px-4 py-2 rounded font-bold"
>
    Crear usuario
</a>
@foreach ($club->divisiones as $division)

    <div class="bg-zinc-950 text-white rounded-xl p-6 shadow-lg mt-5">


        <h2 class="text-2xl font-bold mb-6 border-b border-gray-700 pb-2">
            {{ $division->name }}
        </h2>


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

            @foreach ($division->categories as $category)

                <div class="bg-yellow-50 rounded-lg p-4">


                    <div class="flex justify-between items-center mb-3">

                        <h3 class="font-semibold text-red-700">
                            {{ $category->name }}
                        </h3>

                        <span class="text-xs bg-zinc-700 px-2 py-1 rounded">
                            {{ $category->users->count() }} usuarios
                        </span>

                    </div>


                    <div class="space-y-2">

                        @forelse ($category->users->take(5) as $user)

                            <div class="flex justify-between text-sm bg-gray-900 p-2 rounded">

                                <span>
                                    {{ $user->name }} {{ $user->surname }}
                                </span>

                                <span class="text-gray-400 text-xs">
                                    {{ $user->category?->name }}
                                </span>

                            </div>

                        @empty
                            <p class="text-gray-500 text-sm">
                                Sin usuarios
                            </p>
                        @endforelse


                    </div>

                </div>

            @endforeach

        </div>

    </div>

@endforeach

</div>
