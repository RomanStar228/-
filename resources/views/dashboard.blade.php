<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Личный Кабинет
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @foreach ($orders as $order )
                        <div class="mt-[20px] border-b border-[#f2f2f7] pb-[10px]">
                            <p class="text-[#6b6b6b]">Дата тура:<time> {{$order->tour->date}}</time></p>
                            <p>Название тура: {{$order->tour->title}}</p>
                            <p>Количество мест: {{$order->count}}</p>
                            <p>Стоимость тура: {{$order->tour->cost * $order->count}} &#8381;</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
