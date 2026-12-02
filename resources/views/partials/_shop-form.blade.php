@if ($errors->any())
    <ul class="mb-4">
        @foreach ($errors->all() as $error)
            <li class="text-red-700 text-sm">{{ $error }}</li>
        @endforeach
    </ul>
@endif

<p class="mb-4">
    <label class="block mb-1 text-sm font-medium" for="name">Name:</label>
    <input class="rounded px-2 py-1 text-sm text-gray-600 border border-gray-400 w-full max-w-md" type="text" id="name" name="name" value="{{old('name', $shop->name)}}">
</p>

<p class="mb-4">
    <label class="block mb-1 text-sm font-medium" for="url">Url:</label>
    <input class="rounded px-2 py-1 text-sm text-gray-600 border border-gray-400 w-full max-w-md" type="url" id="url" name="url" value="{{old('url', $shop->url)}}">
</p>

<p class="mb-4">
    <label class="block mb-1 text-sm font-medium" for="status">Status:</label>
    <select class="rounded px-2 py-1 text-sm text-gray-700 border border-gray-400 cursor-pointer w-full max-w-md" id="status" name="status">
        @foreach(App\Enums\ShopStatus::cases() as $case)
            <option
                value="{{$case->value}}" @selected(old('status', $shop->status?->value) === $case->value)>{{$case->label()}}</option>
        @endforeach
    </select>
</p>

