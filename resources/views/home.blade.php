<!--This raps the content in a layout component, I just fill in the blanks in the template ($...)-->
<x-layout> 
    <!--# That's how we can pass the title prop to our layout. -->
    <x-slot:title> 
        Welcome
    </x-slot:title>

    <!--# THis goes in ($slot)-->
    <div class="max-w-2xl mx-auto flex flex-col gap-4"> 
        @foreach($chirps as $chirp)
            <div class="card bg-base-100 shadow">
                <div class="card-body">
                    <div>
                        <div class="font-semibold">{{ $chirp['author'] }}</div>
                        <div class="mt-1">{{ $chirp['message'] }}</div>
                        <div class="text-sm text-gray-500 mt-2">{{ $chirp['time'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</x-layout>