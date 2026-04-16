<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dang combo moi</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('dashboard.submit.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Danh muc</label>
                        <select name="category_id" class="mt-1 w-full rounded-lg border-gray-300" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Tieu de combo</label>
                        <input name="title" class="mt-1 w-full rounded-lg border-gray-300" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Mo ta</label>
                        <textarea name="description" rows="3" class="mt-1 w-full rounded-lg border-gray-300" required></textarea>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium">Do kho</label>
                            <select name="difficulty" class="mt-1 w-full rounded-lg border-gray-300" required>
                                <option value="beginner">Beginner</option>
                                <option value="mid">Mid</option>
                                <option value="pro">Pro</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Loai goi</label>
                            <select name="price_type" class="mt-1 w-full rounded-lg border-gray-300" required>
                                <option value="free">Free</option>
                                <option value="premium">Premium</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Prompt title</label>
                        <input name="prompt_title" class="mt-1 w-full rounded-lg border-gray-300" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Prompt content</label>
                        <textarea name="prompt_content" rows="6" class="mt-1 w-full rounded-lg border-gray-300" required></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">AI target</label>
                        <select name="ai_target" class="mt-1 w-full rounded-lg border-gray-300" required>
                            <option value="all">All</option>
                            <option value="chatgpt">ChatGPT</option>
                            <option value="claude">Claude</option>
                            <option value="gemini">Gemini</option>
                            <option value="copilot">Copilot</option>
                        </select>
                    </div>
                    <button class="rounded-lg bg-indigo-600 px-4 py-2 text-white">Gui cho admin duyet</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
