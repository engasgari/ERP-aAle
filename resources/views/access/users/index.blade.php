<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">مدیریت کاربران</h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-xl font-bold">کاربران و دسترسی‌ها</h2>
                <div class="flex gap-2">
                    <a href="{{ route('access.roles.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded">نقش‌ها</a>
                    <a href="{{ route('access.users.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded">کاربر جدید</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="erp-compact-table w-full">
                    <thead>
                    <tr>
                        <th>نام</th>
                        <th>ایمیل</th>
                        <th>نقش‌ها</th>
                        <th>عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td dir="ltr">{{ $user->email }}</td>
                            <td>{{ $user->roles->pluck('title')->join('، ') ?: '-' }}</td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('access.users.edit', $user) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">ویرایش</a>
                                    <a href="{{ route('access.users.employee-access', $user) }}" class="bg-blue-500 text-white px-2 py-1 rounded">دسترسی کارمندها</a>
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('access.users.destroy', $user) }}" onsubmit="return confirm('کاربر حذف شود؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-500 text-white px-2 py-1 rounded" type="submit">حذف</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
