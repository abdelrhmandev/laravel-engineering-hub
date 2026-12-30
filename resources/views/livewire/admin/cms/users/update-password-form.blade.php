<?php

use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;
new class extends Component {
    public int $userId;
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(int $userId): void
    {
        $this->userId = $userId;
    }

    public function generatePassword()
    {
        $password = [Str::upper(Str::random(1)), Str::lower(Str::random(1)), (string) random_int(0, 9), '!@#$%^&*'[random_int(0, 7)]];

        $password = array_merge($password, str_split(Str::random(12)));

        shuffle($password);

        $this->password = implode('', $password);
        Flux::toast(variant: 'success', heading: 'Success!', text: 'Password Generated successfully.' . $this->password);
    }

    public function updatePassword(): void
    {
        $this->authorizeAction('edit-password');

        $validated = $this->validate([
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[^a-zA-Z0-9]/', 'confirmed'],
            'password_confirmation' => ['required', 'string'],
        ]);

        User::findOrFail($this->userId)->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('password', 'password_confirmation');

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Password updated successfully.');
    }
};
?>



<flux:card class="mb-6">

    <flux:heading size="lg" class="font-bold mb-1">{{ __('Update Password') }}</flux:heading>
    <flux:description class="mb-6">{{ __('Ensure your account is using a long, random password to stay secure.') }}
    </flux:description>

    <form wire:submit="updatePassword" class="max-w-lg">



        <div x-data="{
            password: $wire.entangle('password'),
        
            get requirements() {
                return [{
                        label: '8+ characters',
                        valid: this.password.length >= 8
                    },
                    {
                        label: 'Uppercase (A-Z)',
                        valid: /[A-Z]/.test(this.password)
                    },
                    {
                        label: 'Lowercase (a-z)',
                        valid: /[a-z]/.test(this.password)
                    },
                    {
                        label: 'Number (0-9)',
                        valid: /\d/.test(this.password)
                    },
                    {
                        label: 'Special character (!@#$)',
                        valid: /[^a-zA-Z0-9]/.test(this.password)
                    }
                ];
            },
        
            get isStrong() {
                return this.requirements.every(item => item.valid);
            }
        }">

            <flux:field class="mb-4">
                <flux:label required>{{ __('New Password') }}</flux:label>

                <flux:input x-model="password" type="password" placeholder="Enter strong password"
                    autocomplete="new-password" viewable />

                <flux:error name="password" />
            </flux:field>

            <div x-show="password.length > 0" x-cloak
                class="mb-5 rounded-lg border border-gray-200 dark:border-gray-700 p-3">
                <p class="text-xs font-semibold text-gray-600 dark:text-gray-300 mb-3">
                    {{ __('Password requirements') }}
                </p>

                <div class="grid grid-cols-2 gap-x-3 gap-y-2">
                    <template x-for="(item, index) in requirements" :key="index">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <template x-if="item.valid">
                                <svg class="size-4 shrink-0 text-green-700" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </template>

                            <template x-if="!item.valid">
                                <svg class="size-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="9" />
                                </svg>
                            </template>

                            <span class="text-xs truncate"
                                :class="item.valid ?
                                    'text-green-700 dark:text-green-400' :
                                    'text-gray-500 dark:text-gray-400'"
                                x-text="item.label"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>




        <flux:field class="mb-4">
            <flux:label required>{{ __('Confirm Password') }}</flux:label>
            <flux:input wire:model="password_confirmation" type="password" placeholder="Re-enter password"
                autocomplete="new-password" viewable />
            <flux:error name="password_confirmation" />
        </flux:field>

        <flux:description class="mb-6">
            Password must be at least 8 characters.
        </flux:description>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
            <flux:button type="button" wire:click="generatePassword" variant="ghost" size="sm" icon="key"
                class="w-full sm:w-auto">
                {{ __('Generate Password') }}
            </flux:button>

            <flux:button type="submit" variant="primary" size="sm" icon="check" wire:target="updatePassword"
                wire:loading.attr="disabled">
                {{ __('Update Password') }}
            </flux:button>
        </div>




        <flux:callout variant="info" icon="shield-check" class="mt-5">
            <flux:callout.heading>{{ __('Secure Your Account') }}</flux:callout.heading>
            <flux:callout.text>{{ __('Ensure your account is using a long, random password to stay secure.') }}
            </flux:callout.text>
        </flux:callout>




    </form>

</flux:card>
