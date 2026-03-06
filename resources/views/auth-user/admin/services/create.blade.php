<x-app-layout>

<div class="py-8 px-4 max-w-4xl mx-auto">

    <div class="bg-white shadow-md rounded-lg border border-gray-200">

        <div class="border-b px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">
                Create New Service
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Add a new service offered by your company.
            </p>
        </div>

        <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Title -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Service Title
                    </label>
                    <input type="text" name="title"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Enter service title" required>
                </div>


                <!-- Scope -->
<div class="col-span-1 md:col-span-2">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Scope
    </label>

    <textarea name="scope" rows="2"
        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
        placeholder="Example: Available intra-state and interstate services.">
    </textarea>
</div>

                <!-- Description -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Description
                    </label>
                    <textarea name="description" rows="4"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Write a short description about the service"></textarea>
                </div>




                <!-- Image -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Service Image
                    </label>
                    <input type="file" name="image"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white">
                </div>

                <!-- URL -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Service URL
                    </label>
                    <input type="text" name="url"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="example: /services/cargo">
                </div>

             <div class="col-span-1 md:col-span-2">

    <label class="block text-sm font-medium text-gray-700 mb-2">
        Service Features
    </label>

    <div id="features-wrapper" class="space-y-2">

        <div class="flex gap-2 feature-item">
            <input type="text" name="lists[]" 
                class="w-full border border-gray-300 rounded-md px-3 py-2"
                placeholder="Enter service feature">

            <button type="button" 
                class="remove-feature px-3 py-2 bg-red-500 text-black rounded">
                Remove
            </button>
        </div>

    </div>

    <button type="button" id="add-feature"
        class="mt-3 px-4 py-2 bg-green-600 text-blue rounded hover:bg-green-700">
        + Add Feature
    </button>

</div>

            <!-- Buttons -->
            <div class="border-t px-6 py-4 flex justify-end space-x-3">

                <a href="{{ route('services.index') }}"
                    class="px-4 py-2 text-sm bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>

                <button type="submit"
                    class="px-5 py-2 text-sm font-medium text-blue bg-blue-600 rounded-md hover:bg-blue-700">
                    Save Service
                </button>

            </div>

        </form>

    </div>



</div>



<script>

document.getElementById('add-feature').addEventListener('click', function () {

    let wrapper = document.getElementById('features-wrapper');

    let div = document.createElement('div');
    div.classList.add('flex','gap-2','feature-item');

    div.innerHTML = `
        <input type="text" name="lists[]" 
        class="w-full border border-gray-300 rounded-md px-3 py-2"
        placeholder="Enter service feature">

        <button type="button" 
        class="remove-feature px-3 py-2 bg-red-500 text-white rounded">
        Remove
        </button>
    `;

    wrapper.appendChild(div);

});


document.addEventListener('click', function(e){

    if(e.target.classList.contains('remove-feature')){

        e.target.parentElement.remove();

    }

});

</script>

</x-app-layout>