<x-layouts::auth :title="'إنشاء حساب'">
    <div class="flex flex-col gap-6">
        <x-auth-header title="أنشئ حسابك" description="أدخل بياناتك أدناه لإنشاء حساب جديد" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf

            <fieldset class="flex flex-col gap-2">
                <legend class="text-sm font-medium text-zinc-800 dark:text-zinc-200">نوع الحساب</legend>

                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        ['value' => 'seeker', 'title' => 'باحث عن عمل', 'description' => 'ابحث عن وظيفة وتابع طلباتك'],
                        ['value' => 'employer', 'title' => 'صاحب عمل', 'description' => 'انشر الوظائف وأدر المتقدمين'],
                    ] as $option)
                        <label class="block cursor-pointer">
                            <input
                                type="radio"
                                name="role"
                                value="{{ $option['value'] }}"
                                class="peer sr-only"
                                @checked(old('role', 'seeker') === $option['value'])
                            />
                            <span class="block rounded-xl border border-zinc-200 bg-white px-4 py-3 text-start shadow-xs transition peer-checked:border-violet-600 peer-checked:ring-1 peer-checked:ring-violet-600 dark:border-zinc-700 dark:bg-zinc-900 dark:peer-checked:border-violet-400 dark:peer-checked:ring-violet-400">
                                <span class="block text-sm font-semibold text-neutral-900 dark:text-white">{{ $option['title'] }}</span>
                                <span class="mt-0.5 block text-xs text-neutral-500 dark:text-neutral-400">{{ $option['description'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>

                @error('role')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </fieldset>

            <!-- Name -->
            <flux:input
                name="name"
                :label="'الاسم أو اسم الشركة'"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="'الاسم الكامل أو اسم الشركة'"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="'البريد الإلكتروني'"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="'كلمة المرور'"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="'كلمة المرور'"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="'تأكيد كلمة المرور'"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="'تأكيد كلمة المرور'"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ 'إنشاء الحساب' }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ 'لديك حساب بالفعل؟' }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ 'تسجيل الدخول' }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
