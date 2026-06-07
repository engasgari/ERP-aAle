<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">مدیریت نقش‌ها</h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-xl font-bold">نقش‌ها</h2>
                <div class="flex gap-2">
                    <a href="{{ route('access.users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded">کاربران</a>
                    <a href="{{ route('access.roles.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded">نقش جدید</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="erp-compact-table w-full">
                    <thead>
                    <tr>
                        <th>عنوان</th>
                        <th>کلید</th>
                        <th>کاربران</th>
                        <th>عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($roles as $role)
                        <tr>
                            <td>{{ $role->title }}</td>
                            <td dir="ltr">{{ $role->name }}</td>
                            <td>{{ number_format($role->users_count) }}</td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('access.roles.edit', $role) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">ویرایش</a>
                                    @unless($role->is_system)
                                        <form method="POST" action="{{ route('access.roles.destroy', $role) }}" onsubmit="return confirm('نقش حذف شود؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-500 text-white px-2 py-1 rounded" type="submit">حذف</button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $roles->links() }}</div>
        </div>
    </div>
</x-app-layout>
