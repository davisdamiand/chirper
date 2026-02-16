<!--This raps the content in a layout component, I just fill in the blanks in the template ($...)-->
<x-layout> 
    <!--# That's how we can pass the title prop to our layout. -->
    <x-slot:title> 
        Welcome
    </x-slot:title>

    <!--# THis goes in ($slot)-->
    <div class="max-w-2xl mx-auto"> 
        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <div>
                    <h1 class="text-3xl font-bold">Welcome to Chirper!</h1>
                    <p class="mt-4 text-base-content/60">This is your brand new Laravel application. Time to make it
                        sing (or chirp)!</p>
                </div>
            </div>
        </div>
    </div>

</x-layout>