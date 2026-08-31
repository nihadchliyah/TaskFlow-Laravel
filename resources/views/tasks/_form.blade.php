@csrf

<div class="mb-4">
    <x-input-label for="title" value="Titre" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
        value="{{ old('title', $task->title ?? '') }}" required autofocus />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="4"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $task->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="category_id" value="Catégorie" />
    <select id="category_id" name="category_id"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
        <option value="">-- Choisir une catégorie --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $task->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="due_date" value="Date d'échéance" />
    <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full"
        value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}" />
    <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
</div>

<div class="mb-4 flex items-center">
    <input id="done" name="done" type="checkbox" value="1"
        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
        @checked(old('done', $task->done ?? false))>
    <label for="done" class="ms-2 text-sm text-gray-600">Terminée</label>
</div>
