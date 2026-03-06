<x-app-layout>
    <div class="p-4 border-1 border-default border-dashed rounded-base">
        <div class="mb-4">
            <a href="{{ route('services.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                + Create Service
            </a>
        </div>
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="bg-neutral-secondary-soft border-b border-default">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">
                            name
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            description
                        </th>

                        <th scope="col" class="px-6 py-3 font-medium">
                            scope
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            img
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            url
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                    <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                            {{ $service->title }}
                        </th>
                        <td class="px-6 py-4">
                            {{ $service->description }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $service->scope }}
                        </td>
                        <td class="px-6 py-4">
                            <img src="{{ asset('storage/' . $service->image) }}" alt="Service image"
                                class="w-20 h-20 object-cover rounded-md">
                        </td>
                        <td class="px-6 py-4">
                            {{ $service->url }} <br>
                            <ul class="list-disc ml-4">
                                @foreach(json_decode($service->lists) as $list)
                                <li>{{ $list }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-6 py-4 flex gap-2">

                            <a href="{{ route('services.edit', $service->id) }}"
                                class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                                Edit
                            </a>

                            <form action="{{ route('services.destroy', $service->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this service?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>